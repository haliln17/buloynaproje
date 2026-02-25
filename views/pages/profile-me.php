<?php
$pageTitle = 'Profilim';
ob_start();
?>

<div id="profile-loading" class="flex items-center justify-center py-24">
    <div class="w-8 h-8 border-2 border-brand-300 border-t-brand-600 rounded-full animate-spin"></div>
</div>

<div id="profile-wrap" class="hidden max-w-xl mx-auto pb-10">

    <!-- ── BANNER + AVATAR ── -->
    <div class="relative">
        <div class="h-32 bg-gradient-to-br from-brand-600 via-brand-500 to-purple-400"></div>
        <div class="absolute left-1/2 -translate-x-1/2 -bottom-12">
            <div class="relative">
                <div id="my-story-ring-wrap" onclick="handleAvatarClick()"
                     class="rounded-full cursor-pointer p-[3px] bg-gray-200">
                <img id="my-avatar" src="/assets/img/default-avatar.svg"
                     onerror="this.src='/assets/img/default-avatar.svg'"
                     class="w-24 h-24 rounded-full object-cover ring-[3px] ring-white bg-white shadow-lg block">
                </div>
                <button onclick="document.getElementById('avatar-file').click()"
                        class="absolute bottom-0 right-0 w-8 h-8 bg-brand-600 hover:bg-brand-700
                               text-white rounded-full flex items-center justify-center shadow-md transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- ── İSİM + BIO ── -->
    <div class="pt-16 px-4 text-center">
        <h1 id="prof-username" class="text-xl font-extrabold text-gray-900"></h1>
        <p id="prof-meta" class="text-sm text-gray-400 mt-0.5"></p>
        <p id="prof-bio" class="text-sm text-gray-600 mt-2 leading-relaxed hidden"></p>
    </div>

    <!-- ── STATS BAR ── -->
    <div class="flex mt-5 mx-4 bg-gray-50 rounded-2xl border border-gray-100 overflow-hidden">
        <div class="flex-1 py-3 text-center border-r border-gray-100">
            <div id="stat-posts" class="text-xl font-extrabold text-gray-900">–</div>
            <div class="text-xs text-gray-400 font-medium mt-0.5">Gönderi</div>
        </div>
        <div class="flex-1 py-3 text-center border-r border-gray-100">
            <div id="stat-followers" class="text-xl font-extrabold text-gray-900">–</div>
            <div class="text-xs text-gray-400 font-medium mt-0.5">Takipçi</div>
        </div>
        <div class="flex-1 py-3 text-center">
            <div id="stat-following" class="text-xl font-extrabold text-gray-900">–</div>
            <div class="text-xs text-gray-400 font-medium mt-0.5">Takip</div>
        </div>
    </div>

    <!-- ── DÜZENLE BUTONU ── -->
    <div class="px-4 mt-4">
        <button onclick="openEditModal()"
                class="w-full bg-white border border-gray-200 hover:bg-gray-50 text-gray-800
                       font-semibold py-2.5 rounded-xl text-sm transition">
            Profili Düzenle
        </button>
    </div>

    <!-- ── OYNADĞIM OYUNLAR ── -->
    <div id="games-section" class="mx-4 mt-4 bg-white border border-gray-100 rounded-2xl overflow-hidden hidden">
        <div class="flex items-center justify-between px-4 py-3 border-b border-gray-50">
            <span class="text-sm font-bold text-gray-800 flex items-center gap-2">
                <svg class="w-4 h-4 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 00-1-1H4a2 2 0 110-4h1a1 1 0 001-1V7a1 1 0 011-1h3a1 1 0 001-1V4z"/>
                </svg>
                Oynadığım Oyunlar
            </span>
            <button onclick="openEditModal()" class="text-xs text-brand-600 font-semibold hover:underline">Düzenle</button>
        </div>
        <div id="games-list" class="divide-y divide-gray-50"></div>
    </div>

    <!-- ── POSTS FEED ── -->
    <div class="mt-5 border-t border-gray-100 pt-4 px-4 space-y-3" id="my-posts-feed">
        <div class="text-center py-8 text-gray-400 text-sm">
            <div class="w-5 h-5 border-2 border-gray-200 border-t-brand-400 rounded-full animate-spin mx-auto mb-2"></div>
            Yükleniyor...
        </div>
    </div>
    <div id="my-posts-load-more" class="hidden text-center mt-2 px-4">
        <button onclick="loadMyPosts(true)"
                class="text-sm font-semibold text-brand-600 hover:text-brand-700 bg-brand-50
                       hover:bg-brand-100 px-6 py-2.5 rounded-xl transition w-full">
            Daha Fazla Göster
        </button>
    </div>
</div>

<!-- ── AVATAR UPLOAD ── -->
<input type="file" id="avatar-file" accept="image/*" class="hidden" onchange="uploadAvatar(this)">

