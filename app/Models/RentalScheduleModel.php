<?php

namespace App\Models;

use CodeIgniter\Model;

class RentalScheduleModel extends Model
{
    protected $table = 'rental_schedules';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'booking_id',
        'tenant_name',
        'tenant_email',
        'pad_id',
        'month_number',
        'due_date',
        'amount',
        'status',
        'payment_date',
        'payment_method',
        'payment_reference',
        'payment_receipt',
        'notes',
        'created_at',
        'updated_at'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    // Validation
    protected $validationRules = [];
    protected $validationMessages = [];
    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    /**
     * Generate monthly rental schedules for a booking
     * 
     * @param array $booking Booking data
     * @return bool Success/failure
     */
    public function generateSchedules($booking)
    {
        // Parse dates
        $startDate = new \DateTime($booking['rent_start_date']);
        $endDate   = new \DateTime($booking['rent_end_date']);
        $monthlyRent  = (float)$booking['monthly_rent'];
        $depositAmount = (float)($booking['deposit_amount'] ?? 0);
        $expectedMoveInAmount = $monthlyRent + $depositAmount;

        // Calculate total months from actual date range
        $totalMonths = ($endDate->format('Y') - $startDate->format('Y')) * 12
                       + ((int)$endDate->format('n') - (int)$startDate->format('n')) + 1;

        $schedules = [];

        // Upfront move-in payment record (rent + deposit) at start date.
        $schedules[] = [
            'booking_id' => $booking['id'],
            'tenant_name' => $booking['tenant_name'],
            'tenant_email' => $booking['tenant_email'],
            'pad_id' => $booking['pad_id'],
            'month_number' => 0,
            'due_date' => $startDate->format('Y-m-d'),
            'amount' => $expectedMoveInAmount,
            'status' => 'pending'
        ];

        // Generate regular monthly rent schedules starting next month.
        for ($month = 1; $month <= $totalMonths; $month++) {
            $dueDate = clone $startDate;
            $dueDate->modify('+' . $month . ' months');

            if ($dueDate > $endDate) {
                break;
            }

            $schedules[] = [
                'booking_id' => $booking['id'],
                'tenant_name' => $booking['tenant_name'],
                'tenant_email' => $booking['tenant_email'],
                'pad_id' => $booking['pad_id'],
                'month_number' => $month,
                'due_date' => $dueDate->format('Y-m-d'),
                'amount' => $monthlyRent,
                'status' => 'pending'
            ];
        }

        // Insert all schedules
        if (!empty($schedules)) {
            // Get existing schedule rows for this booking.
            $existing = $this->where('booking_id', $booking['id'])->findAll();

            // Legacy migration: old data may store upfront payment as month 1 at start date.
            $hasMonthZero = false;
            foreach ($existing as $row) {
                if ((int)($row['month_number'] ?? -1) === 0) {
                    $hasMonthZero = true;
                    break;
                }
            }

            if (!$hasMonthZero) {
                $startDateStr = $startDate->format('Y-m-d');
                foreach ($existing as $row) {
                    $rowMonth = (int)($row['month_number'] ?? -1);
                    $rowAmount = (float)($row['amount'] ?? 0);
                    $rowDueDate = (string)($row['due_date'] ?? '');

                    if ($rowMonth === 1 && $rowDueDate === $startDateStr && abs($rowAmount - $expectedMoveInAmount) < 0.01) {
                        $this->update($row['id'], ['month_number' => 0]);
                        break;
                    }
                }

                $existing = $this->where('booking_id', $booking['id'])->findAll();
            }

            // Repair legacy duplicate month rows and normalize monthly sequence.
            $this->repairDuplicateMonthSchedules((int) ($booking['id'] ?? 0));
            $existing = $this->where('booking_id', $booking['id'])->findAll();

            // Keep schedule amounts aligned with the new structure.
            $nextMonthStart = date('Y-m-01', strtotime('first day of next month'));
            foreach ($existing as $row) {
                $rowId = (int) ($row['id'] ?? 0);
                $rowMonth = (int)($row['month_number'] ?? -1);
                if ($rowMonth < 0 || $rowId <= 0) {
                    continue;
                }

                $rowStatus = strtolower(trim((string) ($row['status'] ?? 'pending')));
                if ($rowMonth === 0) {
                    // Keep month 0 aligned only while it is still unpaid.
                    if (in_array($rowStatus, ['paid', 'pending_verification'], true)) {
                        continue;
                    }

                    $expectedAmount = $expectedMoveInAmount;
                } else {
                    $dueDateRaw = trim((string) ($row['due_date'] ?? ''));
                    $dueTimestamp = $dueDateRaw !== '' ? strtotime($dueDateRaw) : false;
                    if ($dueTimestamp === false) {
                        continue;
                    }

                    $dueDateKey = date('Y-m-d', $dueTimestamp);
                    if ($dueDateKey < $nextMonthStart) {
                        continue;
                    }

                    if (in_array($rowStatus, ['paid', 'pending_verification', 'cancelled'], true)) {
                        continue;
                    }

                    $expectedAmount = $monthlyRent;
                }

                if (abs((float)($row['amount'] ?? 0) - $expectedAmount) >= 0.01) {
                    $this->update($rowId, ['amount' => $expectedAmount]);
                }
            }

            $existingMonths = array_map('intval', array_column($existing, 'month_number'));

            $newSchedules = array_filter($schedules, function($s) use ($existingMonths) {
                return !in_array($s['month_number'], $existingMonths);
            });
            if (!empty($newSchedules)) {
                return $this->insertBatch(array_values($newSchedules));
            }
            return true;
        }

        return false;
    }

