<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings - Vista Living</title>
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
                    },
                    animation: {
                        'float': 'float 3s ease-in-out infinite',
                        'slide-up': 'slideUp 0.5s ease-out'
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0px)' },
                            '50%': { transform: 'translateY(-10px)' }
                        },
                        slideUp: {
                            '0%': { opacity: '0', transform: 'translateY(20px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' }
                        }
                    }
                }
            }
        }
    </script>
    <style>
        html {
            scroll-behavior: smooth;
        }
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
        
        /* Progress Tracker Styles */
        .progress-tracker {
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
            margin: 2rem 0;
        }
        
        .progress-step {
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
            flex: 1;
        }
        
        .progress-step:not(:last-child)::before {
            content: '';
            position: absolute;
            top: 20px;
            left: 50%;
            right: -50%;
            height: 3px;
            background: #E5E7EB;
            z-index: 0;
        }
        
        .progress-step.completed:not(:last-child)::before {
            background: #10B981;
        }
        
        .progress-step.active:not(:last-child)::before {
            background: linear-gradient(90deg, #10B981 50%, #E5E7EB 50%);
        }
        
        .progress-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #E5E7EB;
            color: #9CA3AF;
            font-weight: bold;
            z-index: 1;
            position: relative;
            transition: all 0.3s ease;
        }
        
        .progress-step.completed .progress-circle {
            background: #10B981;
            color: white;
        }
        
        .progress-step.active .progress-circle {
            background: #3B82F6;
            color: white;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.2);
        }
        
        .progress-label {
            margin-top: 0.5rem;
            font-size: 0.75rem;
            font-weight: 600;
            color: #6B7280;
            text-align: center;
        }
        
        .progress-step.completed .progress-label {
            color: #10B981;
        }
        
        .progress-step.active .progress-label {
            color: #3B82F6;
        }
        
        .booking-card {
            transition: all 0.3s ease;
        }
        
        .booking-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        
        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 3000;
        }
        
        .modal.show {
            display: flex !important;
            align-items: center;
            justify-content: center;
            animation: modalFadeIn 0.3s ease-out;
        }
        
        @keyframes modalFadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }
        
        @keyframes modalScaleIn {
            from {
                opacity: 0;
                transform: scale(0.9);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }
        
        .modal.show .modal-content {
            animation: modalScaleIn 0.3s ease-out;
        }
    </style>
    <script>
        function toggleDropdown(id) {
            const dropdown = document.getElementById(id);
            const allDropdowns = document.querySelectorAll('.dropdown');
            
            // Close all other dropdowns
            allDropdowns.forEach(d => {
                if (d.id !== id) {
                    d.classList.remove('show');
                }
            });
            
            // Toggle current dropdown
            dropdown.classList.toggle('show');
        }
        
        // Close dropdowns when clicking outside
        document.addEventListener('click', function(event) {
            if (!event.target.closest('.dropdown-trigger') && !event.target.closest('.dropdown')) {
                document.querySelectorAll('.dropdown').forEach(d => d.classList.remove('show'));
            }
        });
    </script>
</head>
<body class="font-sans">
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
    ?>
    <!-- Navigation -->
    <nav class="fixed top-0 w-full bg-bright-snow shadow-lg z-50">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-3">
                <div class="flex items-center space-x-2">
                    <div class="w-10 h-10 rounded-lg flex items-center justify-center overflow-hidden">
                        <img src="<?= base_url('Images/LOGO_PAD_RENTAL.jpg') ?>" alt="Vista Living Logo" class="w-full h-full object-contain">
                    </div>
                    <h1 class="text-xl font-bold bg-gradient-to-br from-steel-blue to-aqua bg-clip-text text-transparent" style="font-family: 'Poppins', sans-serif;">Vista Living</h1>
                </div>
                
                <div class="flex items-center space-x-6 mr-16">
                    <div class="hidden md:flex space-x-6">
                        <a href="<?= site_url('customer/home') ?>" class="nav-link text-steel-blue hover:text-aqua font-medium text-lg">Home</a>
                        <a href="<?= site_url('customer/pads') ?>" class="nav-link text-steel-blue hover:text-aqua font-medium text-lg">Our Pads</a>
                        <a href="<?= base_url('customer/schedule') ?>" class="nav-link text-steel-blue hover:text-aqua font-medium text-lg">Schedule</a>
                        <a href="<?= site_url('customer/rents') ?>" class="nav-link text-steel-blue hover:text-aqua font-medium text-lg">Bookings</a>
                        <a href="<?= base_url('customer/fees') ?>" class="nav-link text-steel-blue hover:text-aqua font-medium text-lg">Rent</a>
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
                <h1 class="text-4xl font-bold text-steel-blue mb-2">My Bookings</h1>
                <p class="text-ash-grey">Track your booking requests and their approval status</p>
            </div>

            <?php if (empty($bookings)): ?>
                <!-- No Bookings -->
                <div class="bg-white rounded-2xl shadow-lg p-12 text-center">
                    <div class="inline-block p-6 bg-frozen-lake rounded-full mb-4">
                        <i class="fas fa-inbox text-6xl text-steel-blue"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-steel-blue mb-2">No Bookings Yet</h3>
                    <p class="text-ash-grey mb-6">You haven't made any booking requests yet.</p>
                    <a href="<?= base_url('tenants/rents') ?>" class="inline-block bg-gradient-to-r from-steel-blue to-aqua text-white px-8 py-3 rounded-lg font-bold hover:shadow-xl transition">
                        <i class="fas fa-plus mr-2"></i>Make a Booking
                    </a>
                </div>
            <?php else: ?>
                <!-- Bookings Cards -->
                <div class="space-y-6">
                    <?php foreach ($bookings as $booking): ?>
                        <?php
                        // Determine progress based on status
                        $isPayOnArrival = isset($booking['payment_method']) && $booking['payment_method'] === 'pay-arrival';
                        $status = $booking['status'];
                        
                        // Calculate total amount
                        $monthlyRent = $booking['monthly_rent'] ?? 0;
                        $deposit = $booking['deposit_amount'] ?? 0;
                        $total = $monthlyRent + $deposit;
                        
                        // Format payment method
                        $pm = $booking['payment_method'] ?? 'N/A';
                        if ($pm === 'gcash') $paymentMethod = 'GCash';
                        elseif ($pm === 'paymaya') $paymentMethod = 'PayMaya';
                        elseif ($pm === 'pay-arrival') $paymentMethod = 'Pay on Arrival';
                        else $paymentMethod = ucfirst($pm);
                        ?>
                        
                        <div class="booking-card bg-white rounded-2xl shadow-lg overflow-hidden">
                            <!-- Card Header -->
                            <div class="bg-gradient-to-r from-steel-blue to-aqua p-6 text-white">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <h3 class="text-2xl font-bold mb-1">Pad <?= esc($booking['pad_id']) ?></h3>
                                        <p class="text-sm opacity-90">Booking Reference: #<?= str_pad($booking['id'], 6, '0', STR_PAD_LEFT) ?></p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-3xl font-bold">₱<?= number_format($total, 2) ?></p>
                                        <p class="text-xs opacity-90">Total Amount Due</p>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Progress Tracker -->
                            <div class="px-8 py-6 bg-gray-50">
                                <div class="flex justify-between items-center mb-4">
                                    <h4 class="text-sm font-semibold text-gray-700">Booking Progress</h4>
                                    <span class="text-xs font-medium text-gray-600">
                                        Current Status: 
                                        <span class="<?php
                                            switch ($status) {
                                                case 'pending': echo 'text-yellow-600'; break;
                                                case 'payment_verification': echo 'text-blue-600'; break;
                                                case 'approved': echo 'text-green-600'; break;
                                                case 'confirmed': echo 'text-teal-600'; break;
                                                case 'rejected': echo 'text-red-600'; break;
                                                case '': echo 'text-yellow-600'; break;
                                                default: echo 'text-gray-600';
                                            }
                                        ?> font-bold">
                                            <?php
                                                switch ($status) {
                                                    case 'pending': echo 'Pending Review'; break;
                                                    case 'payment_verification': echo 'Payment Verification'; break;
                                                    case 'approved': echo 'Approved'; break;
                                                    case 'confirmed': echo 'Confirmed'; break;
                                                    case 'rejected': echo 'Rejected'; break;
                                                    case '': echo 'Pending Review'; break;
                                                    default: echo ucfirst($status);
                                                }
                                            ?>
                                        </span>
                                    </span>
                                </div>
                                <div class="progress-tracker">
                                    <!-- Step 1: Booking Submitted -->
                                    <div class="progress-step completed">
                                        <div class="progress-circle">
                                            <i class="fas fa-check"></i>
                                        </div>
                                        <span class="progress-label">Booking<br>Submitted</span>
                                    </div>
                                    
                                    <!-- Step 2: Pending -->
                                    <div class="progress-step <?= in_array($status, ['pending', 'approved', 'confirmed']) ? 'completed' : ($status === '' ? 'active' : '') ?>">
                                        <div class="progress-circle">
                                            <?php if (in_array($status, ['pending', 'approved', 'confirmed'])): ?>
                                                <i class="fas fa-check"></i>
                                            <?php elseif ($status === 'rejected'): ?>
                                                <i class="fas fa-times"></i>
                                            <?php else: ?>
                                                <span>2</span>
                                            <?php endif; ?>
                                        </div>
                                        <span class="progress-label">Pending</span>
                                    </div>
                                    
                                    <!-- Step 3: Approved -->
                                    <div class="progress-step <?= in_array($status, ['approved', 'confirmed']) ? 'completed' : '' ?>">
                                        <div class="progress-circle">
                                            <?php if (in_array($status, ['approved', 'confirmed'])): ?>
                                                <i class="fas fa-check"></i>
                                            <?php else: ?>
                                                <span>3</span>
                                            <?php endif; ?>
                                        </div>
                                        <span class="progress-label">Approved</span>
                                    </div>
                                    
                                    <!-- Step 4: Confirmed -->
                                    <div class="progress-step <?= $status === 'confirmed' ? 'completed' : '' ?>">
                                        <div class="progress-circle">
                                            <?php if ($status === 'confirmed'): ?>
                                                <i class="fas fa-check"></i>
                                            <?php else: ?>
                                                <span>4</span>
                                            <?php endif; ?>
                                        </div>
                                        <span class="progress-label">Confirmed</span>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Card Body -->
                            <div class="p-6">
                                <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-4">
                                    <div>
                                        <p class="text-xs text-gray-500 mb-1">Rent Start</p>
                                        <p class="text-sm font-semibold text-steel-blue"><?= date('M d, Y', strtotime($booking['rent_start_date'])) ?></p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-500 mb-1">Rent End</p>
                                        <p class="text-sm font-semibold text-steel-blue"><?= date('M d, Y', strtotime($booking['rent_end_date'])) ?></p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-500 mb-1">Payment Method</p>
                                        <p class="text-sm font-semibold text-steel-blue"><?= $paymentMethod ?></p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-500 mb-1">Date Submitted</p>
                                        <p class="text-sm font-semibold text-steel-blue"><?= date('M d, Y', strtotime($booking['created_at'])) ?></p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-500 mb-1">Status</p>
                                        <?php
                                        $statusClass = '';
                                        $statusIcon = '';
                                        $statusText = ucfirst($booking['status']);
                                        
                                        switch ($booking['status']) {
                                            case 'pending':
                                            case '':
                                                $statusClass = 'bg-yellow-100 text-yellow-800';
                                                $statusIcon = 'fas fa-clock';
                                                $statusText = 'Pending';
                                                break;
                                            case 'payment_verification':
                                                $statusClass = 'bg-blue-100 text-blue-800';
                                                $statusIcon = 'fas fa-receipt';
                                                $statusText = 'Payment Verification';
                                                break;
                                            case 'approved':
                                                $statusClass = 'bg-green-100 text-green-800';
                                                $statusIcon = 'fas fa-check-circle';
                                                $statusText = 'Approved';
                                                break;
                                            case 'confirmed':
                                                $statusClass = 'bg-teal-100 text-teal-800';
                                                $statusIcon = 'fas fa-check-double';
                                                $statusText = 'Confirmed';
                                                break;
                                            case 'rejected':
                                                $statusClass = 'bg-red-100 text-red-800';
                                                $statusIcon = 'fas fa-times-circle';
                                                $statusText = 'Rejected';
                                                break;
                                            default:
                                                $statusClass = 'bg-gray-100 text-gray-800';
                                                $statusIcon = 'fas fa-question-circle';
                                                $statusText = 'Unknown';
                                        }
                                        ?>
                                        <span class="<?= $statusClass ?> px-3 py-1 rounded-full text-xs font-semibold inline-flex items-center">
                                            <i class="<?= $statusIcon ?> mr-1"></i><?= $statusText ?>
                                        </span>
                                    </div>
                                </div>
                                
                                <!-- Action Button -->
                                <div class="mt-4 pt-4 border-t border-gray-200 flex justify-end">
                                    <button onclick="openBookingModal(<?= htmlspecialchars(json_encode($booking), ENT_QUOTES, 'UTF-8') ?>, '<?= $paymentMethod ?>', <?= $total ?>)" class="inline-flex items-center text-steel-blue hover:text-aqua font-semibold transition">
                                        <i class="fas fa-eye mr-2"></i>View Details
                                        <i class="fas fa-arrow-right ml-2 text-xs"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Booking Details Modal -->
    <div id="bookingDetailsModal" class="modal">
        <div class="modal-content bg-white rounded-2xl shadow-2xl m-4 max-w-4xl w-full" style="max-height: 90vh; overflow-y: auto;">
            <!-- Modal Header -->
            <div class="bg-gradient-to-r from-steel-blue to-aqua p-6 text-white flex justify-between items-center">
                <div>
                    <h3 class="text-2xl font-bold" id="modalPadTitle">Booking Details</h3>
                    <p class="text-sm opacity-90" id="modalReference"></p>
                </div>
                <button onclick="closeBookingModal()" class="text-white hover:text-gray-200 transition">
                    <i class="fas fa-times text-2xl"></i>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="p-6">
                <!-- Progress Tracker in Modal -->
                <div class="mb-6 p-4 bg-gray-50 rounded-xl">
                    <h4 class="text-sm font-semibold text-gray-700 mb-4">Booking Progress</h4>
                    <div class="progress-tracker" id="modalProgressTracker">
                        <!-- Progress steps will be inserted here -->
                    </div>
                </div>

                <!-- Booking Information Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h4 class="text-sm font-semibold text-gray-700 mb-3"><i class="fas fa-calendar-alt mr-2 text-steel-blue"></i>Rental Period</h4>
                        <div class="space-y-2">
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-600">Start Date:</span>
                                <span class="text-sm font-semibold text-steel-blue" id="modalRentStart"></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-600">End Date:</span>
                                <span class="text-sm font-semibold text-steel-blue" id="modalRentEnd"></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-600">Move-in Date:</span>
                                <span class="text-sm font-semibold text-steel-blue" id="modalMoveIn"></span>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h4 class="text-sm font-semibold text-gray-700 mb-3"><i class="fas fa-wallet mr-2 text-steel-blue"></i>Payment Information</h4>
                        <div class="space-y-2">
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-600">Payment Method:</span>
                                <span class="text-sm font-semibold text-steel-blue" id="modalPaymentMethod"></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-600">Monthly Rent:</span>
                                <span class="text-sm font-semibold text-steel-blue" id="modalMonthlyRent"></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-600">Security Deposit:</span>
                                <span class="text-sm font-semibold text-steel-blue" id="modalDeposit"></span>
                            </div>
                            <div class="flex justify-between border-t pt-2 mt-2">
                                <span class="text-sm font-bold text-gray-700">Total Amount Due:</span>
                                <span class="text-lg font-bold text-steel-blue" id="modalTotal"></span>
                            </div>
                            <div class="flex justify-between bg-green-50 p-2 rounded mt-2">
                                <span class="text-sm text-gray-600">Amount Paid:</span>
                                <span class="text-sm font-bold text-green-600" id="modalAmountPaid"></span>
                            </div>
                            <div id="remainingBalanceRow" class="flex justify-between bg-orange-50 p-2 rounded" style="display: none;">
                                <span class="text-sm text-gray-600">Remaining Balance:</span>
                                <span class="text-sm font-bold text-orange-600" id="modalRemainingBalance"></span>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h4 class="text-sm font-semibold text-gray-700 mb-3"><i class="fas fa-user mr-2 text-steel-blue"></i>Tenant Information</h4>
                        <div class="space-y-2">
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-600">Name:</span>
                                <span class="text-sm font-semibold text-steel-blue" id="modalTenantName"></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-600">Email:</span>
                                <span class="text-sm font-semibold text-steel-blue" id="modalTenantEmail"></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-600">Phone:</span>
                                <span class="text-sm font-semibold text-steel-blue" id="modalTenantPhone"></span>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h4 class="text-sm font-semibold text-gray-700 mb-3"><i class="fas fa-info-circle mr-2 text-steel-blue"></i>Booking Status</h4>
                        <div class="space-y-2">
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-600">Status:</span>
                                <span id="modalStatus"></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-600">Date Submitted:</span>
                                <span class="text-sm font-semibold text-steel-blue" id="modalDateSubmitted"></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment Receipt Section (if available) -->
                <div id="receiptSection" class="mt-6 bg-gray-50 p-4 rounded-lg" style="display: none;">
                    <h4 class="text-sm font-semibold text-gray-700 mb-3"><i class="fas fa-receipt mr-2 text-steel-blue"></i>Payment Receipt</h4>
                    <div class="space-y-2">
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-600">Account Name:</span>
                            <span class="text-sm font-semibold text-steel-blue" id="modalAccountName"></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-600">Reference Number:</span>
                            <span class="text-sm font-semibold text-steel-blue" id="modalRefNumber"></span>
                        </div>
                        <div class="mt-3">
                            <img id="modalReceiptPreview" src="" alt="Payment Receipt" class="hidden w-full max-h-72 object-contain rounded-lg border border-gray-200 mb-3">
                            <a id="modalReceiptLink" href="#" target="_blank" class="text-steel-blue hover:text-aqua font-semibold text-sm">
                                <i class="fas fa-file-image mr-2"></i>View Receipt
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="bg-gray-50 px-6 py-4 flex justify-end border-t">
                <button onclick="closeBookingModal()" class="px-6 py-2 bg-gradient-to-r from-steel-blue to-aqua text-white rounded-lg font-semibold hover:shadow-lg transition">
                    Close
                </button>
            </div>
        </div>
    </div>

    <script>
        function openBookingModal(booking, paymentMethod, total) {
            // Set modal title and reference
            document.getElementById('modalPadTitle').textContent = 'Pad ' + booking.pad_id + ' - Booking Details';
            document.getElementById('modalReference').textContent = 'Reference: #' + String(booking.id).padStart(6, '0');

            // Format dates
            const formatDate = (dateStr) => {
                const date = new Date(dateStr);
                return date.toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: '2-digit' });
            };

            // Set rental period
            document.getElementById('modalRentStart').textContent = formatDate(booking.rent_start_date);
            document.getElementById('modalRentEnd').textContent = formatDate(booking.rent_end_date);
            const moveInDate = booking.move_in_date || booking.rent_start_date;
            document.getElementById('modalMoveIn').textContent = moveInDate ? formatDate(moveInDate) : 'Not set';

            // Set payment information
            document.getElementById('modalPaymentMethod').textContent = paymentMethod;
            document.getElementById('modalMonthlyRent').textContent = '₱' + parseFloat(booking.monthly_rent).toLocaleString('en-PH', {minimumFractionDigits: 2});
            document.getElementById('modalDeposit').textContent = '₱' + parseFloat(booking.deposit_amount || 0).toLocaleString('en-PH', {minimumFractionDigits: 2});
            document.getElementById('modalTotal').textContent = '₱' + total.toLocaleString('en-PH', {minimumFractionDigits: 2});
            
            // Set amount paid and remaining balance
            const amountPaid = parseFloat(booking.amount_paid || 0);
            document.getElementById('modalAmountPaid').textContent = '₱' + amountPaid.toLocaleString('en-PH', {minimumFractionDigits: 2});
            
            const remainingBalance = total - amountPaid;
            const remainingBalanceRow = document.getElementById('remainingBalanceRow');
            if (remainingBalance > 0) {
                document.getElementById('modalRemainingBalance').textContent = '₱' + remainingBalance.toLocaleString('en-PH', {minimumFractionDigits: 2});
                remainingBalanceRow.style.display = 'flex';
            } else {
                remainingBalanceRow.style.display = 'none';
            }

            // Set tenant information
            document.getElementById('modalTenantName').textContent = booking.tenant_name;
            document.getElementById('modalTenantEmail').textContent = booking.tenant_email;
            document.getElementById('modalTenantPhone').textContent = booking.tenant_phone;

            // Set status
            const status = booking.status || 'pending';
            let statusHTML = '';
            switch(status) {
                case 'pending':
                case '':
                    statusHTML = '<span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-xs font-semibold inline-flex items-center"><i class="fas fa-clock mr-1"></i>Pending</span>';
                    break;
                case 'payment_verification':
                    statusHTML = '<span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-xs font-semibold inline-flex items-center"><i class="fas fa-receipt mr-1"></i>Payment Verification</span>';
                    break;
                case 'approved':
                    statusHTML = '<span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs font-semibold inline-flex items-center"><i class="fas fa-check-circle mr-1"></i>Approved</span>';
                    break;
                case 'confirmed':
                    statusHTML = '<span class="bg-teal-100 text-teal-800 px-3 py-1 rounded-full text-xs font-semibold inline-flex items-center"><i class="fas fa-check-double mr-1"></i>Confirmed</span>';
                    break;
                case 'rejected':
                    statusHTML = '<span class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-xs font-semibold inline-flex items-center"><i class="fas fa-times-circle mr-1"></i>Rejected</span>';
                    break;
            }
            document.getElementById('modalStatus').innerHTML = statusHTML;
            document.getElementById('modalDateSubmitted').textContent = formatDate(booking.created_at);

            // Show receipt section if available
            if (booking.payment_receipt || booking.payment_account_name || booking.payment_reference) {
                document.getElementById('receiptSection').style.display = 'block';
                document.getElementById('modalAccountName').textContent = booking.payment_account_name || 'N/A';
                document.getElementById('modalRefNumber').textContent = booking.payment_reference || 'N/A';
                if (booking.payment_receipt) {
                    let receiptPath = booking.payment_receipt;
                    if (receiptPath.includes('/')) {
                        receiptPath = receiptPath.split('/').pop();
                    }
                    const receiptUrl = '<?= base_url("writable/uploads/receipts/") ?>' + receiptPath;
                    document.getElementById('modalReceiptLink').href = receiptUrl;
                    document.getElementById('modalReceiptLink').style.display = 'inline-block';
                    document.getElementById('modalReceiptPreview').src = receiptUrl;
                    document.getElementById('modalReceiptPreview').classList.remove('hidden');
                } else {
                    document.getElementById('modalReceiptLink').style.display = 'none';
                    document.getElementById('modalReceiptPreview').src = '';
                    document.getElementById('modalReceiptPreview').classList.add('hidden');
                }
            } else {
                document.getElementById('receiptSection').style.display = 'none';
            }

            // Build progress tracker
            buildProgressTracker(status);

            // Show modal
            document.getElementById('bookingDetailsModal').classList.add('show');
            document.body.style.overflow = 'hidden';
        }

        function buildProgressTracker(status) {
            const tracker = document.getElementById('modalProgressTracker');
            const steps = [
                { label: 'Booking<br>Submitted', completed: true },
                { label: 'Pending', completed: ['pending', 'approved', 'confirmed'].includes(status), active: status === 'pending' || status === '' },
                { label: 'Approved', completed: ['approved', 'confirmed'].includes(status), active: false },
                { label: 'Confirmed', completed: status === 'confirmed', active: false }
            ];

            let html = '';
            steps.forEach((step, index) => {
                const stepClass = step.completed ? 'completed' : (step.active ? 'active' : '');
                const icon = step.completed ? '<i class="fas fa-check"></i>' : `<span>${index + 1}</span>`;
                html += `
                    <div class="progress-step ${stepClass}">
                        <div class="progress-circle">${icon}</div>
                        <span class="progress-label">${step.label}</span>
                    </div>
                `;
            });
            tracker.innerHTML = html;
        }

        function closeBookingModal() {
            document.getElementById('bookingDetailsModal').classList.remove('show');
            document.body.style.overflow = '';
        }

        // Close modal when clicking outside
        document.addEventListener('click', function(event) {
            const modal = document.getElementById('bookingDetailsModal');
            if (event.target === modal) {
                closeBookingModal();
            }
        });
    </script>

    <!-- Footer -->
    <footer class="bg-steel-blue text-white py-8 mt-12">
        <div class="container mx-auto px-4 text-center">
            <p class="mb-2">Need help? Contact us at:</p>
            <div class="flex justify-center space-x-6">
                <a href="mailto:support@vistaliving.com" class="hover:text-aqua transition">
                    <i class="fas fa-envelope mr-2"></i>support@vistaliving.com
                </a>
                <a href="tel:+639123456789" class="hover:text-aqua transition">
                    <i class="fas fa-phone mr-2"></i>+63 912 345 6789
                </a>
            </div>
        </div>
    </footer>
    <?= view('Customer/partials/realtime_notifications') ?>
</body>
</html>
