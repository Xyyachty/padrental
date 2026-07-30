<?php

namespace App\Commands;

use App\Models\BookingModel;
use App\Models\RentalScheduleModel;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class NormalizeMoveInPartials extends BaseCommand
{
    protected $group = 'Payments';
    protected $name = 'payments:normalize-movein-partials';
    protected $description = 'Normalize legacy partial move-in payments by marking first schedule as paid.';
    protected $usage = 'payments:normalize-movein-partials [--apply]';
    protected $options = [
        '--apply' => 'Apply updates. Without this option, command runs in dry-run mode.',
    ];

    public function run(array $params)
    {
        $apply = CLI::getOption('apply') !== null;

        $bookingModel = new BookingModel();
        $scheduleModel = new RentalScheduleModel();

        $bookings = $bookingModel
            ->where('status', 'approved')
            ->orderBy('id', 'ASC')
            ->findAll();

        $scanned = 0;
        $matched = 0;
        $updated = 0;
        $skipped = 0;
        $failed = 0;

        CLI::write($apply
            ? 'Applying legacy move-in partial normalization...'
            : 'Dry run: scanning legacy move-in partials (no data changes).', 'yellow');

        foreach ($bookings as $booking) {
            $scanned++;

            $bookingId = (int) ($booking['id'] ?? 0);
            if ($bookingId <= 0) {
                $skipped++;
                continue;
            }

            $schedules = $scheduleModel
                ->where('booking_id', $bookingId)
                ->orderBy('month_number', 'ASC')
                ->orderBy('id', 'ASC')
                ->findAll();

            if (empty($schedules)) {
                $skipped++;
                continue;
            }

            $firstSchedule = $schedules[0];
            $firstScheduleId = (int) ($firstSchedule['id'] ?? 0);
            if ($firstScheduleId <= 0) {
                $skipped++;
                continue;
            }

            $firstStatus = strtolower(trim((string) ($firstSchedule['status'] ?? 'pending')));
            if ($firstStatus === 'paid') {
                $skipped++;
                continue;
            }

            $firstDueDate = (string) ($firstSchedule['due_date'] ?? '');
            $lastPaymentDate = (string) ($booking['last_payment_date'] ?? '');
            if ($firstDueDate === '' || $lastPaymentDate === '') {
                $skipped++;
                continue;
            }

            $firstDueMonth = date('Y-m', strtotime($firstDueDate));
            $lastPaidMonth = date('Y-m', strtotime($lastPaymentDate));

            $bookingAmountPaid = (float) ($booking['amount_paid'] ?? 0);
            $moveInAmount = (float) ($firstSchedule['amount'] ?? 0);

            $isLegacyPartialMoveIn = $bookingAmountPaid > 0
                && $moveInAmount > 0
                && $bookingAmountPaid < $moveInAmount
                && $lastPaidMonth === $firstDueMonth
                && in_array($firstStatus, ['pending', 'overdue', 'pending_verification'], true);

            if (!$isLegacyPartialMoveIn) {
                $skipped++;
                continue;
            }

            $matched++;

            if (!$apply) {
                CLI::write(
                    'Match booking #' . $bookingId
                    . ' (schedule #' . $firstScheduleId
                    . ', due ' . $firstDueDate
                    . ', paid ' . number_format($bookingAmountPaid, 2)
                    . ' / move-in ' . number_format($moveInAmount, 2) . ')',
                    'cyan'
                );
                continue;
            }

            $existingNotes = trim((string) ($firstSchedule['notes'] ?? ''));
            $notePrefix = $existingNotes !== '' ? $existingNotes . ' | ' : '';
            $normalizedNote = $notePrefix
                . 'Legacy partial normalized to full move-in on '
                . date('Y-m-d H:i:s')
                . ' by payments:normalize-movein-partials.';

            $ok = $scheduleModel->update($firstScheduleId, [
                'status' => 'paid',
                'payment_date' => date('Y-m-d', strtotime($lastPaymentDate)),
                'notes' => $normalizedNote,
            ]);

            if ($ok) {
                $updated++;
                CLI::write('Updated booking #' . $bookingId . ' move-in schedule #' . $firstScheduleId, 'green');
            } else {
                $failed++;
                CLI::write('Failed booking #' . $bookingId . ' move-in schedule #' . $firstScheduleId, 'red');
            }
        }

        CLI::newLine();
        CLI::write('Move-in partial normalization summary:', 'yellow');
        CLI::write('Scanned bookings: ' . $scanned, 'white');
        CLI::write('Matched partial move-in: ' . $matched, $matched > 0 ? 'cyan' : 'white');
        CLI::write('Updated: ' . $updated, $updated > 0 ? 'green' : 'white');
        CLI::write('Skipped: ' . $skipped, 'white');
        CLI::write('Failed: ' . $failed, $failed > 0 ? 'red' : 'white');

        if (!$apply) {
            CLI::write('No changes were applied. Re-run with --apply to execute updates.', 'yellow');
        }
    }
}
