<?php
/**
 * customer/pages/messages.php
 * Pre-open a conversation by passing: ?mechanic_id=2  (or &booking_id=65)
 */
require_once __DIR__ . '/../includes/header.php';

$open_mechanic_id = isset($_GET['mechanic_id']) ? (int) $_GET['mechanic_id'] : 0;
$open_booking_id  = isset($_GET['booking_id'])  ? (int) $_GET['booking_id']  : 0;

$open_conv_id    = 0;
$open_mech_name  = '';
$open_mech_photo = '';

if ($open_mechanic_id) {
    // Check if conversation already exists
    $s = $conn->prepare("SELECT id FROM conversations WHERE customer_id=? AND mechanic_id=?");
    $s->execute([$customer_id, $open_mechanic_id]);
    $open_conv_id = (int) $s->fetchColumn();

    // Always fetch mechanic name & photo so we can display the chat header
    $s2 = $conn->prepare("SELECT full_name, profile_photo FROM mechanics WHERE id=?");
    $s2->execute([$open_mechanic_id]);
    $mech_row = $s2->fetch(PDO::FETCH_ASSOC);
    if ($mech_row) {
        $open_mech_name  = $mech_row['full_name'];
        $open_mech_photo = $mech_row['profile_photo'] ?? '';
    }
}

// My avatar photo URL
$my_photo_url = !empty($photo_url)
    ? '/VSMS/' . ltrim(str_replace('\\', '/', $photo_url), '/')
    : '';
?>

