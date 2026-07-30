<?php

namespace App\Controllers;

use App\Libraries\OverdueAccessService;
use App\Models\BookingModel;
use App\Models\VisitModel;
use App\Models\AccessLogModel;
use App\Models\PadModel;
use App\Models\PadsModel;
use App\Models\CaretakerModel;
use App\Models\FingerprintModel;
use App\Models\RentalScheduleModel;
use App\Models\NotificationModel;

class Staff extends BaseController
{
    protected $bookingModel;
    protected $visitModel;
    protected $accessLogModel;
    protected $padModel;
    protected $padsModel;
    protected $caretakerModel;
    protected $fingerprintModel;
    protected $rentalScheduleModel;
    protected $notificationModel;
    protected $overdueAccessService;
    protected ?int $resolvedCaretakerId = null;
    protected bool $resolvedCaretakerIdLoaded = false;
    protected bool $hasProcessedPayOnArrivalNoShows = false;
    protected ?array $bookingColumns = null;

    public function __construct()
    {
        $this->bookingModel = new BookingModel();
        $this->visitModel = new VisitModel();
        $this->accessLogModel = new AccessLogModel();
        $this->padModel = new PadModel();
        $this->padsModel = new PadsModel();
        $this->caretakerModel = new CaretakerModel();
        $this->fingerprintModel = new FingerprintModel();
        $this->rentalScheduleModel = new RentalScheduleModel();
        $this->notificationModel = new NotificationModel();
        $this->overdueAccessService = new OverdueAccessService();
    }

    private function getResolvedCaretakerId(): ?int
    {
        if ($this->resolvedCaretakerIdLoaded) {
            return $this->resolvedCaretakerId > 0 ? $this->resolvedCaretakerId : null;
        }

        $session = session();
        $sessionUserId = (int) ($session->get('user_id') ?? 0);
        $sessionUserType = strtolower(trim((string) ($session->get('user_type') ?? '')));
        $sessionUserRole = strtolower(trim((string) ($session->get('user_role') ?? '')));

        $resolvedId = 0;

        if ($sessionUserType === 'caretaker' && $sessionUserId > 0) {
            $caretaker = $this->caretakerModel->find($sessionUserId);
            if (!empty($caretaker)) {
                $resolvedId = $sessionUserId;
            }
        }

        if ($resolvedId <= 0 && $sessionUserRole === 'staff') {
            $sessionEmail = trim((string) ($session->get('user_email') ?? ''));
            if ($sessionEmail !== '') {
                $caretaker = $this->caretakerModel->getCaretakerByEmail($sessionEmail);
                if (!empty($caretaker['id'])) {
                    $resolvedId = (int) $caretaker['id'];

                    if ($resolvedId > 0 && $sessionUserType !== 'caretaker') {
                        // Normalize legacy/misclassified sessions so caretaker scope is consistently enforced.
                        $session->set([
                            'user_id' => $resolvedId,
                            'user_type' => 'caretaker',
                        ]);
                    }
                }
            }
        }

        $this->resolvedCaretakerId = $resolvedId > 0 ? $resolvedId : null;
        $this->resolvedCaretakerIdLoaded = true;

        return $this->resolvedCaretakerId;
    }

    private function isCaretakerUser(): bool
    {
        return $this->getResolvedCaretakerId() !== null;
    }

    private function getAssignedPadCodes(): array
    {
        $caretakerId = $this->getResolvedCaretakerId();
        if ($caretakerId === null) {
            return [];
        }

        $assignedPads = $this->padModel->getPadsByCaretaker($caretakerId);
        $codes = [];

        foreach ($assignedPads as $pad) {
            $code = trim((string) ($pad['pad_code'] ?? ''));
            if ($code !== '') {
                $codes[] = $code;
            }
        }

        return array_values(array_unique($codes));
    }

    private function getAssignedPadIds(): array
    {
        $caretakerId = $this->getResolvedCaretakerId();
        if ($caretakerId === null) {
            return [];
        }

        $assignedPads = $this->padModel->getPadsByCaretaker($caretakerId);
        $ids = [];

        foreach ($assignedPads as $pad) {
            if (isset($pad['id']) && $pad['id'] !== null && $pad['id'] !== '') {
                $ids[] = (string) $pad['id'];
            }
        }

        return array_values(array_unique($ids));
    }

    private function getPadScopeVariants($padValue): array
    {
        $value = trim((string) $padValue);
        if ($value === '') {
            return [];
        }

        $variants = [];
        $variants[$value] = true;

        $upperValue = strtoupper($value);
        $variants[$upperValue] = true;

        // Support values stored as "Pad A1" as well as plain "A1".
        $noPadPrefix = preg_replace('/^PAD\s+/i', '', $value);
        $noPadPrefix = trim((string) $noPadPrefix);
        if ($noPadPrefix !== '') {
            $variants[$noPadPrefix] = true;
            $variants[strtoupper($noPadPrefix)] = true;

            // Normalize numeric pad identifiers (e.g. 001, 01, 1).
            if (ctype_digit($noPadPrefix)) {
                $numeric = (string) ((int) $noPadPrefix);
                $variants[$numeric] = true;
                $variants[str_pad($numeric, 2, '0', STR_PAD_LEFT)] = true;
                $variants[str_pad($numeric, 3, '0', STR_PAD_LEFT)] = true;
            }
        }

        return array_keys($variants);
    }

    private function getAssignedPadScopeValues(): array
    {
        $caretakerId = $this->getResolvedCaretakerId();
        if ($caretakerId === null) {
            return [];
        }

        $assignedPads = $this->padModel->getPadsByCaretaker($caretakerId);
        $scopeValues = [];

        foreach ($assignedPads as $pad) {
            $code = trim((string) ($pad['pad_code'] ?? ''));
            foreach ($this->getPadScopeVariants($code) as $variant) {
                $scopeValues[$variant] = true;
            }

            // Only include numeric id variants when they don't collide with a different pad_code.
            if (!$this->shouldIncludeNumericPadIdVariant($pad)) {
                continue;
            }

            $id = trim((string) ($pad['id'] ?? ''));
            foreach ($this->getPadScopeVariants($id) as $variant) {
                $scopeValues[$variant] = true;
            }
        }

        return array_keys($scopeValues);
    }

    private function canAccessPad($padId): bool
    {
        if (!$this->isCaretakerUser()) {
            return true;
        }

        $padValue = trim((string) $padId);
        if ($padValue === '') {
            return false;
        }

        $assignedScopeValues = $this->getAssignedPadScopeValues();
        if (empty($assignedScopeValues)) {
            return false;
        }

        foreach ($this->getPadScopeVariants($padValue) as $variant) {
            if (in_array($variant, $assignedScopeValues, true)) {
                return true;
            }
        }

        return false;
    }

    private function getCaretakerScopeMeta(): array
    {
        if (!$this->isCaretakerUser()) {
            return [
                'isCaretakerScoped' => false,
                'assignedPadCount' => null,
            ];
        }

        $assignedPadCount = count($this->getAssignedPadIds());

        return [
            'isCaretakerScoped' => true,
            'assignedPadCount' => $assignedPadCount,
        ];
    }

    private function hasBookingColumn(string $column): bool
    {
        if ($this->bookingColumns === null) {
            $this->bookingColumns = [];
            $fields = \Config\Database::connect()->getFieldNames('bookings');
            if (is_array($fields)) {
                $this->bookingColumns = $fields;
            }
        }

        return in_array($column, $this->bookingColumns, true);
    }

    private function extractDepositForfeitReason(array $booking): string
    {
        $notes = trim((string) ($booking['deposit_return_notes'] ?? ''));
        if ($notes === '') {
            return '';
        }

        if (preg_match('/^\s*\[deposit_forfeited\]\s*(.*)$/i', $notes, $matches) !== 1) {
            return '';
        }

        $reason = trim((string) ($matches[1] ?? ''));
        return $reason !== '' ? $reason : 'No reason provided.';
    }

    private function buildDepositForfeitNotes(string $reason): string
    {
        return '[DEPOSIT_FORFEITED] ' . trim($reason);
    }

    private function getDepositReturnEligibility(array $booking, array $schedules): array
    {
        $rejectionReason = strtolower(trim((string) ($booking['rejection_reason'] ?? '')));
        if ($rejectionReason !== ''
            && (
                strpos($rejectionReason, '[early_contract_end]') !== false
                || strpos($rejectionReason, 'contract ended early') !== false
            )
        ) {
            return [
                'eligible' => false,
                'reason' => 'Security deposit cannot be returned for early-ended contracts.',
            ];
        }

        $depositForfeitReason = $this->extractDepositForfeitReason($booking);
        if ($depositForfeitReason !== '') {
            return [
                'eligible' => false,
                'reason' => 'Security deposit was marked as non-returnable. Reason: ' . $depositForfeitReason,
            ];
        }

        $depositAmount = (float) ($booking['deposit_amount'] ?? 0);
        if ($depositAmount <= 0) {
            return [
                'eligible' => false,
                'reason' => 'No security deposit recorded for this booking.',
            ];
        }

        $rentEndDateRaw = trim((string) ($booking['rent_end_date'] ?? ''));
        if ($rentEndDateRaw === '') {
            return [
                'eligible' => false,
                'reason' => 'Contract end date is missing.',
            ];
        }

        $rentEndTimestamp = strtotime($rentEndDateRaw);
        if ($rentEndTimestamp === false) {
            return [
                'eligible' => false,
                'reason' => 'Contract end date is invalid.',
            ];
        }

        $todayDate = date('Y-m-d');
        if (date('Y-m-d', $rentEndTimestamp) >= $todayDate) {
            return [
                'eligible' => false,
                'reason' => 'Contract is still active. Deposit action is available only after the full rent term is completed.',
            ];
        }

        if (empty($schedules)) {
            return [
                'eligible' => false,
                'reason' => 'No rental schedules found for this booking.',
            ];
        }

        foreach ($schedules as $schedule) {
            $scheduleStatus = strtolower(trim((string) ($schedule['status'] ?? 'pending')));
            if ($scheduleStatus !== 'paid') {
                return [
                    'eligible' => false,
                    'reason' => 'All rental months must be marked paid before deposit action.',
                ];
            }
        }

        return [
            'eligible' => true,
            'reason' => '',
        ];
    }

    private function normalizeTenantPadKey($padValue): string
    {
        $normalized = trim((string) $padValue);
        $normalized = strtoupper(trim((string) preg_replace('/^PAD\s+/i', '', $normalized)));

        if ($normalized !== '' && ctype_digit($normalized)) {
            $normalized = (string) ((int) $normalized);
        }

        return $normalized;
    }

    private function buildTenantRenewalLookupKey(array $booking): string
    {
        $padKey = $this->normalizeTenantPadKey($booking['pad_id'] ?? '');
        if ($padKey === '') {
            return '';
        }

        $userId = (int) ($booking['user_id'] ?? 0);
        if ($userId > 0) {
            return 'user:' . $userId . '|pad:' . $padKey;
        }

        $tenantEmail = strtolower(trim((string) ($booking['tenant_email'] ?? '')));
        if ($tenantEmail !== '') {
            return 'email:' . $tenantEmail . '|pad:' . $padKey;
        }

        $tenantName = strtolower(trim((string) ($booking['tenant_name'] ?? '')));
        if ($tenantName !== '') {
            return 'name:' . $tenantName . '|pad:' . $padKey;
        }

        return '';
    }

    private function parseTenantBookingTimestamp($value): int
    {
        $normalized = trim((string) $value);
        if ($normalized === '') {
            return 0;
        }

        $timestamp = strtotime($normalized);

        return $timestamp !== false ? (int) $timestamp : 0;
    }

    private function getTenantBookingStartTimestamp(array $booking): int
    {
        $startDate = trim((string) ($booking['rent_start_date'] ?? ''));
        if ($startDate === '') {
            $startDate = trim((string) ($booking['move_in_date'] ?? ''));
        }

        return $this->parseTenantBookingTimestamp($startDate);
    }

    private function getTenantBookingFreshnessTimestamp(array $booking): int
    {
        $updatedAt = trim((string) ($booking['updated_at'] ?? ''));
        if ($updatedAt !== '') {
            return $this->parseTenantBookingTimestamp($updatedAt);
        }

        return $this->parseTenantBookingTimestamp($booking['created_at'] ?? '');
    }

    private function isCurrentTenantBooking(array $booking, int $todayTimestamp): bool
    {
        $startTimestamp = $this->getTenantBookingStartTimestamp($booking);
        $endTimestamp = $this->parseTenantBookingTimestamp($booking['rent_end_date'] ?? '');

        if ($startTimestamp > 0 && $startTimestamp > $todayTimestamp) {
            return false;
        }

        if ($endTimestamp > 0 && $endTimestamp < $todayTimestamp) {
            return false;
        }

        return $startTimestamp > 0 || $endTimestamp > 0;
    }

    private function shouldReplaceTenantBookingForPad(array $candidate, array $current, int $todayTimestamp): bool
    {
        $candidateIsCurrent = $this->isCurrentTenantBooking($candidate, $todayTimestamp);
        $currentIsCurrent = $this->isCurrentTenantBooking($current, $todayTimestamp);

        if ($candidateIsCurrent !== $currentIsCurrent) {
            return $candidateIsCurrent;
        }

        $candidateIsRenewal = strtolower(trim((string) ($candidate['payment_method'] ?? ''))) === 'renewal';
        $currentIsRenewal = strtolower(trim((string) ($current['payment_method'] ?? ''))) === 'renewal';

        if ($candidateIsRenewal !== $currentIsRenewal) {
            return !$candidateIsRenewal;
        }

        $candidateStart = $this->getTenantBookingStartTimestamp($candidate);
        $currentStart = $this->getTenantBookingStartTimestamp($current);

        if ($candidateStart !== $currentStart) {
            return $candidateStart > $currentStart;
        }

        $candidateFreshness = $this->getTenantBookingFreshnessTimestamp($candidate);
        $currentFreshness = $this->getTenantBookingFreshnessTimestamp($current);

        if ($candidateFreshness !== $currentFreshness) {
            return $candidateFreshness > $currentFreshness;
        }

        return (int) ($candidate['id'] ?? 0) > (int) ($current['id'] ?? 0);
    }

    private function resolveNotificationDestinationForCaretaker(array $notification): string
    {
        $eventKey = strtolower(trim((string) ($notification['event_key'] ?? '')));
        $title = strtolower(trim((string) ($notification['title'] ?? '')));
        $message = strtolower(trim((string) ($notification['message'] ?? '')));

        if ($eventKey !== '') {
            if (strpos($eventKey, 'pad-assignment:') === 0) {
                return site_url('staff/pads');
            }

            if (strpos($eventKey, 'pad-rate-update:') === 0) {
                return site_url('staff/pads');
            }

            if (strpos($eventKey, 'booking:') === 0) {
                if (strpos($eventKey, ':auto-approved:') !== false) {
                    return site_url('staff/rentals');
                }

                if (strpos($eventKey, ':auto-no-show-rejected:') !== false) {
                    return site_url('staff/bookings');
                }

                if (strpos($eventKey, ':submitted:caretaker:') !== false) {
                    return site_url('staff/bookings');
                }

                if (strpos($eventKey, ':decision:caretaker:') !== false) {
                    return strpos($eventKey, ':approved') !== false
                        ? site_url('staff/tenants')
                        : site_url('staff/bookings');
                }

                return site_url('staff/bookings');
            }

            if (strpos($eventKey, 'schedule-payment:') === 0 || strpos($eventKey, 'manual-payment:') === 0 || strpos($eventKey, 'due-reminder:') === 0) {
                return site_url('staff/rentals');
            }
        }

        if ((strpos($title, 'assigned pad') !== false || strpos($message, 'assigned pad') !== false)
            || (strpos($title, 'pad assigned') !== false || strpos($message, 'pad assigned') !== false)
            || (strpos($title, 'admin assigned') !== false || strpos($message, 'admin assigned') !== false)) {
            return site_url('staff/pads');
        }

        if (strpos($title, 'booking') !== false || strpos($message, 'booking') !== false) {
            if (strpos($title, 'approved') !== false || strpos($message, 'approved') !== false) {
                return site_url('staff/tenants');
            }

            if (strpos($title, 'submitted') !== false
                || strpos($message, 'submitted') !== false
                || strpos($message, 'pending') !== false
                || strpos($message, 'waiting') !== false) {
                return site_url('staff/bookings');
            }

            return site_url('staff/bookings');
        }

        if (strpos($title, 'payment') !== false || strpos($message, 'payment') !== false || strpos($message, 'rent due') !== false) {
            return site_url('staff/rentals');
        }

        if (strpos($title, 'tenant') !== false || strpos($message, 'tenant') !== false) {
            return site_url('staff/tenants');
        }

        return site_url('staff/notifications');
    }

    private function mapStaffNotificationItem(array $row): array
    {
        $notificationId = (int) ($row['id'] ?? 0);
        $destinationUrl = $this->resolveNotificationDestinationForCaretaker($row);

        return [
            'id' => $notificationId,
            'title' => $row['title'] ?? 'Notification',
            'message' => $row['message'] ?? '',
            'type' => $row['type'] ?? 'info',
            'date' => $row['created_at'] ?? $row['updated_at'] ?? null,
            'event_key' => $row['event_key'] ?? '',
            'is_read' => (int) ($row['is_read'] ?? 0),
            'open_url' => $notificationId > 0
                ? site_url('staff/notifications/open/' . $notificationId)
                : $destinationUrl,
        ];
    }

    private function autoRejectNoShowPayOnArrivalBookings(): void
    {
        if ($this->hasProcessedPayOnArrivalNoShows) {
            return;
        }

        $this->hasProcessedPayOnArrivalNoShows = true;

        $today = date('Y-m-d');
        $candidates = $this->bookingModel
            ->where('status', 'approved')
            ->whereIn('payment_method', ['pay-arrival', 'cash'])
            ->groupStart()
                ->where('move_in_date <', $today)
                ->orWhere('rent_start_date <', $today)
            ->groupEnd()
            ->findAll();

        foreach ($candidates as $booking) {
            $bookingId = (int) ($booking['id'] ?? 0);
            if ($bookingId <= 0) {
                continue;
            }

            if (!$this->canAccessPad($booking['pad_id'] ?? null)) {
                continue;
            }

            $moveInDateRaw = trim((string) ($booking['move_in_date'] ?? ''));
            if ($moveInDateRaw === '') {
                $moveInDateRaw = trim((string) ($booking['rent_start_date'] ?? ''));
            }

            if ($moveInDateRaw === '') {
                continue;
            }

            $moveInTs = strtotime($moveInDateRaw);
            if ($moveInTs === false) {
                continue;
            }

            $moveInDate = date('Y-m-d', $moveInTs);
            if ($moveInDate >= $today) {
                continue;
            }

            try {
                $this->rentalScheduleModel->generateSchedules($booking);
            } catch (\Throwable $e) {
                log_message('error', 'Failed to normalize schedules before Pay on Arrival no-show check for booking #' . $bookingId . ': ' . $e->getMessage());
            }

            $moveInSchedule = $this->rentalScheduleModel
                ->where('booking_id', $bookingId)
                ->where('month_number', 0)
                ->first();

            $isSettled = false;
            if (!empty($moveInSchedule)) {
                $moveInStatus = strtolower(trim((string) ($moveInSchedule['status'] ?? 'pending')));
                $isSettled = in_array($moveInStatus, ['paid', 'pending_verification'], true);
            } else {
                $isSettled = (float) ($booking['amount_paid'] ?? 0) > 0
                    && trim((string) ($booking['last_payment_date'] ?? '')) !== '';
            }

            if ($isSettled) {
                continue;
            }

            $autoReason = '[AUTO_NO_SHOW_MOVE_IN] Pay on Arrival booking was automatically rejected because no payment was recorded by move-in date (' . $moveInDate . ').';
            $saved = $this->bookingModel->save([
                'id' => $bookingId,
                'status' => 'rejected',
                'rejection_reason' => $autoReason,
            ]);

            if ($saved === false) {
                log_message('error', 'Failed to auto-reject Pay on Arrival no-show booking #' . $bookingId . ': ' . json_encode($this->bookingModel->errors()));
                continue;
            }

            $this->rentalScheduleModel
                ->where('booking_id', $bookingId)
                ->whereIn('status', ['pending', 'overdue'])
                ->set([
                    'status' => 'cancelled',
                    'notes' => $autoReason,
                ])
                ->update();

            $this->emitBookingDecisionNotificationForTenant(
                $bookingId,
                'rejected',
                'No-show on move-in date. Booking was automatically rejected.'
            );

            $this->syncPadStatusAfterBookingDeletion($booking);

            $tenantEmail = strtolower(trim((string) ($booking['tenant_email'] ?? '')));
            if ($tenantEmail !== '') {
                $this->overdueAccessService->syncForTenantEmail($tenantEmail);
            }
        }
    }

    private function getHeaderNotificationData(int $previewLimit = 5): array
    {
        $this->autoRejectNoShowPayOnArrivalBookings();

        if ($this->isCaretakerUser()) {
            $rawItems = $this->notificationModel->getForCaretaker((int) session()->get('user_id'), 200);
        } else {
            $rawItems = $this->notificationModel->getForRole('caretaker', 200);
        }

        $items = array_map(function (array $row): array {
            return $this->mapStaffNotificationItem($row);
        }, $rawItems);

        return [
            'notificationCount' => count($rawItems),
            'recentNotifications' => array_slice($items, 0, max(1, $previewLimit)),
        ];
    }

    public function dashboard()
    {
        $dashboardMetrics = $this->getDashboardMetrics();
        $scopeMeta = $this->getCaretakerScopeMeta();
        $headerNotificationData = $this->getHeaderNotificationData();

        return view('Staff/dashbabord', [
            'pendingBookings' => $dashboardMetrics['pendingBookings'],
            'dashboard' => $dashboardMetrics,
            'isCaretakerScoped' => $scopeMeta['isCaretakerScoped'],
            'assignedPadCount' => $scopeMeta['assignedPadCount'],
            'notificationCount' => $headerNotificationData['notificationCount'],
            'recentNotifications' => $headerNotificationData['recentNotifications'],
        ]);
    }

