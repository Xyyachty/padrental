<?php
$adminNotifModel = new \App\Models\NotificationModel();
$adminBellItems = $adminNotifModel->getForRole('admin', 5);
$adminUnreadCount = 0;

foreach ($adminBellItems as $adminBellItem) {
    if ((int) ($adminBellItem['is_read'] ?? 0) === 0) {
        $adminUnreadCount++;
    }
}

$adminBadgeText = $adminUnreadCount > 99 ? '99+' : (string) $adminUnreadCount;
?>

<div style="position:relative;">
    <button
        type="button"
        id="admin-notif-btn"
        class="notif-btn"
        aria-label="Notifications"
        title="Notifications"
        style="width:38px;height:38px;border-radius:10px;background:#EBF4FB;border:none;cursor:pointer;position:relative;display:flex;align-items:center;justify-content:center;color:#1B5886;"
    >
        <i class="fas fa-bell" style="font-size:1rem;"></i>
        <span
            id="admin-notif-badge"
            class="notif-badge"
            style="position:absolute;top:-4px;right:-4px;min-width:18px;height:18px;padding:0 5px;background:#ef4444;border-radius:9999px;border:2px solid white;color:white;font-size:0.65rem;font-weight:700;line-height:14px;text-align:center;display:<?= $adminUnreadCount > 0 ? 'inline-flex' : 'none' ?>;align-items:center;justify-content:center;"
        ><?= esc($adminBadgeText) ?></span>
    </button>

    <div id="admin-notif-dropdown" style="position:absolute;top:46px;right:0;width:360px;max-width:calc(100vw - 24px);background:white;border:1px solid #e2e8f0;border-radius:12px;box-shadow:0 16px 40px rgba(2,6,23,0.16);display:none;z-index:120;overflow:hidden;">
        <div style="padding:12px 14px;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;justify-content:space-between;gap:10px;">
            <div>
                <div style="font-size:0.88rem;font-weight:700;color:#0f172a;">Notifications</div>
                <div style="font-size:0.72rem;color:#64748b;"><?= (int) $adminUnreadCount ?> unread</div>
            </div>
            <form method="post" action="<?= base_url('admin/notifications/read-all') ?>" style="margin:0;">
                <?= csrf_field() ?>
                <button type="submit" <?= $adminUnreadCount === 0 ? 'disabled' : '' ?> style="font-size:0.72rem;font-weight:600;color:#0369a1;background:none;border:none;padding:0;cursor:<?= $adminUnreadCount === 0 ? 'default' : 'pointer' ?>;opacity:<?= $adminUnreadCount === 0 ? '0.55' : '1' ?>;">Mark as Read</button>
            </form>
        </div>

        <div style="max-height:300px;overflow-y:auto;">
            <?php if (!empty($adminBellItems)): ?>
                <?php foreach ($adminBellItems as $item): ?>
                    <?php
                    $itemType = strtolower((string) ($item['type'] ?? 'info'));
                    $chipClass = 'background:#dbeafe;color:#1d4ed8;';
                    $chipLabel = 'Info';

                    if ($itemType === 'needs_action') {
                        $chipClass = 'background:#ffedd5;color:#c2410c;';
                        $chipLabel = 'Needs Action';
                    } elseif ($itemType === 'pending' || $itemType === 'warning') {
                        $chipClass = 'background:#fef3c7;color:#b45309;';
                        $chipLabel = 'Pending';
                    } elseif ($itemType === 'success') {
                        $chipClass = 'background:#dcfce7;color:#15803d;';
                        $chipLabel = 'Success';
                    } elseif ($itemType === 'danger') {
                        $chipClass = 'background:#fee2e2;color:#b91c1c;';
                        $chipLabel = 'Alert';
                    }

                    $itemMessage = trim((string) ($item['message'] ?? ''));
                    if (strlen($itemMessage) > 88) {
                        $itemMessage = substr($itemMessage, 0, 85) . '...';
                    }
                    ?>
                    <a href="<?= base_url('admin/notifications') ?>" style="display:block;padding:11px 14px;text-decoration:none;border-bottom:1px solid #f8fafc;background:<?= ((int) ($item['is_read'] ?? 0) === 1) ? '#ffffff' : '#f8fbff' ?>;">
                        <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;">
                            <div style="font-size:0.8rem;font-weight:600;color:#0f172a;line-height:1.3;"><?= esc($item['title'] ?? 'Notification') ?></div>
                            <span style="<?= $chipClass ?>font-size:0.62rem;font-weight:700;padding:2px 7px;border-radius:9999px;white-space:nowrap;"><?= esc($chipLabel) ?></span>
                        </div>
                        <div style="font-size:0.74rem;color:#64748b;margin-top:4px;line-height:1.35;"><?= esc($itemMessage) ?></div>
                        <div style="font-size:0.68rem;color:#94a3b8;margin-top:5px;">
                            <?= !empty($item['created_at']) ? date('M d, Y g:i A', strtotime($item['created_at'])) : (!empty($item['updated_at']) ? date('M d, Y g:i A', strtotime($item['updated_at'])) : 'N/A') ?>
                        </div>
                    </a>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="padding:16px 14px;font-size:0.78rem;color:#64748b;">No notifications available.</div>
            <?php endif; ?>
        </div>

        <div style="padding:10px 14px;background:#f8fafc;border-top:1px solid #f1f5f9;">
            <a href="<?= base_url('admin/notifications') ?>" style="font-size:0.76rem;font-weight:700;color:#0369a1;text-decoration:none;">View All Notifications</a>
        </div>
    </div>
</div>

<script>
(function () {
    const notifBtn = document.getElementById('admin-notif-btn');
    const notifDropdown = document.getElementById('admin-notif-dropdown');

    if (!notifBtn || !notifDropdown) {
        return;
    }

    notifBtn.addEventListener('click', function (event) {
        event.preventDefault();
        event.stopPropagation();
        notifDropdown.style.display = notifDropdown.style.display === 'block' ? 'none' : 'block';
    });

    notifDropdown.addEventListener('click', function (event) {
        event.stopPropagation();
    });

    document.addEventListener('click', function () {
        notifDropdown.style.display = 'none';
    });
})();
</script>
