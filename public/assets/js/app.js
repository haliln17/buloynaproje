/**
 * Buloyna - Global App JS
 * Tüm sayfalarda yüklenir (layouts/app.php içinden)
 */

// ── API Helper ────────────────────────────────────────────────────────────────
const api = {
    async _req(method, url, data = null, isForm = false) {
        const opts = { method, headers: {} };
        if (data) {
            if (isForm) {
                opts.body = data; // FormData
            } else {
                opts.headers['Content-Type'] = 'application/json';
                opts.body = JSON.stringify(data);
            }
        }
        const res = await fetch(url, opts);
        const json = await res.json();
        if (!res.ok) {
            const err = new Error(json.error || 'Hata oluştu');
            err.status = res.status;
            err.data   = json;
            throw err;
        }
        return json;
    },
    get:    (url)            => api._req('GET',    url),
    post:   (url, data)      => api._req('POST',   url, data),
    put:    (url, data)      => api._req('PUT',    url, data),
    patch:  (url, data)      => api._req('PATCH',  url, data),
    delete: (url)            => api._req('DELETE', url),
    upload: (url, formData)  => api._req('POST',   url, formData, true),
};

// ── Toast Bildirimleri ────────────────────────────────────────────────────────
function showToast(msg, type = 'info', duration = 3500) {
    const colors = {
        success: 'bg-green-600',
        error:   'bg-red-600',
        warning: 'bg-yellow-600',
        info:    'bg-blue-600',
    };
    const container = document.getElementById('toast-container');
    if (!container) return;

    const el = document.createElement('div');
    el.className = `toast mb-2 px-4 py-3 rounded-lg text-white text-sm shadow-lg cursor-pointer max-w-xs ${colors[type] || colors.info}`;
    el.textContent = msg;
    el.addEventListener('click', () => el.remove());
    container.appendChild(el);
    setTimeout(() => { if (el.parentNode) el.remove(); }, duration);
}

// ── Geocoding (Nominatim / OSM) ───────────────────────────────────────────────
let _geocodeTimer = null;

async function geocodeAddress(query) {
    if (!query || query.length < 3) return [];
    const url = `https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}&limit=5&addressdetails=1`;
    const res = await fetch(url, {
        headers: { 'Accept-Language': 'tr,en;q=0.9' }
    });
    if (!res.ok) return [];
    return res.json();
}

async function reverseGeocode(lat, lng) {
    const url = `https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=14`;
    const res = await fetch(url, {
        headers: { 'Accept-Language': 'tr,en;q=0.9' }
    });
    if (!res.ok) return null;
    return res.json();
}

/**
 * Bir input elementine adres autocomplete ekler.
 * @param {HTMLInputElement} inputEl   - Arama kutusu
 * @param {Function}         onSelect  - {lat, lng, label} ile çağrılır
 */
function setupAddressAutocomplete(inputEl, onSelect) {
    let dropdown = null;

    function closeDropdown() {
        dropdown?.remove();
        dropdown = null;
    }

    inputEl.addEventListener('input', () => {
        clearTimeout(_geocodeTimer);
        const q = inputEl.value.trim();
        if (q.length < 3) { closeDropdown(); return; }

        _geocodeTimer = setTimeout(async () => {
            try {
                const results = await geocodeAddress(q);
                closeDropdown();
                if (!results.length) return;

                dropdown = document.createElement('ul');
                dropdown.className = 'absolute z-50 bg-gray-800 border border-gray-700 rounded-lg mt-1 w-full max-h-52 overflow-y-auto shadow-xl';

                results.forEach(r => {
                    const li = document.createElement('li');
                    li.className = 'px-3 py-2 text-sm text-gray-200 hover:bg-gray-700 cursor-pointer';
                    li.textContent = r.display_name;
                    li.addEventListener('click', () => {
                        inputEl.value = r.display_name;
                        closeDropdown();
                        onSelect({
                            lat:   parseFloat(r.lat),
                            lng:   parseFloat(r.lon),
                            label: r.display_name,
                        });
                    });
                    dropdown.appendChild(li);
                });

                // Input'un ebeveynine relative position ver
                const wrap = inputEl.closest('.relative') || inputEl.parentElement;
                if (wrap) {
                    wrap.style.position = 'relative';
                    wrap.appendChild(dropdown);
                }
            } catch (e) {
                console.warn('Geocoding error:', e);
            }
        }, 700); // Nominatim rate limit: en az 1 req/sn
    });

    // Dışarı tıklayınca kapat
    document.addEventListener('click', e => {
        if (!inputEl.contains(e.target) && dropdown && !dropdown.contains(e.target)) {
            closeDropdown();
        }
    });
}

