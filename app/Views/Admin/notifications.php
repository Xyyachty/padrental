<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Notifications - Vista Living</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-50 min-h-screen">
    <div class="max-w-6xl mx-auto px-4 py-8">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl md:text-3xl font-bold text-slate-800">
                <i class="fas fa-bell text-blue-600 mr-2"></i>Admin Notifications
            </h1>
            <a href="<?= base_url('admin/dashboard') ?>" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700 transition">
                <i class="fas fa-arrow-left"></i>Back to Dashboard
            </a>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 bg-slate-50">
                <p class="text-sm text-slate-600">Latest tenant activity and system updates for admin review.</p>
            </div>

            <?php if (!empty($notifications)): ?>
                <div class="divide-y divide-slate-100">
                    <?php foreach ($notifications as $item): ?>
                        <?php
                            $rawType = strtolower((string)($item['type'] ?? 'info'));
                            $type = $rawType === 'warning' ? 'pending' : $rawType;
                            $typeClass = match ($type) {
                                'needs_action' => 'bg-orange-100 text-orange-700',
                                'pending' => 'bg-amber-100 text-amber-700',
                                'success' => 'bg-emerald-100 text-emerald-700',
                                'danger' => 'bg-red-100 text-red-700',
                                default => 'bg-blue-100 text-blue-700',
                            };
                            $typeLabel = match ($type) {
                                'needs_action' => 'Needs Action - Verify Payment',
                                'pending' => 'Pending - Awaiting Approval',
                                'success' => 'Success',
                                'danger' => 'Alert',
                                default => 'Info',
                            };
                        ?>
                        <div class="px-6 py-4 flex items-start justify-between gap-4">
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
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="px-6 py-14 text-center text-slate-500">
                    <i class="fas fa-check-circle text-3xl mb-3"></i>
                    <p class="font-semibold">No notifications</p>
                    <p class="text-sm mt-1">Everything is up to date.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
