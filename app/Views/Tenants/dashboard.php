<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tenant Dashboard - Vista Living</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
        .card-hover {
            transition: all 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-frozen-lake via-white to-pear min-h-screen">
    
    <!-- Navigation -->
    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-2">
                    <div class="w-10 h-10 bg-steel-blue rounded-full flex items-center justify-center">
                        <i class="fas fa-building text-white"></i>
                    </div>
                    <h1 class="text-2xl font-bold text-steel-blue">Vista Living</h1>
                </div>
                <div class="flex items-center space-x-6">
                    <a href="<?= base_url('customer/mybookings') ?>" class="text-steel-blue hover:text-aqua">
                        <i class="fas fa-calendar-alt mr-2"></i>My Bookings
                    </a>
                    <a href="<?= base_url('customer/home') ?>" class="text-steel-blue hover:text-aqua">
                        <i class="fas fa-home mr-2"></i>Home
                    </a>
                    <div class="relative">
                        <button onclick="toggleDropdown()" class="flex items-center space-x-2 text-steel-blue hover:text-aqua">
                            <i class="fas fa-user-circle text-2xl"></i>
                            <i class="fas fa-chevron-down text-sm"></i>
                        </button>
                        <div id="profileDropdown" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-xl py-2">
                            <a href="<?= base_url('customer/home') ?>" class="block px-4 py-2 text-sm text-steel-blue hover:bg-frozen-lake">
                                <i class="fas fa-home mr-2"></i>Back to Home
                            </a>
                            <hr class="my-2">
                            <a href="<?= base_url('auth/logout') ?>" class="block px-4 py-2 text-sm text-red-500 hover:bg-frozen-lake">
                                <i class="fas fa-sign-out-alt mr-2"></i>Logout
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-7xl mx-auto">
            
            <!-- Welcome Header -->
            <div class="bg-gradient-to-r from-steel-blue to-aqua rounded-2xl shadow-xl p-8 mb-8 text-white">
                <div class="flex justify-between items-center">
                    <div>
                        <h1 class="text-4xl font-bold mb-2">Welcome Back, Tenant!</h1>
                        <p class="text-lg opacity-90">Here's your rental dashboard overview</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm opacity-75">Today's Date</p>
                        <p class="text-2xl font-semibold"><?= date('M d, Y') ?></p>
                    </div>
                </div>
            </div>

            <!-- Quick Action Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                
                <!-- Monthly Dues Card -->
                <a href="<?= base_url('tenants/monthly-dues') ?>" class="card-hover bg-white rounded-xl shadow-lg p-6 flex items-center space-x-4">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-money-bill-wave text-3xl text-green-600"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-steel-blue">Monthly Dues</h3>
                        <p class="text-sm text-ash-grey">Payment History</p>
                    </div>
                </a>

                <!-- Report Concern Card -->
                <a href="<?= base_url('tenants/report-concern') ?>" class="card-hover bg-white rounded-xl shadow-lg p-6 flex items-center space-x-4">
                    <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-exclamation-triangle text-3xl text-red-600"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-steel-blue">Report Concern</h3>
                        <p class="text-sm text-ash-grey">Submit Issues</p>
                    </div>
                </a>
            </div>

            <!-- Current Rental Information -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                
                <!-- Rental Details Card -->
                <div class="bg-white rounded-2xl shadow-xl p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-2xl font-bold text-steel-blue">
                            <i class="fas fa-home mr-2"></i>Current Rental
                        </h2>
                        <span class="bg-green-100 text-green-700 px-4 py-1 rounded-full text-sm font-semibold">
                            <i class="fas fa-check-circle mr-1"></i>Active
                        </span>
                    </div>
                    
                    <div class="space-y-4">
                        <div class="flex justify-between items-center p-4 bg-frozen-lake bg-opacity-50 rounded-lg">
                            <div>
                                <p class="text-sm text-ash-grey">Pad Number</p>
                                <p class="text-lg font-semibold text-steel-blue">View My Bookings for Details</p>
                            </div>
                            <i class="fas fa-building text-2xl text-aqua"></i>
                        </div>
                        
                        <div class="flex justify-between items-center p-4 bg-frozen-lake bg-opacity-50 rounded-lg">
                            <div>
                                <p class="text-sm text-ash-grey">Monthly Rent</p>
                                <p class="text-lg font-semibold text-green-600">Check Monthly Dues</p>
                            </div>
                            <i class="fas fa-money-bill-wave text-2xl text-green-500"></i>
                        </div>
                    </div>

                    <a href="<?= base_url('customer/mybookings') ?>" class="mt-6 block w-full bg-steel-blue text-white py-3 px-4 rounded-lg font-semibold hover:bg-opacity-90 transition text-center">
                        <i class="fas fa-eye mr-2"></i>View My Bookings
                    </a>
                </div>

                <!-- Payment Status Card -->
                <div class="bg-white rounded-2xl shadow-xl p-6">
                    <h2 class="text-2xl font-bold text-steel-blue mb-6">
                        <i class="fas fa-credit-card mr-2"></i>Payment Status
                    </h2>
                    
                    <div class="space-y-4">
                        <div class="p-4 bg-green-50 border-2 border-green-400 rounded-lg">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-semibold text-green-800">Current Month</p>
                                    <p class="text-xs text-green-600">February 2026</p>
                                </div>
                                <span class="bg-green-500 text-white px-3 py-1 rounded-full text-sm font-semibold">
                                    View Details
                                </span>
                            </div>
                        </div>

                        <div class="p-4 bg-blue-50 border border-blue-200 rounded-lg">
                            <p class="text-sm text-steel-blue mb-2">
                                <i class="fas fa-info-circle mr-2"></i>Payment Information
                            </p>
                            <p class="text-xs text-ash-grey">Visit Monthly Dues to see complete payment history and upcoming payments</p>
                        </div>
                    </div>

                    <a href="<?= base_url('tenants/monthly-dues') ?>" class="mt-6 block w-full bg-green-500 text-white py-3 px-4 rounded-lg font-semibold hover:bg-green-600 transition text-center">
                        <i class="fas fa-dollar-sign mr-2"></i>View Monthly Dues
                    </a>
                </div>
            </div>

            <!-- Important Notice -->
            <div class="mt-8 bg-yellow-50 border-l-4 border-yellow-500 rounded-lg p-6">
                <div class="flex items-start">
                    <i class="fas fa-info-circle text-yellow-600 text-2xl mr-4"></i>
                    <div>
                        <h3 class="font-bold text-yellow-800 mb-2">Important Reminders</h3>
                        <ul class="text-sm text-yellow-700 space-y-1">
                            <li>• Monthly rent is due on the 1st of each month</li>
                            <li>• Report any maintenance issues immediately through "Report Concern"</li>
                            <li>• Keep your contact information up to date</li>
                            <li>• Check your email regularly for important updates</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-steel-blue text-white py-8 mt-12">
        <div class="container mx-auto px-4 text-center">
            <p class="mb-2">Need assistance? We're here to help!</p>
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

    <script>
        function toggleDropdown() {
            const dropdown = document.getElementById('profileDropdown');
            dropdown.classList.toggle('hidden');
        }

        // Close dropdown when clicking outside
        window.addEventListener('click', function(e) {
            if (!e.target.closest('.relative')) {
                document.getElementById('profileDropdown').classList.add('hidden');
            }
        });
    </script>
</body>
</html>
