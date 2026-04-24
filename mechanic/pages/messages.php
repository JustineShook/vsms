<?php
/**
 * mechanic/pages/messages.php
 */
require_once __DIR__ . '/../includes/header.php';

$open_customer_id = isset($_GET['customer_id']) ? (int) $_GET['customer_id'] : 0;
$open_booking_id  = isset($_GET['booking_id'])  ? (int) $_GET['booking_id']  : 0;

// Resolve pre-open conversation id
$open_conv_id = 0;
if ($open_customer_id) {
    $s = $conn->prepare("SELECT id FROM conversations WHERE customer_id = ? AND mechanic_id = ?");
    $s->execute([$open_customer_id, $mechanic_id]);
    $open_conv_id = (int) $s->fetchColumn();
}

// My avatar photo URL
$my_photo_url = !empty($mechanic['profile_photo'])
    ? '/VSMS/' . ltrim(str_replace('\\', '/', $mechanic['profile_photo']), '/')
    : '';
?>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const t = document.getElementById('page-title');
    const s = document.getElementById('page-sub');
    if (t) t.textContent = 'Messages';
    if (s) s.textContent = 'Chat with your customers';
});
</script>

<style>
.msg-wrap {
    display: flex;
    height: calc(100vh - 80px);
    background: #f4f6f8;
    overflow: hidden;
    border-radius: 10px;
    box-shadow: 0 2px 12px rgba(0,0,0,.06);
    margin: 0 1.5rem 1.5rem;
}
.msg-sidebar {
    width: 290px; min-width: 250px;
    background: #fff;
    border-right: 1px solid #e8ebf2;
    display: flex; flex-direction: column;
    flex-shrink: 0;
}
.msg-sidebar-head {
    padding: 1rem 1rem .75rem;
    font-size: .95rem; font-weight: 700; color: #1a2540;
    border-bottom: 1px solid #e8ebf2;
    display: flex; align-items: center; gap: .5rem;
}
.msg-sidebar-head i { color: #f5793a; font-size: .9rem; }
.msg-search { padding: .55rem .9rem; border-bottom: 1px solid #f0f2f6; }
.msg-search input {
    width: 100%; padding: .4rem .75rem;
    border: 1px solid #dde1ec; border-radius: 20px;
    font-size: .8rem; background: #f7f8fc; outline: none;
    font-family: inherit; color: #1a2540; transition: border .18s;
    box-sizing: border-box;
}
.msg-search input:focus { border-color: #f5793a; background: #fff; }
.conv-list { flex: 1; overflow-y: auto; }
.conv-item {
    display: flex; align-items: center; gap: .7rem;
    padding: .7rem .9rem; cursor: pointer;
    border-bottom: 1px solid #f4f5fa; transition: background .13s;
}
.conv-item:hover  { background: #fef5f0; }
.conv-item.active { background: #fff0e8; border-left: 3px solid #f5793a; }
.conv-av {
    width: 40px; height: 40px; border-radius: 50%;
    background: #f5793a; color: #fff;
    font-size: .78rem; font-weight: 700;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0; overflow: hidden;
}
.conv-av img { width: 100%; height: 100%; object-fit: cover; }
.conv-info { flex: 1; min-width: 0; }
.conv-name {
    font-size: .85rem; font-weight: 600; color: #1a2540;
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}
.conv-prev {
    font-size: .74rem; color: #8a91a8;
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    margin-top: 2px;
}
.conv-meta { display: flex; flex-direction: column; align-items: flex-end; gap: 4px; }
.conv-time { font-size: .67rem; color: #b0b8cc; }
.conv-unread {
    background: #f5793a; color: #fff;
    border-radius: 20px; font-size: .66rem;
    padding: 1px 7px; font-weight: 700;
}
.conv-empty { padding: 2rem 1rem; text-align: center; color: #b0b8cc; font-size: .82rem; line-height: 1.6; }
.msg-chat { flex: 1; display: flex; flex-direction: column; background: #f8f9fc; min-width: 0; }
.chat-header {
    padding: .8rem 1.2rem; background: #fff;
    border-bottom: 1px solid #e8ebf2;
    display: flex; align-items: center; gap: .8rem;
    min-height: 60px; flex-shrink: 0;
}
.chat-header-name { font-size: .9rem; font-weight: 700; color: #1a2540; }
.chat-header-sub  { font-size: .72rem; color: #8a91a8; margin-top: 1px; }
.chat-messages {
    flex: 1; overflow-y: auto;
    padding: 1.1rem 1.2rem;
    display: flex; flex-direction: column; gap: .55rem;
}
.chat-placeholder {
    flex: 1; display: flex; flex-direction: column;
    align-items: center; justify-content: center;
    color: #c4cad8; gap: .65rem;
}
.chat-placeholder i { font-size: 2.8rem; }
.chat-placeholder p { font-size: .85rem; }
.chat-empty-inner { margin: auto; text-align: center; color: #c4cad8; }
.chat-empty-inner i { font-size: 2rem; display: block; margin-bottom: .5rem; }
.chat-empty-inner p { font-size: .82rem; }
.bubble-row { display: flex; align-items: flex-end; gap: .45rem; }
.bubble-row.me { flex-direction: row-reverse; }
.bav {
    width: 26px; height: 26px; border-radius: 50%;
    background: #f5793a; color: #fff;
    font-size: .62rem; font-weight: 700;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0; overflow: hidden;
}
.bav.me-av { background: #3b82f6; }
.bav img   { width: 100%; height: 100%; object-fit: cover; }

/* ── FIXED: bubble no longer collapses to single characters ── */
.bubble {
    max-width: 62%;
    min-width: 60px;
    width: fit-content;
    padding: .55rem .85rem;
    border-radius: 17px;
    font-size: .845rem;
    line-height: 1.45;
    word-break: break-word;
    overflow-wrap: anywhere;
    white-space: pre-wrap;
}
.bubble.them {
    background: #fff; border: 1px solid #e8ebf2;
    color: #1a2540; border-bottom-left-radius: 3px;
}
.bubble.me { background: #f5793a; color: #fff; border-bottom-right-radius: 3px; }
.bubble-time { font-size: .62rem; color: #b8bed0; margin-top: 2px; padding: 0 3px; }
.bubble-row.me .bubble-time { text-align: right; }
.date-sep { text-align: center; font-size: .7rem; color: #b0b8cc; margin: .4rem 0; }
.date-sep::before, .date-sep::after {
    content: ''; display: inline-block;
    width: 50px; height: 1px;
    background: #e8ebf2; vertical-align: middle; margin: 0 .45rem;
}
.chat-inputbar {
    padding: .7rem 1.2rem; background: #fff;
    border-top: 1px solid #e8ebf2;
    display: flex; align-items: center; gap: .55rem; flex-shrink: 0;
}
.chat-inputbar textarea {
    flex: 1; border: 1px solid #dde1ec; border-radius: 20px;
    padding: .5rem .95rem; font-size: .845rem;
    resize: none; outline: none; max-height: 100px;
    overflow-y: auto; line-height: 1.45;
    font-family: inherit; background: #f7f8fc;
    transition: border .18s; color: #1a2540;
}
.chat-inputbar textarea:focus { border-color: #f5793a; background: #fff; }
.btn-send {
    width: 40px; height: 40px; border-radius: 50%;
    background: #f5793a; color: #fff;
    border: none; cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    font-size: .9rem; flex-shrink: 0;
    transition: background .15s, transform .1s;
}
.btn-send:hover  { background: #e0682a; }
.btn-send:active { transform: scale(.92); }
.btn-send:disabled { background: #f7c4a8; cursor: not-allowed; }
</style>

<div class="msg-wrap">

    <div class="msg-sidebar">
        <div class="msg-sidebar-head">
            <i class="fas fa-comments"></i> Conversations
        </div>
        <div class="msg-search">
            <input type="text" id="convSearch" placeholder="Search customers…">
        </div>
        <div class="conv-list" id="convList">
            <div class="conv-empty">Loading…</div>
        </div>
    </div>

    <div class="msg-chat" id="chatPanel">
        <div class="chat-placeholder" id="noConvMsg">
            <i class="fas fa-comment-dots"></i>
            <p>Select a conversation to start chatting</p>
        </div>
    </div>

</div>

<script>
const API      = '/VSMS/api/messages.php';
const MY_UID   = <?= (int) $user_id ?>;
const MY_INIT  = '<?= addslashes(htmlspecialchars($initials ?? '')) ?>';
const MY_PHOTO = '<?= addslashes($my_photo_url) ?>';

let activeConvId = 0;
let activeCustId = 0;
let lastMsgId    = 0;
let pollTimer    = null;
let convData     = [];
let otherName    = '';
let otherPhoto   = '';
let lastDateLbl  = '';

// ── Utils ─────────────────────────────────────────────
function esc(s) {
    return String(s || '').replace(/&/g,'&amp;').replace(/</g,'&lt;')
                          .replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}
function initials(n) {
    const w = (n || '').trim().split(/\s+/);
    return w.length >= 2 ? (w[0][0] + w[w.length-1][0]).toUpperCase() : (n || '').slice(0,2).toUpperCase();
}
function resolvePhoto(p) {
    if (!p) return '';
    return p.startsWith('/VSMS/') ? p : '/VSMS/' + p.replace(/^\/+/, '');
}
function avHtml(name, photo, extraCls = '') {
    const url = resolvePhoto(photo);
    if (url) return `<div class="bav ${extraCls}"><img src="${url}" alt=""></div>`;
    return `<div class="bav ${extraCls}">${initials(name)}</div>`;
}
function convAvHtml(name, photo) {
    const url = resolvePhoto(photo);
    if (url) return `<div class="conv-av"><img src="${url}" alt=""></div>`;
    return `<div class="conv-av">${initials(name)}</div>`;
}
function timeAgo(ts) {
    if (!ts) return '';
    const d   = new Date(ts.replace(' ', 'T'));
    const sec = Math.floor((Date.now() - d) / 1000);
    if (sec < 60)    return 'just now';
    if (sec < 3600)  return Math.floor(sec / 60) + 'm ago';
    if (sec < 86400) return Math.floor(sec / 3600) + 'h ago';
    return d.toLocaleDateString();
}

// ── Load conversation list ────────────────────────────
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

        <?php if ($open_customer_id): ?>
        const ex = convData.find(c => parseInt(c.customer_id) === <?= $open_customer_id ?>);
        if (ex) {
            openConv(parseInt(ex.id), <?= $open_customer_id ?>, ex.other_name, ex.other_photo);
        } else {
            activeCustId = <?= $open_customer_id ?>;
            buildPanel('Customer', '');
        }
        <?php elseif ($open_conv_id): ?>
        const ex2 = convData.find(c => parseInt(c.id) === <?= $open_conv_id ?>);
        if (ex2) openConv(<?= $open_conv_id ?>, parseInt(ex2.customer_id), ex2.other_name, ex2.other_photo);
        <?php endif; ?>

    } catch(e) {
        document.getElementById('convList').innerHTML =
            '<div class="conv-empty">Failed to load conversations.</div>';
    }
}

function renderConvList(list) {
    const el = document.getElementById('convList');
    if (!list.length) {
        el.innerHTML = '<div class="conv-empty">No conversations yet.<br>Customers will appear here when they message you.</div>';
        return;
    }
    el.innerHTML = list.map(c => `
        <div class="conv-item ${parseInt(c.id) === activeConvId ? 'active' : ''}"
             data-id="${c.id}" data-cust="${c.customer_id}"
             data-name="${esc(c.other_name)}" data-photo="${esc(c.other_photo || '')}"
             onclick="convClick(this)">
            ${convAvHtml(c.other_name, c.other_photo)}
            <div class="conv-info">
                <div class="conv-name">${esc(c.other_name)}</div>
                <div class="conv-prev">${esc(c.last_msg || 'No messages yet')}</div>
            </div>
            <div class="conv-meta">
                <span class="conv-time">${timeAgo(c.last_at)}</span>
                ${parseInt(c.unread) > 0 ? `<span class="conv-unread">${c.unread}</span>` : ''}
            </div>
        </div>
    `).join('');
}

function convClick(el) {
    openConv(parseInt(el.dataset.id), parseInt(el.dataset.cust), el.dataset.name, el.dataset.photo);
}

// ── Open / switch conversation ────────────────────────
function openConv(convId, custId, name, photo) {
    activeConvId = convId;
    activeCustId = custId;
    otherName    = name;
    otherPhoto   = photo;
    lastMsgId    = 0;
    lastDateLbl  = '';
    clearInterval(pollTimer);
    document.querySelectorAll('.conv-item').forEach(e =>
        e.classList.toggle('active', parseInt(e.dataset.id) === convId));
    buildPanel(name, photo);
    fetchMessages();
    pollTimer = setInterval(fetchMessages, 3000);
}

// ── Build chat panel HTML ─────────────────────────────
function buildPanel(name, photo) {
    document.getElementById('chatPanel').innerHTML = `
        <div class="chat-header">
            ${convAvHtml(name, photo)}
            <div>
                <div class="chat-header-name">${esc(name)}</div>
                <div class="chat-header-sub">Customer</div>
            </div>
        </div>
        <div class="chat-messages" id="chatMessages">
            <div class="chat-empty-inner">
                <i class="fas fa-comment-smile"></i>
                <p>No messages yet — say hello!</p>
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
        ta.style.height = Math.min(ta.scrollHeight, 100) + 'px';
    });
    ta.addEventListener('keydown', e => {
        if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); sendMessage(); }
    });
    ta.focus();
}

// ── Fetch & render messages ───────────────────────────
async function fetchMessages() {
    if (!activeConvId) return;
    try {
        const res  = await fetch(`${API}?action=fetch&conversation_id=${activeConvId}&since_id=${lastMsgId}`);
        const data = await res.json();
        if ((data.messages || []).length) appendMessages(data.messages);
    } catch (e) {}
}

function appendMessages(msgs) {
    const box = document.getElementById('chatMessages');
    if (!box) return;
    const ph = box.querySelector('.chat-empty-inner');
    if (ph) ph.remove();

    msgs.forEach(m => {
        const isMe = parseInt(m.sender_id) === MY_UID;
        const d    = new Date(m.created_at.replace(' ', 'T'));
        const dl   = d.toDateString();

        if (dl !== lastDateLbl) {
            lastDateLbl = dl;
            const sep = document.createElement('div');
            sep.className   = 'date-sep';
            sep.textContent = dl === new Date().toDateString() ? 'Today' : d.toLocaleDateString();
            box.appendChild(sep);
        }

        const row = document.createElement('div');
        row.className = 'bubble-row ' + (isMe ? 'me' : 'them');

        const myAvHtml = MY_PHOTO
            ? `<div class="bav me-av"><img src="${MY_PHOTO}" alt=""></div>`
            : `<div class="bav me-av">${MY_INIT}</div>`;

        // ── FIXED: wrapper div has max-width so bubble doesn't collapse ──
        row.innerHTML = `
            ${!isMe ? avHtml(otherName, otherPhoto) : ''}
            <div style="max-width:62%;display:flex;flex-direction:column;">
                <div class="bubble ${isMe ? 'me' : 'them'}">${esc(m.body)}</div>
                <div class="bubble-time">${m.time_fmt}</div>
            </div>
            ${isMe ? myAvHtml : ''}
        `;
        box.appendChild(row);
        lastMsgId = Math.max(lastMsgId, parseInt(m.id));
    });

    box.scrollTop = box.scrollHeight;
    refreshSidebar();
}

// ── Send message ──────────────────────────────────────
async function sendMessage() {
    const ta   = document.getElementById('msgInput');
    const btn  = document.getElementById('btnSend');
    const body = ta.value.trim();
    if (!body) return;

    btn.disabled = true;
    ta.value = ''; ta.style.height = 'auto';

    const p = new URLSearchParams({
        action:          'send',
        body,
        conversation_id: activeConvId,
        customer_id:     activeCustId,
        booking_id:      <?= (int) $open_booking_id ?>
    });

    try {
        const res  = await fetch(API, {
            method:  'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body:    p
        });
        const data = await res.json();
        if (data.success) {
            if (!activeConvId && data.conversation_id) {
                activeConvId = data.conversation_id;
                loadConvList();
            }
            fetchMessages();
        }
    } catch (e) {}

    btn.disabled = false;
    ta.focus();
}

// ── Refresh sidebar unread counts ─────────────────────
async function refreshSidebar() {
    try {
        const res  = await fetch(API, {
            method:  'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body:    'action=conversations'
        });
        const data = await res.json();
        convData   = data.conversations || [];
        renderConvList(convData);
        document.querySelectorAll('.conv-item').forEach(e =>
            e.classList.toggle('active', parseInt(e.dataset.id) === activeConvId));
    } catch(e) {}
}

// ── Search filter ─────────────────────────────────────
document.getElementById('convSearch').addEventListener('input', function () {
    const q = this.value.toLowerCase();
    renderConvList(convData.filter(c => (c.other_name || '').toLowerCase().includes(q)));
});

// ── Boot ──────────────────────────────────────────────
loadConvList();
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>