<!-- ── STORY VIEWER (profil) ── -->
<div id="prof-story-viewer" class="hidden fixed inset-0 z-[600] bg-black select-none">
    <div id="psv-progress" class="absolute top-0 left-0 right-0 flex gap-1 px-3 pt-3 z-20"></div>
    <div class="absolute top-7 left-0 right-0 flex items-center justify-between px-4 z-20">
        <span id="psv-time" class="text-white/60 text-xs"></span>
        <div class="flex items-center gap-2">
            <button onclick="deleteProfStory()" class="text-white/70 hover:text-red-400 p-1.5 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
            </button>
            <button onclick="closeProfStoryViewer()" class="text-white/80 hover:text-white p-1.5 transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>
    <img id="psv-image" src="" class="absolute inset-0 w-full h-full object-contain" alt="">
    <video id="psv-video" class="absolute inset-0 w-full h-full object-contain hidden" playsinline autoplay muted loop></video>
    <div id="psv-caption" class="absolute bottom-14 left-0 right-0 px-5 text-center hidden">
        <span class="inline-block bg-black/50 text-white text-sm font-medium px-4 py-2 rounded-2xl backdrop-blur-sm"></span>
    </div>
    <div class="absolute bottom-5 right-4 flex items-center gap-1.5 bg-black/50 text-white text-xs font-semibold px-3 py-1.5 rounded-full backdrop-blur-sm">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
        </svg>
        <span id="psv-views-count">0</span>
    </div>
    <div onclick="if(profStoryIdx>0){profStoryIdx--;renderProfStory();}" class="absolute left-0 top-0 w-1/3 h-full z-10 cursor-pointer"></div>
    <div onclick="if(profStoryIdx<profStories.length-1){profStoryIdx++;renderProfStory();}else{closeProfStoryViewer();}" class="absolute right-0 top-0 w-1/3 h-full z-10 cursor-pointer"></div>
</div>

<!-- ── STORY UPLOAD (profil) ── -->
<div id="prof-story-upload" class="hidden fixed inset-0 z-[500] flex items-end sm:items-center justify-center">
    <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" onclick="closeProfStoryUpload()"></div>
    <div class="relative bg-white w-full sm:max-w-sm sm:mx-4 rounded-t-2xl sm:rounded-2xl shadow-2xl z-10 overflow-hidden">
        <div class="flex items-center justify-between px-4 py-3.5 border-b border-gray-100">
            <button onclick="closeProfStoryUpload()" class="p-1.5 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-lg transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
            <h3 class="font-bold text-gray-900">Hikaye Ekle</h3>
            <button id="psv-submit-btn" onclick="submitProfStory()"
                    class="bg-brand-600 hover:bg-brand-700 text-white text-sm font-bold px-4 py-1.5 rounded-xl transition">
                Paylaş
            </button>
        </div>
        <div id="psv-upload-preview" class="hidden relative bg-black aspect-[9/16] max-h-[50vh] overflow-hidden">
            <img id="psv-upload-img" class="absolute inset-0 w-full h-full object-contain hidden">
            <video id="psv-upload-vid" class="absolute inset-0 w-full h-full object-contain hidden" muted playsinline loop></video>
            <div class="absolute inset-0 flex items-end p-4">
                <input id="psv-caption-inp" type="text" maxlength="100" placeholder="Bir şeyler yaz..."
                       class="w-full bg-black/40 border border-white/30 text-white placeholder-white/50 rounded-xl px-4 py-2 text-sm focus:outline-none backdrop-blur-sm">
            </div>
        </div>
        <label id="psv-upload-area" class="flex flex-col items-center justify-center gap-3 cursor-pointer py-12 text-center">
            <div class="w-16 h-16 bg-brand-50 rounded-2xl flex items-center justify-center">
                <svg class="w-7 h-7 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
            <div>
                <p class="text-gray-800 font-semibold text-sm">Fotoğraf veya Video Seç</p>
                <p class="text-gray-400 text-xs mt-1">Hikaye 24 saat sonra silinir</p>
            </div>
            <input type="file" accept="image/*,video/*" class="hidden" onchange="onProfStoryFile(this)">
        </label>
    </div>
</div>

