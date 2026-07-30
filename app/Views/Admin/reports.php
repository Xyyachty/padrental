<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - Vista Living</title>
    <script src="https://cdn.tailwindcss.com"></script>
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
        .report-card {
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        .report-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s;
        }
        .report-card:hover::before {
            left: 100%;
        }
        .report-card:hover {
            transform: translateY(-5px) scale(1.02);
            box-shadow: 0 15px 30px rgba(55,118,161,0.2);
        }
        .gradient-bg {
            background: linear-gradient(160deg, #002b50 0%, #003A6B 50%, #1B5886 100%);
        }
        .welcome-text {
            background: linear-gradient(90deg, #003A6B, #3776A1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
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
        .profile-btn {
            transition: all 0.3s ease;
        }
        .profile-btn:hover {
            transform: scale(1.05);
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
                <a href="<?= base_url('admin/rentals') ?>" class="sidebar-item">
                    <i class="fas fa-file-contract"></i><span>Rentals</span>
                </a>
                <a href="<?= base_url('admin/reports') ?>" class="sidebar-item active">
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
                    <div style="font-size:1.45rem;font-weight:700;color:#003A6B;line-height:1.2;">Reports</div>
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

            <!-- Reports Section -->
            <section class="p-6 space-y-6">
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                    <h3 class="text-xl font-bold text-ateneo-blue mb-1">Reports At A Glance</h3>
                    <p class="text-sm text-gray-500">Quick summary first, then open a detailed report table below.</p>

                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4 mt-5">
                        <div class="rounded-lg border border-blue-100 bg-blue-50 p-4">
                            <p class="text-xs uppercase tracking-wider text-blue-600 font-semibold">Active Occupancy</p>
                            <p id="kpi-occupied" class="text-2xl font-bold text-ateneo-blue mt-1">--</p>
                            <p class="text-xs text-gray-500 mt-1">Currently approved rentals</p>
                        </div>
                        <div class="rounded-lg border border-green-100 bg-green-50 p-4">
                            <p class="text-xs uppercase tracking-wider text-green-700 font-semibold">Total Revenue</p>
                            <p id="kpi-revenue" class="text-2xl font-bold text-green-700 mt-1">--</p>
                            <p class="text-xs text-gray-500 mt-1">Sum of recorded amount paid</p>
                        </div>
                        <div class="rounded-lg border border-indigo-100 bg-indigo-50 p-4">
                            <p class="text-xs uppercase tracking-wider text-indigo-700 font-semibold">Payment Compliance</p>
                            <p id="kpi-compliance" class="text-2xl font-bold text-indigo-700 mt-1">--</p>
                            <p class="text-xs text-gray-500 mt-1">Paid tenants versus total</p>
                        </div>
                        <div class="rounded-lg border border-amber-100 bg-amber-50 p-4">
                            <p class="text-xs uppercase tracking-wider text-amber-700 font-semibold">Pending Payments</p>
                            <p id="kpi-pending" class="text-2xl font-bold text-amber-700 mt-1">--</p>
                            <p class="text-xs text-gray-500 mt-1">Need follow-up this cycle</p>
                        </div>
                    </div>

                    <div class="mt-4 rounded-lg border border-gray-200 bg-gray-50 p-4">
                        <p class="text-sm font-semibold text-gray-700 mb-1"><i class="fas fa-lightbulb text-yellow-500 mr-2"></i>Insight</p>
                        <p id="reportInsight" class="text-sm text-gray-600">Loading report insight...</p>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                    <div class="flex flex-wrap items-center gap-3">
                        <button onclick="generateReport('occupancy')" class="px-4 py-2 rounded-lg bg-blue-sapphire text-white hover:bg-ateneo-blue transition text-sm font-semibold">
                            <i class="fas fa-home mr-1"></i> Occupancy Details
                        </button>
                        <button onclick="generateReport('paid-by-period')" class="px-4 py-2 rounded-lg bg-teal-600 text-white hover:bg-teal-700 transition text-sm font-semibold">
                            <i class="fas fa-calendar-check mr-1"></i> Paid By Period
                        </button>
                        <button onclick="generateReport('revenue')" class="px-4 py-2 rounded-lg bg-emerald-600 text-white hover:bg-emerald-700 transition text-sm font-semibold">
                            <i class="fas fa-chart-line mr-1"></i> Revenue Summary
                        </button>
                        <button onclick="generateReport('rejected-bookings')" class="px-4 py-2 rounded-lg bg-red-600 text-white hover:bg-red-700 transition text-sm font-semibold">
                            <i class="fas fa-ban mr-1"></i> Rejected Bookings
                        </button>
                        <button onclick="generateReport('early-end-contract')" class="px-4 py-2 rounded-lg bg-orange-600 text-white hover:bg-orange-700 transition text-sm font-semibold">
                            <i class="fas fa-user-slash mr-1"></i> Early End Contract
                        </button>
                        <button onclick="generateReport('completed-rent')" class="px-4 py-2 rounded-lg bg-cyan-600 text-white hover:bg-cyan-700 transition text-sm font-semibold">
                            <i class="fas fa-flag-checkered mr-1"></i> Completed Rent
                        </button>
                        <button onclick="generateReport('completed-visit')" class="px-4 py-2 rounded-lg bg-sky-600 text-white hover:bg-sky-700 transition text-sm font-semibold">
                            <i class="fas fa-clipboard-check mr-1"></i> Completed Visit
                        </button>
                    </div>

                    <div class="mt-4 grid grid-cols-1 md:grid-cols-4 gap-3 items-end">
                        <div>
                            <label for="paid-period-filter" class="block text-xs font-semibold text-gray-600 uppercase tracking-wide mb-1">Paid Filter</label>
                            <select id="paid-period-filter" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-sapphire">
                                <option value="all_time" selected>All Time</option>
                                <option value="this_month">This Month</option>
                                <option value="last_month">Last Month</option>
                                <option value="this_year">This Year</option>
                                <option value="month_1">January</option>
                                <option value="month_2">February</option>
                                <option value="month_3">March</option>
                                <option value="month_4">April</option>
                                <option value="month_5">May</option>
                                <option value="month_6">June</option>
                                <option value="month_7">July</option>
                                <option value="month_8">August</option>
                                <option value="month_9">September</option>
                                <option value="month_10">October</option>
                                <option value="month_11">November</option>
                                <option value="month_12">December</option>
                                <option value="custom_year">Custom Year</option>
                            </select>
                        </div>
                        <div id="paid-year-wrap" class="hidden">
                            <label for="paid-year-filter" class="block text-xs font-semibold text-gray-600 uppercase tracking-wide mb-1">Year</label>
                            <select id="paid-year-filter" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-sapphire"></select>
                        </div>
                        <div>
                            <button id="apply-paid-filter" type="button" class="w-full rounded-lg bg-slate-700 text-white px-4 py-2 text-sm font-semibold hover:bg-slate-800 transition">
                                <i class="fas fa-filter mr-1"></i> Apply Filter
                            </button>
                        </div>
                    </div>

                    <div id="reportContainer" class="mt-5 rounded-lg border border-gray-200 overflow-hidden hidden">
                        <div class="flex justify-between items-center bg-gray-50 px-4 py-3 border-b border-gray-200">
                            <h4 id="reportTitle" class="text-lg font-bold text-ateneo-blue">Report</h4>
                            <button onclick="closeReport()" class="text-gray-500 hover:text-red-500">
                                <i class="fas fa-times text-xl"></i>
                            </button>
                        </div>
                        <div id="reportContent" class="overflow-x-auto p-4"></div>
                    </div>

                    <div id="payment-info-modal" class="fixed inset-0 bg-black/40 z-[90] hidden items-center justify-center p-4 overflow-y-auto">
                        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-3xl max-h-[92vh] my-6 overflow-hidden border border-gray-200 flex flex-col">
                            <div class="px-5 py-4 border-b border-gray-200 flex items-center justify-between bg-slate-50">
                                <h5 class="text-lg font-bold text-ateneo-blue"><i class="fas fa-receipt mr-2"></i>Payment Information</h5>
                                <button id="payment-info-close" type="button" class="text-gray-500 hover:text-red-500 text-xl leading-none">&times;</button>
                            </div>
                            <div id="payment-info-content" class="p-5 space-y-4 overflow-y-auto"></div>
                            <div class="px-5 py-4 border-t border-gray-200 bg-gray-50 flex justify-end">
                                <button id="payment-info-close-footer" type="button" class="px-4 py-2 rounded-lg bg-gray-200 hover:bg-gray-300 text-sm font-semibold text-gray-700">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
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
        
        // Initial update
        updatePhilippineTime();
        
        // Update every second
        setInterval(updatePhilippineTime, 1000);

        // Profile Dropdown Toggle
        const profileBtn = document.getElementById('profileBtn');
        const profileDropdown = document.getElementById('profileDropdown');
        
        profileBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            profileDropdown.classList.toggle('show');
        });
        
        // Close dropdown when clicking outside
        document.addEventListener('click', () => {
            profileDropdown.classList.remove('show');
        });
        
        // Prevent dropdown from closing when clicking inside
        profileDropdown.addEventListener('click', (e) => {
            e.stopPropagation();
        });

        let adminReportCache = {
            occupancy: [],
            completedRents: [],
            completedVisits: [],
            payments: [],
            revenue: null,
            rejectedBookings: [],
            earlyEndedContracts: [],
        };
        const ADMIN_REPORT_ITEMS_PER_PAGE = 10;
        let adminReportPageState = {};
        let adminReportTableState = {};

        function currency(value) {
            return '₱' + Number(value || 0).toLocaleString();
        }

        function escapeHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        function formatPaymentMethod(value) {
            const raw = String(value || '').trim();
            if (!raw) return '—';

            const key = raw.toLowerCase();
            const labels = {
                cash: 'Cash',
                'pay-arrival': 'Cash',
                gcash: 'GCash',
                paymaya: 'PayMaya',
                renewal: 'Contract Renewal',
            };

            if (labels[key]) return labels[key];
            return raw.charAt(0).toUpperCase() + raw.slice(1);
        }

        function getPaidCoverageLabel(item) {
            const monthNumber = Number(item.paid_month_number || 0);
            const dueDate = item.paid_due_date || null;

            if (monthNumber > 0) {
                if (dueDate) {
                    const parsedDue = parsePaymentDate(dueDate);
                    if (parsedDue) {
                        const monthYear = parsedDue.toLocaleDateString('en-US', {
                            month: 'long',
                            year: 'numeric',
                        });
                        return monthYear + ' (Month ' + monthNumber + ')';
                    }
                }
                return 'Month ' + monthNumber;
            }

            if (dueDate) {
                return safeDate(dueDate);
            }

            return '—';
        }

        function openPaymentInfoModalFromEncoded(encodedPayload) {
            try {
                const item = JSON.parse(decodeURIComponent(String(encodedPayload || '')));
                openPaymentInfoModal(item);
            } catch (error) {
                openPaymentInfoModal(null);
            }
        }

        function mountPaymentInfoModalToBody() {
            const modal = document.getElementById('payment-info-modal');
            if (!modal) return null;

            if (modal.parentElement !== document.body) {
                document.body.appendChild(modal);
            }

            return modal;
        }

        function openPaymentInfoModal(item) {
            const modal = mountPaymentInfoModalToBody() || document.getElementById('payment-info-modal');
            const content = document.getElementById('payment-info-content');
            if (!modal || !content) return;

            modal.style.alignItems = 'center';
            modal.style.justifyContent = 'center';
            content.scrollTop = 0;
            modal.scrollTop = 0;
            document.body.style.overflow = 'hidden';

            if (!item || typeof item !== 'object') {
                content.innerHTML = '<p class="text-sm text-gray-500">Payment details are unavailable for this record.</p>';
            } else {
                const tenantName = escapeHtml(item.tenant_name || 'N/A');
                const padId = escapeHtml(item.pad_id || 'N/A');
                const monthlyRent = currency(item.monthly_rent || 0);
                const amountPaid = currency(item.amount_paid || 0);
                const paymentDate = safeDate(item.last_payment_date || null);
                const paymentMethod = escapeHtml(formatPaymentMethod(item.payment_method || ''));
                const paymentReference = escapeHtml(item.payment_reference || '—');
                const paymentCoverage = escapeHtml(getPaidCoverageLabel(item));
                const paymentStatus = escapeHtml(item.status || 'N/A');
                const paymentNotes = escapeHtml(item.payment_notes || 'No additional notes');
                const receiptUrl = String(item.payment_receipt_url || '').trim();

                const receiptHtml = receiptUrl !== ''
                    ? '<a href="' + escapeHtml(receiptUrl) + '" target="_blank" class="inline-flex items-center px-3 py-2 rounded-lg border border-indigo-200 bg-indigo-50 text-indigo-700 text-xs font-semibold hover:bg-indigo-100"><i class="fas fa-image mr-2"></i>View Uploaded Receipt</a>'
                    : '<span class="text-xs text-gray-500">No receipt uploaded</span>';

                content.innerHTML =
                    '<div class="grid grid-cols-1 md:grid-cols-2 gap-4">' +
                        '<div class="rounded-lg border border-gray-200 bg-gray-50 p-3"><p class="text-xs uppercase text-gray-500 font-semibold">Tenant</p><p class="text-sm font-semibold text-gray-800 mt-1">' + tenantName + '</p></div>' +
                        '<div class="rounded-lg border border-gray-200 bg-gray-50 p-3"><p class="text-xs uppercase text-gray-500 font-semibold">Pad</p><p class="text-sm font-semibold text-gray-800 mt-1">' + padId + '</p></div>' +
                        '<div class="rounded-lg border border-gray-200 bg-gray-50 p-3"><p class="text-xs uppercase text-gray-500 font-semibold">Monthly Rent</p><p class="text-sm font-semibold text-gray-800 mt-1">' + monthlyRent + '</p></div>' +
                        '<div class="rounded-lg border border-gray-200 bg-gray-50 p-3"><p class="text-xs uppercase text-gray-500 font-semibold">Amount Paid</p><p class="text-sm font-semibold text-gray-800 mt-1">' + amountPaid + '</p></div>' +
                        '<div class="rounded-lg border border-gray-200 bg-gray-50 p-3"><p class="text-xs uppercase text-gray-500 font-semibold">Payment Date</p><p class="text-sm font-semibold text-gray-800 mt-1">' + escapeHtml(paymentDate) + '</p></div>' +
                        '<div class="rounded-lg border border-gray-200 bg-gray-50 p-3"><p class="text-xs uppercase text-gray-500 font-semibold">Payment Method</p><p class="text-sm font-semibold text-gray-800 mt-1">' + paymentMethod + '</p></div>' +
                        '<div class="rounded-lg border border-gray-200 bg-gray-50 p-3"><p class="text-xs uppercase text-gray-500 font-semibold">Reference No.</p><p class="text-sm font-semibold text-gray-800 mt-1 break-all">' + paymentReference + '</p></div>' +
                        '<div class="rounded-lg border border-gray-200 bg-gray-50 p-3"><p class="text-xs uppercase text-gray-500 font-semibold">Coverage</p><p class="text-sm font-semibold text-gray-800 mt-1">' + paymentCoverage + '</p></div>' +
                    '</div>' +
                    '<div class="rounded-lg border border-gray-200 bg-white p-3">' +
                        '<p class="text-xs uppercase text-gray-500 font-semibold">Status</p>' +
                        '<p class="text-sm font-semibold text-emerald-700 mt-1">' + paymentStatus + '</p>' +
                    '</div>' +
                    '<div class="rounded-lg border border-gray-200 bg-white p-3">' +
                        '<p class="text-xs uppercase text-gray-500 font-semibold">Notes</p>' +
                        '<p class="text-sm text-gray-700 mt-1">' + paymentNotes + '</p>' +
                    '</div>' +
                    '<div class="rounded-lg border border-gray-200 bg-white p-3">' +
                        '<p class="text-xs uppercase text-gray-500 font-semibold mb-2">Receipt</p>' +
                        receiptHtml +
                    '</div>';
            }

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closePaymentInfoModal() {
            const modal = document.getElementById('payment-info-modal');
            if (!modal) return;
            modal.classList.remove('flex');
            modal.classList.add('hidden');
            document.body.style.overflow = '';
        }

        function safeDate(value) {
            if (!value || value === 'No payment yet') return '—';

            const raw = String(value).trim();

            // Handle date-only values (YYYY-MM-DD) without timezone shifting.
            const dateOnlyMatch = raw.match(/^(\d{4})-(\d{2})-(\d{2})$/);
            if (dateOnlyMatch) {
                const year = Number(dateOnlyMatch[1]);
                const month = Number(dateOnlyMatch[2]);
                const day = Number(dateOnlyMatch[3]);
                const dateObj = new Date(year, month - 1, day);
                if (!Number.isNaN(dateObj.getTime())) {
                    return dateObj.toLocaleDateString('en-US', {
                        month: 'long',
                        day: 'numeric',
                        year: 'numeric',
                    });
                }
            }

            // Handle datetime values like YYYY-MM-DD HH:mm:ss.
            const normalized = raw.includes(' ') ? raw.replace(' ', 'T') : raw;
            const parsed = new Date(normalized);
            if (!Number.isNaN(parsed.getTime())) {
                return parsed.toLocaleDateString('en-US', {
                    month: 'long',
                    day: 'numeric',
                    year: 'numeric',
                });
            }

            return raw;
        }

        function isPaidThisMonth(lastPaymentDate) {
            if (!lastPaymentDate || lastPaymentDate === 'No payment yet') return false;
            const now = new Date();
            const currentYm = now.getFullYear() + '-' + String(now.getMonth() + 1).padStart(2, '0');
            return String(lastPaymentDate).startsWith(currentYm);
        }

        function parsePaymentDate(value) {
            if (!value || value === 'No payment yet') return null;
            const parsed = new Date(value);
            return Number.isNaN(parsed.getTime()) ? null : parsed;
        }

        function togglePaidFilterFields() {
            const periodSelect = document.getElementById('paid-period-filter');
            const yearWrap = document.getElementById('paid-year-wrap');
            if (!periodSelect || !yearWrap) return;

            const period = periodSelect.value;
            const isNamedMonth = period.indexOf('month_') === 0;
            const needsYear = isNamedMonth || period === 'custom_year';

            yearWrap.classList.toggle('hidden', !needsYear);
        }

        function populatePaidYearFilterOptions() {
            const yearSelect = document.getElementById('paid-year-filter');
            if (!yearSelect) return;

            const years = new Set();
            const currentYear = new Date().getFullYear();
            years.add(currentYear);
            years.add(currentYear - 1);

            adminReportCache.payments.forEach((item) => {
                const date = parsePaymentDate(item.last_payment_date);
                if (date) years.add(date.getFullYear());
            });

            const sortedYears = Array.from(years).sort((a, b) => b - a);
            yearSelect.innerHTML = sortedYears
                .map((year) => '<option value="' + year + '">' + year + '</option>')
                .join('');
            yearSelect.value = String(currentYear);
        }

        function getPaidFilterLabel(period, month, year) {
            const monthNames = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
            if (period === 'all_time') return 'All Time';
            if (period === 'this_month') return 'This Month';
            if (period === 'last_month') return 'Last Month';
            if (period === 'this_year') return 'This Year';
            if (period.indexOf('month_') === 0) return (monthNames[Math.max(1, month) - 1] || 'Selected Month') + ' ' + year;
            if (period === 'custom_year') return String(year);
            return 'Selected Period';
        }

        function isPaidInSelectedPeriod(lastPaymentDate, period, month, year) {
            const date = parsePaymentDate(lastPaymentDate);
            if (!date) return false;

            if (period === 'all_time') {
                return true;
            }

            const now = new Date();
            const paidYear = date.getFullYear();
            const paidMonth = date.getMonth() + 1;

            if (period === 'this_month') {
                return paidYear === now.getFullYear() && paidMonth === (now.getMonth() + 1);
            }

            if (period === 'last_month') {
                let targetYear = now.getFullYear();
                let targetMonth = now.getMonth();
                if (targetMonth === 0) {
                    targetMonth = 12;
                    targetYear -= 1;
                }
                return paidYear === targetYear && paidMonth === targetMonth;
            }

            if (period === 'this_year') {
                return paidYear === now.getFullYear();
            }

            if (period.indexOf('month_') === 0) {
                return paidYear === Number(year) && paidMonth === Number(month);
            }

            if (period === 'custom_year') {
                return paidYear === Number(year);
            }

            return true;
        }

        function renderOverview() {
            const occupancyCount = adminReportCache.occupancy.length;
            const revenue = adminReportCache.revenue || { total_revenue: 0, total_payments: 0, average_payment: 0, active_tenants: 0 };
            const payments = adminReportCache.payments;
            const paidCount = payments.filter((p) => p.status === 'Paid').length;
            const pendingCount = Math.max(0, payments.length - paidCount);
            const compliance = payments.length > 0 ? Math.round((paidCount / payments.length) * 100) : 0;

            document.getElementById('kpi-occupied').textContent = occupancyCount.toString();
            document.getElementById('kpi-revenue').textContent = currency(revenue.total_revenue);
            document.getElementById('kpi-compliance').textContent = compliance + '%';
            document.getElementById('kpi-pending').textContent = pendingCount.toString();

            const insight = document.getElementById('reportInsight');
            if (pendingCount > 0) {
                insight.textContent = 'There are ' + pendingCount + ' tenant account(s) with pending payment status. Prioritize payment follow-up while occupancy is at ' + occupancyCount + ' active rental(s).';
            } else {
                insight.textContent = 'Great update: all active tenant accounts currently show paid status. Continue monitoring occupancy and average payment trends.';
            }
        }

        function tableShell(headers, rows) {
            if (!rows.length) {
                return '<p class="text-center py-10 text-gray-500">No records found for this report.</p>';
            }

            let html = '<table class="w-full text-sm"><thead class="bg-ateneo-blue text-white"><tr>';
            headers.forEach((h) => {
                html += '<th class="p-3 text-left font-semibold">' + h + '</th>';
            });
            html += '</tr></thead><tbody>';

            rows.forEach((row, idx) => {
                html += '<tr class="' + (idx % 2 === 0 ? 'bg-gray-50' : 'bg-white') + '">';
                row.forEach((cell) => {
                    html += '<td class="p-3 border-b border-gray-100">' + cell + '</td>';
                });
                html += '</tr>';
            });

            html += '</tbody></table>';
            return html;
        }

        function getAdminPaginationTokens(currentPage, totalPages) {
            if (totalPages <= 7) {
                return Array.from({ length: totalPages }, (_, idx) => idx + 1);
            }

            const tokens = [1];
            const start = Math.max(2, currentPage - 1);
            const end = Math.min(totalPages - 1, currentPage + 1);

            if (start > 2) {
                tokens.push('ellipsis-left');
            }

            for (let page = start; page <= end; page++) {
                tokens.push(page);
            }

            if (end < totalPages - 1) {
                tokens.push('ellipsis-right');
            }

            tokens.push(totalPages);
            return tokens;
        }

        function renderPaginatedAdminTable(contentElement, reportKey, headers, rows) {
            adminReportTableState[reportKey] = { headers, rows };

            if (!rows.length) {
                adminReportPageState[reportKey] = 1;
                contentElement.innerHTML = tableShell(headers, rows);
                return;
            }

            const totalItems = rows.length;
            const totalPages = Math.max(1, Math.ceil(totalItems / ADMIN_REPORT_ITEMS_PER_PAGE));
            const currentPage = Math.min(
                Math.max(Number(adminReportPageState[reportKey] || 1), 1),
                totalPages
            );

            adminReportPageState[reportKey] = currentPage;

            const startIndex = (currentPage - 1) * ADMIN_REPORT_ITEMS_PER_PAGE;
            const endIndex = Math.min(startIndex + ADMIN_REPORT_ITEMS_PER_PAGE, totalItems);
            const paginatedRows = rows.slice(startIndex, endIndex);
            const paginationTokens = getAdminPaginationTokens(currentPage, totalPages);

            let controls = '';

            controls += '<button type="button" class="px-3 py-1.5 rounded-md border border-gray-300 text-xs font-semibold text-gray-700 hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed" ' + (currentPage === 1 ? 'disabled' : '') + ' onclick="changeAdminReportPage(\'' + reportKey + '\',' + (currentPage - 1) + ')">Prev</button>';

            paginationTokens.forEach((token) => {
                if (typeof token !== 'number') {
                    controls += '<span class="px-2 text-gray-400 text-xs font-semibold">...</span>';
                    return;
                }

                const activeClass = token === currentPage
                    ? 'border-ateneo-blue bg-ateneo-blue text-white'
                    : 'border-gray-300 text-gray-700 hover:bg-gray-100';

                controls += '<button type="button" class="px-3 py-1.5 rounded-md border text-xs font-semibold ' + activeClass + '" onclick="changeAdminReportPage(\'' + reportKey + '\',' + token + ')">' + token + '</button>';
            });

            controls += '<button type="button" class="px-3 py-1.5 rounded-md border border-gray-300 text-xs font-semibold text-gray-700 hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed" ' + (currentPage === totalPages ? 'disabled' : '') + ' onclick="changeAdminReportPage(\'' + reportKey + '\',' + (currentPage + 1) + ')">Next</button>';

            contentElement.innerHTML =
                tableShell(headers, paginatedRows) +
                '<div class="mt-4 border-t border-gray-200 pt-3 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">' +
                    '<p class="text-xs text-gray-500">Showing ' + (startIndex + 1) + '-' + endIndex + ' of ' + totalItems + ' record(s)</p>' +
                    '<div class="flex flex-wrap items-center gap-2">' + controls + '</div>' +
                '</div>';
        }

        function changeAdminReportPage(reportKey, page) {
            const reportState = adminReportTableState[reportKey];
            const content = document.getElementById('reportContent');

            if (!reportState || !content) {
                return;
            }

            adminReportPageState[reportKey] = Math.max(1, Number(page) || 1);
            renderPaginatedAdminTable(content, reportKey, reportState.headers, reportState.rows);
        }

        async function generateReport(type) {
            const container = document.getElementById('reportContainer');
            const title = document.getElementById('reportTitle');
            const content = document.getElementById('reportContent');

            if (!container || !title || !content) return;

            container.classList.remove('hidden');

            if (type === 'occupancy') {
                title.textContent = 'Occupancy Details';
                const rows = adminReportCache.occupancy.map((item) => [
                    item.pad_id,
                    item.tenant_name,
                    currency(item.monthly_rent),
                    safeDate(item.rent_start_date),
                    safeDate(item.rent_end_date),
                    '<span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs font-semibold">Occupied</span>',
                ]);
                renderPaginatedAdminTable(content, 'occupancy', ['Pad', 'Tenant', 'Monthly Rent', 'Start Date', 'End Date', 'Status'], rows);
                return;
            }

            if (type === 'completed-rent') {
                title.textContent = 'Completed Rent Details';
                const rows = adminReportCache.completedRents.map((item) => [
                    item.pad_id || 'N/A',
                    item.tenant_name || 'N/A',
                    currency(item.monthly_rent),
                    safeDate(item.rent_start_date),
                    safeDate(item.rent_end_date),
                    escapeHtml(item.deposit_rule || 'Not Returned'),
                    currency(item.returned_deposit_amount || 0),
                    escapeHtml(item.deposit_reason || 'Deposit is still held.'),
                    '<span class="bg-cyan-100 text-cyan-700 px-2 py-1 rounded text-xs font-semibold">Completed</span>',
                ]);
                renderPaginatedAdminTable(content, 'completed-rent', ['Pad', 'Tenant', 'Monthly Rent', 'Start Date', 'End Date', 'Deposit Rule', 'Returned Deposit', 'Note Reason', 'Status'], rows);
                return;
            }

            if (type === 'completed-visit') {
                title.textContent = 'Completed Visit Details';
                const rows = adminReportCache.completedVisits.map((item) => [
                    item.pad_id || 'N/A',
                    item.tenant_name || 'N/A',
                    item.tenant_email || 'N/A',
                    item.tenant_phone || 'N/A',
                    safeDate(item.visit_date),
                    item.visit_time || 'N/A',
                    safeDate(item.completed_at),
                    '<span class="bg-sky-100 text-sky-700 px-2 py-1 rounded text-xs font-semibold">Completed</span>',
                ]);
                renderPaginatedAdminTable(content, 'completed-visit', ['Pad', 'Tenant', 'Email', 'Phone', 'Visit Date', 'Visit Time', 'Completed On', 'Status'], rows);
                return;
            }

            if (type === 'paid-this-month' || type === 'paid-by-period') {
                const periodSelect = document.getElementById('paid-period-filter');
                const yearSelect = document.getElementById('paid-year-filter');

                const selectedPeriod = periodSelect ? periodSelect.value : 'this_month';
                const selectedMonth = selectedPeriod.indexOf('month_') === 0
                    ? Number(String(selectedPeriod).split('_')[1] || 1)
                    : 1;
                const selectedYear = yearSelect ? Number(yearSelect.value || new Date().getFullYear()) : new Date().getFullYear();
                const periodLabel = getPaidFilterLabel(selectedPeriod, selectedMonth, selectedYear);

                title.textContent = 'Paid - ' + periodLabel;
                const rows = adminReportCache.payments
                    .filter((item) => item.status === 'Paid' && isPaidInSelectedPeriod(item.last_payment_date, selectedPeriod, selectedMonth, selectedYear))
                    .map((item) => {
                        const encodedItem = encodeURIComponent(JSON.stringify(item));
                        const actionButton = '<button type="button" class="inline-flex items-center px-3 py-1.5 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-semibold border border-indigo-200" onclick="openPaymentInfoModalFromEncoded(\'' + encodedItem + '\')"><i class="fas fa-eye mr-1"></i>View Details</button>';

                        return [
                            item.tenant_name,
                            item.pad_id,
                            currency(item.monthly_rent),
                            safeDate(item.last_payment_date),
                            currency(item.amount_paid),
                            '<span class="bg-emerald-100 text-emerald-700 px-2 py-1 rounded text-xs font-semibold">Paid</span>',
                            actionButton,
                        ];
                    });

                const paidReportKey = 'paid-by-period-' + selectedPeriod + '-' + selectedMonth + '-' + selectedYear;
                renderPaginatedAdminTable(content, paidReportKey, ['Tenant', 'Pad', 'Monthly Rent', 'Payment Date', 'Amount Paid', 'Status', 'Action'], rows);
                return;
            }

            if (type === 'rejected-bookings') {
                title.textContent = 'Rejected Bookings';
                const rows = adminReportCache.rejectedBookings.map((item) => [
                    '#' + String(item.booking_id || ''),
                    item.tenant_name || 'N/A',
                    item.pad_id || 'N/A',
                    escapeHtml(formatPaymentMethod(item.payment_method || '')),
                    safeDate(item.rejected_at),
                    item.reason || 'No reason provided',
                    '<span class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs font-semibold">Rejected</span>',
                ]);
                renderPaginatedAdminTable(content, 'rejected-bookings', ['Ref #', 'Tenant', 'Pad', 'Payment Method', 'Rejected At', 'Reason', 'Status'], rows);
                return;
            }

            if (type === 'early-end-contract') {
                title.textContent = 'Early Ended Contracts';
                const rows = adminReportCache.earlyEndedContracts.map((item) => [
                    '#' + String(item.booking_id || ''),
                    item.tenant_name || 'N/A',
                    item.pad_id || 'N/A',
                    safeDate(item.ended_at),
                    item.reason || 'No reason provided',
                    item.deposit_return || 'Forfeited',
                    '<span class="bg-orange-100 text-orange-700 px-2 py-1 rounded text-xs font-semibold">Early Ended</span>',
                ]);
                renderPaginatedAdminTable(content, 'early-end-contract', ['Ref #', 'Tenant', 'Pad', 'Ended At', 'Reason', 'Deposit Rule', 'Status'], rows);
                return;
            }

            title.textContent = 'Revenue Summary';
            const revenue = adminReportCache.revenue || { total_revenue: 0, total_payments: 0, average_payment: 0, active_tenants: 0 };
            content.innerHTML =
                '<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">' +
                    '<div class="rounded-lg border border-blue-100 bg-blue-50 p-4"><p class="text-xs text-gray-500">Total Revenue</p><p class="text-2xl font-bold text-ateneo-blue">' + currency(revenue.total_revenue) + '</p></div>' +
                    '<div class="rounded-lg border border-green-100 bg-green-50 p-4"><p class="text-xs text-gray-500">Total Payments</p><p class="text-2xl font-bold text-green-700">' + Number(revenue.total_payments || 0).toLocaleString() + '</p></div>' +
                    '<div class="rounded-lg border border-indigo-100 bg-indigo-50 p-4"><p class="text-xs text-gray-500">Average Payment</p><p class="text-2xl font-bold text-indigo-700">' + currency(revenue.average_payment) + '</p></div>' +
                    '<div class="rounded-lg border border-amber-100 bg-amber-50 p-4"><p class="text-xs text-gray-500">Active Tenants</p><p class="text-2xl font-bold text-amber-700">' + Number(revenue.active_tenants || 0).toLocaleString() + '</p></div>' +
                '</div>';
        }

        async function initializeReports() {
            try {
                const [occupancyRes, completedRentRes, completedVisitRes, paymentsRes, revenueRes, rejectedBookingsRes, earlyEndedContractsRes] = await Promise.all([
                    fetch('<?= base_url('admin/getOccupancyReport') ?>'),
                    fetch('<?= base_url('admin/getCompletedRentReport') ?>'),
                    fetch('<?= base_url('admin/getCompletedVisitReport') ?>'),
                    fetch('<?= base_url('admin/getPaymentStatusReport') ?>'),
                    fetch('<?= base_url('admin/getRevenueReport') ?>'),
                    fetch('<?= base_url('admin/getRejectedBookingsReport') ?>'),
                    fetch('<?= base_url('admin/getEarlyEndedContractsReport') ?>'),
                ]);

                const occupancyJson = await occupancyRes.json();
                const completedRentJson = await completedRentRes.json();
                const completedVisitJson = await completedVisitRes.json();
                const paymentsJson = await paymentsRes.json();
                const revenueJson = await revenueRes.json();
                const rejectedBookingsJson = await rejectedBookingsRes.json();
                const earlyEndedContractsJson = await earlyEndedContractsRes.json();

                adminReportCache.occupancy = occupancyJson.success ? (occupancyJson.data || []) : [];
                adminReportCache.completedRents = completedRentJson.success ? (completedRentJson.data || []) : [];
                adminReportCache.completedVisits = completedVisitJson.success ? (completedVisitJson.data || []) : [];
                adminReportCache.payments = paymentsJson.success ? (paymentsJson.data || []) : [];
                adminReportCache.revenue = revenueJson.success ? (revenueJson.data || null) : null;
                adminReportCache.rejectedBookings = rejectedBookingsJson.success ? (rejectedBookingsJson.data || []) : [];
                adminReportCache.earlyEndedContracts = earlyEndedContractsJson.success ? (earlyEndedContractsJson.data || []) : [];

                populatePaidYearFilterOptions();
                togglePaidFilterFields();

                renderOverview();
                generateReport('occupancy');

                const reportFromQuery = String(new URLSearchParams(window.location.search).get('report') || '').toLowerCase();
                if (reportFromQuery && ['occupancy', 'paid-by-period', 'revenue', 'rejected-bookings', 'early-end-contract', 'completed-rent', 'completed-visit'].includes(reportFromQuery)) {
                    generateReport(reportFromQuery);
                }
            } catch (error) {
                document.getElementById('reportInsight').textContent = 'Unable to load reports right now. Please refresh this page.';
            }
        }
        
        function closeReport() {
            const container = document.getElementById('reportContainer');
            if (container) {
                container.classList.add('hidden');
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            initializeReports();

            const periodSelect = document.getElementById('paid-period-filter');
            const applyFilterButton = document.getElementById('apply-paid-filter');

            if (periodSelect) {
                periodSelect.addEventListener('change', togglePaidFilterFields);
            }

            if (applyFilterButton) {
                applyFilterButton.addEventListener('click', () => generateReport('paid-by-period'));
            }

            const paymentInfoModal = mountPaymentInfoModalToBody() || document.getElementById('payment-info-modal');
            const paymentInfoClose = document.getElementById('payment-info-close');
            const paymentInfoCloseFooter = document.getElementById('payment-info-close-footer');

            if (paymentInfoClose) {
                paymentInfoClose.addEventListener('click', closePaymentInfoModal);
            }

            if (paymentInfoCloseFooter) {
                paymentInfoCloseFooter.addEventListener('click', closePaymentInfoModal);
            }

            if (paymentInfoModal) {
                paymentInfoModal.addEventListener('click', (event) => {
                    if (event.target === paymentInfoModal) {
                        closePaymentInfoModal();
                    }
                });
            }

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') {
                    closePaymentInfoModal();
                }
            });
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