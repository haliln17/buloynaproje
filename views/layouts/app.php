<!DOCTYPE html>
<html lang="tr" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title><?= htmlspecialchars($pageTitle ?? 'Buloyna') ?> | Buloyna</title>
    <meta name="description" content="<?= htmlspecialchars($pageDesc ?? 'Yakınındaki kişileri bul, etkinlik planla, arkadaş edin!') ?>">
    <meta name="theme-color" content="#7c3aed">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <link rel="manifest" href="/manifest.json">

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50:  '#f5f3ff',
                            100: '#ede9fe',
                            200: '#ddd6fe',
                            300: '#c4b5fd',
                            400: '#a78bfa',
                            500: '#8b5cf6',
                            600: '#7c3aed',
                            700: '#6d28d9',
                            800: '#5b21b6',
                            900: '#4c1d95',
                            950: '#2e1065',
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.Default.css" />

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Inter', system-ui, sans-serif; -webkit-tap-highlight-color: transparent; }
        .leaflet-container { z-index: 1; }
        ::-webkit-scrollbar { width: 4px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #ddd6fe; border-radius: 4px; }
        #toast-container { position: fixed; bottom: 5rem; right: 1rem; z-index: 9999; }
        @media (min-width: 768px) { #toast-container { bottom: 1.5rem; right: 1.5rem; } }
        .toast { animation: slideUp .2s ease; }
        @keyframes slideUp { from { opacity:0; transform:translateY(.5rem); } to { opacity:1; transform:translateY(0); } }
        .safe-bottom { padding-bottom: env(safe-area-inset-bottom, 0); }
        /* Desktop search dropdown scrollbar */
        #desk-search-dropdown::-webkit-scrollbar { width: 3px; }
    </style>

    <?= $extraHead ?? '' ?>
</head>
<body class="bg-gray-50 text-gray-900 min-h-full flex flex-col">

<!-- ═══ DESKTOP NAV ══════════════════════════════════════════════════════ -->
<nav class="hidden md:flex bg-white border-b border-gray-200 sticky top-0 z-50 shadow-sm">
    <div class="max-w-6xl mx-auto px-4 flex items-center gap-3 h-16 w-full">

        <!-- Logo + Keşfet -->
        <div class="flex items-center gap-1 shrink-0">
            <a href="/" class="flex items-center gap-2 font-extrabold text-xl text-brand-600 mr-2">
                <div class="w-8 h-8 bg-brand-600 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                    </svg>
                </div>
                Buloyna
            </a>
            <a href="/kesfet" class="px-3 py-2 rounded-lg text-gray-500 hover:text-brand-600 hover:bg-brand-50 transition text-sm font-medium">Keşfet</a>
        </div>

        <!-- Arama — ortada, Instagram gibi -->
        <div class="flex-1 max-w-sm mx-auto relative" id="desk-search-wrap">
            <div class="relative">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input id="desk-search-input" type="text"
                    placeholder="Oyuncu veya ilan ara..."
                    autocomplete="off"
                    class="w-full bg-gray-100 rounded-xl pl-9 pr-4 py-2.5 text-sm text-gray-800
                           placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-brand-400
                           focus:bg-white transition">
            </div>
            <!-- Dropdown sonuçlar -->
            <div id="desk-search-dropdown"
                 class="hidden absolute top-full left-0 right-0 mt-2 bg-white rounded-2xl shadow-xl
                        border border-gray-100 z-[100] max-h-96 overflow-y-auto">
            </div>
        </div>

        <!-- Sağ: auth / user kontrolleri -->
        <div class="flex items-center gap-1 shrink-0">

            <!-- Giriş yapmamış -->
            <span id="nav-auth-links" class="flex items-center gap-1">
                <a href="/giris"  class="px-4 py-2 rounded-lg text-gray-600 hover:text-gray-900 hover:bg-gray-100 transition text-sm font-medium">Giriş Yap</a>
                <a href="/kayit" class="bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold px-4 py-2 rounded-xl transition shadow-sm">Kayıt Ol</a>
            </span>

            <!-- Giriş yapmış -->
            <span id="nav-user-links" class="hidden items-center gap-1">
                <a href="/ilan/olustur"
                   class="bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold px-4 py-2 rounded-xl
                          transition shadow-sm flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                    </svg>
                    İlan Ver
                </a>
                <a href="/mesajlar" class="relative p-2 rounded-lg text-gray-500 hover:text-brand-600 hover:bg-brand-50 transition" title="Mesajlar">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                    <span id="nav-unread-badge" class="hidden absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full"></span>
                </a>
                <!-- Avatar dropdown -->
                <div class="relative ml-1" id="user-dropdown-wrap">
                    <button onclick="document.getElementById('user-dropdown').classList.toggle('hidden')"
                        class="flex items-center gap-2 px-2 py-1.5 rounded-xl hover:bg-gray-100 transition">
                        <img id="nav-avatar" src="/assets/img/default-avatar.svg"
                            class="w-7 h-7 rounded-full object-cover bg-gray-200 ring-2 ring-brand-200" alt=""
                            onerror="this.src='/assets/img/default-avatar.svg'">
                        <span id="nav-username" class="text-sm font-semibold text-gray-800 max-w-24 truncate"></span>
                        <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div id="user-dropdown" class="hidden absolute right-0 mt-1 w-48 bg-white rounded-2xl shadow-xl border border-gray-100 py-1.5 z-50">
                        <a href="/profil" class="flex items-center gap-2 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 hover:text-brand-600 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            Profilim
                        </a>
                        <hr class="border-gray-100 my-1">
                        <button onclick="doLogout()" class="w-full flex items-center gap-2 px-4 py-2.5 text-sm text-red-500 hover:bg-red-50 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                            Çıkış Yap
                        </button>
                    </div>
                </div>
            </span>
        </div>
    </div>
</nav>

<!-- ═══ MOBİL TOP BAR ═══════════════════════════════════════════════════ -->
<header class="md:hidden bg-white border-b border-gray-100 sticky top-0 z-50">
    <div class="flex items-center justify-between px-4 h-14">
        <a href="/" class="flex items-center gap-1.5 font-extrabold text-lg text-brand-600">
            <div class="w-7 h-7 bg-brand-600 rounded-lg flex items-center justify-center">
                <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                </svg>
            </div>
            Buloyna
        </a>

        <div class="flex items-center gap-2">
            <!-- Giriş yapmamış -->
            <span id="mob-auth-links" class="flex items-center gap-1.5">
                <a href="/giris" class="text-sm font-semibold text-brand-600 px-3 py-1.5 rounded-xl border border-brand-200 hover:bg-brand-50 transition">Giriş</a>
            </span>

            <!-- Giriş yapmış: avatar + çıkış -->
            <a id="mob-avatar-link" href="/profil" class="hidden relative">
                <img id="mob-nav-avatar" src="/assets/img/default-avatar.svg"
                    class="w-8 h-8 rounded-full object-cover bg-gray-200 ring-2 ring-brand-200"
                    onerror="this.src='/assets/img/default-avatar.svg'" alt="">
            </a>
            <button id="mob-logout-btn" onclick="doLogout()"
                class="hidden p-2 rounded-xl text-red-400 hover:text-red-600 hover:bg-red-50 transition" title="Çıkış Yap">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
            </button>
        </div>
    </div>
</header>

<!-- ═══ SAYFA İÇERİĞİ ══════════════════════════════════════════════════ -->
<main class="flex-1 pb-20 md:pb-0">
    <?= $content ?? '' ?>
</main>

<!-- ═══ FOOTER ════════════════════════════════════════════════════════ -->
<footer class="hidden md:block bg-white border-t border-gray-200 py-8 mt-auto">
    <div class="max-w-6xl mx-auto px-4 flex flex-col sm:flex-row items-center justify-between gap-4">
        <a href="/" class="flex items-center gap-2 font-bold text-brand-600">
            <div class="w-6 h-6 bg-brand-600 rounded-lg flex items-center justify-center">
                <svg class="w-3.5 h-3.5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
            </div>
            Buloyna
        </a>
        <p class="text-gray-400 text-sm">© 2026 Buloyna. Yakınındaki insanları bul.</p>
    </div>
</footer>

<!-- ═══ MOBİL BOTTOM NAV (Instagram stili) ═══════════════════════════ -->
<nav id="bottom-nav" class="md:hidden fixed bottom-0 left-0 right-0 bg-white border-t border-gray-100 z-50 safe-bottom">
    <div class="flex items-stretch h-16">

        <!-- Keşfet -->
        <a href="/kesfet" class="mob-tab flex-1 flex flex-col items-center justify-center gap-0.5 text-gray-400 hover:text-brand-600 transition" data-path="/kesfet">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
            <span class="text-[10px] font-medium">Keşfet</span>
        </a>

        <!-- Eşleş — her zaman görünür -->
        <button onclick="startMatch()" id="mob-match-btn"
            class="mob-tab flex-1 flex flex-col items-center justify-center gap-0.5 text-gray-400 hover:text-brand-600 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"/>
            </svg>
            <span class="text-[10px] font-medium">Eşleş</span>
        </button>

        <!-- Mesajlar (giriş yapılmışsa) -->
        <a href="/mesajlar" id="mob-tab-msgs" class="mob-tab flex-1 flex flex-col items-center justify-center gap-0.5 text-gray-400 hover:text-brand-600 transition relative hidden" data-path="/mesajlar">
            <div class="relative">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                <span id="mob-unread-dot" class="hidden absolute -top-1 -right-1 w-2 h-2 bg-red-500 rounded-full"></span>
            </div>
            <span class="text-[10px] font-medium">Mesajlar</span>
        </a>

        <!-- Profil (giriş yapılmışsa) -->
        <a href="/profil" id="mob-tab-profile" class="mob-tab flex-1 flex flex-col items-center justify-center gap-0.5 text-gray-400 hover:text-brand-600 transition relative hidden" data-path="/profil">
            <div class="relative">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            </div>
            <span class="text-[10px] font-medium">Profil</span>
        </a>

        <!-- Giriş (giriş yapılmamışsa) -->
        <a href="/giris" id="mob-tab-login" class="flex-1 flex flex-col items-center justify-center gap-0.5 text-gray-400 hover:text-brand-600 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
            <span class="text-[10px] font-medium">Giriş</span>
        </a>
    </div>
</nav>

<!-- ═══ MOBİL ARAMA OVERLAY ══════════════════════════════════════════ -->
<div id="search-overlay" class="hidden fixed inset-0 bg-white z-[200] flex flex-col">
    <div class="flex items-center gap-3 px-4 py-3 border-b border-gray-100">
        <button onclick="closeSearch()" class="p-2 -ml-1 rounded-xl text-gray-500 hover:text-gray-700 hover:bg-gray-100 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </button>
        <div class="flex-1 relative">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input id="search-input" type="text" placeholder="Oyuncu veya ilan ara..."
                class="w-full bg-gray-100 rounded-xl pl-9 pr-4 py-2.5 text-sm text-gray-800
                       focus:outline-none focus:ring-2 focus:ring-brand-400 focus:bg-white transition placeholder-gray-400"
                autocomplete="off">
        </div>
    </div>
    <div id="search-results" class="flex-1 overflow-y-auto">
        <div id="search-empty" class="text-center py-20 text-gray-400">
            <svg class="w-12 h-12 mx-auto mb-3 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <p class="text-sm">Aramak istediğin şeyi yaz...</p>
        </div>
        <div id="search-content" class="hidden p-4 space-y-4"></div>
        <div id="search-loading" class="hidden text-center py-12">
            <div class="inline-block w-6 h-6 border-2 border-brand-300 border-t-brand-600 rounded-full animate-spin"></div>
        </div>
    </div>
</div>

<!-- ═══ MATCH OVERLAY ════════════════════════════════════════════════ -->
<audio id="match-remote-audio" autoplay playsinline></audio>

<div id="match-overlay" class="hidden fixed inset-0 z-[800] bg-gradient-to-br from-gray-950 via-brand-950 to-gray-900 select-none">

    <!-- Searching -->
    <div id="match-state-searching" class="absolute inset-0 flex flex-col items-center justify-center px-6">
        <div class="relative mb-10">
            <div class="absolute -inset-6 bg-brand-500/15 rounded-full animate-ping"></div>
            <div class="absolute -inset-3 bg-brand-500/10 rounded-full animate-pulse" style="animation-delay:.4s"></div>
            <div class="relative w-36 h-36 bg-gradient-to-br from-brand-500 to-purple-600 rounded-full
                         flex items-center justify-center shadow-2xl">
                <svg class="w-16 h-16 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"/>
                </svg>
            </div>
        </div>
        <h2 class="text-white text-2xl font-extrabold mb-2 tracking-tight">Eşleşme Aranıyor</h2>
        <p class="text-white/50 text-sm text-center">Seninle konuşacak birini arıyoruz...</p>
        <p id="match-queue-count" class="text-brand-300 text-xs font-medium mt-1 mb-12"></p>
        <button onclick="leaveMatch()"
                class="bg-white/10 hover:bg-white/20 border border-white/20 text-white
                       font-bold px-10 py-3 rounded-2xl transition backdrop-blur-sm text-sm">
            İptal
        </button>
    </div>

    <!-- Connecting -->
    <div id="match-state-connecting" class="hidden absolute inset-0 flex flex-col items-center justify-center gap-4">
        <div class="w-10 h-10 border-2 border-white/25 border-t-white rounded-full animate-spin"></div>
        <p class="text-white text-lg font-bold">Bağlanıyor...</p>
    </div>

    <!-- Active -->
    <div id="match-state-active" class="hidden absolute inset-0 flex flex-col items-center justify-center px-6">
        <div class="relative mb-5">
            <div class="absolute -inset-4 bg-green-500/20 rounded-full animate-ping"></div>
            <img id="match-partner-avatar" src="/assets/img/default-avatar.svg"
                 onerror="this.src='/assets/img/default-avatar.svg'"
                 class="relative w-28 h-28 rounded-full object-cover ring-4 ring-white/20 shadow-2xl">
        </div>
        <h2 id="match-partner-name" class="text-white text-2xl font-extrabold mb-1"></h2>
        <p class="text-green-400 text-sm font-semibold mb-10">● Sesli konuşma devam ediyor</p>

        <!-- Mute -->
        <button id="match-mute-btn" onclick="toggleMute()"
                class="mb-8 w-16 h-16 bg-white/10 hover:bg-white/20 rounded-full
                       flex items-center justify-center border border-white/20 transition">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"/>
            </svg>
        </button>

        <!-- Aksiyon butonları -->
        <div class="flex flex-col gap-3 w-full max-w-xs">
            <button onclick="continueMatch()"
                    class="bg-brand-600 hover:bg-brand-700 text-white font-bold py-4 rounded-2xl
                           transition text-base flex items-center justify-center gap-2 shadow-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M13 9l3 3m0 0l-3 3m3-3H8m13 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Devam Et
            </button>
            <button onclick="leaveMatch()"
                    class="bg-red-500/20 hover:bg-red-500/30 border border-red-400/30 text-red-300
                           font-bold py-4 rounded-2xl transition text-base flex items-center justify-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M16 8l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2M5 3a2 2 0 00-2 2v1c0 8.284 6.716 15 15 15h1a2 2 0 002-2v-3.28a1 1 0 00-.684-.948l-4.493-1.498a1 1 0 00-1.21.502l-1.13 2.257a11.042 11.042 0 01-5.516-5.517l2.257-1.128a1 1 0 00.502-1.21L9.228 3.683A1 1 0 008.279 3H5z"/>
                </svg>
                Eşleşmeyi Bitir
            </button>
        </div>
    </div>
</div>

<!-- ═══ TOAST ═════════════════════════════════════════════════════════ -->
<div id="toast-container"></div>

<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js"></script>

<!-- Global JS -->
<script src="/assets/js/app.js"></script>

<?= $extraScript ?? '' ?>

<script>
// ── Active tab highlight ──────────────────────────────────────
(function() {
    const path = location.pathname;
    document.querySelectorAll('.mob-tab[data-path]').forEach(el => {
        if (path === el.dataset.path || path.startsWith(el.dataset.path + '/')) {
            el.classList.remove('text-gray-400');
            el.classList.add('text-brand-600');
        }
    });
})();

// ── Auth state ────────────────────────────────────────────────
(async () => {
    try {
        const r = await fetch('/api/me');
        if (!r.ok) return;
        const { data } = await r.json();

        // Desktop
        document.getElementById('nav-auth-links').classList.add('hidden');
        const ul = document.getElementById('nav-user-links');
        ul.classList.remove('hidden');
        ul.classList.add('flex');
        document.getElementById('nav-username').textContent = data.username;
        if (data.avatar) document.getElementById('nav-avatar').src = data.avatar;

        // Mobile top bar
        document.getElementById('mob-auth-links')?.classList.add('hidden');
        const al = document.getElementById('mob-avatar-link');
        if (al) {
            al.classList.remove('hidden');
            if (data.avatar) document.getElementById('mob-nav-avatar').src = data.avatar;
        }
        document.getElementById('mob-logout-btn')?.classList.remove('hidden');

        // Mobile bottom nav
        ['mob-tab-msgs','mob-tab-profile'].forEach(id => {
            document.getElementById(id)?.classList.remove('hidden');
        });
        document.getElementById('mob-tab-login')?.classList.add('hidden');

        window.__user = data;

    } catch(e) {}
})();

function doLogout() {
    fetch('/api/auth/logout', { method: 'POST' }).finally(() => location.href = '/');
}

// Dropdown dışa tıklayınca kapat
document.addEventListener('click', e => {
    const wrap = document.getElementById('user-dropdown-wrap');
    if (wrap && !wrap.contains(e.target)) {
        document.getElementById('user-dropdown')?.classList.add('hidden');
    }
    // Desktop search dropdown
    const dw = document.getElementById('desk-search-wrap');
    if (dw && !dw.contains(e.target)) {
        document.getElementById('desk-search-dropdown')?.classList.add('hidden');
    }
});

// ── DESKTOP INLINE SEARCH ─────────────────────────────────────
let _deskTimer = null;

document.getElementById('desk-search-input')?.addEventListener('input', e => {
    clearTimeout(_deskTimer);
    const q = e.target.value.trim();
    const dd = document.getElementById('desk-search-dropdown');
    if (q.length < 2) { dd.classList.add('hidden'); return; }

    dd.innerHTML = '<div class="p-5 text-center"><div class="inline-block w-5 h-5 border-2 border-brand-300 border-t-brand-600 rounded-full animate-spin"></div></div>';
    dd.classList.remove('hidden');
    _deskTimer = setTimeout(() => doDeskSearch(q), 300);
});

async function doDeskSearch(q) {
    const dd = document.getElementById('desk-search-dropdown');
    try {
        const r = await fetch(`/api/search?q=${encodeURIComponent(q)}`);
        const { data } = await r.json();
        renderDeskResults(data, q);
    } catch(e) {
        dd.classList.add('hidden');
    }
}

function renderDeskResults({ users = [], listings = [] }, q) {
    const dd = document.getElementById('desk-search-dropdown');
    if (!users.length && !listings.length) {
        dd.innerHTML = `<div class="p-5 text-center text-sm text-gray-400">«${escHtml(q)}» için sonuç bulunamadı</div>`;
        return;
    }

    let html = '<div class="p-2">';

    if (users.length) {
        html += `<p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider px-2 py-2">Oyuncular</p>`;
        users.forEach(u => {
            html += `
            <a href="/profil/${escHtml(u.username)}" onclick="closeDeskSearch()"
               class="flex items-center gap-3 px-2 py-2.5 rounded-xl hover:bg-gray-50 transition group">
                <img src="${u.avatar || '/assets/img/default-avatar.svg'}"
                     onerror="this.src='/assets/img/default-avatar.svg'"
                     class="w-9 h-9 rounded-full object-cover bg-gray-100 shrink-0">
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-gray-900 truncate group-hover:text-brand-600 transition">${escHtml(u.username)}</p>
                    ${u.city ? `<p class="text-xs text-gray-400">📍 ${escHtml(u.city)}</p>` : ''}
                </div>
            </a>`;
        });
    }

    if (listings.length) {
        if (users.length) html += '<div class="mx-2 my-1 border-t border-gray-100"></div>';
        html += `<p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider px-2 py-2">İlanlar</p>`;
        listings.forEach(l => {
            html += `
            <a href="/ilan/${l.id}" onclick="closeDeskSearch()"
               class="flex items-center gap-3 px-2 py-2.5 rounded-xl hover:bg-gray-50 transition group">
                <div class="w-9 h-9 rounded-xl bg-gray-100 flex items-center justify-center shrink-0 text-base">
                    ${l.activity_type === 'social' ? '🤝' : '🎮'}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-gray-900 truncate group-hover:text-brand-600 transition">${escHtml(l.title)}</p>
                    <p class="text-xs text-gray-400 truncate">${escHtml(l.game_name || l.activity_name || '')}${l.username ? ' · ' + escHtml(l.username) : ''}</p>
                </div>
                ${l.is_now ? '<span class="w-2 h-2 bg-green-500 rounded-full shrink-0"></span>' : ''}
            </a>`;
        });
    }

    html += '</div>';
    dd.innerHTML = html;
}

function closeDeskSearch() {
    const inp = document.getElementById('desk-search-input');
    if (inp) inp.value = '';
    document.getElementById('desk-search-dropdown')?.classList.add('hidden');
}

// ── MOBİL OVERLAY SEARCH ─────────────────────────────────────
let _searchTimer = null;

function openSearch() {
    document.getElementById('search-overlay').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
    setTimeout(() => document.getElementById('search-input')?.focus(), 50);
}

function closeSearch() {
    document.getElementById('search-overlay').classList.add('hidden');
    document.body.style.overflow = '';
    document.getElementById('search-input').value = '';
    document.getElementById('search-content').classList.add('hidden');
    document.getElementById('search-empty').classList.remove('hidden');
    document.getElementById('search-loading').classList.add('hidden');
}

document.addEventListener('keydown', e => {
    if (e.key === 'Escape') { closeSearch(); closeDeskSearch(); }
});

document.getElementById('search-input')?.addEventListener('input', e => {
    clearTimeout(_searchTimer);
    const q = e.target.value.trim();
    if (q.length < 2) {
        document.getElementById('search-content').classList.add('hidden');
        document.getElementById('search-empty').classList.remove('hidden');
        document.getElementById('search-loading').classList.add('hidden');
        return;
    }
    document.getElementById('search-loading').classList.remove('hidden');
    document.getElementById('search-empty').classList.add('hidden');
    document.getElementById('search-content').classList.add('hidden');
    _searchTimer = setTimeout(() => doMobSearch(q), 350);
});

async function doMobSearch(q) {
    try {
        const r = await fetch(`/api/search?q=${encodeURIComponent(q)}`);
        const { data } = await r.json();
        renderMobResults(data, q);
    } catch(e) {
        document.getElementById('search-loading').classList.add('hidden');
    }
}

function renderMobResults({ users = [], listings = [] }, q) {
    const loading = document.getElementById('search-loading');
    const content = document.getElementById('search-content');
    const empty   = document.getElementById('search-empty');

    loading.classList.add('hidden');

    if (!users.length && !listings.length) {
        empty.innerHTML = `<div class="text-center py-20 text-gray-400"><p class="text-sm">«${escHtml(q)}» için sonuç bulunamadı</p></div>`;
        empty.classList.remove('hidden');
        content.classList.add('hidden');
        return;
    }

    let html = '';
    if (users.length) {
        html += `<div><p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Oyuncular</p><div class="space-y-1">`;
        users.forEach(u => {
            html += `
            <a href="/profil/${escHtml(u.username)}" onclick="closeSearch()"
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-gray-50 transition">
                <img src="${u.avatar || '/assets/img/default-avatar.svg'}" onerror="this.src='/assets/img/default-avatar.svg'"
                    class="w-9 h-9 rounded-full object-cover bg-gray-100 shrink-0">
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-gray-900 truncate">${escHtml(u.username)}</p>
                    ${u.city ? `<p class="text-xs text-gray-400">📍 ${escHtml(u.city)}</p>` : ''}
                </div>
                <svg class="w-4 h-4 text-gray-300 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>`;
        });
        html += `</div></div>`;
    }
    if (listings.length) {
        html += `<div><p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">İlanlar</p><div class="space-y-1">`;
        listings.forEach(l => {
            html += `
            <a href="/ilan/${l.id}" onclick="closeSearch()"
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-gray-50 transition">
                <div class="w-9 h-9 rounded-xl bg-gray-100 flex items-center justify-center shrink-0 text-lg">
                    ${l.activity_type === 'social' ? '🤝' : '🎮'}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-gray-900 truncate">${escHtml(l.title)}</p>
                    <p class="text-xs text-gray-400 truncate">${escHtml(l.game_name || l.activity_name || '')} · ${escHtml(l.username)}</p>
                </div>
                ${l.is_now ? '<span class="w-2 h-2 bg-green-500 rounded-full shrink-0"></span>' : ''}
            </a>`;
        });
        html += `</div></div>`;
    }

    content.innerHTML = html;
    content.classList.remove('hidden');
    empty.classList.add('hidden');
}

function escHtml(s) {
    if (!s) return '';
    return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

// ══════════════════════════════════════════════════════
// EŞLEŞME SİSTEMİ
// ══════════════════════════════════════════════════════
const ICE_SERVERS = [
    { urls: 'stun:stun.l.google.com:19302' },
    { urls: 'stun:stun1.l.google.com:19302' },
];

let matchState       = 'idle';   // idle | searching | connecting | active
let matchRole        = null;     // offerer | answerer
let pc               = null;     // RTCPeerConnection
let localStream      = null;
let muted            = false;
let matchPollTimer   = null;
let signalPollTimer  = null;
let partnerCheckTimer= null;
let signalHandled    = { offer: false, answer: false };

// ── Eşleş butonuna basınca ────────────────────────────
function startMatch() {
    if (!window.__user) { location.href = '/giris'; return; }
    if (matchState !== 'idle') { openMatchOverlay(); return; }
    openMatchOverlay();
    joinMatchQueue();
}

function openMatchOverlay() {
    document.getElementById('match-overlay').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}
function closeMatchOverlay() {
    document.getElementById('match-overlay').classList.add('hidden');
    document.body.style.overflow = '';
}
function setMatchUI(state) {
    ['searching','connecting','active'].forEach(s =>
        document.getElementById('match-state-' + s)?.classList.toggle('hidden', s !== state)
    );
}

// ── Kuyruğa katıl ────────────────────────────────────
function updateQueueCountUI(count) {
    const el = document.getElementById('match-queue-count');
    if (!el) return;
    if (count > 1) {
        el.textContent = count + ' kişi eşleşme arıyor';
    } else if (count === 1) {
        el.textContent = 'Sadece sen bekliyorsun...';
    } else {
        el.textContent = '';
    }
}

async function joinMatchQueue() {
    matchState = 'searching';
    setMatchUI('searching');
    try {
        const r = await fetch('/api/match/join', { method: 'POST' });
        const { data } = await r.json();
        if (data.status === 'matched') {
            await onMatched(data);
        } else {
            updateQueueCountUI(data.queue_count ?? 1);
            matchPollTimer = setInterval(pollMatchStatus, 1500);
        }
    } catch(e) {
        showToast('Bağlantı hatası', 'error');
        resetMatch();
    }
}

async function pollMatchStatus() {
    try {
        const r = await fetch('/api/match/status');
        const { data } = await r.json();
        if (data.status === 'matched') {
            clearInterval(matchPollTimer); matchPollTimer = null;
            await onMatched(data);
        } else if (data.status === 'idle') {
            clearInterval(matchPollTimer); matchPollTimer = null;
            joinMatchQueue();
        } else {
            updateQueueCountUI(data.queue_count ?? 1);
        }
    } catch(e) {}
}

// ── Eşleşme bulundu ──────────────────────────────────
async function onMatched(data) {
    matchRole = data.role;
    if (data.partner) {
        document.getElementById('match-partner-avatar').src =
            data.partner.avatar || '/assets/img/default-avatar.svg';
        document.getElementById('match-partner-name').textContent = data.partner.username;
    }
    matchState = 'connecting';
    setMatchUI('connecting');
    try {
        await initWebRTC(data.role);
    } catch(e) {
        showToast(
            e.name === 'NotAllowedError' ? 'Mikrofon izni reddedildi' : 'Ses bağlantısı kurulamadı',
            'error'
        );
        await leaveMatch();
    }
}

// ── WebRTC ───────────────────────────────────────────
async function initWebRTC(role) {
    localStream = await navigator.mediaDevices.getUserMedia({ audio: true, video: false });

    pc = new RTCPeerConnection({ iceServers: ICE_SERVERS });
    localStream.getTracks().forEach(t => pc.addTrack(t, localStream));

    pc.ontrack = (e) => {
        const audio = document.getElementById('match-remote-audio');
        if (audio) { audio.srcObject = e.streams[0]; audio.play().catch(() => {}); }
    };

    pc.onicecandidate = (e) => {
        if (e.candidate) sendSignal('ice', e.candidate.toJSON());
    };

    pc.onconnectionstatechange = () => {
        if (pc.connectionState === 'connected') {
            matchState = 'active'; setMatchUI('active');
        } else if (['disconnected','failed','closed'].includes(pc.connectionState)) {
            if (matchState === 'active') { showToast('Bağlantı kesildi', 'warning'); resetMatch(); }
        }
    };

    pc.oniceconnectionstatechange = () => {
        if (['connected','completed'].includes(pc.iceConnectionState)) {
            matchState = 'active'; setMatchUI('active');
        }
    };

    signalPollTimer  = setInterval(pollSignals, 500);
    partnerCheckTimer= setInterval(checkPartner, 5000);

    if (role === 'offerer') {
        const offer = await pc.createOffer();
        await pc.setLocalDescription(offer);
        await sendSignal('offer', pc.localDescription.toJSON());
    }
}

async function pollSignals() {
    if (!pc) return;
    try {
        const r = await fetch('/api/match/signals');
        const { data } = await r.json();
        if (!data?.length) return;
        for (const sig of data) {
            if (sig.type === 'offer' && matchRole === 'answerer' && !signalHandled.offer) {
                signalHandled.offer = true;
                await pc.setRemoteDescription(new RTCSessionDescription(sig.payload));
                const answer = await pc.createAnswer();
                await pc.setLocalDescription(answer);
                await sendSignal('answer', pc.localDescription.toJSON());
            } else if (sig.type === 'answer' && matchRole === 'offerer' && !signalHandled.answer) {
                signalHandled.answer = true;
                await pc.setRemoteDescription(new RTCSessionDescription(sig.payload));
            } else if (sig.type === 'ice' && pc.remoteDescription) {
                try { await pc.addIceCandidate(new RTCIceCandidate(sig.payload)); } catch(e) {}
            }
        }
    } catch(e) {}
}

async function checkPartner() {
    if (matchState !== 'active') return;
    try {
        const r = await fetch('/api/match/status');
        const { data } = await r.json();
        if (data.status !== 'matched') {
            showToast('Karşı taraf bağlantıyı kesti', 'info');
            resetMatch();
        }
    } catch(e) {}
}

async function sendSignal(type, payload) {
    try {
        await fetch('/api/match/signal', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ type, payload }),
        });
    } catch(e) {}
}

