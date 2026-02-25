<?php
$pageTitle = 'Yakınındaki Aktiviteyi Bul';
$pageDesc  = 'Sanal oyun arkadaşı veya sosyal etkinlik için yakınındaki insanları bul.';
ob_start();
?>

<!-- HERO -->
<section class="relative overflow-hidden bg-gradient-to-br from-brand-50 via-white to-violet-100 py-20 md:py-28">
    <!-- Decorative circles -->
    <div class="absolute top-0 right-0 w-96 h-96 bg-brand-100 rounded-full opacity-40 -translate-y-1/2 translate-x-1/2 blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-0 left-0 w-72 h-72 bg-violet-100 rounded-full opacity-50 translate-y-1/2 -translate-x-1/2 blur-3xl pointer-events-none"></div>

    <div class="max-w-6xl mx-auto px-4 text-center relative">
        <div class="inline-flex items-center gap-2 bg-brand-600 rounded-full px-4 py-1.5 text-white text-sm font-semibold mb-8 shadow-lg shadow-brand-200">
            <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
            v1.0 · Yayında
        </div>

        <h1 class="text-5xl md:text-6xl font-extrabold text-gray-900 mb-6 leading-tight tracking-tight">
            Eğlenceyi<br>
            <span class="text-brand-600">Yerinde Yaşa!</span>
        </h1>

        <p class="text-xl text-gray-500 max-w-2xl mx-auto mb-10 leading-relaxed">
            Gerçek hayatta arkadaş ve aktiviteler keşfet. Oyun arkadaşı bul, etkinlik planla, buluş.
        </p>

        <!-- Activity type pills -->
        <div class="flex flex-wrap justify-center gap-3 mb-10">
            <span class="bg-white border border-brand-200 text-brand-700 rounded-full px-4 py-1.5 text-sm font-semibold shadow-sm">🎮 Oyun Arkadaşı</span>
            <span class="bg-white border border-brand-200 text-brand-700 rounded-full px-4 py-1.5 text-sm font-semibold shadow-sm">⚽ Spor</span>
            <span class="bg-white border border-brand-200 text-brand-700 rounded-full px-4 py-1.5 text-sm font-semibold shadow-sm">☕ Kafe Buluşması</span>
            <span class="bg-white border border-brand-200 text-brand-700 rounded-full px-4 py-1.5 text-sm font-semibold shadow-sm">🏕️ Doğa Gezisi</span>
            <span class="bg-white border border-brand-200 text-brand-700 rounded-full px-4 py-1.5 text-sm font-semibold shadow-sm">🎬 Film / Konser</span>
        </div>

        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="/kesfet" class="bg-brand-600 hover:bg-brand-700 text-white font-bold px-8 py-4 rounded-2xl text-lg transition shadow-xl shadow-brand-200">
                Devam Et →
            </a>
            <a href="/kayit" class="bg-white hover:bg-gray-50 text-gray-700 font-semibold px-8 py-4 rounded-2xl text-lg transition border border-gray-200 shadow-sm">
                Zaten Üyeyim
            </a>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-3 gap-6 max-w-sm mx-auto mt-16">
            <div class="text-center">
                <div class="text-3xl font-extrabold text-brand-600" id="stat-listings">—</div>
                <div class="text-gray-400 text-xs mt-1">Aktif İlan</div>
            </div>
            <div class="text-center">
                <div class="text-3xl font-extrabold text-brand-600" id="stat-users">—</div>
                <div class="text-gray-400 text-xs mt-1">Üye</div>
            </div>
            <div class="text-center">
                <div class="text-3xl font-extrabold text-brand-600" id="stat-cities">—</div>
                <div class="text-gray-400 text-xs mt-1">Şehir</div>
            </div>
        </div>
    </div>
</section>

