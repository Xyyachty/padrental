<?php

namespace App\Commands;

use App\Libraries\OverdueAccessService;
use App\Models\BookingModel;
use App\Models\NotificationModel;
use App\Models\RentalScheduleModel;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class GenerateDueReminders extends BaseCommand
{
    protected $group = 'Reminders';
    protected $name = 'reminders:generate-due';
    protected $description = 'Generate tenant due reminders exactly 7 days and 3 days before due date.';
    protected $usage = 'reminders:generate-due [tenant_email]';
    protected $arguments = [
        'tenant_email' => 'Optional tenant email filter.',
    ];

    public function run(array $params)
    {
        $tenantFilterRaw = trim((string) ($params[0] ?? ''));
        $tenantFilter = strtolower($tenantFilterRaw);

        $bookingModel = new BookingModel();
        $scheduleModel = new RentalScheduleModel();
        $notificationModel = new NotificationModel();
        $overdueAccessService = new OverdueAccessService();
        $db = db_connect();

        $today = new \DateTimeImmutable(date('Y-m-d'));
        $created = 0;
        $removed = 0;
        $skipped = 0;
        $failed = 0;
        $autoRejectedNoShow = 0;

        $noShowCandidates = $bookingModel
            ->where('status', 'approved')
            ->whereIn('payment_method', ['pay-arrival', 'cash'])
            ->groupStart()
                ->where('move_in_date <', $today->format('Y-m-d'))
                ->orWhere('rent_start_date <', $today->format('Y-m-d'))
            ->groupEnd()
            ->findAll();

        foreach ($noShowCandidates as $booking) {
            $bookingId = (int) ($booking['id'] ?? 0);
            if ($bookingId <= 0) {
                continue;
            }

            $tenantEmail = strtolower(trim((string) ($booking['tenant_email'] ?? '')));
            if ($tenantFilter !== '' && $tenantEmail !== $tenantFilter) {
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
            if ($moveInDate >= $today->format('Y-m-d')) {
                continue;
            }

            try {
                $scheduleModel->generateSchedules($booking);
            } catch (\Throwable $e) {
                CLI::write('No-show check schedule normalization failed for booking #' . $bookingId . ': ' . $e->getMessage(), 'yellow');
            }

            $moveInSchedule = $scheduleModel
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
            $saved = $bookingModel->save([
                'id' => $bookingId,
                'status' => 'rejected',
                'rejection_reason' => $autoReason,
            ]);

            if ($saved === false) {
                CLI::write('Failed to auto-reject no-show booking #' . $bookingId . ': ' . json_encode($bookingModel->errors()), 'red');
                continue;
            }

            $scheduleModel
                ->where('booking_id', $bookingId)
                ->whereIn('status', ['pending', 'overdue'])
                ->set([
                    'status' => 'cancelled',
                    'notes' => $autoReason,
                ])
                ->update();

            $padId = trim((string) ($booking['pad_id'] ?? ''));
            if ($padId !== '') {
                $activePadBookings = (int) $db->table('bookings')
                    ->where('pad_id', $padId)
                    ->whereIn('status', ['pending', 'approved'])
                    ->countAllResults();

                if ($activePadBookings === 0) {
                    $db->table('pads')
                        ->groupStart()
                            ->where('id', $padId)
                            ->orWhere('pad_code', $padId)
                        ->groupEnd()
                        ->update(['status' => 'available']);
                }
            }

            if ($tenantEmail !== '') {
                $tenantUserId = (int) ($booking['user_id'] ?? 0);
                $payload = [
                    'title' => 'Booking Automatically Rejected',
                    'message' => 'Your Pay on Arrival booking for Pad ' . ($padId !== '' ? $padId : '-') . ' was automatically rejected because no payment was recorded on your move-in date (' . date('M d, Y', strtotime($moveInDate)) . ').',
                    'type' => 'warning',
                    'recipient_role' => 'tenant',
                    'recipient_email' => $tenantEmail,
                    'booking_id' => $bookingId,
                    'pad_id' => $padId,
                ];

                if ($tenantUserId > 0) {
                    $payload['recipient_user_id'] = $tenantUserId;
                }

                $notificationModel->createUnique(
                    'booking:' . $bookingId . ':auto-no-show-rejected:command:' . str_replace('-', '', $moveInDate),
                    $payload
                );
            }

            $autoRejectedNoShow++;
        }

        // Cleanup stale due reminders first, so notifications stay accurate
        // when server date/time is moved backward/forward.
        $existingReminders = $notificationModel
            ->where('recipient_role', 'tenant')
            ->like('event_key', 'due-reminder:', 'after')
            ->findAll();

        foreach ($existingReminders as $reminder) {
            $notificationId = (int) ($reminder['id'] ?? 0);
            if ($notificationId <= 0) {
                continue;
            }

            $recipientEmail = strtolower(trim((string) ($reminder['recipient_email'] ?? '')));
            if ($tenantFilter !== '' && $recipientEmail !== $tenantFilter) {
                continue;
            }

            $eventKey = (string) ($reminder['event_key'] ?? '');
            $parts = explode(':', $eventKey);

            if (count($parts) < 4 || ($parts[1] ?? '') !== 'schedule') {
                $notificationModel->delete($notificationId);
                $removed++;
                continue;
            }

            $scheduleId = (int) ($parts[2] ?? 0);
            $tier = (string) ($parts[3] ?? '');
            if ($scheduleId <= 0 || !in_array($tier, ['7d', '3d'], true)) {
                $notificationModel->delete($notificationId);
                $removed++;
                continue;
            }

            $schedule = $scheduleModel->find($scheduleId);
            if (empty($schedule)) {
                $notificationModel->delete($notificationId);
                $removed++;
                continue;
            }

            $scheduleEmail = strtolower(trim((string) ($schedule['tenant_email'] ?? '')));
            if ($scheduleEmail === '' || $recipientEmail !== $scheduleEmail) {
                $notificationModel->delete($notificationId);
                $removed++;
                continue;
            }

            if ((string) ($schedule['status'] ?? '') !== 'pending' || (int) ($schedule['month_number'] ?? 0) <= 0) {
                $notificationModel->delete($notificationId);
                $removed++;
                continue;
            }

            $dueDateRaw = (string) ($schedule['due_date'] ?? '');
            $dueDate = \DateTimeImmutable::createFromFormat('Y-m-d', date('Y-m-d', strtotime($dueDateRaw)));
            if (!$dueDate) {
                $notificationModel->delete($notificationId);
                $removed++;
                continue;
            }

            $daysLeft = (int) $today->diff($dueDate)->format('%r%a');
            $isStillValid = ($tier === '7d' && $daysLeft === 7)
                || ($tier === '3d' && $daysLeft === 3);

            if (!$isStillValid) {
                $notificationModel->delete($notificationId);
                $removed++;
            }
        }

        $candidateSchedules = $scheduleModel
            ->where('status', 'pending')
            ->where('month_number >', 0)
            ->findAll();

        foreach ($candidateSchedules as $schedule) {
            $scheduleTenantEmail = strtolower(trim((string) ($schedule['tenant_email'] ?? '')));
            if ($scheduleTenantEmail === '') {
                $skipped++;
                continue;
            }

            if ($tenantFilter !== '' && $scheduleTenantEmail !== $tenantFilter) {
                $skipped++;
                continue;
            }

            $dueDateRaw = (string) ($schedule['due_date'] ?? '');
            if ($dueDateRaw === '') {
                $skipped++;
                continue;
            }

            $dueDate = \DateTimeImmutable::createFromFormat('Y-m-d', date('Y-m-d', strtotime($dueDateRaw)));
            if (!$dueDate) {
                $skipped++;
                continue;
            }

            $daysLeft = (int) $today->diff($dueDate)->format('%r%a');
            if (!in_array($daysLeft, [7, 3], true)) {
                $skipped++;
                continue;
            }

            $reminderTier = $daysLeft === 7 ? '7d' : '3d';
            $scheduleId = (int) ($schedule['id'] ?? 0);
            if ($scheduleId <= 0) {
                $skipped++;
                continue;
            }

            $legacyEventKey = 'due-reminder:schedule:' . $scheduleId . ':' . $reminderTier;
            $eventKey = $legacyEventKey . ':' . $dueDate->format('Ymd');

            $existingReminder = $notificationModel
                ->groupStart()
                ->where('event_key', $legacyEventKey)
                ->orWhere('event_key', $eventKey)
                ->groupEnd()
                ->first();

            if (!empty($existingReminder)) {
                $skipped++;
                continue;
            }

            $amount = (float) ($schedule['amount'] ?? 0);
            $padId = (string) ($schedule['pad_id'] ?? '-');
            $ok = $notificationModel->createUnique($eventKey, [
                'title' => 'Rent due in ' . $daysLeft . ' days',
                'message' => 'Reminder: Payment for Pad ' . $padId . ' is due on ' . $dueDate->format('M d, Y') . ' (P' . number_format($amount, 2) . ').',
                'type' => $reminderTier === '3d' ? 'warning' : 'info',
                'recipient_role' => 'tenant',
                'recipient_email' => $scheduleTenantEmail,
                'schedule_id' => $scheduleId,
                'pad_id' => $padId,
            ]);

            if ($ok) {
                $created++;
            } else {
                $failed++;
            }
        }

        $accessSummary = $overdueAccessService->sync($tenantFilterRaw !== '' ? $tenantFilterRaw : null);

        CLI::write('Due reminders generated.', 'green');
        CLI::write('Created: ' . $created, 'green');
        CLI::write('Removed stale: ' . $removed, $removed > 0 ? 'yellow' : 'green');
        CLI::write('Skipped: ' . $skipped, 'yellow');
        CLI::write('Failed: ' . $failed, $failed > 0 ? 'red' : 'green');
        CLI::write('Auto-rejected no-show Pay on Arrival: ' . $autoRejectedNoShow, $autoRejectedNoShow > 0 ? 'yellow' : 'green');
        CLI::write('Access locked (all reasons): ' . (int) ($accessSummary['locked'] ?? 0), 'yellow');
        CLI::write('Access restored (all reasons): ' . (int) ($accessSummary['unlocked'] ?? 0), 'green');
        CLI::write('Overdue-only locks: ' . (int) ($accessSummary['locked_overdue'] ?? 0), 'yellow');
        CLI::write('Contract-end locks: ' . (int) ($accessSummary['locked_contract_end'] ?? 0), 'yellow');
        CLI::write('Overdue-only restores: ' . (int) ($accessSummary['unlocked_overdue'] ?? 0), 'green');
        CLI::write('Contract-end restores: ' . (int) ($accessSummary['unlocked_contract_end'] ?? 0), 'green');

        $accessErrors = is_array($accessSummary['errors'] ?? null)
            ? count($accessSummary['errors'])
            : 0;
        CLI::write('Overdue access sync errors: ' . $accessErrors, $accessErrors > 0 ? 'red' : 'green');
    }
}
