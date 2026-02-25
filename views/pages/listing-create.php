<?php
$pageTitle = 'İlan Oluştur';
$extraHead = '<style>#mini-map{height:260px;border-radius:16px;overflow:hidden;border:1px solid #e5e7eb;}</style>';
ob_start();
?>

<div class="max-w-2xl mx-auto px-4 py-10">
    <div class="mb-8">
        <a href="/kesfet" class="inline-flex items-center gap-1.5 text-gray-500 hover:text-brand-600 text-sm font-medium transition mb-4">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Keşfet
        </a>
        <h1 class="text-2xl font-extrabold text-gray-900">İlan Oluştur</h1>
        <p class="text-gray-500 mt-1">Sanal ya da sosyal bir aktivite için ilan ver.</p>
    </div>

    <form id="create-form" class="space-y-6">

        <!-- ── ADIM 1: Aktivite Tipi ─────────────────────────────────── -->
        <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
            <h2 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                <span class="w-6 h-6 bg-brand-600 text-white rounded-full flex items-center justify-center text-xs font-bold">1</span>
                Aktivite Türü
            </h2>
            <div class="grid grid-cols-2 gap-3">
                <!-- Sanal -->
                <button type="button" id="type-virtual"
                    onclick="setActivityType('virtual')"
                    class="type-btn selected flex flex-col items-center gap-3 p-5 rounded-2xl border-2 border-brand-400 bg-brand-50 transition">
                    <span class="text-3xl">🎮</span>
                    <div class="text-center">
                        <div class="font-bold text-gray-900 text-sm">Sanal Aktivite</div>
                        <div class="text-gray-500 text-xs mt-0.5">Online oyun, e-spor</div>
                    </div>
                </button>
                <!-- Sosyal -->
                <button type="button" id="type-social"
                    onclick="setActivityType('social')"
                    class="type-btn flex flex-col items-center gap-3 p-5 rounded-2xl border-2 border-gray-200 bg-white hover:border-orange-300 hover:bg-orange-50 transition">
                    <span class="text-3xl">🤝</span>
                    <div class="text-center">
                        <div class="font-bold text-gray-900 text-sm">Sosyal Aktivite</div>
                        <div class="text-gray-500 text-xs mt-0.5">Spor, kafe, piknik...</div>
                    </div>
                </button>
            </div>
            <input type="hidden" id="activity_type" value="virtual">
        </div>

        <!-- ── ADIM 2: Aktivite Detayı ──────────────────────────────── -->
        <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
            <h2 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                <span class="w-6 h-6 bg-brand-600 text-white rounded-full flex items-center justify-center text-xs font-bold">2</span>
                Aktivite Detayı
            </h2>

            <!-- Başlık -->
            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Başlık <span class="text-red-500">*</span></label>
                <input type="text" id="title" maxlength="150" required
                    placeholder="Örn: Valorant Duo Arıyorum / Hafta sonu futbol maçı"
                    class="w-full bg-gray-50 border border-gray-300 text-gray-900 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand-400 focus:border-brand-400 transition placeholder-gray-400">
            </div>

            <!-- Sanal alanları -->
            <div id="virtual-fields">
                <div class="grid grid-cols-2 gap-3 mb-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Oyun <span class="text-red-500">*</span></label>
                        <select id="game_name_select" onchange="onGameSelect(this.value)"
                            class="w-full bg-gray-50 border border-gray-300 text-gray-900 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand-400 focus:border-brand-400 transition">
                            <option value="">-- Oyun Seç --</option>
                            <optgroup label="🎯 FPS / Atıcı">
                                <option>Valorant</option>
                                <option>CS2</option>
                                <option>Overwatch 2</option>
                                <option>Rainbow Six Siege</option>
                                <option>Call of Duty</option>
                                <option>Battlefield 2042</option>
                            </optgroup>
                            <optgroup label="🏆 MOBA">
                                <option>League of Legends</option>
                                <option>Dota 2</option>
                                <option>Smite</option>
                            </optgroup>
                            <optgroup label="💥 Battle Royale">
                                <option>Fortnite</option>
                                <option>PUBG</option>
                                <option>Apex Legends</option>
                                <option>PUBG Mobile</option>
                                <option>Free Fire</option>
                            </optgroup>
                            <optgroup label="⚽ Spor">
                                <option>FIFA 25</option>
                                <option>eFootball 2025</option>
                                <option>Rocket League</option>
                                <option>NBA 2K25</option>
                            </optgroup>
                            <optgroup label="🌍 MMO / RPG">
                                <option>Elden Ring</option>
                                <option>Diablo IV</option>
                                <option>World of Warcraft</option>
                                <option>Path of Exile</option>
                                <option>Lost Ark</option>
                            </optgroup>
                            <optgroup label="🏗️ Sandbox / Açık Dünya">
                                <option>Minecraft</option>
                                <option>GTA Online</option>
                                <option>Roblox</option>
                                <option>Terraria</option>
                            </optgroup>
                            <optgroup label="♟️ Strateji / Kart">
                                <option>Clash Royale</option>
                                <option>Clash of Clans</option>
                                <option>Age of Empires IV</option>
                                <option>Hearthstone</option>
                                <option>Magic: The Gathering Arena</option>
                            </optgroup>
                            <optgroup label="📱 Mobil">
                                <option>Mobile Legends</option>
                                <option>Brawl Stars</option>
                                <option>Wild Rift</option>
                                <option>Honor of Kings</option>
                            </optgroup>
                            <optgroup label="✏️ Diğer">
                                <option value="__other__">Listede yok, kendim yazacağım</option>
                            </optgroup>
                        </select>
                        <!-- Özel oyun adı (sadece "Diğer" seçilince görünür) -->
                        <input type="text" id="game_name_custom" placeholder="Oyun adını yaz..."
                            class="hidden mt-2 w-full bg-gray-50 border border-gray-300 text-gray-900 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand-400 focus:border-brand-400 transition placeholder-gray-400"
                            oninput="document.getElementById('game_name').value = this.value">
                        <input type="hidden" id="game_name">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Platform</label>
                        <select id="platform" class="w-full bg-gray-50 border border-gray-300 text-gray-900 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand-400 focus:border-brand-400 transition">
                            <option value="PC">🖥️ PC</option>
                            <option value="PS">🎮 PlayStation</option>
                            <option value="Xbox">🟢 Xbox</option>
                            <option value="Mobile">📱 Mobil</option>
                            <option value="Switch">🕹️ Nintendo Switch</option>
                            <option value="Other">🎲 Diğer</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3 mb-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Mod</label>
                        <select id="mode" class="w-full bg-gray-50 border border-gray-300 text-gray-900 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand-400 focus:border-brand-400 transition">
                            <option value="duo">Duo</option>
                            <option value="squad">Squad</option>
                            <option value="team">Takım</option>
                            <option value="custom">Özel</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Rank / Seviye</label>
                        <input type="text" id="rank" maxlength="50" placeholder="Silver, Gold, Plat..."
                            class="w-full bg-gray-50 border border-gray-300 text-gray-900 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand-400 focus:border-brand-400 transition placeholder-gray-400">
                    </div>
                </div>
            </div>

            <!-- Sosyal alanları -->
            <div id="social-fields" class="hidden mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Aktivite Kategorisi</label>
                <div class="grid grid-cols-3 sm:grid-cols-4 gap-2 mb-4" id="social-categories">
                    <?php
                    $cats = [
                        ['⚽','Futbol','futbol'], ['🏀','Basketbol','basketbol'], ['🎾','Tenis','tenis'],
                        ['🏊','Yüzme','yüzme'], ['🚴','Bisiklet','bisiklet'], ['🥊','Spor Salonu','spor salonu'],
                        ['☕','Kafe','kafe'], ['🍕','Yemek','yemek'], ['🎬','Sinema','sinema'],
                        ['🏕️','Kamp','kamp'], ['🎵','Konser','konser'], ['🖼️','Sergi/Müze','sergi'],
                        ['📚','Kitap Kulübü','kitap'], ['🎲','Masa Oyunu','masa oyunu'], ['🌳','Yürüyüş','yürüyüş'],
                        ['✈️','Seyahat','seyahat'],
                    ];
                    foreach ($cats as [$emoji, $label, $val]):
                    ?>
                    <button type="button"
                        onclick="selectCategory('<?= htmlspecialchars($val) ?>', this)"
                        class="cat-btn flex flex-col items-center gap-1 p-2.5 rounded-xl border border-gray-200 bg-gray-50 hover:border-orange-300 hover:bg-orange-50 transition text-xs font-medium text-gray-700">
                        <span class="text-xl"><?= $emoji ?></span>
                        <?= htmlspecialchars($label) ?>
                    </button>
                    <?php endforeach; ?>
                </div>
                <input type="hidden" id="activity_name" value="">
                <input type="text" id="activity_name_custom" placeholder="Veya özel kategori yaz..."
                    class="w-full bg-gray-50 border border-gray-300 text-gray-900 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand-400 focus:border-brand-400 transition placeholder-gray-400">
            </div>

            <!-- Açıklama -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Açıklama</label>
                <textarea id="description" rows="3" maxlength="1000"
                    placeholder="Kendini tanıt, ne aradığını anlat, detayları paylaş..."
                    class="w-full bg-gray-50 border border-gray-300 text-gray-900 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand-400 focus:border-brand-400 transition placeholder-gray-400 resize-none"></textarea>
            </div>
        </div>

        <!-- ── ADIM 3: Zaman ────────────────────────────────────────── -->
        <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
            <h2 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                <span class="w-6 h-6 bg-brand-600 text-white rounded-full flex items-center justify-center text-xs font-bold">3</span>
                Ne Zaman?
            </h2>
            <div class="flex gap-3 mb-4">
                <button type="button" id="btn-now" onclick="setTimeMode(true)"
                    class="flex-1 bg-brand-600 border-2 border-brand-600 text-white font-semibold py-3 rounded-xl transition text-sm">
                    🟢 Şu An
                </button>
                <button type="button" id="btn-planned" onclick="setTimeMode(false)"
                    class="flex-1 bg-gray-50 border-2 border-gray-300 text-gray-600 hover:border-brand-400 font-semibold py-3 rounded-xl transition text-sm">
                    🕐 Tarih Seç
                </button>
            </div>
            <div id="planned-time" class="hidden grid grid-cols-2 gap-3">
                <div>
                    <label class="text-xs font-semibold text-gray-600 mb-1 block">Tarih & Saat</label>
                    <input type="datetime-local" id="event_time"
                        class="w-full bg-gray-50 border border-gray-300 text-gray-900 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand-400 focus:border-brand-400 transition">
                </div>
                <div>
                    <label class="text-xs font-semibold text-gray-600 mb-1 block">Tahmini Süre</label>
                    <select id="duration_min" class="w-full bg-gray-50 border border-gray-300 text-gray-900 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand-400 focus:border-brand-400 transition">
                        <option value="">Belirtilmemiş</option>
                        <option value="30">30 dakika</option>
                        <option value="60">1 saat</option>
                        <option value="90">1.5 saat</option>
                        <option value="120">2 saat</option>
                        <option value="180">3 saat</option>
                        <option value="240">4+ saat</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- ── ADIM 4: Konum (sadece sosyal aktivitede gösterilir) ── -->
        <div id="location-section" class="hidden bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
            <h2 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                <span class="w-6 h-6 bg-brand-600 text-white rounded-full flex items-center justify-center text-xs font-bold">4</span>
                Konum
            </h2>

            <div class="flex gap-2 mb-3">
                <div class="relative flex-1">
                    <input type="text" id="loc-search" placeholder="Adres veya şehir ara..."
                        class="w-full bg-gray-50 border border-gray-300 text-gray-900 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand-400 focus:border-brand-400 transition placeholder-gray-400">
                    <div id="loc-suggestions" class="hidden absolute top-full left-0 right-0 mt-1 bg-white border border-gray-200 rounded-xl shadow-lg z-50 max-h-44 overflow-y-auto"></div>
                </div>
                <button type="button" id="btn-my-loc" title="Mevcut konumumu kullan"
                    class="bg-gray-50 border border-gray-300 hover:border-brand-400 hover:bg-brand-50 text-gray-600 hover:text-brand-600 rounded-xl px-4 transition text-sm font-semibold whitespace-nowrap">
                    📍 Konumum
                </button>
            </div>

            <div id="mini-map" class="mb-3"></div>
            <div id="loc-display" class="text-sm text-gray-500 mb-3 min-h-5"></div>

            <label class="flex items-center gap-2.5 text-sm text-gray-600 cursor-pointer">
                <input type="checkbox" id="location_approx" class="w-4 h-4 rounded border-gray-300 text-brand-600 focus:ring-brand-400">
                <span>Yaklaşık konum göster (~3 km hata payı) <span class="text-gray-400">— Gizlilik için önerilir</span></span>
            </label>

            <input type="hidden" id="lat">
            <input type="hidden" id="lng">
            <input type="hidden" id="location_text">
        </div>

        <!-- ── ADIM 5: İletişim ─────────────────────────────────────── -->
        <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
            <h2 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                <span class="w-6 h-6 bg-brand-600 text-white rounded-full flex items-center justify-center text-xs font-bold">5</span>
                İletişim
            </h2>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">İletişim Tercihi</label>
                    <select id="contact_pref" class="w-full bg-gray-50 border border-gray-300 text-gray-900 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand-400 focus:border-brand-400 transition">
                        <option value="any">Site mesajı yeterli</option>
                        <option value="discord">Discord</option>
                        <option value="platform">Platform üzerinden</option>
                        <option value="ingame">Oyun içi</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">İletişim Bilgisi <span class="text-gray-400 font-normal">(opsiyonel)</span></label>
                    <input type="text" id="contact_info" maxlength="100" placeholder="Discord kullanıcı adı vb."
                        class="w-full bg-gray-50 border border-gray-300 text-gray-900 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand-400 focus:border-brand-400 transition placeholder-gray-400">
                </div>
            </div>
        </div>

        <!-- Hata -->
        <div id="form-error" class="hidden bg-red-50 border border-red-200 text-red-700 rounded-xl px-4 py-3 text-sm"></div>

        <!-- Submit -->
        <button type="submit" id="submit-btn"
            class="w-full bg-brand-600 hover:bg-brand-700 text-white font-bold py-4 rounded-2xl text-base transition shadow-xl shadow-brand-200 disabled:opacity-50 disabled:cursor-not-allowed">
            İlanı Yayınla
        </button>
    </form>
