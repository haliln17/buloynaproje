<?php
$pageTitle = 'Sohbet';
$extraHead = '
<style>
#msg-list { scrollbar-width: thin; scrollbar-color: #ddd6fe transparent; }
#msg-list::-webkit-scrollbar { width: 4px; }
#msg-list::-webkit-scrollbar-thumb { background: #ddd6fe; border-radius: 2px; }
.msg-bubble { max-width: 75%; word-break: break-word; }
@keyframes pulse-ring {
    0% { box-shadow: 0 0 0 0 rgba(124,58,237,0.5); }
    70% { box-shadow: 0 0 0 14px rgba(124,58,237,0); }
    100% { box-shadow: 0 0 0 0 rgba(124,58,237,0); }
}
.pulse-ring { animation: pulse-ring 1.5s ease-out infinite; }
</style>
<script src="https://unpkg.com/peerjs@1.5.4/dist/peerjs.min.js"></script>
';
ob_start();
?>

<!-- Gelen Arama Modal -->
<div id="incoming-call-modal" class="hidden fixed inset-0 z-[300] flex items-end sm:items-center justify-center p-4">
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="rejectCall()"></div>
    <div class="relative bg-white rounded-3xl shadow-2xl p-6 w-full max-w-sm text-center z-10">
        <div class="w-16 h-16 bg-brand-100 rounded-full flex items-center justify-center mx-auto mb-3 pulse-ring">
            <svg class="w-8 h-8 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
            </svg>
        </div>
        <p class="text-gray-500 text-sm mb-1">Sesli Arama</p>
        <p id="incoming-caller" class="text-gray-900 font-bold text-xl mb-6">...</p>
        <div class="flex gap-3">
            <button onclick="rejectCall()"
                class="flex-1 flex flex-col items-center gap-1.5 py-3 bg-red-50 hover:bg-red-100 rounded-2xl transition">
                <div class="w-12 h-12 bg-red-500 rounded-full flex items-center justify-center">
                    <svg class="w-5 h-5 text-white rotate-135" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/>
                    </svg>
                </div>
                <span class="text-xs font-semibold text-red-600">Reddet</span>
            </button>
            <button onclick="acceptCall()"
                class="flex-1 flex flex-col items-center gap-1.5 py-3 bg-green-50 hover:bg-green-100 rounded-2xl transition">
                <div class="w-12 h-12 bg-green-500 rounded-full flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/>
                    </svg>
                </div>
                <span class="text-xs font-semibold text-green-600">Kabul Et</span>
            </button>
        </div>
    </div>
</div>

