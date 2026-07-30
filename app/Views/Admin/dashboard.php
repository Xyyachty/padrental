<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Vista Living</title>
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
        /* Page transition is handled on the content container in JS. */
        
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
        /* ── Main content ── */
        .main-bg {
            background: #f0f4f8;
        }
        /* Top header */
        .top-header {
            background: white;
            border-bottom: 1px solid #e8edf2;
            padding: 14px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 40;
            box-shadow: 0 1px 8px rgba(0,0,0,0.05);
        }
        .header-greeting { font-size: 1rem; font-weight: 500; color: #64748b; }
        .header-title { font-size: 1.45rem; font-weight: 700; color: #003A6B; line-height: 1.2; }
        .header-actions { display: flex; align-items: center; gap: 12px; }
        .time-chip {
            background: #eaf4fb;
            border: 1px solid rgba(82, 147, 187, 0.18);
            border-radius: 12px;
            padding: 10px 16px;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 4px 14px rgba(82, 147, 187, 0.10);
        }
        .time-chip-icon {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: #d6eaf7;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #1B5886;
            flex-shrink: 0;
        }
        .time-chip-inline {
            display: flex;
            align-items: center;
            gap: 10px;
            white-space: nowrap;
        }
        .time-chip .time-val {
            font-size: 1.05rem;
            font-weight: 800;
            color: #003A6B;
            line-height: 1;
        }
        .time-chip-separator {
            color: #7aa6c4;
            font-weight: 700;
            font-size: 0.95rem;
        }
        .time-chip .time-date {
            font-size: 0.88rem;
            color: #3776A1;
            font-weight: 500;
            line-height: 1;
        }
        .notif-btn {
            width: 38px; height: 38px;
            border-radius: 10px;
            background: #EBF4FB;
            border: none;
            cursor: pointer;
            position: relative;
            display: flex; align-items: center; justify-content: center;
            color: #1B5886;
            transition: background 0.2s;
        }
        .notif-btn:hover { background: #d4eaf7; }
        .notif-badge {
            position: absolute; top: 5px; right: 5px;
            width: 8px; height: 8px;
            background: #ef4444; border-radius: 50%;
            border: 2px solid white;
        }
        /* Stat cards */
        .stat-grid { display: grid; grid-template-columns: repeat(4,1fr); gap: 18px; margin-bottom: 24px; }
        .stat-card-v2 {
            background: white;
            border-radius: 16px;
            padding: 22px 22px 18px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            border: 1px solid rgba(0,58,107,0.06);
            display: flex;
            flex-direction: column;
            gap: 14px;
            transition: transform 0.25s, box-shadow 0.25s;
        }
        .stat-card-v2:hover { transform: translateY(-3px); box-shadow: 0 8px 24px rgba(0,58,107,0.10); }
        .stat-top { display: flex; align-items: flex-start; justify-content: space-between; }
        .stat-icon-wrap {
            width: 46px; height: 46px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem;
        }
        .stat-badge {
            font-size: 0.72rem; font-weight: 700;
            padding: 3px 8px; border-radius: 20px;
        }
        .badge-green { background: #dcfce7; color: #16a34a; }
        .badge-red   { background: #fee2e2; color: #dc2626; }
        .badge-amber { background: #fef9c3; color: #b45309; }
        .stat-value { font-size: 1.85rem; font-weight: 800; color: #003A6B; line-height: 1; }
        .stat-label { font-size: 0.8rem; color: #94a3b8; font-weight: 500; margin-top: 3px; }
        .stat-footer {
            font-size: 0.75rem; color: #94a3b8;
            padding-top: 10px;
            border-top: 1px solid #f1f5f9;
        }
        /* Quick Action cards */
        .qa-grid { display: grid; grid-template-columns: repeat(5,1fr); gap: 14px; }
        .qa-card {
            border-radius: 16px;
            padding: 22px 16px;
            text-decoration: none;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 12px;
            text-align: center;
            transition: transform 0.25s, box-shadow 0.25s;
            position: relative;
            overflow: hidden;
        }
        .qa-card::after {
            content: '';
            position: absolute;
            inset: 0;
            background: rgba(255,255,255,0);
            transition: background 0.25s;
        }
        .qa-card:hover { transform: translateY(-4px); box-shadow: 0 12px 28px rgba(0,0,0,0.18); }
        .qa-card:hover::after { background: rgba(255,255,255,0.06); }
        .qa-icon {
            width: 52px; height: 52px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.3rem; color: white;
        }
        .qa-label { font-size: 0.95rem; font-weight: 700; color: white; }
        .qa-sub { font-size: 0.72rem; color: rgba(255,255,255,0.75); }
        /* Activity list */
        .activity-card {
            background: white;
            border-radius: 16px;
            padding: 22px 24px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            border: 1px solid rgba(0,58,107,0.06);
        }
        .activity-row {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 12px 0;
            border-bottom: 1px solid #f1f5f9;
        }
        .activity-row:last-child { border-bottom: none; }
        .act-icon {
            width: 38px; height: 38px; border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 0.9rem; flex-shrink: 0;
        }
        .act-info { flex: 1; }
        .act-title { font-size: 0.9rem; font-weight: 600; color: #1e293b; }
        .act-sub { font-size: 0.75rem; color: #94a3b8; }
        .act-time { font-size: 0.72rem; color: #b0bec5; white-space: nowrap; }
        /* Section header */
        .section-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px; }
        .section-title { font-size: 1.05rem; font-weight: 700; color: #003A6B; }
        .section-link { font-size: 0.8rem; color: #5293BB; text-decoration: none; font-weight: 500; }
        .section-link:hover { color: #003A6B; }
        /* Dropdown */
        .dropdown-menu {
            display: none; position: absolute; right: 0; top: 100%;
            margin-top: 0.5rem; min-width: 200px; z-index: 50;
        }
        .dropdown-menu.show { display: block; animation: slideDown 0.2s ease; }
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-8px); }
            to   { opacity: 1; transform: translateY(0); }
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
                <a href="<?= base_url('admin/dashboard') ?>" class="sidebar-item active">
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
                    <?php if (!empty($pendingBookings)): ?>
                        <span style="margin-left:auto;background:#ef4444;color:white;font-size:0.7rem;border-radius:9999px;padding:2px 7px;font-weight:700;"><?= (int)$pendingBookings ?></span>
                    <?php endif; ?>
                </a>
                <a href="<?= base_url('admin/rentals') ?>" class="sidebar-item">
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
        <main class="flex-1 overflow-y-auto main-bg">
            <!-- Top Header -->
            <div class="top-header">
                <div>
                    <div class="header-greeting header-greeting-temp">Welcome back,</div>
                    <div class="header-title">Admin Dashboard</div>
                </div>
                <div class="header-actions">
                    <div class="time-chip">
                        <div class="time-chip-icon">
                            <i class="fas fa-clock" style="font-size:0.88rem;"></i>
                        </div>
                        <div class="time-chip-inline">
                            <div class="time-val" id="ph-time">00:00:00</div>
                            <span class="time-chip-separator">|</span>
                            <div class="time-date" id="ph-date">Loading...</div>
                        </div>
                    </div>
                    <?= view('Admin/partials/notification_bell') ?>
                    <div class="relative">
                        <button id="profileBtn" style="display:flex;align-items:center;gap:8px;background:#EBF4FB;border:none;border-radius:10px;padding:7px 14px 7px 8px;cursor:pointer;transition:background 0.2s;" onmouseover="this.style.background='#d4eaf7'" onmouseout="this.style.background='#EBF4FB'">
                            <div style="width:30px;height:30px;border-radius:8px;background:linear-gradient(135deg,#003A6B,#3776A1);display:flex;align-items:center;justify-content:center;">
                                <i class="fas fa-user" style="color:white;font-size:0.8rem;"></i>
                            </div>
                            <span style="font-size:0.85rem;font-weight:600;color:#003A6B;">Admin</span>
                            <i class="fas fa-chevron-down" style="font-size:0.65rem;color:#5293BB;"></i>
                        </button>
                        <div id="profileDropdown" class="dropdown-menu bg-white rounded-lg shadow-xl border border-gray-100">
                            <div class="p-3 border-b border-gray-100">
                                <p class="font-semibold text-ateneo-blue text-sm">Admin User</p>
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
            </div>

            <!-- Dashboard Content -->
            <div style="padding:24px 28px;">

                <!-- Stat Cards -->
                <div class="stat-grid">
                    <!-- Available Rooms -->
                    <div class="stat-card-v2">
                        <div class="stat-top">
                            <div class="stat-icon-wrap" style="background:#EBF4FB;">
                                <i class="fas fa-door-open" style="color:#1B5886;"></i>
                            </div>
                            <span class="stat-badge badge-green">Live</span>
                        </div>
                        <div>
                            <div id="admin-vacant-pads" class="stat-value"><?= (int)($dashboard['vacantPads'] ?? 0) ?></div>
                            <div class="stat-label">Available Rooms</div>
                        </div>
                        <div class="stat-footer"><i class="fas fa-circle-info mr-1"></i> <span id="admin-total-pads"><?= (int)($dashboard['totalPads'] ?? 0) ?></span> total &bull; <span id="admin-occupied-pads"><?= (int)($dashboard['occupiedPads'] ?? 0) ?></span> occupied</div>
                    </div>
                    <!-- Active Tenants -->
                    <div class="stat-card-v2">
                        <div class="stat-top">
                            <div class="stat-icon-wrap" style="background:#e0f2fe;">
                                <i class="fas fa-users" style="color:#0369a1;"></i>
                            </div>
                            <span class="stat-badge badge-green">Live</span>
                        </div>
                        <div>
                            <div id="admin-active-tenants" class="stat-value"><?= (int)($dashboard['activeTenants'] ?? 0) ?></div>
                            <div class="stat-label">Active Tenants</div>
                        </div>
                        <div class="stat-footer"><i class="fas fa-circle-info mr-1"></i> <span id="admin-paid-this-month"><?= (int)($dashboard['paidThisMonth'] ?? 0) ?></span> verified payments this month</div>
                    </div>
                    <!-- Monthly Revenue -->
                    <div class="stat-card-v2">
                        <div class="stat-top">
                            <div class="stat-icon-wrap" style="background:#f0fdf4;">
                                <i class="fas fa-peso-sign" style="color:#15803d;"></i>
                            </div>
                            <span class="stat-badge badge-green">Current</span>
                        </div>
                        <div>
                            <div id="admin-monthly-revenue" class="stat-value">₱<?= number_format((float)($dashboard['monthlyRevenue'] ?? 0), 2) ?></div>
                            <div class="stat-label">Monthly Revenue</div>
                        </div>
                        <div class="stat-footer"><i class="fas fa-circle-info mr-1"></i> Based on paid schedules this month</div>
                    </div>
                    <!-- Pending Dues -->
                    <div class="stat-card-v2">
                        <div class="stat-top">
                            <div class="stat-icon-wrap" style="background:#fef9c3;">
                                <i class="fas fa-exclamation-triangle" style="color:#b45309;"></i>
                            </div>
                            <span class="stat-badge badge-amber">Action</span>
                        </div>
                        <div>
                            <div id="admin-pending-dues" class="stat-value"><?= (int)($dashboard['pendingDues'] ?? 0) ?></div>
                            <div class="stat-label">Pending Dues</div>
                        </div>
                        <div class="stat-footer"><i class="fas fa-circle-info mr-1"></i> <span id="admin-pending-verification-footer"><?= (int)($dashboard['pendingVerification'] ?? 0) ?></span> payment submissions awaiting review</div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div style="margin-bottom:24px;">
                    <div class="section-header">
                        <div class="section-title"><i class="fas fa-bolt mr-2" style="color:#5293BB;"></i>Quick Actions</div>
                    </div>
                    <div class="qa-grid">
                        <a href="<?= base_url('admin/apartmentmanagement') ?>" class="qa-card" style="background:linear-gradient(135deg,#002b50,#003A6B);">
                            <div class="qa-icon"><i class="fas fa-th-large"></i></div>
                            <div><div class="qa-label">Pads</div><div class="qa-sub">Manage properties</div></div>
                        </a>
                        <a href="<?= base_url('admin/active') ?>" class="qa-card" style="background:linear-gradient(135deg,#003A6B,#1B5886);">
                            <div class="qa-icon"><i class="fas fa-users"></i></div>
                            <div><div class="qa-label">Tenants</div><div class="qa-sub">View all tenants</div></div>
                        </a>
                        <a href="<?= base_url('admin/bookings') ?>" class="qa-card" style="background:linear-gradient(135deg,#1B5886,#3776A1);">
                            <div class="qa-icon"><i class="fas fa-calendar-check"></i></div>
                            <div><div class="qa-label">Bookings</div><div class="qa-sub">Manage requests</div></div>
                        </a>
                        <a href="<?= base_url('admin/duedate') ?>" class="qa-card" style="background:linear-gradient(135deg,#3776A1,#5293BB);">
                            <div class="qa-icon"><i class="fas fa-exclamation-circle"></i></div>
                            <div><div class="qa-label">Concerns</div><div class="qa-sub">Tenant issues</div></div>
                        </a>
                        <a href="<?= base_url('admin/reports') ?>" class="qa-card" style="background:linear-gradient(135deg,#5293BB,#6EB1D6);">
                            <div class="qa-icon"><i class="fas fa-chart-bar"></i></div>
                            <div><div class="qa-label">Reports</div><div class="qa-sub">Analytics & insights</div></div>
                        </a>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="activity-card">
                    <div class="section-header">
                        <div class="section-title"><i class="fas fa-clock-rotate-left mr-2" style="color:#5293BB;"></i>Live Summary</div>
                    </div>
                    <div class="activity-row">
                        <div class="act-icon" style="background:#dbeafe;">
                            <i class="fas fa-calendar-check" style="color:#1d4ed8;"></i>
                        </div>
                        <div class="act-info">
                            <div class="act-title">Pending Booking Requests</div>
                            <div class="act-sub">Awaiting approval from admin queue</div>
                        </div>
                        <div id="admin-pending-bookings" class="act-time"><?= (int)($dashboard['pendingBookings'] ?? 0) ?></div>
                    </div>
                    <div class="activity-row">
                        <div class="act-icon" style="background:#dcfce7;">
                            <i class="fas fa-peso-sign" style="color:#15803d;"></i>
                        </div>
                        <div class="act-info">
                            <div class="act-title">Paid Schedules This Month</div>
                            <div class="act-sub">Verified collections for current month</div>
                        </div>
                        <div id="admin-summary-paid" class="act-time"><?= (int)($dashboard['paidThisMonth'] ?? 0) ?></div>
                    </div>
                    <div class="activity-row">
                        <div class="act-icon" style="background:#fef9c3;">
                            <i class="fas fa-receipt" style="color:#b45309;"></i>
                        </div>
                        <div class="act-info">
                            <div class="act-title">Payment Submissions for Review</div>
                            <div class="act-sub">Pending verification before posting as paid</div>
                        </div>
                        <div id="admin-summary-pending-verification" class="act-time"><?= (int)($dashboard['pendingVerification'] ?? 0) ?></div>
                    </div>
                </div>

            </div>
        </main>
    </div>

    <script>
        // Philippine Time Display
        function updatePhilippineTime() {
            const now = new Date();
            const timeString = now.toLocaleTimeString('en-US', {
                timeZone: 'Asia/Manila',
                hour: 'numeric',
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
        updatePhilippineTime();
        setInterval(updatePhilippineTime, 1000);

        setTimeout(() => {
            const greeting = document.querySelector('.header-greeting-temp');
            if (!greeting) return;
            greeting.style.transition = 'opacity 0.3s ease';
            greeting.style.opacity = '0';
            setTimeout(() => {
                greeting.style.display = 'none';
            }, 300);
        }, 10000);

        // Profile Dropdown Toggle
        const profileBtn = document.getElementById('profileBtn');
        const profileDropdown = document.getElementById('profileDropdown');
        profileBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            profileDropdown.classList.toggle('show');
        });
        document.addEventListener('click', () => profileDropdown.classList.remove('show'));
        profileDropdown.addEventListener('click', (e) => e.stopPropagation());

        const adminSnapshotUrl = '<?= base_url('admin/dashboard-snapshot') ?>';
        let adminLastPendingVerification = <?= (int)($dashboard['pendingVerification'] ?? 0) ?>;

        function formatAdminCurrency(value) {
            return '₱' + Number(value || 0).toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        }

        function updateAdminDashboardFromSnapshot(payload) {
            if (!payload || !payload.dashboard) {
                return;
            }

            const dashboard = payload.dashboard;

            const mapText = [
                ['admin-vacant-pads', dashboard.vacantPads],
                ['admin-total-pads', dashboard.totalPads],
                ['admin-occupied-pads', dashboard.occupiedPads],
                ['admin-active-tenants', dashboard.activeTenants],
                ['admin-paid-this-month', dashboard.paidThisMonth],
                ['admin-pending-dues', dashboard.pendingDues],
                ['admin-pending-verification-footer', dashboard.pendingVerification],
                ['admin-pending-bookings', dashboard.pendingBookings],
                ['admin-summary-paid', dashboard.paidThisMonth],
                ['admin-summary-pending-verification', dashboard.pendingVerification],
            ];

            mapText.forEach(function(pair) {
                const target = document.getElementById(pair[0]);
                if (target) {
                    target.textContent = String(pair[1] ?? 0);
                }
            });

            const monthlyRevenueTarget = document.getElementById('admin-monthly-revenue');
            if (monthlyRevenueTarget) {
                monthlyRevenueTarget.textContent = formatAdminCurrency(dashboard.monthlyRevenue);
            }

            const badge = document.getElementById('admin-notif-badge');
            const unreadCount = Number(payload.notificationCount || 0);
            const shouldShowBadge = unreadCount > 0;
            if (badge) {
                badge.style.display = shouldShowBadge ? 'inline-flex' : 'none';
                badge.textContent = unreadCount > 99 ? '99+' : String(unreadCount);
            }

            const currentPendingVerification = Number(dashboard.pendingVerification || 0);
            if (currentPendingVerification > adminLastPendingVerification) {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'info',
                    title: 'New payment request submitted',
                    showConfirmButton: false,
                    timer: 3500,
                    timerProgressBar: true
                });
            }

            adminLastPendingVerification = currentPendingVerification;
        }

        async function pollAdminDashboardSnapshot() {
            try {
                const response = await fetch(adminSnapshotUrl, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                if (!response.ok) {
                    return;
                }

                const payload = await response.json();
                updateAdminDashboardFromSnapshot(payload);
            } catch (error) {
                // Silent fail to avoid interrupting admin workflow.
            }
        }

        setInterval(pollAdminDashboardSnapshot, 10000);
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

    <script>
        // Show welcome message after login
        <?php if(session()->getFlashdata('show_welcome')): ?>
            Swal.fire({
                title: 'Welcome, <?= esc(session()->get('user_first_name') ?? 'Admin') ?>!',
                text: 'Welcome back to Vista Living Admin Dashboard',
                icon: 'success',
                confirmButtonText: 'Continue',
                confirmButtonColor: '#003A6B',
                allowOutsideClick: false,
                backdrop: true
            });
        <?php endif; ?>
    </script>
</body>
</html>