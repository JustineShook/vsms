// js/dashboard.js — Customer Dashboard

document.addEventListener('DOMContentLoaded', function () {

    // ── Force-reset emergency modal so it never blocks clicks on load ────
    const _emOverlay = document.getElementById('emergencyModalOverlay');
    if (_emOverlay) _emOverlay.classList.remove('active');
    document.body.style.overflow = '';

const inPages  = window.location.pathname.includes('/pages/');
const ajaxBase = inPages ? '../ajax/' : 'ajax/';

// ── Toast ────────────────────────────────────────────────────────────────────
window.showToast = function (msg, type = 'info') {
    const stack = document.getElementById('toastStack');
    if (!stack) return;
    const icons = { success: '✓', error: '✗', warn: '!', info: 'ℹ' };
    const t = document.createElement('div');
    t.className = `toast ${type}`;
    t.innerHTML = `<span style="font-weight:700;">${icons[type] || 'ℹ'}</span><span>${msg}</span>`;
    stack.appendChild(t);
    setTimeout(() => {
        t.style.transition  = 'all .3s';
        t.style.opacity     = '0';
        t.style.transform   = 'translateX(20px)';
        setTimeout(() => t.remove(), 300);
    }, 3800);
};

// ── Booking modal helpers ────────────────────────────────────────────────────
window.openBookingModal = function () {
    document.getElementById('bookServiceOverlay')?.classList.add('open');
    document.body.style.overflow = 'hidden';
};

window.closeBookingModal = function () {
    document.getElementById('bookServiceOverlay')?.classList.remove('open');
    document.body.style.overflow = '';
};

// ── Emergency modal — topbar open button ─────────────────────────────────────
document.getElementById('openEmergencyBtn')?.addEventListener('click', function () {
    const overlay = document.getElementById('emergencyModalOverlay');
    if (!overlay) { console.error('emergencyModalOverlay not found in DOM'); return; }
    overlay.classList.add('active');
    document.body.style.overflow = 'hidden';
    if (typeof window.initEmergencyMap === 'function') {
        setTimeout(window.initEmergencyMap, 100);
    }
});

// ── Rating modal ─────────────────────────────────────────────────────────────
let selectedStar = 0;

window.openRatingModal = function (bookingId, mechanicId, serviceType) {
    document.getElementById('rBookingId').value  = bookingId;
    document.getElementById('rMechanicId').value = mechanicId;
    document.getElementById('rServiceInfo').textContent = `How was your "${serviceType}" experience?`;
    selectedStar = 0;
    window.resetStars();
    document.getElementById('rReviewText').value = '';
    document.getElementById('ratingOverlay').classList.add('open');
};

window.hoverStars = function (val) {
    document.querySelectorAll('.star-btn').forEach((b, i) => {
        b.style.color     = i < val ? '#f59e0b' : '#d1d5db';
        b.style.transform = i < val ? 'scale(1.15)' : 'scale(1)';
    });
};

window.resetStars = function () {
    document.querySelectorAll('.star-btn').forEach((b, i) => {
        b.style.color     = i < selectedStar ? '#f59e0b' : '#d1d5db';
        b.style.transform = i < selectedStar ? 'scale(1.1)' : 'scale(1)';
    });
};

window.selectStar = function (val) {
    selectedStar = val;
    window.resetStars();
};

document.getElementById('closeRatingBtn')?.addEventListener('click',
    () => document.getElementById('ratingOverlay')?.classList.remove('open'));
document.getElementById('closeRatingBtn2')?.addEventListener('click',
    () => document.getElementById('ratingOverlay')?.classList.remove('open'));

document.getElementById('submitRating')?.addEventListener('click', async function () {
    if (!selectedStar) { window.showToast('Please select a star rating.', 'warn'); return; }
    this.disabled = true;
    try {
        const r = await fetch(ajaxBase + 'submit_rating.php', {
            method:  'POST',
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
            document.getElementById('ratingOverlay')?.classList.remove('open');
            window.showToast('Thank you for your feedback!', 'success');
            setTimeout(() => location.reload(), 1200);
        } else {
            window.showToast(d.message || 'Error submitting rating.', 'error');
        }
    } catch { window.showToast('Network error.', 'error'); }
    finally  { this.disabled = false; }
});

// ── Notifications ────────────────────────────────────────────────────────────
const notifBtn   = document.getElementById('notifBtn');
const notifPanel = document.getElementById('notifPanel');
const notifList  = document.getElementById('notifList');
const notifBadge = document.getElementById('notifBadge');   // may be null when 0 unread
const markAllBtn = document.getElementById('markAllRead');

window.loadNotifications = function () {
    fetch(ajaxBase + 'get_notifications.php')
        .then(r => r.json())
        .then(data => {
            if (!data.success) return;
            if (notifBadge) {
                notifBadge.textContent   = data.unread;
                notifBadge.style.display = data.unread > 0 ? 'flex' : 'none';
            }
            if (!notifList) return;
            if (!data.notifications.length) {
                notifList.innerHTML = '<div class="notif-empty">You\'re all caught up 🎉</div>';
                return;
            }
            const icons = { service: '🔧', general: '📢' };
            notifList.innerHTML = data.notifications.map(n => `
                <div class="notif-item ${n.is_read == 0 ? 'unread' : ''}"
                     data-id="${n.id}" onclick="markOneRead(${n.id}, this)">
                    <div class="notif-dot-icon">${icons[n.type] || '🔔'}</div>
                    <div>
                        <div class="notif-msg">${n.message}</div>
                        <div class="notif-time">${n.ts}</div>
                    </div>
                </div>
            `).join('');
        })
        .catch(() => {});
};

notifBtn?.addEventListener('click', e => {
    e.stopPropagation();
    notifPanel?.classList.toggle('open');
    if (notifPanel?.classList.contains('open')) window.loadNotifications();
});

document.addEventListener('click', e => {
    if (notifPanel && !notifPanel.contains(e.target) && e.target !== notifBtn) {
        notifPanel.classList.remove('open');
    }
});

markAllBtn?.addEventListener('click', () => {
    fetch(ajaxBase + 'mark_notifications_read.php', {
        method: 'POST', headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ mark_all_read: true }),
    }).then(() => { window.loadNotifications(); window.showToast('All notifications cleared.', 'success'); });
});

window.markOneRead = function (id, el) {
    el.classList.remove('unread');
    fetch(ajaxBase + 'mark_notifications_read.php', {
        method: 'POST', headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ notification_id: id }),
    });
};