</div>

<script>
let miniMap, pinMarker;
let selectedLat = null, selectedLng = null;
let isNowMode = true;
let currentActivityType = 'virtual';

// ── Oyun Seçimi ──────────────────────────────────────────────────
function onGameSelect(val) {
    const custom = document.getElementById('game_name_custom');
    const hidden = document.getElementById('game_name');
    if (val === '__other__') {
        custom.classList.remove('hidden');
        custom.focus();
        hidden.value = '';
    } else {
        custom.classList.add('hidden');
        hidden.value = val;
    }
}

// ── Aktivite Tipi ─────────────────────────────────────────────────
function setActivityType(type) {
    currentActivityType = type;
    document.getElementById('activity_type').value = type;

    const vBtn = document.getElementById('type-virtual');
    const sBtn = document.getElementById('type-social');

    if (type === 'virtual') {
        vBtn.className = 'type-btn selected flex flex-col items-center gap-3 p-5 rounded-2xl border-2 border-brand-400 bg-brand-50 transition';
        sBtn.className = 'type-btn flex flex-col items-center gap-3 p-5 rounded-2xl border-2 border-gray-200 bg-white hover:border-orange-300 hover:bg-orange-50 transition';
        document.getElementById('virtual-fields').classList.remove('hidden');
        document.getElementById('social-fields').classList.add('hidden');
        document.getElementById('location-section').classList.add('hidden');
    } else {
        sBtn.className = 'type-btn selected flex flex-col items-center gap-3 p-5 rounded-2xl border-2 border-orange-400 bg-orange-50 transition';
        vBtn.className = 'type-btn flex flex-col items-center gap-3 p-5 rounded-2xl border-2 border-gray-200 bg-white hover:border-brand-300 hover:bg-brand-50 transition';
        document.getElementById('social-fields').classList.remove('hidden');
        document.getElementById('virtual-fields').classList.add('hidden');
        document.getElementById('location-section').classList.remove('hidden');
        if (!miniMap) initMiniMap();
        setTimeout(() => miniMap && miniMap.invalidateSize(), 100);
    }
}

