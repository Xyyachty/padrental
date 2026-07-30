<?php

namespace App\Libraries;

use App\Models\BookingModel;
use App\Models\FingerprintModel;
use App\Models\NotificationModel;
use App\Models\RentalScheduleModel;

class OverdueAccessService
{
    private const OVERDUE_LOCK_DAYS = 3;
    private const POLICY_REASON_OVERDUE = 'overdue-3d';
    private const POLICY_REASON_CONTRACT_ENDED = 'contract-ended';

    protected BookingModel $bookingModel;
    protected RentalScheduleModel $rentalScheduleModel;
    protected FingerprintModel $fingerprintModel;
    protected NotificationModel $notificationModel;

    public function __construct(
        ?BookingModel $bookingModel = null,
        ?RentalScheduleModel $rentalScheduleModel = null,
        ?FingerprintModel $fingerprintModel = null,
        ?NotificationModel $notificationModel = null
    ) {
        $this->bookingModel = $bookingModel ?? new BookingModel();
        $this->rentalScheduleModel = $rentalScheduleModel ?? new RentalScheduleModel();
        $this->fingerprintModel = $fingerprintModel ?? new FingerprintModel();
        $this->notificationModel = $notificationModel ?? new NotificationModel();
    }

    public function syncForTenantEmail(string $tenantEmail): array
    {
        $tenantEmail = trim($tenantEmail);
        if ($tenantEmail === '') {
            return $this->emptySummary();
        }

        return $this->sync($tenantEmail);
    }

    public function isTenantOverdueForAccessLock(int $tenantId): bool
    {
        if ($tenantId <= 0) {
            return false;
        }

        $overdueInfo = $this->findOverdueInfo($tenantId);
        return !empty($overdueInfo['should_lock']);
    }

