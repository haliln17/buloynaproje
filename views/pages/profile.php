<?php
$pageTitle = 'Profil';
ob_start();
?>

<div id="profile-loading" class="flex items-center justify-center py-24">
    <div class="w-8 h-8 border-2 border-brand-300 border-t-brand-600 rounded-full animate-spin"></div>
</div>

<div id="not-found" class="hidden text-center py-24 px-4">
    <div class="inline-flex items-center justify-center w-20 h-20 bg-gray-100 rounded-full mb-4">
        <span class="text-4xl">👤</span>
    </div>
    <h2 class="text-xl font-bold text-gray-800 mb-2">Kullanıcı Bulunamadı</h2>
    <a href="/kesfet" class="text-brand-600 hover:text-brand-700 font-semibold">← Keşfete Dön</a>
</div>

<div id="profile-wrap" class="hidden max-w-xl mx-auto pb-10">

    <!-- ── BANNER + AVATAR ── -->
    <div class="relative">
        <div class="h-32 bg-gradient-to-br from-brand-600 via-brand-500 to-purple-400"></div>
        <div class="absolute left-1/2 -translate-x-1/2 -bottom-12">
            <div class="relative">
                <div id="user-story-ring" onclick="openUserStoryViewer()"
                     class="rounded-full cursor-pointer p-[3px] bg-gray-200 inline-block">
                <img id="prof-avatar" src="/assets/img/default-avatar.svg"
                     onerror="this.src='/assets/img/default-avatar.svg'"
                     class="w-24 h-24 rounded-full object-cover ring-[3px] ring-white bg-white shadow-lg block">
                </div>
                <span id="online-dot" class="hidden absolute bottom-1 right-1 w-4 h-4 bg-green-500 border-2 border-white rounded-full"></span>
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

    <!-- ── AKSİYON BUTONLARI ── -->
    <div id="action-btns" class="px-4 mt-4 space-y-2.5"></div>

    <!-- ── OYNADĞI OYUNLAR ── -->
    <div id="games-section" class="mx-4 mt-4 bg-white border border-gray-100 rounded-2xl overflow-hidden hidden">
        <div class="flex items-center gap-2 px-4 py-3 border-b border-gray-50">
            <svg class="w-4 h-4 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 00-1-1H4a2 2 0 110-4h1a1 1 0 001-1V7a1 1 0 011-1h3a1 1 0 001-1V4z"/>
            </svg>
            <span class="text-sm font-bold text-gray-800">Oynadığı Oyunlar</span>
        </div>
        <div id="games-list" class="divide-y divide-gray-50"></div>
    </div>

    <!-- ── POSTS FEED ── -->
    <div class="mt-5 border-t border-gray-100 pt-4 px-4 space-y-3" id="user-posts-feed">
        <div class="text-center py-8 text-gray-400 text-sm">
            <div class="w-5 h-5 border-2 border-gray-200 border-t-brand-400 rounded-full animate-spin mx-auto mb-2"></div>
            Yükleniyor...
        </div>
    </div>
    <div id="user-posts-load-more" class="hidden text-center mt-2 px-4">
        <button onclick="loadUserPosts(true)"
                class="text-sm font-semibold text-brand-600 hover:text-brand-700 bg-brand-50
                       hover:bg-brand-100 px-6 py-2.5 rounded-xl transition w-full">
            Daha Fazla Göster
        </button>
    </div>
</div>

