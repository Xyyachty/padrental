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
            transition: all 0.3s ease;
        }
        .sidebar-item:hover {
            background: linear-gradient(90deg, rgba(137,207,241,0.2), transparent);
            border-left: 4px solid #89CFF1;
        }
        .sidebar-item.active {
            background: linear-gradient(90deg, rgba(55,118,161,0.2), transparent);
            border-left: 4px solid #3776A1;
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
            background: linear-gradient(135deg, #003A6B, #5293BB);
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
        <aside class="w-64 gradient-bg text-white">
            <div class="p-6">
                <div class="flex items-center space-x-3 mb-8">
                    <div class="w-12 h-12 rounded-lg flex items-center justify-center bg-white bg-opacity-20">
                        <i class="fas fa-home text-2xl"></i>
                    </div>
                    <h1 class="text-xl font-bold">Pad Staff</h1>
                </div>
                
                <nav class="space-y-2">
                    <a href="<?= base_url('staff/dashboard') ?>" class="sidebar-item flex items-center space-x-3 px-4 py-3 rounded-lg">
                        <i class="fas fa-tachometer-alt w-5"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="<?= base_url('staff/pads') ?>" class="sidebar-item flex items-center space-x-3 px-4 py-3 rounded-lg">
                        <i class="fas fa-home w-5"></i>
                        <span>Pads</span>
                    </a>
                    <a href="<?= base_url('staff/caretakers') ?>" class="sidebar-item active flex items-center space-x-3 px-4 py-3 rounded-lg">
                        <i class="fas fa-user-tie w-5"></i>
                        <span>Manage Caretaker</span>
                    </a>
                    <a href="<?= base_url('staff/tenants') ?>" class="sidebar-item flex items-center space-x-3 px-4 py-3 rounded-lg">
                        <i class="fas fa-users w-5"></i>
                        <span>Tenants</span>
                    </a>
                    <a href="<?= base_url('staff/bookings') ?>" class="sidebar-item flex items-center space-x-3 px-4 py-3 rounded-lg">
                        <i class="fas fa-calendar-check w-5"></i>
                        <span>Bookings</span>
                        <?php 
                        $bookingModel = new \App\Models\BookingModel();
                        $pendingCount = $bookingModel->getPendingCount();
                        if ($pendingCount > 0): 
                        ?>
                            <span class="ml-auto bg-red-500 text-white text-xs rounded-full px-2 py-1 font-bold animate-pulse"><?= $pendingCount ?></span>
                        <?php endif; ?>
                    </a>
                    <a href="<?= base_url('staff/rentals') ?>" class="sidebar-item flex items-center space-x-3 px-4 py-3 rounded-lg">
                        <i class="fas fa-file-contract w-5"></i>
                        <span>Rentals</span>
                    </a>
                    <a href="<?= base_url('staff/reports') ?>" class="sidebar-item flex items-center space-x-3 px-4 py-3 rounded-lg">
                        <i class="fas fa-chart-bar w-5"></i>
                        <span>Reports</span>
                    </a>
                </nav>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 overflow-y-auto">
            <!-- Top Header -->
            <header class="bg-white shadow-sm px-6 py-4">
                <div class="flex justify-between items-center">
                    <div>
                        <h2 class="text-3xl font-bold welcome-text mb-1">Manage Caretakers</h2>
                        <p class="text-gray-500 text-sm">Manage caretaker information and assignments</p>
                    </div>
                    <div class="flex items-center space-x-6">
                        <!-- Philippine Time Display -->
                        <div class="bg-iceberg bg-opacity-30 rounded-lg px-4 py-2">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-clock text-blue-sapphire"></i>
                                <div>
                                    <p class="text-sm font-semibold text-blue-sapphire" id="ph-time">00:00:00</p>
                                    <p class="text-xs text-blue-sapphire" id="ph-date">Loading...</p>
                                </div>
                            </div>
                        </div>
                        <button class="relative text-gray-500 hover:text-blue-sapphire transition">
                            <i class="fas fa-bell text-xl"></i>
                            <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full w-4 h-4 flex items-center justify-center">3</span>
                        </button>
                        
                        <!-- Profile Dropdown -->
                        <div class="relative">
                            <button id="profileBtn" class="profile-btn flex items-center space-x-2 bg-iceberg bg-opacity-30 rounded-full px-3 py-2 hover:bg-opacity-40 transition">
                                <div class="w-8 h-8 rounded-full bg-blue-sapphire flex items-center justify-center">
                                    <i class="fas fa-user text-white text-sm"></i>
                                </div>
                                <i class="fas fa-chevron-down text-blue-sapphire text-xs"></i>
                            </button>
                            <div id="profileDropdown" class="dropdown-menu bg-white rounded-lg shadow-xl border border-gray-100">
                                <div class="p-3 border-b border-gray-100">
                                    <p class="font-semibold text-ateneo-blue">Staff User</p>
                                    <p class="text-xs text-gray-500">staff@vistaliving.com</p>
                                </div>
                                <a href="#" class="flex items-center space-x-3 px-4 py-3 hover:bg-iceberg hover:bg-opacity-20 transition">
                                    <i class="fas fa-user-circle text-blue-sapphire"></i>
                                    <span class="text-sm text-gray-700">My Profile</span>
                                </a>
                                <a href="#" class="flex items-center space-x-3 px-4 py-3 hover:bg-iceberg hover:bg-opacity-20 transition">
                                    <i class="fas fa-cog text-blue-sapphire"></i>
                                    <span class="text-sm text-gray-700">Settings</span>
                                </a>
                                <hr class="border-gray-100">
                                <a href="<?= base_url('auth/logout') ?>" class="flex items-center space-x-3 px-4 py-3 hover:bg-red-50 hover:bg-opacity-50 transition">
                                    <i class="fas fa-sign-out-alt text-red-500"></i>
                                    <span class="text-sm text-red-500">Logout</span>
                                </a>
                            </div>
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
                                <th class="px-6 py-3 text-left">Role</th>
                                <th class="px-6 py-3 text-left">Status</th>
                                <th class="px-6 py-3 text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="caretakerTableBody">
                            <!-- Sample data -->
                            <tr class="table-row border-b border-gray-200">
                                <td class="px-6 py-4">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-10 h-10 rounded-full bg-blue-sapphire flex items-center justify-center text-white font-semibold">
                                            JD
                                        </div>
                                        <div>
                                            <p class="font-semibold text-gray-800">Dela Cruz, Juan</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-gray-700">juan.delacruz</td>
                                <td class="px-6 py-4 text-gray-700">+63 912 345 6789</td>
                                <td class="px-6 py-4 text-gray-700">juan.delacruz@example.com</td>
                                <td class="px-6 py-4">
                                    <span class="bg-purple-100 text-purple-700 px-3 py-1 rounded-full text-sm font-semibold">Caretaker</span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-semibold">Active</span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <button class="view-btn action-btn bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition" onclick="viewCaretaker('active')">
                                        View
                                    </button>
                                </td>
                            </tr>
                            <tr class="table-row border-b border-gray-200">
                                <td class="px-6 py-4">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-10 h-10 rounded-full bg-blue-sapphire flex items-center justify-center text-white font-semibold">
                                            MS
                                        </div>
                                        <div>
                                            <p class="font-semibold text-gray-800">Santos, Maria</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-gray-700">maria.santos</td>
                                <td class="px-6 py-4 text-gray-700">+63 923 456 7890</td>
                                <td class="px-6 py-4 text-gray-700">maria.santos@example.com</td>
                                <td class="px-6 py-4">
                                    <span class="bg-purple-100 text-purple-700 px-3 py-1 rounded-full text-sm font-semibold">Caretaker</span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm font-semibold">Disabled</span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <button class="view-btn action-btn bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition" onclick="viewCaretaker('disabled')">
                                        View
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>

    <!-- Add/Edit Caretaker Modal -->
    <div id="caretakerModal" class="fixed inset-0 bg-black bg-opacity-50 items-center justify-center z-50 hidden">
        <div class="bg-white rounded-xl shadow-2xl max-w-2xl w-full mx-4 max-h-[90vh] overflow-y-auto">
            <div class="bg-gradient-to-r from-ateneo-blue to-blue-sapphire text-white px-6 py-4 rounded-t-xl flex justify-between items-center">
                <h3 class="text-xl font-bold" id="modalTitle">Caretaker Details</h3>
                <button id="closeModal" class="text-white hover:text-baby-blue transition">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            
            <div class="p-6">
                <form id="caretakerForm">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Last Name <span class="text-red-500">*</span></label>
                            <input type="text" id="caretakerLastName" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-sapphire focus:outline-none" required>
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">First Name <span class="text-red-500">*</span></label>
                            <input type="text" id="caretakerFirstName" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-sapphire focus:outline-none" required>
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Contact Number <span class="text-red-500">*</span></label>
                            <input type="tel" id="caretakerContact" placeholder="+63 912 345 6789" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-sapphire focus:outline-none" required>
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Email <span class="text-red-500">*</span></label>
                            <input type="email" id="caretakerEmail" placeholder="email@example.com" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-sapphire focus:outline-none" required>
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Username <span class="text-red-500">*</span></label>
                            <input type="text" id="caretakerUsername" placeholder="username" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-sapphire focus:outline-none" required>
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Password <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <input type="password" id="caretakerPassword" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-sapphire focus:outline-none" required>
                                <button type="button" onclick="togglePassword()" class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-gray-700">
                                    <i class="fas fa-eye" id="togglePasswordIcon"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Role</label>
                            <input type="text" id="caretakerRole" value="Caretaker" class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-100 cursor-not-allowed" readonly>
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Account Status</label>
                            <select id="caretakerStatus" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-sapphire focus:outline-none">
                                <option value="active">Active</option>
                                <option value="disabled">Disabled</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="flex justify-end space-x-3 mt-6">
                        <button type="button" id="cancelBtn" class="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                            Cancel
                        </button>
                        <button type="button" id="disableBtn" class="bg-orange-600 hover:bg-orange-700 text-white px-6 py-2 rounded-lg transition hidden">
                            <i class="fas fa-ban mr-2"></i><span id="disableBtnText">Disable Account</span>
                        </button>
                        <button type="submit" class="bg-gradient-to-r from-ateneo-blue to-blue-sapphire text-white px-6 py-2 rounded-lg hover:shadow-lg transition">
                            <i class="fas fa-save mr-2"></i><span id="submitBtnText">Save Caretaker</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Philippine Time Display
        function updatePhilippineTime() {
            const options = {
                timeZone: 'Asia/Manila',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: true
            };
            
            const dateOptions = {
                timeZone: 'Asia/Manila',
                weekday: 'short',
                year: 'numeric',
                month: 'short',
                day: 'numeric'
            };
            
            const timeString = new Date().toLocaleTimeString('en-US', options);
            const dateString = new Date().toLocaleDateString('en-US', dateOptions);
            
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

        let currentMode = 'add'; // 'add' or 'view'
        let currentCaretakerStatus = 'active';

        addCaretakerBtn.addEventListener('click', () => {
            currentMode = 'add';
            caretakerModal.classList.remove('hidden');
            caretakerModal.classList.add('flex');
            document.getElementById('modalTitle').textContent = 'Add Caretaker';
            document.getElementById('submitBtnText').textContent = 'Save Caretaker';
            document.getElementById('disableBtn').classList.add('hidden');
            
            // Enable all fields
            document.querySelectorAll('#caretakerForm input, #caretakerForm select').forEach(field => {
                if (field.id !== 'caretakerRole') {
                    field.removeAttribute('readonly');
                    field.removeAttribute('disabled');
                    field.classList.remove('bg-gray-100', 'cursor-not-allowed');
                }
            });
            
            caretakerForm.reset();
        });

        // View caretaker function
        window.viewCaretaker = function(status) {
            currentMode = 'view';
            currentCaretakerStatus = status;
            caretakerModal.classList.remove('hidden');
            caretakerModal.classList.add('flex');
            document.getElementById('modalTitle').textContent = 'Caretaker Details';
            document.getElementById('submitBtnText').textContent = 'Update';
            
            // Show disable/enable button
            const disableBtn = document.getElementById('disableBtn');
            const disableBtnText = document.getElementById('disableBtnText');
            disableBtn.classList.remove('hidden');
            
            if (status === 'active') {
                disableBtn.classList.remove('bg-green-600', 'hover:bg-green-700');
                disableBtn.classList.add('bg-orange-600', 'hover:bg-orange-700');
                disableBtnText.innerHTML = '<i class="fas fa-ban mr-2"></i>Disable Account';
            } else {
                disableBtn.classList.remove('bg-orange-600', 'hover:bg-orange-700');
                disableBtn.classList.add('bg-green-600', 'hover:bg-green-700');
                disableBtnText.innerHTML = '<i class="fas fa-check-circle mr-2"></i>Enable Account';
            }
            
            // Populate with sample data
            if (status === 'active') {
                document.getElementById('caretakerLastName').value = 'Dela Cruz';
                document.getElementById('caretakerFirstName').value = 'Juan';
                document.getElementById('caretakerContact').value = '+63 912 345 6789';
                document.getElementById('caretakerEmail').value = 'juan.delacruz@example.com';
                document.getElementById('caretakerUsername').value = 'juan.delacruz';
                document.getElementById('caretakerPassword').value = '********';
                document.getElementById('caretakerStatus').value = 'active';
            } else {
                document.getElementById('caretakerLastName').value = 'Santos';
                document.getElementById('caretakerFirstName').value = 'Maria';
                document.getElementById('caretakerContact').value = '+63 923 456 7890';
                document.getElementById('caretakerEmail').value = 'maria.santos@example.com';
                document.getElementById('caretakerUsername').value = 'maria.santos';
                document.getElementById('caretakerPassword').value = '********';
                document.getElementById('caretakerStatus').value = 'disabled';
            }
            
            // Make fields editable
            document.querySelectorAll('#caretakerForm input, #caretakerForm select').forEach(field => {
                if (field.id !== 'caretakerRole') {
                    field.removeAttribute('readonly');
                    field.removeAttribute('disabled');
                    field.classList.remove('bg-gray-100', 'cursor-not-allowed');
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
            const action = currentCaretakerStatus === 'active' ? 'Disable' : 'Enable';
            const actionLower = action.toLowerCase();
            
            Swal.fire({
                title: `${action} Account?`,
                text: `Are you sure you want to ${actionLower} this caretaker account?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: currentCaretakerStatus === 'active' ? '#ea580c' : '#10b981',
                cancelButtonColor: '#6b7280',
                confirmButtonText: `Yes, ${action}!`,
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Here you would send request to server
                    Swal.fire({
                        icon: 'success',
                        title: `${action}d!`,
                        text: `Caretaker account has been ${actionLower}d successfully`,
                        confirmButtonColor: '#003A6B'
                    }).then(() => {
                        caretakerModal.classList.add('hidden');
                        caretakerModal.classList.remove('flex');
                        // Reload table
                        location.reload();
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
            const role = document.getElementById('caretakerRole').value;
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

            const actionText = currentMode === 'add' ? 'added' : 'updated';
            
            // Here you would typically send data to the server
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: `Caretaker ${actionText} successfully`,
                confirmButtonColor: '#003A6B'
            }).then(() => {
                caretakerModal.classList.add('hidden');
                caretakerModal.classList.remove('flex');
                caretakerForm.reset();
                // Reload table or add new row
            });
        });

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
    </script>
</body>
</html>