    public function sync(?string $tenantEmail = null): array
    {
        $summary = $this->emptySummary();
        $rawTenantEmail = trim((string) $tenantEmail);
        $normalizedTenantEmail = strtolower($rawTenantEmail);
        $bookings = $this->getAccessManagedBookings($normalizedTenantEmail, $rawTenantEmail);

        $state = $this->loadState();
        $stateChanged = false;

        foreach ($bookings as $booking) {
            $bookingId = (int) ($booking['id'] ?? 0);
            if ($bookingId <= 0) {
                continue;
            }

            $summary['processed']++;

            $tenantKey = (string) $bookingId;
            $stateRow = isset($state[$tenantKey]) && is_array($state[$tenantKey])
                ? $state[$tenantKey]
                : [];
            $stateReason = (string) ($stateRow['reason'] ?? '');
            $isLockedByOverduePolicy = $stateReason === self::POLICY_REASON_OVERDUE;
            $isLockedByContractPolicy = $stateReason === self::POLICY_REASON_CONTRACT_ENDED;

            $contractInfo = $this->findContractEndInfo($booking);
            if (!empty($contractInfo['should_lock'])) {
                $cycleToken = trim((string) ($stateRow['cycle_token'] ?? ''));
                if ($cycleToken === '') {
                    $cycleToken = date('YmdHis');
                }

                $lockResult = $this->applyContractEndLock($booking, $contractInfo, $cycleToken, !$isLockedByContractPolicy);

                $state[$tenantKey] = [
                    'tenant_id' => $bookingId,
                    'booking_id' => $bookingId,
                    'reason' => self::POLICY_REASON_CONTRACT_ENDED,
                    'locked_at' => $isLockedByContractPolicy
                        ? (string) ($stateRow['locked_at'] ?? date('Y-m-d H:i:s'))
                        : date('Y-m-d H:i:s'),
                    'cycle_token' => $cycleToken,
                    'trigger_schedule_id' => 0,
                    'trigger_due_date' => '',
                    'trigger_end_date' => (string) ($contractInfo['end_date'] ?? ''),
                    'last_synced_at' => date('Y-m-d H:i:s'),
                ];
                $stateChanged = true;

                if (!$isLockedByContractPolicy) {
                    $summary['locked']++;
                    $summary['locked_contract_end']++;
                }

                if (!empty($lockResult['errors'])) {
                    $summary['errors'] = array_merge($summary['errors'], $lockResult['errors']);
                }

                continue;
            }

            $overdueInfo = $this->findOverdueInfo($bookingId);
            if (!empty($overdueInfo['should_lock'])) {
                $cycleToken = trim((string) ($stateRow['cycle_token'] ?? ''));
                if ($cycleToken === '') {
                    $cycleToken = date('YmdHis');
                }

                $lockResult = $this->applyOverdueLock($booking, $overdueInfo, $cycleToken, !$isLockedByOverduePolicy);

                $state[$tenantKey] = [
                    'tenant_id' => $bookingId,
                    'booking_id' => $bookingId,
                    'reason' => self::POLICY_REASON_OVERDUE,
                    'locked_at' => $isLockedByOverduePolicy
                        ? (string) ($stateRow['locked_at'] ?? date('Y-m-d H:i:s'))
                        : date('Y-m-d H:i:s'),
                    'cycle_token' => $cycleToken,
                    'trigger_schedule_id' => (int) ($overdueInfo['schedule_id'] ?? 0),
                    'trigger_due_date' => (string) ($overdueInfo['due_date'] ?? ''),
                    'trigger_end_date' => '',
                    'last_synced_at' => date('Y-m-d H:i:s'),
                ];
                $stateChanged = true;

                if (!$isLockedByOverduePolicy) {
                    $summary['locked']++;
                    $summary['locked_overdue']++;
                }

                if (!empty($lockResult['errors'])) {
                    $summary['errors'] = array_merge($summary['errors'], $lockResult['errors']);
                }

                continue;
            }

            if ($isLockedByOverduePolicy) {
                $unlockResult = $this->applyOverdueUnlock($booking, $stateRow);
                unset($state[$tenantKey]);
                $stateChanged = true;
                $summary['unlocked']++;
                $summary['unlocked_overdue']++;

                if (!empty($unlockResult['errors'])) {
                    $summary['errors'] = array_merge($summary['errors'], $unlockResult['errors']);
                }

                continue;
            }

            if ($isLockedByContractPolicy) {
                $unlockResult = $this->applyContractEndUnlock($booking, $stateRow);
                unset($state[$tenantKey]);
                $stateChanged = true;
                $summary['unlocked']++;
                $summary['unlocked_contract_end']++;

                if (!empty($unlockResult['errors'])) {
                    $summary['errors'] = array_merge($summary['errors'], $unlockResult['errors']);
                }
            }
        }

        if ($normalizedTenantEmail === '' && $this->cleanupStaleState($state)) {
            $stateChanged = true;
        }

        if ($stateChanged) {
            $this->saveState($state);
        }

        if (!empty($summary['errors'])) {
            $summary['errors'] = array_values(array_unique($summary['errors']));
        }

        return $summary;
    }

    private function emptySummary(): array
    {
        return [
            'processed' => 0,
            'locked' => 0,
            'unlocked' => 0,
            'locked_overdue' => 0,
            'locked_contract_end' => 0,
            'unlocked_overdue' => 0,
            'unlocked_contract_end' => 0,
            'errors' => [],
        ];
    }

    private function getAccessManagedBookings(string $normalizedTenantEmail = '', string $rawTenantEmail = ''): array
    {
        $builder = $this->bookingModel
            ->whereIn('status', ['approved', 'completed']);

        $normalizedTenantEmail = strtolower(trim($normalizedTenantEmail));
        $rawTenantEmail = trim($rawTenantEmail);

        if ($normalizedTenantEmail !== '' || $rawTenantEmail !== '') {
            $emailCandidates = [];
            if ($rawTenantEmail !== '') {
                $emailCandidates[$rawTenantEmail] = true;
                $emailCandidates[strtolower($rawTenantEmail)] = true;
            }
            if ($normalizedTenantEmail !== '') {
                $emailCandidates[$normalizedTenantEmail] = true;
            }

            $emails = array_keys($emailCandidates);
            if (count($emails) === 1) {
                $builder = $builder->where('tenant_email', $emails[0]);
            } else {
                $builder = $builder->whereIn('tenant_email', $emails);
            }
        }

        return $builder->findAll();
    }

