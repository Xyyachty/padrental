<?php

namespace App\Controllers;

use App\Libraries\OverdueAccessService;
use App\Models\BookingModel;
use App\Models\VisitModel;
use App\Models\UserModel;
use App\Models\CustomerModel;
use App\Models\PadModel;
use App\Models\RentalScheduleModel;
use App\Models\NotificationModel;
use App\Models\FingerprintModel;

class Tenants extends BaseController
{
    private const PIN_ACCESS_MAX_ATTEMPTS = 3;
    private const PIN_ACCESS_LOCK_MINUTES = 3;

    protected $bookingModel;
    protected $visitModel;
    protected $userModel;
    protected $customerModel;
    protected $padModel;
    protected $rentalScheduleModel;
    protected $notificationModel;
    protected $fingerprintModel;
    protected $overdueAccessService;
    protected bool $hasProcessedPayOnArrivalNoShows = false;

    public function __construct()
    {
        $this->bookingModel = new BookingModel();
        $this->visitModel = new VisitModel();
        $this->userModel = new UserModel();
        $this->customerModel = new CustomerModel();
        $this->padModel = new PadModel();
        $this->rentalScheduleModel = new RentalScheduleModel();
        $this->notificationModel = new NotificationModel();
        $this->fingerprintModel = new FingerprintModel();
        $this->overdueAccessService = new OverdueAccessService();
    }

    public function home()
    {
        $session = session();
        $email = trim((string) ($session->get('user_email') ?? ''));

        $data = $this->getTenantNotificationSummary();
        $data['showRenewalLockedBadge'] = false;
        $data['renewalLockBadgeText'] = 'Renewal Locked: Unpaid Dues';
        $data['renewalWarningMessage'] = '';

        $userId = (int) ($session->get('user_id') ?? 0);

        if ($email !== '' || $userId > 0) {
            $activeBooking = $this->getTenantActiveApprovedBooking($email, $userId);
            if (!empty($activeBooking)) {
                try {
                    $this->rentalScheduleModel->generateSchedules($activeBooking);
                } catch (\Throwable $e) {
                    log_message('error', 'Failed to generate/fix rental schedules for home renewal badge: ' . $e->getMessage());
                }

                $schedules = $this->rentalScheduleModel->getSchedulesByBooking((int) ($activeBooking['id'] ?? 0));
                $renewalPolicy = $this->calculateRenewalPolicy($activeBooking, $schedules);

                $data['showRenewalLockedBadge'] = !empty($renewalPolicy['is_in_window']) && !empty($renewalPolicy['has_overdue_unpaid']);
                $data['renewalWarningMessage'] = (string) ($renewalPolicy['warning_message'] ?? '');
            }
        }

        return view('Customer/home', $data);
    }

    // Dashboard method removed - tenants should use My Bookings instead
    // public function dashboard()
    // {
    //     return view('Tenants/dashboard');
    // }

    public function monthlyDues()
    {
        $session = session();
        $email = $session->get('user_email') ?? 'demo@example.com';

        $this->autoRejectNoShowPayOnArrivalBookings();
        
        // Get approved bookings for this tenant
        $bookings = $this->bookingModel->getByTenantEmail($email);
        
        // Filter for approved bookings
        $approvedBookings = array_filter($bookings, function($booking) {
            return isset($booking['status']) && $booking['status'] === 'approved';
        });
        
        // Get the first approved booking (most recent active rental)
        $activeBooking = !empty($approvedBookings) ? reset($approvedBookings) : null;
        
        $data['booking'] = $activeBooking;
        $data['monthly_rent'] = $activeBooking['monthly_rent'] ?? 0;
        $data['deposit_amount'] = $activeBooking['deposit_amount'] ?? 0;
        $data['apartment_name'] = $activeBooking['apartment_name'] ?? 'N/A';
        
        // Check if this is the first RENTAL payment (after move-in)
        // The initial payment during booking includes: Deposit + Advance Payment (1st month)
        // So we check if they've made any rental payment after the booking
        $lastPaymentDate = $activeBooking['last_payment_date'] ?? null;
        $bookingDate = $activeBooking['created_at'] ?? null;
        
        // First rental payment is considered paid if last_payment_date exists and is after booking date
        // (meaning they paid deposit + advance during booking)
        $hasAdvancePayment = ($lastPaymentDate && $bookingDate && $lastPaymentDate >= $bookingDate);
        
        // Amount due is always the monthly rent (deposit is separate, not deducted)
        $data['amount_due'] = $data['monthly_rent'];
        $data['has_advance_payment'] = $hasAdvancePayment;
        $data['is_first_payment'] = !$hasAdvancePayment;
        
        return view('Tenants/monthly_dues', $data);
    }

    public function reportConcern()
    {
        return view('Tenants/report_concern');
    }

    public function amenities()
    {
        return view('Tenants/amenities');
    }

    public function history()
    {
        return view('Customer/history', $this->getTenantNotificationSummary());
    }

    public function notifications()
    {
        $session = session();
        $email = $session->get('user_email');

        if (!$email) {
            return redirect()->to('login')->with('error', 'Please login first.');
        }

        $notificationData = $this->getTenantNotificationSummary(200);

        return view('Customer/notifications', [
            'notifications' => $notificationData['notifications'],
            'notificationCount' => $notificationData['notificationCount'],
        ]);
    }

    public function notificationSummaryRealtime()
    {
        $session = session();
        $email = trim((string) ($session->get('user_email') ?? ''));

        if ($email === '') {
            return $this->response
                ->setStatusCode(401)
                ->setHeader('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
                ->setJSON([
                    'status' => 'error',
                    'message' => 'Unauthorized',
                ]);
        }

        $notificationData = $this->getTenantNotificationSummary(8, false);

        return $this->response
            ->setHeader('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->setJSON([
                'status' => 'ok',
                'notificationCount' => (int) ($notificationData['notificationCount'] ?? 0),
                'notifications' => array_slice($notificationData['notifications'] ?? [], 0, 8),
                'csrf' => [
                    'tokenName' => csrf_token(),
                    'hash' => csrf_hash(),
                ],
                'urls' => [
                    'open' => site_url('customer/notifications/open'),
                    'markRead' => site_url('customer/notifications/read'),
                    'markAllRead' => site_url('customer/notifications/read-all'),
                    'allNotifications' => site_url('customer/notifications'),
                ],
                'serverTime' => date(DATE_ATOM),
            ]);
    }

    public function pin()
    {
        $session = session();
        $email = trim((string) ($session->get('user_email') ?? ''));

        if ($email === '') {
            return redirect()->to('login')->with('error', 'Please login first.');
        }

        // Keep access overrides in sync before rendering PIN/Fingerprint status.
        $this->overdueAccessService->syncForTenantEmail($email);

        $requestedBookingId = (int) ($this->request->getGet('booking_id') ?? 0);
        $pinBookings = $this->resolveTenantPinBookings($email);
        $booking = null;

        if ($requestedBookingId > 0) {
            foreach ($pinBookings as $candidateBooking) {
                if ((int) ($candidateBooking['id'] ?? 0) === $requestedBookingId) {
                    $booking = $candidateBooking;
                    break;
                }
            }
        }

        if ($booking === null && !empty($pinBookings)) {
            $booking = $pinBookings[0];
        }
        $currentPin = null;
        $pinUpdatedAt = null;
        $pinAccessLocked = false;
        $pinAccessLockRemainingSeconds = 0;
        $pinAccessLockedUntil = null;
        $fingerprintAccessEnabled = true;
        $pinDoorAccessEnabled = true;
        $isCompletedRentalAccessDisabled = false;
        $accessDisabledReason = '';

        if (!empty($booking)) {
            $tenantId = (int) ($booking['id'] ?? 0);
            if ($tenantId > 0) {
                $fingerprintAccessEnabled = fingerprint_is_tenant_access_enabled($tenantId);
                $pinDoorAccessEnabled = pin_is_tenant_access_enabled($tenantId);
            }

            $isCompletedRentBooking = $this->isCompletedRentBookingForTenant($booking);
            if ($isCompletedRentBooking) {
                $isCompletedRentalAccessDisabled = true;
                $fingerprintAccessEnabled = false;
                $pinDoorAccessEnabled = false;

                $rentEndDate = trim((string) ($booking['rent_end_date'] ?? ''));
                $rentEndLabel = $rentEndDate !== '' && strtotime($rentEndDate) !== false
                    ? date('M d, Y', strtotime($rentEndDate))
                    : 'your contract end date';

                $accessDisabledReason = 'Fingerprint and Door PIN are disabled because your rental was completed on ' . $rentEndLabel . '.';
            } elseif (!$fingerprintAccessEnabled || !$pinDoorAccessEnabled) {
                $accessDisabledReason = 'Door access is currently disabled by policy. Please contact management for assistance.';
            }

            $pinRows = $this->loadPinRows();
            foreach ($pinRows as $row) {
                if ((string) ($row['tenant_id'] ?? '') !== (string) ($booking['id'] ?? '')) {
                    continue;
                }

                $currentPin = (string) ($row['pin'] ?? '');
                $pinUpdatedAt = (string) ($row['updated_at'] ?? ($row['created_at'] ?? ''));
                break;
            }

            $pinSecurityStatus = $this->getPinSecurityStatus((string) ($booking['id'] ?? ''), $email);
            $pinAccessLocked = !empty($pinSecurityStatus['is_locked']);
            $pinAccessLockRemainingSeconds = (int) ($pinSecurityStatus['remaining_seconds'] ?? 0);
            $pinAccessLockedUntil = $pinSecurityStatus['locked_until'] ?? null;
        }

        $fingerprintSummary = $this->getFingerprintSummaryForBooking($booking);
        $registeredFingerprintMembers = $this->getRegisteredFingerprintMembersForBooking($booking);

        $householdFingerprintNames = array_values(array_filter(array_map(
            static fn(array $member): string => trim((string) ($member['name'] ?? '')),
            $registeredFingerprintMembers
        ), static fn(string $name): bool => $name !== ''));

        $data = [
            'booking' => $booking,
            'currentPin' => $currentPin,
            'pinUpdatedAt' => $pinUpdatedAt,
            'fingerprintRegisteredCount' => $fingerprintSummary['registered_count'],
            'fingerprintCapacityLimit' => $fingerprintSummary['capacity_limit'],
            'fingerprintIsFull' => $fingerprintSummary['is_full'],
            'fingerprintCapacityText' => $fingerprintSummary['capacity_text'],
            'householdFingerprintNames' => $householdFingerprintNames,
            'pinAccessLocked' => $pinAccessLocked,
            'pinAccessLockRemainingSeconds' => $pinAccessLockRemainingSeconds,
            'pinAccessLockedUntil' => $pinAccessLockedUntil,
            'fingerprintAccessEnabled' => $fingerprintAccessEnabled,
            'pinDoorAccessEnabled' => $pinDoorAccessEnabled,
            'isCompletedRentalAccessDisabled' => $isCompletedRentalAccessDisabled,
            'accessDisabledReason' => $accessDisabledReason,
            'pinBookings' => $pinBookings,
            'selectedPinBookingId' => (int) ($booking['id'] ?? 0),
        ];

        $data = array_merge($data, $this->getTenantNotificationSummary());

        return view('Customer/pin', $data);
    }

    public function verifyPinViewPassword()
    {
        if (!$this->request->is('post')) {
            return $this->response->setStatusCode(405)->setJSON([
                'success' => false,
                'message' => 'Invalid request method.',
                'csrf' => [
                    'tokenName' => csrf_token(),
                    'hash' => csrf_hash(),
                ],
            ]);
        }

        $session = session();
        $email = trim((string) ($session->get('user_email') ?? ''));

        if ($email === '') {
            return $this->response->setStatusCode(401)->setJSON([
                'success' => false,
                'message' => 'Please login first.',
                'csrf' => [
                    'tokenName' => csrf_token(),
                    'hash' => csrf_hash(),
                ],
            ]);
        }

        $accountPassword = (string) $this->request->getPost('account_password');
        if (trim($accountPassword) === '') {
            return $this->response->setStatusCode(422)->setJSON([
                'success' => false,
                'message' => 'Account password is required.',
                'csrf' => [
                    'tokenName' => csrf_token(),
                    'hash' => csrf_hash(),
                ],
            ]);
        }

        if (!$this->isTenantPasswordValid($email, $accountPassword)) {
            return $this->response->setStatusCode(401)->setJSON([
                'success' => false,
                'message' => 'Incorrect account password.',
                'csrf' => [
                    'tokenName' => csrf_token(),
                    'hash' => csrf_hash(),
                ],
            ]);
        }

        $requestedBookingId = (int) ($this->request->getPost('booking_id') ?? 0);
        $booking = $requestedBookingId > 0
            ? $this->resolveTenantPinBookingById($email, $requestedBookingId)
            : null;

        if (empty($booking)) {
            $booking = $this->resolveTenantPinBooking($email);
        }

        $tenantId = trim((string) ($booking['id'] ?? ''));

        if ($tenantId === '') {
            return $this->response->setStatusCode(404)->setJSON([
                'success' => false,
                'message' => 'No active rental found for your account.',
                'csrf' => [
                    'tokenName' => csrf_token(),
                    'hash' => csrf_hash(),
                ],
            ]);
        }

        // Keep access overrides in sync before revealing a PIN.
        $this->overdueAccessService->syncForTenantEmail($email);

        if ($this->isCompletedRentBookingForTenant($booking)) {
            return $this->response->setStatusCode(403)->setJSON([
                'success' => false,
                'message' => 'Door PIN and fingerprint access are disabled because your rental contract is completed. Rent again to reactivate access.',
                'csrf' => [
                    'tokenName' => csrf_token(),
                    'hash' => csrf_hash(),
                ],
            ]);
        }

        $currentPin = '';
        $pinRows = $this->loadPinRows();
        foreach ($pinRows as $row) {
            if ((string) ($row['tenant_id'] ?? '') !== $tenantId) {
                continue;
            }

            $currentPin = trim((string) ($row['pin'] ?? ''));
            break;
        }

        if ($currentPin === '') {
            return $this->response->setStatusCode(404)->setJSON([
                'success' => false,
                'message' => 'No PIN assigned yet.',
                'csrf' => [
                    'tokenName' => csrf_token(),
                    'hash' => csrf_hash(),
                ],
            ]);
        }

        return $this->response->setJSON([
            'success' => true,
            'pin' => $currentPin,
            'csrf' => [
                'tokenName' => csrf_token(),
                'hash' => csrf_hash(),
            ],
        ]);
    }

    private function isTenantPasswordValid(string $email, string $password): bool
    {
        if ($email === '' || $password === '') {
            return false;
        }

        if ($this->customerModel->verifyPassword($email, $password)) {
            return true;
        }

        return $this->userModel->verifyPassword($email, $password);
    }

