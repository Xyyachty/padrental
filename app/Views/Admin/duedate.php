<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tenant Concerns - Vista Living</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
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
        /* Page transition is handled on the content container in JS. */
        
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
        .email-row {
            transition: all 0.2s ease;
        }
        .email-row:hover {
            background-color: rgba(110,177,214,0.1);
        }
        .email-row.unread {
            background-color: rgba(110,177,214,0.15);
            font-weight: 600;
        }
        .email-row.selected {
            background-color: rgba(82,147,187,0.15);
        }
        .tab {
            position: relative;
            transition: all 0.3s ease;
        }
        .tab.active {
            color: #3776A1;
        }
        .tab.active::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            right: 0;
            height: 2px;
            background-color: #3776A1;
        }
        .modal {
            display: none;
            animation: fadeIn 0.3s ease-in-out;
        }
        .modal.active {
            display: flex;
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        .modal-content {
            animation: slideUp 0.3s ease-out;
        }
        @keyframes slideUp {
            from { 
                transform: translateY(30px);
                opacity: 0;
            }
            to { 
                transform: translateY(0);
                opacity: 1;
            }
        }
        .checkbox-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 20px;
            height: 20px;
        }
        .checkbox-wrapper input[type="checkbox"] {
            opacity: 0;
            position: absolute;
        }
        .checkbox-custom {
            width: 18px;
            height: 18px;
            border: 2px solid #5f6368;
            border-radius: 2px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
        }
        .checkbox-wrapper input[type="checkbox"]:checked + .checkbox-custom {
            background-color: #3776A1;
            border-color: #3776A1;
        }
        .checkbox-wrapper input[type="checkbox"]:checked + .checkbox-custom::after {
            content: '\f00c';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            color: white;
            font-size: 12px;
        }
        .gradient-bg {
            background: linear-gradient(160deg, #002b50 0%, #003A6B 50%, #1B5886 100%);
        }
        .welcome-text {
            background: linear-gradient(90deg, #003A6B, #3776A1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .dropdown-menu {
            display: none;
            position: absolute;
            right: 0;
            top: 100%;
            margin-top: 0.5rem;
            min-width: 200px;
            z-index: 50;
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
                <a href="<?= base_url('admin/bookings') ?>" class="sidebar-item">
                    <i class="fas fa-calendar-check"></i><span>Bookings</span>
                    <?php $bookingModel = new \App\Models\BookingModel(); $pendingCount = $bookingModel->getPendingCount(); if ($pendingCount > 0): ?>
                        <span style="margin-left:auto;background:#ef4444;color:white;font-size:0.7rem;border-radius:9999px;padding:2px 7px;font-weight:700;"><?= $pendingCount ?></span>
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
        <main class="flex-1 overflow-y-auto">
            <!-- Top Header -->
            <header style="background:white;border-bottom:1px solid #e8edf2;padding:14px 28px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:40;box-shadow:0 1px 8px rgba(0,0,0,0.05);">
                <div>
                    <div style="font-size:1.45rem;font-weight:700;color:#003A6B;line-height:1.2;">Tenant Concerns</div>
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

            <!-- Email-like Interface -->
            <div class="flex flex-col h-full">
                <!-- Tabs and Actions Bar -->
                <div class="bg-white border-b px-6 py-3">
                    <div class="flex justify-between items-center">
                        <div class="flex items-center space-x-6">
                            <div class="flex items-center space-x-3">
                                <div class="checkbox-wrapper">
                                    <input type="checkbox" id="selectAll">
                                    <div class="checkbox-custom"></div>
                                </div>
                                <button class="text-gray-600 hover:text-blue-sapphire transition">
                                    <i class="fas fa-redo"></i>
                                </button>
                                <button class="text-gray-600 hover:text-blue-sapphire transition">
                                    <i class="fas fa-archive"></i>
                                </button>
                                <button class="text-gray-600 hover:text-blue-sapphire transition">
                                    <i class="fas fa-trash"></i>
                                </button>
                                <button class="text-gray-600 hover:text-blue-sapphire transition">
                                    <i class="fas fa-envelope-open"></i>
                                </button>
                            </div>
                            
                            <div class="flex space-x-6">
                                <button class="tab active px-1 py-2" data-tab="all">
                                    All <span class="text-gray-500">(4)</span>
                                </button>
                                <button class="tab px-1 py-2" data-tab="unread">
                                    Unread <span class="text-gray-500">(2)</span>
                                </button>
                                <button class="tab px-1 py-2" data-tab="pending">
                                    Pending <span class="text-gray-500">(1)</span>
                                </button>
                                <button class="tab px-1 py-2" data-tab="in-progress">
                                    In Progress <span class="text-gray-500">(2)</span>
                                </button>
                                <button class="tab px-1 py-2" data-tab="resolved">
                                    Resolved <span class="text-gray-500">(1)</span>
                                </button>
                            </div>
                        </div>
                        
                        <div class="flex items-center space-x-3">
                            <button class="bg-gradient-to-r from-ateneo-blue to-blue-sapphire text-white px-4 py-2 rounded-lg hover:shadow-lg transition">
                                <i class="fas fa-download mr-2"></i>Export
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Search Bar -->
                <div class="bg-white px-6 py-3 border-b">
                    <div class="relative">
                        <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <input type="text" placeholder="Search concerns..." class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-sapphire">
                    </div>
                </div>

                <!-- Email List -->
                <div class="flex-1 overflow-y-auto bg-white">
                    <div class="divide-y">
                        <!-- Email Row 1 - Unread -->
                        <div class="email-row unread flex items-center px-6 py-3 cursor-pointer" data-id="1" data-status="in-progress">
                            <div class="checkbox-wrapper mr-3">
                                <input type="checkbox" class="email-checkbox">
                                <div class="checkbox-custom"></div>
                            </div>
                            <div class="flex-1 flex items-center">
                                <div class="w-10 h-10 rounded-full mr-3 overflow-hidden">
                                    <img src="https://picsum.photos/seed/tenant1/50/50.jpg" alt="Tenant" class="w-full h-full object-cover">
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex justify-between items-start mb-1">
                                        <h4 class="font-semibold text-ateneo-blue truncate">John Doe - A1 - Skyline Suite</h4>
                                        <span class="text-sm text-gray-500 whitespace-nowrap ml-2">Dec 5, 2024</span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <p class="text-gray-700 truncate">Hi, I'm having an issue with the air conditioning unit in my living room...</p>
                                        <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs font-semibold ml-2">In Progress</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Email Row 2 - Unread -->
                        <div class="email-row unread flex items-center px-6 py-3 cursor-pointer" data-id="3" data-status="pending">
                            <div class="checkbox-wrapper mr-3">
                                <input type="checkbox" class="email-checkbox">
                                <div class="checkbox-custom"></div>
                            </div>
                            <div class="flex-1 flex items-center">
                                <div class="w-10 h-10 rounded-full mr-3 overflow-hidden">
                                    <img src="https://picsum.photos/seed/tenant3/50/50.jpg" alt="Tenant" class="w-full h-full object-cover">
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex justify-between items-start mb-1">
                                        <h4 class="font-semibold text-ateneo-blue truncate">Mike Johnson - C2 - Garden View</h4>
                                        <span class="text-sm text-gray-500 whitespace-nowrap ml-2">Dec 3, 2024</span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <p class="text-gray-700 truncate">Good day, I wanted to bring to your attention that the main entrance gate...</p>
                                        <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded-full text-xs font-semibold ml-2">Pending</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Email Row 3 - Read -->
                        <div class="email-row flex items-center px-6 py-3 cursor-pointer" data-id="2" data-status="resolved">
                            <div class="checkbox-wrapper mr-3">
                                <input type="checkbox" class="email-checkbox">
                                <div class="checkbox-custom"></div>
                            </div>
                            <div class="flex-1 flex items-center">
                                <div class="w-10 h-10 rounded-full mr-3 overflow-hidden">
                                    <img src="https://picsum.photos/seed/tenant2/50/50.jpg" alt="Tenant" class="w-full h-full object-cover">
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex justify-between items-start mb-1">
                                        <h4 class="text-gray-700 truncate">Sarah Smith - B1 - Penthouse Elite</h4>
                                        <span class="text-sm text-gray-500 whitespace-nowrap ml-2">Dec 4, 2024</span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <p class="text-gray-600 truncate">Hello, I need to report a noise issue. The tenants in apartment B2...</p>
                                        <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-semibold ml-2">Resolved</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Email Row 4 - Read -->
                        <div class="email-row flex items-center px-6 py-3 cursor-pointer" data-id="4" data-status="in-progress">
                            <div class="checkbox-wrapper mr-3">
                                <input type="checkbox" class="email-checkbox">
                                <div class="checkbox-custom"></div>
                            </div>
                            <div class="flex-1 flex items-center">
                                <div class="w-10 h-10 rounded-full mr-3 overflow-hidden">
                                    <img src="https://picsum.photos/seed/tenant4/50/50.jpg" alt="Tenant" class="w-full h-full object-cover">
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex justify-between items-start mb-1">
                                        <h4 class="text-gray-700 truncate">Emily Davis - D3 - City View</h4>
                                        <span class="text-sm text-gray-500 whitespace-nowrap ml-2">Dec 2, 2024</span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <p class="text-gray-600 truncate">Hi management, I just wanted to let you know that the water pressure...</p>
                                        <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs font-semibold ml-2">In Progress</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Concern Details Modal -->
    <div id="concernModal" class="modal fixed inset-0 bg-black bg-opacity-50 items-center justify-center z-50">
        <div class="modal-content bg-white rounded-xl shadow-2xl max-w-3xl w-full mx-4 max-h-[90vh] overflow-y-auto">
            <div class="bg-gradient-to-r from-ateneo-blue to-blue-sapphire text-white px-6 py-4 rounded-t-xl flex justify-between items-center">
                <h3 class="text-xl font-bold">Concern Details</h3>
                <button id="closeModal" class="text-white hover:text-baby-blue transition">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            
            <div class="p-6">
                <!-- Tenant and Concern Info -->
                <div class="flex items-center space-x-4 mb-6 pb-6 border-b">
                    <img id="modalTenantImage" src="" alt="Tenant" class="w-16 h-16 rounded-full">
                    <div class="flex-1">
                        <h4 id="modalTenantName" class="text-xl font-bold text-ateneo-blue"></h4>
                        <p id="modalTenantId" class="text-gray-500"></p>
                        <p id="modalTenantApartment" class="text-sm text-blue-sapphire"></p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-gray-500 mb-1">Concern ID</p>
                        <p id="modalConcernId" class="font-semibold text-ateneo-blue"></p>
                    </div>
                </div>

                <!-- Full Message -->
                <div class="bg-iceberg bg-opacity-20 rounded-lg p-4 mb-6">
                    <h5 class="font-semibold text-ateneo-blue mb-3 flex items-center">
                        <i class="fas fa-comment-alt mr-2"></i>Full Message
                    </h5>
                    <p id="modalFullMessage" class="text-gray-700 leading-relaxed"></p>
                </div>

                <!-- Contact Information -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div class="bg-baby-blue bg-opacity-20 rounded-lg p-4">
                        <h5 class="font-semibold text-ateneo-blue mb-3 flex items-center">
                            <i class="fas fa-user mr-2"></i>Contact Information
                        </h5>
                        <p class="text-sm mb-2"><span class="font-medium">Email:</span> <span id="modalEmail"></span></p>
                        <p class="text-sm mb-2"><span class="font-medium">Phone:</span> <span id="modalPhone"></span></p>
                        <p class="text-sm"><span class="font-medium">Preferred Contact:</span> <span id="modalPreferredContact"></span></p>
                    </div>

                    <div class="bg-iceberg bg-opacity-20 rounded-lg p-4">
                        <h5 class="font-semibold text-ateneo-blue mb-3 flex items-center">
                            <i class="fas fa-info-circle mr-2"></i>Concern Information
                        </h5>
                        <p class="text-sm mb-2"><span class="font-medium">Date Submitted:</span> <span id="modalDateSubmitted"></span></p>
                        <p class="text-sm mb-2"><span class="font-medium">Status:</span> <span id="modalStatus"></span></p>
                        <p class="text-sm"><span class="font-medium">Last Updated:</span> <span id="modalLastUpdated"></span></p>
                    </div>
                </div>

                <!-- Actions Taken -->
                <div class="bg-baby-blue bg-opacity-20 rounded-lg p-4 mb-6">
                    <h5 class="font-semibold text-ateneo-blue mb-3 flex items-center">
                        <i class="fas fa-tasks mr-2"></i>Actions Taken
                    </h5>
                    <div class="space-y-2" id="modalActions">
                        <!-- Actions will be populated here -->
                    </div>
                </div>

                <!-- Reply Section -->
                <div class="border-t pt-4">
                    <h5 class="font-semibold text-ateneo-blue mb-3">Send Reply</h5>
                    <div class="space-y-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Status Update</label>
                            <select id="updateStatus" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-sapphire">
                                <option value="pending">Pending</option>
                                <option value="in-progress">In Progress</option>
                                <option value="resolved">Resolved</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Reply Message</label>
                            <textarea id="replyMessage" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-sapphire" placeholder="Type your reply..."></textarea>
                        </div>
                        <button id="sendReplyBtn" class="bg-gradient-to-r from-ateneo-blue to-blue-sapphire text-white px-4 py-2 rounded-lg hover:shadow-lg transition">
                            <i class="fas fa-paper-plane mr-2"></i>Send Reply
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Philippine Time Display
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
        
        // Initial update
        updatePhilippineTime();
        
        // Update every second
        setInterval(updatePhilippineTime, 1000);

        // Profile Dropdown Toggle
        const profileBtn = document.getElementById('profileBtn');
        const profileDropdown = document.getElementById('profileDropdown');
        
        profileBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            profileDropdown.classList.toggle('show');
        });
        
        // Close dropdown when clicking outside
        document.addEventListener('click', () => {
            profileDropdown.classList.remove('show');
        });
        
        // Prevent dropdown from closing when clicking inside
        profileDropdown.addEventListener('click', (e) => {
            e.stopPropagation();
        });
        
        // Concern data
        const concernData = {
            1: {
                tenantName: 'John Doe',
                tenantId: 'ID: T001',
                apartment: 'A1 - Skyline Suite',
                concernId: 'C-2024-001',
                image: 'https://picsum.photos/seed/tenant1/80/80.jpg',
                email: 'john@email.com',
                phone: '+1 234-567-8900',
                preferredContact: 'Email',
                dateSubmitted: 'Dec 5, 2024 at 2:30 PM',
                lastUpdated: 'Dec 6, 2024 at 10:00 AM',
                status: 'In Progress',
                fullMessage: 'Hi, I\'m having an issue with the air conditioning unit in my living room. It\'s making a loud noise and doesn\'t cool the room effectively. I\'ve tried resetting it multiple times but the issue persists. This is particularly concerning as we are experiencing a heatwave. Could you please send someone to check it as soon as possible? Thank you!',
                actions: [
                    { date: 'Dec 5, 2024', note: 'Concern received and assigned to maintenance team', by: 'Admin' },
                    { date: 'Dec 6, 2024', note: 'Maintenance technician scheduled for Dec 7, 2024', by: 'Admin' }
                ]
            },
            2: {
                tenantName: 'Sarah Smith',
                tenantId: 'ID: T002',
                apartment: 'B1 - Penthouse Elite',
                concernId: 'C-2024-002',
                image: 'https://picsum.photos/seed/tenant2/80/80.jpg',
                email: 'sarah@email.com',
                phone: '+1 234-567-8901',
                preferredContact: 'Phone',
                dateSubmitted: 'Dec 4, 2024 at 10:15 PM',
                lastUpdated: 'Dec 6, 2024 at 3:30 PM',
                status: 'Resolved',
                fullMessage: 'Hello, I need to report a noise issue. The tenants in apartment B2 have been playing loud music late at night (after 11 PM) for the past week. I\'ve tried speaking with them directly but the issue continues. This is affecting my sleep and work performance. Could you please look into this matter? Thank you for your attention to this issue.',
                actions: [
                    { date: 'Dec 4, 2024', note: 'Concern received and noise complaint issued to B2 tenants', by: 'Admin' },
                    { date: 'Dec 5, 2024', note: 'Follow-up call with B2 tenants, warning issued', by: 'Admin' },
                    { date: 'Dec 6, 2024', note: 'Final check with Sarah Smith - issue resolved', by: 'Admin' }
                ]
            },
            3: {
                tenantName: 'Mike Johnson',
                tenantId: 'ID: T003',
                apartment: 'C2 - Garden View',
                concernId: 'C-2024-003',
                image: 'https://picsum.photos/seed/tenant3/80/80.jpg',
                email: 'mike@email.com',
                phone: '+1 234-567-8902',
                preferredContact: 'Email',
                dateSubmitted: 'Dec 3, 2024 at 4:45 PM',
                lastUpdated: 'Dec 3, 2024 at 5:00 PM',
                status: 'Pending',
                fullMessage: 'Good day, I wanted to bring to your attention that the main entrance gate has been malfunctioning occasionally. It doesn\'t always close properly, which could be a security concern. This happens intermittently, about 2-3 times per week. I think it might need some maintenance. Please let me know when this will be addressed. Thanks!',
                actions: [
                    { date: 'Dec 3, 2024', note: 'Concern received and forwarded to security team', by: 'Admin' }
                ]
            },
            4: {
                tenantName: 'Emily Davis',
                tenantId: 'ID: T004',
                apartment: 'D3 - City View',
                concernId: 'C-2024-004',
                image: 'https://picsum.photos/seed/tenant4/80/80.jpg',
                email: 'emily@email.com',
                phone: '+1 234-567-8903',
                preferredContact: 'Phone',
                dateSubmitted: 'Dec 2, 2024 at 9:00 AM',
                lastUpdated: 'Dec 2, 2024 at 11:30 AM',
                status: 'In Progress',
                fullMessage: 'Hi management, I just wanted to let you know that the water pressure in my apartment has been very low for the past two days. It\'s affecting my daily routine, especially in the morning. I\'ve checked with my neighbors and they seem to be experiencing the same issue. Could you please send someone to investigate? Thank you for your help!',
                actions: [
                    { date: 'Dec 2, 2024', note: 'Concern received and plumbing team notified', by: 'Admin' },
                    { date: 'Dec 2, 2024', note: 'Inspection scheduled for Dec 3, 2024', by: 'Admin' }
                ]
            }
        };

        // Modal elements
        const modal = document.getElementById('concernModal');
        const closeModalBtn = document.getElementById('closeModal');
        const sendReplyBtn = document.getElementById('sendReplyBtn');

        // Tab elements
        const tabs = document.querySelectorAll('.tab');
        const emailRows = document.querySelectorAll('.email-row');
        const selectAllCheckbox = document.getElementById('selectAll');
        const emailCheckboxes = document.querySelectorAll('.email-checkbox');

        // Tab functionality
        tabs.forEach(tab => {
            tab.addEventListener('click', () => {
                // Update active tab
                tabs.forEach(t => t.classList.remove('active'));
                tab.classList.add('active');
                
                // Filter emails based on tab
                const tabName = tab.getAttribute('data-tab');
                
                emailRows.forEach(row => {
                    if (tabName === 'all') {
                        row.style.display = 'flex';
                    } else if (tabName === 'unread') {
                        row.style.display = row.classList.contains('unread') ? 'flex' : 'none';
                    } else {
                        const status = row.getAttribute('data-status');
                        row.style.display = status === tabName ? 'flex' : 'none';
                    }
                });
            });
        });

        // Select all checkbox functionality
        selectAllCheckbox.addEventListener('change', () => {
            const isChecked = selectAllCheckbox.checked;
            emailCheckboxes.forEach(checkbox => {
                checkbox.checked = isChecked;
            });
        });

        // Individual checkbox functionality
        emailCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', () => {
                const allChecked = Array.from(emailCheckboxes).every(cb => cb.checked);
                const someChecked = Array.from(emailCheckboxes).some(cb => cb.checked);
                
                selectAllCheckbox.checked = allChecked;
                selectAllCheckbox.indeterminate = someChecked && !allChecked;
            });
        });

        // Email row click functionality
        emailRows.forEach(row => {
            row.addEventListener('click', (e) => {
                // Don't open modal if checkbox was clicked
                if (e.target.closest('.checkbox-wrapper')) {
                    return;
                }
                
                // Mark as read
                row.classList.remove('unread');
                
                // Open modal
                const concernId = row.getAttribute('data-id');
                openModal(concernId);
            });
        });

        // Open modal function
        function openModal(concernId) {
            const concern = concernData[concernId];
            if (!concern) return;

            // Populate modal with concern data
            document.getElementById('modalTenantImage').src = concern.image;
            document.getElementById('modalTenantName').textContent = concern.tenantName;
            document.getElementById('modalTenantId').textContent = concern.tenantId;
            document.getElementById('modalTenantApartment').textContent = concern.apartment;
            document.getElementById('modalConcernId').textContent = concern.concernId;
            document.getElementById('modalEmail').textContent = concern.email;
            document.getElementById('modalPhone').textContent = concern.phone;
            document.getElementById('modalPreferredContact').textContent = concern.preferredContact;
            document.getElementById('modalDateSubmitted').textContent = concern.dateSubmitted;
            document.getElementById('modalLastUpdated').textContent = concern.lastUpdated;
            document.getElementById('modalFullMessage').textContent = concern.fullMessage;

            // Set status badge
            const statusBadge = document.getElementById('modalStatus');
            statusBadge.textContent = concern.status;
            statusBadge.className = 'inline-block px-3 py-1 rounded-full text-sm font-medium ';
            if (concern.status === 'Resolved') {
                statusBadge.className += 'bg-green-100 text-green-800';
            } else if (concern.status === 'In Progress') {
                statusBadge.className += 'bg-yellow-100 text-yellow-800';
            } else {
                statusBadge.className += 'bg-gray-100 text-gray-800';
            }

            // Populate actions
            const actionsContainer = document.getElementById('modalActions');
            actionsContainer.innerHTML = '';
            concern.actions.forEach(action => {
                const actionDiv = document.createElement('div');
                actionDiv.className = 'border-b pb-2 mb-2 last:border-0';
                actionDiv.innerHTML = `
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-700">${action.note}</span>
                        <span class="text-xs text-gray-500">${action.date}</span>
                    </div>
                    <p class="text-xs text-gray-500">By: ${action.by}</p>
                `;
                actionsContainer.appendChild(actionDiv);
            });

            // Set current status in update dropdown
            document.getElementById('updateStatus').value = concern.status.toLowerCase().replace(' ', '-');

            // Show modal
            modal.classList.add('active');
        }

        // Close modal function
        function closeModal() {
            modal.classList.remove('active');
            document.getElementById('replyMessage').value = '';
        }

        // Event listeners
        closeModalBtn.addEventListener('click', closeModal);

        // Close modal when clicking outside
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                closeModal();
            }
        });

        // Send reply button
        sendReplyBtn.addEventListener('click', () => {
            const status = document.getElementById('updateStatus').value;
            const message = document.getElementById('replyMessage').value;
            
            if (message.trim() === '') {
                alert('Please enter a reply message');
                return;
            }
            
            alert(`Reply sent with status update: ${status}`);
            closeModal();
        });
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