    private function findOverdueInfo(int $bookingId): array
    {
        $thresholdDate = date('Y-m-d', strtotime('-' . self::OVERDUE_LOCK_DAYS . ' days'));

        $schedules = $this->rentalScheduleModel
            ->where('booking_id', $bookingId)
            ->where('month_number >', 0)
            ->orderBy('due_date', 'ASC')
            ->findAll();

        foreach ($schedules as $schedule) {
            $status = strtolower(trim((string) ($schedule['status'] ?? 'pending')));
            if (in_array($status, ['paid', 'pending_verification', 'cancelled'], true)) {
                continue;
            }

            $dueDate = $this->normalizeDate((string) ($schedule['due_date'] ?? ''));
            if ($dueDate === '') {
                continue;
            }

            if ($dueDate > $thresholdDate) {
                continue;
            }

            $daysOverdue = max(0, (int) floor((strtotime(date('Y-m-d')) - strtotime($dueDate)) / 86400));

            return [
                'should_lock' => true,
                'schedule_id' => (int) ($schedule['id'] ?? 0),
                'due_date' => $dueDate,
                'days_overdue' => $daysOverdue,
            ];
        }

        return [
            'should_lock' => false,
            'schedule_id' => 0,
            'due_date' => '',
            'days_overdue' => 0,
        ];
    }

    private function findContractEndInfo(array $booking): array
    {
        $status = strtolower(trim((string) ($booking['status'] ?? '')));
        if ($status === 'completed') {
            $rentEndDate = $this->normalizeDate((string) ($booking['rent_end_date'] ?? ''));
            $daysSinceEnd = 0;
            if ($rentEndDate !== '') {
                $today = date('Y-m-d');
                $daysSinceEnd = max(0, (int) floor((strtotime($today) - strtotime($rentEndDate)) / 86400));
            }

            return [
                'should_lock' => true,
                'end_date' => $rentEndDate,
                'days_since_end' => $daysSinceEnd,
            ];
        }

        $rentEndDate = $this->normalizeDate((string) ($booking['rent_end_date'] ?? ''));
        if ($rentEndDate === '') {
            return [
                'should_lock' => false,
                'end_date' => '',
                'days_since_end' => 0,
            ];
        }

        $today = date('Y-m-d');
        if ($rentEndDate > $today) {
            return [
                'should_lock' => false,
                'end_date' => $rentEndDate,
                'days_since_end' => 0,
            ];
        }

        if ($rentEndDate === $today) {
            $bookingId = (int) ($booking['id'] ?? 0);
            if (!$this->areAllSchedulesPaidForBooking($bookingId)) {
                return [
                    'should_lock' => false,
                    'end_date' => $rentEndDate,
                    'days_since_end' => 0,
                ];
            }
        }

        $daysSinceEnd = max(0, (int) floor((strtotime($today) - strtotime($rentEndDate)) / 86400));

        return [
            'should_lock' => true,
            'end_date' => $rentEndDate,
            'days_since_end' => $daysSinceEnd,
        ];
    }

    private function areAllSchedulesPaidForBooking(int $bookingId): bool
    {
        if ($bookingId <= 0) {
            return false;
        }

        $schedules = $this->rentalScheduleModel
            ->where('booking_id', $bookingId)
            ->findAll();

        if (empty($schedules)) {
            return false;
        }

        foreach ($schedules as $schedule) {
            $status = strtolower(trim((string) ($schedule['status'] ?? 'pending')));
            if ($status !== 'paid') {
                return false;
            }
        }

        return true;
    }

