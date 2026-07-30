<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Visit Schedule - Vista Living</title>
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

        .table-scroll-hidden {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        .table-scroll-hidden::-webkit-scrollbar {
            display: none;
        }

        .visit-table {
            width: 100%;
            table-layout: fixed;
        }

        .visit-table th,
        .visit-table td {
            overflow-wrap: anywhere;
            word-break: break-word;
            white-space: normal;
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
                        <a href="<?= base_url('customer/schedule') ?>" class="nav-link text-steel-blue hover:text-aqua font-medium text-lg active">Schedule</a>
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
                            <a href="javascript:void(0)" onclick="toggleDropdown('userDropdown')" class="text-steel-blue hover:text-aqua transition-colors duration-300 flex items-center space-x-2">
                                <i class="fas fa-user-circle text-2xl"></i>
                                <span class="font-medium"><?= esc($profileFirstName) ?></span>
                                <i class="fas fa-chevron-down text-sm"></i>
                            </a>
                            <div id="userDropdown" class="dropdown">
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
                <h1 class="text-4xl font-bold text-steel-blue mb-2">
                    <i class="fas fa-calendar-check mr-3"></i>My Visit Schedule
                </h1>
                <p class="text-ash-grey">Track your property visit requests and schedules</p>
            </div>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg mb-6 animate-slide-up">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle text-2xl mr-3"></i>
                        <p><?= session()->getFlashdata('success') ?></p>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (empty($visits)): ?>
                <!-- No Visit Requests -->
                <div class="bg-white rounded-2xl shadow-lg p-12 text-center">
                    <div class="inline-block p-6 bg-frozen-lake rounded-full mb-4">
                        <i class="fas fa-calendar-times text-6xl text-steel-blue"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-steel-blue mb-2">No Visit Scheduled Yet</h3>
                    <p class="text-ash-grey mb-6">You haven't scheduled any property visits yet.</p>
                    <a href="<?= base_url('tenants/rents') ?>?tab=visit" class="inline-block bg-gradient-to-r from-steel-blue to-aqua text-white px-8 py-3 rounded-lg font-bold hover:shadow-xl transition">
                        <i class="fas fa-plus mr-2"></i>Schedule a Visit
                    </a>
                </div>
            <?php else: ?>
                <!-- Visit Requests Table -->
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                    <div class="overflow-x-auto table-scroll-hidden">
                        <table class="w-full visit-table">
                            <thead class="bg-gradient-to-r from-steel-blue to-aqua text-white">
                                <tr>
                                    <th class="px-3 py-4 text-left text-sm font-semibold">Reference #</th>
                                    <th class="px-3 py-4 text-left text-sm font-semibold">Pad</th>
                                    <th class="px-3 py-4 text-left text-sm font-semibold">Visitor Name</th>
                                    <th class="px-3 py-4 text-left text-sm font-semibold">Email</th>
                                    <th class="px-3 py-4 text-left text-sm font-semibold">Phone</th>
                                    <th class="px-3 py-4 text-left text-sm font-semibold">Visit Date</th>
                                    <th class="px-3 py-4 text-left text-sm font-semibold">Visit Time</th>
                                    <th class="px-3 py-4 text-left text-sm font-semibold">Date Submitted</th>
                                    <th class="px-3 py-4 text-left text-sm font-semibold">Status</th>
                                    <th class="px-3 py-4 text-left text-sm font-semibold">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <?php foreach ($visits as $visit): ?>
                                    <tr class="hover:bg-frozen-lake hover:bg-opacity-20 transition">
                                        <td class="px-3 py-4 align-top">
                                            <span class="text-sm font-medium text-steel-blue">#<?= str_pad($visit['id'], 6, '0', STR_PAD_LEFT) ?></span>
                                        </td>
                                        <td class="px-3 py-4 align-top">
                                            <span class="text-sm font-semibold text-steel-blue">Pad <?= esc($visit['pad_id']) ?></span>
                                        </td>
                                        <td class="px-3 py-4 align-top">
                                            <span class="text-sm text-gray-900"><?= esc($visit['tenant_name']) ?></span>
                                        </td>
                                        <td class="px-3 py-4 align-top">
                                            <span class="text-sm text-gray-900"><?= esc($visit['tenant_email']) ?></span>
                                        </td>
                                        <td class="px-3 py-4 align-top">
                                            <span class="text-sm text-gray-900"><?= esc($visit['tenant_phone']) ?></span>
                                        </td>
                                        <td class="px-3 py-4 align-top">
                                            <span class="text-sm text-gray-900"><?= date('M d, Y', strtotime($visit['visit_date'])) ?></span>
                                        </td>
                                        <td class="px-3 py-4 align-top">
                                            <span class="text-sm text-gray-900"><?= esc($visit['visit_time']) ?></span>
                                        </td>
                                        <td class="px-3 py-4 align-top">
                                            <span class="text-sm text-gray-500"><?= date('M d, Y', strtotime($visit['created_at'])) ?></span>
                                        </td>
                                        <td class="px-3 py-4 align-top">
                                            <?php
                                            $rawStatus = strtolower(trim((string) ($visit['status'] ?? '')));
                                            $validStatuses = ['pending', 'approved', 'in_progress', 'rejected', 'completed'];
                                            $normalizedStatus = in_array($rawStatus, $validStatuses, true) ? $rawStatus : 'pending';
                                            $statusClass = '';
                                            $statusIcon = '';
                                            $statusText = ucwords(str_replace('_', ' ', $normalizedStatus));
                                            
                                            switch ($normalizedStatus) {
                                                case 'pending':
                                                    $statusClass = 'bg-yellow-100 text-yellow-800';
                                                    $statusIcon = 'fas fa-clock';
                                                    break;
                                                case 'in_progress':
                                                    $statusClass = 'bg-indigo-100 text-indigo-800';
                                                    $statusIcon = 'fas fa-spinner';
                                                    $statusText = 'In Progress';
                                                    break;
                                                case 'approved':
                                                    $statusClass = 'bg-green-100 text-green-800';
                                                    $statusIcon = 'fas fa-check-circle';
                                                    $statusText = 'Approved';
                                                    break;
                                                case 'rejected':
                                                    $statusClass = 'bg-red-100 text-red-800';
                                                    $statusIcon = 'fas fa-times-circle';
                                                    break;
                                                case 'completed':
                                                    $statusClass = 'bg-blue-100 text-blue-800';
                                                    $statusIcon = 'fas fa-check-double';
                                                    break;
                                                default:
                                                    $statusClass = 'bg-yellow-100 text-yellow-800';
                                                    $statusIcon = 'fas fa-clock';
                                                    $statusText = 'Pending';
                                            }
                                            ?>
                                            <span class="<?= $statusClass ?> px-3 py-1 rounded-full text-xs font-semibold inline-flex items-center">
                                                <i class="<?= $statusIcon ?> mr-1"></i><?= $statusText ?>
                                            </span>
                                        </td>
                                        <td class="px-3 py-4 align-top">
                                            <?php if (($visit['status'] ?? '') === 'completed'): ?>
                                                <a href="<?= site_url('customer/rents') . '?pad_id=' . urlencode($visit['pad_id']) ?>"
                                                   class="inline-flex items-center bg-gradient-to-r from-steel-blue to-aqua text-white px-3 py-2 rounded-lg text-xs font-bold hover:shadow-lg transition">
                                                    <i class="fas fa-bookmark mr-1"></i>Rent Now
                                                </a>
                                            <?php else: ?>
                                                <button type="button"
                                                        disabled
                                                        class="inline-flex items-center bg-gray-200 text-gray-500 px-3 py-2 rounded-lg text-xs font-bold cursor-not-allowed opacity-70"
                                                        title="Available after caretaker marks your visit as completed">
                                                    <i class="fas fa-bookmark mr-1"></i>Rent Now
                                                </button>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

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