<!-- AKTİVİTE TİPLERİ -->
<section class="py-20 bg-white">
    <div class="max-w-6xl mx-auto px-4">
        <div class="text-center mb-14">
            <h2 class="text-3xl font-extrabold text-gray-900 mb-3">İki Türde İlan</h2>
            <p class="text-gray-500 text-lg">Sanal veya yüz yüze — senin seçimin</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Sanal -->
            <div class="group bg-gradient-to-br from-brand-50 to-violet-100 border-2 border-brand-200 rounded-3xl p-8 hover:border-brand-400 hover:shadow-xl transition-all duration-300">
                <div class="w-14 h-14 bg-brand-600 rounded-2xl flex items-center justify-center text-2xl mb-5 group-hover:scale-110 transition">🎮</div>
                <h3 class="text-2xl font-bold text-gray-900 mb-3">Sanal Aktivite</h3>
                <p class="text-gray-600 mb-5 leading-relaxed">
                    Online oyun arkadaşı bul. PC, konsol, mobil — her platform. Duo, squad, takım kur.
                </p>
                <ul class="space-y-2 text-sm text-gray-600">
                    <li class="flex items-center gap-2"><span class="text-brand-500 font-bold">✓</span> Oyun ve platform seçimi</li>
                    <li class="flex items-center gap-2"><span class="text-brand-500 font-bold">✓</span> Rank / seviye belirt</li>
                    <li class="flex items-center gap-2"><span class="text-brand-500 font-bold">✓</span> Şimdi veya planlı</li>
                </ul>
            </div>

            <!-- Sosyal -->
            <div class="group bg-gradient-to-br from-orange-50 to-amber-100 border-2 border-orange-200 rounded-3xl p-8 hover:border-orange-400 hover:shadow-xl transition-all duration-300">
                <div class="w-14 h-14 bg-orange-500 rounded-2xl flex items-center justify-center text-2xl mb-5 group-hover:scale-110 transition">🤝</div>
                <h3 class="text-2xl font-bold text-gray-900 mb-3">Sosyal Aktivite</h3>
                <p class="text-gray-600 mb-5 leading-relaxed">
                    Gerçek hayatta buluşma planla. Spor, kafe, piknik, konser ve daha fazlası.
                </p>
                <ul class="space-y-2 text-sm text-gray-600">
                    <li class="flex items-center gap-2"><span class="text-orange-500 font-bold">✓</span> Spor, yemek, seyahat, sanat</li>
                    <li class="flex items-center gap-2"><span class="text-orange-500 font-bold">✓</span> Konum ve buluşma noktası</li>
                    <li class="flex items-center gap-2"><span class="text-orange-500 font-bold">✓</span> Tarih ve saat belirt</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- NASIL ÇALIŞIR -->
<section class="py-20 bg-gray-50">
    <div class="max-w-6xl mx-auto px-4">
        <div class="text-center mb-14">
            <h2 class="text-3xl font-extrabold text-gray-900 mb-3">Nasıl Çalışır?</h2>
            <p class="text-gray-500">3 adımda başla</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 relative">
            <div class="hidden md:block absolute top-10 left-1/3 right-1/3 h-0.5 bg-gradient-to-r from-brand-200 to-brand-300"></div>
            <?php
            $steps = [
                ['🗓️', '1', 'İlan Oluştur', 'Sanal ya da sosyal aktiviteni belirle, konum ve zamanı seç.', 'brand'],
                ['🗺️', '2', 'Haritada Keşfet', 'Yakınındaki aktif ilanları haritada veya listede gör, filtrele.', 'brand'],
                ['💬', '3', 'Bağlan & Buluş', 'Mesaj gönder, arkadaş ekle ve buluşun!', 'brand'],
            ];
            foreach ($steps as [$icon, $num, $title, $desc, $color]): ?>
            <div class="bg-white rounded-3xl p-8 text-center shadow-sm border border-gray-100 relative hover:shadow-md transition">
                <div class="w-16 h-16 bg-brand-600 rounded-2xl flex items-center justify-center text-3xl mx-auto mb-5 shadow-lg shadow-brand-200">
                    <?= $icon ?>
                </div>
                <div class="absolute -top-3 left-1/2 -translate-x-1/2 bg-brand-600 text-white text-xs font-bold w-6 h-6 rounded-full flex items-center justify-center shadow"><?= $num ?></div>
                <h3 class="text-lg font-bold text-gray-900 mb-2"><?= $title ?></h3>
                <p class="text-gray-500 text-sm leading-relaxed"><?= $desc ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- GÜNCEL İLANLAR -->