    private function applyOverdueLock(array $booking, array $overdueInfo, string $cycleToken, bool $sendNotification): array
    {
        $errors = [];
        $tenantId = (int) ($booking['id'] ?? 0);

        if ($tenantId <= 0) {
            return ['errors' => ['Missing tenant ID while applying overdue lock.']];
        }

        $manualFingerprintOverride = fingerprint_is_tenant_overdue_manual_enabled($tenantId);
        if ($manualFingerprintOverride) {
            // Staff/admin can explicitly keep fingerprint access enabled while overdue is active.
            if (!fingerprint_set_tenant_access_enabled($tenantId, true)) {
                $errors[] = 'Failed to keep fingerprint enable state for overdue override for tenant ' . $tenantId . '.';
            }
        } else {
            if (!fingerprint_set_tenant_access_enabled($tenantId, false)) {
                $errors[] = 'Failed to persist fingerprint disable state for tenant ' . $tenantId . '.';
            }
        }

        if (!pin_set_tenant_access_enabled($tenantId, false)) {
            $errors[] = 'Failed to persist PIN disable state for tenant ' . $tenantId . '.';
        }

        if (!$manualFingerprintOverride) {
            $fingerprintSync = $this->syncFingerprintDevice($tenantId, false);
            if (!empty($fingerprintSync['errors'])) {
                $errors = array_merge($errors, $fingerprintSync['errors']);
            }
        }

        $pinDisableResult = $this->syncPinDeleteDevice($tenantId);
        if (empty($pinDisableResult['ok'])) {
            $errors[] = $pinDisableResult['error'];
        }

        if ($sendNotification) {
            $this->createOverdueLockNotification($booking, $overdueInfo, $cycleToken);
        }

        if (!empty($errors)) {
            log_message('warning', 'Overdue access lock sync issues for tenant ' . $tenantId . ': ' . implode(' | ', $errors));
        }

        return ['errors' => $errors];
    }

    private function applyOverdueUnlock(array $booking, array $stateRow): array
    {
        $errors = [];
        $tenantId = (int) ($booking['id'] ?? 0);

        if ($tenantId <= 0) {
            return ['errors' => ['Missing tenant ID while applying overdue unlock.']];
        }

        if (!fingerprint_set_tenant_access_enabled($tenantId, true)) {
            $errors[] = 'Failed to persist fingerprint enable state for tenant ' . $tenantId . '.';
        }

        if (!pin_set_tenant_access_enabled($tenantId, true)) {
            $errors[] = 'Failed to persist PIN enable state for tenant ' . $tenantId . '.';
        }

        if (!fingerprint_set_tenant_overdue_manual_enabled($tenantId, false)) {
            $errors[] = 'Failed to clear overdue fingerprint override for tenant ' . $tenantId . '.';
        }

        $fingerprintSync = $this->syncFingerprintDevice($tenantId, true);
        if (!empty($fingerprintSync['errors'])) {
            $errors = array_merge($errors, $fingerprintSync['errors']);
        }

        $pinEnableResult = $this->syncPinRegisterDevice($tenantId, $booking);
        if (!empty($pinEnableResult['errors'])) {
            $errors = array_merge($errors, $pinEnableResult['errors']);
        }

        $cycleToken = trim((string) ($stateRow['cycle_token'] ?? ''));
        if ($cycleToken === '') {
            $cycleToken = date('YmdHis');
        }

        $this->createOverdueUnlockNotification($booking, $cycleToken);

        if (!empty($errors)) {
            log_message('warning', 'Overdue access unlock sync issues for tenant ' . $tenantId . ': ' . implode(' | ', $errors));
        }

        return ['errors' => $errors];
    }

    private function applyContractEndLock(array $booking, array $contractInfo, string $cycleToken, bool $sendNotification): array
    {
        $errors = [];
        $tenantId = (int) ($booking['id'] ?? 0);

        if ($tenantId <= 0) {
            return ['errors' => ['Missing tenant ID while applying contract-end lock.']];
        }

        if (!fingerprint_set_tenant_overdue_manual_enabled($tenantId, false)) {
            $errors[] = 'Failed to clear overdue fingerprint override while applying contract-end lock for tenant ' . $tenantId . '.';
        }

        if (!fingerprint_set_tenant_access_enabled($tenantId, false)) {
            $errors[] = 'Failed to persist fingerprint disable state for tenant ' . $tenantId . '.';
        }

        if (!pin_set_tenant_access_enabled($tenantId, false)) {
            $errors[] = 'Failed to persist PIN disable state for tenant ' . $tenantId . '.';
        }

        $fingerprintSync = $this->syncFingerprintDevice($tenantId, false);
        if (!empty($fingerprintSync['errors'])) {
            $errors = array_merge($errors, $fingerprintSync['errors']);
        }

        $pinDisableResult = $this->syncPinDeleteDevice($tenantId);
        if (empty($pinDisableResult['ok'])) {
            $errors[] = $pinDisableResult['error'];
        }

        if ($sendNotification) {
            $this->createContractEndLockNotification($booking, $contractInfo, $cycleToken);
        }

        if (!empty($errors)) {
            log_message('warning', 'Contract-end access lock sync issues for tenant ' . $tenantId . ': ' . implode(' | ', $errors));
        }

        return ['errors' => $errors];
    }

