<?php
$pageTitle = 'İlan Detayı';
$extraHead = '<style>#detail-map{height:220px;border-radius:16px;overflow:hidden;}</style>';
ob_start();
?>

<div class="max-w-4xl mx-auto px-4 py-8" id="listing-detail-page">
    <div id="detail-loading" class="text-center py-24 text-gray-400">
        <div class="inline-block w-8 h-8 border-2 border-brand-300 border-t-brand-600 rounded-full animate-spin mb-3"></div>
        <p class="text-sm">Yükleniyor...</p>
    </div>
    <div id="detail-content" class="hidden"></div>
    <div id="not-found" class="hidden text-center py-24">
        <div class="inline-flex items-center justify-center w-20 h-20 bg-gray-100 rounded-full mb-4">
            <span class="text-4xl">😕</span>
        </div>
        <h2 class="text-xl font-bold text-gray-800 mb-2">İlan Bulunamadı</h2>
        <p class="text-gray-500 mb-6">Bu ilan silinmiş veya mevcut değil.</p>
        <a href="/kesfet" class="text-brand-600 hover:text-brand-700 font-semibold">← Keşfet'e Dön</a>
    </div>
</div>

<script>
const LISTING_ID = <?= (int)($listingId ?? 0) ?>;
const DEFAULT_AVT = '/assets/img/default-avatar.svg';

