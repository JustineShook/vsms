// js/dashboard.js — Mechanic Dashboard

// ── Helpers ───────────────────────────────────────────────────────────────────

function showToast(message, type = 'info') {
    const container = document.getElementById('toastContainer');
    if (!container) return;

    const icons = { success: '✓', error: '✗', info: 'ℹ' };
    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    toast.innerHTML = `<span>${icons[type] || 'ℹ'}</span><span>${message}</span>`;
    container.appendChild(toast);

    setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transform = 'translateX(20px)';
        toast.style.transition = 'all .3s ease';
        setTimeout(() => toast.remove(), 300);
    }, 3500);
}

// Resolve ajax base path (works from both / and /pages/)
function ajaxPath(file) {
    const inPages = window.location.pathname.includes('/pages/');
    return inPages ? `../ajax/${file}` : `ajax/${file}`;
}

// ── Booking Status Updates ─────────────────────────────────────────────────────

function updateBookingStatus(bookingId, newStatus) {
    const confirmMessages = {
        accepted:    'Accept this booking request?',
        on_the_way:  'Mark yourself as on the way?',
        arrived:     'Confirm you have arrived?',
        in_progress: 'Start the service now?',
        completed:   'Mark this service as completed?',
        cancelled:   'Cancel this booking?',
    };

    const msg = confirmMessages[newStatus] || `Update status to "${newStatus}"?`;
    if (!confirm(msg)) return;

    fetch(ajaxPath('update_booking_status.php'), {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ booking_id: bookingId, status: newStatus }),
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            showToast('Status updated!', 'success');
            setTimeout(() => location.reload(), 1000);
        } else {
            showToast(data.message || 'Failed to update status.', 'error');
        }
    })
    .catch(() => showToast('Network error. Please try again.', 'error'));
}

// ── Availability Toggle ────────────────────────────────────────────────────────

document.addEventListener('DOMContentLoaded', function () {

    const toggleBtn  = document.getElementById('availToggle');
    const toggleDot  = document.getElementById('toggleDot');
    const toggleLabel= document.getElementById('toggleLabel');
    const sidebarDot = document.querySelector('.availability-dot');

    if (toggleBtn) {
        toggleBtn.addEventListener('click', function () {
            const current    = this.dataset.status;
            const newStatus  = current === 'online' ? 'offline' : 'online';

            fetch(ajaxPath('toggle_availability.php'), {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ status: newStatus }),
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    toggleBtn.dataset.status = newStatus;
                    const isOnline = newStatus === 'online';

                    toggleDot.classList.toggle('online', isOnline);
                    toggleLabel.textContent = isOnline ? 'Online' : 'Go Online';

                    if (sidebarDot) {
                        sidebarDot.classList.toggle('online', isOnline);
                        sidebarDot.textContent = isOnline ? 'Online' : 'Offline';
                    }

                    showToast(`You are now ${newStatus}`, isOnline ? 'success' : 'info');
                }
            })
            .catch(() => showToast('Failed to update availability.', 'error'));
        });
    }

    // ── Notifications ─────────────────────────────────────────────────────────

    const notifBtn      = document.getElementById('notifBtn');
    const notifDropdown = document.getElementById('notifDropdown');
    const notifList     = document.getElementById('notifList');
    const notifBadge    = document.getElementById('notifBadge');
    const markAllBtn    = document.getElementById('markAllRead');

    function loadNotifications() {
        fetch(ajaxPath('get_notifications.php'))
        .then(r => r.json())
        .then(data => {
            if (!data.success) return;

            if (notifBadge) {
                notifBadge.textContent = data.unread_count;
                notifBadge.style.display = data.unread_count > 0 ? 'flex' : 'none';
            }

            if (data.notifications.length === 0) {
                notifList.innerHTML = '<div class="notif-empty">All caught up! No notifications.</div>';
                return;
            }

            const typeIcons = {
                service: '🔧',
                general: '📢',
                default: '🔔',
            };

            notifList.innerHTML = data.notifications.map(n => `
                <div class="notif-item ${n.is_read == 0 ? 'unread' : ''}"
                     data-id="${n.id}"
                     onclick="markRead(${n.id})">
                    <div class="notif-icon">${typeIcons[n.type] || typeIcons.default}</div>
                    <div>
                        <div class="notif-text">${n.message}</div>
                        <div class="notif-time">${n.created_at}</div>
                    </div>
                </div>
            `).join('');
        });
    }

    if (notifBtn) {
        notifBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            notifDropdown.classList.toggle('open');
            if (notifDropdown.classList.contains('open')) {
                loadNotifications();
            }
        });

        document.addEventListener('click', function (e) {
            if (!notifDropdown.contains(e.target) && e.target !== notifBtn) {
                notifDropdown.classList.remove('open');
            }
        });
    }

    if (markAllBtn) {
        markAllBtn.addEventListener('click', function () {
            fetch(ajaxPath('mark_notification_read.php'), {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ mark_all_read: true }),
            })
            .then(() => {
                loadNotifications();
                showToast('All notifications marked as read.', 'success');
            });
        });
    }

    // Auto-poll every 30 seconds
    setInterval(() => {
        fetch(ajaxPath('get_notifications.php'))
        .then(r => r.json())
        .then(data => {
            if (data.success && notifBadge) {
                notifBadge.textContent = data.unread_count;
                notifBadge.style.display = data.unread_count > 0 ? 'flex' : 'none';
            }
        });
    }, 30000);
});

// Mark single notification read
function markRead(id) {
    fetch((window.location.pathname.includes('/pages/') ? '../' : '') + 'ajax/mark_notification_read.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ notification_id: id }),
    }).then(() => {
        const el = document.querySelector(`.notif-item[data-id="${id}"]`);
        if (el) el.classList.remove('unread');
    });
}

// Get pending requests
fetch('ajax/mechanic_emergency.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ action: 'get_pending' })
});

// Accept a request
fetch('ajax/mechanic_emergency.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ action: 'accept', request_id: 35, final_cost: 1500 })
});

// Update status
fetch('ajax/mechanic_emergency.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ action: 'update_status', booking_id: 65, status: 'on_the_way' })
});