    private function applyContractEndUnlock(array $booking, array $stateRow): array
    {
        $errors = [];
        $tenantId = (int) ($booking['id'] ?? 0);

        if ($tenantId <= 0) {
            return ['errors' => ['Missing tenant ID while applying contract-end unlock.']];
        }

        if (!fingerprint_set_tenant_access_enabled($tenantId, true)) {
            $errors[] = 'Failed to persist fingerprint enable state for tenant ' . $tenantId . '.';
        }

        if (!pin_set_tenant_access_enabled($tenantId, true)) {
            $errors[] = 'Failed to persist PIN enable state for tenant ' . $tenantId . '.';
        }

        $fingerprintSync = $this->syncFingerprintDevice($tenantId, true);
        if (!empty($fingerprintSync['errors'])) {
            $errors = array_merge($errors, $fingerprintSync['errors']);
        }

        $pinEnableResult = $this->syncPinRegisterDevice($tenantId, $booking);
        if (!empty($pinEnableResult['errors'])) {
            $errors = array_merge($errors, $pinEnableResult['errors']);
        }

        $cycleToken = trim((string) ($stateRow['cycle_token'] ?? ''));
        if ($cycleToken === '') {
            $cycleToken = date('YmdHis');
        }

        $this->createContractEndUnlockNotification($booking, $cycleToken);

        if (!empty($errors)) {
            log_message('warning', 'Contract-end access unlock sync issues for tenant ' . $tenantId . ': ' . implode(' | ', $errors));
        }

        return ['errors' => $errors];
    }

    private function syncFingerprintDevice(int $tenantId, bool $enabled): array
    {
        $errors = [];

        $fingerprintRows = $this->fingerprintModel->getAllByTenantId($tenantId);
        if (empty($fingerprintRows)) {
            return ['errors' => []];
        }

        $fingerprintIds = [];
        foreach ($fingerprintRows as $row) {
            $fingerprintId = (int) ($row['fingerprint_id'] ?? 0);
            if ($fingerprintId > 0) {
                $fingerprintIds[$fingerprintId] = true;
            }
        }

        foreach (array_keys($fingerprintIds) as $fingerprintId) {
            $result = $this->postToEsp32(
                $enabled ? 'enable-fingerprint' : 'disable-fingerprint',
                [
                    'tenant_id' => $tenantId,
                    'fingerprint_id' => (int) $fingerprintId,
                    'enabled' => $enabled,
                ]
            );

            if (empty($result['ok'])) {
                $action = $enabled ? 'enable' : 'disable';
                $errors[] = $this->buildHttpError(
                    'Failed to ' . $action . ' fingerprint ID ' . (int) $fingerprintId . ' for tenant ' . $tenantId,
                    $result
                );
            }
        }

        return ['errors' => $errors];
    }

    private function syncPinDeleteDevice(int $tenantId): array
    {
        $result = $this->postToEsp32('delete-pin', ['tenant_id' => $tenantId]);
        if (!empty($result['ok'])) {
            return ['ok' => true, 'error' => ''];
        }

        return [
            'ok' => false,
            'error' => $this->buildHttpError('Failed to disable PIN access for tenant ' . $tenantId, $result),
        ];
    }

    private function syncPinRegisterDevice(int $tenantId, array $booking): array
    {
        $errors = [];
        $pinRows = $this->loadPinRowsByTenantId($tenantId);

        if (empty($pinRows)) {
            return ['errors' => []];
        }

        $fallbackPadId = trim((string) ($booking['pad_id'] ?? ''));
        $fallbackTenantName = trim((string) ($booking['tenant_name'] ?? 'Tenant'));

        foreach ($pinRows as $pinRow) {
            $pinValue = trim((string) ($pinRow['pin'] ?? ''));
            $padId = trim((string) ($pinRow['pad_id'] ?? $fallbackPadId));

            if ($pinValue === '') {
                $errors[] = 'Skipped PIN restore for tenant ' . $tenantId . ' because stored PIN is empty.';
                continue;
            }

            if ($padId === '') {
                $errors[] = 'Skipped PIN restore for tenant ' . $tenantId . ' because pad_id is missing.';
                continue;
            }

            $tenantName = trim((string) ($pinRow['tenant_name'] ?? $fallbackTenantName));

            $result = $this->postToEsp32('register-pin', [
                'tenant_id' => $tenantId,
                'tenant_name' => $tenantName,
                'pad_id' => $padId,
                'pin' => $pinValue,
            ]);

            if (empty($result['ok'])) {
                $errors[] = $this->buildHttpError(
                    'Failed to restore PIN access for tenant ' . $tenantId . ' (pad ' . $padId . ')',
                    $result
                );
            }
        }

        return ['errors' => $errors];
    }

