<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pad Management - Vista Living</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
        .action-btn-update {
            background: linear-gradient(135deg, #1B5886 0%, #3776A1 55%, #5293BB 100%);
            color: #ffffff;
            border: 1px solid rgba(27, 88, 134, 0.2);
            box-shadow: 0 2px 8px rgba(27, 88, 134, 0.26);
        }
        .action-btn-update:hover {
            background: linear-gradient(135deg, #16496f 0%, #2e678f 55%, #4486ae 100%);
            box-shadow: 0 4px 12px rgba(27, 88, 134, 0.35);
        }
        .page-btn {
            transition: all 0.2s ease;
        }
        .page-btn:hover:not(.active):not(:disabled) {
            background-color: rgba(55,118,161,0.1);
        }
        .page-btn.active {
            background-color: #3776A1;
            color: white;
        }
        .page-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
        .room-image {
            width: 80px;
            height: 60px;
            object-fit: cover;
            border-radius: 4px;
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

        /* Admin Pad Details Modal - Landscape redesign */
        .admin-pad-modal {
            background: linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
            border-radius: 18px;
            width: min(1180px, 96vw);
            max-height: 92vh;
            border: 1px solid #dbe5f1;
            box-shadow: 0 30px 70px rgba(2, 22, 50, 0.25);
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .admin-pad-modal-header {
            background: linear-gradient(135deg, #003A6B 0%, #1B5886 50%, #3776A1 100%);
            padding: 1rem 1.35rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: #fff;
            border-bottom: 1px solid rgba(255, 255, 255, 0.16);
        }

        .admin-pad-modal-subtitle {
            margin-top: 0.2rem;
            font-size: 0.8rem;
            color: rgba(255, 255, 255, 0.8);
            font-weight: 500;
        }

        .admin-pad-modal-body {
            padding: 1rem;
            overflow: auto;
        }

        .admin-pad-layout {
            display: grid;
            grid-template-columns: minmax(340px, 39%) minmax(0, 1fr);
            gap: 0.95rem;
            align-items: start;
        }

        .admin-pad-left,
        .admin-pad-right {
            display: flex;
            flex-direction: column;
            gap: 0.85rem;
            min-width: 0;
        }

        .admin-pad-image-wrap {
            border-radius: 14px;
            overflow: hidden;
            border: 1px solid #dbe5f1;
            background: #dbeafe;
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.15);
        }

        .admin-pad-image {
            width: 100%;
            height: 320px;
            object-fit: cover;
            display: block;
        }

        .admin-pad-card {
            background: #ffffff;
            border: 1px solid #dbe5f1;
            border-radius: 13px;
            padding: 0.86rem 0.95rem;
            box-shadow: 0 6px 16px rgba(15, 23, 42, 0.06);
        }

        .admin-pad-summary {
            background: linear-gradient(135deg, #ffffff 0%, #eff7fd 100%);
        }

        .admin-pad-name {
            font-size: 1.5rem;
            line-height: 1.16;
            color: #0f172a;
            margin-bottom: 0.35rem;
            font-weight: 800;
        }

        .admin-pad-location {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #475569;
            font-size: 0.9rem;
            margin-bottom: 0.65rem;
        }

        .admin-pad-rate {
            font-size: 1.32rem;
            font-weight: 800;
            color: #003A6B;
            margin-bottom: 0.7rem;
        }

        .admin-pad-status-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            border-top: 1px dashed #cbd5e1;
            padding-top: 0.6rem;
        }

        .admin-pad-status-row .label {
            font-size: 0.78rem;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: #64748b;
            font-weight: 700;
        }

        .admin-pad-card-title {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.96rem;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 0.68rem;
        }

        .admin-pad-spec-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.58rem;
        }

        .admin-pad-spec {
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 0.62rem 0.68rem;
            background: #f8fafc;
        }

        .admin-pad-spec-label {
            display: block;
            font-size: 0.72rem;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            font-weight: 700;
            color: #64748b;
            margin-bottom: 0.2rem;
        }

        .admin-pad-spec-value {
            font-size: 0.97rem;
            font-weight: 700;
            color: #0f172a;
        }

        .admin-pad-info-list {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.58rem 0.8rem;
        }

        .admin-pad-info-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            border-bottom: 1px dashed #e2e8f0;
            padding-bottom: 0.44rem;
        }

        .admin-pad-info-row:last-child,
        .admin-pad-info-row:nth-last-child(2) {
            border-bottom: none;
            padding-bottom: 0;
        }

        .admin-pad-info-label {
            font-size: 0.83rem;
            color: #475569;
            font-weight: 600;
        }

        .admin-pad-info-value {
            font-size: 0.9rem;
            color: #0f172a;
            font-weight: 700;
            text-align: right;
        }

        .admin-pad-desc {
            font-size: 0.92rem;
            color: #475569;
            line-height: 1.62;
            min-height: 86px;
        }

        .admin-pad-rate-history #modalRateHistoryContainer {
            min-height: 90px;
        }

        @media (max-width: 1024px) {
            .admin-pad-layout {
                grid-template-columns: 1fr;
            }

            .admin-pad-right {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .admin-pad-summary,
            .admin-pad-caretaker,
            .admin-pad-rate-history {
                grid-column: 1 / -1;
            }

            .admin-pad-image {
                height: 260px;
            }
        }

        @media (max-width: 768px) {
            .admin-pad-right {
                display: flex;
                flex-direction: column;
            }

            .admin-pad-image {
                height: 215px;
            }

            .admin-pad-spec-grid,
            .admin-pad-info-list {
                grid-template-columns: 1fr;
            }

            .admin-pad-status-row {
                flex-direction: column;
                align-items: flex-start;
            }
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
                <a href="<?= base_url('admin/apartmentmanagement') ?>" class="sidebar-item active">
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
                    <div style="font-size:1.45rem;font-weight:700;color:#003A6B;line-height:1.2;">Pad Management</div>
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

            <!-- Apartment Management Section -->
            <section class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-bold text-ateneo-blue">Property Listings</h3>
                    <button id="openAddPadModal" class="bg-gradient-to-r from-ateneo-blue to-blue-sapphire text-white px-4 py-2 rounded-lg hover:shadow-lg transition">
                        <i class="fas fa-plus mr-2"></i>Add Pad
                    </button>
                </div>
                
                <div class="bg-white rounded-xl shadow-md overflow-hidden overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gradient-to-r from-ateneo-blue to-blue-sapphire text-white">
                            <tr>
                                <th class="px-6 py-3 text-left">Image</th>
                                <th class="px-6 py-3 text-left">Pad Name</th>
                                <th class="px-6 py-3 text-left">Pad Size</th>
                                <th class="px-6 py-3 text-left">Bathroom</th>
                                <th class="px-6 py-3 text-left">Bedrooms</th>
                                <th class="px-6 py-3 text-left">Capacity</th>
                                <th class="px-6 py-3 text-left">Rate</th>
                                <th class="px-6 py-3 text-left">Assigned Caretaker</th>
                                <th class="px-6 py-3 text-left">Status</th>
                                <th class="px-6 py-3 text-left">Action</th>
                            </tr>
                        </thead>
                        <tbody id="apartmentTableBody">
                            <!-- Table rows will be populated by JavaScript -->
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="flex justify-between items-center mt-6">
                    <div class="text-sm text-gray-500">
                        Showing <span id="startRecord">1</span> to <span id="endRecord">5</span> of <span id="totalRecords">10</span> entries
                    </div>
                    <div class="flex space-x-2">
                        <button id="prevBtn" class="page-btn px-3 py-1 rounded border border-gray-300 text-ateneo-blue hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed">
                            <i class="fas fa-chevron-left"></i> Previous
                        </button>
                        <div id="pageNumbers" class="flex space-x-1">
                            <!-- Page numbers will be populated by JavaScript -->
                        </div>
                        <button id="nextBtn" class="page-btn px-3 py-1 rounded border border-gray-300 text-ateneo-blue hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed">
                            Next <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <!-- Add Pad Modal -->
    <div id="addPadModal" class="fixed inset-0 bg-black bg-opacity-50 items-center justify-center z-50 hidden">
        <div class="bg-white rounded-xl shadow-2xl max-w-4xl w-full mx-4 max-h-[90vh] overflow-y-auto">
            <div class="bg-gradient-to-r from-ateneo-blue to-blue-sapphire text-white px-6 py-4 rounded-t-xl flex justify-between items-center">
                <h3 class="text-xl font-bold">Add New Pad</h3>
                <button id="closeAddPadModal" class="text-white hover:text-baby-blue transition">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <form id="addPadForm" class="p-6">
                <div class="mb-6 p-4 bg-gray-50 rounded-lg border border-gray-200">
                    <label class="block text-sm font-medium text-gray-700 mb-3">
                        <i class="fas fa-image mr-2"></i>Pad Image (optional)
                    </label>
                    <div class="flex items-start gap-4">
                        <div class="flex-shrink-0">
                            <img id="addImagePreview" src="<?= base_url('Images/ROOM1.jpg') ?>" alt="Pad Preview" class="w-48 h-36 object-cover rounded-lg border-2 border-gray-300" onerror="this.src='<?= base_url('Images/ROOM1.jpg') ?>'; this.onerror=null;">
                        </div>
                        <div class="flex-1">
                            <label class="block text-sm text-gray-600 mb-2">Upload Image</label>
                            <div id="addDropZone" class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center cursor-pointer hover:border-ateneo-blue hover:bg-blue-50 transition" onclick="document.getElementById('addImageFile').click()">
                                <input type="file" id="addImageFile" name="imageFile" accept="image/png,image/jpeg,image/jpg" class="hidden" onchange="handleAddFileSelect(this)">
                                <div class="flex flex-col items-center">
                                    <svg class="w-12 h-12 text-gray-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                    </svg>
                                    <p class="text-sm font-medium text-gray-700 mb-1">Click to upload or drag and drop</p>
                                    <p class="text-xs text-gray-500">PNG, JPG up to 10MB</p>
                                </div>
                            </div>
                            <p id="addFileName" class="text-xs text-gray-600 mt-2 hidden"></p>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Pad Code</label>
                            <input type="text" id="addPadCode" name="padCode" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ateneo-blue focus:border-transparent" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Pad Name</label>
                            <input type="text" id="addPadName" name="padName" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ateneo-blue focus:border-transparent" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Pad Size (sqm)</label>
                            <input type="number" id="addPadSize" name="padSize" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ateneo-blue focus:border-transparent" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Bathroom Size (sqm)</label>
                            <input type="number" id="addBathroom" name="bathroom" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ateneo-blue focus:border-transparent" required>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Bedrooms</label>
                            <input type="number" id="addBedrooms" name="bedrooms" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ateneo-blue focus:border-transparent" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Capacity</label>
                            <input type="text" id="addCapacity" name="capacity" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ateneo-blue focus:border-transparent" placeholder="e.g. Good for 2" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Monthly Rate (₱)</label>
                            <input type="number" id="addRate" name="rate" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ateneo-blue focus:border-transparent" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Floor Number</label>
                            <input type="number" id="addFloorNumber" name="floorNumber" min="0" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ateneo-blue focus:border-transparent" placeholder="e.g. 1" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Assign Caretaker</label>
                            <select id="addCaretakerId" name="caretaker_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ateneo-blue focus:border-transparent" required>
                                <option value="">Select caretaker</option>
                            </select>
                            <p class="text-xs text-gray-500 mt-2">Choose the caretaker who will manage this pad.</p>
                        </div>
                    </div>
                </div>

                <div class="mt-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                    <textarea id="addDescription" name="description" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ateneo-blue focus:border-transparent" required></textarea>
                </div>

                <div class="flex justify-end space-x-3 mt-6 pt-6 border-t">
                    <button type="button" id="cancelAddPad" class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                        Cancel
                    </button>
                    <button type="submit" class="px-6 py-2 bg-gradient-to-r from-ateneo-blue to-blue-sapphire text-white rounded-lg hover:shadow-lg transition">
                        <i class="fas fa-plus mr-2"></i>Create Pad
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Apartment Details Modal -->
    <div id="apartmentModal" class="fixed inset-0 bg-black bg-opacity-50 items-center justify-center z-50 hidden">
        <div class="admin-pad-modal">
            <div class="admin-pad-modal-header">
                <div>
                    <h3 class="text-xl font-bold">Pad Details</h3>
                    <p class="admin-pad-modal-subtitle">Landscape view for faster inspection of unit details</p>
                </div>
                <button id="closeModal" class="text-white hover:text-baby-blue transition">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <div class="admin-pad-modal-body">
                <div class="admin-pad-layout">
                    <div class="admin-pad-left">
                        <div class="admin-pad-image-wrap">
                            <img
                                id="modalRoomImage"
                                src=""
                                alt="Room"
                                class="admin-pad-image"
                                onerror="this.src='<?= base_url('Images/ROOM1.jpg') ?>'; this.onerror=null;"
                            >
                        </div>

                        <div class="admin-pad-card">
                            <h5 class="admin-pad-card-title"><i class="fas fa-align-left"></i>Description</h5>
                            <p id="modalDescription" class="admin-pad-desc"></p>
                        </div>
                    </div>

                    <div class="admin-pad-right">
                        <div class="admin-pad-card admin-pad-summary">
                            <h4 id="modalRoomNumber" class="admin-pad-name"></h4>
                            <p id="modalLocation" class="admin-pad-location">
                                <i class="fas fa-map-marker-alt"></i>
                                <span></span>
                            </p>
                            <p id="modalRent" class="admin-pad-rate"></p>

                            <div class="admin-pad-status-row">
                                <span class="label">Current Status</span>
                                <span id="modalStatus" class="px-2 py-1 rounded-full text-sm bg-gray-100 text-gray-600">-</span>
                            </div>
                        </div>

                        <div class="admin-pad-card">
                            <h5 class="admin-pad-card-title"><i class="fas fa-ruler-combined"></i>Quick Specs</h5>
                            <div class="admin-pad-spec-grid">
                                <div class="admin-pad-spec">
                                    <span class="admin-pad-spec-label">Pad Size</span>
                                    <span id="modalPadSize" class="admin-pad-spec-value"></span>
                                </div>
                                <div class="admin-pad-spec">
                                    <span class="admin-pad-spec-label">Bathroom</span>
                                    <span id="modalBathroom" class="admin-pad-spec-value"></span>
                                </div>
                                <div class="admin-pad-spec">
                                    <span class="admin-pad-spec-label">Bedrooms</span>
                                    <span id="modalBedrooms" class="admin-pad-spec-value"></span>
                                </div>
                                <div class="admin-pad-spec">
                                    <span class="admin-pad-spec-label">Capacity</span>
                                    <span id="modalCapacity" class="admin-pad-spec-value"></span>
                                </div>
                            </div>
                        </div>

                        <div class="admin-pad-card admin-pad-rate-history">
                            <h5 class="admin-pad-card-title"><i class="fas fa-clock-rotate-left"></i>Rate History</h5>
                            <div id="modalRateHistoryContainer">
                                <p class="text-sm text-gray-500">Loading rate history...</p>
                            </div>
                        </div>

                        <div class="admin-pad-card">
                            <h5 class="admin-pad-card-title"><i class="fas fa-house"></i>Pad Features</h5>
                            <div class="admin-pad-info-list">
                                <div class="admin-pad-info-row">
                                    <span class="admin-pad-info-label">Floor</span>
                                    <span id="modalFloor" class="admin-pad-info-value"></span>
                                </div>
                                <div class="admin-pad-info-row">
                                    <span class="admin-pad-info-label">Furnishing</span>
                                    <span id="modalFurnishing" class="admin-pad-info-value"></span>
                                </div>
                                <div class="admin-pad-info-row">
                                    <span class="admin-pad-info-label">Kitchen</span>
                                    <span id="modalKitchen" class="admin-pad-info-value"></span>
                                </div>
                                <div class="admin-pad-info-row">
                                    <span class="admin-pad-info-label">Balcony</span>
                                    <span id="modalBalcony" class="admin-pad-info-value"></span>
                                </div>
                            </div>
                        </div>

                        <div class="admin-pad-card admin-pad-caretaker">
                            <h5 class="admin-pad-card-title"><i class="fas fa-user-tie"></i>Assigned Caretaker</h5>
                            <div class="admin-pad-info-list">
                                <div class="admin-pad-info-row">
                                    <span class="admin-pad-info-label">Name</span>
                                    <span id="modalCaretaker" class="admin-pad-info-value"></span>
                                </div>
                                <div class="admin-pad-info-row">
                                    <span class="admin-pad-info-label">Email</span>
                                    <span id="modalCaretakerEmail" class="admin-pad-info-value"></span>
                                </div>
                                <div class="admin-pad-info-row" style="grid-column: 1 / -1;">
                                    <span class="admin-pad-info-label">Contact</span>
                                    <span id="modalCaretakerContact" class="admin-pad-info-value"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Update Pad Modal -->
    <div id="updateModal" class="fixed inset-0 bg-black bg-opacity-50 items-center justify-center z-50 hidden">
        <div class="bg-white rounded-xl shadow-2xl max-w-4xl w-full mx-4 max-h-[90vh] overflow-y-auto">
            <div class="bg-gradient-to-r from-ateneo-blue to-blue-sapphire text-white px-6 py-4 rounded-t-xl flex justify-between items-center">
                <h3 class="text-xl font-bold">Update Pad Information</h3>
                <button id="closeUpdateModal" class="text-white hover:text-baby-blue transition">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            
            <form id="updatePadForm" class="p-6">
                <input type="hidden" id="updatePadId" name="padId">
                <input type="hidden" id="updateCurrentImage" name="currentImage">
                
                <!-- Image Section (Full Width) -->
                <div class="mb-6 p-4 bg-gray-50 rounded-lg border border-gray-200">
                    <label class="block text-sm font-medium text-gray-700 mb-3">
                        <i class="fas fa-image mr-2"></i>Pad Image
                    </label>
                    <div class="flex items-start gap-4">
                        <div class="flex-shrink-0">
                            <img id="updateImagePreview" src="" alt="Pad Preview" class="w-48 h-36 object-cover rounded-lg border-2 border-gray-300" onerror="this.src='<?= base_url('Images/ROOM1.jpg') ?>'; this.onerror=null;">
                        </div>
                        <div class="flex-1">
                            <label class="block text-sm text-gray-600 mb-2">Change Image (disabled)</label>
                            <div id="updateDropZone" class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center bg-gray-100 opacity-60 cursor-not-allowed transition">
                                <input type="file" id="updateImageFile" name="imageFile" accept="image/png,image/jpeg,image/jpg" class="hidden" onchange="handleFileSelect(this)" disabled>
                                <div class="flex flex-col items-center">
                                    <svg class="w-12 h-12 text-gray-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                    </svg>
                                    <p class="text-sm font-medium text-gray-700 mb-1">Image update disabled in this form</p>
                                    <p class="text-xs text-gray-500">PNG, JPG up to 10MB</p>
                                </div>
                            </div>
                            <p id="updateFileName" class="text-xs text-gray-600 mt-2 hidden"></p>
                        </div>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Left Column -->
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Pad Code</label>
                            <input type="text" id="updatePadCode" name="padCode" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ateneo-blue focus:border-transparent" readonly>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Pad Name</label>
                            <input type="text" id="updatePadName" name="padName" class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-100 cursor-not-allowed" readonly>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Pad Size (sqm)</label>
                            <input type="number" id="updatePadSize" name="padSize" class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-100 cursor-not-allowed" readonly>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Bathroom Size (sqm)</label>
                            <input type="number" id="updateBathroom" name="bathroom" class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-100 cursor-not-allowed" readonly>
                        </div>
                    </div>
                    
                    <!-- Right Column -->
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Bedrooms</label>
                            <input type="number" id="updateBedrooms" name="bedrooms" class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-100 cursor-not-allowed" readonly>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Capacity</label>
                            <input type="text" id="updateCapacity" name="capacity" class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-100 cursor-not-allowed" readonly>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Monthly Rate (₱)</label>
                            <input type="number" id="updateRate" name="rate" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ateneo-blue focus:border-transparent" required>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                            <select id="updateStatus" name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-100 cursor-not-allowed" disabled>
                                <option value="Available">Available</option>
                                <option value="Occupied">Occupied</option>
                                <option value="Maintenance">Maintenance</option>
                            </select>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="flex items-center space-x-2 cursor-pointer">
                                    <input type="checkbox" id="updateKitchen" name="kitchen" class="w-5 h-5 text-ateneo-blue rounded focus:ring-2 focus:ring-ateneo-blue" disabled>
                                    <span class="text-sm font-medium text-gray-700">Has Kitchen</span>
                                </label>
                            </div>
                            <div>
                                <label class="flex items-center space-x-2 cursor-pointer">
                                    <input type="checkbox" id="updateBalcony" name="balcony" class="w-5 h-5 text-ateneo-blue rounded focus:ring-2 focus:ring-ateneo-blue" disabled>
                                    <span class="text-sm font-medium text-gray-700">Has Balcony</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="mt-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                    <textarea id="updateDescription" name="description" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-100 cursor-not-allowed" readonly></textarea>
                </div>

                <div class="mt-6 bg-blue-50 border border-blue-100 text-blue-900 rounded-lg p-3 text-sm">
                    <i class="fas fa-circle-info mr-2"></i>Only Monthly Rate can be updated in this form.
                </div>

                <div id="updateOccupiedRateNotice" class="mt-3 hidden bg-amber-50 border border-amber-200 text-amber-900 rounded-lg p-3 text-sm">
                    <i class="fas fa-bell mr-2"></i>This pad is currently occupied. The updated monthly rate will take effect starting next month, and the active tenant will be notified.
                </div>
                
                <div class="flex justify-end items-center space-x-3 mt-6 pt-6 border-t">
                    <button
                        type="button"
                        id="openUpdateHistory"
                        class="w-10 h-10 rounded-lg border border-gray-300 text-ateneo-blue hover:bg-blue-50 transition"
                        title="View Price History"
                        aria-label="View Price History"
                    >
                        <i class="fas fa-history"></i>
                    </button>
                    <button type="submit" class="px-6 py-2 bg-gradient-to-r from-ateneo-blue to-blue-sapphire text-white rounded-lg hover:shadow-lg transition">
                        <i class="fas fa-save mr-2"></i>Save Changes
                    </button>
                    <button type="button" id="cancelUpdate" class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                        Cancel
                    </button>
                </div>
            </form>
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
        
        // Get occupied pads from PHP
        const occupiedPads = <?= json_encode($occupiedPads ?? []) ?>;
        const bookingsData = <?= json_encode($bookings ?? []) ?>;
        const padsFromDB = <?= json_encode($pads ?? []) ?>;
        const caretakersFromDB = <?= json_encode($caretakers ?? []) ?>;
        
        // Create a map of pad_id to booking details
        const padBookingMap = {};
        bookingsData.forEach(booking => {
            padBookingMap[booking.pad_id] = booking;
        });
        
        // Build apartments array with real data from database
        const apartments = padsFromDB.map((padData, index) => {
            const isOccupied = occupiedPads.includes(padData.pad_code);
            const booking = padBookingMap[padData.pad_code];
            
            // Construct image URL from filename
            let imageUrl = '<?= base_url('Images/ROOM1.jpg') ?>';
            if (padData.pad_image) {
                // Check if it's already a full URL or just a filename
                if (padData.pad_image.startsWith('http')) {
                    imageUrl = padData.pad_image;
                } else {
                    imageUrl = '<?= base_url('uploads/pads/') ?>' + padData.pad_image;
                }
            }

            // Build caretaker name if assigned
            let caretakerName = '-';
            if (padData.first_name && padData.last_name) {
                caretakerName = padData.first_name + ' ' + padData.last_name;
            }
            
            const apartment = {
                id: parseInt(padData.id, 10) || (index + 1),
                roomNumber: padData.pad_code,
                roomName: padData.pad_name,
                location: padData.location || 'Vista Living Residences',
                padSize: parseInt(padData.pad_size) || 0,
                bathroomSize: parseInt(padData.bathroom_size) || 0,
                bedroomCount: parseInt(padData.bedroom_count) || 0,
                capacity: padData.capacity || padData.suitable_for || 'N/A',
                rent: '₱' + parseFloat(padData.monthly_rent).toLocaleString(),
                rentAmount: parseFloat(padData.monthly_rent) || 0,
                floorNumber: parseInt(padData.floor_number) || 0,
                hasBalcony: padData.has_balcony == 1,
                hasKitchen: padData.has_kitchen == 1,
                furnishing: padData.furnishing || 'Semi-Furnished',
                status: isOccupied ? 'Occupied' : statusToDisplay(padData.status || 'Available'),
                caretaker: caretakerName,
                caretakerEmail: padData.email || '-',
                caretakerContact: padData.contact_number || '-',
                tenant: '-',
                tenantContact: '-',
                tenantEmail: '-',
                startDate: '-',
                endDate: '-',
                image: imageUrl,
                description: padData.description || 'Modern pad with quality amenities'
            };
            
            // Add tenant details if occupied
            if (isOccupied && booking) {
                apartment.tenant = booking.tenant_name;
                apartment.tenantContact = booking.tenant_phone;
                apartment.tenantEmail = booking.tenant_email;
                apartment.startDate = booking.move_in_date || booking.rent_start_date;
                apartment.endDate = booking.rent_end_date;
            }
            
            return apartment;
        });

        // Pagination variables
        let currentPage = 1;
        const recordsPerPage = 5;
        let totalPages = Math.max(1, Math.ceil(apartments.length / recordsPerPage));

        // Modal elements
        const modal = document.getElementById('apartmentModal');
        const closeModalBtn = document.getElementById('closeModal');
        const addPadModal = document.getElementById('addPadModal');
        const openAddPadModalBtn = document.getElementById('openAddPadModal');
        const closeAddPadModalBtn = document.getElementById('closeAddPadModal');
        const cancelAddPadBtn = document.getElementById('cancelAddPad');
        const addPadForm = document.getElementById('addPadForm');

        function statusToDisplay(status) {
            if (!status) {
                return 'Available';
            }
            return status.charAt(0).toUpperCase() + status.slice(1).toLowerCase();
        }

        function populateAddCaretakerDropdown(selectedCaretakerId = '') {
            const caretakerSelect = document.getElementById('addCaretakerId');
            const submitBtn = addPadForm.querySelector('button[type="submit"]');
            const caretakers = Array.isArray(caretakersFromDB) ? caretakersFromDB : [];

            if (caretakers.length === 0) {
                caretakerSelect.innerHTML = '<option value="">No active caretakers available</option>';
                caretakerSelect.disabled = true;
                if (submitBtn) {
                    submitBtn.disabled = true;
                }
                return;
            }

            caretakerSelect.disabled = false;
            if (submitBtn) {
                submitBtn.disabled = false;
            }

            caretakerSelect.innerHTML = '<option value="">Select caretaker</option>';
            caretakers.forEach(caretaker => {
                const option = document.createElement('option');
                const caretakerId = parseInt(caretaker.id, 10) || 0;
                const fullName = `${caretaker.first_name || ''} ${caretaker.last_name || ''}`.trim();
                option.value = String(caretakerId);
                option.textContent = fullName !== '' ? fullName : `Caretaker #${caretakerId}`;
                caretakerSelect.appendChild(option);
            });

            if (selectedCaretakerId !== '') {
                caretakerSelect.value = String(selectedCaretakerId);
            }
        }

        function closeAddPadModal() {
            addPadModal.classList.add('hidden');
            addPadModal.classList.remove('flex');
        }

        function openAddPadModal() {
            addPadForm.reset();
            populateAddCaretakerDropdown();
            document.getElementById('addImagePreview').src = '<?= base_url('Images/ROOM1.jpg') ?>';
            const fileNameEl = document.getElementById('addFileName');
            fileNameEl.classList.add('hidden');
            fileNameEl.textContent = '';
            addPadModal.classList.remove('hidden');
            addPadModal.classList.add('flex');
        }

        // Function to render table
        function renderTable() {
            const tbody = document.getElementById('apartmentTableBody');
            tbody.innerHTML = '';

            totalPages = Math.max(1, Math.ceil(apartments.length / recordsPerPage));
            if (currentPage > totalPages) {
                currentPage = totalPages;
            }
            
            const startIndex = (currentPage - 1) * recordsPerPage;
            const endIndex = startIndex + recordsPerPage;
            const paginatedData = apartments.slice(startIndex, endIndex);
            
            paginatedData.forEach(apartment => {
                const statusClass = apartment.status.toLowerCase() === 'available' 
                    ? 'bg-green-100 text-green-800' 
                    : apartment.status.toLowerCase() === 'occupied' 
                    ? 'bg-red-100 text-red-800' 
                    : 'bg-yellow-100 text-yellow-800';
                
                const row = `
                    <tr class="table-row border-b">
                        <td class="px-6 py-4">
                            <img src="${apartment.image}" alt="${apartment.roomName}" class="room-image" onerror="this.src='<?= base_url('Images/ROOM1.jpg') ?>'; this.onerror=null;">
                        </td>
                        <td class="px-6 py-4">
                            <div>
                                <div class="font-medium text-ateneo-blue">${apartment.roomNumber}</div>
                                <div class="text-sm text-gray-500">${apartment.roomName}</div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="font-medium">${apartment.padSize} sqm</div>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="font-medium">${apartment.bathroomSize} sqm</div>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="font-medium">${apartment.bedroomCount} ${apartment.bedroomCount === 0 ? 'Studio' : apartment.bedroomCount === 1 ? 'Bedroom' : 'Bedrooms'}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm">${apartment.capacity}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-medium">${apartment.rent}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm ${apartment.caretaker !== '-' ? 'text-ateneo-blue' : 'text-gray-400'}">
                                ${apartment.caretaker !== '-' ? '<i class="fas fa-user-tie mr-1"></i>' + apartment.caretaker : '<i class="fas fa-user-slash mr-1"></i>Not Assigned'}
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="${statusClass} px-2 py-1 rounded-full text-sm">${apartment.status}</span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex space-x-2">
                                <button class="action-btn action-btn-update px-3 py-1 rounded transition text-sm" onclick="handleAction('Update', ${apartment.id})">
                                    <i class="fas fa-edit mr-1"></i>Update
                                </button>
                                <button class="action-btn bg-iceberg bg-opacity-30 text-blue-sapphire px-3 py-1 rounded hover:bg-opacity-50 transition text-sm" onclick="handleAction('View', ${apartment.id})">
                                    <i class="fas fa-eye mr-1"></i>View
                                </button>
                            </div>
                        </td>
                    </tr>
                `;
                tbody.innerHTML += row;
            });
            
            updatePaginationInfo();
            updatePaginationButtons();
        }

        // Add Pad modal handlers
        openAddPadModalBtn.addEventListener('click', openAddPadModal);
        closeAddPadModalBtn.addEventListener('click', closeAddPadModal);
        cancelAddPadBtn.addEventListener('click', closeAddPadModal);
        addPadModal.addEventListener('click', (e) => {
            if (e.target === addPadModal) {
                closeAddPadModal();
            }
        });

        // Handle add form submission
        addPadForm.addEventListener('submit', (e) => {
            e.preventDefault();

            const selectedCaretaker = document.getElementById('addCaretakerId').value;
            if (!selectedCaretaker) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Caretaker Required',
                    text: 'Please select a caretaker before creating a pad.',
                    confirmButtonColor: '#003A6B'
                });
                return;
            }

            const formData = new FormData(addPadForm);
            const submitBtn = addPadForm.querySelector('button[type="submit"]');
            const originalBtnHtml = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Creating...';

            fetch('<?= base_url('admin/addPad') ?>', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (!data.success) {
                    throw new Error(data.message || 'Failed to add pad');
                }

                const newPad = data.data;
                const caretakerName = (newPad.caretaker_name || '').trim();
                const apartment = {
                    id: parseInt(newPad.id, 10),
                    roomNumber: newPad.pad_code,
                    roomName: newPad.pad_name,
                    location: newPad.location || 'Vista Living Residences',
                    padSize: parseInt(newPad.pad_size, 10) || 0,
                    bathroomSize: parseInt(newPad.bathroom_size, 10) || 0,
                    bedroomCount: parseInt(newPad.bedroom_count, 10) || 0,
                    capacity: newPad.capacity || 'N/A',
                    rent: '₱' + parseFloat(newPad.monthly_rent).toLocaleString(),
                    rentAmount: parseFloat(newPad.monthly_rent) || 0,
                    floorNumber: parseInt(newPad.floor_number, 10) || 0,
                    hasBalcony: newPad.has_balcony == 1,
                    hasKitchen: newPad.has_kitchen == 1,
                    furnishing: newPad.furnishing || 'Semi-Furnished',
                    status: statusToDisplay(newPad.status),
                    caretaker: caretakerName !== '' ? caretakerName : '-',
                    caretakerEmail: newPad.caretaker_email || '-',
                    caretakerContact: newPad.caretaker_contact || '-',
                    tenant: '-',
                    tenantContact: '-',
                    tenantEmail: '-',
                    startDate: '-',
                    endDate: '-',
                    image: newPad.pad_image_url || '<?= base_url('Images/ROOM1.jpg') ?>',
                    description: newPad.description || ''
                };

                apartments.push(apartment);
                totalPages = Math.max(1, Math.ceil(apartments.length / recordsPerPage));
                currentPage = totalPages;
                renderTable();
                closeAddPadModal();

                Swal.fire({
                    icon: 'success',
                    title: 'Pad Added',
                    text: 'New pad has been created successfully.',
                    confirmButtonColor: '#003A6B'
                });
            })
            .catch(error => {
                Swal.fire({
                    icon: 'error',
                    title: 'Add Failed',
                    text: error.message || 'Unable to add pad. Please try again.',
                    confirmButtonColor: '#003A6B'
                });
            })
            .finally(() => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalBtnHtml;
            });
        });

        // Function to update pagination info
        function updatePaginationInfo() {
            const startRecord = (currentPage - 1) * recordsPerPage + 1;
            const endRecord = Math.min(currentPage * recordsPerPage, apartments.length);
            
            document.getElementById('startRecord').textContent = startRecord;
            document.getElementById('endRecord').textContent = endRecord;
            document.getElementById('totalRecords').textContent = apartments.length;
        }

        // Function to update pagination buttons
        function updatePaginationButtons() {
            const pageNumbers = document.getElementById('pageNumbers');
            pageNumbers.innerHTML = '';
            
            for (let i = 1; i <= totalPages; i++) {
                const button = document.createElement('button');
                button.className = `page-btn px-3 py-1 rounded border border-gray-300 text-ateneo-blue ${i === currentPage ? 'active' : ''}`;
                button.textContent = i;
                button.onclick = () => goToPage(i);
                pageNumbers.appendChild(button);
            }
            
            // Update prev/next buttons
            document.getElementById('prevBtn').disabled = currentPage === 1;
            document.getElementById('nextBtn').disabled = currentPage === totalPages;
        }

        // Function to go to specific page
        function goToPage(page) {
            currentPage = page;
            renderTable();
        }

        // Previous button handler
        document.getElementById('prevBtn').addEventListener('click', () => {
            if (currentPage > 1) {
                currentPage--;
                renderTable();
            }
        });

        // Next button handler
        document.getElementById('nextBtn').addEventListener('click', () => {
            if (currentPage < totalPages) {
                currentPage++;
                renderTable();
            }
        });

        // Action button handler
        function handleAction(action, apartmentId) {
            const apartment = apartments.find(a => a.id === apartmentId);
            
            if (action === 'Update') {
                // Populate update modal with apartment data
                const updateModal = document.getElementById('updateModal');
                const submitBtn = updatePadForm.querySelector('button[type="submit"]');
                const isOccupied = apartment.status === 'Occupied';
                const occupiedRateNotice = document.getElementById('updateOccupiedRateNotice');
                if (occupiedRateNotice) {
                    occupiedRateNotice.classList.toggle('hidden', !isOccupied);
                }
                
                // Set values
                document.getElementById('updatePadId').value = apartment.id;
                document.getElementById('updatePadCode').value = apartment.roomNumber;
                document.getElementById('updatePadName').value = apartment.roomName;
                document.getElementById('updatePadSize').value = apartment.padSize;
                document.getElementById('updateBathroom').value = apartment.bathroomSize;
                document.getElementById('updateBedrooms').value = apartment.bedroomCount;
                document.getElementById('updateCapacity').value = apartment.capacity;
                document.getElementById('updateRate').value = apartment.rentAmount;
                document.getElementById('updateStatus').value = apartment.status;
                document.getElementById('updateKitchen').checked = apartment.hasKitchen;
                document.getElementById('updateBalcony').checked = apartment.hasBalcony;
                document.getElementById('updateDescription').value = apartment.description;

                // Only monthly rate is editable.
                const updateRate = document.getElementById('updateRate');
                updateRate.disabled = false;
                updateRate.classList.remove('bg-gray-100', 'cursor-not-allowed');
                submitBtn.disabled = false;
                submitBtn.classList.remove('opacity-60', 'cursor-not-allowed');
                
                // Set image preview and current image with fallback
                const apartmentImage = apartment.image || '<?= base_url('Images/ROOM1.jpg') ?>';
                document.getElementById('updateImagePreview').src = apartmentImage;
                document.getElementById('updateCurrentImage').value = apartmentImage;
                document.getElementById('updateImageFile').value = '';
                const fileNameEl = document.getElementById('updateFileName');
                fileNameEl.classList.add('hidden');
                fileNameEl.textContent = '';

                loadPadPriceHistory(apartment.id);
                
                // Show update modal
                updateModal.classList.remove('hidden');
                updateModal.classList.add('flex');
            } else if (action === 'View') {
                // Populate modal with apartment data
                document.getElementById('modalRoomImage').src = apartment.image;
                document.getElementById('modalRoomNumber').textContent = `${apartment.roomNumber} - ${apartment.roomName}`;
                document.querySelector('#modalLocation span').textContent = apartment.location;
                document.getElementById('modalRent').textContent = `${apartment.rent} per month`;
                document.getElementById('modalPadSize').textContent = `${apartment.padSize} sqm`;
                document.getElementById('modalBathroom').textContent = `${apartment.bathroomSize} sqm`;
                document.getElementById('modalBedrooms').textContent = apartment.bedroomCount === 0 ? 'Studio' : `${apartment.bedroomCount} BR`;
                document.getElementById('modalCapacity').textContent = apartment.capacity;
                document.getElementById('modalFloor').textContent = `${apartment.floorNumber}th Floor`;
                document.getElementById('modalFurnishing').textContent = apartment.furnishing;
                document.getElementById('modalKitchen').textContent = apartment.hasKitchen ? 'Yes' : 'No';
                document.getElementById('modalBalcony').textContent = apartment.hasBalcony ? 'Yes' : 'No';
                document.getElementById('modalDescription').textContent = apartment.description;
                
                // Set caretaker information
                document.getElementById('modalCaretaker').textContent = apartment.caretaker;
                document.getElementById('modalCaretakerEmail').textContent = apartment.caretakerEmail;
                document.getElementById('modalCaretakerContact').textContent = apartment.caretakerContact;
                
                // Set status badge
                const statusBadge = document.getElementById('modalStatus');
                statusBadge.textContent = apartment.status;
                statusBadge.className = apartment.status.toLowerCase() === 'available' 
                    ? 'bg-green-100 text-green-800 px-2 py-1 rounded-full text-sm' 
                    : apartment.status.toLowerCase() === 'occupied' 
                    ? 'bg-red-100 text-red-800 px-2 py-1 rounded-full text-sm' 
                    : 'bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-sm';

                const rateHistoryContainer = document.getElementById('modalRateHistoryContainer');
                if (rateHistoryContainer) {
                    rateHistoryContainer.innerHTML = '<p class="text-sm text-gray-500">Loading rate history...</p>';

                    loadPadPriceHistory(apartment.id).then(() => {
                        if (currentPadPriceHistoryError) {
                            rateHistoryContainer.innerHTML = `<p class="text-sm text-red-600">${escapeHtml(currentPadPriceHistoryError)}</p>`;
                            return;
                        }

                        rateHistoryContainer.innerHTML = buildPriceHistoryHtml(currentPadPriceHistory);
                    });
                }
                
                // Show modal
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }
        }

        function formatMoney(amount) {
            return '₱' + Number(amount || 0).toLocaleString(undefined, {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
            });
        }

        let currentPadPriceHistory = [];
        let currentPadPriceHistoryError = '';
        let hasLoadedPadPriceHistory = false;

        function escapeHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function formatHistoryDateTime(value) {
            const rawValue = String(value || '').trim();
            if (rawValue === '') {
                return '-';
            }

            const normalized = rawValue.replace(' ', 'T');
            const parsedDate = new Date(normalized);
            if (Number.isNaN(parsedDate.getTime())) {
                return rawValue;
            }

            return parsedDate.toLocaleString('en-PH', {
                year: 'numeric',
                month: 'short',
                day: '2-digit',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: true,
            });
        }

        function buildPriceHistoryHtml(history) {
            if (!Array.isArray(history) || history.length === 0) {
                return '<p style="font-size: 0.9rem; color: #64748b; text-align: left;">No price changes yet.</p>';
            }

            const rowsHtml = history.map(item => {
                const changedBy = escapeHtml(item.changed_by_name || 'System');
                const updatedDate = escapeHtml(formatHistoryDateTime(item.created_at || '-'));

                return `
                    <tr>
                        <td style="padding: 0.75rem 0.6rem; border-bottom: 1px solid #e5e7eb; color: #1f2937;">${formatMoney(item.old_price)}</td>
                        <td style="padding: 0.75rem 0.6rem; border-bottom: 1px solid #e5e7eb; color: #1f2937; font-weight: 600;">${formatMoney(item.new_price)}</td>
                        <td style="padding: 0.75rem 0.6rem; border-bottom: 1px solid #e5e7eb; color: #475569;">
                            ${updatedDate}
                            <div style="font-size: 0.72rem; color: #6b7280; margin-top: 2px;">By ${changedBy}</div>
                        </td>
                    </tr>
                `;
            }).join('');

            return `
                <div style="text-align: left; max-height: 320px; overflow: auto; border: 1px solid #e5e7eb; border-radius: 0.6rem;">
                    <table style="width: 100%; border-collapse: collapse; min-width: 560px; background: #ffffff;">
                        <thead>
                            <tr style="background: #f8fafc;">
                                <th style="padding: 0.7rem 0.6rem; border-bottom: 1px solid #dbe3ed; color: #334155; text-align: left; font-size: 0.82rem;">Last Rate</th>
                                <th style="padding: 0.7rem 0.6rem; border-bottom: 1px solid #dbe3ed; color: #334155; text-align: left; font-size: 0.82rem;">Updated Rate</th>
                                <th style="padding: 0.7rem 0.6rem; border-bottom: 1px solid #dbe3ed; color: #334155; text-align: left; font-size: 0.82rem;">Updated Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${rowsHtml}
                        </tbody>
                    </table>
                </div>
            `;
        }

        function loadPadPriceHistory(padId) {
            currentPadPriceHistory = [];
            currentPadPriceHistoryError = '';
            hasLoadedPadPriceHistory = false;

            return fetch(`<?= base_url('admin/api/pads/') ?>${padId}/price-history`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
                .then(response => response.json())
                .then(data => {
                    if (!data.success) {
                        currentPadPriceHistoryError = data.message || 'Failed to load price history.';
                        hasLoadedPadPriceHistory = true;
                        return [];
                    }

                    const history = Array.isArray(data.data) ? data.data : [];
                    currentPadPriceHistory = history;
                    hasLoadedPadPriceHistory = true;
                    return history;
                })
                .catch(() => {
                    currentPadPriceHistoryError = 'Error loading price history.';
                    hasLoadedPadPriceHistory = true;
                    return [];
                });
        }

        // Close modal
        closeModalBtn.addEventListener('click', () => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        });

        // Close modal when clicking outside
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }
        });

        // Update Modal handlers
        const updateModal = document.getElementById('updateModal');
        const closeUpdateModalBtn = document.getElementById('closeUpdateModal');
        const cancelUpdateBtn = document.getElementById('cancelUpdate');
        const openUpdateHistoryBtn = document.getElementById('openUpdateHistory');
        const updatePadForm = document.getElementById('updatePadForm');

        // Close update modal
        closeUpdateModalBtn.addEventListener('click', () => {
            updateModal.classList.add('hidden');
            updateModal.classList.remove('flex');
        });

        cancelUpdateBtn.addEventListener('click', () => {
            updateModal.classList.add('hidden');
            updateModal.classList.remove('flex');
        });

        if (openUpdateHistoryBtn) {
            openUpdateHistoryBtn.addEventListener('click', () => {
                const padId = document.getElementById('updatePadId').value;
                if (!padId) {
                    return;
                }

                const showHistoryModal = () => {
                    if (currentPadPriceHistoryError) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Price History',
                            text: currentPadPriceHistoryError,
                            confirmButtonColor: '#003A6B'
                        });
                        return;
                    }

                    Swal.fire({
                        title: 'Price History',
                        html: buildPriceHistoryHtml(currentPadPriceHistory),
                        width: '42rem',
                        confirmButtonText: 'Close',
                        confirmButtonColor: '#003A6B'
                    });
                };

                if (hasLoadedPadPriceHistory) {
                    showHistoryModal();
                    return;
                }

                Swal.fire({
                    title: 'Loading history...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                loadPadPriceHistory(padId).finally(() => {
                    Swal.close();
                    showHistoryModal();
                });
            });
        }

        // Close update modal when clicking outside
        updateModal.addEventListener('click', (e) => {
            if (e.target === updateModal) {
                updateModal.classList.add('hidden');
                updateModal.classList.remove('flex');
            }
        });

        // Handle update form submission
        updatePadForm.addEventListener('submit', (e) => {
            e.preventDefault();
            
            const formData = new FormData(updatePadForm);
            const padId = formData.get('padId');
            
            // Show loading state
            const submitBtn = updatePadForm.querySelector('button[type="submit"]');
            const originalBtnText = submitBtn.textContent;
            submitBtn.disabled = true;
            submitBtn.textContent = 'Updating...';
            
            // Send update to server via AJAX
            fetch('<?= base_url('admin/updatePad') ?>', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update the apartment in the local array
                    const apartmentIndex = apartments.findIndex(a => a.id == padId);
                    const updatedRate = parseFloat((data.data && data.data.monthly_rent !== undefined) ? data.data.monthly_rent : formData.get('rate'));
                    if (apartmentIndex !== -1) {
                        apartments[apartmentIndex].rentAmount = updatedRate;
                        apartments[apartmentIndex].rent = '₱' + updatedRate.toLocaleString();
                        
                        // Re-render table
                        renderTable();
                    }

                    if (data.data && Array.isArray(data.data.price_history)) {
                        currentPadPriceHistory = data.data.price_history;
                        currentPadPriceHistoryError = '';
                        hasLoadedPadPriceHistory = true;
                    }
                    
                    // Close modal
                    updateModal.classList.add('hidden');
                    updateModal.classList.remove('flex');
                    
                    // Show success message
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: data.message || 'Pad information updated successfully!',
                        confirmButtonColor: '#003A6B'
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Update Failed',
                        text: data.message || 'Error updating pad',
                        confirmButtonColor: '#003A6B'
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Error updating pad. Please try again.',
                    confirmButtonColor: '#003A6B'
                });
            })
            .finally(() => {
                // Restore button state
                submitBtn.disabled = false;
                submitBtn.textContent = originalBtnText;
            });
        });

        // File upload handling functions
        function handleFileSelect(input) {
            const file = input.files[0];
            if (file) {
                // Validate file type
                const validTypes = ['image/png', 'image/jpeg', 'image/jpg'];
                if (!validTypes.includes(file.type)) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Invalid File Type',
                        text: 'Please select a valid image file (PNG or JPG)',
                        confirmButtonColor: '#003A6B'
                    });
                    input.value = '';
                    return;
                }
                
                // Validate file size (10MB)
                const maxSize = 10 * 1024 * 1024; // 10MB in bytes
                if (file.size > maxSize) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'File Too Large',
                        text: 'File size must be less than 10MB',
                        confirmButtonColor: '#003A6B'
                    });
                    input.value = '';
                    return;
                }
                
                // Show file name
                const fileNameEl = document.getElementById('updateFileName');
                fileNameEl.textContent = `Selected: ${file.name} (${(file.size / 1024 / 1024).toFixed(2)} MB)`;
                fileNameEl.classList.remove('hidden');
                
                // Preview image
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('updateImagePreview').src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        }

        // File upload handler for add modal
        function handleAddFileSelect(input) {
            const file = input.files[0];
            if (file) {
                const validTypes = ['image/png', 'image/jpeg', 'image/jpg'];
                if (!validTypes.includes(file.type)) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Invalid File Type',
                        text: 'Please select a valid image file (PNG or JPG)',
                        confirmButtonColor: '#003A6B'
                    });
                    input.value = '';
                    return;
                }

                const maxSize = 10 * 1024 * 1024;
                if (file.size > maxSize) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'File Too Large',
                        text: 'File size must be less than 10MB',
                        confirmButtonColor: '#003A6B'
                    });
                    input.value = '';
                    return;
                }

                const fileNameEl = document.getElementById('addFileName');
                fileNameEl.textContent = `Selected: ${file.name} (${(file.size / 1024 / 1024).toFixed(2)} MB)`;
                fileNameEl.classList.remove('hidden');

                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('addImagePreview').src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        }
        
        // Drag and drop functionality
        const dropZone = document.getElementById('updateDropZone');
        const addDropZone = document.getElementById('addDropZone');
        
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, preventDefaults, false);
        });
        
        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }
        
        ['dragenter', 'dragover'].forEach(eventName => {
            dropZone.addEventListener(eventName, highlight, false);
        });
        
        ['dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, unhighlight, false);
        });
        
        function highlight(e) {
            dropZone.classList.add('border-ateneo-blue', 'bg-blue-50');
        }
        
        function unhighlight(e) {
            dropZone.classList.remove('border-ateneo-blue', 'bg-blue-50');
        }
        
        dropZone.addEventListener('drop', handleDrop, false);
        
        function handleDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            
            if (files.length > 0) {
                document.getElementById('updateImageFile').files = files;
                handleFileSelect(document.getElementById('updateImageFile'));
            }
        }

        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            addDropZone.addEventListener(eventName, preventDefaults, false);
        });

        ['dragenter', 'dragover'].forEach(eventName => {
            addDropZone.addEventListener(eventName, highlightAdd, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            addDropZone.addEventListener(eventName, unhighlightAdd, false);
        });

        function highlightAdd() {
            addDropZone.classList.add('border-ateneo-blue', 'bg-blue-50');
        }

        function unhighlightAdd() {
            addDropZone.classList.remove('border-ateneo-blue', 'bg-blue-50');
        }

        addDropZone.addEventListener('drop', handleAddDrop, false);

        function handleAddDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;

            if (files.length > 0) {
                document.getElementById('addImageFile').files = files;
                handleAddFileSelect(document.getElementById('addImageFile'));
            }
        }

        // Function to preview image when URL changes (kept for backwards compatibility)
        function previewUpdateImage(imageUrl) {
            if (imageUrl && imageUrl.trim() !== '') {
                document.getElementById('updateImagePreview').src = imageUrl;
            } else {
                // Revert to current image if empty
                document.getElementById('updateImagePreview').src = document.getElementById('updateCurrentImage').value;
            }
        }

        // Initialize table on page load
        document.addEventListener('DOMContentLoaded', () => {
            renderTable();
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