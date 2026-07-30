<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifications - Vista Living</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-50 min-h-screen">
    <div class="max-w-5xl mx-auto px-4 py-8">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl md:text-3xl font-bold text-slate-800">
                <i class="fas fa-bell text-blue-600 mr-2"></i>My Notifications
            </h1>
            <div class="flex items-center gap-2">
                <?php if (!empty($notificationCount)): ?>
                    <form method="post" action="<?= site_url('customer/notifications/read-all') ?>">
                        <?= csrf_field() ?>
                        <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-slate-700 text-white hover:bg-slate-800 transition">
                            <i class="fas fa-check-double"></i>Mark All As Read
                        </button>
                    </form>
                <?php endif; ?>
                <a href="<?= base_url('customer/home') ?>" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700 transition">
                    <i class="fas fa-arrow-left"></i>Back to Home
                </a>
            </div>
        </div>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="mb-4 px-4 py-3 rounded-lg border border-emerald-200 bg-emerald-50 text-emerald-700">
                <?= esc((string) session()->getFlashdata('success')) ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="mb-4 px-4 py-3 rounded-lg border border-red-200 bg-red-50 text-red-700">
                <?= esc((string) session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 bg-slate-50">
                <p class="text-sm text-slate-600">Latest updates for your account, bookings, payments, and visits.</p>
            </div>

            <?php if (!empty($notifications)): ?>
                <div class="divide-y divide-slate-100">
                    <?php foreach ($notifications as $item): ?>
                        <?php
                            $type = strtolower((string)($item['type'] ?? 'info'));
                            $eventKey = (string)($item['event_key'] ?? '');
                            $isKeypadDeniedEvent = strpos($eventKey, 'keypad-denied:') === 0;
                            $typeClass = match ($type) {
                                'success' => 'bg-emerald-100 text-emerald-700',
                                'warning' => 'bg-amber-100 text-amber-700',
                                'danger' => 'bg-red-100 text-red-700',
                                default => 'bg-blue-100 text-blue-700',
                            };
                            $typeLabel = match ($type) {
                                'success' => 'Success',
                                'warning' => 'Pending',
                                'danger' => 'Rejected',
                                default => 'Update',
                            };

                            if ($isKeypadDeniedEvent) {
                                $typeClass = 'bg-red-100 text-red-700';
                                $typeLabel = 'Wrong';
                            }

                            $openUrl = !empty($item['id'])
                                ? site_url('customer/notifications/open/' . (int) $item['id'])
                                : site_url('customer/notifications');
                            // Keep tenant action buttons available for pending requests
                            // even when the notification is already marked as read.
                            $isHouseholdApprovalRequest = strpos($eventKey, 'household-fingerprint-request:') === 0
                                && $type === 'warning';
                        ?>
                        <?php $isRead = (bool) ($item['is_read'] ?? false); ?>
                        <div
                            class="px-6 py-4 flex items-start justify-between gap-4 <?= $isRead ? 'bg-white' : 'bg-slate-50' ?> hover:bg-slate-100 transition cursor-pointer"
                            onclick="window.location.href='<?= esc($openUrl, 'js') ?>'"
                            role="button"
                            tabindex="0"
                            onkeydown="if (event.key === 'Enter' || event.key === ' ') { event.preventDefault(); window.location.href='<?= esc($openUrl, 'js') ?>'; }"
                        >
                            <div class="min-w-0">
                                <p class="font-semibold text-slate-800"><?= esc($item['title'] ?? 'Notification') ?></p>
                                <p class="text-sm text-slate-600 mt-1"><?= esc($item['message'] ?? '') ?></p>
                            </div>
                            <div class="text-right shrink-0">
                                <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold <?= $typeClass ?>">
                                    <?= esc($typeLabel) ?>
                                </span>
                                <p class="text-xs text-slate-400 mt-2"> 
                                    <?= !empty($item['date']) ? date('M d, Y g:i A', strtotime($item['date'])) : 'N/A' ?>
                                </p>
                                <?php if (!$isRead && !empty($item['id'])): ?>
                                    <form method="post" action="<?= site_url('customer/notifications/read/' . (int) $item['id']) ?>" class="mt-2" onclick="event.stopPropagation();">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="text-xs text-blue-600 hover:text-blue-800 font-semibold" onclick="event.stopPropagation();">Mark as read</button>
                                    </form>
                                <?php endif; ?>

                                <?php if ($isHouseholdApprovalRequest && !empty($item['id'])): ?>
                                    <div class="mt-3 flex items-center justify-end gap-2" onclick="event.stopPropagation();">
                                        <form method="post" action="<?= site_url('customer/notifications/household-fingerprint/deny/' . (int) $item['id']) ?>" onclick="event.stopPropagation();">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-md text-xs font-semibold bg-red-100 text-red-700 hover:bg-red-200" onclick="event.stopPropagation();">
                                                <i class="fas fa-times"></i>Deny
                                            </button>
                                        </form>
                                        <form method="post" action="<?= site_url('customer/notifications/household-fingerprint/allow/' . (int) $item['id']) ?>" onclick="event.stopPropagation();">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-md text-xs font-semibold bg-emerald-100 text-emerald-700 hover:bg-emerald-200" onclick="event.stopPropagation();">
                                                <i class="fas fa-check"></i>Allow
                                            </button>
                                        </form>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="px-6 py-14 text-center text-slate-500">
                    <i class="fas fa-bell-slash text-3xl mb-3"></i>
                    <p class="font-semibold">No notifications yet</p>
                    <p class="text-sm mt-1">New updates will appear here automatically.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