async function loadDetail() {
    let myLat = null, myLng = null;
    try { const pos = await getUserLocation(); myLat = pos.lat; myLng = pos.lng; } catch(e) {}

    const params = myLat ? `?lat=${myLat}&lng=${myLng}` : '';
    const r = await fetch(`/api/listings/${LISTING_ID}${params}`);

    if (!r.ok) {
        document.getElementById('detail-loading').classList.add('hidden');
        document.getElementById('not-found').classList.remove('hidden');
        return;
    }

    const { data: l } = await r.json();
    document.getElementById('detail-loading').classList.add('hidden');
    document.getElementById('detail-content').classList.remove('hidden');

    const isOwner = window.__user && window.__user.id === l.user_id;
    const rel = l.relationship || {};
    const isSocial = l.activity_type === 'social';

    document.title = `${l.title} | Buloyna`;

    // Breadcrumb subtitle
    const subtitle = isSocial
        ? (l.activity_name || 'Sosyal Aktivite')
        : (l.game_name || '');

    document.getElementById('detail-content').innerHTML = `
    <!-- Breadcrumb -->
    <div class="flex items-center gap-2 text-sm text-gray-500 mb-6">
        <a href="/kesfet" class="hover:text-brand-600 transition">Keşfet</a>
        <svg class="w-3 h-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <span class="truncate max-w-48">${escHtml(l.title)}</span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Sol: İlan Bilgisi -->
        <div class="lg:col-span-2 space-y-5">

            <!-- Başlık Kartı -->
            <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
                <!-- Badges -->
                <div class="flex flex-wrap items-center gap-2 mb-3">
                    ${isSocial
                        ? `<span class="text-xs bg-orange-100 text-orange-600 font-bold px-2.5 py-1 rounded-full">🤝 Sosyal</span>`
                        : `<span class="text-xs bg-brand-100 text-brand-600 font-bold px-2.5 py-1 rounded-full">🎮 Sanal</span>`}
                    <span class="text-xs ${l.is_now ? 'bg-green-100 text-green-600' : 'bg-blue-100 text-blue-600'} font-bold px-2.5 py-1 rounded-full">
                        ${l.is_now ? '● Şu An Aktif' : '🕐 Planlı'}
                    </span>
                    ${l.platform ? `<span class="text-xs bg-gray-100 text-gray-600 font-semibold px-2.5 py-1 rounded-full">${platformIcon(l.platform)} ${escHtml(l.platform)}</span>` : ''}
                    ${l.mode ? `<span class="text-xs bg-purple-100 text-purple-600 font-semibold px-2.5 py-1 rounded-full">${escHtml(l.mode)}</span>` : ''}
                    ${l.rank ? `<span class="text-xs bg-yellow-100 text-yellow-700 font-bold px-2.5 py-1 rounded-full">⭐ ${escHtml(l.rank)}</span>` : ''}
                </div>
                <h1 class="text-2xl font-bold text-gray-900 mb-1">${escHtml(l.title)}</h1>
                ${subtitle ? `<p class="text-brand-600 font-semibold">${escHtml(subtitle)}</p>` : ''}
            </div>

            <!-- Açıklama -->
            ${l.description ? `
            <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
                <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Açıklama</h3>
                <p class="text-gray-700 leading-relaxed">${escHtml(l.description)}</p>
            </div>` : ''}

            <!-- Detaylar -->
            <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
                <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-4">Detaylar</h3>
                <div class="grid grid-cols-2 gap-4 text-sm">
                    ${l.event_time && !l.is_now ? `
                    <div class="flex items-start gap-2">
                        <span class="text-lg">📅</span>
                        <div><p class="text-gray-400 text-xs">Tarih</p><p class="text-gray-800 font-semibold mt-0.5">${formatDate(l.event_time)}</p></div>
                    </div>` : ''}
                    ${l.duration_min ? `
                    <div class="flex items-start gap-2">
                        <span class="text-lg">⏱️</span>
                        <div><p class="text-gray-400 text-xs">Süre</p><p class="text-gray-800 font-semibold mt-0.5">${l.duration_min >= 60 ? Math.floor(l.duration_min/60)+'sa '+(l.duration_min%60||'') : l.duration_min+' dk'}</p></div>
                    </div>` : ''}
                    <div class="flex items-start gap-2">
                        <span class="text-lg">📡</span>
                        <div><p class="text-gray-400 text-xs">İletişim</p><p class="text-gray-800 font-semibold mt-0.5 capitalize">${escHtml(l.contact_pref)}</p></div>
                    </div>
                    <div class="flex items-start gap-2">
                        <span class="text-lg">📍</span>
                        <div><p class="text-gray-400 text-xs">Konum</p><p class="text-gray-800 font-semibold mt-0.5">${escHtml(l.location_text || 'Belirtilmemiş')}${l.distance_km ? ` <span class="text-gray-400 text-xs font-normal">(${l.distance_km} km)</span>` : ''}</p></div>
                    </div>
                    <div class="flex items-start gap-2">
                        <span class="text-lg">👁️</span>
                        <div><p class="text-gray-400 text-xs">Görüntülenme</p><p class="text-gray-800 font-semibold mt-0.5">${l.view_count}</p></div>
                    </div>
                    <div class="flex items-start gap-2">
                        <span class="text-lg">🕐</span>
                        <div><p class="text-gray-400 text-xs">Oluşturulma</p><p class="text-gray-800 font-semibold mt-0.5">${timeAgo(l.created_at)}</p></div>
                    </div>
                </div>
            </div>

            <!-- Harita -->
            ${l.lat && l.lng ? `
            <div class="bg-white rounded-2xl border border-gray-200 p-4 shadow-sm">
                <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3 px-2">Konum</h3>
                <div id="detail-map" class="border border-gray-100"></div>
                ${l.location_approx ? '<p class="text-xs text-gray-400 mt-2 px-2">* Yaklaşık konum gösteriliyor</p>' : ''}
            </div>` : ''}
        </div>

        <!-- Sağ: İlan Sahibi -->
        <div class="space-y-4">
            <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm sticky top-24">
                <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-4">İlan Sahibi</h3>

                <a href="/profil/${escHtml(l.author.username)}" class="flex items-center gap-3 mb-5">
                    <div class="relative">
                        <img src="${l.author.avatar || DEFAULT_AVT}" onerror="this.src='${DEFAULT_AVT}'"
                            class="w-12 h-12 rounded-full object-cover bg-gray-100">
                        ${l.author.is_online ? `<span class="absolute -bottom-0.5 -right-0.5 w-3.5 h-3.5 bg-green-500 border-2 border-white rounded-full"></span>` : ''}
                    </div>
                    <div>
                        <p class="text-gray-900 font-bold">${escHtml(l.author.username)}</p>
                        <p class="text-sm ${l.author.is_online ? 'text-green-500' : 'text-gray-400'}">
                            ${l.author.is_online ? 'Çevrimiçi' : 'Çevrimdışı'}
                        </p>
                    </div>
                </a>

                <!-- Aksiyonlar -->
                <div id="action-btns" class="space-y-2.5">
                    ${isOwner ? `
                    <div class="bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-center text-sm text-gray-500">Bu senin ilanın</div>
                    <button onclick="deleteListing()"
                        class="w-full bg-red-50 hover:bg-red-100 border border-red-200 text-red-600 font-semibold py-2.5 rounded-xl text-sm transition">
                        🗑️ İlanı Sil
                    </button>
                    ` : `
                    <button onclick="quickChat(${l.id}, ${l.user_id})"
                        class="w-full bg-brand-600 hover:bg-brand-700 text-white font-bold py-3 rounded-xl transition shadow-sm flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                        Mesaj Gönder
                    </button>
                    <button id="friend-btn" onclick="handleFriendAction(this, ${l.user_id})"
                        data-status="${rel.request_status || (rel.is_friend ? 'friend' : 'none')}"
                        class="w-full font-semibold py-2.5 rounded-xl transition text-sm border ${rel.is_friend
                            ? 'bg-green-50 border-green-200 text-green-700'
                            : 'bg-white border-gray-300 text-gray-700 hover:border-brand-300 hover:text-brand-700'}">
                        ${getFriendBtnLabel(rel)}
                    </button>
                    <button onclick="reportListing(${l.id})"
                        class="w-full text-gray-400 hover:text-gray-600 text-xs py-1.5 transition">
                        ⚠️ Rapor Et
                    </button>
                    `}
                </div>
            </div>
        </div>
    </div>`;

    // Harita
    if (l.lat && l.lng) {
        setTimeout(() => {
            const dmap = L.map('detail-map').setView([l.lat, l.lng], 14);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '© OpenStreetMap' }).addTo(dmap);
            L.circleMarker([l.lat, l.lng], {
                radius: l.location_approx ? 40 : 10,
                fillColor: '#4f46e5', color: '#fff', weight: 2,
                opacity: 1, fillOpacity: l.location_approx ? 0.2 : 0.85,
            }).addTo(dmap);
        }, 100);
    }
}

