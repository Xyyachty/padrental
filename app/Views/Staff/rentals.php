<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rentals Management - Pad Staff</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'ateneo-blue': '#003A6B',
                        'blue-sapphire': '#1B5886',
                        'queen-blue': '#3776A1',
                        'silver-lake': '#5293BB',
                        'iceberg': '#6EB1D6',
                        'baby-blue': '#89CFF1'
                    }
                }
            }
        }
    </script>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        :root {
            --primary: #003A6B;
            --primary-dark: #1B5886;
            --secondary: #3776A1;
            --accent: #5293BB;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --dark: #1e293b;
            --light: #f8fafc;
            --sidebar-bg: #003A6B;
            --sidebar-hover: rgba(55, 118, 161, 0.1);
            --card-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        body {
            background: linear-gradient(135deg, #f8fafc 0%, #E8F4F8 100%);
            color: #334155;
            line-height: 1.6;
            min-height: 100vh;
            width: 100%;
            overflow-x: hidden;
        }

        @keyframes fadeIn {
            to { opacity: 1; }
        }

        .page-wrapper {
            width: 100%;
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 256px;
            background: linear-gradient(135deg, #003A6B, #5293BB);
            color: white;
            padding: 0;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
            box-shadow: 4px 0 15px rgba(0,0,0,0.1);
            z-index: 1000;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
        }

        .sidebar-header {
            padding: 24px 24px 16px;
            border-bottom: none;
            margin-bottom: 8px;
        }

        .sidebar-logo {
            font-size: 1.25rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 12px;
            color: white;
        }

        .sidebar-logo-icon {
            width: 48px;
            height: 48px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            box-shadow: none;
        }

        .sidebar-menu {
            list-style: none;
            flex: 1;
            padding: 0 24px 12px;
        }

        .sidebar-menu li {
            margin-bottom: 8px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            padding: 13px 16px;
            color: rgba(255,255,255,0.88);
            text-decoration: none;
            transition: var(--transition);
            gap: 12px;
            font-size: 0.93rem;
            border-left: 4px solid transparent;
            border-radius: 12px;
        }

        .sidebar-menu a:hover {
            background: linear-gradient(90deg, rgba(137,207,241,0.2), transparent);
            border-left-color: #89CFF1;
            color: white;
        }

        .sidebar-menu a.active {
            background: linear-gradient(90deg, rgba(55, 118, 161, 0.2), transparent);
            color: white;
            border-left: 4px solid #3776A1;
        }

        .sidebar-menu-icon {
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1;
        }

        .profile-dropdown {
            position: relative;
            margin-top: auto;
            padding: 20px;
            border-top: 1px solid rgba(255,255,255,0.16);
        }

        .profile-trigger {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            background: rgba(255,255,255,0.05);
            border-radius: 12px;
            cursor: pointer;
            transition: var(--transition);
        }

        .profile-trigger:hover {
            background: rgba(255,255,255,0.1);
        }

        .profile-avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            box-shadow: 0 4px 10px rgba(0, 58, 107, 0.3);
        }

        .profile-info {
            flex: 1;
        }

        .profile-name {
            font-weight: 600;
            font-size: 0.92rem;
        }

        .profile-role {
            font-size: 0.8rem;
            opacity: 0.7;
        }

        .dropdown-arrow {
            transition: transform 0.3s;
            font-size: 0.8rem;
        }

        .dropdown-arrow.open {
            transform: rotate(180deg);
        }

        .dropdown-menu {
            position: absolute;
            bottom: 100%;
            left: 20px;
            right: 20px;
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            overflow: hidden;
            opacity: 0;
            visibility: hidden;
            transform: translateY(10px);
            transition: var(--transition);
            z-index: 1001;
        }

        .dropdown-menu.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .dropdown-item {
            display: flex;
            align-items: center;
            padding: 14px 16px;
            color: #334155;
            text-decoration: none;
            transition: background-color 0.3s;
            gap: 12px;
            font-size: 0.9rem;
        }

        .dropdown-item:hover {
            background-color: #f1f5f9;
        }

        .dropdown-item:first-child {
            border-bottom: 1px solid #e2e8f0;
        }

        .dropdown-icon {
            width: 18px;
            height: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #64748b;
        }

        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            background-color: transparent;
            min-width: 0;
            opacity: 0;
            transform: translateY(10px);
            transition: opacity 0.24s ease, transform 0.24s ease;
            will-change: opacity, transform;
        }

        .main-content.page-ready {
            opacity: 1;
            transform: translateY(0);
        }

        .main-content.page-leaving {
            opacity: 0;
            transform: translateY(8px);
            pointer-events: none;
        }

        @media (prefers-reduced-motion: reduce) {
            .main-content,
            .main-content.page-ready,
            .main-content.page-leaving {
                opacity: 1 !important;
                transform: none !important;
                transition: none !important;
            }
        }

        header {
            background-color: white;
            padding: 1.5rem 2rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 100%;
        }

        .header-title {
            font-size: 1.8rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .header-subtitle {
            font-size: 0.92rem;
            color: #64748b;
            margin-top: 0.2rem;
            font-weight: 500;
        }

        .header-actions {
            display: flex;
            gap: 10px;
        }

        .time-widget {
            display: flex;
            align-items: center;
            gap: 0.55rem;
            padding: 0.48rem 0.8rem;
            border-radius: 10px;
            background: #eaf4fb;
            border: 1px solid rgba(82, 147, 187, 0.22);
            color: #1e3a8a;
        }

        .time-info {
            display: flex;
            flex-direction: column;
            line-height: 1.1;
        }

        .time-val {
            font-size: 0.84rem;
            font-weight: 700;
            color: #003A6B;
        }

        .date-val {
            font-size: 0.72rem;
            color: #3776A1;
        }

        .header-btn {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f1f5f9;
            color: #64748b;
            border: none;
            cursor: pointer;
            transition: var(--transition);
            position: relative;
            text-decoration: none;
        }

        .header-btn:hover {
            background-color: #e2e8f0;
            color: var(--primary);
        }

        .header-btn .badge {
            position: absolute;
            top: 6px;
            right: 6px;
            min-width: 16px;
            height: 16px;
            line-height: 16px;
            text-align: center;
            border-radius: 999px;
            background: #ef4444;
            color: #fff;
            font-size: 10px;
            font-weight: 700;
            padding: 0 4px;
        }

        .notification-menu {
            position: relative;
        }

        .notification-dropdown {
            display: none;
            position: absolute;
            top: calc(100% + 8px);
            right: 0;
            min-width: 300px;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.12);
            padding: 8px;
            z-index: 130;
        }

        .notification-dropdown.show {
            display: block;
        }

        .notification-dropdown-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 8px;
            color: #0f172a;
            text-decoration: none;
            font-size: 0.88rem;
            font-weight: 600;
        }

        .notification-dropdown-item:hover {
            background: #f1f5f9;
        }

        .header-profile-btn {
            height: 42px;
            border-radius: 999px;
            border: 1px solid #cde3f2;
            background: #eaf4fb;
            color: #1e3a8a;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 0 10px 0 8px;
            cursor: pointer;
            transition: var(--transition);
        }

        .header-profile-btn:hover {
            background: #dbeef9;
        }

        .header-profile-avatar {
            width: 28px;
            height: 28px;
            border-radius: 999px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
        }

        .header-profile-dropdown {
            display: none;
            position: absolute;
            right: 0;
            top: 100%;
            margin-top: 0.5rem;
            min-width: 180px;
            border-radius: 12px;
            background: #fff;
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.12);
            border: 1px solid #e5e7eb;
            z-index: 120;
            overflow: hidden;
        }

        .header-profile-dropdown.show {
            display: block;
        }

        .header-profile-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            color: #ef4444;
            text-decoration: none;
            font-size: 0.88rem;
        }

        .header-profile-item:hover {
            background: #fef2f2;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .header-content {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .header-actions {
                width: 100%;
                justify-content: space-between;
            }
        }
        
        .tab-content {
            display: none;
        }
        .tab-content.active {
            display: block;
            animation: fadeIn 0.3s ease-out;
        }
        
        /* CSS-only tab switching */
        /* Default: Show requests tab first */
        #requests {
            display: block;
        }

        #unpaid {
            display: none;
        }
        
        #paid {
            display: none;
        }
        
        /* When unpaid is targeted */
        #unpaid:target {
            display: block !important;
        }
        body:has(#unpaid:target) #requests {
            display: none !important;
        }
        body:has(#unpaid:target) #paid {
            display: none !important;
        }

        /* When paid is targeted */
        #paid:target {
            display: block !important;
        }
        body:has(#paid:target) #unpaid {
            display: none !important;
        }
        body:has(#paid:target) #requests {
            display: none !important;
        }

        /* When requests is explicitly targeted */
        #requests:target {
            display: block !important;
        }
        body:has(#requests:target) #unpaid {
            display: none !important;
        }
        body:has(#requests:target) #paid {
            display: none !important;
        }

        /* Tab button active state via CSS */
        .tab-btn {
            border-bottom: 3px solid transparent;
            transition: color 0.15s, border-color 0.15s;
        }
        /* Default active: requests */
        .tab-btn[href="#requests"] {
            color: #1B5886;
            border-bottom-color: #1B5886;
        }
        body:has(#unpaid:target) .tab-btn[href="#requests"] {
            color: #6b7280;
            border-bottom-color: transparent;
        }
        body:has(#unpaid:target) .tab-btn[href="#unpaid"] {
            color: #1B5886;
            border-bottom-color: #1B5886;
        }
        body:has(#paid:target) .tab-btn[href="#requests"] {
            color: #6b7280;
            border-bottom-color: transparent;
        }
        body:has(#paid:target) .tab-btn[href="#paid"] {
            color: #1B5886;
            border-bottom-color: #1B5886;
        }
        body:has(#requests:target) .tab-btn[href="#unpaid"],
        body:has(#requests:target) .tab-btn[href="#paid"] {
            color: #6b7280;
            border-bottom-color: transparent;
        }
        
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
            backdrop-filter: blur(5px);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }
        
        .modal-content {
            background-color: white;
            border-radius: 16px;
            width: 90%;
            max-width: 600px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 20px 50px rgba(0,0,0,0.2);
            animation: modalSlideIn 0.3s ease-out;
        }

        /* Keep SweetAlert dialogs above custom full-screen cash modal (z-index: 9999). */
        .swal2-container {
            z-index: 20000 !important;
        }
        
        @keyframes modalSlideIn {
            from {
                transform: translateY(-50px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
    </style>
</head>
<body>
    <?php
        $bookingModel = new \App\Models\BookingModel();
        $pendingCount = $bookingModel->getPendingCount();
    ?>
    <div class="page-wrapper">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-logo">
                    <div class="sidebar-logo-icon">
                        <i class="fas fa-home"></i>
                    </div>
                    <span>Pad Staff</span>
                </div>
            </div>

            <ul class="sidebar-menu">
                <li>
                    <a href="<?= base_url('staff/dashboard') ?>">
                        <span class="sidebar-menu-icon"><i class="fas fa-tachometer-alt"></i></span>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="<?= base_url('staff/pads') ?>">
                        <span class="sidebar-menu-icon"><i class="fas fa-home"></i></span>
                        <span>Pads</span>
                    </a>
                </li>
                <li>
                    <a href="<?= base_url('staff/tenants') ?>">
                        <span class="sidebar-menu-icon"><i class="fas fa-users"></i></span>
                        <span>Tenants</span>
                    </a>
                </li>
                <li>
                    <a href="<?= base_url('staff/bookings') ?>">
                        <span class="sidebar-menu-icon"><i class="fas fa-calendar-check"></i></span>
                        <span>Bookings</span>
                        <?php if ($pendingCount > 0): ?>
                            <span class="badge" style="background: var(--danger); color: white; padding: 2px 6px; border-radius: 4px; font-size: 0.65rem; margin-left: auto;"><?= $pendingCount ?></span>
                        <?php endif; ?>
                    </a>
                </li>
                <li>
                    <a href="<?= base_url('staff/rentals') ?>" class="active">
                        <span class="sidebar-menu-icon"><i class="fas fa-file-contract"></i></span>
                        <span>Rentals</span>
                    </a>
                </li>
                <li>
                    <a href="<?= base_url('staff/reports') ?>">
                        <span class="sidebar-menu-icon"><i class="fas fa-chart-bar"></i></span>
                        <span>Reports</span>
                    </a>
                </li>
            </ul>

            <div class="profile-dropdown">
                <div class="profile-trigger" onclick="toggleProfileDropdown()">
                    <div class="profile-avatar">S</div>
                    <div class="profile-info">
                        <div class="profile-name">Staff User</div>
                        <div class="profile-role">Staff</div>
                    </div>
                    <div class="dropdown-arrow" id="dropdown-arrow">▼</div>
                </div>

                <div class="dropdown-menu" id="profile-dropdown-menu">
                    <a href="#" class="dropdown-item">
                        <span class="dropdown-icon"><i class="fas fa-user"></i></span>
                        <span>Profile</span>
                    </a>
                    <a href="<?= base_url('auth/logout') ?>" class="dropdown-item">
                        <span class="dropdown-icon"><i class="fas fa-sign-out-alt"></i></span>
                        <span>Logout</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Top Header -->
            <header>
                <div class="header-content">
                    <div>
                        <div class="header-title">Rentals Management</div>
                        <div class="header-subtitle">Manage payments, send reminders, and track rental transactions</div>
                    </div>
                    <div class="header-actions">
                        <div class="time-widget">
                            <i class="far fa-clock"></i>
                            <div class="time-info">
                                <span class="time-val" id="ph-time">00:00:00</span>
                                <span class="date-val" id="ph-date">Loading...</span>
                            </div>
                        </div>
                        <div class="notification-menu">
                            <button type="button" class="header-btn notification-bell-btn" aria-label="Notifications menu">
                                <i class="fas fa-bell"></i>
                                <span id="staff-notification-badge" class="badge" style="<?= !empty($notificationCount) ? '' : 'display:none;' ?>"><?= esc((string) min((int) ($notificationCount ?? 0), 99)) ?></span>
                            </button>
                            <div class="notification-dropdown">
                                <div style="padding: 10px 12px; border-bottom: 1px solid #e5e7eb; font-size: 1rem; font-weight: 700; color: #2563eb;">Notifications</div>
                                <div style="max-height: 320px; overflow-y: auto;">
                                    <?php if (!empty($recentNotifications)): ?>
                                        <?php foreach ($recentNotifications as $index => $notice): ?>
                                            <?php
                                                $noticeType = strtolower((string) ($notice['type'] ?? 'info'));
                                                $titleColor = '#2563eb';
                                                if ($noticeType === 'success') {
                                                    $titleColor = '#16a34a';
                                                } elseif ($noticeType === 'warning') {
                                                    $titleColor = '#ea580c';
                                                } elseif ($noticeType === 'danger' || $noticeType === 'error') {
                                                    $titleColor = '#dc2626';
                                                }

                                                $noticeDate = !empty($notice['date'])
                                                    ? date('M j, Y g:i A', strtotime((string) $notice['date']))
                                                    : 'Just now';
                                                $isLastNotice = $index === (count($recentNotifications) - 1);
                                            ?>
                                            <div data-notification-id="notif-<?= esc((string) ($notice['id'] ?? ($index + 1))) ?>" data-open-url="<?= esc((string) ($notice['open_url'] ?? base_url('staff/notifications'))) ?>" style="padding: 12px;<?= $isLastNotice ? '' : ' border-bottom: 1px solid #e5e7eb;' ?>">
                                                <p style="font-size: 1rem; font-weight: 700; color: <?= esc($titleColor) ?>;"><?= esc((string) ($notice['title'] ?? 'Notification')) ?></p>
                                                <p style="font-size: 0.92rem; color: #4b5563; margin-top: 4px; line-height: 1.35;"><?= esc((string) ($notice['message'] ?? '')) ?></p>
                                                <p style="font-size: 0.95rem; color: #06b6d4; margin-top: 6px; font-weight: 600;"><?= esc($noticeDate) ?></p>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <div style="padding: 12px;">
                                            <p style="font-size: 0.92rem; color: #64748b; line-height: 1.35;">No notifications yet.</p>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <a href="<?= base_url('staff/notifications') ?>" class="notification-dropdown-item" style="justify-content: center; border-top: 1px solid #e5e7eb; color: #06b6d4;">
                                    <span>View all notifications</span>
                                </a>
                            </div>
                        </div>

                        <div style="position: relative;">
                            <button id="headerProfileBtn" class="header-profile-btn" type="button">
                                <span class="header-profile-avatar"><i class="fas fa-user"></i></span>
                                <i class="fas fa-chevron-down" style="font-size: 0.72rem;"></i>
                            </button>
                            <div id="headerProfileDropdown" class="header-profile-dropdown">
                                <a href="<?= base_url('auth/logout') ?>" class="header-profile-item">
                                    <i class="fas fa-sign-out-alt"></i>
                                    <span>Logout</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Content Section -->
            <section class="p-6">
                <?php if (!empty($isCaretakerScoped)): ?>
                    <div class="mb-4 rounded-xl border px-4 py-3 <?= ((int)($assignedPadCount ?? 0) === 0) ? 'border-red-200 bg-red-50 text-red-800' : 'border-blue-200 bg-blue-50 text-blue-800' ?>">
                        <?php if ((int)($assignedPadCount ?? 0) === 0): ?>
                            <p class="font-semibold"><i class="fas fa-triangle-exclamation mr-1"></i>No assigned pads found.</p>
                            <p class="text-sm mt-1">Rental records will appear once admin assigns pads to your caretaker account.</p>
                        <?php else: ?>
                            <p class="font-semibold"><i class="fas fa-circle-info mr-1"></i>Scoped rentals view enabled.</p>
                            <p class="text-sm mt-1">You are viewing rental records for your <?= (int)$assignedPadCount ?> assigned pad<?= (int)$assignedPadCount !== 1 ? 's' : '' ?> only.</p>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <?php
                // Build tab datasets once so badge counts always match visible rows.
                $requestsCount = isset($pendingVerifications) ? count($pendingVerifications) : 0;
                $todayDate = date('Y-m-d');
                $currentMonth = date('Y-m');
                $unpaidRentals = [];
                $paidRentals = [];

                if (!empty($rentals)) {
                    foreach ($rentals as $rental) {
                        $currentDueDate = trim((string) ($rental['current_due_date'] ?? ''));
                        $currentDueStatus = strtolower(trim((string) ($rental['current_due_status'] ?? '')));
                        $paymentMethodNormalized = strtolower(trim((string) ($rental['payment_method'] ?? '')));
                        $isPayOnArrivalBooking = in_array($paymentMethodNormalized, ['cash', 'pay-arrival'], true);
                        $hasOpenDue = $currentDueDate !== '' && in_array($currentDueStatus, ['pending', 'overdue'], true);
                        $daysUntilDue = null;

                        if ($hasOpenDue) {
                            $daysUntilDue = (strtotime($currentDueDate) - strtotime($todayDate)) / 86400;
                            if ($daysUntilDue <= 6 && !$isPayOnArrivalBooking) {
                                $unpaidRentals[] = $rental;
                            }
                        }

                        $hasFutureOpenDueOutsideWindow = $hasOpenDue && $daysUntilDue !== null && $daysUntilDue > 6;
                        $isAwaitingInitialCash = $isPayOnArrivalBooking
                            && $hasOpenDue
                            && (int) ($rental['current_due_month_number'] ?? -1) === 0;

                        $amountPaid = (float) ($rental['amount_paid'] ?? 0);
                        $monthlyRent = (float) ($rental['monthly_rent'] ?? 0);
                        $isPaidThisMonth = !empty($rental['last_payment_date'])
                            && $amountPaid >= $monthlyRent
                            && date('Y-m', strtotime((string) $rental['last_payment_date'])) === $currentMonth;
                        $isDepositForfeitCandidate = !empty($rental['deposit_term_completed'])
                            && (
                                !empty($rental['deposit_forfeit_eligible'])
                            || !empty($rental['deposit_forfeited'])
                            || !empty($rental['deposit_returned'])
                            );

                        $scheduleRows = is_array($rental['payment_schedules'] ?? null) ? $rental['payment_schedules'] : [];
                        $hasSettledSchedule = false;
                        $hasUnremittedCashCollection = false;
                        foreach ($scheduleRows as $scheduleRow) {
                            $scheduleStatus = strtolower(trim((string)($scheduleRow['status'] ?? 'pending')));
                            if (in_array($scheduleStatus, ['paid', 'pending_verification'], true)) {
                                $hasSettledSchedule = true;
                            }

                            if ($scheduleStatus !== 'paid') {
                                continue;
                            }

                            $scheduleMethod = strtolower(trim((string)($scheduleRow['payment_method'] ?? '')));
                            if (!in_array($scheduleMethod, ['cash', 'pay-arrival'], true)) {
                                continue;
                            }

                            $scheduleReference = strtoupper(trim((string)($scheduleRow['payment_reference'] ?? '')));
                            $scheduleNotesLower = strtolower(trim((string)($scheduleRow['notes'] ?? '')));
                            $isRemitted = strpos($scheduleReference, 'REMIT-CASH-') === 0
                                || strpos($scheduleNotesLower, 'submitted for admin remittance verification') !== false;

                            if (!$isRemitted) {
                                $hasUnremittedCashCollection = true;
                                break;
                            }
                        }

                        $isSettledWithoutOpenDue = $hasSettledSchedule && !$hasOpenDue;

                        if (($isPaidThisMonth || $hasUnremittedCashCollection || $isDepositForfeitCandidate || $hasFutureOpenDueOutsideWindow || $isSettledWithoutOpenDue) && !$isAwaitingInitialCash) {
                            $paidRentals[] = $rental;
                        }
                    }
                }

                $unpaidCount = count($unpaidRentals);
                $paidCount = count($paidRentals);
                ?>
                
                <!-- Tab Navigation -->
                <div class="flex border-b border-gray-200 mb-6">
                    <a href="#requests" class="tab-btn px-6 py-3 font-semibold text-gray-500 flex items-center">
                        Payment Requests
                        <?php if ($requestsCount > 0): ?>
                            <span class="ml-2 px-2 py-0.5 text-xs rounded-full bg-blue-600 text-white animate-pulse"><?= $requestsCount ?></span>
                        <?php endif; ?>
                    </a>
                    <a href="#unpaid" class="tab-btn px-6 py-3 font-semibold text-gray-500 flex items-center">
                        Unpaid
                        <?php if ($unpaidCount > 0): ?>
                            <span class="ml-2 px-2 py-0.5 text-xs rounded-full bg-orange-500 text-white"><?= $unpaidCount ?></span>
                        <?php endif; ?>
                    </a>
                    <a href="#paid" class="tab-btn px-6 py-3 font-semibold text-gray-500 flex items-center">
                        Paid
                        <?php if ($paidCount > 0): ?>
                            <span class="ml-2 px-2 py-0.5 text-xs rounded-full bg-green-500 text-white"><?= $paidCount ?></span>
                        <?php endif; ?>
                    </a>
                </div>
                
                <!-- Payment Requests Tab -->
                <div id="requests" class="tab-content">
                    <div class="bg-white rounded-xl shadow-md overflow-hidden">
                        <div class="p-6 border-b border-gray-200 flex justify-between items-center">
                            <div>
                                <h3 class="text-xl font-bold text-ateneo-blue">Payment Requests (View Only)</h3>
                                <p class="text-sm text-gray-500 mt-1">Includes tenant online payment submissions awaiting admin verification.</p>
                            </div>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tenant</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pad</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Month</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Method</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Reference</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Submitted</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <?php if (!empty($pendingVerifications)): ?>
                                        <?php foreach ($pendingVerifications as $pv): ?>
                                            <?php
                                                $pvMethod = $pv['payment_method'] ?? '';
                                                $pvMethodLabel = $pvMethod === 'gcash' ? 'GCash' : ($pvMethod === 'paymaya' ? 'PayMaya' : ucfirst($pvMethod));
                                                $pvMethodColor = in_array($pvMethod, ['gcash', 'paymaya']) ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-700';
                                                $pvDate = $pv['payment_date'] ? date('M d, Y g:i A', strtotime($pv['payment_date'])) : '&mdash;';
                                                $pvDueDate = $pv['month_label'] ?? ($pv['due_date'] ? date('F Y', strtotime($pv['due_date'])) : '&mdash;');
                                                $pvDisplayAmount = (float)($pv['amount_total'] ?? $pv['amount'] ?? 0);
                                                $pvScheduleCount = (int)($pv['schedule_count'] ?? 1);
                                            ?>
                                            <tr class="hover:bg-gray-50 transition">
                                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">#<?= str_pad($pv['id'], 6, '0', STR_PAD_LEFT) ?></td>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <p class="text-sm font-semibold text-gray-900"><?= esc($pv['tenant_name']) ?></p>
                                                    <p class="text-xs text-gray-400"><?= esc($pv['tenant_email']) ?></p>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Pad <?= esc($pv['pad_id']) ?></td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 font-medium"><?= $pvDueDate ?></td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900">
                                                    &#8369;<?= number_format($pvDisplayAmount, 2) ?>
                                                    <?php if ($pvScheduleCount > 1): ?>
                                                        <div class="text-xs text-gray-400 font-normal"><?= $pvScheduleCount ?> months in one transaction</div>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <span class="px-2 py-1 text-xs font-semibold rounded-full <?= $pvMethodColor ?>"><?= $pvMethodLabel ?></span>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm font-mono text-gray-700"><?= esc($pv['payment_reference'] ?? '&mdash;') ?></td>
                                                <td class="px-6 py-4 whitespace-nowrap text-xs text-gray-500"><?= $pvDate ?></td>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <button onclick="openVerifyModal(<?= $pv['id'] ?>, '<?= esc($pv['tenant_name']) ?>', 'Pad <?= esc($pv['pad_id']) ?>', '<?= $pvDueDate ?>', <?= $pvDisplayAmount ?>, '<?= $pvMethodLabel ?>', '<?= esc($pv['payment_reference'] ?? '') ?>', '<?= esc($pv['payment_receipt'] ?? '') ?>')"
                                                        class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-lg transition">
                                                        <i class="fas fa-eye mr-1"></i> View
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="9" class="px-6 py-12 text-center">
                                                <div class="flex flex-col items-center justify-center">
                                                    <i class="fas fa-check-circle text-green-300 text-6xl mb-4"></i>
                                                    <p class="text-gray-500 text-lg font-medium">No Pending Payment Requests</p>
                                                    <p class="text-gray-400 text-sm mt-2">Tenant online payment submissions will appear here</p>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Unpaid Payments Tab -->
                <div id="unpaid" class="tab-content">
                    <!-- Info Banner -->
                    <div class="mb-6 bg-blue-50 border-l-4 border-blue-500 p-4 rounded-lg">
                        <div class="flex items-start">
                            <i class="fas fa-info-circle text-blue-500 mt-0.5 mr-3"></i>
                            <div>
                                <p class="text-sm text-blue-800 font-medium">Tab Explanation</p>
                                <p class="text-sm text-blue-700 mt-1">
                                    <strong>Unpaid Tab:</strong> Shows due soon and overdue unpaid monthly dues.
                                    <br>
                                    <strong>Paid Tab:</strong> Shows paid or already-collected rental records for payment tracking and remittance.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-md overflow-hidden">
                        <div class="p-6 border-b border-gray-200 flex justify-between items-center">
                            <h3 class="text-xl font-bold text-ateneo-blue">Unpaid Payments</h3>
                            <div class="relative">
                                <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                                <input type="text" placeholder="Search unpaid payments..." id="search-unpaid-input" class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-sapphire">
                            </div>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ref. No.</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tenant</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pad</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Monthly Rent</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount Due</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Due Date</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="unpaid-table" class="bg-white divide-y divide-gray-200">
                                    <?php if (!empty($rentals)): ?>
                                        <?php if (!empty($unpaidRentals)): ?>
                                            <?php foreach ($unpaidRentals as $rental): ?>
                                                <?php
                                                $monthlyRent = (float)($rental['current_due_rent'] ?? $rental['monthly_rent'] ?? 0);
                                                $depositAmount = (float)($rental['current_due_deposit'] ?? 0);
                                                $tenantDepositAmount = (float)($rental['deposit_amount'] ?? 0);
                                                $currentDueDateRaw = $rental['current_due_date'] ?? null;
                                                $totalDue = (float)($rental['current_due_amount'] ?? ($monthlyRent + $depositAmount));
                                                $amountPaidSoFar = 0.0;

                                                $dueDate = !empty($currentDueDateRaw)
                                                    ? date('F d, Y', strtotime($currentDueDateRaw))
                                                    : '—';

                                                $today = date('Y-m-d');
                                                $dueDateCheck = !empty($currentDueDateRaw) ? date('Y-m-d', strtotime($currentDueDateRaw)) : $today;
                                                $daysUntilDue = (int)floor((strtotime($dueDateCheck) - strtotime($today)) / 86400);
                                                $isPastDue = $daysUntilDue < 0;
                                                ?>
                                                <tr class="rental-row hover:bg-gray-50 transition">
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">#<?= str_pad($rental['id'], 6, '0', STR_PAD_LEFT) ?></td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= esc($rental['tenant_name']) ?></td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Pad <?= esc($rental['pad_id']) ?></td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">₱<?= number_format($monthlyRent, 2) ?></td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-indigo-600">₱<?= number_format($totalDue, 2) ?></td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                                        <div class="flex flex-col gap-1">
                                                            <span class="text-gray-700 font-medium"><?= $dueDate ?></span>
                                                            <?php if ($isPastDue): ?>
                                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-bold bg-red-100 text-red-700">
                                                                    <i class="fas fa-exclamation-circle"></i> Overdue (<?= abs($daysUntilDue) ?> day<?= abs($daysUntilDue) !== 1 ? 's' : '' ?> ago)
                                                                </span>
                                                            <?php elseif ($daysUntilDue === 0): ?>
                                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-bold bg-orange-100 text-orange-700 animate-pulse">
                                                                    <i class="fas fa-clock"></i> Due Today!
                                                                </span>
                                                            <?php elseif ($daysUntilDue <= 3): ?>
                                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-bold bg-yellow-100 text-yellow-700">
                                                                    <i class="fas fa-hourglass-half"></i> Due in <?= $daysUntilDue ?> day<?= $daysUntilDue !== 1 ? 's' : '' ?>
                                                                </span>
                                                            <?php else: ?>
                                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold bg-blue-50 text-blue-600">
                                                                    <i class="fas fa-calendar-alt"></i> <?= $daysUntilDue ?> days left
                                                                </span>
                                                            <?php endif; ?>
                                                        </div>
                                                    </td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                                        <button onclick="viewDetail(<?= $rental['id'] ?>, '<?= esc($rental['tenant_name']) ?>', '<?= esc($rental['pad_id']) ?>', <?= $monthlyRent ?>, <?= $tenantDepositAmount ?>, <?= $amountPaidSoFar ?>, '<?= esc($rental['payment_method'] ?? '') ?>', '<?= $rental['last_payment_date'] ?? '' ?>', '<?= $rental['rent_start_date'] ?? '' ?>', '<?= $rental['rent_end_date'] ?? '' ?>', <?= (int)($rental['duration_months'] ?? 0) ?>)" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                                                            <i class="fas fa-eye"></i> View Detail
                                                        </button>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="7" class="px-6 py-12 text-center">
                                                    <div class="flex flex-col items-center justify-center">
                                                        <i class="fas fa-check-circle text-green-300 text-6xl mb-4"></i>
                                                        <p class="text-gray-500 text-lg font-medium">No Urgent Payments!</p>
                                                        <p class="text-gray-400 text-sm mt-2">No rentals due within the next 6 days</p>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="7" class="px-6 py-12 text-center">
                                                <div class="flex flex-col items-center justify-center">
                                                    <i class="fas fa-inbox text-gray-300 text-6xl mb-4"></i>
                                                    <p class="text-gray-500 text-lg font-medium">No Approved Rentals Yet</p>
                                                    <p class="text-gray-400 text-sm mt-2">Approved bookings will appear here for payment management</p>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>

                        <div class="px-6 py-4 flex justify-between items-center border-t border-gray-200">
                            <div class="text-sm text-gray-500">
                                Showing <span id="unpaidStartRecord">1</span> to <span id="unpaidEndRecord">5</span> of <span id="unpaidTotalRecords">0</span> results
                            </div>
                            <div class="flex items-center space-x-2">
                                <button id="unpaidPrevBtn" class="px-4 py-2 border border-gray-300 rounded-lg text-blue-sapphire hover:bg-gray-50">
                                    <i class="fas fa-chevron-left"></i> Previous
                                </button>
                                <div id="unpaidPageNumbers" class="flex items-center space-x-1"></div>
                                <button id="unpaidNextBtn" class="px-4 py-2 border border-gray-300 rounded-lg text-blue-sapphire hover:bg-gray-50">
                                    Next <i class="fas fa-chevron-right"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Paid Payments Tab -->
                <div id="paid" class="tab-content">
                    <div class="bg-white rounded-xl shadow-md overflow-hidden">
                        <div class="p-6 border-b border-gray-200 flex justify-between items-center">
                            <h3 class="text-xl font-bold text-ateneo-blue">Paid Payments</h3>
                            <div class="relative">
                                <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                                <input type="text" placeholder="Search paid payments..." id="search-paid-input" class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-sapphire">
                            </div>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ref. No.</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tenant</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pad</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Deposit</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Payment Date</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Next Payment</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Method</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="paid-table" class="bg-white divide-y divide-gray-200">
                                    <?php if (!empty($rentals)): ?>
                                        <?php if (!empty($paidRentals)): ?>
                                            <?php foreach ($paidRentals as $rental): ?>
                                                <?php
                                                $monthlyRent = $rental['monthly_rent'] ?? 0;
                                                $depositAmount = $rental['deposit_amount'] ?? 0;
                                                $amountPaidSoFar = (float)($rental['amount_paid'] ?? 0);
                                                $depositReturnTrackingEnabled = !empty($rental['deposit_return_tracking_enabled']);
                                                $depositForfeitEligible = !empty($rental['deposit_forfeit_eligible']);
                                                $depositForfeited = !empty($rental['deposit_forfeited']);
                                                $depositForfeitReason = trim((string)($rental['deposit_forfeit_reason'] ?? ''));
                                                $depositReturned = !empty($rental['deposit_returned']);
                                                $depositReturnedAt = !empty($rental['deposit_returned_at'])
                                                    ? date('M d, Y g:i A', strtotime($rental['deposit_returned_at']))
                                                    : '';
                                                $depositReturnReason = trim((string)($rental['deposit_return_reason'] ?? ''));
                                                $depositTermCompleted = !empty($rental['deposit_term_completed']);
                                                $depositActionLockedReason = $depositReturnReason !== ''
                                                    ? $depositReturnReason
                                                    : 'Deposit action is available only after the full rent term is completed.';
                                                $paymentMethod = strtolower(trim((string)($rental['payment_method'] ?? '')));

                                                $scheduleRows = is_array($rental['payment_schedules'] ?? null) ? $rental['payment_schedules'] : [];
                                                $lastPaymentDateRaw = trim((string)($rental['last_payment_date'] ?? ''));
                                                $lastPaymentTimestamp = $lastPaymentDateRaw !== '' ? strtotime($lastPaymentDateRaw) : false;
                                                if ($lastPaymentTimestamp !== false && $lastPaymentTimestamp <= 0) {
                                                    $lastPaymentTimestamp = false;
                                                }

                                                $latestPaidScheduleTimestamp = false;
                                                $allSchedulesPaid = !empty($scheduleRows);
                                                foreach ($scheduleRows as $scheduleRow) {
                                                    $scheduleStatus = strtolower(trim((string)($scheduleRow['status'] ?? 'pending')));
                                                    if ($scheduleStatus !== 'paid') {
                                                        $allSchedulesPaid = false;
                                                        continue;
                                                    }

                                                    $schedulePaymentDateRaw = trim((string)($scheduleRow['payment_date'] ?? ''));
                                                    if ($schedulePaymentDateRaw === '') {
                                                        continue;
                                                    }

                                                    $schedulePaymentTimestamp = strtotime($schedulePaymentDateRaw);
                                                    if ($schedulePaymentTimestamp === false || $schedulePaymentTimestamp <= 0) {
                                                        continue;
                                                    }

                                                    if ($latestPaidScheduleTimestamp === false || $schedulePaymentTimestamp > $latestPaidScheduleTimestamp) {
                                                        $latestPaidScheduleTimestamp = $schedulePaymentTimestamp;
                                                    }
                                                }

                                                if ($latestPaidScheduleTimestamp !== false && ($lastPaymentTimestamp === false || $latestPaidScheduleTimestamp > $lastPaymentTimestamp)) {
                                                    $lastPaymentTimestamp = $latestPaidScheduleTimestamp;
                                                }

                                                $paymentDateFormatted = $lastPaymentTimestamp !== false
                                                    ? date('F d, Y', $lastPaymentTimestamp)
                                                    : 'Not yet paid';

                                                $rentEndDateRaw = trim((string)($rental['rent_end_date'] ?? ''));
                                                $isRentTermEnded = $rentEndDateRaw !== '' && strtotime($rentEndDateRaw) < strtotime($todayDate);

                                                if ($allSchedulesPaid && $isRentTermEnded) {
                                                    $nextPaymentMonth = 'Completed';
                                                } elseif ($allSchedulesPaid) {
                                                    $nextPaymentMonth = 'Paid in Advance';
                                                } elseif (!empty($rental['current_due_date'])) {
                                                    $nextPaymentMonth = date('F d, Y', strtotime($rental['current_due_date']));
                                                } elseif ($lastPaymentTimestamp !== false) {
                                                    $nextPaymentTimestamp = strtotime('+1 month', $lastPaymentTimestamp);
                                                    $nextPaymentMonth = date('F d, Y', $nextPaymentTimestamp);
                                                } else {
                                                    $nextPaymentMonth = '—';
                                                }

                                                $paymentMethodLabel = match ($paymentMethod) {
                                                    'gcash' => 'GCash',
                                                    'paymaya' => 'PayMaya',
                                                    'cash' => 'Cash',
                                                    'pay-arrival' => 'Cash',
                                                    default => '—',
                                                };
                                                $paymentMethodClass = match ($paymentMethod) {
                                                    'gcash', 'paymaya' => 'bg-blue-100 text-blue-700',
                                                    'cash' => 'bg-emerald-100 text-emerald-700',
                                                    'pay-arrival' => 'bg-emerald-100 text-emerald-700',
                                                    default => 'bg-gray-100 text-gray-600',
                                                };

                                                $hasUnremittedCash = false;
                                                $hasAnyCashCollection = false;
                                                $lastRemittanceReference = '';

                                                foreach ($scheduleRows as $scheduleRow) {
                                                    $scheduleStatus = strtolower(trim((string)($scheduleRow['status'] ?? 'pending')));
                                                    if ($scheduleStatus !== 'paid') {
                                                        continue;
                                                    }

                                                    $scheduleMethod = strtolower(trim((string)($scheduleRow['payment_method'] ?? '')));
                                                    if (!in_array($scheduleMethod, ['cash', 'pay-arrival'], true)) {
                                                        continue;
                                                    }

                                                    $hasAnyCashCollection = true;
                                                    $scheduleReferenceRaw = trim((string)($scheduleRow['payment_reference'] ?? ''));
                                                    $scheduleReference = strtoupper($scheduleReferenceRaw);
                                                    $scheduleNotesLower = strtolower(trim((string)($scheduleRow['notes'] ?? '')));
                                                    $isRemitted = strpos($scheduleReference, 'REMIT-CASH-') === 0
                                                        || strpos($scheduleNotesLower, 'submitted for admin remittance verification') !== false;

                                                    if ($isRemitted) {
                                                        if (strpos($scheduleReference, 'REMIT-CASH-') === 0) {
                                                            $lastRemittanceReference = $scheduleReferenceRaw;
                                                        }
                                                        continue;
                                                    }

                                                    $hasUnremittedCash = true;
                                                }

                                                if ($hasAnyCashCollection) {
                                                    $paymentMethodLabel = 'Cash';
                                                    $paymentMethodClass = 'bg-emerald-100 text-emerald-700';
                                                }

                                                $showRemittanceAction = $hasUnremittedCash;
                                                ?>
                                                <tr class="paid-row hover:bg-gray-50 transition">
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">#<?= str_pad($rental['id'], 6, '0', STR_PAD_LEFT) ?></td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= esc($rental['tenant_name']) ?></td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Pad <?= esc($rental['pad_id']) ?></td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">₱<?= number_format($monthlyRent, 2) ?></td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-blue-600">₱<?= number_format($depositAmount, 2) ?></td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= $paymentDateFormatted ?></td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-green-600"><?= $nextPaymentMonth ?></td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                                        <span class="px-2 py-1 text-xs font-semibold rounded-full <?= $paymentMethodClass ?>"><?= esc($paymentMethodLabel) ?></span>
                                                    </td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                                        <div class="flex items-center gap-2">
                                                            <button onclick="viewDetail(<?= $rental['id'] ?>, '<?= esc($rental['tenant_name']) ?>', '<?= esc($rental['pad_id']) ?>', <?= (float)$monthlyRent ?>, <?= (float)$depositAmount ?>, <?= $amountPaidSoFar ?>, '<?= esc($rental['payment_method'] ?? '') ?>', '<?= $rental['last_payment_date'] ?? '' ?>', '<?= $rental['rent_start_date'] ?? '' ?>', '<?= $rental['rent_end_date'] ?? '' ?>', <?= (int)($rental['duration_months'] ?? 0) ?>)" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                                                                <i class="fas fa-eye"></i> View Detail
                                                            </button>

                                                            <?php if ($depositReturnTrackingEnabled && !$depositTermCompleted): ?>
                                                                <button
                                                                    type="button"
                                                                    class="px-4 py-2 bg-gray-200 text-gray-500 rounded-lg cursor-not-allowed"
                                                                    title="<?= esc($depositActionLockedReason) ?>"
                                                                    disabled
                                                                >
                                                                    <i class="fas fa-ban"></i> Not Eligible
                                                                </button>
                                                            <?php elseif ($depositReturnTrackingEnabled && $depositReturned): ?>
                                                                <span class="px-3 py-2 bg-emerald-100 text-emerald-700 rounded-lg text-xs font-semibold" title="<?= esc($depositReturnedAt !== '' ? 'Returned on ' . $depositReturnedAt : 'Returned') ?>">
                                                                    <i class="fas fa-check-circle mr-1"></i>Deposit Returned
                                                                </span>
                                                            <?php elseif ($depositReturnTrackingEnabled && $depositForfeited): ?>
                                                                <span class="px-3 py-2 bg-red-100 text-red-700 rounded-lg text-xs font-semibold" title="<?= esc($depositForfeitReason !== '' ? $depositForfeitReason : 'Marked as non-returnable.') ?>">
                                                                    <i class="fas fa-ban mr-1"></i>Deposit Forfeited
                                                                </span>
                                                            <?php elseif ($depositReturnTrackingEnabled && $depositForfeitEligible): ?>
                                                                <button
                                                                    type="button"
                                                                    onclick="forfeitDeposit(<?= (int)$rental['id'] ?>, '<?= esc($rental['tenant_name'], 'js') ?>', <?= (float)$depositAmount ?>)"
                                                                    class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors"
                                                                >
                                                                    <i class="fas fa-triangle-exclamation"></i> Forfeit Deposit
                                                                </button>
                                                            <?php elseif ($depositReturnTrackingEnabled): ?>
                                                                <button
                                                                    type="button"
                                                                    class="px-4 py-2 bg-gray-200 text-gray-500 rounded-lg cursor-not-allowed"
                                                                    title="<?= esc($depositReturnReason !== '' ? $depositReturnReason : 'Not eligible for deposit action yet.') ?>"
                                                                    disabled
                                                                >
                                                                    <i class="fas fa-ban"></i> Not Eligible
                                                                </button>
                                                            <?php else: ?>
                                                                <span class="px-3 py-2 bg-amber-100 text-amber-700 rounded-lg text-xs font-semibold" title="Run latest database migration to enable deposit tracking.">
                                                                    <i class="fas fa-database mr-1"></i>Migration Required
                                                                </span>
                                                            <?php endif; ?>

                                                            <?php if ($showRemittanceAction): ?>
                                                                <button type="button"
                                                                        onclick="openRemittancePrompt(<?= (int)$rental['id'] ?>, '<?= esc((string)$rental['tenant_name'], 'js') ?>', '<?= esc((string)$rental['pad_id'], 'js') ?>', true, '<?= esc((string)$lastRemittanceReference, 'js') ?>')"
                                                                        class="px-4 py-2 rounded-lg transition-colors bg-amber-500 text-white hover:bg-amber-600">
                                                                    <i class="fas fa-hand-holding-dollar"></i> Remit
                                                                </button>
                                                            <?php endif; ?>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="9" class="px-6 py-12 text-center">
                                                    <div class="flex flex-col items-center justify-center">
                                                        <i class="fas fa-inbox text-gray-300 text-6xl mb-4"></i>
                                                        <p class="text-gray-500 text-lg font-medium">No Paid Rentals Yet</p>
                                                        <p class="text-gray-400 text-sm mt-2">Paid rentals will appear here</p>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="9" class="px-6 py-12 text-center">
                                                <div class="flex flex-col items-center justify-center">
                                                    <i class="fas fa-inbox text-gray-300 text-6xl mb-4"></i>
                                                    <p class="text-gray-500 text-lg font-medium">No Approved Rentals Yet</p>
                                                    <p class="text-gray-400 text-sm mt-2">Approved bookings will appear here for payment management</p>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>

                        <div class="px-6 py-4 flex justify-between items-center border-t border-gray-200">
                            <div class="text-sm text-gray-500">
                                Showing <span id="paidStartRecord">1</span> to <span id="paidEndRecord">5</span> of <span id="paidTotalRecords">0</span> results
                            </div>
                            <div class="flex items-center space-x-2">
                                <button id="paidPrevBtn" class="px-4 py-2 border border-gray-300 rounded-lg text-blue-sapphire hover:bg-gray-50">
                                    <i class="fas fa-chevron-left"></i> Previous
                                </button>
                                <div id="paidPageNumbers" class="flex items-center space-x-1"></div>
                                <button id="paidNextBtn" class="px-4 py-2 border border-gray-300 rounded-lg text-blue-sapphire hover:bg-gray-50">
                                    Next <i class="fas fa-chevron-right"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>
    
    <!-- Verify Payment Modal -->
    <div id="verify-modal" class="modal">
        <div class="modal-content" style="max-width: 560px;">
            <div class="flex justify-between items-center p-6 border-b border-gray-200">
                <h2 class="text-xl font-bold text-ateneo-blue"><i class="fas fa-receipt mr-2"></i> Payment Submission (View Only)</h2>
                <button onclick="closeVerifyModal()" class="text-gray-400 hover:text-gray-600 text-3xl font-bold leading-none">&times;</button>
            </div>
            <div class="p-6 space-y-4">
                <div class="grid grid-cols-2 gap-3 bg-blue-50 rounded-lg p-4">
                    <div>
                        <p class="text-xs text-gray-500 uppercase font-semibold">Tenant</p>
                        <p class="text-sm font-bold text-ateneo-blue" id="vm-tenant"></p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase font-semibold">Pad</p>
                        <p class="text-sm font-bold text-ateneo-blue" id="vm-pad"></p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase font-semibold">Month</p>
                        <p class="text-sm font-semibold text-gray-800" id="vm-month"></p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase font-semibold">Amount</p>
                        <p class="text-sm font-bold text-green-600" id="vm-amount"></p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase font-semibold">Method</p>
                        <p class="text-sm font-semibold text-blue-600" id="vm-method"></p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase font-semibold">Reference #</p>
                        <p class="text-sm font-mono text-gray-800" id="vm-reference"></p>
                    </div>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase font-semibold mb-2">Payment Receipt</p>
                    <div id="vm-receipt-container" class="rounded-lg overflow-hidden border border-gray-200 bg-gray-50 flex items-center justify-center" style="min-height:180px;">
                        <p class="text-gray-400 text-sm">Loading receipt...</p>
                    </div>
                    <a id="vm-receipt-link" href="#" target="_blank" class="mt-2 inline-flex items-center text-xs text-blue-600 hover:underline hidden">
                        <i class="fas fa-external-link-alt mr-1"></i> Open in new tab
                    </a>
                </div>
                <input type="hidden" id="vm-schedule-id">
            </div>
            <div class="flex justify-between items-center p-6 border-t border-gray-200 gap-3">
                <p class="text-sm text-amber-700 bg-amber-50 border border-amber-200 rounded-lg px-3 py-2 flex-1">
                    Admin approval required for all tenant payment requests.
                </p>
                <button onclick="closeVerifyModal()" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold rounded-lg transition">
                    Close
                </button>
            </div>
        </div>
    </div>

    <!-- View Detail Modal -->
    <div id="view-detail-modal" class="modal">
        <div class="modal-content" style="max-width: 700px;">
            <div class="flex justify-between items-center p-6 border-b border-gray-200">
                <h2 class="text-2xl font-bold text-ateneo-blue"><i class="fas fa-file-contract mr-2"></i> Rental Details</h2>
                <button onclick="closeViewDetailModal()" class="text-gray-400 hover:text-gray-600 text-3xl font-bold">&times;</button>
            </div>
            <div class="p-6 space-y-5">
                <div class="rounded-lg border border-blue-200 bg-blue-50 p-4">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-3 text-sm">
                        <div>
                            <p class="text-xs text-gray-500 uppercase font-semibold">Tenant</p>
                            <p class="font-semibold text-ateneo-blue" id="detail-tenant-name">—</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase font-semibold">Pad</p>
                            <p class="font-semibold text-gray-800" id="detail-pad">—</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase font-semibold">Monthly Rent</p>
                            <p class="font-semibold text-gray-800" id="detail-monthly-rent">₱0.00</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase font-semibold">Security Deposit</p>
                            <p class="font-semibold text-blue-700" id="detail-deposit">₱0.00</p>
                        </div>
                    </div>
                </div>

                <!-- Monthly Payment Schedule -->
                <div>
                    <h3 class="text-base font-bold text-blue-sapphire mb-3 flex items-center">
                        <i class="fas fa-calendar-alt mr-2"></i> Monthly Payment Schedule
                    </h3>
                    <div class="overflow-x-auto rounded-lg border border-gray-200">
                        <table class="w-full">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-semibold text-gray-600 uppercase">Month</th>
                                    <th class="px-4 py-2 text-left text-xs font-semibold text-gray-600 uppercase">Due Date</th>
                                    <th class="px-4 py-2 text-left text-xs font-semibold text-gray-600 uppercase">Amount</th>
                                    <th class="px-4 py-2 text-left text-xs font-semibold text-gray-600 uppercase">Method</th>
                                    <th class="px-4 py-2 text-left text-xs font-semibold text-gray-600 uppercase">Status</th>
                                    <th class="px-4 py-2 text-left text-xs font-semibold text-gray-600 uppercase">Action</th>
                                </tr>
                            </thead>
                            <tbody id="detail-schedule-body" class="divide-y divide-gray-200"></tbody>
                        </table>
                    </div>
                    <div id="detail-movein-summary" class="hidden mt-3 rounded-lg border border-emerald-200 bg-emerald-50 p-3">
                        <p class="text-xs font-semibold uppercase tracking-wide text-emerald-700 mb-2">Move-in Payment</p>
                        <div class="flex flex-wrap items-center gap-4 text-sm">
                            <span class="text-gray-700"><i class="fas fa-calendar-day mr-1 text-emerald-600"></i><span id="detail-movein-date"></span></span>
                            <span class="font-semibold text-gray-900"><i class="fas fa-money-bill-wave mr-1 text-emerald-600"></i><span id="detail-movein-amount"></span></span>
                            <span id="detail-movein-method" class="hidden px-2 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700"></span>
                            <span id="detail-movein-status" class="px-2 py-1 rounded-full text-xs font-semibold"></span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="flex justify-between items-center p-6 border-t border-gray-200">
                <button type="button" class="px-6 py-2 bg-gray-200 hover:bg-gray-300 rounded-lg font-semibold text-gray-700" onclick="closeViewDetailModal()">Close</button>
                <button type="button" id="detail-pay-btn" class="px-6 py-2 bg-green-500 hover:bg-green-600 text-white rounded-lg font-semibold hidden">
                    <i class="fas fa-money-bill-wave mr-1"></i> Receive Cash
                </button>
            </div>
        </div>
    </div>

    <!-- Receipt Details Modal -->
    <div id="receipt-detail-modal" class="modal">
        <div class="modal-content" style="max-width: 700px; width: 92%; max-height: 88vh; overflow-y: auto;">
            <div class="flex justify-between items-center p-4 border-b border-gray-200">
                <h2 class="text-xl font-bold text-ateneo-blue"><i class="fas fa-receipt mr-2"></i> Payment Information</h2>
                <button onclick="closeReceiptDetailsModal()" class="text-gray-400 hover:text-gray-600 text-2xl font-bold">&times;</button>
            </div>
            <div class="p-4 space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <div class="rounded-xl bg-gray-50 border border-gray-200 p-3">
                        <p class="text-xs text-gray-500 uppercase font-semibold mb-1">Name</p>
                        <p class="text-base font-bold text-gray-900" id="rd-tenant">—</p>
                    </div>
                    <div class="rounded-xl bg-gray-50 border border-gray-200 p-3">
                        <p class="text-xs text-gray-500 uppercase font-semibold mb-1">Amount</p>
                        <p class="text-2xl font-bold text-blue-700" id="rd-amount">₱0.00</p>
                    </div>
                    <div class="rounded-xl bg-gray-50 border border-gray-200 p-3">
                        <p class="text-xs text-gray-500 uppercase font-semibold mb-1">Payment Status</p>
                        <p class="text-2xl font-bold text-green-600" id="rd-status">Paid</p>
                    </div>
                    <div class="rounded-xl bg-gray-50 border border-gray-200 p-3">
                        <p class="text-xs text-gray-500 uppercase font-semibold mb-1">Payment Date</p>
                        <p class="text-2xl font-bold text-blue-700" id="rd-payment-date">—</p>
                    </div>
                </div>

                <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-3">
                    <p class="font-semibold text-emerald-800"><i class="fas fa-check-circle mr-2"></i>Payment Details</p>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mt-2">
                        <div>
                            <p class="text-xs text-gray-600 mb-1">Payment Method</p>
                            <p class="text-base font-bold text-gray-900" id="rd-method">—</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-600 mb-1">Payment No.</p>
                            <p class="text-base font-bold text-gray-900" id="rd-payment-no">—</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-600 mb-1">Reference No.</p>
                            <p class="text-base font-bold text-gray-900" id="rd-reference">—</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-600 mb-1">Notes</p>
                            <p class="text-xs font-semibold text-gray-800" id="rd-notes">—</p>
                        </div>
                    </div>
                </div>

                <div class="rounded-xl border border-indigo-200 bg-indigo-50 p-3">
                    <p class="font-semibold text-indigo-700 mb-2"><i class="fas fa-image mr-2"></i>Proof of Receipt</p>
                    <div id="rd-receipt-container" class="rounded-xl overflow-hidden border border-indigo-200 bg-white flex items-center justify-center" style="min-height: 180px;">
                        <p class="text-gray-400 text-sm">No receipt uploaded</p>
                    </div>
                    <a id="rd-receipt-link" href="#" target="_blank" class="mt-2 inline-flex items-center px-3 py-1.5 bg-indigo-100 hover:bg-indigo-200 text-indigo-700 rounded-lg font-semibold text-xs hidden">
                        <i class="fas fa-image mr-2"></i> View Uploaded Receipt
                    </a>
                </div>
            </div>
            <div class="flex justify-end p-4 border-t border-gray-200">
                <button type="button" class="px-5 py-2 bg-gray-200 hover:bg-gray-300 rounded-lg font-semibold text-gray-700 text-sm" onclick="closeReceiptDetailsModal()">Close</button>
            </div>
        </div>
    </div>
    
    <!-- Payment Confirmation Modal -->
    <div id="payment-modal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); align-items: center; justify-content: center; z-index: 9999;">
        <div style="background: white; border-radius: 16px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); width: 94%; max-width: 960px; max-height: 92vh; overflow: hidden; display: flex; flex-direction: column;">
            <div style="padding: 1.25rem 1.5rem; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center;">
                <h3 style="font-size: 1.25rem; font-weight: bold; color: #003A6B; margin: 0;">Record Cash Received</h3>
                <button onclick="closePaymentModal()" style="background: none; border: none; color: #9ca3af; font-size: 1.5rem; cursor: pointer; padding: 0; line-height: 1;">&times;</button>
            </div>
            
            <div style="padding: 1.25rem 1.5rem;">
                <div style="margin-bottom: 1rem; background: #eff6ff; border-left: 4px solid #3b82f6; padding: 0.75rem; border-radius: 4px;">
                    <p style="font-size: 0.875rem; color: #1e40af; margin: 0;">
                        <i class="fas fa-info-circle" style="margin-right: 0.5rem;"></i>
                        <strong>Cash Collection Flow:</strong> Record cash as paid now, then use the Remit button in the Paid tab to forward it to Admin.
                    </p>
                </div>
                
                <input type="hidden" id="payment-booking-id">
                <input type="hidden" id="payment-month">
                <input type="hidden" id="payment-advance-months-hidden" value="1">

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 1rem; align-items: start;">
                    <div>
                        <div style="margin-bottom: 0.875rem;">
                            <label style="display: block; font-size: 0.875rem; font-weight: 500; color: #374151; margin-bottom: 0.5rem;">Tenant Name</label>
                            <input type="text" id="payment-tenant-name" readonly style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 8px; background: #f9fafb; font-size: 0.875rem;" />
                        </div>

                        <div style="margin-bottom: 0.875rem;">
                            <label style="display: block; font-size: 0.875rem; font-weight: 500; color: #374151; margin-bottom: 0.5rem;">Monthly Rent Amount</label>
                            <input type="number" id="payment-rent-amount" readonly style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 8px; background: #f9fafb; font-size: 0.875rem;" />
                        </div>

                        <div style="margin-bottom: 0.875rem;">
                            <label style="display: block; font-size: 0.875rem; font-weight: 500; color: #374151; margin-bottom: 0.5rem;">Total Amount to Receive</label>
                            <input type="text" id="payment-total-amount" readonly style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 8px; background: #f3f4f6; font-size: 1rem; font-weight: bold; color: #10b981;" />
                        </div>

                        <div style="margin-bottom: 0.875rem;">
                            <label style="display: block; font-size: 0.875rem; font-weight: 600; color: #374151; margin-bottom: 0.5rem;">
                                <i class="fas fa-layer-group" style="margin-right: 0.35rem; color: #2563eb;"></i>Advance Payment Coverage
                            </label>
                            <div id="payment-advance-options" style="display: flex; flex-direction: column; gap: 0.5rem;"></div>
                            <p style="font-size: 0.75rem; color: #6b7280; margin: 0.4rem 0 0 0;">Select how many upcoming months are covered by this cash payment.</p>
                        </div>

                        <input type="hidden" id="payment-method" value="cash" />
                    </div>

                    <div>
                        <div style="margin-bottom: 0.875rem;">
                            <label style="display: block; font-size: 0.875rem; font-weight: 500; color: #374151; margin-bottom: 0.5rem;">Payment Method</label>
                            <input type="text" id="payment-method-display" value="Cash" readonly style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 8px; background: #f9fafb; font-size: 0.875rem; font-weight: 600; color: #10b981;" />
                        </div>

                        <div style="margin-bottom: 0.875rem;">
                            <label style="display: block; font-size: 0.875rem; font-weight: 500; color: #374151; margin-bottom: 0.5rem;">Payment Notes (Optional)</label>
                            <textarea id="payment-notes" rows="4" style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 8px; font-size: 0.875rem; resize: vertical;" placeholder="Add any additional notes about this payment..."></textarea>
                        </div>

                        <div style="padding: 0.75rem; border: 1px solid #e5e7eb; border-radius: 8px; background: #fafafa; display: flex; align-items: start;">
                            <input type="checkbox" id="payment-confirm-checkbox" style="width: 1rem; height: 1rem; margin-top: 0.125rem; margin-right: 0.5rem; cursor: pointer;" />
                            <label for="payment-confirm-checkbox" style="font-size: 0.875rem; color: #374151; cursor: pointer;">
                                I confirm that I have received this cash payment from the tenant.
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            
            <div style="padding: 1rem 1.5rem; background: #f9fafb; display: flex; justify-content: flex-end; gap: 0.75rem; border-radius: 0 0 16px 16px;">
                <button onclick="closePaymentModal()" style="padding: 0.5rem 1rem; border: 1px solid #d1d5db; border-radius: 8px; background: white; color: #374151; cursor: pointer; font-size: 0.875rem; transition: background 0.3s;">
                    Cancel
                </button>
                <button onclick="confirmPayment()" style="padding: 0.5rem 1rem; border: none; border-radius: 8px; background: #10b981; color: white; cursor: pointer; font-size: 0.875rem; transition: background 0.3s;">
                    <i class="fas fa-check-circle" style="margin-right: 0.5rem;"></i>Mark as Paid
                </button>
            </div>
        </div>
    </div>
    
    <script>
        function setupPageContentTransition() {
            const mainContent = document.querySelector('.main-content');
            if (!mainContent) {
                return;
            }

            const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const revealContent = () => mainContent.classList.add('page-ready');

            if (reduceMotion) {
                revealContent();
            } else if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', revealContent, { once: true });
            } else {
                requestAnimationFrame(() => {
                    requestAnimationFrame(revealContent);
                });
            }

            const sidebarLinks = document.querySelectorAll('.sidebar-menu a[href]');
            sidebarLinks.forEach((link) => {
                link.addEventListener('click', function(event) {
                    const href = this.getAttribute('href');
                    if (!href || href.startsWith('#') || this.target === '_blank' || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
                        return;
                    }

                    const targetUrl = new URL(href, window.location.href);
                    if (targetUrl.origin !== window.location.origin) {
                        return;
                    }

                    if (targetUrl.pathname === window.location.pathname && targetUrl.search === window.location.search) {
                        return;
                    }

                    event.preventDefault();
                    mainContent.classList.remove('page-ready');
                    mainContent.classList.add('page-leaving');

                    window.setTimeout(() => {
                        window.location.href = this.href;
                    }, 180);
                });
            });
        }

        setupPageContentTransition();

        // Payments rendered by PHP — no static data array needed
        
        const templatesData = [
            {
                id: 'TPL-001',
                name: 'Payment Due Reminder',
                subject: 'Rent Payment Reminder - Due Soon',
                message: 'Dear {tenant_name}, this is a friendly reminder that your rent payment of {amount} for {month} is due on {due_date}.'
            },
            {
                id: 'TPL-002',
                name: 'Overdue Payment Notice',
                subject: 'Urgent: Overdue Rent Payment',
                message: 'Dear {tenant_name}, your rent payment of {amount} for {month} was due on {due_date} and is now overdue.'
            },
            {
                id: 'TPL-003',
                name: 'Payment Confirmation',
                subject: 'Payment Confirmation - Thank You',
                message: 'Dear {tenant_name}, we have received your rent payment of {amount} for {month}. Thank you!'
            }
        ];
        
        // Pagination variables
        let unpaidCurrentPage = 1;
        const unpaidItemsPerPage = 5;
        let paidCurrentPage = 1;
        const paidItemsPerPage = 5;
        let templatesCurrentPage = 1;
        const templatesItemsPerPage = 5;
        
        // Initialize Philippine Time
        function updatePhilippineTime() {
            const now = new Date();
            const options = { timeZone: 'Asia/Manila', hour12: true };
            
            const timeString = now.toLocaleTimeString('en-US', {
                ...options,
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            });
            
            const dateString = now.toLocaleDateString('en-US', {
                ...options,
                month: 'short',
                day: 'numeric',
                year: 'numeric'
            });
            
            document.getElementById('ph-time').textContent = timeString;
            document.getElementById('ph-date').textContent = dateString;
        }
        
        setInterval(updatePhilippineTime, 1000);
        updatePhilippineTime();

        const notificationMenu = document.querySelector('.notification-menu');
        const notificationBellBtn = document.querySelector('.notification-bell-btn');
        const notificationDropdown = document.querySelector('.notification-dropdown');

        if (notificationMenu && notificationBellBtn && notificationDropdown) {
            notificationBellBtn.addEventListener('click', function(event) {
                event.stopPropagation();
                notificationDropdown.classList.toggle('show');
            });

            document.addEventListener('click', function(event) {
                if (!notificationMenu.contains(event.target)) {
                    notificationDropdown.classList.remove('show');
                }
            });

            const storageKey = 'staffBellReadItems';
            const previewRows = Array.from(notificationDropdown.querySelectorAll('div[style*="padding: 12px"]'));
            const dropdownHeader = notificationDropdown.querySelector('div[style*="padding: 10px 12px"]');
            let markAllBtn = null;

            if (dropdownHeader) {
                const headerLabel = dropdownHeader.textContent.trim() || 'Notifications';
                dropdownHeader.innerHTML = '';
                dropdownHeader.style.display = 'flex';
                dropdownHeader.style.justifyContent = 'space-between';
                dropdownHeader.style.alignItems = 'center';
                dropdownHeader.style.gap = '8px';

                const headerTitle = document.createElement('span');
                headerTitle.textContent = headerLabel;
                headerTitle.style.fontSize = '1rem';
                headerTitle.style.fontWeight = '700';
                headerTitle.style.color = '#2563eb';

                markAllBtn = document.createElement('button');
                markAllBtn.type = 'button';
                markAllBtn.style.fontSize = '0.75rem';
                markAllBtn.style.fontWeight = '700';
                markAllBtn.style.color = '#0891b2';
                markAllBtn.style.background = 'transparent';
                markAllBtn.style.border = 'none';
                markAllBtn.style.cursor = 'pointer';
                markAllBtn.style.padding = '0';

                dropdownHeader.appendChild(headerTitle);
                dropdownHeader.appendChild(markAllBtn);
            }

            function getReadItems() {
                try {
                    const raw = localStorage.getItem(storageKey) || '[]';
                    const parsed = JSON.parse(raw);
                    return Array.isArray(parsed) ? parsed : [];
                } catch (error) {
                    return [];
                }
            }

            function setReadItems(items) {
                localStorage.setItem(storageKey, JSON.stringify(items));
            }

            function getBadgeElement() {
                return notificationBellBtn.querySelector('.badge') || document.getElementById('staff-notification-badge');
            }

            function markItemAsRead(itemId) {
                const readItems = new Set(getReadItems());
                readItems.add(itemId);
                setReadItems(Array.from(readItems));
                applyReadState();
            }

            function applyReadState() {
                const readItems = new Set(getReadItems());
                let unreadCount = 0;

                previewRows.forEach((row, index) => {
                    const itemId = row.dataset.notificationId || `notif-${index + 1}`;
                    row.dataset.notificationId = itemId;

                    const isRead = readItems.has(itemId);
                    row.style.cursor = 'pointer';
                    row.style.padding = '14px';
                    row.style.opacity = isRead ? '0.68' : '1';
                    row.style.backgroundColor = isRead ? '#f8fafc' : '#ffffff';

                    const markBtn = row.querySelector('.notification-mark-read-btn');
                    if (markBtn) {
                        markBtn.textContent = isRead ? 'Read' : 'Mark as read';
                        markBtn.disabled = isRead;
                        markBtn.style.color = isRead ? '#94a3b8' : '#0891b2';
                        markBtn.style.cursor = isRead ? 'default' : 'pointer';
                    }

                    if (!isRead) {
                        unreadCount++;
                    }
                });

                const badge = getBadgeElement();
                if (badge) {
                    if (unreadCount > 0) {
                        badge.style.display = '';
                        badge.textContent = String(Math.min(unreadCount, 99));
                    } else {
                        badge.style.display = 'none';
                    }
                }

                if (markAllBtn) {
                    markAllBtn.textContent = unreadCount > 0 ? 'Mark all as read' : 'All read';
                    markAllBtn.disabled = unreadCount === 0;
                    markAllBtn.style.opacity = unreadCount === 0 ? '0.6' : '1';
                }
            }

            previewRows.forEach((row, index) => {
                const itemId = row.dataset.notificationId || `notif-${index + 1}`;
                row.dataset.notificationId = itemId;

                let markBtn = row.querySelector('.notification-mark-read-btn');
                if (!markBtn) {
                    markBtn = document.createElement('button');
                    markBtn.type = 'button';
                    markBtn.className = 'notification-mark-read-btn';
                    markBtn.style.marginTop = '8px';
                    markBtn.style.padding = '0';
                    markBtn.style.border = 'none';
                    markBtn.style.background = 'transparent';
                    markBtn.style.fontSize = '0.76rem';
                    markBtn.style.fontWeight = '700';
                    row.appendChild(markBtn);
                }

                markBtn.addEventListener('click', function(event) {
                    event.stopPropagation();
                    markItemAsRead(itemId);
                });

                row.addEventListener('click', function() {
                    markItemAsRead(itemId);

                    const openUrl = row.dataset.openUrl || '';
                    if (openUrl !== '') {
                        window.location.href = openUrl;
                        return;
                    }

                    const rowText = (row.textContent || '').toLowerCase();

                    if (rowText.includes('booking') && (rowText.includes('submitted') || rowText.includes('pending') || rowText.includes('waiting'))) {
                        window.location.href = '<?= base_url('staff/bookings') ?>';
                        return;
                    }

                    if (rowText.includes('booking') && rowText.includes('approved')) {
                        window.location.href = '<?= base_url('staff/tenants') ?>';
                        return;
                    }

                    if (rowText.includes('assigned pad') || rowText.includes('pad assigned') || rowText.includes('admin assigned')) {
                        window.location.href = '<?= base_url('staff/pads') ?>';
                        return;
                    }

                    window.location.href = '<?= base_url('staff/notifications') ?>';
                });
            });

            if (markAllBtn) {
                markAllBtn.addEventListener('click', function(event) {
                    event.stopPropagation();
                    const allIds = previewRows.map((row, index) => row.dataset.notificationId || `notif-${index + 1}`);
                    setReadItems(allIds);
                    applyReadState();
                });
            }

            applyReadState();
        }
        
        function toggleProfileDropdown() {
            const dropdownMenu = document.getElementById('profile-dropdown-menu');
            const dropdownArrow = document.getElementById('dropdown-arrow');
            dropdownMenu.classList.toggle('show');
            dropdownArrow.classList.toggle('open');
        }

        document.addEventListener('click', function(event) {
            const dropdownMenu = document.getElementById('profile-dropdown-menu');
            const dropdownArrow = document.getElementById('dropdown-arrow');
            const profileTrigger = document.querySelector('.profile-trigger');

            if (profileTrigger && !profileTrigger.contains(event.target) && dropdownMenu && !dropdownMenu.contains(event.target)) {
                dropdownMenu.classList.remove('show');
                dropdownArrow.classList.remove('open');
            }
        });

        const headerProfileBtn = document.getElementById('headerProfileBtn');
        const headerProfileDropdown = document.getElementById('headerProfileDropdown');

        if (headerProfileBtn && headerProfileDropdown) {
            headerProfileBtn.addEventListener('click', function(event) {
                event.stopPropagation();
                headerProfileDropdown.classList.toggle('show');
            });

            document.addEventListener('click', function(event) {
                if (!headerProfileBtn.contains(event.target) && !headerProfileDropdown.contains(event.target)) {
                    headerProfileDropdown.classList.remove('show');
                }
            });
        }
        
        // Verify Payment Modal functions
        function openVerifyModal(scheduleId, tenant, pad, month, amount, method, reference, receipt) {
            document.getElementById('vm-schedule-id').value = scheduleId;
            document.getElementById('vm-tenant').textContent    = tenant;
            document.getElementById('vm-pad').textContent       = pad;
            document.getElementById('vm-month').textContent     = month;
            document.getElementById('vm-amount').textContent    = '\u20b1' + parseFloat(amount).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
            document.getElementById('vm-method').textContent    = method;
            document.getElementById('vm-reference').textContent = reference || '\u2014';

            const container = document.getElementById('vm-receipt-container');
            const link      = document.getElementById('vm-receipt-link');
            if (receipt) {
                const parts = String(receipt).split(/[\\/]/);
                const filename = parts[parts.length - 1];
                const receiptUrl = `<?= base_url('staff/receipts/') ?>` + encodeURIComponent(filename);
                const ext = receipt.split('.').pop().toLowerCase();
                if (ext === 'pdf') {
                    container.innerHTML = `<iframe src="${receiptUrl}" class="w-full" style="min-height:280px; border:none;"></iframe>`;
                } else {
                    container.innerHTML = `<img src="${receiptUrl}" alt="Payment Receipt" class="max-w-full max-h-72 object-contain rounded">`;
                }
                link.href = receiptUrl;
                link.classList.remove('hidden');
            } else {
                container.innerHTML = '<p class="text-gray-400 text-sm p-4">No receipt uploaded</p>';
                link.classList.add('hidden');
            }
            document.getElementById('verify-modal').style.display = 'flex';
        }

        function closeVerifyModal() {
            document.getElementById('verify-modal').style.display = 'none';
        }

        document.getElementById('verify-modal').addEventListener('click', function(e) {
            if (e.target === this) closeVerifyModal();
        });

        // Tab switching
        function showTab(tabName) {
            const tabs = document.querySelectorAll('.tab-content');
            const buttons = document.querySelectorAll('.tab-btn');
            
            tabs.forEach(tab => tab.classList.remove('active'));
            buttons.forEach(btn => {
                btn.classList.remove('text-blue-sapphire', 'border-b-3', 'border-blue-sapphire');
                btn.classList.add('text-gray-500');
            });
            
            document.getElementById(`${tabName}-tab`).classList.add('active');
            event.target.classList.remove('text-gray-500');
            event.target.classList.add('text-blue-sapphire', 'border-b-3', 'border-blue-sapphire');
        }
        
        // Render unpaid payments — DOM-based pagination over PHP-rendered rows
        function renderUnpaidPayments() {
            const tbody = document.getElementById('unpaid-table');
            const allRows = Array.from(tbody.querySelectorAll('tr.rental-row'));
            const totalItems = allRows.length;
            const totalPages = Math.max(1, Math.ceil(totalItems / unpaidItemsPerPage));
            unpaidCurrentPage = Math.min(unpaidCurrentPage, totalPages);
            const startIdx = (unpaidCurrentPage - 1) * unpaidItemsPerPage;
            const endIdx = startIdx + unpaidItemsPerPage;
            allRows.forEach((row, i) => {
                row.style.display = (i >= startIdx && i < endIdx) ? '' : 'none';
            });
            updateUnpaidPagination(totalItems, totalPages);
        }
        
        function updateUnpaidPagination(totalItems, totalPages) {
            const startRecord = totalItems > 0 ? (unpaidCurrentPage - 1) * unpaidItemsPerPage + 1 : 0;
            const endRecord = Math.min(unpaidCurrentPage * unpaidItemsPerPage, totalItems);
            
            document.getElementById('unpaidStartRecord').textContent = startRecord;
            document.getElementById('unpaidEndRecord').textContent = endRecord;
            document.getElementById('unpaidTotalRecords').textContent = totalItems;
            
            const pageNumbers = document.getElementById('unpaidPageNumbers');
            pageNumbers.innerHTML = '';
            
            for (let i = 1; i <= totalPages; i++) {
                const button = document.createElement('button');
                button.className = `px-3 py-1 border rounded ${i === unpaidCurrentPage ? 'bg-blue-sapphire text-white' : 'bg-white text-blue-sapphire hover:bg-gray-50'}`;
                button.textContent = i;
                button.onclick = () => {
                    unpaidCurrentPage = i;
                    renderUnpaidPayments();
                };
                pageNumbers.appendChild(button);
            }
            
            document.getElementById('unpaidPrevBtn').disabled = unpaidCurrentPage === 1;
            document.getElementById('unpaidNextBtn').disabled = unpaidCurrentPage === totalPages || totalPages === 0;
        }
        
        // Render paid payments — DOM-based pagination over PHP-rendered rows
        function renderPaidPayments() {
            const tbody = document.getElementById('paid-table');
            const allRows = Array.from(tbody.querySelectorAll('tr.paid-row'));
            const totalItems = allRows.length;
            const totalPages = Math.max(1, Math.ceil(totalItems / paidItemsPerPage));
            paidCurrentPage = Math.min(paidCurrentPage, totalPages);
            const startIdx = (paidCurrentPage - 1) * paidItemsPerPage;
            const endIdx = startIdx + paidItemsPerPage;
            allRows.forEach((row, i) => {
                row.style.display = (i >= startIdx && i < endIdx) ? '' : 'none';
            });
            updatePaidPagination(totalItems, totalPages);
        }

        function renderPaidPayments_UNUSED() {
            const table = document.getElementById('paid-table');
            const paidPayments = [];
            
            const totalPages = Math.ceil(paidPayments.length / paidItemsPerPage);
            const startIndex = (paidCurrentPage - 1) * paidItemsPerPage;
            const endIndex = startIndex + paidItemsPerPage;
            const paginatedPayments = paidPayments.slice(startIndex, endIndex);
            
            table.innerHTML = '';
            
            if (paginatedPayments.length === 0) {
                table.innerHTML = '<tr><td colspan="9" class="px-6 py-8 text-center text-gray-500">No paid payments found.</td></tr>';
                updatePaidPagination(0, totalPages);
                return;
            }
            
            paginatedPayments.forEach(payment => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${payment.id}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${payment.tenantName}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${payment.tenantPad}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">${payment.amount}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-blue-600">${payment.deposit}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${payment.paymentDate}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-green-600">${payment.nextPayment}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${payment.method || '—'}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <button onclick="viewPaymentDetails('${payment.id}')" class="text-blue-600 hover:text-blue-900">
                            <i class="fas fa-eye"></i> View
                        </button>
                    </td>
                `;
                table.appendChild(row);
            });
            
            updatePaidPagination(paidPayments.length, totalPages);
        }
        
        function updatePaidPagination(totalItems, totalPages) {
            const startRecord = totalItems > 0 ? (paidCurrentPage - 1) * paidItemsPerPage + 1 : 0;
            const endRecord = Math.min(paidCurrentPage * paidItemsPerPage, totalItems);
            
            document.getElementById('paidStartRecord').textContent = startRecord;
            document.getElementById('paidEndRecord').textContent = endRecord;
            document.getElementById('paidTotalRecords').textContent = totalItems;
            
            const pageNumbers = document.getElementById('paidPageNumbers');
            pageNumbers.innerHTML = '';
            
            for (let i = 1; i <= totalPages; i++) {
                const button = document.createElement('button');
                button.className = `px-3 py-1 border rounded ${i === paidCurrentPage ? 'bg-blue-sapphire text-white' : 'bg-white text-blue-sapphire hover:bg-gray-50'}`;
                button.textContent = i;
                button.onclick = () => {
                    paidCurrentPage = i;
                    renderPaidPayments();
                };
                pageNumbers.appendChild(button);
            }
            
            document.getElementById('paidPrevBtn').disabled = paidCurrentPage === 1;
            document.getElementById('paidNextBtn').disabled = paidCurrentPage === totalPages || totalPages === 0;
        }
        
        // Render templates
        function renderTemplates() {
            const table = document.getElementById('templates-table');
            
            const totalPages = Math.ceil(templatesData.length / templatesItemsPerPage);
            const startIndex = (templatesCurrentPage - 1) * templatesItemsPerPage;
            const endIndex = startIndex + templatesItemsPerPage;
            const paginatedTemplates = templatesData.slice(startIndex, endIndex);
            
            table.innerHTML = '';
            
            paginatedTemplates.forEach(template => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${template.id}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${template.name}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">${template.subject}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">${template.message.substring(0, 100)}...</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                        <button onclick="editTemplate('${template.id}')" class="text-blue-600 hover:text-blue-900">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                        <button onclick="deleteTemplate('${template.id}')" class="text-red-600 hover:text-red-900">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </td>
                `;
                table.appendChild(row);
            });
            
            updateTemplatesPagination();
        }
        
        function updateTemplatesPagination() {
            const totalPages = Math.ceil(templatesData.length / templatesItemsPerPage);
            const startRecord = templatesData.length > 0 ? (templatesCurrentPage - 1) * templatesItemsPerPage + 1 : 0;
            const endRecord = Math.min(templatesCurrentPage * templatesItemsPerPage, templatesData.length);
            
            document.getElementById('templatesStartRecord').textContent = startRecord;
            document.getElementById('templatesEndRecord').textContent = endRecord;
            document.getElementById('templatesTotalRecords').textContent = templatesData.length;
            
            const pageNumbers = document.getElementById('templatesPageNumbers');
            pageNumbers.innerHTML = '';
            
            for (let i = 1; i <= totalPages; i++) {
                const button = document.createElement('button');
                button.className = `px-3 py-1 border rounded ${i === templatesCurrentPage ? 'bg-blue-sapphire text-white' : 'bg-white text-blue-sapphire hover:bg-gray-50'}`;
                button.textContent = i;
                button.onclick = () => {
                    templatesCurrentPage = i;
                    renderTemplates();
                };
                pageNumbers.appendChild(button);
            }
            
            document.getElementById('templatesPrevBtn').disabled = templatesCurrentPage === 1;
            document.getElementById('templatesNextBtn').disabled = templatesCurrentPage === totalPages || totalPages === 0;
        }
        
        const bookingSchedulesByBookingId = <?= json_encode(array_reduce($rentals ?? [], function($carry, $rental) {
            $carry[(string)($rental['id'] ?? '')] = $rental['payment_schedules'] ?? [];
            return $carry;
        }, []), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;

        let cashAdvanceCoverage = {
            amounts: [0],
            month_labels: ['Current Month'],
        };

        // View Detail Modal
        function viewDetail(bookingId, tenantName, padId, monthlyRent, depositAmount, amountPaid, paymentMethod, lastPaymentDate, rentStartDate, rentEndDate, durationMonths) {
            // Determine contract end
            let startDate = rentStartDate ? new Date(rentStartDate) : new Date();
            let endDate;
            if (rentEndDate) {
                endDate = new Date(rentEndDate);
            } else if (durationMonths > 0) {
                endDate = new Date(startDate);
                endDate.setMonth(endDate.getMonth() + parseInt(durationMonths));
            } else {
                endDate = new Date(startDate);
                endDate.setMonth(endDate.getMonth() + 12);
            }
            
            // Parse last paid date
            let lastPaid = lastPaymentDate ? new Date(lastPaymentDate) : null;
            const today = new Date();
            today.setHours(0, 0, 0, 0);

            // Top details summary
            document.getElementById('detail-tenant-name').textContent = tenantName || '—';
            document.getElementById('detail-pad').textContent = ('Pad ' + (padId || '—'));
            document.getElementById('detail-monthly-rent').textContent = '₱' + Number(monthlyRent || 0).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
            document.getElementById('detail-deposit').textContent = '₱' + Number(depositAmount || 0).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});

            const formatPaymentMethod = function(method) {
                const normalized = String(method || '').trim().toLowerCase();
                if (normalized === 'gcash') return 'GCash';
                if (normalized === 'paymaya') return 'PayMaya';
                if (normalized === 'pay-arrival') return 'Cash';
                if (normalized === 'cash') return 'Cash';
                if (normalized === '') return '—';
                return normalized
                    .replace(/-/g, ' ')
                    .replace(/\b\w/g, function(char) { return char.toUpperCase(); });
            };

            const buildReceiptUrl = function(receiptValue) {
                const rawReceipt = String(receiptValue || '').trim();
                if (rawReceipt === '') {
                    return '';
                }
                const fileName = rawReceipt.split('/').pop();
                return `<?= base_url('staff/receipts/') ?>` + encodeURIComponent(fileName);
            };
            
            // Generate monthly schedule
            const scheduleBody = document.getElementById('detail-schedule-body');
            const moveInSummary = document.getElementById('detail-movein-summary');
            const moveInDate = document.getElementById('detail-movein-date');
            const moveInAmount = document.getElementById('detail-movein-amount');
            const moveInMethod = document.getElementById('detail-movein-method');
            const moveInStatus = document.getElementById('detail-movein-status');
            scheduleBody.innerHTML = '';
            moveInSummary.classList.add('hidden');
            moveInDate.textContent = '';
            moveInAmount.textContent = '';
            moveInMethod.textContent = '';
            moveInMethod.className = 'hidden px-2 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700';
            moveInStatus.textContent = '';
            moveInStatus.className = 'px-2 py-1 rounded-full text-xs font-semibold';

            const setMoveInSummary = function(dueDate, amount, status, method) {
                const statusTextMap = {
                    paid: 'Paid',
                    pending_verification: 'Pending Verification',
                    overdue: 'Overdue',
                    pending: 'Pending',
                };
                const statusClassMap = {
                    paid: 'bg-green-100 text-green-700',
                    pending_verification: 'bg-orange-100 text-orange-700',
                    overdue: 'bg-red-100 text-red-700',
                    pending: 'bg-blue-100 text-blue-700',
                };

                const normalized = String(status || 'pending').toLowerCase();
                const dueLabel = dueDate
                    ? dueDate.toLocaleDateString('en-US', {month: 'long', day: 'numeric', year: 'numeric'})
                    : '—';

                moveInDate.textContent = dueLabel;
                moveInAmount.textContent = '₱' + Number(amount || 0).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
                const methodLabel = formatPaymentMethod(method || paymentMethod || '');
                if (methodLabel === '—') {
                    moveInMethod.textContent = '';
                    moveInMethod.className = 'hidden px-2 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700';
                } else {
                    moveInMethod.textContent = methodLabel;
                    moveInMethod.className = 'px-2 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700';
                }
                moveInStatus.textContent = statusTextMap[normalized] || 'Pending';
                moveInStatus.className = 'px-2 py-1 rounded-full text-xs font-semibold ' + (statusClassMap[normalized] || 'bg-blue-100 text-blue-700');
                moveInSummary.classList.remove('hidden');
            };

            let displayedRows = 0;
            let nextCollectiblePayment = null;
            const schedules = bookingSchedulesByBookingId[String(bookingId)] || [];
            if (Array.isArray(schedules) && schedules.length > 0) {
                const sortedSchedules = [...schedules].sort((a, b) => {
                    const aMonth = parseInt(a.month_number || 0, 10);
                    const bMonth = parseInt(b.month_number || 0, 10);
                    if (aMonth !== bMonth) return aMonth - bMonth;
                    return String(a.due_date || '').localeCompare(String(b.due_date || ''));
                });

                sortedSchedules.forEach((schedule, index) => {
                    const monthNumber = parseInt(schedule.month_number || (index + 1), 10);
                    const dueDate = schedule.due_date ? new Date(schedule.due_date + 'T00:00:00') : null;
                    const dueDateLabel = dueDate
                        ? dueDate.toLocaleDateString('en-US', {month: 'long', day: 'numeric', year: 'numeric'})
                        : '—';
                    const rowAmount = Number(schedule.amount || ((monthNumber === 1) ? (monthlyRent + depositAmount) : monthlyRent));
                    const amountLabel = '₱' + rowAmount.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
                    const scheduleStatus = String(schedule.status || 'pending').toLowerCase();
                    const expectedMoveInAmount = Number(monthlyRent) + Number(depositAmount);
                    const isMoveInPayment = monthNumber === 0 || (monthNumber === 1 && Number(depositAmount) > 0 && rowAmount >= (expectedMoveInAmount - 0.01));

                    if (isMoveInPayment) {
                        setMoveInSummary(dueDate, rowAmount, scheduleStatus, schedule.payment_method || paymentMethod || '');
                        return;
                    }

                    const isCollectibleStatus = !['paid', 'pending_verification', 'cancelled'].includes(scheduleStatus);
                    if (isCollectibleStatus && nextCollectiblePayment === null) {
                        const nextMonthLabel = dueDate
                            ? dueDate.toLocaleDateString('en-US', {month: 'long', year: 'numeric'})
                            : ('Month ' + monthNumber);
                        nextCollectiblePayment = {
                            monthLabel: nextMonthLabel,
                            amount: rowAmount,
                        };
                    }

                    let statusText = 'Upcoming';
                    let statusClass = 'bg-blue-100 text-blue-700';
                    if (scheduleStatus === 'paid') {
                        statusText = 'Paid';
                        statusClass = 'bg-green-100 text-green-700';
                    } else if (scheduleStatus === 'pending_verification') {
                        statusText = 'Pending Verification';
                        statusClass = 'bg-orange-100 text-orange-700';
                    } else if (dueDate && dueDate < today) {
                        statusText = 'Overdue';
                        statusClass = 'bg-red-100 text-red-700';
                    } else if (dueDate && dueDate.getMonth() === today.getMonth() && dueDate.getFullYear() === today.getFullYear()) {
                        statusText = 'Due This Month';
                        statusClass = 'bg-yellow-100 text-yellow-700';
                    }
                    const methodLabel = formatPaymentMethod(schedule.payment_method || '');
                    const paymentReference = String(schedule.payment_reference || '').trim();
                    const paymentNumber = paymentReference !== '' ? paymentReference : '—';
                    const paymentDateLabel = schedule.payment_date
                        ? new Date(schedule.payment_date).toLocaleDateString('en-US', {month: 'long', day: 'numeric', year: 'numeric'})
                        : '—';
                    const receiptUrl = buildReceiptUrl(schedule.payment_receipt || '');
                    const canOpenReceipt = scheduleStatus === 'paid' || scheduleStatus === 'pending_verification';
                    const actionHtml = canOpenReceipt
                        ? '<button type="button" class="js-receipt-btn inline-flex items-center px-3 py-1.5 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-semibold border border-indigo-200"><i class="fas fa-receipt mr-1"></i> Receipt</button>'
                        : '<span class="text-xs text-gray-400">—</span>';

                    const monthLabel = dueDate
                        ? dueDate.toLocaleDateString('en-US', {month: 'long', year: 'numeric'})
                        : ('Month ' + monthNumber);

                    const tr = document.createElement('tr');
                    tr.className = displayedRows % 2 === 0 ? 'bg-white' : 'bg-gray-50';
                    tr.innerHTML = '<td class="px-4 py-3 text-sm font-medium text-gray-900">' + monthLabel + '</td>' +
                        '<td class="px-4 py-3 text-sm text-gray-600">' + dueDateLabel + '</td>' +
                        '<td class="px-4 py-3 text-sm font-semibold text-gray-900">' + amountLabel + '</td>' +
                        '<td class="px-4 py-3 text-sm text-gray-600">' + methodLabel + '</td>' +
                        '<td class="px-4 py-3"><span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full ' + statusClass + '">' + statusText + '</span></td>' +
                        '<td class="px-4 py-3">' + actionHtml + '</td>';

                    if (canOpenReceipt) {
                        const receiptButton = tr.querySelector('.js-receipt-btn');
                        if (receiptButton) {
                            receiptButton.addEventListener('click', function() {
                                openReceiptDetailsModal({
                                    tenant: tenantName || '—',
                                    method: methodLabel,
                                    amount: rowAmount,
                                    paymentNo: paymentNumber,
                                    reference: paymentReference !== '' ? paymentReference : '—',
                                    status: statusText,
                                    paymentDate: paymentDateLabel,
                                    notes: String(schedule.notes || '').trim(),
                                    receiptUrl: receiptUrl,
                                });
                            });
                        }
                    }

                    scheduleBody.appendChild(tr);
                    displayedRows++;
                });
            } else {
                let cur = new Date(startDate.getFullYear(), startDate.getMonth(), 1);
                let monthIndex = 0;
                const dueDay = startDate.getDate();

                while (cur <= endDate) {
                    monthIndex++;
                    const dueDate = new Date(cur.getFullYear(), cur.getMonth(), dueDay);
                    const rowAmount = (monthIndex === 1) ? (monthlyRent + depositAmount) : monthlyRent;

                    if (monthIndex === 1) {
                        setMoveInSummary(dueDate, rowAmount, amountPaid >= rowAmount ? 'paid' : 'pending', paymentMethod || '');
                        cur.setMonth(cur.getMonth() + 1);
                        continue;
                    }

                    const monthLabel = cur.toLocaleDateString('en-US', {month: 'long', year: 'numeric'});
                    const dueDateLabel = dueDate.toLocaleDateString('en-US', {month: 'long', day: 'numeric', year: 'numeric'});
                    const amountLabel = '\u20b1' + rowAmount.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});

                    let statusText = 'Upcoming';
                    let statusClass = 'bg-blue-100 text-blue-700';
                    const isSameMonthAsLastPaid = lastPaid &&
                        cur.getFullYear() === lastPaid.getFullYear() &&
                        cur.getMonth() === lastPaid.getMonth();
                    const isBeforeLastPaid = lastPaid &&
                        (cur.getFullYear() < lastPaid.getFullYear() ||
                        (cur.getFullYear() === lastPaid.getFullYear() && cur.getMonth() < lastPaid.getMonth()));

                    if (isBeforeLastPaid) {
                        statusText = 'Paid';
                        statusClass = 'bg-green-100 text-green-700';
                    } else if (isSameMonthAsLastPaid) {
                        statusText = amountPaid >= rowAmount ? 'Paid' : 'Partially Paid';
                        statusClass = amountPaid >= rowAmount ? 'bg-green-100 text-green-700' : 'bg-orange-100 text-orange-700';
                    } else if (dueDate < today) {
                        statusText = 'Overdue';
                        statusClass = 'bg-red-100 text-red-700';
                    } else if (dueDate.getMonth() === today.getMonth() && dueDate.getFullYear() === today.getFullYear()) {
                        statusText = 'Due This Month';
                        statusClass = 'bg-yellow-100 text-yellow-700';
                    }

                    if (nextCollectiblePayment === null && statusText !== 'Paid' && statusText !== 'Partially Paid') {
                        nextCollectiblePayment = {
                            monthLabel: monthLabel,
                            amount: rowAmount,
                        };
                    }

                    const methodLabel = (statusText === 'Paid' || statusText === 'Partially Paid')
                        ? formatPaymentMethod(paymentMethod)
                        : '—';
                    const canOpenReceipt = statusText === 'Paid' || statusText === 'Partially Paid';
                    const paymentDateLabel = lastPaid
                        ? lastPaid.toLocaleDateString('en-US', {month: 'long', day: 'numeric', year: 'numeric'})
                        : '—';
                    const actionHtml = canOpenReceipt
                        ? '<button type="button" class="js-receipt-btn inline-flex items-center px-3 py-1.5 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-semibold border border-indigo-200"><i class="fas fa-receipt mr-1"></i> Receipt</button>'
                        : '<span class="text-xs text-gray-400">—</span>';

                    const tr = document.createElement('tr');
                    tr.className = displayedRows % 2 === 0 ? 'bg-white' : 'bg-gray-50';
                    tr.innerHTML = '<td class="px-4 py-3 text-sm font-medium text-gray-900">' + monthLabel + '</td>' +
                        '<td class="px-4 py-3 text-sm text-gray-600">' + dueDateLabel + '</td>' +
                        '<td class="px-4 py-3 text-sm font-semibold text-gray-900">' + amountLabel + '</td>' +
                        '<td class="px-4 py-3 text-sm text-gray-600">' + methodLabel + '</td>' +
                        '<td class="px-4 py-3"><span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full ' + statusClass + '">' + statusText + '</span></td>' +
                        '<td class="px-4 py-3">' + actionHtml + '</td>';

                    if (canOpenReceipt) {
                        const receiptButton = tr.querySelector('.js-receipt-btn');
                        if (receiptButton) {
                            receiptButton.addEventListener('click', function() {
                                openReceiptDetailsModal({
                                    tenant: tenantName || '—',
                                    method: methodLabel,
                                    amount: rowAmount,
                                    paymentNo: '—',
                                    reference: '—',
                                    status: statusText,
                                    paymentDate: paymentDateLabel,
                                    notes: '',
                                    receiptUrl: '',
                                });
                            });
                        }
                    }

                    scheduleBody.appendChild(tr);
                    displayedRows++;
                    cur.setMonth(cur.getMonth() + 1);
                }
            }

            if (displayedRows === 0) {
                scheduleBody.innerHTML = '<tr><td colspan="6" class="px-4 py-4 text-sm text-gray-500 text-center">No monthly dues yet.</td></tr>';
            }
            
            const payBtn = document.getElementById('detail-pay-btn');
            if (nextCollectiblePayment !== null) {
                payBtn.classList.remove('hidden');
                payBtn.onclick = function() {
                    closeViewDetailModal();
                    openPaymentModal(bookingId, tenantName, nextCollectiblePayment.monthLabel, nextCollectiblePayment.amount, 0);
                };
            } else {
                payBtn.classList.add('hidden');
                payBtn.onclick = null;
            }
            
            document.getElementById('view-detail-modal').style.display = 'flex';
        }
        
        function closeViewDetailModal() {
            document.getElementById('view-detail-modal').style.display = 'none';
        }

        function openReceiptDetailsModal(data) {
            const modal = document.getElementById('receipt-detail-modal');
            const statusText = String(data.status || 'Paid');
            const statusLower = statusText.toLowerCase();

            document.getElementById('rd-tenant').textContent = data.tenant || '—';
            document.getElementById('rd-amount').textContent = '₱' + Number(data.amount || 0).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
            document.getElementById('rd-payment-date').textContent = data.paymentDate || '—';
            document.getElementById('rd-method').textContent = data.method || '—';
            document.getElementById('rd-payment-no').textContent = data.paymentNo || '—';
            document.getElementById('rd-reference').textContent = data.reference || '—';
            document.getElementById('rd-notes').textContent = data.notes && data.notes.trim() !== '' ? data.notes : '—';

            const statusEl = document.getElementById('rd-status');
            statusEl.textContent = statusText;
            statusEl.className = 'text-2xl font-bold ' + (statusLower.includes('paid') ? 'text-green-600' : 'text-orange-600');

            const container = document.getElementById('rd-receipt-container');
            const link = document.getElementById('rd-receipt-link');
            if (data.receiptUrl) {
                const ext = data.receiptUrl.split('.').pop().toLowerCase().split('?')[0];
                if (ext === 'pdf') {
                    container.innerHTML = `<iframe src="${data.receiptUrl}" class="w-full" style="min-height:220px; border:none;"></iframe>`;
                } else {
                    container.innerHTML = `<img src="${data.receiptUrl}" alt="Payment Receipt" class="max-w-full max-h-64 object-contain rounded">`;
                }
                link.href = data.receiptUrl;
                link.classList.remove('hidden');
            } else {
                container.innerHTML = '<p class="text-gray-400 text-sm">No receipt uploaded</p>';
                link.classList.add('hidden');
            }

            modal.style.display = 'flex';
        }

        function closeReceiptDetailsModal() {
            document.getElementById('receipt-detail-modal').style.display = 'none';
        }

        document.getElementById('receipt-detail-modal').addEventListener('click', function(e) {
            if (e.target === this) closeReceiptDetailsModal();
        });
        
        // Search functionality — filters PHP-rendered DOM rows
        document.getElementById('search-unpaid-input').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase().trim();
            const tbody = document.getElementById('unpaid-table');
            const allRows = Array.from(tbody.querySelectorAll('tr.rental-row'));

            if (searchTerm === '') {
                allRows.forEach(row => row.style.display = '');
                unpaidCurrentPage = 1;
                renderUnpaidPayments();
                return;
            }

            allRows.forEach(row => {
                row.style.display = row.textContent.toLowerCase().includes(searchTerm) ? '' : 'none';
            });
            const visibleCount = allRows.filter(r => r.style.display !== 'none').length;
            updateUnpaidPagination(visibleCount, Math.max(1, Math.ceil(visibleCount / unpaidItemsPerPage)));
        });
        
        // Initialize pagination buttons
        document.getElementById('unpaidPrevBtn').addEventListener('click', () => {
            if (unpaidCurrentPage > 1) {
                unpaidCurrentPage--;
                renderUnpaidPayments();
            }
        });
        
        document.getElementById('unpaidNextBtn').addEventListener('click', () => {
            const totalRows = document.getElementById('unpaid-table').querySelectorAll('tr.rental-row').length;
            const totalPages = Math.max(1, Math.ceil(totalRows / unpaidItemsPerPage));
            if (unpaidCurrentPage < totalPages) {
                unpaidCurrentPage++;
                renderUnpaidPayments();
            }
        });

        document.getElementById('paidPrevBtn').addEventListener('click', () => {
            if (paidCurrentPage > 1) {
                paidCurrentPage--;
                renderPaidPayments();
            }
        });

        document.getElementById('paidNextBtn').addEventListener('click', () => {
            const totalRows = document.getElementById('paid-table').querySelectorAll('tr.paid-row').length;
            const totalPages = Math.max(1, Math.ceil(totalRows / paidItemsPerPage));
            if (paidCurrentPage < totalPages) {
                paidCurrentPage++;
                renderPaidPayments();
            }
        });
        
        document.getElementById('templatesPrevBtn').addEventListener('click', () => {
            if (templatesCurrentPage > 1) {
                templatesCurrentPage--;
                renderTemplates();
            }
        });
        
        document.getElementById('templatesNextBtn').addEventListener('click', () => {
            const totalPages = Math.ceil(templatesData.length / templatesItemsPerPage);
            if (templatesCurrentPage < totalPages) {
                templatesCurrentPage++;
                renderTemplates();
            }
        });
        
        // Payment Modal Functions
        function getCashAdvanceCoverageOptions(bookingId, fallbackAmount, fallbackMonth) {
            const schedules = bookingSchedulesByBookingId[String(bookingId)] || [];
            const eligible = Array.isArray(schedules)
                ? schedules
                    .filter((schedule) => {
                        const status = String(schedule.status || 'pending').toLowerCase();
                        return !['paid', 'pending_verification'].includes(status);
                    })
                    .sort((a, b) => {
                        const aMonth = parseInt(a.month_number || 0, 10);
                        const bMonth = parseInt(b.month_number || 0, 10);
                        if (aMonth !== bMonth) {
                            return aMonth - bMonth;
                        }
                        return String(a.due_date || '').localeCompare(String(b.due_date || ''));
                    })
                : [];

            if (eligible.length === 0) {
                return {
                    amounts: [parseFloat(fallbackAmount || 0)],
                    month_labels: [fallbackMonth || 'Current Month'],
                };
            }

            const limited = eligible.slice(0, 12);
            return {
                amounts: limited.map((schedule) => parseFloat(schedule.amount || 0)),
                month_labels: limited.map((schedule, idx) => {
                    if (!schedule.due_date) {
                        return 'Month ' + (idx + 1);
                    }
                    const dueDate = new Date(String(schedule.due_date) + 'T00:00:00');
                    return dueDate.toLocaleDateString('en-US', { month: 'long', year: 'numeric' });
                }),
            };
        }

        function renderCashAdvanceCoverageOptions() {
            const container = document.getElementById('payment-advance-options');
            const hiddenInput = document.getElementById('payment-advance-months-hidden');
            if (!container || !hiddenInput) {
                return;
            }

            const amounts = Array.isArray(cashAdvanceCoverage.amounts) && cashAdvanceCoverage.amounts.length > 0
                ? cashAdvanceCoverage.amounts
                : [0];
            const monthLabels = Array.isArray(cashAdvanceCoverage.month_labels)
                ? cashAdvanceCoverage.month_labels
                : [];
            const maxMonths = Math.max(1, Math.min(amounts.length, 5));
            const selectedMonths = Math.max(1, Math.min(parseInt(hiddenInput.value || '1', 10) || 1, maxMonths));
            hiddenInput.value = String(selectedMonths);

            container.innerHTML = '';

            for (let i = 1; i <= maxMonths; i++) {
                let total = 0;
                for (let j = 0; j < i; j++) {
                    total += parseFloat(amounts[j] || 0);
                }

                const monthLabel = monthLabels[i - 1] || ('Month ' + i);
                const item = document.createElement('label');
                item.className = 'flex items-center justify-between gap-3 p-2.5 border rounded-xl cursor-pointer transition hover:border-blue-400';
                item.innerHTML =
                    '<span class="flex items-center gap-2">' +
                        '<input type="radio" name="payment_advance_months_radio" value="' + i + '" ' + (i === selectedMonths ? 'checked' : '') + '>' +
                        '<span class="text-sm font-semibold text-gray-800">' + monthLabel + '</span>' +
                    '</span>' +
                    '<span class="text-sm font-bold text-blue-700">₱' + total.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + '</span>';

                container.appendChild(item);
            }

            container.querySelectorAll('input[name="payment_advance_months_radio"]').forEach((radio) => {
                radio.addEventListener('change', function(event) {
                    hiddenInput.value = event.target.value;
                    updatePaymentTotal();
                });
            });
        }

        function openPaymentModal(bookingId, tenantName, paymentMonth, rentAmount, depositAmount) {
            document.getElementById('payment-booking-id').value = bookingId;
            document.getElementById('payment-tenant-name').value = tenantName;
            document.getElementById('payment-month').value = paymentMonth;
            document.getElementById('payment-rent-amount').value = rentAmount;
            document.getElementById('payment-advance-months-hidden').value = 1;

            cashAdvanceCoverage = getCashAdvanceCoverageOptions(bookingId, rentAmount, paymentMonth);
            renderCashAdvanceCoverageOptions();
            updatePaymentTotal();
            
            // Reset fields
            document.getElementById('payment-method').value = 'cash';
            document.getElementById('payment-method-display').value = 'Cash';
            document.getElementById('payment-notes').value = '';
            document.getElementById('payment-confirm-checkbox').checked = false;
            
            // Show modal
            const modal = document.getElementById('payment-modal');
            modal.classList.remove('hidden');
            modal.style.display = 'flex';
        }
        
        function closePaymentModal() {
            const modal = document.getElementById('payment-modal');
            modal.classList.add('hidden');
            modal.style.display = 'none';
        }
        
        function updatePaymentTotal() {
            const amounts = Array.isArray(cashAdvanceCoverage.amounts) && cashAdvanceCoverage.amounts.length > 0
                ? cashAdvanceCoverage.amounts
                : [parseFloat(document.getElementById('payment-rent-amount').value) || 0];
            const selectedMonths = Math.max(1, parseInt(document.getElementById('payment-advance-months-hidden').value || '1', 10) || 1);
            const monthsToCover = Math.max(1, Math.min(selectedMonths, amounts.length));

            let total = 0;
            for (let i = 0; i < monthsToCover; i++) {
                total += parseFloat(amounts[i] || 0);
            }

            document.getElementById('payment-total-amount').value = '₱' + total.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
        }
        
        function confirmPayment() {
            const bookingId = document.getElementById('payment-booking-id').value;
            const tenantName = document.getElementById('payment-tenant-name').value;
            const paymentMonth = document.getElementById('payment-month').value;
            const paymentMethod = document.getElementById('payment-method').value;
            const paymentNotes = document.getElementById('payment-notes').value;
            const advanceMonths = Math.max(1, parseInt(document.getElementById('payment-advance-months-hidden').value || '1', 10) || 1);
            const confirmed = document.getElementById('payment-confirm-checkbox').checked;
            
            // Validation
            if (!confirmed) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Confirmation required',
                    text: 'Please confirm that you have received the cash payment.'
                });
                return;
            }

            Swal.fire({
                title: 'Marking as paid...',
                text: 'Please wait while we record the cash payment.',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            // Send AJAX request
            fetch('<?= base_url('staff/markPaymentPaid') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    booking_id: bookingId,
                    payment_date: new Date().toISOString().split('T')[0],
                    physical_payment_method: paymentMethod,
                    payment_notes: paymentNotes,
                    advance_months: advanceMonths
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const monthsPaid = Number(data.months_paid || advanceMonths);
                    const monthsLabel = monthsPaid === 1 ? '1 month' : `${monthsPaid} months`;
                    Swal.fire({
                        icon: 'success',
                        title: 'Marked as Paid',
                        text: `Cash payment for ${tenantName} was marked as paid (${monthsLabel}). Use the Remit button in the Paid tab when ready.`
                    }).then(() => {
                        closePaymentModal();
                        window.location.href = '<?= base_url('staff/rentals') ?>?refresh=' + Date.now() + '#paid';
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Mark as paid failed',
                        text: data.message || 'Failed to record cash payment'
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Network error',
                    text: 'An error occurred while recording cash payment'
                });
            });
        }

        function openRemittancePrompt(bookingId, tenantName, padId, hasPendingRemittance, lastReference) {
            if (!hasPendingRemittance) {
                const referenceLabel = (lastReference || '').trim() !== '' ? `Reference: ${lastReference}` : 'No pending remittance for this booking.';
                Swal.fire({
                    icon: 'info',
                    title: 'Already Remitted',
                    text: referenceLabel,
                });
                return;
            }

            Swal.fire({
                icon: 'question',
                title: 'Submit Remittance to Admin?',
                html: `Submit remittance for <strong>${tenantName}</strong> (Pad ${padId})?`,
                input: 'textarea',
                inputPlaceholder: 'Remittance notes (optional)',
                inputAttributes: {
                    'aria-label': 'Remittance notes',
                },
                showCancelButton: true,
                confirmButtonText: 'Submit Remittance',
                confirmButtonColor: '#f59e0b',
                cancelButtonText: 'Cancel',
                showLoaderOnConfirm: true,
                preConfirm: (notes) => {
                    return fetch('<?= base_url('staff/submitCashRemittance') ?>', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            booking_id: bookingId,
                            remittance_date: new Date().toISOString().split('T')[0],
                            remittance_notes: notes || '',
                        })
                    })
                    .then((response) => response.json())
                    .then((data) => {
                        if (!data.success) {
                            throw new Error(data.message || 'Failed to submit remittance.');
                        }
                        return data;
                    })
                    .catch((error) => {
                        Swal.showValidationMessage(error.message || 'Failed to submit remittance.');
                    });
                },
            }).then((result) => {
                if (!result.isConfirmed || !result.value) {
                    return;
                }

                const remittedMonths = Number(result.value.months_remitted || 1);
                const remittedLabel = remittedMonths === 1 ? '1 schedule' : `${remittedMonths} schedules`;
                Swal.fire({
                    icon: 'success',
                    title: 'Remittance Submitted',
                    text: `Submitted ${remittedLabel}. It is now posted as paid in Admin view.`,
                }).then(() => {
                    window.location.href = '<?= base_url('staff/rentals') ?>?refresh=' + Date.now() + '#paid';
                });
            });
        }

        async function forfeitDeposit(bookingId, tenantName, depositAmount) {
            const confirmResult = await Swal.fire({
                title: 'Mark Deposit as Non-Returnable?',
                html: `<div class="text-left">` +
                    `<p class="mb-2"><strong>Tenant:</strong> ${tenantName}</p>` +
                    `<p class="mb-2"><strong>Amount:</strong> P${Number(depositAmount || 0).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</p>` +
                    `<p class="text-sm text-red-600">Provide a clear reason (example: damage sa pad).</p>` +
                    `</div>`,
                icon: 'warning',
                input: 'textarea',
                inputLabel: 'Reason (required)',
                inputPlaceholder: 'Type forfeiture reason...',
                inputValidator: (value) => {
                    if (!String(value || '').trim()) {
                        return 'Reason is required.';
                    }
                    return null;
                },
                showCancelButton: true,
                confirmButtonText: 'Yes, mark as forfeited',
                cancelButtonText: 'Cancel',
                reverseButtons: true,
                confirmButtonColor: '#dc2626'
            });

            if (!confirmResult.isConfirmed) {
                return;
            }

            fetch('<?= base_url('staff/forfeitDeposit') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    booking_id: Number(bookingId),
                    reason: String(confirmResult.value || '').trim()
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Deposit Forfeited',
                        text: data.message || 'Security deposit marked as non-returnable.'
                    }).then(() => {
                        window.location.href = '<?= base_url('staff/rentals') ?>?refresh=' + Date.now() + '#paid';
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Unable to Forfeit Deposit',
                        text: data.message || 'Please check eligibility and try again.'
                    });
                }
            })
            .catch(() => {
                Swal.fire({
                    icon: 'error',
                    title: 'Network Error',
                    text: 'Please try again.'
                });
            });
        }
        
        // Mark payment as paid function (for already paid bookings - GCash/PayMaya monthly payments)
        function markAsPaid(bookingId, tenantName, paymentMonth) {
            alert('Only admin can approve or post tenant payments.');
            return;

            if (confirm(`Mark ${tenantName}'s payment for ${paymentMonth} as paid?`)) {
                // Send AJAX request to mark payment
                fetch('<?= base_url('staff/markPaymentPaid') ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        booking_id: bookingId,
                        payment_date: new Date().toISOString().split('T')[0]
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Payment marked as paid successfully!');
                        location.reload();
                    } else {
                        alert('Error: ' + (data.message || 'Failed to mark payment as paid'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred while marking payment as paid');
                });
            }
        }
        
        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            renderUnpaidPayments();
            renderPaidPayments();
        });
        
        // Close modals when clicking outside
        window.addEventListener('click', function(e) {
            if (e.target === document.getElementById('view-detail-modal')) {
                closeViewDetailModal();
            }
            if (e.target === document.getElementById('receipt-detail-modal')) {
                closeReceiptDetailsModal();
            }
            if (e.target === document.getElementById('payment-modal')) {
                closePaymentModal();
            }
        });
    </script>
</body>
</html>
