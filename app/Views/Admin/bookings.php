<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Bookings - Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'bright-snow': '#FFFFFF',
                        'ash-grey': '#B2BEB5',
                        'pear': '#D1E7DD',
                        'aqua': '#00FFFF',
                        'frozen-lake': '#E0F7FA',
                        'steel-blue': '#4682B4',
                        'accent-hover': '#5a9fd4',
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
        body {
            font-family: 'Poppins', sans-serif;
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
        /* Modal Transitions */
        .modal-enter {
            opacity: 0;
            transform: scale(0.95);
        }
        .modal-enter-active {
            opacity: 1;
            transform: scale(1);
            transition: opacity 300ms ease-out, transform 300ms ease-out;
        }
        .modal-exit {
            opacity: 1;
            transform: scale(1);
        }
        .modal-exit-active {
            opacity: 0;
            transform: scale(0.95);
            transition: opacity 200ms ease-in, transform 200ms ease-in;
        }
        /* Loading Spinner */
        .loader {
            border: 3px solid #f3f3f3;
            border-radius: 50%;
            border-top: 3px solid #3498db;
            width: 20px;
            height: 20px;
            -webkit-animation: spin 1s linear infinite;
            animation: spin 1s linear infinite;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        /* Profile Dropdown */
        .dropdown-menu {
            display: none;
            position: absolute;
            right: 0;
            top: 100%;
            margin-top: 0.5rem;
            min-width: 240px;
            z-index: 1000;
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
                <a href="<?= base_url('admin/bookings') ?>" class="sidebar-item active">
                    <i class="fas fa-calendar-check"></i><span>Bookings</span>
                    <?php $sidebarBookingsCount = (int) ($pendingCount ?? 0); if ($sidebarBookingsCount > 0): ?>
                        <span style="margin-left:auto;background:#ef4444;color:white;font-size:0.7rem;border-radius:9999px;padding:2px 7px;font-weight:700;"><?= $sidebarBookingsCount ?></span>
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
        <main class="flex-1 overflow-y-auto h-screen flex flex-col">
            <!-- Top Header -->
            <header style="background:white;border-bottom:1px solid #e8edf2;padding:14px 28px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:40;box-shadow:0 1px 8px rgba(0,0,0,0.05);" class="flex-shrink-0">
                <div>
                    <div style="font-size:1.45rem;font-weight:700;color:#003A6B;line-height:1.2;">Bookings</div>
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
    
            <!-- Main Content with proper spacing -->
            <div class="px-6 py-8 overflow-y-auto">

                <?php if (session()->getFlashdata('success')): ?>
                    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-lg" role="alert">
                        <p class="font-bold">Success!</p>
                        <p><?= session()->getFlashdata('success') ?></p>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('error')): ?>
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-lg" role="alert">
                        <p class="font-bold">Error</p>
                        <p><?= session()->getFlashdata('error') ?></p>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('info')): ?>
                    <div class="bg-blue-100 border-l-4 border-blue-500 text-blue-700 p-4 mb-6 rounded-lg" role="alert">
                        <p class="font-bold">Info</p>
                        <p><?= session()->getFlashdata('info') ?></p>
                    </div>
                <?php endif; ?>

                <!-- Tabs Navigation -->
                <div class="mb-6 border-b-2 border-gray-200">
                    <div class="flex space-x-8">
                        <button onclick="switchManageTab('bookings')" id="bookingsTabBtn" 
                                class="pb-4 px-2 border-b-4 border-steel-blue text-steel-blue font-semibold text-lg transition-all duration-300">
                            <i class="fas fa-list-alt mr-2"></i>Bookings
                        </button>
                        <button onclick="switchManageTab('visits')" id="visitsTabBtn" 
                                class="pb-4 px-2 border-b-4 border-transparent text-gray-500 font-semibold text-lg hover:text-steel-blue transition-all duration-300">
                            <i class="fas fa-calendar-check mr-2"></i>Visit Schedules
                        </button>
                    </div>
                </div>

                <!-- Bookings Tab Content -->
                <div id="bookingsTabContent" class="tab-content-section">
                <!-- Bookings List -->
                <?php if (empty($bookings)): ?>
                    <!-- Show example booking table when no data -->
                    <div class="bg-white rounded-lg shadow-md overflow-hidden">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gradient-to-r from-steel-blue to-blue-sapphire text-white">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider">Reference #</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider">Pad</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider">Rent Start</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider">Rent End</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider">Total Amount</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider">Payment Method</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider">Booking Submitted</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr class="hover:bg-gray-50 transition-colors duration-200">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="text-sm font-medium text-steel-blue">#000001</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="text-sm font-semibold text-steel-blue">Pad A1</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="text-sm text-gray-900">Feb 15, 2026</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="text-sm text-gray-900">Aug 15, 2026</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="text-sm font-bold text-steel-blue">₱2,500.00</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="text-xs text-gray-500">GCash</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="text-sm text-gray-900">Jan 30, 2026</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                            <i class="fas fa-clock mr-1"></i> Pending
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        <div class="flex gap-2">
                                            <button onclick="viewBookingDetails(1, 'juan.delacruz@email.com', '+63 912 345 6789', 'Juan Dela Cruz', 'Pad A1', 'Feb 15, 2026', 'Aug 15, 2026', 'GCash', '2000.00', '500.00', '', 'pending')" 
                                                    class="bg-green-500 hover:bg-green-600 text-white px-3 py-2 rounded text-xs font-semibold transition-all duration-200"
                                                    title="View">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="bg-white rounded-lg shadow-md overflow-hidden">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gradient-to-r from-steel-blue to-blue-sapphire text-white">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider">Reference #</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider">Pad</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider">Rent Start</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider">Rent End</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider">Total Amount</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider">Payment Method</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider">Booking Submitted</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <?php foreach ($bookings as $booking): ?>
                                    <tr class="hover:bg-gray-50 transition-colors duration-200">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="text-sm font-medium text-steel-blue">#<?= str_pad($booking['id'], 6, '0', STR_PAD_LEFT) ?></span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="text-sm font-semibold text-steel-blue">Pad <?= esc($booking['pad_id']) ?></span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="text-sm text-gray-900"><?= date('M d, Y', strtotime($booking['rent_start_date'])) ?></span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="text-sm text-gray-900"><?= date('M d, Y', strtotime($booking['rent_end_date'])) ?></span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <?php 
                                            $monthlyRent = $booking['monthly_rent'] ?? 0;
                                            $deposit = $booking['deposit_amount'] ?? 0;
                                            $total = $monthlyRent + $deposit;
                                            ?>
                                            <span class="text-sm font-bold text-steel-blue">₱<?= number_format($total, 2) ?></span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="text-xs text-gray-500">
                                                <?php
                                                $pm = $booking['payment_method'] ?? 'N/A';
                                                if ($pm === 'gcash') echo 'GCash';
                                                elseif ($pm === 'paymaya') echo 'PayMaya';
                                                elseif ($pm === 'pay-arrival') echo 'Cash';
                                                elseif ($pm === 'renewal') echo '<span class="px-2 py-0.5 bg-purple-100 text-purple-700 rounded font-semibold">Contract Renewal</span>';
                                                else echo esc($pm);
                                                ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="text-sm text-gray-900"><?= date('M d, Y', strtotime($booking['created_at'])) ?></span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <?php
                                            $statusColors = [
                                                'pending' => 'bg-yellow-100 text-yellow-800',
                                                'payment_verification' => 'bg-blue-100 text-blue-800',
                                                'approved' => 'bg-green-100 text-green-800',
                                                'rejected' => 'bg-red-600 text-white'
                                            ];
                                            $statusIcons = [
                                                'pending' => 'fas fa-clock',
                                                'payment_verification' => 'fas fa-receipt',
                                                'approved' => 'fas fa-check-circle',
                                                'rejected' => 'fas fa-times-circle'
                                            ];
                                            $statusClass = $statusColors[$booking['status']] ?? 'bg-gray-100 text-gray-800';
                                            $statusIcon = $statusIcons[$booking['status']] ?? 'fas fa-question-circle';

                                            $statusText = $booking['status'];
                                            if ($booking['status'] === 'payment_verification') {
                                                $statusText = 'Payment Verification';
                                            } else {
                                                $statusText = ucfirst($booking['status']);
                                            }
                                            ?>
                                            <div class="flex flex-col gap-1">
                                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full <?= $statusClass ?>">
                                                    <i class="<?= $statusIcon ?> mr-1"></i> <?= $statusText ?>
                                                </span>
                                                <?php if (($booking['status'] ?? '') === 'approved' && in_array(strtolower(trim((string) ($booking['payment_method'] ?? ''))), ['cash', 'pay-arrival'], true)): ?>
                                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-orange-100 text-orange-700">
                                                    <i class="fas fa-money-bill-wave mr-1"></i> Awaiting Cash
                                                </span>
                                                <?php endif; ?>
                                                <?php if (($booking['payment_method'] ?? '') === 'renewal'): ?>
                                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-800">
                                                    <i class="fas fa-redo mr-1"></i> Renewal
                                                </span>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            <div class="flex gap-2">
                                                <button onclick="viewBookingDetails(<?= $booking['id'] ?>, '<?= esc($booking['tenant_email']) ?>', '<?= esc($booking['tenant_phone']) ?>', '<?= esc($booking['tenant_name']) ?>', 'Pad <?= esc($booking['pad_id']) ?>', '<?= $booking['rent_start_date'] ?>', '<?= $booking['rent_end_date'] ?>', '<?= esc($booking['payment_method'] ?? 'N/A') ?>', '<?= $booking['monthly_rent'] ?? 0 ?>', '<?= $booking['deposit_amount'] ?? 0 ?>', '<?= esc($booking['payment_receipt'] ?? '') ?>', '<?= esc($booking['status']) ?>', '<?= $booking['amount_paid'] ?? 0 ?>')" 
                                                        class="bg-steel-blue hover:bg-blue-sapphire text-white px-3 py-2 rounded text-xs font-semibold transition-all duration-200 shadow-sm"
                                                        title="Manage">
                                                    <i class="fas fa-cog"></i> Manage
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
                </div>
                <!-- End Bookings Tab Content -->

                <!-- Visit Schedules Tab Content -->
                <div id="visitsTabContent" class="tab-content-section hidden">
                    <?php if (empty($visits)): ?>
                        <div class="bg-white rounded-lg shadow-md overflow-hidden p-12">
                            <div class="flex flex-col items-center justify-center">
                                <i class="fas fa-calendar-times text-gray-300 text-6xl mb-4"></i>
                                <p class="text-gray-500 text-xl font-medium">No Active Visit Schedules Yet</p>
                                <p class="text-gray-400 text-sm mt-2">Completed visits are available in Reports.</p>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="bg-white rounded-lg shadow-md overflow-hidden">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gradient-to-r from-steel-blue to-blue-sapphire text-white">
                                    <tr>
                                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider">Tenant Name</th>
                                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider">Email</th>
                                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider">Phone</th>
                                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider">Property</th>
                                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider">Visit Date</th>
                                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider">Visit Time</th>
                                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider">Status</th>
                                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <?php foreach ($visits as $visit): ?>
                                        <tr class="hover:bg-gray-50 transition-colors duration-200">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900"><?= esc($visit['tenant_name']) ?></div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-900"><?= esc($visit['tenant_email']) ?></div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-900"><?= esc($visit['tenant_phone']) ?></div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="text-sm font-semibold text-steel-blue">Pad <?= esc($visit['pad_id']) ?></span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-900"><?= date('M d, Y', strtotime($visit['visit_date'])) ?></div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-900"><?= esc($visit['visit_time']) ?></div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <?php 
                                                    $statusClass = '';
                                                    $statusIcon = '';
                                                    $statusText = '';
                                                    switch($visit['status']) {
                                                        case 'pending':
                                                            $statusClass = 'bg-yellow-100 text-yellow-800';
                                                            $statusIcon = 'fa-clock';
                                                            $statusText = 'Pending';
                                                            break;
                                                        case 'approved':
                                                            $statusClass = 'bg-green-100 text-green-800';
                                                            $statusIcon = 'fa-check';
                                                            $statusText = 'Approved';
                                                            break;
                                                        case 'rejected':
                                                            $statusClass = 'bg-red-100 text-red-800';
                                                            $statusIcon = 'fa-times';
                                                            $statusText = 'Rejected';
                                                            break;
                                                        case 'completed':
                                                            $statusClass = 'bg-blue-100 text-blue-800';
                                                            $statusIcon = 'fa-check-circle';
                                                            $statusText = 'Completed';
                                                            break;
                                                        default:
                                                            $statusClass = 'bg-gray-100 text-gray-800';
                                                            $statusIcon = 'fa-question';
                                                            $statusText = 'Unknown';
                                                    }
                                                ?>
                                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full <?= $statusClass ?>">
                                                    <i class="fas <?= $statusIcon ?> mr-1"></i> <?= $statusText ?>
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                                <div class="flex gap-2">
                                                    <button onclick="viewVisitDetails(<?= $visit['id'] ?>, '<?= esc($visit['tenant_name'], 'js') ?>', '<?= esc($visit['tenant_email'], 'js') ?>', '<?= esc($visit['tenant_phone'], 'js') ?>', '<?= esc($visit['pad_id'], 'js') ?>', '<?= date('M d, Y', strtotime($visit['visit_date'])) ?>', '<?= esc($visit['visit_time'], 'js') ?>', '<?= esc($visit['message'] ?? '', 'js') ?>', '<?= esc($visit['status'], 'js') ?>')" 
                                                            type="button"
                                                            class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-2 rounded text-xs font-semibold transition-all duration-200"
                                                            title="View Details">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
                <!-- End Visit Schedules Tab Content --> 
            </div>
        </main>
    </div>

    <!-- View Visit Details Modal -->
    <div id="viewVisitModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-gray-900 bg-opacity-60 backdrop-blur-sm transition-opacity duration-300">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg mx-4 transform transition-all duration-300 scale-95 opacity-0" id="visitModalContent">
            <div class="bg-gradient-to-r from-purple-600 to-purple-800 px-8 py-6 rounded-t-2xl">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="text-2xl font-bold text-white mb-1">Visit Schedule Details</h3>
                        <p class="text-purple-100 text-sm">Property viewing request information</p>
                    </div>
                    <button onclick="closeViewVisitModal()" class="text-white hover:text-purple-200 transition-colors">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
            </div>
            
            <div class="p-8 space-y-6 overflow-y-auto max-h-[70vh] custom-scrollbar">
                <!-- Status & Title -->
                <div class="flex flex-col items-center justify-center mb-2">
                    <span id="visitStatusBadge" class="px-4 py-1.5 inline-flex text-sm leading-5 font-bold uppercase tracking-wider rounded-md bg-yellow-100 text-yellow-800 shadow-sm border border-yellow-200">
                        <i class="fas fa-clock mr-2 mt-0.5"></i> Pending
                    </span>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <!-- Tenant Info Card -->
                    <div class="bg-gradient-to-br from-purple-50 to-white rounded-xl p-5 border border-purple-100 shadow-sm relative overflow-hidden">
                        <div class="absolute -right-4 -top-4 text-purple-100 opacity-50">
                            <i class="fas fa-user text-6xl"></i>
                        </div>
                        <div class="relative z-10">
                            <p class="text-xs font-bold text-purple-400 uppercase tracking-wider mb-2">Tenant Details</p>
                            <h4 class="text-lg font-bold text-purple-900 mb-1" id="visitTenantDetails">Loading...</h4>
                            <p class="text-sm text-gray-600 flex items-center mt-2">
                                <i class="fas fa-phone-alt w-5 text-purple-400"></i>
                                <span id="visitPhoneDetail" class="font-medium">-</span>
                            </p>
                        </div>
                    </div>

                    <!-- Property Info Card -->
                    <div class="bg-gradient-to-br from-gray-50 to-white rounded-xl p-5 border border-gray-200 shadow-sm relative overflow-hidden">
                        <div class="absolute -right-4 -top-4 text-gray-100 opacity-50">
                            <i class="fas fa-building text-6xl"></i>
                        </div>
                        <div class="relative z-10">
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Target Property</p>
                            <h4 class="text-lg font-bold text-gray-800 mb-1" id="visitPropertyDetail">-</h4>
                        </div>
                    </div>
                </div>
                
                <!-- Schedule Details -->
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                    <div class="bg-gray-50 px-5 py-3 border-b border-gray-200">
                        <h4 class="text-sm font-bold text-gray-700 uppercase tracking-wider"><i class="fas fa-calendar-check mr-2 text-purple-500"></i> Schedule Information</h4>
                    </div>
                    <div class="p-5 grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-xs text-gray-500 uppercase mb-1">Expected Date</p>
                            <p class="text-base font-bold text-gray-900 flex items-center"><i class="far fa-calendar-alt text-purple-400 mr-2"></i> <span id="visitDateDetail">-</span></p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase mb-1">Expected Time</p>
                            <p class="text-base font-bold text-gray-900 flex items-center"><i class="far fa-clock text-purple-400 mr-2"></i> <span id="visitTimeDetail">-</span></p>
                        </div>
                    </div>
                </div>
                
                <!-- Message -->
                <div>
                    <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-2"><i class="fas fa-comment-dots mr-1"></i> Additional Message</p>
                    <div class="bg-gray-50 rounded-xl p-4 border border-gray-200 text-gray-700 text-sm leading-relaxed italic" id="visitMessageDetail">
                        -
                    </div>
                </div>

                <!-- Admin Notice -->
                <div class="mt-6 rounded-xl border-l-4 border-blue-500 bg-blue-50 p-4 shadow-sm flex gap-3 items-start">
                    <i class="fas fa-info-circle text-blue-500 text-lg mt-0.5"></i>
                    <div>
                        <p class="text-sm font-bold text-blue-900">View Only Mode</p>
                        <p class="text-sm text-blue-700 mt-1">Visit approvals and rejections are handled by caretakers. Admins do not process viewing schedules.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- REDESIGNED VIEW/BOOKING MODAL -->
    <div id="viewModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-gray-900 bg-opacity-60 backdrop-blur-sm transition-opacity duration-300">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl mx-4 overflow-hidden relative transform transition-all duration-300 scale-95 opacity-0 flex flex-col max-h-[90vh]" id="modalContent">
            
            <!-- Modal Header -->
            <div class="bg-gradient-to-r from-ateneo-blue to-blue-sapphire px-8 py-6 flex justify-between items-center flex-shrink-0">
                <div>
                    <h3 class="text-2xl font-bold text-white">Booking Management</h3>
                    <p class="text-blue-100 text-sm">Review details and update status</p>
                </div>
                <button onclick="closeViewModal()" class="bg-white bg-opacity-20 hover:bg-opacity-30 text-white rounded-full w-10 h-10 flex items-center justify-center transition-all">
                    <i class="fas fa-times text-lg"></i>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="p-8 overflow-y-auto custom-scrollbar">
                
                <!-- Status Banner -->
                <div id="statusBanner" class="mb-6 hidden rounded-lg p-3 text-center text-sm font-bold uppercase tracking-wider"></div>

                <!-- Tenant & Property Summary -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <!-- Tenant Card -->
                    <div class="bg-frozen-lake bg-opacity-40 rounded-xl p-5 border border-blue-100 flex items-start space-x-4">
                        <div class="w-12 h-12 rounded-full bg-white flex items-center justify-center text-steel-blue shadow-sm flex-shrink-0">
                            <i class="fas fa-user text-xl"></i>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-queen-blue uppercase tracking-wide mb-1">Tenant Information</p>
                            <h4 id="modal-tenant-name" class="text-lg font-bold text-ateneo-blue leading-tight mb-2">Loading...</h4>
                            <div class="space-y-1 text-sm text-gray-700">
                                <p class="flex items-center"><i class="fas fa-envelope w-5 text-ash-grey"></i> <span id="modal-email" class="truncate max-w-[140px]">...</span></p>
                                <p class="flex items-center"><i class="fas fa-phone w-5 text-ash-grey"></i> <span id="modal-phone">...</span></p>
                            </div>
                        </div>
                    </div>

                    <!-- Property Card -->
                    <div class="bg-gray-50 rounded-xl p-5 border border-gray-200 flex items-start space-x-4">
                        <div class="w-12 h-12 rounded-full bg-white flex items-center justify-center text-steel-blue shadow-sm flex-shrink-0">
                            <i class="fas fa-home text-xl"></i>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-gray-500 uppercase tracking-wide mb-1">Reserved Unit</p>
                            <h4 id="modal-pad" class="text-lg font-bold text-gray-800 leading-tight mb-2">Loading...</h4>
                            <div class="space-y-1 text-sm text-gray-600">
                                <p class="flex items-center"><i class="fas fa-sign-in-alt w-5 text-ash-grey"></i> <span id="modal-rent-start">...</span></p>
                                <p class="flex items-center"><i class="fas fa-sign-out-alt w-5 text-ash-grey"></i> <span id="modal-rent-end">...</span></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Financials Section -->
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 mb-6 relative overflow-hidden">
                    <div class="absolute top-0 left-0 w-1 h-full bg-steel-blue"></div>
                    <div class="mb-4">
                        <p class="text-sm text-gray-500 font-medium mb-2">Payment Method</p>
                        <div id="modal-payment-badge" class="inline-flex items-center px-3 py-1 rounded-full bg-gray-100 text-gray-800 font-semibold text-sm capitalize">
                            <!-- Icon injected via JS -->
                            <span class="ml-1" id="modal-payment-method">...</span>
                        </div>
                    </div>
                    <!-- E-wallet Payment Details -->
                    <div id="ewalletPaymentDetails" class="border-t border-gray-200 pt-4 space-y-3">
                        <div class="flex justify-between items-center">
                            <p class="text-sm text-gray-600">Monthly Rent</p>
                            <p class="text-lg font-semibold text-gray-800" id="modal-amount">₱0.00</p>
                        </div>
                        <div class="flex justify-between items-center">
                            <p class="text-sm text-gray-600">Security Deposit</p>
                            <p class="text-lg font-semibold text-blue-600" id="modal-deposit">₱0.00</p>
                        </div>
                        <div class="flex justify-between items-center pt-3 border-t border-gray-300">
                            <p class="text-base font-bold text-gray-800">Total Amount Due</p>
                            <p class="text-2xl font-bold text-steel-blue" id="modal-total">₱0.00</p>
                        </div>
                        <!-- Amount Paid -->
                        <div class="flex justify-between bg-green-50 p-2 rounded mt-3">
                            <p class="text-sm font-semibold text-gray-700">Amount Paid</p>
                            <p class="text-lg font-bold text-green-600" id="modal-amount-paid">₱0.00</p>
                        </div>
                        <!-- Remaining Balance -->
                        <div id="remainingBalanceSection" class="flex justify-between bg-orange-50 p-2 rounded mt-2" style="display: none;">
                            <p class="text-sm font-semibold text-gray-700">Remaining Balance</p>
                            <p class="text-lg font-bold text-orange-600" id="modal-remaining-balance">₱0.00</p>
                        </div>
                    </div>
                    <!-- Cash Payment Details -->
                    <div id="payArrivalPaymentDetails" class="border-t border-gray-200 pt-4 hidden space-y-3">
                        <div class="flex justify-between items-center">
                            <p class="text-sm text-gray-600">Pad Rate</p>
                            <p class="text-lg font-semibold text-gray-800" id="modal-cash-pad-rate">₱0.00</p>
                        </div>
                        <div class="flex justify-between items-center">
                            <p class="text-sm text-gray-600">Security Deposit</p>
                            <p class="text-lg font-semibold text-blue-600" id="modal-cash-deposit">₱0.00</p>
                        </div>
                        <div class="flex justify-between items-center pt-3 border-t border-gray-300">
                            <p class="text-base font-bold text-gray-800">Amount to Pay</p>
                            <p class="text-2xl font-bold text-steel-blue" id="modal-amount-to-pay">₱0.00</p>
                        </div>
                    </div>
                </div>

                <!-- Cash Payment Notice (Conditional) -->
                <div id="payOnArrivalNotice" class="hidden">
                    <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-lg mb-4">
                        <div class="flex items-start">
                            <i class="fas fa-exclamation-circle text-red-600 mr-3 mt-0.5 text-lg"></i>
                            <div>
                                <h5 class="font-semibold text-red-800 mb-2">Cash Payment Required</h5>
                                <p class="text-sm text-red-700 mb-2">The customer must <strong>arrive and pay in cash within the day</strong> of the booking date. Failure to do so will result in <strong>automatic rejection</strong> of this booking.</p>
                                <p class="text-xs text-red-600"><i class="fas fa-clock mr-1"></i> Admin view is read-only for cash bookings while waiting for staff/caretaker cash collection.</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Receipt Section (Conditional) -->
                <div id="receiptSection" class="hidden">
                    <div class="border-t border-dashed border-gray-300 my-4"></div>
                    <div class="flex items-center justify-between mb-3">
                        <h5 class="font-semibold text-gray-700"><i class="fas fa-file-invoice text-gray-400 mr-2"></i>Proof of Payment</h5>
                        <span class="text-xs text-ash-grey bg-gray-100 px-2 py-1 rounded">Attached</span>
                    </div>
                    <div class="group relative rounded-lg overflow-hidden border border-gray-200 bg-gray-50 p-2 cursor-pointer transition hover:shadow-md" onclick="document.getElementById('modalReceipt').click()">
                        <img id="modalReceipt" src="" alt="Payment Receipt" class="max-h-48 mx-auto rounded shadow-sm object-contain" />
                        <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-10 transition flex items-center justify-center">
                            <span class="opacity-0 group-hover:opacity-100 text-white font-medium bg-black bg-opacity-50 px-3 py-1 rounded-full transition"><i class="fas fa-expand mr-1"></i> View Full Size</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="bg-gray-50 px-8 py-4 flex justify-between items-center border-t border-gray-200 flex-shrink-0">
                <button onclick="closeViewModal()" class="text-gray-500 hover:text-gray-700 font-medium text-sm px-4 py-2 hover:bg-gray-200 rounded-lg transition-colors">
                    Close
                </button>
                
                <div class="flex gap-3" id="actionButtons">

                    <button id="btnReject" onclick="rejectFromModal()" class="bg-white border border-red-300 text-red-600 hover:bg-red-50 font-semibold py-2 px-5 rounded-lg transition-colors shadow-sm flex items-center text-sm">
                        <i class="fas fa-times mr-2"></i> Reject
                    </button>
                    <button id="btnApprove" onclick="approveFromModal()" class="bg-green-500 hover:bg-green-600 text-white font-semibold py-2 px-6 rounded-lg transition-colors shadow-md flex items-center text-sm">
                        <i class="fas fa-check mr-2"></i> Approve Booking
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- REDESIGNED REJECT MODAL -->
    <div id="rejectModal" class="fixed inset-0 z-[60] hidden items-center justify-center bg-black bg-opacity-50 backdrop-blur-sm transition-opacity duration-300">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md mx-4 p-8 transform transition-all duration-300 scale-95 opacity-0" id="rejectContent">
            <div class="flex justify-between items-start mb-6">
                <div>
                    <h3 class="text-2xl font-bold text-red-600">Reject Booking</h3>
                    <p class="text-gray-500 text-sm">Provide a reason for cancellation</p>
                </div>
                <button onclick="closeRejectModal()" class="text-gray-400 hover:text-red-500 transition-colors">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            
            <form id="rejectForm" method="post">
                <?= csrf_field() ?>
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Reason for Rejection</label>
                    <textarea name="admin_notes" id="admin_notes" rows="4" required
                              class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-red-500 focus:ring-2 focus:ring-red-200 focus:outline-none transition resize-none"
                              placeholder="e.g., Pad is currently unavailable, Application incomplete, etc."></textarea>
                </div>
                
                <div class="flex gap-3">
                    <button type="button" onclick="closeRejectModal()" 
                            class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 py-3 px-6 rounded-lg font-semibold transition-all duration-300">
                        Cancel
                    </button>
                    <button type="submit" 
                            class="flex-1 bg-red-500 hover:bg-red-600 text-white py-3 px-6 rounded-lg font-semibold transition-all duration-300 shadow-md">
                        <i class="fas fa-times mr-2"></i> Reject
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let currentBookingId = null;
        let currentBookingData = {};

        // Format date function for consistent date display
        const formatDate = (dateStr) => {
            const raw = String(dateStr || '').trim();
            if (raw === '') {
                return 'N/A';
            }

            const normalized = raw.includes(' ') ? raw.replace(' ', 'T') : raw;
            const date = new Date(normalized);
            if (Number.isNaN(date.getTime())) {
                return 'N/A';
            }

            return date.toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: '2-digit' });
        };

        function viewBookingDetails(id, email, phone, tenantName, pad, rentStart, rentEnd, paymentMethod, monthlyRent, deposit, receipt, status, amountPaid) {
            currentBookingId = id;
            
            // Store booking data for Schedule Visit
            currentBookingData = {
                id: id,
                email: email,
                phone: phone,
                tenantName: tenantName,
                pad: pad,
                rentStart: rentStart,
                rentEnd: rentEnd
            };

            // Populate Text Fields
            document.getElementById('modal-tenant-name').textContent = tenantName;
            document.getElementById('modal-email').textContent = email;
            document.getElementById('modal-phone').textContent = phone;
            document.getElementById('modal-pad').textContent = pad;
            document.getElementById('modal-rent-start').textContent = 'From: ' + formatDate(rentStart);
            document.getElementById('modal-rent-end').textContent = 'Until: ' + formatDate(rentEnd);
            
            // Format payment method display with icons and standardized names
            let displayPaymentMethod = 'N/A';
            let iconClass = 'fas fa-question-circle';
            if (paymentMethod) {
                if (paymentMethod.toLowerCase() === 'gcash') {
                    displayPaymentMethod = 'GCash';
                    iconClass = 'fas fa-mobile-alt';
                } else if (paymentMethod.toLowerCase() === 'paymaya') {
                    displayPaymentMethod = 'PayMaya';
                    iconClass = 'fas fa-mobile-alt';
                } else if (paymentMethod.toLowerCase() === 'pay-arrival' || paymentMethod.toLowerCase() === 'pay on arrival' || paymentMethod.toLowerCase() === 'cash') {
                    displayPaymentMethod = 'Cash';
                    iconClass = 'fas fa-hand-holding-usd';
                } else {
                    displayPaymentMethod = paymentMethod.charAt(0).toUpperCase() + paymentMethod.slice(1);
                    iconClass = 'fas fa-money-bill-wave';
                }
            }
            
            const payBadge = document.getElementById('modal-payment-badge');
            payBadge.innerHTML = `<i class="${iconClass}"></i> <span class="ml-1" id="modal-payment-method">${displayPaymentMethod}</span>`;

            // Check if cash payment
            const paymentMethodValue = paymentMethod ? paymentMethod.toLowerCase() : '';
            const isPayOnArrival = paymentMethodValue === 'pay-arrival' || paymentMethodValue === 'pay on arrival' || paymentMethodValue === 'cash';
            const isRenewalPayment = paymentMethodValue.includes('renewal');
            const ewalletDetails = document.getElementById('ewalletPaymentDetails');
            const payArrivalDetails = document.getElementById('payArrivalPaymentDetails');
            const payOnArrivalNotice = document.getElementById('payOnArrivalNotice');
            
            if (isPayOnArrival) {
                // For cash payment: Show only Amount to Pay
                ewalletDetails.classList.add('hidden');
                payArrivalDetails.classList.remove('hidden');
                payOnArrivalNotice.classList.remove('hidden');
                
                // Calculate total (monthly rent + deposit) for Amount to Pay
                const rentValue = parseFloat(monthlyRent) || 0;
                const depositValue = parseFloat(deposit) || 0;
                const totalToPay = rentValue + depositValue;
                document.getElementById('modal-cash-pad-rate').textContent = '₱' + rentValue.toFixed(2);
                document.getElementById('modal-cash-deposit').textContent = '₱' + depositValue.toFixed(2);
                document.getElementById('modal-amount-to-pay').textContent = '₱' + totalToPay.toFixed(2);
            } else {
                // For E-wallet: Show breakdown
                ewalletDetails.classList.remove('hidden');
                payArrivalDetails.classList.add('hidden');
                payOnArrivalNotice.classList.add('hidden');
                
                // Parse amounts
                const rentValue = parseFloat(monthlyRent) || 0;
                const depositValue = parseFloat(deposit) || 0;
                let rentDueNow = rentValue;
                let depositDueNow = depositValue;

                if (isRenewalPayment) {
                    const renewalStart = new Date(rentStart + 'T00:00:00');
                    const today = new Date();
                    today.setHours(0, 0, 0, 0);

                    // Renewal request is a contract extension; no upfront charge before start date.
                    if (!Number.isNaN(renewalStart.getTime()) && renewalStart > today) {
                        rentDueNow = 0;
                        depositDueNow = 0;
                    }
                }

                const totalValue = rentDueNow + depositDueNow;
                
                document.getElementById('modal-amount').textContent = '₱' + rentDueNow.toFixed(2);
                document.getElementById('modal-deposit').textContent = '₱' + depositDueNow.toFixed(2);
                document.getElementById('modal-total').textContent = '₱' + totalValue.toFixed(2);
                
                // Calculate and display amount paid and remaining balance
                const paidValue = parseFloat(amountPaid) || 0;
                const remainingValue = Math.max(0, totalValue - paidValue);
                
                document.getElementById('modal-amount-paid').textContent = '₱' + paidValue.toFixed(2);
                document.getElementById('modal-remaining-balance').textContent = '₱' + remainingValue.toFixed(2);
                
                // Show/hide remaining balance section
                const remainingBalanceSection = document.getElementById('remainingBalanceSection');
                if (remainingValue > 0) {
                    remainingBalanceSection.style.display = 'flex';
                } else {
                    remainingBalanceSection.style.display = 'none';
                }
            }
            
            // Display receipt if available
            const receiptSection = document.getElementById('receiptSection');
            const receiptImg = document.getElementById('modalReceipt');
            
            if (receipt && receipt !== '' && receipt !== 'N/A') {
                // Extract filename from DB path (supports / and \\ separators)
                const parts = String(receipt).split(/[\\/]/);
                const filename = parts[parts.length - 1];
                receiptImg.src = '<?= base_url('admin/receipts/') ?>' + encodeURIComponent(filename);
                receiptSection.style.display = 'block';
            } else {
                receiptSection.style.display = 'none';
            }

            // Handle Status Logic (Hide buttons if already processed)
            const actionButtons = document.getElementById('actionButtons');
            const statusBanner = document.getElementById('statusBanner');

            if (status === 'approved') {
                actionButtons.classList.add('hidden');
                if (isPayOnArrival) {
                    statusBanner.textContent = "Approved (Awaiting Cash) - View only in Admin for cash bookings.";
                    statusBanner.className = "mb-6 block rounded-lg p-3 text-center text-sm font-bold uppercase tracking-wider bg-orange-100 text-orange-700";
                } else {
                    statusBanner.textContent = "This booking has been Approved";
                    statusBanner.className = "mb-6 block rounded-lg p-3 text-center text-sm font-bold uppercase tracking-wider bg-green-100 text-green-800";
                }
                statusBanner.classList.remove('hidden');
            } else if (status === 'rejected') {
                actionButtons.classList.add('hidden');
                statusBanner.textContent = "This booking has been Rejected";
                statusBanner.className = "mb-6 block rounded-lg p-3 text-center text-sm font-bold uppercase tracking-wider bg-red-100 text-red-800";
                statusBanner.classList.remove('hidden');
            } else if (status === 'payment_verification') {
                // Payment submitted, waiting for verification
                actionButtons.classList.remove('hidden');
                statusBanner.textContent = "Payment Verification Required - Please verify the payment receipt before approving.";
                statusBanner.className = "mb-6 block rounded-lg p-3 text-center text-sm font-bold uppercase tracking-wider bg-blue-100 text-blue-800";
                statusBanner.classList.remove('hidden');
            } else {
                // Pending - Check if Admin can approve based on payment method
                const pm = paymentMethod ? paymentMethod.toLowerCase() : '';
                const isPayOnArrival = pm.includes('arrival') || pm === 'cash';
                
                if (isPayOnArrival) {
                    // Hide approve/reject buttons for cash bookings (auto-approved and caretaker-handled).
                    actionButtons.classList.add('hidden');
                    statusBanner.textContent = "Pay on Arrival is auto-approved and handled by caretaker cash collection. Admin view only.";
                    statusBanner.className = "mb-6 block rounded-lg p-3 text-center text-sm font-bold uppercase tracking-wider bg-orange-100 text-orange-700";
                    statusBanner.classList.remove('hidden');
                } else {
                    // Show buttons for GCash/PayMaya
                    actionButtons.classList.remove('hidden');
                    statusBanner.classList.add('hidden');
                }
            }

            // Show Modal with Animation
            const modal = document.getElementById('viewModal');
            const content = document.getElementById('modalContent');
            
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            
            setTimeout(() => {
                content.classList.remove('scale-95', 'opacity-0');
                content.classList.add('scale-100', 'opacity-100');
            }, 10);
        }

        function closeViewModal() {
            const modal = document.getElementById('viewModal');
            const content = document.getElementById('modalContent');
            
            content.classList.remove('scale-100', 'opacity-100');
            content.classList.add('scale-95', 'opacity-0');
            
            setTimeout(() => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                currentBookingId = null;
            }, 300);
        }

        function approveFromModal() {
            if (!currentBookingId) {
                return;
            }

            const doApprove = () => {
                const btn = document.getElementById('btnApprove');
                if (btn) {
                    btn.innerHTML = `<div class="loader mr-2"></div> Processing...`;
                    btn.disabled = true;
                }

                setTimeout(() => {
                    window.location.href = '<?= site_url('admin/booking/approve/') ?>' + currentBookingId;
                }, 500);
            };

            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Approve booking?',
                    text: 'Are you sure you want to approve this booking?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, approve',
                    cancelButtonText: 'Cancel',
                    confirmButtonColor: '#16a34a',
                    cancelButtonColor: '#64748b',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        doApprove();
                    }
                });
            } else if (confirm('Are you sure you want to approve this booking?')) {
                doApprove();
            }
        }

        function rejectFromModal() {
            if (currentBookingId) {
                const bookingId = currentBookingId;
                // Smooth transition between modals
                closeViewModal();
                setTimeout(() => {
                    openRejectModal(bookingId);
                }, 300);
            }
        }

        function approveBooking(id) {
            const doApprove = () => {
                window.location.href = '<?= site_url('admin/booking/approve/') ?>' + id;
            };

            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Approve booking?',
                    text: 'Are you sure you want to approve this booking?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, approve',
                    cancelButtonText: 'Cancel',
                    confirmButtonColor: '#16a34a',
                    cancelButtonColor: '#64748b',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        doApprove();
                    }
                });
            } else if (confirm('Are you sure you want to approve this booking?')) {
                doApprove();
            }
        }

        function openRejectModal(id) {
            if (!id || id === 'null') {
                return;
            }

            const modal = document.getElementById('rejectModal');
            const form = document.getElementById('rejectForm');
            const content = document.getElementById('rejectContent');
            
            form.action = '<?= site_url('admin/booking/reject/') ?>' + id;
            modal.classList.remove('hidden');
            modal.classList.add('flex');

            setTimeout(() => {
                content.classList.remove('scale-95', 'opacity-0');
                content.classList.add('scale-100', 'opacity-100');
            }, 10);
        }

        function closeRejectModal() {
            const modal = document.getElementById('rejectModal');
            const content = document.getElementById('rejectContent');
            
            content.classList.remove('scale-100', 'opacity-100');
            content.classList.add('scale-95', 'opacity-0');
            
            setTimeout(() => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                document.getElementById('admin_notes').value = '';
            }, 300);
        }

        // Close modals when clicking outside
        document.getElementById('viewModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeViewModal();
            }
        });

        document.getElementById('rejectModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeRejectModal();
            }
        });

        // Philippine Time Update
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

        // Profile Dropdown Toggle (guarded - element moved to sidebar footer)
        const profileBtn = document.getElementById('profileBtn');
        const profileDropdown = document.getElementById('profileDropdown');
        if (profileBtn && profileDropdown) {
            profileBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                profileDropdown.classList.toggle('show');
            });
            document.addEventListener('click', (e) => {
                if (!profileBtn.contains(e.target)) {
                    profileDropdown.classList.remove('show');
                }
            });
            profileDropdown.addEventListener('click', (e) => {
                e.stopPropagation();
            });
        }

        // Tab Switching for Bookings and Visit Schedules
        function switchManageTab(tabName) {
            const tabMap = {
                bookings: {
                    button: document.getElementById('bookingsTabBtn'),
                    content: document.getElementById('bookingsTabContent')
                },
                visits: {
                    button: document.getElementById('visitsTabBtn'),
                    content: document.getElementById('visitsTabContent')
                }
            };

            const selectedTab = tabMap[tabName] ? tabName : 'bookings';

            Object.values(tabMap).forEach((tab) => {
                if (tab.button) {
                    tab.button.classList.add('border-transparent', 'text-gray-500');
                    tab.button.classList.remove('border-steel-blue', 'text-steel-blue');
                }

                if (tab.content) {
                    tab.content.classList.add('hidden');
                }
            });

            const activeTab = tabMap[selectedTab];
            if (activeTab?.button) {
                activeTab.button.classList.add('border-steel-blue', 'text-steel-blue');
                activeTab.button.classList.remove('border-transparent', 'text-gray-500');
            }

            if (activeTab?.content) {
                activeTab.content.classList.remove('hidden');
            }
        }

        const initialManageTab = new URLSearchParams(window.location.search).get('tab');
        if (initialManageTab && ['bookings', 'visits'].includes(initialManageTab)) {
            switchManageTab(initialManageTab);
        }

        // Visit Details Modal Functions
        function viewVisitDetails(visitId, name, email, phone, pad, visitDate, visitTime, message, status) {
            const modal = document.getElementById('viewVisitModal');
            const content = document.getElementById('visitModalContent');
            
            // Populate modal with visit data
            document.getElementById('visitTenantDetails').textContent = name + ' - ' + email;
            document.getElementById('visitPhoneDetail').textContent = phone;
            document.getElementById('visitDateDetail').textContent = visitDate;
            document.getElementById('visitTimeDetail').textContent = visitTime;
            document.getElementById('visitPropertyDetail').textContent = 'Pad ' + pad;
            document.getElementById('visitMessageDetail').textContent = message || 'No additional message';
            
            // Update status badge
            const statusBadge = document.getElementById('visitStatusBadge');
            statusBadge.className = 'px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full';
            
            if (status === 'pending') {
                statusBadge.classList.add('bg-yellow-100', 'text-yellow-800');
                statusBadge.innerHTML = '<i class="fas fa-clock mr-1"></i> Pending';
            } else if (status === 'approved') {
                statusBadge.classList.add('bg-green-100', 'text-green-800');
                statusBadge.innerHTML = '<i class="fas fa-check mr-1"></i> Approved';
            } else if (status === 'rejected') {
                statusBadge.classList.add('bg-red-100', 'text-red-800');
                statusBadge.innerHTML = '<i class="fas fa-times mr-1"></i> Rejected';
            } else if (status === 'completed') {
                statusBadge.classList.add('bg-blue-100', 'text-blue-800');
                statusBadge.innerHTML = '<i class="fas fa-check-circle mr-1"></i> Completed';
            }
            
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            setTimeout(() => {
                content.classList.remove('scale-95', 'opacity-0');
                content.classList.add('scale-100', 'opacity-100');
            }, 10);
        }

        function closeViewVisitModal() {
            const modal = document.getElementById('viewVisitModal');
            const content = document.getElementById('visitModalContent');
            
            content.classList.remove('scale-100', 'opacity-100');
            content.classList.add('scale-95', 'opacity-0');
            
            setTimeout(() => {
                modal.classList.remove('flex');
                modal.classList.add('hidden');
            }, 300);
        }

        // Close visit modal on outside click
        const adminViewVisitModal = document.getElementById('viewVisitModal');
        if (adminViewVisitModal) {
            adminViewVisitModal.addEventListener('click', function(e) {
                if (e.target === this) {
                    closeViewVisitModal();
                }
            });
        }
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