<style>
.sv-prog-bar{flex:1;height:3px;background:rgba(255,255,255,0.35);border-radius:9999px;overflow:hidden}
.sv-prog-fill{height:100%;background:#fff;border-radius:9999px;transition:none}
</style>

<!-- ── USER STORY VIEWER ── -->
<div id="user-story-viewer" class="hidden fixed inset-0 z-[600] bg-black select-none">
    <div id="usv-progress" class="absolute top-0 left-0 right-0 flex gap-1 px-3 pt-3 z-20"></div>
    <div class="absolute top-7 left-0 right-0 flex items-center justify-between px-4 z-20">
        <div class="flex items-center gap-2">
            <img id="usv-avatar" src="/assets/img/default-avatar.svg"
                 onerror="this.src='/assets/img/default-avatar.svg'"
                 class="w-8 h-8 rounded-full object-cover bg-gray-700 ring-2 ring-white/30">
            <div>
                <p id="usv-username" class="text-white text-sm font-bold leading-tight"></p>
                <p id="usv-time" class="text-white/60 text-xs"></p>
            </div>
        </div>
        <button onclick="closeUserStoryViewer()" class="text-white/80 hover:text-white p-1.5 transition">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>
    <img id="usv-image" src="" class="absolute inset-0 w-full h-full object-contain" alt="">
    <video id="usv-video" class="absolute inset-0 w-full h-full object-contain hidden" playsinline autoplay muted loop></video>
    <div id="usv-caption" class="absolute bottom-10 left-0 right-0 px-5 text-center hidden">
        <span class="inline-block bg-black/50 text-white text-sm font-medium px-4 py-2 rounded-2xl backdrop-blur-sm"></span>
    </div>
    <div onclick="if(usvIdx>0){usvIdx--;renderUserStory();}" class="absolute left-0 top-0 w-1/3 h-full z-10 cursor-pointer"></div>
    <div onclick="if(usvIdx<usvStories.length-1){usvIdx++;renderUserStory();}else{closeUserStoryViewer();}" class="absolute right-0 top-0 w-1/3 h-full z-10 cursor-pointer"></div>
</div>

<script>
const TARGET_USERNAME = '<?= htmlspecialchars($username ?? '', ENT_QUOTES) ?>';
const DEFAULT_AVT = '/assets/img/default-avatar.svg';
let profileData      = null;
let userPostsLastId  = 0;
let userPostsHasMore = true;

async function loadUserProfile() {
    const r = await fetch(`/api/users/${encodeURIComponent(TARGET_USERNAME)}`);
    if (!r.ok) {
        document.getElementById('profile-loading').classList.add('hidden');
        document.getElementById('not-found').classList.remove('hidden');
        return;
    }
    const { data: u } = await r.json();
    profileData = u;
    document.title = `${u.username} | Buloyna`;
    document.getElementById('profile-loading').classList.add('hidden');
    document.getElementById('profile-wrap').classList.remove('hidden');
    renderHeader(u);
    renderActions(u);
    loadUserPosts();
    loadUserStoryRing();
}

function renderHeader(u) {
    document.getElementById('prof-avatar').src = u.avatar || DEFAULT_AVT;
    if (u.is_online) document.getElementById('online-dot').classList.remove('hidden');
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
    if (!games.length) { section.classList.add('hidden'); return; }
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

function renderActions(u) {
    const rel    = u.relationship || {};
    const isSelf = rel.is_self;
    const container = document.getElementById('action-btns');

    if (isSelf) {
        container.innerHTML = `
            <a href="/profil"
               class="block w-full bg-white border border-gray-200 hover:bg-gray-50 text-gray-800
                      font-semibold py-2.5 rounded-xl text-sm transition text-center">
                Profili Düzenle
            </a>`;
        return;
    }

    const followBtn = u.is_following
        ? `<button id="follow-btn" onclick="toggleFollow(this)" data-following="1"
               class="flex-1 bg-gray-100 hover:bg-gray-200 border border-gray-200 text-gray-700
                      font-bold py-2.5 rounded-xl text-sm transition">
               Takip Ediliyor
           </button>`
        : `<button id="follow-btn" onclick="toggleFollow(this)" data-following="0"
               class="flex-1 bg-brand-600 hover:bg-brand-700 text-white
                      font-bold py-2.5 rounded-xl text-sm transition shadow-sm">
               Takip Et
           </button>`;

    const msgBtn = `
        <button onclick="startChat(${u.id})"
            class="flex-1 bg-white hover:bg-gray-50 border border-gray-200 text-gray-700
                   font-semibold py-2.5 rounded-xl text-sm transition">
            💬 Mesaj
        </button>`;

    container.innerHTML = `<div class="flex gap-2">${followBtn}${msgBtn}</div>`;
}

// ── Posts feed ────────────────────────────────────────────────────
async function loadUserPosts(append = false) {
    if (!profileData) return;
    const feed = document.getElementById('user-posts-feed');

    if (!append) {
        userPostsLastId = 0;
        feed.innerHTML = '';
    }

    const params = new URLSearchParams({ limit: 10, user_id: profileData.id });
    if (append && userPostsLastId) params.set('before_id', userPostsLastId);

    try {
        const r    = await fetch('/api/posts?' + params);
        const j    = await r.json();
        const list = j.data || [];

        if (!list.length && !append) {
            feed.innerHTML = '<p class="text-gray-400 text-sm text-center py-10">Henüz paylaşım yok.</p>';
            return;
        }

        list.forEach(p => {
            feed.insertAdjacentHTML('beforeend', renderPost(p));
            userPostsLastId = p.id;
        });

        userPostsHasMore = list.length === 10;
        document.getElementById('user-posts-load-more').classList.toggle('hidden', !userPostsHasMore);
    } catch(e) {
        feed.innerHTML = '<p class="text-gray-400 text-sm text-center py-8">Gönderiler yüklenemedi.</p>';
    }
}

// ── Takip ─────────────────────────────────────────────────────────
async function toggleFollow(btn) {
    if (!window.__user) { location.href = '/giris'; return; }
    btn.disabled = true;
    const isFollowing = btn.dataset.following === '1';
    try {
        if (isFollowing) {
            await api.delete(`/api/users/${encodeURIComponent(TARGET_USERNAME)}/follow`);
            btn.dataset.following = '0';
            btn.textContent = 'Takip Et';
            btn.className = 'flex-1 bg-brand-600 hover:bg-brand-700 text-white font-bold py-2.5 rounded-xl text-sm transition shadow-sm';
            const cur = parseInt(document.getElementById('stat-followers').textContent) || 0;
            document.getElementById('stat-followers').textContent = Math.max(0, cur - 1);
        } else {
            const res = await api.post(`/api/users/${encodeURIComponent(TARGET_USERNAME)}/follow`);
            btn.dataset.following = '1';
            btn.textContent = 'Takip Ediliyor';
            btn.className = 'flex-1 bg-gray-100 hover:bg-gray-200 border border-gray-200 text-gray-700 font-bold py-2.5 rounded-xl text-sm transition';
            if (res.data?.followers_count !== undefined) {
                document.getElementById('stat-followers').textContent = res.data.followers_count;
            }
        }
    } catch(e) { showToast(e.message || 'İşlem başarısız', 'error'); }
    btn.disabled = false;
}

async function startChat(toUserId) {
    if (!window.__user) { location.href = '/giris'; return; }
    try {
        const res = await api.post('/api/conversations', { to_user_id: toUserId });
        location.href = `/mesajlar/${res.data.id}`;
    } catch(e) { showToast(e.message || 'Sohbet açılamadı', 'error'); }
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

// ── User Story viewer ─────────────────────────────────────────────
let usvStories  = [];
let usvIdx      = 0;
let usvTimer    = null;
let usvProgTimer = null;
let usvStart    = 0;
const USV_DUR   = 5000;

async function loadUserStoryRing() {
    if (!profileData?.id) return;
    try {
        const r = await fetch(`/api/stories/user/${profileData.id}`);
        if (!r.ok) return;
        const { data } = await r.json();
        if (data && data.length > 0) {
            usvStories = data;
            document.getElementById('user-story-ring').style.background = 'linear-gradient(135deg,#7c3aed,#a855f7)';
        }
    } catch(e) {}
}

function openUserStoryViewer() {
    if (!usvStories.length) return;
    usvIdx = 0;
    document.getElementById('user-story-viewer').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
    renderUserStory();
    usvStories.forEach(s => {
        fetch(`/api/stories/${s.id}/view`, { method: 'POST' }).catch(() => {});
    });
}

function closeUserStoryViewer() {
    document.getElementById('user-story-viewer').classList.add('hidden');
    document.body.style.overflow = '';
    clearTimeout(usvTimer); clearInterval(usvProgTimer);
    document.getElementById('usv-video').pause();
}

function renderUserStory() {
    const s = usvStories[usvIdx];
    if (!s) { closeUserStoryViewer(); return; }

    // Progress bars
    document.getElementById('usv-progress').innerHTML = usvStories.map((_,i) => `
        <div class="sv-prog-bar"><div id="usvp-${i}" class="sv-prog-fill" style="width:${i < usvIdx ? '100%' : '0%'}"></div></div>`).join('');

    // Header
    document.getElementById('usv-time').textContent = timeAgo(s.created_at);
    if (s.author) {
        document.getElementById('usv-avatar').src = s.author.avatar || DEFAULT_AVT;
        document.getElementById('usv-username').textContent = s.author.username || TARGET_USERNAME;
    }

    // Caption
    const capEl = document.getElementById('usv-caption');
    if (s.caption) { capEl.querySelector('span').textContent = s.caption; capEl.classList.remove('hidden'); }
    else capEl.classList.add('hidden');

    // Media
    const img = document.getElementById('usv-image');
    const vid = document.getElementById('usv-video');
    if (s.media_type === 'video') {
        img.classList.add('hidden'); vid.classList.remove('hidden'); vid.src = s.media_url; vid.play().catch(() => {});
    } else {
        vid.classList.add('hidden'); vid.pause(); vid.src = ''; img.classList.remove('hidden'); img.src = s.media_url;
    }

    // Timer
    clearTimeout(usvTimer); clearInterval(usvProgTimer);
    usvStart = Date.now();
    const fillEl = document.getElementById(`usvp-${usvIdx}`);
    usvProgTimer = setInterval(() => {
        const pct = Math.min(((Date.now() - usvStart) / USV_DUR) * 100, 100);
        if (fillEl) fillEl.style.width = pct + '%';
    }, 30);
    usvTimer = setTimeout(() => {
        if (usvIdx < usvStories.length - 1) { usvIdx++; renderUserStory(); }
        else closeUserStoryViewer();
    }, USV_DUR);
}

function escHtml(s) {
    if (!s) return '';
    return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

document.addEventListener('DOMContentLoaded', loadUserProfile);
</script>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/app.php';
?>
