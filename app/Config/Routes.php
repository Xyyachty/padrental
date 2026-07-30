<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Default route - landing page for visitors
$routes->get('/', 'Home::index');
$routes->get('login', 'Home::login');
$routes->get('signup', 'Home::signup');

// Authentication Routes
$routes->post('auth/login', 'Auth::login');
$routes->post('auth/signup', 'Auth::signup');
$routes->get('auth/logout', 'Auth::logout');

// Public file serving routes
$routes->get('uploads/pads/(:segment)', 'Home::servePadImage/$1');
$routes->get('home/servePadImage/(:segment)', 'Home::servePadImage/$1');

// Public API Routes for ESP32/Arduino (NO AUTHENTICATION REQUIRED)
$routes->group('api', function($routes) {
    $routes->post('log-access', 'Admin::logAccess'); // ESP32 door access logging
});

// Admin Routes - Protected by AdminFilter
$routes->group('admin', ['filter' => 'admin'], function($routes) {
    $routes->get('', 'Admin::dashboard');
    $routes->get('dashboard', 'Admin::dashboard');
    $routes->get('dashboard-snapshot', 'Admin::dashboardSnapshot');
    $routes->get('notifications', 'Admin::notifications');
    $routes->post('notifications/read-all', 'Admin::markAllNotificationsRead');
    $routes->get('apartmentmanagement', 'Admin::apartmentmanagement');
    $routes->post('addPad', 'Admin::addPad');
    $routes->post('updatePad', 'Admin::updatePad');
    $routes->get('duedate', 'Admin::duedate');
    $routes->get('caretakers', 'Admin::caretakers');
    $routes->get('api/caretakers', 'Admin::getCaretakers');
    $routes->post('api/caretakers/create', 'Admin::createCaretaker');
    $routes->post('api/caretakers/update/(:num)', 'Admin::updateCaretaker/$1');
    $routes->post('api/caretakers/toggle-status/(:num)', 'Admin::toggleCaretakerStatus/$1');
    $routes->post('api/caretakers/delete/(:num)', 'Admin::deleteCaretaker/$1');
    // Caretaker pad assignment routes
    $routes->get('api/caretakers/(:num)/pads', 'Admin::getCaretakerPads/$1');
    $routes->get('api/pads/available', 'Admin::getAvailablePads');
    $routes->post('api/pads/assign', 'Admin::assignPadToCaretaker');
    $routes->post('api/pads/unassign', 'Admin::unassignPadFromCaretaker');
    $routes->get('api/pads/with-caretaker', 'Admin::getPadsWithCaretaker');
    $routes->get('api/pads/(:num)/price-history', 'Admin::getPadPriceHistory/$1');
    $routes->get('active', 'Admin::active');
    $routes->get('rentals', 'Admin::rentals');
    $routes->get('reports', 'Admin::reports');
    $routes->get('getOccupancyReport', 'Admin::getOccupancyReport');
    $routes->get('getCompletedRentReport', 'Admin::getCompletedRentReport');
    $routes->get('getCompletedVisitReport', 'Admin::getCompletedVisitReport');
    $routes->get('getRevenueReport', 'Admin::getRevenueReport');
    $routes->get('getPaymentStatusReport', 'Admin::getPaymentStatusReport');
    $routes->get('getRejectedBookingsReport', 'Admin::getRejectedBookingsReport');
    $routes->get('getEarlyEndedContractsReport', 'Admin::getEarlyEndedContractsReport');
    
    // Admin Booking Management Routes
    $routes->get('bookings', 'Admin::bookings');
    $routes->get('booking/approve/(:num)', 'Admin::approveBooking/$1');
    $routes->post('booking/reject/(:num)', 'Admin::rejectBooking/$1');
    $routes->get('booking/delete/(:num)', 'Admin::deleteBooking/$1');
    $routes->post('booking/delete-approved', 'Admin::deleteApprovedBookings');
    $routes->post('markPaymentPaid', 'Admin::markPaymentPaid');
    $routes->post('verifySchedulePayment', 'Admin::verifySchedulePayment');
        $routes->post('returnDeposit', 'Admin::returnDeposit');
        $routes->post('forfeitDeposit', 'Admin::forfeitDeposit');
    $routes->post('register-tenant', 'Admin::registerTenant'); // Register tenant directly from Admin tenants page
    $routes->post('register-pin', 'Admin::registerPin'); // Arduino PIN registration
    $routes->post('change-pin', 'Admin::changePin'); // Arduino PIN change
    $routes->post('log-access', 'Admin::logAccess'); // Door access logging
    $routes->get('get-access-logs', 'Admin::getAccessLogs'); // Get access logs
    $routes->post('enroll-fingerprint', 'Admin::enrollFingerprint'); // Enroll fingerprint via ESP32/Arduino
    $routes->post('save-fingerprint-to-db', 'Admin::saveFingerprintToDb'); // Save fingerprint to database after ESP32 enrollment
    $routes->post('delete-fingerprint', 'Admin::deleteFingerprint'); // Delete fingerprint from ESP32 and DB
    $routes->post('toggle-fingerprint-access', 'Admin::toggleFingerprintAccess'); // Enable/disable fingerprint access without deleting enrollment
    
    // Receipt file serving
    $routes->get('receipts/(:segment)', 'Admin::serveReceipt/$1');
});

