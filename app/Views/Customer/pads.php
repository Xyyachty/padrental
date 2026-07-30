<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Pads - Vista Living</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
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
                        'steel-blue': '#4682B4',
                        'accent-hover': '#5a9fd4' // A slightly lighter steel-blue for hover
                    },
                    animation: {
                        'slide-up': 'slideUp 0.5s ease-out'
                    },
                    keyframes: {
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
        .room-card {
            transition: all 0.3s ease;
        }
        .room-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 12px 24px rgba(70, 130, 180, 0.2);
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
        
        /* --- PAD MODAL: LANDSCAPE REDESIGN --- */
        #padModal {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease, visibility 0.3s ease;
        }

        #padModal.show {
            opacity: 1;
            visibility: visible;
        }

        .modal-backdrop {
            backdrop-filter: blur(10px);
            transition: opacity 0.3s ease;
            background:
                radial-gradient(circle at 20% 20%, rgba(0, 255, 255, 0.18), transparent 42%),
                radial-gradient(circle at 80% 80%, rgba(70, 130, 180, 0.2), transparent 45%),
                rgba(17, 40, 56, 0.42);
        }

        .modal-content {
            transform: translateY(24px) scale(0.98);
            opacity: 0;
            transition: transform 0.3s ease, opacity 0.3s ease;
            width: min(1120px, 96vw);
            min-height: 560px;
            max-height: 92vh;
            display: grid;
            grid-template-columns: 1.1fr 1fr;
            overflow: hidden;
            border-radius: 1.4rem;
            border: 1px solid rgba(70, 130, 180, 0.22);
            background: linear-gradient(120deg, #f7fcff 0%, #eef9fb 48%, #f2f9ff 100%);
            box-shadow: 0 22px 56px rgba(36, 78, 110, 0.24), inset 0 1px 0 rgba(255, 255, 255, 0.82);
            position: relative;
        }

        #padModal.show .modal-content {
            transform: translateY(0) scale(1);
            opacity: 1;
        }

        .modal-image-container {
            position: relative;
            min-height: 560px;
            overflow: hidden;
            border-right: 1px solid rgba(70, 130, 180, 0.2);
            background: #dff3f8;
        }

        .modal-image-container::after {
            content: '';
            position: absolute;
            inset: 0;
            background:
                linear-gradient(90deg, rgba(17, 42, 60, 0.06) 0%, rgba(17, 42, 60, 0.34) 100%),
                linear-gradient(180deg, rgba(11, 35, 54, 0.08) 0%, rgba(11, 35, 54, 0.28) 100%);
            pointer-events: none;
        }

        .modal-image-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.7s ease;
            filter: saturate(0.95) contrast(1.05);
        }

        .modal-image-container:hover img {
            transform: scale(1.03);
        }

        .modal-floor-tag {
            position: absolute;
            top: 1.15rem;
            left: 1.15rem;
            z-index: 3;
            padding: 0.45rem 0.75rem;
            border-radius: 0.7rem;
            font-size: 0.8rem;
            font-weight: 600;
            color: #4682B4;
            border: 1px solid rgba(70, 130, 180, 0.3);
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(6px);
        }

        .modal-close-btn {
            position: absolute;
            top: 0.9rem;
            right: 0.9rem;
            z-index: 4;
            width: 2.3rem;
            height: 2.3rem;
            border-radius: 999px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #2f5e86;
            background: rgba(255, 255, 255, 0.88);
            border: 1px solid rgba(70, 130, 180, 0.3);
            transition: all 0.25s ease;
        }

        .modal-close-btn:hover {
            color: #ffffff;
            background: #4682B4;
            transform: rotate(90deg);
        }

        .modal-details-panel {
            padding: 2rem 2.1rem;
            color: #244f71;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow-y: auto;
            background:
                linear-gradient(180deg, rgba(255, 255, 255, 0.98) 0%, rgba(241, 250, 255, 0.98) 100%),
                radial-gradient(circle at 85% 12%, rgba(0, 255, 255, 0.12), transparent 45%);
        }

        .modal-kicker {
            font-size: 0.78rem;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: #00AFC7;
            margin-bottom: 0.45rem;
            font-weight: 600;
        }

        .modal-title {
            font-size: clamp(2rem, 3vw, 2.7rem);
            line-height: 1.1;
            color: #1f4f75;
            font-weight: 700;
            margin-bottom: 0.35rem;
        }

        .modal-subtitle {
            color: #557a96;
            font-size: 0.98rem;
            margin-bottom: 0.95rem;
        }

        .modal-goodfor-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.45rem 0.8rem;
            border-radius: 0.6rem;
            border: 1px solid rgba(70, 130, 180, 0.25);
            background: rgba(0, 255, 255, 0.1);
            color: #245f84;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .modal-spec-grid {
            margin-top: 1.45rem;
            padding-top: 1.35rem;
            border-top: 1px solid rgba(70, 130, 180, 0.16);
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.85rem;
        }

        .modal-spec-card {
            padding: 0.8rem 0.85rem;
            border-radius: 0.75rem;
            background: rgba(224, 247, 250, 0.72);
            border: 1px solid rgba(70, 130, 180, 0.14);
        }

        .modal-spec-label {
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #6a8ca6;
            margin-bottom: 0.2rem;
        }

        .modal-spec-value {
            color: #1f4f75;
            font-weight: 700;
            font-size: 1.35rem;
            line-height: 1.2;
        }

        .modal-description {
            margin-top: 1rem;
            color: #567990;
            font-size: 0.93rem;
            line-height: 1.6;
        }

        .modal-price-row {
            margin-top: 1.35rem;
            padding-top: 1.1rem;
            border-top: 1px solid rgba(70, 130, 180, 0.16);
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 1rem;
        }

        .modal-price-label {
            color: #6689a3;
            font-size: 0.85rem;
            margin-bottom: 0.15rem;
        }

        .modal-price-value {
            color: #1f4f75;
            font-size: 2.3rem;
            line-height: 1;
            font-weight: 700;
        }

        .modal-price-value span {
            color: #5e7f95;
            font-size: 1.05rem;
            margin-left: 0.22rem;
        }

        .modal-actions {
            margin-top: 1.2rem;
            display: flex;
            gap: 0.75rem;
        }

        .modal-primary-btn,
        .modal-secondary-btn {
            flex: 1;
            border-radius: 0.8rem;
            font-size: 1rem;
            font-weight: 600;
            padding: 0.82rem 1rem;
            transition: all 0.25s ease;
        }

        .modal-primary-btn {
            background: linear-gradient(135deg, #4682B4 0%, #00FFFF 100%);
            color: #0c2940;
            border: 1px solid transparent;
            box-shadow: 0 10px 22px rgba(70, 130, 180, 0.28);
        }

        .modal-primary-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 16px 30px rgba(70, 130, 180, 0.35);
        }

        .modal-secondary-btn {
            border: 1px solid rgba(70, 130, 180, 0.3);
            color: #2f5e86;
            background: rgba(224, 247, 250, 0.76);
        }

        .modal-secondary-btn:hover {
            border-color: rgba(70, 130, 180, 0.55);
            background: rgba(194, 237, 248, 0.92);
        }

        @media (max-width: 1024px) {
            .modal-content {
                grid-template-columns: 1fr;
                width: min(780px, 96vw);
                min-height: 0;
                max-height: 92vh;
                overflow-y: auto;
            }

            .modal-image-container {
                min-height: 280px;
                max-height: 330px;
                border-right: 0;
                border-bottom: 1px solid rgba(70, 130, 180, 0.2);
            }

            .modal-details-panel {
                overflow: visible;
                padding: 1.4rem 1.3rem;
            }

            .modal-actions {
                flex-direction: column;
            }
        }

        /* --- CUSTOM SCROLLBAR STYLES --- */
        /* For Webkit browsers (Chrome, Safari, Edge) */
        ::-webkit-scrollbar {
            width: 10px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: var(--steel-blue);
            border-radius: 5px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--accent-hover);
        }
        
        /* For Firefox */
        html {
            scrollbar-width: thin;
            scrollbar-color: var(--steel-blue) transparent;
        }

        /* Applying custom scrollbar to the modal content specifically */
        .modal-content::-webkit-scrollbar-track {
            background: #f1f1f1; /* Light grey for better visibility on white modal */
        }
        .modal-content {
            scrollbar-color: var(--steel-blue) #f1f1f1;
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
    <nav class="fixed top-0 w-full bg-bright-snow shadow-lg z-40">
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
                        <a href="<?= site_url('customer/pads') ?>" class="nav-link text-steel-blue hover:text-aqua font-medium text-lg active">Our Pads</a>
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

    <!-- Page Header -->
    <section class="bg-gradient-to-br from-steel-blue to-aqua py-20 mt-16">
        <div class="container mx-auto px-4 text-center text-bright-snow">
            <h2 class="text-4xl md:text-5xl font-bold mb-4">Our 10 Exclusive Pads</h2>
            <p class="text-xl opacity-90">Each pad is uniquely designed to provide the perfect balance of luxury and comfort</p>
        </div>
    </section>

    <!-- Pads Section -->
    <section id="pads" class="py-20 bg-bright-snow">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-6" id="pad-grid">
                <!-- Cards are generated by JS -->
            </div>
        </div>
    </section>

    <!-- NEW REDESIGNED MODAL -->
    <div id="padModal" class="fixed inset-0 z-50 hidden">
        <div class="modal-backdrop absolute inset-0 bg-black bg-opacity-60"></div>
        <div class="modal-content relative">
            <!-- Close Button -->
            <button onclick="closeModal()" class="modal-close-btn z-10">
                <i class="fas fa-times text-xl"></i>
            </button>

            <!-- Modal Image -->
            <div class="modal-image-container">
                <div class="modal-floor-tag" id="modal-floor-tag">Floor N/A</div>
                <img id="modal-image" src="" alt="Pad" onerror="this.src='<?= base_url('Images/ROOM1.jpg') ?>'; this.onerror=null;">
            </div>

            <!-- Modal Details -->
            <div class="modal-details-panel">
                <div>
                    <p class="modal-kicker" id="modal-location"></p>
                    <h3 id="modal-title" class="modal-title"></h3>
                    <p id="modal-description" class="modal-subtitle"></p>

                    <div class="modal-goodfor-chip">
                        <i class="fas fa-users"></i>
                        <span id="modal-goodfor"></span>
                    </div>

                    <div class="modal-spec-grid">
                        <div class="modal-spec-card">
                            <p class="modal-spec-label">Pad Size</p>
                            <p class="modal-spec-value" id="modal-padsize"></p>
                        </div>
                        <div class="modal-spec-card">
                            <p class="modal-spec-label">Bedrooms</p>
                            <p class="modal-spec-value" id="modal-bedrooms"></p>
                        </div>
                        <div class="modal-spec-card">
                            <p class="modal-spec-label">Bathroom</p>
                            <p class="modal-spec-value" id="modal-bathroom"></p>
                        </div>
                        <div class="modal-spec-card">
                            <p class="modal-spec-label">Floor</p>
                            <p class="modal-spec-value" style="font-size: 1.05rem;" id="modal-floor"></p>
                        </div>
                        <div class="modal-spec-card">
                            <p class="modal-spec-label">Location</p>
                            <p class="modal-spec-value" style="font-size: 1.05rem;" id="modal-location-inline"></p>
                        </div>
                        <div class="modal-spec-card" style="grid-column: span 2;">
                            <p class="modal-spec-label">Assigned Caretaker</p>
                            <p class="modal-spec-value" style="font-size: 1.05rem;" id="modal-caretaker"></p>
                        </div>
                    </div>

                    <p class="modal-description">
                        Designed for practical city living with clean lines, efficient layout, and comfort-focused amenities.
                    </p>
                </div>

                <div>
                    <div class="modal-price-row">
                        <div>
                            <p class="modal-price-label">Price per Month</p>
                            <p class="modal-price-value">₱<span id="modal-price"></span><span>/ month</span></p>
                        </div>
                    </div>

                    <div class="modal-actions">
                        <button id="schedule-visit-btn" onclick="goToScheduleVisitPage()" class="modal-secondary-btn">
                            <i class="fas fa-calendar-check mr-2"></i>Schedule a Visit
                        </button>
                        <button id="book-now-btn" onclick="goToBookingPage()" class="modal-primary-btn">
                            <i class="fas fa-bookmark mr-2"></i>Rent Now
                        </button>
                    </div>
                </div>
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
                        <li><a href="<?= site_url('tenants/home') ?>" class="hover:underline">Home</a></li>
                        <li><a href="<?= site_url('tenants/pads') ?>" class="hover:underline">Our Pads</a></li>
                        <li><a href="<?= site_url('tenants/rents') ?>" class="hover:underline">Rent</a></li>
                        <li><a href="<?= site_url('tenants/history') ?>" class="hover:underline">Contact Us</a></li>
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
                        <a href="https://instagram.com" target="_blank" class="w-10 h-10 bg-bright-snow bg-opacity-20 rounded-full flex items-center justify-center hover:bg-opacity-30 transition">
                            <i class="fab fa-instagram"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="text-center">
                <p class="text-sm opacity-75">&copy; 2024 Vista Living. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Get occupied pads from PHP
        const occupiedPads = <?= json_encode($occupiedPads ?? []) ?>;
        
        // Get pads from database
        const padsFromDB = <?= json_encode($pads ?? []) ?>;
        
        // Transform database data to match JavaScript format.
        // Only include pads with assigned caretakers.
        const pads = padsFromDB
        .filter(pad => Number(pad.caretaker_id) > 0)
        .map(pad => {
            // Construct image URL from filename
            let imageUrl = '<?= base_url('Images/ROOM1.jpg') ?>';
            if (pad.pad_image) {
                // Check if it's already a full URL or just a filename
                if (pad.pad_image.startsWith('http')) {
                    imageUrl = pad.pad_image;
                } else {
                    imageUrl = '<?= base_url('uploads/pads/') ?>' + pad.pad_image;
                }
            }

            const floorValue = Number.parseInt(pad.floor_number, 10);
            
            return {
                id: pad.pad_code,
                image: imageUrl,
                location: 'Vista Living Residences',
                price: parseFloat(pad.monthly_rent),
                caretakerName: `${pad.first_name || ''} ${pad.last_name || ''}`.trim() || 'N/A',
                goodFor: pad.capacity || 'N/A',
                padSize: pad.pad_size ? pad.pad_size + ' sqm' : 'N/A',
                bathroomSize: pad.bathroom_size ? pad.bathroom_size + ' sqm' : 'N/A',
                bedrooms: pad.bedroom_count || 0,
                floorNumber: Number.isNaN(floorValue) ? null : floorValue,
                description: pad.description || 'No description available',
                available: true
            };
        });

        // Mark occupied pads as unavailable
        pads.forEach(pad => {
            if (occupiedPads.includes(pad.id)) {
                pad.available = false;
            }
        });

        // Load booked pads from localStorage (keeping for backward compatibility)
        function loadBookedPads() {
            const booked = localStorage.getItem('bookedPads');
            if (booked) {
                const bookedIds = JSON.parse(booked);
                pads.forEach(pad => {
                    if (bookedIds.includes(pad.id)) {
                        pad.available = false;
                    }
                });
            }
        }

        // Save booked pads to localStorage
        function saveBookedPad(padId) {
            const booked = localStorage.getItem('bookedPads');
            const bookedIds = booked ? JSON.parse(booked) : [];
            if (!bookedIds.includes(padId)) {
                bookedIds.push(padId);
                localStorage.setItem('bookedPads', JSON.stringify(bookedIds));
            }
        }

        function showPadOccupiedAlert() {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'warning',
                    title: 'Pad Not Available',
                    text: 'This pad is already occupied. Please choose another pad.',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#4682B4'
                });
                return;
            }

            alert('This pad is already occupied. Please choose another pad.');
        }

        function renderPads() {
            const grid = document.getElementById('pad-grid');
            grid.innerHTML = pads.map(apt => `
                <div class="room-card bg-gradient-to-br from-frozen-lake to-pear rounded-xl overflow-hidden shadow-lg ${!apt.available ? 'opacity-75' : ''}">
                    <div class="relative">
                        <img src="${apt.image}" alt="Pad" class="w-full h-48 object-cover" onerror="this.src='<?= base_url('Images/ROOM1.jpg') ?>'; this.onerror=null;">
                        <div class="absolute top-4 right-4 ${apt.available ? 'bg-aqua text-steel-blue' : 'bg-red-500 text-white'} px-3 py-1 rounded-full text-sm font-semibold">
                            ${apt.available ? 'Available' : 'Occupied'}
                        </div>
                    </div>
                    <div class="p-5">
                        <h4 class="text-xl font-bold text-steel-blue mb-2">${apt.id}</h4>
                        <p class="text-ash-grey text-sm mb-3">
                            <i class="fas fa-map-marker-alt mr-1"></i> ${apt.location}
                        </p>
                        <div class="flex justify-between items-center mb-3">
                            <span class="text-sm text-ash-grey font-semibold">Rating</span>
                            <span class="text-2xl font-bold text-steel-blue">₱${apt.price.toLocaleString()}</span>
                        </div>
                        <div class="bg-white rounded-lg p-2 mb-3">
                            <div class="grid grid-cols-2 gap-2 text-xs">
                                <div class="text-center">
                                    <i class="fas fa-expand text-steel-blue"></i>
                                    <span class="ml-1">${apt.padSize}</span>
                                </div>
                                <div class="text-center">
                                    <i class="fas fa-bed text-steel-blue"></i>
                                    <span class="ml-1">${apt.bedrooms} BR</span>
                                </div>
                            </div>
                        </div>
                        <div class="text-center text-sm text-ash-grey mb-4">
                            <span><i class="fas fa-users mr-1"></i> ${apt.goodFor}</span>
                        </div>
                        <div class="text-center text-xs text-ash-grey mb-3">
                            <span><i class="fas fa-building mr-1 text-steel-blue"></i>Floor ${apt.floorNumber !== null ? apt.floorNumber : 'N/A'}</span>
                        </div>
                        <div class="text-xs text-steel-blue mb-4 font-medium">
                            <i class="fas fa-user-tie mr-1"></i> Caretaker: ${apt.caretakerName}
                        </div>
                        <button onclick="${apt.available ? `openModal('${apt.id}')` : `showPadOccupiedAlert()` }" class="w-full bg-gradient-to-r from-steel-blue to-aqua text-bright-snow py-2 rounded-lg hover:shadow-lg transition ${!apt.available ? 'opacity-50 cursor-not-allowed' : ''}">
                            ${apt.available ? 'View Details' : 'Not Available'}
                        </button>
                    </div>
                </div>
            `).join('');
        }

        // --- MODAL FUNCTIONS ---
        let currentPadId = null;

        function openModal(id) {
            const pad = pads.find(apt => apt.id === id);
            if (!pad) return;

            currentPadId = id;
            document.getElementById('modal-image').src = pad.image;
            document.getElementById('modal-title').textContent = `Pad ${pad.id}`;
            document.getElementById('modal-location').textContent = pad.location;
            document.getElementById('modal-location-inline').textContent = pad.location;
            document.getElementById('modal-caretaker').textContent = pad.caretakerName || 'N/A';
            document.getElementById('modal-price').textContent = pad.price.toLocaleString();
            document.getElementById('modal-goodfor').textContent = pad.goodFor;
            document.getElementById('modal-description').textContent = pad.description;
            document.getElementById('modal-floor').textContent = pad.floorNumber !== null ? `Floor ${pad.floorNumber}` : 'N/A';
            document.getElementById('modal-floor-tag').textContent = pad.floorNumber !== null ? `Floor ${pad.floorNumber}` : 'Floor N/A';
            
            // Set new detailed fields
            document.getElementById('modal-padsize').textContent = pad.padSize;
            document.getElementById('modal-bathroom').textContent = pad.bathroomSize;
            document.getElementById('modal-bedrooms').textContent = pad.bedrooms + (pad.bedrooms > 1 ? ' Bedrooms' : ' Bedroom');

            // Update buttons based on availability
            const bookNowBtn = document.querySelector('#padModal button[onclick*="goToBookingPage"]');
            const scheduleVisitBtn = document.querySelector('#padModal button[onclick*="goToScheduleVisitPage"]');
            
            if (!pad.available) {
                // Disable booking for occupied pads
                if (bookNowBtn) {
                    bookNowBtn.disabled = true;
                    bookNowBtn.classList.add('opacity-50', 'cursor-not-allowed');
                    bookNowBtn.innerHTML = '<i class="fas fa-ban mr-2"></i>Not Available';
                }
                // Schedule visit still allowed for occupied pads
            } else {
                // Enable booking for available pads
                if (bookNowBtn) {
                    bookNowBtn.disabled = false;
                    bookNowBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                    bookNowBtn.innerHTML = '<i class="fas fa-bookmark mr-2"></i>Rent Now';
                }
            }

            const modal = document.getElementById('padModal');
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
            
            // Add 'show' class in the next frame to trigger the transition
            requestAnimationFrame(() => {
                modal.classList.add('show');
            });
        }

        function closeModal() {
            const modal = document.getElementById('padModal');
            modal.classList.remove('show');
            document.body.style.overflow = 'auto';

            // Wait for the transition to finish before hiding the modal completely
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 300); // This duration should match the CSS transition duration
        }

        // --- REDIRECT TO RENT PAGE ---
        function goToBookingPage() {
            if (!currentPadId) {
                console.error('No pad selected');
                return;
            }

            const pad = pads.find(p => p.id === currentPadId);
            if (!pad) {
                console.error('Pad not found');
                return;
            }

            // Check if pad is available
            if (!pad.available) {
                showPadOccupiedAlert();
                closeModal();
                return;
            }

            // Store selected pad details in sessionStorage
            const padData = {
                id: pad.id,
                price: pad.price,
                location: pad.location,
                goodFor: pad.goodFor,
                image: pad.image,
                description: pad.description
            };
            
            console.log('=== STORING PAD DATA ===');
            console.log('Pad data object:', padData);
            sessionStorage.setItem('selectedPad', JSON.stringify(padData));
            
            // Verify it was stored
            const stored = sessionStorage.getItem('selectedPad');
            console.log('Verification - stored data:', stored);
            console.log('Verification - parsed:', JSON.parse(stored));
            console.log('=== REDIRECTING TO RENT PAGE (Apartment Details) ===');

            // Redirect to rent page which shows apartment details
            window.location.href = "<?= site_url('tenants/rents') ?>";
        }

        // --- REDIRECT TO SCHEDULE VISIT PAGE ---
        function goToScheduleVisitPage() {
            if (!currentPadId) {
                console.error('No pad selected');
                return;
            }

            const pad = pads.find(p => p.id === currentPadId);
            if (!pad) {
                console.error('Pad not found');
                return;
            }

            // Redirect to rents page with visit tab and pad ID
            window.location.href = "<?= site_url('tenants/rents') ?>?tab=visit&pad=" + currentPadId;
        }

        // --- EVENT LISTENERS ---
        document.addEventListener('DOMContentLoaded', () => {
            loadBookedPads(); // Load previously booked pads
            renderPads();

            // Close modal on backdrop click
            document.getElementById('padModal').addEventListener('click', (event) => {
                if (event.target === event.currentTarget) {
                    closeModal();
                }
            });

            // Close modal on Escape key press
            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') {
                    closeModal();
                }
            });
        });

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

        window.addEventListener('scroll', function() {
            const nav = document.querySelector('nav');
            if (window.scrollY > 100) {
                nav.classList.add('shadow-xl');
            } else {
                nav.classList.remove('shadow-xl');
            }
        });
    </script>
    <?= view('Customer/partials/realtime_notifications') ?>
</body>
</html>