<!-- ── PROFİL DÜZENLEME MODAL ── -->
<div id="edit-modal" class="hidden fixed inset-0 z-[300] flex items-end sm:items-center justify-center">
    <div class="absolute inset-0 bg-black/40 backdrop-blur-sm" onclick="closeEditModal()"></div>
    <div class="relative bg-white w-full sm:max-w-lg sm:mx-4 rounded-t-2xl sm:rounded-2xl shadow-2xl z-10 overflow-hidden max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between px-4 py-3.5 border-b border-gray-100 sticky top-0 bg-white">
            <button onclick="closeEditModal()" class="p-1.5 rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
            <h3 class="font-bold text-gray-900">Profili Düzenle</h3>
            <button onclick="saveProfile()"
                    class="bg-brand-600 hover:bg-brand-700 text-white text-sm font-bold px-4 py-1.5 rounded-xl transition">
                Kaydet
            </button>
        </div>
        <div class="p-4 space-y-4">
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">Kullanıcı Adı</label>
                <input id="edit-username" type="text" maxlength="30"
                       class="w-full bg-gray-50 border border-gray-200 text-gray-900 rounded-xl px-4 py-2.5 text-sm
                              focus:outline-none focus:ring-2 focus:ring-brand-300 transition">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">Şehir</label>
                <input id="edit-city" type="text" maxlength="100" placeholder="İstanbul"
                       class="w-full bg-gray-50 border border-gray-200 text-gray-900 rounded-xl px-4 py-2.5 text-sm
                              focus:outline-none focus:ring-2 focus:ring-brand-300 transition placeholder-gray-400">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">Yaş</label>
                <input id="edit-age" type="number" min="13" max="99" placeholder="25"
                       class="w-full bg-gray-50 border border-gray-200 text-gray-900 rounded-xl px-4 py-2.5 text-sm
                              focus:outline-none focus:ring-2 focus:ring-brand-300 transition placeholder-gray-400">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">Hakkımda</label>
                <textarea id="edit-bio" rows="3" maxlength="500" placeholder="Kendini tanıt..."
                          class="w-full bg-gray-50 border border-gray-200 text-gray-900 rounded-xl px-4 py-2.5 text-sm
                                 focus:outline-none focus:ring-2 focus:ring-brand-300 transition resize-none placeholder-gray-400"></textarea>
            </div>
            <div id="edit-error" class="hidden bg-red-50 border border-red-200 text-red-600 rounded-xl px-4 py-3 text-sm"></div>

            <!-- Oyunlar -->
            <div class="border-t border-gray-100 pt-4">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Oyun Tercihleri</span>
                    <button onclick="addGameRow()" class="text-xs font-semibold text-brand-600 bg-brand-50 hover:bg-brand-100 px-3 py-1.5 rounded-full transition">+ Ekle</button>
                </div>
                <div id="games-container" class="space-y-2"></div>
                <button onclick="saveGames()" class="mt-3 w-full bg-gray-800 hover:bg-gray-900 text-white font-bold py-2.5 rounded-xl text-sm transition">
                    Oyunları Kaydet
                </button>
                <span id="games-save-msg" class="hidden block text-center text-green-600 text-xs font-semibold mt-1.5">✓ Oyunlar kaydedildi!</span>
            </div>
        </div>
    </div>
</div>

<script>
const DEFAULT_AVT = '/assets/img/default-avatar.svg';
let me = null;
let localGames = [];
let myPostsLastId  = 0;
let myPostsHasMore = true;

async function loadProfile() {
    const r = await fetch('/api/me');
    if (!r.ok) { location.href = '/giris'; return; }
    const { data } = await r.json();
    me = data;
    localGames = [...(data.games || [])];
    renderHeader(data);
    document.getElementById('profile-loading').classList.add('hidden');
    document.getElementById('profile-wrap').classList.remove('hidden');
    renderGamesInModal(localGames);
    loadMyPosts();
}

function renderHeader(u) {
    document.getElementById('my-avatar').src = u.avatar || DEFAULT_AVT;
    const navAv = document.getElementById('nav-avatar');
    if (navAv && u.avatar) navAv.src = u.avatar;
    const mobAv = document.getElementById('mob-nav-avatar');
    if (mobAv && u.avatar) mobAv.src = u.avatar;

    document.getElementById('prof-username').textContent = u.username;

    const metaParts = [];
    if (u.city) metaParts.push('📍 ' + u.city);
    if (u.is_online) metaParts.push('🟢 Çevrimiçi');
    document.getElementById('prof-meta').textContent = metaParts.join('  ·  ');

    if (u.bio) {
        const bioEl = document.getElementById('prof-bio');
        bioEl.textContent = u.bio;
        bioEl.classList.remove('hidden');
    }

    document.getElementById('stat-posts').textContent     = u.posts_count     ?? 0;
    document.getElementById('stat-followers').textContent = u.followers_count  ?? 0;
    document.getElementById('stat-following').textContent = u.following_count  ?? 0;

    renderGamesSection(u.games || []);
}

const PLATFORM_ICON = { PC:'💻', PS:'🎮', Xbox:'🟢', Mobile:'📱', Switch:'🕹️', Other:'🎲' };

function renderGamesSection(games) {
    const section = document.getElementById('games-section');
    const list    = document.getElementById('games-list');
    if (!section || !list) return;

    if (!games.length) {
        section.classList.add('hidden');
        return;
    }

    section.classList.remove('hidden');
    list.innerHTML = games.map(g => `
        <div class="flex items-center gap-3 px-4 py-3">
            <div class="w-9 h-9 rounded-xl bg-brand-50 flex items-center justify-center shrink-0 text-lg">
                ${PLATFORM_ICON[g.platform] || '🎮'}
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-semibold text-gray-900 truncate">${escHtml(g.game_name)}</p>
                <p class="text-xs text-gray-400 mt-0.5">${escHtml(g.platform || 'PC')}</p>
            </div>
            ${g.rank ? `<span class="shrink-0 text-xs font-bold bg-amber-50 text-amber-600 border border-amber-200 px-2.5 py-1 rounded-full">⭐ ${escHtml(g.rank)}</span>` : ''}
        </div>
    `).join('');
}