// Staff Routes - Protected by StaffFilter
$routes->group('staff', ['filter' => 'staff'], function($routes) {
    $routes->get('', 'Staff::dashboard');
    $routes->get('dashboard', 'Staff::dashboard');
    $routes->get('dashboard-snapshot', 'Staff::dashboardSnapshot');
    $routes->get('pads', 'Staff::pads');
    $routes->get('api/pads/(:segment)/price-history', 'Staff::getPadPriceHistory/$1');
    $routes->post('updatePad', 'Staff::updatePad');
    $routes->get('tenants', 'Staff::tenants');
    $routes->get('notifications', 'Staff::notifications');
    $routes->get('notifications/open/(:num)', 'Staff::openNotification/$1');
    $routes->get('caretakers', 'Staff::caretakers');
    $routes->get('rentals', 'Staff::rentals');
    $routes->get('reports', 'Staff::reports');
    $routes->get('getOccupancyReport', 'Staff::getOccupancyReport');
    $routes->get('getCompletedRentReport', 'Staff::getCompletedRentReport');
    $routes->get('getCompletedVisitReport', 'Staff::getCompletedVisitReport');
    $routes->get('getRevenueReport', 'Staff::getRevenueReport');
    $routes->get('getPaymentStatusReport', 'Staff::getPaymentStatusReport');
    $routes->get('getRejectedBookingsReport', 'Staff::getRejectedBookingsReport');
    $routes->get('getEarlyEndedContractsReport', 'Staff::getEarlyEndedContractsReport');
    $routes->get('bookings', 'Staff::bookings');
    
    // Staff Booking Management Routes
    $routes->get('booking/approve/(:num)', 'Staff::approveBooking/$1');
    $routes->post('booking/reject/(:num)', 'Staff::rejectBooking/$1');
    $routes->get('booking/delete/(:num)', 'Staff::deleteBooking/$1');
    $routes->post('booking/delete-approved', 'Staff::deleteApprovedBookings');
    $routes->post('visit/update-status/(:num)', 'Staff::updateVisitStatus/$1');
    $routes->post('visit/complete/(:num)', 'Staff::completeVisit/$1');
    $routes->post('tenant/end-contract/(:num)', 'Staff::endContract/$1');
    $routes->post('markPaymentPaid', 'Staff::markPaymentPaid');
    $routes->post('submitCashRemittance', 'Staff::submitCashRemittance');
    $routes->post('forfeitDeposit', 'Staff::forfeitDeposit');
    $routes->post('register-pin', 'Staff::registerPin'); // Arduino PIN registration
    $routes->post('change-pin', 'Staff::changePin'); // Arduino PIN change
    $routes->post('log-access', 'Staff::logAccess'); // Door access logging
    $routes->get('get-access-logs', 'Staff::getAccessLogs'); // Get access logs
    $routes->post('enroll-fingerprint', 'Staff::enrollFingerprint'); // Enroll fingerprint via ESP32/Arduino
    $routes->post('save-fingerprint-to-db', 'Staff::saveFingerprintToDb'); // Save fingerprint to database after ESP32 enrollment
    $routes->post('delete-fingerprint', 'Staff::deleteFingerprint'); // Delete fingerprint from ESP32 and DB
    $routes->post('toggle-fingerprint-access', 'Staff::toggleFingerprintAccess'); // Enable/disable fingerprint access without deleting enrollment
    $routes->post('visits/update-status/(:num)', 'Staff::updateVisitStatus/$1');
    $routes->post('visits/complete/(:num)', 'Staff::completeVisit/$1');
    $routes->get('receipts/(:segment)', 'Staff::serveReceipt/$1');
});

