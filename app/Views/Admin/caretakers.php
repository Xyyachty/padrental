<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Caretakers - Vista Living</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
        .table-row:hover {
            background-color: rgba(110,177,214,0.1);
        }
        .action-btn {
            transition: all 0.2s ease;
        }
        .action-btn:hover {
            transform: translateY(-2px);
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

        /* Custom Scrollbar for Modal */
        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 4px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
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
                <a href="<?= base_url('admin/caretakers') ?>" class="sidebar-item active">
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
                    <div style="font-size:1.45rem;font-weight:700;color:#003A6B;line-height:1.2;">Manage Caretaker</div>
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

            <!-- Caretaker Management Section -->
            <section class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <div class="flex items-center space-x-4">
                        <input type="text" id="searchInput" placeholder="Search caretakers..." 
                               class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-sapphire focus:outline-none">
                    </div>
                    <button id="addCaretakerBtn" class="bg-gradient-to-r from-ateneo-blue to-blue-sapphire text-white px-6 py-2 rounded-lg hover:shadow-lg transition">
                        <i class="fas fa-plus mr-2"></i>Add Caretaker
                    </button>
                </div>
                
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <table class="w-full">
                        <thead class="bg-gradient-to-r from-ateneo-blue to-blue-sapphire text-white">
                            <tr>
                                <th class="px-6 py-3 text-left">Name</th>
                                <th class="px-6 py-3 text-left">Username</th>
                                <th class="px-6 py-3 text-left">Contact Number</th>
                                <th class="px-6 py-3 text-left">Email</th>
                                <th class="px-6 py-3 text-left">Assigned Pads</th>
                                <th class="px-6 py-3 text-left">Status</th>
                                <th class="px-6 py-3 text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="caretakerTableBody">
                            <!-- Data will be loaded dynamically -->
                            <tr>
                                <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                                    <i class="fas fa-spinner fa-spin text-2xl mb-2"></i>
                                    <p>Loading caretakers...</p>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>
    
    <!-- Add/Edit Caretaker Modal -->
    <div id="caretakerModal" class="fixed inset-0 bg-gray-900 bg-opacity-60 backdrop-blur-sm items-center justify-center z-50 hidden transition-opacity duration-300">
        <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full mx-4 flex flex-col transform transition-all duration-300 scale-100">
            <!-- Modal Header -->
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50 rounded-t-2xl">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-blue-50 flex items-center justify-center text-blue-sapphire shadow-inner">
                        <i class="fas fa-user-shield text-lg"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-800" id="modalTitle">Caretaker Details</h3>
                        <p class="text-xs text-gray-500 mt-0.5">Manage caretaker profile and credentials</p>
                    </div>
                </div>
                <button id="closeModal" class="text-gray-400 hover:text-red-500 hover:bg-red-50 w-8 h-8 rounded-full flex items-center justify-center transition-colors">
                    <i class="fas fa-times text-lg"></i>
                </button>
            </div>
            
            <div class="px-6 py-5">
                <form id="caretakerForm" class="space-y-5">
                    <!-- Personal Information Section -->
                    <div>
                        <h4 class="text-sm border-b pb-1.5 mb-3 font-semibold text-gray-700 flex items-center gap-2">
                            <i class="fas fa-id-card text-blue-sapphire/70"></i> Personal Information
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="space-y-1">
                                <label class="text-sm font-medium text-gray-700">First Name <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-user text-gray-400 text-sm"></i>
                                    </div>
                                    <input type="text" id="caretakerFirstName" class="w-full pl-10 pr-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:bg-white focus:ring-2 focus:ring-blue-sapphire/20 focus:border-blue-sapphire outline-none transition-all" placeholder="Juan" required>
                                </div>
                            </div>
                            <div class="space-y-1">
                                <label class="text-sm font-medium text-gray-700">Last Name <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-user text-gray-400 text-sm"></i>
                                    </div>
                                    <input type="text" id="caretakerLastName" class="w-full pl-10 pr-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:bg-white focus:ring-2 focus:ring-blue-sapphire/20 focus:border-blue-sapphire outline-none transition-all" placeholder="Dela Cruz" required>
                                </div>
                            </div>
                            <div class="space-y-1">
                                <label class="text-sm font-medium text-gray-700">Contact Number <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-phone text-gray-400 text-sm"></i>
                                    </div>
                                    <input type="tel" id="caretakerContact" class="w-full pl-10 pr-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:bg-white focus:ring-2 focus:ring-blue-sapphire/20 focus:border-blue-sapphire outline-none transition-all" placeholder="+63 912 345 6789" required>
                                </div>
                            </div>
                            <div class="space-y-1">
                                <label class="text-sm font-medium text-gray-700">Email Address <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-envelope text-gray-400 text-sm"></i>
                                    </div>
                                    <input type="email" id="caretakerEmail" class="w-full pl-10 pr-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:bg-white focus:ring-2 focus:ring-blue-sapphire/20 focus:border-blue-sapphire outline-none transition-all" placeholder="juan@example.com" required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Account Details Section -->
                    <div>
                        <h4 class="text-sm border-b pb-1.5 mb-3 font-semibold text-gray-700 flex items-center gap-2">
                            <i class="fas fa-key text-blue-sapphire/70"></i> Account Credentials
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="space-y-1">
                                <label class="text-sm font-medium text-gray-700">Username <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-at text-gray-400 text-sm"></i>
                                    </div>
                                    <input type="text" id="caretakerUsername" class="w-full pl-10 pr-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:bg-white focus:ring-2 focus:ring-blue-sapphire/20 focus:border-blue-sapphire outline-none transition-all" placeholder="caretaker_juan" required>
                                </div>
                            </div>
                            <div class="space-y-1">
                                <label class="text-sm font-medium text-gray-700">Password <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-lock text-gray-400 text-sm"></i>
                                    </div>
                                    <input type="password" id="caretakerPassword" class="w-full pl-10 pr-10 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:bg-white focus:ring-2 focus:ring-blue-sapphire/20 focus:border-blue-sapphire outline-none transition-all" placeholder="********" required>
                                    <button type="button" onclick="togglePassword()" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-blue-sapphire transition-colors focus:outline-none">
                                        <i class="fas fa-eye" id="togglePasswordIcon"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="space-y-1">
                                <label class="text-sm font-medium text-gray-700">Role</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-user-tag text-gray-400 text-sm"></i>
                                    </div>
                                    <input type="text" id="caretakerRole" value="Caretaker" class="w-full pl-10 pr-4 py-2 bg-gray-100 border border-gray-200 rounded-lg text-sm text-gray-500 cursor-not-allowed select-none" readonly>
                                </div>
                            </div>
                            <div class="space-y-1">
                                <label class="text-sm font-medium text-gray-700">Status</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-toggle-on text-gray-400 text-sm"></i>
                                    </div>
                                    <select id="caretakerStatus" class="w-full pl-10 pr-8 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:bg-white focus:ring-2 focus:ring-blue-sapphire/20 focus:border-blue-sapphire outline-none transition-all appearance-none">
                                        <option value="active">Active</option>
                                        <option value="disabled">Inactive</option>
                                    </select>
                                    <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-gray-500">
                                        <i class="fas fa-chevron-down text-xs"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            
            <!-- Modal Footer with Buttons -->
            <div class="px-6 py-4 border-t border-gray-100 bg-gray-50/50 rounded-b-2xl flex justify-between items-center sm:flex-row flex-col gap-3 sm:gap-0">
                <div class="w-full sm:w-auto">
                    <button type="button" id="disableBtn" class="w-full sm:w-auto bg-red-50 text-red-600 hover:bg-red-100 hover:text-red-700 px-4 py-2 rounded-lg text-sm font-medium transition-colors hidden ring-1 ring-red-200 flex items-center justify-center gap-2">
                        <i class="fas fa-ban"></i> <span id="disableBtnText">Disable Account</span>
                    </button>
                </div>
                <div class="flex items-center gap-3 w-full sm:w-auto justify-end">
                    <button type="button" id="cancelBtn" class="px-5 py-2 text-gray-600 hover:text-gray-800 hover:bg-gray-200 rounded-lg text-sm font-medium transition-colors">
                        Cancel
                    </button>
                    <button type="submit" form="caretakerForm" class="bg-blue-sapphire hover:bg-ateneo-blue text-white px-6 py-2 rounded-lg text-sm font-medium shadow-sm hover:shadow transition-all flex items-center gap-2">
                        <i class="fas fa-save"></i> <span id="submitBtnText">Save Caretaker</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Assign Pads Modal -->
    <div id="assignPadsModal" class="fixed inset-0 bg-gray-900 bg-opacity-60 backdrop-blur-sm items-center justify-center z-50 hidden transition-opacity duration-300">
        <div class="bg-white rounded-2xl shadow-2xl max-w-4xl w-full mx-4 flex flex-col transform transition-all duration-300 scale-100">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50 rounded-t-2xl">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-blue-50 flex items-center justify-center text-blue-sapphire shadow-inner">
                        <i class="fas fa-building text-lg"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">Assign Pads to <span id="assignCaretakerName" class="text-blue-sapphire"></span></h3>
                        <p class="text-xs text-gray-500 mt-0.5">Manage pad assignments for this caretaker</p>
                    </div>
                </div>
                <button id="closeAssignModal" class="text-gray-400 hover:text-red-500 hover:bg-red-50 w-8 h-8 rounded-full flex items-center justify-center transition-colors">
                    <i class="fas fa-times text-lg"></i>
                </button>
            </div>
            
            <div class="p-6">
                <!-- Currently Assigned Pads -->
                <div class="mb-6">
                    <h4 class="text-sm border-b pb-1.5 mb-3 font-semibold text-gray-700 flex items-center gap-2">
                        <i class="fas fa-check-circle text-green-600/70"></i> Currently Assigned Pads
                    </h4>
                    <div id="assignedPadsList" class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <!-- Assigned pads will be loaded here -->
                    </div>
                </div>

                <!-- Available Pads for Assignment -->
                <div>
                    <h4 class="text-sm border-b pb-1.5 mb-3 font-semibold text-gray-700 flex items-center gap-2">
                        <i class="fas fa-plus-circle text-blue-sapphire/70"></i> Available Pads
                    </h4>
                    <div class="mb-4 relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400 text-sm"></i>
                        </div>
                        <input type="text" id="searchPads" placeholder="Search by pad code, name, or status..." 
                               class="w-full pl-10 pr-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:bg-white focus:ring-2 focus:ring-blue-sapphire/20 focus:border-blue-sapphire outline-none transition-all">
                    </div>
                    <div id="availablePadsList" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3 min-h-[220px] content-start">
                        <!-- Available pads will be loaded here -->
                    </div>
                    
                    <!-- Pagination Controls -->
                    <div class="flex justify-between items-center mt-4 pt-3 border-t border-gray-100">
                        <div class="text-sm text-gray-500 font-medium">
                            Showing <span id="padStartRecord" class="text-gray-900">1</span> to <span id="padEndRecord" class="text-gray-900">9</span> of <span id="padTotalRecords" class="text-gray-900">0</span> pads
                        </div>
                        <div class="flex space-x-2">
                            <button id="padPrevBtn" class="flex items-center gap-1 px-3 py-1.5 rounded-lg border border-gray-200 bg-white text-gray-600 hover:bg-gray-50 hover:text-gray-900 disabled:opacity-50 disabled:cursor-not-allowed transition-colors text-sm font-medium shadow-sm" disabled>
                                <i class="fas fa-chevron-left text-xs"></i> Previous
                            </button>
                            <div id="padPageNumbers" class="flex space-x-1">
                                <!-- Page numbers will be populated by JavaScript -->
                            </div>
                            <button id="padNextBtn" class="flex items-center gap-1 px-3 py-1.5 rounded-lg border border-gray-200 bg-white text-gray-600 hover:bg-gray-50 hover:text-gray-900 disabled:opacity-50 disabled:cursor-not-allowed transition-colors text-sm font-medium shadow-sm">
                                Next <i class="fas fa-chevron-right text-xs"></i>
                            </button>
                        </div>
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
        
        updatePhilippineTime();
        setInterval(updatePhilippineTime, 1000);

        // Profile Dropdown
        const profileBtn = document.getElementById('profileBtn');
        const profileDropdown = document.getElementById('profileDropdown');
        
        profileBtn.addEventListener('click', () => {
            profileDropdown.classList.toggle('show');
        });
        
        document.addEventListener('click', (e) => {
            if (!profileBtn.contains(e.target) && !profileDropdown.contains(e.target)) {
                profileDropdown.classList.remove('show');
            }
        });

        // Modal handlers
        const addCaretakerBtn = document.getElementById('addCaretakerBtn');
        const caretakerModal = document.getElementById('caretakerModal');
        const closeModal = document.getElementById('closeModal');
        const cancelBtn = document.getElementById('cancelBtn');
        const caretakerForm = document.getElementById('caretakerForm');

        let currentMode = 'add'; // 'add' or 'edit'
        let currentCaretakerId = null;
        let allCaretakers = [];

        // Load caretakers on page load
        loadCaretakers();

        function loadCaretakers() {
            fetch('<?= base_url('admin/api/caretakers') ?>')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        allCaretakers = data.data;
                        renderCaretakers(allCaretakers);
                    } else {
                        showError('Failed to load caretakers');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    document.getElementById('caretakerTableBody').innerHTML = `
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-red-500">
                                <i class="fas fa-exclamation-circle text-2xl mb-2"></i>
                                <p>Failed to load caretakers</p>
                            </td>
                        </tr>
                    `;
                });
        }

        function renderCaretakers(caretakers) {
            const tbody = document.getElementById('caretakerTableBody');
            
            if (caretakers.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                            <i class="fas fa-users text-3xl mb-2"></i>
                            <p>No caretakers found</p>
                        </td>
                    </tr>
                `;
                return;
            }

            tbody.innerHTML = caretakers.map(caretaker => {
                const initials = (caretaker.first_name.charAt(0) + caretaker.last_name.charAt(0)).toUpperCase();
                const statusClass = caretaker.status === 'active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700';
                const statusText = caretaker.status === 'active' ? 'Active' : 'Inactive';
                const padCount = caretaker.pad_count || 0;
                
                return `
                    <tr class="table-row border-b border-gray-200">
                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 rounded-full bg-blue-sapphire flex items-center justify-center text-white font-semibold">
                                    ${initials}
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-800">${caretaker.last_name}, ${caretaker.first_name}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-gray-700">${caretaker.username || '-'}</td>
                        <td class="px-6 py-4 text-gray-700">${caretaker.contact_number}</td>
                        <td class="px-6 py-4 text-gray-700">${caretaker.email}</td>
                        <td class="px-6 py-4">
                            <span class="bg-iceberg bg-opacity-40 text-ateneo-blue px-4 py-2 rounded-lg text-sm font-semibold">
                                <i class="fas fa-home mr-1"></i>${padCount} ${padCount === 1 ? 'Pad' : 'Pads'}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="${statusClass} px-3 py-1 rounded-full text-sm font-semibold">${statusText}</span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex items-center space-x-2 justify-center">
                                <button class="action-btn bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded-lg transition" onclick="viewCaretaker(${caretaker.id})" title="View Details">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="action-btn bg-green-600 hover:bg-green-700 text-white px-3 py-2 rounded-lg transition" onclick="openAssignPadsModal(${caretaker.id}, '${caretaker.first_name} ${caretaker.last_name}')" title="Assign Pads">
                                    <i class="fas fa-building"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                `;
            }).join('');
        }

        addCaretakerBtn.addEventListener('click', () => {
            currentMode = 'add';
            currentCaretakerId = null;
            caretakerModal.classList.remove('hidden');
            caretakerModal.classList.add('flex');
            document.getElementById('modalTitle').textContent = 'Add Caretaker';
            document.getElementById('submitBtnText').textContent = 'Save Caretaker';
            document.getElementById('disableBtn').classList.add('hidden');
            
            // Enable all fields for add mode
            document.querySelectorAll('#caretakerForm input, #caretakerForm select').forEach(field => {
                if (field.id !== 'caretakerRole') {
                    field.removeAttribute('readonly');
                    field.removeAttribute('disabled');
                    field.classList.remove('bg-gray-100', 'cursor-not-allowed');
                }
            });
            
            caretakerForm.reset();
            const caretakerStatus = document.getElementById('caretakerStatus');
            caretakerStatus.value = 'active';
            caretakerStatus.setAttribute('disabled', 'disabled');
            caretakerStatus.classList.add('bg-gray-100', 'cursor-not-allowed');
        });

        // View caretaker function
        window.viewCaretaker = function(id) {
            const caretaker = allCaretakers.find(c => c.id == id);
            if (!caretaker) return;

            currentMode = 'edit';
            currentCaretakerId = id;
            caretakerModal.classList.remove('hidden');
            caretakerModal.classList.add('flex');
            document.getElementById('modalTitle').textContent = 'Caretaker Details';
            document.getElementById('submitBtnText').textContent = 'Update';
            
            // Show disable/enable button
            const disableBtn = document.getElementById('disableBtn');
            const disableBtnText = document.getElementById('disableBtnText');
            disableBtn.classList.remove('hidden');
            
            // Icon toggling
            let iconHtml = caretaker.status === 'active' ? '<i class="fas fa-ban"></i>' : '<i class="fas fa-check-circle"></i>';
            
            if (caretaker.status === 'active') {
                disableBtn.classList.remove('bg-green-50', 'text-green-600', 'hover:bg-green-100', 'hover:text-green-700', 'ring-green-200');
                disableBtn.classList.add('bg-red-50', 'text-red-600', 'hover:bg-red-100', 'hover:text-red-700', 'ring-red-200');
                disableBtn.innerHTML = `${iconHtml} <span id="disableBtnText">Disable Account</span>`;
            } else {
                disableBtn.classList.remove('bg-red-50', 'text-red-600', 'hover:bg-red-100', 'hover:text-red-700', 'ring-red-200');
                disableBtn.classList.add('bg-green-50', 'text-green-600', 'hover:bg-green-100', 'hover:text-green-700', 'ring-green-200');
                disableBtn.innerHTML = `${iconHtml} <span id="disableBtnText">Enable Account</span>`;
            }
            
            // Populate form with caretaker data
            document.getElementById('caretakerLastName').value = caretaker.last_name;
            document.getElementById('caretakerFirstName').value = caretaker.first_name;
            document.getElementById('caretakerContact').value = caretaker.contact_number;
            document.getElementById('caretakerEmail').value = caretaker.email;
            document.getElementById('caretakerUsername').value = caretaker.username || '';
            document.getElementById('caretakerPassword').value = '********';
            document.getElementById('caretakerStatus').value = caretaker.status || 'active';

            // In edit mode, only contact, email and status are editable.
            const editableInEditMode = new Set(['caretakerContact', 'caretakerEmail', 'caretakerStatus']);
            document.querySelectorAll('#caretakerForm input, #caretakerForm select').forEach(field => {
                if (field.id === 'caretakerRole') {
                    return;
                }

                if (editableInEditMode.has(field.id)) {
                    field.removeAttribute('readonly');
                    field.removeAttribute('disabled');
                    field.classList.remove('bg-gray-100', 'cursor-not-allowed');
                } else {
                    field.setAttribute('readonly', 'readonly');
                    if (field.tagName.toLowerCase() === 'select') {
                        field.setAttribute('disabled', 'disabled');
                    }
                    field.classList.add('bg-gray-100', 'cursor-not-allowed');
                }
            });
        };

        closeModal.addEventListener('click', () => {
            caretakerModal.classList.add('hidden');
            caretakerModal.classList.remove('flex');
        });

        cancelBtn.addEventListener('click', () => {
            caretakerModal.classList.add('hidden');
            caretakerModal.classList.remove('flex');
        });

        // Disable/Enable button handler
        document.getElementById('disableBtn').addEventListener('click', () => {
            const caretaker = allCaretakers.find(c => c.id == currentCaretakerId);
            const action = caretaker.status === 'active' ? 'Disable' : 'Enable';
            const actionLower = action.toLowerCase();
            
            Swal.fire({
                title: `${action} Account?`,
                text: `Are you sure you want to ${actionLower} this caretaker account?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: caretaker.status === 'active' ? '#ea580c' : '#10b981',
                cancelButtonColor: '#6b7280',
                confirmButtonText: `Yes, ${action}!`,
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(`<?= base_url('admin/api/caretakers/toggle-status/') ?>${currentCaretakerId}`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                icon: 'success',
                                title: `${action}d!`,
                                text: `Caretaker account has been ${actionLower}d successfully`,
                                confirmButtonColor: '#003A6B'
                            }).then(() => {
                                caretakerModal.classList.add('hidden');
                                caretakerModal.classList.remove('flex');
                                loadCaretakers();
                            });
                        } else {
                            showError(data.message || 'Failed to update status');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        showError('Failed to update caretaker status');
                    });
                }
            });
        });

        caretakerForm.addEventListener('submit', (e) => {
            e.preventDefault();
            
            // Get form values
            const lastName = document.getElementById('caretakerLastName').value;
            const firstName = document.getElementById('caretakerFirstName').value;
            const contact = document.getElementById('caretakerContact').value;
            const email = document.getElementById('caretakerEmail').value;
            const username = document.getElementById('caretakerUsername').value;
            const password = document.getElementById('caretakerPassword').value;
            const status = document.getElementById('caretakerStatus').value;

            // Validate password strength for new caretakers
            if (currentMode === 'add' && password.length < 6) {
                Swal.fire({
                    icon: 'error',
                    title: 'Invalid Password',
                    text: 'Password must be at least 6 characters long',
                    confirmButtonColor: '#003A6B'
                });
                return;
            }

            // Prepare form data
            const formData = new FormData();
            formData.append('contact_number', contact);
            formData.append('email', email);

            if (currentMode === 'add') {
                formData.append('first_name', firstName);
                formData.append('last_name', lastName);
                formData.append('username', username);
                formData.append('password', password);
            } else {
                formData.append('status', status);
            }

            const url = currentMode === 'add' 
                ? '<?= base_url('admin/api/caretakers/create') ?>'
                : `<?= base_url('admin/api/caretakers/update/') ?>${currentCaretakerId}`;
            
            fetch(url, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const actionText = currentMode === 'add' ? 'added' : 'updated';
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: `Caretaker ${actionText} successfully`,
                        confirmButtonColor: '#003A6B'
                    }).then(() => {
                        caretakerModal.classList.add('hidden');
                        caretakerModal.classList.remove('flex');
                        caretakerForm.reset();
                        loadCaretakers();
                    });
                } else {
                    let errorMessage = data.message || 'Failed to save caretaker';
                    if (data.errors) {
                        errorMessage += '<br><br>' + Object.values(data.errors).join('<br>');
                    }
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        html: errorMessage,
                        confirmButtonColor: '#003A6B'
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showError('Failed to save caretaker');
            });
        });

        function showError(message) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: message,
                confirmButtonColor: '#003A6B'
            });
        }

        // Toggle password visibility
        function togglePassword() {
            const passwordInput = document.getElementById('caretakerPassword');
            const toggleIcon = document.getElementById('togglePasswordIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }

        // Make togglePassword available globally
        window.togglePassword = togglePassword;

        // Search functionality
        const searchInput = document.getElementById('searchInput');
        searchInput.addEventListener('input', (e) => {
            const searchTerm = e.target.value.toLowerCase();
            const rows = document.querySelectorAll('#caretakerTableBody tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });

        // ============= PAD ASSIGNMENT FUNCTIONALITY =============

        const assignPadsModal = document.getElementById('assignPadsModal');
        const closeAssignModal = document.getElementById('closeAssignModal');
        let currentAssignCaretakerId = null;
        let allPads = [];
        let assignedPads = [];
        
        // Pagination variables for available pads
        let currentPadPage = 1;
        const padsPerPage = 9; // 3 columns x 3 rows
        let totalPadPages = 1;
        let filteredAvailablePads = [];
        let searchTerm = '';

        // Open assign pads modal
        window.openAssignPadsModal = function(caretakerId, caretakerName) {
            currentAssignCaretakerId = caretakerId;
            document.getElementById('assignCaretakerName').textContent = caretakerName;
            assignPadsModal.classList.remove('hidden');
            assignPadsModal.classList.add('flex');
            
            // Reset pagination and search
            currentPadPage = 1;
            searchTerm = '';
            document.getElementById('searchPads').value = '';
            
            // Load caretaker's assigned pads and all available pads
            loadCaretakerPads(caretakerId);
            loadAllPads();
        };

        // Close assign pads modal
        closeAssignModal.addEventListener('click', () => {
            assignPadsModal.classList.add('hidden');
            assignPadsModal.classList.remove('flex');
        });

        // Load caretaker's assigned pads
        function loadCaretakerPads(caretakerId) {
            fetch(`<?= base_url('admin/api/caretakers/') ?>${caretakerId}/pads`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    assignedPads = data.data.assigned_pads || [];
                    renderAssignedPads();
                } else {
                    document.getElementById('assignedPadsList').innerHTML = '<p class="text-gray-500 col-span-full text-center">Failed to load assigned pads</p>';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                document.getElementById('assignedPadsList').innerHTML = '<p class="text-red-500 col-span-full text-center">Error loading assigned pads</p>';
            });
        }

        // Load all pads
        function loadAllPads() {
            fetch('<?= base_url('admin/api/pads/available') ?>', {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    allPads = data.data;
                    renderAvailablePads();
                } else {
                    document.getElementById('availablePadsList').innerHTML = '<p class="text-gray-500 col-span-full text-center">Failed to load pads</p>';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                document.getElementById('availablePadsList').innerHTML = '<p class="text-red-500 col-span-full text-center">Error loading pads</p>';
            });
        }

        // Render assigned pads
        function renderAssignedPads() {
            const container = document.getElementById('assignedPadsList');
            
            if (assignedPads.length === 0) {
                container.innerHTML = '<p class="text-gray-500 col-span-full text-center py-4">No pads assigned yet</p>';
                return;
            }

            container.innerHTML = assignedPads.map(pad => `
                <div class="border border-gray-200 rounded-lg p-3 flex items-center justify-between hover:bg-gray-50 transition">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 rounded-lg bg-blue-sapphire flex items-center justify-center text-white font-semibold">
                            <i class="fas fa-home"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800">${pad.pad_code}</p>
                            <p class="text-xs text-gray-500">${pad.pad_name}</p>
                        </div>
                    </div>
                    <button onclick="unassignPad(${pad.id}, '${pad.pad_code}')" 
                            class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-lg text-sm transition">
                        <i class="fas fa-times mr-1"></i>Remove
                    </button>
                </div>
            `).join('');
        }

        // Render available pads with pagination
        function renderAvailablePads() {
            const assignedPadIds = assignedPads.map(p => p.id);
            filteredAvailablePads = allPads.filter(pad => !assignedPadIds.includes(pad.id));
            
            // Apply search filter if search term exists
            if (searchTerm) {
                filteredAvailablePads = filteredAvailablePads.filter(pad => 
                    pad.pad_code.toLowerCase().includes(searchTerm) ||
                    pad.pad_name.toLowerCase().includes(searchTerm) ||
                    pad.status.toLowerCase().includes(searchTerm)
                );
            }
            
            renderFilteredPads();
        }

        // Update pad pagination info
        function updatePadPaginationInfo(start, end, total) {
            document.getElementById('padStartRecord').textContent = start;
            document.getElementById('padEndRecord').textContent = end;
            document.getElementById('padTotalRecords').textContent = total;
        }

        // Update pad pagination buttons
        function updatePadPaginationButtons() {
            const pageNumbers = document.getElementById('padPageNumbers');
            pageNumbers.innerHTML = '';
            
            // Only show page numbers if there are multiple pages
            if (totalPadPages > 1) {
                for (let i = 1; i <= totalPadPages; i++) {
                    const button = document.createElement('button');
                    button.className = `page-btn w-8 h-8 flex items-center justify-center rounded-lg border text-sm font-medium transition-colors ${i === currentPadPage ? 'active bg-blue-sapphire text-white border-blue-sapphire shadow-sm' : 'border-gray-200 bg-white text-gray-600 hover:bg-gray-50 hover:text-gray-900 shadow-sm'}`;
                    button.textContent = i;
                    button.onclick = () => goToPadPage(i);
                    pageNumbers.appendChild(button);
                }
            }
            
            // Update prev/next buttons
            document.getElementById('padPrevBtn').disabled = currentPadPage === 1;
            document.getElementById('padNextBtn').disabled = currentPadPage === totalPadPages;
        }

        // Go to specific pad page
        function goToPadPage(page) {
            currentPadPage = page;
            renderFilteredPads();
        }

        // Pad pagination button handlers
        document.getElementById('padPrevBtn').addEventListener('click', () => {
            if (currentPadPage > 1) {
                currentPadPage--;
                renderFilteredPads();
            }
        });

        document.getElementById('padNextBtn').addEventListener('click', () => {
            if (currentPadPage < totalPadPages) {
                currentPadPage++;
                renderFilteredPads();
            }
        });

        // Assign pad to caretaker
        window.assignPad = function(padId, padCode) {
            const formData = new FormData();
            formData.append('caretaker_id', currentAssignCaretakerId);
            formData.append('pad_id', padId);

            fetch('<?= base_url('admin/api/pads/assign') ?>', {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: `Pad ${padCode} assigned successfully`,
                        confirmButtonColor: '#003A6B',
                        timer: 2000
                    });
                    // Reload the lists
                    loadCaretakerPads(currentAssignCaretakerId);
                    loadAllPads();
                    loadCaretakers(); // Refresh main table
                } else {
                    showError(data.message || 'Failed to assign pad');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showError('Failed to assign pad');
            });
        };

        // Unassign pad from caretaker
        window.unassignPad = function(padId, padCode) {
            Swal.fire({
                title: 'Remove Assignment?',
                text: `Are you sure you want to remove ${padCode} from this caretaker?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Yes, Remove',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    const formData = new FormData();
                    formData.append('pad_id', padId);

                    fetch('<?= base_url('admin/api/pads/unassign') ?>', {
                        method: 'POST',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Removed!',
                                text: `Pad ${padCode} unassigned successfully`,
                                confirmButtonColor: '#003A6B',
                                timer: 2000
                            });
                            // Reload the lists
                            loadCaretakerPads(currentAssignCaretakerId);
                            loadAllPads();
                            loadCaretakers(); // Refresh main table
                        } else {
                            showError(data.message || 'Failed to unassign pad');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        showError('Failed to unassign pad');
                    });
                }
            });
        };

        // Search pads in modal with pagination
        document.getElementById('searchPads').addEventListener('input', (e) => {
            searchTerm = e.target.value.toLowerCase();
            currentPadPage = 1; // Reset to first page when searching
            
            // Filter pads based on search term
            const assignedPadIds = assignedPads.map(p => p.id);
            const allAvailablePads = allPads.filter(pad => !assignedPadIds.includes(pad.id));
            
            if (searchTerm) {
                filteredAvailablePads = allAvailablePads.filter(pad => 
                    pad.pad_code.toLowerCase().includes(searchTerm) ||
                    pad.pad_name.toLowerCase().includes(searchTerm) ||
                    pad.status.toLowerCase().includes(searchTerm)
                );
            } else {
                filteredAvailablePads = allAvailablePads;
            }
            
            renderFilteredPads();
        });

        // Render filtered pads with pagination
        function renderFilteredPads() {
            const container = document.getElementById('availablePadsList');
            const assignedPadIds = assignedPads.map(p => p.id);
            const hasReachedAssignmentLimit = assignedPads.length >= 5;
            
            if (filteredAvailablePads.length === 0) {
                container.innerHTML = '<p class="text-gray-500 col-span-full text-center py-4">No pads found</p>';
                updatePadPaginationInfo(0, 0, 0);
                document.getElementById('padPageNumbers').innerHTML = '';
                document.getElementById('padPrevBtn').disabled = true;
                document.getElementById('padNextBtn').disabled = true;
                return;
            }

            // Calculate pagination
            totalPadPages = Math.ceil(filteredAvailablePads.length / padsPerPage);
            const startIndex = (currentPadPage - 1) * padsPerPage;
            const endIndex = startIndex + padsPerPage;
            const paginatedPads = filteredAvailablePads.slice(startIndex, endIndex);

            container.innerHTML = paginatedPads.map(pad => {
                const statusClass = pad.status === 'available' ? 'bg-green-100 text-green-700' : 
                                    pad.status === 'occupied' ? 'bg-yellow-100 text-yellow-700' : 
                                    'bg-gray-100 text-gray-700';
                const isAssignedToOtherCaretaker = !!pad.caretaker_id && !assignedPadIds.includes(pad.id);
                const assignedCaretakerName = `${pad.first_name || ''} ${pad.last_name || ''}`.trim() || 'another caretaker';
                const currentCaretakerInfo = isAssignedToOtherCaretaker
                    ? `<p class="text-xs text-orange-600 mt-1"><i class="fas fa-user-tie mr-1"></i>Already assigned to ${assignedCaretakerName}</p>`
                    : '';
                const limitInfo = (!isAssignedToOtherCaretaker && hasReachedAssignmentLimit)
                    ? '<p class="text-xs text-red-600 mt-1"><i class="fas fa-exclamation-circle mr-1"></i>Max 5 pads per caretaker reached</p>'
                    : '';
                const canAssign = !isAssignedToOtherCaretaker && !hasReachedAssignmentLimit;
                const assignBtnClass = canAssign
                    ? 'w-full bg-green-600 hover:bg-green-700 text-white px-3 py-2 rounded-lg text-sm transition'
                    : 'w-full bg-gray-300 text-gray-500 px-3 py-2 rounded-lg text-sm cursor-not-allowed';
                const assignBtnText = isAssignedToOtherCaretaker
                    ? `Assigned to ${assignedCaretakerName}`
                    : (hasReachedAssignmentLimit ? 'Max 5 pads reached' : 'Assign');
                
                return `
                    <div class="border border-gray-200 rounded-lg p-3 hover:bg-gray-50 transition pad-item">
                        <div class="flex items-center justify-between mb-2">
                            <div class="flex-1">
                                <p class="font-semibold text-gray-800">${pad.pad_code}</p>
                                <p class="text-xs text-gray-600">${pad.pad_name}</p>
                                <span class="${statusClass} px-2 py-0.5 rounded text-xs font-semibold mt-1 inline-block">${pad.status}</span>
                                ${currentCaretakerInfo}
                                ${limitInfo}
                            </div>
                        </div>
                        <button ${canAssign ? `onclick="assignPad(${pad.id}, '${pad.pad_code}')"` : 'disabled'}
                                class="${assignBtnClass}">
                            <i class="fas ${canAssign ? 'fa-plus' : 'fa-lock'} mr-1"></i>${assignBtnText}
                        </button>
                    </div>
                `;
            }).join('');

            // Update pagination info and controls
            updatePadPaginationInfo(startIndex + 1, Math.min(endIndex, filteredAvailablePads.length), filteredAvailablePads.length);
            updatePadPaginationButtons();
        }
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
