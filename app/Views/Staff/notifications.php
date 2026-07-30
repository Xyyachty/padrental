<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Caretaker Notifications - Vista Living</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .sidebar-item {
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }

        .sidebar-item:hover {
            background: linear-gradient(90deg, rgba(137,207,241,0.2), transparent);
            border-left-color: #89CFF1;
        }

        .sidebar-item.active {
            background: linear-gradient(90deg, rgba(55,118,161,0.2), transparent);
            border-left-color: #3776A1;
        }

        .gradient-bg {
            background: linear-gradient(135deg, #003A6B, #5293BB);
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
            animation: slideDown 0.25s ease;
        }

        .notification-menu {
            position: relative;
        }

        .notification-dropdown {
            display: none;
            position: absolute;
            top: calc(100% + 8px);
            right: 0;
            min-width: 300px;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.12);
            padding: 8px;
            z-index: 60;
        }

        .notification-dropdown.show {
            display: block;
        }

        .notification-dropdown-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 8px;
            color: #0f172a;
            text-decoration: none;
            font-size: 0.88rem;
            font-weight: 600;
        }

        .notification-dropdown-item:hover {
            background: #f1f5f9;
        }

        .notifications-standalone .staff-sidebar {
            display: none;
        }

        .notifications-standalone .notifications-shell {
            display: block;
        }

        .notifications-standalone .notifications-main {
            width: 100%;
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
    </style>
</head>
<body class="bg-gray-50 font-sans notifications-standalone">
    <div class="flex h-screen notifications-shell">
        <aside class="w-64 gradient-bg text-white staff-sidebar">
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
                    <a href="<?= base_url('staff/tenants') ?>" class="sidebar-item flex items-center space-x-3 px-4 py-3 rounded-lg">
                        <i class="fas fa-users w-5"></i>
                        <span>Tenants</span>
                    </a>
                    <a href="<?= base_url('staff/bookings') ?>" class="sidebar-item flex items-center space-x-3 px-4 py-3 rounded-lg">
                        <i class="fas fa-calendar-check w-5"></i>
                        <span>Bookings</span>
                    </a>
                    <a href="<?= base_url('staff/rentals') ?>" class="sidebar-item flex items-center space-x-3 px-4 py-3 rounded-lg">
                        <i class="fas fa-file-contract w-5"></i>
                        <span>Rentals</span>
                    </a>
                    <a href="<?= base_url('staff/notifications') ?>" class="sidebar-item active flex items-center space-x-3 px-4 py-3 rounded-lg">
                        <i class="fas fa-bell w-5"></i>
                        <span>Notifications</span>
                    </a>
                    <a href="<?= base_url('staff/reports') ?>" class="sidebar-item flex items-center space-x-3 px-4 py-3 rounded-lg">
                        <i class="fas fa-chart-bar w-5"></i>
                        <span>Reports</span>
                    </a>
                </nav>
            </div>
        </aside>

        <main class="flex-1 overflow-y-auto notifications-main">
            <header class="bg-white shadow-sm px-6 py-4">
                <div class="flex justify-between items-center">
                    <div>
                        <h2 class="text-3xl font-bold text-slate-800 mb-1">Caretaker Notifications</h2>
                        <p class="text-slate-500 text-sm">Pending booking requests and approved bookings for your assigned pads</p>
                    </div>
                    <div class="flex items-center space-x-4">
                        <a href="<?= base_url('staff/dashboard') ?>" class="inline-flex items-center gap-2 rounded-lg border border-sky-200 bg-sky-50 px-3 py-2 text-sm font-semibold text-sky-700 hover:bg-sky-100 transition">
                            <i class="fas fa-arrow-left"></i>
                            <span>Back to Dashboard</span>
                        </a>

                        <div class="bg-sky-100 rounded-lg px-3 py-2 border border-sky-200">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-clock text-sky-700 text-sm"></i>
                                <div>
                                    <p class="text-xs font-semibold text-sky-800" id="ph-time">00:00:00</p>
                                    <p class="text-[11px] text-sky-600" id="ph-date">Loading...</p>
                                </div>
                            </div>
                        </div>

                        <div class="notification-menu">
                            <button type="button" class="relative text-gray-500 hover:text-sky-700 transition notification-bell-btn" aria-label="Notifications menu">
                                <i class="fas fa-bell text-xl"></i>
                                <?php $headerNotificationCount = (int) ($notificationCount ?? (is_array($notifications ?? null) ? count($notifications) : 0)); ?>
                                <span id="staff-notification-badge" class="badge absolute -top-1 -right-2 bg-red-500 text-white text-xs rounded-full min-w-[16px] h-4 leading-4 text-center px-1 font-bold" style="<?= $headerNotificationCount > 0 ? '' : 'display:none;' ?>"><?= esc((string) min($headerNotificationCount, 99)) ?></span>
                            </button>
                            <div class="notification-dropdown">
                                <div style="padding: 10px 12px; border-bottom: 1px solid #e5e7eb; font-size: 1rem; font-weight: 700; color: #2563eb;">Notifications</div>
                                <div style="max-height: 320px; overflow-y: auto;">
                                    <?php if (!empty($recentNotifications)): ?>
                                        <?php foreach ($recentNotifications as $index => $notice): ?>
                                            <?php
                                                $noticeType = strtolower((string) ($notice['type'] ?? 'info'));
                                                $titleColor = '#2563eb';
                                                if ($noticeType === 'success') {
                                                    $titleColor = '#16a34a';
                                                } elseif ($noticeType === 'warning') {
                                                    $titleColor = '#ea580c';
                                                } elseif ($noticeType === 'danger' || $noticeType === 'error') {
                                                    $titleColor = '#dc2626';
                                                }

                                                $noticeDate = !empty($notice['date'])
                                                    ? date('M j, Y g:i A', strtotime((string) $notice['date']))
                                                    : 'Just now';
                                                $isLastNotice = $index === (count($recentNotifications) - 1);
                                            ?>
                                            <div data-notification-id="notif-<?= esc((string) ($notice['id'] ?? ($index + 1))) ?>" data-open-url="<?= esc((string) ($notice['open_url'] ?? base_url('staff/notifications'))) ?>" style="padding: 12px;<?= $isLastNotice ? '' : ' border-bottom: 1px solid #e5e7eb;' ?>">
                                                <p style="font-size: 1rem; font-weight: 700; color: <?= esc($titleColor) ?>;"><?= esc((string) ($notice['title'] ?? 'Notification')) ?></p>
                                                <p style="font-size: 0.92rem; color: #4b5563; margin-top: 4px; line-height: 1.35;"><?= esc((string) ($notice['message'] ?? '')) ?></p>
                                                <p style="font-size: 0.95rem; color: #06b6d4; margin-top: 6px; font-weight: 600;"><?= esc($noticeDate) ?></p>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <div style="padding: 12px;">
                                            <p style="font-size: 0.92rem; color: #64748b; line-height: 1.35;">No notifications yet.</p>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <a href="<?= base_url('staff/notifications') ?>" class="notification-dropdown-item" style="justify-content: center; border-top: 1px solid #e5e7eb; color: #06b6d4;">
                                    <span>View all notifications</span>
                                </a>
                            </div>
                        </div>

                        <div class="relative">
                            <button id="profileBtn" class="flex items-center space-x-2 bg-sky-100 rounded-full px-3 py-2 hover:bg-sky-200 transition">
                                <div class="w-8 h-8 rounded-full bg-sky-700 flex items-center justify-center">
                                    <i class="fas fa-user text-white text-sm"></i>
                                </div>
                                <i class="fas fa-chevron-down text-sky-700 text-xs"></i>
                            </button>
                            <div id="profileDropdown" class="dropdown-menu bg-white rounded-lg shadow-xl border border-gray-100">
                                <a href="<?= base_url('auth/logout') ?>" class="flex items-center space-x-3 px-4 py-3 hover:bg-red-50 transition">
                                    <i class="fas fa-sign-out-alt text-red-500"></i>
                                    <span class="text-sm text-red-500">Logout</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <section class="p-6">
                <?php if (!empty($isCaretakerScoped)): ?>
                    <?php if ((int) ($assignedPadCount ?? 0) === 0): ?>
                        <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-red-800">
                            <p class="font-semibold"><i class="fas fa-triangle-exclamation mr-2"></i>No pad assignment yet.</p>
                            <p class="text-sm mt-1">Your notifications are limited until an admin assigns at least one pad to your caretaker account.</p>
                        </div>
                    <?php else: ?>
                        <div class="mb-4 rounded-xl border border-blue-200 bg-blue-50 px-4 py-3 text-blue-800">
                            <p class="font-semibold"><i class="fas fa-circle-info mr-2"></i>Scoped View Enabled.</p>
                            <p class="text-sm mt-1">You are viewing notifications for your <?= (int) $assignedPadCount ?> assigned pad<?= (int) $assignedPadCount !== 1 ? 's' : '' ?> only.</p>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>

                <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50">
                        <p class="text-sm text-slate-600">Pending booking requests and approved bookings for your assigned pads.</p>
                    </div>

                    <?php if (!empty($notifications)): ?>
                        <div class="divide-y divide-slate-100">
                            <?php foreach ($notifications as $item): ?>
                                <?php
                                    $type = strtolower((string)($item['type'] ?? 'info'));
                                    $typeClass = match ($type) {
                                        'success' => 'bg-emerald-100 text-emerald-700',
                                        'warning' => 'bg-amber-100 text-amber-700',
                                        'danger' => 'bg-red-100 text-red-700',
                                        default => 'bg-blue-100 text-blue-700',
                                    };
                                ?>
                                <a href="<?= esc((string) ($item['open_url'] ?? base_url('staff/notifications'))) ?>" class="block px-6 py-4 hover:bg-slate-50 transition">
                                    <div class="flex items-start justify-between gap-4">
                                        <div class="min-w-0">
                                            <p class="font-semibold text-slate-800"><?= esc($item['title'] ?? 'Notification') ?></p>
                                            <p class="text-sm text-slate-600 mt-1"><?= esc($item['message'] ?? '') ?></p>
                                        </div>
                                        <div class="text-right shrink-0">
                                            <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold <?= $typeClass ?>">
                                                <?= esc(ucfirst($type)) ?>
                                            </span>
                                            <p class="text-xs text-slate-400 mt-2">
                                                <?= !empty($item['date']) ? date('M d, Y g:i A', strtotime($item['date'])) : 'N/A' ?>
                                            </p>
                                            <p class="text-xs font-semibold mt-1 <?= ((int) ($item['is_read'] ?? 0) === 1) ? 'text-slate-400' : 'text-cyan-600' ?>">
                                                <?= ((int) ($item['is_read'] ?? 0) === 1) ? 'Read' : 'Open' ?>
                                            </p>
                                        </div>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="px-6 py-14 text-center text-slate-500">
                            <i class="fas fa-check-circle text-3xl mb-3"></i>
                            <p class="font-semibold">No notifications yet</p>
                            <p class="text-sm mt-1">You are all caught up.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </section>
        </main>
    </div>

    <script>
        const profileBtn = document.getElementById('profileBtn');
        const profileDropdown = document.getElementById('profileDropdown');

        function updatePhilippineTime() {
            const now = new Date();
            const manilaTime = new Date(now.toLocaleString('en-US', { timeZone: 'Asia/Manila' }));

            const timeTarget = document.getElementById('ph-time');
            const dateTarget = document.getElementById('ph-date');
            if (!timeTarget || !dateTarget) {
                return;
            }

            timeTarget.textContent = manilaTime.toLocaleTimeString('en-US', {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: true,
            });

            dateTarget.textContent = manilaTime.toLocaleDateString('en-US', {
                month: 'short',
                day: 'numeric',
                year: 'numeric',
            });
        }

        updatePhilippineTime();
        setInterval(updatePhilippineTime, 1000);

        const notificationMenu = document.querySelector('.notification-menu');
        const notificationBellBtn = document.querySelector('.notification-bell-btn');
        const notificationDropdown = document.querySelector('.notification-dropdown');

        if (notificationMenu && notificationBellBtn && notificationDropdown) {
            notificationBellBtn.addEventListener('click', function (event) {
                event.stopPropagation();
                notificationDropdown.classList.toggle('show');
            });

            document.addEventListener('click', function (event) {
                if (!notificationMenu.contains(event.target)) {
                    notificationDropdown.classList.remove('show');
                }
            });

            const storageKey = 'staffBellReadItems';
            const previewRows = Array.from(notificationDropdown.querySelectorAll('div[style*="padding: 12px"]'));
            const dropdownHeader = notificationDropdown.querySelector('div[style*="padding: 10px 12px"]');
            let markAllBtn = null;

            if (dropdownHeader) {
                const headerLabel = dropdownHeader.textContent.trim() || 'Notifications';
                dropdownHeader.innerHTML = '';
                dropdownHeader.style.display = 'flex';
                dropdownHeader.style.justifyContent = 'space-between';
                dropdownHeader.style.alignItems = 'center';
                dropdownHeader.style.gap = '8px';

                const headerTitle = document.createElement('span');
                headerTitle.textContent = headerLabel;
                headerTitle.style.fontSize = '1rem';
                headerTitle.style.fontWeight = '700';
                headerTitle.style.color = '#2563eb';

                markAllBtn = document.createElement('button');
                markAllBtn.type = 'button';
                markAllBtn.style.fontSize = '0.75rem';
                markAllBtn.style.fontWeight = '700';
                markAllBtn.style.color = '#0891b2';
                markAllBtn.style.background = 'transparent';
                markAllBtn.style.border = 'none';
                markAllBtn.style.cursor = 'pointer';
                markAllBtn.style.padding = '0';

                dropdownHeader.appendChild(headerTitle);
                dropdownHeader.appendChild(markAllBtn);
            }

            function getReadItems() {
                try {
                    const raw = localStorage.getItem(storageKey) || '[]';
                    const parsed = JSON.parse(raw);
                    return Array.isArray(parsed) ? parsed : [];
                } catch (error) {
                    return [];
                }
            }

            function setReadItems(items) {
                localStorage.setItem(storageKey, JSON.stringify(items));
            }

            function getBadgeElement() {
                return notificationBellBtn.querySelector('.badge') || document.getElementById('staff-notification-badge');
            }

            function markItemAsRead(itemId) {
                const readItems = new Set(getReadItems());
                readItems.add(itemId);
                setReadItems(Array.from(readItems));
                applyReadState();
            }

            function applyReadState() {
                const readItems = new Set(getReadItems());
                let unreadCount = 0;

                previewRows.forEach((row, index) => {
                    const itemId = row.dataset.notificationId || `notif-${index + 1}`;
                    row.dataset.notificationId = itemId;

                    const isRead = readItems.has(itemId);
                    row.style.cursor = 'pointer';
                    row.style.padding = '14px';
                    row.style.opacity = isRead ? '0.68' : '1';
                    row.style.backgroundColor = isRead ? '#f8fafc' : '#ffffff';

                    const markBtn = row.querySelector('.notification-mark-read-btn');
                    if (markBtn) {
                        markBtn.textContent = isRead ? 'Read' : 'Mark as read';
                        markBtn.disabled = isRead;
                        markBtn.style.color = isRead ? '#94a3b8' : '#0891b2';
                        markBtn.style.cursor = isRead ? 'default' : 'pointer';
                    }

                    if (!isRead) {
                        unreadCount++;
                    }
                });

                const badge = getBadgeElement();
                if (badge) {
                    if (unreadCount > 0) {
                        badge.style.display = '';
                        badge.textContent = String(Math.min(unreadCount, 99));
                    } else {
                        badge.style.display = 'none';
                    }
                }

                if (markAllBtn) {
                    markAllBtn.textContent = unreadCount > 0 ? 'Mark all as read' : 'All read';
                    markAllBtn.disabled = unreadCount === 0;
                    markAllBtn.style.opacity = unreadCount === 0 ? '0.6' : '1';
                }
            }

            previewRows.forEach((row, index) => {
                const itemId = row.dataset.notificationId || `notif-${index + 1}`;
                row.dataset.notificationId = itemId;

                let markBtn = row.querySelector('.notification-mark-read-btn');
                if (!markBtn) {
                    markBtn = document.createElement('button');
                    markBtn.type = 'button';
                    markBtn.className = 'notification-mark-read-btn';
                    markBtn.style.marginTop = '8px';
                    markBtn.style.padding = '0';
                    markBtn.style.border = 'none';
                    markBtn.style.background = 'transparent';
                    markBtn.style.fontSize = '0.76rem';
                    markBtn.style.fontWeight = '700';
                    row.appendChild(markBtn);
                }

                markBtn.addEventListener('click', function(event) {
                    event.stopPropagation();
                    markItemAsRead(itemId);
                });

                row.addEventListener('click', function() {
                    markItemAsRead(itemId);

                    const openUrl = row.dataset.openUrl || '';
                    if (openUrl !== '') {
                        window.location.href = openUrl;
                        return;
                    }

                    const rowText = (row.textContent || '').toLowerCase();

                    if (rowText.includes('booking') && (rowText.includes('submitted') || rowText.includes('pending') || rowText.includes('waiting'))) {
                        window.location.href = '<?= base_url('staff/bookings') ?>';
                        return;
                    }

                    if (rowText.includes('booking') && rowText.includes('approved')) {
                        window.location.href = '<?= base_url('staff/tenants') ?>';
                        return;
                    }

                    if (rowText.includes('assigned pad') || rowText.includes('pad assigned') || rowText.includes('admin assigned')) {
                        window.location.href = '<?= base_url('staff/pads') ?>';
                        return;
                    }

                    window.location.href = '<?= base_url('staff/notifications') ?>';
                });
            });

            if (markAllBtn) {
                markAllBtn.addEventListener('click', function(event) {
                    event.stopPropagation();
                    const allIds = previewRows.map((row, index) => row.dataset.notificationId || `notif-${index + 1}`);
                    setReadItems(allIds);
                    applyReadState();
                });
            }

            applyReadState();
        }

        if (profileBtn && profileDropdown) {
            profileBtn.addEventListener('click', function (event) {
                event.stopPropagation();
                profileDropdown.classList.toggle('show');
            });

            document.addEventListener('click', function (event) {
                if (!profileBtn.contains(event.target) && !profileDropdown.contains(event.target)) {
                    profileDropdown.classList.remove('show');
                }
            });
        }
    </script>
</body>
</html>