<section class="py-20 bg-white">
    <div class="max-w-6xl mx-auto px-4">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h2 class="text-2xl font-extrabold text-gray-900">Güncel İlanlar</h2>
                <p class="text-gray-500 text-sm mt-1">Yakınındaki son ilanlar</p>
            </div>
            <a href="/kesfet" class="text-brand-600 hover:text-brand-700 text-sm font-semibold flex items-center gap-1 hover:gap-2 transition-all">
                Tümünü Gör <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>
        <div id="featured-listings" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <div class="col-span-3 text-center text-gray-400 py-16">
                <div class="w-8 h-8 border-2 border-brand-300 border-t-brand-600 rounded-full animate-spin mx-auto mb-3"></div>
                Yükleniyor...
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="py-24 bg-gradient-to-br from-brand-600 via-brand-700 to-violet-700">
    <div class="max-w-3xl mx-auto px-4 text-center">
        <h2 class="text-4xl font-extrabold text-white mb-4">Seni Bekleyen Biri Var!</h2>
        <p class="text-white/80 text-lg mb-8">Şimdi kayıt ol, yakınındaki ilanları keşfet.</p>
        <a href="/kayit" class="inline-block bg-white text-brand-700 font-bold px-10 py-4 rounded-2xl text-lg hover:bg-gray-50 transition shadow-xl">
            Ücretsiz Başla →
        </a>
    </div>
</section>

<script>
const DEFAULT_AVT = '/assets/img/default-avatar.svg';

function activityBadge(l) {
    if (l.activity_type === 'social') {
        return `<span class="text-xs bg-orange-100 text-orange-600 font-semibold px-2 py-0.5 rounded-full">🤝 Sosyal</span>`;
    }
    return `<span class="text-xs bg-brand-100 text-brand-600 font-semibold px-2 py-0.5 rounded-full">🎮 Sanal</span>`;
}

function escHtml(s) {
    if (!s) return '';
    return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

// İstatistikleri gerçek veriden yükle
(async () => {
    try {
        const r = await fetch('/api/stats');
        const { data } = await r.json();
        if (data) {
            document.getElementById('stat-listings').textContent = data.listings || '—';
            document.getElementById('stat-users').textContent    = data.users    || '—';
            document.getElementById('stat-cities').textContent   = data.cities   || '—';
        }
    } catch(e) {}
})();

// Güncel ilanları yükle
(async () => {
    try {
        const r = await fetch('/api/listings?lat=41.015&lng=28.979&radius=200&limit=6');
        const { data } = await r.json();
        const container = document.getElementById('featured-listings');
        if (!data || !data.length) {
            container.innerHTML = `<div class="col-span-3 text-center py-16">
                <div class="text-5xl mb-4">🎯</div>
                <p class="text-gray-500 mb-4">Henüz ilan yok.</p>
                <a href="/kayit" class="bg-brand-600 text-white font-semibold px-6 py-3 rounded-xl hover:bg-brand-700 transition">İlk İlanı Sen Oluştur</a>
            </div>`;
            return;
        }
        container.innerHTML = data.map(l => `
            <a href="/ilan/${l.id}" class="group bg-white border border-gray-200 hover:border-brand-300 hover:shadow-md rounded-2xl p-5 transition block">
                <div class="flex items-center gap-2 mb-3 flex-wrap">
                    ${activityBadge(l)}
                    ${l.platform ? `<span class="text-xs bg-gray-100 text-gray-600 px-2 py-0.5 rounded-full">${platformIcon(l.platform)} ${l.platform}</span>` : ''}
                    <span class="ml-auto text-xs ${l.is_now ? 'text-green-600' : 'text-blue-600'} font-medium">
                        ${l.is_now ? '● Şimdi' : '🕐 Planlı'}
                    </span>
                </div>
                <h3 class="text-gray-900 font-semibold mb-1 group-hover:text-brand-600 transition">${escHtml(l.title)}</h3>
                <p class="text-gray-500 text-sm">${escHtml(l.game_name || l.activity_name || '')}${l.rank ? ' · ' + escHtml(l.rank) : ''}</p>
                <div class="flex items-center justify-between mt-4 pt-3 border-t border-gray-100">
                    <div class="flex items-center gap-2">
                        <img src="${l.author?.avatar || DEFAULT_AVT}" class="w-6 h-6 rounded-full object-cover bg-gray-200"
                             onerror="this.src='${DEFAULT_AVT}'" alt="">
                        <span class="text-gray-600 text-xs font-medium">${escHtml(l.author?.username || '')}</span>
                        ${l.author?.is_online ? '<span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span>' : ''}
                    </div>
                    ${l.distance_km ? `<span class="text-gray-400 text-xs">📍 ${l.distance_km} km</span>` : ''}
                </div>
            </a>
        `).join('');
    } catch(e) {}
})();
</script>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/app.php';
?>