// Customer Routes (alias for Tenants) - Protected by CustomerFilter
$routes->group('customer', ['filter' => 'customer'], function($routes) {
    $routes->get('', 'Tenants::home');
    $routes->get('home', 'Tenants::home');
    $routes->get('notifications', 'Tenants::notifications');
    $routes->get('notifications/live-summary', 'Tenants::notificationSummaryRealtime');
    $routes->get('notifications/open/(:num)', 'Tenants::openNotification/$1');
    $routes->post('notifications/read/(:num)', 'Tenants::markNotificationRead/$1');
    $routes->post('notifications/read-all', 'Tenants::markAllNotificationsRead');
    $routes->post('notifications/household-fingerprint/allow/(:num)', 'Tenants::allowHouseholdFingerprint/$1');
    $routes->post('notifications/household-fingerprint/deny/(:num)', 'Tenants::denyHouseholdFingerprint/$1');
    $routes->post('notifications/errorpinattempt/(:num)', 'Tenants::handlePinErrorNotification/$1');
    $routes->post('notifications/household-fingerprint/delete/(:num)', 'Tenants::deleteHouseholdFingerprint/$1');
    $routes->get('dashboard', 'Tenants::dashboard');
    $routes->get('pin', 'Tenants::pin');
    $routes->post('pin/change', 'Tenants::changePin');
    $routes->post('pin/verify-password', 'Tenants::verifyPinViewPassword');
    $routes->get('monthly-dues', 'Tenants::monthlyDues');
    $routes->get('report-concern', 'Tenants::reportConcern');
    $routes->get('amenities', 'Tenants::amenities');
    $routes->get('history', 'Tenants::history');
    $routes->get('pads', 'Tenants::pads');
    $routes->get('rents', 'Tenants::rents');
    $routes->get('booking', 'Tenants::booking');
    $routes->post('booking/submit', 'Tenants::submitBooking');
    $routes->get('mybookings', 'Tenants::bookings');
    $routes->get('bookings', 'Tenants::bookings');
    $routes->get('fees', 'Tenants::fees');
    $routes->post('submitSchedulePayment', 'Tenants::submitSchedulePayment');
    $routes->post('renewContract', 'Tenants::renewContract');
    $routes->get('receipts/(:segment)', 'Tenants::serveReceipt/$1');
    $routes->get('schedule', 'Tenants::visits');
    $routes->get('visit/schedule', 'Tenants::scheduleVisit');
    $routes->post('visit/submit', 'Tenants::submitVisit');
});