setInterval(() => {
    fetch(ajaxBase + 'get_notifications.php')
        .then(r => r.json())
        .then(d => {
            if (d.success && notifBadge) {
                notifBadge.textContent   = d.unread;
                notifBadge.style.display = d.unread > 0 ? 'flex' : 'none';
            }
        }).catch(() => {});
}, 30000);

// ── Escape key ───────────────────────────────────────────────────────────────
document.addEventListener('keydown', e => {
    if (e.key !== 'Escape') return;
    window.closeBookingModal();
    if (typeof window.closeEmergencyModal === 'function') window.closeEmergencyModal();
    document.getElementById('ratingOverlay')?.classList.remove('open');
    document.getElementById('notifPanel')?.classList.remove('open');
    document.getElementById('bookServiceOverlay')?.classList.remove('open');
    document.body.style.overflow = '';
});

// ── Nearby shops ─────────────────────────────────────────────────────────────
window.openNearbyShops = function (e) {
    e.preventDefault();
    const icon = document.getElementById('nearbyShopsIcon');
    if (icon) icon.className = 'fas fa-spinner fa-spin';
    if (!navigator.geolocation) {
        if (icon) icon.className = 'fas fa-store';
        window.open('https://www.google.com/maps/search/auto+repair+shop+near+Cebu+City', '_blank');
        return;
    }
    navigator.geolocation.getCurrentPosition(
        pos => {
            if (icon) icon.className = 'fas fa-store';
            window.open(`https://www.google.com/maps/search/auto+repair+shop/@${pos.coords.latitude},${pos.coords.longitude},14z`, '_blank');
        },
        () => {
            if (icon) icon.className = 'fas fa-store';
            window.open('https://www.google.com/maps/search/auto+repair+shop+near+Cebu+City', '_blank');
        },
        { timeout: 8000, maximumAge: 60000 }
    );
};

// ── Save location on load ────────────────────────────────────────────────────
if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(pos => {
        fetch('../ajax/update_location.php', {
            method: 'POST', headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ lat: pos.coords.latitude, lng: pos.coords.longitude }),
        });
    }, null, { timeout: 5000, maximumAge: 300000 });
}