    public function dashboardSnapshot()
    {
        $dashboardMetrics = $this->getDashboardMetrics();

        if ($this->isCaretakerUser()) {
            $rawItems = $this->notificationModel->getForCaretaker((int) session()->get('user_id'), 200);
        } else {
            $rawItems = $this->notificationModel->getForRole('caretaker', 200);
        }

        $latestPendingBuilder = $this->rentalScheduleModel
            ->select('payment_date, updated_at')
            ->where('status', 'pending_verification')
            ->orderBy('payment_date', 'DESC')
            ->orderBy('updated_at', 'DESC');

        if ($this->isCaretakerUser()) {
            $assignedPadScopeValues = $this->getAssignedPadScopeValues();
            if (!empty($assignedPadScopeValues)) {
                $latestPendingBuilder->whereIn('pad_id', $assignedPadScopeValues);
            } else {
                return $this->response->setJSON([
                    'success' => true,
                    'dashboard' => $dashboardMetrics,
                    'notificationCount' => count($rawItems),
                    'latestPendingPaymentAt' => null,
                ]);
            }
        }

        $latestPendingSubmission = $latestPendingBuilder->first();

        return $this->response->setJSON([
            'success' => true,
            'dashboard' => $dashboardMetrics,
            'notificationCount' => count($rawItems),
            'latestPendingPaymentAt' => $latestPendingSubmission['payment_date']
                ?? $latestPendingSubmission['updated_at']
                ?? null,
        ]);
    }

    // Serve receipt files for staff/caretaker with pad-scope authorization.
    public function serveReceipt($filename)
    {
        $safeFilename = basename(urldecode((string) $filename));
        if ($safeFilename === '') {
            return $this->response->setStatusCode(404)->setBody('Receipt not found');
        }

        $booking = $this->bookingModel
            ->groupStart()
                ->where('payment_receipt', $safeFilename)
                ->orLike('payment_receipt', '/' . $safeFilename, 'before')
            ->groupEnd()
            ->first();

        $padId = null;
        if ($booking) {
            $padId = $booking['pad_id'] ?? null;
        } else {
            $schedule = $this->rentalScheduleModel
                ->groupStart()
                    ->where('payment_receipt', $safeFilename)
                    ->orLike('payment_receipt', '/' . $safeFilename, 'before')
                ->groupEnd()
                ->first();

            if ($schedule) {
                $padId = $schedule['pad_id'] ?? null;
            }
        }

        if ($padId === null || !$this->canAccessPad($padId)) {
            return $this->response->setStatusCode(403)->setBody('Forbidden');
        }

        $filepath = WRITEPATH . 'uploads/receipts/' . $safeFilename;
        if (!is_file($filepath)) {
            return $this->response->setStatusCode(404)->setBody('Receipt file not found');
        }

        $mimeType = mime_content_type($filepath) ?: 'application/octet-stream';

        return $this->response
            ->setHeader('Content-Type', $mimeType)
            ->setHeader('Content-Length', (string) filesize($filepath))
            ->setBody((string) file_get_contents($filepath));
    }

    private function getDashboardMetrics(): array
    {
        $this->autoRejectNoShowPayOnArrivalBookings();

        // Normalize legacy remitted cash rows so metrics are not stuck in pending verification.
        $this->rentalScheduleModel->normalizeAutoPostedRemittedCashSchedules();

        $today = date('Y-m-d');
        $currentMonth = date('Y-m');
        $db = \Config\Database::connect();

        $assignedPadScopeValues = $this->getAssignedPadScopeValues();

        if ($this->isCaretakerUser() && empty($assignedPadScopeValues)) {
            return [
                'totalPads' => 0,
                'occupiedPads' => 0,
                'vacantPads' => 0,
                'activeTenants' => 0,
                'activeRentals' => 0,
                'monthlyRevenue' => 0,
                'pendingDues' => 0,
                'pendingVerification' => 0,
                'paidThisMonth' => 0,
                'pendingBookings' => 0,
            ];
        }

        $totalPads = $this->isCaretakerUser()
            ? (int) count($this->getAssignedPadIds())
            : (int) $this->padModel->countAllResults();

        $occupiedPadsBuilder = $db->table('bookings')
            ->select('COUNT(DISTINCT pad_id) AS total')
            ->where('status', 'approved')
            ->groupStart()
                ->where('rent_end_date >=', $today)
                ->orWhere('rent_end_date', null)
                ->orWhere('rent_end_date', '')
            ->groupEnd();

        if ($this->isCaretakerUser()) {
            $occupiedPadsBuilder->whereIn('pad_id', $assignedPadScopeValues);
        }

        $occupiedPadsRow = $occupiedPadsBuilder->get()->getRowArray();

        $occupiedPads = (int) ($occupiedPadsRow['total'] ?? 0);
        $vacantPads = max(0, $totalPads - $occupiedPads);

        // Registered tenants should include all approved tenants,
        // including those with upcoming move-in dates.
        $activeTenantsBuilder = $db->table('bookings')
            ->select('COUNT(DISTINCT tenant_email) AS total')
            ->where('status', 'approved');

        if ($this->isCaretakerUser()) {
            $activeTenantsBuilder->whereIn('pad_id', $assignedPadScopeValues);
        }

        $activeTenantsRow = $activeTenantsBuilder->get()->getRowArray();

        $activeTenants = (int) ($activeTenantsRow['total'] ?? 0);

        $activeRentalsBuilder = $db->table('bookings')
            ->where('status', 'approved')
            ->where('rent_start_date <=', $today)
            ->groupStart()
                ->where('rent_end_date >=', $today)
                ->orWhere('rent_end_date', null)
                ->orWhere('rent_end_date', '')
            ->groupEnd();

        if ($this->isCaretakerUser()) {
            $activeRentalsBuilder->whereIn('pad_id', $assignedPadScopeValues);
        }

        $activeRentals = (int) $activeRentalsBuilder->countAllResults();

        $pendingDuesBuilder = $db->table('rental_schedules rs')
            ->join('bookings b', 'b.id = rs.booking_id', 'inner')
            ->where('b.status', 'approved')
            ->where('rs.month_number >', 0)
            ->groupStart()
                ->where('b.rent_end_date >=', $today)
                ->orWhere('b.rent_end_date', null)
                ->orWhere('b.rent_end_date', '')
            ->groupEnd()
            ->groupStart()
                ->where('rs.status', 'overdue')
                ->orGroupStart()
                    ->where('rs.status', 'pending')
                    ->where('rs.due_date <=', $today)
                ->groupEnd()
            ->groupEnd();

        if ($this->isCaretakerUser()) {
            $pendingDuesBuilder->whereIn('rs.pad_id', $assignedPadScopeValues);
        }

        $pendingDues = (int) $pendingDuesBuilder->countAllResults();

        $pendingVerificationBuilder = $db->table('rental_schedules')
            ->where('status', 'pending_verification');

        if ($this->isCaretakerUser()) {
            $pendingVerificationBuilder->whereIn('pad_id', $assignedPadScopeValues);
        }

        $pendingVerification = (int) $pendingVerificationBuilder->countAllResults();

        $monthlyRevenueBuilder = $db->table('rental_schedules')
            ->select('COALESCE(SUM(amount), 0) AS total')
            ->where('status', 'paid')
            ->like('payment_date', $currentMonth, 'after');

        if ($this->isCaretakerUser()) {
            $monthlyRevenueBuilder->whereIn('pad_id', $assignedPadScopeValues);
        }

        $monthlyRevenueRow = $monthlyRevenueBuilder->get()->getRowArray();

        $monthlyRevenue = (float) ($monthlyRevenueRow['total'] ?? 0);

        $paidThisMonthBuilder = $db->table('rental_schedules')
            ->where('status', 'paid')
            ->like('payment_date', $currentMonth, 'after');

        if ($this->isCaretakerUser()) {
            $paidThisMonthBuilder->whereIn('pad_id', $assignedPadScopeValues);
        }

        $paidThisMonth = (int) $paidThisMonthBuilder->countAllResults();

        $pendingBookingsBuilder = $db->table('bookings')
            ->where('status', 'pending')
            ->whereNotIn('payment_method', ['pay-arrival', 'cash']);
        if ($this->isCaretakerUser()) {
            $pendingBookingsBuilder->whereIn('pad_id', $assignedPadScopeValues);
        }

        $pendingBookings = (int) $pendingBookingsBuilder->countAllResults();

        return [
            'totalPads' => $totalPads,
            'occupiedPads' => $occupiedPads,
            'vacantPads' => $vacantPads,
            'activeTenants' => $activeTenants,
            'activeRentals' => $activeRentals,
            'monthlyRevenue' => $monthlyRevenue,
            'pendingDues' => $pendingDues,
            'pendingVerification' => $pendingVerification,
            'paidThisMonth' => $paidThisMonth,
            'pendingBookings' => $pendingBookings,
        ];
    }

    public function pads()
    {
        $assignedPadScopeValues = $this->getAssignedPadScopeValues();
        $scopeMeta = $this->getCaretakerScopeMeta();

        if ($this->isCaretakerUser() && empty($assignedPadScopeValues)) {
            $occupiedBookings = [];
            $occupiedPads = [];
            $allPads = [];
        } else {
            // Get occupied pads (only approved bookings)
            $occupiedBuilder = $this->bookingModel->where('status', 'approved');
            if ($this->isCaretakerUser()) {
                $occupiedBuilder->whereIn('pad_id', $assignedPadScopeValues);
            }
            $occupiedBookings = $occupiedBuilder->findAll();

            // Extract pad IDs that are occupied
            $occupiedPads = array_column($occupiedBookings, 'pad_id');

            // Get pads from database
            if ($this->isCaretakerUser()) {
                $allPads = $this->padModel->getPadsByCaretaker((int) ($this->getResolvedCaretakerId() ?? 0));
            } else {
                $allPads = $this->padModel->orderBy('pad_code', 'ASC')->findAll();
            }
        }
        
        $data = [
            'occupiedPads' => $occupiedPads,
            'bookings' => $occupiedBookings,
            'pads' => $allPads,
            'isCaretakerScoped' => $scopeMeta['isCaretakerScoped'],
            'assignedPadCount' => $scopeMeta['assignedPadCount'],
        ];

        $data = array_merge($data, $this->getHeaderNotificationData());
        
        return view('Staff/pads', $data);
    }