// ── Sosyal kategori seç ──────────────────────────────────────────
function selectCategory(val, el) {
    document.querySelectorAll('.cat-btn').forEach(b => {
        b.className = 'cat-btn flex flex-col items-center gap-1 p-2.5 rounded-xl border border-gray-200 bg-gray-50 hover:border-orange-300 hover:bg-orange-50 transition text-xs font-medium text-gray-700';
    });
    el.className = 'cat-btn flex flex-col items-center gap-1 p-2.5 rounded-xl border-2 border-orange-400 bg-orange-100 transition text-xs font-bold text-orange-700';
    document.getElementById('activity_name').value = val;
    document.getElementById('activity_name_custom').value = '';
}

document.getElementById('activity_name_custom')?.addEventListener('input', (e) => {
    document.getElementById('activity_name').value = e.target.value;
    document.querySelectorAll('.cat-btn').forEach(b => {
        b.className = 'cat-btn flex flex-col items-center gap-1 p-2.5 rounded-xl border border-gray-200 bg-gray-50 hover:border-orange-300 hover:bg-orange-50 transition text-xs font-medium text-gray-700';
    });
});

// ── Mini Harita ───────────────────────────────────────────────────
function initMiniMap() {
    miniMap = L.map('mini-map').setView([41.0082, 28.9784], 10);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap'
    }).addTo(miniMap);
    getUserLocation().then(({ lat, lng }) => miniMap.setView([lat, lng], 12)).catch(() => {});

    miniMap.on('click', async (e) => {
        placePin(e.latlng.lat, e.latlng.lng);
        try {
            const info = await reverseGeocode(e.latlng.lat, e.latlng.lng);
            const name = info?.display_name || 'Seçilen Konum';
            document.getElementById('loc-search').value = name.substring(0, 80);
            document.getElementById('location_text').value = name.substring(0, 300);
            document.getElementById('loc-display').textContent = '📍 ' + name.substring(0, 80);
        } catch(e) {}
    });
}