// Customer Routes (uppercase variant) - Protected by CustomerFilter
$routes->group('Customer', ['filter' => 'customer'], function($routes) {
    $routes->get('', 'Tenants::home');
    $routes->get('home', 'Tenants::home');
    $routes->get('notifications', 'Tenants::notifications');
    $routes->get('notifications/open/(:num)', 'Tenants::openNotification/$1');
    $routes->post('notifications/read/(:num)', 'Tenants::markNotificationRead/$1');
    $routes->post('notifications/read-all', 'Tenants::markAllNotificationsRead');
    $routes->post('notifications/household-fingerprint/allow/(:num)', 'Tenants::allowHouseholdFingerprint/$1');
    $routes->post('notifications/household-fingerprint/deny/(:num)', 'Tenants::denyHouseholdFingerprint/$1');
    $routes->post('notifications/errorpinattempt/(:num)', 'Tenants::handlePinErrorNotification/$1');
    $routes->get('dashboard', 'Tenants::dashboard');
    $routes->get('pin', 'Tenants::pin');
    $routes->post('pin/change', 'Tenants::changePin');
    $routes->post('pin/verify-password', 'Tenants::verifyPinViewPassword');
    $routes->get('monthly-dues', 'Tenants::monthlyDues');
    $routes->get('report-concern', 'Tenants::reportConcern');
    $routes->get('amenities', 'Tenants::amenities');
    $routes->get('history', 'Tenants::history');
    $routes->get('pads', 'Tenants::pads');
    $routes->get('rents', 'Tenants::rents');
    $routes->get('booking', 'Tenants::booking');
    $routes->post('booking/submit', 'Tenants::submitBooking');
    $routes->get('mybookings', 'Tenants::bookings');
    $routes->get('bookings', 'Tenants::bookings');
    $routes->get('fees', 'Tenants::fees');
    $routes->post('submitSchedulePayment', 'Tenants::submitSchedulePayment');
    $routes->post('renewContract', 'Tenants::renewContract');
    $routes->get('receipts/(:segment)', 'Tenants::serveReceipt/$1');
    $routes->get('schedule', 'Tenants::visits');
    $routes->get('visit/schedule', 'Tenants::scheduleVisit');
    $routes->post('visit/submit', 'Tenants::submitVisit');
});

// Tenants Routes - Protected by CustomerFilter
$routes->group('tenants', ['filter' => 'customer'], function($routes) {
    $routes->get('', 'Tenants::home');
    $routes->get('home', 'Tenants::home');
    $routes->get('notifications', 'Tenants::notifications');
    $routes->get('notifications/open/(:num)', 'Tenants::openNotification/$1');
    $routes->post('notifications/read/(:num)', 'Tenants::markNotificationRead/$1');
    $routes->post('notifications/read-all', 'Tenants::markAllNotificationsRead');
    $routes->post('notifications/household-fingerprint/allow/(:num)', 'Tenants::allowHouseholdFingerprint/$1');
    $routes->post('notifications/household-fingerprint/deny/(:num)', 'Tenants::denyHouseholdFingerprint/$1');
    $routes->post('notifications/errorpinattempt/(:num)', 'Tenants::handlePinErrorNotification/$1');
    $routes->get('dashboard', 'Tenants::dashboard');
    $routes->get('pin', 'Tenants::pin');
    $routes->post('pin/change', 'Tenants::changePin');
    $routes->post('pin/verify-password', 'Tenants::verifyPinViewPassword');
    $routes->get('monthly-dues', 'Tenants::monthlyDues');
    $routes->get('report-concern', 'Tenants::reportConcern');
    $routes->get('amenities', 'Tenants::amenities');
    $routes->get('history', 'Tenants::history');
    $routes->get('contact', 'Tenants::history'); // Alias for contact us
    $routes->get('pads', 'Tenants::pads');
    $routes->get('rents', 'Tenants::rents');
    $routes->get('rent', 'Tenants::rents'); // Alias for rent
    
    // Tenant Booking Routes
    $routes->get('booking', 'Tenants::booking');
    $routes->post('booking/submit', 'Tenants::submitBooking');
    $routes->post('booking/submit-with-payment', 'Tenants::submitBookingWithPayment');
    $routes->post('submitBookingWithPayment', 'Tenants::submitBookingWithPayment');
    $routes->get('booking-status/(:num)', 'Tenants::bookingStatus/$1');
    $routes->get('mybookings', 'Tenants::mybookings');
    $routes->get('bookings', 'Tenants::bookings');
    $routes->get('bookings/all', 'Tenants::allBookings');
    $routes->get('fees', 'Tenants::fees');
    $routes->post('submitSchedulePayment', 'Tenants::submitSchedulePayment');
    $routes->post('renewContract', 'Tenants::renewContract');
    $routes->get('receipts/(:segment)', 'Tenants::serveReceipt/$1');
    $routes->get('schedule', 'Tenants::visits');
    
    // Tenant Visit Schedule Routes
    $routes->get('visit/schedule', 'Tenants::scheduleVisit');
    $routes->post('visit/submit', 'Tenants::submitVisit');
});


