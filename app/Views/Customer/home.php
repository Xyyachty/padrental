<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vista Living - Home</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
        .hero-bg {
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('<?= base_url("Images/asd.webp") ?>');
            background-size: cover;
            background-position: center;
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
    $showRenewalLockedBadgeFlag = !empty($showRenewalLockedBadge);
    $renewalLockBadgeTitle = trim((string) ($renewalLockBadgeText ?? 'Door Locked: Unpaid Dues'));
    $renewalLockBadgeMessage = trim((string) ($renewalWarningMessage ?? ''));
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
                        <a href="<?= base_url('customer/home') ?>" class="nav-link text-steel-blue hover:text-aqua font-medium text-lg active">Home</a>
                        <a href="<?= base_url('customer/pads') ?>" class="nav-link text-steel-blue hover:text-aqua font-medium text-lg">Our Pads</a>
                        <a href="<?= base_url('customer/schedule') ?>" class="nav-link text-steel-blue hover:text-aqua font-medium text-lg">Schedule</a>
                        <a href="<?= base_url('customer/rents') ?>" class="nav-link text-steel-blue hover:text-aqua font-medium text-lg">Bookings</a>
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
                                <div class="p-4 border-b border-gray-200 flex items-center justify-between gap-2">
                                    <h3 class="font-semibold text-steel-blue">Notifications</h3>
                                    <?php if ($notificationCountValue > 0): ?>
                                        <form method="post" action="<?= site_url('customer/notifications/read-all') ?>" onclick="event.stopPropagation();">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="text-xs text-aqua hover:underline font-semibold">Mark all as read</button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                                <div class="max-h-80 overflow-y-auto">
                                    <?php if (!empty($notificationItems)): ?>
                                        <?php foreach (array_slice($notificationItems, 0, 8) as $item): ?>
                                            <?php
                                            $type = strtolower((string)($item['type'] ?? 'info'));
                                            $isRead = (bool) ($item['is_read'] ?? false);
                                            $titleClass = 'text-steel-blue';
                                            if ($type === 'danger') {
                                                $titleClass = 'text-red-600';
                                            } elseif ($type === 'warning') {
                                                $titleClass = 'text-amber-600';
                                            } elseif ($type === 'success') {
                                                $titleClass = 'text-green-600';
                                            }
                                            ?>
                                            <div class="p-4 border-b border-gray-100 <?= $isRead ? 'bg-white' : 'bg-slate-50' ?>">
                                                <a href="<?= !empty($item['id']) ? site_url('customer/notifications/open/' . (int) $item['id']) : site_url('customer/notifications') ?>" class="block hover:bg-frozen-lake rounded-md px-2 py-1 -mx-2 -my-1 cursor-pointer">
                                                    <p class="text-sm font-medium <?= $titleClass ?>\"><?= esc($item['title'] ?? 'Notification') ?></p>
                                                    <p class="text-xs text-gray-500 mt-1\"><?= esc($item['message'] ?? '') ?></p>
                                                    <p class="text-xs text-aqua mt-1\"><?= !empty($item['date']) ? date('M d, Y g:i A', strtotime((string)$item['date'])) : 'N/A' ?></p>
                                                </a>

                                                <?php if (!$isRead && !empty($item['id'])): ?>
                                                    <form method="post" action="<?= site_url('customer/notifications/read/' . (int) $item['id']) ?>" class="mt-2" onclick="event.stopPropagation();">
                                                        <?= csrf_field() ?>
                                                        <button type="submit" class="text-xs text-aqua hover:underline font-semibold">Mark as read</button>
                                                    </form>
                                                <?php endif; ?>
                                            </div>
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
                                    <a href="javascript:void(0)" class="block px-4 py-2 text-sm text-steel-blue hover:bg-frozen-lake">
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

    <!-- Hero Section -->
    <section id="home" class="hero-bg min-h-screen flex items-center">
        <div class="container mx-auto px-4 text-center text-bright-snow">
            <h2 class="text-5xl md:text-7xl font-bold mb-6 animate-slide-up" style="font-family: 'Poppins', sans-serif; text-shadow: 2px 2px 8px rgba(0,0,0,0.7);">Welcome to <span class="text-aqua">Vista Living</span></h2>
            <p class="text-xl md:text-2xl mb-8 opacity-90 animate-slide-up" style="animation-delay: 0.2s; text-shadow: 2px 2px 6px rgba(0,0,0,0.7);">Discover 10 exclusive premium pads</p>
            <?php if ($showRenewalLockedBadgeFlag): ?>
                <div class="mb-4 animate-slide-up" style="animation-delay: 0.3s;">
                    <span class="inline-flex items-center gap-2 bg-red-600/90 text-white border border-red-300 px-5 py-2 rounded-full text-sm md:text-base font-bold shadow-lg">
                        <i class="fas fa-lock"></i>
                        <?= esc($renewalLockBadgeTitle) ?>
                    </span>
                    <p class="mt-3 text-sm md:text-base text-red-100 font-semibold" style="text-shadow: 1px 1px 4px rgba(0,0,0,0.6);">
                        <?= esc($renewalLockBadgeMessage !== '' ? $renewalLockBadgeMessage : 'Renewal is not available yet. Please pay your overdue rent first.') ?>
                    </p>
                </div>
            <?php endif; ?>
            <div class="flex flex-col md:flex-row gap-4 justify-center animate-slide-up" style="animation-delay: 0.4s">
                <a href="<?= base_url('customer/pads') ?>" class="bg-bright-snow text-steel-blue px-8 py-4 rounded-full font-semibold hover:bg-opacity-90 transition transform hover:scale-105">
                    Explore Pads
                </a>
                <a href="#about" class="border-2 border-bright-snow text-bright-snow px-8 py-4 rounded-full font-semibold hover:bg-bright-snow hover:text-steel-blue transition">
                    Learn More
                </a>
            </div>
        </div>
    </section>

    <!-- Features Preview Section -->
    <section class="py-20 bg-frozen-lake">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto text-center mb-12">
                <h3 class="text-4xl font-bold text-steel-blue mb-4">Featured Rooms</h3>
                <div class="w-24 h-1 bg-gradient-to-r from-steel-blue to-aqua mx-auto mb-6"></div>
                <p class="text-lg text-ash-grey leading-relaxed">
                    Explore our carefully curated selection of premium pads. Each space is designed to provide 
                    the perfect blend of comfort, style, and modern amenities for your ideal living experience.
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-6xl mx-auto">
                <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 group">
                    <div class="relative h-64 bg-steel-blue flex items-center justify-center">
                        <div class="absolute top-4 right-4 bg-aqua text-white px-3 py-1 rounded-full text-sm font-semibold">
                            Available
                        </div>
                        <span class="text-6xl font-bold text-white">A1</span>
                    </div>
                    <div class="p-6">
                        <h4 class="text-2xl font-bold text-steel-blue mb-2">A1 - Skyline Suite</h4>
                        <p class="text-ash-grey mb-4">Perfect for individuals seeking a cozy, modern space with all essentials included.</p>
                        <a href="<?= base_url('customer/pads') ?>" class="block text-center bg-gradient-to-r from-steel-blue to-aqua text-white py-3 rounded-full font-semibold hover:shadow-lg hover:scale-105 transition-all duration-300">
                            View Details
                        </a>
                    </div>
                </div>
                
                <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 group">
                    <div class="relative h-64 bg-steel-blue flex items-center justify-center">
                        <div class="absolute top-4 right-4 bg-aqua text-white px-3 py-1 rounded-full text-sm font-semibold">
                            Available
                        </div>
                        <span class="text-6xl font-bold text-white">A2</span>
                    </div>
                    <div class="p-6">
                        <h4 class="text-2xl font-bold text-steel-blue mb-2">A2 - Garden View</h4>
                        <p class="text-ash-grey mb-4">Spacious layout with separate living areas, ideal for couples or small families.</p>
                        <a href="<?= base_url('customer/pads') ?>" class="block text-center bg-gradient-to-r from-steel-blue to-aqua text-white py-3 rounded-full font-semibold hover:shadow-lg hover:scale-105 transition-all duration-300">
                            View Details
                        </a>
                    </div>
                </div>
                
                <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 group">
                    <div class="relative h-64 bg-steel-blue flex items-center justify-center">
                        <div class="absolute top-4 right-4 bg-aqua text-white px-3 py-1 rounded-full text-sm font-semibold">
                            Available
                        </div>
                        <span class="text-6xl font-bold text-white">B1</span>
                    </div>
                    <div class="p-6">
                        <h4 class="text-2xl font-bold text-steel-blue mb-2">B1 - Penthouse Elite</h4>
                        <p class="text-ash-grey mb-4">Premium living with extra space, perfect for families or those who love to entertain.</p>
                        <a href="<?= base_url('customer/pads') ?>" class="block text-center bg-gradient-to-r from-steel-blue to-aqua text-white py-3 rounded-full font-semibold hover:shadow-lg hover:scale-105 transition-all duration-300">
                            View Details
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Us Section -->
    <section id="about" class="py-20 bg-white overflow-hidden">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-0 items-center">
            <div class="pl-8 md:pl-20 pr-8">
                <h3 class="text-4xl font-bold text-steel-blue mb-4">About Us</h3>
                <div class="w-24 h-1 bg-gradient-to-r from-steel-blue to-aqua mb-6"></div>
                <h4 class="text-2xl font-bold text-steel-blue mb-4">Your Home Away From Home</h4>
                <p class="text-ash-grey mb-6 leading-relaxed">
                    Vista Living is dedicated to providing exceptional rental experiences for individuals and families seeking premium accommodations. 
                    With 10 carefully curated pads, we offer a range of options from cozy studios to spacious two-bedroom units.
                </p>
                <p class="text-ash-grey mb-6 leading-relaxed">
                    Our mission is to create comfortable, modern living spaces that feel like home. Every apartment is thoughtfully designed 
                    with high-quality furnishings, modern amenities, and attention to detail that makes all the difference.
                </p>
                
                <div class="space-y-4">
                    <div class="flex items-start">
                        <div class="w-12 h-12 bg-pear rounded-lg flex items-center justify-center mr-4 flex-shrink-0">
                            <i class="fas fa-check text-steel-blue text-xl"></i>
                        </div>
                        <div>
                            <h5 class="font-semibold text-steel-blue mb-1">Premium Quality</h5>
                            <p class="text-sm text-ash-grey">High-end finishes and modern amenities in every unit</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start">
                        <div class="w-12 h-12 bg-pear rounded-lg flex items-center justify-center mr-4 flex-shrink-0">
                            <i class="fas fa-check text-steel-blue text-xl"></i>
                        </div>
                        <div>
                            <h5 class="font-semibold text-steel-blue mb-1">Prime Location</h5>
                            <p class="text-sm text-ash-grey">Conveniently located with easy access to everything you need</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start">
                        <div class="w-12 h-12 bg-pear rounded-lg flex items-center justify-center mr-4 flex-shrink-0">
                            <i class="fas fa-check text-steel-blue text-xl"></i>
                        </div>
                        <div>
                            <h5 class="font-semibold text-steel-blue mb-1">24/7 Support</h5>
                            <p class="text-sm text-ash-grey">Dedicated team ready to assist you anytime</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="-mr-32">
                <div class="relative w-full h-[600px]" style="border-radius: 50% 50% 40% 60% / 60% 40% 60% 40%; overflow: hidden; box-shadow: 0 20px 60px rgba(0,0,0,0.15);">
                    <img src="<?= base_url('Images/asd.webp') ?>" alt="Vista Living Building" class="w-full h-full object-cover">
                </div>
            </div>
        </div>
    </section>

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
                        <li><a href="<?= base_url('customer/home') ?>" class="hover:underline">Home</a></li>
                        <li><a href="<?= base_url('customer/pads') ?>" class="hover:underline">Our Pads</a></li>
                        <li><a href="<?= base_url('customer/rents') ?>" class="hover:underline">Rent</a></li>
                        <li><a href="<?= base_url('customer/history') ?>" class="hover:underline">Contact Us</a></li>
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
                        <a href="#" class="w-10 h-10 bg-bright-snow bg-opacity-20 rounded-full flex items-center justify-center hover:bg-opacity-30 transition">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-bright-snow bg-opacity-20 rounded-full flex items-center justify-center hover:bg-opacity-30 transition">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-bright-snow bg-opacity-20 rounded-full flex items-center justify-center hover:bg-opacity-30 transition">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-bright-snow bg-opacity-20 rounded-full flex items-center justify-center hover:bg-opacity-30 transition">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="text-center pt-6 border-t border-white border-opacity-20">
                <p class="text-sm opacity-75">&copy; 2024 Vista Living. All rights reserved. | 10 Premium Apartments Available</p>
            </div>
        </div>
    </footer>

    <script>
        // Show welcome message after signup or login
        <?php if(session()->getFlashdata('show_welcome')): ?>
            Swal.fire({
                title: 'Welcome, <?= esc(session()->get('user_first_name') ?? 'Guest') ?>!',
                text: 'Welcome to Vista Living! Enjoy browsing our premium apartments.',
                icon: 'success',
                confirmButtonText: 'Get Started',
                confirmButtonColor: '#4682B4',
                allowOutsideClick: false,
                backdrop: true
            });
        <?php endif; ?>
    </script>

    <?= view('Customer/partials/realtime_notifications') ?>
</body>
</html>