// ── Book Service Modal (4-step) ───────────────────────────────────────────────
(function () {
    const overlay = document.getElementById('bookServiceOverlay');
    if (!overlay) return;

    const bk = {
        step: 1, vehicleType: null, vehicleId: null, vehicleLabel: '',
        serviceId: null, serviceName: null, servicePrice: null,
        mechanicId: null, mechanicName: null, mechanicShop: '',
    };

    function formatPrice(price) {
        if (price === null || price === undefined) return null;
        return '₱' + parseFloat(price).toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function openBkModal() {
        overlay.classList.add('open');
        document.body.style.overflow = 'hidden';
        bkSetStep(1);
        bk.vehicleType = null; bk.vehicleId = null; bk.vehicleLabel = '';
        bk.serviceId   = null; bk.serviceName = null; bk.servicePrice = null;
        bk.mechanicId  = null; bk.mechanicName = null; bk.mechanicShop = '';
        document.getElementById('bk-btn1next').disabled = true;
        document.getElementById('bk-btn2next').disabled = true;
        document.getElementById('bk-btn3next').disabled = true;
        document.querySelectorAll('.bk-vtype-card').forEach(c => c.classList.remove('active'));
        document.querySelectorAll('.bk-chip').forEach(c => c.classList.remove('active'));
    }

    function closeBkModal() {
        overlay.classList.remove('open');
        document.body.style.overflow = '';
    }

    document.getElementById('openBookServiceBtn')?.addEventListener('click', openBkModal);
    document.getElementById('closeBookServiceBtn')?.addEventListener('click', closeBkModal);
    overlay.addEventListener('click', e => { if (e.target === overlay) closeBkModal(); });

    function bkSetStep(n) {
        for (let i = 1; i <= 4; i++) {
            document.getElementById(`bk-panel${i}`)?.classList.toggle('active', i === n);
            const s = document.getElementById(`bk-stp${i}`);
            if (s) { s.classList.toggle('active', i === n); s.classList.toggle('done', i < n); }
        }
        for (let i = 1; i <= 3; i++) {
            document.getElementById(`bk-line${i}`)?.classList.toggle('done', i < n);
        }
        bk.step = n;
    }

    function bkStars(r) {
        const f = Math.round(r);
        return '★'.repeat(f) + '☆'.repeat(5 - f) + ` <span style="color:#94a3b8">(${r})</span>`;
    }

    document.querySelectorAll('.bk-vtype-card').forEach(card => {
        card.addEventListener('click', () => {
            document.querySelectorAll('.bk-vtype-card').forEach(c => c.classList.remove('active'));
            document.querySelectorAll('.bk-chip').forEach(c => c.classList.remove('active'));
            card.classList.add('active');
            bk.vehicleType  = card.dataset.type;
            bk.vehicleId    = null;
            bk.vehicleLabel = card.querySelector('.bk-vtype-label').textContent;
            document.getElementById('bk-btn1next').disabled = false;
        });
    });

    document.querySelectorAll('.bk-chip').forEach(chip => {
        chip.addEventListener('click', () => {
            const vt = chip.dataset.vtype;
            document.querySelectorAll('.bk-vtype-card').forEach(c => c.classList.toggle('active', c.dataset.type === vt));
            document.querySelectorAll('.bk-chip').forEach(c => c.classList.remove('active'));
            chip.classList.add('active');
            bk.vehicleType  = vt;
            bk.vehicleId    = chip.dataset.vid;
            bk.vehicleLabel = chip.textContent.trim();
            document.getElementById('bk-btn1next').disabled = false;
        });
    });

    document.getElementById('bk-btn1next')?.addEventListener('click', () => {
        document.getElementById('bk-svc-for').textContent = `for ${bk.vehicleLabel}`;
        bkSetStep(2);
        bkLoadServices();
    });

    async function bkLoadServices() {
        const box = document.getElementById('bk-service-list');
        box.innerHTML = '<div class="bk-loading"><div class="bk-spinner"></div></div>';
        const oldTag = document.getElementById('bk-price-tag');
        if (oldTag) oldTag.remove();
        try {
            const base = inPages ? '../' : '';
            const res  = await fetch(`${base}booking/booking.php?ajax=services&vehicle_type=${encodeURIComponent(bk.vehicleType)}`);
            const data = await res.json();
            if (!data.length) { box.innerHTML = '<div class="bk-empty">No services found for this vehicle type.</div>'; return; }

            box.innerHTML = '<div class="bk-service-grid">' +
                data.map(s => `<div class="bk-service-item" data-id="${s.id}" data-name="${s.service_name}">⚙ ${s.service_name}</div>`).join('') +
                '</div>';

            const priceTag = document.createElement('div');
            priceTag.id = 'bk-price-tag';
            priceTag.style.cssText = `display:none;margin-top:1rem;background:rgba(13,148,136,.08);border:1.5px solid rgba(13,148,136,.3);border-radius:10px;padding:.8rem 1rem;align-items:center;gap:.75rem;flex-wrap:wrap;`;
            priceTag.innerHTML = `
                <span style="font-size:1.3rem;">💰</span>
                <div>
                    <div style="font-size:.72rem;color:#94a3b8;margin-bottom:.15rem;text-transform:uppercase;letter-spacing:.05em;">Estimated Base Price</div>
                    <div id="bk-price-amount" style="font-size:1.25rem;font-weight:700;color:var(--teal,#0d9488);">—</div>
                </div>
                <div style="font-size:.72rem;color:#94a3b8;margin-left:auto;">* Final price set by mechanic</div>
            `;
            box.appendChild(priceTag);

            box.querySelectorAll('.bk-service-item').forEach(item => {
                item.addEventListener('click', async () => {
                    box.querySelectorAll('.bk-service-item').forEach(x => x.classList.remove('active'));
                    item.classList.add('active');
                    bk.serviceId    = item.dataset.id;
                    bk.serviceName  = item.dataset.name;
                    bk.servicePrice = null;
                    document.getElementById('bk-btn2next').disabled = false;
                    priceTag.style.display = 'flex';
                    document.getElementById('bk-price-amount').textContent = 'Loading…';
                    try {
                        const base = inPages ? '../' : '';
                        const pr   = await fetch(`${base}ajax/get_price.php?vehicle_type=${encodeURIComponent(bk.vehicleType)}&service_id=${encodeURIComponent(bk.serviceId)}`);
                        const pd   = await pr.json();
                        bk.servicePrice = pd.base_price;
                        document.getElementById('bk-price-amount').textContent =
                            bk.servicePrice !== null ? formatPrice(bk.servicePrice) : 'Not listed';
                    } catch {
                        document.getElementById('bk-price-amount').textContent = 'Unavailable';
                    }
                });
            });
        } catch { box.innerHTML = '<div class="bk-empty">Failed to load services.</div>'; }
    }

    document.getElementById('bk-btn2back')?.addEventListener('click', () => {
        bk.serviceName = null; bk.servicePrice = null;
        document.getElementById('bk-btn2next').disabled = true;
        bkSetStep(1);
    });

    document.getElementById('bk-btn2next')?.addEventListener('click', () => {
        document.getElementById('bk-mech-for').textContent = `· ${bk.serviceName}`;
        bkSetStep(3); bkLoadMechanics();
    });

    async function bkLoadMechanics() {
        const box = document.getElementById('bk-mechanic-list');
        box.innerHTML = '<div class="bk-loading"><div class="bk-spinner"></div></div>';
        try {
            const base = inPages ? '../' : '';
            const res  = await fetch(`${base}booking/booking.php?ajax=mechanics&vehicle_type=${encodeURIComponent(bk.vehicleLabel)}&service_name=${encodeURIComponent(bk.serviceName)}`);
            const data = await res.json();
            if (!data.length) { box.innerHTML = '<div class="bk-empty">No mechanics found. Try a different service.</div>'; return; }
            box.innerHTML = data.map(m => {
                const avatar = m.profile_photo ? `<img src="${m.profile_photo}" alt="">` : '👷';
                const avail  = m.availability === 'online'
                    ? '<span class="bk-badge bk-badge-online">● Online</span>'
                    : '<span class="bk-badge bk-badge-offline">○ Offline</span>';
                return `<div class="bk-mech-card" data-id="${m.id}" data-name="${m.full_name}" data-shop="${m.workshop_name || ''}">
                    <div class="bk-mech-avatar">${avatar}</div>
                    <div class="bk-mech-info">
                        <div class="bk-mech-name">${m.full_name}</div>
                        <div class="bk-mech-shop">${m.workshop_name || 'Independent Mechanic'}</div>
                        <div class="bk-mech-meta">
                            ${avail}
                            <span class="bk-badge bk-badge-exp">${m.experience_years} yr exp</span>
                            <span class="bk-stars">${bkStars(m.avg_rating)} <span style="color:#94a3b8;font-size:.72rem">${m.total_reviews} reviews</span></span>
                        </div>
                    </div>
                    <div class="bk-mech-check"></div>
                </div>`;
            }).join('');
            box.querySelectorAll('.bk-mech-card').forEach(card => {
                card.addEventListener('click', () => {
                    box.querySelectorAll('.bk-mech-card').forEach(c => c.classList.remove('active'));
                    card.classList.add('active');
                    bk.mechanicId   = card.dataset.id;
                    bk.mechanicName = card.dataset.name;
                    bk.mechanicShop = card.dataset.shop;
                    document.getElementById('bk-btn3next').disabled = false;
                });
            });
        } catch { box.innerHTML = '<div class="bk-empty">Failed to load mechanics.</div>'; }
    }

    document.getElementById('bk-btn3back')?.addEventListener('click', () => {
        bk.mechanicId = null;
        document.getElementById('bk-btn3next').disabled = true;
        bkSetStep(2);
    });

    document.getElementById('bk-btn3next')?.addEventListener('click', () => {
        const priceRow = bk.servicePrice !== null
            ? `<div class="bk-summary-row">
                   <span class="bk-summary-label">Estimated Price</span>
                   <span class="bk-summary-value" style="color:var(--teal,#0d9488);font-size:1.05rem;">
                       ${formatPrice(bk.servicePrice)}
                       <span style="display:block;font-size:.7rem;font-weight:400;color:#94a3b8;">base rate · final price set by mechanic</span>
                   </span>
               </div>` : '';
        document.getElementById('bk-summary').innerHTML = `
            <div class="bk-summary-row"><span class="bk-summary-label">Vehicle</span><span class="bk-summary-value">${bk.vehicleLabel}</span></div>
            <div class="bk-summary-row"><span class="bk-summary-label">Service</span><span class="bk-summary-value">${bk.serviceName}</span></div>
            ${priceRow}
            <div class="bk-summary-row"><span class="bk-summary-label">Mechanic</span><span class="bk-summary-value">${bk.mechanicName}${bk.mechanicShop ? ' · ' + bk.mechanicShop : ''}</span></div>
            ${bk.vehicleId ? `<div class="bk-summary-row"><span class="bk-summary-label">My Vehicle</span><span class="bk-summary-value">ID #${bk.vehicleId}</span></div>` : ''}
        `;
        bkSetStep(4);
    });

    document.getElementById('bk-btn4back')?.addEventListener('click', () => bkSetStep(3));

    document.getElementById('bk-gps')?.addEventListener('click', () => {
        const st = document.getElementById('bk-gps-status');
        if (!navigator.geolocation) { st.textContent = 'Geolocation not supported.'; return; }
        st.textContent = 'Locating…';
        navigator.geolocation.getCurrentPosition(
            pos => {
                document.getElementById('bk-lat').value = pos.coords.latitude.toFixed(7);
                document.getElementById('bk-lng').value = pos.coords.longitude.toFixed(7);
                st.textContent = '✅ Location captured.';
            },
            () => { st.textContent = '⚠ Unable to get location.'; }
        );
    });

    document.getElementById('bk-submit')?.addEventListener('click', async function () {
        const date = document.getElementById('bk-date').value;
        const desc = document.getElementById('bk-desc').value.trim();
        const lat  = document.getElementById('bk-lat').value;
        const lng  = document.getElementById('bk-lng').value;
        if (!date) { window.showToast('Please select a preferred date and time.', 'warn'); return; }
        if (!desc) { window.showToast('Please describe the problem.', 'warn'); return; }
        const btn = this;
        btn.disabled  = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Submitting…';
        const body = new FormData();
        body.append('submit_booking', '1');
        body.append('mechanic_id',   bk.mechanicId);
        body.append('vehicle_id',    bk.vehicleId || '');
        body.append('service_type',  bk.serviceName);
        body.append('problem_description', desc);
        body.append('service_date',  date);
        if (lat) body.append('latitude',  lat);
        if (lng) body.append('longitude', lng);
        try {
            const base = inPages ? '../' : '';
            const res  = await fetch(`${base}booking/booking.php`, { method: 'POST', body });
            const text = await res.text();
            if (text.includes('Booking submitted successfully')) {
                window.showToast('Booking submitted successfully!', 'success');
                closeBkModal();
                setTimeout(() => location.reload(), 1500);
            } else {
                window.showToast('Something went wrong. Please try again.', 'error');
                btn.disabled  = false;
                btn.innerHTML = '<i class="fas fa-calendar-check"></i> Confirm Booking';
            }
        } catch {
            window.showToast('Network error. Please try again.', 'error');
            btn.disabled  = false;
            btn.innerHTML = '<i class="fas fa-calendar-check"></i> Confirm Booking';
        }
    });

})(); // end Book Service IIFE

}); // end DOMContentLoaded