// ── Posts feed ────────────────────────────────────────────────────
async function loadMyPosts(append = false) {
    if (!me) return;
    const feed = document.getElementById('my-posts-feed');

    if (!append) {
        myPostsLastId = 0;
        myPostsHasMore = true;
        feed.innerHTML = '';
    }

    const params = new URLSearchParams({ limit: 10, user_id: me.id });
    if (append && myPostsLastId) params.set('before_id', myPostsLastId);

    try {
        const r    = await fetch('/api/posts?' + params);
        const j    = await r.json();
        const list = j.data || [];

        if (!list.length && !append) {
            feed.innerHTML = `
                <div class="text-center py-10">
                    <p class="text-gray-400 text-sm mb-3">Henüz paylaşım yok</p>
                    <a href="/kesfet" class="text-sm font-bold text-white bg-brand-600 hover:bg-brand-700 px-5 py-2.5 rounded-xl transition">
                        Keşfete Dön
                    </a>
                </div>`;
            return;
        }

        list.forEach(p => {
            feed.insertAdjacentHTML('beforeend', renderPost(p));
            myPostsLastId = p.id;
        });

        myPostsHasMore = list.length === 10;
        document.getElementById('my-posts-load-more').classList.toggle('hidden', !myPostsHasMore);
    } catch(e) {
        feed.innerHTML = '<p class="text-gray-400 text-sm text-center py-8">Gönderiler yüklenemedi.</p>';
    }
}