// ── Sessizleştir ─────────────────────────────────────
function toggleMute() {
    if (!localStream) return;
    muted = !muted;
    localStream.getAudioTracks().forEach(t => t.enabled = !muted);
    const btn = document.getElementById('match-mute-btn');
    if (muted) {
        btn.classList.replace('bg-white/10','bg-red-500/30');
        btn.classList.replace('border-white/20','border-red-400/30');
        btn.innerHTML = `<svg class="w-6 h-6 text-red-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z"/>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2"/></svg>`;
    } else {
        btn.classList.replace('bg-red-500/30','bg-white/10');
        btn.classList.replace('border-red-400/30','border-white/20');
        btn.innerHTML = `<svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"/></svg>`;
    }
}

// ── Eşleşmeyi Bitir ──────────────────────────────────
async function leaveMatch() {
    clearAllMatchTimers();
    try { await fetch('/api/match/leave', { method: 'POST' }); } catch(e) {}
    resetMatch();
}

// ── Devam Et (yeni eşleşme bul) ──────────────────────
async function continueMatch() {
    clearAllMatchTimers();
    cleanupWebRTC();
    matchState = 'idle'; matchRole = null;
    signalHandled = { offer: false, answer: false };
    try { await fetch('/api/match/leave', { method: 'POST' }); } catch(e) {}
    joinMatchQueue();
}

function clearAllMatchTimers() {
    clearInterval(matchPollTimer);  matchPollTimer   = null;
    clearInterval(signalPollTimer); signalPollTimer  = null;
    clearInterval(partnerCheckTimer); partnerCheckTimer = null;
}

function cleanupWebRTC() {
    if (pc) { pc.close(); pc = null; }
    if (localStream) { localStream.getTracks().forEach(t => t.stop()); localStream = null; }
    const audio = document.getElementById('match-remote-audio');
    if (audio) audio.srcObject = null;
    muted = false;
}

function resetMatch() {
    clearAllMatchTimers();
    cleanupWebRTC();
    matchState = 'idle'; matchRole = null;
    signalHandled = { offer: false, answer: false };
    closeMatchOverlay();
    setMatchUI('searching'); // bir sonraki açılış için sıfırla
}
</script>
</body>
</html>
