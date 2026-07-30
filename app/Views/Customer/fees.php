<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monthly Fees - Vista Living</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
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
                        'steel-blue': '#4682B4'
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
        .nav-link {
            position: relative;
            transition: color 0.3s ease;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background-color: #00FFFF;
            transition: width 0.3s ease;
        }
        .nav-link:hover::after {
            width: 100%;
        }
        .nav-link.active {
            color: #00FFFF;
        }
        .nav-link.active::after {
            width: 100%;
        }
        .dropdown {
            display: none;
            position: absolute;
            top: 100%;
            right: 0;
            margin-top: 0.5rem;
            background: white;
            border-radius: 0.5rem;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            z-index: 1000;
            min-width: 300px;
        }
        .dropdown.show {
            display: block;
        }
        
        /* Modal Animations */
        #paymentModal {
            transition: opacity 0.3s ease;
        }
        #paymentModal > div {
            animation: modalSlideIn 0.3s ease-out;
        }
        @keyframes modalSlideIn {
            from {
                opacity: 0;
                transform: translateY(-20px) scale(0.95);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
    </style>
    <script>
        function toggleDropdown(id) {
            const dropdown = document.getElementById(id);
            const allDropdowns = document.querySelectorAll('.dropdown');
            
            allDropdowns.forEach(d => {
                if (d.id !== id) {
                    d.classList.remove('show');
                }
            });
            
            dropdown.classList.toggle('show');
        }
        
        document.addEventListener('click', function(event) {
            if (!event.target.closest('.dropdown-trigger') && !event.target.closest('.dropdown')) {
                document.querySelectorAll('.dropdown').forEach(d => d.classList.remove('show'));
            }
        });
    </script>
</head>
<body class="font-sans bg-gray-50">
    <?php
    $notificationItems = $notifications ?? [];
    $notificationCountValue = (int) ($notificationCount ?? count($notificationItems));
    $profileFirstName = trim((string) (session()->get('user_first_name') ?? ''));
    if ($profileFirstName === '') {
        $fallbackName = trim((string) (session()->get('user_name') ?? session()->get('user_full_name') ?? 'User'));
        $nameParts = preg_split('/\s+/', $fallbackName);
        $profileFirstName = $nameParts[0] ?? 'User';
    }
    $profileEmail = trim((string) (session()->get('user_email') ?? ''));
    $completedRentals = is_array($completedRentals ?? null) ? $completedRentals : [];
    $hasCompletedRentals = !empty($completedRentals);
    $activeBookings = is_array($activeBookings ?? null) ? $activeBookings : (!empty($booking) ? [$booking] : []);
    $selectedActiveBookingId = (int) ($selectedActiveBookingId ?? ($booking['id'] ?? 0));
    ?>
    <!-- Navigation -->
    <nav class="fixed top-0 w-full bg-bright-snow shadow-lg z-50">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-3">
                <div class="flex items-center space-x-2">
                    <div class="w-10 h-10 rounded-lg flex items-center justify-center overflow-hidden">
                        <img src="<?= base_url('Images/LOGO_PAD_RENTAL.jpg') ?>" alt="Vista Living Logo" class="w-full h-full object-contain">
                    </div>
                    <h1 class="text-xl font-bold bg-gradient-to-br from-steel-blue to-aqua bg-clip-text text-transparent">Vista Living</h1>
                </div>
                
                <div class="flex items-center space-x-6 mr-16">
                    <div class="hidden md:flex space-x-6">
                        <a href="<?= site_url('customer/home') ?>" class="nav-link text-steel-blue hover:text-aqua font-medium text-lg">Home</a>
                        <a href="<?= site_url('customer/pads') ?>" class="nav-link text-steel-blue hover:text-aqua font-medium text-lg">Our Pads</a>
                        <a href="<?= base_url('customer/schedule') ?>" class="nav-link text-steel-blue hover:text-aqua font-medium text-lg">Schedule</a>
                        <a href="<?= site_url('customer/rents') ?>" class="nav-link text-steel-blue hover:text-aqua font-medium text-lg">Bookings</a>
                        <a href="<?= base_url('customer/fees') ?>" class="nav-link text-steel-blue hover:text-aqua font-medium text-lg active">Rent</a>
                    </div>
                    
                    <div class="flex items-center space-x-8">
                        <div class="relative dropdown-trigger">
                            <a href="javascript:void(0)" onclick="toggleDropdown('notificationDropdown')" class="text-steel-blue hover:text-aqua transition-colors duration-300 relative">
                                <i class="fas fa-bell text-xl"></i>
                                <?php if ($notificationCountValue > 0): ?>
                                    <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-5 min-w-[20px] px-1 flex items-center justify-center"><?= esc((string) min($notificationCountValue, 99)) ?></span>
                                <?php endif; ?>
                            </a>
                            <div id="notificationDropdown" class="dropdown">
                                <div class="p-4 border-b border-gray-200">
                                    <h3 class="font-semibold text-steel-blue">Notifications</h3>
                                </div>
                                <div class="max-h-80 overflow-y-auto">
                                    <?php if (!empty($notificationItems)): ?>
                                        <?php foreach (array_slice($notificationItems, 0, 8) as $item): ?>
                                            <?php
                                            $type = strtolower((string)($item['type'] ?? 'info'));
                                            $titleClass = 'text-steel-blue';
                                            if ($type === 'danger') {
                                                $titleClass = 'text-red-600';
                                            } elseif ($type === 'warning') {
                                                $titleClass = 'text-amber-600';
                                            } elseif ($type === 'success') {
                                                $titleClass = 'text-green-600';
                                            }
                                            ?>
                                            <a href="<?= !empty($item['id']) ? site_url('customer/notifications/open/' . (int) $item['id']) : site_url('customer/notifications') ?>" class="block p-4 border-b border-gray-100 hover:bg-frozen-lake cursor-pointer">
                                                <p class="text-sm font-medium <?= $titleClass ?>"><?= esc($item['title'] ?? 'Notification') ?></p>
                                                <p class="text-xs text-gray-500 mt-1"><?= esc($item['message'] ?? '') ?></p>
                                                <p class="text-xs text-aqua mt-1"><?= !empty($item['date']) ? date('M d, Y g:i A', strtotime((string)$item['date'])) : 'N/A' ?></p>
                                            </a>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <div class="p-4 text-center text-gray-500 text-sm">
                                            <i class="fas fa-bell-slash mr-1"></i>No notifications yet.
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="p-3 text-center border-t border-gray-200">
                                    <a href="<?= site_url('customer/notifications') ?>" class="text-sm text-aqua hover:underline">View all notifications</a>
                                </div>
                            </div>
                        </div>
                        <div class="relative dropdown-trigger">
                            <a href="javascript:void(0)" onclick="toggleDropdown('profileDropdown')" class="text-steel-blue hover:text-aqua transition-colors duration-300 flex items-center space-x-2">
                                <i class="fas fa-user-circle text-2xl"></i>
                                <span class="font-medium"><?= esc($profileFirstName) ?></span>
                                <i class="fas fa-chevron-down text-sm"></i>
                            </a>
                            <div id="profileDropdown" class="dropdown">
                                <div class="p-4 border-b border-gray-200">
                                    <p class="font-semibold text-steel-blue"><?= esc($profileFirstName) ?></p>
                                    <p class="text-sm text-gray-500"><?= esc($profileEmail !== '' ? $profileEmail : 'No email set') ?></p>
                                </div>
                                <div class="py-2">
                                    <a href="<?= site_url('tenants/profile') ?>" class="block px-4 py-2 text-sm text-steel-blue hover:bg-frozen-lake">
                                        <i class="fas fa-user mr-2"></i>My Profile
                                    </a>
                                    <a href="<?= site_url('customer/pin') ?>" class="block px-4 py-2 text-sm text-steel-blue hover:bg-frozen-lake">
                                        <i class="fas fa-key mr-2"></i>PIN
                                    </a>
                                    <hr class="my-2">
                                    <a href="<?= site_url('auth/logout') ?>" class="block px-4 py-2 text-sm text-red-500 hover:bg-frozen-lake">
                                        <i class="fas fa-sign-out-alt mr-2"></i>Logout
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mx-auto px-4 pt-24 pb-12">
        <div class="max-w-6xl mx-auto">
            <!-- Page Header -->
            <div class="mb-8">
                <h1 class="text-4xl font-bold text-steel-blue mb-2">My Monthly </h1>
                <p class="text-ash-grey">View your payment schedule and track your monthly rental payments</p>
            </div>

            <!-- Flash Messages -->
            <?php if (session()->getFlashdata('success')): ?>
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg mb-6 shadow-md flex items-center">
                    <i class="fas fa-check-circle text-2xl mr-3"></i>
                    <div>
                        <p class="font-semibold"><?= session()->getFlashdata('success') ?></p>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-6 shadow-md flex items-center">
                    <i class="fas fa-exclamation-triangle text-2xl mr-3"></i>
                    <div>
                        <p class="font-semibold"><?= session()->getFlashdata('error') ?></p>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Merged Rent Section (Booking History + Status) -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden mb-8">
                <div class="p-6 bg-gradient-to-r from-steel-blue to-aqua">
                    <h2 class="text-2xl font-bold text-white">
                        <i class="fas fa-home mr-2"></i>Rent Requests and Status
                    </h2>
                    <p class="text-white/80 text-sm mt-1">This section combines your previous Rent and Fees navigation into one page.</p>
                </div>

                <?php if (empty($bookings)): ?>
                    <div class="p-10 text-center">
                        <div class="inline-block p-4 bg-frozen-lake rounded-full mb-3">
                            <i class="fas fa-inbox text-4xl text-steel-blue"></i>
                        </div>
                        <h3 class="text-xl font-bold text-steel-blue mb-2">No Rent Requests Yet</h3>
                        <p class="text-ash-grey mb-5">You have not submitted any rent request yet.</p>
                        <a href="<?= base_url('customer/rents') ?>" class="inline-block bg-gradient-to-r from-steel-blue to-aqua text-white px-6 py-2 rounded-lg font-semibold hover:shadow-lg transition">
                            <i class="fas fa-plus mr-2"></i>Make a Booking
                        </a>
                    </div>
                <?php else: ?>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50 border-b border-gray-200">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Reference</th>
                                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pad</th>
                                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Period</th>
                                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Booking Submitted</th>
                                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type / Payment</th>
                                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <?php foreach ($bookings as $bookingItem): ?>
                                    <?php
                                        $bookingStatus = strtolower((string)($bookingItem['status'] ?? 'pending'));
                                        $rawPaymentMethod = strtolower(trim((string)($bookingItem['payment_method'] ?? '')));
                                        $paymentLabel = match ($rawPaymentMethod) {
                                            'gcash' => 'GCash',
                                            'paymaya' => 'PayMaya',
                                            'cash' => 'Cash',
                                            'pay-arrival' => 'Pay on Arrival',
                                            'renewal' => 'Contract Renewal',
                                            default => ucfirst(str_replace('-', ' ', (string)($bookingItem['payment_method'] ?? 'N/A'))),
                                        };
                                        $statusClass = 'bg-gray-100 text-gray-700';
                                        if (in_array($bookingStatus, ['approved', 'confirmed'], true)) {
                                            $statusClass = 'bg-green-100 text-green-700';
                                        } elseif ($bookingStatus === 'pending' || $bookingStatus === '') {
                                            $statusClass = 'bg-yellow-100 text-yellow-700';
                                        } elseif ($bookingStatus === 'rejected') {
                                            $statusClass = 'bg-red-100 text-red-700';
                                        } elseif ($bookingStatus === 'payment_verification') {
                                            $statusClass = 'bg-blue-100 text-blue-700';
                                        }
                                    ?>
                                    <tr class="hover:bg-gray-50 transition">
                                        <td class="px-6 py-4 text-sm font-semibold text-steel-blue">#<?= str_pad((int)$bookingItem['id'], 6, '0', STR_PAD_LEFT) ?></td>
                                        <td class="px-6 py-4 text-sm font-semibold text-gray-800">Pad <?= esc($bookingItem['pad_id']) ?></td>
                                        <td class="px-6 py-4 text-sm text-gray-700">
                                            <?= date('M d, Y', strtotime($bookingItem['rent_start_date'])) ?> -
                                            <?= date('M d, Y', strtotime($bookingItem['rent_end_date'])) ?>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-700">
                                            <?= !empty($bookingItem['created_at']) ? date('M d, Y', strtotime($bookingItem['created_at'])) : 'N/A' ?>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-700">
                                            <span><?= esc($paymentLabel) ?></span>
                                            <?php if ($rawPaymentMethod === 'renewal'): ?>
                                                <p class="text-xs text-gray-500 mt-0.5">Extension Request</p>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full <?= $statusClass ?>">
                                                <?= esc(ucfirst($bookingStatus === '' ? 'pending' : $bookingStatus)) ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-sm">
                                            <?php if ($bookingStatus === 'rejected'): ?>
                                                <a href="<?= site_url('customer/rents') ?>" class="inline-flex items-center px-3 py-1.5 rounded-lg bg-red-50 text-red-700 hover:bg-red-100 font-semibold transition">
                                                    <i class="fas fa-redo mr-2"></i>Try Rent Again
                                                </a>
                                            <?php else: ?>
                                                <span class="text-gray-400">--</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>

            <?php if (!empty($activeBookings)): ?>
                <div class="bg-white rounded-2xl shadow-lg p-6 mb-8">
                    <div class="flex items-center justify-between flex-wrap gap-3 mb-4">
                        <h3 class="text-lg font-bold text-steel-blue">
                            <i class="fas fa-layer-group mr-2"></i>My Active Rented Pads
                        </h3>
                        <p class="text-xs text-gray-500">Click a pad to view its rental summary and payment schedule.</p>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <?php foreach ($activeBookings as $activeBookingItem): ?>
                            <?php
                                $activeBookingItemId = (int) ($activeBookingItem['id'] ?? 0);
                                $isActiveBookingSelected = $activeBookingItemId > 0 && $activeBookingItemId === $selectedActiveBookingId;
                                $activeBookingLink = site_url('customer/fees') . '?booking_id=' . $activeBookingItemId;
                                $activeBookingStart = !empty($activeBookingItem['rent_start_date'])
                                    ? date('M d, Y', strtotime((string) $activeBookingItem['rent_start_date']))
                                    : 'N/A';
                                $activeBookingEnd = !empty($activeBookingItem['rent_end_date'])
                                    ? date('M d, Y', strtotime((string) $activeBookingItem['rent_end_date']))
                                    : 'N/A';
                            ?>
                            <a href="<?= $activeBookingLink ?>"
                               class="rounded-xl border px-4 py-3 transition <?= $isActiveBookingSelected ? 'border-steel-blue bg-frozen-lake text-steel-blue shadow-sm' : 'border-gray-200 bg-white text-gray-700 hover:border-steel-blue/40 hover:bg-frozen-lake/40' ?>">
                                <p class="text-xs uppercase tracking-wide font-semibold opacity-80">Pad <?= esc($activeBookingItem['pad_id'] ?? '-') ?></p>
                                <p class="text-sm font-bold mt-1">#<?= str_pad($activeBookingItemId, 6, '0', STR_PAD_LEFT) ?></p>
                                <p class="text-xs mt-1 opacity-80"><?= esc($activeBookingStart) ?> - <?= esc($activeBookingEnd) ?></p>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (!$booking): ?>
                <!-- No Active Rental -->
                <div class="bg-white rounded-2xl shadow-lg p-12 text-center">
                    <div class="inline-block p-6 bg-frozen-lake rounded-full mb-4">
                        <i class="fas fa-file-invoice-dollar text-6xl text-steel-blue"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-steel-blue mb-2"><?= $hasCompletedRentals ? 'No Active Rental Right Now' : 'No Active Rental' ?></h3>
                    <p class="text-ash-grey mb-6">
                        <?php if ($hasCompletedRentals): ?>
                            Your contract is already completed. You can still view your Rental Summary and Payment Schedule in the Completed Rental Records section below.
                        <?php else: ?>
                            You don't have any approved rentals yet. Once your booking is approved, your payment schedule will appear here.
                        <?php endif; ?>
                    </p>
                    <?php if ($hasCompletedRentals): ?>
                        <a href="#completed-rentals-archive" class="inline-block bg-gradient-to-r from-slate-700 to-slate-500 text-white px-8 py-3 rounded-lg font-bold hover:shadow-xl transition">
                            <i class="fas fa-archive mr-2"></i> View Completed Rental Records
                        </a>
                    <?php else: ?>
                        <a href="<?= base_url('customer/rents') ?>" class="inline-block bg-gradient-to-r from-steel-blue to-aqua text-white px-8 py-3 rounded-lg font-bold hover:shadow-xl transition">
                            <i class="fas fa-arrow-left mr-2"></i> Go to Bookings
                        </a>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <?php
                    $isRenewalScheduleFlag = !empty($isRenewalSchedule);

                    if (!$isRenewalScheduleFlag && !empty($bookings) && !empty($booking)) {
                        $activeBookingId = (int) ($booking['id'] ?? 0);
                        $activePadId = trim((string) ($booking['pad_id'] ?? ''));

                        foreach ($bookings as $bookingItem) {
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

                            $isRenewalScheduleFlag = true;
                            break;
                        }
                    }
                ?>
                <!-- Rental Summary Card -->
                <div id="rentalSummaryCard"
                     onclick="toggleRentalDetails(event)"
                     class="bg-gradient-to-r from-steel-blue to-aqua rounded-2xl shadow-xl p-8 mb-4 text-white cursor-pointer select-none">
                    <div class="flex items-center justify-between mb-5 border-b border-white/20 pb-4">
                        <div>
                            <p class="text-xs uppercase tracking-wider opacity-80">Rental Summary</p>
                            <p class="text-sm opacity-90">Click to show payment details</p>
                        </div>
                        <div class="flex items-center gap-2 text-sm font-semibold">
                            <span id="rentalSummaryToggleText">Show Details</span>
                            <i id="rentalSummaryChevron" class="fas fa-chevron-down transition-transform duration-200"></i>
                        </div>
                    </div>
                    <div class="grid md:grid-cols-6 gap-6">
                        <div>
                            <p class="text-sm opacity-80 mb-1">Pad Number</p>
                            <p class="text-2xl font-bold">Pad <?= esc($booking['pad_id']) ?></p>
                        </div>
                        <div>
                            <p class="text-sm opacity-80 mb-1">Assigned Caretaker</p>
                            <?php if (!empty($assignedCaretaker['isAssigned'])): ?>
                                <p class="text-lg font-bold leading-tight"><?= esc($assignedCaretaker['name'] ?? 'N/A') ?></p>
                                <?php if (!empty($assignedCaretaker['contact'])): ?>
                                    <p class="text-xs opacity-80 mt-1"><i class="fas fa-phone mr-1"></i><?= esc($assignedCaretaker['contact']) ?></p>
                                <?php elseif (!empty($assignedCaretaker['email'])): ?>
                                    <p class="text-xs opacity-80 mt-1"><i class="fas fa-envelope mr-1"></i><?= esc($assignedCaretaker['email']) ?></p>
                                <?php else: ?>
                                    <p class="text-xs opacity-70 mt-1">Contact unavailable</p>
                                <?php endif; ?>
                            <?php else: ?>
                                <p class="text-lg font-semibold">Not assigned yet</p>
                                <p class="text-xs opacity-70 mt-1">Please contact admin</p>
                            <?php endif; ?>
                        </div>
                        <div>
                            <p class="text-sm opacity-80 mb-1">Booking Reference</p>
                            <p class="text-2xl font-bold">#<?= str_pad($booking['id'], 6, '0', STR_PAD_LEFT) ?></p>
                        </div>
                        <div>
                            <p class="text-sm opacity-80 mb-1">Monthly Rent</p>
                            <p class="text-2xl font-bold">₱<?= number_format($booking['monthly_rent'], 2) ?></p>
                        </div>
                        <div>
                            <p class="text-sm opacity-80 mb-1">Security Deposit</p>
                            <p class="text-2xl font-bold">₱<?= number_format($booking['deposit_amount'] ?? 0, 2) ?></p>
                            <p class="text-xs opacity-70 mt-1">Due on Move-in</p>
                        </div>
                        <div>
                            <p class="text-sm opacity-80 mb-1">Rental Period</p>
                            <p class="text-lg font-semibold"><?= date('M d, Y', strtotime($booking['rent_start_date'])) ?></p>
                            <p class="text-sm opacity-80">to</p>
                            <p class="text-lg font-semibold"><?= date('M d, Y', strtotime($booking['rent_end_date'])) ?></p>
                        </div>
                    </div>
                    <?php
                        $daysToExpiryValue = isset($daysToExpiry) && $daysToExpiry !== null
                            ? (int) $daysToExpiry
                            : (int) floor((strtotime($booking['rent_end_date']) - strtotime('today')) / 86400);
                        $isRenewalWindow = !empty($isInRenewalWindow) || $daysToExpiryValue <= 90;
                        $canRenewNow = !empty($canRequestRenewal);
                        $renewalWarningText = trim((string)($renewalWarningMessage ?? ''));

                        if ($isRenewalWindow):
                    ?>
                    <div class="mt-6 pt-6 border-t border-white/30 flex items-center justify-between gap-4 flex-wrap">
                        <div>
                            <?php if ($daysToExpiryValue < 0): ?>
                                <p class="text-sm font-bold opacity-95"><i class="fas fa-exclamation-triangle mr-1"></i>Your contract has expired</p>
                                <p class="text-xs opacity-70 mt-0.5">Renew now to keep your rental active</p>
                            <?php elseif ($daysToExpiryValue <= 7): ?>
                                <p class="text-sm font-bold opacity-95"><i class="fas fa-exclamation-circle mr-1"></i>Contract expires in <?= $daysToExpiryValue ?> day<?= $daysToExpiryValue !== 1 ? 's' : '' ?></p>
                                <p class="text-xs opacity-70 mt-0.5">Renew now to avoid interruption</p>
                            <?php else: ?>
                                <p class="text-sm font-semibold opacity-90"><i class="fas fa-clock mr-1"></i>Contract ending <?= date('M d, Y', strtotime($booking['rent_end_date'])) ?></p>
                                <p class="text-xs opacity-70 mt-0.5">Renew before it expires to continue your rental</p>
                            <?php endif; ?>
                        </div>
                        <?php if (!empty($pendingRenewal)): ?>
                            <div class="flex items-center gap-2 bg-white/20 text-white border border-white/40 px-5 py-2.5 rounded-xl text-sm font-semibold shrink-0">
                                <i class="fas fa-hourglass-half animate-pulse mr-1"></i>Renewal Pending Approval
                            </div>
                        <?php elseif ($canRenewNow): ?>
                            <button onclick="event.stopPropagation(); openRenewModal()" class="bg-white text-steel-blue px-6 py-2.5 rounded-xl font-bold text-sm hover:bg-frozen-lake transition shadow-sm shrink-0">
                                <i class="fas fa-redo mr-2"></i>Renew Contract
                            </button>
                        <?php elseif ($renewalWarningText !== ''): ?>
                            <div class="flex items-center gap-2 bg-red-500/20 text-white border border-red-200/50 px-5 py-2.5 rounded-xl text-sm font-semibold shrink-0">
                                <i class="fas fa-exclamation-triangle mr-1"></i><?= esc($renewalWarningText) ?>
                            </div>
                        <?php else: ?>
                            <div class="flex items-center gap-2 bg-white/20 text-white border border-white/40 px-5 py-2.5 rounded-xl text-sm font-semibold shrink-0">
                                <i class="fas fa-info-circle mr-1"></i>Renewal is not available yet
                            </div>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                </div>

                <div id="rentalDetailsPanel" class="hidden">

                <?php
                    $bookingAmountPaid   = (float)($booking['amount_paid'] ?? 0);
                    $bookingMonthlyRent  = (float)($booking['monthly_rent'] ?? 0);
                    $bookingDeposit      = (float)($booking['deposit_amount'] ?? 0);
                    $bookingLastPaid     = $booking['last_payment_date'] ?? null;
                    $bookingLastPaidMonth = $bookingLastPaid ? date('Y-m', strtotime($bookingLastPaid)) : null;
                    $bookingPaymentMethodNormalized = strtolower(trim((string)($booking['payment_method'] ?? '')));
                    $isCashAwaitingBooking = in_array($bookingPaymentMethodNormalized, ['cash', 'pay-arrival', 'pay on arrival'], true);
                    $firstScheduleMonthNumber = !empty($schedules)
                        ? (int) ($schedules[0]['month_number'] ?? 0)
                        : null;

                    // Infer paid amount per schedule from booking-level payment data.
                    // Move-in schedule (month 0 or legacy first-month equivalent) can be settled by rent + deposit.
                    $getPaidAmountForSchedule = function(array $schedule) use ($bookingAmountPaid, $bookingDeposit, $bookingLastPaidMonth, $firstScheduleMonthNumber): float {
                        $scheduleMonthNumber = (int) ($schedule['month_number'] ?? 0);
                        $isMoveInEquivalent = $firstScheduleMonthNumber !== null
                            && $scheduleMonthNumber === (int) $firstScheduleMonthNumber;
                        $dueMonth = date('Y-m', strtotime($schedule['due_date']));
                        if ($bookingLastPaidMonth !== $dueMonth) {
                            return 0.0;
                        }

                        $paidAmount = $bookingAmountPaid;
                        if ($isMoveInEquivalent) {
                            $paidAmount += $bookingDeposit;
                        }

                        return max(0.0, $paidAmount);
                    };

                    // Find next unpaid/non-pending schedule for the "Next Payment Due" notice
                    $nextDue = null;
                    foreach ($schedules as $s) {
                        $scheduleAmount = (float)($s['amount'] ?? 0);
                        $paidForSchedule = $getPaidAmountForSchedule($s);
                        $isInferredPaid = $paidForSchedule >= $scheduleAmount;

                        if ($s['status'] !== 'paid' && $s['status'] !== 'pending_verification' && !$isInferredPaid) {
                            $nextDue = $s;
                            break;
                        }
                    }
                    if ($nextDue):
                        $nextDueAmount    = (float)$nextDue['amount'];
                        $nextDueMonthNum  = (int)$nextDue['month_number'];
                        $nextDueDateMonth = date('Y-m', strtotime($nextDue['due_date']));
                        $nextDuePaidAmount = $getPaidAmountForSchedule($nextDue);
                        $nextDueIsMoveInEquivalent = $firstScheduleMonthNumber !== null
                            && $nextDueMonthNum === (int) $firstScheduleMonthNumber;
                        $nextDueMonthLabel = $nextDueIsMoveInEquivalent
                            ? 'Move-in Payment'
                            : date('F Y', strtotime($nextDue['due_date']));
                        $nextDueDueDateFormatted = date('F d, Y', strtotime($nextDue['due_date']));
                        $nextDueIsPartial = $nextDueIsMoveInEquivalent
                            && $nextDuePaidAmount > 0
                            && $nextDuePaidAmount < $nextDueAmount
                            && $bookingLastPaidMonth === $nextDueDateMonth;
                        $nextDueBalance   = $nextDueIsPartial ? ($nextDueAmount - $nextDuePaidAmount) : $nextDueAmount;
                        $nextDueIsMoveIn  = $nextDueIsMoveInEquivalent && $bookingDeposit > 0;
                ?>
                <div id="next-payment-card" class="bg-gradient-to-r from-yellow-50 to-amber-50 border-l-4 border-yellow-400 rounded-2xl p-6 mb-6 shadow-sm">
                    <div class="flex items-start justify-between flex-wrap gap-4">
                        <div>
                            <p class="text-sm font-semibold text-yellow-700 uppercase tracking-wider mb-1">
                                <i class="fas fa-bell mr-2"></i>Next Payment Due
                            </p>
                            <p class="text-3xl font-bold text-yellow-900">
                                ₱<?= number_format($nextDueBalance, 2) ?>
                            </p>
                            <?php if ($nextDueIsMoveIn): ?>
                                <p class="text-sm text-yellow-700 mt-1">
                                    <i class="fas fa-info-circle mr-1"></i>Rent ₱<?= number_format($bookingMonthlyRent, 2) ?> + Security Deposit ₱<?= number_format($bookingDeposit, 2) ?>
                                </p>
                            <?php elseif ($nextDueIsPartial): ?>
                                <p class="text-sm text-orange-600 mt-1">
                                    <i class="fas fa-exclamation-circle mr-1"></i>Remaining balance — ₱<?= number_format($nextDuePaidAmount, 2) ?> already paid
                                </p>
                            <?php else: ?>
                                <p class="text-sm text-yellow-700 mt-1">
                                    <i class="fas fa-home mr-1"></i>Monthly Rent — Month <?= $nextDueMonthNum ?>
                                </p>
                            <?php endif; ?>
                        </div>
                        <div class="text-right">
                            <p class="text-xs text-yellow-600 uppercase tracking-wider">Due Date</p>
                            <p class="text-lg font-bold text-yellow-900"><?= date('F d, Y', strtotime($nextDue['due_date'])) ?></p>
                            <p class="text-xs text-yellow-600 mt-1">
                                <?= $nextDueIsMoveIn ? 'Move-in Payment' : ('Month ' . $nextDueMonthNum . ' of ' . count($schedules)) ?>
                            </p>
                            <button id="next-pay-now-btn" onclick="openSubmitPaymentModal(<?= (int)$nextDue['id'] ?>, '<?= esc($nextDueMonthLabel, 'js') ?>', '<?= esc($nextDueDueDateFormatted, 'js') ?>', '<?= number_format($nextDueBalance, 2, '.', '') ?>')"
                                    class="mt-3 inline-flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition shadow-sm">
                                <i class="fas fa-credit-card"></i> Pay Now
                            </button>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <?php
                    $advanceOptions = [];
                    foreach ($schedules as $i => $s) {
                        $scheduleAmount = (float)($s['amount'] ?? 0);
                        $paidForSchedule = $getPaidAmountForSchedule($s);
                        $isInferredPaid = $paidForSchedule >= $scheduleAmount;

                        if (in_array($s['status'], ['paid', 'pending_verification'], true) || $isInferredPaid) {
                            continue;
                        }

                        $dueMonth = date('Y-m', strtotime($s['due_date']));
                        $isMoveInEquivalentSchedule = $firstScheduleMonthNumber !== null
                            && (int) ($s['month_number'] ?? 0) === (int) $firstScheduleMonthNumber;
                        $isPartialForSchedule = $isMoveInEquivalentSchedule
                            && $paidForSchedule > 0
                            && $paidForSchedule < $scheduleAmount
                            && $bookingLastPaidMonth === $dueMonth
                            && $s['status'] !== 'paid';

                        $firstAmount = $isPartialForSchedule
                            ? max(0, $scheduleAmount - $paidForSchedule)
                            : $scheduleAmount;

                        $amounts = [$firstAmount];
                        $monthLabels = [date('F Y', strtotime((string)($s['due_date'] ?? 'now')))];
                        if (!$isPartialForSchedule) {
                            for ($j = $i + 1; $j < count($schedules); $j++) {
                                $next = $schedules[$j];
                                if (in_array($next['status'], ['paid', 'pending_verification'], true)) {
                                    break;
                                }
                                $amounts[] = (float)$next['amount'];
                                $monthLabels[] = date('F Y', strtotime((string)($next['due_date'] ?? 'now')));
                            }
                        }

                        $advanceOptions[$s['id']] = [
                            'max_months' => count($amounts),
                            'amounts' => $amounts,
                            'month_labels' => $monthLabels,
                            'is_partial' => $isPartialForSchedule,
                        ];
                    }
                ?>

                <?php
                    $moveInSchedule = null;
                    $regularSchedules = [];
                    foreach ($schedules as $scheduleRow) {
                        $scheduleMonthNumber = (int) ($scheduleRow['month_number'] ?? 0);
                        $isMoveInEquivalentSchedule = $firstScheduleMonthNumber !== null
                            && $scheduleMonthNumber === (int) $firstScheduleMonthNumber;

                        if ($isMoveInEquivalentSchedule && $moveInSchedule === null) {
                            $moveInSchedule = $scheduleRow;
                            continue;
                        }

                        $regularSchedules[] = $scheduleRow;
                    }
                ?>

                <!-- Payment Schedule Table -->
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                    <div class="p-6 bg-gradient-to-r from-steel-blue to-aqua">
                        <div class="flex items-center justify-between gap-3 flex-wrap">
                            <h2 class="text-2xl font-bold text-white">
                                <i class="fas fa-calendar-check mr-2"></i>
                                Payment Schedule
                                <?php if ($isRenewalScheduleFlag): ?>
                                    <span class="ml-2 inline-flex items-center gap-1 px-3 py-1 rounded-full bg-amber-200 text-amber-900 text-sm font-extrabold align-middle uppercase tracking-wide">
                                        <i class="fas fa-redo"></i>
                                        Renewal Term
                                    </span>
                                <?php endif; ?>
                            </h2>
                            <?php if ($isRenewalScheduleFlag): ?>
                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-white/20 text-white text-xs font-semibold border border-white/40 uppercase tracking-wide">
                                    <i class="fas fa-redo"></i>
                                    Renewal
                                </span>
                            <?php endif; ?>
                        </div>
                        <?php if ($isRenewalScheduleFlag): ?>
                            <p class="text-white/85 text-xs mt-2">This payment schedule includes your approved renewal term.</p>
                        <?php endif; ?>
                    </div>

                    <?php if (!empty($moveInSchedule)): ?>
                        <?php
                            $moveInDueDateFormatted = date('F d, Y', strtotime($moveInSchedule['due_date']));
                            $moveInDueDateStr = (string)($moveInSchedule['due_date'] ?? '');
                            $moveInDueDateMonth = $moveInDueDateStr !== '' ? date('Y-m', strtotime($moveInDueDateStr)) : '';
                            $todayDate = date('Y-m-d');
                            $todayMonth = date('Y-m');

                            $moveInAmount = (float)($moveInSchedule['amount'] ?? 0);
                            $moveInPaidAmount = $getPaidAmountForSchedule($moveInSchedule);
                            $isMoveInPaidFromBooking = $moveInPaidAmount >= $moveInAmount
                                && ($moveInSchedule['status'] ?? '') !== 'paid';
                            $isMoveInPartial = $moveInPaidAmount > 0
                                && $moveInPaidAmount < $moveInAmount
                                && $bookingLastPaidMonth === $moveInDueDateMonth
                                && ($moveInSchedule['status'] ?? '') !== 'paid';
                            $moveInPartialBalance = $moveInAmount - $moveInPaidAmount;
                            $isMoveInPaid = ($moveInSchedule['status'] ?? '') === 'paid' || $isMoveInPaidFromBooking;

                            if ($isMoveInPaid) {
                                $moveInDisplayStatus = 'Paid';
                                $moveInStatusColor = 'bg-green-100 text-green-700';
                                $moveInStatusIcon = 'fas fa-check-circle';
                                if (!empty($moveInSchedule['payment_date'])) {
                                    $moveInDaysInfo = 'Paid on ' . date('M d, Y', strtotime($moveInSchedule['payment_date']));
                                } elseif (!empty($bookingLastPaid)) {
                                    $moveInDaysInfo = 'Paid on ' . date('M d, Y', strtotime($bookingLastPaid));
                                } else {
                                    $moveInDaysInfo = 'Paid';
                                }
                            } elseif (($moveInSchedule['status'] ?? '') === 'pending_verification') {
                                $moveInDisplayStatus = 'Pending Verification';
                                $moveInStatusColor = 'bg-blue-100 text-blue-700';
                                $moveInStatusIcon = 'fas fa-hourglass-half';
                                $moveInSubmittedOn = !empty($moveInSchedule['payment_date']) ? date('M d, Y \a\t g:i A', strtotime($moveInSchedule['payment_date'])) : null;
                                $moveInDaysInfo = $moveInSubmittedOn ? 'Submitted ' . $moveInSubmittedOn : 'Waiting for admin confirmation';
                            } elseif ($isMoveInPartial) {
                                $moveInDisplayStatus = 'Partial';
                                $moveInStatusColor = 'bg-orange-100 text-orange-700';
                                $moveInStatusIcon = 'fas fa-exclamation-circle';
                                $moveInDaysInfo = '₱' . number_format($moveInPaidAmount, 2) . ' paid - Balance: ₱' . number_format($moveInPartialBalance, 2);
                            } elseif ($moveInDueDateStr < $todayDate) {
                                $moveInDisplayStatus = 'Overdue';
                                $moveInStatusColor = 'bg-red-100 text-red-700';
                                $moveInStatusIcon = 'fas fa-exclamation-triangle';
                                $moveInDaysOverdue = floor((strtotime($todayDate) - strtotime($moveInDueDateStr)) / 86400);
                                $moveInDaysInfo = $moveInDaysOverdue . ' day(s) overdue';
                            } elseif ($moveInDueDateMonth === $todayMonth) {
                                $moveInDaysLeft = ceil((strtotime($moveInDueDateStr) - strtotime($todayDate)) / 86400);

                                if ($isCashAwaitingBooking) {
                                    $moveInDisplayStatus = 'Awaiting';
                                    $moveInStatusColor = 'bg-amber-100 text-amber-700';
                                    $moveInStatusIcon = 'fas fa-hourglass-half';
                                    $moveInDaysInfo = 'Awaiting payment - due in ' . $moveInDaysLeft . ' day(s)';
                                } else {
                                    $moveInDisplayStatus = 'Due This Month';
                                    $moveInStatusColor = 'bg-yellow-100 text-yellow-700';
                                    $moveInStatusIcon = 'fas fa-clock';
                                    $moveInDaysInfo = 'Due in ' . $moveInDaysLeft . ' day(s)';
                                }
                            } else {
                                $moveInDisplayStatus = 'Upcoming';
                                $moveInStatusColor = 'bg-blue-50 text-blue-600';
                                $moveInStatusIcon = 'fas fa-calendar-alt';
                                $moveInDaysLeft = ceil((strtotime($moveInDueDateStr) - strtotime($todayDate)) / 86400);
                                $moveInDaysInfo = 'Due in ' . $moveInDaysLeft . ' day(s)';
                            }

                            $moveInDetailPaymentDate = '';
                            if (!empty($moveInSchedule['payment_date'])) {
                                $moveInDetailPaymentDate = date('F d, Y', strtotime($moveInSchedule['payment_date']));
                            } elseif ($isMoveInPaidFromBooking && !empty($bookingLastPaid)) {
                                $moveInDetailPaymentDate = date('F d, Y', strtotime($bookingLastPaid));
                            }

                            $moveInRawMethod = (string)($moveInSchedule['payment_method'] ?? '');
                            if ($moveInRawMethod === '' && $isMoveInPaidFromBooking) {
                                $moveInRawMethod = (string)($booking['payment_method'] ?? '');
                            }
                            $moveInDetailPaymentMethod = match (strtolower($moveInRawMethod)) {
                                'gcash' => 'GCash',
                                'paymaya' => 'PayMaya',
                                'cash' => 'Cash',
                                'pay-arrival' => 'Pay on Arrival',
                                default => ($moveInRawMethod !== '' ? ucfirst(str_replace('-', ' ', $moveInRawMethod)) : 'N/A'),
                            };

                            $moveInDetailPaymentReference = trim((string)($moveInSchedule['payment_reference'] ?? ''));
                            if ($moveInDetailPaymentReference === '' && $isMoveInPaidFromBooking) {
                                $moveInDetailPaymentReference = trim((string)($booking['payment_reference'] ?? ''));
                            }

                            $moveInDetailNotes = trim((string)($moveInSchedule['notes'] ?? ''));
                            if ($moveInDetailNotes === '' && $isMoveInPaidFromBooking) {
                                $moveInDetailNotes = 'This payment was marked paid from booking payment records.';
                            }

                            $moveInDetailReceipt = trim((string)($moveInSchedule['payment_receipt'] ?? ''));
                            if ($moveInDetailReceipt === '' && $isMoveInPaidFromBooking) {
                                $moveInDetailReceipt = trim((string)($booking['payment_receipt'] ?? ''));
                            }
                            $moveInDetailReceiptFile = $moveInDetailReceipt !== '' ? basename($moveInDetailReceipt) : '';
                            $moveInDetailReceiptUrl = $moveInDetailReceipt !== ''
                                ? base_url('customer/receipts/' . $moveInDetailReceiptFile)
                                : '';

                            $moveInMonthLabel = 'Move-in Payment';
                        ?>
                        <div class="px-6 pt-6">
                            <div class="overflow-x-auto rounded-xl border border-steel-blue/20 bg-frozen-lake/60">
                                <table class="w-full min-w-[720px]">
                                    <thead>
                                        <tr class="text-left">
                                            <th class="px-6 pt-4 pb-2 text-xs font-semibold text-gray-500 uppercase tracking-wider">Month</th>
                                            <th class="px-6 pt-4 pb-2 text-xs font-semibold text-gray-500 uppercase tracking-wider">Amount</th>
                                            <th class="px-6 pt-4 pb-2 text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                                            <th class="px-6 pt-4 pb-2 text-xs font-semibold text-gray-500 uppercase tracking-wider">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr class="border-t border-steel-blue/10">
                                            <td class="px-6 py-4 align-top">
                                                <p class="text-sm font-bold text-steel-blue">Move-in Payment</p>
                                                <p class="text-xs text-gray-500">Upfront at Move-in</p>
                                                <p class="text-sm font-semibold text-gray-900 mt-1"><?= $moveInDueDateFormatted ?></p>
                                                <p class="text-xs text-gray-500"><?= esc($moveInDaysInfo) ?></p>
                                            </td>
                                            <td class="px-6 py-4 align-top">
                                                <p class="text-xl font-bold text-steel-blue">₱<?= $isMoveInPartial ? number_format($moveInPartialBalance, 2) : number_format((float)$moveInSchedule['amount'], 2) ?></p>
                                                <?php if ($bookingDeposit > 0 && !$isMoveInPaid && !$isMoveInPartial): ?>
                                                    <p class="text-xs text-gray-500 mt-0.5">Rent ₱<?= number_format($bookingMonthlyRent, 2) ?> + Deposit ₱<?= number_format($bookingDeposit, 2) ?></p>
                                                <?php endif; ?>
                                                <?php if ($isMoveInPartial): ?>
                                                    <p class="text-xs text-orange-600 font-semibold mt-0.5">Balance (₱<?= number_format($moveInAmount, 2) ?> total - ₱<?= number_format($moveInPaidAmount, 2) ?> paid)</p>
                                                <?php endif; ?>
                                            </td>
                                            <td class="px-6 py-4 align-top">
                                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full <?= $moveInStatusColor ?>">
                                                    <i class="<?= $moveInStatusIcon ?> mr-1"></i>
                                                    <?= esc($moveInDisplayStatus) ?>
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 align-top">
                                                <?php if (!$isMoveInPaid && ($moveInSchedule['status'] ?? '') !== 'pending_verification'): ?>
                                                    <?php $isMoveInNextPayable = !empty($nextDue) && (int)$nextDue['id'] === (int)$moveInSchedule['id']; ?>
                                                    <?php if ($isMoveInNextPayable): ?>
                                                        <span class="px-4 py-2 bg-green-50 text-green-700 rounded-lg text-xs font-semibold border border-green-200">
                                                            <i class="fas fa-arrow-up mr-1"></i> Use the Pay Now button above
                                                        </span>
                                                    <?php else: ?>
                                                        <span class="px-4 py-2 bg-gray-100 text-gray-500 rounded-lg text-xs font-semibold">
                                                            <i class="fas fa-arrow-up mr-1"></i> Pay from Next Payment
                                                        </span>
                                                    <?php endif; ?>
                                                <?php elseif (($moveInSchedule['status'] ?? '') === 'pending_verification'): ?>
                                                    <?php
                                                        $pvMethod = $moveInSchedule['payment_method'] ?? null;
                                                        $pvRef = $moveInSchedule['payment_reference'] ?? null;
                                                        $pvReceipt = $moveInSchedule['payment_receipt'] ?? null;
                                                        $pvSubmitted = !empty($moveInSchedule['payment_date']) ? date('M d, Y g:i A', strtotime($moveInSchedule['payment_date'])) : '';
                                                        $pvMethodLabel = match($pvMethod) {
                                                            'gcash'   => 'GCash',
                                                            'paymaya' => 'PayMaya',
                                                            default   => ucfirst($pvMethod ?? '—'),
                                                        };
                                                        $pvReceiptFile = $pvReceipt ? basename((string)$pvReceipt) : '';
                                                        $pvReceiptUrl = $pvReceiptFile !== '' ? base_url('customer/receipts/' . $pvReceiptFile) : '';
                                                    ?>
                                                    <button
                                                        type="button"
                                                        onclick="openPendingDetailsModal('<?= esc($moveInMonthLabel, 'js') ?>', '<?= esc($pvMethodLabel, 'js') ?>', '<?= esc($pvRef ?? '', 'js') ?>', '<?= esc($pvSubmitted, 'js') ?>', '<?= esc($pvReceiptUrl, 'js') ?>')"
                                                        class="inline-flex items-center gap-2 px-4 py-2 bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 rounded-lg text-sm font-semibold transition-all">
                                                        <i class="fas fa-hourglass-half"></i> Awaiting Verification
                                                    </button>
                                                <?php else: ?>
                                                    <button
                                                        onclick="viewPaymentDetails('<?= esc($moveInMonthLabel, 'js') ?>', '<?= esc($moveInDueDateFormatted, 'js') ?>', '<?= number_format((float)$moveInSchedule['amount'], 2, '.', '') ?>', '<?= esc($moveInDisplayStatus, 'js') ?>', '<?= esc($moveInDetailPaymentDate, 'js') ?>', '<?= esc($moveInDetailPaymentMethod, 'js') ?>', '<?= esc($moveInDetailPaymentReference, 'js') ?>', '<?= esc($moveInDetailNotes, 'js') ?>', '<?= esc($moveInDaysInfo, 'js') ?>', '<?= esc($moveInDetailReceiptUrl, 'js') ?>')"
                                                        class="px-4 py-2 bg-green-50 hover:bg-green-100 text-green-700 rounded-lg text-xs font-semibold border border-green-200 transition-all">
                                                        <i class="fas fa-eye mr-1"></i> View Details
                                                    </button>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        <div class="flex items-center gap-2">
                                            <span>Month</span>
                                            <?php if ($isRenewalScheduleFlag): ?>
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700 text-[10px] font-semibold tracking-wide normal-case">
                                                    <i class="fas fa-redo text-[9px]"></i>
                                                    Renewal
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    </th>
                                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Due Date</th>
                                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <?php if (empty($regularSchedules)): ?>
                                    <tr>
                                        <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                            <i class="fas fa-info-circle text-3xl mb-2"></i>
                                            <p>No monthly payment schedule available yet.</p>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php 
                                        $todayDate = date('Y-m-d');
                                        $todayMonth = date('Y-m');

                                        foreach ($regularSchedules as $schedule):
                                        $scheduleMonthNumber = (int)($schedule['month_number'] ?? 0);
                                        $isMoveInEquivalentSchedule = $firstScheduleMonthNumber !== null
                                            && $scheduleMonthNumber === (int) $firstScheduleMonthNumber;
                                        // Month label from due_date; first schedule is treated as move-in payment.
                                        $monthLabel = $isMoveInEquivalentSchedule
                                            ? 'Move-in Payment'
                                            : date('F Y', strtotime($schedule['due_date']));
                                        $dueDateFormatted = date('F d, Y', strtotime($schedule['due_date']));
                                        $dueDateStr = $schedule['due_date'];
                                        $dueDateMonth = date('Y-m', strtotime($dueDateStr));

                                        // Detect inferred paid/partial state from booking-level payment values.
                                        $scheduleFullAmount  = (float)$schedule['amount'];
                                        $paidForThisSchedule = $getPaidAmountForSchedule($schedule);
                                        $isThisMonthPaidFromBooking = $paidForThisSchedule >= $scheduleFullAmount
                                            && $schedule['status'] !== 'paid';
                                        $isThisMonthPartial = $isMoveInEquivalentSchedule
                                            && $paidForThisSchedule > 0
                                            && $paidForThisSchedule < $scheduleFullAmount
                                            && $bookingLastPaidMonth === $dueDateMonth
                                            && $schedule['status'] !== 'paid';
                                        $partialBalance = $scheduleFullAmount - $paidForThisSchedule;
                                        $isSchedulePaid = $schedule['status'] === 'paid' || $isThisMonthPaidFromBooking;

                                        // Determine display status
                                        if ($isSchedulePaid) {
                                            $displayStatus = 'Paid';
                                            $statusColor = 'bg-green-100 text-green-700';
                                            $statusIcon = 'fas fa-check-circle';
                                            if (!empty($schedule['payment_date'])) {
                                                $daysInfo = 'Paid on ' . date('M d, Y', strtotime($schedule['payment_date']));
                                            } elseif (!empty($bookingLastPaid)) {
                                                $daysInfo = 'Paid on ' . date('M d, Y', strtotime($bookingLastPaid));
                                            } else {
                                                $daysInfo = 'Paid';
                                            }
                                        } elseif ($schedule['status'] === 'pending_verification') {
                                            $displayStatus = 'Pending Verification';
                                            $statusColor = 'bg-blue-100 text-blue-700';
                                            $statusIcon = 'fas fa-hourglass-half';
                                            $submittedOn = !empty($schedule['payment_date']) ? date('M d, Y \a\t g:i A', strtotime($schedule['payment_date'])) : null;
                                            $daysInfo = $submittedOn ? 'Submitted ' . $submittedOn : 'Waiting for admin confirmation';
                                        } elseif ($isThisMonthPartial) {
                                            $displayStatus = 'Partial';
                                            $statusColor = 'bg-orange-100 text-orange-700';
                                            $statusIcon = 'fas fa-exclamation-circle';
                                            $daysInfo = '₱' . number_format($paidForThisSchedule, 2) . ' paid — Balance: ₱' . number_format($partialBalance, 2);
                                        } elseif ($dueDateStr < $todayDate) {
                                            $displayStatus = 'Overdue';
                                            $statusColor = 'bg-red-100 text-red-700';
                                            $statusIcon = 'fas fa-exclamation-triangle';
                                            $daysOverdue = floor((strtotime($todayDate) - strtotime($dueDateStr)) / 86400);
                                            $daysInfo = $daysOverdue . ' day(s) overdue';
                                        } elseif ($dueDateMonth === $todayMonth) {
                                            $daysLeft = ceil((strtotime($dueDateStr) - strtotime($todayDate)) / 86400);

                                            if ($isCashAwaitingBooking) {
                                                $displayStatus = 'Awaiting';
                                                $statusColor = 'bg-amber-100 text-amber-700';
                                                $statusIcon = 'fas fa-hourglass-half';
                                                $daysInfo = 'Awaiting payment - due in ' . $daysLeft . ' day(s)';
                                            } else {
                                                $displayStatus = 'Due This Month';
                                                $statusColor = 'bg-yellow-100 text-yellow-700';
                                                $statusIcon = 'fas fa-clock';
                                                $daysInfo = 'Due in ' . $daysLeft . ' day(s)';
                                            }
                                        } else {
                                            $displayStatus = 'Upcoming';
                                            $statusColor = 'bg-blue-50 text-blue-600';
                                            $statusIcon = 'fas fa-calendar-alt';
                                            $daysLeft = ceil((strtotime($dueDateStr) - strtotime($todayDate)) / 86400);
                                            $daysInfo = 'Due in ' . $daysLeft . ' day(s)';
                                        }
                                        // Amount for Pay Now button (balance if partial)
                                        $amountForPayNow = $isThisMonthPartial
                                            ? number_format($partialBalance, 2)
                                            : number_format($schedule['amount'], 2);

                                        // Details for paid modal action.
                                        $detailPaymentDate = '';
                                        if (!empty($schedule['payment_date'])) {
                                            $detailPaymentDate = date('F d, Y', strtotime($schedule['payment_date']));
                                        } elseif ($isThisMonthPaidFromBooking && !empty($bookingLastPaid)) {
                                            $detailPaymentDate = date('F d, Y', strtotime($bookingLastPaid));
                                        }

                                        $rawPaymentMethod = (string)($schedule['payment_method'] ?? '');
                                        if ($rawPaymentMethod === '' && $isThisMonthPaidFromBooking) {
                                            $rawPaymentMethod = (string)($booking['payment_method'] ?? '');
                                        }
                                        $detailPaymentMethod = match (strtolower($rawPaymentMethod)) {
                                            'gcash' => 'GCash',
                                            'paymaya' => 'PayMaya',
                                            'pay-arrival' => 'Pay on Arrival',
                                            default => ($rawPaymentMethod !== '' ? ucfirst(str_replace('-', ' ', $rawPaymentMethod)) : 'N/A'),
                                        };

                                        $detailPaymentReference = trim((string)($schedule['payment_reference'] ?? ''));
                                        if ($detailPaymentReference === '' && $isThisMonthPaidFromBooking) {
                                            $detailPaymentReference = trim((string)($booking['payment_reference'] ?? ''));
                                        }

                                        $detailNotes = trim((string)($schedule['notes'] ?? ''));
                                        if ($detailNotes === '' && $isThisMonthPaidFromBooking) {
                                            $detailNotes = 'This payment was marked paid from booking payment records.';
                                        }

                                        $detailReceipt = trim((string)($schedule['payment_receipt'] ?? ''));
                                        if ($detailReceipt === '' && $isThisMonthPaidFromBooking) {
                                            $detailReceipt = trim((string)($booking['payment_receipt'] ?? ''));
                                        }
                                        $detailReceiptFile = $detailReceipt !== '' ? basename($detailReceipt) : '';
                                        $detailReceiptUrl = $detailReceipt !== ''
                                            ? base_url('customer/receipts/' . $detailReceiptFile)
                                            : '';
                                    ?>
                                        <tr id="schedule-row-<?= (int)$schedule['id'] ?>" data-month-label="<?= esc($monthLabel, 'attr') ?>" class="hover:bg-gray-50 transition">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-bold text-gray-900"><?= esc($monthLabel) ?></div>
                                                <div class="text-xs text-gray-400">
                                                    <?= $isMoveInEquivalentSchedule ? 'Upfront at Move-in' : ('Month ' . $scheduleMonthNumber) ?>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-semibold text-gray-900"><?= $dueDateFormatted ?></div>
                                                <div class="text-xs text-gray-400"><?= esc($daysInfo) ?></div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-lg font-bold text-steel-blue">
                                                    ₱<?= $isThisMonthPartial ? number_format($partialBalance, 2) : number_format($schedule['amount'], 2) ?>
                                                </div>
                                                <?php if ($isMoveInEquivalentSchedule && $bookingDeposit > 0 && !$isSchedulePaid && !$isThisMonthPartial): ?>
                                                    <div class="text-xs text-gray-500 mt-0.5">Rent ₱<?= number_format($bookingMonthlyRent, 2) ?> + Deposit ₱<?= number_format($bookingDeposit, 2) ?></div>
                                                <?php endif; ?>
                                                <?php if ($isThisMonthPartial): ?>
                                                    <div class="text-xs text-orange-600 font-semibold mt-0.5">Balance (₱<?= number_format($scheduleFullAmount, 2) ?> total − ₱<?= number_format($paidForThisSchedule, 2) ?> paid)</div>
                                                <?php endif; ?>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span id="schedule-status-<?= (int)$schedule['id'] ?>" class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full <?= $statusColor ?>">
                                                    <i class="<?= $statusIcon ?> mr-1"></i>
                                                    <?= esc($displayStatus) ?>
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div id="schedule-action-<?= (int)$schedule['id'] ?>" class="flex gap-2">
                                                    <?php if (!$isSchedulePaid && $schedule['status'] !== 'pending_verification'): ?>
                                                        <?php $isNextPayable = !empty($nextDue) && (int)$nextDue['id'] === (int)$schedule['id']; ?>
                                                        <?php if ($isNextPayable): ?>
                                                            <span class="px-4 py-2 bg-green-50 text-green-700 rounded-lg text-xs font-semibold border border-green-200">
                                                                <i class="fas fa-arrow-up mr-1"></i> Use the Pay Now button above
                                                            </span>
                                                        <?php else: ?>
                                                            <span class="px-4 py-2 bg-gray-100 text-gray-500 rounded-lg text-xs font-semibold">
                                                                <i class="fas fa-arrow-up mr-1"></i> Pay from Next Payment
                                                            </span>
                                                        <?php endif; ?>
                                                    <?php elseif ($schedule['status'] === 'pending_verification'): ?>
                                                        <?php
                                                            $pvMethod    = $schedule['payment_method'] ?? null;
                                                            $pvRef       = $schedule['payment_reference'] ?? null;
                                                            $pvReceipt   = $schedule['payment_receipt'] ?? null;
                                                            $pvSubmitted = !empty($schedule['payment_date']) ? date('M d, Y g:i A', strtotime($schedule['payment_date'])) : '';
                                                            $pvMethodLabel = match($pvMethod) {
                                                                'gcash'   => 'GCash',
                                                                'paymaya' => 'PayMaya',
                                                                default   => ucfirst($pvMethod ?? '—'),
                                                            };
                                                            $pvReceiptFile = $pvReceipt ? basename((string)$pvReceipt) : '';
                                                            $pvReceiptUrl = $pvReceiptFile !== '' ? base_url('customer/receipts/' . $pvReceiptFile) : '';
                                                        ?>
                                                        <button
                                                            type="button"
                                                            onclick="openPendingDetailsModal('<?= esc($monthLabel, 'js') ?>', '<?= esc($pvMethodLabel, 'js') ?>', '<?= esc($pvRef ?? '', 'js') ?>', '<?= esc($pvSubmitted, 'js') ?>', '<?= esc($pvReceiptUrl, 'js') ?>')"
                                                            class="inline-flex items-center gap-2 px-4 py-2 bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 rounded-lg text-sm font-semibold transition-all">
                                                            <i class="fas fa-hourglass-half"></i> Awaiting Verification
                                                        </button>
                                                    <?php else: ?>
                                                        <button
                                                            onclick="viewPaymentDetails('<?= esc($monthLabel, 'js') ?>', '<?= esc($dueDateFormatted, 'js') ?>', '<?= number_format((float)$schedule['amount'], 2, '.', '') ?>', '<?= esc($displayStatus, 'js') ?>', '<?= esc($detailPaymentDate, 'js') ?>', '<?= esc($detailPaymentMethod, 'js') ?>', '<?= esc($detailPaymentReference, 'js') ?>', '<?= esc($detailNotes, 'js') ?>', '<?= esc($daysInfo, 'js') ?>', '<?= esc($detailReceiptUrl, 'js') ?>')"
                                                            class="px-4 py-2 bg-green-50 hover:bg-green-100 text-green-700 rounded-lg text-xs font-semibold border border-green-200 transition-all">
                                                            <i class="fas fa-eye mr-1"></i> View Details
                                                        </button>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                </div>
            <?php endif; ?>

            <?php if (!empty($completedRentals)): ?>
                <div id="completed-rentals-archive" class="bg-white rounded-2xl shadow-lg overflow-hidden mt-8">
                    <div class="p-6 bg-gradient-to-r from-slate-700 to-slate-500">
                        <h2 class="text-2xl font-bold text-white">
                            <i class="fas fa-archive mr-2"></i>Completed Rental Records
                        </h2>
                        <p class="text-white/80 text-sm mt-1">Completed contracts are stored here so your active Rent view stays clean.</p>
                    </div>

                    <div class="divide-y divide-gray-200">
                        <?php foreach ($completedRentals as $completedRental): ?>
                            <?php
                                $completedBooking = $completedRental['booking'] ?? [];
                                $completedSchedules = $completedRental['schedules'] ?? [];
                                $completedScheduleCount = (int) ($completedRental['schedule_count'] ?? count($completedSchedules));
                                $completedPaidCount = (int) ($completedRental['paid_count'] ?? 0);
                                $completedTotalPaid = (float) ($completedRental['total_paid'] ?? 0);
                                $completedBookingId = (int) ($completedBooking['id'] ?? 0);

                                $completedRentStartRaw = trim((string) ($completedBooking['rent_start_date'] ?? ''));
                                $completedRentEndRaw = trim((string) ($completedBooking['rent_end_date'] ?? ''));
                                $completedRentStartDisplay = $completedRentStartRaw !== '' ? date('M d, Y', strtotime($completedRentStartRaw)) : 'N/A';
                                $completedRentEndDisplay = $completedRentEndRaw !== '' ? date('M d, Y', strtotime($completedRentEndRaw)) : 'N/A';
                            ?>
                            <details class="group">
                                <summary class="list-none cursor-pointer p-6 hover:bg-gray-50 transition">
                                    <div class="flex items-start justify-between gap-4 flex-wrap">
                                        <div>
                                            <p class="text-xs uppercase tracking-wider text-gray-500">Booking Reference</p>
                                            <p class="text-lg font-bold text-steel-blue">#<?= str_pad($completedBookingId, 6, '0', STR_PAD_LEFT) ?> - Pad <?= esc($completedBooking['pad_id'] ?? 'N/A') ?></p>
                                            <p class="text-sm text-gray-600 mt-1"><?= esc($completedRentStartDisplay) ?> - <?= esc($completedRentEndDisplay) ?></p>
                                        </div>
                                        <div class="text-right">
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                                <i class="fas fa-check-circle mr-1"></i>Completed
                                            </span>
                                            <p class="text-xs text-gray-500 mt-2"><?= $completedPaidCount ?>/<?= $completedScheduleCount ?> schedules paid</p>
                                            <p class="text-sm font-bold text-gray-700">Total Paid: ₱<?= number_format($completedTotalPaid, 2) ?></p>
                                            <p class="text-xs text-steel-blue mt-1 font-semibold">Click to view summary and schedule</p>
                                        </div>
                                    </div>
                                </summary>

                                <div class="px-6 pb-6">
                                    <div class="grid md:grid-cols-4 gap-4 mb-5">
                                        <div class="bg-frozen-lake/60 rounded-xl p-4">
                                            <p class="text-xs uppercase tracking-wider text-gray-500">Monthly Rent</p>
                                            <p class="text-xl font-bold text-steel-blue mt-1">₱<?= number_format((float) ($completedBooking['monthly_rent'] ?? 0), 2) ?></p>
                                        </div>
                                        <div class="bg-frozen-lake/60 rounded-xl p-4">
                                            <p class="text-xs uppercase tracking-wider text-gray-500">Security Deposit</p>
                                            <p class="text-xl font-bold text-steel-blue mt-1">₱<?= number_format((float) ($completedBooking['deposit_amount'] ?? 0), 2) ?></p>
                                        </div>
                                        <div class="bg-frozen-lake/60 rounded-xl p-4">
                                            <p class="text-xs uppercase tracking-wider text-gray-500">Contract Ended</p>
                                            <p class="text-lg font-bold text-gray-800 mt-1"><?= esc($completedRentEndDisplay) ?></p>
                                        </div>
                                        <div class="bg-frozen-lake/60 rounded-xl p-4">
                                            <p class="text-xs uppercase tracking-wider text-gray-500">Payment Records</p>
                                            <p class="text-lg font-bold text-gray-800 mt-1"><?= $completedScheduleCount ?> schedule<?= $completedScheduleCount !== 1 ? 's' : '' ?></p>
                                        </div>
                                    </div>

                                    <div class="overflow-x-auto rounded-xl border border-gray-200">
                                        <table class="w-full min-w-[760px]">
                                            <thead class="bg-gray-50">
                                                <tr>
                                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Month</th>
                                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Due Date</th>
                                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Amount</th>
                                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Status</th>
                                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody class="divide-y divide-gray-100">
                                                <?php if (empty($completedSchedules)): ?>
                                                    <tr>
                                                        <td colspan="5" class="px-6 py-6 text-center text-sm text-gray-500">No schedule records available.</td>
                                                    </tr>
                                                <?php else: ?>
                                                    <?php foreach ($completedSchedules as $completedSchedule): ?>
                                                        <?php
                                                            $completedMonthNumber = (int) ($completedSchedule['month_number'] ?? 0);
                                                            $completedDueDateRaw = trim((string) ($completedSchedule['due_date'] ?? ''));
                                                            $completedMonthLabel = $completedMonthNumber <= 0
                                                                ? 'Move-in Payment'
                                                                : ('Month ' . $completedMonthNumber . ' - ' . date('F Y', strtotime($completedDueDateRaw !== '' ? $completedDueDateRaw : 'now')));
                                                            $completedDueDateDisplay = $completedDueDateRaw !== '' ? date('F d, Y', strtotime($completedDueDateRaw)) : 'N/A';
                                                            $completedAmount = (float) ($completedSchedule['amount'] ?? 0);

                                                            $completedStatusRaw = strtolower(trim((string) ($completedSchedule['status'] ?? 'paid')));
                                                            $completedDisplayStatus = $completedStatusRaw === 'paid'
                                                                ? 'Paid'
                                                                : ucfirst(str_replace('_', ' ', $completedStatusRaw));
                                                            $completedStatusClass = $completedStatusRaw === 'paid'
                                                                ? 'bg-green-100 text-green-700'
                                                                : 'bg-gray-100 text-gray-700';

                                                            $completedPaymentDateRaw = trim((string) ($completedSchedule['payment_date'] ?? ''));
                                                            $completedPaymentDateDisplay = $completedPaymentDateRaw !== ''
                                                                ? date('F d, Y', strtotime($completedPaymentDateRaw))
                                                                : '';

                                                            $completedPaymentMethodRaw = trim((string) ($completedSchedule['payment_method'] ?? ''));
                                                            $completedPaymentMethod = match (strtolower($completedPaymentMethodRaw)) {
                                                                'gcash' => 'GCash',
                                                                'paymaya' => 'PayMaya',
                                                                'cash' => 'Cash',
                                                                'pay-arrival' => 'Pay on Arrival',
                                                                default => ($completedPaymentMethodRaw !== '' ? ucfirst(str_replace('-', ' ', $completedPaymentMethodRaw)) : 'N/A'),
                                                            };

                                                            $completedPaymentReference = trim((string) ($completedSchedule['payment_reference'] ?? ''));
                                                            $completedNotes = trim((string) ($completedSchedule['notes'] ?? ''));
                                                            $completedDaysInfo = $completedPaymentDateRaw !== ''
                                                                ? 'Paid on ' . date('M d, Y', strtotime($completedPaymentDateRaw))
                                                                : 'Completed schedule';

                                                            $completedReceiptPath = trim((string) ($completedSchedule['payment_receipt'] ?? ''));
                                                            $completedReceiptFile = $completedReceiptPath !== '' ? basename($completedReceiptPath) : '';
                                                            $completedReceiptUrl = $completedReceiptFile !== ''
                                                                ? base_url('customer/receipts/' . $completedReceiptFile)
                                                                : '';
                                                        ?>
                                                        <tr class="hover:bg-gray-50 transition">
                                                            <td class="px-6 py-4 text-sm font-semibold text-gray-800"><?= esc($completedMonthLabel) ?></td>
                                                            <td class="px-6 py-4 text-sm text-gray-700"><?= esc($completedDueDateDisplay) ?></td>
                                                            <td class="px-6 py-4 text-sm font-bold text-steel-blue">₱<?= number_format($completedAmount, 2) ?></td>
                                                            <td class="px-6 py-4">
                                                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full <?= $completedStatusClass ?>">
                                                                    <?= esc($completedDisplayStatus) ?>
                                                                </span>
                                                            </td>
                                                            <td class="px-6 py-4">
                                                                <button
                                                                    onclick="viewPaymentDetails('<?= esc($completedMonthLabel, 'js') ?>', '<?= esc($completedDueDateDisplay, 'js') ?>', '<?= number_format($completedAmount, 2, '.', '') ?>', '<?= esc($completedDisplayStatus, 'js') ?>', '<?= esc($completedPaymentDateDisplay, 'js') ?>', '<?= esc($completedPaymentMethod, 'js') ?>', '<?= esc($completedPaymentReference, 'js') ?>', '<?= esc($completedNotes, 'js') ?>', '<?= esc($completedDaysInfo, 'js') ?>', '<?= esc($completedReceiptUrl, 'js') ?>')"
                                                                    class="px-4 py-2 bg-green-50 hover:bg-green-100 text-green-700 rounded-lg text-xs font-semibold border border-green-200 transition-all">
                                                                    <i class="fas fa-eye mr-1"></i> View Details
                                                                </button>
                                                            </td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                <?php endif; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </details>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Payment Details Modal -->
    <div id="paymentModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full mx-4 max-h-[90vh] overflow-y-auto">
            <div class="bg-gradient-to-r from-steel-blue to-aqua p-6 rounded-t-2xl">
                <div class="flex justify-between items-center">
                    <h3 class="text-2xl font-bold text-white">
                        <i class="fas fa-file-invoice-dollar mr-2"></i>
                        Payment Details
                    </h3>
                    <button onclick="closeModal()" class="text-white hover:text-gray-200 transition">
                        <i class="fas fa-times text-2xl"></i>
                    </button>
                </div>
            </div>
            
            <div class="p-8">
                <!-- Month Badge -->
                <div class="flex justify-center mb-6">
                    <div class="bg-gradient-to-r from-steel-blue to-aqua text-white px-6 py-3 rounded-full">
                        <span class="text-lg font-bold">Month <span id="modal-month"></span></span>
                    </div>
                </div>

                <!-- Payment Information Grid -->
                <div class="grid md:grid-cols-2 gap-6 mb-6">
                    <div class="bg-gray-50 rounded-xl p-4">
                        <p class="text-sm text-gray-500 mb-1">Due Date</p>
                        <p class="text-lg font-bold text-steel-blue" id="modal-due-date"></p>
                        <p class="text-xs text-gray-500 mt-1" id="modal-days-info"></p>
                    </div>
                    
                    <div class="bg-gray-50 rounded-xl p-4">
                        <p class="text-sm text-gray-500 mb-1">Amount Due</p>
                        <p class="text-2xl font-bold text-steel-blue">₱<span id="modal-amount"></span></p>
                    </div>

                    <div class="bg-gray-50 rounded-xl p-4">
                        <p class="text-sm text-gray-500 mb-1">Payment Status</p>
                        <p class="text-lg font-semibold" id="modal-status"></p>
                    </div>

                    <div class="bg-gray-50 rounded-xl p-4">
                        <p class="text-sm text-gray-500 mb-1">Payment Date</p>
                        <p class="text-lg font-semibold text-steel-blue" id="modal-payment-date"></p>
                    </div>
                </div>

                <!-- Payment Method Section (if paid) -->
                <div id="payment-method-section" class="hidden bg-green-50 border border-green-200 rounded-xl p-4 mb-6">
                    <h4 class="text-sm font-semibold text-green-800 mb-3">
                        <i class="fas fa-check-circle mr-2"></i>Payment Confirmed
                    </h4>
                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <p class="text-xs text-gray-600 mb-1">Payment Method</p>
                            <p class="text-sm font-semibold text-gray-900" id="modal-payment-method"></p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-600 mb-1">Reference Number</p>
                            <p class="text-sm font-semibold text-gray-900" id="modal-payment-reference"></p>
                        </div>
                    </div>
                    <div class="mt-3" id="modal-notes-container">
                        <p class="text-xs text-gray-600 mb-1">Notes</p>
                        <p class="text-sm text-gray-700" id="modal-notes"></p>
                    </div>
                </div>

                <div id="modal-receipt-container" class="hidden bg-indigo-50 border border-indigo-200 rounded-xl p-4 mb-6">
                    <h4 class="text-sm font-semibold text-indigo-800 mb-3">
                        <i class="fas fa-receipt mr-2"></i>Proof of Receipt
                    </h4>
                    <img id="modal-receipt-image" src="" alt="Payment Receipt" class="w-full rounded-xl border border-indigo-200 mb-3 max-h-64 object-contain bg-white">
                    <a id="modal-receipt-link" href="#" target="_blank"
                       class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-100 hover:bg-indigo-200 text-indigo-700 border border-indigo-200 rounded-lg text-sm font-semibold transition">
                        <i class="fas fa-image"></i> View Uploaded Receipt
                    </a>
                </div>

                <!-- Action Button -->
                <div class="flex justify-end">
                    <button onclick="closeModal()" class="bg-gradient-to-r from-steel-blue to-aqua text-white px-6 py-3 rounded-lg font-semibold hover:shadow-lg transition">
                        <i class="fas fa-times mr-2"></i>Close
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Pending Verification Details Modal -->
    <!-- Renew Contract Modal -->
    <?php if ($booking): ?>
    <div id="renewContractModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm hidden z-50 flex items-center justify-center">
        <div class="bg-white rounded-2xl shadow-2xl p-8 max-w-md w-full mx-4">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold text-steel-blue"><i class="fas fa-redo mr-2"></i>Renew Contract</h3>
                <button onclick="closeRenewModal()" class="text-gray-400 hover:text-red-500 text-xl transition"><i class="fas fa-times"></i></button>
            </div>

            <div class="mb-5 p-4 bg-frozen-lake rounded-xl">
                <p class="text-xs font-semibold text-steel-blue uppercase tracking-wider mb-1">Current contract ends</p>
                <p class="text-xl font-bold text-steel-blue"><?= date('F d, Y', strtotime($booking['rent_end_date'])) ?></p>
            </div>

            <form method="POST" action="<?= base_url('customer/renewContract') ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="booking_id" value="<?= $booking['id'] ?>">

                <div class="mb-5">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Extend by how many months?</label>
                    <div class="grid grid-cols-4 gap-2 mb-3">
                        <button type="button" onclick="selectRenewDuration(3, this)" class="renew-dur-btn border-2 border-gray-200 text-gray-700 rounded-lg py-2 text-sm font-semibold hover:border-steel-blue transition">3 mos</button>
                        <button type="button" onclick="selectRenewDuration(6, this)" class="renew-dur-btn border-2 border-steel-blue bg-frozen-lake text-steel-blue rounded-lg py-2 text-sm font-bold">6 mos</button>
                        <button type="button" onclick="selectRenewDuration(9, this)" class="renew-dur-btn border-2 border-gray-200 text-gray-700 rounded-lg py-2 text-sm font-semibold hover:border-steel-blue transition">9 mos</button>
                        <button type="button" onclick="selectRenewDuration(12, this)" class="renew-dur-btn border-2 border-gray-200 text-gray-700 rounded-lg py-2 text-sm font-semibold hover:border-steel-blue transition">12 mos</button>
                    </div>
                    <input type="hidden" name="extension_months" id="extensionMonthsInput" value="6">
                    <p class="text-xs text-gray-500">New end date: <span id="newEndDatePreview" class="font-semibold text-steel-blue"></span></p>
                </div>

                <div class="mb-5 p-4 bg-amber-50 rounded-xl border border-amber-200">
                    <p class="text-sm font-semibold text-amber-800"><i class="fas fa-info-circle mr-1"></i>Note</p>
                    <p class="text-xs text-amber-700 mt-1">Monthly rent of <strong>₱<?= number_format($booking['monthly_rent'], 2) ?></strong> remains the same. New payment schedules will be added automatically.</p>
                </div>

                <div class="flex gap-3">
                    <button type="button" onclick="closeRenewModal()" class="flex-1 border border-gray-300 text-gray-600 py-3 rounded-xl font-semibold hover:bg-gray-50 transition">Cancel</button>
                    <button type="submit" class="flex-1 bg-gradient-to-r from-steel-blue to-aqua text-white py-3 rounded-xl font-bold hover:shadow-lg transition">
                        <i class="fas fa-check mr-2"></i>Submit Renewal
                    </button>
                </div>
            </form>
        </div>
    </div>
    <?php endif; ?>

    <div id="pendingDetailsModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm hidden z-50 flex items-center justify-center">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full mx-4">
            <!-- Header -->
            <div class="bg-gradient-to-r from-blue-600 to-blue-400 p-5 rounded-t-2xl flex justify-between items-center">
                <h3 class="text-lg font-bold text-white">
                    <i class="fas fa-hourglass-half mr-2"></i>Payment Submitted
                </h3>
                <button onclick="closePendingDetailsModal()" class="text-white hover:text-gray-200 transition">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <!-- Body -->
            <div class="p-6 space-y-4">
                <!-- Status banner -->
                <div class="flex items-center gap-3 bg-blue-50 border border-blue-200 rounded-xl p-4">
                    <i class="fas fa-clock text-blue-500 text-2xl"></i>
                    <div>
                        <p class="text-sm font-bold text-blue-800">Awaiting Admin Verification</p>
                        <p class="text-xs text-blue-600">Your payment has been submitted and is being reviewed.</p>
                    </div>
                </div>
                <!-- Details grid -->
                <div class="grid grid-cols-2 gap-3">
                    <div class="bg-gray-50 rounded-xl p-3">
                        <p class="text-xs text-gray-400 mb-0.5">Month</p>
                        <p class="text-sm font-bold text-gray-800" id="pv-month"></p>
                    </div>
                    <div class="bg-gray-50 rounded-xl p-3">
                        <p class="text-xs text-gray-400 mb-0.5">Method</p>
                        <p class="text-sm font-bold text-gray-800" id="pv-method"></p>
                    </div>
                    <div class="bg-gray-50 rounded-xl p-3 col-span-2">
                        <p class="text-xs text-gray-400 mb-0.5">Reference #</p>
                        <p class="text-sm font-mono font-bold text-gray-800" id="pv-ref"></p>
                    </div>
                    <div class="bg-gray-50 rounded-xl p-3 col-span-2">
                        <p class="text-xs text-gray-400 mb-0.5">Submitted On</p>
                        <p class="text-sm font-semibold text-gray-800" id="pv-submitted"></p>
                    </div>
                </div>
                <!-- Receipt link -->
                <div id="pv-receipt-container" class="hidden">
                    <img id="pv-receipt-image" src="" alt="Uploaded Receipt" class="w-full rounded-xl border border-indigo-200 mb-3 max-h-64 object-contain bg-indigo-50">
                    <a id="pv-receipt-link" href="#" target="_blank"
                       class="flex items-center justify-center gap-2 w-full py-2.5 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-200 rounded-xl text-sm font-semibold transition">
                        <i class="fas fa-image"></i> View Uploaded Receipt
                    </a>
                </div>
            </div>
            <!-- Footer -->
            <div class="px-6 pb-6">
                <button onclick="closePendingDetailsModal()" class="w-full py-2.5 bg-gradient-to-r from-blue-600 to-blue-400 text-white rounded-xl font-semibold hover:shadow-lg transition">
                    Close
                </button>
            </div>
        </div>
    </div>

    <!-- Submit Payment Modal -->
    <div id="submitPaymentModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm hidden z-50 flex items-center justify-center px-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-6xl w-full">
            <div class="p-6 lg:p-8">
                <!-- Header -->
                <div class="flex items-center justify-between mb-6 pb-4 border-b border-gray-200">
                    <div>
                        <h3 class="text-2xl font-bold text-steel-blue">Submit Payment</h3>
                        <p class="text-sm text-gray-600 mt-1">Upload your payment proof for verification</p>
                    </div>
                    <button onclick="closeSubmitPaymentModal()" class="text-gray-400 hover:text-gray-600 transition">
                        <i class="fas fa-times text-2xl"></i>
                    </button>
                </div>

                <!-- Payment Form -->
                <form id="paymentForm" action="<?= base_url('customer/submitSchedulePayment') ?>" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="schedule_id" id="payment-schedule-id">
                    <input type="hidden" name="advance_months" id="payment-advance-months-hidden" value="1">

                    <div class="grid lg:grid-cols-2 gap-6">
                        <div class="space-y-6">
                            <!-- Payment Details Summary -->
                            <div class="bg-gradient-to-r from-steel-blue/10 to-aqua/10 rounded-xl p-4">
                                <div class="grid grid-cols-3 gap-4 text-center">
                                    <div>
                                        <p class="text-xs text-gray-600 mb-1">Month</p>
                                        <p class="text-lg font-bold text-steel-blue" id="payment-month"></p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-600 mb-1">Due Date</p>
                                        <p class="text-lg font-bold text-steel-blue" id="payment-due-date"></p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-600 mb-1">Amount to Pay</p>
                                        <p class="text-2xl font-bold text-green-600">₱<span id="payment-amount"></span></p>
                                    </div>
                                </div>

                                <div id="advance-months-wrap" class="mt-4 pt-4 border-t border-steel-blue/20 hidden">
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        <i class="fas fa-layer-group mr-2 text-steel-blue"></i>Advance Payment Coverage
                                    </label>
                                    <div id="payment-advance-options" class="space-y-2"></div>
                                    <p class="text-xs text-gray-500 mt-2">Admin/staff will verify this submission once, then all covered months are marked paid together.</p>
                                </div>
                            </div>

                            <!-- Payment Method Selection -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-3">
                                    <i class="fas fa-wallet mr-2 text-steel-blue"></i>Payment Method *
                                </label>
                                <div class="grid grid-cols-2 gap-4">
                                    <label class="relative flex items-center p-4 border-2 rounded-xl cursor-pointer hover:border-steel-blue transition group">
                                        <input type="radio" name="payment_method" value="gcash" class="mr-3" required>
                                        <div class="flex items-center">
                                            <div class="bg-blue-100 p-2 rounded-lg group-hover:bg-blue-200 transition">
                                                <i class="fas fa-mobile-alt text-blue-600 text-xl"></i>
                                            </div>
                                            <div class="ml-3">
                                                <p class="font-semibold text-gray-900">GCash</p>
                                                <p class="text-xs text-gray-500">Mobile payment</p>
                                            </div>
                                        </div>
                                    </label>
                                    <label class="relative flex items-center p-4 border-2 rounded-xl cursor-pointer hover:border-steel-blue transition group">
                                        <input type="radio" name="payment_method" value="paymaya" class="mr-3" required>
                                        <div class="flex items-center">
                                            <div class="bg-green-100 p-2 rounded-lg group-hover:bg-green-200 transition">
                                                <i class="fas fa-credit-card text-green-600 text-xl"></i>
                                            </div>
                                            <div class="ml-3">
                                                <p class="font-semibold text-gray-900">PayMaya</p>
                                                <p class="text-xs text-gray-500">Digital wallet</p>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            <!-- Important Notice -->
                            <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4">
                                <p class="text-xs text-yellow-800">
                                    <i class="fas fa-exclamation-triangle mr-2"></i>
                                    <strong>Important:</strong> Your payment will be verified by admin/staff. Status will be updated once confirmed.
                                </p>
                            </div>
                        </div>

                        <div class="space-y-6">
                            <!-- Reference Number -->
                            <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2" for="payment_reference">
                            <i class="fas fa-hashtag mr-2 text-steel-blue"></i>Reference Number *
                        </label>
                        <input type="text" 
                               id="payment_reference" 
                               name="payment_reference" 
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-steel-blue focus:border-transparent transition"
                               placeholder="Enter transaction reference number"
                               required>
                        <p class="text-xs text-gray-500 mt-2">
                            <i class="fas fa-info-circle mr-1"></i>Found in your payment receipt or transaction history
                        </p>
                    </div>

                    <!-- Payment Receipt Upload -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2" for="payment_receipt">
                            <i class="fas fa-receipt mr-2 text-steel-blue"></i>Payment Receipt/Screenshot *
                        </label>
                        <div class="relative border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:border-steel-blue transition">
                            <input type="file" 
                                   id="payment_receipt" 
                                   name="payment_receipt" 
                                accept="image/png,image/jpeg,image/jpg,image/webp"
                                   class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                                   onchange="displayFileName(this)"
                                   required>
                            <div id="file-upload-display">
                                <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-2"></i>
                                <p class="text-sm text-gray-600 font-semibold">Click to upload or drag and drop</p>
                                <p class="text-xs text-gray-500 mt-1">PNG, JPG, JPEG, WEBP (Max 5MB)</p>
                            </div>
                            <div id="file-name-display" class="hidden">
                                <i class="fas fa-file-image text-4xl text-green-600 mb-2"></i>
                                <img id="receipt-preview" src="" alt="Receipt Preview" class="hidden mx-auto mb-3 max-h-48 rounded-lg border border-gray-200">
                                <p class="text-sm text-gray-900 font-semibold" id="file-name"></p>
                                <button type="button" onclick="clearFile()" class="text-xs text-red-600 mt-2 hover:underline">
                                    <i class="fas fa-times mr-1"></i>Remove file
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Notes (Optional) -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2" for="payment_notes">
                            <i class="fas fa-comment-alt mr-2 text-steel-blue"></i>Notes (Optional)
                        </label>
                        <textarea id="payment_notes" 
                                  name="payment_notes" 
                                  rows="3" 
                                  class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-steel-blue focus:border-transparent transition resize-none"
                                  placeholder="Add any additional information about your payment..."></textarea>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex gap-3 pt-4 border-t border-gray-200">
                        <button type="button"
                                onclick="closeSubmitPaymentModal()"
                                class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-3 rounded-xl font-semibold transition">
                            <i class="fas fa-times mr-2"></i>Cancel
                        </button>
                        <button type="submit"
                                class="flex-1 bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white px-6 py-3 rounded-xl font-semibold transition shadow-lg">
                            <i class="fas fa-paper-plane mr-2"></i>Submit Payment
                        </button>
                    </div>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <script>
        const advancePaymentOptions = <?= json_encode($advanceOptions ?? [], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;

        function toggleRentalDetails(event) {
            const interactiveTarget = event.target.closest('button, a, input, select, textarea, label');
            if (interactiveTarget) {
                return;
            }

            const detailsPanel = document.getElementById('rentalDetailsPanel');
            const chevron = document.getElementById('rentalSummaryChevron');
            const toggleText = document.getElementById('rentalSummaryToggleText');

            if (!detailsPanel || !chevron || !toggleText) {
                return;
            }

            const isHidden = detailsPanel.classList.contains('hidden');
            if (isHidden) {
                detailsPanel.classList.remove('hidden');
                chevron.classList.add('rotate-180');
                toggleText.textContent = 'Hide Details';
            } else {
                detailsPanel.classList.add('hidden');
                chevron.classList.remove('rotate-180');
                toggleText.textContent = 'Show Details';
            }
        }

        function viewPaymentDetails(month, dueDate, amount, status, paymentDate, paymentMethod, paymentReference, notes, daysInfo, receiptUrl) {
            // Set month
            document.getElementById('modal-month').textContent = month;
            
            // Set due date and days info
            document.getElementById('modal-due-date').textContent = dueDate;
            document.getElementById('modal-days-info').textContent = daysInfo;
            
            // Set amount
            document.getElementById('modal-amount').textContent = amount;
            
            // Set status with color
            const statusElement = document.getElementById('modal-status');
            statusElement.textContent = status;
            
            // Color code status
            if (status.toLowerCase() === 'paid') {
                statusElement.className = 'text-lg font-semibold text-green-600';
            } else if (status.toLowerCase() === 'overdue') {
                statusElement.className = 'text-lg font-semibold text-red-600';
            } else if (status.toLowerCase() === 'pending_verification') {
                statusElement.className = 'text-lg font-semibold text-blue-600';
                statusElement.textContent = 'Pending Verification';
            } else {
                statusElement.className = 'text-lg font-semibold text-yellow-600';
            }
            
            // Set payment date
            const paymentDateElement = document.getElementById('modal-payment-date');
            if (paymentDate) {
                paymentDateElement.textContent = paymentDate;
                paymentDateElement.closest('.bg-gray-50').classList.remove('opacity-50');
            } else {
                paymentDateElement.textContent = 'Not paid yet';
                paymentDateElement.closest('.bg-gray-50').classList.add('opacity-50');
            }
            
            // Show/hide payment method section
            const paymentMethodSection = document.getElementById('payment-method-section');
            const hasPaymentMeta = paymentDate || paymentMethod || paymentReference || notes;
            if (status.toLowerCase() === 'paid' || hasPaymentMeta) {
                paymentMethodSection.classList.remove('hidden');
                document.getElementById('modal-payment-method').textContent = paymentMethod || 'N/A';
                document.getElementById('modal-payment-reference').textContent = paymentReference || 'N/A';
                
                // Handle notes
                const notesContainer = document.getElementById('modal-notes-container');
                if (notes) {
                    notesContainer.classList.remove('hidden');
                    document.getElementById('modal-notes').textContent = notes;
                } else {
                    notesContainer.classList.add('hidden');
                }
            } else {
                paymentMethodSection.classList.add('hidden');
            }

            const receiptContainer = document.getElementById('modal-receipt-container');
            const receiptImage = document.getElementById('modal-receipt-image');
            const receiptLink = document.getElementById('modal-receipt-link');
            if (receiptUrl) {
                receiptImage.src = receiptUrl;
                receiptLink.href = receiptUrl;
                receiptContainer.classList.remove('hidden');
            } else {
                receiptImage.src = '';
                receiptLink.href = '#';
                receiptContainer.classList.add('hidden');
            }
            
            // Show modal
            const modal = document.getElementById('paymentModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
        
        function closeModal() {
            const modal = document.getElementById('paymentModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function openPendingDetailsModal(month, method, ref, submitted, receiptUrl) {
            document.getElementById('pv-month').textContent     = month     || '—';
            document.getElementById('pv-method').textContent    = method    || '—';
            document.getElementById('pv-ref').textContent       = ref       || '—';
            document.getElementById('pv-submitted').textContent = submitted || '—';
            const receiptContainer = document.getElementById('pv-receipt-container');
            const receiptLink      = document.getElementById('pv-receipt-link');
            const receiptImage     = document.getElementById('pv-receipt-image');
            if (receiptUrl) {
                receiptLink.href = receiptUrl;
                receiptImage.src = receiptUrl;
                receiptContainer.classList.remove('hidden');
            } else {
                receiptImage.src = '';
                receiptContainer.classList.add('hidden');
            }
            const modal = document.getElementById('pendingDetailsModal');
            modal.classList.remove('hidden');
        }

        function closePendingDetailsModal() {
            document.getElementById('pendingDetailsModal').classList.add('hidden');
        }

        document.getElementById('pendingDetailsModal').addEventListener('click', function(e) {
            if (e.target === this) closePendingDetailsModal();
        });
        
        // Close modal on outside click
        document.getElementById('paymentModal').addEventListener('click', function(e) {
            if (e.target.id === 'paymentModal') {
                closeModal();
            }
        });
        
        // Close modal on ESC key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeModal();
            }
        });

        // Submit Payment Modal Functions
        function updateAdvancePaymentTotal() {
            const scheduleId = document.getElementById('payment-schedule-id').value;
            const selectedMonths = parseInt(document.getElementById('payment-advance-months-hidden').value || '1', 10);
            const option = advancePaymentOptions[String(scheduleId)] || { amounts: [0], month_labels: [] };
            const amounts = Array.isArray(option.amounts) ? option.amounts : [0];
            const monthLabels = Array.isArray(option.month_labels) ? option.month_labels : [];

            const monthsToCover = Math.max(1, Math.min(selectedMonths, amounts.length));
            let total = 0;
            for (let i = 0; i < monthsToCover; i++) {
                total += parseFloat(amounts[i] || 0);
            }

            document.getElementById('payment-amount').textContent = total.toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
            });

            const monthElement = document.getElementById('payment-month');
            if (monthElement) {
                const fallbackMonth = monthElement.dataset.baseMonth || monthElement.textContent || '';
                let displayMonth = fallbackMonth;

                if (monthLabels.length > 0) {
                    const startMonth = monthLabels[0] || fallbackMonth;
                    const endIndex = Math.min(monthsToCover, monthLabels.length) - 1;
                    const endMonth = monthLabels[endIndex] || startMonth;

                    displayMonth = monthsToCover > 1
                        ? (startMonth + ' to ' + endMonth)
                        : startMonth;
                }

                monthElement.textContent = displayMonth;
            }
        }

        function renderAdvancePaymentOptions(scheduleId, maxMonths) {
            const container = document.getElementById('payment-advance-options');
            const option = advancePaymentOptions[String(scheduleId)] || { amounts: [0], month_labels: [] };
            const amounts = Array.isArray(option.amounts) ? option.amounts : [0];
            const monthLabels = Array.isArray(option.month_labels) ? option.month_labels : [];

            const monthElement = document.getElementById('payment-month');
            const fallbackBaseMonth = monthElement
                ? (monthElement.dataset.baseMonth || monthElement.textContent || '')
                : '';

            container.innerHTML = '';

            for (let i = 1; i <= maxMonths; i++) {
                let total = 0;
                for (let j = 0; j < i; j++) {
                    total += parseFloat(amounts[j] || 0);
                }

                const startMonth = monthLabels[0] || fallbackBaseMonth;
                const labelIndex = Math.min(i, monthLabels.length) - 1;
                const ownMonthLabel = labelIndex >= 0 ? (monthLabels[labelIndex] || '') : '';
                const coverageLabel = ownMonthLabel !== ''
                    ? ownMonthLabel
                    : (startMonth !== '' ? startMonth : (i + ' month' + (i > 1 ? 's' : '')));

                const item = document.createElement('label');
                item.className = 'flex items-center justify-between gap-3 p-3 border rounded-xl cursor-pointer transition hover:border-steel-blue';
                item.innerHTML =
                    '<span class="flex items-center gap-2">' +
                        '<input type="radio" name="advance_months_radio" value="' + i + '" ' + (i === 1 ? 'checked' : '') + ' class="text-steel-blue focus:ring-steel-blue">' +
                        '<span class="text-sm font-semibold text-gray-800">' + coverageLabel + '</span>' +
                    '</span>' +
                    '<span class="text-sm font-bold text-steel-blue">₱' + total.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + '</span>';
                container.appendChild(item);
            }

            container.querySelectorAll('input[name="advance_months_radio"]').forEach(function(radio) {
                radio.addEventListener('change', function(e) {
                    document.getElementById('payment-advance-months-hidden').value = e.target.value;
                    updateAdvancePaymentTotal();
                });
            });
        }

        function openSubmitPaymentModal(scheduleId, month, dueDate, amount) {
            document.getElementById('payment-schedule-id').value = scheduleId;

            const monthElement = document.getElementById('payment-month');
            monthElement.textContent = month;
            monthElement.dataset.baseMonth = month;

            document.getElementById('payment-due-date').textContent = dueDate;

            const option = advancePaymentOptions[String(scheduleId)] || {
                max_months: 1,
                amounts: [parseFloat(amount || 0)],
                month_labels: [month],
                is_partial: false
            };
            const maxMonths = Math.max(1, parseInt(option.max_months || 1, 10));
            const isPartial = !!option.is_partial;
            const advanceWrap = document.getElementById('advance-months-wrap');
            const advanceHidden = document.getElementById('payment-advance-months-hidden');

            renderAdvancePaymentOptions(scheduleId, maxMonths);

            if (maxMonths > 1 && !isPartial) {
                advanceWrap.classList.remove('hidden');
            } else {
                advanceWrap.classList.add('hidden');
            }

            advanceHidden.value = '1';
            updateAdvancePaymentTotal();
            
            const modal = document.getElementById('submitPaymentModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeSubmitPaymentModal() {
            const modal = document.getElementById('submitPaymentModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            
            document.getElementById('paymentForm').reset();
            document.getElementById('payment-advance-months-hidden').value = '1';
            document.getElementById('advance-months-wrap').classList.add('hidden');
            document.getElementById('payment-advance-options').innerHTML = '';
            clearFile();
        }

        function displayFileName(input) {
            const fileDisplay = document.getElementById('file-upload-display');
            const fileNameDisplay = document.getElementById('file-name-display');
            const fileName = document.getElementById('file-name');
            const preview = document.getElementById('receipt-preview');
            
            if (input.files && input.files[0]) {
                const file = input.files[0];
                
                // Validate file size (5MB max)
                if (file.size > 5 * 1024 * 1024) {
                    alert('File size must be less than 5MB');
                    input.value = '';
                    return;
                }

                const allowedTypes = ['image/png', 'image/jpeg', 'image/jpg', 'image/webp'];
                if (!allowedTypes.includes(file.type)) {
                    alert('Please upload a valid image file (PNG, JPG, JPEG, or WEBP).');
                    input.value = '';
                    return;
                }
                
                fileName.textContent = file.name;
                fileDisplay.classList.add('hidden');
                fileNameDisplay.classList.remove('hidden');

                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                };
                reader.readAsDataURL(file);
            }
        }

        function clearFile() {
            const input = document.getElementById('payment_receipt');
            const fileDisplay = document.getElementById('file-upload-display');
            const fileNameDisplay = document.getElementById('file-name-display');
            const preview = document.getElementById('receipt-preview');
            
            input.value = '';
            fileDisplay.classList.remove('hidden');
            fileNameDisplay.classList.add('hidden');
            preview.src = '';
            preview.classList.add('hidden');
        }

        function showPaymentSubmissionAlert(type, message) {
            const existingAlert = document.getElementById('payment-submit-alert');
            if (existingAlert) {
                existingAlert.remove();
            }

            const alertBox = document.createElement('div');
            const isSuccess = type === 'success';

            alertBox.id = 'payment-submit-alert';
            alertBox.className = (isSuccess
                ? 'bg-green-100 border-l-4 border-green-500 text-green-700'
                : 'bg-red-100 border-l-4 border-red-500 text-red-700')
                + ' p-4 rounded-lg mb-6 shadow-md flex items-center';

            alertBox.innerHTML =
                '<i class="fas ' + (isSuccess ? 'fa-check-circle text-green-600' : 'fa-exclamation-triangle text-red-600') + ' text-2xl mr-3"></i>' +
                '<div><p class="font-semibold">' + (message || '') + '</p></div>';

            const mainContainer = document.querySelector('.container.mx-auto.px-4.pt-24.pb-12 .max-w-6xl.mx-auto');
            if (mainContainer) {
                const pageHeader = mainContainer.querySelector('.mb-8');
                if (pageHeader && pageHeader.nextSibling) {
                    mainContainer.insertBefore(alertBox, pageHeader.nextSibling);
                } else {
                    mainContainer.prepend(alertBox);
                }
                window.scrollTo({ top: 0, behavior: 'smooth' });
            } else {
                window.alert(message || 'Payment updated.');
            }
        }

        function applyPendingVerificationUi(result) {
            const updatedIds = Array.isArray(result.updated_schedule_ids) ? result.updated_schedule_ids : [];
            const detailsMap = result.payment_details || {};

            updatedIds.forEach(function(scheduleId) {
                const scheduleKey = String(scheduleId);
                const detail = detailsMap[scheduleKey] || detailsMap[scheduleId] || {};
                const row = document.getElementById('schedule-row-' + scheduleId);
                const monthLabel = detail.month_label || (row ? (row.dataset.monthLabel || 'Payment') : 'Payment');
                const methodLabel = detail.method || result.payment_method_label || 'N/A';
                const reference = detail.reference || result.payment_reference || 'N/A';
                const submittedAt = detail.submitted_at || result.submitted_at || '';
                const receiptUrl = detail.receipt_url || result.receipt_url || '';

                const statusElement = document.getElementById('schedule-status-' + scheduleId);
                if (statusElement) {
                    statusElement.className = 'px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-700';
                    statusElement.innerHTML = '<i class="fas fa-hourglass-half mr-1"></i>Pending Verification';
                }

                const actionElement = document.getElementById('schedule-action-' + scheduleId);
                if (actionElement) {
                    actionElement.innerHTML =
                        '<button type="button" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 rounded-lg text-sm font-semibold transition-all">' +
                        '<i class="fas fa-hourglass-half"></i> Awaiting Verification' +
                        '</button>';

                    const pendingButton = actionElement.querySelector('button');
                    if (pendingButton) {
                        pendingButton.addEventListener('click', function() {
                            openPendingDetailsModal(monthLabel, methodLabel, reference, submittedAt, receiptUrl);
                        });
                    }
                }
            });

            const nextPayNowButton = document.getElementById('next-pay-now-btn');
            if (nextPayNowButton) {
                nextPayNowButton.disabled = true;
                nextPayNowButton.removeAttribute('onclick');
                nextPayNowButton.classList.remove('bg-green-600', 'hover:bg-green-700');
                nextPayNowButton.classList.add('bg-blue-500', 'cursor-not-allowed', 'opacity-80');
                nextPayNowButton.innerHTML = '<i class="fas fa-hourglass-half"></i> Submitted';
            }

            const nextPaymentCard = document.getElementById('next-payment-card');
            if (nextPaymentCard) {
                nextPaymentCard.classList.remove('from-yellow-50', 'to-amber-50', 'border-yellow-400');
                nextPaymentCard.classList.add('from-blue-50', 'to-sky-50', 'border-blue-400');
            }
        }

        // Close submit payment modal on outside click
        document.getElementById('submitPaymentModal').addEventListener('click', function(e) {
            if (e.target.id === 'submitPaymentModal') {
                closeSubmitPaymentModal();
            }
        });

        // Renew Contract Modal
        <?php if ($booking): ?>
        const renewContractEndDate = '<?= $booking['rent_end_date'] ?>';

        function openRenewModal() {
            document.getElementById('renewContractModal').classList.remove('hidden');
            // Default: 6 months selected, calculate preview
            const defaultBtn = document.querySelector('.renew-dur-btn:nth-child(2)');
            if (defaultBtn) selectRenewDuration(6, defaultBtn);
        }

        function closeRenewModal() {
            document.getElementById('renewContractModal').classList.add('hidden');
        }

        function selectRenewDuration(months, el) {
            document.getElementById('extensionMonthsInput').value = months;
            document.querySelectorAll('.renew-dur-btn').forEach(btn => {
                btn.classList.remove('border-steel-blue', 'bg-frozen-lake', 'text-steel-blue', 'font-bold');
                btn.classList.add('border-gray-200', 'text-gray-700');
            });
            el.classList.add('border-steel-blue', 'bg-frozen-lake', 'text-steel-blue', 'font-bold');
            el.classList.remove('border-gray-200', 'text-gray-700');
            // Calculate and display new end date
            const base = new Date(renewContractEndDate);
            base.setMonth(base.getMonth() + months);
            document.getElementById('newEndDatePreview').textContent =
                base.toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' });
        }

        document.getElementById('renewContractModal').addEventListener('click', function(e) {
            if (e.target === this) closeRenewModal();
        });
        <?php endif; ?>

        // Form submission handling
        document.getElementById('paymentForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            // Validate form
            const paymentMethod = document.querySelector('input[name="payment_method"]:checked');
            const reference = document.getElementById('payment_reference').value.trim();
            const receipt = document.getElementById('payment_receipt').files[0];
            
            if (!paymentMethod) {
                alert('Please select a payment method');
                return;
            }
            
            if (!reference) {
                alert('Please enter the reference number');
                return;
            }
            
            if (!receipt) {
                alert('Please upload payment receipt');
                return;
            }
            
            // Show loading
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Submitting...';

            try {
                const formData = new FormData(this);
                const response = await fetch(this.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                let result = {};
                try {
                    result = await response.json();
                } catch (jsonError) {
                    result = {};
                }

                if (!response.ok || !result.success) {
                    if (result.redirect_url) {
                        window.location.href = result.redirect_url;
                        return;
                    }

                    throw new Error(result.message || 'Failed to submit payment. Please try again.');
                }

                applyPendingVerificationUi(result);
                closeSubmitPaymentModal();
                showPaymentSubmissionAlert('success', result.message || 'Payment submitted successfully.');
            } catch (error) {
                showPaymentSubmissionAlert('error', error.message || 'Failed to submit payment. Please try again.');
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            }
        });
    </script>
    <?= view('Customer/partials/realtime_notifications') ?>
</body>
</html>
