<?php
$realtimeNotificationEndpoint = site_url('customer/notifications/live-summary');
?>
<script>
(function () {
    if (window.__customerRealtimeNotificationsInitialized) {
        return;
    }
    window.__customerRealtimeNotificationsInitialized = true;

    const endpointUrl = <?= json_encode($realtimeNotificationEndpoint, JSON_UNESCAPED_SLASHES) ?>;
    const pollingIntervalMs = 8000;

    let pollTimer = null;
    let isFetching = false;
    let lastUnreadCount = null;

    function escapeHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/\"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function formatNotificationDate(rawDate) {
        if (!rawDate) {
            return 'N/A';
        }

        const normalized = String(rawDate).replace(' ', 'T');
        const dateObject = new Date(normalized);

        if (Number.isNaN(dateObject.getTime())) {
            return escapeHtml(String(rawDate));
        }

        return dateObject.toLocaleString(undefined, {
            month: 'short',
            day: '2-digit',
            year: 'numeric',
            hour: 'numeric',
            minute: '2-digit',
        });
    }

    function getTitleClassByType(type) {
        const normalizedType = String(type || 'info').toLowerCase();

        if (normalizedType === 'danger') {
            return 'text-red-600';
        }
        if (normalizedType === 'warning') {
            return 'text-amber-600';
        }
        if (normalizedType === 'success') {
            return 'text-green-600';
        }

        return 'text-steel-blue';
    }

    function getNotificationElements() {
        const dropdown = document.getElementById('notificationDropdown');
        const trigger = document.querySelector('a[onclick*="notificationDropdown"]');

        if (!dropdown || !trigger) {
            return null;
        }

        return { dropdown, trigger };
    }

    function renderBadge(trigger, unreadCount) {
        let badge = trigger.querySelector('span');

        if (unreadCount > 0) {
            if (!badge) {
                badge = document.createElement('span');
                badge.className = 'absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-5 min-w-[20px] px-1 flex items-center justify-center';
                trigger.appendChild(badge);
            }

            badge.textContent = String(Math.min(unreadCount, 99));
            return;
        }

        if (badge) {
            badge.remove();
        }
    }

    function buildCsrfInput(tokenName, hash) {
        if (!tokenName || !hash) {
            return '';
        }

        return '<input type="hidden" name="' + escapeHtml(tokenName) + '" value="' + escapeHtml(hash) + '">';
    }

    function renderDropdown(dropdown, payload) {
        const unreadCount = Number(payload.notificationCount || 0);
        const notifications = Array.isArray(payload.notifications) ? payload.notifications.slice(0, 8) : [];
        const urls = payload.urls || {};
        const csrfData = payload.csrf || {};
        const csrfInput = buildCsrfInput(csrfData.tokenName, csrfData.hash);

        const markAllSection = unreadCount > 0
            ? '<form method="post" action="' + escapeHtml(urls.markAllRead || '#') + '" onclick="event.stopPropagation();">' +
                csrfInput +
                '<button type="submit" class="text-xs text-aqua hover:underline font-semibold">Mark all as read</button>' +
              '</form>'
            : '';

        const rows = notifications.length > 0
            ? notifications.map(function (item) {
                const itemId = Number(item.id || 0);
                const isRead = Boolean(item.is_read);
                const titleClass = getTitleClassByType(item.type);
                const rowClass = isRead ? 'bg-white' : 'bg-slate-50';
                const openUrl = itemId > 0
                    ? (String(urls.open || '').replace(/\/$/, '') + '/' + encodeURIComponent(String(itemId)))
                    : String(urls.allNotifications || '#');

                const markReadForm = (!isRead && itemId > 0)
                    ? '<form method="post" action="' + escapeHtml(String(urls.markRead || '').replace(/\/$/, '') + '/' + encodeURIComponent(String(itemId))) + '" class="mt-2" onclick="event.stopPropagation();">' +
                        csrfInput +
                        '<button type="submit" class="text-xs text-aqua hover:underline font-semibold">Mark as read</button>' +
                      '</form>'
                    : '';

                return '<div class="p-4 border-b border-gray-100 ' + rowClass + '">' +
                    '<a href="' + escapeHtml(openUrl) + '" class="block hover:bg-frozen-lake rounded-md px-2 py-1 -mx-2 -my-1 cursor-pointer">' +
                        '<p class="text-sm font-medium ' + titleClass + '">' + escapeHtml(item.title || 'Notification') + '</p>' +
                        '<p class="text-xs text-gray-500 mt-1">' + escapeHtml(item.message || '') + '</p>' +
                        '<p class="text-xs text-aqua mt-1">' + escapeHtml(formatNotificationDate(item.date)) + '</p>' +
                    '</a>' +
                    markReadForm +
                '</div>';
            }).join('')
            : '<div class="p-4 text-center text-gray-500 text-sm"><i class="fas fa-bell-slash mr-1"></i>No notifications yet.</div>';

        dropdown.innerHTML = '' +
            '<div class="p-4 border-b border-gray-200 flex items-center justify-between gap-2">' +
                '<h3 class="font-semibold text-steel-blue">Notifications</h3>' +
                markAllSection +
            '</div>' +
            '<div class="max-h-80 overflow-y-auto">' +
                rows +
            '</div>' +
            '<div class="p-3 text-center border-t border-gray-200">' +
                '<a href="' + escapeHtml(urls.allNotifications || '#') + '" class="text-sm text-aqua hover:underline">View all notifications</a>' +
            '</div>';
    }

    function emphasizeBellIfNeeded(trigger, unreadCount) {
        if (lastUnreadCount !== null && unreadCount > lastUnreadCount) {
            const icon = trigger.querySelector('i');
            if (icon) {
                icon.classList.add('animate-pulse');
                window.setTimeout(function () {
                    icon.classList.remove('animate-pulse');
                }, 1600);
            }
        }

        lastUnreadCount = unreadCount;
    }

    function applyPayload(payload) {
        const elements = getNotificationElements();
        if (!elements) {
            return;
        }

        const unreadCount = Number(payload.notificationCount || 0);
        renderBadge(elements.trigger, unreadCount);
        renderDropdown(elements.dropdown, payload);
        emphasizeBellIfNeeded(elements.trigger, unreadCount);
    }

    function stopPolling() {
        if (pollTimer !== null) {
            window.clearInterval(pollTimer);
            pollTimer = null;
        }
    }

    async function fetchAndApplyRealtimeNotifications() {
        if (isFetching) {
            return;
        }

        isFetching = true;

        try {
            const response = await fetch(endpointUrl, {
                method: 'GET',
                credentials: 'same-origin',
                cache: 'no-store',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            if (!response.ok) {
                if (response.status === 401 || response.status === 403) {
                    stopPolling();
                }
                return;
            }

            const payload = await response.json();
            if (!payload || payload.status !== 'ok') {
                return;
            }

            applyPayload(payload);
        } catch (error) {
            // Intentionally silent to avoid interrupting the user for transient polling issues.
        } finally {
            isFetching = false;
        }
    }

    function startPolling() {
        const elements = getNotificationElements();
        if (!elements) {
            return;
        }

        fetchAndApplyRealtimeNotifications();

        pollTimer = window.setInterval(function () {
            if (document.visibilityState === 'visible') {
                fetchAndApplyRealtimeNotifications();
            }
        }, pollingIntervalMs);

        document.addEventListener('visibilitychange', function () {
            if (document.visibilityState === 'visible') {
                fetchAndApplyRealtimeNotifications();
            }
        });

        window.addEventListener('beforeunload', stopPolling);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', startPolling);
        return;
    }

    startPolling();
})();
</script>