<div class="max-w-3xl mx-auto" style="height: calc(100vh - 64px); display: flex; flex-direction: column;">

    <!-- Chat Header -->
    <div id="chat-header" class="bg-white border-b border-gray-200 px-4 py-3 flex items-center gap-3 shrink-0 shadow-sm">
        <a href="/mesajlar" class="text-gray-400 hover:text-gray-700 transition mr-1 p-1 rounded-lg hover:bg-gray-100">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <div class="relative">
            <img id="chat-avatar" src="/assets/img/default-avatar.svg" onerror="this.src='/assets/img/default-avatar.svg'"
                class="w-9 h-9 rounded-full object-cover bg-gray-100">
            <span id="chat-online-dot" class="hidden absolute -bottom-0.5 -right-0.5 w-3 h-3 bg-green-500 border-2 border-white rounded-full"></span>
        </div>
        <div class="flex-1 min-w-0">
            <p id="chat-username" class="text-gray-900 font-bold text-sm">...</p>
            <p id="chat-listing" class="text-xs text-gray-400 truncate"></p>
        </div>
        <!-- Sesli Arama Butonu -->
        <button id="call-btn" onclick="startCall()" title="Sesli Arama"
            class="p-2 rounded-xl text-gray-400 hover:text-brand-600 hover:bg-brand-50 transition shrink-0">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
            </svg>
        </button>
        <a id="chat-profile-link" href="#" class="text-xs text-brand-600 hover:text-brand-700 font-semibold transition">Profil</a>
    </div>

    <!-- Aktif Arama Paneli -->
    <div id="call-panel" class="hidden bg-brand-600 text-white px-4 py-2.5 flex items-center gap-3 shrink-0">
        <div class="w-2 h-2 bg-green-400 rounded-full animate-pulse shrink-0"></div>
        <div class="flex-1 min-w-0">
            <p id="call-status" class="text-sm font-semibold">Aranıyor...</p>
            <p id="call-timer" class="text-xs text-brand-200">00:00</p>
        </div>
        <button id="mute-btn" onclick="toggleMute()"
            class="px-3 py-1.5 bg-brand-500 hover:bg-brand-400 rounded-xl text-xs font-semibold transition">
            🎤 Sessiz
        </button>
        <button onclick="endCall()"
            class="px-3 py-1.5 bg-red-500 hover:bg-red-400 rounded-xl text-xs font-semibold transition flex items-center gap-1">
            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24">
                <path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/>
            </svg>
            Kapat
        </button>
    </div>

    <!-- Mesajlar -->
    <div id="msg-list" class="flex-1 overflow-y-auto px-4 py-4 space-y-2 bg-gray-50">
        <div class="text-center text-gray-400 text-sm py-10">
            <div class="inline-block w-6 h-6 border-2 border-brand-300 border-t-brand-600 rounded-full animate-spin mb-2"></div>
            <p>Yükleniyor...</p>
        </div>
    </div>

    <!-- Input -->
    <div class="bg-white border-t border-gray-200 px-4 py-3 shrink-0">
        <form id="msg-form" class="flex gap-2">
            <input id="msg-input" type="text" placeholder="Mesajını yaz..."
                autocomplete="off" maxlength="2000"
                class="flex-1 bg-gray-100 border border-transparent focus:border-brand-300 focus:bg-white text-gray-900 rounded-full px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-200 placeholder-gray-400 transition">
            <button type="submit"
                class="bg-brand-600 hover:bg-brand-700 text-white font-semibold px-4 py-2.5 rounded-full transition shadow-sm shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
            </button>
        </form>
    </div>
</div>

<audio id="remote-audio" autoplay playsinline style="display:none"></audio>

<script>
const CONV_ID = <?= (int)($convId ?? 0) ?>;
const DEFAULT_AVT = '/assets/img/default-avatar.svg';
let lastMsgTime = null;
let myId = null;
let otherUser = null;
let pollingInterval = null;

// ── Mesajlaşma ───────────────────────────────────────────────

async function initChat() {
    const meR = await fetch('/api/me');
    if (!meR.ok) { location.href = '/giris'; return; }
    const { data: me } = await meR.json();
    myId = me.id;

    await loadMessages(true);
    api.post(`/api/conversations/${CONV_ID}/messages/read`).catch(() => {});

    pollingInterval = setInterval(() => loadMessages(false), 4000);
    startIncomingPoll();
}

async function loadMessages(initial) {
    const url = lastMsgTime
        ? `/api/conversations/${CONV_ID}/messages?after=${encodeURIComponent(lastMsgTime)}`
        : `/api/conversations/${CONV_ID}/messages?limit=60`;

    const r = await fetch(url);
    if (r.status === 404) {
        document.getElementById('msg-list').innerHTML = '<div class="text-center text-red-400 py-8 text-sm">Konuşma bulunamadı</div>';
        clearInterval(pollingInterval);
        return;
    }
    const { data: msgs } = await r.json();
    if (!msgs || !msgs.length) {
        if (initial) {
            document.getElementById('msg-list').innerHTML = '<div class="text-center text-gray-400 text-sm py-8">Henüz mesaj yok. İlk mesajı sen gönder!</div>';
        }
        return;
    }

    const list = document.getElementById('msg-list');
    const wasAtBottom = list.scrollHeight - list.scrollTop <= list.clientHeight + 60;

    if (initial) {
        list.innerHTML = '';
        const other = msgs.find(m => m.sender_id !== myId);
        if (other) updateHeader(other);
    }

    msgs.forEach(m => {
        if (m.sender_id !== myId && !otherUser) updateHeader(m);
        list.appendChild(renderMessage(m));
        lastMsgTime = m.created_at;
    });

    if (initial || wasAtBottom) list.scrollTop = list.scrollHeight;
    if (!initial) api.post(`/api/conversations/${CONV_ID}/messages/read`).catch(() => {});
}

