<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Door PIN - Vista Living</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-50 min-h-screen">
    <div class="max-w-5xl mx-auto px-4 py-8">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl md:text-3xl font-bold text-slate-800">
                <i class="fas fa-key text-blue-600 mr-2"></i>Door PIN
            </h1>
            <div class="flex items-center gap-2">
                <a href="<?= site_url('customer/notifications') ?>" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-slate-700 text-white hover:bg-slate-800 transition">
                    <i class="fas fa-bell"></i>Notifications
                </a>
                <a href="<?= site_url('customer/home') ?>" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700 transition">
                    <i class="fas fa-arrow-left"></i>Back to Home
                </a>
            </div>
        </div>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 text-emerald-800 px-4 py-3">
                <p class="font-semibold"><?= esc((string) session()->getFlashdata('success')) ?></p>
                <?php if (session()->getFlashdata('success_pin')): ?>
                    <p class="mt-1 text-sm">Your new PIN: <span class="font-bold"><?= esc((string) session()->getFlashdata('success_pin')) ?></span></p>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('warning')): ?>
            <div class="mb-4 rounded-lg border border-amber-200 bg-amber-50 text-amber-800 px-4 py-3">
                <p class="font-semibold"><?= esc((string) session()->getFlashdata('warning')) ?></p>
                <?php if (session()->getFlashdata('success_pin')): ?>
                    <p class="mt-1 text-sm">Your new PIN: <span class="font-bold"><?= esc((string) session()->getFlashdata('success_pin')) ?></span></p>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 text-red-800 px-4 py-3">
                <p class="font-semibold"><?= esc((string) session()->getFlashdata('error')) ?></p>
            </div>
        <?php endif; ?>

        <?php if (!empty($pinAccessLocked)): ?>
            <div class="mb-4 rounded-lg border border-amber-300 bg-amber-50 text-amber-900 px-4 py-3">
                <p class="font-semibold">PIN access is temporarily restricted after 3 failed attempts.</p>
                <p class="mt-1 text-sm">Try again in <span id="pin-lockout-countdown" class="font-bold"><?= esc((string) (($pinAccessLockRemainingSeconds ?? 0) > 0 ? $pinAccessLockRemainingSeconds . ' second(s)' : 'a moment')) ?></span>.</p>
                <?php if (!empty($pinAccessLockedUntil) && strtotime((string) $pinAccessLockedUntil) !== false): ?>
                    <p class="mt-1 text-xs text-amber-800">Restriction ends at <?= esc(date('M d, Y g:i A', strtotime((string) $pinAccessLockedUntil))) ?>.</p>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        
        <?php
            $pinBookings = is_array($pinBookings ?? null) ? $pinBookings : (!empty($booking) ? [$booking] : []);
            $selectedPinBookingId = (int) ($selectedPinBookingId ?? ($booking['id'] ?? 0));
        ?>
        
        <?php if (!empty($pinBookings)): ?>
            <div class="mb-6 rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                <div class="flex items-center justify-between flex-wrap gap-2 mb-3">
                    <h2 class="text-sm font-bold uppercase tracking-wide text-slate-700">Select Rented Pad</h2>
                    <p class="text-xs text-slate-500">Choose which pad PIN details to view.</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <?php foreach ($pinBookings as $pinBookingItem): ?>
                        <?php
                            $pinBookingItemId = (int) ($pinBookingItem['id'] ?? 0);
                            $pinBookingSelected = $pinBookingItemId > 0 && $pinBookingItemId === $selectedPinBookingId;
                            $pinBookingLink = site_url('customer/pin') . '?booking_id=' . $pinBookingItemId;
                        ?>
                        <a href="<?= $pinBookingLink ?>"
                           class="inline-flex items-center gap-2 rounded-lg border px-3 py-2 text-sm font-semibold transition <?= $pinBookingSelected ? 'border-blue-300 bg-blue-50 text-blue-700' : 'border-slate-200 bg-white text-slate-700 hover:border-blue-200 hover:bg-blue-50/50' ?>">
                            <i class="fas fa-home"></i>
                            <span>Pad <?= esc((string) ($pinBookingItem['pad_id'] ?? '-')) ?></span>
                            <span class="text-xs opacity-70">#<?= str_pad($pinBookingItemId, 6, '0', STR_PAD_LEFT) ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                <h2 class="text-xl font-bold text-slate-800 mb-4">Current PIN</h2>

                <?php if (!empty($booking)): ?>
                    <div class="space-y-3 text-sm">
                        <p><span class="text-slate-500">Pad:</span> <span class="font-semibold text-slate-800"><?= esc((string) ($booking['pad_id'] ?? '-')) ?></span></p>
                        <p><span class="text-slate-500">Tenant:</span> <span class="font-semibold text-slate-800"><?= esc((string) ($booking['tenant_name'] ?? '-')) ?></span></p>
                        <p>
                            <span class="text-slate-500">Fingerprint Access:</span>
                            <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold <?= !empty($fingerprintAccessEnabled) ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' ?>">
                                <i class="fas <?= !empty($fingerprintAccessEnabled) ? 'fa-check-circle' : 'fa-ban' ?> mr-1"></i>
                                <?= !empty($fingerprintAccessEnabled) ? 'Enabled' : 'Disabled' ?>
                            </span>
                        </p>
                        <p>
                            <span class="text-slate-500">Door PIN Access:</span>
                            <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold <?= !empty($pinDoorAccessEnabled) ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' ?>">
                                <i class="fas <?= !empty($pinDoorAccessEnabled) ? 'fa-check-circle' : 'fa-ban' ?> mr-1"></i>
                                <?= !empty($pinDoorAccessEnabled) ? 'Enabled' : 'Disabled' ?>
                            </span>
                        </p>
                        <?php if (!empty($accessDisabledReason)): ?>
                            <div class="rounded-lg border <?= !empty($isCompletedRentalAccessDisabled) ? 'border-red-200 bg-red-50 text-red-800' : 'border-amber-200 bg-amber-50 text-amber-800' ?> px-3 py-2 text-xs font-semibold">
                                <i class="fas <?= !empty($isCompletedRentalAccessDisabled) ? 'fa-lock' : 'fa-info-circle' ?> mr-1"></i>
                                <?= esc((string) $accessDisabledReason) ?>
                            </div>
                        <?php endif; ?>
                        <p>
                            <span class="text-slate-500">Fingerprints Registered:</span>
                            <span class="font-semibold text-slate-800">
                                <?php if ($fingerprintCapacityLimit !== null && (int) $fingerprintCapacityLimit > 0): ?>
                                    <?= esc((string) $fingerprintRegisteredCount) ?>/<?= esc((string) $fingerprintCapacityLimit) ?>
                                <?php else: ?>
                                    <?= esc((string) $fingerprintRegisteredCount) ?>
                                <?php endif; ?>
                            </span>
                            <?php if (!empty($fingerprintIsFull)): ?>
                                <span class="ml-2 inline-flex items-center rounded-full bg-amber-100 px-2 py-0.5 text-xs font-semibold text-amber-800">Full</span>
                            <?php elseif ($fingerprintCapacityLimit !== null && (int) $fingerprintCapacityLimit > 0): ?>
                                <span class="ml-2 text-xs text-slate-500">Available slots: <?= esc((string) max(0, ((int) $fingerprintCapacityLimit - (int) $fingerprintRegisteredCount))) ?></span>
                            <?php endif; ?>
                        </p>
                        <div>
                            <span class="text-slate-500">Household Fingerprint Names:</span>
                            <?php if (!empty($householdFingerprintNames)): ?>
                                <div class="mt-2 flex flex-wrap gap-2">
                                    <?php foreach ($householdFingerprintNames as $householdName): ?>
                                        <span class="inline-flex items-center rounded-full bg-blue-100 px-2.5 py-1 text-xs font-semibold text-blue-800">
                                            <i class="fas fa-user mr-1"></i><?= esc((string) $householdName) ?>
                                        </span>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <p class="mt-1 text-xs text-slate-500">No household fingerprint name yet.</p>
                            <?php endif; ?>
                        </div>
                        <div>
                            <span class="text-slate-500">Door PIN:</span>
                            <?php if (!empty($currentPin)): ?>
                                <div class="mt-1 flex items-center gap-3">
                                    <span id="door-pin-value" class="font-bold text-blue-700 text-lg tracking-wider">******</span>
                                    <button
                                        type="button"
                                        id="toggle-door-pin-btn"
                                        aria-label="Show PIN"
                                        title="Show PIN"
                                        class="inline-flex h-9 w-9 items-center justify-center rounded-md border border-blue-200 bg-blue-50 text-blue-700 hover:bg-blue-100 transition"
                                    >
                                        <i id="toggle-door-pin-icon" class="fas fa-eye"></i>
                                    </button>
                                </div>
                                <p id="door-pin-security-hint" class="mt-1 text-xs text-slate-500">For security, enter your account password to view your PIN.</p>
                            <?php else: ?>
                                <span class="font-semibold text-slate-600">No PIN yet</span>
                            <?php endif; ?>
                        </div>
                        <p><span class="text-slate-500">Last Updated:</span>
                            <span class="font-semibold text-slate-700">
                                <?= !empty($pinUpdatedAt) ? esc(date('M d, Y g:i A', strtotime((string) $pinUpdatedAt))) : 'N/A' ?>
                            </span>
                        </p>
                    </div>
                <?php else: ?>
                    <p class="text-slate-600">No active rental found yet.</p>
                <?php endif; ?>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                <h2 class="text-xl font-bold text-slate-800 mb-4">Change PIN</h2>
                <p class="text-sm text-slate-600 mb-4">Enter a new 4 to 6 digit PIN. This will replace your old PIN.</p>

                <?php $pinFormDisabled = !empty($pinAccessLocked) || !empty($isCompletedRentalAccessDisabled); ?>

                <?php if (!empty($isCompletedRentalAccessDisabled)): ?>
                    <div class="mb-4 rounded-lg border border-red-200 bg-red-50 text-red-800 px-4 py-3 text-sm">
                        <p class="font-semibold"><i class="fas fa-lock mr-1"></i>PIN update is disabled.</p>
                        <p class="mt-1">Your rental contract is completed. Fingerprint and PIN will be enabled again once your new rental becomes active.</p>
                    </div>
                <?php endif; ?>

                <form id="change-pin-form" method="post" action="<?= site_url('customer/pin/change') ?>" class="space-y-4">
                    <?= csrf_field() ?>
                    <?php if ($selectedPinBookingId > 0): ?>
                        <input type="hidden" name="booking_id" value="<?= esc((string) $selectedPinBookingId) ?>">
                    <?php endif; ?>
                    <div>
                        <label for="old_pin" class="block text-sm font-semibold text-slate-700 mb-1">Old PIN</label>
                        <input
                            type="password"
                            id="old_pin"
                            name="old_pin"
                            inputmode="numeric"
                            pattern="[0-9]{4,6}"
                            minlength="4"
                            maxlength="6"
                            required
                            <?= $pinFormDisabled ? 'disabled' : '' ?>
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="Old PIN"
                        >
                    </div>
                    <div>
                        <label for="new_pin" class="block text-sm font-semibold text-slate-700 mb-1">New PIN</label>
                        <input
                            type="password"
                            id="new_pin"
                            name="new_pin"
                            inputmode="numeric"
                            pattern="[0-9]{4,6}"
                            minlength="4"
                            maxlength="6"
                            required
                            <?= $pinFormDisabled ? 'disabled' : '' ?>
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="Enter 4 to 6 digits"
                        >
                    </div>

                    <div>
                        <label for="confirm_pin" class="block text-sm font-semibold text-slate-700 mb-1">Confirm New PIN</label>
                        <input
                            type="password"
                            id="confirm_pin"
                            inputmode="numeric"
                            pattern="[0-9]{4,6}"
                            minlength="4"
                            maxlength="6"
                            required
                            <?= $pinFormDisabled ? 'disabled' : '' ?>
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="Re-enter your new PIN"
                        >
                    </div>

                    <button type="submit" <?= $pinFormDisabled ? 'disabled' : '' ?> class="w-full inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 hover:bg-blue-700 disabled:bg-slate-400 disabled:cursor-not-allowed text-white font-semibold px-4 py-2 transition">
                        <i class="fas fa-save"></i>Save New PIN
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div id="pin-password-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 px-4" role="dialog" aria-modal="true" aria-labelledby="pin-password-modal-title">
        <div class="w-full max-w-md rounded-xl border border-slate-200 bg-white shadow-xl">
            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                <h3 id="pin-password-modal-title" class="text-lg font-bold text-slate-800">Verify Account Password</h3>
                <button type="button" id="close-pin-password-modal" class="text-slate-500 hover:text-slate-700 transition" aria-label="Close password modal">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="pin-password-form" class="px-5 py-4 space-y-4" novalidate>
                <?= csrf_field() ?>
                <?php if ($selectedPinBookingId > 0): ?>
                    <input type="hidden" name="booking_id" value="<?= esc((string) $selectedPinBookingId) ?>">
                <?php endif; ?>
                <p class="text-sm text-slate-600">Enter your account password to reveal your Door PIN.</p>
                <div>
                    <label for="pin_account_password" class="block text-sm font-semibold text-slate-700 mb-1">Account Password</label>
                    <div class="relative">
                        <input
                            type="password"
                            id="pin_account_password"
                            name="account_password"
                            required
                            autocomplete="current-password"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 pr-11 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="Enter your password"
                        >
                        <button
                            type="button"
                            id="toggle-pin-password-visibility"
                            class="absolute inset-y-0 right-0 px-3 text-slate-500 hover:text-slate-700 transition"
                            aria-label="Toggle password visibility"
                        >
                            <i id="toggle-pin-password-icon" class="fas fa-eye"></i>
                        </button>
                    </div>
                    <p id="pin-password-error" class="mt-1 hidden text-xs font-semibold text-red-600"></p>
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" id="pin-password-cancel" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100 transition">Cancel</button>
                    <button type="submit" id="pin-password-submit" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700 transition">Reveal PIN</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        (function () {
            const verifyPasswordUrl = <?= json_encode(site_url('customer/pin/verify-password')) ?>;

            const changePinForm = document.getElementById('change-pin-form');
            const countdownElement = document.getElementById('pin-lockout-countdown');
            const oldPinInput = document.getElementById('old_pin');
            const newPinInput = document.getElementById('new_pin');
            const confirmPinInput = document.getElementById('confirm_pin');

            const doorPinValue = document.getElementById('door-pin-value');
            const toggleDoorPinButton = document.getElementById('toggle-door-pin-btn');
            const toggleDoorPinIcon = document.getElementById('toggle-door-pin-icon');
            const doorPinSecurityHint = document.getElementById('door-pin-security-hint');

            const pinPasswordModal = document.getElementById('pin-password-modal');
            const pinPasswordForm = document.getElementById('pin-password-form');
            const closePinPasswordModalButton = document.getElementById('close-pin-password-modal');
            const pinPasswordCancelButton = document.getElementById('pin-password-cancel');
            const pinPasswordInput = document.getElementById('pin_account_password');
            const pinPasswordError = document.getElementById('pin-password-error');
            const pinPasswordSubmitButton = document.getElementById('pin-password-submit');
            const togglePinPasswordVisibilityButton = document.getElementById('toggle-pin-password-visibility');
            const togglePinPasswordIcon = document.getElementById('toggle-pin-password-icon');

            let isLocked = <?= !empty($pinAccessLocked) ? 'true' : 'false' ?>;
            let remainingSeconds = <?= (int) ($pinAccessLockRemainingSeconds ?? 0) ?>;
            let isDoorPinVisible = false;

            function setDoorPinHidden() {
                if (!doorPinValue || !toggleDoorPinIcon) {
                    return;
                }

                isDoorPinVisible = false;
                doorPinValue.textContent = '******';
                toggleDoorPinIcon.classList.remove('fa-eye-slash');
                toggleDoorPinIcon.classList.add('fa-eye');

                if (toggleDoorPinButton) {
                    toggleDoorPinButton.setAttribute('aria-label', 'Show PIN');
                    toggleDoorPinButton.setAttribute('title', 'Show PIN');
                }

                if (doorPinSecurityHint) {
                    doorPinSecurityHint.textContent = 'For security, enter your account password to view your PIN.';
                }
            }

            function setDoorPinVisible(pinValue) {
                if (!doorPinValue || !toggleDoorPinIcon) {
                    return;
                }

                isDoorPinVisible = true;
                doorPinValue.textContent = String(pinValue || '').trim();
                toggleDoorPinIcon.classList.remove('fa-eye');
                toggleDoorPinIcon.classList.add('fa-eye-slash');

                if (toggleDoorPinButton) {
                    toggleDoorPinButton.setAttribute('aria-label', 'Hide PIN');
                    toggleDoorPinButton.setAttribute('title', 'Hide PIN');
                }

                if (doorPinSecurityHint) {
                    doorPinSecurityHint.textContent = 'PIN is visible. Click Hide PIN to conceal it again.';
                }
            }

            function showPinPasswordError(message) {
                if (!pinPasswordError) {
                    return;
                }

                pinPasswordError.textContent = message;
                pinPasswordError.classList.remove('hidden');
            }

            function clearPinPasswordError() {
                if (!pinPasswordError) {
                    return;
                }

                pinPasswordError.textContent = '';
                pinPasswordError.classList.add('hidden');
            }

            function updatePinPasswordCsrfToken(payload) {
                if (!pinPasswordForm || !payload || !payload.csrf) {
                    return;
                }

                const tokenName = String(payload.csrf.tokenName || '');
                const tokenHash = String(payload.csrf.hash || '');
                if (tokenName === '' || tokenHash === '') {
                    return;
                }

                let tokenInput = pinPasswordForm.querySelector('input[type="hidden"]');
                if (!tokenInput) {
                    tokenInput = document.createElement('input');
                    tokenInput.type = 'hidden';
                    pinPasswordForm.appendChild(tokenInput);
                }

                tokenInput.name = tokenName;
                tokenInput.value = tokenHash;
            }

            function openPinPasswordModal() {
                if (!pinPasswordModal) {
                    return;
                }

                clearPinPasswordError();

                if (pinPasswordInput) {
                    pinPasswordInput.value = '';
                    pinPasswordInput.type = 'password';
                }

                if (togglePinPasswordIcon) {
                    togglePinPasswordIcon.classList.remove('fa-eye-slash');
                    togglePinPasswordIcon.classList.add('fa-eye');
                }

                pinPasswordModal.classList.remove('hidden');
                pinPasswordModal.classList.add('flex');

                window.setTimeout(function () {
                    if (pinPasswordInput) {
                        pinPasswordInput.focus();
                    }
                }, 30);
            }

            function closePinPasswordModal() {
                if (!pinPasswordModal) {
                    return;
                }

                pinPasswordModal.classList.add('hidden');
                pinPasswordModal.classList.remove('flex');
                clearPinPasswordError();

                if (pinPasswordInput) {
                    pinPasswordInput.value = '';
                    pinPasswordInput.type = 'password';
                }

                if (togglePinPasswordIcon) {
                    togglePinPasswordIcon.classList.remove('fa-eye-slash');
                    togglePinPasswordIcon.classList.add('fa-eye');
                }
            }

            async function requestDoorPinReveal(accountPassword) {
                if (!pinPasswordForm) {
                    throw new Error('Password form is unavailable.');
                }

                const requestData = new FormData();
                const hiddenInputs = pinPasswordForm.querySelectorAll('input[type="hidden"]');
                hiddenInputs.forEach(function (hiddenInput) {
                    if (hiddenInput.name) {
                        requestData.append(hiddenInput.name, hiddenInput.value);
                    }
                });

                requestData.append('account_password', accountPassword);

                const response = await fetch(verifyPasswordUrl, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: requestData
                });

                let payload = {};
                try {
                    payload = await response.json();
                } catch (error) {
                    payload = {};
                }

                updatePinPasswordCsrfToken(payload);

                if (!response.ok || !payload.success) {
                    throw new Error(payload.message || 'Unable to verify your password.');
                }

                const revealedPin = String(payload.pin || '').trim();
                if (revealedPin === '') {
                    throw new Error('No PIN assigned yet.');
                }

                setDoorPinVisible(revealedPin);
            }

            if (toggleDoorPinButton && doorPinValue) {
                setDoorPinHidden();

                toggleDoorPinButton.addEventListener('click', function () {
                    if (isDoorPinVisible) {
                        setDoorPinHidden();
                        return;
                    }

                    openPinPasswordModal();
                });
            }

            if (togglePinPasswordVisibilityButton && pinPasswordInput) {
                togglePinPasswordVisibilityButton.addEventListener('click', function () {
                    const showingPlainText = pinPasswordInput.type === 'text';
                    pinPasswordInput.type = showingPlainText ? 'password' : 'text';

                    if (togglePinPasswordIcon) {
                        togglePinPasswordIcon.classList.toggle('fa-eye', showingPlainText);
                        togglePinPasswordIcon.classList.toggle('fa-eye-slash', !showingPlainText);
                    }
                });
            }

            if (closePinPasswordModalButton) {
                closePinPasswordModalButton.addEventListener('click', closePinPasswordModal);
            }

            if (pinPasswordCancelButton) {
                pinPasswordCancelButton.addEventListener('click', closePinPasswordModal);
            }

            if (pinPasswordModal) {
                pinPasswordModal.addEventListener('click', function (event) {
                    if (event.target === pinPasswordModal) {
                        closePinPasswordModal();
                    }
                });
            }

            if (pinPasswordForm && pinPasswordSubmitButton && pinPasswordInput) {
                pinPasswordForm.addEventListener('submit', async function (event) {
                    event.preventDefault();
                    clearPinPasswordError();

                    const passwordValue = pinPasswordInput.value.trim();
                    if (passwordValue === '') {
                        showPinPasswordError('Please enter your account password.');
                        pinPasswordInput.focus();
                        return;
                    }

                    const originalButtonText = pinPasswordSubmitButton.textContent;
                    pinPasswordSubmitButton.disabled = true;
                    pinPasswordSubmitButton.textContent = 'Verifying...';

                    try {
                        await requestDoorPinReveal(passwordValue);
                        closePinPasswordModal();
                    } catch (error) {
                        showPinPasswordError(error instanceof Error ? error.message : 'Unable to verify your password.');
                    } finally {
                        pinPasswordSubmitButton.disabled = false;
                        pinPasswordSubmitButton.textContent = originalButtonText;
                    }
                });
            }

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape' && pinPasswordModal && !pinPasswordModal.classList.contains('hidden')) {
                    closePinPasswordModal();
                }
            });

            function unlockFormControls() {
                if (!changePinForm) {
                    return;
                }

                const disabledControls = changePinForm.querySelectorAll('input[disabled], button[disabled]');
                disabledControls.forEach(function (control) {
                    control.removeAttribute('disabled');
                });
            }

            function formatRemaining(seconds) {
                const safeSeconds = Math.max(0, Number(seconds) || 0);
                const minutes = Math.floor(safeSeconds / 60);
                const remainder = safeSeconds % 60;

                if (minutes > 0 && remainder > 0) {
                    return minutes + ' minute(s) and ' + remainder + ' second(s)';
                }

                if (minutes > 0) {
                    return minutes + ' minute(s)';
                }

                return Math.max(1, remainder) + ' second(s)';
            }

            function startLockCountdown() {
                if (!isLocked || !countdownElement) {
                    return;
                }

                countdownElement.textContent = formatRemaining(remainingSeconds);

                const timer = window.setInterval(function () {
                    remainingSeconds = Math.max(0, remainingSeconds - 1);
                    countdownElement.textContent = formatRemaining(remainingSeconds);

                    if (remainingSeconds <= 0) {
                        window.clearInterval(timer);
                        isLocked = false;
                        unlockFormControls();
                        countdownElement.textContent = 'Restriction expired. You can continue now.';
                    }
                }, 1000);
            }

            startLockCountdown();

            if (changePinForm) {
                changePinForm.addEventListener('submit', function (event) {
                    if (isLocked) {
                        event.preventDefault();
                        alert('PIN access is temporarily restricted. Please wait for the countdown to finish.');
                        return;
                    }

                    const oldPinValue = oldPinInput ? oldPinInput.value.trim() : '';
                    const pinValue = newPinInput ? newPinInput.value.trim() : '';
                    const confirmValue = confirmPinInput ? confirmPinInput.value.trim() : '';

                    if (!/^\d{4,6}$/.test(pinValue)) {
                        event.preventDefault();
                        alert('PIN must be 4 to 6 digits.');
                        return;
                    }

                    if (pinValue !== confirmValue) {
                        event.preventDefault();
                        alert('PIN confirmation does not match.');
                        return;
                    }

                    if (oldPinValue !== '' && oldPinValue === pinValue) {
                        event.preventDefault();
                        alert('New PIN should not match the old PIN.');
                    }
                });
            }
        })();
    </script>
</body>
</html>