function placePin(lat, lng) {
    selectedLat = lat;
    selectedLng = lng;
    document.getElementById('lat').value = lat;
    document.getElementById('lng').value = lng;

    if (pinMarker) miniMap.removeLayer(pinMarker);
    pinMarker = L.marker([lat, lng], {
        icon: L.divIcon({
            html: '<div style="background:#4f46e5;width:18px;height:18px;border-radius:50%;border:3px solid white;box-shadow:0 2px 8px rgba(0,0,0,.35)"></div>',
            iconAnchor: [9, 9], className: ''
        })
    }).addTo(miniMap);
    miniMap.setView([lat, lng], 14);
}

// ── Konum Arama ───────────────────────────────────────────────────
let locTimeout;
document.getElementById('loc-search').addEventListener('input', (e) => {
    clearTimeout(locTimeout);
    const q = e.target.value.trim();
    const sug = document.getElementById('loc-suggestions');
    if (q.length < 3) { sug.classList.add('hidden'); return; }
    locTimeout = setTimeout(async () => {
        try {
            const results = await geocodeAddress(q);
            if (!results.length) { sug.classList.add('hidden'); return; }
            sug.innerHTML = results.slice(0, 5).map(r => `
                <button type="button"
                    class="w-full text-left px-3 py-2.5 text-sm text-gray-700 hover:bg-brand-50 hover:text-brand-700 transition truncate border-b border-gray-100 last:border-0"
                    onclick="selectLoc(${r.lat}, ${r.lon}, ${JSON.stringify(r.display_name.substring(0, 80))})">
                    📍 ${escHtml(r.display_name.substring(0, 80))}
                </button>`).join('');
            sug.classList.remove('hidden');
        } catch(e) {}
    }, 600);
});