function renderMessage(m) {
    const isMine = m.sender_id === myId;
    const div = document.createElement('div');
    div.className = `flex ${isMine ? 'justify-end' : 'justify-start'} items-end gap-2`;
    div.innerHTML = `
        ${!isMine ? `<img src="${m.avatar || DEFAULT_AVT}" onerror="this.src='${DEFAULT_AVT}'" class="w-7 h-7 rounded-full mb-1 shrink-0 object-cover bg-gray-200">` : ''}
        <div class="msg-bubble ${isMine
            ? 'bg-brand-600 text-white rounded-2xl rounded-br-sm'
            : 'bg-white border border-gray-200 text-gray-800 rounded-2xl rounded-bl-sm shadow-sm'} px-4 py-2.5">
            <p class="text-sm leading-relaxed">${escHtml(m.body)}</p>
            <p class="text-xs ${isMine ? 'text-brand-200' : 'text-gray-400'} mt-1 text-right">${formatTime(m.created_at)}</p>
        </div>
    `;
    return div;
}

function updateHeader(m) {
    otherUser = { id: m.sender_id, username: m.username, avatar: m.avatar };
    document.getElementById('chat-username').textContent = m.username || '';
    document.getElementById('chat-profile-link').href = `/profil/${m.username || ''}`;
    if (m.avatar) document.getElementById('chat-avatar').src = m.avatar;
    document.title = `${m.username} | Sohbet | Buloyna`;
}

function formatTime(dt) {
    if (!dt) return '';
    return new Date(dt).toLocaleTimeString('tr-TR', { hour: '2-digit', minute: '2-digit' });
}

