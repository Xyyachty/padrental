<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rent - Vista Living</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans:wght@700&family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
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
                        'slide-up': 'slideUp 0.5s ease-out',
                        'fade-in': 'fadeIn 0.6s ease-out',
                        'scale-in': 'scaleIn 0.3s ease-out'
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0px)' },
                            '50%': { transform: 'translateY(-10px)' }
                        },
                        slideUp: {
                            '0%': { opacity: '0', transform: 'translateY(20px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' }
                        },
                        fadeIn: {
                            '0%': { opacity: '0' },
                            '100%': { opacity: '1' }
                        },
                        scaleIn: {
                            '0%': { opacity: '0', transform: 'scale(0.9)' },
                            '100%': { opacity: '1', transform: 'scale(1)' }
                        },
                        pulse: {
                            '0%, 100%': { transform: 'scale(1)', boxShadow: '0 0 0 0 rgba(0, 255, 255, 0.4)' },
                            '50%': { transform: 'scale(1.02)', boxShadow: '0 0 20px 10px rgba(0, 255, 255, 0.2)' }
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
        .feature-icon {
            transition: transform 0.3s ease;
        }
        .feature-icon:hover {
            transform: rotate(360deg) scale(1.1);
        }
        .team-card {
            transition: all 0.3s ease;
        }
        .team-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 24px rgba(70, 130, 180, 0.2);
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
            animation: fadeIn 0.3s ease-out;
        }
        input[type="date"]::-webkit-calendar-picker-indicator {
            cursor: pointer;
            filter: invert(0.5);
        }
        input[type="date"]::-webkit-calendar-picker-indicator:hover {
            filter: invert(0.8);
        }
        .form-section {
            transition: all 0.3s ease;
        }
        .form-section:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(70, 130, 180, 0.1);
        }
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 2000;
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
        .modal-content {
            animation: modalScaleIn 0.3s ease-out;
        }
        .payment-option {
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .payment-option:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15);
        }
        .payment-option.selected {
            border-color: #00FFFF;
            background: linear-gradient(135deg, #E0F7FA 0%, #D1E7DD 100%);
        }
    </style>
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
                        <a href="<?= base_url('customer/home') ?>" class="nav-link text-steel-blue hover:text-aqua font-medium text-lg">Home</a>
                        <a href="<?= base_url('customer/pads') ?>" class="nav-link text-steel-blue hover:text-aqua font-medium text-lg">Our Pads</a>
                        <a href="<?= base_url('customer/schedule') ?>" class="nav-link text-steel-blue hover:text-aqua font-medium text-lg">Schedule</a>
                        <a href="<?= base_url('customer/rents') ?>" class="nav-link text-steel-blue hover:text-aqua font-medium text-lg active">Bookings</a>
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
                                    <hr class="my-2">
                                    <a href="javascript:void(0)" class="block px-4 py-2 text-sm text-red-500 hover:bg-frozen-lake transition">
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

    <!-- Page Header -->
    <section class="bg-gradient-to-br from-steel-blue via-blue-500 to-aqua py-20 mt-16 relative overflow-hidden">
        <div class="absolute inset-0 bg-black opacity-10"></div>
        <div class="container mx-auto px-4 text-center text-bright-snow relative z-10">
            <h2 class="text-4xl md:text-5xl font-bold mb-4 animate-fade-in">Book Your Pad</h2>
            <p class="text-xl opacity-90 animate-fade-in" style="animation-delay: 0.2s;">Fill out the form below to reserve your perfect living space</p>
        </div>
        <div class="absolute bottom-0 left-0 right-0">
            <svg viewBox="0 0 1440 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0 120L60 110C120 100 240 80 360 70C480 60 600 60 720 65C840 70 960 80 1080 85C1200 90 1320 90 1380 90L1440 90V120H1380C1320 120 1200 120 1080 120C960 120 840 120 720 120C600 120 480 120 360 120C240 120 120 120 60 120H0V120Z" fill="#E0F7FA"/>
            </svg>
        </div>
    </section>

    <!-- Error Message Display -->
    <?php if (session()->getFlashdata('error')): ?>
        <div class="container mx-auto px-4 mt-6">
            <div class="max-w-4xl mx-auto bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-lg shadow-md" role="alert">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-circle text-2xl mr-3"></i>
                    <div>
                        <p class="font-bold">Unable to Book</p>
                        <p><?= session()->getFlashdata('error') ?></p>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Booking Form Section -->
    <section id="booking" class="py-20 bg-frozen-lake">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto">
                
                <!-- Tab Navigation -->
                <div class="flex justify-center gap-4 mb-6">
                    <button type="button" onclick="switchTab('booking')" id="bookingTabBtn" class="tab-button active flex items-center px-8 py-4 rounded-xl font-semibold text-lg transition-all duration-300">
                        <i class="fas fa-home mr-3 text-xl"></i>
                        <span>Rent a Pad</span>
                    </button>
                    <button type="button" onclick="switchTab('visit')" id="visitTabBtn" class="tab-button flex items-center px-8 py-4 rounded-xl font-semibold text-lg transition-all duration-300">
                        <i class="fas fa-calendar-check mr-3 text-xl"></i>
                        <span>Visit Property Schedule</span>
                    </button>
                </div>
                <!-- End Tab Navigation -->

                <!-- Main Content Area -->
                <div class="bg-white rounded-2xl shadow-2xl overflow-hidden animate-slide-up">

                    <style>
                        .tab-button {
                            background-color: white;
                            color: #4682B4;
                            border: 2px solid #E0F7FA;
                            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
                        }
                        .tab-button:hover {
                            background-color: #E0F7FA;
                            border-color: #00FFFF;
                            transform: translateY(-2px);
                        }
                        .tab-button.active {
                            background-color: #4682B4;
                            color: white;
                            border-color: #4682B4;
                            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.15);
                        }
                        .tab-content {
                            display: none;
                            }
                            .tab-content.active {
                                display: block;
                            }
                        </style>

                <!-- Booking Tab Content -->
                <div id="bookingTabContent" class="tab-content active p-8 md:p-12">
                    <h3 class="text-3xl font-bold text-steel-blue mb-8 text-center">Reservation Details</h3>
                    <form class="space-y-8" id="bookingForm" action="<?= site_url('tenants/booking/submit-with-payment') ?>" method="post" enctype="multipart/form-data">
                    <!-- Personal Information Section -->
                    <div class="form-section bg-gradient-to-r from-pear to-frozen-lake bg-opacity-30 rounded-xl p-6 border border-pear">
                        <h4 class="text-xl font-semibold text-steel-blue mb-6 flex items-center">
                            <i class="fas fa-user-circle mr-3 text-aqua"></i> Personal Information
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-steel-blue font-semibold mb-2">
                                    <i class="fas fa-user mr-1 text-sm"></i> First Name
                                </label>
                                <input type="text" name="firstName" required readonly value="<?= esc($user_first_name ?? '') ?>" class="w-full px-4 py-3 border border-ash-grey rounded-lg bg-gray-100 cursor-not-allowed" placeholder="Enter your first name">
                            </div>
                            <div>
                                <label class="block text-steel-blue font-semibold mb-2">
                                    <i class="fas fa-user mr-1 text-sm"></i> Last Name
                                </label>
                                <input type="text" name="lastName" required readonly value="<?= esc($user_last_name ?? '') ?>" class="w-full px-4 py-3 border border-ash-grey rounded-lg bg-gray-100 cursor-not-allowed" placeholder="Enter your last name">
                            </div>
                            <div>
                                <label class="block text-steel-blue font-semibold mb-2">
                                    <i class="fas fa-phone mr-1 text-sm"></i> Contact Number
                                </label>
                                <input type="tel" name="contact" required readonly value="<?= esc($user_contact ?? '') ?>" class="w-full px-4 py-3 border border-ash-grey rounded-lg bg-gray-100 cursor-not-allowed" placeholder="09XX XXX XXXX">
                            </div>
                            <div>
                                <label class="block text-steel-blue font-semibold mb-2">
                                    <i class="fas fa-envelope mr-1 text-sm"></i> Email Address
                                </label>
                                <input type="email" name="email" required readonly value="<?= esc($user_email ?? '') ?>" class="w-full px-4 py-3 border border-ash-grey rounded-lg bg-gray-100 cursor-not-allowed" placeholder="your.email@example.com">
                            </div>
                        </div>
                    </div>

                    <!-- Apartment Details Section -->
                    <div id="apartment-details" class="form-section bg-gradient-to-r from-frozen-lake to-pear bg-opacity-30 rounded-xl p-6 border border-frozen-lake">
                        <h4 class="text-xl font-semibold text-steel-blue mb-6 flex items-center">
                            <i class="fas fa-home mr-3 text-aqua"></i> Apartment Details
                        </h4>
                        
                        <!-- Selected Pad Info (will be shown if pad was selected) -->
                        <div id="selectedPadInfo" class="hidden mb-6 p-5 bg-white rounded-xl border-3 shadow-lg" style="border: 3px solid #00FFFF; background: linear-gradient(135deg, rgba(0, 255, 255, 0.15) 0%, rgba(70, 130, 180, 0.15) 100%);">
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex items-center">
                                    <div class="bg-aqua rounded-full p-2 mr-3">
                                        <i class="fas fa-check text-white"></i>
                                    </div>
                                    <h5 class="font-bold text-steel-blue text-lg">✓ Pad Selected Successfully!</h5>
                                </div>
                                <button type="button" onclick="clearSelectedPad()" class="text-red-500 hover:text-red-700 text-sm font-semibold transition-colors">
                                    <i class="fas fa-times mr-1"></i> Clear
                                </button>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 bg-white bg-opacity-50 p-4 rounded-lg">
                                <div class="space-y-2">
                                    <p class="text-base text-steel-blue flex items-center">
                                        <i class="fas fa-building mr-2 text-aqua"></i>
                                        <strong class="mr-2">Pad ID:</strong> 
                                        <span id="displayPadId" class="font-bold text-lg"></span>
                                    </p>
                                    <p class="text-base text-steel-blue flex items-center">
                                        <i class="fas fa-users mr-2 text-aqua"></i>
                                        <strong class="mr-2">Capacity:</strong> 
                                        <span id="displayGoodFor" class="font-semibold"></span>
                                    </p>
                                </div>
                                <div class="space-y-2">
                                    <p class="text-base text-steel-blue flex items-center">
                                        <i class="fas fa-tag mr-2 text-aqua"></i>
                                        <strong class="mr-2">Price:</strong> 
                                        <span class="font-bold text-lg">₱<span id="displayPrice"></span>/month</span>
                                    </p>
                                    <p class="text-base text-steel-blue flex items-center">
                                        <i class="fas fa-map-marker-alt mr-2 text-aqua"></i>
                                        <strong class="mr-2">Location:</strong> 
                                        <span id="displayLocation" class="font-semibold"></span>
                                    </p>
                                </div>
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-steel-blue font-semibold mb-2">
                                <i class="fas fa-building mr-1 text-sm"></i> Select Apartment/Pad
                            </label>
                            <select id="apartmentSelect" name="apartmentType" required class="w-full px-4 py-3 border border-ash-grey rounded-lg focus:border-aqua focus:ring-2 focus:ring-aqua focus:outline-none transition bg-white bg-opacity-90">
                                <option value="">Choose an apartment type...</option>
                                <?php if (!empty($pads)): ?>
                                    <?php foreach ($pads as $pad): ?>
                                        <option value="<?= esc($pad['pad_code']) ?>">
                                            Pad <?= esc($pad['pad_code']) ?> - ₱<?= number_format((float)($pad['monthly_rent'] ?? 0), 0) ?>/month (<?= esc($pad['capacity'] ?? 'N/A') ?>)
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                            <p id="rentedPadNotice" class="mt-2 text-sm text-red-600 hidden">
                                No Available Pads.
                            </p>
                        </div>
                    </div>

                    <!-- Rental Period Section -->
                    <div class="form-section bg-gradient-to-r from-pear to-frozen-lake bg-opacity-30 rounded-xl p-6 border border-pear">
                        <h4 class="text-xl font-semibold text-steel-blue mb-6 flex items-center">
                            <i class="fas fa-calendar-alt mr-3 text-aqua"></i> Rental Period
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-steel-blue font-semibold mb-2">
                                    <i class="fas fa-calendar-check mr-1 text-sm"></i> Start Rent Date
                                </label>
                                <input type="date" name="startDate" required min="<?= date('Y-m-d', strtotime('+7 days')) ?>" class="w-full px-4 py-3 border border-ash-grey rounded-lg focus:border-aqua focus:ring-2 focus:ring-aqua focus:outline-none transition bg-white bg-opacity-90">
                            </div>
                            <div>
                                <label class="block text-steel-blue font-semibold mb-2">
                                    <i class="fas fa-calendar-times mr-1 text-sm"></i> Rent Until Date
                                </label>
                                <input type="date" name="endDate" required class="w-full px-4 py-3 border border-ash-grey rounded-lg focus:border-aqua focus:ring-2 focus:ring-aqua focus:outline-none transition bg-white bg-opacity-90">
                            </div>
                        </div>
                        <div class="mt-4 p-4 bg-aqua bg-opacity-20 rounded-lg">
                            <p class="text-sm text-steel-blue">
                                <i class="fas fa-info-circle mr-2"></i>
                                Move-in date must be at least 7 days from today. Minimum rental period is 6 months. Maximum is 12 months.
                            </p>
                        </div>
                    </div>

                    <!-- Terms and Conditions -->
                    <div class="flex items-start bg-gray-50 p-4 rounded-lg">
                        <input type="checkbox" id="terms" required class="mt-1 mr-3 w-5 h-5 text-aqua border-ash-grey rounded focus:ring-aqua">
                        <label for="terms" class="text-sm text-ash-grey">
                            I agree to the <a href="javascript:void(0)" class="text-aqua hover:underline font-semibold">terms and conditions</a> and understand that this is a booking request and not a confirmed reservation. I acknowledge that Vista Living will contact me within 24 hours to confirm availability and complete the booking process.
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <div class="text-center pt-6">
                        <button type="submit" class="bg-gradient-to-r from-steel-blue to-aqua text-white px-10 py-4 rounded-lg font-bold hover:shadow-xl hover:scale-105 transition-all duration-300 text-lg">
                            <i class="fas fa-paper-plane mr-2"></i> Request Booking
                        </button>
                    </div>

                    <p class="text-center text-sm text-ash-grey mt-6 bg-gray-50 p-4 rounded-lg">
                        <i class="fas fa-info-circle mr-2"></i>
                        After submitting, you'll be able to choose your payment method.
                    </p>
                </form>
                </div>
                <!-- End Booking Tab Content -->

                <!-- Visit Schedule Tab Content -->
                <div id="visitTabContent" class="tab-content p-8 md:p-12">
                    <h3 class="text-3xl font-bold text-steel-blue mb-8 text-center">Schedule a Property Visit</h3>
                    <form action="<?= site_url('tenants/visit/submit') ?>" method="post" class="space-y-6">
                        
                        <!-- Property Selection -->
                        <div>
                            <label for="visit_pad_id" class="block text-steel-blue font-semibold mb-2">
                                <i class="fas fa-home mr-2"></i>Select Property
                            </label>
                            <select name="pad_id" id="visit_pad_id" required 
                                    class="w-full px-4 py-3 border-2 border-ash-grey rounded-lg focus:border-aqua focus:ring-2 focus:ring-aqua focus:outline-none transition">
                                <option value="">Choose a property...</option>
                                <?php if (!empty($pads)): ?>
                                    <?php foreach ($pads as $pad): ?>
                                        <option value="<?= esc($pad['pad_code']) ?>">
                                            Pad <?= esc($pad['pad_code']) ?> - ₱<?= number_format((float)($pad['monthly_rent'] ?? 0), 0) ?>/month (<?= esc($pad['capacity'] ?? 'N/A') ?>)
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                            <p id="occupiedVisitNotice" class="mt-2 text-sm text-red-600 hidden">
                                Occupied pads are not available for visits.
                            </p>
                        </div>

                        <!-- Personal Information -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="visit_tenant_name" class="block text-steel-blue font-semibold mb-2">
                                    <i class="fas fa-user mr-2"></i>Full Name
                                </label>
                                <input type="text" name="tenant_name" id="visit_tenant_name" required readonly
                                       value="<?= esc($user_full_name ?? '') ?>"
                                       placeholder="John Doe"
                                       class="w-full px-4 py-3 border-2 border-ash-grey rounded-lg bg-gray-100 cursor-not-allowed">
                            </div>

                            <div>
                                <label for="visit_tenant_phone" class="block text-steel-blue font-semibold mb-2">
                                    <i class="fas fa-phone mr-2"></i>Phone Number
                                </label>
                                <input type="tel" name="tenant_phone" id="visit_tenant_phone" required readonly
                                       value="<?= esc($user_contact ?? '') ?>"
                                       placeholder="+63 912 345 6789"
                                       class="w-full px-4 py-3 border-2 border-ash-grey rounded-lg bg-gray-100 cursor-not-allowed">
                            </div>
                        </div>

                        <div>
                            <label for="visit_tenant_email" class="block text-steel-blue font-semibold mb-2">
                                <i class="fas fa-envelope mr-2"></i>Email Address
                            </label>
                            <input type="email" name="tenant_email" id="visit_tenant_email" required readonly
                                   value="<?= esc($user_email ?? '') ?>"
                                   placeholder="john.doe@example.com"
                                   class="w-full px-4 py-3 border-2 border-ash-grey rounded-lg bg-gray-100 cursor-not-allowed">
                        </div>

                        <!-- Visit Schedule -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="visit_date" class="block text-steel-blue font-semibold mb-2">
                                    <i class="fas fa-calendar mr-2"></i>Preferred Visit Date
                                </label>
                                <input type="date" name="visit_date" id="visit_date" required 
                                       min="<?= date('Y-m-d') ?>"
                                       class="w-full px-4 py-3 border-2 border-ash-grey rounded-lg focus:border-aqua focus:ring-2 focus:ring-aqua focus:outline-none transition">
                            </div>

                            <div>
                                <label for="visit_time" class="block text-steel-blue font-semibold mb-2">
                                    <i class="fas fa-clock mr-2"></i>Preferred Time
                                </label>
                                <select name="visit_time" id="visit_time" required 
                                        class="w-full px-4 py-3 border-2 border-ash-grey rounded-lg focus:border-aqua focus:ring-2 focus:ring-aqua focus:outline-none transition">
                                    <option value="">Select time...</option>
                                    <option value="09:00 AM">09:00 AM</option>
                                    <option value="10:00 AM">10:00 AM</option>
                                    <option value="11:00 AM">11:00 AM</option>
                                    <option value="01:00 PM">01:00 PM</option>
                                    <option value="02:00 PM">02:00 PM</option>
                                    <option value="03:00 PM">03:00 PM</option>
                                    <option value="04:00 PM">04:00 PM</option>
                                    <option value="05:00 PM">05:00 PM</option>
                                </select>
                            </div>
                        </div>

                        <!-- Additional Message -->
                        <div>
                            <label for="visit_message" class="block text-steel-blue font-semibold mb-2">
                                <i class="fas fa-comment mr-2"></i>Additional Message (Optional)
                            </label>
                            <textarea name="message" id="visit_message" rows="4" 
                                      placeholder="Any special requests or questions..."
                                      class="w-full px-4 py-3 border-2 border-ash-grey rounded-lg focus:border-aqua focus:ring-2 focus:ring-aqua focus:outline-none transition"></textarea>
                        </div>

                        <!-- Submit Button -->
                        <div class="text-center pt-6">
                            <button type="submit" 
                                    class="bg-gradient-to-r from-steel-blue to-aqua text-white px-10 py-4 rounded-lg font-bold hover:shadow-xl hover:scale-105 transition-all duration-300 text-lg">
                                <i class="fas fa-calendar-check mr-2"></i>Submit Visit Request
                            </button>
                        </div>

                        <!-- Information Card -->
                        <div class="bg-blue-50 border-l-4 border-steel-blue p-6 rounded-lg">
                            <div class="flex items-start">
                                <i class="fas fa-info-circle text-steel-blue text-2xl mr-4 mt-1"></i>
                                <div>
                                    <h4 class="font-bold text-steel-blue mb-2">What happens next?</h4>
                                    <ul class="text-sm text-gray-700 space-y-1">
                                        <li>• Your visit request will be reviewed by our staff</li>
                                        <li>• We'll contact you within 24 hours to confirm your appointment</li>
                                        <li>• Our staff will guide you through the property during your visit</li>
                                        <li>• You can ask questions and discuss rental terms during the visit</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <!-- End Visit Schedule Tab Content -->
                
                </div>
                <!-- End Main Content Area -->

            </div>
        </div>
    </section>

    <!-- Payment Method Modal -->
    <div id="paymentModal" class="modal">
        <div class="modal-content bg-white rounded-2xl shadow-2xl p-6 md:p-8 m-4 max-w-5xl w-full">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-bold text-steel-blue">Choose Payment Method</h3>
                <button onclick="closePaymentModal()" class="text-gray-500 hover:text-gray-700 transition">
                    <i class="fas fa-times text-2xl"></i>
                </button>
            </div>
            
            <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6">
                <p class="text-sm text-green-800">
                    <i class="fas fa-check-circle mr-2"></i>
                    Booking request received! Please complete your full payment for current month plus deposit.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">
                <div class="space-y-4">
                    <div class="bg-gradient-to-r from-steel-blue to-blue-sapphire text-white p-6 rounded-xl shadow-lg">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-sm opacity-90 mb-1">Total Amount to Pay</p>
                                <p class="text-3xl font-bold" id="paymentAmount">₱0.00</p>
                            </div>
                            <div class="bg-white bg-opacity-20 p-3 rounded-lg">
                                <i class="fas fa-money-bill-wave text-2xl"></i>
                            </div>
                        </div>
                        <p class="text-xs opacity-75 mt-2">
                            <i class="fas fa-info-circle mr-1"></i>
                            Includes current month full payment + deposit
                        </p>
                    </div>

                    <div class="bg-slate-50 border border-slate-200 rounded-xl p-4">
                        <p class="text-xs uppercase tracking-wide text-slate-500 mb-3">Payment Breakdown</p>
                        <div class="space-y-2 text-sm">
                            <div class="flex items-center justify-between text-slate-700">
                                <span>Price Rate (Monthly)</span>
                                <span class="font-semibold text-steel-blue" id="paymentRateAmount">₱0.00</span>
                            </div>
                            <div class="flex items-center justify-between text-slate-700">
                                <span>Deposit (1 month)</span>
                                <span class="font-semibold text-steel-blue" id="paymentDepositAmount">₱0.00</span>
                            </div>
                            <div class="border-t border-slate-200 pt-2 mt-2 flex items-center justify-between text-slate-800">
                                <span class="font-semibold">Total Due</span>
                                <span class="font-bold text-steel-blue" id="paymentTotalAmount">₱0.00</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <div class="space-y-4">
                        <div class="payment-option border-2 border-gray-200 rounded-xl p-4" onclick="selectPaymentMethod('gcash')">
                            <div class="flex items-center">
                                <div class="w-12 h-12 bg-blue-500 rounded-lg flex items-center justify-center mr-4">
                                    <i class="fas fa-mobile-alt text-white text-xl"></i>
                                </div>
                                <div class="flex-1">
                                    <h4 class="font-semibold text-steel-blue">GCash</h4>
                                    <p class="text-sm text-gray-600">Pay using your GCash account</p>
                                </div>
                                <i class="fas fa-chevron-right text-gray-400"></i>
                            </div>
                        </div>

                        <div class="payment-option border-2 border-gray-200 rounded-xl p-4" onclick="selectPaymentMethod('paymaya')">
                            <div class="flex items-center">
                                <div class="w-12 h-12 bg-gradient-to-br from-blue-600 to-blue-400 rounded-lg flex items-center justify-center mr-4">
                                    <i class="fas fa-wallet text-white text-xl"></i>
                                </div>
                                <div class="flex-1">
                                    <h4 class="font-semibold text-steel-blue">PayMaya</h4>
                                    <p class="text-sm text-gray-600">Pay using your PayMaya account</p>
                                </div>
                                <i class="fas fa-chevron-right text-gray-400"></i>
                            </div>
                        </div>

                        <div class="payment-option border-2 border-gray-200 rounded-xl p-4" onclick="selectPaymentMethod('pay-arrival')">
                            <div class="flex items-center">
                                <div class="w-12 h-12 bg-gray-500 rounded-lg flex items-center justify-center mr-4">
                                    <i class="fas fa-hand-holding-usd text-white text-xl"></i>
                                </div>
                                <div class="flex-1">
                                    <h4 class="font-semibold text-steel-blue">Pay on Arrival</h4>
                                    <p class="text-sm text-gray-600">Pay when you arrive at the apartment</p>
                                </div>
                                <i class="fas fa-chevron-right text-gray-400"></i>
                            </div>
                        </div>

                        <div class="mt-6 p-4 bg-orange-50 border-l-4 border-orange-400 rounded-lg">
                            <div class="flex items-start">
                                <i class="fas fa-exclamation-triangle text-orange-500 mr-3 mt-0.5"></i>
                                <div>
                                    <p class="text-sm font-semibold text-orange-800 mb-1">Important Notice for Pay on Arrival:</p>
                                    <p class="text-xs text-orange-700">You must arrive and complete your payment on your exact duration date. If you fail to arrive on the exact duration date, your booking will be automatically rejected.</p>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 p-4 bg-yellow-50 rounded-lg">
                            <p class="text-sm text-yellow-800">
                                <i class="fas fa-info-circle mr-2"></i>
                                You will be redirected to your selected e-wallet to complete the payment.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- E-wallet Payment Details Modal -->
    <div id="ewalletModal" class="modal">
        <div class="modal-content rounded-2xl shadow-2xl m-4 max-w-5xl w-full overflow-hidden" style="background: linear-gradient(135deg, #1e3a5f 0%, #2c5f8d 100%); max-height: 90vh; display: flex; flex-direction: column;">
            <!-- Header -->
            <div class="flex justify-between items-center p-6 border-b border-white border-opacity-20">
                <div>
                    <h3 class="text-2xl font-bold text-white">Payment Details</h3>
                    <p class="text-sm text-gray-300 mt-1">Complete your payment for Pad Rental</p>
                </div>
                <button onclick="closeEwalletModal()" class="text-white hover:text-gray-200 transition">
                    <i class="fas fa-times text-2xl"></i>
                </button>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-0 overflow-y-auto" style="flex: 1; min-height: 0;">
                <!-- Left Column - Payment Info -->
                <div class="bg-gradient-to-br from-slate-800 to-slate-900 p-6 space-y-6">
                    <!-- Mode of Payment -->
                    <div>
                        <p class="text-xs text-gray-400 uppercase tracking-wide mb-3">MODE OF PAYMENT</p>
                        <div class="flex items-center gap-3 bg-blue-500 bg-opacity-20 p-4 rounded-xl border border-blue-400 border-opacity-30">
                            <div id="selectedPaymentIcon" class="w-12 h-12 bg-blue-500 rounded-lg flex items-center justify-center">
                                <i class="fas fa-mobile-alt text-white text-xl"></i>
                            </div>
                            <div>
                                <p id="selectedPaymentName" class="text-white font-bold text-lg">GCash</p>
                                <p id="selectedPaymentSubtitle" class="text-gray-300 text-xs">Mobile Wallet</p>
                            </div>
                        </div>
                    </div>

                    <!-- Total Amount -->
                    <div>
                        <p class="text-xs text-gray-400 uppercase tracking-wide mb-3">TOTAL AMOUNT TO PAY</p>
                        <div class="bg-gradient-to-r from-teal-500 to-cyan-500 p-6 rounded-xl shadow-lg">
                            <div class="space-y-3">
                                <!-- Breakdown -->
                                <div class="bg-white bg-opacity-10 rounded-lg p-3 space-y-2">
                                    <div class="flex justify-between text-white text-sm">
                                        <span>Security Deposit:</span>
                                        <span class="font-semibold" id="displayDepositAmount">₱0.00</span>
                                    </div>
                                    <div class="flex justify-between text-white text-sm">
                                        <span>Monthly Rent:</span>
                                        <span class="font-semibold" id="displayRentAmount">₱0.00</span>
                                    </div>
                                </div>
                                <!-- Total -->
                                <div class="flex items-center justify-between border-t border-white border-opacity-20 pt-3">
                                    <div>
                                        <p class="text-white text-sm opacity-90">Total Amount Due</p>
                                        <p class="text-white text-4xl font-bold" id="displayPaymentAmount">₱15,000.00</p>
                                    </div>
                                    <div class="bg-white bg-opacity-20 p-3 rounded-lg">
                                        <i class="fas fa-peso-sign text-white text-2xl"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Instructions -->
                    <div class="bg-slate-700 bg-opacity-30 p-5 rounded-xl border border-slate-600">
                        <p class="text-white font-semibold mb-3 flex items-center">
                            <i class="fas fa-info-circle mr-2 text-blue-400"></i>
                            Payment Instructions
                        </p>
                        <div class="space-y-2 text-sm text-gray-300">
                            <div class="flex items-start gap-2">
                                <span class="bg-teal-500 text-white rounded-full w-5 h-5 flex items-center justify-center text-xs font-bold flex-shrink-0">1</span>
                                <p><strong class="text-white">Send payment</strong> via GCash or Maya app</p>
                            </div>
                            <div class="flex items-start gap-2">
                                <span class="bg-teal-500 text-white rounded-full w-5 h-5 flex items-center justify-center text-xs font-bold flex-shrink-0">2</span>
                                <p><strong class="text-white">Save the reference number</strong> from your transaction receipt</p>
                            </div>
                            <div class="flex items-start gap-2">
                                <span class="bg-teal-500 text-white rounded-full w-5 h-5 flex items-center justify-center text-xs font-bold flex-shrink-0">3</span>
                                <p><strong class="text-white">Upload proof of payment</strong> screenshot and submit this form</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Right Column - Payment Form -->
                <div class="bg-slate-800 p-6">
                    <form id="paymentForm" class="space-y-5">
                        <!-- Sender Name -->
                        <div>
                            <label class="block text-gray-300 font-semibold mb-2 text-xs uppercase tracking-wide">
                                SENDER NAME (GCASH REGISTERED NAME)
                            </label>
                            <input type="text" id="accountName" required placeholder="Enter your full name as shown in GCash" 
                                   value="<?= esc($user_full_name ?? '') ?>"
                                   class="w-full px-4 py-3 bg-slate-700 border-2 border-slate-600 rounded-lg focus:border-blue-500 focus:ring-0 focus:outline-none transition text-white placeholder-gray-400">
                        </div>

                        <!-- GCash/Maya Number -->
                        <div>
                            <label id="paymentNumberLabel" class="block text-gray-300 font-semibold mb-2 text-xs uppercase tracking-wide">
                                ACCOUNT NUMBER
                            </label>
                            <input type="tel" id="senderContact" required placeholder="Enter your account number" 
                                   value="<?= esc($user_contact ?? '') ?>"
                                   class="w-full px-4 py-3 bg-slate-700 border-2 border-slate-600 rounded-lg focus:border-blue-500 focus:ring-0 focus:outline-none transition text-white placeholder-gray-400">
                        </div>

                        <div class="rounded-lg border border-teal-500 border-opacity-50 bg-teal-900 bg-opacity-20 p-4">
                            <p class="text-xs uppercase tracking-wide text-teal-300 mb-1">Payment Type</p>
                            <p class="text-sm font-semibold text-white">Full Payment (Current Month)</p>
                            <p class="text-xs text-gray-300 mt-1">Partial payment is disabled. Full payment is required for booking.</p>
                        </div>
                        
                        <!-- Reference Number -->
                        <div>
                            <label class="block text-gray-300 font-semibold mb-2 text-xs uppercase tracking-wide">
                                REFERENCE NUMBER
                            </label>
                            <input type="text" id="referenceNumber" required placeholder="Enter transaction reference number" 
                                   class="w-full px-4 py-3 bg-slate-700 border-2 border-slate-600 rounded-lg focus:border-blue-500 focus:outline-none transition text-white placeholder-gray-400">
                        </div>
                        
                        <!-- Upload Proof -->
                        <div>
                            <label class="block text-gray-300 font-semibold mb-2 text-xs uppercase tracking-wide">
                                UPLOAD PROOF OF PAYMENT
                            </label>
                            <div class="border-2 border-dashed border-slate-600 bg-slate-700 bg-opacity-50 rounded-lg p-6 text-center hover:border-blue-400 transition cursor-pointer" onclick="document.getElementById('receiptUpload').click()">
                                <div class="mb-2">
                                    <i class="fas fa-cloud-upload-alt text-4xl text-gray-500"></i>
                                </div>
                                <p class="text-sm font-semibold text-gray-300 mb-1">Click to upload or drag and drop</p>
                                <p class="text-xs text-gray-400">PNG, JPG, JPEG, WEBP up to 5MB</p>
                                <input type="file" id="receiptUpload" name="receipt" form="bookingForm" accept="image/png,image/jpeg,image/jpg,image/webp" class="hidden">
                            </div>
                            <p id="fileName" class="text-xs text-gray-400 mt-2 hidden"></p>
                            <img id="receiptPreview" src="" alt="Receipt Preview" class="hidden mt-3 w-full max-h-56 object-contain rounded-lg border border-slate-600 bg-slate-800 p-2">
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Footer Buttons -->
            <div class="bg-slate-900 px-6 py-4 flex gap-3 border-t border-slate-700">
                <button onclick="closeEwalletModal()" class="flex-1 px-6 py-3 border-2 border-slate-600 text-gray-300 rounded-lg font-semibold hover:bg-slate-800 transition">
                    Cancel
                </button>
                <button onclick="proceedPayment()" class="flex-1 bg-gradient-to-r from-blue-500 to-cyan-500 text-white px-6 py-3 rounded-lg font-semibold hover:shadow-lg transition flex items-center justify-center gap-2">
                    <i class="fas fa-paper-plane"></i>
                    Submit Payment
                </button>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-black text-bright-snow py-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-6">
                <div>
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="w-10 h-10 bg-bright-snow rounded-full flex items-center justify-center">
                            <i class="fas fa-building text-steel-blue"></i>
                        </div>
                        <h3 class="text-xl font-bold">Vista Living</h3>
                    </div>
                    <p class="text-sm opacity-90">Premium living spaces for the modern lifestyle</p>
                </div>
                
                <div>
                    <h4 class="font-semibold mb-4">Quick Links</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="<?= base_url('tenants/home') ?>" class="hover:underline transition">Home</a></li>
                        <li><a href="<?= base_url('tenants/pads') ?>" class="hover:underline transition">Our Pads</a></li>
                        <li><a href="<?= base_url('tenants/rents') ?>" class="hover:underline transition">Rent</a></li>
                        <li><a href="<?= base_url('tenants/history') ?>" class="hover:underline transition">History</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="font-semibold mb-4">Contact Info</h4>
                    <ul class="space-y-2 text-sm">
                        <li><i class="fas fa-phone mr-2"></i> +1 (555) 123-4567</li>
                        <li><i class="fas fa-envelope mr-2"></i> info@vistaliving.com</li>
                        <li><i class="fas fa-map-marker-alt mr-2"></i> 123 Luxury Ave, City</li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="font-semibold mb-4">Follow Us</h4>
                    <div class="flex space-x-4">
                        <a href="https://facebook.com" target="_blank" class="w-10 h-10 bg-bright-snow bg-opacity-20 rounded-full flex items-center justify-center hover:bg-opacity-30 transition">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="https://twitter.com" target="_blank" class="w-10 h-10 bg-bright-snow bg-opacity-20 rounded-full flex items-center justify-center hover:bg-opacity-30 transition">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="https://instagram.com" target="_blank" class="w-10 h-10 bg-bright-snow bg-opacity-20 rounded-full flex items-center justify-center hover:bg-opacity-30 transition">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="https://linkedin.com" target="_blank" class="w-10 h-10 bg-bright-snow bg-opacity-20 rounded-full flex items-center justify-center hover:bg-opacity-30 transition">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="text-center pt-6 border-t border-gray-800">
                <p class="text-sm opacity-75">&copy; 2024 Vista Living. All rights reserved. | 10 Premium Apartments Available</p>
            </div>
        </div>
    </footer>

    <script>
        let selectedPaymentMethod = '';
        const rentedPads = <?= json_encode($rentedPads ?? []) ?>;
        const occupiedPads = <?= json_encode($occupiedPads ?? []) ?>;

        const padsFromDB = <?= json_encode($pads ?? [], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
        const padsData = {};
        padsFromDB.forEach(function(pad) {
            if (!pad.pad_code) {
                return;
            }

            let imageUrl = '<?= base_url('Images/ROOM1.jpg') ?>';
            if (pad.pad_image) {
                imageUrl = pad.pad_image.startsWith('http')
                    ? pad.pad_image
                    : '<?= base_url('uploads/pads/') ?>' + pad.pad_image;
            }

            padsData[pad.pad_code] = {
                id: pad.pad_code,
                price: parseFloat(pad.monthly_rent || 0),
                location: pad.location || 'Vista Living Residences',
                goodFor: pad.capacity || 'N/A',
                description: pad.description || '',
                image: imageUrl
            };
        });
        
        // Function to populate apartment details
        function populateApartmentDetails(pad) {
            console.log('===== POPULATE APARTMENT DETAILS CALLED =====');
            console.log('Populating apartment details with:', pad);

            if (rentedPads.includes(pad.id)) {
                alert('This pad is already rented. Please select another pad.');
                return;
            }
            
            // Show apartment details section
            const detailsSection = document.getElementById('apartment-details');
            if (detailsSection) {
                detailsSection.style.display = 'block';
                console.log('✓ Apartment details section displayed');
            }
            
            // Populate apartment details section
            const detailElement = (id, value) => {
                const el = document.getElementById(id);
                if (el) {
                    el.textContent = value;
                    console.log(`✓ Set ${id} to: ${value}`);
                }
            };
            
            detailElement('detail-pad-title', `Pad ${pad.id}`);
            detailElement('detail-pad-location', pad.location);
            detailElement('detail-pad-price', pad.price.toLocaleString());
            detailElement('detail-pad-goodfor', pad.goodFor);
            detailElement('detail-pad-description', pad.description || 'Experience modern living in this beautifully designed apartment. Perfect for individuals or families looking for comfort and convenience in a prime location.');
            
            // Set image
            const imageElement = document.getElementById('detail-pad-image');
            if (imageElement && pad.image) {
                imageElement.src = pad.image;
                console.log('✓ Image set');
            }
            
            // Show the selected pad info box with force
            const infoBox = document.getElementById('selectedPadInfo');
            console.log('Info box element:', infoBox);
            
            if (infoBox) {
                // Force remove hidden class
                infoBox.classList.remove('hidden');
                // Force display
                infoBox.style.display = 'block !important';
                infoBox.style.visibility = 'visible';
                infoBox.style.opacity = '1';
                // Add animation classes
                infoBox.style.animation = 'slideUp 0.5s ease-out, pulse 1s ease-in-out 3';
                console.log('✓ Info box display forced to visible');
                console.log('Info box classes:', infoBox.className);
                console.log('Info box display style:', infoBox.style.display);
            } else {
                console.error('❌ Info box not found!');
            }
            
            // Populate the display fields
            const fields = [
                { id: 'displayPadId', value: pad.id },
                { id: 'displayPrice', value: pad.price.toLocaleString() },
                { id: 'displayLocation', value: pad.location },
                { id: 'displayGoodFor', value: pad.goodFor }
            ];
            
            fields.forEach(field => {
                const element = document.getElementById(field.id);
                if (element) {
                    element.textContent = field.value;
                    console.log(`Set ${field.id} to ${field.value}`);
                } else {
                    console.error(`Element ${field.id} not found`);
                }
            });
            
            // Set the dropdown to the selected pad
            const apartmentSelect = document.getElementById('apartmentSelect');
            if (apartmentSelect) {
                apartmentSelect.value = pad.id;
                apartmentSelect.style.borderColor = '#00FFFF';
                apartmentSelect.style.backgroundColor = 'rgba(0, 255, 255, 0.15)';
                apartmentSelect.style.borderWidth = '2px';
                console.log('Apartment select set to:', pad.id);
            } else {
                console.error('Apartment select not found');
            }
            
            // Auto-fill the payment details Pad Name field
            const padNameField = document.getElementById('padName');
            if (padNameField) {
                padNameField.value = pad.id;
                padNameField.style.borderColor = '#00FFFF';
                padNameField.style.backgroundColor = 'rgba(0, 255, 255, 0.1)';
                padNameField.setAttribute('readonly', 'readonly');
                console.log('Pad name field set to:', pad.id);
            }
        }
        
        // Load selected pad from sessionStorage
        function loadSelectedPad() {
            console.log('=== LOADING SELECTED PAD ===');
            console.log('Current URL:', window.location.href);
            console.log('Document ready state:', document.readyState);
            
            const selectedPadData = sessionStorage.getItem('selectedPad');
            console.log('SessionStorage raw data:', selectedPadData);
            
            if (selectedPadData) {
                try {
                    const pad = JSON.parse(selectedPadData);
                    console.log('Successfully parsed pad data:', pad);
                    console.log('Pad ID:', pad.id, 'Price:', pad.price, 'Location:', pad.location);

                    if (rentedPads.includes(pad.id)) {
                        alert('The previously selected pad is already rented. Please choose another pad.');
                        sessionStorage.removeItem('selectedPad');
                        return;
                    }
                    
                    // Immediately show the apartment details section
                    const detailsSection = document.getElementById('apartment-details');
                    console.log('Apartment details section element:', detailsSection);
                    
                    if (detailsSection) {
                        detailsSection.style.display = 'block';
                        console.log('✓ Apartment details section displayed!');
                    } else {
                        console.error('❌ Apartment details section NOT FOUND!');
                    }
                    
                    // Wait a moment for all DOM elements to be ready
                    setTimeout(() => {
                        console.log('Populating apartment details now...');
                        populateApartmentDetails(pad);
                        
                        // Scroll to apartment details section after population
                        setTimeout(() => {
                            if (detailsSection) {
                                console.log('Scrolling to apartment details...');
                                detailsSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
                            }
                        }, 400);
                    }, 100);
                } catch(e) {
                    console.error('Error parsing selected pad:', e);
                }
            } else {
                console.log('No selected pad data found in sessionStorage');
            }
            console.log('=== END LOAD SELECTED PAD ===');
        }
        
        // Initialize everything when DOM is ready
        function initializePage() {
            console.log('=== Initializing page ===');
            console.log('Page loaded at:', new Date().toISOString());
            
            // Attach form submission handler
            attachFormHandler();
            
            // Wait a moment to ensure all DOM elements are fully rendered
            setTimeout(() => {
                // Load selected pad from previous page
                loadSelectedPad();
            }, 50);
            
            // Add event listener to apartment select dropdown
            const apartmentSelect = document.getElementById('apartmentSelect');
            if (apartmentSelect) {
                let hasDisabledRentedOption = false;
                let availableOptionCount = 0;
                Array.from(apartmentSelect.options).forEach(option => {
                    if (option.value && rentedPads.includes(option.value)) {
                        option.disabled = true;
                        option.textContent = option.textContent + ' - Already rented';
                        hasDisabledRentedOption = true;
                    } else if (option.value) {
                        availableOptionCount++;
                    }
                });

                const rentedPadNotice = document.getElementById('rentedPadNotice');
                if (rentedPadNotice) {
                    if (availableOptionCount === 0 && hasDisabledRentedOption) {
                        rentedPadNotice.classList.remove('hidden');
                    } else {
                        rentedPadNotice.classList.add('hidden');
                    }
                }

                apartmentSelect.addEventListener('change', function() {
                    const selectedPadId = this.value;

                    if (selectedPadId && rentedPads.includes(selectedPadId)) {
                        alert('This pad is already rented. Please select another pad.');
                        this.value = '';
                        return;
                    }

                    if (selectedPadId && padsData[selectedPadId]) {
                        const pad = padsData[selectedPadId];
                        populateApartmentDetails(pad);
                        // Update sessionStorage with the newly selected pad
                        sessionStorage.setItem('selectedPad', JSON.stringify(pad));
                    } else {
                        // If nothing is selected or invalid selection, hide the info box
                        const infoBox = document.getElementById('selectedPadInfo');
                        if (infoBox) {
                            infoBox.classList.add('hidden');
                        }
                    }
                });
            }

            // Disable occupied pads for visit scheduling dropdown
            const visitPadSelect = document.getElementById('visit_pad_id');
            if (visitPadSelect) {
                let hasDisabledOccupiedOption = false;
                Array.from(visitPadSelect.options).forEach(option => {
                    if (option.value && occupiedPads.includes(option.value)) {
                        option.disabled = true;
                        option.textContent = option.textContent + ' - Occupied';
                        hasDisabledOccupiedOption = true;
                    }
                });

                const occupiedVisitNotice = document.getElementById('occupiedVisitNotice');
                if (occupiedVisitNotice && hasDisabledOccupiedOption) {
                    occupiedVisitNotice.classList.remove('hidden');
                }

                visitPadSelect.addEventListener('change', function() {
                    if (this.value && occupiedPads.includes(this.value)) {
                        alert('This pad is already occupied and is not available for visits.');
                        this.value = '';
                    }
                });
            }
            
            // Setup payment method listener
            const downpaymentRadio = document.getElementById('downpayment');
            console.log('Downpayment radio element:', downpaymentRadio);
            
            if (downpaymentRadio) {
                console.log('Adding change listener to downpayment radio');
                
                // Get the parent label element as well
                const paymentLabel = downpaymentRadio.closest('label');
                console.log('Payment label element:', paymentLabel);
                
                downpaymentRadio.addEventListener('change', function() {
                    console.log('Downpayment radio changed, checked:', this.checked);
                    if (this.checked) {
                        console.log('Calling showPaymentModal()...');
                        setTimeout(() => showPaymentModal(), 100);
                    }
                });
                
                // Also add click listener as backup
                downpaymentRadio.addEventListener('click', function() {
                    console.log('Downpayment radio clicked');
                    if (this.checked) {
                        console.log('Calling showPaymentModal() from click...');
                        setTimeout(() => showPaymentModal(), 100);
                    }
                });
                
                // Add listener to the label as well
                if (paymentLabel) {
                    paymentLabel.addEventListener('click', function() {
                        console.log('Payment label clicked');
                        setTimeout(() => {
                            if (downpaymentRadio.checked) {
                                console.log('Radio is checked, showing modal');
                                showPaymentModal();
                            }
                        }, 150);
                    });
                }
            } else {
                console.error('Downpayment radio not found!');
            }
            
            // Add a test function that can be called from console
            window.testPaymentModal = function() {
                console.log('Test function called');
                showPaymentModal();
            };
            console.log('You can test the modal by typing: testPaymentModal() in the console');
            
            console.log('Page initialization complete');
        }
        
        // Load when page is ready - multiple methods to ensure it runs
        if (document.readyState === 'loading') {
            console.log('Document still loading, adding DOMContentLoaded listener');
            document.addEventListener('DOMContentLoaded', initializePage);
        } else {
            console.log('Document already ready, running initializePage immediately');
            initializePage();
        }
        
        // Backup: also use window.onload
        window.addEventListener('load', function() {
            console.log('Window load event fired');
            // Check if pad info is visible, if not, try loading again
            const infoBox = document.getElementById('selectedPadInfo');
            if (infoBox && infoBox.classList.contains('hidden')) {
                console.log('Info box still hidden on window load, trying to load pad again');
                loadSelectedPad();
            }
        });
        
        // Also try immediately in case everything is already loaded
        setTimeout(function() {
            console.log('Backup timeout check at 500ms');
            const infoBox = document.getElementById('selectedPadInfo');
            const padData = sessionStorage.getItem('selectedPad');
            if (padData && infoBox && infoBox.classList.contains('hidden')) {
                console.log('Pad data exists but info box still hidden, forcing load');
                loadSelectedPad();
            }
        }, 500);
        
        // Add global test functions for debugging
        window.testShowPadInfo = function() {
            console.log('=== TEST FUNCTION ===');
            const testPad = {
                id: 'A1',
                price: 2500,
                location: 'Vista Living Residences',
                goodFor: 'Good for 2'
            };
            populateApartmentDetails(testPad);
            console.log('Test pad info should now be visible');
        };
        
        window.checkSessionStorage = function() {
            const data = sessionStorage.getItem('selectedPad');
            console.log('SessionStorage data:', data);
            if (data) {
                console.log('Parsed:', JSON.parse(data));
            } else {
                console.log('No data in sessionStorage');
            }
        };
        
        console.log('=== DEBUGGING FUNCTIONS AVAILABLE ===');
        console.log('Type testShowPadInfo() to manually test the display');
        console.log('Type checkSessionStorage() to check stored pad data');
        
        // Function to clear selected pad
        function clearSelectedPad() {
            sessionStorage.removeItem('selectedPad');
            const infoBox = document.getElementById('selectedPadInfo');
            if (infoBox) {
                infoBox.classList.add('hidden');
            }
            const apartmentSelect = document.getElementById('apartmentSelect');
            if (apartmentSelect) {
                apartmentSelect.value = '';
                apartmentSelect.style.borderColor = '';
                apartmentSelect.style.backgroundColor = '';
            }
            
            // Clear the payment details Pad Name field
            const padNameField = document.getElementById('padName');
            if (padNameField) {
                padNameField.value = '';
                padNameField.style.borderColor = '';
                padNameField.style.backgroundColor = '';
                padNameField.removeAttribute('readonly');
            }
        }
        
        // Function to clear pad selection and hide details section
        function clearPadSelection() {
            if (confirm('Are you sure you want to clear the selected apartment?')) {
                sessionStorage.removeItem('selectedPad');
                const detailsSection = document.getElementById('apartment-details');
                if (detailsSection) {
                    detailsSection.style.display = 'none';
                }
                clearSelectedPad();
            }
        }
        
        // Dropdown functionality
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

        // Add scroll effect to navigation
        window.addEventListener('scroll', function() {
            const nav = document.querySelector('nav');
            if (window.scrollY > 100) {
                nav.classList.add('shadow-xl');
            } else {
                nav.classList.remove('shadow-xl');
            }
        });

        // Payment modal functions
        function showPaymentModal() {
            console.log('=== showPaymentModal called ===');
            const modal = document.getElementById('paymentModal');
            console.log('Payment modal element:', modal);
            
            if (modal) {
                // Get the selected pad ID from the form or session storage
                const apartmentSelectElement = document.getElementById('apartmentSelect');
                const selectedPadId = apartmentSelectElement?.value || 
                                     JSON.parse(sessionStorage.getItem('selectedPad') || '{}').id;
                
                console.log('Selected pad ID:', selectedPadId);
                console.log('Pads data available:', Object.keys(padsData));
                
                // Get the pad price and update the display
                if (selectedPadId && padsData[selectedPadId]) {
                    const pad = padsData[selectedPadId];
                    console.log('Found pad data:', pad);
                    
                    const amountElement = document.getElementById('paymentAmount');
                    const rateElement = document.getElementById('paymentRateAmount');
                    const depositElement = document.getElementById('paymentDepositAmount');
                    const totalElement = document.getElementById('paymentTotalAmount');
                    console.log('Payment amount element:', amountElement);
                    
                    const rentAmount = Number(pad.price || 0);
                    const depositAmount = rentAmount;
                    const totalAmount = rentAmount + depositAmount;

                    const formattedRent = '₱' + rentAmount.toLocaleString('en-PH', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    });
                    const formattedDeposit = '₱' + depositAmount.toLocaleString('en-PH', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    });
                    const formattedTotal = '₱' + totalAmount.toLocaleString('en-PH', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    });

                    if (amountElement) {
                        amountElement.textContent = formattedTotal;
                    }
                    if (rateElement) {
                        rateElement.textContent = formattedRent;
                    }
                    if (depositElement) {
                        depositElement.textContent = formattedDeposit;
                    }
                    if (totalElement) {
                        totalElement.textContent = formattedTotal;
                    }
                    console.log('✓ Updated payment summary to:', {
                        rent: formattedRent,
                        deposit: formattedDeposit,
                        total: formattedTotal
                    });
                } else {
                    console.warn('⚠️ No valid pad selected or pad data not found');
                    const zeroAmount = '₱0.00';
                    const amountElement = document.getElementById('paymentAmount');
                    const rateElement = document.getElementById('paymentRateAmount');
                    const depositElement = document.getElementById('paymentDepositAmount');
                    const totalElement = document.getElementById('paymentTotalAmount');

                    if (amountElement) {
                        amountElement.textContent = zeroAmount;
                    }
                    if (rateElement) {
                        rateElement.textContent = zeroAmount;
                    }
                    if (depositElement) {
                        depositElement.textContent = zeroAmount;
                    }
                    if (totalElement) {
                        totalElement.textContent = zeroAmount;
                    }
                }
                
                console.log('Modal classes before:', modal.className);
                modal.classList.add('show');
                console.log('Modal classes after:', modal.className);
                console.log('Modal computed display style:', window.getComputedStyle(modal).display);
                
                document.body.style.overflow = 'hidden';
                console.log('✓ Body overflow set to hidden');
                console.log('=== Payment modal should now be visible ===');
            } else {
                console.error('❌ Payment modal element not found in DOM!');
                console.log('Available elements with id containing modal:', 
                    Array.from(document.querySelectorAll('[id*=\"modal\"]')).map(el => el.id));
            }
        }

        function closePaymentModal() {
            console.log('Closing payment modal');
            const modal = document.getElementById('paymentModal');
            if (modal) {
                modal.classList.remove('show');
                document.body.style.overflow = 'auto';
            }
        }

        function selectPaymentMethod(method) {
            console.log('=== SELECT PAYMENT METHOD CALLED ===');
            console.log('Selected method:', method);
            selectedPaymentMethod = method;
            closePaymentModal();
            
            // If pay on arrival, submit the booking directly
            if (method === 'pay-arrival') {
                console.log('Pay on arrival selected, submitting booking...');
                submitBookingWithPaymentMethod('pay-arrival');
            } else {
                // Show e-wallet modal for GCash/PayMaya
                console.log('E-wallet selected, showing modal...');
                showEwalletModal();
            }
        }
        
        function submitBookingWithPaymentMethod(paymentMethod) {
            if (!bookingData) {
                alert('Booking data not found. Please try again.');
                return;
            }
            
            // Add payment method to booking data
            bookingData.payment = paymentMethod;
            
            // Create form and submit to backend
            const form = document.getElementById('bookingForm');
            
            // Add payment method to form
            const paymentInput = document.createElement('input');
            paymentInput.type = 'hidden';
            paymentInput.name = 'payment';
            paymentInput.value = paymentMethod;
            form.appendChild(paymentInput);
            
            // Submit the form
            form.submit();
        }

        function showEwalletModal() {
            console.log('=== SHOW EWALLET MODAL CALLED ===');
            const modal = document.getElementById('ewalletModal');
            console.log('Modal element:', modal);
            
            if (!modal) {
                console.error('ERROR: ewalletModal element not found!');
                alert('Payment modal not found. Please refresh the page and try again.');
                return;
            }
            
            const icon = document.getElementById('selectedPaymentIcon');
            const name = document.getElementById('selectedPaymentName');
            
            // Auto-fill pad name from sessionStorage if available
            const selectedPad = sessionStorage.getItem('selectedPad');
            if (selectedPad) {
                const pad = JSON.parse(selectedPad);
                
                // Update the display amounts in the Payment Details modal
                const displayRentElement = document.getElementById('displayRentAmount');
                const displayDepositElement = document.getElementById('displayDepositAmount');
                const displayTotalElement = document.getElementById('displayPaymentAmount');
                
                if (pad.price) {
                    const rentAmount = pad.price;
                    const depositAmount = pad.price; // Deposit equals one month rent
                    const totalAmount = rentAmount + depositAmount;
                    
                    // Display rent
                    if (displayRentElement) {
                        displayRentElement.textContent = '₱' + rentAmount.toLocaleString('en-PH', {
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2
                        });
                    }
                    
                    // Display deposit
                    if (displayDepositElement) {
                        displayDepositElement.textContent = '₱' + depositAmount.toLocaleString('en-PH', {
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2
                        });
                    }
                    
                    // Display total
                    if (displayTotalElement) {
                        displayTotalElement.textContent = '₱' + totalAmount.toLocaleString('en-PH', {
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2
                        });
                    }
                }
            } else {
                // Fallback: try to get from form select
                const selectedPadId = document.getElementById('apartmentSelect')?.value;
                if (selectedPadId && padsData[selectedPadId]) {
                    const pad = padsData[selectedPadId];
                    
                    const displayRentElement = document.getElementById('displayRentAmount');
                    const displayDepositElement = document.getElementById('displayDepositAmount');
                    const displayTotalElement = document.getElementById('displayPaymentAmount');
                    
                    if (pad.price) {
                        const rentAmount = pad.price;
                        const depositAmount = pad.price; // Deposit equals one month rent
                        const totalAmount = rentAmount + depositAmount;
                        
                        // Display rent
                        if (displayRentElement) {
                            displayRentElement.textContent = '₱' + rentAmount.toLocaleString('en-PH', {
                                minimumFractionDigits: 2,
                                maximumFractionDigits: 2
                            });
                        }
                        
                        // Display deposit
                        if (displayDepositElement) {
                            displayDepositElement.textContent = '₱' + depositAmount.toLocaleString('en-PH', {
                                minimumFractionDigits: 2,
                                maximumFractionDigits: 2
                            });
                        }
                        
                        // Display total
                        if (displayTotalElement) {
                            displayTotalElement.textContent = '₱' + totalAmount.toLocaleString('en-PH', {
                                minimumFractionDigits: 2,
                                maximumFractionDigits: 2
                            });
                        }
                    }
                }
            }
            
            console.log('Selected payment method:', selectedPaymentMethod);
            
            // Update payment method display
            const paymentNumberLabel = document.getElementById('paymentNumberLabel');
            const senderContactInput = document.getElementById('senderContact');
            
            if (icon && name) {
                const subtitle = document.getElementById('selectedPaymentSubtitle');
                
                if (selectedPaymentMethod === 'gcash') {
                    console.log('Setting up GCash display');
                    icon.className = 'w-12 h-12 bg-blue-500 rounded-lg flex items-center justify-center';
                    icon.innerHTML = '<i class="fas fa-mobile-alt text-white text-xl"></i>';
                    name.textContent = 'GCash';
                    if (subtitle) subtitle.textContent = 'Mobile Wallet';
                    if (paymentNumberLabel) paymentNumberLabel.textContent = 'GCASH NUMBER';
                    if (senderContactInput) senderContactInput.placeholder = 'Enter your GCash number';
                } else if (selectedPaymentMethod === 'paymaya') {
                    console.log('Setting up PayMaya display');
                    icon.className = 'w-12 h-12 bg-gradient-to-br from-green-500 to-green-600 rounded-lg flex items-center justify-center';
                    icon.innerHTML = '<i class="fas fa-wallet text-white text-xl"></i>';
                    name.textContent = 'PayMaya';
                    if (subtitle) subtitle.textContent = 'Digital Wallet';
                    if (paymentNumberLabel) paymentNumberLabel.textContent = 'MAYA NUMBER';
                    if (senderContactInput) senderContactInput.placeholder = 'Enter your Maya number';
                }
            } else {
                console.warn('Payment icon or name element not found');
            }
            
            // Reset form fields (keep user's name and contact pre-filled)
            document.getElementById('accountName').value = '<?= esc($user_full_name ?? '') ?>';
            document.getElementById('senderContact').value = '<?= esc($user_contact ?? '') ?>';
            document.getElementById('referenceNumber').value = '';
            document.getElementById('receiptUpload').value = '';
            const fileNameDisplay = document.getElementById('fileName');
            if (fileNameDisplay) {
                fileNameDisplay.classList.add('hidden');
            }
            const receiptPreview = document.getElementById('receiptPreview');
            if (receiptPreview) {
                receiptPreview.src = '';
                receiptPreview.classList.add('hidden');
            }
            
            console.log('About to show modal...');
            console.log('Modal classes before:', modal.className);
            modal.classList.add('show');
            document.body.style.overflow = 'hidden';
            console.log('Modal classes after:', modal.className);
            console.log('Modal display style:', window.getComputedStyle(modal).display);
            console.log('=== MODAL SHOULD NOW BE VISIBLE ===');
        }

        function closeEwalletModal() {
            console.log('Closing e-wallet modal');
            const modal = document.getElementById('ewalletModal');
            if (modal) {
                modal.classList.remove('show');
                document.body.style.overflow = 'auto';
            }
        }
        
        // File upload display
        document.getElementById('receiptUpload')?.addEventListener('change', function() {
            const file = this.files[0];
            const fileNameDisplay = document.getElementById('fileName');
            const preview = document.getElementById('receiptPreview');

            if (!file) {
                return;
            }

            const allowedTypes = ['image/png', 'image/jpeg', 'image/jpg', 'image/webp'];
            if (!allowedTypes.includes(file.type)) {
                alert('Please upload an image file only (PNG, JPG, JPEG, or WEBP).');
                this.value = '';
                if (fileNameDisplay) {
                    fileNameDisplay.classList.add('hidden');
                }
                if (preview) {
                    preview.src = '';
                    preview.classList.add('hidden');
                }
                return;
            }

            if (file.size > 5 * 1024 * 1024) {
                alert('Receipt image must be 5MB or smaller.');
                this.value = '';
                if (fileNameDisplay) {
                    fileNameDisplay.classList.add('hidden');
                }
                if (preview) {
                    preview.src = '';
                    preview.classList.add('hidden');
                }
                return;
            }

            if (fileNameDisplay) {
                fileNameDisplay.textContent = 'Selected: ' + file.name;
                fileNameDisplay.classList.remove('hidden');
            }

            if (preview) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                };
                reader.readAsDataURL(file);
            }
        });
        
        function proceedPayment() {
            // Validate payment form
            const accountName = document.getElementById('accountName').value;
            const senderContact = document.getElementById('senderContact').value;
            
            // Get security deposit from the breakdown display
            const securityDepositText = document.getElementById('displayDepositAmount').textContent;
            const securityDeposit = parseFloat(securityDepositText.replace('₱', '').replace(/,/g, '')) || 0;
            
            const referenceNumber = document.getElementById('referenceNumber').value;
            const receiptUpload = document.getElementById('receiptUpload').files[0];
            
            // Get total amount
            const totalAmount = parseFloat(document.getElementById('displayPaymentAmount').textContent.replace('₱', '').replace(/,/g, ''));
            const amountPaid = totalAmount;
            
            if (!accountName || !senderContact || !referenceNumber || !receiptUpload) {
                alert('Please fill in all required payment details');
                return;
            }

            if (!selectedPaymentMethod) {
                alert('Please select a payment method first.');
                return;
            }
            
            // Add payment details to booking data
            if (bookingData) {
                bookingData.payment = selectedPaymentMethod;
                bookingData.accountName = accountName;
                bookingData.senderContact = senderContact;
                bookingData.amountPaid = amountPaid;
                bookingData.depositAmount = securityDeposit;
                bookingData.referenceNumber = referenceNumber;
                bookingData.paymentOption = 'full';
            }
            
            // Submit booking with regular form submit for reliable redirect + flash message behavior.
            submitFormWithPayment();
            
            // Close modal
            closeEwalletModal();
        }
        
        function submitFormWithPayment() {
            const form = document.getElementById('bookingForm');
            if (!form) {
                alert('Booking form not found. Please refresh and try again.');
                return;
            }
            
            const totalAmount = parseFloat(document.getElementById('displayPaymentAmount').textContent.replace('₱', '').replace(/,/g, ''));
            const amountPaid = totalAmount;

            const securityDepositText = document.getElementById('displayDepositAmount').textContent;
            const securityDepositAmount = parseFloat(securityDepositText.replace('₱', '').replace(/,/g, '')) || 0;

            const setHidden = function(name, value) {
                let input = form.querySelector('input[name="' + name + '"]');
                if (!input) {
                    input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = name;
                    form.appendChild(input);
                }
                input.value = value;
            };
            
            setHidden('payment', selectedPaymentMethod);
            setHidden('accountName', document.getElementById('accountName').value);
            setHidden('senderContact', document.getElementById('senderContact').value);
            setHidden('amountPaid', amountPaid);
            setHidden('depositAmount', securityDepositAmount);
            setHidden('referenceNumber', document.getElementById('referenceNumber').value);
            setHidden('paymentOption', 'full');

            form.submit();
        }



        // Payment option listeners are now handled in initializePage()

        // Set minimum start date to 7 days from today (move-in lead time)
        const minStartDateObj = new Date();
        minStartDateObj.setDate(minStartDateObj.getDate() + 7);
        const minStartDate = toISODate(minStartDateObj);
        const startDateInput = document.querySelector('input[name="startDate"]');
        const endDateInput = document.querySelector('input[name="endDate"]');

        function toISODate(dateObj) {
            const year = dateObj.getFullYear();
            const month = String(dateObj.getMonth() + 1).padStart(2, '0');
            const day = String(dateObj.getDate()).padStart(2, '0');
            return `${year}-${month}-${day}`;
        }

        function addMonthsToDate(dateString, monthsToAdd) {
            const base = new Date(dateString + 'T00:00:00');
            const day = base.getDate();
            const result = new Date(base);

            result.setMonth(result.getMonth() + monthsToAdd);

            // Handle end-of-month overflow (e.g., Aug 31 + 6 months)
            if (result.getDate() < day) {
                result.setDate(0);
            }

            return result;
        }

        function getMinimumEndDateFromStart() {
            if (!startDateInput || !startDateInput.value) {
                return null;
            }
            return addMonthsToDate(startDateInput.value, 6);
        }
        
        if (startDateInput) {
            startDateInput.min = minStartDate;
            startDateInput.addEventListener('change', function() {
                if (endDateInput) {
                    const minimumEndDate = getMinimumEndDateFromStart();
                    if (!minimumEndDate) {
                        return;
                    }

                    const minimumEndDateStr = toISODate(minimumEndDate);
                    endDateInput.min = minimumEndDateStr;

                    if (!endDateInput.value || endDateInput.value < minimumEndDateStr) {
                        endDateInput.value = minimumEndDateStr;
                    }
                }
            });
        }

        if (endDateInput) {
            const autoSetMinimumEndDate = function() {
                const minimumEndDate = getMinimumEndDateFromStart();
                if (!minimumEndDate) {
                    return;
                }

                const minimumEndDateStr = toISODate(minimumEndDate);
                endDateInput.min = minimumEndDateStr;

                if (!endDateInput.value || endDateInput.value < minimumEndDateStr) {
                    endDateInput.value = minimumEndDateStr;
                }
            };

            endDateInput.addEventListener('focus', autoSetMinimumEndDate);
            endDateInput.addEventListener('click', autoSetMinimumEndDate);
        }

        // Store booking data temporarily
        let bookingData = null;

        // Attach form submission handler
        function attachFormHandler() {
            const bookingForm = document.getElementById('bookingForm');
            if (bookingForm) {
                // Remove any existing event listeners
                bookingForm.onsubmit = null;
                
                bookingForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    console.log('=== BOOKING FORM SUBMITTED ===');
                    
                    // Get form data
                    const formData = new FormData(this);
                    const data = {};
                    for (let [key, value] of formData.entries()) {
                        if (key !== 'receipt') { // Skip file for validation
                            data[key] = value;
                        }
                    }
                    
                    console.log('Form data:', data);
                    
                    // Validate dates
                    const selectedStartDate = new Date(data.startDate + 'T00:00:00');
                    const minimumStartDate = new Date(minStartDate + 'T00:00:00');
                    if (selectedStartDate < minimumStartDate) {
                        alert('Move-in date must be at least 7 days from today.');
                        return;
                    }

                    if (new Date(data.endDate) <= new Date(data.startDate)) {
                        alert('End date must be after start date');
                        return;
                    }
                    
                    // Calculate rental duration
                    const start = new Date(data.startDate);
                    const end = new Date(data.endDate);
                    const duration = Math.ceil((end - start) / (1000 * 60 * 60 * 24));
                    const months = Math.ceil(duration / 30);
                    
                    if (months < 6) {
                        alert('Minimum rental period is 6 months');
                        return;
                    }
                    
                    if (months > 12) {
                        alert('Maximum rental period is 12 months');
                        return;
                    }
                    
                    // Store booking data
                    bookingData = data;
                    console.log('Booking data stored:', bookingData);
                    
                    // Show payment selection modal
                    console.log('Calling showPaymentModal...');
                    showPaymentModal();
                });
                console.log('✓ Booking form event listener attached successfully');
                return true;
            } else {
                console.error('❌ Booking form not found!');
                return false;
            }
        }

        // Add animation on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -100px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-slide-up');
                }
            });
        }, observerOptions);

        document.querySelectorAll('.form-section').forEach(section => {
            observer.observe(section);
        });

        // Tab Switching Function
        function switchTab(tabName) {
            console.log('=== Switching to tab:', tabName, '===');
            
            // Get tab buttons
            const bookingBtn = document.getElementById('bookingTabBtn');
            const visitBtn = document.getElementById('visitTabBtn');
            
            // Get tab contents
            const bookingContent = document.getElementById('bookingTabContent');
            const visitContent = document.getElementById('visitTabContent');
            
            console.log('Tab elements:', {
                bookingBtn,
                visitBtn,
                bookingContent,
                visitContent
            });
            
            if (tabName === 'booking') {
                // Show booking tab
                if (bookingBtn) bookingBtn.classList.add('active');
                if (visitBtn) visitBtn.classList.remove('active');
                if (bookingContent) bookingContent.classList.add('active');
                if (visitContent) visitContent.classList.remove('active');
                console.log('✓ Switched to booking tab');
            } else if (tabName === 'visit') {
                // Show visit tab
                if (visitBtn) visitBtn.classList.add('active');
                if (bookingBtn) bookingBtn.classList.remove('active');
                if (visitContent) visitContent.classList.add('active');
                if (bookingContent) bookingContent.classList.remove('active');
                console.log('✓ Switched to visit tab');
            }
        }

        // Check URL parameters on page load to switch to visit tab if needed
        window.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const tab = urlParams.get('tab');
            const padId = urlParams.get('pad');
            
            if (tab === 'visit') {
                switchTab('visit');
                
                // Pre-select the pad in the visit tab dropdown if pad parameter exists
                if (padId) {
                    const visitPadSelect = document.getElementById('visit_pad_id');
                    if (visitPadSelect) {
                        if (occupiedPads.includes(padId)) {
                            alert('This pad is already occupied and is not available for visits.');
                            visitPadSelect.value = '';
                        } else {
                            // Set the selected value to the pad ID
                            visitPadSelect.value = padId;
                        }
                    }
                }
            }
        });
    </script>
    <?= view('Customer/partials/realtime_notifications') ?>
</body>
</html>