// ── Geolocation ───────────────────────────────────────────────────────────────
function getUserLocation(options = {}) {
    return new Promise((resolve, reject) => {
        if (!navigator.geolocation) {
            reject(new Error('Tarayıcınız konum özelliğini desteklemiyor.'));
            return;
        }
        navigator.geolocation.getCurrentPosition(
            pos => resolve({ lat: pos.coords.latitude, lng: pos.coords.longitude }),
            err => {
                const msgs = {
                    1: 'Konum iznini reddetiniz.',
                    2: 'Konum alınamadı.',
                    3: 'Konum isteği zaman aşımına uğradı.',
                };
                reject(new Error(msgs[err.code] || 'Konum alınamadı.'));
            },
            { timeout: 10000, maximumAge: 60000, ...options }
        );
    });
}

// ── Yardımcı Formatlayıcılar ──────────────────────────────────────────────────
function formatDistance(km) {
    if (km === null || km === undefined) return '';
    km = parseFloat(km);
    if (km < 1) return `${Math.round(km * 1000)} m`;
    return `${km.toFixed(1)} km`;
}

function formatDate(dateStr) {
    if (!dateStr) return '';
    try {
        const d = new Date(dateStr);
        return d.toLocaleString('tr-TR', { dateStyle: 'short', timeStyle: 'short' });
    } catch (e) { return dateStr; }
}

function timeAgo(dateStr) {
    if (!dateStr) return '';
    // MySQL "YYYY-MM-DD HH:MM:SS" → ISO 8601 (tarayıcılar arası tutarlı parse için)
    const d = new Date(dateStr.replace(' ', 'T'));
    if (isNaN(d.getTime())) return '';
    const diff = Math.floor((Date.now() - d.getTime()) / 1000);
    if (diff < 60)        return d.toLocaleTimeString('tr-TR', { hour: '2-digit', minute: '2-digit' });
    if (diff < 3600)      return `${Math.floor(diff / 60)} dk önce`;
    if (diff < 86400)     return `${Math.floor(diff / 3600)} sa önce`;
    if (diff < 86400 * 7) return `${Math.floor(diff / 86400)} gün önce`;
    return d.toLocaleDateString('tr-TR', { day: 'numeric', month: 'short' });
}

function platformLabel(p) {
    const map = { PC: 'PC', PS: 'PlayStation', Xbox: 'Xbox', Mobile: 'Mobile', Switch: 'Nintendo Switch', Other: 'Diğer' };
    return map[p] || p;
}

function modeLabel(m) {
    const map = { duo: 'Duo', squad: 'Kadro', team: 'Takım', custom: 'Özel' };
    return map[m] || m;
}

function platformIcon(p) {
    const icons = {
        PC:     '🖥️',
        PS:     '🎮',
        Xbox:   '🟢',
        Mobile: '📱',
        Switch: '🕹️',
        Other:  '🎲',
    };
    return icons[p] || '🎮';
}

// ── Avatar Helper ─────────────────────────────────────────────────────────────
const DEFAULT_AVATAR = '/assets/img/default-avatar.svg';

function avatarSrc(avatar) {
    return avatar || DEFAULT_AVATAR;
}

