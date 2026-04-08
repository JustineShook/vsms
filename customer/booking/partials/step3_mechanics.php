<!-- ══════════════ STEP 3: MECHANIC MATCHING ══════════════ -->
<div class="step-panel" id="step3">
    <div class="section-label">Step 3 of 4</div>
    <div class="section-title">Available Mechanics</div>
    <div class="section-sub">Select a mechanic that fits your needs.</div>

    <!-- Filters -->
    <div class="filters-bar">
        <div class="filter-group">
            <span class="filter-label">Max Distance</span>
            <select class="filter-control" id="f-max-km">
                <option value="5">Within 5 km</option>
                <option value="10" selected>Within 10 km</option>
                <option value="20">Within 20 km</option>
                <option value="50">Within 50 km</option>
            </select>
        </div>
        <div class="filter-group">
            <span class="filter-label">Min Rating</span>
            <select class="filter-control" id="f-min-rating">
                <option value="0">Any rating</option>
                <option value="3">3★ and above</option>
                <option value="4">4★ and above</option>
                <option value="4.5">4.5★ and above</option>
            </select>
        </div>
        <div class="filter-group">
            <span class="filter-label">Min Experience</span>
            <select class="filter-control" id="f-min-exp">
                <option value="0">Any experience</option>
                <option value="2">2+ years</option>
                <option value="5">5+ years</option>
                <option value="10">10+ years</option>
            </select>
        </div>
        <div class="filter-group">
            <span class="filter-label">Specialty</span>
            <div class="filter-toggle" id="f-specialty" onclick="toggleSpecialty()">
                <i class="fas fa-star"></i> Match specialty
            </div>
        </div>
        <button class="btn-search" onclick="loadMechanics()">
            <i class="fas fa-sync-alt" id="search-icon"></i> Refresh
        </button>
    </div>

    <!-- Results count -->
    <div class="results-header">
        <div class="results-count" id="results-count">Searching...</div>
    </div>

    <!-- Mechanic cards (skeleton while loading) -->
    <div class="mechanic-grid" id="mechanic-grid">
        <?php for ($i = 0; $i < 3; $i++): ?>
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
        </div>
        <?php endfor; ?>
    </div>

    <div class="action-row">
        <button class="btn-outline" onclick="goStep(2)">
            <i class="fas fa-arrow-left"></i> Back
        </button>
        <button class="btn-primary" onclick="goStep(4)"
                id="btn-step3-next" disabled>
            Review Booking <i class="fas fa-arrow-right"></i>
        </button>
    </div>
</div>