    public function getPadPriceHistory($padReference)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid request'
            ]);
        }

        $resolvedReference = trim((string) $padReference);
        if ($resolvedReference === '') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Pad reference is required'
            ]);
        }

        $pad = $this->resolvePadByReference($resolvedReference);
        if (empty($pad)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Pad not found'
            ]);
        }

        if ($this->isCaretakerUser()) {
            $scopePadValue = trim((string) ($pad['pad_code'] ?? ($pad['id'] ?? '')));
            if (!$this->canAccessPad($scopePadValue)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'You are not authorized to view this pad history.'
                ]);
            }
        }

        return $this->response->setJSON([
            'success' => true,
            'data' => $this->fetchPadPriceHistoryRows((int) ($pad['id'] ?? 0)),
        ]);
    }

    private function resolvePadByReference(string $padReference): ?array
    {
        $reference = trim($padReference);
        if ($reference === '') {
            return null;
        }

        $pad = $this->padModel->where('pad_code', $reference)->first();
        if (!empty($pad)) {
            return $pad;
        }

        $withoutPrefix = trim((string) preg_replace('/^PAD\s+/i', '', $reference));
        if ($withoutPrefix !== '' && $withoutPrefix !== $reference) {
            $pad = $this->padModel->where('pad_code', $withoutPrefix)->first();
            if (!empty($pad)) {
                return $pad;
            }

            $pad = $this->padModel->where('pad_code', 'Pad ' . $withoutPrefix)->first();
            if (!empty($pad)) {
                return $pad;
            }
        }

        if (ctype_digit($reference)) {
            $pad = $this->padModel->find((int) $reference);
            if (!empty($pad)) {
                return $pad;
            }
        }

        return null;
    }

    private function fetchPadPriceHistoryRows(int $padId): array
    {
        if ($padId <= 0) {
            return [];
        }

        $db = \Config\Database::connect();

        if (!$db->tableExists('pad_price_history')) {
            return [];
        }

        return $db->table('pad_price_history')
            ->select('old_price, new_price, changed_by_name, created_at')
            ->where('pad_id', $padId)
            ->orderBy('created_at', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function updatePad()
    {
        // Check if request is POST and AJAX
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid request'
            ]);
        }

        $padId = $this->request->getPost('padId');
        
        if (!$padId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Pad ID is required'
            ]);
        }

        // Prepare update data
        $updateData = [
            'pad_name' => $this->request->getPost('padName'),
            'pad_size' => $this->request->getPost('padSize'),
            'bathroom_size' => $this->request->getPost('bathroomSize'),
            'bedroom_count' => $this->request->getPost('bedrooms'),
            'capacity' => $this->request->getPost('capacity'),
            'monthly_rent' => $this->request->getPost('rate'),
            'status' => $this->request->getPost('status'),
            'description' => $this->request->getPost('description')
        ];

        // Handle image upload
        $imageFile = $this->request->getFile('imageFile');
        if ($imageFile && $imageFile->isValid() && !$imageFile->hasMoved()) {
            $newName = $imageFile->getRandomName();
            $imageFile->move(WRITEPATH . 'uploads/pads', $newName);
            $updateData['pad_image'] = $newName; // Store filename only
        }

        // Update pad in database
        try {
            $this->padsModel->update($padId, $updateData);
            
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Pad updated successfully',
                'data' => $updateData
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error updating pad: ' . $e->getMessage()
            ]);
        }
    }

    public function tenants()
    {
        $this->autoRejectNoShowPayOnArrivalBookings();

        // Approved bookings represent active tenants for caretaker assignment scopes.
        // Some legacy rows can miss last_payment_date, so avoid hiding valid tenants.
        $allApproved = array_values($this->bookingModel->getByStatus('approved'));
        $scopeMeta = $this->getCaretakerScopeMeta();

        if ($this->isCaretakerUser()) {
            $allApproved = array_values(array_filter($allApproved, function($booking) {
                return $this->canAccessPad($booking['pad_id'] ?? null);
            }));
        }

        $approvedRenewalLookup = [];
        foreach ($allApproved as $approvedBooking) {
            $paymentMethod = strtolower(trim((string) ($approvedBooking['payment_method'] ?? '')));
            if ($paymentMethod !== 'renewal') {
                continue;
            }

            $renewalKey = $this->buildTenantRenewalLookupKey($approvedBooking);
            if ($renewalKey !== '') {
                $approvedRenewalLookup[$renewalKey] = true;
            }
        }

        $tenants = array_values(array_filter($allApproved, static function($booking) {
            $hasConfirmedPaymentDate = !empty($booking['last_payment_date']);
            $hasRecordedPaymentAmount = (float) ($booking['amount_paid'] ?? 0) > 0;
            $hasRentalTimeline = !empty($booking['rent_start_date']) || !empty($booking['move_in_date']);

            return $hasConfirmedPaymentDate || $hasRecordedPaymentAmount || $hasRentalTimeline;
        }));

        $todayTimestamp = strtotime(date('Y-m-d'));
        $todayTimestamp = $todayTimestamp !== false ? (int) $todayTimestamp : time();
        $tenantsByPad = [];
        $fallbackIndex = 0;

        // Keep one tenant row per pad to avoid duplicate entries from overlapping approved rows.
        foreach ($tenants as $booking) {
            $padKey = trim((string) ($booking['pad_id'] ?? ''));
            $padKey = strtoupper(trim((string) preg_replace('/^PAD\s+/i', '', $padKey)));

            if ($padKey !== '' && ctype_digit($padKey)) {
                $padKey = (string) ((int) $padKey);
            }

            if ($padKey === '') {
                $bookingId = (int) ($booking['id'] ?? 0);
                $padKey = $bookingId > 0 ? 'booking-' . $bookingId : 'booking-fallback-' . $fallbackIndex;
                $fallbackIndex++;
            }

            if (!isset($tenantsByPad[$padKey]) || $this->shouldReplaceTenantBookingForPad($booking, $tenantsByPad[$padKey], $todayTimestamp)) {
                $tenantsByPad[$padKey] = $booking;
            }
        }

        $tenants = array_values($tenantsByPad);
        
        // Fetch fingerprint data for each tenant
        foreach ($tenants as &$tenant) {
            $renewalKey = $this->buildTenantRenewalLookupKey($tenant);
            $tenant['is_renewed'] = $renewalKey !== '' && isset($approvedRenewalLookup[$renewalKey]);

            $tenantId = (int) ($tenant['id'] ?? 0);
            $activeFingerprints = $tenantId > 0
                ? $this->fingerprintModel->getAllByTenantId($tenantId)
                : [];
            $primaryFingerprint = !empty($activeFingerprints) ? $activeFingerprints[0] : null;

            $tenant['fingerprint_id'] = $primaryFingerprint ? $primaryFingerprint['fingerprint_id'] : null;
            $tenant['finger_label'] = $primaryFingerprint ? (string) ($primaryFingerprint['finger_label'] ?? '') : '';
            $tenant['fingerprint_access_enabled'] = !empty($activeFingerprints)
                ? fingerprint_is_tenant_access_enabled($tenantId)
                : true;

            $capacityCheck = $this->checkPadFingerprintCapacity(
                $tenantId,
                (string) ($tenant['pad_id'] ?? '')
            );

            $tenant['fingerprint_capacity_limit'] = (int) ($capacityCheck['capacity_limit'] ?? 0);
            $tenant['fingerprint_registered_count'] = (int) ($capacityCheck['registered_count'] ?? 0);
            $tenant['fingerprint_is_full'] = (bool) ($capacityCheck['is_full'] ?? false);
        }
        
        $data['tenants'] = $tenants;
        $data['isCaretakerScoped'] = $scopeMeta['isCaretakerScoped'];
        $data['assignedPadCount'] = $scopeMeta['assignedPadCount'];

        $data = array_merge($data, $this->getHeaderNotificationData());

        $html = view('Staff/tenants', $data);

        return $this->response
            ->setHeader('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->setHeader('Pragma', 'no-cache')
            ->setHeader('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT')
            ->setBody($html);
    }

    public function notifications()
    {
        $scopeMeta = $this->getCaretakerScopeMeta();

        if ($this->isCaretakerUser()) {
            $rawItems = $this->notificationModel->getForCaretaker((int) session()->get('user_id'), 200);
        } else {
            $rawItems = $this->notificationModel->getForRole('caretaker', 200);
        }

        $items = array_map(function (array $row): array {
            return $this->mapStaffNotificationItem($row);
        }, $rawItems);

        return view('Staff/notifications', [
            'notifications' => $items,
            'isCaretakerScoped' => $scopeMeta['isCaretakerScoped'],
            'assignedPadCount' => $scopeMeta['assignedPadCount'],
            'notificationCount' => count($rawItems),
            'recentNotifications' => array_slice($items, 0, 5),
        ]);
    }

    public function openNotification($id)
    {
        $session = session();
        $userId = (int) ($session->get('user_id') ?? 0);
        $notificationId = (int) $id;

        if ($userId <= 0) {
            return redirect()->to('login')->with('error', 'Please login first.');
        }

        if ($notificationId <= 0) {
            return redirect()->to('staff/notifications');
        }

        $notification = $this->notificationModel->find($notificationId);
        if (empty($notification)) {
            return redirect()->to('staff/notifications');
        }

        $recipientRole = strtolower(trim((string) ($notification['recipient_role'] ?? '')));
        if ($recipientRole !== 'caretaker') {
            return redirect()->to('staff/notifications');
        }

        $recipientUserId = (int) ($notification['recipient_user_id'] ?? 0);
        if ($recipientUserId > 0 && $recipientUserId !== $userId) {
            return redirect()->to('staff/notifications');
        }

        $this->notificationModel->markAsReadForCaretaker($notificationId, $userId);

        return redirect()->to($this->resolveNotificationDestinationForCaretaker($notification));
    }

    public function rentals()
    {
        $this->autoRejectNoShowPayOnArrivalBookings();

        // Normalize legacy remitted cash rows before loading rental schedule statuses.
        $this->rentalScheduleModel->normalizeAutoPostedRemittedCashSchedules();

        $assignedPadScopeValues = $this->getAssignedPadScopeValues();
        $scopeMeta = $this->getCaretakerScopeMeta();

        // Get approved bookings — one row per booking
        if ($this->isCaretakerUser()) {
            if (empty($assignedPadScopeValues)) {
                $approvedBookings = [];
            } else {
                $approvedBookings = $this->bookingModel
                    ->where('status', 'approved')
                    ->whereIn('pad_id', $assignedPadScopeValues)
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
            }
        } else {
            $approvedBookings = $this->bookingModel->getByStatus('approved');
        }

        $depositReturnTrackingEnabled = $this->hasBookingColumn('deposit_returned')
            && $this->hasBookingColumn('deposit_returned_at')
            && $this->hasBookingColumn('deposit_return_notes');

        foreach ($approvedBookings as &$booking) {
            $schedules = $this->rentalScheduleModel->getSchedulesByBooking($booking['id']);
            $booking['payment_schedules'] = $schedules;
            $currentSchedule = null;

            $bookingAmountPaid = (float) ($booking['amount_paid'] ?? 0);
            $bookingDeposit = (float) ($booking['deposit_amount'] ?? 0);
            $bookingLastPaidMonth = !empty($booking['last_payment_date'])
                ? date('Y-m', strtotime((string) $booking['last_payment_date']))
                : null;
            $firstScheduleMonthNumber = !empty($schedules)
                ? (int) ($schedules[0]['month_number'] ?? 0)
                : null;

            foreach ($schedules as $schedule) {
                if (in_array($schedule['status'], ['paid', 'pending_verification'], true)) {
                    continue;
                }

                $scheduleMonthNumber = (int) ($schedule['month_number'] ?? 0);
                $isMoveInEquivalent = $firstScheduleMonthNumber !== null
                    && $scheduleMonthNumber === (int) $firstScheduleMonthNumber;
                $dueMonth = !empty($schedule['due_date'])
                    ? date('Y-m', strtotime((string) $schedule['due_date']))
                    : null;
                $inferredPaidAmount = $bookingAmountPaid + ($isMoveInEquivalent ? $bookingDeposit : 0.0);
                $isInferredPaid = $bookingLastPaidMonth !== null
                    && $dueMonth !== null
                    && $bookingLastPaidMonth === $dueMonth
                    && $inferredPaidAmount >= ((float) ($schedule['amount'] ?? 0) - 0.01);

                if ($isInferredPaid) {
                    continue;
                }

                $currentSchedule = $schedule;
                break;
            }

            if ($currentSchedule) {
                $scheduleAmount = (float)($currentSchedule['amount'] ?? 0);
                $isMoveInEquivalentCurrent = $firstScheduleMonthNumber !== null
                    && (int)($currentSchedule['month_number'] ?? 0) === (int) $firstScheduleMonthNumber;
                $scheduleDeposit = $isMoveInEquivalentCurrent
                    ? (float)($booking['deposit_amount'] ?? 0)
                    : 0.0;

                $booking['current_schedule_id'] = $currentSchedule['id'];
                $booking['current_due_date'] = $currentSchedule['due_date'];
                $booking['current_due_amount'] = $scheduleAmount;
                $booking['current_due_deposit'] = min($scheduleDeposit, $scheduleAmount);
                $booking['current_due_rent'] = max(0, $scheduleAmount - $booking['current_due_deposit']);
                $booking['current_due_month_number'] = (int)($currentSchedule['month_number'] ?? 0);
                $booking['current_due_status'] = $currentSchedule['status'] ?? 'pending';
            } else {
                $booking['current_schedule_id'] = null;
                $booking['current_due_date'] = null;
                $booking['current_due_amount'] = (float)($booking['monthly_rent'] ?? 0);
                $booking['current_due_deposit'] = 0.0;
                $booking['current_due_rent'] = (float)($booking['monthly_rent'] ?? 0);
                $booking['current_due_month_number'] = null;
                $booking['current_due_status'] = null;
            }

            $depositReturned = $depositReturnTrackingEnabled
                && (int)($booking['deposit_returned'] ?? 0) === 1;
            $depositReturnedAtRaw = trim((string) ($booking['deposit_returned_at'] ?? ''));
            $depositReturnedAtTimestamp = $depositReturnedAtRaw !== '' ? strtotime($depositReturnedAtRaw) : false;
            if ($depositReturned && $depositReturnedAtTimestamp !== false && $depositReturnedAtTimestamp > time()) {
                $depositReturned = false;
            }
            $depositForfeitReason = $this->extractDepositForfeitReason($booking);
            $depositForfeited = $depositForfeitReason !== '';

            $rentEndDateRaw = trim((string) ($booking['rent_end_date'] ?? ''));
            $rentEndTimestamp = $rentEndDateRaw !== '' ? strtotime($rentEndDateRaw) : false;
            $depositTermCompleted = $rentEndTimestamp !== false
                && date('Y-m-d', $rentEndTimestamp) < date('Y-m-d')
                && !empty($schedules);

            if ($depositTermCompleted) {
                foreach ($schedules as $schedule) {
                    $scheduleStatus = strtolower(trim((string) ($schedule['status'] ?? 'pending')));
                    if ($scheduleStatus !== 'paid') {
                        $depositTermCompleted = false;
                        break;
                    }
                }
            }

            $depositReturnEligibility = $this->getDepositReturnEligibility($booking, $schedules);

            if (!$depositReturnTrackingEnabled) {
                $depositReturnEligibility = [
                    'eligible' => false,
                    'reason' => 'Deposit tracking columns are missing. Please run the latest migration.',
                ];
            } elseif ($depositReturned) {
                $depositReturnEligibility = [
                    'eligible' => false,
                    'reason' => 'Security deposit already marked as returned.',
                ];
            } elseif ($depositForfeited) {
                $depositReturnEligibility = [
                    'eligible' => false,
                    'reason' => 'Security deposit was marked as non-returnable. Reason: ' . $depositForfeitReason,
                ];
            }

            $booking['deposit_return_tracking_enabled'] = $depositReturnTrackingEnabled;
            $booking['deposit_returned'] = $depositReturned;
            $booking['deposit_returned_at'] = $depositReturned
                ? ($depositReturnedAtRaw !== '' ? $depositReturnedAtRaw : null)
                : null;
            $booking['deposit_forfeited'] = $depositForfeited;
            $booking['deposit_forfeit_reason'] = $depositForfeitReason;
            $booking['deposit_term_completed'] = $depositTermCompleted;
            $booking['deposit_forfeit_eligible'] = (bool) ($depositReturnEligibility['eligible'] ?? false);
            $booking['deposit_return_reason'] = (string) ($depositReturnEligibility['reason'] ?? '');
        }
        unset($booking);

        // Get grouped rental payment submissions pending staff verification.
        if ($this->isCaretakerUser()) {
            if (empty($assignedPadScopeValues)) {
                $pendingVerifications = [];
            } else {
                $pendingVerifications = $this->rentalScheduleModel
                    ->getPendingVerificationTransactions($assignedPadScopeValues);
            }
        } else {
            $pendingVerifications = $this->rentalScheduleModel
                ->getPendingVerificationTransactions();
        }

        // Staff should not see cash remittance items (admin-side only),
        // especially legacy rows still tagged as pending_verification.
        $pendingVerifications = array_values(array_filter(
            $pendingVerifications,
            static function (array $row): bool {
                $method = strtolower(trim((string)($row['payment_method'] ?? '')));
                $reference = strtoupper(trim((string)($row['payment_reference'] ?? '')));

                $isCashRemittance = strpos($reference, 'REMIT-CASH-') === 0
                    || in_array($method, ['cash', 'pay-arrival'], true);

                return !$isCashRemittance;
            }
        ));

        $data['rentals']  = $approvedBookings;
        $data['bookings'] = $approvedBookings;
        $data['pendingVerifications'] = $pendingVerifications;
        $data['isCaretakerScoped'] = $scopeMeta['isCaretakerScoped'];
        $data['assignedPadCount'] = $scopeMeta['assignedPadCount'];

        $data = array_merge($data, $this->getHeaderNotificationData());

        return view('Staff/rentals', $data);
    }

    public function forfeitDeposit()
    {
        if (!$this->request->is('post')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid request method']);
        }

        if (!$this->hasBookingColumn('deposit_returned') || !$this->hasBookingColumn('deposit_returned_at') || !$this->hasBookingColumn('deposit_return_notes')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Deposit tracking fields are missing in the database. Please run the latest migration first.',
            ]);
        }

        $payload = $this->request->getJSON(true);
        if (!is_array($payload)) {
            $payload = [];
        }

        $bookingId = (int) ($payload['booking_id'] ?? 0);
        $forfeitReason = trim((string) ($payload['reason'] ?? ''));

        if ($bookingId <= 0) {
            return $this->response->setJSON(['success' => false, 'message' => 'Booking ID is required']);
        }

        if ($forfeitReason === '') {
            return $this->response->setJSON(['success' => false, 'message' => 'Please provide a reason for deposit forfeiture.']);
        }

        $booking = $this->bookingModel
            ->where('id', $bookingId)
            ->where('status', 'approved')
            ->first();

        if (!$booking) {
            return $this->response->setJSON(['success' => false, 'message' => 'Approved booking not found']);
        }

        if ($this->isCaretakerUser() && !$this->canAccessPad($booking['pad_id'] ?? null)) {
            return $this->response->setJSON(['success' => false, 'message' => 'You can only manage deposits for your assigned pads.']);
        }

        if ((int) ($booking['deposit_returned'] ?? 0) === 1) {
            return $this->response->setJSON(['success' => false, 'message' => 'Security deposit was already returned']);
        }

        $existingForfeitReason = $this->extractDepositForfeitReason($booking);
        if ($existingForfeitReason !== '') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Security deposit is already marked as non-returnable. Reason: ' . $existingForfeitReason,
            ]);
        }

        $schedules = $this->rentalScheduleModel->getSchedulesByBooking($bookingId);
        $eligibility = $this->getDepositReturnEligibility($booking, $schedules);
        if (empty($eligibility['eligible'])) {
            return $this->response->setJSON([
                'success' => false,
                'message' => (string) ($eligibility['reason'] ?? 'This booking is not eligible for deposit forfeiture yet.'),
            ]);
        }

        $updateData = [
            'id' => $bookingId,
            'deposit_returned' => 0,
            'deposit_returned_at' => null,
            'deposit_return_notes' => $this->buildDepositForfeitNotes($forfeitReason),
        ];

        if ($this->hasBookingColumn('deposit_returned_by')) {
            $updateData['deposit_returned_by'] = null;
        }

        if (!$this->bookingModel->save($updateData)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Failed to mark deposit as non-returnable']);
        }

        $tenantEmail = strtolower(trim((string) ($booking['tenant_email'] ?? '')));
        $tenantUserId = (int) ($booking['user_id'] ?? 0);
        if ($tenantEmail !== '' || $tenantUserId > 0) {
            $padLabel = trim((string) ($booking['pad_id'] ?? ''));
            $actorName = trim((string) (session()->get('user_first_name') ?? ''));
            if ($actorName === '') {
                $actorName = $this->isCaretakerUser() ? 'Caretaker' : 'Staff';
            }

            $this->notificationModel->createUnique('booking:' . $bookingId . ':deposit:forfeit:staff', [
                'title' => 'Security Deposit Marked Non-Returnable',
                'message' => $actorName . ' marked your security deposit for Pad ' . ($padLabel !== '' ? $padLabel : 'N/A') . ' as non-returnable. Reason: ' . $forfeitReason,
                'type' => 'warning',
                'recipient_role' => 'tenant',
                'recipient_email' => $tenantEmail !== '' ? $tenantEmail : null,
                'recipient_user_id' => $tenantUserId > 0 ? $tenantUserId : null,
                'booking_id' => $bookingId,
                'pad_id' => $padLabel !== '' ? $padLabel : null,
            ]);
        }

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Security deposit marked as non-returnable.',
            'reason' => $forfeitReason,
        ]);
    }

    public function verifySchedulePayment()
    {
        return $this->response
            ->setStatusCode(403)
            ->setJSON([
                'success' => false,
                'message' => 'Staff cannot approve or reject payment requests. Admin approval is required.',
            ]);
    }

    public function reports()
    {
        $scopeMeta = $this->getCaretakerScopeMeta();

        $data = [
            'isCaretakerScoped' => $scopeMeta['isCaretakerScoped'],
            'assignedPadCount' => $scopeMeta['assignedPadCount'],
        ];

        $data = array_merge($data, $this->getHeaderNotificationData());

        return view('Staff/reports', $data);
    }

    private function normalizePendingCashBookingPricing(array $booking): array
    {
        $bookingId = (int) ($booking['id'] ?? 0);
        if ($bookingId <= 0) {
            return $booking;
        }

        $bookingStatus = strtolower(trim((string) ($booking['status'] ?? '')));
        $paymentMethod = strtolower(trim((string) ($booking['payment_method'] ?? '')));
        $amountPaid = (float) ($booking['amount_paid'] ?? 0);

        if ($bookingStatus !== 'pending' || !in_array($paymentMethod, ['pay-arrival', 'cash'], true) || $amountPaid > 0) {
            return $booking;
        }

        $pad = $this->findPadRecordByReference($booking['pad_id'] ?? '');
        if (empty($pad)) {
            return $booking;
        }

        $currentMonthlyRent = (float) ($pad['monthly_rent'] ?? 0);
        if ($currentMonthlyRent <= 0) {
            return $booking;
        }

        $storedMonthlyRent = (float) ($booking['monthly_rent'] ?? 0);
        $storedDeposit = (float) ($booking['deposit_amount'] ?? 0);

        if (abs($storedMonthlyRent - $currentMonthlyRent) < 0.01 && abs($storedDeposit - $currentMonthlyRent) < 0.01) {
            return $booking;
        }

        $updated = $this->bookingModel->save([
            'id' => $bookingId,
            'monthly_rent' => $currentMonthlyRent,
            'deposit_amount' => $currentMonthlyRent,
        ]);

        if ($updated === false) {
            log_message('error', 'Failed to normalize pending cash booking pricing for booking #' . $bookingId . ': ' . json_encode($this->bookingModel->errors()));
            return $booking;
        }

        $booking['monthly_rent'] = $currentMonthlyRent;
        $booking['deposit_amount'] = $currentMonthlyRent;

        return $booking;
    }

    public function bookings()
    {
        $this->autoRejectNoShowPayOnArrivalBookings();

        $status = $this->request->getGet('status') ?? 'all';
        $scopeMeta = $this->getCaretakerScopeMeta();

        $isAwaitingPayOnArrivalCash = function (array $booking): bool {
            $bookingStatus = strtolower(trim((string) ($booking['status'] ?? '')));
            $paymentMethod = strtolower(trim((string) ($booking['payment_method'] ?? '')));

            if ($bookingStatus !== 'approved' || !in_array($paymentMethod, ['pay-arrival', 'cash'], true)) {
                return false;
            }

            $bookingId = (int) ($booking['id'] ?? 0);
            if ($bookingId <= 0) {
                return false;
            }

            try {
                $schedules = $this->rentalScheduleModel->getSchedulesByBooking($bookingId);
            } catch (\Throwable $e) {
                log_message('error', 'Failed to resolve schedules for booking #' . $bookingId . ' while filtering awaiting cash items: ' . $e->getMessage());
                return true;
            }

            if (empty($schedules)) {
                return true;
            }

            foreach ($schedules as $schedule) {
                $scheduleStatus = strtolower(trim((string) ($schedule['status'] ?? 'pending')));
                if (in_array($scheduleStatus, ['paid', 'pending_verification', 'cancelled'], true)) {
                    continue;
                }

                return (int) ($schedule['month_number'] ?? 0) === 0;
            }

            return false;
        };
        
        if ($status === 'all') {
            $bookings = $this->bookingModel->findAll();

            if ($this->isCaretakerUser()) {
                $bookings = array_filter($bookings, function($booking) {
                    return $this->canAccessPad($booking['pad_id'] ?? null);
                });
            }

            // Show pending online bookings + approved Pay on Arrival that are still awaiting first cash payment.
            $bookings = array_filter($bookings, function($booking) use ($isAwaitingPayOnArrivalCash) {
                $bookingStatus = strtolower((string) ($booking['status'] ?? ''));
                $paymentMethod = strtolower(trim((string) ($booking['payment_method'] ?? '')));

                if ($bookingStatus === 'rejected') {
                    return false;
                }

                if ($bookingStatus === 'pending') {
                    return !in_array($paymentMethod, ['pay-arrival', 'cash'], true);
                }

                if ($bookingStatus === 'approved') {
                    return $isAwaitingPayOnArrivalCash($booking);
                }

                return false;
            });

            $bookings = array_map(function($booking) {
                return $this->normalizePendingCashBookingPricing($booking);
            }, $bookings);

            // Sort by created_at DESC
            usort($bookings, function($a, $b) {
                return strtotime($b['created_at']) - strtotime($a['created_at']);
            });
            $data['bookings'] = array_values($bookings);
        } else {
            $statusBookings = $this->bookingModel->getByStatus($status);

            if ($this->isCaretakerUser()) {
                $statusBookings = array_filter($statusBookings, function($booking) {
                    return $this->canAccessPad($booking['pad_id'] ?? null);
                });
            }

            $statusBookings = array_filter($statusBookings, function($booking) use ($isAwaitingPayOnArrivalCash) {
                $bookingStatus = strtolower((string) ($booking['status'] ?? ''));
                $paymentMethod = strtolower(trim((string) ($booking['payment_method'] ?? '')));

                if ($bookingStatus === 'rejected') {
                    return false;
                }

                if ($bookingStatus === 'pending') {
                    return !in_array($paymentMethod, ['pay-arrival', 'cash'], true);
                }

                if ($bookingStatus === 'approved') {
                    return $isAwaitingPayOnArrivalCash($booking);
                }

                return false;
            });

            $statusBookings = array_map(function($booking) {
                return $this->normalizePendingCashBookingPricing($booking);
            }, $statusBookings);

            $data['bookings'] = array_values($statusBookings);
        }
        
        $data['currentStatus'] = $status;

        $pendingBookings = $this->bookingModel->getByStatus('pending');
        if ($this->isCaretakerUser()) {
            $pendingBookings = array_filter($pendingBookings, function($booking) {
                if (!$this->canAccessPad($booking['pad_id'] ?? null)) {
                    return false;
                }

                $paymentMethod = strtolower(trim((string) ($booking['payment_method'] ?? '')));
                return !in_array($paymentMethod, ['pay-arrival', 'cash'], true);
            });
        } else {
            $pendingBookings = array_filter($pendingBookings, static function($booking) {
                $paymentMethod = strtolower(trim((string) ($booking['payment_method'] ?? '')));
                return !in_array($paymentMethod, ['pay-arrival', 'cash'], true);
            });
        }

        $approvedBookings = $this->bookingModel->getByStatus('approved');
        if ($this->isCaretakerUser()) {
            $approvedBookings = array_filter($approvedBookings, function($booking) {
                return $this->canAccessPad($booking['pad_id'] ?? null);
            });
        }

        $awaitingCashBookings = array_filter($approvedBookings, function($booking) use ($isAwaitingPayOnArrivalCash) {
            return $isAwaitingPayOnArrivalCash($booking);
        });

        $data['pendingCount'] = (int) (count($pendingBookings) + count($awaitingCashBookings));
        
        // Keep only active visit schedules in Bookings; completed visits are shown in Reports.
        $visits = $this->visitModel->findAll();

        if ($this->isCaretakerUser()) {
            $visits = array_filter($visits, function($visit) {
                return $this->canAccessPad($visit['pad_id'] ?? null);
            });
        }

        usort($visits, function($a, $b) {
            return strtotime($b['created_at'] ?? '') - strtotime($a['created_at'] ?? '');
        });

        $activeVisits = array_values(array_filter($visits, function($visit) {
            return strtolower(trim((string) ($visit['status'] ?? ''))) !== 'completed';
        }));

        $data['visits'] = $activeVisits;
        $data['pendingVisitsCount'] = (int) count(array_filter($activeVisits, function($visit) {
            return strtolower(trim((string) ($visit['status'] ?? ''))) === 'pending';
        }));
        $data['isCaretakerScoped'] = $scopeMeta['isCaretakerScoped'];
        $data['assignedPadCount'] = $scopeMeta['assignedPadCount'];

        $data = array_merge($data, $this->getHeaderNotificationData());
        
        return view('Staff/bookings', $data);
    }
    
    // Update visit status
    public function updateVisitStatus($id)
    {
        if (!$this->request->is('post')) {
            return redirect()->back()->with('error', 'Invalid request method');
        }

        // Allow all staff-role accounts (caretaker + legacy staff) to process visit requests.
        if (session()->get('user_role') !== 'staff') {
            return redirect()->back()->with('error', 'Only staff accounts can approve or reject visit schedules.');
        }

        $status = $this->request->getPost('status');
        $notes = $this->request->getPost('notes') ?? '';

        if (!in_array($status, ['approved', 'in_progress', 'rejected'], true)) {
            return redirect()->back()->with('error', 'Invalid visit status action.');
        }

        $visit = $this->visitModel->find($id);
        if (!$visit) {
            return redirect()->back()->with('error', 'Visit request not found.');
        }

        if (!$this->canAccessPad($visit['pad_id'] ?? null)) {
            return redirect()->back()->with('error', 'You can only update visits for your assigned pads.');
        }

        $currentStatus = strtolower(trim((string) ($visit['status'] ?? '')));
        if (!in_array($currentStatus, ['pending', 'approved', 'in_progress', 'rejected', 'completed'], true)) {
            $currentStatus = 'pending';
        }
        if ($currentStatus === 'pending' && !in_array($status, ['approved', 'rejected'], true)) {
            return redirect()->back()->with('error', 'Pending visits can only be approved or rejected.');
        }

        if ($currentStatus === 'approved' && $status !== 'in_progress') {
            return redirect()->back()->with('error', 'Approved visits can only be set to in progress.');
        }

        if (!in_array($currentStatus, ['pending', 'approved'], true)) {
            return redirect()->back()->with('error', 'This visit status can no longer be updated here.');
        }

        if ($status === 'rejected' && trim((string) $notes) === '') {
            return redirect()->back()->with('error', 'Please provide a rejection reason.');
        }

        if ($this->visitModel->updateStatus($id, $status, $notes)) {
            $visit['status'] = $status;
            $visit['notes'] = $notes;
            $this->emitVisitStatusNotification($visit, $status, $notes);

            $message = 'Visit status updated successfully.';
            if ($status === 'approved') {
                $message = 'Visit approved successfully. You can set it to in progress once the visit starts.';
            } elseif ($status === 'in_progress') {
                $message = 'Visit status set to in progress. Mark it completed after the tenant visit.';
            }
            return redirect()->back()->with('success', $message);
        } else {
            $errors = $this->visitModel->errors();
            $errorText = !empty($errors) ? implode(' ', array_values($errors)) : 'Failed to update visit status.';
            return redirect()->back()->with('error', $errorText);
        }
    }

    // Mark in-progress visit as completed
    public function completeVisit($id)
    {
        if (!$this->request->is('post')) {
            return redirect()->back()->with('error', 'Invalid request method');
        }

        if (session()->get('user_role') !== 'staff') {
            return redirect()->back()->with('error', 'Only staff accounts can complete visit schedules.');
        }

        $visit = $this->visitModel->find($id);
        if (!$visit) {
            return redirect()->back()->with('error', 'Visit request not found.');
        }

        if (!$this->canAccessPad($visit['pad_id'] ?? null)) {
            return redirect()->back()->with('error', 'You can only complete visits for your assigned pads.');
        }

        $currentStatus = strtolower(trim((string) ($visit['status'] ?? '')));
        if ($currentStatus !== 'in_progress') {
            return redirect()->back()->with('error', 'Only in-progress visit schedules can be marked as completed.');
        }

        if ($this->visitModel->updateStatus($id, 'completed')) {
            $visit['status'] = 'completed';
            $this->emitVisitStatusNotification($visit, 'completed');
            return redirect()->to(site_url('staff/reports?report=completed-visit'))->with('success', 'Visit marked as completed successfully.');
        }

        return redirect()->back()->with('error', 'Failed to mark visit as completed.');
    }

    private function emitVisitStatusNotification(array $visit, string $status, string $notes = ''): void
    {
        $tenantEmail = trim((string) ($visit['tenant_email'] ?? ''));
        if ($tenantEmail === '') {
            return;
        }

        $visitId = (int) ($visit['id'] ?? 0);
        if ($visitId <= 0) {
            return;
        }

        $padId = (string) ($visit['pad_id'] ?? '-');
        $visitDate = trim((string) ($visit['visit_date'] ?? ''));
        $visitTime = trim((string) ($visit['visit_time'] ?? ''));
        $visitSchedule = trim($visitDate . ' ' . $visitTime);

        $title = 'Visit schedule update';
        $message = 'Your visit schedule for Pad ' . $padId . ' has been updated.';
        $type = 'info';

        if ($status === 'approved') {
            $title = 'Visit request approved';
            $message = 'Your visit request for Pad ' . $padId . ($visitSchedule !== '' ? ' on ' . $visitSchedule : '') . ' has been approved by caretaker.';
            $type = 'success';
        } elseif ($status === 'in_progress') {
            $title = 'Visit is in progress';
            $message = 'The caretaker marked your visit for Pad ' . $padId . ' as in progress.';
            $type = 'info';
        } elseif ($status === 'completed') {
            $title = 'Visit completed';
            $message = 'Your visit for Pad ' . $padId . ' has been marked as completed. You can now proceed with booking.';
            $type = 'success';
        } elseif ($status === 'rejected') {
            $title = 'Visit request rejected';
            $message = 'Your visit request for Pad ' . $padId . ' was rejected.';
            if (trim($notes) !== '') {
                $message .= ' Reason: ' . trim($notes);
            }
            $type = 'warning';
        }

        $recipientUserId = isset($visit['user_id']) ? (int) $visit['user_id'] : 0;
        $payload = [
            'title' => $title,
            'message' => $message,
            'type' => $type,
            'recipient_role' => 'tenant',
            'recipient_email' => $tenantEmail,
            'pad_id' => $padId,
        ];

        if ($recipientUserId > 0) {
            $payload['recipient_user_id'] = $recipientUserId;
        }

        $this->notificationModel->createUnique('visit:' . $visitId . ':status:' . $status, $payload);
    }

    private function emitSchedulePaymentDecisionNotificationForTenant(array $schedule, array $batchSchedules, string $decision, string $approvedBy): void
    {
        $bookingId = (int) ($schedule['booking_id'] ?? 0);
        if ($bookingId <= 0) {
            return;
        }

        $booking = $this->bookingModel->find($bookingId);

        $tenantEmail = trim((string) ($schedule['tenant_email'] ?? ($booking['tenant_email'] ?? '')));
        $tenantEmailNormalized = strtolower($tenantEmail);
        $tenantUserId = (int) ($booking['user_id'] ?? 0);

        if ($tenantEmailNormalized === '' && $tenantUserId <= 0) {
            return;
        }

        $padId = (string) ($schedule['pad_id'] ?? ($booking['pad_id'] ?? '-'));
        $scheduleCount = count($batchSchedules);

        $dueMonths = [];
        foreach ($batchSchedules as $row) {
            $dueDate = trim((string) ($row['due_date'] ?? ''));
            if ($dueDate === '') {
                continue;
            }

            $dueMonths[] = date('F Y', strtotime($dueDate));
        }

        if (empty($dueMonths)) {
            $fallbackDueDate = trim((string) ($schedule['due_date'] ?? ''));
            if ($fallbackDueDate !== '') {
                $dueMonths[] = date('F Y', strtotime($fallbackDueDate));
            }
        }

        $startMonth = $dueMonths[0] ?? 'this month';
        $endMonth = $dueMonths[count($dueMonths) - 1] ?? $startMonth;
        $coverageLabel = $scheduleCount > 1
            ? ($startMonth . ' to ' . $endMonth)
            : $startMonth;

        $isApproved = $decision === 'approved';
        $title = $isApproved
            ? ($scheduleCount > 1 ? 'Advance payment approved' : 'Payment approved')
            : ($scheduleCount > 1 ? 'Advance payment rejected' : 'Payment rejected');
        $message = $isApproved
            ? ($scheduleCount > 1
                ? 'Your payment request for Pad ' . $padId . ' covering ' . $coverageLabel . ' has been approved by ' . $approvedBy . '.'
                : 'Your payment request for Pad ' . $padId . ' (' . $coverageLabel . ') has been approved by ' . $approvedBy . '.')
            : ($scheduleCount > 1
                ? 'Your payment request for Pad ' . $padId . ' covering ' . $coverageLabel . ' was rejected by ' . $approvedBy . '. Please resubmit with a valid receipt/reference.'
                : 'Your payment request for Pad ' . $padId . ' (' . $coverageLabel . ') was rejected by ' . $approvedBy . '. Please resubmit with a valid receipt/reference.');

        $firstScheduleId = (int) ($batchSchedules[0]['id'] ?? ($schedule['id'] ?? 0));
        $lastScheduleId = (int) ($batchSchedules[$scheduleCount - 1]['id'] ?? ($schedule['id'] ?? 0));
        $paymentReference = trim((string) ($schedule['payment_reference'] ?? ''));
        $paymentDate = trim((string) ($schedule['payment_date'] ?? ''));
        $eventSignature = sha1($paymentReference . '|' . $paymentDate . '|' . $firstScheduleId . '|' . $lastScheduleId);

        $payload = [
            'title' => $title,
            'message' => $message,
            'type' => $isApproved ? 'success' : 'danger',
            'recipient_role' => 'tenant',
            'booking_id' => $bookingId,
            'schedule_id' => (int) ($schedule['id'] ?? 0),
            'pad_id' => $padId,
        ];

        if ($tenantEmailNormalized !== '') {
            $payload['recipient_email'] = $tenantEmailNormalized;
        }

        if ($tenantUserId > 0) {
            $payload['recipient_user_id'] = $tenantUserId;
        }

        $this->notificationModel->createUnique(
            'schedule-payment:' . $bookingId . ':' . $decision . ':' . $approvedBy . ':' . $eventSignature,
            $payload
        );
    }

    private function emitManualPaymentApprovalNotificationForTenant(array $booking, string $approvedBy, string $paymentDate, ?string $paymentMethod = null): void
    {
        $bookingId = (int) ($booking['id'] ?? 0);
        if ($bookingId <= 0) {
            return;
        }

        $tenantEmail = strtolower(trim((string) ($booking['tenant_email'] ?? '')));
        $tenantUserId = (int) ($booking['user_id'] ?? 0);
        if ($tenantEmail === '' && $tenantUserId <= 0) {
            return;
        }

        $padId = (string) ($booking['pad_id'] ?? '-');
        $monthlyRent = (float) ($booking['monthly_rent'] ?? 0);
        $methodLabel = trim((string) ($paymentMethod ?? ''));
        if ($methodLabel !== '') {
            $methodLabel = match (strtolower($methodLabel)) {
                'pay-arrival' => 'Pay on Arrival',
                'gcash' => 'GCash',
                'paymaya' => 'PayMaya',
                default => ucfirst(str_replace('-', ' ', $methodLabel)),
            };
        }

        $message = 'Your payment for Pad ' . $padId . ' has been approved by ' . $approvedBy . '.';
        if ($monthlyRent > 0) {
            $message .= ' Amount recorded: ₱' . number_format($monthlyRent, 2) . '.';
        }
        if ($methodLabel !== '') {
            $message .= ' Method: ' . $methodLabel . '.';
        }

        $payload = [
            'title' => 'Payment approved',
            'message' => $message,
            'type' => 'success',
            'recipient_role' => 'tenant',
            'booking_id' => $bookingId,
            'pad_id' => $padId,
        ];

        if ($tenantEmail !== '') {
            $payload['recipient_email'] = $tenantEmail;
        }

        if ($tenantUserId > 0) {
            $payload['recipient_user_id'] = $tenantUserId;
        }

        $eventDate = trim($paymentDate) !== '' ? date('Ymd', strtotime($paymentDate)) : date('Ymd');
        $methodKey = strtolower(trim((string) ($paymentMethod ?? '')));

        $this->notificationModel->createUnique(
            'manual-payment:' . $bookingId . ':approved:' . $approvedBy . ':' . $eventDate . ':' . $methodKey,
            $payload
        );
    }

    private function emitBookingDecisionNotificationForTenant(int $bookingId, string $decision, string $notes = ''): void
    {
        $booking = $this->bookingModel->find($bookingId);
        if (!$booking) {
            return;
        }

        $tenantEmail = trim((string) ($booking['tenant_email'] ?? ''));
        $tenantUserId = (int) ($booking['user_id'] ?? 0);
        if ($tenantEmail === '' && $tenantUserId <= 0) {
            return;
        }

        $padId = (string) ($booking['pad_id'] ?? '-');
        $isApproved = $decision === 'approved';
        $paymentMethod = strtolower(trim((string) ($booking['payment_method'] ?? '')));
        $isPayOnArrival = in_array($paymentMethod, ['pay-arrival', 'pay on arrival', 'cash'], true);

        $moveInDateRaw = trim((string) ($booking['move_in_date'] ?? ($booking['rent_start_date'] ?? '')));
        $moveInLabel = '';
        if ($moveInDateRaw !== '') {
            $moveInTs = strtotime($moveInDateRaw);
            if ($moveInTs !== false) {
                $moveInLabel = date('M d, Y', $moveInTs);
            }
        }

        if ($isApproved) {
            $message = 'Your booking for Pad ' . $padId . ' has been approved by caretaker.';

            if ($isPayOnArrival) {
                $message .= ' No payment has been received yet.';

                if ($moveInLabel !== '') {
                    $message .= ' Please pay on your exact move-in date (' . $moveInLabel . ').';
                } else {
                    $message .= ' Please pay on your exact move-in date.';
                }

                $message .= ' If you do not arrive/pay on that date, your booking will be automatically rejected.';
            }
        } else {
            $message = 'Your booking for Pad ' . $padId . ' was rejected by caretaker.' . (trim($notes) !== '' ? ' Reason: ' . trim($notes) : '');
        }

        $notificationPayload = [
            'title' => $isApproved ? 'Booking approved' : 'Booking rejected',
            'message' => $message,
            'type' => $isApproved ? 'success' : 'warning',
            'recipient_role' => 'tenant',
            'booking_id' => $bookingId,
            'pad_id' => $padId,
        ];

        if ($tenantEmail !== '') {
            $notificationPayload['recipient_email'] = strtolower(trim($tenantEmail));
        }

        if ($tenantUserId > 0) {
            $notificationPayload['recipient_user_id'] = $tenantUserId;
        }

        $this->notificationModel->createUnique('booking:' . $bookingId . ':decision:tenant:' . $decision . ':staff', $notificationPayload);
    }

    // Approve booking
    public function approveBooking($id)
    {
        $booking = $this->bookingModel->find($id);
        
        if (!$booking) {
            return redirect()->back()->with('error', 'Booking not found');
        }

        if (!$this->canAccessPad($booking['pad_id'] ?? null)) {
            return redirect()->back()->with('error', 'You can only approve bookings for your assigned pads.');
        }

        $paymentMethod = strtolower(trim((string) ($booking['payment_method'] ?? '')));

        // Renewal approvals are restricted to admin.
        if ($paymentMethod === 'renewal') {
            return redirect()->back()->with('error', 'Renewal requests can only be approved by Admin.');
        }

        if (in_array($paymentMethod, ['pay-arrival', 'cash'], true)) {
            return redirect()->back()->with('info', 'Pay on Arrival bookings are automatically approved upon submission. Use Rentals to record cash payment when the tenant pays on move-in date.');
        }

        // GCash/PayMaya payments must still be approved by Admin only.
        if (in_array($paymentMethod, ['gcash', 'paymaya'], true)) {
            return redirect()->back()->with('error', 'E-wallet payments (GCash/PayMaya) can only be approved by Admin.');
        }

        // Check if pad is already occupied by another approved booking
        $existingApproved = $this->bookingModel
            ->where('pad_id', $booking['pad_id'])
            ->where('status', 'approved')
            ->where('id !=', $id)
            ->first();
        
        if ($existingApproved) {
            return redirect()->back()->with('error', 'Cannot approve: Pad ' . $booking['pad_id'] . ' is already occupied by another tenant (' . $existingApproved['tenant_name'] . ')');
        }

        $data = [
            'id' => $id,
            'status' => 'approved'
        ];

        if ($this->bookingModel->save($data)) {
            $this->emitBookingDecisionNotificationForTenant((int) $id, 'approved');

            // Keep schedule generation behavior consistent with admin approvals.
            try {
                $this->rentalScheduleModel->generateSchedules($booking);
            } catch (\Exception $e) {
                log_message('error', 'Failed to generate rental schedules for booking #' . $id . ' after staff approval: ' . $e->getMessage());
            }

            $this->overdueAccessService->syncForTenantEmail((string) ($booking['tenant_email'] ?? ''));

            return redirect()->back()->with('success', 'Booking approved successfully!');
        } else {
            return redirect()->back()->with('error', 'Failed to approve booking');
        }
    }

    // Reject booking
    public function rejectBooking($id)
    {
        if (!$this->request->is('post')) {
            return redirect()->back();
        }

        $booking = $this->bookingModel->find($id);
        
        if (!$booking) {
            return redirect()->back()->with('error', 'Booking not found');
        }

        if (!$this->canAccessPad($booking['pad_id'] ?? null)) {
            return redirect()->back()->with('error', 'You can only reject bookings for your assigned pads.');
        }

        // GCash/PayMaya and renewal requests must be rejected by Admin only.
        $paymentMethod = strtolower($booking['payment_method'] ?? '');
        if (in_array($paymentMethod, ['pay-arrival', 'cash'], true)) {
            return redirect()->back()->with('info', 'Pay on Arrival bookings are automatically handled by the system. Use Rentals to record payment, or wait for automatic no-show rejection after move-in date.');
        }

        if (in_array($paymentMethod, ['gcash', 'paymaya', 'renewal'])) {
            return redirect()->back()->with('error', 'E-wallet payments and renewal requests can only be rejected by Admin.');
        }

        $adminNotes = $this->request->getPost('admin_notes');

        $data = [
            'id' => $id,
            'status' => 'rejected',
            'rejection_reason' => $adminNotes
        ];

        if ($this->bookingModel->save($data)) {
            $this->emitBookingDecisionNotificationForTenant((int) $id, 'rejected', (string) $adminNotes);
            return redirect()->back()->with('success', 'Booking rejected successfully!');
        } else {
            return redirect()->back()->with('error', 'Failed to reject booking');
        }
    }

    // Delete booking
    public function deleteBooking($id)
    {
        $booking = $this->bookingModel->find($id);
        
        if (!$booking) {
            return redirect()->back()->with('error', 'Booking not found');
        }

        if (!$this->canAccessPad($booking['pad_id'] ?? null)) {
            return redirect()->back()->with('error', 'You can only delete bookings for your assigned pads.');
        }

        if ($this->bookingModel->delete($id)) {
            $fingerprintCleanup = $this->revokeFingerprintAccessForRemovedTenant((int) $id);
            $this->syncPadStatusAfterBookingDeletion($booking);

            $message = 'Booking deleted successfully!';
            if (empty($fingerprintCleanup['device_synced']) && !empty($fingerprintCleanup['device_errors'])) {
                $message .= ' Fingerprint cleanup warning: ' . (string) $fingerprintCleanup['device_errors'][0];
            }

            return redirect()->back()->with('success', $message);
        } else {
            return redirect()->back()->with('error', 'Failed to delete booking');
        }
    }

    public function endContract($id)
    {
        if (!$this->request->is('post')) {
            return $this->response
                ->setStatusCode(405)
                ->setJSON(['success' => false, 'message' => 'Invalid request method']);
        }

        $bookingId = (int) $id;
        if ($bookingId <= 0) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid tenant booking ID.',
            ]);
        }

        $booking = $this->bookingModel->find($bookingId);
        if (empty($booking)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Tenant booking not found.',
            ]);
        }

        if (!$this->canAccessPad($booking['pad_id'] ?? null)) {
            return $this->response
                ->setStatusCode(403)
                ->setJSON([
                    'success' => false,
                    'message' => 'You do not have access to this tenant.',
                ]);
        }

        $status = strtolower(trim((string) ($booking['status'] ?? '')));
        if ($status !== 'approved') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Only active approved tenant contracts can be ended.',
            ]);
        }

        $payload = $this->request->getJSON(true);
        if (!is_array($payload)) {
            $payload = [];
        }

        $reason = trim((string) ($payload['reason'] ?? $this->request->getPost('reason') ?? ''));
        if ($reason === '') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Please provide a reason for ending this contract.',
            ]);
        }

        $actorName = trim((string) (session()->get('user_name') ?? 'Staff'));
        if ($actorName === '') {
            $actorName = 'Staff';
        }

        $endedAt = date('Y-m-d H:i:s');
        $endedDate = date('Y-m-d');
        $terminationNote = '[EARLY_CONTRACT_END] Contract ended early by ' . $actorName . ' on ' . $endedAt . '. Reason: ' . $reason;

        $bookingSaveOk = $this->bookingModel->save([
            'id' => $bookingId,
            'status' => 'rejected',
            'rent_end_date' => $endedDate,
            'rejection_reason' => $terminationNote,
        ]);

        if (!$bookingSaveOk) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to end contract. Please try again.',
            ]);
        }

        $this->rentalScheduleModel
            ->where('booking_id', $bookingId)
            ->whereIn('status', ['pending', 'overdue'])
            ->set([
                'status' => 'cancelled',
                'notes' => $terminationNote,
            ])
            ->update();

        // Force local access flags off immediately so subsequent access checks deny entry.
        fingerprint_set_tenant_overdue_manual_enabled($bookingId, false);
        fingerprint_set_tenant_access_enabled($bookingId, false);
        pin_set_tenant_access_enabled($bookingId, false);

        $fingerprintCleanup = $this->revokeFingerprintAccessForRemovedTenant($bookingId);
        $deviceSynced = !empty($fingerprintCleanup['device_synced']);
        $deviceErrors = is_array($fingerprintCleanup['device_errors'] ?? null)
            ? $fingerprintCleanup['device_errors']
            : [];

        $pinDeleteResult = $this->sendPinDeleteCommand($bookingId);
        if (empty($pinDeleteResult['ok'])) {
            $deviceSynced = false;
            if (!empty($pinDeleteResult['error'])) {
                $deviceErrors[] = trim((string) $pinDeleteResult['error']);
            } elseif (!empty($pinDeleteResult['device_message'])) {
                $deviceErrors[] = trim((string) $pinDeleteResult['device_message']);
            } elseif (!empty($pinDeleteResult['http_code'])) {
                $deviceErrors[] = 'HTTP ' . (int) $pinDeleteResult['http_code'];
            }
        }

        $deviceErrors = array_values(array_unique(array_filter($deviceErrors)));

        $tenantEmail = strtolower(trim((string) ($booking['tenant_email'] ?? '')));
        $tenantUserId = (int) ($booking['user_id'] ?? 0);
        if ($tenantEmail !== '' || $tenantUserId > 0) {
            $padLabel = trim((string) ($booking['pad_id'] ?? 'N/A'));

            $notificationPayload = [
                'title' => 'Contract Ended',
                'message' => 'Your contract for Pad ' . ($padLabel !== '' ? $padLabel : 'N/A') . ' has been ended by staff. Reason: ' . $reason,
                'type' => 'warning',
                'recipient_role' => 'tenant',
                'booking_id' => $bookingId,
                'pad_id' => $padLabel !== '' ? $padLabel : null,
            ];

            if ($tenantEmail !== '') {
                $notificationPayload['recipient_email'] = $tenantEmail;
            }

            if ($tenantUserId > 0) {
                $notificationPayload['recipient_user_id'] = $tenantUserId;
            }

            $this->notificationModel->createUnique('booking:' . $bookingId . ':contract-ended:staff', $notificationPayload);
        }

        $this->syncPadStatusAfterBookingDeletion($booking);

        $message = 'Contract ended successfully.';
        if (!$deviceSynced && !empty($deviceErrors)) {
            $message .= ' Device sync warning: ' . $deviceErrors[0];
        }

        return $this->response->setJSON([
            'success' => true,
            'message' => $message,
            'tenant_id' => $bookingId,
            'device_synced' => $deviceSynced,
            'device_errors' => $deviceErrors,
        ]);
    }

    private function syncPadStatusAfterBookingDeletion(array $deletedBooking): void
    {
        $padReference = trim((string) ($deletedBooking['pad_id'] ?? ''));
        if ($padReference === '') {
            return;
        }

        $pad = $this->findPadRecordByReference($padReference);
        if (!is_array($pad) || empty($pad['id'])) {
            return;
        }

        $variantMap = [];
        $variantSources = [
            $padReference,
            (string) ($pad['pad_code'] ?? ''),
            (string) ($pad['id'] ?? ''),
        ];

        foreach ($variantSources as $source) {
            foreach ($this->getPadScopeVariants($source) as $variant) {
                if ($variant === '') {
                    continue;
                }
                $variantMap[$variant] = true;
            }
        }

        if (empty($variantMap)) {
            return;
        }

        $db = \Config\Database::connect();
        $activeBooking = $db->table('bookings')
            ->select('id')
            ->whereIn('status', ['pending', 'approved'])
            ->whereIn('pad_id', array_keys($variantMap))
            ->get(1)
            ->getRowArray();

        if (!empty($activeBooking)) {
            return;
        }

        $currentStatus = strtolower(trim((string) ($pad['status'] ?? '')));
        if ($currentStatus === 'maintenance') {
            return;
        }

        $this->padModel->update((int) $pad['id'], ['status' => 'available']);
    }

    // Delete all approved bookings
    public function deleteApprovedBookings()
    {
        $deletedCount = $this->bookingModel->deleteApprovedBookings();
        
        if ($deletedCount > 0) {
            return redirect()->back()->with('success', "$deletedCount approved booking(s) deleted successfully!");
        } else {
            return redirect()->back()->with('info', 'No approved bookings found to delete.');
        }
    }

    // Record cash received and mark schedules as paid immediately for staff.
    public function markPaymentPaid()
    {
        if (!$this->request->is('post')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid request method']);
        }

        $json = $this->request->getJSON();
        $bookingId = $json->booking_id ?? null;
        $paymentDate = $json->payment_date ?? date('Y-m-d');
        $physicalPaymentMethod = $json->physical_payment_method ?? 'cash';
        $paymentNotes = $json->payment_notes ?? null;
        $requestedAdvanceMonths = (int)($json->advance_months ?? 1);

        if ($requestedAdvanceMonths < 1) {
            $requestedAdvanceMonths = 1;
        }

        if (!$bookingId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Booking ID is required']);
        }

        $booking = $this->bookingModel->find($bookingId);
        if (!$booking) {
            return $this->response->setJSON(['success' => false, 'message' => 'Booking not found']);
        }

        if (!$this->canAccessPad($booking['pad_id'] ?? null)) {
            return $this->response->setJSON(['success' => false, 'message' => 'You are not authorized to update payments for this pad.']);
        }

        $allSchedules = $this->rentalScheduleModel
            ->where('booking_id', $bookingId)
            ->orderBy('month_number', 'ASC')
            ->findAll();

        if (empty($allSchedules)) {
            return $this->response->setJSON(['success' => false, 'message' => 'No payment schedules found for this booking']);
        }

        $targetSchedules = [];
        foreach ($allSchedules as $schedule) {
            $status = strtolower((string)($schedule['status'] ?? 'pending'));
            if (in_array($status, ['paid', 'pending_verification'], true)) {
                continue;
            }
            $targetSchedules[] = $schedule;
        }

        if (empty($targetSchedules)) {
            return $this->response->setJSON(['success' => false, 'message' => 'All due schedules are already paid or pending verification']);
        }

        $targetSchedules = array_slice($targetSchedules, 0, min($requestedAdvanceMonths, count($targetSchedules)));
        $processedCount = 0;
        $processedTotal = 0.0;
        $cashBatchReference = 'CASH-RECV-' . date('YmdHis') . '-' . random_int(1000, 9999);
        $staffName = trim((string) (session()->get('user_name') ?? 'Caretaker'));

        foreach ($targetSchedules as $schedule) {
            $noteParts = [
                'Cash received by caretaker/staff on ' . date('Y-m-d H:i:s') . '.',
                'Batch: ' . $cashBatchReference . '.',
                'Marked as paid by ' . ($staffName !== '' ? $staffName : 'Caretaker') . '.',
            ];

            if (!empty($paymentNotes)) {
                $noteParts[] = trim((string)$paymentNotes);
            }

            $ok = $this->rentalScheduleModel->update($schedule['id'], [
                'status' => 'paid',
                'payment_method' => 'cash',
                'payment_reference' => $cashBatchReference,
                'payment_date' => $paymentDate,
                'notes' => implode(' ', $noteParts),
            ]);

            if (!$ok) {
                return $this->response->setJSON(['success' => false, 'message' => 'Failed to update one of the payment schedules']);
            }

            $processedCount++;
            $processedTotal += (float)($schedule['amount'] ?? 0);
        }

        // Do not sync booking payment summary here.
        // Admin should only receive/see cash collections after caretaker remittance submission.

        $this->emitManualPaymentApprovalNotificationForTenant(
            $booking,
            'caretaker',
            (string) $paymentDate,
            $physicalPaymentMethod !== null ? (string) $physicalPaymentMethod : null
        );
        $this->overdueAccessService->syncForTenantEmail((string) ($booking['tenant_email'] ?? ''));

        $message = $processedCount > 1
            ? 'Cash payment recorded and marked as paid for ' . $processedCount . ' months.'
            : 'Cash payment marked as paid successfully.';

        return $this->response->setJSON([
            'success' => true,
            'message' => $message,
            'months_paid' => $processedCount,
            'amount_total' => round($processedTotal, 2),
            'payment_reference' => $cashBatchReference,
            'remittance_required' => true,
        ]);
    }

    // Submit remittance details for already received cash collections.
    public function submitCashRemittance()
    {
        if (!$this->request->is('post')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid request method']);
        }

        $json = $this->request->getJSON();
        $bookingId = $json->booking_id ?? null;
        $remittanceDate = $json->remittance_date ?? date('Y-m-d');
        $remittanceNotes = $json->remittance_notes ?? null;

        if (!$bookingId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Booking ID is required']);
        }

        $booking = $this->bookingModel->find($bookingId);
        if (!$booking) {
            return $this->response->setJSON(['success' => false, 'message' => 'Booking not found']);
        }

        if (!$this->canAccessPad($booking['pad_id'] ?? null)) {
            return $this->response->setJSON(['success' => false, 'message' => 'You are not authorized to submit remittance for this pad.']);
        }

        $allSchedules = $this->rentalScheduleModel
            ->where('booking_id', $bookingId)
            ->orderBy('month_number', 'ASC')
            ->findAll();

        if (empty($allSchedules)) {
            return $this->response->setJSON(['success' => false, 'message' => 'No payment schedules found for this booking']);
        }

        $remittableSchedules = [];
        foreach ($allSchedules as $schedule) {
            $status = strtolower(trim((string)($schedule['status'] ?? 'pending')));
            if ($status !== 'paid') {
                continue;
            }

            $paymentMethod = strtolower(trim((string)($schedule['payment_method'] ?? '')));
            if (!in_array($paymentMethod, ['cash', 'pay-arrival'], true)) {
                continue;
            }

            $paymentReference = strtoupper(trim((string)($schedule['payment_reference'] ?? '')));
            $notesLower = strtolower(trim((string)($schedule['notes'] ?? '')));
            $alreadyRemitted = strpos($paymentReference, 'REMIT-CASH-') === 0
                || strpos($notesLower, 'submitted for admin remittance verification') !== false;

            if ($alreadyRemitted) {
                continue;
            }

            $remittableSchedules[] = $schedule;
        }

        if (empty($remittableSchedules)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'No cash collections pending remittance for this booking.',
            ]);
        }

        $remittanceReference = 'REMIT-CASH-' . date('YmdHis') . '-' . random_int(1000, 9999);
        $staffName = trim((string) (session()->get('user_name') ?? 'Caretaker'));
        $processedCount = 0;
        $processedTotal = 0.0;

        foreach ($remittableSchedules as $schedule) {
            $existingNotes = trim((string)($schedule['notes'] ?? ''));
            $noteParts = [];
            if ($existingNotes !== '') {
                $noteParts[] = $existingNotes;
            }
            $noteParts[] = 'Submitted for admin remittance verification by ' . ($staffName !== '' ? $staffName : 'Caretaker') . ' on ' . date('Y-m-d H:i:s') . '.';

            if (!empty($remittanceNotes)) {
                $noteParts[] = trim((string)$remittanceNotes);
            }

            $ok = $this->rentalScheduleModel->update($schedule['id'], [
                'payment_reference' => $remittanceReference,
                'notes' => implode(' ', $noteParts),
            ]);

            if (!$ok) {
                return $this->response->setJSON(['success' => false, 'message' => 'Failed to submit remittance for one of the schedules']);
            }

            $processedCount++;
            $processedTotal += (float)($schedule['amount'] ?? 0);
        }

        // Keep admin Paid view in sync immediately after remittance submission.
        $bookingUpdateData = [
            'id' => $bookingId,
            'last_payment_date' => $remittanceDate,
            'amount_paid' => $processedTotal,
            'physical_payment_method' => 'cash',
        ];

        if (!empty($remittanceNotes)) {
            $bookingUpdateData['payment_notes'] = $remittanceNotes;
        }

        if (!$this->bookingModel->save($bookingUpdateData)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Failed to sync booking payment summary after remittance']);
        }

        $this->emitCashRemittanceSubmissionNotificationForAdmin(
            $booking,
            $processedCount,
            $processedTotal,
            $remittanceReference,
            (string) $remittanceDate,
            $staffName !== '' ? $staffName : 'Caretaker'
        );

        $message = $processedCount > 1
            ? 'Remittance submitted for ' . $processedCount . ' paid cash schedules.'
            : 'Remittance submitted successfully.';

        return $this->response->setJSON([
            'success' => true,
            'message' => $message,
            'months_remitted' => $processedCount,
            'amount_total' => round($processedTotal, 2),
            'payment_reference' => $remittanceReference,
        ]);
    }

    private function emitCashRemittanceSubmissionNotificationForAdmin(
        array $booking,
        int $scheduleCount,
        float $amountTotal,
        string $paymentReference,
        string $paymentDate,
        string $submittedBy
    ): void {
        $bookingId = (int) ($booking['id'] ?? 0);
        if ($bookingId <= 0) {
            return;
        }

        $tenantName = trim((string) ($booking['tenant_name'] ?? 'Tenant'));
        $padId = trim((string) ($booking['pad_id'] ?? '-'));
        $submittedOn = trim($paymentDate) !== '' ? date('F d, Y', strtotime($paymentDate)) : date('F d, Y');
        $monthsLabel = $scheduleCount > 1 ? $scheduleCount . ' months' : '1 month';

        $message = ($submittedBy !== '' ? $submittedBy : 'Caretaker')
            . ' submitted cash remittance for ' . $tenantName
            . ' (Pad ' . $padId . ') amounting to ₱' . number_format($amountTotal, 2)
            . ' covering ' . $monthsLabel . '. '
            . 'Reference: ' . $paymentReference . '. '
            . 'Date remitted: ' . $submittedOn . '. '
            . 'This remittance was auto-posted as paid in Admin view.';

        $this->notificationModel->createUnique(
            'cash-remittance:' . $bookingId . ':' . strtolower(trim($paymentReference)),
            [
                'title' => 'Cash remittance received',
                'message' => $message,
                'type' => 'success',
                'recipient_role' => 'admin',
                'booking_id' => $bookingId,
                'pad_id' => $padId,
            ]
        );
    }
    
    // Register PIN and send to Arduino
    public function registerPin()
    {
        if (!$this->request->is('post')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid request method']);
        }

        $json = $this->request->getJSON();
        
        $tenantId = $json->tenant_id ?? null;
        $tenantName = $json->tenant_name ?? null;
        $padId = $json->pad_id ?? null;
        $pin = $this->generateDefaultPin();

        if (!$tenantId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Tenant ID is required']);
        }

        try {
            // Save PIN to JSON file
            $pinsFile = WRITEPATH . 'data/pins.json';
            $pinsDir = dirname($pinsFile);
            
            // Create directory if it doesn't exist
            if (!is_dir($pinsDir)) {
                mkdir($pinsDir, 0755, true);
            }
            
            // Read existing PINs
            $pins = [];
            if (file_exists($pinsFile)) {
                $content = file_get_contents($pinsFile);
                $pins = json_decode($content, true) ?? [];
            }
            
            // Add or update PIN
            $pinData = [
                'tenant_id' => $tenantId,
                'tenant_name' => $tenantName,
                'pad_id' => $padId,
                'pin' => $pin,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ];
            
            // Check if tenant already has a PIN
            $found = false;
            foreach ($pins as $index => $existingPin) {
                if ($existingPin['tenant_id'] == $tenantId) {
                    $pins[$index] = $pinData;
                    $found = true;
                    break;
                }
            }
            
            if (!$found) {
                $pins[] = $pinData;
            }
            
            // Save to JSON file
            file_put_contents($pinsFile, json_encode($pins, JSON_PRETTY_PRINT));
            $this->notifyTenantDefaultPin($tenantId, (string) $tenantName, (string) $padId, $pin);
            
            // Send to ESP32 Door Access System
            $arduinoUrl = esp32_base_url('register-pin');
            
            $arduinoData = [
                'tenant_id' => (string) $tenantId,
                'tenant_name' => $tenantName,
                'pad' => (string) $padId,
                'pad_id' => (string) $padId,
                'pin' => (string) $pin
            ];
            
            // Send to Arduino using HTTP request
            $ch = curl_init($arduinoUrl);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($arduinoData));
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
            curl_setopt($ch, CURLOPT_TIMEOUT, 5);
            
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $error = curl_error($ch);
            curl_close($ch);
            
            if ($error) {
                log_message('error', 'Arduino connection error: ' . $error);
                return $this->response->setJSON([
                    'success' => true, 
                    'message' => 'Default PIN sent and saved. Arduino offline: ' . $error,
                    'arduino_offline' => true,
                    'default_pin' => $pin
                ]);
            }
            
            if ($httpCode >= 200 && $httpCode < 300) {
                return $this->response->setJSON([
                    'success' => true, 
                    'message' => 'Default PIN sent successfully',
                    'arduino_response' => $response,
                    'default_pin' => $pin
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Default PIN sent and saved. Arduino returned error code: ' . $httpCode,
                    'default_pin' => $pin
                ]);
            }
            
        } catch (\Exception $e) {
            log_message('error', 'PIN registration error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false, 
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }

    // Change PIN and send to Arduino
    public function changePin()
    {
        if (!$this->request->is('post')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid request method']);
        }

        $json = $this->request->getJSON();
        
        $tenantId = $json->tenant_id ?? null;
        $tenantName = $json->tenant_name ?? null;
        $padId = $json->pad_id ?? null;
        $pin = $this->generateDefaultPin();

        if (!$tenantId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Tenant ID is required']);
        }

        try {
            // Update PIN in JSON file
            $pinsFile = WRITEPATH . 'data/pins.json';
            $pinsDir = dirname($pinsFile);
            
            // Create directory if it doesn't exist
            if (!is_dir($pinsDir)) {
                mkdir($pinsDir, 0755, true);
            }
            
            // Read existing PINs
            $pins = [];
            if (file_exists($pinsFile)) {
                $content = file_get_contents($pinsFile);
                $pins = json_decode($content, true) ?? [];
            }
            
            // Update PIN
            $pinData = [
                'tenant_id' => $tenantId,
                'tenant_name' => $tenantName,
                'pad_id' => $padId,
                'pin' => $pin,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ];
            
            // Check if tenant already has a PIN and update it
            $found = false;
            foreach ($pins as $index => $existingPin) {
                if ($existingPin['tenant_id'] == $tenantId) {
                    $pins[$index] = $pinData;
                    $found = true;
                    break;
                }
            }
            
            if (!$found) {
                // If no existing PIN found, add as new
                $pins[] = $pinData;
            }
            
            // Save to JSON file
            file_put_contents($pinsFile, json_encode($pins, JSON_PRETTY_PRINT));
            $this->notifyTenantDefaultPin($tenantId, (string) $tenantName, (string) $padId, $pin);
            
            // Send to ESP32 Door Access System - use register-pin endpoint (same as new registration)
            $arduinoUrl = esp32_base_url('register-pin');
            
            $arduinoData = [
                'tenant_id' => (string) $tenantId,
                'tenant_name' => $tenantName,
                'pad' => (string) $padId,
                'pad_id' => (string) $padId,
                'pin' => (string) $pin
            ];
            
            // Send to Arduino using HTTP request
            $ch = curl_init($arduinoUrl);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($arduinoData));
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
            curl_setopt($ch, CURLOPT_TIMEOUT, 5);
            
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $error = curl_error($ch);
            curl_close($ch);
            
            if ($error) {
                log_message('error', 'Arduino connection error: ' . $error);
                return $this->response->setJSON([
                    'success' => true, 
                    'message' => 'Default PIN resent and saved. Arduino offline: ' . $error,
                    'arduino_offline' => true,
                    'default_pin' => $pin
                ]);
            }
            
            if ($httpCode >= 200 && $httpCode < 300) {
                return $this->response->setJSON([
                    'success' => true, 
                    'message' => 'Default PIN resent successfully',
                    'arduino_response' => $response,
                    'default_pin' => $pin
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Default PIN resent and saved. Arduino returned error code: ' . $httpCode,
                    'default_pin' => $pin
                ]);
            }
            
        } catch (\Exception $e) {
            log_message('error', 'PIN change error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false, 
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }

    private function generateDefaultPin(): string
    {
        return str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    }

    private function notifyTenantDefaultPin($tenantId, string $tenantName, string $padId, string $pin): void
    {
        $bookingId = (int) $tenantId;
        if ($bookingId <= 0) {
            return;
        }

        $booking = $this->bookingModel->find($bookingId);
        if (!$booking) {
            return;
        }

        $tenantEmail = strtolower(trim((string) ($booking['tenant_email'] ?? '')));
        $tenantUserId = (int) ($booking['user_id'] ?? 0);
        if ($tenantEmail === '' && $tenantUserId <= 0) {
            return;
        }

        $resolvedPadId = trim($padId) !== '' ? trim($padId) : (string) ($booking['pad_id'] ?? '-');
        $resolvedTenantName = trim($tenantName) !== '' ? trim($tenantName) : (string) ($booking['tenant_name'] ?? 'Tenant');

        $payload = [
            'title' => 'Default door PIN sent',
            'message' => 'Caretaker sent your default door PIN for Pad ' . $resolvedPadId . ': ' . $pin . '. Keep this PIN private, ' . $resolvedTenantName . '.',
            'type' => 'info',
            'recipient_role' => 'tenant',
            'booking_id' => $bookingId,
            'pad_id' => $resolvedPadId,
        ];

        if ($tenantEmail !== '') {
            $payload['recipient_email'] = $tenantEmail;
        }

        if ($tenantUserId > 0) {
            $payload['recipient_user_id'] = $tenantUserId;
        }

        $this->notificationModel->createUnique(
            'door-pin:' . $bookingId . ':' . date('YmdHis') . ':' . $pin,
            $payload
        );
    }

    // Log door access from Arduino/ESP32
    public function logAccess()
    {
        if (!$this->request->is('post')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid request method']);
        }

        esp32_remember_base_url_from_ip((string) $this->request->getIPAddress());

        $json = $this->request->getJSON();
        
        // Log raw received data
        log_message('info', '========== ACCESS LOG REQUEST ==========');
        log_message('info', 'Raw JSON: ' . json_encode($json));
        
        $tenantId = $json->tenant_id ?? null;
        $tenantName = 'Unknown';
        $accessType = $json->access_type ?? 'keypad';
        $padId = $json->pad_id ?? $json->pad ?? null;
        $statusRaw = strtolower(trim((string) ($json->status ?? 'granted')));
        $status = in_array($statusRaw, ['granted', 'denied'], true) ? $statusRaw : 'granted';
        $customerId = null;
        $fingerprintRecordId = null;
        
        // FALLBACK: Detect fingerprint access if tenant_id is literally "fingerprint"
        // This handles cases where ESP32 doesn't send access_type properly
        if ($tenantId === 'fingerprint' || trim($accessType) === '' && $tenantId === 'fingerprint') {
            $accessType = 'fingerprint';
            log_message('info', '🔍 DETECTED fingerprint access via tenant_id pattern');
        }
        
        log_message('info', "Initial values - tenant_id: $tenantId, access_type: $accessType, pad_id: $padId");
        
        // Handle fingerprint access differently
        if ($accessType === 'fingerprint') {
            // For fingerprint: pad_id contains the fingerprint sensor ID number
            $fingerprintId = $json->pad_id ?? $json->pad ?? null;
            
            log_message('info', "🔍 FINGERPRINT ACCESS - fingerprint_id: $fingerprintId");
            
            if (!empty($fingerprintId)) {
                // Query fingerprints table to get tenant_id and pad_id
                $db = \Config\Database::connect();
                
                log_message('info', "Querying: SELECT * FROM fingerprints WHERE fingerprint_id = $fingerprintId AND status = 'active'");
                
                $fingerprint = $db->table('fingerprints')
                    ->where('fingerprint_id', $fingerprintId)
                    ->where('status', 'active')
                    ->get()
                    ->getRowArray();
                
                log_message('info', 'Query result: ' . json_encode($fingerprint));
                
                if ($fingerprint) {
                    $tenantId = $fingerprint['tenant_id'];
                    $tenantName = $fingerprint['tenant_name'];
                    $padId = $fingerprint['pad_id']; // Use actual pad_id from database
                    $fingerprintRecordId = isset($fingerprint['id']) ? (int) $fingerprint['id'] : null;
                    $customerId = isset($fingerprint['customer_id']) ? (int) $fingerprint['customer_id'] : null;
                    log_message('info', "✅ Found tenant from fingerprint: ID=$tenantId, Name=$tenantName, Pad=$padId");
                } else {
                    log_message('warning', "❌ Fingerprint ID $fingerprintId NOT FOUND in database!");

                    // Fallback 1: check any record by fingerprint_id, regardless of status.
                    $fingerprintAnyStatus = $db->table('fingerprints')
                        ->where('fingerprint_id', $fingerprintId)
                        ->orderBy('updated_at', 'DESC')
                        ->orderBy('id', 'DESC')
                        ->get()
                        ->getRowArray();

                    if ($fingerprintAnyStatus) {
                        $tenantId = $fingerprintAnyStatus['tenant_id'];
                        $tenantName = $fingerprintAnyStatus['tenant_name'];
                        $padId = $fingerprintAnyStatus['pad_id'];
                        $fingerprintRecordId = isset($fingerprintAnyStatus['id']) ? (int) $fingerprintAnyStatus['id'] : null;
                        $customerId = isset($fingerprintAnyStatus['customer_id']) ? (int) $fingerprintAnyStatus['customer_id'] : null;
                        log_message('info', "✅ Fallback DB match (any status) for fingerprint ID $fingerprintId: tenant_id=$tenantId, pad_id=$padId, status=" . ($fingerprintAnyStatus['status'] ?? 'n/a'));
                    }

                    // Fallback 2: resolve fingerprint from JSON backup used by enrollment flow.
                    if (!$fingerprintAnyStatus) {
                        $fingerprintsFile = WRITEPATH . 'data/fingerprints.json';
                        if (file_exists($fingerprintsFile)) {
                            $jsonContent = file_get_contents($fingerprintsFile);
                            $savedFingerprints = json_decode($jsonContent, true);

                            if (is_array($savedFingerprints)) {
                                foreach ($savedFingerprints as $savedFingerprint) {
                                    if ((string) ($savedFingerprint['fingerprint_id'] ?? '') === (string) $fingerprintId) {
                                        $tenantId = $savedFingerprint['tenant_id'] ?? $tenantId;
                                        $tenantName = $savedFingerprint['tenant_name'] ?? $tenantName;
                                        $padId = $savedFingerprint['pad_id'] ?? $padId;
                                        log_message('info', "✅ Fallback JSON match for fingerprint ID $fingerprintId: tenant_id=$tenantId, pad_id=$padId");
                                        break;
                                    }
                                }
                            }
                        }
                    }
                }
            }
        } else {
            // For keypad: lookup tenant name from bookings table
            if (!empty($tenantId)) {
                $booking = $this->bookingModel->find($tenantId);
                if ($booking && !empty($booking['tenant_name'])) {
                    $tenantName = $booking['tenant_name'];
                }
                if ($booking && isset($booking['user_id'])) {
                    $customerId = (int) $booking['user_id'];
                }
            }
        }

        if (empty($customerId) && !empty($tenantId)) {
            $booking = $this->bookingModel->find($tenantId);
            if ($booking && isset($booking['user_id'])) {
                $customerId = (int) $booking['user_id'];
            }
        }

        $bookingForOverdueSync = null;
        if (!empty($tenantId)) {
            $bookingForOverdueSync = $this->bookingModel->find((int) $tenantId);
            if (!empty($bookingForOverdueSync)) {
                $this->overdueAccessService->syncForTenantEmail((string) ($bookingForOverdueSync['tenant_email'] ?? ''));
            }
        }

        $isCompletedRentPolicy = !empty($bookingForOverdueSync) && $this->isCompletedRentBooking($bookingForOverdueSync);
        if ($isCompletedRentPolicy && in_array($accessType, ['fingerprint', 'keypad'], true)) {
            $tenantIdInt = (int) $tenantId;
            if ($tenantIdInt > 0) {
                fingerprint_set_tenant_overdue_manual_enabled($tenantIdInt, false);
                fingerprint_set_tenant_access_enabled($tenantIdInt, false);
                pin_set_tenant_access_enabled($tenantIdInt, false);
            }

            if ($status !== 'denied') {
                log_message('warning', 'Forcing denied access because booking is already Completed Rent. tenant_id=' . $tenantId);
            }
            $status = 'denied';
        }

        if ($accessType === 'fingerprint' && !empty($tenantId) && !fingerprint_is_tenant_access_enabled($tenantId)) {
            if ($status !== 'denied') {
                log_message('warning', 'Forcing denied fingerprint log because tenant fingerprint access is disabled. tenant_id=' . $tenantId);
            }
            $status = 'denied';
        }

        if ($accessType === 'keypad' && !empty($tenantId) && !pin_is_tenant_access_enabled($tenantId)) {
            if ($status !== 'denied') {
                log_message('warning', 'Forcing denied keypad log because tenant PIN access is disabled. tenant_id=' . $tenantId);
            }
            $status = 'denied';
        }
        
        $data = [
            'tenant_id' => $tenantId,
            'customer_id' => $customerId,
            'tenant_name' => $json->tenant_name ?? $tenantName,
            'pad_id' => $padId, // Use the correct pad_id
            'fingerprint_record_id' => $fingerprintRecordId,
            'pin' => $json->pin ?? null,
            'status' => $status,
            'access_type' => $accessType,
            'access_date' => $json->access_date ?? date('Y-m-d'),
            'access_time' => $json->access_time ?? date('H:i:s')
        ];
        
        log_message('info', '📝 Data to be saved: ' . json_encode($data));
        log_message('info', '========================================');

        try {
            if ($this->accessLogModel->logAccess($data)) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Access log saved successfully'
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to save access log'
                ]);
            }
        } catch (\Exception $e) {
            log_message('error', 'Access log error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }

    // Get access logs
    public function getAccessLogs()
    {
        try {
            $assignedPadScopeValues = $this->getAssignedPadScopeValues();
            if (empty($assignedPadScopeValues)) {
                return $this->response->setJSON([
                    'success' => true,
                    'logs' => [],
                    'total' => 0,
                ]);
            }

            // Load complete access history first, then apply staff-assignment scope.
            $logs = $this->accessLogModel->getAllLogs(0);
            $scopeLookup = array_fill_keys($assignedPadScopeValues, true);

            $logs = array_values(array_filter($logs, function($log) use ($scopeLookup) {
                $padValue = trim((string) ($log['pad_id'] ?? ''));
                if ($padValue === '') {
                    return false;
                }

                foreach ($this->getPadScopeVariants($padValue) as $variant) {
                    if (isset($scopeLookup[$variant])) {
                        return true;
                    }
                }

                return false;
            }));
            
            return $this->response->setJSON([
                'success' => true,
                'logs' => $logs,
                'total' => count($logs)
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Get access logs error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }

    // Get occupancy report
    public function getOccupancyReport()
    {
        try {
            $allBookings = $this->bookingModel->findAll();

            if ($this->isCaretakerUser()) {
                $allBookings = array_filter($allBookings, function($booking) {
                    return $this->canAccessPad($booking['pad_id'] ?? null);
                });
            }

            $todayTimestamp = strtotime(date('Y-m-d')) ?: time();
            $occupancyByPad = [];
            
            foreach ($allBookings as $booking) {
                if (strtolower((string) ($booking['status'] ?? '')) !== 'approved') {
                    continue;
                }

                if ($this->isCompletedRentBooking($booking)) {
                    continue;
                }

                if (!$this->isCurrentTenantBooking($booking, $todayTimestamp)) {
                    continue;
                }

                $padLookupKey = $this->normalizeTenantPadKey($booking['pad_id'] ?? '');
                if ($padLookupKey === '') {
                    $padLookupKey = 'booking:' . (string) ($booking['id'] ?? uniqid('booking_', true));
                }

                if (!isset($occupancyByPad[$padLookupKey])
                    || $this->shouldReplaceTenantBookingForPad($booking, $occupancyByPad[$padLookupKey], $todayTimestamp)
                ) {
                    $occupancyByPad[$padLookupKey] = $booking;
                }
            }

            $data = array_map(static function (array $booking): array {
                return [
                    'pad_id' => $booking['pad_id'],
                    'tenant_name' => $booking['tenant_name'],
                    'monthly_rent' => $booking['monthly_rent'],
                    'rent_start_date' => $booking['rent_start_date'],
                    'rent_end_date' => $booking['rent_end_date'],
                    'status' => 'Occupied'
                ];
            }, array_values($occupancyByPad));

            usort($data, static function (array $a, array $b): int {
                $aStart = strtotime((string) ($a['rent_start_date'] ?? '1970-01-01')) ?: 0;
                $bStart = strtotime((string) ($b['rent_start_date'] ?? '1970-01-01')) ?: 0;
                return $bStart <=> $aStart;
            });
            
            return $this->response->setJSON([
                'success' => true,
                'data' => $data
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }

    // Get completed rent report
    public function getCompletedRentReport()
    {
        try {
            $allBookings = $this->bookingModel->findAll();

            if ($this->isCaretakerUser()) {
                $allBookings = array_filter($allBookings, function($booking) {
                    return $this->canAccessPad($booking['pad_id'] ?? null);
                });
            }

            $data = [];

            foreach ($allBookings as $booking) {
                if (!$this->isCompletedRentBooking($booking)) {
                    continue;
                }

                $depositAmount = (float) ($booking['deposit_amount'] ?? 0);
                $depositReturned = (int) ($booking['deposit_returned'] ?? 0) === 1;
                $depositForfeitReason = $this->extractDepositForfeitReason($booking);
                $depositNotes = trim((string) ($booking['deposit_return_notes'] ?? ''));
                $depositReturnedAt = trim((string) ($booking['deposit_returned_at'] ?? ''));

                $depositRule = 'Not Returned';
                $depositReason = 'Deposit is still held.';
                $returnedDepositAmount = 0.0;

                if ($depositAmount <= 0) {
                    $depositRule = 'No Deposit';
                    $depositReason = 'No security deposit recorded.';
                } elseif ($depositReturned) {
                    $depositRule = 'Returned';
                    $returnedDepositAmount = $depositAmount;
                    $returnedAtTs = $depositReturnedAt !== '' ? strtotime($depositReturnedAt) : false;
                    if ($depositNotes !== '' && stripos($depositNotes, '[DEPOSIT_FORFEITED]') !== 0) {
                        $depositReason = $depositNotes;
                    } elseif ($returnedAtTs !== false) {
                        $depositReason = 'Returned on ' . date('M d, Y g:i A', $returnedAtTs);
                    } else {
                        $depositReason = 'Security deposit returned to tenant.';
                    }
                } elseif ($depositForfeitReason !== '') {
                    $depositRule = 'Forfeited';
                    $depositReason = $depositForfeitReason;
                }

                $data[] = [
                    'pad_id' => $booking['pad_id'] ?? 'N/A',
                    'tenant_name' => $booking['tenant_name'] ?? 'N/A',
                    'monthly_rent' => $booking['monthly_rent'] ?? 0,
                    'rent_start_date' => $booking['rent_start_date'] ?? null,
                    'rent_end_date' => $booking['rent_end_date'] ?? null,
                    'deposit_rule' => $depositRule,
                    'returned_deposit_amount' => $returnedDepositAmount,
                    'deposit_reason' => $depositReason,
                    'status' => 'Completed',
                ];
            }

            usort($data, static function (array $a, array $b): int {
                return strtotime((string) ($b['rent_end_date'] ?? '1970-01-01')) <=> strtotime((string) ($a['rent_end_date'] ?? '1970-01-01'));
            });

            return $this->response->setJSON([
                'success' => true,
                'data' => array_values($data),
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
            ]);
        }
    }

    // Get completed visit report
    public function getCompletedVisitReport()
    {
        try {
            $visits = $this->visitModel->findAll();

            if ($this->isCaretakerUser()) {
                $visits = array_filter($visits, function($visit) {
                    return $this->canAccessPad($visit['pad_id'] ?? null);
                });
            }

            $completedVisits = array_values(array_filter($visits, static function($visit) {
                return strtolower(trim((string) ($visit['status'] ?? ''))) === 'completed';
            }));

            usort($completedVisits, static function(array $a, array $b): int {
                $aTime = strtotime((string) ($a['updated_at'] ?? $a['created_at'] ?? '1970-01-01 00:00:00'));
                $bTime = strtotime((string) ($b['updated_at'] ?? $b['created_at'] ?? '1970-01-01 00:00:00'));
                return $bTime <=> $aTime;
            });

            $data = array_map(static function($visit) {
                return [
                    'id' => $visit['id'] ?? null,
                    'pad_id' => $visit['pad_id'] ?? 'N/A',
                    'tenant_name' => $visit['tenant_name'] ?? 'N/A',
                    'tenant_email' => $visit['tenant_email'] ?? 'N/A',
                    'tenant_phone' => $visit['tenant_phone'] ?? 'N/A',
                    'visit_date' => $visit['visit_date'] ?? null,
                    'visit_time' => $visit['visit_time'] ?? null,
                    'completed_at' => $visit['updated_at'] ?? ($visit['created_at'] ?? null),
                    'status' => 'Completed',
                ];
            }, $completedVisits);

            return $this->response->setJSON([
                'success' => true,
                'data' => $data,
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
            ]);
        }
    }

    private function isCompletedRentBooking(array $booking): bool
    {
        $status = strtolower(trim((string) ($booking['status'] ?? '')));
        if ($status === 'completed') {
            return true;
        }

        if ($status !== 'approved') {
            return false;
        }

        $rentEndDate = trim((string) ($booking['rent_end_date'] ?? ''));
        if ($rentEndDate === '') {
            return false;
        }

        $rentEndTs = strtotime($rentEndDate);
        if ($rentEndTs === false) {
            return false;
        }

        if (date('Y-m-d', $rentEndTs) >= date('Y-m-d')) {
            return false;
        }

        $bookingId = (int) ($booking['id'] ?? 0);
        if ($bookingId <= 0) {
            return false;
        }

        $schedules = $this->rentalScheduleModel->getSchedulesByBooking($bookingId);
        if (empty($schedules)) {
            return false;
        }

        foreach ($schedules as $schedule) {
            $scheduleStatus = strtolower(trim((string) ($schedule['status'] ?? 'pending')));
            if ($scheduleStatus !== 'paid') {
                return false;
            }
        }

        return true;
    }

    // Get revenue report
    public function getRevenueReport()
    {
        try {
            $approvedBookings = $this->bookingModel->getByStatus('approved');

            if ($this->isCaretakerUser()) {
                $approvedBookings = array_filter($approvedBookings, function($booking) {
                    return $this->canAccessPad($booking['pad_id'] ?? null);
                });
            }

            $totalRevenue = 0;
            $totalPayments = 0;
            
            foreach ($approvedBookings as $booking) {
                if (!empty($booking['amount_paid'])) {
                    $totalRevenue += $booking['amount_paid'];
                    $totalPayments++;
                }
            }
            
            $averagePayment = $totalPayments > 0 ? $totalRevenue / $totalPayments : 0;
            
            $data = [
                'total_revenue' => $totalRevenue,
                'total_payments' => $totalPayments,
                'average_payment' => round($averagePayment, 2),
                'active_tenants' => count($approvedBookings)
            ];
            
            return $this->response->setJSON([
                'success' => true,
                'data' => $data
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }

    // Get payment status report
    public function getPaymentStatusReport()
    {
        try {
            $approvedBookings = $this->bookingModel->getByStatus('approved');

            if ($this->isCaretakerUser()) {
                $approvedBookings = array_filter($approvedBookings, function($booking) {
                    return $this->canAccessPad($booking['pad_id'] ?? null);
                });
            }

            $bookingIds = [];
            foreach ($approvedBookings as $booking) {
                $bookingId = (int) ($booking['id'] ?? 0);
                if ($bookingId > 0) {
                    $bookingIds[] = $bookingId;
                }
            }

            $latestPaidByBooking = [];
            if (!empty($bookingIds)) {
                $paidSchedules = $this->rentalScheduleModel
                    ->select('id, booking_id, month_number, due_date, amount, payment_date, payment_method, payment_reference, payment_receipt, notes, updated_at')
                    ->whereIn('booking_id', $bookingIds)
                    ->where('status', 'paid')
                    ->orderBy('payment_date', 'DESC')
                    ->orderBy('updated_at', 'DESC')
                    ->orderBy('id', 'DESC')
                    ->findAll();

                foreach ($paidSchedules as $schedule) {
                    $bookingId = (int) ($schedule['booking_id'] ?? 0);
                    if ($bookingId > 0 && !isset($latestPaidByBooking[$bookingId])) {
                        $latestPaidByBooking[$bookingId] = $schedule;
                    }
                }
            }

            $data = [];
            
            foreach ($approvedBookings as $booking) {
                $bookingId = (int) ($booking['id'] ?? 0);
                $latestPaidSchedule = $latestPaidByBooking[$bookingId] ?? null;

                $paymentDate = $latestPaidSchedule['payment_date'] ?? ($booking['last_payment_date'] ?? null);
                $amountPaid = $latestPaidSchedule !== null
                    ? (float) ($latestPaidSchedule['amount'] ?? 0)
                    : (float) ($booking['amount_paid'] ?? 0);

                $paymentMethod = trim((string) ($latestPaidSchedule['payment_method'] ?? ($booking['payment_method'] ?? '')));
                $paymentReference = trim((string) ($latestPaidSchedule['payment_reference'] ?? ''));
                $paymentNotes = trim((string) ($latestPaidSchedule['notes'] ?? ''));

                $paymentReceiptRaw = trim((string) ($latestPaidSchedule['payment_receipt'] ?? ''));
                $paymentReceiptFile = $paymentReceiptRaw !== '' ? basename($paymentReceiptRaw) : '';
                $paymentReceiptUrl = $paymentReceiptFile !== ''
                    ? base_url('staff/receipts/' . rawurlencode($paymentReceiptFile))
                    : '';

                $isPaid = !empty($paymentDate);

                $data[] = [
                    'booking_id' => $bookingId,
                    'latest_schedule_id' => (int) ($latestPaidSchedule['id'] ?? 0),
                    'tenant_id' => $booking['tenant_id'] ?? 'N/A',
                    'tenant_name' => $booking['tenant_name'],
                    'pad_id' => $booking['pad_id'],
                    'monthly_rent' => $booking['monthly_rent'],
                    'last_payment_date' => $isPaid ? $paymentDate : 'No payment yet',
                    'amount_paid' => $amountPaid,
                    'payment_method' => $paymentMethod,
                    'payment_reference' => $paymentReference,
                    'payment_notes' => $paymentNotes,
                    'payment_receipt' => $paymentReceiptRaw,
                    'payment_receipt_url' => $paymentReceiptUrl,
                    'paid_month_number' => $latestPaidSchedule !== null ? (int) ($latestPaidSchedule['month_number'] ?? 0) : 0,
                    'paid_due_date' => $latestPaidSchedule['due_date'] ?? null,
                    'status' => $isPaid ? 'Paid' : 'Pending'
                ];
            }
            
            return $this->response->setJSON([
                'success' => true,
                'data' => $data
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }

    public function getRejectedBookingsReport()
    {
        try {
            $rejectedBookings = $this->bookingModel->getByStatus('rejected');

            if ($this->isCaretakerUser()) {
                $rejectedBookings = array_filter($rejectedBookings, function($booking) {
                    return $this->canAccessPad($booking['pad_id'] ?? null);
                });
            }

            $data = [];

            foreach ($rejectedBookings as $booking) {
                $paymentMethod = trim((string) ($booking['payment_method'] ?? ''));
                $reason = trim((string) ($booking['rejection_reason'] ?? ''));

                $data[] = [
                    'booking_id' => $booking['id'] ?? 0,
                    'tenant_name' => $booking['tenant_name'] ?? 'N/A',
                    'tenant_email' => $booking['tenant_email'] ?? 'N/A',
                    'pad_id' => $booking['pad_id'] ?? 'N/A',
                    'payment_method' => $paymentMethod !== '' ? ucfirst($paymentMethod) : 'N/A',
                    'rejected_at' => $booking['updated_at'] ?? $booking['created_at'] ?? null,
                    'reason' => $reason !== '' ? $reason : 'No reason provided',
                    'status' => 'Rejected',
                ];
            }

            return $this->response->setJSON([
                'success' => true,
                'data' => array_values($data),
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
            ]);
        }
    }

    public function getEarlyEndedContractsReport()
    {
        try {
            $rejectedBookings = $this->bookingModel->getByStatus('rejected');

            if ($this->isCaretakerUser()) {
                $rejectedBookings = array_filter($rejectedBookings, function($booking) {
                    return $this->canAccessPad($booking['pad_id'] ?? null);
                });
            }

            $data = [];

            foreach ($rejectedBookings as $booking) {
                $reasonRaw = trim((string) ($booking['rejection_reason'] ?? ''));
                $normalizedReason = strtolower($reasonRaw);
                $isEarlyEnded = strpos($normalizedReason, '[early_contract_end]') !== false
                    || strpos($normalizedReason, 'contract ended early') !== false;

                if (!$isEarlyEnded) {
                    continue;
                }

                $displayReason = trim(str_ireplace('[EARLY_CONTRACT_END]', '', $reasonRaw));
                if ($displayReason === '') {
                    $displayReason = 'Contract ended early by staff.';
                }

                $data[] = [
                    'booking_id' => $booking['id'] ?? 0,
                    'tenant_name' => $booking['tenant_name'] ?? 'N/A',
                    'tenant_email' => $booking['tenant_email'] ?? 'N/A',
                    'pad_id' => $booking['pad_id'] ?? 'N/A',
                    'ended_at' => $booking['updated_at'] ?? $booking['created_at'] ?? null,
                    'reason' => $displayReason,
                    'deposit_return' => 'Forfeited',
                    'status' => 'Early Ended',
                ];
            }

            return $this->response->setJSON([
                'success' => true,
                'data' => array_values($data),
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
            ]);
        }
    }
    
    private function findPadRecordByReference($padReference): ?array
    {
        $reference = trim((string) $padReference);
        if ($reference === '') {
            return null;
        }

        // Prioritize pad_code first because booking pad_id is typically stored as pad code
        // and can be numeric (e.g. "5"), which may conflict with an unrelated pads.id.
        $padByCode = $this->padModel->getByCode($reference);
        if (is_array($padByCode) && !empty($padByCode)) {
            return $padByCode;
        }

        if (ctype_digit($reference)) {
            $padById = $this->padModel->find((int) $reference);
            if (is_array($padById) && !empty($padById)) {
                return $padById;
            }
        }

        $withoutPrefix = trim((string) preg_replace('/^PAD\s+/i', '', $reference));
        if ($withoutPrefix !== '' && strcasecmp($withoutPrefix, $reference) !== 0) {
            $padByCode = $this->padModel->getByCode($withoutPrefix);
            if (is_array($padByCode) && !empty($padByCode)) {
                return $padByCode;
            }

            if (ctype_digit($withoutPrefix)) {
                $padById = $this->padModel->find((int) $withoutPrefix);
                if (is_array($padById) && !empty($padById)) {
                    return $padById;
                }
            }
        }

        return null;
    }

    private function extractPadCapacityLimit($capacityText): ?int
    {
        $text = trim((string) $capacityText);
        if ($text === '') {
            return null;
        }

        preg_match_all('/\d+/', $text, $matches);
        if (empty($matches[0])) {
            return null;
        }

        $numbers = array_map('intval', $matches[0]);
        $numbers = array_values(array_filter($numbers, static fn($value): bool => $value > 0));

        if (empty($numbers)) {
            return null;
        }

        return max($numbers);
    }

    private function shouldIncludeNumericPadIdVariant(array $pad): bool
    {
        $currentPadId = trim((string) ($pad['id'] ?? ''));
        if ($currentPadId === '' || !ctype_digit($currentPadId)) {
            return false;
        }

        $conflictingPad = $this->padModel->getByCode($currentPadId);
        if (!is_array($conflictingPad) || empty($conflictingPad)) {
            return true;
        }

        $conflictingPadId = trim((string) ($conflictingPad['id'] ?? ''));
        return $conflictingPadId === '' || $conflictingPadId === $currentPadId;
    }

    private function checkPadFingerprintCapacity($tenantId, $requestedPadId): array
    {
        $defaultMeta = [
            'registered_count' => 0,
            'capacity_limit' => 0,
            'is_full' => false,
            'capacity_text' => '',
            'pad_label' => trim((string) $requestedPadId),
        ];

        $booking = $this->bookingModel->find($tenantId);
        $bookingPadId = trim((string) ($booking['pad_id'] ?? ''));

        $resolvedPadId = trim((string) $requestedPadId);
        if ($resolvedPadId === '') {
            $resolvedPadId = $bookingPadId;
        }

        if ($resolvedPadId === '') {
            return [
                'ok' => false,
                'message' => 'Pad ID is required for fingerprint enrollment.',
                ...$defaultMeta,
            ];
        }

        if (!$this->canAccessPad($resolvedPadId)) {
            return [
                'ok' => false,
                'message' => 'You do not have access to this pad.',
                ...$defaultMeta,
            ];
        }

        $pad = $this->findPadRecordByReference($resolvedPadId);
        if ($pad === null && $bookingPadId !== '' && $bookingPadId !== $resolvedPadId) {
            $pad = $this->findPadRecordByReference($bookingPadId);
        }

        if ($pad === null) {
            return [
                'ok' => false,
                'message' => 'Unable to find pad details for this tenant.',
                ...$defaultMeta,
            ];
        }

        $capacityText = trim((string) ($pad['capacity'] ?? ''));
        if ($capacityText === '') {
            $capacityText = trim((string) ($pad['suitable_for'] ?? ''));
        }

        $capacityLimit = $this->extractPadCapacityLimit($capacityText);
        $padLabel = trim((string) ($pad['pad_code'] ?? $resolvedPadId));

        if ($capacityLimit === null || $capacityLimit <= 0) {
            return [
                'ok' => false,
                'message' => 'Pad ' . $padLabel . ' has invalid capacity format ("' . ($capacityText !== '' ? $capacityText : 'empty') . '"). Please set a numeric capacity such as "2" or "2-3 persons".',
                'registered_count' => 0,
                'capacity_limit' => 0,
                'is_full' => false,
                'capacity_text' => $capacityText,
                'pad_label' => $padLabel,
            ];
        }

        $padIdForStorage = $bookingPadId !== ''
            ? $bookingPadId
            : ($resolvedPadId !== '' ? $resolvedPadId : (string) ($pad['pad_code'] ?? $pad['id'] ?? ''));

        $variantMap = [];
        $variantSources = [
            $resolvedPadId,
            $bookingPadId,
            $padIdForStorage,
            (string) ($pad['pad_code'] ?? ''),
        ];

        if ($this->shouldIncludeNumericPadIdVariant($pad)) {
            $variantSources[] = (string) ($pad['id'] ?? '');
        }

        foreach ($variantSources as $source) {
            foreach ($this->getPadScopeVariants($source) as $variant) {
                $variantMap[$variant] = true;
            }
        }

        $padVariants = array_keys($variantMap);
        if (empty($padVariants)) {
            $padVariants[] = $padIdForStorage;
        }

        $normalizedTenantId = (int) $tenantId;

        $builder = $this->fingerprintModel->where('status', 'active');
        if ($normalizedTenantId > 0) {
            $builder->where('tenant_id', $normalizedTenantId);
        }
        $builder->groupStart();
        foreach ($padVariants as $index => $variant) {
            if ($index === 0) {
                $builder->where('pad_id', $variant);
            } else {
                $builder->orWhere('pad_id', $variant);
            }
        }
        $builder->groupEnd();
        $registeredCount = (int) $builder->countAllResults();

        if ($registeredCount >= $capacityLimit) {
            return [
                'ok' => false,
                'message' => 'Pad ' . $padLabel . ' is already full for fingerprint registration (' . $registeredCount . '/' . $capacityLimit . ' based on capacity "' . $capacityText . '").',
                'registered_count' => $registeredCount,
                'capacity_limit' => $capacityLimit,
                'is_full' => true,
                'capacity_text' => $capacityText,
                'pad_label' => $padLabel,
            ];
        }

        return [
            'ok' => true,
            'pad_id_for_storage' => $padIdForStorage,
            'registered_count' => $registeredCount,
            'capacity_limit' => $capacityLimit,
            'is_full' => false,
            'capacity_text' => $capacityText,
            'pad_label' => $padLabel,
        ];
    }

    private function ensureHouseholdFingerprintApproval(int $tenantId, string $tenantName, string $padId, bool $createRequestIfMissing = true, string $householdMemberName = ''): array
    {
        $booking = $this->bookingModel->find($tenantId);
        if (empty($booking)) {
            return [
                'approved' => false,
                'message' => 'Unable to locate tenant booking for approval.',
            ];
        }

        $recipientEmail = strtolower(trim((string) ($booking['tenant_email'] ?? '')));
        $recipientUserId = (int) ($booking['user_id'] ?? 0);
        $resolvedTenantName = trim((string) ($booking['tenant_name'] ?? $tenantName));
        $resolvedPadId = trim((string) ($booking['pad_id'] ?? $padId));
        $resolvedRegistrantName = trim($householdMemberName);
        $registrantLabel = $resolvedRegistrantName !== '' ? $resolvedRegistrantName : 'Not specified';

        if ($recipientEmail === '' && $recipientUserId <= 0) {
            return [
                'approved' => false,
                'message' => 'Tenant account is missing email/user mapping. Cannot request household approval.',
            ];
        }

        $db = \Config\Database::connect();

        $grantRow = $db->table('notifications')
            ->where('recipient_role', 'tenant')
            ->where('booking_id', $tenantId)
            ->where('type', 'success')
            ->where('is_read', 0)
            ->like('event_key', 'household-fingerprint-grant:' . $tenantId . ':', 'after')
            ->orderBy('id', 'DESC')
            ->get()
            ->getRowArray();

        if (!empty($grantRow)) {
            return [
                'approved' => true,
                'grant_id' => (int) ($grantRow['id'] ?? 0),
                'tenant_name' => $resolvedTenantName,
                'pad_id' => $resolvedPadId,
            ];
        }

        if (!$createRequestIfMissing) {
            return [
                'approved' => false,
                'tenant_name' => $resolvedTenantName,
                'household_member_name' => $resolvedRegistrantName,
                'message' => 'Waiting for approval ni ' . ($resolvedTenantName !== '' ? $resolvedTenantName : 'tenant') . ' for household registrant "' . $registrantLabel . '". Please ask tenant to tap Allow in notifications before registering household fingerprint.',
            ];
        }

        $pendingRequest = $db->table('notifications')
            ->where('recipient_role', 'tenant')
            ->where('booking_id', $tenantId)
            ->where('type', 'warning')
            ->where('is_read', 0)
            ->like('event_key', 'household-fingerprint-request:' . $tenantId . ':', 'after')
            ->orderBy('id', 'DESC')
            ->get()
            ->getRowArray();

        if (empty($pendingRequest)) {
            $requestEventKey = 'household-fingerprint-request:' . $tenantId . ':' . time();
            $this->notificationModel->insert([
                'title' => 'Household Fingerprint Approval Needed',
                'message' => 'Staff requested to register a household fingerprint for Pad ' . ($resolvedPadId !== '' ? $resolvedPadId : '-') . '. Name to register: ' . $registrantLabel . '. Please Allow or Deny this request in your notifications.',
                'type' => 'warning',
                'recipient_role' => 'tenant',
                'recipient_email' => $recipientEmail,
                'recipient_user_id' => $recipientUserId > 0 ? $recipientUserId : null,
                'booking_id' => $tenantId,
                'pad_id' => $resolvedPadId,
                'event_key' => $requestEventKey,
                'is_read' => 0,
            ]);
        } else {
            $this->notificationModel->update((int) ($pendingRequest['id'] ?? 0), [
                'message' => 'Staff requested to register a household fingerprint for Pad ' . ($resolvedPadId !== '' ? $resolvedPadId : '-') . '. Name to register: ' . $registrantLabel . '. Please Allow or Deny this request in your notifications.',
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
        }

        return [
            'approved' => false,
            'tenant_name' => $resolvedTenantName,
            'household_member_name' => $resolvedRegistrantName,
            'message' => 'Waiting for approval ni ' . ($resolvedTenantName !== '' ? $resolvedTenantName : 'tenant') . ' for household registrant "' . $registrantLabel . '". Approval request was sent, please wait for tenant Allow before registering household fingerprint.',
        ];
    }

    private function consumeHouseholdFingerprintApprovalGrant(?int $grantId): void
    {
        $resolvedGrantId = (int) ($grantId ?? 0);
        if ($resolvedGrantId <= 0) {
            return;
        }

        try {
            $grantRow = $this->notificationModel->find($resolvedGrantId);
            $eventKey = trim((string) ($grantRow['event_key'] ?? ''));

            $consumedEventKey = $eventKey;
            if (strpos($eventKey, 'household-fingerprint-grant:') === 0) {
                $consumedEventKey = preg_replace('/^household-fingerprint-grant:/', 'household-fingerprint-grant-used:', $eventKey, 1);
            }

            $this->notificationModel->update($resolvedGrantId, [
                'is_read' => 1,
                'type' => 'info',
                'event_key' => $consumedEventKey,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'Failed to consume household fingerprint approval grant: ' . $e->getMessage());
        }
    }

    private function getHouseholdApprovalGrantById(int $tenantId, int $grantId): ?array
    {
        if ($tenantId <= 0 || $grantId <= 0) {
            return null;
        }

        $grant = $this->notificationModel->find($grantId);
        if (empty($grant)) {
            return null;
        }

        $recipientRole = strtolower(trim((string) ($grant['recipient_role'] ?? '')));
        $bookingId = (int) ($grant['booking_id'] ?? 0);
        $type = strtolower(trim((string) ($grant['type'] ?? '')));
        $eventKey = trim((string) ($grant['event_key'] ?? ''));

        if ($recipientRole !== 'tenant' || $bookingId !== $tenantId || $type !== 'success') {
            return null;
        }

        if (strpos($eventKey, 'household-fingerprint-grant:' . $tenantId . ':') !== 0) {
            return null;
        }

        return $grant;
    }

    // Enroll fingerprint and send to Arduino
    public function enrollFingerprint()
    {
        if (!$this->request->is('post')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid request method']);
        }

        $json = $this->request->getJSON();
        
        $tenantId = $json->tenant_id ?? null;
        $tenantName = $json->tenant_name ?? null;
        $padId = $json->pad_id ?? null;
        $registrationType = strtolower(trim((string) ($json->registration_type ?? 'primary')));
        $householdMemberName = trim((string) ($json->household_member_name ?? ''));
        $fingerLabel = strtolower(trim((string) ($json->finger_label ?? '')));
        $allowedFingerLabels = ['thumb', 'index', 'middle', 'ring', 'pinky'];

        if (!$tenantId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Tenant ID is required']);
        }

        if ($registrationType === 'household' && $householdMemberName === '') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Please provide the household registrant name before registering.',
            ]);
        }

        if ($fingerLabel !== '' && !in_array($fingerLabel, $allowedFingerLabels, true)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid finger type. Please choose Thumb, Index, Middle, Ring, or Pinky.',
            ]);
        }

        $capacityCheck = $this->checkPadFingerprintCapacity($tenantId, $padId);
        if (!$capacityCheck['ok']) {
            return $this->response->setJSON([
                'success' => false,
                'message' => $capacityCheck['message'],
            ]);
        }

        $padId = $capacityCheck['pad_id_for_storage'] ?? $padId;

        $approvalGrantId = 0;
        if ($registrationType === 'household') {
            $approval = $this->ensureHouseholdFingerprintApproval((int) $tenantId, (string) $tenantName, (string) $padId, true, $householdMemberName);
            if (!($approval['approved'] ?? false)) {
                return $this->response->setJSON([
                    'success' => false,
                    'requires_approval' => true,
                    'waiting_for_approval' => true,
                    'tenant_name' => $approval['tenant_name'] ?? (string) $tenantName,
                    'message' => $approval['message'] ?? 'Tenant approval is required before registering household fingerprint.',
                ]);
            }

            $approvalGrantId = (int) ($approval['grant_id'] ?? 0);
        }

        try {
            // Get next available fingerprint ID from database
            $fingerprintId = $this->fingerprintModel->getNextAvailableFingerprintId();
            if ($fingerprintId === null) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'All fingerprint slots (1-50) are used. Please delete unused fingerprints.'
                ]);
            }
            
            // Send fingerprint registration command to ESP32/Arduino.
            // Support both endpoint variants used by different firmware builds.
            $endpointCandidates = ['enroll-fingerprint', 'register-fingerprint'];
            
            $arduinoData = [
                'tenant_id' => $tenantId,
                'tenant_name' => $tenantName,
                'pad_id' => $padId,
                'fingerprint_id' => $fingerprintId
            ];

            if ($householdMemberName !== '') {
                $arduinoData['household_member_name'] = $householdMemberName;
            }

            if ($fingerLabel !== '') {
                $arduinoData['finger_label'] = $fingerLabel;
            }
            
            $response = null;
            $httpCode = 0;
            $error = '';
            $lastError = '';
            $usedEndpoint = '';

            foreach ($endpointCandidates as $endpoint) {
                $arduinoUrl = esp32_base_url($endpoint);

                $ch = curl_init($arduinoUrl);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($arduinoData));
                curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
                curl_setopt($ch, CURLOPT_TIMEOUT, 30);

                $response = curl_exec($ch);
                $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                $error = curl_error($ch);
                curl_close($ch);

                if ($error) {
                    $lastError = $error;
                    continue;
                }

                if ($httpCode === 404) {
                    continue;
                }

                $usedEndpoint = $endpoint;
                break;
            }

            if ($lastError && $usedEndpoint === '' && $httpCode === 0) {
                log_message('error', 'Arduino connection error: ' . $lastError);
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Arduino offline: ' . $lastError
                ]);
            }

            if ($usedEndpoint === '' && $httpCode === 404) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Arduino endpoint not found (tried /enroll-fingerprint and /register-fingerprint). Please update ESP32 firmware.'
                ]);
            }
            
            if ($httpCode >= 200 && $httpCode < 300) {
                // Do NOT save to DB yet — Arduino still needs to complete the two-scan process.
                // The frontend polls /enrollment-status and calls /save-fingerprint-to-db on success.
                $statusEndpoint = $usedEndpoint === 'register-fingerprint' ? 'register-status' : 'enrollment-status';
                return $this->response->setJSON([
                    'success' => true, 
                    'message' => 'Enrollment started. Place finger on sensor.',
                    'fingerprint_id' => $fingerprintId,
                    'status_endpoint' => $statusEndpoint,
                    'approval_grant_id' => $approvalGrantId,
                    'household_member_name' => $householdMemberName,
                    'finger_label' => $fingerLabel,
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Arduino returned error code: ' . $httpCode
                ]);
            }
            
        } catch (\Exception $e) {
            log_message('error', 'Fingerprint enrollment error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false, 
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }
    
    // Save fingerprint enrollment to database (called after ESP32 enrollment)
    public function saveFingerprintToDb()
    {
        if (!$this->request->is('post')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid request method']);
        }

        $json = $this->request->getJSON();
        
        $tenantId = $json->tenant_id ?? null;
        $tenantName = $json->tenant_name ?? null;
        $padId = $json->pad_id ?? null;
        $fingerprintId = $json->fingerprint_id ?? null;
        $registrationType = strtolower(trim((string) ($json->registration_type ?? 'primary')));
        $approvalGrantId = (int) ($json->approval_grant_id ?? 0);
        $householdMemberName = trim((string) ($json->household_member_name ?? ''));
        $fingerLabel = strtolower(trim((string) ($json->finger_label ?? '')));
        $allowedFingerLabels = ['thumb', 'index', 'middle', 'ring', 'pinky'];
        $isHouseholdRegistration = $registrationType === 'household' || $approvalGrantId > 0 || $householdMemberName !== '';

        // Enhanced logging
        log_message('info', '=== FINGERPRINT SAVE REQUEST ===');
        log_message('info', 'Tenant ID: ' . $tenantId);
        log_message('info', 'Tenant Name: ' . $tenantName);
        log_message('info', 'Pad ID: ' . $padId);
        log_message('info', 'Fingerprint ID: ' . $fingerprintId);

        if (!$tenantId || !$fingerprintId) {
            log_message('error', 'Missing required fields: tenant_id=' . $tenantId . ', fingerprint_id=' . $fingerprintId);
            return $this->response->setJSON([
                'success' => false, 
                'message' => 'Tenant ID and Fingerprint ID are required'
            ]);
        }

        $fingerprintId = (int) $fingerprintId;
        if ($fingerprintId <= 0 || $fingerprintId > FingerprintModel::MAX_FINGERPRINT_ID) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid fingerprint ID. Please retry fingerprint registration.',
            ]);
        }

        if ($isHouseholdRegistration && $householdMemberName === '') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Household registrant name is required.',
            ]);
        }

        if ($fingerLabel !== '' && !in_array($fingerLabel, $allowedFingerLabels, true)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid finger type. Please choose Thumb, Index, Middle, Ring, or Pinky.',
            ]);
        }

        $capacityCheck = $this->checkPadFingerprintCapacity($tenantId, $padId);
        if (!$capacityCheck['ok']) {
            return $this->response->setJSON([
                'success' => false,
                'message' => $capacityCheck['message'],
            ]);
        }

        $padId = $capacityCheck['pad_id_for_storage'] ?? $padId;

        if ($isHouseholdRegistration) {
            $grantRow = $this->getHouseholdApprovalGrantById((int) $tenantId, $approvalGrantId);

            if (!empty($grantRow)) {
                $approvalGrantId = (int) ($grantRow['id'] ?? 0);
            } else {
                $approval = $this->ensureHouseholdFingerprintApproval((int) $tenantId, (string) $tenantName, (string) $padId, false, $householdMemberName);
                if (!($approval['approved'] ?? false)) {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => $approval['message'] ?? 'Tenant approval is required before registering household fingerprint.',
                    ]);
                }

                if ($approvalGrantId <= 0) {
                    $approvalGrantId = (int) ($approval['grant_id'] ?? 0);
                }
            }
        }

        $customerId = null;
        $booking = $this->bookingModel->find($tenantId);
        if ($booking && isset($booking['user_id'])) {
            $customerId = (int) $booking['user_id'];
        }

        $tenantNotificationEmail = strtolower(trim((string) ($booking['tenant_email'] ?? '')));
        $tenantNotificationUserId = (int) ($booking['user_id'] ?? 0);

        $storedFingerprintName = trim((string) $tenantName);
        if ($registrationType === 'household' && $householdMemberName !== '') {
            $storedFingerprintName = $householdMemberName;
        }

        $savedSuccessfully = false;

        try {
            // Save to database
            log_message('info', 'Attempting to save fingerprint to database...');
            $result = $this->fingerprintModel->createFingerprint([
                'tenant_id' => $tenantId,
                'customer_id' => $customerId,
                'tenant_name' => $storedFingerprintName,
                'pad_id' => $padId,
                'fingerprint_id' => $fingerprintId,
                'finger_label' => $fingerLabel !== '' ? $fingerLabel : null,
                'status' => 'active',
                'enrolled_by' => 'staff'
            ]);
            
            log_message('info', 'Database insert result: ' . ($result ? 'SUCCESS' : 'FAILED'));

            if (!$result) {
                $modelErrors = $this->fingerprintModel->errors();
                $dbError = \Config\Database::connect()->error();

                $reasonParts = [];
                if (!empty($modelErrors)) {
                    $reasonParts[] = implode(' ', array_values($modelErrors));
                }

                $dbErrorMessage = trim((string) ($dbError['message'] ?? ''));
                if ($dbErrorMessage !== '') {
                    $reasonParts[] = $dbErrorMessage;
                }

                $failureReason = !empty($reasonParts)
                    ? implode(' | ', $reasonParts)
                    : 'Unknown database insert failure.';

                throw new \RuntimeException($failureReason);
            }
            
            // Also save to JSON file for backup
            $fingerprintsFile = WRITEPATH . 'data/fingerprints.json';
            $fingerprintsDir = dirname($fingerprintsFile);
            
            if (!is_dir($fingerprintsDir)) {
                mkdir($fingerprintsDir, 0755, true);
            }
            
            $fingerprints = [];
            if (file_exists($fingerprintsFile)) {
                $content = file_get_contents($fingerprintsFile);
                $fingerprints = json_decode($content, true) ?? [];
            }
            
            $fingerprintData = [
                'tenant_id' => $tenantId,
                'tenant_name' => $storedFingerprintName,
                'pad_id' => $padId,
                'fingerprint_id' => $fingerprintId,
                'finger_label' => $fingerLabel,
                'registration_type' => $registrationType,
                'household_member_name' => $householdMemberName,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ];
            
            // Keep latest per fingerprint_id in JSON backup.
            $found = false;
            foreach ($fingerprints as $index => $existingFingerprint) {
                if ((string) ($existingFingerprint['fingerprint_id'] ?? '') === (string) $fingerprintId) {
                    $fingerprints[$index] = $fingerprintData;
                    $found = true;
                    break;
                }
            }
            
            if (!$found) {
                $fingerprints[] = $fingerprintData;
            }
            
            file_put_contents($fingerprintsFile, json_encode($fingerprints, JSON_PRETTY_PRINT));
            log_message('info', 'JSON file updated successfully');

            $notificationRecipientEmail = $tenantNotificationEmail;
            $notificationRecipientUserId = $tenantNotificationUserId;

            if ($approvalGrantId > 0) {
                $grantNotification = $this->notificationModel->find($approvalGrantId);
                if (!empty($grantNotification) && strtolower(trim((string) ($grantNotification['recipient_role'] ?? ''))) === 'tenant') {
                    $grantEmail = strtolower(trim((string) ($grantNotification['recipient_email'] ?? '')));
                    $grantUserId = (int) ($grantNotification['recipient_user_id'] ?? 0);
                    if ($grantEmail !== '') {
                        $notificationRecipientEmail = $grantEmail;
                    }
                    if ($grantUserId > 0) {
                        $notificationRecipientUserId = $grantUserId;
                    }
                }
            }

            if ($isHouseholdRegistration && $storedFingerprintName !== '' && ($notificationRecipientEmail !== '' || $notificationRecipientUserId > 0)) {
                $notificationPayload = [
                    'title' => 'Household Fingerprint Registered',
                    'message' => 'Household member "' . $storedFingerprintName . '" is now registered for fingerprint access on Pad ' . ($padId !== '' ? $padId : '-') . '.',
                    'type' => 'success',
                    'recipient_role' => 'tenant',
                    'booking_id' => (int) $tenantId,
                    'pad_id' => $padId,
                ];

                if ($notificationRecipientEmail !== '') {
                    $notificationPayload['recipient_email'] = $notificationRecipientEmail;
                }

                if ($notificationRecipientUserId > 0) {
                    $notificationPayload['recipient_user_id'] = $notificationRecipientUserId;
                }

                $notificationEventKey = 'household-fingerprint-registered:'
                    . (int) $tenantId . ':'
                    . (int) $fingerprintId . ':'
                    . str_replace('.', '', (string) microtime(true));

                $notificationCreated = $this->notificationModel->createUnique($notificationEventKey, $notificationPayload);

                log_message(
                    'info',
                    'Household registration notification '
                    . ($notificationCreated ? 'created' : 'failed')
                    . ' for tenant_id=' . (int) $tenantId
                    . ', fingerprint_id=' . (int) $fingerprintId
                    . ', recipient_email=' . ($notificationRecipientEmail !== '' ? $notificationRecipientEmail : '-')
                    . ', recipient_user_id=' . $notificationRecipientUserId
                );
            } elseif ($isHouseholdRegistration && $storedFingerprintName !== '') {
                log_message(
                    'warning',
                    'Skipped household registration notification due to missing tenant recipient mapping for tenant_id='
                    . (int) $tenantId
                    . ', fingerprint_id=' . (int) $fingerprintId
                );
            }

            $savedSuccessfully = true;
            fingerprint_set_tenant_access_enabled((int) $tenantId, true);
            
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Fingerprint saved to database successfully',
                'data' => [
                    'tenant_id' => $tenantId,
                    'customer_id' => $customerId,
                    'fingerprint_id' => $fingerprintId,
                    'tenant_name' => $storedFingerprintName,
                    'finger_label' => $fingerLabel,
                    'household_member_name' => $householdMemberName,
                ]
            ]);
            
        } catch (\Throwable $e) {
            $errorMessage = $e->getMessage();
            if (stripos($errorMessage, 'unique_tenant') !== false) {
                $errorMessage = 'Database still has one-fingerprint-per-tenant rule. Run allow_household_fingerprints.sql then try again.';
            }

            log_message('error', 'Database save error: ' . $e->getMessage());
            log_message('error', 'Stack trace: ' . $e->getTraceAsString());
            return $this->response->setJSON([
                'success' => false, 
                'message' => 'Database error: ' . $errorMessage
            ]);
        } finally {
            if ($savedSuccessfully && $isHouseholdRegistration && $approvalGrantId > 0) {
                $this->consumeHouseholdFingerprintApprovalGrant($approvalGrantId);
            }
        }
    }

    private function sendFingerprintAccessToggleCommand(int $tenantId, int $fingerprintId, bool $enabled): array
    {
        $endpoint = $enabled ? 'enable-fingerprint' : 'disable-fingerprint';
        $arduinoUrl = esp32_base_url($endpoint);

        $payload = [
            'tenant_id' => $tenantId,
            'fingerprint_id' => $fingerprintId,
            'enabled' => $enabled,
        ];

        $ch = curl_init($arduinoUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);

        $response = curl_exec($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        $decoded = null;
        if (is_string($response) && trim($response) !== '') {
            $parsed = json_decode($response, true);
            if (is_array($parsed)) {
                $decoded = $parsed;
            }
        }

        $deviceReportedSuccess = null;
        $deviceMessage = '';
        if (is_array($decoded)) {
            if (array_key_exists('success', $decoded)) {
                $deviceReportedSuccess = (bool) $decoded['success'];
            }
            if (!empty($decoded['error']) && is_string($decoded['error'])) {
                $deviceMessage = trim($decoded['error']);
            } elseif (!empty($decoded['message']) && is_string($decoded['message'])) {
                $deviceMessage = trim($decoded['message']);
            }
        }

        $unsupported = $httpCode === 404;
        $ok = !$error
            && $httpCode >= 200
            && $httpCode < 300
            && ($deviceReportedSuccess !== false);

        return [
            'ok' => $ok,
            'unsupported' => $unsupported,
            'http_code' => $httpCode,
            'error' => $error,
            'device_message' => $deviceMessage,
            'response' => is_string($response) ? $response : '',
        ];
    }

    private function sendPinDeleteCommand(int $tenantId): array
    {
        $arduinoUrl = esp32_base_url('delete-pin');

        $payload = [
            'tenant_id' => $tenantId,
        ];

        $ch = curl_init($arduinoUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);

        $response = curl_exec($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        $decoded = null;
        if (is_string($response) && trim($response) !== '') {
            $parsed = json_decode($response, true);
            if (is_array($parsed)) {
                $decoded = $parsed;
            }
        }

        $deviceReportedSuccess = null;
        $deviceMessage = '';
        if (is_array($decoded)) {
            if (array_key_exists('success', $decoded)) {
                $deviceReportedSuccess = (bool) $decoded['success'];
            }
            if (!empty($decoded['error']) && is_string($decoded['error'])) {
                $deviceMessage = trim($decoded['error']);
            } elseif (!empty($decoded['message']) && is_string($decoded['message'])) {
                $deviceMessage = trim($decoded['message']);
            }
        }

        $unsupported = $httpCode === 404;
        $ok = !$error
            && $httpCode >= 200
            && $httpCode < 300
            && ($deviceReportedSuccess !== false);

        return [
            'ok' => $ok,
            'unsupported' => $unsupported,
            'http_code' => $httpCode,
            'error' => $error,
            'device_message' => $deviceMessage,
            'response' => is_string($response) ? $response : '',
        ];
    }

    private function sendFingerprintDeleteCommand(int $tenantId, int $fingerprintId): array
    {
        $arduinoUrl = esp32_base_url('delete-fingerprint');

        $payload = [
            'tenant_id' => $tenantId,
            'fingerprint_id' => $fingerprintId,
        ];

        $ch = curl_init($arduinoUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);

        $response = curl_exec($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        $decoded = null;
        if (is_string($response) && trim($response) !== '') {
            $parsed = json_decode($response, true);
            if (is_array($parsed)) {
                $decoded = $parsed;
            }
        }

        $deviceReportedSuccess = null;
        $deviceMessage = '';
        if (is_array($decoded)) {
            if (array_key_exists('success', $decoded)) {
                $deviceReportedSuccess = (bool) $decoded['success'];
            }
            if (!empty($decoded['error']) && is_string($decoded['error'])) {
                $deviceMessage = trim($decoded['error']);
            } elseif (!empty($decoded['message']) && is_string($decoded['message'])) {
                $deviceMessage = trim($decoded['message']);
            }
        }

        $unsupported = $httpCode === 404;
        $ok = !$error
            && $httpCode >= 200
            && $httpCode < 300
            && ($deviceReportedSuccess !== false);

        return [
            'ok' => $ok,
            'unsupported' => $unsupported,
            'http_code' => $httpCode,
            'error' => $error,
            'device_message' => $deviceMessage,
            'response' => is_string($response) ? $response : '',
        ];
    }

    private function removeTenantFingerprintsFromJson(int $tenantId, array $fingerprintIds = []): void
    {
        $fingerprintsFile = WRITEPATH . 'data/fingerprints.json';
        if (!file_exists($fingerprintsFile)) {
            return;
        }

        $content = file_get_contents($fingerprintsFile);
        $fingerprints = json_decode((string) $content, true);
        if (!is_array($fingerprints)) {
            return;
        }

        $fingerprintIds = array_map('intval', array_filter($fingerprintIds, static fn($id) => (int) $id > 0));
        $fingerprintIds = array_values(array_unique($fingerprintIds));

        $updatedFingerprints = [];
        foreach ($fingerprints as $fingerprint) {
            $entryTenantId = (int) ($fingerprint['tenant_id'] ?? 0);
            $entryFingerprintId = (int) ($fingerprint['fingerprint_id'] ?? 0);

            $matchesTenant = $tenantId > 0 && $entryTenantId === $tenantId;
            $matchesFingerprintId = $entryFingerprintId > 0 && in_array($entryFingerprintId, $fingerprintIds, true);

            if (!($matchesTenant || $matchesFingerprintId)) {
                $updatedFingerprints[] = $fingerprint;
            }
        }

        file_put_contents($fingerprintsFile, json_encode($updatedFingerprints, JSON_PRETTY_PRINT));
    }

    private function revokeFingerprintAccessForRemovedTenant(int $tenantId): array
    {
        if ($tenantId <= 0) {
            return [
                'device_synced' => true,
                'device_synced_count' => 0,
                'device_failed_count' => 0,
                'device_errors' => [],
            ];
        }

        fingerprint_set_tenant_overdue_manual_enabled($tenantId, false);
        fingerprint_set_tenant_access_enabled($tenantId, false);

        $fingerprintRows = $this->fingerprintModel->getAllByTenantId($tenantId);
        $fingerprintIds = [];
        foreach ($fingerprintRows as $row) {
            $fingerprintId = (int) ($row['fingerprint_id'] ?? 0);
            if ($fingerprintId > 0) {
                $fingerprintIds[$fingerprintId] = true;
            }
        }

        $fingerprintIds = array_map('intval', array_keys($fingerprintIds));
        sort($fingerprintIds);

        $deviceSyncedCount = 0;
        $deviceFailedCount = 0;
        $deviceErrors = [];

        foreach ($fingerprintIds as $fingerprintId) {
            $deviceResult = $this->sendFingerprintDeleteCommand($tenantId, $fingerprintId);
            if (!empty($deviceResult['ok'])) {
                $deviceSyncedCount++;
            } else {
                $deviceFailedCount++;

                if (!empty($deviceResult['error'])) {
                    $deviceErrors[] = (string) $deviceResult['error'];
                } elseif (!empty($deviceResult['device_message'])) {
                    $deviceErrors[] = (string) $deviceResult['device_message'];
                } elseif (!empty($deviceResult['http_code'])) {
                    $deviceErrors[] = 'HTTP ' . (int) $deviceResult['http_code'];
                }
            }

            $this->fingerprintModel->softDeleteByFingerprintId($fingerprintId);
        }

        // Ensure any remaining tenant rows are disabled even if fingerprint_id was missing/invalid.
        $this->fingerprintModel->softDelete($tenantId);
        $this->removeTenantFingerprintsFromJson($tenantId, $fingerprintIds);
        fingerprint_set_tenant_access_enabled($tenantId, false);

        return [
            'device_synced' => $deviceFailedCount === 0,
            'device_synced_count' => $deviceSyncedCount,
            'device_failed_count' => $deviceFailedCount,
            'device_errors' => array_values(array_unique(array_filter(array_map(static function ($errorText) {
                return trim((string) $errorText);
            }, $deviceErrors)))),
        ];
    }

    public function toggleFingerprintAccess()
    {
        if (!$this->request->is('post')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid request method']);
        }

        $json = $this->request->getJSON();
        if (!$json || !is_object($json)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid JSON payload']);
        }

        $tenantId = (int) ($json->tenant_id ?? 0);
        $enabledValue = filter_var($json->enabled ?? null, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);

        if ($tenantId <= 0 || $enabledValue === null) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'tenant_id and enabled are required.',
            ]);
        }

        $booking = $this->bookingModel->find($tenantId);
        if (empty($booking)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Tenant booking not found.',
            ]);
        }

        if (!$this->canAccessPad($booking['pad_id'] ?? null)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'You do not have access to this tenant.',
            ]);
        }

        $fingerprints = $this->fingerprintModel->getAllByTenantId($tenantId);
        if (empty($fingerprints)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'No registered fingerprint found for this tenant.',
            ]);
        }

        $fingerprintIds = [];
        foreach ($fingerprints as $row) {
            $fingerprintId = (int) ($row['fingerprint_id'] ?? 0);
            if ($fingerprintId > 0) {
                $fingerprintIds[$fingerprintId] = true;
            }
        }

        $fingerprintIds = array_map('intval', array_keys($fingerprintIds));
        sort($fingerprintIds);

        if (empty($fingerprintIds)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'No valid fingerprint IDs found for this tenant.',
            ]);
        }

        $allowOverdueManualOverride = $enabledValue && $this->overdueAccessService->isTenantOverdueForAccessLock($tenantId);

        $deviceSyncedCount = 0;
        $deviceFailedCount = 0;
        $deviceUnsupported = false;
        $deviceErrors = [];

        foreach ($fingerprintIds as $fingerprintId) {
            $deviceResult = $this->sendFingerprintAccessToggleCommand($tenantId, $fingerprintId, $enabledValue);
            if ($deviceResult['ok']) {
                $deviceSyncedCount++;
                continue;
            }

            $deviceFailedCount++;
            if (!empty($deviceResult['unsupported'])) {
                $deviceUnsupported = true;
            }

            if (!empty($deviceResult['error'])) {
                $deviceErrors[] = $deviceResult['error'];
            } elseif (!empty($deviceResult['device_message'])) {
                $deviceErrors[] = (string) $deviceResult['device_message'];
            } elseif (!empty($deviceResult['http_code'])) {
                $deviceErrors[] = 'HTTP ' . (int) $deviceResult['http_code'];
            }
        }

        if ($deviceFailedCount > 0) {
            $message = $enabledValue
                ? 'Cannot enable fingerprint access because device sync failed.'
                : 'Cannot disable fingerprint access because device sync failed.';

            if ($deviceUnsupported) {
                $message .= ' ESP32 firmware endpoint is missing or outdated.';
            } else {
                $message .= ' Arduino did not confirm the command.';
            }

            $uniqueDeviceErrors = array_values(array_unique(array_filter(array_map(static function ($err) {
                return trim((string) $err);
            }, $deviceErrors))));

            if (!empty($uniqueDeviceErrors)) {
                $message .= ' Details: ' . $uniqueDeviceErrors[0];
            }

            return $this->response->setJSON([
                'success' => false,
                'message' => $message,
                'tenant_id' => $tenantId,
                'enabled' => fingerprint_is_tenant_access_enabled($tenantId),
                'requested_enabled' => $enabledValue,
                'fingerprint_ids' => $fingerprintIds,
                'device_synced' => false,
                'device_synced_count' => $deviceSyncedCount,
                'device_failed_count' => $deviceFailedCount,
                'device_errors' => $uniqueDeviceErrors,
            ]);
        }

        if (!fingerprint_set_tenant_access_enabled($tenantId, $enabledValue)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to update fingerprint access state after device sync.',
            ]);
        }

        if (!fingerprint_set_tenant_overdue_manual_enabled($tenantId, $allowOverdueManualOverride)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to update overdue manual fingerprint override state.',
            ]);
        }

        $message = $enabledValue
            ? 'Fingerprint access enabled.'
            : 'Fingerprint access disabled.';

        if ($allowOverdueManualOverride) {
            $message .= ' Overdue lock remains for PIN, but fingerprint was manually re-enabled.';
        }

        return $this->response->setJSON([
            'success' => true,
            'message' => $message,
            'tenant_id' => $tenantId,
            'enabled' => $enabledValue,
            'overdue_manual_override' => $allowOverdueManualOverride,
            'fingerprint_ids' => $fingerprintIds,
            'device_synced' => $deviceFailedCount === 0,
            'device_synced_count' => $deviceSyncedCount,
            'device_failed_count' => $deviceFailedCount,
            'device_errors' => array_values(array_unique($deviceErrors)),
        ]);
    }
    
    // Delete fingerprint and send to Arduino
    public function deleteFingerprint()
    {
        if (!$this->request->is('post')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid request method']);
        }

        $json = $this->request->getJSON();
        
        $tenantId = $json->tenant_id ?? null;
        $requestedFingerprintId = $json->fingerprint_id ?? null;

        if (!$tenantId && !$requestedFingerprintId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Tenant ID or Fingerprint ID is required']);
        }

        try {
            // Resolve active fingerprint record from database first.
            $dbRecord = null;
            if ($requestedFingerprintId) {
                $dbRecord = $this->fingerprintModel->getByFingerprintId($requestedFingerprintId);
                if (!$dbRecord) {
                    $dbRecord = $this->fingerprintModel->getAnyByFingerprintId($requestedFingerprintId);
                }
            }

            if (!$dbRecord && $tenantId) {
                $dbRecord = $this->fingerprintModel->getByTenantId($tenantId);
                if (!$dbRecord) {
                    $dbRecord = $this->fingerprintModel->getAnyByTenantId($tenantId);
                }
            }

            $fingerprintId = $dbRecord['fingerprint_id'] ?? $requestedFingerprintId;
            $resolvedTenantId = $dbRecord['tenant_id'] ?? $tenantId;

            if ($fingerprintId !== null) {
                $fingerprintId = is_numeric($fingerprintId) ? (int) $fingerprintId : null;
                if ($fingerprintId !== null && $fingerprintId <= 0) {
                    $fingerprintId = null;
                }
            }

            // Fallback to JSON backup mapping if DB does not have active row.
            $fingerprintsFile = WRITEPATH . 'data/fingerprints.json';

            $fingerprints = [];
            if (file_exists($fingerprintsFile)) {
                $content = file_get_contents($fingerprintsFile);
                $fingerprints = json_decode($content, true) ?? [];

                if (!$fingerprintId && is_array($fingerprints)) {
                    foreach ($fingerprints as $fingerprint) {
                        $matchesTenant = $tenantId && (string) ($fingerprint['tenant_id'] ?? '') === (string) $tenantId;
                        $matchesFingerprint = $requestedFingerprintId && (string) ($fingerprint['fingerprint_id'] ?? '') === (string) $requestedFingerprintId;
                        if ($matchesTenant || $matchesFingerprint) {
                            $fingerprintId = $fingerprint['fingerprint_id'] ?? $fingerprintId;
                            $resolvedTenantId = $fingerprint['tenant_id'] ?? $resolvedTenantId;
                            break;
                        }
                    }
                }
            }

            if ($fingerprintId !== null) {
                $fingerprintId = is_numeric($fingerprintId) ? (int) $fingerprintId : null;
                if ($fingerprintId !== null && $fingerprintId <= 0) {
                    $fingerprintId = null;
                }
            }
            
            if ($fingerprintId === null) {
                return $this->response->setJSON(['success' => false, 'message' => 'Fingerprint not found']);
            }
            
            // Send delete command to ESP32/Arduino
            $arduinoUrl = esp32_base_url('delete-fingerprint');
            
            $arduinoData = [
                'tenant_id' => $resolvedTenantId,
                'fingerprint_id' => $fingerprintId
            ];
            
            // Send to Arduino using HTTP request
            $ch = curl_init($arduinoUrl);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($arduinoData));
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
            curl_setopt($ch, CURLOPT_TIMEOUT, 10);
            
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $error = curl_error($ch);
            curl_close($ch);
            
            // Remove deleted mapping from JSON file if present.
            if (is_array($fingerprints)) {
                $updatedFingerprints = [];
                foreach ($fingerprints as $fingerprint) {
                    $matchesFingerprint = (string) ($fingerprint['fingerprint_id'] ?? '') === (string) $fingerprintId;
                    $matchesTenantFallback = !$requestedFingerprintId
                        && $resolvedTenantId
                        && (string) ($fingerprint['tenant_id'] ?? '') === (string) $resolvedTenantId;
                    if (!($matchesFingerprint || $matchesTenantFallback)) {
                        $updatedFingerprints[] = $fingerprint;
                    }
                }

                $fingerprintsDir = dirname($fingerprintsFile);
                if (!is_dir($fingerprintsDir)) {
                    mkdir($fingerprintsDir, 0755, true);
                }
                file_put_contents($fingerprintsFile, json_encode($updatedFingerprints, JSON_PRETTY_PRINT));
            }

            // Soft delete from database using whichever key we resolved.
            if ($fingerprintId !== null) {
                $this->fingerprintModel->softDeleteByFingerprintId($fingerprintId);
            } elseif ($resolvedTenantId) {
                $this->fingerprintModel->softDelete($resolvedTenantId);
            }

            $resolvedTenantIdInt = (int) ($resolvedTenantId ?? 0);
            if ($resolvedTenantIdInt > 0) {
                $remainingFingerprints = $this->fingerprintModel->getAllByTenantId($resolvedTenantIdInt);
                if (empty($remainingFingerprints)) {
                    fingerprint_set_tenant_access_enabled($resolvedTenantIdInt, false);
                }
            }
            
            if ($error) {
                log_message('error', 'Arduino connection error: ' . $error);
                return $this->response->setJSON([
                    'success' => true, 
                    'message' => 'Fingerprint deleted from database. Arduino offline: ' . $error,
                    'arduino_offline' => true
                ]);
            }
            
            if ($httpCode >= 200 && $httpCode < 300) {
                return $this->response->setJSON([
                    'success' => true, 
                    'message' => 'Fingerprint deleted successfully',
                    'arduino_response' => $response
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Fingerprint deleted from database. Arduino returned error code: ' . $httpCode
                ]);
            }
            
        } catch (\Exception $e) {
            log_message('error', 'Fingerprint deletion error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false, 
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }
}
