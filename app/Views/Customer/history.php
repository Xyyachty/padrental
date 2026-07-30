<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Vista Living</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans:wght@700&display=swap" rel="stylesheet">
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
        .contact-bg {
            background: linear-gradient(135deg, rgba(70, 130, 180, 0.9), rgba(0, 255, 255, 0.7)), 
                        url('https://picsum.photos/seed/contact/1920/800.jpg');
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
        .contact-icon {
            transition: transform 0.3s ease;
        }
        .contact-icon:hover {
            transform: scale(1.1);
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

    <!-- Contact Header -->
    <section class="contact-bg py-20 mt-16">
        <div class="container mx-auto px-4 text-center text-bright-snow">
            <h2 class="text-4xl md:text-5xl font-bold mb-4">Contact Us</h2>
            <p class="text-xl opacity-90">Get in touch to find your perfect home</p>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-20 bg-frozen-lake">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                    <!-- Contact Form -->
                    <div>
                        <h3 class="text-3xl font-bold text-steel-blue mb-6">Send Us a Message</h3>
                        <form class="space-y-4">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="firstName" class="block text-steel-blue font-medium mb-2">First Name</label>
                                    <input type="text" id="firstName" name="firstName" class="w-full px-4 py-3 rounded-lg border border-ash-grey focus:outline-none focus:border-steel-blue" required>
                                </div>
                                <div>
                                    <label for="lastName" class="block text-steel-blue font-medium mb-2">Last Name</label>
                                    <input type="text" id="lastName" name="lastName" class="w-full px-4 py-3 rounded-lg border border-ash-grey focus:outline-none focus:border-steel-blue" required>
                                </div>
                            </div>
                            
                            <div>
                                <label for="email" class="block text-steel-blue font-medium mb-2">Email</label>
                                <input type="email" id="email" name="email" class="w-full px-4 py-3 rounded-lg border border-ash-grey focus:outline-none focus:border-steel-blue" required>
                            </div>
                            
                            <div>
                                <label for="phone" class="block text-steel-blue font-medium mb-2">Phone Number</label>
                                <input type="tel" id="phone" name="phone" class="w-full px-4 py-3 rounded-lg border border-ash-grey focus:outline-none focus:border-steel-blue">
                            </div>
                            
                            <div>
                                <label for="apartment" class="block text-steel-blue font-medium mb-2">Apartment of Interest</label>
                                <select id="apartment" name="apartment" class="w-full px-4 py-3 rounded-lg border border-ash-grey focus:outline-none focus:border-steel-blue">
                                    <option value="">Select an apartment</option>
                                    <option value="skyline">Skyline Suite</option>
                                    <option value="garden">Garden View</option>
                                    <option value="penthouse">Penthouse Elite</option>
                                    <option value="urban">Urban Loft</option>
                                    <option value="cozy">Cozy Studio</option>
                                    <option value="lakeside">Lakeside Retreat</option>
                                    <option value="modern">Modern Minimal</option>
                                    <option value="family">Family Haven</option>
                                    <option value="executive">Executive Suite</option>
                                    <option value="sunset">Sunset Villa</option>
                                </select>
                            </div>
                            
                            <div>
                                <label for="message" class="block text-steel-blue font-medium mb-2">Message</label>
                                <textarea id="message" name="message" rows="5" class="w-full px-4 py-3 rounded-lg border border-ash-grey focus:outline-none focus:border-steel-blue" required></textarea>
                            </div>
                            
                            <button type="submit" class="w-full bg-gradient-to-r from-steel-blue to-aqua text-bright-snow py-3 rounded-lg font-semibold hover:shadow-lg transition">
                                Send Message
                            </button>
                        </form>
                    </div>
                    
                    <!-- Contact Information -->
                    <div>
                        <h3 class="text-3xl font-bold text-steel-blue mb-6">Get in Touch</h3>
                        
                        <div class="bg-bright-snow rounded-xl p-8 shadow-lg mb-8">
                            <div class="flex items-start mb-6">
                                <div class="contact-icon w-12 h-12 bg-pear rounded-full flex items-center justify-center mr-4">
                                    <i class="fas fa-map-marker-alt text-steel-blue"></i>
                                </div>
                                <div>
                                    <h4 class="text-xl font-semibold text-steel-blue mb-2">Office Location</h4>
                                    <p class="text-ash-grey">123 Luxury Avenue<br>Suite 1000, City, 12345</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start mb-6">
                                <div class="contact-icon w-12 h-12 bg-pear rounded-full flex items-center justify-center mr-4">
                                    <i class="fas fa-phone text-steel-blue"></i>
                                </div>
                                <div>
                                    <h4 class="text-xl font-semibold text-steel-blue mb-2">Phone</h4>
                                    <p class="text-ash-grey">+1 (555) 123-4567</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start mb-6">
                                <div class="contact-icon w-12 h-12 bg-pear rounded-full flex items-center justify-center mr-4">
                                    <i class="fas fa-envelope text-steel-blue"></i>
                                </div>
                                <div>
                                    <h4 class="text-xl font-semibold text-steel-blue mb-2">Email</h4>
                                    <p class="text-ash-grey">info@vistaliving.com</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start">
                                <div class="contact-icon w-12 h-12 bg-pear rounded-full flex items-center justify-center mr-4">
                                    <i class="fas fa-clock text-steel-blue"></i>
                                </div>
                                <div>
                                    <h4 class="text-xl font-semibold text-steel-blue mb-2">Office Hours</h4>
                                    <p class="text-ash-grey">Monday - Friday: 9:00 AM - 6:00 PM<br>Saturday - Sunday: 10:00 AM - 4:00 PM</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="bg-bright-snow rounded-xl p-8 shadow-lg">
                            <h4 class="text-xl font-semibold text-steel-blue mb-4">Follow Us</h4>
                            <p class="text-ash-grey mb-4">Stay updated with our latest listings and news</p>
                            <div class="flex space-x-4">
                                <a href="https://facebook.com" target="_blank" class="w-12 h-12 bg-gradient-to-br from-steel-blue to-aqua rounded-full flex items-center justify-center text-bright-snow hover:shadow-lg transition">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                                <a href="https://twitter.com" target="_blank" class="w-12 h-12 bg-gradient-to-br from-steel-blue to-aqua rounded-full flex items-center justify-center text-bright-snow hover:shadow-lg transition">
                                    <i class="fab fa-twitter"></i>
                                </a>
                                <a href="https://instagram.com" target="_blank" class="w-12 h-12 bg-gradient-to-br from-steel-blue to-aqua rounded-full flex items-center justify-center text-bright-snow hover:shadow-lg transition">
                                    <i class="fab fa-instagram"></i>
                                </a>
                                <a href="https://linkedin.com" target="_blank" class="w-12 h-12 bg-gradient-to-br from-steel-blue to-aqua rounded-full flex items-center justify-center text-bright-snow hover:shadow-lg transition">
                                    <i class="fab fa-linkedin-in"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="py-20 bg-bright-snow">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto">
                <h3 class="text-3xl font-bold text-steel-blue mb-6 text-center">Find Us</h3>
                <div class="rounded-xl overflow-hidden shadow-lg" style="height: 400px;">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3024.2219901290355!2d-74.00369368400567!3d40.71312937933039!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c25a316bb4a1a7%3A0x4e3b5f5e5e5e5e5e!2sOne%20World%20Trade%20Center!5e0!3m2!1sen!2sus!4v1621234567890!5m2!1sen!2sus" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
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
                        <li><a href="<?= base_url('tenants/home') ?>" class="hover:underline">Home</a></li>
                        <li><a href="<?= base_url('tenants/pads') ?>" class="hover:underline">Our Pads</a></li>
                        <li><a href="<?= base_url('tenants/rents') ?>" class="hover:underline">Rent</a></li>
                        <li><a href="<?= base_url('tenants/history') ?>" class="hover:underline">Contact Us</a></li>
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
            
            <div class="text-center">
                <p class="text-sm opacity-75">&copy; 2024 Vista Living. All rights reserved. | 10 Premium Apartments Available</p>
            </div>
        </div>
    </footer>

    <script>
        // Add scroll effect to navigation
        window.addEventListener('scroll', function() {
            const nav = document.querySelector('nav');
            if (window.scrollY > 100) {
                nav.classList.add('shadow-xl');
            } else {
                nav.classList.remove('shadow-xl');
            }
        });

        // Handle form submission
        document.querySelector('form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Create success message
            const successMessage = document.createElement('div');
            successMessage.className = 'bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4';
            successMessage.textContent = 'Your message has been sent successfully! We will get back to you soon.';
            
            // Insert before the form
            this.parentNode.insertBefore(successMessage, this);
            
            // Reset the form
            this.reset();
            
            // Remove the message after 5 seconds
            setTimeout(() => {
                successMessage.remove();
            }, 5000);
        });
    </script>
    <?= view('Customer/partials/realtime_notifications') ?>
</body>
</html>