<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<div class="w-64 bg-gray-800 text-white flex flex-col" style="background: #003A6B;">
    <div class="p-4 border-b border-gray-700">
        <a href="#" class="flex items-center gap-3">
            <img src="https://i.imgur.com/55d2q2d.png" alt="Logo" class="w-10 h-10 rounded-full">
            <div>
                <p class="font-bold text-lg text-white">Pad Admin</p>
                <p class="text-xs text-gray-300">Management System</p>
            </div>
        </a>
    </div>
    <nav class="flex-1 px-2 py-4 space-y-2">
        <a href="<?= base_url('admin/dashboard') ?>" class="sidebar-item <?= ($active_page ?? '') == 'dashboard' ? 'active' : '' ?>">
            <i class="fas fa-tachometer-alt w-5"></i>
            <span>Dashboard</span>
        </a>
        <a href="<?= base_url('admin/apartmentmanagement') ?>" class="sidebar-item <?= ($active_page ?? '') == 'apartmentmanagement' ? 'active' : '' ?>">
            <i class="fas fa-building w-5"></i>
            <span>Pad Management</span>
        </a>
        <a href="<?= base_url('admin/caretakers') ?>" class="sidebar-item <?= ($active_page ?? '') == 'caretakers' ? 'active' : '' ?>">
            <i class="fas fa-user-shield w-5"></i>
            <span>Manage Caretaker</span>
        </a>
        <a href="<?= base_url('admin/tenants') ?>" class="sidebar-item <?= ($active_page ?? '') == 'tenants' ? 'active' : '' ?>">
            <i class="fas fa-users w-5"></i>
            <span>Tenants</span>
        </a>
        <a href="<?= base_url('admin/bookings') ?>" class="sidebar-item <?= ($active_page ?? '') == 'bookings' ? 'active' : '' ?>">
            <i class="fas fa-calendar-check w-5"></i>
            <span class="flex-1">Bookings</span>
            <span class="bg-red-500 text-white text-xs font-bold rounded-full h-5 w-5 flex items-center justify-center">1</span>
        </a>
        <a href="<?= base_url('admin/rentals') ?>" class="sidebar-item <?= ($active_page ?? '') == 'rentals' ? 'active' : '' ?>">
            <i class="fas fa-file-invoice-dollar w-5"></i>
            <span>Rentals</span>
        </a>
        <a href="<?= base_url('admin/reports') ?>" class="sidebar-item <?= ($active_page ?? '') == 'reports' ? 'active' : '' ?>">
            <i class="fas fa-chart-line w-5"></i>
            <span>Reports</span>
        </a>
    </nav>
</div>
