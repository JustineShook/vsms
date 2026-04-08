// js/dashboard.js — Customer Dashboard

const inPages = window.location.pathname.includes('/pages/');
const ajaxBase = inPages ? '../ajax/' : 'ajax/';

// ── Toast ────────────────────────────────────────────────────────────────────
function showToast(msg, type = 'info') {
    const stack = document.getElementById('toastStack');
    if (!stack) return;
    const icons = { success: '✓', error: '✗', warn: '!' , info: 'ℹ' };
    const t = document.createElement('div');
    t.className = `toast ${type}`;
    t.innerHTML = `<span style="font-weight:700;">${icons[type]||'ℹ'}</span><span>${msg}</span>`;
    stack.appendChild(t);
    setTimeout(() => {
        t.style.transition = 'all .3s';
        t.style.opacity = '0'; t.style.transform = 'translateX(20px)';
        setTimeout(() => t.remove(), 300);
    }, 3800);
}

// ── Booking modal ────────────────────────────────────────────────────────────
function openBookingModal(serviceType) {
    document.getElementById('bServiceType').value = serviceType;
    document.getElementById('bookingModalTitle').textContent = `Book — ${serviceType}`;
    document.getElementById('bookingOverlay').classList.add('open');
}

function closeBookingModal() { document.getElementById('bookingOverlay').classList.remove('open'); }

document.getElementById('closeBookingBtn')?.addEventListener('click', closeBookingModal);
document.getElementById('closeBookingBtn2')?.addEventListener('click', closeBookingModal);

document.getElementById('submitBooking')?.addEventListener('click', async function () {
    const btn = this;
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Booking…';

    const payload = {
        service_type: document.getElementById('bServiceType').value,
        vehicle_id:   document.getElementById('bVehicle').value,
        service_date: document.getElementById('bDate').value || null,
        description:  document.getElementById('bDescription').value,
    };

    try {
        const r = await fetch(ajaxBase + 'submit_booking.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload),
        });
        const d = await r.json();

        if (d.success) {
            closeBookingModal();
            showToast('Booking submitted! We\'ll find you a mechanic.', 'success');
            setTimeout(() => location.reload(), 1500);
        } else {
            showToast(d.message || 'Failed to submit booking.', 'error');
        }
    } catch { showToast('Network error. Try again.', 'error'); }
    finally {
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-calendar-check"></i> Confirm Booking';
    }
});

// Close booking overlay on outside click
document.getElementById('bookingOverlay')?.addEventListener('click', function(e) {
    if (e.target === this) closeBookingModal();
});

// ── Emergency modal ──────────────────────────────────────────────────────────
let eMap, eMarker;

function openEmergencyModal() {
    document.getElementById('emergencyOverlay').classList.add('open');
    document.body.style.overflow = 'hidden';
    setTimeout(initEmergencyMap, 150);
}

function closeEmergencyModal() {
    document.getElementById('emergencyOverlay').classList.remove('open');
    document.body.style.overflow = '';
}

document.getElementById('openEmergencyBtn')?.addEventListener('click', openEmergencyModal);
document.getElementById('closeEmergencyBtn')?.addEventListener('click', closeEmergencyModal);
document.getElementById('closeEmergencyBtn2')?.addEventListener('click', closeEmergencyModal);

document.getElementById('emergencyOverlay')?.addEventListener('click', function(e) {
    if (e.target === this) closeEmergencyModal();
});

function initEmergencyMap() {
    if (eMap) { eMap.invalidateSize(); return; }

    eMap = L.map('eMap').setView([14.5995, 120.9842], 13);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19, attribution: '© OpenStreetMap'
    }).addTo(eMap);

    eMap.on('click', function(ev) {
        const { lat, lng } = ev.latlng;
        placeMarker(lat, lng);
    });

    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(pos => {
            const { latitude: lat, longitude: lng } = pos.coords;
            eMap.setView([lat, lng], 16);
            placeMarker(lat, lng);
        });
    }
}

function placeMarker(lat, lng) {
    if (eMarker) eMarker.setLatLng([lat, lng]);
    else eMarker = L.marker([lat, lng]).addTo(eMap);
    document.getElementById('eLat').value = lat.toFixed(6);
    document.getElementById('eLng').value = lng.toFixed(6);
}

document.getElementById('submitEmergency')?.addEventListener('click', async function () {
    const lat   = document.getElementById('eLat').value;
    const lng   = document.getElementById('eLng').value;
    const issue = document.querySelector('#emergencyForm textarea[name="issue_description"]')?.value.trim();

    if (!lat || !lng) { showToast('Please set your location on the map.', 'warn'); return; }
    if (!issue)       { showToast('Please describe the issue.', 'warn'); return; }

    this.disabled = true;
    this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending…';

    try {
        const r = await fetch(ajaxBase + 'submit_emergency.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ latitude: lat, longitude: lng, issue_description: issue }),
        });
        const d = await r.json();
        if (d.success) {
            closeEmergencyModal();
            showToast('Emergency request sent! Help is on the way.', 'success');
        } else {
            showToast(d.message || 'Failed to send request.', 'error');
        }
    } catch { showToast('Network error.', 'error'); }
    finally {
        this.disabled = false;
        this.innerHTML = '<i class="fas fa-paper-plane"></i> Send Request';
    }
});

// ── Rating modal ─────────────────────────────────────────────────────────────
let selectedStar = 0;

function openRatingModal(bookingId, mechanicId, serviceType) {
    document.getElementById('rBookingId').value  = bookingId;
    document.getElementById('rMechanicId').value = mechanicId;
    document.getElementById('rServiceInfo').textContent = `How was your "${serviceType}" experience?`;
    selectedStar = 0;
    resetStars();
    document.getElementById('rReviewText').value = '';
    document.getElementById('ratingOverlay').classList.add('open');
}