    private function loadPinRowsByTenantId(int $tenantId): array
    {
        $pinsFile = WRITEPATH . 'data/pins.json';
        if (!is_file($pinsFile)) {
            return [];
        }

        $content = file_get_contents($pinsFile);
        $decoded = json_decode((string) $content, true);

        if (!is_array($decoded)) {
            return [];
        }

        $rows = [];
        foreach ($decoded as $row) {
            if (!is_array($row)) {
                continue;
            }

            if (!$this->rowMatchesTenantId($row['tenant_id'] ?? '', $tenantId)) {
                continue;
            }

            $rows[] = $row;
        }

        return $rows;
    }

    private function rowMatchesTenantId($rawTenantId, int $tenantId): bool
    {
        $tenantIdText = trim((string) $rawTenantId);
        if ($tenantIdText === '') {
            return false;
        }

        if (ctype_digit($tenantIdText)) {
            return (int) $tenantIdText === $tenantId;
        }

        return $tenantIdText === (string) $tenantId;
    }

    private function createOverdueLockNotification(array $booking, array $overdueInfo, string $cycleToken): void
    {
        $bookingId = (int) ($booking['id'] ?? 0);
        if ($bookingId <= 0) {
            return;
        }

        $payload = $this->buildTenantNotificationPayload(
            $booking,
            'Fingerprint and PIN Access Disabled',
            'Door fingerprint and PIN access for Pad ' . $this->resolvePadLabel($booking) . ' was disabled because your rent is overdue by at least '
                . self::OVERDUE_LOCK_DAYS . ' days (due date ' . $this->formatDateLabel((string) ($overdueInfo['due_date'] ?? '')) . '). Pay your overdue balance to automatically restore access.',
            'warning'
        );

        if ($payload === null) {
            return;
        }

        $this->notificationModel->createUnique(
            'overdue-access:' . $bookingId . ':disabled:' . $cycleToken,
            $payload
        );
    }

    private function createOverdueUnlockNotification(array $booking, string $cycleToken): void
    {
        $bookingId = (int) ($booking['id'] ?? 0);
        if ($bookingId <= 0) {
            return;
        }

        $payload = $this->buildTenantNotificationPayload(
            $booking,
            'Fingerprint and PIN Access Restored',
            'Door fingerprint and PIN access for Pad ' . $this->resolvePadLabel($booking) . ' is enabled again after payment confirmation.',
            'success'
        );

        if ($payload === null) {
            return;
        }

        $this->notificationModel->createUnique(
            'overdue-access:' . $bookingId . ':enabled:' . $cycleToken,
            $payload
        );
    }

    private function createContractEndLockNotification(array $booking, array $contractInfo, string $cycleToken): void
    {
        $bookingId = (int) ($booking['id'] ?? 0);
        if ($bookingId <= 0) {
            return;
        }

        $payload = $this->buildTenantNotificationPayload(
            $booking,
            'Fingerprint and PIN Access Disabled',
            'Door fingerprint and PIN access for Pad ' . $this->resolvePadLabel($booking)
                . ' was disabled because your rental period ended on '
                . $this->formatDateLabel((string) ($contractInfo['end_date'] ?? ''))
                . '. Contact management if your contract has been renewed.',
            'warning'
        );

        if ($payload === null) {
            return;
        }

        $this->notificationModel->createUnique(
            'contract-access:' . $bookingId . ':disabled:' . $cycleToken,
            $payload
        );
    }

