<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vista Living - Premium Pads</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@700&display=swap" rel="stylesheet">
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
        
        /* Page transition effect */
        body {
            opacity: 0;
            animation: fadeIn 0.6s ease-in forwards;
        }
        
        @keyframes fadeIn {
            to {
                opacity: 1;
            }
        }
        
        /* Smooth link transitions */
        a, button {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .hero-bg {
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('<?= base_url("Images/asd.webp") ?>');
            background-size: cover;
            background-position: center;
        }
        .nav-link {
            position: relative;
            transition: color 0.3s ease, transform 0.3s ease;
        }
        .nav-link:hover {
            transform: translateY(-2px);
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
        .feature-icon {
            transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .feature-icon:hover {
            transform: rotate(360deg) scale(1.1);
        }
        
        /* Smooth card transitions */
        .bg-white {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        /* Button hover effects */
        .bg-gradient-to-r {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }
        
        .bg-gradient-to-r::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s ease;
        }
        
        .bg-gradient-to-r:hover::before {
            left: 100%;
        }
        
        /* Navigation smooth transition */
        nav {
            transition: all 0.3s ease;
        }
        
        /* Pad Modal (same layout as customer/pads) */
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

        .modal-status-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            margin-top: 0.85rem;
            padding: 0.35rem 0.7rem;
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 600;
            border: 1px solid rgba(70, 130, 180, 0.2);
            background: rgba(224, 247, 250, 0.75);
            color: #2f5e86;
        }

        .modal-status-chip.available {
            background: rgba(34, 197, 94, 0.14);
            border-color: rgba(34, 197, 94, 0.3);
            color: #166534;
        }

        .modal-status-chip.occupied {
            background: rgba(239, 68, 68, 0.14);
            border-color: rgba(239, 68, 68, 0.3);
            color: #991b1b;
        }

        .modal-status-chip.maintenance {
            background: rgba(245, 158, 11, 0.14);
            border-color: rgba(245, 158, 11, 0.3);
            color: #92400e;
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
            text-align: center;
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

        .frozen-lake {
            background-color: #E0F7FA;
        }
    </style>
</head>
<body class="font-sans">
    <!-- Navigation -->
    <nav class="fixed top-0 w-full bg-bright-snow shadow-lg z-50">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-3">
                <div class="flex items-center space-x-2">
                    <div class="w-10 h-10 rounded-lg flex items-center justify-center overflow-hidden">
                        <img src="<?= base_url('Images/LOGO_PAD_RENTAL.jpg') ?>" alt="Vista Living Logo" class="w-full h-full object-cover">
                    </div>
                    <h1 class="text-xl font-bold bg-gradient-to-br from-steel-blue to-aqua bg-clip-text text-transparent" style="font-family: 'Poppins', sans-serif;">Vista Living</h1>
                </div>
                
                <div class="flex items-center space-x-6">
                    <div class="hidden md:flex space-x-6">
                        <a href="#pad" class="nav-link text-steel-blue hover:text-aqua font-medium text-lg">Pads</a>
                        <a href="#about" class="nav-link text-steel-blue hover:text-aqua font-medium text-lg">About</a>
                        <a href="#contact" class="nav-link text-steel-blue hover:text-aqua font-medium text-lg">Contact</a>
                    </div>
                    
                    <div class="flex items-center space-x-4">
                        <a href="<?= base_url('login') ?>" class="text-steel-blue hover:text-aqua font-medium">
                            Login
                        </a>
                        <a href="<?= base_url('signup') ?>" class="bg-gradient-to-r from-steel-blue to-aqua text-white px-6 py-2 rounded-full font-semibold hover:shadow-lg transition inline-block">
                            Sign Up
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero-bg min-h-screen flex items-center">
        <div class="container mx-auto px-4 text-center text-bright-snow">
            <h2 class="text-5xl md:text-7xl font-bold mb-6 animate-slide-up" style="font-family: 'Poppins', sans-serif; text-shadow: 2px 2px 8px rgba(0,0,0,0.7);">Welcome to <span class="text-aqua">Vista Living</span></h2>
            <p class="text-xl md:text-2xl mb-8 opacity-90 animate-slide-up" style="animation-delay: 0.2s; text-shadow: 2px 2px 6px rgba(0,0,0,0.7);">Discover 10 exclusive premium pads in the heart of the city</p>
            <div class="flex flex-col md:flex-row gap-4 justify-center animate-slide-up" style="animation-delay: 0.4s">
                <a href="<?= base_url('signup') ?>" class="bg-bright-snow text-steel-blue px-8 py-4 rounded-full font-semibold hover:bg-opacity-90 transition transform hover:scale-105 inline-block text-center">
                    Get Started
                </a>
                <a href="#pad" class="border-2 border-bright-snow text-bright-snow px-8 py-4 rounded-full font-semibold hover:bg-bright-snow hover:text-steel-blue transition">
                    View Pads
                </a>
            </div>
        </div>
    </section>

    <!-- Features Preview Section -->
    <section id="pad" class="py-20 bg-frozen-lake">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto text-center mb-12">
                <h3 class="text-4xl font-bold text-steel-blue mb-4">Our Pads</h3>
                <div class="w-24 h-1 bg-gradient-to-r from-steel-blue to-aqua mx-auto mb-6"></div>
                <p class="text-lg text-ash-grey leading-relaxed">
                    Explore our carefully curated selection of premium pads. Each space is designed to provide 
                    the perfect blend of comfort, style, and modern amenities for your ideal living experience.
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-6 mx-auto px-4">
                <?php
                $defaultImages = [
                    'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=800&h=600&fit=crop',
                    'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=800&h=600&fit=crop',
                    'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?w=800&h=600&fit=crop',
                    'https://images.unsplash.com/photo-1502672023488-70e25813eb80?w=800&h=600&fit=crop',
                    'https://images.unsplash.com/photo-1556020685-ae41abfc9365?w=800&h=600&fit=crop',
                    'https://images.unsplash.com/photo-1493809842364-78817add7ffb?w=800&h=600&fit=crop'
                ];

                if (isset($pads) && !empty($pads)):
                    foreach ($pads as $index => $pad):
                        // Check image_url first, then pad_image
                        $imageField = !empty($pad['image_url']) ? $pad['image_url'] : $pad['pad_image'];

                        // Check if it's an external URL or local file
                        if (!empty($imageField)) {
                            if (filter_var($imageField, FILTER_VALIDATE_URL)) {
                                // It's an external URL, use it directly
                                $imageUrl = $imageField;
                            } else {
                                // It's a local file, route through servePadImage
                                $imageUrl = base_url('home/servePadImage/' . $imageField);
                            }
                        } else {
                            // No image, use default
                            $imageUrl = $defaultImages[$index % count($defaultImages)];
                        }

                        // Normalize status to lowercase for consistent matching
                        $padStatus = strtolower($pad['status'] ?? 'available');

                        // Status badge colors
                        $statusColors = [
                            'available' => 'bg-green-500',
                            'occupied' => 'bg-red-500',
                            'maintenance' => 'bg-yellow-500'
                        ];
                        $statusLabels = [
                            'available' => 'Available',
                            'occupied' => 'Occupied',
                            'maintenance' => 'Maintenance'
                        ];
                        $statusColor = $statusColors[$padStatus] ?? 'bg-gray-500';
                        $statusLabel = $statusLabels[$padStatus] ?? ucfirst($padStatus);

                        // Show first 5 pads, hide the rest
                        $hiddenClass = $index >= 5 ? 'more-pad hidden' : '';
                ?>
                <!-- Pad <?= esc($pad['pad_code']) ?> -->
                <div class="<?= $hiddenClass ?> bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 group">
                    <div class="relative h-64 bg-cover bg-center" style="background-image: url('<?= $imageUrl ?>');">
                        <div class="absolute top-4 right-4 <?= $statusColor ?> text-white px-3 py-1 rounded-full text-sm font-semibold">
                            <?= $statusLabel ?>
                        </div>
                    </div>
                    <div class="p-5">
                        <h4 class="text-xl font-bold text-steel-blue mb-2"><?= esc($pad['pad_code']) ?></h4>
                        <div class="flex justify-between items-center mb-3">
                            <span class="text-sm text-ash-grey font-semibold"><?= esc($pad['pad_name'] ?? '') ?></span>
                            <span class="text-2xl font-bold text-steel-blue">₱<?= number_format($pad['monthly_rent'], 0) ?></span>
                        </div>
                        <div class="bg-white rounded-lg p-2 mb-3">
                            <div class="grid grid-cols-2 gap-2 text-xs">
                                <div class="text-center">
                                    <i class="fas fa-expand text-steel-blue"></i>
                                    <span class="ml-1"><?= $pad['pad_size'] ?? 'N/A' ?> sqm</span>
                                </div>
                                <div class="text-center">
                                    <i class="fas fa-bed text-steel-blue"></i>
                                    <span class="ml-1"><?= $pad['bedroom_count'] ?? '1' ?> BR</span>
                                </div>
                            </div>
                        </div>
                        <div class="text-center text-sm text-ash-grey mb-4">
                            <span><i class="fas fa-users mr-1"></i><?= esc($pad['capacity'] ?? '1-2 persons') ?></span>
                        </div>
                        <div class="text-center text-xs text-ash-grey mb-3">
                            <span><i class="fas fa-building mr-1 text-steel-blue"></i>Floor <?= esc($pad['floor_number'] ?? 'N/A') ?></span>
                        </div>
                        <button onclick="openPadDetails('<?= esc($pad['pad_code']) ?>', '<?= $imageUrl ?>', '<?= $pad['pad_size'] ?? 'N/A' ?> sqm', '<?= $pad['bathroom_size'] ?? 'N/A' ?> sqm', '<?= $pad['bedroom_count'] ?? '1' ?>', '<?= esc($pad['capacity'] ?? '1-2') ?>', '<?= number_format($pad['monthly_rent'], 0) ?>', '<?= esc($pad['description'] ?? 'Premium pad with modern amenities.') ?>', '<?= $pad['status'] ?>', '<?= esc(trim(($pad['caretaker_name'] ?? '') !== '' ? $pad['caretaker_name'] : (($pad['first_name'] ?? '') . ' ' . ($pad['last_name'] ?? ''))), 'js') ?>', '<?= esc((string) ($pad['floor_number'] ?? ''), 'js') ?>')" class="w-full text-center bg-gradient-to-r from-steel-blue to-aqua text-white py-3 rounded-full font-semibold hover:shadow-lg hover:scale-105 hover:from-aqua hover:to-steel-blue transition-all duration-300">
                            View Details
                        </button>
                    </div>
                </div>
                <?php
                    endforeach;
                else:
                ?>
                <div class="col-span-full text-center py-8">
                    <p class="text-ash-grey text-lg">No pads available at the moment.</p>
                </div>
                <?php endif; ?>
            </div>

            <!-- See More Button -->
            <div class="text-center mt-8">
                <button id="togglePadsBtn" onclick="toggleMorePads()" class="bg-gradient-to-r from-steel-blue to-aqua text-white px-8 py-3 rounded-full font-semibold hover:shadow-lg hover:scale-105 transition-all duration-300">
                    <span id="btnText">See More Pads</span>
                    <i id="btnIcon" class="fas fa-chevron-down ml-2"></i>
                </button>
            </div>
            </div>
        </div>
    </section>

    <!-- Pad Details Modal (same as customer/pads layout) -->
    <div id="padModal" class="fixed inset-0 z-50 hidden">
        <div class="modal-backdrop absolute inset-0 bg-black bg-opacity-60"></div>
        <div class="modal-content relative">
            <button onclick="closePadModal()" class="modal-close-btn z-10" aria-label="Close pad details">
                <i class="fas fa-times text-xl"></i>
            </button>

            <div class="modal-image-container">
                <div class="modal-floor-tag" id="modal-floor-tag">Floor N/A</div>
                <img id="modal-image" src="" alt="Pad image" onerror="this.src='<?= base_url('Images/ROOM1.jpg') ?>'; this.onerror=null;">
            </div>

            <div class="modal-details-panel">
                <div>
                    <p class="modal-kicker" id="modal-location">Vista Living Residences</p>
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
                            <p class="modal-spec-value" style="font-size: 1.05rem;" id="modal-location-inline">Vista Living Complex</p>
                        </div>
                        <div class="modal-spec-card" style="grid-column: span 2;">
                            <p class="modal-spec-label">Assigned Caretaker</p>
                            <p class="modal-spec-value" style="font-size: 1.05rem;" id="modal-caretaker">Not assigned</p>
                        </div>
                        <div class="modal-spec-card" style="grid-column: span 2;">
                            <p class="modal-spec-label">Status</p>
                            <div id="modal-status-chip" class="modal-status-chip">Available</div>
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
                            <p class="modal-price-value">PHP<span id="modal-price"></span><span>/ month</span></p>
                        </div>
                    </div>

                    <div class="modal-actions">
                        <a href="<?= base_url('login?redirect=rents') ?>" class="modal-secondary-btn">
                            <i class="fas fa-calendar-check mr-2"></i>Schedule a Visit
                        </a>
                        <a href="<?= base_url('login?redirect=rents') ?>" class="modal-primary-btn">
                            <i class="fas fa-bookmark mr-2"></i>Rent Now
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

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
                    Our mission is to create comfortable, modern living spaces that feel like home. Every pad is thoughtfully designed 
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
                
                <div class="mt-8">
                    <button onclick="openModal('signupModal')" class="bg-gradient-to-r from-steel-blue to-aqua text-white px-8 py-3 rounded-full font-semibold hover:shadow-lg hover:scale-105 transition">
                        Sign Up Now
                    </button>
                </div>
            </div>
            
            <div class="-mr-32">
                <div class="relative w-full h-[600px]" style="border-radius: 50% 50% 40% 60% / 60% 40% 60% 40%; overflow: hidden; box-shadow: 0 20px 60px rgba(0,0,0,0.15);">
                    <img src="<?= base_url('Images/asd.webp') ?>" alt="Vista Living Building" class="w-full h-full object-cover">
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-20 bg-frozen-lake">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto text-center mb-12">
                <h3 class="text-4xl font-bold text-steel-blue mb-4">Get In Touch</h3>
                <div class="w-24 h-1 bg-gradient-to-r from-steel-blue to-aqua mx-auto mb-6"></div>
                <p class="text-lg text-ash-grey leading-relaxed">
                    Have questions about our pads? Want to schedule a viewing? Our team is here to help.
                </p>
            </div>
            
            <div class="max-w-2xl mx-auto bg-white rounded-2xl shadow-xl p-8">
                <form id="contactForm">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label for="name" class="block text-steel-blue font-medium mb-2">Your Name</label>
                            <input type="text" id="name" name="name" alt="Your Name" placeholder="Xyron Sandigan" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:border-aqua" required>
                        </div>
                        <div>
                            <label for="email" class="block text-steel-blue font-medium mb-2">Your Email</label>
                            <input type="email" id="email" name="email" alt="Your Email" placeholder="xyxy@email.com" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:border-aqua" required>
                        </div>
                    </div>
                    <div class="mb-6">
                        <label for="message" class="block text-steel-blue font-medium mb-2">Message</label>
                        <textarea id="message" name="message" rows="5" alt="Your Message" placeholder="Your Message" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:border-aqua" required></textarea>
                    </div>
                    <button type="submit" class="w-full bg-gradient-to-r from-steel-blue to-aqua text-white py-3 rounded-full font-semibold hover:shadow-lg hover:scale-105 transition">
                        Send Message
                    </button>
                </form>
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
                        <li><a href="#pad" class="hover:underline">Pad</a></li>
                        <li><a href="#about" class="hover:underline">About</a></li>
                        <li><a href="#contact" class="hover:underline">Contact</a></li>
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
            
            <div class="text-center">
                <p class="text-sm opacity-75">&copy; 2024 Vista Living. All rights reserved. | 10 Premium Pads Available</p>
            </div>
        </div>
    </footer>



    <!-- Success Message -->

    <script>
        // Modal functions
        function openModal(modalId) {
            document.getElementById(modalId).classList.add('show');
            document.body.style.overflow = 'hidden';
        }
        
        function closeModal(modalId) {
            document.getElementById(modalId).classList.remove('show');
            document.body.style.overflow = 'auto';
        }
        
        function switchModal(closeModalId, openModalId) {
            closeModal(closeModalId);
            openModal(openModalId);
        }
        
        // Close modal when clicking outside
        window.addEventListener('click', function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.classList.remove('show');
                document.body.style.overflow = 'auto';
            }
        });
        
        // Show success message
        function showSuccessMessage(message) {
            const successElement = document.getElementById('successMessage');
            document.getElementById('successText').textContent = message;
            successElement.style.transform = 'translateX(0)';
            
            setTimeout(() => {
                successElement.style.transform = 'translateX(100%)';
            }, 3000);
        }
        
        // Handle contact form submission
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            // Simulate form submission
            showSuccessMessage('Message sent successfully! We\'ll get back to you soon.');
            this.reset();
            // In a real application, you would handle form submission here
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
        
        // Toggle more pads visibility
        function toggleMorePads() {
            const morePads = document.querySelectorAll('.more-pad');
            const btnText = document.getElementById('btnText');
            const btnIcon = document.getElementById('btnIcon');
            
            // Check if pads are currently hidden (check first pad)
            if (morePads[0].classList.contains('hidden')) {
                // Show all more pads
                morePads.forEach(pad => {
                    pad.classList.remove('hidden');
                    pad.classList.add('animate-slide-up');
                });
                btnText.textContent = 'See Less';
                btnIcon.classList.remove('fa-chevron-down');
                btnIcon.classList.add('fa-chevron-up');
            } else {
                // Hide all more pads
                morePads.forEach(pad => {
                    pad.classList.add('hidden');
                    pad.classList.remove('animate-slide-up');
                });
                btnText.textContent = 'See More Pads';
                btnIcon.classList.remove('fa-chevron-up');
                btnIcon.classList.add('fa-chevron-down');
            }
        }
        
        // Open pad details modal (same behavior as customer/pads)
        function openPadDetails(padId, image, padSize, bathroomSize, bedrooms, goodFor, price, description, status, caretakerName, floorNumber) {
            document.getElementById('modal-image').src = image;
            document.getElementById('modal-title').textContent = 'Pad ' + padId;
            document.getElementById('modal-location').textContent = 'Vista Living Residences';
            document.getElementById('modal-location-inline').textContent = 'Vista Living Complex';
            document.getElementById('modal-price').textContent = price;
            document.getElementById('modal-goodfor').textContent = goodFor;
            document.getElementById('modal-description').textContent = description;
            document.getElementById('modal-caretaker').textContent = (caretakerName && caretakerName.trim() !== '') ? caretakerName : 'Not assigned';
            const floorValue = Number.parseInt(floorNumber, 10);
            const floorLabel = Number.isNaN(floorValue) ? 'N/A' : 'Floor ' + floorValue;
            document.getElementById('modal-floor').textContent = floorLabel;
            document.getElementById('modal-floor-tag').textContent = Number.isNaN(floorValue) ? 'Floor N/A' : 'Floor ' + floorValue;

            document.getElementById('modal-padsize').textContent = padSize;
            document.getElementById('modal-bathroom').textContent = bathroomSize;

            const bedroomsNumber = parseInt(bedrooms, 10);
            document.getElementById('modal-bedrooms').textContent = bedroomsNumber + (bedroomsNumber > 1 ? ' Bedrooms' : ' Bedroom');

            const statusChip = document.getElementById('modal-status-chip');
            const normalizedStatus = String(status || 'available').toLowerCase();
            const formattedStatus = normalizedStatus.charAt(0).toUpperCase() + normalizedStatus.slice(1);
            statusChip.textContent = formattedStatus;
            statusChip.classList.remove('available', 'occupied', 'maintenance');
            statusChip.classList.add(normalizedStatus);

            const modal = document.getElementById('padModal');
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';

            requestAnimationFrame(() => {
                modal.classList.add('show');
            });
        }

        // Close pad details modal
        function closePadModal() {
            const modal = document.getElementById('padModal');
            modal.classList.remove('show');
            document.body.style.overflow = 'auto';

            setTimeout(() => {
                modal.classList.add('hidden');
            }, 300);
        }

        // Close modal when clicking outside
        document.getElementById('padModal')?.addEventListener('click', function(e) {
            if (e.target === this) {
                closePadModal();
            }
        });
        
        // Close modal on ESC key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closePadModal();
            }
        });
    </script>
</body>
</html>