document.addEventListener('click', e => {
    if (!document.getElementById('loc-search').contains(e.target))
        document.getElementById('loc-suggestions').classList.add('hidden');
});

function selectLoc(lat, lng, name) {
    placePin(parseFloat(lat), parseFloat(lng));
    document.getElementById('loc-search').value = name;
    document.getElementById('location_text').value = name;
    document.getElementById('loc-display').textContent = '📍 ' + name;
    document.getElementById('loc-suggestions').classList.add('hidden');
}

document.getElementById('btn-my-loc').addEventListener('click', async () => {
    const btn = document.getElementById('btn-my-loc');
    btn.textContent = '⏳ Alınıyor...';
    btn.disabled = true;
    try {
        const { lat, lng } = await getUserLocation();
        placePin(lat, lng);
        const info = await reverseGeocode(lat, lng);
        const name = info?.display_name || 'Mevcut Konum';
        document.getElementById('loc-search').value = name.substring(0, 80);
        document.getElementById('location_text').value = name.substring(0, 300);
        document.getElementById('loc-display').textContent = '📍 ' + name.substring(0, 80);
        showToast('Konum alındı!', 'success');
    } catch(err) {
        showToast(err.message || 'Konum alınamadı', 'warning');
    } finally {
        btn.textContent = '📍 Konumum';
        btn.disabled = false;
    }
});

