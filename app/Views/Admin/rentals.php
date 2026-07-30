<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rentals Management - Pad Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
            .sidebar-item {
            display: flex;
            align-items: center;
            padding: 13px 18px;
            color: rgba(255,255,255,0.72);
            text-decoration: none;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            gap: 13px;
            font-size: 0.9rem;
            border-radius: 10px;
            margin: 2px 10px;
            position: relative;
            overflow: hidden;
        }
        .sidebar-item::before {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 10px;
            background: rgba(255,255,255,0.09);
            opacity: 0;
            transition: opacity 0.25s;
            pointer-events: none;
        }
        .sidebar-item:hover {
            color: white;
        }
        .sidebar-item:hover::before {
            opacity: 1;
        }
        .sidebar-item.active {
            background: rgba(255,255,255,0.16);
            color: white;
            font-weight: 600;
            box-shadow: 0 2px 10px rgba(0,0,0,0.12), inset 0 0 0 1px rgba(255,255,255,0.1);
        }
        .sidebar-item.active::before {
            opacity: 0 !important;
        }
        .sidebar-item.active::after {
            content: '';
            position: absolute;
            right: 0;
            top: 18%;
            width: 3px;
            height: 64%;
            background: rgba(255,255,255,0.75);
            border-radius: 3px 0 0 3px;
        }
        
        .gradient-bg {
            background: linear-gradient(160deg, #002b50 0%, #003A6B 50%, #1B5886 100%);
        }
        
        .dropdown-menu {
            display: none;
            position: absolute;
            right: 0;
            top: 100%;
            margin-top: 0.5rem;
            min-width: 200px;
            z-index: 50;
        }
        .dropdown-menu.show {
            display: block;
            animation: slideDown 0.3s ease;
        }
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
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
        
        /* When requests is targeted */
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
        /* When unpaid is targeted */
        body:has(#unpaid:target) .tab-btn[href="#requests"] {
            color: #6b7280;
            border-bottom-color: transparent;
        }
        body:has(#unpaid:target) .tab-btn[href="#unpaid"] {
            color: #1B5886;
            border-bottom-color: #1B5886;
        }
        /* When paid is targeted */
        body:has(#paid:target) .tab-btn[href="#requests"] {
            color: #6b7280;
            border-bottom-color: transparent;
        }
        body:has(#paid:target) .tab-btn[href="#paid"] {
            color: #1B5886;
            border-bottom-color: #1B5886;
        }
        /* When requests is explicitly targeted (re-clicked) — already default, just ensure others reset */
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
<body class="bg-gray-50 font-sans">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <aside class="gradient-bg text-white flex-shrink-0" style="width:260px;display:flex;flex-direction:column;overflow-y:auto;box-shadow:4px 0 20px rgba(0,0,0,0.15);">
            <div style="padding:22px 20px 18px;border-bottom:1px solid rgba(255,255,255,0.1);margin-bottom:6px;">
                <div style="display:flex;align-items:center;gap:12px;">
                    <div style="width:42px;height:42px;border-radius:12px;overflow:hidden;background:rgba(255,255,255,0.12);flex-shrink:0;">
                        <img src="<?= base_url('Images/LOGO_PAD_RENTAL.jpg') ?>" alt="Logo" style="width:100%;height:100%;object-fit:contain;">
                    </div>
                    <div>
                        <div style="font-size:1.05rem;font-weight:700;line-height:1.2;color:white;">Pad Admin</div>
                        <div style="font-size:0.7rem;color:rgba(255,255,255,0.5);">Management System</div>
                    </div>
                </div>
            </div>
            <nav style="flex:1;padding:8px 0;">
                <a href="<?= base_url('admin/dashboard') ?>" class="sidebar-item">
                    <i class="fas fa-tachometer-alt"></i><span>Dashboard</span>
                </a>
                <a href="<?= base_url('admin/apartmentmanagement') ?>" class="sidebar-item">
                    <i class="fas fa-th-large"></i><span>Pad Management</span>
                </a>
                <a href="<?= base_url('admin/caretakers') ?>" class="sidebar-item">
                    <i class="fas fa-user-tie"></i><span>Manage Caretaker</span>
                </a>
                <a href="<?= base_url('admin/active') ?>" class="sidebar-item">
                    <i class="fas fa-users"></i><span>Tenants</span>
                </a>
                <a href="<?= base_url('admin/bookings') ?>" class="sidebar-item">
                    <i class="fas fa-calendar-check"></i><span>Bookings</span>
                    <?php $bookingModel = new \App\Models\BookingModel(); $pendingCount = $bookingModel->getPendingCount(); if ($pendingCount > 0): ?>
                        <span style="margin-left:auto;background:#ef4444;color:white;font-size:0.7rem;border-radius:9999px;padding:2px 7px;font-weight:700;"><?= $pendingCount ?></span>
                    <?php endif; ?>
                </a>
                <a href="<?= base_url('admin/rentals') ?>" class="sidebar-item active">
                    <i class="fas fa-file-contract"></i><span>Rentals</span>
                </a>
                <a href="<?= base_url('admin/reports') ?>" class="sidebar-item">
                    <i class="fas fa-chart-bar"></i><span>Reports</span>
                </a>
            </nav>
            <div style="padding:14px;border-top:1px solid rgba(255,255,255,0.1);">
                <div style="display:flex;align-items:center;gap:10px;padding:10px 12px;background:rgba(255,255,255,0.07);border-radius:10px;">
                    <div style="width:36px;height:36px;background:rgba(255,255,255,0.15);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="fas fa-user-shield" style="font-size:0.9rem;"></i>
                    </div>
                    <div style="flex:1;min-width:0;">
                        <div style="font-size:0.85rem;font-weight:600;color:white;">Admin User</div>
                        <div style="font-size:0.7rem;color:rgba(255,255,255,0.5);">Administrator</div>
                    </div>
                    <a href="<?= base_url('auth/logout') ?>" style="color:rgba(255,255,255,0.55);font-size:0.9rem;transition:color 0.2s;" title="Logout" onmouseover="this.style.color='#fca5a5'" onmouseout="this.style.color='rgba(255,255,255,0.55)'" >
                        <i class="fas fa-sign-out-alt"></i>
                    </a>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 overflow-y-auto">
            <!-- Top Header -->
            <header style="background:white;border-bottom:1px solid #e8edf2;padding:14px 28px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:40;box-shadow:0 1px 8px rgba(0,0,0,0.05);">
                <div>
                    <div style="font-size:1.45rem;font-weight:700;color:#003A6B;line-height:1.2;">Rentals</div>
                </div>
                <div style="display:flex;align-items:center;gap:12px;">
                    <div style="background:#eaf4fb;border:1px solid rgba(82,147,187,0.18);border-radius:12px;padding:10px 16px;display:flex;align-items:center;gap:10px;box-shadow:0 4px 14px rgba(82,147,187,0.10);">
                        <div style="width:34px;height:34px;border-radius:10px;background:#d6eaf7;display:flex;align-items:center;justify-content:center;color:#1B5886;flex-shrink:0;">
                            <i class="fas fa-clock" style="font-size:0.88rem;"></i>
                        </div>
                        <div style="display:flex;align-items:center;gap:10px;white-space:nowrap;">
                            <div style="font-size:1.05rem;font-weight:800;color:#003A6B;line-height:1;" id="ph-time">00:00</div>
                            <span style="color:#7aa6c4;font-weight:700;font-size:0.95rem;">|</span>
                            <div style="font-size:0.88rem;color:#3776A1;font-weight:500;line-height:1;" id="ph-date">Loading...</div>
                        </div>
                    </div>
                    <?= view('Admin/partials/notification_bell') ?>
                    <div style="position:relative;">
                        <button id="profileBtn" style="display:flex;align-items:center;gap:8px;background:#EBF4FB;border:none;border-radius:10px;padding:7px 14px 7px 8px;cursor:pointer;transition:background 0.2s;" onmouseover="this.style.background='#d4eaf7'" onmouseout="this.style.background='#EBF4FB'">
                            <div style="width:30px;height:30px;border-radius:8px;background:linear-gradient(135deg,#003A6B,#3776A1);display:flex;align-items:center;justify-content:center;">
                                <i class="fas fa-user" style="color:white;font-size:0.8rem;"></i>
                            </div>
                            <span style="font-size:0.85rem;font-weight:600;color:#003A6B;"><?= esc(session()->get('user_first_name') ?? 'Admin') ?></span>
                            <i class="fas fa-chevron-down" style="font-size:0.65rem;color:#5293BB;"></i>
                        </button>
                        <div id="profileDropdown" class="dropdown-menu bg-white rounded-lg shadow-xl border border-gray-100">
                            <div class="p-3 border-b border-gray-100">
                                <p class="font-semibold text-ateneo-blue text-sm"><?= esc(session()->get('user_first_name') ?? 'Admin') ?> User</p>
                                <p class="text-xs text-gray-500">Administrator</p>
                            </div>
                            <a href="javascript:void(0)" class="flex items-center space-x-3 px-4 py-3 hover:bg-blue-50 transition">
                                <i class="fas fa-user-circle text-blue-600"></i>
                                <span class="text-sm text-gray-700">Profile</span>
                            </a>
                            <a href="<?= base_url('auth/logout') ?>" class="flex items-center space-x-3 px-4 py-3 hover:bg-red-50 transition">
                                <i class="fas fa-sign-out-alt text-red-500"></i>
                                <span class="text-sm text-red-500">Logout</span>
                            </a>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Content Section -->
            <section class="p-6">
                <?php
                // Build tab datasets once so badge counts always match visible rows.
                $todayDate = date('Y-m-d');
                $currentMonth = date('Y-m');
                $unpaidRentals = [];
                $paidRentals = [];

                if (!empty($rentals)) {
                    foreach ($rentals as $rental) {
                        $currentDueDate = trim((string) ($rental['current_due_date'] ?? ''));
                        $currentDueStatus = strtolower(trim((string) ($rental['current_due_status'] ?? '')));
                        $hasOpenDue = $currentDueDate !== '' && in_array($currentDueStatus, ['pending', 'overdue'], true);
                        $daysUntilDue = null;

                        if ($hasOpenDue) {
                            $daysUntilDue = (strtotime($currentDueDate) - strtotime($todayDate)) / 86400;
                            if ($daysUntilDue <= 6) {
                                $unpaidRentals[] = $rental;
                            }
                        }

                        $hasFutureOpenDueOutsideWindow = $hasOpenDue && $daysUntilDue !== null && $daysUntilDue > 6;

                        $amountPaid = (float) ($rental['amount_paid'] ?? 0);
                        $monthlyRent = (float) ($rental['monthly_rent'] ?? 0);
                        $isPaidThisMonth = !empty($rental['last_payment_date'])
                            && $amountPaid >= $monthlyRent
                            && date('Y-m', strtotime((string) $rental['last_payment_date'])) === $currentMonth;
                        $isDepositReturnCandidate = !empty($rental['deposit_term_completed'])
                            && (
                                !empty($rental['deposit_return_eligible'])
                            || !empty($rental['deposit_returned'])
                            || !empty($rental['deposit_forfeited'])
                            );

                        $scheduleRows = is_array($rental['payment_schedules'] ?? null) ? $rental['payment_schedules'] : [];
                        $hasPostedPaidSchedule = false;
                        $hasUnremittedCashCollection = false;

                        foreach ($scheduleRows as $scheduleRow) {
                            $scheduleStatus = strtolower(trim((string)($scheduleRow['status'] ?? 'pending')));
                            if ($scheduleStatus !== 'paid') {
                                continue;
                            }

                            $scheduleMethod = strtolower(trim((string)($scheduleRow['payment_method'] ?? '')));
                            $scheduleReference = strtoupper(trim((string)($scheduleRow['payment_reference'] ?? '')));
                            $scheduleNotesLower = strtolower(trim((string)($scheduleRow['notes'] ?? '')));

                            if (in_array($scheduleMethod, ['cash', 'pay-arrival'], true)) {
                                $isPostedCash = strpos($scheduleReference, 'REMIT-CASH-') === 0
                                    || strpos($scheduleNotesLower, 'submitted for admin remittance verification') !== false
                                    || strpos($scheduleNotesLower, 'manual cash payment recorded by admin') !== false
                                    || (strpos($scheduleReference, 'CASH-') === 0 && strpos($scheduleReference, 'CASH-RECV-') !== 0);

                                if ($isPostedCash) {
                                    $hasPostedPaidSchedule = true;
                                } else {
                                    $hasUnremittedCashCollection = true;
                                }

                                continue;
                            }

                            $hasPostedPaidSchedule = true;
                        }

                        // Staff-collected cash should only appear in Admin Paid after remittance/posting.
                        $isVisibleToAdminPaid = !$hasUnremittedCashCollection;
                        $isSettledWithoutOpenDue = $hasPostedPaidSchedule && !$hasOpenDue;

                        if (($isPaidThisMonth || $isDepositReturnCandidate || $hasFutureOpenDueOutsideWindow || $isSettledWithoutOpenDue) && $isVisibleToAdminPaid) {
                            $paidRentals[] = $rental;
                        }
                    }
                }

                $unpaidCount = count($unpaidRentals);
                $paidCount = count($paidRentals);
                ?>
                
                <?php $requestsCount = isset($pendingVerifications) ? count($pendingVerifications) : 0; ?>

                <!-- Tab Navigation -->
                <div class="flex border-b border-gray-200 mb-6">
                    <a href="#requests" class="tab-btn px-6 py-3 font-semibold text-gray-500 flex items-center">
                        Payment Requests
                        <?php if ($requestsCount > 0): ?>
                            <span class="ml-2 px-2 py-0.5 text-xs rounded-full bg-blue-600 text-white animate-pulse"><?= $requestsCount ?></span>
                        <?php endif; ?>
                    </a>
                    <a href="#unpaid" class="tab-btn px-6 py-3 font-semibold text-gray-500 flex items-center">
                        Due Soon / Overdue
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
                
                <!-- Due Soon / Overdue Tab -->
                <div id="unpaid" class="tab-content">
                    <!-- Info Banner -->
                    <div class="mb-6 bg-orange-50 border-l-4 border-orange-400 p-4 rounded-lg">
                        <div class="flex items-start">
                            <i class="fas fa-exclamation-triangle text-orange-500 mt-0.5 mr-3"></i>
                            <div>
                                <p class="text-sm text-orange-800 font-medium">Due Soon / Overdue</p>
                                <p class="text-sm text-orange-700 mt-1">
                                    Shows tenants whose monthly rent is <strong>due today, overdue, or due within the next 6 days</strong> and have not yet paid.
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-white rounded-xl shadow-md overflow-hidden">
                        <div class="p-6 border-b border-gray-200 flex justify-between items-center">
                            <h3 class="text-xl font-bold text-ateneo-blue">Due Soon / Overdue Payments</h3>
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
                                    <?php if (isset($rentals) && !empty($rentals)): ?>
                                        <?php if (!empty($unpaidRentals)): ?>
                                            <?php foreach ($unpaidRentals as $rental): ?>
                                                <?php
                                                // Get amounts
                                                $monthlyRent = (float)($rental['current_due_rent'] ?? $rental['monthly_rent'] ?? 0);
                                                $depositAmount = (float)($rental['current_due_deposit'] ?? 0);
                                                $tenantDepositAmount = (float)($rental['deposit_amount'] ?? 0);
                                                $currentDueDateRaw = $rental['current_due_date'] ?? null;
                                                $totalDue = (float)($rental['current_due_amount'] ?? ($monthlyRent + $depositAmount));
                                                $amountPaidSoFar = 0.0;
                                                
                                                $dueDate = !empty($currentDueDateRaw)
                                                    ? date('F d, Y', strtotime($currentDueDateRaw))
                                                    : '—';
                                                
                                                // Urgency calculation
                                                $today = date('Y-m-d');
                                                $dueDateCheck = !empty($currentDueDateRaw) ? date('Y-m-d', strtotime($currentDueDateRaw)) : $today;
                                                $daysUntilDue = (int)floor((strtotime($dueDateCheck) - strtotime($today)) / 86400);
                                                $isPastDue = $daysUntilDue < 0;
                                                ?>
                                            <tr class="rental-row hover:bg-gray-50 transition">
                                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">#<?= str_pad($rental['id'], 6, '0', STR_PAD_LEFT) ?></td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= esc($rental['tenant_name']) ?></td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Pad <?= esc($rental['pad_id']) ?></td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">
                                                    ₱<?= number_format($monthlyRent, 2) ?>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-indigo-600">
                                                    ₱<?= number_format($totalDue, 2) ?>
                                                </td>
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
                                                        <i class="fas fa-eye"></i>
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
                                <div id="unpaidPageNumbers" class="flex space-x-1"></div>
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
                                </thead>
                                <tbody id="paid-table" class="bg-white divide-y divide-gray-200">
                                    <?php if (isset($rentals) && !empty($rentals)): ?>
                                        <?php if (!empty($paidRentals)): ?>
                                            <?php foreach ($paidRentals as $rental): ?>
                                                <?php
                                                // Get amounts
                                                $monthlyRent = $rental['monthly_rent'] ?? 0;
                                                $depositAmount = $rental['deposit_amount'] ?? 0;
                                                $amountPaidSoFar = (float)($rental['amount_paid'] ?? 0);
                                                $depositReturnTrackingEnabled = !empty($rental['deposit_return_tracking_enabled']);
                                                $depositReturnEligible = !empty($rental['deposit_return_eligible']);
                                                $depositReturned = !empty($rental['deposit_returned']);
                                                $depositForfeited = !empty($rental['deposit_forfeited']);
                                                $depositReturnedAt = !empty($rental['deposit_returned_at'])
                                                    ? date('M d, Y g:i A', strtotime($rental['deposit_returned_at']))
                                                    : '';
                                                $depositReturnReason = trim((string)($rental['deposit_return_reason'] ?? ''));
                                                $depositForfeitReason = trim((string)($rental['deposit_forfeit_reason'] ?? ''));
                                                $depositTermCompleted = !empty($rental['deposit_term_completed']);
                                                $depositActionLockedReason = $depositReturnReason !== ''
                                                    ? $depositReturnReason
                                                    : 'Deposit action is available only after the full rent term is completed.';
                                                
                                                // Get last payment date
                                                $lastPaymentDate = $rental['last_payment_date'] ?? null;
                                                $paymentDateFormatted = !empty($lastPaymentDate)
                                                    ? date('F d, Y', strtotime($lastPaymentDate))
                                                    : '—';

                                                $scheduleRows = is_array($rental['payment_schedules'] ?? null) ? $rental['payment_schedules'] : [];
                                                $allSchedulesPaid = !empty($scheduleRows);
                                                foreach ($scheduleRows as $scheduleRow) {
                                                    $scheduleStatus = strtolower(trim((string)($scheduleRow['status'] ?? 'pending')));
                                                    if (!in_array($scheduleStatus, ['paid', 'pending_verification'], true)) {
                                                        $allSchedulesPaid = false;
                                                        break;
                                                    }

                                                    $scheduleMethod = strtolower(trim((string)($scheduleRow['payment_method'] ?? '')));
                                                    if (in_array($scheduleMethod, ['cash', 'pay-arrival', 'pay on arrival'], true)) {
                                                        $scheduleReference = strtoupper(trim((string)($scheduleRow['payment_reference'] ?? '')));
                                                        $scheduleNotesLower = strtolower(trim((string)($scheduleRow['notes'] ?? '')));
                                                        $isPostedCash = strpos($scheduleReference, 'REMIT-CASH-') === 0
                                                            || strpos($scheduleNotesLower, 'submitted for admin remittance verification') !== false
                                                            || strpos($scheduleNotesLower, 'manual cash payment recorded by admin') !== false
                                                            || (strpos($scheduleReference, 'CASH-') === 0 && strpos($scheduleReference, 'CASH-RECV-') !== 0);

                                                        if (!$isPostedCash) {
                                                            $allSchedulesPaid = false;
                                                            break;
                                                        }
                                                    }
                                                }
                                                
                                                $rentEndDateRaw = trim((string)($rental['rent_end_date'] ?? ''));
                                                $isRentTermEnded = $rentEndDateRaw !== '' && strtotime($rentEndDateRaw) < strtotime($todayDate);

                                                // Prefer next unpaid schedule date (handles advance payments correctly)
                                                if ($allSchedulesPaid && $isRentTermEnded) {
                                                    $nextPaymentMonth = 'Completed';
                                                } elseif ($allSchedulesPaid) {
                                                    $nextPaymentMonth = 'Paid in Advance';
                                                } elseif (!empty($rental['current_due_date'])) {
                                                    $nextPaymentMonth = date('F d, Y', strtotime($rental['current_due_date']));
                                                } elseif (!empty($lastPaymentDate)) {
                                                    $lastPaymentTimestamp = strtotime($lastPaymentDate);
                                                    $nextPaymentTimestamp = strtotime("+1 month", $lastPaymentTimestamp);
                                                    $nextPaymentMonth = date('F d, Y', $nextPaymentTimestamp);
                                                } else {
                                                    $nextPaymentMonth = '—';
                                                }

                                                $paymentMethod = strtolower(trim((string)($rental['payment_method'] ?? '')));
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
                                                        <div class="flex items-center gap-2 flex-wrap">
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
                                                            <?php elseif ($depositReturnTrackingEnabled && $depositReturnEligible): ?>
                                                                <button
                                                                    onclick="returnDeposit(<?= (int)$rental['id'] ?>, '<?= esc($rental['tenant_name'], 'js') ?>', <?= (float)$depositAmount ?>)"
                                                                    class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition-colors"
                                                                >
                                                                    <i class="fas fa-hand-holding-usd"></i> Return Deposit
                                                                </button>
                                                                <button
                                                                    onclick="forfeitDeposit(<?= (int)$rental['id'] ?>, '<?= esc($rental['tenant_name'], 'js') ?>', <?= (float)$depositAmount ?>)"
                                                                    class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors"
                                                                >
                                                                    <i class="fas fa-triangle-exclamation"></i> Forfeit Deposit
                                                                </button>
                                                            <?php elseif ($depositReturnTrackingEnabled): ?>
                                                                <button
                                                                    type="button"
                                                                    class="px-4 py-2 bg-gray-200 text-gray-500 rounded-lg cursor-not-allowed"
                                                                    title="<?= esc($depositReturnReason !== '' ? $depositReturnReason : 'Not eligible for deposit return yet.') ?>"
                                                                    disabled
                                                                >
                                                                    <i class="fas fa-ban"></i> Not Eligible
                                                                </button>
                                                            <?php else: ?>
                                                                <span class="px-3 py-2 bg-amber-100 text-amber-700 rounded-lg text-xs font-semibold" title="Run latest database migration to enable deposit returns.">
                                                                    <i class="fas fa-database mr-1"></i>Migration Required
                                                                </span>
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
                                <div id="paidPageNumbers" class="flex space-x-1"></div>
                                <button id="paidNextBtn" class="px-4 py-2 border border-gray-300 rounded-lg text-blue-sapphire hover:bg-gray-50">
                                    Next <i class="fas fa-chevron-right"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Payment Requests Tab -->
                <div id="requests" class="tab-content">
                    <div class="bg-white rounded-xl shadow-md overflow-hidden">
                        <div class="p-6 border-b border-gray-200 flex justify-between items-center">
                            <div>
                                <h3 class="text-xl font-bold text-ateneo-blue">Payment Requests For Verification</h3>
                                <p class="text-sm text-gray-500 mt-1">Includes tenant online payment submissions awaiting your verification.</p>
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
                                                $pvDate = $pv['payment_date'] ? date('M d, Y g:i A', strtotime($pv['payment_date'])) : '—';
                                                $pvDueDate = $pv['month_label'] ?? ($pv['due_date'] ? date('F Y', strtotime($pv['due_date'])) : '—');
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
                                                <td class="px-6 py-4 whitespace-nowrap text-sm font-mono text-gray-700"><?= esc($pv['payment_reference'] ?? '—') ?></td>
                                                <td class="px-6 py-4 whitespace-nowrap text-xs text-gray-500"><?= $pvDate ?></td>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <button onclick="openVerifyModal(<?= $pv['id'] ?>, '<?= esc($pv['tenant_name']) ?>', 'Pad <?= esc($pv['pad_id']) ?>', '<?= $pvDueDate ?>', <?= $pvDisplayAmount ?>, '<?= $pvMethodLabel ?>', '<?= esc($pv['payment_reference'] ?? '') ?>', '<?= esc($pv['payment_receipt'] ?? '') ?>')"
                                                        class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-lg transition">
                                                        <i class="fas fa-eye mr-1"></i> Review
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
            </section>
        </main>
    </div>

    <!-- Verify Payment Modal -->
    <div id="verify-modal" class="modal">
        <div class="modal-content" style="max-width: 560px;">
            <div class="flex justify-between items-center p-6 border-b border-gray-200">
                <h2 class="text-xl font-bold text-ateneo-blue"><i class="fas fa-receipt mr-2"></i> Review Payment</h2>
                <button onclick="closeVerifyModal()" class="text-gray-400 hover:text-gray-600 text-3xl font-bold leading-none">&times;</button>
            </div>
            <div class="p-6 space-y-4">
                <!-- Payment summary -->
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
                <!-- Receipt -->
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
                <button onclick="submitVerifyDecision('reject')" class="flex-1 px-4 py-2 bg-red-100 hover:bg-red-200 text-red-700 font-semibold rounded-lg transition">
                    <i class="fas fa-times-circle mr-1"></i> Reject
                </button>
                <button onclick="submitVerifyDecision('approve')" class="flex-1 px-4 py-2 bg-green-500 hover:bg-green-600 text-white font-semibold rounded-lg transition">
                    <i class="fas fa-check-circle mr-1"></i> Approve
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
            <div class="flex justify-end p-6 border-t border-gray-200">
                <button type="button" class="px-6 py-2 bg-gray-200 hover:bg-gray-300 rounded-lg font-semibold text-gray-700" onclick="closeViewDetailModal()">Close</button>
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
                <h3 style="font-size: 1.25rem; font-weight: bold; color: #003A6B; margin: 0;">Confirm Payment Receipt</h3>
                <button onclick="closePaymentModal()" style="background: none; border: none; color: #9ca3af; font-size: 1.5rem; cursor: pointer; padding: 0; line-height: 1;">&times;</button>
            </div>
            
            <div style="padding: 1.25rem 1.5rem;">
                <div style="margin-bottom: 1rem; background: #eff6ff; border-left: 4px solid #3b82f6; padding: 0.75rem; border-radius: 4px;">
                    <p style="font-size: 0.875rem; color: #1e40af; margin: 0;">
                        <i class="fas fa-info-circle" style="margin-right: 0.5rem;"></i>
                        <strong>Cash Payment:</strong> Customer is paying physically at the property.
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
                                I confirm that I have received the full payment amount listed above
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
                    <i class="fas fa-check-circle" style="margin-right: 0.5rem;"></i>Confirm Payment
                </button>
            </div>
        </div>
    </div>
    
    <script>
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
            const timeString = now.toLocaleTimeString('en-US', {
                timeZone: 'Asia/Manila',
                hour: '2-digit',
                minute: '2-digit',
                hour12: true
            });
            
            const dateString = now.toLocaleDateString('en-US', {
                timeZone: 'Asia/Manila',
                month: 'short',
                day: 'numeric',
                year: 'numeric'
            });
            
            document.getElementById('ph-time').textContent = timeString;
            document.getElementById('ph-date').textContent = dateString;
        }
        
        setInterval(updatePhilippineTime, 1000);
        updatePhilippineTime();

        // Profile dropdown toggle
        document.getElementById('profileBtn').addEventListener('click', function() {
            document.getElementById('profileDropdown').classList.toggle('show');
        });
        
        // Close dropdown when clicking outside
        window.addEventListener('click', function(e) {
            if (!e.target.closest('#profileBtn') && !e.target.closest('#profileDropdown')) {
                document.getElementById('profileDropdown').classList.remove('show');
            }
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

        function parseDateValue(value, appendMidnight = false) {
            const raw = String(value || '').trim();
            if (
                raw === '' ||
                raw === '-' ||
                raw === '0000-00-00' ||
                raw === '0000-00-00 00:00:00'
            ) {
                return null;
            }

            let normalized = raw;
            if (appendMidnight && /^\d{4}-\d{2}-\d{2}$/.test(raw)) {
                normalized = raw + 'T00:00:00';
            } else if (normalized.includes(' ') && !normalized.includes('T')) {
                normalized = normalized.replace(' ', 'T');
            }

            const parsed = new Date(normalized);
            return Number.isNaN(parsed.getTime()) ? null : parsed;
        }

        function formatDateValue(value, options, fallback = '—', appendMidnight = false) {
            const parsed = parseDateValue(value, appendMidnight);
            return parsed ? parsed.toLocaleDateString('en-US', options) : fallback;
        }

        // View Detail Modal
        function viewDetail(bookingId, tenantName, padId, monthlyRent, depositAmount, amountPaid, paymentMethod, lastPaymentDate, rentStartDate, rentEndDate, durationMonths) {
            // Determine contract end
            let startDate = parseDateValue(rentStartDate, true) || new Date();
            let endDate;
            if (rentEndDate) {
                endDate = parseDateValue(rentEndDate, true) || new Date(startDate);
            } else if (durationMonths > 0) {
                endDate = new Date(startDate);
                endDate.setMonth(endDate.getMonth() + parseInt(durationMonths));
            } else {
                endDate = new Date(startDate);
                endDate.setMonth(endDate.getMonth() + 12);
            }
            
            // Parse last paid date
            let lastPaid = parseDateValue(lastPaymentDate, true);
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
                return `<?= base_url('admin/receipts/') ?>` + encodeURIComponent(fileName);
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
                    const dueDate = parseDateValue(schedule.due_date, true);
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
                    const paymentDateLabel = formatDateValue(
                        schedule.payment_date,
                        {month: 'long', day: 'numeric', year: 'numeric'},
                        '—',
                        true
                    );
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
                    const amountLabel = '₱' + rowAmount.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});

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

        // ── Verify Payment Modal ──────────────────────────────────────────────
        function openVerifyModal(scheduleId, tenant, pad, month, amount, method, reference, receipt) {
            document.getElementById('vm-schedule-id').value = scheduleId;
            document.getElementById('vm-tenant').textContent    = tenant;
            document.getElementById('vm-pad').textContent       = pad;
            document.getElementById('vm-month').textContent     = month;
            document.getElementById('vm-amount').textContent    = '₱' + parseFloat(amount).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
            document.getElementById('vm-method').textContent    = method;
            document.getElementById('vm-reference').textContent = reference || '—';

            const container = document.getElementById('vm-receipt-container');
            const link      = document.getElementById('vm-receipt-link');
            if (receipt) {
                const receiptUrl = `<?= base_url('admin/receipts/') ?>` + receipt;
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

        async function submitVerifyDecision(action) {
            const scheduleId = document.getElementById('vm-schedule-id').value;
            const label = action === 'approve' ? 'Approve' : 'Reject';
            const successState = action === 'approve' ? 'approved' : 'rejected';

            const confirmResult = await Swal.fire({
                title: `${label} payment?`,
                text: `Are you sure you want to ${label.toLowerCase()} this payment?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: label,
                cancelButtonText: 'Cancel',
                reverseButtons: true,
                confirmButtonColor: action === 'approve' ? '#16a34a' : '#dc2626'
            });

            if (!confirmResult.isConfirmed) return;

            fetch('<?= base_url('admin/verifySchedulePayment') ?>', {
                method: 'POST',
                headers: {'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest'},
                body: JSON.stringify({schedule_id: parseInt(scheduleId), action: action})
            })
            .then(r => r.json())
            .then(res => {
                if (res.success) {
                    closeVerifyModal();
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: `Payment ${successState} successfully.`
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: res.message || 'Something went wrong'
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

        async function returnDeposit(bookingId, tenantName, depositAmount) {
            const confirmResult = await Swal.fire({
                title: 'Return Security Deposit?',
                html: `<div class="text-left">` +
                    `<p class="mb-2"><strong>Tenant:</strong> ${tenantName}</p>` +
                    `<p><strong>Amount:</strong> P${Number(depositAmount || 0).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</p>` +
                    `</div>`,
                icon: 'question',
                input: 'textarea',
                inputLabel: 'Notes (optional)',
                inputPlaceholder: 'Add any notes for this deposit return...',
                showCancelButton: true,
                confirmButtonText: 'Yes, return deposit',
                cancelButtonText: 'Cancel',
                reverseButtons: true,
                confirmButtonColor: '#059669'
            });

            if (!confirmResult.isConfirmed) {
                return;
            }

            fetch('<?= base_url('admin/returnDeposit') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    booking_id: Number(bookingId),
                    notes: String(confirmResult.value || '').trim()
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Deposit Returned',
                        text: data.message || 'Security deposit marked as returned.'
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Unable to Return Deposit',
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

            fetch('<?= base_url('admin/forfeitDeposit') ?>', {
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
                        location.reload();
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

        // Close verify modal on outside click
        document.getElementById('verify-modal').addEventListener('click', function(e) {
            if (e.target === this) closeVerifyModal();
        });

        document.getElementById('receipt-detail-modal').addEventListener('click', function(e) {
            if (e.target === this) closeReceiptDetailsModal();
        });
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
                    const dueDate = parseDateValue(schedule.due_date, true);
                    return dueDate
                        ? dueDate.toLocaleDateString('en-US', { month: 'long', year: 'numeric' })
                        : ('Month ' + (idx + 1));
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
                alert('Please confirm that you have received the payment');
                return;
            }
            
            // Send AJAX request
            fetch('<?= base_url('admin/markPaymentPaid') ?>', {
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
                    alert(`Payment for ${tenantName} confirmed successfully (${monthsLabel}).`);
                    closePaymentModal();
                    location.reload();
                } else {
                    alert('Error: ' + (data.message || 'Failed to confirm payment'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while confirming payment');
            });
        }
        
        // Mark payment as paid function (for already paid bookings - GCash/PayMaya monthly payments)
        function markAsPaid(bookingId, tenantName, paymentMonth) {
            if (confirm(`Mark ${tenantName}'s payment for ${paymentMonth} as paid?`)) {
                // Send AJAX request to mark payment
                fetch('<?= base_url('admin/markPaymentPaid') ?>', {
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
    <script>
        // Smooth sidebar transitions
        document.addEventListener('DOMContentLoaded', function() {
            const pageContent = document.querySelector('main, .main-content');

            if (pageContent) {
                pageContent.style.opacity = '0';
                pageContent.style.transform = 'translateY(14px)';
                pageContent.style.transition = 'opacity 0.32s ease, transform 0.32s ease';

                requestAnimationFrame(() => {
                    requestAnimationFrame(() => {
                        pageContent.style.opacity = '1';
                        pageContent.style.transform = 'translateY(0)';
                    });
                });
            }

            document.querySelectorAll('.sidebar-item').forEach(link => {
                link.addEventListener('click', function(e) {
                    const href = this.getAttribute('href');

                    if (!href || href.startsWith('#') || this.target === '_blank' || e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) {
                        return;
                    }

                    e.preventDefault();

                    if (pageContent) {
                        pageContent.style.transition = 'opacity 0.22s ease, transform 0.22s ease';
                        pageContent.style.opacity = '0';
                        pageContent.style.transform = 'translateY(12px)';
                    }

                    setTimeout(() => {
                        window.location.href = href;
                    }, 220);
                });
            });
        });
    </script>
</body>
</html>
