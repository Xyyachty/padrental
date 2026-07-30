<?php

namespace App\Controllers;

use App\Libraries\OverdueAccessService;
use App\Models\BookingModel;
use App\Models\VisitModel;
use App\Models\AccessLogModel;
use App\Models\UserModel;
use App\Models\CaretakerModel;
use App\Models\PadModel;
use App\Models\PadsModel;
use App\Models\RentalScheduleModel;
use App\Models\FingerprintModel;
use App\Models\NotificationModel;

class Admin extends BaseController
{
    private const PIN_ACCESS_MAX_ATTEMPTS = 3;

    protected $bookingModel;
    protected $visitModel;
    protected $accessLogModel;
    protected $userModel;
    protected $caretakerModel;
    protected $padModel;
    protected $padsModel;
    protected $rentalScheduleModel;
    protected $fingerprintModel;
    protected $notificationModel;
    protected $overdueAccessService;
    protected ?array $padColumns = null;
    protected ?array $bookingColumns = null;

    public function __construct()
    {
        $this->bookingModel = new BookingModel();
        $this->visitModel = new VisitModel();
        $this->accessLogModel = new AccessLogModel();
        $this->userModel = new UserModel();
        $this->caretakerModel = new CaretakerModel();
        $this->padModel = new PadModel();
        $this->padsModel = new PadsModel();
        $this->rentalScheduleModel = new RentalScheduleModel();
        $this->fingerprintModel = new FingerprintModel();
        $this->notificationModel = new NotificationModel();
        $this->overdueAccessService = new OverdueAccessService();
    }
    
    // Serve receipt files
    public function serveReceipt($filename)
    {
        $filepath = WRITEPATH . 'uploads/receipts/' . $filename;
        
        if (!file_exists($filepath)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        
        // Get mime type
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $filepath);
        finfo_close($finfo);
        
        // Set headers and output file
        header('Content-Type: ' . $mimeType);
        header('Content-Length: ' . filesize($filepath));
        readfile($filepath);
        exit;
    }

    public function dashboard()
    {
        $dashboardMetrics = $this->getDashboardMetrics();
        $data['pendingBookings'] = $dashboardMetrics['pendingBookings'];
        $data['dashboard'] = $dashboardMetrics;
        $data['adminNotificationCount'] = $this->notificationModel->countUnreadForRole('admin');
        return view('Admin/dashboard', $data);
    }

    public function dashboardSnapshot()
    {
        $dashboardMetrics = $this->getDashboardMetrics();

        $latestPendingSubmission = $this->rentalScheduleModel
            ->select('payment_date, updated_at')
            ->where('status', 'pending_verification')
            ->orderBy('payment_date', 'DESC')
            ->orderBy('updated_at', 'DESC')
            ->first();

        $notificationCount = $this->notificationModel->countUnreadForRole('admin');

        return $this->response->setJSON([
            'success' => true,
            'dashboard' => $dashboardMetrics,
            'notificationCount' => $notificationCount,
            'latestPendingPaymentAt' => $latestPendingSubmission['payment_date']
                ?? $latestPendingSubmission['updated_at']
                ?? null,
        ]);
    }

    public function markAllNotificationsRead()
    {
        if (!$this->request->is('post')) {
            return redirect()->to('admin/notifications');
        }

        $this->notificationModel->markAllAsReadForRole('admin');

        return redirect()->back();
    }

    public function notifications()
    {
        $items = array_map(static function (array $row): array {
            return [
                'title' => $row['title'] ?? 'Notification',
                'message' => $row['message'] ?? '',
                'type' => $row['type'] ?? 'info',
                'date' => $row['created_at'] ?? $row['updated_at'] ?? null,
            ];
        }, $this->notificationModel->getForRole('admin', 200));


        $pendingVerifications = $this->rentalScheduleModel
            ->where('status', 'pending_verification')
            ->orderBy('payment_date', 'DESC')
            ->findAll();

        foreach ($pendingVerifications as $verification) {
            $items[] = [
                'title' => 'Payment needs verification',
                'message' => ($verification['tenant_name'] ?? 'Tenant') . ' submitted payment for Month ' . ((int)($verification['month_number'] ?? 0)) . '.',
                'type' => 'needs_action',
                'date' => $verification['payment_date'] ?? $verification['updated_at'] ?? null,
            ];
        }

        $pendingVisits = $this->visitModel
            ->where('status', 'pending')
            ->orderBy('created_at', 'DESC')
            ->findAll();

        foreach ($pendingVisits as $visit) {
            $items[] = [
                'title' => 'Visit request pending',
                'message' => ($visit['tenant_name'] ?? 'Tenant') . ' requested a visit for Pad ' . ($visit['pad_id'] ?? '-') . '.',
                'type' => 'pending',
                'date' => $visit['created_at'] ?? null,
            ];
        }

        usort($items, static function (array $a, array $b): int {
            return strtotime((string)($b['date'] ?? '1970-01-01')) <=> strtotime((string)($a['date'] ?? '1970-01-01'));
        });

        return view('Admin/notifications', [
            'notifications' => $items,
        ]);
    }

    private function applyAdminRevenuePostedScope(\CodeIgniter\Database\BaseBuilder $builder): void
    {
        // Count posted revenue only:
        // - Non-cash payments are posted immediately when marked paid.
        // - Cash/pay-arrival collections are posted only after remittance to admin.
        // - Admin-recorded direct cash payments are considered already posted.
        $builder->groupStart()
            ->whereNotIn('payment_method', ['cash', 'pay-arrival'])
            ->orGroupStart()
                ->whereIn('payment_method', ['cash', 'pay-arrival'])
                ->groupStart()
                    ->like('payment_reference', 'REMIT-CASH-', 'after')
                    ->orLike('notes', 'submitted for admin remittance verification')
                    ->orLike('notes', 'manual cash payment recorded by admin')
                    ->orGroupStart()
                        ->like('payment_reference', 'CASH-', 'after')
                        ->notLike('payment_reference', 'CASH-RECV-', 'after')
                    ->groupEnd()
                ->groupEnd()
            ->groupEnd()
        ->groupEnd();
    }

    private function isCashCollectionPostedToAdmin(array $schedule): bool
    {
        $reference = strtoupper(trim((string) ($schedule['payment_reference'] ?? '')));
        $notes = strtolower(trim((string) ($schedule['notes'] ?? '')));

        if (strpos($reference, 'REMIT-CASH-') === 0) {
            return true;
        }

        if (strpos($notes, 'submitted for admin remittance verification') !== false) {
            return true;
        }

        if (strpos($notes, 'manual cash payment recorded by admin') !== false) {
            return true;
        }

        if (strpos($reference, 'CASH-') === 0 && strpos($reference, 'CASH-RECV-') !== 0) {
            return true;
        }

        return false;
    }

    private function shouldTreatScheduleAsSettledForAdmin(array $schedule): bool
    {
        $status = strtolower(trim((string) ($schedule['status'] ?? 'pending')));
        if (!in_array($status, ['paid', 'pending_verification'], true)) {
            return false;
        }

        $paymentMethod = strtolower(trim((string) ($schedule['payment_method'] ?? '')));
        if (!in_array($paymentMethod, ['cash', 'pay-arrival', 'pay on arrival'], true)) {
            return true;
        }

        return $this->isCashCollectionPostedToAdmin($schedule);
    }

    private function getDashboardMetrics(): array
    {
        // Normalize legacy remitted cash rows so dashboard counts stay accurate.
        $this->rentalScheduleModel->normalizeAutoPostedRemittedCashSchedules();

        $today = date('Y-m-d');
        $currentMonth = date('Y-m');
        $db = \Config\Database::connect();

        $totalPads = (int) $this->padModel->countAllResults();

        $occupiedPadsRow = $db->table('bookings')
            ->select('COUNT(DISTINCT pad_id) AS total')
            ->where('status', 'approved')
            ->groupStart()
                ->where('rent_end_date >=', $today)
                ->orWhere('rent_end_date', null)
                ->orWhere('rent_end_date', '')
            ->groupEnd()
            ->get()
            ->getRowArray();

        $occupiedPads = (int) ($occupiedPadsRow['total'] ?? 0);
        $vacantPads = max(0, $totalPads - $occupiedPads);

        $activeTenantsRow = $db->table('bookings')
            ->select('COUNT(DISTINCT tenant_email) AS total')
            ->where('status', 'approved')
            ->groupStart()
                ->where('rent_end_date >=', $today)
                ->orWhere('rent_end_date', null)
                ->orWhere('rent_end_date', '')
            ->groupEnd()
            ->get()
            ->getRowArray();

        $activeTenants = (int) ($activeTenantsRow['total'] ?? 0);

        $pendingDues = (int) $db->table('rental_schedules rs')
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
            ->groupEnd()
            ->countAllResults();

        $pendingVerification = (int) $db->table('rental_schedules')
            ->where('status', 'pending_verification')
            ->countAllResults();

        $monthlyRevenueBuilder = $db->table('rental_schedules')
            ->select('COALESCE(SUM(amount), 0) AS total')
            ->where('status', 'paid')
            ->like('payment_date', $currentMonth, 'after');
        $this->applyAdminRevenuePostedScope($monthlyRevenueBuilder);

        $monthlyRevenueRow = $monthlyRevenueBuilder
            ->get()
            ->getRowArray();

        $monthlyRevenue = (float) ($monthlyRevenueRow['total'] ?? 0);

        $paidThisMonthBuilder = $db->table('rental_schedules')
            ->where('status', 'paid')
            ->like('payment_date', $currentMonth, 'after');
        $this->applyAdminRevenuePostedScope($paidThisMonthBuilder);

        $paidThisMonth = (int) $paidThisMonthBuilder->countAllResults();

        return [
            'totalPads' => $totalPads,
            'occupiedPads' => $occupiedPads,
            'vacantPads' => $vacantPads,
            'activeTenants' => $activeTenants,
            'monthlyRevenue' => $monthlyRevenue,
            'pendingDues' => $pendingDues,
            'pendingVerification' => $pendingVerification,
            'paidThisMonth' => $paidThisMonth,
            'pendingBookings' => $this->bookingModel->getPendingCount(),
        ];
    }

