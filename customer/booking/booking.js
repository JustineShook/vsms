/* ═══════════════════════════════════════════════════════════
   booking.js  —  VSMS / customer / booking
   ═══════════════════════════════════════════════════════════ */

// ── State ─────────────────────────────────────────────────────────────────────
const state = {
    selectedService : null,
    selectedMechanic: null,
    lat             : CUSTOMER_LAT,
    lng             : CUSTOMER_LNG,
    specialtyOnly   : false,
};

// ── Step navigation ───────────────────────────────────────────────────────────
function goStep(n) {
    // Hide all panels
    document.querySelectorAll('.step-panel').forEach(p => p.classList.remove('active'));

    // Show target panel
    const panel = document.getElementById('step' + n);
    if (panel) panel.classList.add('active');

    // Update step indicator
    for (let i = 1; i <= 4; i++) {
        const item = document.getElementById('si-' + i);
        const line = document.getElementById('sl-' + i);
        if (!item) continue;

        item.classList.remove('active', 'done');
        if (i < n)       item.classList.add('done');
        else if (i === n) item.classList.add('active');

        if (line) line.classList.toggle('done', i < n);
    }

    // Step-specific actions
    if (n === 2) populateStep2();
    if (n === 3) loadMechanics();
    if (n === 4) populateStep4();

    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// ── Step 1: select service ────────────────────────────────────────────────────
function selectService(el) {
    document.querySelectorAll('.service-card').forEach(c => c.classList.remove('selected'));
    el.classList.add('selected');
    state.selectedService = el.dataset.service;
    document.getElementById('btn-step1-next').disabled = false;
}

// ── Step 2: populate service type field ───────────────────────────────────────
function populateStep2() {
    const el = document.getElementById('display-service-type');
    if (el) el.value = state.selectedService || '';
}

// ── Step 2: validate before proceeding ───────────────────────────────────────
function validateStep2() {
    let valid = true;

    // --- Vehicle ---
    const vehicleSel  = document.getElementById('vehicle-select');
    const vehicleErr  = document.getElementById('err-vehicle');
    if (!vehicleSel.value) {
        vehicleSel.classList.add('input-error');
        vehicleErr.style.display = 'flex';
        valid = false;
    } else {
        vehicleSel.classList.remove('input-error');
        vehicleErr.style.display = 'none';
    }

    // --- Date & Time ---
    const dateInput = document.getElementById('service-date');
    const dateErr   = document.getElementById('err-date');
    const now       = new Date();
    const chosen    = dateInput.value ? new Date(dateInput.value) : null;

    if (!chosen) {
        dateInput.classList.add('input-error');
        dateErr.textContent = 'Please select a date and time.';
        dateErr.style.display = 'flex';
        valid = false;
    } else if (chosen <= now) {
        dateInput.classList.add('input-error');
        dateErr.textContent = 'Date & time must be in the future.';
        dateErr.style.display = 'flex';
        valid = false;
    } else {
        dateInput.classList.remove('input-error');
        dateErr.style.display = 'none';
    }

    if (valid) goStep(3);
}


function detectLocation() {
    if (!navigator.geolocation) {
        alert('Geolocation is not supported by your browser.');
        return;
    }

    const btn = document.querySelector('.geo-btn');
    if (btn) {
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Detecting...';
        btn.disabled = true;
    }

    navigator.geolocation.getCurrentPosition(
        pos => {
            state.lat = pos.coords.latitude;
            state.lng = pos.coords.longitude;

            // Reverse-geocode with a free API
            fetch(`https://nominatim.openstreetmap.org/reverse?lat=${state.lat}&lon=${state.lng}&format=json`)
                .then(r => r.json())
                .then(data => {
                    const display = data.display_name || `${state.lat.toFixed(5)}, ${state.lng.toFixed(5)}`;
                    const el = document.getElementById('location-display');
                    if (el) el.value = display;
                })
                .catch(() => {
                    const el = document.getElementById('location-display');
                    if (el) el.value = `${state.lat.toFixed(5)}, ${state.lng.toFixed(5)}`;
                })
                .finally(() => resetGeoBtn(btn));
        },
        err => {
            alert('Could not detect location. Please allow location access.');
            resetGeoBtn(btn);
        }
    );
}

function resetGeoBtn(btn) {
    if (btn) {
        btn.innerHTML = '<i class="fas fa-crosshairs"></i> Use my current location';
        btn.disabled = false;
    }
}

// ── Step 3: specialty toggle ──────────────────────────────────────────────────
function toggleSpecialty() {
    state.specialtyOnly = !state.specialtyOnly;
    const btn = document.getElementById('f-specialty');
    if (!btn) return;
    btn.classList.toggle('active', state.specialtyOnly);
    btn.innerHTML = state.specialtyOnly
        ? '<i class="fas fa-star"></i> Specialty match ON'
        : '<i class="fas fa-star"></i> Match specialty';
}

// ── Step 3: load mechanics via AJAX ──────────────────────────────────────────
function loadMechanics() {
    const grid        = document.getElementById('mechanic-grid');
    const countEl     = document.getElementById('results-count');
    const searchIcon  = document.getElementById('search-icon');
    const nextBtn     = document.getElementById('btn-step3-next');

    if (!grid) return;

    // Show loading state
    if (searchIcon) searchIcon.classList.add('fa-spin');
    if (countEl) countEl.textContent = 'Searching...';
    nextBtn && (nextBtn.disabled = true);
    state.selectedMechanic = null;

    grid.innerHTML = [1,2,3].map(() => `
        <div class="skeleton-card">
            <div style="display:flex;gap:14px;margin-bottom:14px;">
                <div class="skeleton" style="width:56px;height:56px;border-radius:50%;flex-shrink:0;"></div>
                <div style="flex:1;">
                    <div class="skeleton" style="height:16px;width:70%;margin-bottom:8px;"></div>
                    <div class="skeleton" style="height:12px;width:50%;margin-bottom:8px;"></div>
                    <div class="skeleton" style="height:12px;width:40%;"></div>
                </div>
            </div>
            <div class="skeleton" style="height:12px;width:90%;margin-bottom:8px;"></div>
            <div class="skeleton" style="height:12px;width:60%;"></div>
        </div>`).join('');

    const params = new URLSearchParams({
        ajax         : 'match',
        service_type : state.selectedService || '',
        lat          : state.lat  || 0,
        lng          : state.lng  || 0,
        max_km       : document.getElementById('f-max-km')?.value      || 10,
        min_rating   : document.getElementById('f-min-rating')?.value  || 0,
        min_exp      : document.getElementById('f-min-exp')?.value     || 0,
        specialty_only: state.specialtyOnly ? '1' : '0',
    });

    fetch('booking.php?' + params)
        .then(r => r.json())
        .then(data => {
            if (searchIcon) searchIcon.classList.remove('fa-spin');

            if (!data.success || !data.mechanics.length) {
                grid.innerHTML = `
                    <div class="empty-state" style="grid-column:1/-1;">
                        <i class="fas fa-user-slash"></i>
                        <p>No mechanics found</p>
                        <span>Try widening your filters or adjusting your location.</span>
                    </div>`;
                if (countEl) countEl.innerHTML = '<strong>0</strong> mechanics found';
                return;
            }

            const list = data.mechanics;
            if (countEl) countEl.innerHTML = `<strong>${list.length}</strong> mechanic${list.length !== 1 ? 's' : ''} found`;
            grid.innerHTML = list.map((m, i) => buildMechanicCard(m, i)).join('');
        })
        .catch(() => {
            if (searchIcon) searchIcon.classList.remove('fa-spin');
            grid.innerHTML = `
                <div class="empty-state" style="grid-column:1/-1;">
                    <i class="fas fa-exclamation-triangle"></i>
                    <p>Something went wrong</p>
                    <span>Check your connection and try again.</span>
                </div>`;
            if (countEl) countEl.textContent = 'Error loading results';
        });
}

// ── Build mechanic card HTML ──────────────────────────────────────────────────
function buildMechanicCard(m, index) {
    const rating   = parseFloat(m.avg_rating  || 0).toFixed(1);
    const reviews  = parseInt(m.total_reviews || 0);
    const jobs     = parseInt(m.completed_jobs|| 0);
    const exp      = parseInt(m.experience_years || 0);
    const dist     = parseFloat(m.distance_km || 0).toFixed(1);
    const stars    = ratingToStars(parseFloat(rating));
    const initials = (m.full_name || '?').split(' ').map(w => w[0]).join('').slice(0, 2).toUpperCase();

    const avatar = m.profile_photo
        ? `<img src="/VSMS/${m.profile_photo}" class="mechanic-avatar" alt="${escHtml(m.full_name)}">`
        : `<div class="mechanic-avatar-placeholder">${initials}</div>`;

    const specialties = m.specialties
        ? m.specialties.split(',').map(s => {
            const isMatch = s.trim().toLowerCase() === (state.selectedService || '').toLowerCase();
            return `<span class="tag${isMatch ? ' match' : ''}">${escHtml(s.trim())}</span>`;
          }).join('')
        : '';

    return `
    <div class="mechanic-card" id="mc-${m.id}"
         style="animation-delay:${index * 0.07}s"
         onclick="selectMechanic(${m.id}, this)">
        <div class="selected-ribbon"><i class="fas fa-check"></i> Selected</div>
        <div class="mechanic-top">
            ${avatar}
            <div class="mechanic-info">
                <div class="mechanic-name">${escHtml(m.full_name)}</div>
                <div class="mechanic-workshop">${escHtml(m.workshop_name || 'Independent Mechanic')}</div>
                <div class="mechanic-stars">
                    <span class="stars">${stars}</span>
                    <span class="rating-num">${rating}</span>
                    <span class="review-count">(${reviews} review${reviews !== 1 ? 's' : ''})</span>
                </div>
            </div>
        </div>
        ${specialties ? `<div class="mechanic-tags">${specialties}</div>` : ''}
        <div class="mechanic-meta">
            <span><i class="fas fa-map-marker-alt"></i> ${dist} km away</span>
            <span><i class="fas fa-briefcase"></i> ${exp} yr${exp !== 1 ? 's' : ''} exp.</span>
            <span><i class="fas fa-check-circle"></i> ${jobs} jobs</span>
        </div>
        <button class="btn-select" onclick="event.stopPropagation(); selectMechanic(${m.id}, document.getElementById('mc-${m.id}'))">
            <i class="fas fa-user-check"></i> Select Mechanic
        </button>
    </div>`;
}

// ── Step 3: select a mechanic ─────────────────────────────────────────────────
function selectMechanic(id, el) {
    document.querySelectorAll('.mechanic-card').forEach(c => c.classList.remove('selected'));
    el.classList.add('selected');

    // Store the mechanic data for use in step 4
    state.selectedMechanic = {
        id          : id,
        name        : el.querySelector('.mechanic-name')?.textContent    || '',
        workshop    : el.querySelector('.mechanic-workshop')?.textContent || '',
        rating      : el.querySelector('.rating-num')?.textContent        || '0',
        avatar_html : el.querySelector('.mechanic-avatar')?.outerHTML
                   || el.querySelector('.mechanic-avatar-placeholder')?.outerHTML
                   || '',
    };

    document.getElementById('btn-step3-next').disabled = false;
    el.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}

// ── Step 4: populate confirm screen ──────────────────────────────────────────
function populateStep4() {
    const m = state.selectedMechanic;

    // Mechanic preview
    const preview = document.getElementById('confirm-mechanic-preview');
    if (preview && m) {
        preview.innerHTML = `
            ${m.avatar_html
                ? m.avatar_html.replace('mechanic-avatar', 'mechanic-avatar').replace('mechanic-avatar-placeholder', 'avatar-sm')
                : `<div class="avatar-sm">${(m.name[0] || '?').toUpperCase()}</div>`}
            <div>
                <div style="font-weight:700;font-size:15px;">${escHtml(m.name)}</div>
                <div style="font-size:12px;color:var(--muted);">${escHtml(m.workshop)}</div>
                <div style="font-size:13px;color:var(--accent);margin-top:2px;">★ ${m.rating}</div>
            </div>`;
    }

    // Summary rows
    setText('conf-service',  state.selectedService || '—');

    const vehicleSel = document.getElementById('vehicle-select');
    const vehicleText = vehicleSel?.selectedIndex > 0
        ? vehicleSel.options[vehicleSel.selectedIndex].text
        : 'Not specified';
    setText('conf-vehicle', vehicleText);

    const rawDate = document.getElementById('service-date')?.value;
    setText('conf-date', rawDate ? formatDate(rawDate) : '—');

    const loc = document.getElementById('location-display')?.value;
    setText('conf-location', loc || '—');

    const desc = document.getElementById('problem-desc')?.value;
    setText('conf-desc', desc || '—');

    // Hidden form fields
    setVal('h-mechanic-id',  m?.id          || '');
    setVal('h-vehicle-id',   vehicleSel?.value || '');
    setVal('h-service-type', state.selectedService || '');
    setVal('h-problem-desc', document.getElementById('problem-desc')?.value || '');
    setVal('h-service-date', rawDate || '');
    setVal('h-lat',          state.lat  || '');
    setVal('h-lng',          state.lng  || '');
}

// ── Helpers ───────────────────────────────────────────────────────────────────
function clearError(inputId, errId) {
    document.getElementById(inputId)?.classList.remove('input-error');
    const err = document.getElementById(errId);
    if (err) err.style.display = 'none';
}

function setText(id, val) {
    const el = document.getElementById(id);
    if (el) el.textContent = val;
}

function setVal(id, val) {
    const el = document.getElementById(id);
    if (el) el.value = val;
}

function escHtml(str) {
    return String(str || '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}

function ratingToStars(r) {
    const full  = Math.floor(r);
    const half  = r % 1 >= 0.5 ? 1 : 0;
    const empty = 5 - full - half;
    return '★'.repeat(full) + (half ? '½' : '') + '☆'.repeat(empty);
}

function formatDate(str) {
    if (!str) return '—';
    try {
        return new Date(str).toLocaleString('en-PH', {
            weekday: 'short', year: 'numeric', month: 'short',
            day: 'numeric', hour: '2-digit', minute: '2-digit',
        });
    } catch { return str; }
}

// ── Init: auto-detect location if customer coords not set ─────────────────────
document.addEventListener('DOMContentLoaded', () => {
    if (!state.lat && !state.lng && navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(pos => {
            state.lat = pos.coords.latitude;
            state.lng = pos.coords.longitude;

            fetch(`https://nominatim.openstreetmap.org/reverse?lat=${state.lat}&lon=${state.lng}&format=json`)
                .then(r => r.json())
                .then(data => {
                    const el = document.getElementById('location-display');
                    if (el) el.value = data.display_name || `${state.lat.toFixed(5)}, ${state.lng.toFixed(5)}`;
                })
                .catch(() => {});
        }, () => {});
    } else if (state.lat && state.lng) {
        // Pre-fill location display from saved customer coords
        fetch(`https://nominatim.openstreetmap.org/reverse?lat=${state.lat}&lon=${state.lng}&format=json`)
            .then(r => r.json())
            .then(data => {
                const el = document.getElementById('location-display');
                if (el && !el.value) el.value = data.display_name || `${state.lat.toFixed(5)}, ${state.lng.toFixed(5)}`;
            })
            .catch(() => {});
    }
});