    private function createContractEndUnlockNotification(array $booking, string $cycleToken): void
    {
        $bookingId = (int) ($booking['id'] ?? 0);
        if ($bookingId <= 0) {
            return;
        }

        $payload = $this->buildTenantNotificationPayload(
            $booking,
            'Fingerprint and PIN Access Restored',
            'Door fingerprint and PIN access for Pad ' . $this->resolvePadLabel($booking)
                . ' is enabled again because your rental period is active.',
            'success'
        );

        if ($payload === null) {
            return;
        }

        $this->notificationModel->createUnique(
            'contract-access:' . $bookingId . ':enabled:' . $cycleToken,
            $payload
        );
    }

    private function buildTenantNotificationPayload(array $booking, string $title, string $message, string $type): ?array
    {
        $tenantEmail = strtolower(trim((string) ($booking['tenant_email'] ?? '')));
        $tenantUserId = (int) ($booking['user_id'] ?? 0);

        if ($tenantEmail === '' && $tenantUserId <= 0) {
            return null;
        }

        $payload = [
            'title' => $title,
            'message' => $message,
            'type' => $type,
            'recipient_role' => 'tenant',
            'booking_id' => (int) ($booking['id'] ?? 0),
            'pad_id' => $this->resolvePadLabel($booking),
        ];

        if ($tenantEmail !== '') {
            $payload['recipient_email'] = $tenantEmail;
        }

        if ($tenantUserId > 0) {
            $payload['recipient_user_id'] = $tenantUserId;
        }

        return $payload;
    }

    private function resolvePadLabel(array $booking): string
    {
        $pad = trim((string) ($booking['pad_id'] ?? ''));
        return $pad !== '' ? $pad : '-';
    }

    private function formatDateLabel(string $date): string
    {
        $normalized = $this->normalizeDate($date);
        if ($normalized === '') {
            return 'unknown';
        }

        return date('M d, Y', strtotime($normalized));
    }

    private function normalizeDate(string $rawDate): string
    {
        $rawDate = trim($rawDate);
        if ($rawDate === '') {
            return '';
        }

        $timestamp = strtotime($rawDate);
        if ($timestamp === false) {
            return '';
        }

        return date('Y-m-d', $timestamp);
    }

    private function postToEsp32(string $endpoint, array $payload): array
    {
        $endpoint = ltrim($endpoint, '/');
        $candidateUrls = $this->getEsp32EndpointCandidates($endpoint);

        $lastResult = [
            'ok' => false,
            'http_code' => 0,
            'error' => 'No ESP32 endpoint candidates available.',
            'response' => '',
            'url' => '',
        ];

        foreach ($candidateUrls as $url) {
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
            curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 3);
            curl_setopt($ch, CURLOPT_TIMEOUT, 6);

            $response = curl_exec($ch);
            $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $error = curl_error($ch);
            curl_close($ch);

            $ok = $error === '' && $httpCode >= 200 && $httpCode < 300;

            $result = [
                'ok' => $ok,
                'http_code' => $httpCode,
                'error' => $error,
                'response' => is_string($response) ? $response : '',
                'url' => $url,
            ];

            if ($ok) {
                return $result;
            }

            $lastResult = $result;
        }