<style>
/* ── Messenger Layout ─────────────────────────────────────── */
.msg-wrap {
    display: flex;
    height: calc(100vh - 70px);
    background: var(--bg-surface, #f4f6f8);
    overflow: hidden;
}

/* sidebar */
.msg-sidebar {
    width: 300px;
    min-width: 260px;
    background: #fff;
    border-right: 1px solid #e5e8ee;
    display: flex;
    flex-direction: column;
}
.msg-sidebar-head {
    padding: 1.1rem 1rem .8rem;
    font-size: 1rem;
    font-weight: 700;
    color: #1a2540;
    border-bottom: 1px solid #e5e8ee;
    display: flex;
    align-items: center;
    gap: .5rem;
}
.msg-sidebar-head i { color: #0d9e75; }
.msg-search {
    padding: .6rem 1rem;
    border-bottom: 1px solid #f0f2f5;
    position: relative;
}
.msg-search input {
    width: 100%;
    padding: .45rem .75rem .45rem 2rem;
    border: 1px solid #d9dde6;
    border-radius: 20px;
    font-size: .82rem;
    background: #f7f8fc;
    outline: none;
    transition: border .2s;
    box-sizing: border-box;
}
.msg-search input:focus { border-color: #0d9e75; background: #fff; }
.msg-search .search-icon {
    position: absolute;
    left: 1.7rem;
    top: 50%;
    transform: translateY(-50%);
    color: #aab0bf;
    font-size: .75rem;
    pointer-events: none;
}
.msg-search .search-clear {
    position: absolute;
    right: 1.7rem;
    top: 50%;
    transform: translateY(-50%);
    color: #aab0bf;
    font-size: .75rem;
    cursor: pointer;
    display: none;
}
.msg-search .search-clear:hover { color: #f5793a; }
.sidebar-scroll { flex: 1; overflow-y: auto; display: flex; flex-direction: column; }
.conv-list { }
.conv-item {
    display: flex;
    align-items: center;
    gap: .75rem;
    padding: .75rem 1rem;
    cursor: pointer;
    border-bottom: 1px solid #f5f6fa;
    transition: background .15s;
    position: relative;
}
.conv-item:hover { background: #edfaf5; }
.conv-item.active { background: #edfaf5; border-left: 3px solid #0d9e75; }
.conv-avatar {
    width: 42px; height: 42px;
    border-radius: 50%;
    background: #0d9e75;
    color: #fff;
    font-weight: 700;
    font-size: .85rem;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
    overflow: hidden;
}
.conv-avatar img { width: 100%; height: 100%; object-fit: cover; }
.conv-info { flex: 1; min-width: 0; }
.conv-name {
    font-size: .88rem; font-weight: 600; color: #1a2540;
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}
.conv-preview {
    font-size: .76rem; color: #7a8499;
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    margin-top: 2px;
}
.conv-meta {
    display: flex; flex-direction: column; align-items: flex-end; gap: 4px;
}
.conv-time { font-size: .7rem; color: #aab0bf; }
.conv-unread {
    background: #0d9e75; color: #fff;
    border-radius: 20px; font-size: .68rem;
    padding: 1px 7px; font-weight: 700;
}
.conv-empty {
    padding: 2rem 1rem; text-align: center;
    color: #aab0bf; font-size: .85rem; line-height: 1.6;
}
.search-section-label {
    font-size: .7rem;
    font-weight: 700;
    color: #0d9e75;
    padding: .5rem 1rem .3rem;
    text-transform: uppercase;
    letter-spacing: .06em;
    background: #f0fdf8;
    border-top: 1px solid #e5e8ee;
    border-bottom: 1px solid #e5e8ee;
}
.search-result-item {
    border-left: 3px solid transparent;
    transition: background .15s, border-color .15s;
}
.search-result-item:hover {
    background: #edfaf5;
    border-left-color: #0d9e75;
}
.search-new-badge {
    font-size: .68rem;
    color: #0d9e75;
    font-weight: 600;
    white-space: nowrap;
    display: flex;
    align-items: center;
    gap: 3px;
}
.search-spinner {
    padding: .75rem 1rem;
    font-size: .78rem;
    color: #aab0bf;
    text-align: center;
}
#searchResults { display: none; }
.msg-chat {
    flex: 1;
    display: flex;
    flex-direction: column;
    background: #f8fafc;
}
.chat-header {
    padding: .85rem 1.25rem;
    background: #fff;
    border-bottom: 1px solid #e5e8ee;
    display: flex; align-items: center; gap: .85rem;
    min-height: 62px;
}
.chat-header-info { flex: 1; }
.chat-header-name { font-size: .95rem; font-weight: 700; color: #1a2540; }
.chat-header-sub { font-size: .75rem; color: #7a8499; margin-top: 1px; }
.chat-messages {
    flex: 1;
    overflow-y: auto;
    padding: 1.2rem 1.25rem;
    display: flex;
    flex-direction: column;
    gap: .6rem;
}
.chat-empty-state {
    margin: auto;
    text-align: center; color: #bcc3d6;
}
.chat-empty-state i { font-size: 2.5rem; margin-bottom: .75rem; display: block; }
.chat-empty-state p { font-size: .88rem; }
.bubble-row {
    display: flex;
    align-items: flex-end;
    gap: .5rem;
}
.bubble-row.me { flex-direction: row-reverse; }
.bubble-avatar {
    width: 28px; height: 28px;
    border-radius: 50%;
    background: #0d9e75; color: #fff;
    font-size: .65rem; font-weight: 700;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0; overflow: hidden;
}
.bubble-avatar img { width: 100%; height: 100%; object-fit: cover; }
.bubble {
    max-width: 65%;
    min-width: 60px;
    width: fit-content;
    padding: .6rem .9rem;
    border-radius: 18px;
    font-size: .875rem;
    line-height: 1.45;
    word-break: break-word;
    overflow-wrap: anywhere;
    white-space: pre-wrap;
}
.bubble.them {
    background: #fff;
    border: 1px solid #e5e8ee;
    color: #1a2540;
    border-bottom-left-radius: 4px;
}
.bubble.me {
    background: #0d9e75;
    color: #fff;
    border-bottom-right-radius: 4px;
}
.bubble-time {
    font-size: .65rem;
    color: #bcc3d6;
    margin-top: 2px;
    padding: 0 4px;
}
.bubble-row.me .bubble-time { text-align: right; }
.chat-inputbar {
    padding: .75rem 1.25rem;
    background: #fff;
    border-top: 1px solid #e5e8ee;
    display: flex;
    align-items: center;
    gap: .6rem;
}
.chat-inputbar textarea {
    flex: 1;
    border: 1px solid #d9dde6;
    border-radius: 22px;
    padding: .55rem 1rem;
    font-size: .875rem;
    resize: none;
    outline: none;
    max-height: 110px;
    overflow-y: auto;
    line-height: 1.45;
    font-family: inherit;
    transition: border .2s;
    background: #f7f8fc;
}
.chat-inputbar textarea:focus { border-color: #0d9e75; background: #fff; }
.btn-send {
    width: 42px; height: 42px;
    border-radius: 50%;
    background: #0d9e75; color: #fff;
    border: none; cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    font-size: 1rem;
    transition: background .15s, transform .1s;
    flex-shrink: 0;
}
.btn-send:hover { background: #0b8863; }
.btn-send:active { transform: scale(.93); }
.btn-send:disabled { background: #c0e8da; cursor: not-allowed; }
.no-conv {
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    color: #bcc3d6;
    gap: .75rem;
}
.no-conv i { font-size: 3rem; }
.no-conv p { font-size: .9rem; }
.date-sep {
    text-align: center;
    font-size: .72rem;
    color: #b0b8cc;
    margin: .5rem 0;
    position: relative;
}
.date-sep::before, .date-sep::after {
    content: '';
    display: inline-block;
    width: 60px;
    height: 1px;
    background: #e5e8ee;
    vertical-align: middle;
    margin: 0 .5rem;
}
</style>

<div class="msg-wrap">

    <div class="msg-sidebar">
        <div class="msg-sidebar-head">
            <i class="fas fa-comments"></i> Messages
        </div>
        <div class="msg-search">
            <i class="fas fa-search search-icon"></i>
            <input type="text" id="convSearch" placeholder="Search conversations or mechanics…" autocomplete="off">
            <i class="fas fa-times search-clear" id="searchClear" onclick="clearSearch()"></i>
        </div>
        <div class="sidebar-scroll">
            <div class="conv-list" id="convList">
                <div class="conv-empty">Loading conversations…</div>
            </div>
            <div id="searchResults">
                <div class="search-section-label"><i class="fas fa-search"></i> Mechanics Found</div>
                <div id="searchResultsList"></div>
            </div>
        </div>
    </div>

    <div class="msg-chat" id="chatPanel">
        <div class="no-conv" id="noConvMsg">
            <i class="fas fa-comment-dots"></i>
            <p>Select a conversation or search for a mechanic to start chatting</p>
        </div>
    </div>

</div>

<script>
const API      = '/VSMS/api/messages.php';
const MY_UID   = <?= (int) $user_id ?>;
const MY_ROLE  = 'customer';
const MY_INIT  = '<?= addslashes(htmlspecialchars($initials ?? '')) ?>';
const MY_PHOTO = '<?= addslashes($my_photo_url) ?>';

// Passed from booking page
const OPEN_MECH_ID    = <?= (int) $open_mechanic_id ?>;
const OPEN_MECH_NAME  = '<?= addslashes(htmlspecialchars($open_mech_name)) ?>';
const OPEN_MECH_PHOTO = '<?= addslashes($open_mech_photo) ?>';
const OPEN_BOOKING_ID = <?= (int) $open_booking_id ?>;

let activeConvId  = 0;
let activeMechId  = 0;
let lastMsgId     = 0;
let pollTimer     = null;
let convData      = [];
let otherName     = '';
let otherPhoto    = '';
let lastDateLabel = '';
let searchTimer   = null;

// ── Helpers ──────────────────────────────────────────────────
function initials(name) {
    const w = (name || '').trim().split(/\s+/);
    return w.length >= 2
        ? (w[0][0] + w[w.length - 1][0]).toUpperCase()
        : (name || '').slice(0, 2).toUpperCase();
}

function escHtml(s) {
    return String(s || '').replace(/&/g,'&amp;').replace(/</g,'&lt;')
                          .replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

function resolvePhoto(p) {
    if (!p) return '';
    return p.startsWith('/VSMS/') ? p : '/VSMS/' + p.replace(/^\/+/, '');
}

function avatarHtml(name, photo, cls = '') {
    const url = resolvePhoto(photo);
    const c   = cls || 'bubble-avatar';
    if (url) return `<div class="${c}"><img src="${url}" alt=""></div>`;
    return `<div class="${c}">${initials(name)}</div>`;
}

function timeAgo(ts) {
    if (!ts) return '';
    const d    = new Date(ts.replace(' ', 'T'));
    const diff = Math.floor((Date.now() - d) / 1000);
    if (diff < 60)    return 'just now';
    if (diff < 3600)  return Math.floor(diff / 60) + 'm ago';
    if (diff < 86400) return Math.floor(diff / 3600) + 'h ago';
    return d.toLocaleDateString();
}

// ── Load conversation list ────────────────────────────────────
async function loadConvList() {
    try {
        const res  = await fetch(API, {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: 'action=conversations'
        });
        const data = await res.json();
        convData   = data.conversations || [];
        renderConvList(convData);

        // Auto-open conversation if coming from booking page
        if (OPEN_MECH_ID) {
            const existing = convData.find(c => parseInt(c.mechanic_id) === OPEN_MECH_ID);
            if (existing) {
                // Existing conversation — open it
                openConv(parseInt(existing.id), OPEN_MECH_ID, existing.other_name, existing.other_photo);
            } else {
                // No conversation yet — open blank chat with mechanic info fetched server-side
                activeConvId  = 0;
                activeMechId  = OPEN_MECH_ID;
                otherName     = OPEN_MECH_NAME || 'Mechanic';
                otherPhoto    = OPEN_MECH_PHOTO || '';
                lastDateLabel = '';
                clearInterval(pollTimer);
                buildChatPanel(otherName, otherPhoto);
            }
        }

    } catch(e) {
        document.getElementById('convList').innerHTML =
            '<div class="conv-empty">Failed to load. Please refresh.</div>';
    }
}

function renderConvList(list) {
    const el = document.getElementById('convList');
    if (!list.length) {
        el.innerHTML = '<div class="conv-empty">No conversations yet.<br>Search for a mechanic above to start chatting.</div>';
        return;
    }
    el.innerHTML = list.map(c => `
        <div class="conv-item ${parseInt(c.id) === activeConvId ? 'active' : ''}"
             data-id="${c.id}" data-mech="${c.mechanic_id}"
             data-name="${escHtml(c.other_name)}" data-photo="${escHtml(c.other_photo || '')}"
             onclick="convClick(this)">
            ${avatarHtml(c.other_name, c.other_photo, 'conv-avatar')}
            <div class="conv-info">
                <div class="conv-name">${escHtml(c.other_name)}</div>
                <div class="conv-preview">${escHtml(c.last_msg || 'No messages yet')}</div>
            </div>
            <div class="conv-meta">
                <span class="conv-time">${timeAgo(c.last_at)}</span>
                ${parseInt(c.unread) > 0 ? `<span class="conv-unread">${c.unread}</span>` : ''}
            </div>
        </div>
    `).join('');
}

function convClick(el) {
    clearSearch();
    openConv(parseInt(el.dataset.id), parseInt(el.dataset.mech), el.dataset.name, el.dataset.photo);
}

// ── Open / switch conversation ────────────────────────────────
function openConv(convId, mechId, name, photo) {
    activeConvId  = convId;
    activeMechId  = mechId;
    otherName     = name;
    otherPhoto    = photo;
    lastMsgId     = 0;
    lastDateLabel = '';
    clearInterval(pollTimer);

    document.querySelectorAll('.conv-item').forEach(el =>
        el.classList.toggle('active', parseInt(el.dataset.id) === convId));

    buildChatPanel(name, photo);
    fetchMessages();
    pollTimer = setInterval(fetchMessages, 3000);
}

function buildChatPanel(name, photo) {
    document.getElementById('chatPanel').innerHTML = `
        <div class="chat-header">
            ${avatarHtml(name, photo, 'conv-avatar')}
            <div class="chat-header-info">
                <div class="chat-header-name">${escHtml(name)}</div>
                <div class="chat-header-sub">Mechanic</div>
            </div>
        </div>
        <div class="chat-messages" id="chatMessages">
            <div class="chat-empty-state">
                <i class="fas fa-comment-smile"></i>
                <p>Say hello!</p>
            </div>
        </div>
        <div class="chat-inputbar">
            <textarea id="msgInput" rows="1" placeholder="Type a message…"></textarea>
            <button class="btn-send" id="btnSend" onclick="sendMessage()">
                <i class="fas fa-paper-plane"></i>
            </button>
        </div>
    `;
    const ta = document.getElementById('msgInput');
    ta.addEventListener('input', () => {
        ta.style.height = 'auto';
        ta.style.height = Math.min(ta.scrollHeight, 110) + 'px';
    });
    ta.addEventListener('keydown', e => {
        if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); sendMessage(); }
    });
    ta.focus();
}

// ── Fetch & render messages ───────────────────────────────────
async function fetchMessages() {
    if (!activeConvId && !activeMechId) return;
    try {
        const res  = await fetch(`${API}?action=fetch&conversation_id=${activeConvId}&since_id=${lastMsgId}`);
        const data = await res.json();
        if ((data.messages || []).length) appendMessages(data.messages);
    } catch(e) {}
}

function appendMessages(msgs) {
    const box = document.getElementById('chatMessages');
    if (!box) return;
    const ph = box.querySelector('.chat-empty-state');
    if (ph) ph.remove();

    msgs.forEach(m => {
        const isMe = parseInt(m.sender_id) === MY_UID;
        const d    = new Date(m.created_at.replace(' ', 'T'));
        const dl   = d.toDateString();

        if (dl !== lastDateLabel) {
            lastDateLabel = dl;
            const sep = document.createElement('div');
            sep.className   = 'date-sep';
            sep.textContent = dl === new Date().toDateString() ? 'Today' : d.toLocaleDateString();
            box.appendChild(sep);
        }

        const row = document.createElement('div');
        row.className = 'bubble-row ' + (isMe ? 'me' : 'them');

        const myAvHtml = MY_PHOTO
            ? `<div class="bubble-avatar" style="background:#2d7dd2"><img src="${MY_PHOTO}" alt=""></div>`
            : `<div class="bubble-avatar" style="background:#2d7dd2">${MY_INIT}</div>`;

        row.innerHTML = `
            ${!isMe ? avatarHtml(otherName, otherPhoto) : ''}
            <div style="max-width:65%;display:flex;flex-direction:column;">
                <div class="bubble ${isMe ? 'me' : 'them'}">${escHtml(m.body)}</div>
                <div class="bubble-time">${m.time_fmt}</div>
            </div>
            ${isMe ? myAvHtml : ''}
        `;
        box.appendChild(row);
        lastMsgId = Math.max(lastMsgId, parseInt(m.id));
    });

    box.scrollTop = box.scrollHeight;
    refreshSidebarUnread();
}

// ── Send ─────────────────────────────────────────────────────
async function sendMessage() {
    const ta   = document.getElementById('msgInput');
    const btn  = document.getElementById('btnSend');
    const body = ta.value.trim();
    if (!body) return;

    btn.disabled = true;
    ta.value = '';
    ta.style.height = 'auto';

    const params = new URLSearchParams({
        action:          'send',
        body,
        conversation_id: activeConvId,
        mechanic_id:     activeMechId,
        booking_id:      OPEN_BOOKING_ID
    });

    try {
        const res  = await fetch(API, {
            method:  'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body:    params
        });
        const data = await res.json();
        if (data.success) {
            if (!activeConvId && data.conversation_id) {
                activeConvId = data.conversation_id;
                loadConvList();
            }
            fetchMessages();
        }
    } catch(e) {}

    btn.disabled = false;
    ta.focus();
}

// ── Refresh sidebar ───────────────────────────────────────────
async function refreshSidebarUnread() {
    try {
        const res  = await fetch(API, {
            method:  'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body:    'action=conversations'
        });
        const data = await res.json();
        convData   = data.conversations || [];

        if (!document.getElementById('convSearch').value.trim()) {
            renderConvList(convData);
            document.querySelectorAll('.conv-item').forEach(el =>
                el.classList.toggle('active', parseInt(el.dataset.id) === activeConvId));
        }
    } catch(e) {}
}

// ── Mechanic Search ───────────────────────────────────────────
async function searchMechanics(q) {
    const listEl = document.getElementById('searchResultsList');
    listEl.innerHTML = '<div class="search-spinner"><i class="fas fa-spinner fa-spin"></i> Searching…</div>';
    document.getElementById('searchResults').style.display = 'block';

    try {
        const res  = await fetch(API, {
            method:  'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body:    `action=search_mechanics&q=${encodeURIComponent(q)}`
        });
        const data = await res.json();
        renderSearchResults(data.mechanics || []);
    } catch(e) {
        listEl.innerHTML = '<div class="search-spinner">Search failed. Try again.</div>';
    }
}

function renderSearchResults(mechanics) {
    const listEl = document.getElementById('searchResultsList');
    if (!mechanics.length) {
        listEl.innerHTML = '<div class="conv-empty">No mechanics found.</div>';
        return;
    }
    listEl.innerHTML = mechanics.map(m => {
        const existing = convData.find(c => parseInt(c.mechanic_id) === parseInt(m.id));
        const badge = existing
            ? `<span class="search-new-badge" style="color:#7a8499"><i class="fas fa-comment"></i> Existing</span>`
            : `<span class="search-new-badge"><i class="fas fa-plus-circle"></i> New Chat</span>`;
        return `
            <div class="conv-item search-result-item"
                 onclick="startConvFromSearch(${m.id}, '${escHtml(m.full_name)}', '${escHtml(m.profile_photo || '')}')">
                ${avatarHtml(m.full_name, m.profile_photo, 'conv-avatar')}
                <div class="conv-info">
                    <div class="conv-name">${escHtml(m.full_name)}</div>
                    <div class="conv-preview">${escHtml(m.specialization || 'Mechanic')}</div>
                </div>
                ${badge}
            </div>
        `;
    }).join('');
}

function startConvFromSearch(mechId, name, photo) {
    clearSearch();
    const existing = convData.find(c => parseInt(c.mechanic_id) === mechId);
    if (existing) {
        openConv(parseInt(existing.id), mechId, name, photo);
        return;
    }
    activeConvId  = 0;
    activeMechId  = mechId;
    otherName     = name;
    otherPhoto    = photo;
    lastMsgId     = 0;
    lastDateLabel = '';
    clearInterval(pollTimer);
    document.querySelectorAll('.conv-item').forEach(el => el.classList.remove('active'));
    buildChatPanel(name, photo);
}

function clearSearch() {
    const input = document.getElementById('convSearch');
    input.value = '';
    document.getElementById('searchResults').style.display = 'none';
    document.getElementById('searchResultsList').innerHTML = '';
    document.getElementById('searchClear').style.display = 'none';
    renderConvList(convData);
}

// ── Search input listener ─────────────────────────────────────
document.getElementById('convSearch').addEventListener('input', function () {
    const q        = this.value.trim();
    const clearBtn = document.getElementById('searchClear');

    if (!q) {
        clearSearch();
        return;
    }

    clearBtn.style.display = 'block';

    const filtered = convData.filter(c =>
        (c.other_name || '').toLowerCase().includes(q.toLowerCase()));
    renderConvList(filtered);

    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => searchMechanics(q), 300);
});

// ── Init ─────────────────────────────────────────────────────
loadConvList();
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>