function getFriendBtnLabel(rel) {
    if (rel.is_friend) return '✓ Arkadaşsınız';
    if (rel.request_status === 'pending') return 'İstek Gönderildi';
    return '+ Arkadaş Ekle';
}

async function handleFriendAction(btn, userId) {
    if (!window.__user) { location.href = '/giris'; return; }
    const status = btn.dataset.status;
    if (status === 'friend' || status === 'pending') return;
    await quickFriendRequest(userId, btn);
    btn.dataset.status = 'pending';
}

async function deleteListing() {
    if (!confirm('Bu ilanı silmek istediğinizden emin misiniz?')) return;
    try {
        await api.delete('/api/listings/' + LISTING_ID);
        showToast('İlan silindi', 'success');
        setTimeout(() => location.href = '/profil', 800);
    } catch(e) {
        showToast(e.message || 'Silinemedi', 'error');
    }
}

async function reportListing(id) {
    const reason = prompt('Rapor nedeni:\n1 - Spam\n2 - Uygunsuz içerik\n3 - Sahte\n4 - Diğer\n\nBir numara girin:');
    const reasons = {'1':'spam','2':'offensive','3':'fake','4':'other'};
    const r = reasons[reason?.trim()] || null;
    if (!r) return;
    try {
        await api.post('/api/reports', { target_type: 'listing', target_id: id, reason: r });
        showToast('Rapor gönderildi', 'success');
    } catch(e) {
        showToast(e.message || 'Hata', 'error');
    }
}

document.addEventListener('DOMContentLoaded', loadDetail);
</script>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/app.php';
?>