function hoverStars(val) {
    document.querySelectorAll('.star-btn').forEach((b, i) => {
        b.style.color = i < val ? '#f59e0b' : '#d1d5db';
        b.style.transform = i < val ? 'scale(1.15)' : 'scale(1)';
    });
}

function resetStars() {
    document.querySelectorAll('.star-btn').forEach((b, i) => {
        b.style.color = i < selectedStar ? '#f59e0b' : '#d1d5db';
        b.style.transform = i < selectedStar ? 'scale(1.1)' : 'scale(1)';
    });
}

function selectStar(val) {
    selectedStar = val;
    resetStars();
}

document.getElementById('closeRatingBtn')?.addEventListener('click',  () => document.getElementById('ratingOverlay').classList.remove('open'));
document.getElementById('closeRatingBtn2')?.addEventListener('click', () => document.getElementById('ratingOverlay').classList.remove('open'));

document.getElementById('submitRating')?.addEventListener('click', async function () {
    if (!selectedStar) { showToast('Please select a star rating.', 'warn'); return; }

    this.disabled = true;

    try {
        const r = await fetch(ajaxBase + 'submit_rating.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                booking_id:  document.getElementById('rBookingId').value,
                mechanic_id: document.getElementById('rMechanicId').value,
                rating:      selectedStar,
                review_text: document.getElementById('rReviewText').value,
            }),
        });
        const d = await r.json();
        if (d.success) {
            document.getElementById('ratingOverlay').classList.remove('open');
            showToast('Thank you for your feedback!', 'success');
            setTimeout(() => location.reload(), 1200);
        } else {
            showToast(d.message || 'Error submitting rating.', 'error');
        }
    } catch { showToast('Network error.', 'error'); }
    finally { this.disabled = false; }
});

// ── Notifications ────────────────────────────────────────────────────────────
const notifBtn   = document.getElementById('notifBtn');
const notifPanel = document.getElementById('notifPanel');
const notifList  = document.getElementById('notifList');
const notifBadge = document.getElementById('notifBadge');
const markAllBtn = document.getElementById('markAllRead');

function loadNotifications() {
    fetch(ajaxBase + 'get_notifications.php')
        .then(r => r.json())
        .then(data => {
            if (!data.success) return;

            if (notifBadge) {
                notifBadge.textContent = data.unread;
                notifBadge.style.display = data.unread > 0 ? 'flex' : 'none';
            }

            if (!data.notifications.length) {
                notifList.innerHTML = '<div class="notif-empty">You\'re all caught up 🎉</div>';
                return;
            }

            const icons = { service: '🔧', general: '📢' };
            notifList.innerHTML = data.notifications.map(n => `
                <div class="notif-item ${n.is_read == 0 ? 'unread' : ''}" data-id="${n.id}" onclick="markOneRead(${n.id}, this)">
                    <div class="notif-dot-icon">${icons[n.type] || '🔔'}</div>
                    <div>
                        <div class="notif-msg">${n.message}</div>
                        <div class="notif-time">${n.ts}</div>
                    </div>
                </div>
            `).join('');
        });
}

notifBtn?.addEventListener('click', e => {
    e.stopPropagation();
    notifPanel.classList.toggle('open');
    if (notifPanel.classList.contains('open')) loadNotifications();
});

document.addEventListener('click', e => {
    if (notifPanel && !notifPanel.contains(e.target) && e.target !== notifBtn) {
        notifPanel.classList.remove('open');
    }
});

markAllBtn?.addEventListener('click', () => {
    fetch(ajaxBase + 'mark_notifications_read.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ mark_all_read: true }),
    }).then(() => { loadNotifications(); showToast('All notifications cleared.', 'success'); });
});

function markOneRead(id, el) {
    el.classList.remove('unread');
    fetch(ajaxBase + 'mark_notifications_read.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ notification_id: id }),
    });
}

// Auto-poll badge count
setInterval(() => {
    fetch(ajaxBase + 'get_notifications.php')
        .then(r => r.json())
        .then(d => {
            if (d.success && notifBadge) {
                notifBadge.textContent = d.unread;
                notifBadge.style.display = d.unread > 0 ? 'flex' : 'none';
            }
        });
}, 30000);

// Escape key closes any open modal
document.addEventListener('keydown', e => {
    if (e.key === 'Escape') {
        closeBookingModal();
        closeEmergencyModal();
        document.getElementById('ratingOverlay')?.classList.remove('open');
        document.getElementById('notifPanel')?.classList.remove('open');
    }
});

// Neatby_shops button
function openNearbyShops(e) {
    e.preventDefault();

    const icon = document.getElementById('nearbyShopsIcon');
    icon.className = 'fas fa-spinner fa-spin';

    if (!navigator.geolocation) {
        icon.className = 'fas fa-store';
        window.open('https://www.google.com/maps/search/auto+repair+shop+near+Cebu+City', '_blank');
        return;
    }

    navigator.geolocation.getCurrentPosition(
        function(pos) {
            icon.className = 'fas fa-store';
            const lat = pos.coords.latitude;
            const lng = pos.coords.longitude;
            const url = `https://www.google.com/maps/search/auto+repair+shop/@${lat},${lng},14z`;
            window.open(url, '_blank');
        },
        function(err) {
            icon.className = 'fas fa-store';
            window.open('https://www.google.com/maps/search/auto+repair+shop+near+Cebu+City', '_blank');
        },
        { timeout: 8000, maximumAge: 60000 }
    );
}

// Save customer's current location to DB on page load
if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(function(pos) {
        fetch('../ajax/update_location.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                lat: pos.coords.latitude,
                lng: pos.coords.longitude
            })
        });
    }, null, { timeout: 5000, maximumAge: 300000 });
}