// ── Profil Düzenleme Modal ────────────────────────────────────────
function openEditModal() {
    if (!me) return;
    document.getElementById('edit-username').value = me.username || '';
    document.getElementById('edit-city').value     = me.city    || '';
    document.getElementById('edit-age').value      = me.age     || '';
    document.getElementById('edit-bio').value      = me.bio     || '';
    document.getElementById('edit-modal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}
function closeEditModal() {
    document.getElementById('edit-modal').classList.add('hidden');
    document.body.style.overflow = '';
}

async function saveProfile() {
    const errEl = document.getElementById('edit-error');
    errEl.classList.add('hidden');
    const ageVal = document.getElementById('edit-age').value;
    const payload = {
        username: document.getElementById('edit-username').value,
        city:     document.getElementById('edit-city').value,
        bio:      document.getElementById('edit-bio').value,
    };
    if (ageVal) payload.age = parseInt(ageVal, 10);
    try {
        const res = await api.put('/api/me', payload);
        me = { ...me, ...res.data };
        renderHeader(me);
        closeEditModal();
        showToast('Profil güncellendi!', 'success');
    } catch(err) {
        const msg = err.data?.errors ? Object.values(err.data.errors).join(' · ') : (err.message || 'Hata oluştu');
        errEl.textContent = msg;
        errEl.classList.remove('hidden');
    }
}

// ── Avatar Upload ─────────────────────────────────────────────────
async function uploadAvatar(input) {
    const file = input.files[0];
    if (!file) return;
    const fd = new FormData();
    fd.append('avatar', file);
    try {
        const res = await api.upload('/api/me/avatar', fd);
        document.getElementById('my-avatar').src = res.data.avatar;
        const navAv = document.getElementById('nav-avatar');
        if (navAv) navAv.src = res.data.avatar;
        showToast('Fotoğraf güncellendi!', 'success');
    } catch(e) { showToast(e.message || 'Yüklenemedi', 'error'); }
}

// ── Oyunlar (modal içinde) ────────────────────────────────────────
function renderGamesInModal(games) {
    const container = document.getElementById('games-container');
    if (!container) return;
    if (!games || !games.length) {
        container.innerHTML = '<p class="text-gray-400 text-sm text-center py-3">Henüz oyun eklemedin.</p>';
        return;
    }
    container.innerHTML = games.map((g, i) => `
        <div class="flex items-center gap-3 bg-gray-50 rounded-xl px-3 py-2.5 border border-gray-100">
            <div class="flex-1 min-w-0">
                <p class="text-sm font-semibold text-gray-900 truncate">${escHtml(g.game_name)}</p>
                <p class="text-xs text-gray-400">${escHtml(g.platform || 'PC')}${g.rank ? ' · ⭐ ' + escHtml(g.rank) : ''}</p>
            </div>
            <button onclick="removeGame(${i})" class="text-gray-300 hover:text-red-500 transition p-1.5 rounded-lg hover:bg-red-50 shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>`).join('');
}

function addGameRow() {
    if (document.getElementById('add-game-form')) return;
    if (localGames.length >= 10) { showToast('En fazla 10 oyun ekleyebilirsin', 'warning'); return; }
    const container = document.getElementById('games-container');
    const form = document.createElement('div');
    form.id = 'add-game-form';
    form.className = 'bg-brand-50 border border-brand-200 rounded-xl p-3 space-y-2';
    form.innerHTML = `
        <input id="new-game-name" type="text" placeholder="Oyun adı" maxlength="100"
               class="w-full bg-white border border-gray-200 text-gray-900 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-300">
        <div class="grid grid-cols-2 gap-2">
            <select id="new-game-platform" class="bg-white border border-gray-200 text-gray-700 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-300">
                <option value="PC">💻 PC</option><option value="PS">🎮 PlayStation</option>
                <option value="Xbox">🟢 Xbox</option><option value="Mobile">📱 Mobile</option><option value="Switch">🕹️ Switch</option>
            </select>
            <input id="new-game-rank" type="text" placeholder="Rank (opsiyonel)" maxlength="50"
                   class="bg-white border border-gray-200 text-gray-900 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-300 placeholder-gray-400">
        </div>
        <div class="flex gap-2 justify-end">
            <button type="button" onclick="cancelAddGame()" class="text-sm text-gray-500 px-4 py-1.5 rounded-lg border border-gray-200 bg-white transition">İptal</button>
            <button type="button" onclick="confirmAddGame()" class="text-sm font-bold text-white bg-brand-600 hover:bg-brand-700 px-4 py-1.5 rounded-lg transition">Ekle</button>
        </div>`;
    container.appendChild(form);
    document.getElementById('new-game-name').focus();
}
function cancelAddGame() { document.getElementById('add-game-form')?.remove(); }
function confirmAddGame() {
    const name = (document.getElementById('new-game-name')?.value || '').trim();
    if (!name) { showToast('Oyun adı boş olamaz', 'error'); return; }
    localGames.push({
        game_name: name,
        platform: document.getElementById('new-game-platform')?.value || 'PC',
        rank: (document.getElementById('new-game-rank')?.value || '').trim() || null
    });
    cancelAddGame();
    renderGamesInModal(localGames);
}
function removeGame(i) { localGames.splice(i, 1); renderGamesInModal(localGames); }

async function saveGames() {
    const msg = document.getElementById('games-save-msg');
    try {
        await api.put('/api/me', { games: localGames });
        msg.classList.remove('hidden');
        setTimeout(() => msg.classList.add('hidden'), 3000);
    } catch(e) { showToast(e.message || 'Kaydedilemedi', 'error'); }
}

// ── Post render + etkileşimler ────────────────────────────────────
function renderPost(p) {
    const media  = p.media || [];
    const myId   = window.__user?.id;
    const iLiked = p.i_liked;
    const iSaved = p.i_saved;

    const mediaHtml = media.length ? `
        <div class="mt-3 ${media.length === 1 ? '' : 'grid grid-cols-2 gap-1'}">
            ${media.map(m => `
                <div class="${media.length === 1 ? 'rounded-xl overflow-hidden' : 'rounded-lg overflow-hidden aspect-square'}">
                    <img src="${escHtml(m.url)}"
                         class="w-full ${media.length === 1 ? 'max-h-96 object-contain bg-gray-50' : 'h-full object-cover'}"
                         loading="lazy" onerror="this.parentElement.remove()">
                </div>`).join('')}
        </div>` : '';

    const deleteBtn = myId === p.author.id
        ? `<button onclick="deletePost(${p.id}, this)"
                   class="ml-auto p-1.5 rounded-lg text-gray-300 hover:text-red-400 hover:bg-red-50 transition">
               <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                   <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                         d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
               </svg>
           </button>` : '';

    const likeClass = iLiked
        ? 'flex items-center gap-1.5 px-3 py-2 rounded-xl text-sm font-bold text-red-500 bg-red-50 transition'
        : 'flex items-center gap-1.5 px-3 py-2 rounded-xl text-sm font-semibold text-gray-400 hover:bg-gray-50 transition';
    const saveClass = iSaved
        ? 'ml-auto flex items-center justify-center w-9 h-9 rounded-xl text-brand-600 bg-brand-50 transition'
        : 'ml-auto flex items-center justify-center w-9 h-9 rounded-xl text-gray-400 hover:bg-gray-50 transition';

    return `
    <article id="post-${p.id}" class="bg-white rounded-2xl border border-gray-100 overflow-hidden hover:border-gray-200 transition-colors">
        <div class="flex items-center gap-3 px-4 py-3.5">
            <div class="relative shrink-0">
                <img src="${p.author.avatar ? escHtml(p.author.avatar) : DEFAULT_AVT}"
                     onerror="this.src='${DEFAULT_AVT}'"
                     class="w-10 h-10 rounded-full object-cover bg-gray-100 ring-2 ring-gray-100" alt="">
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-bold text-gray-900 truncate leading-tight">${escHtml(p.author.username)}</p>
                <p class="text-xs text-gray-400 mt-0.5">${timeAgo(p.created_at)}</p>
            </div>
            ${deleteBtn}
        </div>

        ${p.body ? `<div class="px-4 pb-3">
            <p class="text-sm text-gray-800 leading-relaxed whitespace-pre-wrap">${escHtml(p.body)}</p>
            ${mediaHtml}</div>` : (mediaHtml ? `<div class="px-4 pb-3">${mediaHtml}</div>` : '')}

        <div class="flex items-center gap-0.5 px-3 py-1.5 border-t border-gray-50">
            <button onclick="toggleLike(${p.id}, this)" data-liked="${iLiked ? 1 : 0}" class="${likeClass}">
                <svg class="w-[18px] h-[18px] shrink-0" fill="${iLiked ? 'currentColor' : 'none'}" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                </svg>
                <span class="tabular-nums">${p.likes_count}</span>
            </button>
            <button onclick="toggleComments(${p.id})" id="cmt-btn-${p.id}"
                    class="flex items-center gap-1.5 px-3 py-2 rounded-xl text-sm font-semibold text-gray-400 hover:bg-gray-50 transition">
                <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                </svg>
                <span class="tabular-nums" id="cmt-count-${p.id}">${p.comments_count}</span>
            </button>
            <button onclick="toggleSave(${p.id}, this)" data-saved="${iSaved ? 1 : 0}" class="${saveClass}">
                <svg class="w-[18px] h-[18px] shrink-0" fill="${iSaved ? 'currentColor' : 'none'}" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                </svg>
            </button>
        </div>
        <div id="comments-section-${p.id}" class="hidden border-t border-gray-50"></div>
    </article>`;
}

async function deletePost(id, btn) {
    if (!confirm('Bu paylaşımı silmek istediğinden emin misin?')) return;
    try {
        await api.delete('/api/posts/' + id);
        const article = btn.closest('article');
        article.remove();
        // Gönderi sayısını azalt
        const statEl = document.getElementById('stat-posts');
        if (statEl) statEl.textContent = Math.max(0, parseInt(statEl.textContent || '0') - 1);
        showToast('Paylaşım silindi', 'success');
    } catch(e) { showToast('Silinemedi', 'error'); }
}

async function toggleLike(postId, btn) {
    if (!window.__user) { showToast('Beğenmek için giriş yap', 'warning'); return; }
    const liked   = btn.dataset.liked === '1';
    const countEl = btn.querySelector('span');
    const svgEl   = btn.querySelector('svg');
    try {
        const res = liked
            ? await api.delete(`/api/posts/${postId}/like`)
            : await api.post(`/api/posts/${postId}/like`);
        const nowLiked = !liked;
        btn.dataset.liked = nowLiked ? '1' : '0';
        btn.className = nowLiked
            ? 'flex items-center gap-1.5 px-3 py-2 rounded-xl text-sm font-bold text-red-500 bg-red-50 transition'
            : 'flex items-center gap-1.5 px-3 py-2 rounded-xl text-sm font-semibold text-gray-400 hover:bg-gray-50 transition';
        svgEl.setAttribute('fill', nowLiked ? 'currentColor' : 'none');
        countEl.textContent = res.data.likes_count;
    } catch(e) { showToast('İşlem başarısız', 'error'); }
}

async function toggleSave(postId, btn) {
    if (!window.__user) { showToast('Kaydetmek için giriş yap', 'warning'); return; }
    const saved = btn.dataset.saved === '1';
    const svgEl = btn.querySelector('svg');
    try {
        saved ? await api.delete(`/api/posts/${postId}/save`)
              : await api.post(`/api/posts/${postId}/save`);
        const nowSaved = !saved;
        btn.dataset.saved = nowSaved ? '1' : '0';
        btn.className = nowSaved
            ? 'ml-auto flex items-center justify-center w-9 h-9 rounded-xl text-brand-600 bg-brand-50 transition'
            : 'ml-auto flex items-center justify-center w-9 h-9 rounded-xl text-gray-400 hover:bg-gray-50 transition';
        svgEl.setAttribute('fill', nowSaved ? 'currentColor' : 'none');
        showToast(nowSaved ? 'Kaydedildi' : 'Kaydedilenlerden kaldırıldı', 'success');
    } catch(e) { showToast('İşlem başarısız', 'error'); }
}

const _cmtLoaded = {};
function toggleComments(postId) {
    const section = document.getElementById(`comments-section-${postId}`);
    const isHidden = section.classList.contains('hidden');
    section.classList.toggle('hidden', !isHidden);
    if (isHidden && !_cmtLoaded[postId]) { _cmtLoaded[postId] = true; loadComments(postId); }
}

async function loadComments(postId) {
    const section = document.getElementById(`comments-section-${postId}`);
    section.innerHTML = `<div class="flex items-center gap-2 px-4 py-3 text-xs text-gray-400">
        <div class="w-3.5 h-3.5 border-2 border-gray-200 border-t-brand-400 rounded-full animate-spin"></div>
        Yorumlar yükleniyor...</div>`;
    try {
        const res = await fetch(`/api/posts/${postId}/comments`);
        const { data } = await res.json();
        renderCommentSection(postId, data);
    } catch(e) { section.innerHTML = '<p class="px-4 py-3 text-xs text-gray-400">Yorumlar yüklenemedi.</p>'; }
}

function renderCommentSection(postId, comments) {
    const section  = document.getElementById(`comments-section-${postId}`);
    const listHtml = comments.length
        ? comments.map(c => commentRow(c, postId)).join('')
        : '<p class="text-xs text-gray-400 text-center py-2">Henüz yorum yok.</p>';
    const inputHtml = window.__user
        ? `<div class="flex items-center gap-2 px-4 py-3 border-t border-gray-50">
               <img src="${window.__user.avatar || DEFAULT_AVT}" onerror="this.src='${DEFAULT_AVT}'"
                    class="w-7 h-7 rounded-full object-cover shrink-0 bg-gray-100">
               <input type="text" placeholder="Yorum yaz..." maxlength="1000" id="cmt-input-${postId}"
                      onkeydown="if(event.key==='Enter'){event.preventDefault();submitComment(${postId});}"
                      class="flex-1 text-sm bg-gray-50 border border-gray-200 rounded-full px-4 py-1.5
                             focus:outline-none focus:ring-2 focus:ring-brand-300 focus:bg-white transition placeholder-gray-400">
               <button onclick="submitComment(${postId})" class="text-xs font-bold text-brand-600 hover:text-brand-700 shrink-0 transition">Gönder</button>
           </div>`
        : `<p class="text-xs text-center text-gray-400 py-3 border-t border-gray-50"><a href="/giris" class="text-brand-600 font-semibold">Giriş yap</a> ve yorum yaz</p>`;
    section.innerHTML = `<div id="cmt-list-${postId}" class="px-4 pt-3 pb-1 space-y-3">${listHtml}</div>${inputHtml}`;
}

function commentRow(c, postId) {
    return `<div id="cmt-row-${c.id}" class="flex items-start gap-2">
        <a href="/profil/${escHtml(c.author.username)}" class="shrink-0">
            <img src="${c.author.avatar ? escHtml(c.author.avatar) : DEFAULT_AVT}" onerror="this.src='${DEFAULT_AVT}'"
                 class="w-7 h-7 rounded-full object-cover bg-gray-100">
        </a>
        <div class="flex-1 min-w-0">
            <div class="bg-gray-50 rounded-2xl px-3 py-2">
                <a href="/profil/${escHtml(c.author.username)}" class="text-xs font-bold text-gray-900 hover:text-brand-600 transition">${escHtml(c.author.username)}</a>
                <p class="text-sm text-gray-700 mt-0.5 leading-relaxed">${escHtml(c.body)}</p>
            </div>
            <p class="text-xs text-gray-400 mt-1 ml-2">${timeAgo(c.created_at)}</p>
        </div>
        ${c.is_mine ? `<button onclick="deleteComment(${postId}, ${c.id}, this)" class="shrink-0 p-1 mt-1 text-gray-300 hover:text-red-400 transition">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg></button>` : ''}
    </div>`;
}

async function submitComment(postId) {
    if (!window.__user) { location.href = '/giris'; return; }
    const input = document.getElementById(`cmt-input-${postId}`);
    const body  = (input?.value || '').trim();
    if (!body) return;
    input.disabled = true; input.value = '';
    try {
        const res  = await api.post(`/api/posts/${postId}/comments`, { body });
        const list = document.getElementById(`cmt-list-${postId}`);
        list.querySelector('p.text-center')?.remove();
        list.insertAdjacentHTML('beforeend', commentRow(res.data, postId));
        const countEl = document.getElementById(`cmt-count-${postId}`);
        if (countEl) countEl.textContent = parseInt(countEl.textContent || '0') + 1;
        list.lastElementChild?.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    } catch(e) { showToast(e.message || 'Yorum gönderilemedi', 'error'); input.value = body; }
    finally { input.disabled = false; input.focus(); }
}

async function deleteComment(postId, commentId, btn) {
    try {
        await api.delete(`/api/posts/${postId}/comments/${commentId}`);
        document.getElementById(`cmt-row-${commentId}`)?.remove();
        const countEl = document.getElementById(`cmt-count-${postId}`);
        if (countEl) countEl.textContent = Math.max(0, parseInt(countEl.textContent || '0') - 1);
    } catch(e) { showToast('Silinemedi', 'error'); }
}

// ── Story halkaları ───────────────────────────────────────────────
let myStoryData = null;

async function loadMyStoryRing() {
    try {
        const r = await fetch('/api/stories/mine');
        if (!r.ok) return;
        const { data } = await r.json();
        myStoryData = data;
        const wrap = document.getElementById('my-story-ring-wrap');
        if (data && data.length > 0) {
            wrap.style.background = 'linear-gradient(135deg,#7c3aed,#a855f7)';
        }
    } catch(e) {}
}

function handleAvatarClick() {
    if (myStoryData && myStoryData.length > 0) {
        openProfileStoryViewer(myStoryData);
    } else {
        openProfileStoryUpload();
    }
}

// Story viewer (kendi profil için inline)
let profStories = [];
let profStoryIdx = 0;
let profSvTimer  = null;
let profSvProgTimer = null;
let profSvStart = 0;
const PROF_SV_DUR = 5000;

function openProfileStoryViewer(stories) {
    profStories  = stories;
    profStoryIdx = 0;
    document.getElementById('prof-story-viewer').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
    renderProfStory();
}
function closeProfStoryViewer() {
    document.getElementById('prof-story-viewer').classList.add('hidden');
    document.body.style.overflow = '';
    clearTimeout(profSvTimer); clearInterval(profSvProgTimer);
    document.getElementById('psv-video').pause();
}
function renderProfStory() {
    const s = profStories[profStoryIdx];
    if (!s) { closeProfStoryViewer(); return; }
    // progress
    document.getElementById('psv-progress').innerHTML = profStories.map((_,i) => `
        <div class="sv-prog-bar"><div id="psvp-${i}" class="sv-prog-fill" style="width:${i < profStoryIdx ? '100%' : '0%'}"></div></div>`).join('');
    // time
    document.getElementById('psv-time').textContent = timeAgo(s.created_at);
    // views
    document.getElementById('psv-views-count').textContent = s.views_count ?? 0;
    // caption
    const capEl = document.getElementById('psv-caption');
    if (s.caption) { capEl.querySelector('span').textContent = s.caption; capEl.classList.remove('hidden'); }
    else capEl.classList.add('hidden');
    // media
    const img = document.getElementById('psv-image');
    const vid = document.getElementById('psv-video');
    if (s.media_type === 'video') {
        img.classList.add('hidden'); vid.classList.remove('hidden'); vid.src = s.media_url; vid.play().catch(() => {});
    } else {
        vid.classList.add('hidden'); vid.pause(); vid.src = ''; img.classList.remove('hidden'); img.src = s.media_url;
    }
    // timer
    clearTimeout(profSvTimer); clearInterval(profSvProgTimer);
    profSvStart = Date.now();
    const fillEl = document.getElementById(`psvp-${profStoryIdx}`);
    profSvProgTimer = setInterval(() => {
        const pct = Math.min(((Date.now() - profSvStart) / PROF_SV_DUR) * 100, 100);
        if (fillEl) fillEl.style.width = pct + '%';
    }, 30);
    profSvTimer = setTimeout(() => {
        if (profStoryIdx < profStories.length - 1) { profStoryIdx++; renderProfStory(); }
        else closeProfStoryViewer();
    }, PROF_SV_DUR);
}

async function deleteProfStory() {
    const s = profStories[profStoryIdx];
    if (!s || !confirm('Bu hikayeyi silmek istiyor musun?')) return;
    try {
        await api.delete(`/api/stories/${s.id}`);
        profStories.splice(profStoryIdx, 1);
        myStoryData = profStories;
        if (!profStories.length) {
            closeProfStoryViewer();
            document.getElementById('my-story-ring-wrap').style.background = '#e5e7eb';
        } else {
            profStoryIdx = Math.min(profStoryIdx, profStories.length - 1);
            renderProfStory();
        }
        showToast('Hikaye silindi', 'success');
    } catch(e) { showToast('Silinemedi', 'error'); }
}

// Story Upload (profil sayfasından)
let profStoryFile = null;
function openProfileStoryUpload() {
    profStoryFile = null;
    document.getElementById('psv-upload-preview').classList.add('hidden');
    document.getElementById('psv-upload-area').classList.remove('hidden');
    document.getElementById('psv-caption-inp').value = '';
    document.getElementById('prof-story-upload').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}
function closeProfStoryUpload() {
    document.getElementById('prof-story-upload').classList.add('hidden');
    document.body.style.overflow = '';
}
function onProfStoryFile(input) {
    const file = input.files[0];
    if (!file) return;
    profStoryFile = file;
    const url = URL.createObjectURL(file);
    const img = document.getElementById('psv-upload-img');
    const vid = document.getElementById('psv-upload-vid');
    document.getElementById('psv-upload-area').classList.add('hidden');
    document.getElementById('psv-upload-preview').classList.remove('hidden');
    if (file.type.startsWith('video/')) {
        img.classList.add('hidden'); vid.classList.remove('hidden'); vid.src = url; vid.play().catch(() => {});
    } else {
        vid.classList.add('hidden'); img.classList.remove('hidden'); img.src = url;
    }
}
async function submitProfStory() {
    if (!profStoryFile) { showToast('Önce bir medya seç', 'warning'); return; }
    const btn = document.getElementById('psv-submit-btn');
    btn.disabled = true; btn.textContent = 'Paylaşılıyor...';
    const fd = new FormData();
    fd.append('media', profStoryFile);
    const cap = document.getElementById('psv-caption-inp').value.trim();
    if (cap) fd.append('caption', cap);
    try {
        await api.upload('/api/stories', fd);
        closeProfStoryUpload();
        showToast('Hikaye paylaşıldı!', 'success');
        await loadMyStoryRing();
        document.getElementById('my-story-ring-wrap').style.background = 'linear-gradient(135deg,#7c3aed,#a855f7)';
    } catch(e) { showToast(e.message || 'Paylaşılamadı', 'error'); }
    finally { btn.disabled = false; btn.textContent = 'Paylaş'; }
}

function escHtml(s) {
    if (!s) return '';
    return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

document.addEventListener('DOMContentLoaded', () => {
    loadProfile();
    loadMyStoryRing();
});
</script>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/app.php';
?>