    public function changePin()
    {
        if (!$this->request->is('post')) {
            return redirect()->to('customer/pin');
        }

        $session = session();
        $email = trim((string) ($session->get('user_email') ?? ''));
        $userId = (int) ($session->get('user_id') ?? 0);
        if ($email === '') {
            return redirect()->to('login')->with('error', 'Please login first.');
        }

        $oldPin = trim((string) $this->request->getPost('old_pin'));
        $newPin = trim((string) $this->request->getPost('new_pin'));
        if (!preg_match('/^\d{4,6}$/', $newPin)) {
            return redirect()->back()->withInput()->with('error', 'PIN must be 4 to 6 digits.');
        }

        if ($oldPin !== '' && !preg_match('/^\d{4,6}$/', $oldPin)) {
            return redirect()->back()->withInput()->with('error', 'Old PIN must be 4 to 6 digits.');
        }

        $requestedBookingId = (int) ($this->request->getPost('booking_id') ?? 0);
        $booking = $requestedBookingId > 0
            ? $this->resolveTenantPinBookingById($email, $requestedBookingId)
            : null;

        if (empty($booking)) {
            $booking = $this->resolveTenantPinBooking($email);
        }

        if (empty($booking)) {
            return redirect()->back()->with('error', 'No active rental found for your account.');
        }

        $tenantId = (string) ($booking['id'] ?? '');
        $tenantName = (string) ($booking['tenant_name'] ?? 'Tenant');
        $padId = (string) ($booking['pad_id'] ?? '');

        if ($tenantId === '' || $padId === '') {
            return redirect()->back()->with('error', 'Unable to update PIN. Missing tenant rental details.');
        }

        $pinRedirectPath = 'customer/pin';
        if (ctype_digit($tenantId)) {
            $pinRedirectPath .= '?booking_id=' . (int) $tenantId;
        }

        $tenantIdInt = (int) $tenantId;
        if ($tenantIdInt > 0) {
            $this->overdueAccessService->syncForTenantEmail($email);

            $isCompletedRentBooking = $this->isCompletedRentBookingForTenant($booking);
            $fingerprintAccessEnabled = fingerprint_is_tenant_access_enabled($tenantIdInt);
            $pinDoorAccessEnabled = pin_is_tenant_access_enabled($tenantIdInt);

            if ($isCompletedRentBooking) {
                return redirect()->to($pinRedirectPath)->with('error', 'Door PIN and fingerprint access are disabled because your rental contract is completed. Rent again to reactivate access.');
            }
        }

        $pinSecurityStatus = $this->getPinSecurityStatus($tenantId, $email);
        if (!empty($pinSecurityStatus['is_locked'])) {
            $remainingSeconds = (int) ($pinSecurityStatus['remaining_seconds'] ?? 0);
            $lockMessage = 'PIN access is temporarily restricted due to 3 failed attempts.';
            if ($remainingSeconds > 0) {
                $lockMessage .= ' Try again in ' . $this->formatRemainingLockoutTime($remainingSeconds) . '.';
            }

            return redirect()->back()->withInput()->with('error', $lockMessage);
        }

        try {
            $pinRows = $this->loadPinRows();
            $now = date('Y-m-d H:i:s');
            $found = false;
            $existingStoredPin = '';

            foreach ($pinRows as $index => $row) {
                if ((string) ($row['tenant_id'] ?? '') !== $tenantId) {
                    continue;
                }

                $existingStoredPin = trim((string) ($row['pin'] ?? ''));
                if ($existingStoredPin !== '') {
                    if ($oldPin === '') {
                        return redirect()->back()->withInput()->with('error', 'Old PIN is required.');
                    }

                    if (!hash_equals($existingStoredPin, $oldPin)) {
                        $pinAttemptState = $this->registerPinFailedAttempt($booking, $email, $userId);

                        if (!empty($pinAttemptState['is_locked'])) {
                            $remainingSeconds = (int) ($pinAttemptState['remaining_seconds'] ?? 0);
                            $lockMessage = 'PIN access denied after 3 failed attempts. You are restricted for ' . self::PIN_ACCESS_LOCK_MINUTES . ' minutes.';
                            if ($remainingSeconds > 0) {
                                $lockMessage .= ' Try again in ' . $this->formatRemainingLockoutTime($remainingSeconds) . '.';
                            }

                            return redirect()->back()->withInput()->with('error', $lockMessage);
                        }

                        $remainingAttempts = max(0, self::PIN_ACCESS_MAX_ATTEMPTS - (int) ($pinAttemptState['failed_attempts'] ?? 0));

                        return redirect()->back()->withInput()->with('error', 'Old PIN does not match your current PIN. You have ' . $remainingAttempts . ' attempt(s) left before a temporary restriction.');
                    }

                    if (hash_equals($existingStoredPin, $newPin)) {
                        return redirect()->back()->withInput()->with('error', 'New PIN should not match the old PIN.');
                    }
                }

                $pinRows[$index]['tenant_name'] = $tenantName;
                $pinRows[$index]['pad_id'] = $padId;
                $pinRows[$index]['pin'] = $newPin;
                $pinRows[$index]['updated_at'] = $now;
                if (empty($pinRows[$index]['created_at'])) {
                    $pinRows[$index]['created_at'] = $now;
                }
                $found = true;
                break;
            }

            $this->clearPinFailedAttempts($tenantId, $email);

            if (!$found) {
                $pinRows[] = [
                    'tenant_id' => $tenantId,
                    'tenant_name' => $tenantName,
                    'pad_id' => $padId,
                    'pin' => $newPin,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            if (!$this->savePinRows($pinRows)) {
                return redirect()->back()->withInput()->with('error', 'Failed to save your new PIN. Please try again.');
            }

            $arduinoUrl = esp32_base_url('register-pin');
            $arduinoData = [
                'tenant_id' => (string) $tenantId,
                'tenant_name' => $tenantName,
                'pad' => (string) $padId,
                'pad_id' => (string) $padId,
                'pin' => (string) $newPin,
            ];

            $ch = curl_init($arduinoUrl);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($arduinoData));
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
            curl_setopt($ch, CURLOPT_TIMEOUT, 5);

            curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $error = curl_error($ch);
            curl_close($ch);

            if ($error) {
                log_message('error', 'Tenant PIN change Arduino connection error: ' . $error);
                return redirect()->to($pinRedirectPath)->with('warning', 'PIN changed successfully, but device sync is currently offline. Please try again later if needed.')->with('success_pin', $newPin);
            }

            if ($httpCode < 200 || $httpCode >= 300) {
                log_message('warning', 'Tenant PIN change Arduino non-2xx response: ' . $httpCode);
                return redirect()->to($pinRedirectPath)->with('warning', 'PIN changed successfully, but device sync returned code ' . $httpCode . '.')->with('success_pin', $newPin);
            }

            return redirect()->to($pinRedirectPath)->with('success', 'PIN changed successfully.')->with('success_pin', $newPin);
        } catch (\Throwable $e) {
            log_message('error', 'Tenant PIN change failed: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Unable to change PIN right now. Please try again.');
        }
    }

    public function handlePinErrorNotification($id)
    {
        if (!$this->request->is('post')) {
            return $this->response->setStatusCode(405)->setJSON([
                'success' => false,
                'message' => 'Invalid request method.',
            ]);
        }

        $session = session();
        $email = trim((string) ($session->get('user_email') ?? ''));
        $userId = (int) ($session->get('user_id') ?? 0);

        if ($email === '') {
            return $this->response->setStatusCode(401)->setJSON([
                'success' => false,
                'message' => 'Please login first.',
            ]);
        }

        $bookingId = (int) $id;
        $booking = $bookingId > 0 ? $this->bookingModel->find($bookingId) : null;
        if (empty($booking)) {
            $booking = $this->resolveTenantPinBooking($email);
        }

        if (empty($booking)) {
            return $this->response->setStatusCode(404)->setJSON([
                'success' => false,
                'message' => 'No active rental found for your account.',
            ]);
        }

        $bookingEmail = strtolower(trim((string) ($booking['tenant_email'] ?? '')));
        if ($bookingEmail !== '' && $bookingEmail !== strtolower($email)) {
            return $this->response->setStatusCode(403)->setJSON([
                'success' => false,
                'message' => 'You are not allowed to report this PIN attempt.',
            ]);
        }

        $pinAttemptState = $this->registerPinFailedAttempt($booking, $email, $userId);
        $remainingAttempts = max(0, self::PIN_ACCESS_MAX_ATTEMPTS - (int) ($pinAttemptState['failed_attempts'] ?? 0));
        $isLocked = !empty($pinAttemptState['is_locked']);

        $message = 'PIN attempt recorded.';
        if ($isLocked) {
            $remainingSeconds = (int) ($pinAttemptState['remaining_seconds'] ?? 0);
            $message = 'PIN access denied after 3 failed attempts. You are restricted for ' . self::PIN_ACCESS_LOCK_MINUTES . ' minutes.';
            if ($remainingSeconds > 0) {
                $message .= ' Try again in ' . $this->formatRemainingLockoutTime($remainingSeconds) . '.';
            }
        } else {
            $message = 'PIN attempt recorded. You have ' . $remainingAttempts . ' attempt(s) left before a temporary restriction.';
        }

        return $this->response->setJSON([
            'success' => true,
            'is_locked' => $isLocked,
            'failed_attempts' => (int) ($pinAttemptState['failed_attempts'] ?? 0),
            'remaining_attempts' => $remainingAttempts,
            'locked_until' => $pinAttemptState['locked_until'] ?? null,
            'remaining_seconds' => (int) ($pinAttemptState['remaining_seconds'] ?? 0),
            'message' => $message,
        ]);
    }

    public function markNotificationRead($id)
    {
        if (!$this->request->is('post')) {
            return redirect()->to('customer/notifications');
        }

        $session = session();
        $email = trim((string) ($session->get('user_email') ?? ''));
        $userId = (int) ($session->get('user_id') ?? 0);
        $notificationId = (int) $id;

        if ($email === '') {
            return redirect()->to('login')->with('error', 'Please login first.');
        }

        $this->notificationModel->markAsReadForTenant($notificationId, $email, $userId);

        return redirect()->back();
    }

    public function allowHouseholdFingerprint($id)
    {
        if (!$this->request->is('post')) {
            return redirect()->to('customer/notifications');
        }

        $session = session();
        $email = trim((string) ($session->get('user_email') ?? ''));
        $userId = (int) ($session->get('user_id') ?? 0);
        $notificationId = (int) $id;

        if ($email === '' && $userId <= 0) {
            return redirect()->to('login')->with('error', 'Please login first.');
        }

        $notification = $this->notificationModel->find($notificationId);
        if (empty($notification)) {
            return redirect()->back()->with('error', 'Approval request not found.');
        }

        $recipientRole = strtolower(trim((string) ($notification['recipient_role'] ?? '')));
        $recipientEmail = strtolower(trim((string) ($notification['recipient_email'] ?? '')));
        $recipientUserId = (int) ($notification['recipient_user_id'] ?? 0);
        $eventKey = trim((string) ($notification['event_key'] ?? ''));

        $tenantEmailMatch = $email !== '' && $recipientEmail === strtolower($email);
        $tenantUserMatch = $userId > 0 && $recipientUserId > 0 && $recipientUserId === $userId;

        if ($recipientRole !== 'tenant' || (!$tenantEmailMatch && !$tenantUserMatch)) {
            return redirect()->back()->with('error', 'You are not allowed to process this request.');
        }

        if (strpos($eventKey, 'household-fingerprint-request:') !== 0) {
            return redirect()->back()->with('error', 'This notification is not a household fingerprint request.');
        }

        $bookingId = (int) ($notification['booking_id'] ?? 0);
        $padId = trim((string) ($notification['pad_id'] ?? ''));
        $tenantName = trim((string) ($notification['tenant_name'] ?? ''));
        $householdRegistrantName = $this->extractHouseholdRegistrantName((string) ($notification['message'] ?? ''));

        if ($bookingId > 0) {
            $booking = $this->bookingModel->find($bookingId);
            if (!empty($booking['tenant_name'])) {
                $tenantName = trim((string) $booking['tenant_name']);
            }
            if ($padId === '' && !empty($booking['pad_id'])) {
                $padId = trim((string) $booking['pad_id']);
            }
        }

        $this->notificationModel->update($notificationId, [
            'is_read' => 1,
            'type' => 'success',
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        $grantEventKey = 'household-fingerprint-grant:' . ($bookingId > 0 ? $bookingId : $notificationId) . ':' . time();
        $tenantDecisionMessage = 'You approved one household fingerprint registration for Pad ' . ($padId !== '' ? $padId : '-') . '.';
        if ($householdRegistrantName !== '') {
            $tenantDecisionMessage = 'You approved household fingerprint registration for "' . $householdRegistrantName . '" on Pad ' . ($padId !== '' ? $padId : '-') . '.';
        }

        $this->notificationModel->insert([
            'title' => 'Household Fingerprint Request Approved',
            'message' => $tenantDecisionMessage,
            'type' => 'success',
            'recipient_role' => 'tenant',
            'recipient_email' => $recipientEmail !== '' ? $recipientEmail : strtolower($email),
            'recipient_user_id' => $recipientUserId > 0 ? $recipientUserId : ($userId > 0 ? $userId : null),
            'booking_id' => $bookingId > 0 ? $bookingId : null,
            'pad_id' => $padId !== '' ? $padId : null,
            'event_key' => $grantEventKey,
            'is_read' => 0,
        ]);

        $actorName = $tenantName !== '' ? $tenantName : 'Tenant';
        $staffMessage = $actorName . ' approved household fingerprint registration for Pad ' . ($padId !== '' ? $padId : '-') . '. You can now proceed with registration.';
        if ($householdRegistrantName !== '') {
            $staffMessage = $actorName . ' approved household fingerprint registration for "' . $householdRegistrantName . '" on Pad ' . ($padId !== '' ? $padId : '-') . '. You can now proceed with registration.';
        }

        foreach (['staff', 'admin'] as $role) {
            $this->notificationModel->insert([
                'title' => 'Household Fingerprint Approved',
                'message' => $staffMessage,
                'type' => 'success',
                'recipient_role' => $role,
                'booking_id' => $bookingId > 0 ? $bookingId : null,
                'pad_id' => $padId !== '' ? $padId : null,
                'event_key' => 'household-fingerprint-decision:' . ($bookingId > 0 ? $bookingId : $notificationId) . ':approved:' . time() . ':' . $role,
                'is_read' => 0,
            ]);
        }

        return redirect()->back()->with('success', 'Household fingerprint request approved.');
    }

    public function denyHouseholdFingerprint($id)
    {
        if (!$this->request->is('post')) {
            return redirect()->to('customer/notifications');
        }

        $session = session();
        $email = trim((string) ($session->get('user_email') ?? ''));
        $userId = (int) ($session->get('user_id') ?? 0);
        $notificationId = (int) $id;

        if ($email === '' && $userId <= 0) {
            return redirect()->to('login')->with('error', 'Please login first.');
        }

        $notification = $this->notificationModel->find($notificationId);
        if (empty($notification)) {
            return redirect()->back()->with('error', 'Approval request not found.');
        }

        $recipientRole = strtolower(trim((string) ($notification['recipient_role'] ?? '')));
        $recipientEmail = strtolower(trim((string) ($notification['recipient_email'] ?? '')));
        $recipientUserId = (int) ($notification['recipient_user_id'] ?? 0);
        $eventKey = trim((string) ($notification['event_key'] ?? ''));

        $tenantEmailMatch = $email !== '' && $recipientEmail === strtolower($email);
        $tenantUserMatch = $userId > 0 && $recipientUserId > 0 && $recipientUserId === $userId;

        if ($recipientRole !== 'tenant' || (!$tenantEmailMatch && !$tenantUserMatch)) {
            return redirect()->back()->with('error', 'You are not allowed to process this request.');
        }

        if (strpos($eventKey, 'household-fingerprint-request:') !== 0) {
            return redirect()->back()->with('error', 'This notification is not a household fingerprint request.');
        }

        $bookingId = (int) ($notification['booking_id'] ?? 0);
        $padId = trim((string) ($notification['pad_id'] ?? ''));
        $tenantName = trim((string) ($notification['tenant_name'] ?? ''));
        $householdRegistrantName = $this->extractHouseholdRegistrantName((string) ($notification['message'] ?? ''));

        if ($bookingId > 0) {
            $booking = $this->bookingModel->find($bookingId);
            if (!empty($booking['tenant_name'])) {
                $tenantName = trim((string) $booking['tenant_name']);
            }
            if ($padId === '' && !empty($booking['pad_id'])) {
                $padId = trim((string) $booking['pad_id']);
            }
        }

        $this->notificationModel->update($notificationId, [
            'is_read' => 1,
            'type' => 'danger',
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        $tenantDecisionMessage = 'You denied household fingerprint registration for Pad ' . ($padId !== '' ? $padId : '-') . '.';
        if ($householdRegistrantName !== '') {
            $tenantDecisionMessage = 'You denied household fingerprint registration for "' . $householdRegistrantName . '" on Pad ' . ($padId !== '' ? $padId : '-') . '.';
        }

        $this->notificationModel->insert([
            'title' => 'Household Fingerprint Request Denied',
            'message' => $tenantDecisionMessage,
            'type' => 'danger',
            'recipient_role' => 'tenant',
            'recipient_email' => $recipientEmail !== '' ? $recipientEmail : strtolower($email),
            'recipient_user_id' => $recipientUserId > 0 ? $recipientUserId : ($userId > 0 ? $userId : null),
            'booking_id' => $bookingId > 0 ? $bookingId : null,
            'pad_id' => $padId !== '' ? $padId : null,
            'event_key' => 'household-fingerprint-decision:' . ($bookingId > 0 ? $bookingId : $notificationId) . ':denied:tenant',
            'is_read' => 0,
        ]);

        $actorName = $tenantName !== '' ? $tenantName : 'Tenant';
        $staffMessage = $actorName . ' denied household fingerprint registration for Pad ' . ($padId !== '' ? $padId : '-') . '.';
        if ($householdRegistrantName !== '') {
            $staffMessage = $actorName . ' denied household fingerprint registration for "' . $householdRegistrantName . '" on Pad ' . ($padId !== '' ? $padId : '-') . '.';
        }

        foreach (['staff', 'admin'] as $role) {
            $this->notificationModel->insert([
                'title' => 'Household Fingerprint Denied',
                'message' => $staffMessage,
                'type' => 'danger',
                'recipient_role' => $role,
                'booking_id' => $bookingId > 0 ? $bookingId : null,
                'pad_id' => $padId !== '' ? $padId : null,
                'event_key' => 'household-fingerprint-decision:' . ($bookingId > 0 ? $bookingId : $notificationId) . ':denied:' . time() . ':' . $role,
                'is_read' => 0,
            ]);
        }

        return redirect()->back()->with('success', 'Household fingerprint request denied.');
    }

    private function extractHouseholdRegistrantName(string $message): string
    {
        $normalized = trim($message);
        if ($normalized === '') {
            return '';
        }

        if (preg_match('/Name to register:\s*([^\.\n\r]+)/i', $normalized, $matches)) {
            return trim((string) ($matches[1] ?? ''), " \t\n\r\0\x0B\"'");
        }

        return '';
    }

    public function openNotification($id)
    {
        $session = session();
        $email = trim((string) ($session->get('user_email') ?? ''));
        $userId = (int) ($session->get('user_id') ?? 0);
        $notificationId = (int) $id;

        if ($email === '' && $userId <= 0) {
            return redirect()->to('login')->with('error', 'Please login first.');
        }

        if ($notificationId > 0) {
            $this->notificationModel->markAsReadForTenant($notificationId, $email, $userId);

            $notification = $this->notificationModel->find($notificationId);
            if (!empty($notification)) {
                $recipientRole = strtolower(trim((string) ($notification['recipient_role'] ?? '')));
                $recipientEmail = strtolower(trim((string) ($notification['recipient_email'] ?? '')));
                $recipientUserId = (int) ($notification['recipient_user_id'] ?? 0);

                $tenantEmailMatch = $recipientEmail !== '' && $recipientEmail === strtolower($email);
                $tenantUserMatch = $recipientUserId > 0 && $recipientUserId === $userId;

                if ($recipientRole === 'tenant' && ($tenantEmailMatch || $tenantUserMatch)) {
                    return redirect()->to($this->resolveNotificationDestinationForTenant($notification));
                }
            }
        }

        return redirect()->to('customer/notifications');
    }

    private function resolveNotificationDestinationForTenant(array $notification): string
    {
        $eventKey = strtolower(trim((string) ($notification['event_key'] ?? '')));
        $title = strtolower(trim((string) ($notification['title'] ?? '')));
        $message = strtolower(trim((string) ($notification['message'] ?? '')));

        if ($eventKey !== '') {
            if (strpos($eventKey, 'household-fingerprint-request:') === 0) {
                return site_url('customer/notifications');
            }

            if (strpos($eventKey, 'household-fingerprint-registered:') === 0
                || strpos($eventKey, 'household-fingerprint-grant:') === 0
                || strpos($eventKey, 'household-fingerprint-decision:') === 0) {
                return site_url('customer/pin');
            }

            if (strpos($eventKey, 'door-pin:') === 0) {
                return site_url('customer/pin');
            }

            if (strpos($eventKey, 'keypad-denied:') === 0) {
                return site_url('customer/pin');
            }

            if (strpos($eventKey, 'pin-security-lock:') === 0) {
                return site_url('customer/pin');
            }

            if (strpos($eventKey, 'overdue-access:') === 0) {
                return site_url('customer/pin');
            }

            if (strpos($eventKey, 'visit:') === 0) {
                return site_url('customer/schedule');
            }

            if (strpos($eventKey, 'schedule-payment:') === 0 || strpos($eventKey, 'manual-payment:') === 0 || strpos($eventKey, 'due-reminder:') === 0) {
                return site_url('customer/fees');
            }

            if (strpos($eventKey, 'booking:') === 0) {
                return site_url('customer/fees');
            }
        }

        if (strpos($title, 'household fingerprint registered') !== false || strpos($message, 'household member') !== false) {
            return site_url('customer/pin');
        }

        if (strpos($title, 'default door pin') !== false || strpos($message, 'default door pin') !== false || strpos($title, 'default pin') !== false || strpos($message, 'default pin') !== false || strpos($title, 'door pin') !== false || strpos($message, 'door pin') !== false) {
            return site_url('customer/pin');
        }

        if (strpos($title, 'visit') !== false || strpos($message, 'visit') !== false) {
            return site_url('customer/schedule');
        }

        if (strpos($title, 'payment') !== false || strpos($message, 'payment') !== false || strpos($message, 'rent due') !== false) {
            return site_url('customer/fees');
        }

        if (strpos($title, 'booking') !== false || strpos($message, 'booking') !== false) {
            return site_url('customer/fees');
        }

        return site_url('customer/notifications');
    }

    private function getFingerprintSummaryForBooking(?array $booking): array
    {
        $defaultSummary = [
            'registered_count' => 0,
            'capacity_limit' => null,
            'is_full' => false,
            'capacity_text' => '',
        ];

        if (empty($booking)) {
            return $defaultSummary;
        }

        $tenantId = (int) ($booking['id'] ?? 0);
        if ($tenantId <= 0) {
            return $defaultSummary;
        }

        $padReference = trim((string) ($booking['pad_id'] ?? ''));
        if ($padReference === '') {
            return $defaultSummary;
        }

        $pad = $this->findPadRecordByReference($padReference);
        $capacityText = trim((string) ($pad['capacity'] ?? ''));
        if ($capacityText === '') {
            $capacityText = trim((string) ($pad['suitable_for'] ?? ''));
        }

        $capacityLimit = $this->extractPadCapacityLimit($capacityText);

        $variantMap = [];
        $variantSources = [
            $padReference,
            (string) ($pad['pad_code'] ?? ''),
            isset($pad['id']) ? (string) $pad['id'] : '',
        ];

        foreach ($variantSources as $source) {
            foreach ($this->getPadScopeVariants($source) as $variant) {
                $variantMap[$variant] = true;
            }
        }

        $padVariants = array_keys($variantMap);
        if (empty($padVariants)) {
            $padVariants[] = $padReference;
        }

        $builder = $this->fingerprintModel
            ->where('status', 'active')
            ->where('tenant_id', $tenantId);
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
        $isFull = $capacityLimit !== null && $capacityLimit > 0 && $registeredCount >= $capacityLimit;

        return [
            'registered_count' => $registeredCount,
            'capacity_limit' => $capacityLimit,
            'is_full' => $isFull,
            'capacity_text' => $capacityText,
        ];
    }

    private function getRegisteredFingerprintMembersForBooking(?array $booking): array
    {
        if (empty($booking)) {
            return [];
        }

        $tenantId = (int) ($booking['id'] ?? 0);
        if ($tenantId <= 0) {
            return [];
        }

        $rows = $this->fingerprintModel->getAllByTenantId($tenantId);
        if (empty($rows)) {
            return [];
        }

        $primaryTenantName = trim((string) ($booking['tenant_name'] ?? ''));
        $seen = [];
        $members = [];

        foreach ($rows as $row) {
            $name = trim((string) ($row['tenant_name'] ?? ''));
            if ($name === '') {
                continue;
            }

            $normalized = strtolower($name);
            if (isset($seen[$normalized])) {
                continue;
            }

            $seen[$normalized] = true;
            $isHousehold = $primaryTenantName !== '' ? strcasecmp($name, $primaryTenantName) !== 0 : true;

            if ($isHousehold) {
                $members[] = [
                    'name' => $name,
                    'fingerprint_id' => (string) ($row['fingerprint_id'] ?? ''),
                ];
            }
        }

        return $members;
    }

    private function findPadRecordByReference(string $padReference): array
    {
        $reference = trim((string) $padReference);
        if ($reference === '') {
            return [];
        }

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

        return [];
    }

    private function syncUpcomingScheduleAmountsForBooking(int $bookingId, float $monthlyRent): int
    {
        if ($bookingId <= 0 || $monthlyRent <= 0) {
            return 0;
        }

        $db = \Config\Database::connect();
        if (!$db->tableExists('rental_schedules')) {
            return 0;
        }

        $effectiveStartDate = date('Y-m-01', strtotime('first day of next month'));

        $db->table('rental_schedules')
            ->where('booking_id', $bookingId)
            ->where('month_number >', 0)
            ->where('due_date >=', $effectiveStartDate)
            ->groupStart()
                ->where('status', null)
                ->orWhere('status', '')
                ->orWhereNotIn('status', ['paid', 'pending_verification', 'cancelled'])
            ->groupEnd()
            ->set('amount', $monthlyRent)
            ->update();

        return (int) $db->affectedRows();
    }

    private function extractPadCapacityLimit(string $capacityText): ?int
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

    private function getPadScopeVariants(string $padValue): array
    {
        $value = trim((string) $padValue);
        if ($value === '') {
            return [];
        }

        $variants = [];
        $variants[$value] = true;
        $variants[strtoupper($value)] = true;

        $noPadPrefix = trim((string) preg_replace('/^PAD\s+/i', '', $value));
        if ($noPadPrefix !== '') {
            $variants[$noPadPrefix] = true;
            $variants[strtoupper($noPadPrefix)] = true;

            if (ctype_digit($noPadPrefix)) {
                $numeric = (string) ((int) $noPadPrefix);
                $variants[$numeric] = true;
                $variants[str_pad($numeric, 2, '0', STR_PAD_LEFT)] = true;
                $variants[str_pad($numeric, 3, '0', STR_PAD_LEFT)] = true;
            }
        }

        return array_keys($variants);
    }

    private function resolveTenantPinBooking(string $email): ?array
    {
        $pinBookings = $this->resolveTenantPinBookings($email);
        return !empty($pinBookings) ? $pinBookings[0] : null;
    }

    private function resolveTenantPinBookings(string $email): array
    {
        $normalizedEmail = strtolower(trim($email));
        $rawEmail = trim($email);

        if ($normalizedEmail === '') {
            return [];
        }

        $approvedBookings = $this->bookingModel
            ->groupStart()
                ->where('tenant_email', $normalizedEmail)
                ->orWhere('tenant_email', $rawEmail)
            ->groupEnd()
            ->where('status', 'approved')
            ->orderBy('created_at', 'DESC')
            ->findAll();

        $activeBookings = [];
        foreach ($approvedBookings as $approvedBooking) {
            if ($this->isCompletedRentBookingForTenant($approvedBooking)) {
                continue;
            }

            $activeBookings[] = $approvedBooking;
        }

        if (!empty($activeBookings)) {
            return $activeBookings;
        }

        // If there is no active approved booking, prefer the latest completed contract
        // so Door PIN page can still display contract-ended disable state.
        $latestContractBooking = $this->bookingModel
            ->groupStart()
                ->where('tenant_email', $normalizedEmail)
                ->orWhere('tenant_email', $rawEmail)
            ->groupEnd()
            ->whereIn('status', ['approved', 'completed'])
            ->orderBy('created_at', 'DESC')
            ->first();

        if (!empty($latestContractBooking)) {
            return [$latestContractBooking];
        }

        return [];
    }

    private function resolveTenantPinBookingById(string $email, int $bookingId): ?array
    {
        if ($bookingId <= 0) {
            return null;
        }

        $pinBookings = $this->resolveTenantPinBookings($email);
        foreach ($pinBookings as $booking) {
            if ((int) ($booking['id'] ?? 0) === $bookingId) {
                return $booking;
            }
        }

        return null;
    }

    private function getPinAttemptStoragePath(): string
    {
        return WRITEPATH . 'data/pin_attempts.json';
    }

    private function buildPinAttemptKey(string $tenantId, string $email): string
    {
        $normalizedTenantId = trim((string) $tenantId);
        if ($normalizedTenantId !== '') {
            return 'tenant:' . $normalizedTenantId;
        }

        $normalizedEmail = strtolower(trim((string) $email));
        if ($normalizedEmail !== '') {
            return 'email:' . $normalizedEmail;
        }

        return '';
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

    private function getPinSecurityStatus(string $tenantId, string $email): array
    {
        $defaultState = [
            'failed_attempts' => 0,
            'is_locked' => false,
            'locked_until' => null,
            'remaining_seconds' => 0,
        ];

        $key = $this->buildPinAttemptKey($tenantId, $email);
        if ($key === '') {
            return $defaultState;
        }

        $rows = $this->loadPinAttemptRows();
        $entry = $rows[$key] ?? null;
        if (!is_array($entry)) {
            return $defaultState;
        }

        $failedAttempts = max(0, (int) ($entry['failed_attempts'] ?? 0));
        $lockedUntil = trim((string) ($entry['locked_until'] ?? ''));

        if ($lockedUntil === '') {
            return [
                'failed_attempts' => $failedAttempts,
                'is_locked' => false,
                'locked_until' => null,
                'remaining_seconds' => 0,
            ];
        }

        $lockedUntilTimestamp = strtotime($lockedUntil);
        if ($lockedUntilTimestamp === false || $lockedUntilTimestamp <= time()) {
            $entry['failed_attempts'] = 0;
            $entry['locked_until'] = null;
            $entry['updated_at'] = date('Y-m-d H:i:s');
            $rows[$key] = $entry;
            $this->savePinAttemptRows($rows);

            return $defaultState;
        }

        return [
            'failed_attempts' => $failedAttempts,
            'is_locked' => true,
            'locked_until' => date('Y-m-d H:i:s', $lockedUntilTimestamp),
            'remaining_seconds' => max(0, $lockedUntilTimestamp - time()),
        ];
    }

    private function registerPinFailedAttempt(array $booking, string $email, int $userId = 0): array
    {
        $tenantId = trim((string) ($booking['id'] ?? ''));
        $key = $this->buildPinAttemptKey($tenantId, $email);
        if ($key === '') {
            return [
                'failed_attempts' => 0,
                'is_locked' => false,
                'locked_until' => null,
                'remaining_seconds' => 0,
            ];
        }

        $rows = $this->loadPinAttemptRows();
        $entry = is_array($rows[$key] ?? null) ? $rows[$key] : [];
        $failedAttempts = max(0, (int) ($entry['failed_attempts'] ?? 0));

        $lockedUntilRaw = trim((string) ($entry['locked_until'] ?? ''));
        if ($lockedUntilRaw !== '') {
            $lockedUntilTimestamp = strtotime($lockedUntilRaw);
            if ($lockedUntilTimestamp !== false && $lockedUntilTimestamp > time()) {
                return [
                    'failed_attempts' => $failedAttempts,
                    'is_locked' => true,
                    'locked_until' => date('Y-m-d H:i:s', $lockedUntilTimestamp),
                    'remaining_seconds' => max(0, $lockedUntilTimestamp - time()),
                ];
            }

            $failedAttempts = 0;
        }

        $failedAttempts++;
        $isLocked = false;
        $lockedUntil = null;
        $remainingSeconds = 0;

        if ($failedAttempts >= self::PIN_ACCESS_MAX_ATTEMPTS) {
            $isLocked = true;
            $failedAttempts = self::PIN_ACCESS_MAX_ATTEMPTS;
            $lockedUntilTimestamp = time() + (self::PIN_ACCESS_LOCK_MINUTES * 60);
            $lockedUntil = date('Y-m-d H:i:s', $lockedUntilTimestamp);
            $remainingSeconds = max(0, $lockedUntilTimestamp - time());

            $this->notifyTenantPinLockout($booking, $email, $userId, $lockedUntil);
        }

        $rows[$key] = [
            'tenant_id' => $tenantId,
            'email' => strtolower(trim((string) $email)),
            'failed_attempts' => $failedAttempts,
            'locked_until' => $lockedUntil,
            'updated_at' => date('Y-m-d H:i:s'),
        ];
        $this->savePinAttemptRows($rows);

        return [
            'failed_attempts' => $failedAttempts,
            'is_locked' => $isLocked,
            'locked_until' => $lockedUntil,
            'remaining_seconds' => $remainingSeconds,
        ];
    }

    private function clearPinFailedAttempts(string $tenantId, string $email): void
    {
        $key = $this->buildPinAttemptKey($tenantId, $email);
        if ($key === '') {
            return;
        }

        $rows = $this->loadPinAttemptRows();
        if (!array_key_exists($key, $rows)) {
            return;
        }

        unset($rows[$key]);
        $this->savePinAttemptRows($rows);
    }

    private function notifyTenantPinLockout(array $booking, string $email, int $userId, string $lockedUntil): void
    {
        $bookingId = (int) ($booking['id'] ?? 0);
        if ($bookingId <= 0) {
            return;
        }

        $tenantEmail = strtolower(trim((string) ($booking['tenant_email'] ?? $email)));
        $tenantUserId = (int) ($booking['user_id'] ?? $userId);
        $padId = trim((string) ($booking['pad_id'] ?? '-'));
        $lockedUntilText = date('M d, Y g:i A', strtotime($lockedUntil));

        $payload = [
            'title' => 'PIN Access Temporarily Restricted',
            'message' => 'For your security, PIN access was restricted for ' . self::PIN_ACCESS_LOCK_MINUTES . ' minutes after 3 failed attempts on Pad ' . ($padId !== '' ? $padId : '-') . '. You can try again at ' . $lockedUntilText . '.',
            'type' => 'warning',
            'recipient_role' => 'tenant',
            'booking_id' => $bookingId,
            'pad_id' => $padId !== '' ? $padId : null,
        ];

        if ($tenantEmail !== '') {
            $payload['recipient_email'] = $tenantEmail;
        }

        if ($tenantUserId > 0) {
            $payload['recipient_user_id'] = $tenantUserId;
        }

        $eventKey = 'pin-security-lock:' . $bookingId . ':' . date('YmdHis', strtotime($lockedUntil));
        $this->notificationModel->createUnique($eventKey, $payload);
    }

    private function formatRemainingLockoutTime(int $remainingSeconds): string
    {
        $seconds = max(0, (int) $remainingSeconds);
        $minutes = intdiv($seconds, 60);
        $remaining = $seconds % 60;

        if ($minutes > 0 && $remaining > 0) {
            return $minutes . ' minute(s) and ' . $remaining . ' second(s)';
        }

        if ($minutes > 0) {
            return $minutes . ' minute(s)';
        }

        return max(1, $remaining) . ' second(s)';
    }

    private function loadPinRows(): array
    {
        $pinsFile = WRITEPATH . 'data/pins.json';

        if (!is_file($pinsFile)) {
            return [];
        }

        $content = file_get_contents($pinsFile);
        $rows = json_decode((string) $content, true);

        return is_array($rows) ? $rows : [];
    }

    private function savePinRows(array $rows): bool
    {
        $pinsFile = WRITEPATH . 'data/pins.json';
        $pinsDir = dirname($pinsFile);

        if (!is_dir($pinsDir) && !mkdir($pinsDir, 0755, true) && !is_dir($pinsDir)) {
            return false;
        }

        return file_put_contents($pinsFile, json_encode($rows, JSON_PRETTY_PRINT)) !== false;
    }

    public function markAllNotificationsRead()
    {
        if (!$this->request->is('post')) {
            return redirect()->to('customer/notifications');
        }

        $session = session();
        $email = trim((string) ($session->get('user_email') ?? ''));
        $userId = (int) ($session->get('user_id') ?? 0);

        if ($email === '') {
            return redirect()->to('login')->with('error', 'Please login first.');
        }

        $this->notificationModel->markAllAsReadForTenant($email, $userId);

        return redirect()->back();
    }

    public function pads()
    {
        // Get all occupied pads (only approved bookings)
        $bookingModel = new \App\Models\BookingModel();
        $occupiedBookings = $bookingModel->where('status', 'approved')
                                         ->findAll();
        
        // Extract pad IDs that are occupied
        $occupiedPads = array_column($occupiedBookings, 'pad_id');
        
        // Show only pads that already have an assigned caretaker.
        $allPads = array_values(array_filter(
            $this->padModel->getPadsWithCaretaker(),
            static fn(array $pad): bool => !empty($pad['caretaker_id'])
        ));
        
        $data = [
            'occupiedPads' => $occupiedPads,
            'pads' => $allPads  // Pass pads data to view
        ];

        $data = array_merge($data, $this->getTenantNotificationSummary());
        
        return view('Customer/pads', $data);
    }

    public function rents()
    {
        $session = session();

        // Pads should be considered rented only after booking is approved.
        $rentedPadRows = $this->bookingModel
            ->select('pad_id')
            ->where('status', 'approved')
            ->findAll();
        $rentedPads = array_values(array_unique(array_filter(array_column($rentedPadRows, 'pad_id'))));

        // Occupied pads (approved only) should not be selectable for property visits.
        $occupiedPadRows = $this->bookingModel
            ->select('pad_id')
            ->where('status', 'approved')
            ->findAll();
        $occupiedPads = array_values(array_unique(array_filter(array_column($occupiedPadRows, 'pad_id'))));

        // Show only pads that already have an assigned caretaker and are available.
        $allPads = array_values(array_filter(
            $this->padModel->getPadsWithCaretaker(),
            static fn(array $pad): bool => !empty($pad['caretaker_id']) && (($pad['status'] ?? '') === 'available')
        ));
        
        // Get user data from session (already set during login)
        $data = [
            'user_first_name' => $session->get('user_first_name') ?? '',
            'user_last_name' => $session->get('user_last_name') ?? '',
            'user_email' => $session->get('user_email') ?? '',
            'user_contact' => $session->get('user_contact') ?? '',
            'user_full_name' => $session->get('user_full_name') ?? '',
            'rentedPads' => $rentedPads,
            'occupiedPads' => $occupiedPads,
            'pads' => $allPads,
        ];

        $data = array_merge($data, $this->getTenantNotificationSummary());
        
        return view('Customer/rents', $data);
    }

    // Display booking form
    public function booking()
    {
        $padId = $this->request->getGet('pad');
        
        $data = [
            'padId' => $padId
        ];
        
        return view('Customer/booking', $data);
    }

    // Submit booking
    public function submitBooking()
    {
        if (!$this->request->is('post')) {
            return redirect()->back();
        }

        $padId = $this->request->getPost('pad_id');
        
        // Check if pad is already occupied (has approved booking)
        $existingBooking = $this->bookingModel
            ->where('pad_id', $padId)
            ->where('status', 'approved')
            ->first();
        
        if ($existingBooking) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Sorry, this pad is already occupied. Please choose another pad.');
        }

        $data = [
            'pad_id' => $padId,
            'tenant_name' => $this->request->getPost('tenant_name'),
            'tenant_email' => $this->request->getPost('tenant_email'),
            'tenant_phone' => $this->request->getPost('tenant_phone'),
            'move_in_date' => $this->request->getPost('move_in_date'),
            'duration_months' => $this->request->getPost('duration_months'),
            'status' => 'pending'
        ];

        // Validate the data
        $errors = $this->bookingModel->validateBookingData($data);
        if (!empty($errors)) {
            return redirect()->back()->withInput()->with('errors', $errors);
        }

        if ($this->bookingModel->save($data)) {
            // Mark signup as completed for new customers
            $userId = session()->get('user_id');
            $isNewSignup = false;
            if ($userId && session()->get('signup_completed') == 0) {
                $this->userModel->updateSignupStatus($userId, true);
                session()->set('signup_completed', 1);
                $isNewSignup = true;
            }
            
            // Redirect to home with welcome message for new signups
            if ($isNewSignup) {
                return redirect()->to('customer/home')->with('show_welcome', true);
            }
            
            return redirect()->to('tenants/bookings')->with('success', 'Booking submitted successfully! Please wait for admin approval.');
        } else {
            return redirect()->back()->withInput()->with('error', 'Failed to submit booking. Please try again.');
        }
    }

    // View my bookings
    public function bookings()
    {
        // Rent and Fees are now unified in one page.
        return redirect()->to('customer/fees');
    }

    // View my visit requests
    public function visits()
    {
        $session = session();
        $email = $session->get('user_email');

        $data = [
            'user_first_name' => $session->get('user_first_name') ?? '',
            'user_last_name' => $session->get('user_last_name') ?? '',
            'user_email' => $email ?? '',
            'user_contact' => $session->get('user_contact') ?? '',
            'user_full_name' => $session->get('user_full_name') ?? '',
            'visits' => $email ? $this->visitModel->getByTenantEmail($email) : []
        ];

        $data = array_merge($data, $this->getTenantNotificationSummary());
        
        return view('Customer/schedule', $data);
    }

    // View all bookings (for demo - show all)
    public function allBookings()
    {
        $bookings = $this->bookingModel->findAll();
        
        // Sort by created_at DESC
        usort($bookings, function($a, $b) {
            return strtotime($b['created_at']) - strtotime($a['created_at']);
        });
        
        $data['bookings'] = $bookings;
        $data = array_merge($data, $this->getTenantNotificationSummary());
        return view('Customer/mybookings', $data);
    }

    // Submit booking with payment
    public function submitBookingWithPayment()
    {
        if (!$this->request->is('post')) {
            return redirect()->back()->with('error', 'Invalid request method');
        }

        // Combine first name and last name
        $firstName = $this->request->getPost('firstName');
        $lastName = $this->request->getPost('lastName');
        $fullName = trim($firstName . ' ' . $lastName);

        // Get apartment type
        $apartmentType = trim((string) $this->request->getPost('apartmentType'));

        // Always derive pricing from the latest pad monthly rent in DB.
        $padPrice = 0.0;
        if ($apartmentType !== '') {
            $padRow = $this->padModel->getByCode($apartmentType);
            if (!empty($padRow)) {
                $padPrice = (float) ($padRow['monthly_rent'] ?? 0);
            }
        }

        if ($padPrice <= 0) {
            return redirect()->back()->withInput()->with('error', 'Unable to load the latest monthly rent for the selected pad. Please reselect your pad and try again.');
        }
        
        // Get dates
        $startDate = $this->request->getPost('startDate');
        $endDate = $this->request->getPost('endDate');

        // Enforce rental duration limits (6 to 12 months)
        $startTs = strtotime((string)$startDate);
        $endTs = strtotime((string)$endDate);
        if (!$startTs || !$endTs || $endTs <= $startTs) {
            return redirect()->back()->withInput()->with('error', 'End date must be after start date.');
        }

        $minimumMoveInDate = date('Y-m-d', strtotime('+7 days'));
        $minimumMoveInTs = strtotime($minimumMoveInDate);
        if ($startTs < $minimumMoveInTs) {
            return redirect()->back()->withInput()->with('error', 'Move-in date must be at least 7 days from today.');
        }

        $durationDays = (int) ceil(($endTs - $startTs) / 86400);
        $durationMonths = (int) ceil($durationDays / 30);

        if ($durationMonths < 6) {
            return redirect()->back()->withInput()->with('error', 'Minimum rental period is 6 months.');
        }

        if ($durationMonths > 12) {
            return redirect()->back()->withInput()->with('error', 'Maximum rental period is 12 months.');
        }
        
        // Get email
        $email = $this->request->getPost('email');
        
        // Allow resubmission: reuse latest pending booking of this tenant instead of blocking.
        $existingPendingBooking = $this->bookingModel
            ->where('tenant_email', $email)
            ->where('status', 'pending')
            ->orderBy('created_at', 'DESC')
            ->first();

        // Prevent duplicate pad rentals only when the pad is already approved/occupied.
        $padBookingQuery = $this->bookingModel
            ->where('pad_id', $apartmentType)
            ->where('status', 'approved');

        if (!empty($existingPendingBooking)) {
            $padBookingQuery->where('id !=', $existingPendingBooking['id']);
        }

        $existingPadBooking = $padBookingQuery->first();

        if ($existingPadBooking) {
            return redirect()->back()->withInput()->with('error', 'This pad is already rented. Please select another pad.');
        }

        // Get and normalize payment method.
        $paymentMethodInput = strtolower(trim((string) $this->request->getPost('payment')));
        if (in_array($paymentMethodInput, ['pay-arrival', 'pay on arrival', 'cash'], true)) {
            $paymentMethod = 'pay-arrival';
        } elseif (in_array($paymentMethodInput, ['gcash', 'paymaya'], true)) {
            $paymentMethod = $paymentMethodInput;
        } else {
            return redirect()->back()->withInput()->with('error', 'Please select a valid payment method.');
        }

        $isPayOnArrival = $paymentMethod === 'pay-arrival';
        
        // All rentals require one-month security deposit, regardless of payment method.
        $amountPaid = 0;
        $depositAmount = (float) $padPrice;
        $bookingStatus = $isPayOnArrival ? 'approved' : 'pending';
        
        if (!$isPayOnArrival) {
            // Advance-payment-only mode: require full current month rent + 1 month deposit.
            $amountPaid = (float) $padPrice + $depositAmount;
        }

        $data = [
            'pad_id' => $apartmentType,
            'tenant_name' => $fullName,
            'tenant_email' => $email,
            'tenant_phone' => $this->request->getPost('contact'),
            'rent_start_date' => $startDate,
            'rent_end_date' => $endDate,
            'move_in_date' => $startDate,
            'duration_months' => $durationMonths,
            'payment_method' => $paymentMethod,
            'amount_paid' => $amountPaid,
            'deposit_amount' => $depositAmount,
            'monthly_rent' => $padPrice,
            'status' => $bookingStatus
        ];

        // If tenant already has a pending booking, update it in-place as a resubmission.
        if (!empty($existingPendingBooking)) {
            $data['id'] = $existingPendingBooking['id'];
        }
        
        // Require image proof for all online payments.
        if ($paymentMethod !== 'pay-arrival') {
            $receiptFile = $this->request->getFile('receipt');
            if (!$receiptFile || !$receiptFile->isValid() || $receiptFile->hasMoved()) {
                return redirect()->back()->withInput()->with('error', 'Please upload a valid payment receipt image.');
            }

            $allowedExt = ['png', 'jpg', 'jpeg', 'webp'];
            $receiptExt = strtolower((string) $receiptFile->getClientExtension());
            $allowedMime = ['image/png', 'image/jpeg', 'image/jpg', 'image/webp'];
            $receiptMime = strtolower((string) $receiptFile->getClientMimeType());
            if (!in_array($receiptExt, $allowedExt, true) || !in_array($receiptMime, $allowedMime, true)) {
                return redirect()->back()->withInput()->with('error', 'Receipt must be an image file (PNG, JPG, JPEG, or WEBP).');
            }

            if ($receiptFile->getSizeByUnit('mb') > 5) {
                return redirect()->back()->withInput()->with('error', 'Receipt image must be 5MB or smaller.');
            }

            $uploadPath = WRITEPATH . 'uploads/receipts';
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            $newName = $receiptFile->getRandomName();
            if ($receiptFile->move($uploadPath, $newName)) {
                // Store relative path for database.
                $data['payment_receipt'] = 'writable/uploads/receipts/' . $newName;
            } else {
                return redirect()->back()->withInput()->with('error', 'Failed to upload receipt image. Please try again.');
            }
        }
        
        // Pay on Arrival bookings should not keep online payment artifacts when a pending row is reused.
        if ($isPayOnArrival) {
            $data['payment_receipt'] = null;
            $data['payment_account_name'] = null;
            $data['payment_reference'] = null;
            $data['last_payment_date'] = null;
        } else {
            // Store payment details if provided.
            $data['payment_account_name'] = $this->request->getPost('accountName');
            $data['payment_reference'] = $this->request->getPost('referenceNumber');
        }

        // Save the booking
        $saved = $this->bookingModel->save($data);
        $bookingId = !empty($existingPendingBooking)
            ? (int) $existingPendingBooking['id']
            : (int) $this->bookingModel->getInsertID();
        
        if ($saved) {
            if ($bookingId > 0) {
                $this->createBookingNotifications($bookingId, $data);

                if ($isPayOnArrival) {
                    try {
                        $savedBooking = $this->bookingModel->find($bookingId);
                        if (!empty($savedBooking)) {
                            $this->rentalScheduleModel->generateSchedules($savedBooking);
                            $this->overdueAccessService->syncForTenantEmail((string) ($savedBooking['tenant_email'] ?? $email));
                        }
                    } catch (\Throwable $e) {
                        log_message('error', 'Failed to generate schedules for auto-approved Pay on Arrival booking #' . $bookingId . ': ' . $e->getMessage());
                    }
                }
            }

            // Store user email in session for My Bookings
            session()->set('user_email', $email);
            
            // Mark signup as completed for new customers
            $userId = session()->get('user_id');
            $isNewSignup = false;
            if ($userId && session()->get('signup_completed') == 0) {
                $this->userModel->updateSignupStatus($userId, true);
                session()->set('signup_completed', 1);
                $isNewSignup = true;
            }
            
            // Redirect to home with welcome message for new signups
            if ($isNewSignup) {
                return redirect()->to('customer/home')->with('show_welcome', true);
            }
            
            // Set success message based on payment method.
            if ($isPayOnArrival) {
                $paymentDeadlineLabel = date('M d, Y', strtotime((string) $startDate));
                $successMessage = 'Booking submitted and automatically approved! Please pay in cash on your move-in date (' . $paymentDeadlineLabel . '). If no payment is recorded by that date, your booking will be automatically rejected.';
            } else {
                $successMessage = 'Full payment received for current month + deposit. Please wait for admin approval after payment verification.';
            }
            
            return redirect()->to('customer/fees')->with('success', $successMessage);
        } else {
            $modelErrors = $this->bookingModel->errors();
            $dbError = \Config\Database::connect()->error();
            $dbErrorText = '';
            if (!empty($dbError) && !empty($dbError['message'])) {
                $dbErrorText = (string) $dbError['message'];
            }

            $errorText = !empty($modelErrors)
                ? implode(' | ', array_values($modelErrors))
                : (!empty($dbErrorText) ? $dbErrorText : 'Failed to submit booking. Please try again.');

            return redirect()->back()->withInput()->with('error', $errorText);
        }
    }
    
    // View booking pending status
    public function bookingStatus($id)
    {
        $booking = $this->bookingModel->find($id);
        
        if (!$booking) {
            return redirect()->to('tenants/rents')->with('error', 'Booking not found.');
        }
        
        $data['booking'] = $booking;
        return view('Customer/booking-pending', $data);
    }
    
    // View user's own bookings
    public function mybookings()
    {
        // Rent and Fees are now unified in one page.
        return redirect()->to('customer/fees');
    }

    private function getTenantBookingsByEmail(string $email, int $userId = 0): array
    {
        $normalizedEmail = strtolower(trim($email));
        if ($normalizedEmail === '' && $userId <= 0) {
            return [];
        }

        $allBookings = $this->bookingModel->findAll();
        $allUserBookings = array_values(array_filter($allBookings, function ($booking) use ($normalizedEmail, $userId) {
            $bookingUserId = (int) ($booking['user_id'] ?? 0);
            if ($userId > 0 && $bookingUserId === $userId) {
                return true;
            }

            $bookingEmail = strtolower(trim((string) ($booking['tenant_email'] ?? '')));
            return $bookingEmail !== '' && $bookingEmail === $normalizedEmail;
        }));

        usort($allUserBookings, function ($a, $b) {
            return strtotime($b['created_at'] ?? '') - strtotime($a['created_at'] ?? '');
        });

        return $allUserBookings;
    }

    private function getTenantActiveApprovedBookings(string $email, int $userId = 0): array
    {
        $allUserBookings = $this->getTenantBookingsByEmail($email, $userId);

        $nonRenewalActive = [];
        $fallbackActive = [];

        foreach ($allUserBookings as $booking) {
            $status = strtolower(trim((string) ($booking['status'] ?? '')));
            if ($status !== 'approved') {
                continue;
            }

            if ($this->isCompletedRentBookingForTenant($booking)) {
                continue;
            }

            $paymentMethod = strtolower(trim((string) ($booking['payment_method'] ?? '')));
            if ($paymentMethod !== 'renewal') {
                $nonRenewalActive[] = $booking;
            }

            $fallbackActive[] = $booking;
        }

        return !empty($nonRenewalActive) ? $nonRenewalActive : $fallbackActive;
    }

    private function isCompletedRentBookingForTenant(array $booking, ?array $schedules = null): bool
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

        $resolvedSchedules = $schedules;
        if ($resolvedSchedules === null) {
            $resolvedSchedules = $this->rentalScheduleModel->getSchedulesByBooking($bookingId);
        }

        if (empty($resolvedSchedules)) {
            return false;
        }

        foreach ($resolvedSchedules as $schedule) {
            $scheduleStatus = strtolower(trim((string) ($schedule['status'] ?? 'pending')));
            if ($scheduleStatus !== 'paid') {
                return false;
            }
        }

        return true;
    }

    private function buildTenantCompletedRentalRecords(array $bookings): array
    {
        $completedRecords = [];

        foreach ($bookings as $booking) {
            $bookingId = (int) ($booking['id'] ?? 0);
            if ($bookingId <= 0) {
                continue;
            }

            $schedules = $this->rentalScheduleModel->getSchedulesByBooking($bookingId);
            if (!$this->isCompletedRentBookingForTenant($booking, $schedules)) {
                continue;
            }

            $totalPaid = 0.0;
            $paidCount = 0;
            foreach ($schedules as $schedule) {
                $totalPaid += (float) ($schedule['amount'] ?? 0);
                if (strtolower(trim((string) ($schedule['status'] ?? ''))) === 'paid') {
                    $paidCount++;
                }
            }

            $completedRecords[] = [
                'booking' => $booking,
                'schedules' => $schedules,
                'schedule_count' => count($schedules),
                'paid_count' => $paidCount,
                'total_paid' => $totalPaid,
            ];
        }

        usort($completedRecords, static function (array $a, array $b): int {
            $aEnd = strtotime((string) (($a['booking']['rent_end_date'] ?? '') ?: '1970-01-01'));
            $bEnd = strtotime((string) (($b['booking']['rent_end_date'] ?? '') ?: '1970-01-01'));
            return $bEnd <=> $aEnd;
        });

        return $completedRecords;
    }

    private function getTenantActiveApprovedBooking(string $email, int $userId = 0): ?array
    {
        $activeBookings = $this->getTenantActiveApprovedBookings($email, $userId);
        return !empty($activeBookings) ? $activeBookings[0] : null;
    }
    
    // Display rental fees and payment schedule
    public function fees()
    {
        $session = session();
        $email = $session->get('user_email');
        $userId = (int) ($session->get('user_id') ?? 0);
        
        if (!$email) {
            $data['schedules'] = [];
            $data['booking'] = null;
            $data['bookings'] = [];
            $data['activeBookings'] = [];
            $data['selectedActiveBookingId'] = 0;
            $data['completedRentals'] = [];
            $data['assignedCaretaker'] = null;
            $data['pendingRenewal'] = null;
            $data['isRenewalSchedule'] = false;
            $data['canRequestRenewal'] = false;
            $data['renewalWarningMessage'] = '';
            $data['isInRenewalWindow'] = false;
            $data['daysToExpiry'] = null;
            $data['notifications'] = [];
            $data['notificationCount'] = 0;
            return view('Customer/fees', $data);
        }

        $notificationData = $this->getTenantNotificationSummary(100);
        $notificationItems = $notificationData['notifications'];
        
        // Get all bookings for this tenant (for merged Rent + Fees section)
        $allUserBookings = $this->getTenantBookingsByEmail((string) $email, $userId);
        $completedRentalRecords = $this->buildTenantCompletedRentalRecords($allUserBookings);

        $activeBookings = $this->getTenantActiveApprovedBookings((string) $email, $userId);
        $selectedActiveBookingId = (int) ($this->request->getGet('booking_id') ?? 0);
        $activeBooking = null;

        if ($selectedActiveBookingId > 0) {
            foreach ($activeBookings as $candidateBooking) {
                if ((int) ($candidateBooking['id'] ?? 0) === $selectedActiveBookingId) {
                    $activeBooking = $candidateBooking;
                    break;
                }
            }
        }

        if ($activeBooking === null && !empty($activeBookings)) {
            $activeBooking = $activeBookings[0];
            $selectedActiveBookingId = (int) ($activeBooking['id'] ?? 0);
        }

        // Keep fees/schedules tied to the selected active contract booking.
        
        if ($activeBooking) {
            $activeDepositAmount = (float)($activeBooking['deposit_amount'] ?? 0);
            $activeMonthlyRent = (float)($activeBooking['monthly_rent'] ?? 0);
            $activePaymentMethod = strtolower(trim((string) ($activeBooking['payment_method'] ?? '')));

            // Keep active booking rent aligned with the latest pad monthly rate.
            $activePadReference = trim((string) ($activeBooking['pad_id'] ?? ''));
            if ($activePadReference !== '') {
                $activePad = $this->findPadRecordByReference($activePadReference);
                $padMonthlyRent = (float) ($activePad['monthly_rent'] ?? 0);

                if ($padMonthlyRent > 0 && abs($activeMonthlyRent - $padMonthlyRent) >= 0.01) {
                    $activeBooking['monthly_rent'] = $padMonthlyRent;
                    $activeMonthlyRent = $padMonthlyRent;

                    try {
                        $this->bookingModel->update((int) ($activeBooking['id'] ?? 0), [
                            'monthly_rent' => $padMonthlyRent,
                        ]);
                    } catch (\Throwable $e) {
                        log_message('error', 'Failed to sync active booking monthly rent from pad for booking #' . (int) ($activeBooking['id'] ?? 0) . ': ' . $e->getMessage());
                    }
                }
            }

            if ($activePaymentMethod === 'renewal') {
                $sourceBooking = $this->findRenewalSourceBooking($activeBooking);
                $expectedRenewalDeposit = $sourceBooking
                    ? $this->computeRenewalDepositFromSourceBooking($sourceBooking)
                    : 0.0;

                if (abs($activeDepositAmount - $expectedRenewalDeposit) >= 0.01) {
                    $activeBooking['deposit_amount'] = $expectedRenewalDeposit;
                    $activeDepositAmount = $expectedRenewalDeposit;

                    try {
                        $this->bookingModel->update((int) ($activeBooking['id'] ?? 0), [
                            'deposit_amount' => $expectedRenewalDeposit,
                        ]);
                    } catch (\Throwable $e) {
                        log_message('error', 'Failed to normalize renewal deposit amount for booking #' . (int) ($activeBooking['id'] ?? 0) . ': ' . $e->getMessage());
                    }
                }
            } else {
                // Legacy safety: ensure active non-renewal rentals always have a deposit value.
                if ($activeDepositAmount <= 0 && $activeMonthlyRent > 0) {
                    $activeBooking['deposit_amount'] = $activeMonthlyRent;
                    $activeDepositAmount = $activeMonthlyRent;

                    $this->bookingModel->update((int)$activeBooking['id'], [
                        'deposit_amount' => $activeMonthlyRent,
                    ]);
                }
            }

            // Get rental schedules for this booking
            $schedules = $this->rentalScheduleModel->getSchedulesByBooking($activeBooking['id']);

            // Always run generateSchedules to ensure upfront move-in payment (month 0)
            // and regular monthly schedules are present and aligned.
            try {
                $this->rentalScheduleModel->generateSchedules($activeBooking);
            } catch (\Exception $e) {
                log_message('error', 'Failed to generate/fix rental schedules: ' . $e->getMessage());
            }

            // Ensure upcoming unpaid schedules follow the latest monthly rate starting next month.
            try {
                $this->syncUpcomingScheduleAmountsForBooking(
                    (int) ($activeBooking['id'] ?? 0),
                    (float) ($activeBooking['monthly_rent'] ?? 0)
                );
            } catch (\Throwable $e) {
                log_message('error', 'Failed to sync upcoming schedule amounts for booking #' . (int) ($activeBooking['id'] ?? 0) . ': ' . $e->getMessage());
            }

            // Fetch the final schedules
            $schedules = $this->rentalScheduleModel->getSchedulesByBooking($activeBooking['id']);
            
            $data['schedules'] = $schedules;
            $data['booking'] = $activeBooking;

            $renewalPolicy = $this->calculateRenewalPolicy($activeBooking, $schedules);
            $data['canRequestRenewal'] = $renewalPolicy['can_request_renewal'];
            $data['renewalWarningMessage'] = $renewalPolicy['warning_message'];
            $data['isInRenewalWindow'] = $renewalPolicy['is_in_window'];
            $data['daysToExpiry'] = $renewalPolicy['days_to_expiry'];

            // Fetch assigned caretaker for the active booking's pad.
            $assignedCaretaker = [
                'name' => 'Not assigned yet',
                'email' => '',
                'contact' => '',
                'isAssigned' => false,
            ];

            $padCode = trim((string) ($activeBooking['pad_id'] ?? ''));
            if ($padCode !== '') {
                try {
                    $padsWithCaretaker = $this->padModel->getPadsWithCaretaker();
                    foreach ($padsWithCaretaker as $pad) {
                        $candidatePadCode = trim((string) ($pad['pad_code'] ?? ''));
                        if ($candidatePadCode === '' || strcasecmp($candidatePadCode, $padCode) !== 0) {
                            continue;
                        }

                        $caretakerName = trim((string) ($pad['first_name'] ?? '') . ' ' . (string) ($pad['last_name'] ?? ''));
                        $caretakerEmail = trim((string) ($pad['email'] ?? ''));
                        $caretakerContact = trim((string) ($pad['contact_number'] ?? ''));

                        $assignedCaretaker = [
                            'name' => $caretakerName !== '' ? $caretakerName : 'Not assigned yet',
                            'email' => $caretakerEmail,
                            'contact' => $caretakerContact,
                            'isAssigned' => !empty($pad['caretaker_id']) && $caretakerName !== '',
                        ];
                        break;
                    }
                } catch (\Throwable $e) {
                    log_message('error', 'Failed to resolve assigned caretaker for pad ' . $padCode . ': ' . $e->getMessage());
                }
            }

            $data['assignedCaretaker'] = $assignedCaretaker;

            // Check if a renewal request is currently pending for this tenant.
            // Use the normalized tenant booking list to avoid strict email mismatches.
            $pendingRenewal = null;
            foreach ($allUserBookings as $bookingItem) {
                $itemStatus = strtolower(trim((string) ($bookingItem['status'] ?? '')));
                $itemPaymentMethod = strtolower(trim((string) ($bookingItem['payment_method'] ?? '')));
                $itemPadId = trim((string) ($bookingItem['pad_id'] ?? ''));
                $activePadIdForPending = trim((string) ($activeBooking['pad_id'] ?? ''));

                if ($itemStatus !== 'pending' || $itemPaymentMethod !== 'renewal') {
                    continue;
                }

                if ($activePadIdForPending !== '' && $itemPadId !== '' && strcasecmp($itemPadId, $activePadIdForPending) !== 0) {
                    continue;
                }

                $pendingRenewal = $bookingItem;
                break;
            }
            $data['pendingRenewal'] = $pendingRenewal;

            $activePaymentMethod = strtolower(trim((string) ($activeBooking['payment_method'] ?? '')));
            $activePadId = trim((string) ($activeBooking['pad_id'] ?? ''));
            $activeBookingId = (int) ($activeBooking['id'] ?? 0);
            $isRenewalSchedule = $activePaymentMethod === 'renewal';

            if (!$isRenewalSchedule) {
                foreach ($allUserBookings as $bookingItem) {
                    $itemId = (int) ($bookingItem['id'] ?? 0);
                    $itemStatus = strtolower(trim((string) ($bookingItem['status'] ?? '')));
                    $itemPaymentMethod = strtolower(trim((string) ($bookingItem['payment_method'] ?? '')));
                    $itemPadId = trim((string) ($bookingItem['pad_id'] ?? ''));

                    if ($itemId <= 0 || $itemId === $activeBookingId) {
                        continue;
                    }

                    if ($itemStatus !== 'approved' || $itemPaymentMethod !== 'renewal') {
                        continue;
                    }

                    if ($activePadId !== '' && $itemPadId !== '' && strcasecmp($itemPadId, $activePadId) !== 0) {
                        continue;
                    }

                    $isRenewalSchedule = true;
                    break;
                }
            }

            $data['isRenewalSchedule'] = $isRenewalSchedule;
        } else {
            $data['schedules'] = [];
            $data['booking'] = null;
            $data['assignedCaretaker'] = null;
            $data['pendingRenewal'] = null;
            $data['isRenewalSchedule'] = false;
            $data['canRequestRenewal'] = false;
            $data['renewalWarningMessage'] = '';
            $data['isInRenewalWindow'] = false;
            $data['daysToExpiry'] = null;
        }

        $data['bookings'] = $allUserBookings;
        $data['activeBookings'] = $activeBookings;
        $data['selectedActiveBookingId'] = $selectedActiveBookingId;
        $data['completedRentals'] = $completedRentalRecords;
        $data['notifications'] = $notificationItems;
        $data['notificationCount'] = $notificationData['notificationCount'];
        
        return view('Customer/fees', $data);
    }
    
    // Handle payment submission for rental schedule
    public function submitSchedulePayment()
    {
        $email = session()->get('user_email');
        $isAjaxRequest = $this->request->isAJAX() || strtolower($this->request->getHeaderLine('X-Requested-With')) === 'xmlhttprequest';

        $respondError = function (string $message, int $statusCode = 422, bool $withInput = false) use ($isAjaxRequest) {
            if ($isAjaxRequest) {
                return $this->response->setStatusCode($statusCode)->setJSON([
                    'success' => false,
                    'message' => $message,
                ]);
            }

            session()->setFlashdata('error', $message);
            return $withInput ? redirect()->back()->withInput() : redirect()->back();
        };
        
        if (!$email) {
            if ($isAjaxRequest) {
                return $this->response->setStatusCode(401)->setJSON([
                    'success' => false,
                    'message' => 'Please login to submit payment',
                    'redirect_url' => base_url('tenant'),
                ]);
            }

            session()->setFlashdata('error', 'Please login to submit payment');
            return redirect()->to('/tenant');
        }
        
        // Validate input
        $validation = \Config\Services::validation();
        $validation->setRules([
            'schedule_id' => 'required|numeric',
            'advance_months' => 'permit_empty|numeric|greater_than_equal_to[1]',
            'payment_method' => 'required|in_list[gcash,paymaya]',
            'payment_reference' => 'required|min_length[5]',
            'payment_receipt' => [
                'uploaded[payment_receipt]',
                'max_size[payment_receipt,5120]',
                'is_image[payment_receipt]',
                'ext_in[payment_receipt,png,jpg,jpeg,webp]'
            ]
        ]);
        
        if (!$validation->withRequest($this->request)->run()) {
            return $respondError('Please fill all required fields correctly', 422, true);
        }
        
        $scheduleId = $this->request->getPost('schedule_id');
        $requestedAdvanceMonths = (int)($this->request->getPost('advance_months') ?? 1);
        if ($requestedAdvanceMonths < 1) {
            $requestedAdvanceMonths = 1;
        }
        $paymentMethod = $this->request->getPost('payment_method');
        $paymentReference = $this->request->getPost('payment_reference');
        $paymentNotes = $this->request->getPost('payment_notes') ?? '';
        
        // Get schedule details
        $schedule = $this->rentalScheduleModel->find($scheduleId);
        
        if (!$schedule) {
            return $respondError('Payment schedule not found', 404);
        }

        $this->rentalScheduleModel->normalizeAutoPostedRemittedCashSchedules((int) ($schedule['booking_id'] ?? 0));
        $schedule = $this->rentalScheduleModel->find($scheduleId);
        if (!$schedule) {
            return $respondError('Payment schedule not found', 404);
        }
        
        // Verify the schedule belongs to this tenant
        if ($schedule['tenant_email'] !== $email) {
            return $respondError('Unauthorized access', 403);
        }
        
        // Check if already paid
        if ($schedule['status'] === 'paid') {
            return $respondError('This payment has already been made', 409);
        }

        if ($schedule['status'] === 'pending_verification') {
            return $respondError('This payment is already pending verification', 409);
        }

        $booking = $this->bookingModel->find($schedule['booking_id']);
        if (!$booking) {
            return $respondError('Booking not found for this payment schedule', 404);
        }

        $allBookingSchedules = $this->rentalScheduleModel
            ->where('booking_id', $schedule['booking_id'])
            ->orderBy('month_number', 'ASC')
            ->findAll();

        if (empty($allBookingSchedules)) {
            return $respondError('No payment schedules found for this booking', 404);
        }

        $moveInEquivalentMonthNumber = (int) ($allBookingSchedules[0]['month_number'] ?? 0);
        $isMoveInEquivalentSchedule = (int) ($schedule['month_number'] ?? -1) === $moveInEquivalentMonthNumber;

        $scheduleDueMonth = date('Y-m', strtotime($schedule['due_date']));
        $bookingAmountPaid = (float)($booking['amount_paid'] ?? 0);
        $bookingLastPaidMonth = !empty($booking['last_payment_date'])
            ? date('Y-m', strtotime($booking['last_payment_date']))
            : null;
        $isPartialCurrentMonth = $isMoveInEquivalentSchedule
            && $bookingAmountPaid > 0
            && $bookingAmountPaid < (float)$schedule['amount']
            && $bookingLastPaidMonth === $scheduleDueMonth;

        $eligibleSchedules = array_values(array_filter(
            $allBookingSchedules,
            static fn(array $candidate): bool => (int) ($candidate['month_number'] ?? 0) >= (int) ($schedule['month_number'] ?? 0)
        ));

        $targetSchedules = [];
        foreach ($eligibleSchedules as $candidate) {
            if (in_array($candidate['status'], ['paid', 'pending_verification'], true)) {
                break;
            }
            $targetSchedules[] = $candidate;
        }

        if (empty($targetSchedules)) {
            return $respondError('No eligible schedules found for payment submission', 409);
        }

        $monthsToSubmit = $isPartialCurrentMonth ? 1 : min($requestedAdvanceMonths, count($targetSchedules));
        $targetSchedules = array_slice($targetSchedules, 0, $monthsToSubmit);

        $submissionTotal = 0.0;
        foreach ($targetSchedules as $index => $targetSchedule) {
            if ($index === 0 && $isPartialCurrentMonth) {
                $submissionTotal += max(0, (float)$targetSchedule['amount'] - $bookingAmountPaid);
            } else {
                $submissionTotal += (float)$targetSchedule['amount'];
            }
        }

        $batchToken = 'ADV-' . date('YmdHis') . '-' . random_int(1000, 9999);
        $submittedAt = date('Y-m-d H:i:s');
        
        // Handle file upload
        $receiptFile = $this->request->getFile('payment_receipt');
        $receiptFileName = null;
        
        if ($receiptFile && $receiptFile->isValid() && !$receiptFile->hasMoved()) {
            $receiptFileName = time() . '_' . $scheduleId . '_' . $receiptFile->getRandomName();
            $uploadPath = WRITEPATH . 'uploads/receipts/';
            
            // Create directory if it doesn't exist
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }
            
            $receiptFile->move($uploadPath, $receiptFileName);
        } else {
            return $respondError('Failed to upload receipt file', 422);
        }
        
        $baseNote = trim('Customer submitted payment for verification. Batch: ' . $batchToken . '. Covers ' . count($targetSchedules) . ' month(s), total ₱' . number_format($submissionTotal, 2) . '. ' . $paymentNotes);

        $allUpdated = true;
        foreach ($targetSchedules as $index => $targetSchedule) {
            $targetAmount = ($index === 0 && $isPartialCurrentMonth)
                ? max(0, (float)$targetSchedule['amount'] - $bookingAmountPaid)
                : (float)$targetSchedule['amount'];

            $updateData = [
                'payment_method' => $paymentMethod,
                'payment_reference' => $paymentReference,
                'payment_receipt' => $receiptFileName,
                'payment_date' => $submittedAt,
                'notes' => $baseNote . ' Applied amount for month ' . ((int)$targetSchedule['month_number']) . ': ₱' . number_format($targetAmount, 2) . '.',
                'status' => 'pending_verification'
            ];

            if (!$this->rentalScheduleModel->update($targetSchedule['id'], $updateData)) {
                $allUpdated = false;
                break;
            }
        }

        if ($allUpdated) {
            $monthsLabel = count($targetSchedules) === 1 ? '1 month' : count($targetSchedules) . ' months';
            $successMessage = 'Payment submitted successfully for ' . $monthsLabel . ' (total ₱' . number_format($submissionTotal, 2) . '). Waiting for admin/staff verification.';

            $this->createSchedulePaymentNotifications(
                $booking,
                $targetSchedules,
                $batchToken,
                $submissionTotal,
                (string) $paymentMethod,
                (string) $paymentReference
            );

            if ($isAjaxRequest) {
                $paymentMethodLabel = match (strtolower((string) $paymentMethod)) {
                    'gcash' => 'GCash',
                    'paymaya' => 'PayMaya',
                    default => ucfirst((string) $paymentMethod),
                };

                $receiptUrl = $receiptFileName !== null
                    ? base_url('customer/receipts/' . basename($receiptFileName))
                    : '';

                $paymentDetails = [];
                foreach ($targetSchedules as $targetSchedule) {
                    $targetScheduleId = (int) ($targetSchedule['id'] ?? 0);
                    $targetMonthNumber = (int) ($targetSchedule['month_number'] ?? 0);
                    $isMoveInEquivalent = $targetMonthNumber === $moveInEquivalentMonthNumber;

                    $paymentDetails[$targetScheduleId] = [
                        'month_label' => $isMoveInEquivalent
                            ? 'Move-in Payment'
                            : date('F Y', strtotime((string) ($targetSchedule['due_date'] ?? 'now'))),
                        'method' => $paymentMethodLabel,
                        'reference' => (string) $paymentReference,
                        'submitted_at' => date('M d, Y g:i A', strtotime($submittedAt)),
                        'receipt_url' => $receiptUrl,
                    ];
                }

                return $this->response->setJSON([
                    'success' => true,
                    'message' => $successMessage,
                    'updated_schedule_ids' => array_map(static fn(array $row): int => (int) ($row['id'] ?? 0), $targetSchedules),
                    'payment_method_label' => $paymentMethodLabel,
                    'payment_reference' => (string) $paymentReference,
                    'submitted_at' => date('M d, Y g:i A', strtotime($submittedAt)),
                    'receipt_url' => $receiptUrl,
                    'payment_details' => $paymentDetails,
                    'months_submitted' => count($targetSchedules),
                    'submission_total' => round($submissionTotal, 2),
                ]);
            }

            session()->setFlashdata('success', $successMessage);
        } else {
            if ($isAjaxRequest) {
                return $this->response->setStatusCode(500)->setJSON([
                    'success' => false,
                    'message' => 'Failed to submit payment. Please try again.',
                ]);
            }

            session()->setFlashdata('error', 'Failed to submit payment. Please try again.');
        }
        
        return redirect()->to('/customer/fees');
    }

    private function createSchedulePaymentNotifications(
        array $booking,
        array $targetSchedules,
        string $batchToken,
        float $submissionTotal,
        string $paymentMethod,
        string $paymentReference
    ): void {
        if (empty($targetSchedules)) {
            return;
        }

        $tenantName = trim((string) ($booking['tenant_name'] ?? 'Tenant'));
        if ($tenantName === '') {
            $tenantName = 'Tenant';
        }

        $tenantEmail = strtolower(trim((string) ($booking['tenant_email'] ?? '')));
        $padId = trim((string) ($booking['pad_id'] ?? '-'));
        $bookingId = (int) ($booking['id'] ?? 0);
        $firstScheduleId = (int) ($targetSchedules[0]['id'] ?? 0);

        $monthNumbers = array_map(static fn(array $row): int => (int) ($row['month_number'] ?? 0), $targetSchedules);
        sort($monthNumbers);
        $monthRangeText = count($monthNumbers) > 1
            ? ('months ' . $monthNumbers[0] . '-' . $monthNumbers[count($monthNumbers) - 1])
            : ('month ' . ($monthNumbers[0] ?? 0));

        $paymentMethodLabel = match (strtolower($paymentMethod)) {
            'gcash' => 'GCash',
            'paymaya' => 'PayMaya',
            default => ucfirst($paymentMethod),
        };

        $referenceText = trim($paymentReference) !== '' ? (' Ref#: ' . trim($paymentReference) . '.') : '';
        $baseMessage = $tenantName
            . ' submitted a ' . $paymentMethodLabel
            . ' payment request for Pad ' . $padId
            . ' covering ' . $monthRangeText
            . ' (total ₱' . number_format($submissionTotal, 2) . ').'
            . $referenceText;

        $this->notificationModel->createUnique('schedule-payment:' . $batchToken . ':admin', [
            'title' => 'New payment request',
            'message' => $baseMessage . ' Please verify the receipt.',
            'type' => 'warning',
            'recipient_role' => 'admin',
            'booking_id' => $bookingId,
            'schedule_id' => $firstScheduleId,
            'pad_id' => $padId,
        ]);

        $caretakerNotification = [
            'title' => 'Payment request submitted',
            'message' => $baseMessage . ' Awaiting verification.',
            'type' => 'warning',
            'recipient_role' => 'caretaker',
            'booking_id' => $bookingId,
            'schedule_id' => $firstScheduleId,
            'pad_id' => $padId,
        ];

        $caretakerEventKey = 'schedule-payment:' . $batchToken . ':caretaker';
        $caretakerId = $this->resolveCaretakerIdByPadReference($padId);
        if ($caretakerId > 0) {
            $caretakerNotification['recipient_user_id'] = $caretakerId;
            $caretakerEventKey .= ':' . $caretakerId;
        }

        $this->notificationModel->createUnique($caretakerEventKey, $caretakerNotification);

        if ($tenantEmail !== '') {
            $this->notificationModel->createUnique('schedule-payment:' . $batchToken . ':tenant:' . md5($tenantEmail), [
                'title' => 'Payment submitted',
                'message' => 'Your payment request for ' . $monthRangeText . ' was submitted successfully and is now pending verification.',
                'type' => 'info',
                'recipient_role' => 'tenant',
                'recipient_email' => $tenantEmail,
                'booking_id' => $bookingId,
                'schedule_id' => $firstScheduleId,
                'pad_id' => $padId,
            ]);
        }
    }

    private function autoRejectNoShowPayOnArrivalBookings(): void
    {
        if ($this->hasProcessedPayOnArrivalNoShows) {
            return;
        }

        $this->hasProcessedPayOnArrivalNoShows = true;

        $today = date('Y-m-d');
        $db = \Config\Database::connect();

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

            $updated = $this->bookingModel->save([
                'id' => $bookingId,
                'status' => 'rejected',
                'rejection_reason' => $autoReason,
            ]);

            if ($updated === false) {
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

            $tenantEmail = strtolower(trim((string) ($booking['tenant_email'] ?? '')));
            $tenantUserId = (int) ($booking['user_id'] ?? 0);
            if ($tenantEmail !== '' || $tenantUserId > 0) {
                $notificationPayload = [
                    'title' => 'Booking Automatically Rejected',
                    'message' => 'Your Pay on Arrival booking for Pad ' . ($padId !== '' ? $padId : '-') . ' was automatically rejected because no payment was recorded on your move-in date (' . date('M d, Y', strtotime($moveInDate)) . ').',
                    'type' => 'warning',
                    'recipient_role' => 'tenant',
                    'booking_id' => $bookingId,
                    'pad_id' => $padId,
                ];

                if ($tenantEmail !== '') {
                    $notificationPayload['recipient_email'] = $tenantEmail;
                }

                if ($tenantUserId > 0) {
                    $notificationPayload['recipient_user_id'] = $tenantUserId;
                }

                $this->notificationModel->createUnique(
                    'booking:' . $bookingId . ':auto-no-show-rejected:tenant:' . str_replace('-', '', $moveInDate),
                    $notificationPayload
                );
            }

            if ($tenantEmail !== '') {
                $this->overdueAccessService->syncForTenantEmail($tenantEmail);
            }
        }
    }

    private function createBookingNotifications(int $bookingId, array $bookingData): void
    {
        $padId = (string) ($bookingData['pad_id'] ?? '-');
        $tenantName = (string) ($bookingData['tenant_name'] ?? 'Tenant');
        $tenantEmail = (string) ($bookingData['tenant_email'] ?? '');
        $bookingStatus = strtolower(trim((string) ($bookingData['status'] ?? 'pending')));
        $paymentMethod = strtolower(trim((string) ($bookingData['payment_method'] ?? '')));
        $isCashBooking = in_array($paymentMethod, ['pay-arrival', 'pay on arrival', 'cash'], true);
        $isAutoApprovedCashBooking = $isCashBooking && $bookingStatus === 'approved';
        $caretakerId = $this->resolveCaretakerIdByPadReference($padId);

        $moveInDateRaw = trim((string) ($bookingData['move_in_date'] ?? ($bookingData['rent_start_date'] ?? '')));
        $moveInDateLabel = '';
        if ($moveInDateRaw !== '') {
            $moveInTs = strtotime($moveInDateRaw);
            if ($moveInTs !== false) {
                $moveInDateLabel = date('M d, Y', $moveInTs);
            }
        }

        $waitingApprover = ($isCashBooking && $caretakerId > 0) ? 'assigned caretaker' : 'admin';

        if ($tenantEmail !== '') {
            if ($isAutoApprovedCashBooking) {
                $message = 'Your booking for Pad ' . $padId . ' was automatically approved under Pay on Arrival.';

                if ($moveInDateLabel !== '') {
                    $message .= ' Please pay in cash on your move-in date (' . $moveInDateLabel . ').';
                } else {
                    $message .= ' Please pay in cash on your move-in date.';
                }

                $message .= ' If no payment is recorded by that date, your booking will be automatically rejected.';

                $this->notificationModel->createUnique('booking:' . $bookingId . ':auto-approved:tenant:cash', [
                    'title' => 'Booking approved',
                    'message' => $message,
                    'type' => 'success',
                    'recipient_role' => 'tenant',
                    'recipient_email' => $tenantEmail,
                    'booking_id' => $bookingId,
                    'pad_id' => $padId,
                ]);
            } else {
                $this->notificationModel->createUnique('booking:' . $bookingId . ':submitted:tenant', [
                    'title' => 'Booking submitted',
                    'message' => 'Your booking for Pad ' . $padId . ' was submitted and is waiting for ' . $waitingApprover . ' approval.',
                    'type' => 'warning',
                    'recipient_role' => 'tenant',
                    'recipient_email' => $tenantEmail,
                    'booking_id' => $bookingId,
                    'pad_id' => $padId,
                ]);
            }
        }

        $adminTitle = 'New booking request';
        $adminMessage = $tenantName . ' submitted a booking for Pad ' . $padId . '. Waiting for approval.';
        $adminEventKey = 'booking:' . $bookingId . ':submitted:admin';

        if ($isAutoApprovedCashBooking) {
            $adminTitle = 'Pay on Arrival booking auto-approved';
            $adminEventKey = 'booking:' . $bookingId . ':auto-approved:admin:cash';
            $adminMessage = $tenantName . ' submitted a Pay on Arrival booking for Pad ' . $padId . ' and it was automatically approved.';

            if ($caretakerId > 0) {
                $adminMessage .= ' Assigned staff will collect and record payment on move-in date.';
            } else {
                $adminMessage .= ' No caretaker is assigned, so admin should monitor move-in cash collection.';
            }
        } elseif ($isCashBooking) {
            $adminEventKey = 'booking:' . $bookingId . ':submitted:admin:cash';

            if ($caretakerId > 0) {
                $adminMessage = $tenantName . ' submitted a cash booking for Pad ' . $padId . '. Assigned staff is notified and will approve or reject this request.';
            } else {
                $adminMessage = $tenantName . ' submitted a cash booking for Pad ' . $padId . '. No caretaker is assigned, so admin review is required.';
            }
        }

        $this->notificationModel->createUnique($adminEventKey, [
            'title' => $adminTitle,
            'message' => $adminMessage,
            'type' => 'warning',
            'recipient_role' => 'admin',
            'booking_id' => $bookingId,
            'pad_id' => $padId,
        ]);

        if ($caretakerId > 0) {
            $caretakerTitle = $isCashBooking ? 'Cash booking pending your decision' : 'Pending booking in your pad';
            $caretakerEventScope = $isCashBooking ? 'cash' : 'online';
            $caretakerMessage = $isCashBooking
                ? $tenantName . ' selected Pay on Arrival (Cash) for Pad ' . $padId . '. Please approve or reject this booking.'
                : $tenantName . ' submitted a booking for Pad ' . $padId . '. Waiting for admin approval.';
            $caretakerEventType = 'submitted';
            $caretakerType = 'warning';

            if ($isAutoApprovedCashBooking) {
                $caretakerTitle = 'Pay on Arrival booking approved';
                $caretakerEventScope = 'auto-approved-cash';
                $caretakerEventType = 'auto-approved';
                $caretakerType = 'info';
                $caretakerMessage = $tenantName . ' selected Pay on Arrival for Pad ' . $padId . '. The booking was automatically approved.';

                if ($moveInDateLabel !== '') {
                    $caretakerMessage .= ' Collect cash payment on move-in date (' . $moveInDateLabel . ')';
                } else {
                    $caretakerMessage .= ' Collect cash payment on move-in date';
                }

                $caretakerMessage .= ' and record it in Rentals.';
            }

            $this->notificationModel->createUnique('booking:' . $bookingId . ':' . $caretakerEventType . ':caretaker:' . $caretakerId . ':' . $caretakerEventScope, [
                'title' => $caretakerTitle,
                'message' => $caretakerMessage,
                'type' => $caretakerType,
                'recipient_role' => 'caretaker',
                'recipient_user_id' => $caretakerId,
                'booking_id' => $bookingId,
                'pad_id' => $padId,
            ]);
        }
    }

    private function resolveCaretakerIdByPadReference(string $padReference): int
    {
        $padReference = trim($padReference);
        if ($padReference === '') {
            return 0;
        }

        $db = \Config\Database::connect();

        // 1) Prefer exact pad_code matches.
        $pad = $db->table('pads')
            ->select('caretaker_id')
            ->where('pad_code', $padReference)
            ->get(1)
            ->getRowArray();

        if (!empty($pad)) {
            return (int) ($pad['caretaker_id'] ?? 0);
        }

        // 2) Fallback for values like "Pad 4".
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

        // 3) Last fallback: numeric reference treated as pads.id.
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

    private function createDueDateReminders(?string $tenantEmail = null): void
    {
        $normalizedTenantEmail = strtolower(trim((string) $tenantEmail));
        $filterByTenant = $normalizedTenantEmail !== '';

        $today = new \DateTimeImmutable(date('Y-m-d'));

        // Only unpaid monthly schedules should receive due reminders.
        $candidateSchedules = $this->rentalScheduleModel
            ->where('status', 'pending')
            ->where('month_number >', 0)
            ->findAll();

        foreach ($candidateSchedules as $schedule) {
            $scheduleTenantEmail = strtolower(trim((string) ($schedule['tenant_email'] ?? '')));
            if ($scheduleTenantEmail === '') {
                continue;
            }

            if ($filterByTenant && $scheduleTenantEmail !== $normalizedTenantEmail) {
                continue;
            }

            $dueDateRaw = (string) ($schedule['due_date'] ?? '');
            if ($dueDateRaw === '') {
                continue;
            }

            $dueDate = \DateTimeImmutable::createFromFormat('Y-m-d', date('Y-m-d', strtotime($dueDateRaw)));
            if (!$dueDate) {
                continue;
            }

            $daysLeft = (int) $today->diff($dueDate)->format('%r%a');

            if (!in_array($daysLeft, [7, 3], true)) {
                continue;
            }

            $reminderTier = $daysLeft === 7 ? '7d' : '3d';

            $scheduleId = (int) ($schedule['id'] ?? 0);
            if ($scheduleId <= 0) {
                continue;
            }

            // Add due date token so reminders can be regenerated correctly if due date changes.
            $legacyEventKey = 'due-reminder:schedule:' . $scheduleId . ':' . $reminderTier;
            $eventKey = $legacyEventKey . ':' . $dueDate->format('Ymd');

            $existingReminder = $this->notificationModel
                ->groupStart()
                ->where('event_key', $legacyEventKey)
                ->orWhere('event_key', $eventKey)
                ->groupEnd()
                ->first();

            if (!empty($existingReminder)) {
                continue;
            }

            $amount = (float) ($schedule['amount'] ?? 0);
            $padId = (string) ($schedule['pad_id'] ?? '-');

            $this->notificationModel->createUnique($eventKey, [
                'title' => 'Rent due in ' . $daysLeft . ' days',
                'message' => 'Reminder: Payment for Pad ' . $padId . ' is due on ' . $dueDate->format('M d, Y') . ' (₱' . number_format($amount, 2) . ').',
                'type' => $reminderTier === '3d' ? 'warning' : 'info',
                'recipient_role' => 'tenant',
                'recipient_email' => $scheduleTenantEmail,
                'schedule_id' => $scheduleId,
                'pad_id' => $padId,
            ]);
        }
    }

    private function removeStaleDueDateReminders(string $tenantEmail): void
    {
        $normalizedTenantEmail = strtolower(trim($tenantEmail));
        if ($normalizedTenantEmail === '') {
            return;
        }

        $today = new \DateTimeImmutable(date('Y-m-d'));

        $reminders = $this->notificationModel
            ->where('recipient_role', 'tenant')
            ->where('recipient_email', $normalizedTenantEmail)
            ->like('event_key', 'due-reminder:', 'after')
            ->findAll();

        foreach ($reminders as $reminder) {
            $notificationId = (int) ($reminder['id'] ?? 0);
            if ($notificationId <= 0) {
                continue;
            }

            $eventKey = (string) ($reminder['event_key'] ?? '');
            if ($eventKey === '') {
                continue;
            }

            $parts = explode(':', $eventKey);
            // Expected: due-reminder:schedule:{scheduleId}:{tier}:{yyyymmdd}
            if (count($parts) < 4 || ($parts[1] ?? '') !== 'schedule') {
                continue;
            }

            $scheduleId = (int) ($parts[2] ?? 0);
            $tier = (string) ($parts[3] ?? '');
            if ($scheduleId <= 0 || !in_array($tier, ['7d', '3d'], true)) {
                $this->notificationModel->delete($notificationId);
                continue;
            }

            $schedule = $this->rentalScheduleModel->find($scheduleId);
            if (empty($schedule)) {
                $this->notificationModel->delete($notificationId);
                continue;
            }

            $scheduleTenantEmail = strtolower(trim((string) ($schedule['tenant_email'] ?? '')));
            if ($scheduleTenantEmail !== $normalizedTenantEmail) {
                $this->notificationModel->delete($notificationId);
                continue;
            }

            if ((string) ($schedule['status'] ?? '') !== 'pending' || (int) ($schedule['month_number'] ?? 0) <= 0) {
                $this->notificationModel->delete($notificationId);
                continue;
            }

            $dueDateRaw = (string) ($schedule['due_date'] ?? '');
            $dueDate = \DateTimeImmutable::createFromFormat('Y-m-d', date('Y-m-d', strtotime($dueDateRaw)));
            if (!$dueDate) {
                $this->notificationModel->delete($notificationId);
                continue;
            }

            $daysLeft = (int) $today->diff($dueDate)->format('%r%a');
            $shouldKeep = ($tier === '7d' && $daysLeft === 7)
                || ($tier === '3d' && $daysLeft === 3);

            if (!$shouldKeep) {
                $this->notificationModel->delete($notificationId);
            }
        }
    }
    
    // Display schedule visit form
    public function serveReceipt($filename)
    {
        $email = trim((string) session()->get('user_email'));
        if ($email === '') {
            return redirect()->to('login');
        }

        $safeFilename = basename((string) $filename);
        if ($safeFilename === '') {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // Verify the receipt belongs to this tenant from rental schedules.
        $schedule = $this->rentalScheduleModel
            ->groupStart()
                ->where('payment_receipt', $safeFilename)
                ->orWhere('payment_receipt', 'writable/uploads/receipts/' . $safeFilename)
            ->groupEnd()
            ->first();

        $isAuthorized = false;
        if (!empty($schedule)) {
            $booking = $this->bookingModel->find($schedule['booking_id']);
            if (!empty($booking) && strtolower(trim((string) ($booking['tenant_email'] ?? ''))) === strtolower($email)) {
                $isAuthorized = true;
            }
        }

        // Fallback: receipt could be stored on booking directly (initial booking payment).
        if (!$isAuthorized) {
            $bookingWithReceipt = $this->bookingModel
                ->where('tenant_email', $email)
                ->groupStart()
                    ->where('payment_receipt', $safeFilename)
                    ->orWhere('payment_receipt', 'writable/uploads/receipts/' . $safeFilename)
                ->groupEnd()
                ->first();

            if (!empty($bookingWithReceipt)) {
                $isAuthorized = true;
            }
        }

        if (!$isAuthorized) {
            return $this->response->setStatusCode(403)->setBody('Forbidden');
        }

        $candidatePaths = [
            WRITEPATH . 'uploads/receipts/' . $safeFilename,
            ROOTPATH . 'writable/uploads/receipts/' . $safeFilename,
        ];

        $filepath = null;
        foreach ($candidatePaths as $candidatePath) {
            if (is_file($candidatePath)) {
                $filepath = $candidatePath;
                break;
            }
        }

        if ($filepath === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return $this->response->download($filepath, null)->setFileName($safeFilename);
    }

    public function scheduleVisit()
    {
        $session = session();
        $padId = $this->request->getGet('pad');
        $email = $session->get('user_email');
        
        $data = [
            'padId' => $padId,
            'user_first_name' => $session->get('user_first_name') ?? '',
            'user_last_name' => $session->get('user_last_name') ?? '',
            'user_email' => $email ?? '',
            'user_contact' => $session->get('user_contact') ?? '',
            'user_full_name' => $session->get('user_full_name') ?? '',
            'visits' => $email ? $this->visitModel->getByTenantEmail($email) : []
        ];

        $data = array_merge($data, $this->getTenantNotificationSummary());
        
        return view('Customer/schedule', $data);
    }

    private function getTenantNotificationSummary(int $limit = 100, bool $runReminderMaintenance = true): array
    {
        $session = session();
        $email = trim((string) ($session->get('user_email') ?? ''));
        $userId = (int) ($session->get('user_id') ?? 0);

        if ($email === '' && $userId > 0) {
            $user = $this->userModel->find($userId);
            if (!empty($user) && !empty($user['email'])) {
                $email = trim((string) $user['email']);
            }
        }

        if ($email === '') {
            return [
                'notifications' => [],
                'notificationCount' => 0,
            ];
        }

        if ($runReminderMaintenance) {
            $this->autoRejectNoShowPayOnArrivalBookings();

            // Keep reminders current when this tenant visits, while full batch generation
            // is handled by the reminders:generate-due command.
            $this->removeStaleDueDateReminders($email);
            $this->createDueDateReminders($email);
            $this->backfillMissingApprovedPaymentNotifications($email, $userId);
            $this->backfillMissingPadRateUpdateNotifications($email, $userId);
            $this->overdueAccessService->syncForTenantEmail($email);
        }

        $items = $this->notificationModel->getForTenant($email, $userId, $limit);

        $bookingIds = array_values(array_unique(array_filter(array_map(static function (array $row): int {
            return (int) ($row['booking_id'] ?? 0);
        }, $items), static function (int $id): bool {
            return $id > 0;
        })));

        $bookingPaymentMethods = [];
        if (!empty($bookingIds)) {
            $bookingRows = $this->bookingModel
                ->select('id, payment_method')
                ->whereIn('id', $bookingIds)
                ->findAll();

            foreach ($bookingRows as $bookingRow) {
                $rowBookingId = (int) ($bookingRow['id'] ?? 0);
                if ($rowBookingId <= 0) {
                    continue;
                }

                $bookingPaymentMethods[$rowBookingId] = strtolower(trim((string) ($bookingRow['payment_method'] ?? '')));
            }
        }

        $items = array_map(static function (array $row) use ($bookingPaymentMethods): array {
            $bookingId = (int) ($row['booking_id'] ?? 0);
            $title = (string) ($row['title'] ?? 'Notification');
            $message = (string) ($row['message'] ?? '');

            $isRenewalBooking = $bookingId > 0
                && isset($bookingPaymentMethods[$bookingId])
                && $bookingPaymentMethods[$bookingId] === 'renewal';

            if ($isRenewalBooking) {
                if (preg_match('/^booking approved/i', $title) === 1) {
                    $title = (string) preg_replace('/^booking approved/i', 'Renewal approved', $title);
                } elseif (preg_match('/^booking rejected/i', $title) === 1) {
                    $title = (string) preg_replace('/^booking rejected/i', 'Renewal rejected', $title);
                }

                if (stripos($message, 'Your booking for Pad') === 0) {
                    $message = 'Your renewal request for Pad' . substr($message, strlen('Your booking for Pad'));
                }
            }

            return [
                'id' => (int) ($row['id'] ?? 0),
                'title' => $title,
                'message' => $message,
                'type' => $row['type'] ?? 'info',
                'date' => $row['created_at'] ?? $row['updated_at'] ?? null,
                'is_read' => (int) ($row['is_read'] ?? 0) === 1,
                'event_key' => $row['event_key'] ?? '',
                'booking_id' => $bookingId,
                'pad_id' => $row['pad_id'] ?? null,
            ];
        }, $items);

        $unreadCount = $this->notificationModel->countUnreadForTenant($email, $userId);

        return [
            'notifications' => $items,
            'notificationCount' => $unreadCount,
        ];
    }

    private function backfillMissingApprovedPaymentNotifications(string $tenantEmail, int $fallbackUserId = 0): void
    {
        $normalizedEmail = strtolower(trim($tenantEmail));
        if ($normalizedEmail === '') {
            return;
        }

        try {
            $bookingRows = $this->bookingModel
                ->groupStart()
                    ->where('tenant_email', $normalizedEmail)
                    ->orWhere('tenant_email', trim($tenantEmail))
                ->groupEnd()
                ->where('status', 'approved')
                ->findAll();

            foreach ($bookingRows as $booking) {
                $bookingId = (int) ($booking['id'] ?? 0);
                if ($bookingId <= 0) {
                    continue;
                }

                $padId = (string) ($booking['pad_id'] ?? '-');
                $tenantUserId = (int) ($booking['user_id'] ?? 0);
                if ($tenantUserId <= 0) {
                    $tenantUserId = $fallbackUserId;
                }

                $paidSchedules = $this->rentalScheduleModel
                    ->where('booking_id', $bookingId)
                    ->where('status', 'paid')
                    ->orderBy('month_number', 'ASC')
                    ->findAll();

                if (empty($paidSchedules)) {
                    continue;
                }

                $groupedBySubmission = [];
                foreach ($paidSchedules as $row) {
                    $paymentReference = trim((string) ($row['payment_reference'] ?? ''));
                    $paymentDate = trim((string) ($row['payment_date'] ?? ''));
                    $notesLower = strtolower(trim((string) ($row['notes'] ?? '')));

                    if ($paymentReference === '' || $paymentDate === '') {
                        continue;
                    }

                    if (strpos($notesLower, 'payment approved by') === false) {
                        continue;
                    }

                    $groupKey = $paymentReference . '|' . $paymentDate;
                    if (!isset($groupedBySubmission[$groupKey])) {
                        $groupedBySubmission[$groupKey] = [];
                    }

                    $groupedBySubmission[$groupKey][] = $row;
                }

                foreach ($groupedBySubmission as $groupRows) {
                    if (empty($groupRows)) {
                        continue;
                    }

                    usort($groupRows, static function (array $a, array $b): int {
                        return ((int) ($a['month_number'] ?? 0)) <=> ((int) ($b['month_number'] ?? 0));
                    });

                    $firstRow = $groupRows[0];
                    $lastRow = $groupRows[count($groupRows) - 1];

                    $firstScheduleId = (int) ($firstRow['id'] ?? 0);
                    $lastScheduleId = (int) ($lastRow['id'] ?? 0);
                    if ($firstScheduleId <= 0 || $lastScheduleId <= 0) {
                        continue;
                    }

                    $paymentReference = trim((string) ($firstRow['payment_reference'] ?? ''));
                    $paymentDate = trim((string) ($firstRow['payment_date'] ?? ''));
                    if ($paymentReference === '' || $paymentDate === '') {
                        continue;
                    }

                    $notesSource = strtolower(trim((string) ($lastRow['notes'] ?? $firstRow['notes'] ?? '')));
                    $approvedBy = strpos($notesSource, 'approved by staff') !== false ? 'staff' : 'admin';

                    $dueMonths = [];
                    foreach ($groupRows as $groupRow) {
                        $dueDate = trim((string) ($groupRow['due_date'] ?? ''));
                        if ($dueDate === '') {
                            continue;
                        }

                        $dueMonths[] = date('F Y', strtotime($dueDate));
                    }

                    if (empty($dueMonths)) {
                        $dueMonths[] = 'this month';
                    }

                    $scheduleCount = count($groupRows);
                    $coverageLabel = $scheduleCount > 1
                        ? ($dueMonths[0] . ' to ' . $dueMonths[count($dueMonths) - 1])
                        : $dueMonths[0];

                    $eventSignature = sha1($paymentReference . '|' . $paymentDate . '|' . $firstScheduleId . '|' . $lastScheduleId);
                    $eventKey = 'schedule-payment:' . $bookingId . ':approved:' . $approvedBy . ':' . $eventSignature;

                    $title = $scheduleCount > 1 ? 'Advance payment approved' : 'Payment approved';
                    $message = $scheduleCount > 1
                        ? 'Your payment request for Pad ' . $padId . ' covering ' . $coverageLabel . ' has been approved by ' . $approvedBy . '.'
                        : 'Your payment request for Pad ' . $padId . ' (' . $coverageLabel . ') has been approved by ' . $approvedBy . '.';

                    $payload = [
                        'title' => $title,
                        'message' => $message,
                        'type' => 'success',
                        'recipient_role' => 'tenant',
                        'recipient_email' => $normalizedEmail,
                        'booking_id' => $bookingId,
                        'schedule_id' => $firstScheduleId,
                        'pad_id' => $padId,
                    ];

                    if ($tenantUserId > 0) {
                        $payload['recipient_user_id'] = $tenantUserId;
                    }

                    $this->notificationModel->createUnique($eventKey, $payload);
                }
            }
        } catch (\Throwable $e) {
            log_message('error', 'Failed to backfill approved payment notifications for tenant ' . $normalizedEmail . ': ' . $e->getMessage());
        }
    }

    private function backfillMissingPadRateUpdateNotifications(string $tenantEmail, int $fallbackUserId = 0): void
    {
        $normalizedEmail = strtolower(trim($tenantEmail));
        if ($normalizedEmail === '') {
            return;
        }

        try {
            $db = \Config\Database::connect();
            if (!$db->tableExists('pad_price_history')) {
                return;
            }

            $activeBookings = $this->getTenantActiveApprovedBookings($normalizedEmail, $fallbackUserId);
            if (empty($activeBookings)) {
                return;
            }

            foreach ($activeBookings as $booking) {
                $bookingId = (int) ($booking['id'] ?? 0);
                if ($bookingId <= 0) {
                    continue;
                }

                $tenantUserId = (int) ($booking['user_id'] ?? 0);
                if ($tenantUserId <= 0) {
                    $tenantUserId = $fallbackUserId;
                }

                $bookingPadReference = trim((string) ($booking['pad_id'] ?? ''));
                if ($bookingPadReference === '') {
                    continue;
                }

                $pad = $this->findPadRecordByReference($bookingPadReference);
                $padId = (int) ($pad['id'] ?? 0);
                $padCode = trim((string) ($pad['pad_code'] ?? $bookingPadReference));

                $historyBuilder = $db->table('pad_price_history')
                    ->select('id, pad_id, pad_code, old_price, new_price, created_at');

                $historyBuilder->groupStart();

                if ($padId > 0) {
                    $historyBuilder->where('pad_id', $padId);
                }

                if ($padCode !== '') {
                    if ($padId > 0) {
                        $historyBuilder->orWhere('pad_code', $padCode);
                    } else {
                        $historyBuilder->where('pad_code', $padCode);
                    }
                }

                $historyBuilder->groupEnd();

                $historyRows = $historyBuilder
                    ->orderBy('created_at', 'DESC')
                    ->orderBy('id', 'DESC')
                    ->limit(12)
                    ->get()
                    ->getResultArray();

                foreach ($historyRows as $history) {
                    $oldRate = (float) ($history['old_price'] ?? 0);
                    $newRate = (float) ($history['new_price'] ?? 0);
                    if (abs($newRate - $oldRate) <= 0.00001) {
                        continue;
                    }

                    $createdAtRaw = trim((string) ($history['created_at'] ?? ''));
                    $createdAtTs = $createdAtRaw !== '' ? strtotime($createdAtRaw) : false;
                    if ($createdAtTs === false) {
                        $createdAtTs = time();
                    }

                    $effectiveStartDate = date('Y-m-01', strtotime('first day of next month', $createdAtTs));
                    $effectiveMonth = date('F Y', strtotime($effectiveStartDate));

                    $rateSignature = md5(
                        number_format($oldRate, 2, '.', '')
                        . '|' . number_format($newRate, 2, '.', '')
                        . '|' . $effectiveStartDate
                    );

                    $eventKey = 'pad-rate-update:tenant:'
                        . $bookingId
                        . ':' . date('Ym', strtotime($effectiveStartDate))
                        . ':' . $rateSignature;

                    $payload = [
                        'title' => 'Pad monthly rate update notice',
                        'message' => 'Notice: Monthly rate for Pad ' . $padCode
                            . ' will be updated from ₱' . number_format($oldRate, 2)
                            . ' to ₱' . number_format($newRate, 2)
                            . ' starting next month (' . $effectiveMonth . '). Your upcoming payment schedule has been adjusted.',
                        'type' => 'info',
                        'recipient_role' => 'tenant',
                        'recipient_email' => $normalizedEmail,
                        'booking_id' => $bookingId,
                        'pad_id' => $padCode,
                    ];

                    if ($tenantUserId > 0) {
                        $payload['recipient_user_id'] = $tenantUserId;
                    }

                    $this->notificationModel->createUnique($eventKey, $payload);
                }
            }
        } catch (\Throwable $e) {
            log_message('error', 'Failed to backfill pad rate update notifications for tenant ' . $normalizedEmail . ': ' . $e->getMessage());
        }
    }
    
    // Submit visit schedule request
    public function submitVisit()
    {
        if (!$this->request->is('post')) {
            return redirect()->back();
        }

        $session = session();
        $sessionEmail = $session->get('user_email');
        $sessionName = $session->get('user_full_name');
        $sessionContact = $session->get('user_contact');

        $data = [
            'pad_id' => $this->request->getPost('pad_id'),
            'tenant_name' => $sessionName ?: $this->request->getPost('tenant_name'),
            'tenant_email' => $sessionEmail ?: $this->request->getPost('tenant_email'),
            'tenant_phone' => $sessionContact ?: $this->request->getPost('tenant_phone'),
            'visit_date' => $this->request->getPost('visit_date'),
            'visit_time' => $this->request->getPost('visit_time'),
            'message' => $this->request->getPost('message'),
            'status' => 'pending'
        ];

        // Do not allow visit requests for already occupied pads.
        $occupiedBooking = $this->bookingModel
            ->where('pad_id', $data['pad_id'])
            ->where('status', 'approved')
            ->first();

        if ($occupiedBooking) {
            return redirect()->back()->withInput()->with('error', 'This pad is already occupied and is not available for visits.');
        }

        // Validate the data
        $errors = $this->visitModel->validateVisitData($data);
        if (!empty($errors)) {
            return redirect()->back()->withInput()->with('errors', $errors);
        }

        if ($this->visitModel->save($data)) {
            $caretakerName = '';
            $padsWithCaretaker = $this->padModel->getPadsWithCaretaker();
            foreach ($padsWithCaretaker as $pad) {
                if ((string)($pad['pad_code'] ?? '') !== (string)($data['pad_id'] ?? '')) {
                    continue;
                }

                $caretakerName = trim((string)($pad['first_name'] ?? '') . ' ' . (string)($pad['last_name'] ?? ''));
                break;
            }

            $successMessage = 'Visit schedule request submitted successfully! ';
            if ($caretakerName !== '') {
                $successMessage .= 'Waiting for caretaker ' . $caretakerName . ' approval. You can view it in your schedule.';
            } else {
                $successMessage .= 'Waiting for the assigned caretaker approval. You can view it in your schedule.';
            }

            // Redirect to tenant's schedule page
            return redirect()->to('tenants/schedule')->with('success', $successMessage);
        } else {
            return redirect()->back()->withInput()->with('error', 'Failed to submit visit request. Please try again.');
        }
    }

    private function inferPaidAmountForSchedule(
        array $schedule,
        float $bookingAmountPaid,
        float $bookingDeposit,
        ?string $bookingLastPaidMonth,
        ?int $firstScheduleMonthNumber
    ): float {
        if ($bookingLastPaidMonth === null) {
            return 0.0;
        }

        $dueDateRaw = trim((string) ($schedule['due_date'] ?? ''));
        if ($dueDateRaw === '') {
            return 0.0;
        }

        $dueDateTs = strtotime($dueDateRaw);
        if ($dueDateTs === false) {
            return 0.0;
        }

        $dueMonth = date('Y-m', $dueDateTs);
        if ($dueMonth !== $bookingLastPaidMonth) {
            return 0.0;
        }

        $scheduleMonthNumber = (int) ($schedule['month_number'] ?? 0);
        $isMoveInEquivalent = $firstScheduleMonthNumber !== null
            && $scheduleMonthNumber === $firstScheduleMonthNumber;

        $paidAmount = $bookingAmountPaid;
        if ($isMoveInEquivalent) {
            $paidAmount += $bookingDeposit;
        }

        return max(0.0, $paidAmount);
    }

    private function countUnpaidSchedules(array $booking, array $schedules): int
    {
        if (empty($schedules)) {
            return 0;
        }

        $bookingAmountPaid = (float) ($booking['amount_paid'] ?? 0);
        $bookingDeposit = (float) ($booking['deposit_amount'] ?? 0);
        $bookingLastPaid = $booking['last_payment_date'] ?? null;
        $bookingLastPaidMonth = $bookingLastPaid ? date('Y-m', strtotime($bookingLastPaid)) : null;
        $firstScheduleMonthNumber = isset($schedules[0])
            ? (int) ($schedules[0]['month_number'] ?? 0)
            : null;

        $unpaidCount = 0;

        foreach ($schedules as $schedule) {
            $status = strtolower(trim((string) ($schedule['status'] ?? 'pending')));
            if (in_array($status, ['paid', 'pending_verification'], true)) {
                continue;
            }

            $amount = (float) ($schedule['amount'] ?? 0);
            $paidAmount = $this->inferPaidAmountForSchedule(
                $schedule,
                $bookingAmountPaid,
                $bookingDeposit,
                $bookingLastPaidMonth,
                $firstScheduleMonthNumber
            );

            if ($paidAmount >= ($amount - 0.01)) {
                continue;
            }

            $unpaidCount++;
        }

        return $unpaidCount;
    }

    private function hasOverdueUnpaidSchedules(array $booking, array $schedules): bool
    {
        if (empty($schedules)) {
            return false;
        }

        $bookingAmountPaid = (float) ($booking['amount_paid'] ?? 0);
        $bookingDeposit = (float) ($booking['deposit_amount'] ?? 0);
        $bookingLastPaid = $booking['last_payment_date'] ?? null;
        $bookingLastPaidMonth = $bookingLastPaid ? date('Y-m', strtotime($bookingLastPaid)) : null;
        $firstScheduleMonthNumber = isset($schedules[0])
            ? (int) ($schedules[0]['month_number'] ?? 0)
            : null;
        $todayDate = date('Y-m-d');

        foreach ($schedules as $schedule) {
            $status = strtolower(trim((string) ($schedule['status'] ?? 'pending')));
            if (in_array($status, ['paid', 'pending_verification'], true)) {
                continue;
            }

            $amount = (float) ($schedule['amount'] ?? 0);
            $paidAmount = $this->inferPaidAmountForSchedule(
                $schedule,
                $bookingAmountPaid,
                $bookingDeposit,
                $bookingLastPaidMonth,
                $firstScheduleMonthNumber
            );
            $isInferredPaid = $paidAmount >= ($amount - 0.01);
            if ($isInferredPaid) {
                continue;
            }

            $dueDateRaw = trim((string) ($schedule['due_date'] ?? ''));
            if ($dueDateRaw !== '' && $dueDateRaw < $todayDate) {
                return true;
            }
        }

        return false;
    }

    private function calculateRenewalPolicy(array $booking, array $schedules): array
    {
        $renewalWindowDays = 90;
        $renewalWindowMonths = 3;
        $daysToExpiry = null;
        $isInWindow = false;

        $rentEndDateRaw = trim((string) ($booking['rent_end_date'] ?? ''));
        if ($rentEndDateRaw !== '') {
            $rentEndTs = strtotime($rentEndDateRaw);
            if ($rentEndTs !== false) {
                $daysToExpiry = (int) floor(($rentEndTs - strtotime('today')) / 86400);
                $isInWindow = $daysToExpiry <= $renewalWindowDays;
            }
        }

        // Allow renewal window when only a few schedule months remain unpaid,
        // including fully-paid schedules (0 remaining) for advance/full prepayment cases.
        $remainingUnpaidSchedules = $this->countUnpaidSchedules($booking, $schedules);
        $isInWindow = $isInWindow
            || (!empty($schedules) && $remainingUnpaidSchedules >= 0 && $remainingUnpaidSchedules <= $renewalWindowMonths);

        $hasOverdueUnpaid = $this->hasOverdueUnpaidSchedules($booking, $schedules);
        $canRequestRenewal = $isInWindow && !$hasOverdueUnpaid;

        $warningMessage = '';
        if ($isInWindow && $hasOverdueUnpaid) {
            $warningMessage = 'Renewal is not available yet. Please pay your overdue rent first.';
        }

        return [
            'days_to_expiry' => $daysToExpiry,
            'is_in_window' => $isInWindow,
            'has_overdue_unpaid' => $hasOverdueUnpaid,
            'can_request_renewal' => $canRequestRenewal,
            'warning_message' => $warningMessage,
        ];
    }

    private function computeRenewalDepositFromSourceBooking(array $sourceBooking): float
    {
        $depositReturned = isset($sourceBooking['deposit_returned'])
            && (int) ($sourceBooking['deposit_returned'] ?? 0) === 1;

        if (!$depositReturned) {
            return 0.0;
        }

        $depositAmount = (float) ($sourceBooking['deposit_amount'] ?? 0);
        if ($depositAmount <= 0) {
            $depositAmount = (float) ($sourceBooking['monthly_rent'] ?? 0);
        }

        return max(0.0, $depositAmount);
    }

    private function findRenewalSourceBooking(array $renewalBooking): ?array
    {
        $renewalBookingId = (int) ($renewalBooking['id'] ?? 0);
        $tenantEmail = trim((string) ($renewalBooking['tenant_email'] ?? ''));
        $padId = trim((string) ($renewalBooking['pad_id'] ?? ''));
        $renewalStartDate = trim((string) ($renewalBooking['rent_start_date'] ?? ''));

        if ($renewalBookingId <= 0 || $tenantEmail === '' || $padId === '') {
            return null;
        }

        $candidates = $this->bookingModel
            ->where('tenant_email', $tenantEmail)
            ->where('pad_id', $padId)
            ->where('status', 'approved')
            ->where('id !=', $renewalBookingId)
            ->orderBy('rent_end_date', 'DESC')
            ->orderBy('created_at', 'DESC')
            ->findAll();

        if (empty($candidates)) {
            return null;
        }

        if ($renewalStartDate !== '') {
            foreach ($candidates as $candidate) {
                $candidateEnd = trim((string) ($candidate['rent_end_date'] ?? ''));
                if ($candidateEnd !== '' && $candidateEnd < $renewalStartDate) {
                    return $candidate;
                }
            }
        }

        return $candidates[0];
    }

    // Handle contract renewal submission
    public function renewContract()
    {
        $email = session()->get('user_email');

        if (!$email) {
            session()->setFlashdata('error', 'Please login to renew your contract');
            return redirect()->to('/tenant');
        }

        $bookingId       = (int)$this->request->getPost('booking_id');
        $extensionMonths = (int)$this->request->getPost('extension_months');

        if (!$bookingId || $extensionMonths < 1 || $extensionMonths > 24) {
            session()->setFlashdata('error', 'Invalid renewal request');
            return redirect()->to('/customer/fees');
        }

        // Verify the booking belongs to this tenant and is approved
        $booking = $this->bookingModel->find($bookingId);

        if (!$booking || $booking['tenant_email'] !== $email || $booking['status'] !== 'approved') {
            session()->setFlashdata('error', 'Rental not found or not eligible for renewal');
            return redirect()->to('/customer/fees');
        }

        // Check if a renewal request is already pending for this booking
        $existingRenewal = $this->bookingModel
            ->where('tenant_email', $email)
            ->where('pad_id', $booking['pad_id'])
            ->where('payment_method', 'renewal')
            ->where('status', 'pending')
            ->first();

        if ($existingRenewal) {
            session()->setFlashdata('error', 'You already have a pending renewal request. Please wait for admin/staff approval.');
            return redirect()->to('/customer/fees');
        }

        try {
            $this->rentalScheduleModel->generateSchedules($booking);
        } catch (\Throwable $e) {
            log_message('error', 'Failed to generate schedules before renewal check: ' . $e->getMessage());
        }

        $schedules = $this->rentalScheduleModel->getSchedulesByBooking((int) $booking['id']);
        $renewalPolicy = $this->calculateRenewalPolicy($booking, $schedules);

        if (!$renewalPolicy['is_in_window']) {
            session()->setFlashdata('error', 'Renewal request is available only when your contract has 3 months or less remaining, or when you have 3 or fewer unpaid rental months left (including fully paid schedules).');
            return redirect()->to('/customer/fees');
        }

        if ($renewalPolicy['has_overdue_unpaid']) {
            session()->setFlashdata('warning', 'Renewal is not available yet. Please pay your overdue rent first.');
            return redirect()->to('/customer/fees');
        }

        // Calculate new dates: renewal starts the day after current contract ends
        $currentEnd    = new \DateTime($booking['rent_end_date']);
        $renewalStart  = clone $currentEnd;
        $renewalStart->modify('+1 day');
        $renewalEnd    = clone $renewalStart;
        $renewalEnd->modify('+' . $extensionMonths . ' months');
        $renewalEnd->modify('-1 day');

        // Renewal should only collect a new deposit when the previous one was returned.
        $renewalDepositAmount = $this->computeRenewalDepositFromSourceBooking($booking);

        $renewalData = [
            'pad_id'          => $booking['pad_id'],
            'apartment_name'  => $booking['apartment_name'] ?? null,
            'tenant_name'     => $booking['tenant_name'],
            'tenant_email'    => $booking['tenant_email'],
            'tenant_phone'    => $booking['tenant_phone'],
            'rent_start_date' => $renewalStart->format('Y-m-d'),
            'rent_end_date'   => $renewalEnd->format('Y-m-d'),
            'duration_months' => $extensionMonths,
            'monthly_rent'    => $booking['monthly_rent'],
            'deposit_amount'  => $renewalDepositAmount,
            'amount_paid'     => 0,
            'payment_method'  => 'renewal',
            'status'          => 'pending',
        ];

        if (!$this->bookingModel->insert($renewalData)) {
            session()->setFlashdata('error', 'Failed to submit renewal request. Please try again.');
            return redirect()->to('/customer/fees');
        }

        $newEndFormatted = date('F d, Y', strtotime($renewalEnd->format('Y-m-d')));
        $monthLabel      = $extensionMonths === 1 ? '1 month' : $extensionMonths . ' months';
        session()->setFlashdata('success', "Renewal request submitted! Admin/staff will review your {$monthLabel} extension (new end date: {$newEndFormatted}).");
        return redirect()->to('/customer/fees');
    }
}
