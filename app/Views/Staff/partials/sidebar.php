<!-- Sidebar -->
<aside class="w-64 gradient-bg text-white flex-shrink-0 flex flex-col">
    <div class="p-6 flex-1 flex flex-col">
        <div class="flex items-center space-x-3 mb-8">
            <div class="w-12 h-12 rounded-lg flex items-center justify-center bg-white bg-opacity-20">
                <i class="fas fa-home text-2xl"></i>
            </div>
            <h1 class="text-xl font-bold">Pad Staff</h1>
        </div>
        
        <nav class="space-y-2">
            <a href="<?= base_url('staff/dashboard') ?>" class="sidebar-item <?= ($activePage ?? '') === 'dashboard' ? 'active' : '' ?> flex items-center space-x-3 px-4 py-3 rounded-lg">
                <i class="fas fa-tachometer-alt w-5"></i>
                <span>Dashboard</span>
            </a>
            <a href="<?= base_url('staff/pads') ?>" class="sidebar-item <?= ($activePage ?? '') === 'pads' ? 'active' : '' ?> flex items-center space-x-3 px-4 py-3 rounded-lg">
                <i class="fas fa-home w-5"></i>
                <span>Pads</span>
            </a>
            <a href="<?= base_url('staff/tenants') ?>" class="sidebar-item <?= ($activePage ?? '') === 'tenants' ? 'active' : '' ?> flex items-center space-x-3 px-4 py-3 rounded-lg">
                <i class="fas fa-users w-5"></i>
                <span>Tenants</span>
            </a>
            <a href="<?= base_url('staff/bookings') ?>" class="sidebar-item <?= ($activePage ?? '') === 'bookings' ? 'active' : '' ?> flex items-center space-x-3 px-4 py-3 rounded-lg">
                <i class="fas fa-calendar-check w-5"></i>
                <span>Bookings</span>
                <?php if (isset($pendingCount) && $pendingCount > 0): ?>
                    <span class="ml-auto bg-red-500 text-white text-xs rounded-full px-2 py-1 font-bold animate-pulse"><?= $pendingCount ?></span>
                <?php endif; ?>
            </a>
            <a href="<?= base_url('staff/rentals') ?>" class="sidebar-item <?= ($activePage ?? '') === 'rentals' ? 'active' : '' ?> flex items-center space-x-3 px-4 py-3 rounded-lg">
                <i class="fas fa-file-contract w-5"></i>
                <span>Rentals</span>
            </a>
            <a href="<?= base_url('staff/notifications') ?>" class="sidebar-item <?= ($activePage ?? '') === 'notifications' ? 'active' : '' ?> flex items-center space-x-3 px-4 py-3 rounded-lg">
                <i class="fas fa-bell w-5"></i>
                <span>Notifications</span>
            </a>
            <a href="<?= base_url('staff/reports') ?>" class="sidebar-item <?= ($activePage ?? '') === 'reports' ? 'active' : '' ?> flex items-center space-x-3 px-4 py-3 rounded-lg">
                <i class="fas fa-chart-bar w-5"></i>
                <span>Reports</span>
            </a>
        </nav>
        
        <!-- Profile Dropdown -->
        <div class="mt-auto p-4 border-t border-white border-opacity-20">
            <div class="relative">
                <button id="profileBtn" class="profile-btn flex items-center space-x-3 w-full px-4 py-3 rounded-lg hover:bg-white hover:bg-opacity-10 transition">
                    <div class="w-10 h-10 rounded-full bg-white bg-opacity-20 flex items-center justify-center">
                        <i class="fas fa-user text-white"></i>
                    </div>
                    <div class="flex-1 text-left">
                        <p class="text-sm font-semibold">Staff User</p>
                        <p class="text-xs opacity-75">staff@vistaliving.com</p>
                    </div>
                    <i class="fas fa-chevron-down text-white text-xs"></i>
                </button>
                <div id="profileDropdown" class="dropdown-menu bg-white rounded-lg shadow-xl border border-gray-100">
                    <a href="#" class="flex items-center space-x-3 px-4 py-3 hover:bg-iceberg hover:bg-opacity-20 transition">
                        <i class="fas fa-user-circle text-blue-sapphire"></i>
                        <span class="text-sm text-gray-700">My Profile</span>
                    </a>
                    <a href="#" class="flex items-center space-x-3 px-4 py-3 hover:bg-iceberg hover:bg-opacity-20 transition">
                        <i class="fas fa-cog text-blue-sapphire"></i>
                        <span class="text-sm text-gray-700">Settings</span>
                    </a>
                    <hr class="border-gray-100">
                    <a href="#" class="flex items-center space-x-3 px-4 py-3 hover:bg-red-50 hover:bg-opacity-50 transition">
                        <i class="fas fa-sign-out-alt text-red-500"></i>
                        <span class="text-sm text-red-500">Logout</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</aside>