    /**
     * Get schedules for a specific booking
     * 
     * @param int $bookingId Booking ID
     * @return array
     */
    public function getSchedulesByBooking($bookingId)
    {
        $this->normalizeAutoPostedRemittedCashSchedules((int) $bookingId);

        $this->repairDuplicateMonthSchedules((int) $bookingId);

        return $this->where('booking_id', $bookingId)
                    ->orderBy('month_number', 'ASC')
                    ->findAll();
    }

    private function repairDuplicateMonthSchedules(int $bookingId): void
    {
        if ($bookingId <= 0) {
            return;
        }

        $rows = $this->where('booking_id', $bookingId)
            ->orderBy('month_number', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();

        if (empty($rows)) {
            return;
        }

        $monthZeroDueDates = [];
        foreach ($rows as $row) {
            $month = (int) ($row['month_number'] ?? -1);
            $dueDate = trim((string) ($row['due_date'] ?? ''));
            if ($month === 0 && $dueDate !== '') {
                $monthZeroDueDates[$dueDate] = true;
            }
        }

        $duplicateCandidatesByDueDate = [];
        foreach ($rows as $row) {
            $month = (int) ($row['month_number'] ?? -1);
            $dueDate = trim((string) ($row['due_date'] ?? ''));
            if ($month <= 0 || $dueDate === '') {
                continue;
            }

            $duplicateCandidatesByDueDate[$dueDate][] = $row;
        }

        $deleteIds = [];
        foreach ($duplicateCandidatesByDueDate as $dueDate => $bucket) {
            if (count($bucket) <= 1) {
                continue;
            }

            $keepRow = array_shift($bucket);
            foreach ($bucket as $candidate) {
                if ($this->getScheduleRetentionScore($candidate) > $this->getScheduleRetentionScore($keepRow)) {
                    $deleteIds[] = (int) ($keepRow['id'] ?? 0);
                    $keepRow = $candidate;
                    continue;
                }

                $deleteIds[] = (int) ($candidate['id'] ?? 0);
            }
        }

        // Legacy rows sometimes duplicate move-in due date as a regular month row.
        foreach ($rows as $row) {
            $rowId = (int) ($row['id'] ?? 0);
            $month = (int) ($row['month_number'] ?? -1);
            $dueDate = trim((string) ($row['due_date'] ?? ''));

            if ($rowId <= 0 || $month <= 0 || $dueDate === '' || !isset($monthZeroDueDates[$dueDate])) {
                continue;
            }

            $status = strtolower(trim((string) ($row['status'] ?? 'pending')));
            $hasPaymentTrail = trim((string) ($row['payment_reference'] ?? '')) !== ''
                || trim((string) ($row['payment_receipt'] ?? '')) !== ''
                || trim((string) ($row['payment_date'] ?? '')) !== '';

            if (in_array($status, ['pending', 'overdue'], true) && !$hasPaymentTrail) {
                $deleteIds[] = $rowId;
            }
        }

        $deleteIds = array_values(array_unique(array_filter($deleteIds, static fn($id) => (int) $id > 0)));
        if (!empty($deleteIds)) {
            $this->whereIn('id', $deleteIds)->delete();
        }

        $remaining = $this->where('booking_id', $bookingId)
            ->where('month_number >', 0)
            ->orderBy('due_date', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();

        $expectedMonth = 1;
        foreach ($remaining as $row) {
            $rowId = (int) ($row['id'] ?? 0);
            if ($rowId <= 0) {
                continue;
            }

            $currentMonth = (int) ($row['month_number'] ?? -1);
            if ($currentMonth !== $expectedMonth) {
                $this->update($rowId, ['month_number' => $expectedMonth]);
            }

            $expectedMonth++;
        }
    }

    private function getScheduleRetentionScore(array $row): int
    {
        $status = strtolower(trim((string) ($row['status'] ?? 'pending')));
        $scoreMap = [
            'paid' => 60,
            'pending_verification' => 50,
            'overdue' => 30,
            'pending' => 20,
            'cancelled' => 10,
        ];

        $score = $scoreMap[$status] ?? 0;
        if (trim((string) ($row['payment_date'] ?? '')) !== '') {
            $score += 5;
        }
        if (trim((string) ($row['payment_reference'] ?? '')) !== '') {
            $score += 3;
        }
        if (trim((string) ($row['payment_receipt'] ?? '')) !== '') {
            $score += 3;
        }

        return $score;
    }

    /**
     * Normalize legacy remitted cash rows that were left in pending_verification.
     *
     * @param int|null $bookingId Optional booking filter.
     * @return int Number of rows updated.
     */
    public function normalizeAutoPostedRemittedCashSchedules(?int $bookingId = null): int
    {
        $builder = $this->builder();
        $builder->where('status', 'pending_verification');
        $builder->groupStart()
            ->like('payment_reference', 'REMIT-CASH-', 'after')
            ->orLike('payment_reference', 'CASH-RECV-', 'after')
            ->orGroupStart()
                ->whereIn('payment_method', ['cash', 'pay-arrival'])
                ->groupStart()
                    ->like('notes', 'Submitted for admin remittance verification')
                    ->orLike('notes', 'Cash received by caretaker/staff')
                    ->orLike('notes', 'Cash payment received')
                    ->orLike('notes', 'Marked as paid by')
                ->groupEnd()
            ->groupEnd()
        ->groupEnd();

        if ($bookingId !== null && $bookingId > 0) {
            $builder->where('booking_id', $bookingId);
        }

        $builder->set('status', 'paid');
        $builder->update();

        return (int) $this->db->affectedRows();
    }

    /**
     * Mark schedule as paid
     * 
     * @param int $scheduleId Schedule ID
     * @param array $paymentData Payment information
     * @return bool
     */
    public function markAsPaid($scheduleId, $paymentData = [])
    {
        $updateData = [
            'status' => 'paid',
            'payment_date' => date('Y-m-d'),
            'payment_method' => $paymentData['payment_method'] ?? null,
            'payment_reference' => $paymentData['payment_reference'] ?? null,
            'notes' => $paymentData['notes'] ?? null
        ];

        return $this->update($scheduleId, $updateData);
    }

    /**
     * Check and update overdue schedules
     * 
     * @return int Number of schedules marked as overdue
     */
    public function updateOverdueSchedules()
    {
        $today = date('Y-m-d');
        
        return $this->where('status', 'pending')
                    ->where('due_date <', $today)
                    ->set(['status' => 'overdue'])
                    ->update();
    }

    /**
     * Get upcoming schedules (due within X days)
     * 
     * @param int $days Number of days
     * @return array
     */
    public function getUpcomingSchedules($days = 7)
    {
        $today = date('Y-m-d');
        $futureDate = date('Y-m-d', strtotime("+{$days} days"));
        
        return $this->where('status', 'pending')
                    ->where('due_date >=', $today)
                    ->where('due_date <=', $futureDate)
                    ->orderBy('due_date', 'ASC')
                    ->findAll();
    }

    /**
     * Get overdue schedules
     * 
     * @return array
     */
    public function getOverdueSchedules()
    {
        $today = date('Y-m-d');

        // (status = 'overdue') OR (status = 'pending' AND due_date < today)
        return $this->groupStart()
                        ->where('status', 'overdue')
                        ->orGroupStart()
                            ->where('status', 'pending')
                            ->where('due_date <', $today)
                        ->groupEnd()
                    ->groupEnd()
                    ->orderBy('due_date', 'ASC')
                    ->findAll();
    }

    /**
     * Cancel all schedules for a booking
     * 
     * @param int $bookingId Booking ID
     * @return bool
     */
    public function cancelSchedules($bookingId)
    {
        return $this->where('booking_id', $bookingId)
                    ->where('status', 'pending')
                    ->set(['status' => 'cancelled'])
                    ->update();
    }

    /**
     * Get schedules grouped as payment transactions for admin/staff requests tab.
     * A single tenant submission for multiple months should appear as one entry.
     *
     * @param array<int, string> $padIds Optional pad filter.
     * @param bool $includeRemittedPaid Include paid cash rows already remitted to admin.
     * @return array<int, array<string, mixed>>
     */
    public function getPendingVerificationTransactions(array $padIds = [], bool $includeRemittedPaid = false): array
    {
        if ($includeRemittedPaid) {
            $builder = $this
                ->groupStart()
                    ->where('status', 'pending_verification')
                    ->orGroupStart()
                        ->where('status', 'paid')
                        ->whereIn('payment_method', ['cash', 'pay-arrival'])
                        ->like('payment_reference', 'REMIT-CASH-', 'after')
                    ->groupEnd()
                ->groupEnd();
        } else {
            $builder = $this
                ->where('status', 'pending_verification')
                ->groupStart()
                    ->where('payment_reference', null)
                    ->orWhere('payment_reference', '')
                    ->orGroupStart()
                        ->notLike('payment_reference', 'REMIT-CASH-', 'after')
                        ->notLike('payment_reference', 'CASH-RECV-', 'after')
                    ->groupEnd()
                ->groupEnd()
                ->groupStart()
                    ->where('notes', null)
                    ->orWhere('notes', '')
                    ->orGroupStart()
                        ->notLike('notes', 'Submitted for admin remittance verification')
                        ->notLike('notes', 'Cash received by caretaker/staff')
                    ->groupEnd()
                ->groupEnd();
        }

        if (!empty($padIds)) {
            $builder = $builder->whereIn('pad_id', $padIds);
        }

        $rows = $builder
            ->orderBy('payment_date', 'DESC')
            ->orderBy('id', 'DESC')
            ->findAll();

        if (empty($rows)) {
            return [];
        }

        $grouped = [];

        foreach ($rows as $row) {
            $bookingId = (int) ($row['booking_id'] ?? 0);
            $method = trim((string) ($row['payment_method'] ?? ''));
            $reference = trim((string) ($row['payment_reference'] ?? ''));
            $receipt = trim((string) ($row['payment_receipt'] ?? ''));
            $paymentDate = trim((string) ($row['payment_date'] ?? ''));

            // Prefer a stable transaction key for batched month submissions.
            $hasBatchIdentity = $bookingId > 0 && ($reference !== '' || $receipt !== '' || $paymentDate !== '');
            $groupKey = $hasBatchIdentity
                ? implode('|', [$bookingId, $method, $reference, $receipt, $paymentDate])
                : 'schedule:' . (int) ($row['id'] ?? 0);

            if (!isset($grouped[$groupKey])) {
                $grouped[$groupKey] = [
                    'id' => (int) ($row['id'] ?? 0),
                    'booking_id' => $bookingId,
                    'tenant_name' => $row['tenant_name'] ?? '',
                    'tenant_email' => $row['tenant_email'] ?? '',
                    'pad_id' => $row['pad_id'] ?? '',
                    'payment_method' => $row['payment_method'] ?? '',
                    'payment_reference' => $row['payment_reference'] ?? '',
                    'payment_receipt' => $row['payment_receipt'] ?? '',
                    'payment_date' => $row['payment_date'] ?? null,
                    'amount_total' => 0.0,
                    'schedule_count' => 0,
                    '_due_dates' => [],
                ];
            }

            $grouped[$groupKey]['amount_total'] += (float) ($row['amount'] ?? 0);
            $grouped[$groupKey]['schedule_count']++;

            if (!empty($row['due_date'])) {
                $grouped[$groupKey]['_due_dates'][] = (string) $row['due_date'];
            }
        }

        $transactions = [];
        foreach ($grouped as $tx) {
            $dueDates = $tx['_due_dates'];
            usort($dueDates, static fn(string $a, string $b): int => strtotime($a) <=> strtotime($b));

            if (!empty($dueDates)) {
                $firstDue = $dueDates[0];
                $lastDue = $dueDates[count($dueDates) - 1];
                $count = (int) ($tx['schedule_count'] ?? 1);

                $firstLabel = date('F Y', strtotime($firstDue));
                $lastLabel = date('F Y', strtotime($lastDue));
                $monthLabel = $firstLabel;

                if ($count > 1) {
                    $monthLabel = $firstLabel === $lastLabel
                        ? $firstLabel . ' (' . $count . ' months)'
                        : $firstLabel . ' - ' . $lastLabel . ' (' . $count . ' months)';
                }

                $tx['due_date'] = $firstDue;
                $tx['month_label'] = $monthLabel;
            } else {
                $tx['due_date'] = null;
                $tx['month_label'] = '—';
            }

            $tx['amount'] = (float) $tx['amount_total'];
            unset($tx['_due_dates']);
            $transactions[] = $tx;
        }

        usort($transactions, static function (array $a, array $b): int {
            $aDate = strtotime((string) ($a['payment_date'] ?? '1970-01-01 00:00:00'));
            $bDate = strtotime((string) ($b['payment_date'] ?? '1970-01-01 00:00:00'));
            if ($aDate === $bDate) {
                return ((int) ($b['id'] ?? 0)) <=> ((int) ($a['id'] ?? 0));
            }
            return $bDate <=> $aDate;
        });

        return $transactions;
    }
}