function escHtml(s) {
    if (!s) return '';
    return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

document.getElementById('msg-form').addEventListener('submit', async e => {
    e.preventDefault();
    const input = document.getElementById('msg-input');
    const body = input.value.trim();
    if (!body) return;
    input.value = '';
    input.focus();

    try {
        const res = await api.post(`/api/conversations/${CONV_ID}/messages`, { body });
        const list = document.getElementById('msg-list');
        list.appendChild(renderMessage(res.data));
        list.scrollTop = list.scrollHeight;
        lastMsgTime = res.data.created_at;
    } catch(e) {
        showToast(e.message || 'Mesaj gönderilemedi', 'error');
    }
});

document.getElementById('msg-input').addEventListener('keydown', e => {
    if (e.key === 'Enter' && !e.shiftKey) {
        e.preventDefault();
        document.getElementById('msg-form').requestSubmit();
    }
});

// ── Sesli Arama ─────────────────────────────────────────────

const callState = {
    id: null,
    role: null,
    peer: null,
    myPeerId: null,
    conn: null,
    stream: null,
    statusInterval: null,
};

let incomingPollInterval = null;
let isMuted = false;
let callTimerInterval = null;
let callSeconds = 0;

// Arama başlat (caller)
async function startCall() {
    if (callState.id) { showToast('Zaten bir aramada bağlısın', 'error'); return; }

    if (typeof Peer === 'undefined') {
        showToast('PeerJS yüklenemedi, sayfayı yenileyin', 'error');
        return;
    }
    if (!window.isSecureContext || !navigator.mediaDevices) {
        showToast('Sesli arama yalnızca HTTPS bağlantısında çalışır. Yöneticiye başvurun.', 'error');
        return;
    }

    let stream;
    try {
        stream = await navigator.mediaDevices.getUserMedia({ audio: true, video: false });
    } catch(e) {
        if (e.name === 'NotAllowedError' || e.name === 'PermissionDeniedError') {
            showToast('Mikrofon izni reddedildi. Tarayıcı ayarlarından izin ver.', 'error');
        } else if (e.name === 'NotFoundError') {
            showToast('Mikrofon bulunamadı.', 'error');
        } else {
            showToast('Mikrofon erişimi sağlanamadı: ' + e.message, 'error');
        }
        return;
    }

    callState.stream = stream;
    const peer = new Peer(undefined, { debug: 0 });
    callState.peer = peer;

    peer.on('open', async (peerId) => {
        callState.myPeerId = peerId;
        try {
            const res = await api.post('/api/calls', {
                conversation_id: CONV_ID,
                peer_id: peerId
            });
            callState.id    = res.data.call_id;
            callState.role  = 'caller';
            document.getElementById('call-btn').disabled = true;
            setCallStatus('calling');
            callState.statusInterval = setInterval(pollCallStatus, 2500);
        } catch(e) {
            showToast(e.message || 'Arama başlatılamadı', 'error');
            endCallLocally();
        }
    });

    // Callee bizi aradığında (callee accepted → caller calls callee but actually PeerJS caller
    // calls callee after accept. Let's handle incoming PeerJS calls too, just in case.)
    peer.on('call', (inCall) => {
        callState.conn = inCall;
        inCall.answer(callState.stream);
        inCall.on('stream', remoteStream => {
            attachRemoteAudio(remoteStream);
            setCallStatus('active');
        });
        inCall.on('close', () => endCallLocally());
        inCall.on('error', () => endCallLocally());
    });

    peer.on('error', err => {
        showToast('Bağlantı hatası: ' + err.type, 'error');
        endCallLocally();
    });
}

// Caller: sunucudan callee'nin kabul ettiğini öğren
async function pollCallStatus() {
    if (!callState.id) return;
    try {
        const res = await api.get(`/api/calls/${callState.id}/status`);
        const { status, callee_peer_id } = res.data;

        if (status === 'accepted' && callee_peer_id && callState.role === 'caller') {
            clearInterval(callState.statusInterval);
            setCallStatus('connecting');
            // Caller calls callee via PeerJS
            const outCall = callState.peer.call(callee_peer_id, callState.stream);
            if (!outCall) { endCallLocally(); return; }
            callState.conn = outCall;
            outCall.on('stream', remoteStream => {
                attachRemoteAudio(remoteStream);
                setCallStatus('active');
            });
            outCall.on('close', () => endCallLocally());
            outCall.on('error', () => endCallLocally());
        } else if (['rejected','missed','ended','canceled'].includes(status)) {
            clearInterval(callState.statusInterval);
            const labels = { rejected: 'Arama reddedildi', missed: 'Cevap yok', ended: 'Arama bitti', canceled: 'Arama iptal edildi' };
            showToast(labels[status] || 'Arama sona erdi', 'error');
            endCallLocally();
        }
    } catch(e) {}
}

// Gelen arama polling (callee)
function startIncomingPoll() {
    clearInterval(incomingPollInterval);
    incomingPollInterval = setInterval(checkIncoming, 3500);
}

async function checkIncoming() {
    if (callState.id) return; // Zaten aramada
    try {
        const r = await fetch('/api/calls/incoming');
        const { data: call } = await r.json();
        if (!call || !call.id) return;
        clearInterval(incomingPollInterval);
        showIncomingModal(call);
    } catch(e) {}
}

function showIncomingModal(call) {
    window.__pendingCall = call;
    document.getElementById('incoming-caller').textContent = call.username || 'Bilinmeyen';
    document.getElementById('incoming-call-modal').classList.remove('hidden');
}

// Aramayı kabul et (callee)
async function acceptCall() {
    const call = window.__pendingCall;
    if (!call) return;
    document.getElementById('incoming-call-modal').classList.add('hidden');

    if (!window.isSecureContext || !navigator.mediaDevices) {
        showToast('Sesli arama yalnızca HTTPS bağlantısında çalışır.', 'error');
        await api.post(`/api/calls/${call.id}/reject`).catch(() => {});
        window.__pendingCall = null;
        startIncomingPoll();
        return;
    }

    let stream;
    try {
        stream = await navigator.mediaDevices.getUserMedia({ audio: true, video: false });
    } catch(e) {
        if (e.name === 'NotAllowedError' || e.name === 'PermissionDeniedError') {
            showToast('Mikrofon izni reddedildi. Tarayıcı ayarlarından izin ver.', 'error');
        } else {
            showToast('Mikrofon erişimi sağlanamadı: ' + e.message, 'error');
        }
        await api.post(`/api/calls/${call.id}/reject`).catch(() => {});
        window.__pendingCall = null;
        startIncomingPoll();
        return;
    }

    callState.stream = stream;
    const peer = new Peer(undefined, { debug: 0 });
    callState.peer = peer;
    callState.role  = 'callee';
    callState.id    = call.id;

    peer.on('open', async (peerId) => {
        callState.myPeerId = peerId;
        try {
            await api.post(`/api/calls/${call.id}/accept`, { peer_id: peerId });
            setCallStatus('connecting');
        } catch(e) {
            showToast('Arama kabul edilemedi', 'error');
            endCallLocally();
            return;
        }
    });

    // Caller bizim PeerJS ID'mizi aldı ve bizi arayacak
    peer.on('call', (inCall) => {
        callState.conn = inCall;
        inCall.answer(callState.stream);
        inCall.on('stream', remoteStream => {
            attachRemoteAudio(remoteStream);
            setCallStatus('active');
        });
        inCall.on('close', () => endCallLocally());
        inCall.on('error', () => endCallLocally());
    });

    peer.on('error', err => {
        showToast('Bağlantı hatası: ' + err.type, 'error');
        endCallLocally();
    });

    window.__pendingCall = null;
}

// Aramayı reddet (callee)
async function rejectCall() {
    const call = window.__pendingCall;
    document.getElementById('incoming-call-modal').classList.add('hidden');
    if (call) {
        await api.post(`/api/calls/${call.id}/reject`).catch(() => {});
        window.__pendingCall = null;
    }
    startIncomingPoll();
}

// Aramayı sonlandır (her iki taraf)
async function endCall() {
    if (callState.id) {
        await api.post(`/api/calls/${callState.id}/end`).catch(() => {});
    }
    endCallLocally();
}

function endCallLocally() {
    clearInterval(callState.statusInterval);
    clearInterval(callTimerInterval);
    callTimerInterval = null;
    callSeconds = 0;

    if (callState.conn) { try { callState.conn.close(); } catch(e) {} callState.conn = null; }
    if (callState.peer) { try { callState.peer.destroy(); } catch(e) {} callState.peer = null; }
    if (callState.stream) {
        callState.stream.getTracks().forEach(t => t.stop());
        callState.stream = null;
    }

    callState.id = callState.role = callState.myPeerId = null;
    isMuted = false;

    document.getElementById('call-panel').classList.add('hidden');
    document.getElementById('call-btn').disabled = false;
    document.getElementById('mute-btn').textContent = '🎤 Sessiz';

    const audio = document.getElementById('remote-audio');
    if (audio) audio.srcObject = null;

    startIncomingPoll();
}

function attachRemoteAudio(stream) {
    const audio = document.getElementById('remote-audio');
    audio.srcObject = stream;
    audio.play().catch(() => {});
}

function setCallStatus(state) {
    const panel  = document.getElementById('call-panel');
    const status = document.getElementById('call-status');
    const timer  = document.getElementById('call-timer');
    panel.classList.remove('hidden');

    if (state === 'calling')    { status.textContent = 'Aranıyor...'; timer.textContent = ''; }
    if (state === 'connecting') { status.textContent = 'Bağlanıyor...'; timer.textContent = ''; }
    if (state === 'active') {
        status.textContent = 'Aktif Arama';
        callSeconds = 0;
        clearInterval(callTimerInterval);
        callTimerInterval = setInterval(() => {
            callSeconds++;
            const m = String(Math.floor(callSeconds / 60)).padStart(2, '0');
            const s = String(callSeconds % 60).padStart(2, '0');
            timer.textContent = `${m}:${s}`;
        }, 1000);
    }
}

function toggleMute() {
    if (!callState.stream) return;
    isMuted = !isMuted;
    callState.stream.getAudioTracks().forEach(t => { t.enabled = !isMuted; });
    document.getElementById('mute-btn').textContent = isMuted ? '🔇 Sesi Aç' : '🎤 Sessiz';
}

// ── Başlangıç ───────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', initChat);
window.addEventListener('beforeunload', () => {
    clearInterval(pollingInterval);
    clearInterval(incomingPollInterval);
    if (callState.id) api.post(`/api/calls/${callState.id}/end`).catch(() => {});
});
</script>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/app.php';
?>