    public function apartmentmanagement()
    {
        // Get all occupied pads (only approved bookings)
        $occupiedBookings = $this->bookingModel->where('status', 'approved')
                                               ->findAll();
        
        // Extract pad IDs that are occupied
        $occupiedPads = array_column($occupiedBookings, 'pad_id');
        
        // Get all pads with caretaker information from database
        $allPads = $this->padModel->getPadsWithCaretaker();
        $activeCaretakers = $this->caretakerModel->getActiveCaretakers();
        
        $data = [
            'occupiedPads' => $occupiedPads,
            'bookings' => $occupiedBookings,
            'pads' => $allPads,
            'caretakers' => $activeCaretakers,
        ];
        
        return view('Admin/apartmentmanagement', $data);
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

        $pad = $this->padModel->find($padId);
        if (!$pad) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Pad not found'
            ]);
        }

        $newRate = $this->request->getPost('rate');
        if ($newRate === null || $newRate === '' || !is_numeric($newRate)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'A valid monthly rate is required.'
            ]);
        }

        $oldRate = (float) ($pad['monthly_rent'] ?? 0);
        $newRate = (float) $newRate;
        $rateChanged = abs($newRate - $oldRate) > 0.00001;

        $db = \Config\Database::connect();
        $today = date('Y-m-d');
        $isOccupiedByStatus = strtolower((string) ($pad['status'] ?? '')) === 'occupied';
        $activeBookings = $this->findActiveApprovedBookingsForPad($pad, $today);
        if ($isOccupiedByStatus && empty($activeBookings)) {
            $activeBookings = $this->findApprovedBookingsForPad($pad);
        }
        $isCurrentlyOccupied = $isOccupiedByStatus || !empty($activeBookings);

        // Restrict updates: monthly rate only.
        $updateData = [
            'monthly_rent' => $newRate,
        ];

        // Update pad in database
        try {
            $this->padsModel->update($padId, $updateData);

            $rateSyncSummary = [
                'effective_from' => null,
                'effective_month' => null,
                'bookings_updated' => 0,
                'schedules_updated' => 0,
                'tenant_notifications_sent' => 0,
            ];

            if ($rateChanged) {
                if ($db->tableExists('pad_price_history')) {
                    $db->table('pad_price_history')->insert([
                        'pad_id' => (int) $padId,
                        'pad_code' => (string) ($pad['pad_code'] ?? ''),
                        'old_price' => $oldRate,
                        'new_price' => $newRate,
                        'changed_by_user_id' => (int) (session()->get('user_id') ?? 0),
                        'changed_by_name' => (string) (session()->get('user_name') ?? 'System'),
                        'created_at' => date('Y-m-d H:i:s'),
                    ]);
                }

                $caretakerId = (int) ($pad['caretaker_id'] ?? 0);
                if ($caretakerId > 0) {
                    $padReference = trim((string) ($pad['pad_code'] ?? ''));
                    if ($padReference === '') {
                        $padReference = (string) $padId;
                    }

                    $eventPadToken = preg_replace('/[^a-zA-Z0-9_-]+/', '-', $padReference) ?? '';
                    if ($eventPadToken === '') {
                        $eventPadToken = 'pad-' . (string) $padId;
                    }

                    $this->notificationModel->createUnique(
                        'pad-rate-update:' . $caretakerId . ':pad:' . $eventPadToken . ':' . uniqid('', true),
                        [
                            'title' => 'Pad rate updated',
                            'message' => 'Admin updated Pad ' . $padReference
                                . ' monthly rate from ₱' . number_format($oldRate, 2)
                                . ' to ₱' . number_format($newRate, 2) . '.',
                            'type' => 'info',
                            'recipient_role' => 'caretaker',
                            'recipient_user_id' => $caretakerId,
                            'pad_id' => $padReference,
                        ]
                    );
                }

                if ($isCurrentlyOccupied) {
                    $rateSyncSummary = $this->applyPadRateChangeForOccupiedBookings($pad, $activeBookings, $oldRate, $newRate);
                }
            }

            $history = $this->fetchPadPriceHistoryRows((int) $padId);
            $hasActiveRateSync = (int) ($rateSyncSummary['bookings_updated'] ?? 0) > 0
                || (int) ($rateSyncSummary['schedules_updated'] ?? 0) > 0
                || (int) ($rateSyncSummary['tenant_notifications_sent'] ?? 0) > 0;
            $successMessage = $hasActiveRateSync && !empty($rateSyncSummary['effective_month'])
                ? 'Pad monthly rate updated. Active tenant schedules will use the new rate starting ' . (string) $rateSyncSummary['effective_month'] . '.'
                : 'Pad monthly rate updated successfully';
            
            return $this->response->setJSON([
                'success' => true,
                'message' => $successMessage,
                'data' => [
                    'monthly_rent' => $newRate,
                    'price_history' => $history,
                    'rate_sync' => $rateSyncSummary,
                ]
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error updating pad: ' . $e->getMessage()
            ]);
        }
    }

    private function findActiveApprovedBookingsForPad(array $pad, string $today): array
    {
        $padReferences = $this->buildPadBookingReferences($pad);
        if (empty($padReferences)) {
            return [];
        }

        $builder = $this->bookingModel
            ->where('status', 'approved');

        $builder->groupStart()
            ->where('rent_start_date <=', $today)
            ->orWhere('rent_start_date', null)
            ->orWhere('rent_start_date', '')
            ->groupEnd();

        $builder->groupStart()
            ->where('rent_end_date >=', $today)
            ->orWhere('rent_end_date', null)
            ->orWhere('rent_end_date', '')
            ->groupEnd();

        $rows = $builder->findAll();
        return $this->filterBookingsByPadReferences($rows, $padReferences);
    }

    private function findApprovedBookingsForPad(array $pad): array
    {
        $padReferences = $this->buildPadBookingReferences($pad);
        if (empty($padReferences)) {
            return [];
        }

        $rows = $this->bookingModel
            ->where('status', 'approved')
            ->findAll();

        return $this->filterBookingsByPadReferences($rows, $padReferences);
    }

    private function filterBookingsByPadReferences(array $rows, array $padReferences): array
    {
        if (empty($rows) || empty($padReferences)) {
            return [];
        }

        $referenceKeys = [];
        foreach ($padReferences as $reference) {
            $normalized = $this->normalizeTenantPadKey($reference);
            if ($normalized === '') {
                continue;
            }
            $referenceKeys[$normalized] = true;
        }

        if (empty($referenceKeys)) {
            return [];
        }

        return array_values(array_filter($rows, function (array $row) use ($referenceKeys): bool {
            $bookingPadKey = $this->normalizeTenantPadKey($row['pad_id'] ?? '');
            return $bookingPadKey !== '' && isset($referenceKeys[$bookingPadKey]);
        }));
    }

    private function buildPadBookingReferences(array $pad): array
    {
        $referenceMap = [];
        $sourceValues = [
            (string) ($pad['pad_code'] ?? ''),
            (string) ($pad['id'] ?? ''),
        ];

        foreach ($sourceValues as $sourceValue) {
            foreach ($this->getPadReferenceVariants($sourceValue) as $variant) {
                $normalizedVariant = trim((string) $variant);
                if ($normalizedVariant === '') {
                    continue;
                }

                $referenceMap[$normalizedVariant] = true;
                $referenceMap[strtolower($normalizedVariant)] = true;
                $referenceMap[strtoupper($normalizedVariant)] = true;

                $withoutPrefix = trim((string) preg_replace('/^PAD\s+/i', '', $normalizedVariant));
                if ($withoutPrefix !== '') {
                    $referenceMap[$withoutPrefix] = true;
                    $referenceMap['Pad ' . $withoutPrefix] = true;
                    $referenceMap['PAD ' . $withoutPrefix] = true;
                    $referenceMap['pad ' . strtolower($withoutPrefix)] = true;

                    if (ctype_digit($withoutPrefix)) {
                        $padNumber = (string) ((int) $withoutPrefix);
                        $referenceMap[$padNumber] = true;
                        $referenceMap['Pad ' . $padNumber] = true;
                        $referenceMap['PAD ' . $padNumber] = true;
                    }
                }
            }
        }

        return array_keys($referenceMap);
    }

    private function applyPadRateChangeForOccupiedBookings(array $pad, array $activeBookings, float $oldRate, float $newRate): array
    {
        $effectiveStartDate = date('Y-m-01', strtotime('first day of next month'));
        $effectiveMonth = date('F Y', strtotime($effectiveStartDate));
        $bookingsUpdated = 0;
        $schedulesUpdated = 0;
        $tenantNotificationsSent = 0;

        foreach ($activeBookings as $booking) {
            $bookingId = (int) ($booking['id'] ?? 0);
            if ($bookingId <= 0) {
                continue;
            }

            try {
                $currentBookingRate = (float) ($booking['monthly_rent'] ?? 0);
                if (abs($currentBookingRate - $newRate) > 0.00001) {
                    $this->bookingModel->update($bookingId, ['monthly_rent' => $newRate]);
                    $bookingsUpdated++;
                    $booking['monthly_rent'] = $newRate;
                }

                $updatedBooking = $this->bookingModel->find($bookingId);
                if ($updatedBooking) {
                    $this->rentalScheduleModel->generateSchedules($updatedBooking);
                }

                $schedulesUpdated += $this->applyRateToUpcomingSchedulesForBooking($bookingId, $newRate, $effectiveStartDate);

                if ($this->emitPadRateUpdateNotificationForTenant($booking, $pad, $oldRate, $newRate, $effectiveStartDate)) {
                    $tenantNotificationsSent++;
                }
            } catch (\Throwable $e) {
                log_message('error', 'Failed to apply occupied pad rate update for booking #' . $bookingId . ': ' . $e->getMessage());
            }
        }

        return [
            'effective_from' => $effectiveStartDate,
            'effective_month' => $effectiveMonth,
            'bookings_updated' => $bookingsUpdated,
            'schedules_updated' => $schedulesUpdated,
            'tenant_notifications_sent' => $tenantNotificationsSent,
        ];
    }

    private function applyRateToUpcomingSchedulesForBooking(int $bookingId, float $newRate, string $effectiveStartDate): int
    {
        if ($bookingId <= 0) {
            return 0;
        }

        $db = \Config\Database::connect();
        if (!$db->tableExists('rental_schedules')) {
            return 0;
        }

        $builder = $db->table('rental_schedules');
        $builder->where('booking_id', $bookingId)
            ->where('month_number >', 0)
            ->where('due_date >=', $effectiveStartDate)
            ->groupStart()
                ->where('status', null)
                ->orWhere('status', '')
                ->orWhereNotIn('status', ['paid', 'pending_verification', 'cancelled'])
            ->groupEnd()
            ->set('amount', $newRate)
            ->update();

        return (int) $db->affectedRows();
    }

    private function emitPadRateUpdateNotificationForTenant(array $booking, array $pad, float $oldRate, float $newRate, string $effectiveStartDate): bool
    {
        $tenantEmail = strtolower(trim((string) ($booking['tenant_email'] ?? '')));
        $tenantUserId = (int) ($booking['user_id'] ?? 0);
        if ($tenantEmail === '' && $tenantUserId <= 0) {
            return false;
        }

        $bookingId = (int) ($booking['id'] ?? 0);
        $padReference = trim((string) ($pad['pad_code'] ?? ($booking['pad_id'] ?? '-')));
        if ($padReference === '') {
            $padReference = (string) ($booking['pad_id'] ?? '-');
        }

        $effectiveMonth = date('F Y', strtotime($effectiveStartDate));
        $payload = [
            'title' => 'Pad monthly rate update notice',
            'message' => 'Notice: Monthly rate for Pad ' . $padReference
                . ' will be updated from ₱' . number_format($oldRate, 2)
                . ' to ₱' . number_format($newRate, 2)
                . ' starting next month (' . $effectiveMonth . '). Your upcoming payment schedule has been adjusted.',
            'type' => 'info',
            'recipient_role' => 'tenant',
            'booking_id' => $bookingId > 0 ? $bookingId : null,
            'pad_id' => $padReference,
        ];

        if ($tenantEmail !== '') {
            $payload['recipient_email'] = $tenantEmail;
        }

        if ($tenantUserId > 0) {
            $payload['recipient_user_id'] = $tenantUserId;
        }

        $bookingIdentity = $bookingId > 0
            ? (string) $bookingId
            : ($tenantUserId > 0 ? 'user-' . $tenantUserId : 'email-' . sha1($tenantEmail));
        $rateSignature = md5(number_format($oldRate, 2, '.', '') . '|' . number_format($newRate, 2, '.', '') . '|' . $effectiveStartDate);

        return $this->notificationModel->createUnique(
            'pad-rate-update:tenant:' . $bookingIdentity . ':' . date('Ym', strtotime($effectiveStartDate)) . ':' . $rateSignature,
            $payload
        );
    }

    public function getPadPriceHistory($padId)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid request'
            ]);
        }

        $pad = $this->padModel->find($padId);
        if (!$pad) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Pad not found'
            ]);
        }

        return $this->response->setJSON([
            'success' => true,
            'data' => $this->fetchPadPriceHistoryRows((int) $padId)
        ]);
    }

    private function fetchPadPriceHistoryRows(int $padId): array
    {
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

    public function addPad()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid request'
            ]);
        }

        $padCode = trim((string) $this->request->getPost('padCode'));
        $padName = trim((string) $this->request->getPost('padName'));
        $monthlyRate = $this->request->getPost('rate');
        $floorNumberInput = $this->request->getPost('floorNumber');
        $caretakerIdInput = $this->request->getPost('caretaker_id');

        $floorNumber = is_numeric($floorNumberInput) ? (int) $floorNumberInput : 0;
        $caretakerId = is_numeric($caretakerIdInput) ? (int) $caretakerIdInput : 0;
        if ($floorNumber < 0) {
            $floorNumber = 0;
        }

        if ($padCode === '' || $padName === '' || $monthlyRate === null || $monthlyRate === '') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Pad code, pad name, and monthly rate are required.'
            ]);
        }

        if ($caretakerId <= 0) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Please select a caretaker assignment.'
            ]);
        }

        $caretaker = $this->caretakerModel->find($caretakerId);
        if (!$caretaker) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Selected caretaker was not found.'
            ]);
        }

        if (strtolower((string) ($caretaker['status'] ?? 'active')) !== 'active') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Selected caretaker is not active.'
            ]);
        }

        $currentCaretakerPadCount = (int) $this->padModel->where('caretaker_id', $caretakerId)->countAllResults();
        if ($currentCaretakerPadCount >= 5) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'This caretaker already has the maximum of 5 assigned pads.'
            ]);
        }

        if ($this->padModel->where('pad_code', $padCode)->first()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Pad code already exists.'
            ]);
        }

        $insertData = [
            'pad_code' => $padCode,
            'pad_name' => $padName,
            'description' => (string) $this->request->getPost('description'),
            'monthly_rent' => (float) $monthlyRate,
            'capacity' => (string) $this->request->getPost('capacity'),
            'pad_size' => (int) $this->request->getPost('padSize'),
            'bathroom_size' => (int) $this->request->getPost('bathroom'),
            'bedroom_count' => (int) $this->request->getPost('bedrooms'),
            'floor_number' => $floorNumber,
            'has_balcony' => 0,
            'has_kitchen' => 0,
            'furnishing' => 'Semi-Furnished',
            'status' => 'available',
            'caretaker_id' => $caretakerId,
        ];

        // Keep add-pad compatible with DBs that have not yet run location migrations.
        if ($this->hasPadColumn('location')) {
            $insertData['location'] = 'Vista Living Residences';
        }

        $imageFile = $this->request->getFile('imageFile');
        if ($imageFile && $imageFile->isValid() && !$imageFile->hasMoved()) {
            $uploadDir = WRITEPATH . 'uploads/pads';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $newName = $imageFile->getRandomName();
            $imageFile->move($uploadDir, $newName);
            $insertData['pad_image'] = $newName;
        }

        try {
            $this->padModel->insert($insertData);
            $newId = $this->padModel->getInsertID();
            $created = $this->padModel->find($newId);

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Pad created successfully',
                'data' => [
                    'id' => $created['id'],
                    'pad_code' => $created['pad_code'],
                    'pad_name' => $created['pad_name'],
                    'description' => $created['description'] ?? '',
                    'location' => $created['location'] ?? 'Vista Living Residences',
                    'monthly_rent' => $created['monthly_rent'],
                    'capacity' => $created['capacity'] ?? '',
                    'pad_size' => $created['pad_size'] ?? 0,
                    'bathroom_size' => $created['bathroom_size'] ?? 0,
                    'bedroom_count' => $created['bedroom_count'] ?? 0,
                    'floor_number' => $created['floor_number'] ?? 0,
                    'has_balcony' => $created['has_balcony'] ?? 0,
                    'has_kitchen' => $created['has_kitchen'] ?? 0,
                    'furnishing' => $created['furnishing'] ?? 'Semi-Furnished',
                    'status' => $created['status'] ?? 'available',
                    'caretaker_id' => $caretakerId,
                    'caretaker_name' => trim((string) ($caretaker['first_name'] ?? '') . ' ' . (string) ($caretaker['last_name'] ?? '')),
                    'caretaker_email' => (string) ($caretaker['email'] ?? ''),
                    'caretaker_contact' => (string) ($caretaker['contact_number'] ?? ''),
                    'pad_image_url' => !empty($created['pad_image'])
                        ? base_url('uploads/pads/' . $created['pad_image'])
                        : base_url('Images/ROOM1.jpg')
                ]
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error creating pad: ' . $e->getMessage()
            ]);
        }
    }

    private function hasPadColumn(string $column): bool
    {
        if ($this->padColumns === null) {
            $this->padColumns = [];
            $fields = \Config\Database::connect()->getFieldNames('pads');
            if (is_array($fields)) {
                $this->padColumns = $fields;
            }
        }

        return in_array($column, $this->padColumns, true);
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
                    'reason' => 'All rental months must be marked paid before returning deposit.',
                ];
            }
        }

        return [
            'eligible' => true,
            'reason' => '',
        ];
    }

    public function duedate()
    {
        return view('Admin/duedate');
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

    public function active()
    {
        // Get all approved bookings with confirmed payment (has last_payment_date)
        $allApproved = array_values($this->bookingModel->getByStatus('approved'));

        $caretakerByPadLookup = [];
        try {
            $padsWithCaretaker = $this->padModel->getPadsWithCaretaker();
            foreach ($padsWithCaretaker as $pad) {
                $caretakerName = trim((string) ($pad['first_name'] ?? '') . ' ' . (string) ($pad['last_name'] ?? ''));
                if ($caretakerName === '') {
                    $caretakerName = trim((string) ($pad['email'] ?? ''));
                }
                if ($caretakerName === '') {
                    $caretakerName = 'Not assigned';
                }

                $variantSources = [
                    (string) ($pad['pad_code'] ?? ''),
                ];

                if ($this->shouldIncludeNumericPadIdVariant($pad)) {
                    $variantSources[] = (string) ($pad['id'] ?? '');
                }

                foreach ($variantSources as $source) {
                    foreach ($this->getPadReferenceVariants($source) as $variant) {
                        $normalizedVariant = $this->normalizeTenantPadKey($variant);
                        if ($normalizedVariant === '') {
                            continue;
                        }

                        $caretakerByPadLookup[$normalizedVariant] = $caretakerName;
                    }
                }
            }
        } catch (\Throwable $e) {
            log_message('error', 'Failed to build caretaker lookup for admin tenants page: ' . $e->getMessage());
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
            return !empty($booking['last_payment_date']);
        }));

        foreach ($tenants as &$tenant) {
            $renewalKey = $this->buildTenantRenewalLookupKey($tenant);
            $tenant['is_renewed'] = $renewalKey !== '' && isset($approvedRenewalLookup[$renewalKey]);

            $tenantPadKey = $this->normalizeTenantPadKey($tenant['pad_id'] ?? '');
            $tenant['assigned_caretaker'] = ($tenantPadKey !== '' && isset($caretakerByPadLookup[$tenantPadKey]))
                ? $caretakerByPadLookup[$tenantPadKey]
                : 'Not assigned';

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
        $html = view('Admin/active', $data);

        return $this->response
            ->setHeader('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->setHeader('Pragma', 'no-cache')
            ->setHeader('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT')
            ->setBody($html);
    }

    public function registerTenant()
    {
        if (!$this->request->is('post')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid request method.',
            ]);
        }

        $payload = $this->request->getJSON(true);
        if (!is_array($payload)) {
            $payload = $this->request->getPost();
        }

        $tenantName = trim((string) ($payload['tenant_name'] ?? ''));
        $tenantEmail = strtolower(trim((string) ($payload['tenant_email'] ?? '')));
        $tenantPhone = trim((string) ($payload['tenant_phone'] ?? ''));
        $padReference = trim((string) ($payload['pad_id'] ?? ''));
        $moveInDateRaw = trim((string) ($payload['move_in_date'] ?? ''));
        $nextPaymentMonth = trim((string) ($payload['next_payment_month'] ?? ''));
        $rentalStatusInput = strtolower(trim((string) ($payload['rental_status'] ?? 'active')));

        $depositAmount = is_numeric($payload['deposit_amount'] ?? null)
            ? (float) $payload['deposit_amount']
            : -1;

        if ($tenantName === '' || $tenantEmail === '' || $tenantPhone === '' || $padReference === '' || $moveInDateRaw === '') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Please complete all required tenant fields.',
            ]);
        }

        if (!filter_var($tenantEmail, FILTER_VALIDATE_EMAIL)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Please provide a valid tenant email address.',
            ]);
        }

        if ($depositAmount < 0) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Deposit amount must be zero or greater.',
            ]);
        }

        $moveInTimestamp = strtotime($moveInDateRaw);
        if ($moveInTimestamp === false) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid move-in date.',
            ]);
        }

        $moveInDate = date('Y-m-d', $moveInTimestamp);

        $pad = $this->padModel->where('pad_code', $padReference)->first();
        if (!$pad && ctype_digit($padReference)) {
            $pad = $this->padModel->find((int) $padReference);
        }

        if (!$pad && preg_match('/^pad\s*([0-9]+)$/i', $padReference, $matches)) {
            $padNumberText = (string) ((int) $matches[1]);
            $pad = $this->padModel
                ->groupStart()
                    ->where('pad_code', $padNumberText)
                    ->orWhere('pad_code', 'Pad ' . $padNumberText)
                ->groupEnd()
                ->first();
        }

        if (!$pad) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Selected pad was not found.',
            ]);
        }

        $resolvedPadId = trim((string) ($pad['pad_code'] ?? $padReference));
        if ($resolvedPadId === '') {
            $resolvedPadId = trim((string) ($pad['id'] ?? $padReference));
        }

        $padIdCandidates = array_values(array_unique(array_filter([
            $resolvedPadId,
            trim((string) ($pad['id'] ?? '')),
            $padReference,
        ])));

        $existingBookingBuilder = $this->bookingModel
            ->whereIn('status', ['pending', 'approved'])
            ->groupStart();

        foreach ($padIdCandidates as $index => $candidatePadId) {
            if ($index === 0) {
                $existingBookingBuilder->where('pad_id', $candidatePadId);
            } else {
                $existingBookingBuilder->orWhere('pad_id', $candidatePadId);
            }
        }

        $existingBooking = $existingBookingBuilder
            ->groupEnd()
            ->first();

        if (!empty($existingBooking)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'This pad already has an active or pending tenant booking.',
            ]);
        }

        $duplicateTenant = $this->bookingModel
            ->where('tenant_email', $tenantEmail)
            ->whereIn('status', ['pending', 'approved'])
            ->first();

        if (!empty($duplicateTenant)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'This tenant email already has an active or pending booking.',
            ]);
        }

        $durationMonths = is_numeric($payload['duration_months'] ?? null)
            ? (int) $payload['duration_months']
            : 12;
        if ($durationMonths < 1) {
            $durationMonths = 12;
        }
        if ($durationMonths > 36) {
            $durationMonths = 36;
        }

        $rentStartDate = $moveInDate;
        $rentEndDateObj = new \DateTime($rentStartDate);
        $rentEndDateObj->modify('+' . max($durationMonths - 1, 0) . ' months');
        $rentEndDate = $rentEndDateObj->format('Y-m-d');

        $lastPaymentDate = $moveInDate;
        if (preg_match('/^\d{4}-\d{2}$/', $nextPaymentMonth) === 1) {
            $nextPaymentDate = \DateTime::createFromFormat('Y-m-d', $nextPaymentMonth . '-01');
            if ($nextPaymentDate instanceof \DateTime) {
                $nextPaymentDate->modify('-1 month');
                $lastPaymentDate = $nextPaymentDate->format('Y-m-d');
            }
        }

        $bookingStatus = $rentalStatusInput === 'active' ? 'approved' : 'pending';
        $monthlyRent = (float) ($pad['monthly_rent'] ?? 0);
        $paymentMethod = $bookingStatus === 'approved' ? 'cash' : null;
        $amountPaid = $bookingStatus === 'approved'
            ? ($monthlyRent + $depositAmount)
            : 0.0;

        $bookingData = [
            'pad_id' => $resolvedPadId,
            'apartment_name' => (string) ($pad['pad_name'] ?? ('Pad ' . $resolvedPadId)),
            'tenant_name' => $tenantName,
            'tenant_email' => $tenantEmail,
            'tenant_phone' => $tenantPhone,
            'move_in_date' => $moveInDate,
            'rent_start_date' => $rentStartDate,
            'rent_end_date' => $rentEndDate,
            'duration_months' => $durationMonths,
            'monthly_rent' => $monthlyRent,
            'deposit_amount' => $depositAmount,
            'amount_paid' => $amountPaid,
            'payment_method' => $paymentMethod,
            'last_payment_date' => $bookingStatus === 'approved' ? $lastPaymentDate : null,
            'status' => $bookingStatus,
        ];

        $bookingId = $this->bookingModel->insert($bookingData, true);
        if (!$bookingId) {
            $errors = $this->bookingModel->errors();
            return $this->response->setJSON([
                'success' => false,
                'message' => !empty($errors)
                    ? implode(' ', array_values($errors))
                    : 'Unable to register tenant.',
            ]);
        }

        $booking = $this->bookingModel->find($bookingId);

        if ($bookingStatus === 'approved' && !empty($booking)) {
            try {
                $this->rentalScheduleModel->generateSchedules($booking);

                $moveInSchedule = $this->rentalScheduleModel
                    ->where('booking_id', $bookingId)
                    ->where('month_number', 0)
                    ->first();

                if (!empty($moveInSchedule)) {
                    $this->rentalScheduleModel->update((int) $moveInSchedule['id'], [
                        'status' => 'paid',
                        'payment_date' => $lastPaymentDate,
                        'payment_method' => $paymentMethod,
                        'notes' => 'Marked paid from admin tenant registration.',
                    ]);
                }

                if (!empty($pad['id'])) {
                    $this->padModel->update((int) $pad['id'], ['status' => 'occupied']);
                }
            } catch (\Throwable $e) {
                log_message('error', 'Admin registerTenant schedule generation failed for booking #' . $bookingId . ': ' . $e->getMessage());
            }
        }

        $displayInActiveList = $bookingStatus === 'approved';
        $nextPaymentForView = preg_match('/^\d{4}-\d{2}$/', $nextPaymentMonth) === 1
            ? $nextPaymentMonth
            : date('Y-m', strtotime('+1 month', strtotime($lastPaymentDate)));

        return $this->response->setJSON([
            'success' => true,
            'message' => $displayInActiveList
                ? 'Tenant registered successfully.'
                : 'Tenant was registered as pending. Review it in bookings for approval.',
            'display_in_active_list' => $displayInActiveList,
            'tenant' => [
                'id' => (string) $bookingId,
                'name' => $tenantName,
                'contact' => $tenantPhone,
                'email' => $tenantEmail,
                'padId' => $resolvedPadId,
                'padName' => 'Pad ' . $resolvedPadId,
                'status' => $displayInActiveList ? 'Active' : 'Pending',
                'address' => '-',
                'moveInDate' => $moveInDate,
                'rate' => $monthlyRent,
                'emergency' => '-',
                'deposit' => $depositAmount,
                'nextPayment' => $nextPaymentForView,
                'fingerprintId' => null,
                'fingerprintAccessEnabled' => true,
                'fingerprintCapacityLimit' => 0,
                'fingerprintRegisteredCount' => 0,
                'fingerprintIsFull' => false,
            ],
        ]);
    }

    public function rentals()
    {
        // Normalize legacy remitted cash rows before rendering rental statuses.
        $this->rentalScheduleModel->normalizeAutoPostedRemittedCashSchedules();

        // Get all approved bookings — one row per booking
        $approvedBookings = $this->bookingModel->getByStatus('approved');
        $depositReturnTrackingEnabled = $this->hasBookingColumn('deposit_returned')
            && $this->hasBookingColumn('deposit_returned_at');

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
                if ($this->shouldTreatScheduleAsSettledForAdmin($schedule)) {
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
                $currentDueStatus = strtolower(trim((string)($currentSchedule['status'] ?? 'pending')));
                if (!$this->shouldTreatScheduleAsSettledForAdmin($currentSchedule)
                    && in_array(
                        strtolower(trim((string)($currentSchedule['payment_method'] ?? ''))),
                        ['cash', 'pay-arrival', 'pay on arrival'],
                        true
                    )
                ) {
                    $currentDueStatus = 'pending';
                }
                $booking['current_due_status'] = $currentDueStatus !== '' ? $currentDueStatus : 'pending';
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
                    'reason' => 'Deposit return tracking columns are missing. Please run the latest migration.',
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
            $booking['deposit_return_eligible'] = (bool) ($depositReturnEligibility['eligible'] ?? false);
            $booking['deposit_return_reason'] = (string) ($depositReturnEligibility['reason'] ?? '');
        }
        unset($booking);

        // Group multi-month submissions into a single payment transaction row.
        $pendingVerifications = $this->rentalScheduleModel->getPendingVerificationTransactions();

        $data['rentals']  = $approvedBookings;
        $data['bookings'] = $approvedBookings;
        $data['pendingVerifications'] = $pendingVerifications;
        return view('Admin/rentals', $data);
    }

    public function returnDeposit()
    {
        if (!$this->request->is('post')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid request method']);
        }

        if (!$this->hasBookingColumn('deposit_returned') || !$this->hasBookingColumn('deposit_returned_at')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Deposit return fields are missing in the database. Please run the latest migration first.',
            ]);
        }

        $payload = $this->request->getJSON(true);
        if (!is_array($payload)) {
            $payload = [];
        }

        $bookingId = (int) ($payload['booking_id'] ?? 0);
        $returnNotes = trim((string) ($payload['notes'] ?? ''));

        if ($bookingId <= 0) {
            return $this->response->setJSON(['success' => false, 'message' => 'Booking ID is required']);
        }

        $booking = $this->bookingModel
            ->where('id', $bookingId)
            ->where('status', 'approved')
            ->first();

        if (!$booking) {
            return $this->response->setJSON(['success' => false, 'message' => 'Approved booking not found']);
        }

        if ((int) ($booking['deposit_returned'] ?? 0) === 1) {
            return $this->response->setJSON(['success' => false, 'message' => 'Security deposit was already returned']);
        }

        $depositForfeitReason = $this->extractDepositForfeitReason($booking);
        if ($depositForfeitReason !== '') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Security deposit was already marked as non-returnable. Reason: ' . $depositForfeitReason,
            ]);
        }

        $schedules = $this->rentalScheduleModel->getSchedulesByBooking($bookingId);
        $eligibility = $this->getDepositReturnEligibility($booking, $schedules);
        if (empty($eligibility['eligible'])) {
            return $this->response->setJSON([
                'success' => false,
                'message' => (string) ($eligibility['reason'] ?? 'This booking is not eligible for deposit return yet.'),
            ]);
        }

        $updateData = [
            'id' => $bookingId,
            'deposit_returned' => 1,
            'deposit_returned_at' => date('Y-m-d H:i:s'),
        ];

        if ($this->hasBookingColumn('deposit_returned_by')) {
            $adminUserId = (int) (session()->get('user_id') ?? 0);
            $updateData['deposit_returned_by'] = $adminUserId > 0 ? $adminUserId : null;
        }

        if ($this->hasBookingColumn('deposit_return_notes') && $returnNotes !== '') {
            $updateData['deposit_return_notes'] = $returnNotes;
        }

        if (!$this->bookingModel->save($updateData)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Failed to mark deposit as returned']);
        }

        $tenantEmail = strtolower(trim((string) ($booking['tenant_email'] ?? '')));
        $tenantUserId = (int) ($booking['user_id'] ?? 0);
        if ($tenantEmail !== '' || $tenantUserId > 0) {
            $padLabel = trim((string) ($booking['pad_id'] ?? ''));
            $depositAmount = (float) ($booking['deposit_amount'] ?? 0);
            $this->notificationModel->createUnique('booking:' . $bookingId . ':deposit:return', [
                'title' => 'Security Deposit Returned',
                'message' => 'Your security deposit of P' . number_format($depositAmount, 2) . ' for Pad ' . ($padLabel !== '' ? $padLabel : 'N/A') . ' has been marked as returned by admin.',
                'type' => 'success',
                'recipient_role' => 'tenant',
                'recipient_email' => $tenantEmail !== '' ? $tenantEmail : null,
                'recipient_user_id' => $tenantUserId > 0 ? $tenantUserId : null,
                'booking_id' => $bookingId,
                'pad_id' => $padLabel !== '' ? $padLabel : null,
            ]);
        }

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Security deposit marked as returned successfully.',
            'returned_at' => $updateData['deposit_returned_at'],
        ]);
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
            $this->notificationModel->createUnique('booking:' . $bookingId . ':deposit:forfeit', [
                'title' => 'Security Deposit Marked Non-Returnable',
                'message' => 'Your security deposit for Pad ' . ($padLabel !== '' ? $padLabel : 'N/A') . ' was marked as non-returnable by admin. Reason: ' . $forfeitReason,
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
        if (!$this->request->is('post')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid request method']);
        }

        $json = $this->request->getJSON();
        $scheduleId = $json->schedule_id ?? null;
        $action     = $json->action ?? null; // 'approve' or 'reject'

        if (!$scheduleId || !in_array($action, ['approve', 'reject'])) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid parameters']);
        }

        $schedule = $this->rentalScheduleModel->find($scheduleId);
        if (!$schedule) {
            return $this->response->setJSON(['success' => false, 'message' => 'Schedule not found']);
        }

        $batchSchedules = $this->rentalScheduleModel
            ->where('booking_id', $schedule['booking_id'])
            ->where('status', 'pending_verification')
            ->where('payment_reference', $schedule['payment_reference'] ?? '')
            ->where('payment_receipt', $schedule['payment_receipt'] ?? '')
            ->where('payment_date', $schedule['payment_date'] ?? null)
            ->orderBy('month_number', 'ASC')
            ->findAll();

        if (empty($batchSchedules)) {
            $batchSchedules = [$schedule];
        }

        if ($action === 'approve') {
            $approvedAt = date('Y-m-d H:i:s');
            $approvedCount = 0;
            $approvedTotal = 0.0;

            foreach ($batchSchedules as $batchSchedule) {
                $this->rentalScheduleModel->update($batchSchedule['id'], [
                    'status' => 'paid',
                    'notes'  => 'Payment approved by admin on ' . $approvedAt,
                ]);
                $approvedCount++;
                $approvedTotal += (float)($batchSchedule['amount'] ?? 0);
            }

            // Update booking: record last payment date and amount paid
            $this->bookingModel->save([
                'id'                => $schedule['booking_id'],
                'last_payment_date' => date('Y-m-d'),
                'amount_paid'       => $approvedTotal,
            ]);

            $this->emitSchedulePaymentDecisionNotificationForTenant($schedule, $batchSchedules, 'approved', 'admin');

            $tenantEmailForSync = trim((string) ($schedule['tenant_email'] ?? ''));
            if ($tenantEmailForSync === '') {
                $bookingForSync = $this->bookingModel->find((int) ($schedule['booking_id'] ?? 0));
                $tenantEmailForSync = trim((string) ($bookingForSync['tenant_email'] ?? ''));
            }
            $this->overdueAccessService->syncForTenantEmail($tenantEmailForSync);

            $msg = $approvedCount > 1
                ? 'Advance payment approved for ' . $approvedCount . ' months.'
                : 'Payment approved successfully';

            return $this->response->setJSON(['success' => true, 'message' => $msg]);
        } else {
            $rejectedAt = date('Y-m-d H:i:s');
            $rejectedCount = 0;

            foreach ($batchSchedules as $batchSchedule) {
                $this->rentalScheduleModel->update($batchSchedule['id'], [
                    'status'            => 'pending',
                    'payment_method'    => null,
                    'payment_reference' => null,
                    'payment_receipt'   => null,
                    'payment_date'      => null,
                    'notes'             => 'Payment rejected by admin on ' . $rejectedAt,
                ]);
                $rejectedCount++;
            }

            $this->emitSchedulePaymentDecisionNotificationForTenant($schedule, $batchSchedules, 'rejected', 'admin');

            $msg = $rejectedCount > 1
                ? 'Advance payment rejected for ' . $rejectedCount . ' months.'
                : 'Payment rejected';

            return $this->response->setJSON(['success' => true, 'message' => $msg]);
        }
    }

    public function reports()
    {
        return view('Admin/reports');
    }

    // Manage Caretakers
    public function caretakers()
    {
        $data['caretakers'] = $this->caretakerModel->getAllCaretakers();
        return view('Admin/caretakers', $data);
    }

    // API: Get all caretakers
    public function getCaretakers()
    {
        $caretakers = $this->caretakerModel->getCaretakersWithPadCount();
        return $this->response->setJSON(['success' => true, 'data' => $caretakers]);
    }

    // API: Create new caretaker
    public function createCaretaker()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403)->setJSON(['success' => false, 'message' => 'Invalid request']);
        }

        $data = [
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
            'password' => $this->request->getPost('password'),
            'first_name' => $this->request->getPost('first_name'),
            'last_name' => $this->request->getPost('last_name'),
            'contact_number' => $this->request->getPost('contact_number'),
            'status' => 'active'
        ];

        if ($this->caretakerModel->createCaretaker($data)) {
            return $this->response->setJSON(['success' => true, 'message' => 'Caretaker created successfully']);
        } else {
            $errors = $this->caretakerModel->errors();
            return $this->response->setJSON(['success' => false, 'message' => 'Failed to create caretaker', 'errors' => $errors]);
        }
    }

    // API: Update caretaker
    public function updateCaretaker($id)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403)->setJSON(['success' => false, 'message' => 'Invalid request']);
        }

        $caretaker = $this->caretakerModel->getCaretakerById($id);
        if (!$caretaker) {
            return $this->response->setJSON(['success' => false, 'message' => 'Caretaker not found']);
        }

        // Update is restricted to contact number, email, and status only.
        $status = strtolower((string) $this->request->getPost('status'));
        if ($status === 'inactive') {
            $status = 'disabled';
        }
        if (!in_array($status, ['active', 'disabled'], true)) {
            $status = 'active';
        }

        $data = [
            'email' => trim((string) $this->request->getPost('email')),
            'contact_number' => trim((string) $this->request->getPost('contact_number')),
            'status' => $status,
        ];

        // Keep unique-email validation only when email is changed.
        if ($data['email'] === (string) $caretaker['email']) {
            $this->caretakerModel->setValidationRule('email', 'required|valid_email');
        }

        if ($this->caretakerModel->updateCaretaker($id, $data)) {
            return $this->response->setJSON(['success' => true, 'message' => 'Caretaker updated successfully']);
        } else {
            $errors = $this->caretakerModel->errors();
            return $this->response->setJSON(['success' => false, 'message' => 'Failed to update caretaker', 'errors' => $errors]);
        }
    }

    // API: Toggle caretaker status
    public function toggleCaretakerStatus($id)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403)->setJSON(['success' => false, 'message' => 'Invalid request']);
        }

        $caretaker = $this->caretakerModel->getCaretakerById($id);
        if (!$caretaker) {
            return $this->response->setJSON(['success' => false, 'message' => 'Caretaker not found']);
        }

        $newStatus = $caretaker['status'] === 'active' ? 'disabled' : 'active';
        
        if ($this->caretakerModel->updateStatus($id, $newStatus)) {
            return $this->response->setJSON(['success' => true, 'message' => 'Caretaker status updated successfully', 'status' => $newStatus]);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Failed to update caretaker status']);
        }
    }

    // API: Delete caretaker
    public function deleteCaretaker($id)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403)->setJSON(['success' => false, 'message' => 'Invalid request']);
        }

        $caretaker = $this->caretakerModel->getCaretakerById($id);
        if (!$caretaker) {
            return $this->response->setJSON(['success' => false, 'message' => 'Caretaker not found']);
        }

        if ($this->caretakerModel->delete($id)) {
            return $this->response->setJSON(['success' => true, 'message' => 'Caretaker deleted successfully']);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Failed to delete caretaker']);
        }
    }

    // ============= CARETAKER PAD ASSIGNMENT API ENDPOINTS =============

    // API: Get caretaker with assigned pads
    public function getCaretakerPads($id)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403)->setJSON(['success' => false, 'message' => 'Invalid request']);
        }

        $caretaker = $this->caretakerModel->getCaretakerWithPads($id);
        if (!$caretaker) {
            return $this->response->setJSON(['success' => false, 'message' => 'Caretaker not found']);
        }

        return $this->response->setJSON(['success' => true, 'data' => $caretaker]);
    }

    // API: Get available pads for assignment
    public function getAvailablePads()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403)->setJSON(['success' => false, 'message' => 'Invalid request']);
        }

        // Include caretaker details so UI can show who currently owns an assignment.
        $pads = $this->padModel->getPadsWithCaretaker();
        return $this->response->setJSON(['success' => true, 'data' => $pads]);
    }

    // API: Assign pad to caretaker
    public function assignPadToCaretaker()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403)->setJSON(['success' => false, 'message' => 'Invalid request']);
        }

        $caretakerId = $this->request->getPost('caretaker_id');
        $padId = $this->request->getPost('pad_id');

        if (!$caretakerId || !$padId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Caretaker ID and Pad ID are required']);
        }

        // Verify caretaker exists
        $caretaker = $this->caretakerModel->find($caretakerId);
        if (!$caretaker) {
            return $this->response->setJSON(['success' => false, 'message' => 'Caretaker not found']);
        }

        // Verify pad exists
        $pad = $this->padModel->find($padId);
        if (!$pad) {
            return $this->response->setJSON(['success' => false, 'message' => 'Pad not found']);
        }

        // Enforce 1-caretaker-per-pad rule and return assigned caretaker name.
        if (!empty($pad['caretaker_id'])) {
            if ((int) $pad['caretaker_id'] === (int) $caretakerId) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'This pad is already assigned to this caretaker.'
                ]);
            }

            $existingCaretaker = $this->caretakerModel->find($pad['caretaker_id']);
            $existingCaretakerName = $existingCaretaker
                ? trim(($existingCaretaker['first_name'] ?? '') . ' ' . ($existingCaretaker['last_name'] ?? ''))
                : 'another caretaker';

            return $this->response->setJSON([
                'success' => false,
                'message' => 'This pad is already assigned to ' . $existingCaretakerName . '.',
                'data' => [
                    'assigned_caretaker_name' => $existingCaretakerName,
                ]
            ]);
        }

        // Enforce maximum of 5 pads per caretaker.
        $currentCaretakerPadCount = (int) $this->padModel->where('caretaker_id', $caretakerId)->countAllResults();
        if ($currentCaretakerPadCount >= 5) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'This caretaker already has the maximum of 5 assigned pads.'
            ]);
        }

        // Assign pad to caretaker
        if ($this->padModel->assignCaretaker($padId, $caretakerId)) {
            $padReference = trim((string) ($pad['pad_code'] ?? $padId));
            $padLabel = $padReference !== '' ? $padReference : (string) $padId;
            $eventPadToken = preg_replace('/[^a-zA-Z0-9_-]+/', '-', $padLabel) ?? '';
            if ($eventPadToken === '') {
                $eventPadToken = 'pad-' . (string) $padId;
            }

            $this->notificationModel->createUnique(
                'pad-assignment:' . (int) $caretakerId . ':pad:' . $eventPadToken . ':' . uniqid('', true),
                [
                    'title' => 'Assigned pad',
                    'message' => 'Admin assigned Pad ' . $padLabel . ' to your account. Click to view your pad details.',
                    'type' => 'info',
                    'recipient_role' => 'caretaker',
                    'recipient_user_id' => (int) $caretakerId,
                    'pad_id' => $padLabel,
                ]
            );

            return $this->response->setJSON([
                'success' => true, 
                'message' => 'Pad assigned to caretaker successfully',
                'data' => [
                    'pad_code' => $pad['pad_code'],
                    'pad_name' => $pad['pad_name'],
                    'caretaker_name' => $caretaker['first_name'] . ' ' . $caretaker['last_name']
                ]
            ]);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Failed to assign pad to caretaker']);
        }
    }

    // API: Unassign pad from caretaker
    public function unassignPadFromCaretaker()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403)->setJSON(['success' => false, 'message' => 'Invalid request']);
        }

        $padId = $this->request->getPost('pad_id');

        if (!$padId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Pad ID is required']);
        }

        // Verify pad exists
        $pad = $this->padModel->find($padId);
        if (!$pad) {
            return $this->response->setJSON(['success' => false, 'message' => 'Pad not found']);
        }

        // Unassign pad
        if ($this->padModel->unassignCaretaker($padId)) {
            return $this->response->setJSON([
                'success' => true, 
                'message' => 'Pad unassigned successfully',
                'data' => [
                    'pad_code' => $pad['pad_code'],
                    'pad_name' => $pad['pad_name']
                ]
            ]);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Failed to unassign pad']);
        }
    }

    // API: Get pads with caretaker info
    public function getPadsWithCaretaker()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403)->setJSON(['success' => false, 'message' => 'Invalid request']);
        }

        $pads = $this->padModel->getPadsWithCaretaker();
        return $this->response->setJSON(['success' => true, 'data' => $pads]);
    }

    // View all bookings
    public function bookings()
    {
        $status = $this->request->getGet('status') ?? 'all';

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
                log_message('error', 'Failed to resolve schedules for admin booking filter #' . $bookingId . ': ' . $e->getMessage());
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

            // Keep admin bookings focused on pending online approvals plus approved Pay on Arrival awaiting cash.
            $bookings = array_filter($bookings, function($booking) use ($isAwaitingPayOnArrivalCash) {
                $bookingStatus = strtolower((string) ($booking['status'] ?? ''));
                $paymentMethod = strtolower(trim((string) ($booking['payment_method'] ?? '')));

                if ($bookingStatus === 'rejected') {
                    return false;
                }

                if ($bookingStatus === 'approved') {
                    return $isAwaitingPayOnArrivalCash($booking);
                }

                if ($bookingStatus === 'pending' && in_array($paymentMethod, ['pay-arrival', 'cash'], true)) {
                    return false;
                }

                return true;
            });

            // Sort by created_at DESC
            usort($bookings, function($a, $b) {
                return strtotime($b['created_at']) - strtotime($a['created_at']);
            });
            $data['bookings'] = array_values($bookings);
        } else {
            $bookings = $this->bookingModel->getByStatus($status);

            $bookings = array_filter($bookings, function($booking) use ($isAwaitingPayOnArrivalCash) {
                $bookingStatus = strtolower((string) ($booking['status'] ?? ''));
                $paymentMethod = strtolower(trim((string) ($booking['payment_method'] ?? '')));

                if ($bookingStatus === 'rejected') {
                    return false;
                }

                if ($bookingStatus === 'approved') {
                    return $isAwaitingPayOnArrivalCash($booking);
                }

                if ($bookingStatus === 'pending' && in_array($paymentMethod, ['pay-arrival', 'cash'], true)) {
                    return false;
                }

                return true;
            });

            $data['bookings'] = array_values($bookings);
        }
        
        $data['currentStatus'] = $status;

        $pendingBookings = $this->bookingModel->getByStatus('pending');
        $pendingBookings = array_filter($pendingBookings, static function($booking) {
            $paymentMethod = strtolower(trim((string) ($booking['payment_method'] ?? '')));
            return !in_array($paymentMethod, ['pay-arrival', 'cash'], true);
        });

        $approvedBookings = $this->bookingModel->getByStatus('approved');
        $awaitingCashBookings = array_filter($approvedBookings, function($booking) use ($isAwaitingPayOnArrivalCash) {
            return $isAwaitingPayOnArrivalCash($booking);
        });

        $data['pendingCount'] = (int) (count($pendingBookings) + count($awaitingCashBookings));
        
        // Keep only active visit schedules in Bookings; completed visits are shown in Reports.
        $visits = $this->visitModel->findAll();
        usort($visits, function($a, $b) {
            return strtotime($b['created_at'] ?? '') - strtotime($a['created_at'] ?? '');
        });

        // Admin keeps approved visits hidden in active queue.
        $activeVisits = array_values(array_filter($visits, function($visit) {
            $status = strtolower(trim((string) ($visit['status'] ?? '')));
            return !in_array($status, ['approved', 'completed'], true);
        }));

        $data['visits'] = $activeVisits;
        $data['pendingVisitsCount'] = (int) count(array_filter($activeVisits, function($visit) {
            return strtolower(trim((string) ($visit['status'] ?? ''))) === 'pending';
        }));
        
        return view('Admin/bookings', $data);
    }

    // Approve booking
    public function approveBooking($id)
    {
        $booking = $this->bookingModel->find($id);
        
        if (!$booking) {
            return redirect()->back()->with('error', 'Booking not found');
        }

        $paymentMethod = strtolower(trim((string) ($booking['payment_method'] ?? '')));

        // --- RENEWAL HANDLING ---
        if ($paymentMethod === 'renewal') {
            // Find the tenant's existing approved booking for the same pad
            $existing = $this->bookingModel
                ->where('tenant_email', $booking['tenant_email'])
                ->where('pad_id', $booking['pad_id'])
                ->where('status', 'approved')
                ->first();

            if (!$existing) {
                return redirect()->back()->with('error', 'Cannot approve renewal: existing active contract not found for this tenant.');
            }

            // Extend the existing contract
            $newDuration = ((int)($existing['duration_months'] ?? 0)) + (int)$booking['duration_months'];
            $this->bookingModel->update($existing['id'], [
                'rent_end_date'   => $booking['rent_end_date'],
                'duration_months' => $newDuration,
            ]);

            // Renewal deposit rule: charge a new deposit only if the previous deposit was returned.
            $previousDepositReturned = isset($existing['deposit_returned'])
                && (int)($existing['deposit_returned'] ?? 0) === 1;
            $normalizedRenewalDeposit = $previousDepositReturned
                ? max(
                    0.0,
                    ((float)($existing['deposit_amount'] ?? 0)) > 0
                        ? (float)($existing['deposit_amount'] ?? 0)
                        : (float)($existing['monthly_rent'] ?? $booking['monthly_rent'] ?? 0)
                )
                : 0.0;

            if (abs(((float)($booking['deposit_amount'] ?? 0)) - $normalizedRenewalDeposit) >= 0.01) {
                $this->bookingModel->update($id, [
                    'deposit_amount' => $normalizedRenewalDeposit,
                ]);
                $booking['deposit_amount'] = $normalizedRenewalDeposit;
            }

            // Generate new schedule rows for the extended period
            $updatedBooking = $this->bookingModel->find($existing['id']);
            try {
                $this->rentalScheduleModel->generateSchedules($updatedBooking);
            } catch (\Exception $e) {
                log_message('error', 'Failed to generate renewal schedules: ' . $e->getMessage());
            }

            // Mark the renewal request itself as approved
            $this->bookingModel->update($id, ['status' => 'approved']);
            $this->emitBookingDecisionNotifications((int) $id, 'approved');
            $this->overdueAccessService->syncForTenantEmail((string) ($booking['tenant_email'] ?? ''));

            return redirect()->back()->with('success', 'Renewal approved! Contract extended to ' . date('M d, Y', strtotime($booking['rent_end_date'])) . '.');
        }
        // --- END RENEWAL HANDLING ---

        if (in_array($paymentMethod, ['pay-arrival', 'cash'], true)) {
            $caretakerId = $this->resolveCaretakerIdByPadReference((string) ($booking['pad_id'] ?? ''));
            if ($caretakerId > 0) {
                return redirect()->back()->with('error', 'Cash bookings for assigned pads must be approved by the assigned caretaker.');
            }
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

        // If payment was made online (GCash/PayMaya), mark as paid automatically
        if (in_array($paymentMethod, ['gcash', 'paymaya'], true)) {
            $data['last_payment_date'] = date('Y-m-d');
        }

        if ($this->bookingModel->save($data)) {
            $this->emitBookingDecisionNotifications((int) $id, 'approved');

            // Generate monthly rental schedules for the tenant
            try {
                $this->rentalScheduleModel->generateSchedules($booking);
            } catch (\Exception $e) {
                log_message('error', 'Failed to generate rental schedules for booking #' . $id . ': ' . $e->getMessage());
                // Continue even if schedule generation fails - booking is still approved
            }

            // Keep upfront move-in schedule in sync with online booking payment.
            if (in_array($paymentMethod, ['gcash', 'paymaya'], true)) {
                try {
                    $approvedBooking = $this->bookingModel->find($id);
                    if ($approvedBooking) {
                        $moveInSchedule = $this->rentalScheduleModel
                            ->where('booking_id', $id)
                            ->where('month_number', 0)
                            ->first();

                        if ($moveInSchedule) {
                            $upfrontPaid = (float)($approvedBooking['amount_paid'] ?? 0) + (float)($approvedBooking['deposit_amount'] ?? 0);
                            $moveInAmount = (float)($moveInSchedule['amount'] ?? 0);

                            if ($upfrontPaid >= $moveInAmount) {
                                $this->rentalScheduleModel->update($moveInSchedule['id'], [
                                    'status' => 'paid',
                                    'payment_date' => $approvedBooking['last_payment_date'] ?? date('Y-m-d'),
                                    'payment_method' => $paymentMethod,
                                    'payment_reference' => $approvedBooking['payment_reference'] ?? null,
                                    'payment_receipt' => $approvedBooking['payment_receipt'] ?? null,
                                    'notes' => 'Marked paid from booking approval (upfront move-in payment).',
                                ]);
                            }
                        }
                    }
                } catch (\Exception $e) {
                    log_message('error', 'Failed to sync upfront move-in schedule payment for booking #' . $id . ': ' . $e->getMessage());
                }
            }

            $this->overdueAccessService->syncForTenantEmail((string) ($booking['tenant_email'] ?? ''));
            
            return redirect()->back()->with('success', 'Booking approved successfully! Monthly rental schedule has been generated.');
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

        $paymentMethod = strtolower(trim((string) ($booking['payment_method'] ?? '')));
        if (in_array($paymentMethod, ['pay-arrival', 'cash'], true)) {
            $caretakerId = $this->resolveCaretakerIdByPadReference((string) ($booking['pad_id'] ?? ''));
            if ($caretakerId > 0) {
                return redirect()->back()->with('error', 'Cash bookings for assigned pads must be rejected by the assigned caretaker.');
            }
        }

        $adminNotes = $this->request->getPost('admin_notes');

        $data = [
            'id' => $id,
            'status' => 'rejected',
            'rejection_reason' => $adminNotes
        ];

        if ($this->bookingModel->save($data)) {
            $this->emitBookingDecisionNotifications((int) $id, 'rejected', (string) $adminNotes);
            $successMessage = $paymentMethod === 'renewal'
                ? 'Renewal rejected successfully!'
                : 'Booking rejected successfully!';

            return redirect()->back()->with('success', $successMessage);
        } else {
            return redirect()->back()->with('error', 'Failed to reject booking');
        }
    }

    private function emitBookingDecisionNotifications(int $bookingId, string $decision, string $notes = ''): void
    {
        $booking = $this->bookingModel->find($bookingId);
        if (!$booking) {
            return;
        }

        $isApproved = $decision === 'approved';
        $isRenewal = strtolower(trim((string) ($booking['payment_method'] ?? ''))) === 'renewal';
        $tenantEmail = (string) ($booking['tenant_email'] ?? '');
        $tenantUserId = (int) ($booking['user_id'] ?? 0);
        $tenantName = (string) ($booking['tenant_name'] ?? 'Tenant');
        $padId = (string) ($booking['pad_id'] ?? '-');

        if ($tenantEmail !== '' || $tenantUserId > 0) {
            $tenantMessage = $isApproved
                ? ($isRenewal
                    ? 'Your renewal request for Pad ' . $padId . ' has been approved by admin.'
                    : 'Your booking for Pad ' . $padId . ' has been approved by admin.')
                : ($isRenewal
                    ? 'Your renewal request for Pad ' . $padId . ' was rejected by admin.'
                    : 'Your booking for Pad ' . $padId . ' was rejected by admin.') . (trim($notes) !== '' ? ' Reason: ' . trim($notes) : '');

            $notificationPayload = [
                'title' => $isApproved
                    ? ($isRenewal ? 'Renewal approved' : 'Booking approved')
                    : ($isRenewal ? 'Renewal rejected' : 'Booking rejected'),
                'message' => $tenantMessage,
                'type' => $isApproved ? 'success' : 'danger',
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

            $this->notificationModel->createUnique('booking:' . $bookingId . ':decision:tenant:' . $decision, $notificationPayload);
        }

        $caretakerId = $this->resolveCaretakerIdByPadReference($padId);
        if ($caretakerId > 0) {
            $caretakerMessage = $isApproved
                ? ($isRenewal
                    ? 'Admin approved the renewal of ' . $tenantName . ' for Pad ' . $padId . '.'
                    : 'Admin approved the booking of ' . $tenantName . ' for Pad ' . $padId . '.')
                : ($isRenewal
                    ? 'Admin rejected the renewal of ' . $tenantName . ' for Pad ' . $padId . '.'
                    : 'Admin rejected the booking of ' . $tenantName . ' for Pad ' . $padId . '.');

            $this->notificationModel->createUnique('booking:' . $bookingId . ':decision:caretaker:' . $caretakerId . ':' . $decision, [
                'title' => $isApproved
                    ? ($isRenewal ? 'Renewal approved by admin' : 'Booking approved by admin')
                    : ($isRenewal ? 'Renewal rejected by admin' : 'Booking rejected by admin'),
                'message' => $caretakerMessage,
                'type' => $isApproved ? 'success' : 'warning',
                'recipient_role' => 'caretaker',
                'recipient_user_id' => $caretakerId,
                'booking_id' => $bookingId,
                'pad_id' => $padId,
            ]);
        }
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

    private function resolveCaretakerIdByPadReference(string $padReference): int
    {
        $padReference = trim($padReference);
        if ($padReference === '') {
            return 0;
        }

        $db = \Config\Database::connect();

        // 1) Prefer exact pad_code matches first.
        $pad = $db->table('pads')
            ->select('caretaker_id')
            ->where('pad_code', $padReference)
            ->get(1)
            ->getRowArray();

        if (!empty($pad)) {
            return (int) ($pad['caretaker_id'] ?? 0);
        }

        // 2) Fallback for values like "Pad 4" by checking normalized pad_code variants.
        if (preg_match('/^pad\s*([0-9]+)$/i', $padReference, $matches)) {
            $padNumberText = (string) ((int) $matches[1]);

            $pad = $db->table('pads')
                ->select('caretaker_id')
                ->groupStart()
                    ->where('pad_code', $padNumberText)
                    ->orWhere('pad_code', 'Pad ' . $padNumberText)
                ->groupEnd()
                ->get(1)
                ->getRowArray();

            if (!empty($pad)) {
                return (int) ($pad['caretaker_id'] ?? 0);
            }
        }

        // 3) Last fallback: treat numeric value as pads.id only if no code match exists.
        if (ctype_digit($padReference)) {
            $pad = $db->table('pads')
                ->select('caretaker_id')
                ->where('id', (int) $padReference)
                ->get(1)
                ->getRowArray();

            if (!empty($pad)) {
                return (int) ($pad['caretaker_id'] ?? 0);
            }
        }

        return 0;
    }

    // Delete booking
    public function deleteBooking($id)
    {
        $booking = $this->bookingModel->find($id);
        
        if (!$booking) {
            return redirect()->back()->with('error', 'Booking not found');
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
            foreach ($this->getPadReferenceVariants($source) as $variant) {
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

    // Mark payment as paid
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
        $cashBatchReference = 'CASH-' . date('YmdHis') . '-' . random_int(1000, 9999);

        foreach ($targetSchedules as $schedule) {
            $noteParts = [
                'Manual cash payment recorded by admin on ' . date('Y-m-d H:i:s') . '.',
                'Batch: ' . $cashBatchReference . '.',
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

        // Update the last payment date and physical payment details if provided
        $data = [
            'id' => $bookingId,
            'last_payment_date' => $paymentDate,
            'amount_paid' => $processedTotal,
        ];
        
        // For Pay on Arrival bookings, store physical payment details
        if ($physicalPaymentMethod) {
            $data['physical_payment_method'] = $physicalPaymentMethod;
        }
        if ($paymentNotes) {
            $data['payment_notes'] = $paymentNotes;
        }

        if ($this->bookingModel->save($data)) {
            $this->emitManualPaymentApprovalNotificationForTenant(
                $booking,
                'admin',
                (string) $paymentDate,
                $physicalPaymentMethod !== null ? (string) $physicalPaymentMethod : null
            );
            $this->overdueAccessService->syncForTenantEmail((string) ($booking['tenant_email'] ?? ''));
            $message = $processedCount > 1
                ? 'Advance cash payment recorded for ' . $processedCount . ' months.'
                : 'Cash payment marked as paid successfully.';

            return $this->response->setJSON([
                'success' => true,
                'message' => $message,
                'months_paid' => $processedCount,
                'total_paid' => round($processedTotal, 2),
            ]);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Failed to update payment status']);
        }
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
            $this->notifyTenantDefaultPin($tenantId, (string) $tenantName, (string) $padId, $pin, 'admin');
            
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
            $this->notifyTenantDefaultPin($tenantId, (string) $tenantName, (string) $padId, $pin, 'admin');
            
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

    private function notifyTenantDefaultPin($tenantId, string $tenantName, string $padId, string $pin, string $sentBy): void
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
        $senderLabel = strtolower(trim($sentBy)) === 'admin' ? 'Admin' : 'Caretaker';

        $payload = [
            'title' => 'Default door PIN sent',
            'message' => $senderLabel . ' sent your default door PIN for Pad ' . $resolvedPadId . ': ' . $pin . '. Keep this PIN private, ' . $resolvedTenantName . '.',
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

    private function notifyTenantsForDeniedKeypadAttempt(array $context): void
    {
        $attempt = max(1, (int) ($context['attempt'] ?? 1));
        $isLocked = !empty($context['is_locked']);
        $lockSeconds = max(0, (int) ($context['lock_seconds'] ?? 0));
        $eventToken = trim((string) ($context['event_token'] ?? ''));
        $padId = trim((string) ($context['pad_id'] ?? ''));

        $approvedBookings = $this->bookingModel
            ->select('id, tenant_email, user_id, pad_id')
            ->where('status', 'approved')
            ->findAll();

        if (empty($approvedBookings)) {
            return;
        }

        if ($eventToken === '') {
            $eventToken = str_replace('.', '', uniqid('', true));
        }

        $baseEventKey = 'keypad-denied:' . $eventToken;
        $dedupRecipients = [];
        $pinAttemptRows = [];
        $pinAttemptRowsLoaded = false;
        $pinAttemptRowsChanged = false;

        foreach ($approvedBookings as $booking) {
            $recipientEmail = strtolower(trim((string) ($booking['tenant_email'] ?? '')));
            $recipientUserId = (int) ($booking['user_id'] ?? 0);

            if ($recipientEmail === '' && $recipientUserId <= 0) {
                continue;
            }

            $dedupKey = $recipientEmail !== '' ? 'email:' . $recipientEmail : 'user:' . $recipientUserId;
            if (isset($dedupRecipients[$dedupKey])) {
                continue;
            }
            $dedupRecipients[$dedupKey] = true;

            $bookingId = (int) ($booking['id'] ?? 0);
            $bookingPadId = trim((string) ($booking['pad_id'] ?? ''));
            $resolvedPadId = ($padId !== '' && strcasecmp($padId, 'unknown') !== 0)
                ? $padId
                : ($bookingPadId !== '' ? $bookingPadId : '-');

            $message = 'A keypad PIN access denied attempt #' . $attempt . ' was detected on Pad ' . $resolvedPadId . '.';
            if ($isLocked) {
                $effectiveLockSeconds = $lockSeconds > 0 ? $lockSeconds : 180;
                $lockMinutes = max(1, (int) ceil($effectiveLockSeconds / 60));
                $message .= ' PIN input is now temporarily restricted for ' . $lockMinutes . ' minute(s).';

                if (!$pinAttemptRowsLoaded) {
                    $pinAttemptRows = $this->loadPinAttemptRows();
                    $pinAttemptRowsLoaded = true;
                }

                if ($this->recordTenantPinLockoutState($pinAttemptRows, (string) $bookingId, $recipientEmail, $effectiveLockSeconds)) {
                    $pinAttemptRowsChanged = true;
                }
            } else {
                $remainingAttempts = max(0, 3 - $attempt);
                $message .= ' ' . $remainingAttempts . ' attempt(s) remaining before temporary restriction.';
            }

            $payload = [
                'title' => 'Keypad PIN Access Denied',
                'message' => $message,
                'type' => 'danger',
                'recipient_role' => 'tenant',
                'booking_id' => $bookingId > 0 ? $bookingId : null,
                'pad_id' => $resolvedPadId !== '' ? $resolvedPadId : null,
            ];

            if ($recipientEmail !== '') {
                $payload['recipient_email'] = $recipientEmail;
            }

            if ($recipientUserId > 0) {
                $payload['recipient_user_id'] = $recipientUserId;
            }

            $eventKey = $baseEventKey . ':' . md5($dedupKey . ':' . $attempt . ':' . ($isLocked ? '1' : '0'));
            $this->notificationModel->createUnique($eventKey, $payload);
        }

        if ($pinAttemptRowsLoaded && $pinAttemptRowsChanged) {
            $this->savePinAttemptRows($pinAttemptRows);
        }
    }

    private function getPinAttemptStoragePath(): string
    {
        return WRITEPATH . 'data/pin_attempts.json';
    }

    private function loadPinAttemptRows(): array
    {
        $attemptsFile = $this->getPinAttemptStoragePath();

        if (!is_file($attemptsFile)) {
            return [];
        }

        $content = file_get_contents($attemptsFile);
        $rows = json_decode((string) $content, true);

        return is_array($rows) ? $rows : [];
    }

    private function savePinAttemptRows(array $rows): bool
    {
        $attemptsFile = $this->getPinAttemptStoragePath();
        $attemptsDir = dirname($attemptsFile);

        if (!is_dir($attemptsDir) && !mkdir($attemptsDir, 0755, true) && !is_dir($attemptsDir)) {
            return false;
        }

        return file_put_contents($attemptsFile, json_encode($rows, JSON_PRETTY_PRINT)) !== false;
    }

    private function recordTenantPinLockoutState(array &$rows, string $tenantId, string $recipientEmail, int $lockSeconds): bool
    {
        $normalizedTenantId = trim($tenantId);
        $normalizedEmail = strtolower(trim($recipientEmail));

        $keys = [];
        if ($normalizedTenantId !== '') {
            $keys[] = 'tenant:' . $normalizedTenantId;
        }
        if ($normalizedEmail !== '') {
            $keys[] = 'email:' . $normalizedEmail;
        }

        if (empty($keys)) {
            return false;
        }

        $effectiveLockSeconds = max(1, $lockSeconds);
        $lockedUntilTimestamp = time() + $effectiveLockSeconds;
        $lockedUntil = date('Y-m-d H:i:s', $lockedUntilTimestamp);
        $changed = false;

        foreach ($keys as $key) {
            $existing = is_array($rows[$key] ?? null) ? $rows[$key] : [];
            $existingLockedUntilRaw = trim((string) ($existing['locked_until'] ?? ''));
            $existingLockedUntilTimestamp = $existingLockedUntilRaw !== '' ? strtotime($existingLockedUntilRaw) : false;

            if ($existingLockedUntilTimestamp !== false && $existingLockedUntilTimestamp >= $lockedUntilTimestamp) {
                continue;
            }

            $rows[$key] = [
                'tenant_id' => $normalizedTenantId,
                'email' => $normalizedEmail,
                'failed_attempts' => self::PIN_ACCESS_MAX_ATTEMPTS,
                'locked_until' => $lockedUntil,
                'updated_at' => date('Y-m-d H:i:s'),
            ];
            $changed = true;
        }

        return $changed;
    }

    // Log door access from Arduino/ESP32
    public function logAccess()
    {
        if (!$this->request->is('post')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid request method']);
        }

        esp32_remember_base_url_from_ip((string) $this->request->getIPAddress());

        $json = $this->request->getJSON();
        if (!$json || !is_object($json)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid JSON payload']);
        }
        
        // Log raw received data
        log_message('info', '========== ACCESS LOG REQUEST ==========');
        log_message('info', 'Raw JSON: ' . json_encode($json));
        
        $tenantId = isset($json->tenant_id) ? trim((string) $json->tenant_id) : null;
        if ($tenantId === '') {
            $tenantId = null;
        }
        $tenantName = 'Unknown';
        $accessType = strtolower(trim((string) ($json->access_type ?? 'keypad')));
        if (!in_array($accessType, ['keypad', 'card', 'app', 'fingerprint'], true)) {
            $accessType = 'keypad';
        }
        $padId = isset($json->pad_id) ? trim((string) $json->pad_id) : trim((string) ($json->pad ?? ''));
        if ($padId === '') {
            $padId = null;
        }
        $statusRaw = strtolower(trim((string) ($json->status ?? 'granted')));
        $status = in_array($statusRaw, ['granted', 'denied'], true) ? $statusRaw : 'granted';
        $forcedPinDeniedByPolicy = false;
        $failedAttempt = max(0, (int) ($json->failed_attempt ?? 0));
        $lockSeconds = max(0, (int) ($json->lock_seconds ?? 0));
        $pinLockedRaw = $json->pin_locked ?? false;
        $pinLocked = false;
        if (is_bool($pinLockedRaw)) {
            $pinLocked = $pinLockedRaw;
        } elseif (is_numeric($pinLockedRaw)) {
            $pinLocked = ((int) $pinLockedRaw) === 1;
        } elseif (is_string($pinLockedRaw)) {
            $pinLocked = in_array(strtolower(trim($pinLockedRaw)), ['1', 'true', 'yes', 'locked'], true);
        }
        $customerId = null;
        $fingerprintRecordId = null;
        
        // FALLBACK: Detect fingerprint access if tenant_id is literally "fingerprint"
        // This handles cases where ESP32 doesn't send access_type properly
        if (strcasecmp((string) $tenantId, 'fingerprint') === 0) {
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
            if ($accessType === 'keypad') {
                $forcedPinDeniedByPolicy = true;
            }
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
            $forcedPinDeniedByPolicy = true;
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
            $savedLogId = $this->accessLogModel->logAccess($data);

            if ($savedLogId) {
                if ($status === 'denied' && $accessType === 'keypad' && !$forcedPinDeniedByPolicy) {
                    $this->notifyTenantsForDeniedKeypadAttempt([
                        'attempt' => $failedAttempt > 0 ? $failedAttempt : 1,
                        'is_locked' => $pinLocked,
                        'lock_seconds' => $lockSeconds,
                        'pad_id' => (string) ($padId ?? ''),
                        'event_token' => str_replace('.', '', uniqid('', true)),
                    ]);
                }

                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Access log saved successfully',
                    'pin_locked' => $pinLocked,
                    'failed_attempt' => $failedAttempt,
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
            $logs = $this->accessLogModel->getAllLogs(1000); // Get last 1000 logs
            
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

    private function getPadReferenceVariants($padValue): array
    {
        $value = trim((string) $padValue);
        if ($value === '') {
            return [];
        }

        $variants = [];
        $variants[$value] = true;
        $variants[strtoupper($value)] = true;

        $withoutPrefix = trim((string) preg_replace('/^PAD\s+/i', '', $value));
        if ($withoutPrefix !== '') {
            $variants[$withoutPrefix] = true;
            $variants[strtoupper($withoutPrefix)] = true;

            if (ctype_digit($withoutPrefix)) {
                $numeric = (string) ((int) $withoutPrefix);
                $variants[$numeric] = true;
                $variants[str_pad($numeric, 2, '0', STR_PAD_LEFT)] = true;
                $variants[str_pad($numeric, 3, '0', STR_PAD_LEFT)] = true;
            }
        }

        return array_keys($variants);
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
            foreach ($this->getPadReferenceVariants($source) as $variant) {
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

    private function ensureHouseholdFingerprintApproval(int $tenantId, string $tenantName, string $padId, bool $createRequestIfMissing = true): array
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
                'message' => 'Waiting for approval ni ' . ($resolvedTenantName !== '' ? $resolvedTenantName : 'tenant') . '. Please ask tenant to tap Allow in notifications before registering household fingerprint.',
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
                'message' => 'Admin requested to register a household fingerprint for Pad ' . ($resolvedPadId !== '' ? $resolvedPadId : '-') . '. Please Allow or Deny this request in your notifications.',
                'type' => 'warning',
                'recipient_role' => 'tenant',
                'recipient_email' => $recipientEmail,
                'recipient_user_id' => $recipientUserId > 0 ? $recipientUserId : null,
                'booking_id' => $tenantId,
                'pad_id' => $resolvedPadId,
                'event_key' => $requestEventKey,
                'is_read' => 0,
            ]);
        }

        return [
            'approved' => false,
            'tenant_name' => $resolvedTenantName,
            'message' => 'Waiting for approval ni ' . ($resolvedTenantName !== '' ? $resolvedTenantName : 'tenant') . '. Approval request was sent, please wait for tenant Allow before registering household fingerprint.',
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

    // Enroll fingerprint (Admin version)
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
        $isHouseholdRegistration = $registrationType === 'household' || $householdMemberName !== '';

        if (!$tenantId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Tenant ID is required']);
        }

        $capacityCheck = $this->checkPadFingerprintCapacity($tenantId, $padId);
        if (!$capacityCheck['ok']) {
            return $this->response->setJSON([
                'success' => false,
                'message' => $capacityCheck['message'],
            ]);
        }

        $padId = $capacityCheck['pad_id_for_storage'] ?? $padId;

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

        $approvalGrantId = 0;
        if ($isHouseholdRegistration) {
            $approval = $this->ensureHouseholdFingerprintApproval((int) $tenantId, (string) $tenantName, (string) $padId, true);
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

    // Save fingerprint to database (Admin version)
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

        if (!$tenantId || !$fingerprintId) {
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
                $approval = $this->ensureHouseholdFingerprintApproval((int) $tenantId, (string) $tenantName, (string) $padId, false);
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

        $storedFingerprintName = trim((string) $tenantName);
        if ($isHouseholdRegistration && $householdMemberName !== '') {
            $storedFingerprintName = $householdMemberName;
        }

        $savedSuccessfully = false;

        try {
            $result = $this->fingerprintModel->createFingerprint([
                'tenant_id' => $tenantId,
                'customer_id' => $customerId,
                'tenant_name' => $storedFingerprintName,
                'pad_id' => $padId,
                'fingerprint_id' => $fingerprintId,
                'finger_label' => $fingerLabel !== '' ? $fingerLabel : null,
                'status' => 'active',
                'enrolled_by' => 'admin'
            ]);
            
            if ($result) {
                $savedSuccessfully = true;
                fingerprint_set_tenant_access_enabled((int) $tenantId, true);
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Fingerprint saved to database successfully',
                    'fingerprint_id' => $fingerprintId,
                    'customer_id' => $customerId,
                    'finger_label' => $fingerLabel,
                ]);
            } else {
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
                    : 'Failed to save fingerprint to database.';

                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Database error: ' . $failureReason
                ]);
            }
        } catch (\Throwable $e) {
            $errorMessage = $e->getMessage();
            if (stripos($errorMessage, 'unique_tenant') !== false) {
                $errorMessage = 'Database still has one-fingerprint-per-tenant rule. Run allow_household_fingerprints.sql then try again.';
            }
            log_message('error', 'Save fingerprint error: ' . $e->getMessage());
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

        $unsupported = $httpCode === 404;
        $ok = !$error && $httpCode >= 200 && $httpCode < 300;

        return [
            'ok' => $ok,
            'unsupported' => $unsupported,
            'http_code' => $httpCode,
            'error' => $error,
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

        if (!fingerprint_set_tenant_access_enabled($tenantId, $enabledValue)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to update fingerprint access state.',
            ]);
        }

        if (!fingerprint_set_tenant_overdue_manual_enabled($tenantId, $allowOverdueManualOverride)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to update overdue manual fingerprint override state.',
            ]);
        }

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
            } elseif (!empty($deviceResult['http_code'])) {
                $deviceErrors[] = 'HTTP ' . (int) $deviceResult['http_code'];
            }
        }

        $message = $enabledValue
            ? 'Fingerprint access enabled.'
            : 'Fingerprint access disabled.';

        if ($allowOverdueManualOverride) {
            $message .= ' Overdue lock remains for PIN, but fingerprint was manually re-enabled.';
        }

        if ($deviceUnsupported) {
            $message .= ' Device firmware endpoint is missing; update ESP32 firmware for full lock enforcement.';
        } elseif ($deviceFailedCount > 0) {
            $message .= ' Access state saved, but device sync has issues.';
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

            $arduinoUrl = esp32_base_url('delete-fingerprint');
            $arduinoData = [
                'tenant_id' => $resolvedTenantId,
                'fingerprint_id' => $fingerprintId,
            ];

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
                    'arduino_offline' => true,
                ]);
            }

            if ($httpCode >= 200 && $httpCode < 300) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Fingerprint deleted successfully',
                    'arduino_response' => $response,
                ]);
            }

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Fingerprint deleted from database. Arduino returned error code: ' . $httpCode,
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Fingerprint deletion error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
            ]);
        }
    }

    // Get occupancy report
    public function getOccupancyReport()
    {
        try {
            $allBookings = $this->bookingModel->findAll();
            $data = [];
            
            foreach ($allBookings as $booking) {
                if (strtolower((string) ($booking['status'] ?? '')) !== 'approved') {
                    continue;
                }

                if ($this->isCompletedRentBooking($booking)) {
                    continue;
                }

                $data[] = [
                    'pad_id' => $booking['pad_id'],
                    'tenant_name' => $booking['tenant_name'],
                    'monthly_rent' => $booking['monthly_rent'],
                    'rent_start_date' => $booking['rent_start_date'],
                    'rent_end_date' => $booking['rent_end_date'],
                    'status' => 'Occupied'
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

    // Get completed rent report
    public function getCompletedRentReport()
    {
        try {
            $allBookings = $this->bookingModel->findAll();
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
                'data' => $data,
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
            $completedVisits = $this->visitModel
                ->where('status', 'completed')
                ->orderBy('updated_at', 'DESC')
                ->findAll();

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
            // Normalize legacy remitted cash rows before computing posted revenue report.
            $this->rentalScheduleModel->normalizeAutoPostedRemittedCashSchedules();

            $db = \Config\Database::connect();
            $approvedBookings = $this->bookingModel->getByStatus('approved');

            $revenueBuilder = $db->table('rental_schedules')
                ->select('COALESCE(SUM(amount), 0) AS total_revenue, COUNT(*) AS total_payments')
                ->where('status', 'paid');
            $this->applyAdminRevenuePostedScope($revenueBuilder);

            $revenueRow = $revenueBuilder->get()->getRowArray();
            $totalRevenue = (float) ($revenueRow['total_revenue'] ?? 0);
            $totalPayments = (int) ($revenueRow['total_payments'] ?? 0);
            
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
                    if ($bookingId <= 0) {
                        continue;
                    }

                    if (!isset($latestPaidByBooking[$bookingId])) {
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
                    ? base_url('admin/receipts/' . rawurlencode($paymentReceiptFile))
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
                'data' => $data,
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
                'data' => $data,
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
            ]);
        }
    }
}