        return $lastResult;
    }

    private function getEsp32EndpointCandidates(string $endpoint): array
    {
        $candidates = [];
        $endpoint = ltrim($endpoint, '/');

        $this->appendEsp32CandidateUrl($candidates, esp32_base_url(), $endpoint);

        $requestIp = $this->resolveRequestIpCandidate();
        if ($requestIp !== '') {
            $this->appendEsp32CandidateUrl($candidates, 'http://' . $requestIp, $endpoint);
        }

        $configuredBaseUrl = trim((string) (env('ESP32_BASE_URL') ?: ''));
        if ($configuredBaseUrl !== '') {
            $this->appendEsp32CandidateUrl($candidates, $configuredBaseUrl, $endpoint);
        }

        $this->appendEsp32CandidateUrl($candidates, 'http://10.33.218.223', $endpoint);

        return $candidates;
    }

    private function appendEsp32CandidateUrl(array &$candidates, string $baseUrl, string $endpoint): void
    {
        $baseUrl = rtrim(trim($baseUrl), '/');
        if ($baseUrl === '') {
            return;
        }

        if (!preg_match('/^https?:\/\//i', $baseUrl)) {
            return;
        }

        $url = $baseUrl . '/' . ltrim($endpoint, '/');

        foreach ($candidates as $existing) {
            if (strcasecmp($existing, $url) === 0) {
                return;
            }
        }

        $candidates[] = $url;
    }

    private function resolveRequestIpCandidate(): string
    {
        try {
            $request = service('request');
        } catch (\Throwable $e) {
            return '';
        }

        if (!is_object($request) || !method_exists($request, 'getIPAddress')) {
            return '';
        }

        $ipAddress = trim((string) $request->getIPAddress());
        if ($ipAddress === '' || $ipAddress === '127.0.0.1' || $ipAddress === '0.0.0.0') {
            return '';
        }

        if (!filter_var($ipAddress, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
            return '';
        }

        return $ipAddress;
    }

    private function buildHttpError(string $prefix, array $httpResult): string
    {
        $attemptedUrl = trim((string) ($httpResult['url'] ?? ''));
        $urlLabel = $attemptedUrl !== '' ? (' [' . $attemptedUrl . ']') : '';

        $error = trim((string) ($httpResult['error'] ?? ''));
        if ($error !== '') {
            return $prefix . $urlLabel . ': ' . $error;
        }

        $response = trim((string) ($httpResult['response'] ?? ''));
        if ($response !== '') {
            $decoded = json_decode($response, true);
            if (is_array($decoded)) {
                $deviceMessage = trim((string) ($decoded['error'] ?? ($decoded['message'] ?? '')));
                if ($deviceMessage !== '') {
                    return $prefix . $urlLabel . ': ' . $deviceMessage;
                }
            }
        }

        $httpCode = (int) ($httpResult['http_code'] ?? 0);
        if ($httpCode > 0) {
            return $prefix . $urlLabel . ': HTTP ' . $httpCode;
        }

        return $prefix . $urlLabel . ': unknown communication error.';
    }

    private function getStateStoragePath(): string
    {
        return WRITEPATH . 'data/overdue_access_state.json';
    }

    private function loadState(): array
    {
        $path = $this->getStateStoragePath();
        if (!is_file($path)) {
            return [];
        }

        $content = file_get_contents($path);
        if (!is_string($content) || trim($content) === '') {
            return [];
        }

        $decoded = json_decode($content, true);
        if (!is_array($decoded)) {
            return [];
        }

        $normalized = [];
        foreach ($decoded as $tenantId => $row) {
            $tenantKey = trim((string) $tenantId);
            if ($tenantKey === '' || !ctype_digit($tenantKey) || !is_array($row)) {
                continue;
            }

            $normalized[$tenantKey] = $row;
        }

        return $normalized;
    }

    private function saveState(array $state): bool
    {
        $path = $this->getStateStoragePath();
        $dir = dirname($path);

        if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir)) {
            return false;
        }

        $normalized = [];
        foreach ($state as $tenantId => $row) {
            $tenantKey = trim((string) $tenantId);
            if ($tenantKey === '' || !ctype_digit($tenantKey)) {
                continue;
            }

            $normalized[$tenantKey] = is_array($row) ? $row : [];
        }

        return file_put_contents($path, json_encode($normalized, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)) !== false;
    }

    private function cleanupStaleState(array &$state): bool
    {
        $changed = false;
        $managedReasons = [
            self::POLICY_REASON_OVERDUE => true,
            self::POLICY_REASON_CONTRACT_ENDED => true,
        ];

        foreach ($state as $tenantKey => $row) {
            if (!is_array($row)) {
                continue;
            }

            $reason = (string) ($row['reason'] ?? '');
            if (!isset($managedReasons[$reason])) {
                continue;
            }

            $bookingId = (int) ($row['booking_id'] ?? $tenantKey);
            if ($bookingId <= 0) {
                unset($state[$tenantKey]);
                $changed = true;
                continue;
            }

            $booking = $this->bookingModel
                ->where('id', $bookingId)
                ->whereIn('status', ['approved', 'completed'])
                ->first();

            if (empty($booking)) {
                unset($state[$tenantKey]);
                $changed = true;
            }
        }

        return $changed;
    }
}