// ── Zaman Modu ─────────────────────────────────────────────────────
function setTimeMode(isNow) {
    isNowMode = isNow;
    const nowBtn = document.getElementById('btn-now');
    const planBtn = document.getElementById('btn-planned');
    if (isNow) {
        nowBtn.className  = 'flex-1 bg-brand-600 border-2 border-brand-600 text-white font-semibold py-3 rounded-xl transition text-sm';
        planBtn.className = 'flex-1 bg-gray-50 border-2 border-gray-300 text-gray-600 hover:border-brand-400 font-semibold py-3 rounded-xl transition text-sm';
    } else {
        planBtn.className = 'flex-1 bg-brand-600 border-2 border-brand-600 text-white font-semibold py-3 rounded-xl transition text-sm';
        nowBtn.className  = 'flex-1 bg-gray-50 border-2 border-gray-300 text-gray-600 hover:border-brand-400 font-semibold py-3 rounded-xl transition text-sm';
    }
    document.getElementById('planned-time').classList.toggle('hidden', isNow);
}

// ── Form Submit ────────────────────────────────────────────────────
document.getElementById('create-form').addEventListener('submit', async (e) => {
    e.preventDefault();
    const btn     = document.getElementById('submit-btn');
    const errEl   = document.getElementById('form-error');
    const actType = currentActivityType;
    errEl.classList.add('hidden');

    if (actType === 'social' && (!selectedLat || !selectedLng)) {
        errEl.textContent = 'Lütfen haritadan bir konum seçin veya adres arayın';
        errEl.classList.remove('hidden');
        return;
    }
    if (actType === 'virtual' && !document.getElementById('game_name').value.trim()) {
        errEl.textContent = 'Sanal aktivite için oyun adı gereklidir';
        errEl.classList.remove('hidden');
        return;
    }
    if (actType === 'social' && !document.getElementById('activity_name').value.trim()) {
        errEl.textContent = 'Lütfen bir aktivite kategorisi seçin';
        errEl.classList.remove('hidden');
        return;
    }

    btn.disabled = true;
    btn.textContent = 'Yayınlanıyor...';

    const payload = {
        activity_type:   actType,
        activity_name:   actType === 'social' ? document.getElementById('activity_name').value : null,
        title:           document.getElementById('title').value.trim(),
        game_name:       actType === 'virtual' ? document.getElementById('game_name').value.trim() : null,
        platform:        actType === 'virtual' ? document.getElementById('platform').value : null,
        mode:            actType === 'virtual' ? document.getElementById('mode').value : null,
        rank:            actType === 'virtual' ? (document.getElementById('rank').value.trim() || null) : null,
        description:     document.getElementById('description').value.trim() || null,
        is_now:          isNowMode,
        event_time:      isNowMode ? null : (document.getElementById('event_time').value || null),
        duration_min:    document.getElementById('duration_min').value || null,
        contact_pref:    document.getElementById('contact_pref').value,
        contact_info:    document.getElementById('contact_info').value.trim() || null,
        lat:             actType === 'social' ? selectedLat : null,
        lng:             actType === 'social' ? selectedLng : null,
        location_text:   actType === 'social' ? (document.getElementById('location_text').value || null) : null,
        location_approx: actType === 'social' ? document.getElementById('location_approx').checked : false,
    };

    try {
        const res = await api.post('/api/listings', payload);
        showToast('İlan yayınlandı!', 'success');
        setTimeout(() => location.href = `/ilan/${res.data.id}`, 600);
    } catch(err) {
        const msg = err.data?.errors
            ? Object.values(err.data.errors).join(' · ')
            : (err.message || 'Hata oluştu');
        errEl.textContent = msg;
        errEl.classList.remove('hidden');
        btn.disabled = false;
        btn.textContent = 'İlanı Yayınla';
    }
});

// ── Init ───────────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
    // Harita yalnızca sosyal aktivite seçilince init edilir
});
</script>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/app.php';
?>