// ── Listing Card HTML ─────────────────────────────────────────────────────────
function buildListingCard(l, myUserId = null) {
    const isOwn = myUserId && l.user_id === myUserId;
    const dist  = l.distance_km != null ? `<span class="text-xs text-gray-400">${formatDistance(l.distance_km)}</span>` : '';
    const when  = l.is_now
        ? `<span class="text-green-400 text-xs font-medium">● Şimdi</span>`
        : `<span class="text-blue-400 text-xs">${l.event_time ? formatDate(l.event_time) : 'Planlanmış'}</span>`;

    return `
    <div class="bg-gray-800 rounded-xl border border-gray-700 p-4 hover:border-brand-600 transition cursor-pointer"
         onclick="location.href='/ilan/${l.id}'">
      <div class="flex items-start justify-between gap-2">
        <div class="flex-1 min-w-0">
          <div class="flex items-center gap-2 flex-wrap mb-1">
            <span class="text-xs bg-gray-700 text-gray-300 px-2 py-0.5 rounded-full">${platformIcon(l.platform)} ${platformLabel(l.platform)}</span>
            <span class="text-xs bg-brand-900 text-brand-400 px-2 py-0.5 rounded-full">${escHtml(l.game_name)}</span>
            ${when}
          </div>
          <h3 class="font-semibold text-white truncate">${escHtml(l.title)}</h3>
          ${l.description ? `<p class="text-gray-400 text-sm mt-1 line-clamp-2">${escHtml(l.description)}</p>` : ''}
        </div>
        ${dist}
      </div>

      <div class="flex items-center justify-between mt-3 pt-3 border-t border-gray-700">
        <div class="flex items-center gap-2">
          <img src="${avatarSrc(l.author?.avatar)}" class="w-7 h-7 rounded-full object-cover bg-gray-700"
               onerror="this.src='${DEFAULT_AVATAR}'" alt="">
          <div class="flex items-center gap-1">
            <span class="text-sm text-gray-300">${escHtml(l.author?.username || '')}</span>
            ${l.author?.is_online ? '<span class="w-2 h-2 bg-green-400 rounded-full inline-block" title="Çevrimiçi"></span>' : ''}
          </div>
        </div>
        ${!isOwn ? `
        <div class="flex items-center gap-2" onclick="event.stopPropagation()">
          <button onclick="quickChat(${l.id}, ${l.user_id})" title="Mesaj Gönder"
            class="text-xs bg-gray-700 hover:bg-brand-700 text-gray-300 hover:text-white px-2 py-1 rounded-lg transition flex items-center gap-1">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
            Chat
          </button>
          <button onclick="quickFriendRequest(${l.user_id}, this)" title="Arkadaş Ekle"
            class="text-xs bg-gray-700 hover:bg-green-700 text-gray-300 hover:text-white px-2 py-1 rounded-lg transition flex items-center gap-1">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
            Ekle
          </button>
        </div>` : '<span class="text-xs text-gray-500">Kendi ilanın</span>'}
      </div>
    </div>`;
}

// ── Quick Actions (Card'dan hızlı işlemler) ───────────────────────────────────
async function quickChat(listingId, toUserId) {
    if (!window.__user) { location.href = '/giris'; return; }
    try {
        const res = await api.post('/api/conversations', { listing_id: listingId, to_user_id: toUserId });
        location.href = `/mesajlar/${res.data.id}`;
    } catch (e) {
        showToast(e.message || 'Sohbet başlatılamadı', 'error');
    }
}

async function quickFriendRequest(toUserId, btn) {
    if (!window.__user) { location.href = '/giris'; return; }
    try {
        await api.post('/api/friends/request', { to_user_id: toUserId });
        showToast('Arkadaşlık isteği gönderildi!', 'success');
        if (btn) {
            btn.disabled = true;
            btn.textContent = 'İstek Gönderildi';
            btn.className = btn.className.replace('hover:bg-green-700', '') + ' opacity-60';
        }
    } catch (e) {
        showToast(e.message || 'İstek gönderilemedi', 'error');
    }
}

// ── XSS koruması ─────────────────────────────────────────────────────────────
function escHtml(str) {
    if (!str) return '';
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

// ── LocalStorage Konum Cache ──────────────────────────────────────────────────
function saveUserLocation(lat, lng) {
    try {
        localStorage.setItem('buloyna_loc', JSON.stringify({ lat, lng, ts: Date.now() }));
    } catch(e) {}
}

function loadUserLocation() {
    try {
        const raw = localStorage.getItem('buloyna_loc');
        if (!raw) return null;
        const loc = JSON.parse(raw);
        // 30 dakikadan eski ise geçersiz say
        if (Date.now() - loc.ts > 30 * 60 * 1000) { localStorage.removeItem('buloyna_loc'); return null; }
        return { lat: loc.lat, lng: loc.lng };
    } catch(e) { return null; }
}
