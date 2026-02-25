<?php
$pageTitle = 'Keşfet';
$extraHead = '<style>
#live-map { height: 100%; }
#cat-scroll::-webkit-scrollbar { display: none; }
#cat-scroll { scrollbar-width: none; }
#post-img-preview::-webkit-scrollbar { display: none; }
#story-row::-webkit-scrollbar { display: none; }
#story-row { scrollbar-width: none; }

/* Story halkası */
.story-ring-unseen { background: linear-gradient(135deg,#f97316,#7c3aed); padding: 2.5px; border-radius: 50%; }
.story-ring-seen   { background: #d1d5db; padding: 2px; border-radius: 50%; }
.story-ring-mine   { background: linear-gradient(135deg,#7c3aed,#a855f7); padding: 2.5px; border-radius: 50%; }

/* Story viewer */
#story-viewer { touch-action: none; }
.sv-prog-bar { flex:1; height:2px; background:rgba(255,255,255,.35); border-radius:99px; overflow:hidden; }
.sv-prog-fill { height:100%; background:#fff; border-radius:99px; width:0%; transition:none; }

/* Ana sekme butonları */
.main-tab {
    flex: 1; display: flex; align-items: center; justify-content: center; gap: 6px;
    font-size: 0.8125rem; font-weight: 600; padding: 0.625rem 0;
    border-bottom: 2px solid transparent; transition: all .15s; color: #9ca3af;
}
.main-tab.active { color: #7c3aed; border-bottom-color: #7c3aed; font-weight: 700; }

/* Filter chip */
.chip {
    flex-shrink: 0; font-size: 0.7rem; font-weight: 600;
    padding: 0.35rem 0.875rem; border-radius: 999px;
    border: 1.5px solid #e5e7eb; background: #fff; color: #6b7280;
    white-space: nowrap; transition: all .15s; cursor: pointer;
}
.chip:hover { border-color: #c4b5fd; color: #7c3aed; background: #f5f3ff; }
.chip.active { background: #7c3aed; color: #fff; border-color: #7c3aed; }

/* Post badge & butonlar */
.badge-pill {
    display: inline-flex; align-items: center;
    font-size: 0.68rem; font-weight: 700;
    padding: 0.2rem 0.6rem; border-radius: 999px; line-height: 1.5;
}
.action-btn-primary {
    display: inline-flex; align-items: center; justify-content: center; gap: 6px;
    background: #7c3aed; color: #fff; font-size: 0.8125rem; font-weight: 700;
    padding: 0.6rem 1rem; border-radius: 0.875rem; border: none; cursor: pointer;
    transition: background .15s; text-decoration: none; flex: 1;
}
.action-btn-primary:hover { background: #6d28d9; }
.action-btn-secondary {
    display: inline-flex; align-items: center; justify-content: center; gap: 6px;
    background: #f3f4f6; color: #374151; font-size: 0.8125rem; font-weight: 600;
    padding: 0.6rem 0.875rem; border-radius: 0.875rem; border: none; cursor: pointer;
    transition: background .15s; text-decoration: none;
}
.action-btn-secondary:hover { background: #e5e7eb; }

/* Harita */
.leaflet-popup-content-wrapper {
    border-radius: 18px !important; box-shadow: 0 8px 32px rgba(0,0,0,.12) !important;
    border: 1px solid #f3f4f6 !important; padding: 0 !important;
}
.leaflet-popup-content { margin: 0 !important; }
.leaflet-popup-tip-container { display: none; }
.c-cluster {
    background: #7c3aed; color: #fff; border-radius: 50%; width: 36px; height: 36px;
    display: flex; align-items: center; justify-content: center;
    font-weight: 700; font-size: 12px; border: 3px solid rgba(255,255,255,.9);
    box-shadow: 0 2px 10px rgba(124,58,237,.4);
}
.c-pin {
    background: #fff; border: 2px solid #7c3aed; border-radius: 20px;
    padding: 3px 10px; font-size: 11px; font-weight: 700;
    white-space: nowrap; color: #1f2937;
    box-shadow: 0 3px 12px rgba(0,0,0,.12); cursor: pointer; transition: transform .15s;
}
.c-pin:hover { transform: translateY(-2px); }
.c-pin-social { border-color: #f97316; }
</style>';
ob_start();
?>

<!-- ═══════════════════════════════════════════
     ANA SEKME ÇUBUĞU (Anasayfa / Aktiviteler)
════════════════════════════════════════════ -->
<div class="sticky top-16 z-40 bg-white border-b border-gray-100">
    <div class="max-w-xl mx-auto flex" id="main-tabs">
        <button class="main-tab active" id="mtab-home" onclick="switchMainTab('home')">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            Anasayfa
        </button>
        <button class="main-tab" id="mtab-activities" onclick="switchMainTab('activities')">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
            </svg>
            Aktiviteler
        </button>
    </div>
</div>

<!-- ═══════════════════════════════════════════
     ANASAYFA PANELİ
════════════════════════════════════════════ -->
<div id="panel-home" class="max-w-xl mx-auto px-4 py-4">

    <!-- ── STORY BALONLARI ── -->
    <div id="story-row" class="flex gap-3 overflow-x-auto pb-2 mb-3 -mx-1 px-1 hidden">
        <!-- "Benim hikayem" balonu — sadece login -->
        <div id="my-story-bubble" class="hidden flex flex-col items-center gap-1 shrink-0 w-[62px]">
            <button onclick="openStoryUpload()" class="relative">
                <div id="my-story-ring" class="story-ring-seen rounded-full">
                    <div class="w-[56px] h-[56px] rounded-full overflow-hidden bg-gray-100 ring-2 ring-white">
                        <img id="my-story-avatar" src="/assets/img/default-avatar.svg"
                             class="w-full h-full object-cover">
                    </div>
                </div>
                <span id="my-story-add" class="absolute bottom-0 right-0 w-5 h-5 bg-brand-600 rounded-full
                                               flex items-center justify-center border-2 border-white">
                    <svg class="w-2.5 h-2.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"/>
                    </svg>
                </span>
            </button>
            <span class="text-[10px] text-gray-500 font-medium truncate w-full text-center">Hikayem</span>
        </div>
        <!-- Diğer story balonları dinamik -->
        <div id="other-story-bubbles" class="flex gap-3"></div>
    </div>

    <!-- Paylaşım kutusu (sadece giriş yapılmışsa gösterilir) -->
    <div id="post-compose-box" class="hidden mb-4">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="flex items-center gap-3 px-4 pt-4 pb-3">
                <img id="compose-avatar" src="/assets/img/default-avatar.svg"
                     class="w-9 h-9 rounded-full object-cover bg-gray-100 ring-2 ring-gray-100 shrink-0" alt="">
                <button onclick="openPostModal()"
                        class="flex-1 text-left text-sm text-gray-400 bg-gray-50 hover:bg-gray-100
                               rounded-xl px-4 py-2.5 transition cursor-pointer border border-gray-200">
                    Ne düşünüyorsun?
                </button>
            </div>
            <div class="flex border-t border-gray-50">
                <button onclick="openPostModal('photo')"
                        class="flex-1 flex items-center justify-center gap-1.5 py-2.5 text-xs font-semibold
                               text-gray-500 hover:bg-gray-50 transition">
                    <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    Fotoğraf / Video
                </button>
                <button onclick="openPostModal()"
                        class="flex-1 flex items-center justify-center gap-1.5 py-2.5 text-xs font-semibold
                               text-gray-500 hover:bg-gray-50 transition border-l border-gray-50">
                    <svg class="w-4 h-4 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                    </svg>
                    Yazı Yaz
                </button>
            </div>
        </div>
    </div>

    <!-- Post skeleton -->
    <div id="post-skeleton" class="flex flex-col gap-3">
        <?php for($i=0;$i<3;$i++): ?>
        <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden animate-pulse">
            <div class="flex items-center gap-3 px-4 py-3.5">
                <div class="w-10 h-10 bg-gray-100 rounded-full shrink-0"></div>
                <div class="flex-1">
                    <div class="h-3 bg-gray-100 rounded-full w-24 mb-2"></div>
                    <div class="h-2.5 bg-gray-100 rounded-full w-16"></div>
                </div>
            </div>
            <div class="px-4 pb-4">
                <div class="h-3 bg-gray-100 rounded-full w-full mb-2"></div>
                <div class="h-3 bg-gray-100 rounded-full w-4/5 mb-3"></div>
                <div class="h-48 bg-gray-100 rounded-xl"></div>
            </div>
        </div>
        <?php endfor; ?>
    </div>

    <!-- Post feed -->
    <div id="post-feed" class="flex flex-col gap-3 hidden"></div>

    <!-- Boş -->
    <div id="post-empty" class="hidden text-center py-20">
        <div class="w-16 h-16 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
            <svg class="w-7 h-7 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                      d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
            </svg>
        </div>
        <h3 class="text-gray-800 font-bold mb-1">Henüz paylaşım yok</h3>
        <p class="text-gray-400 text-sm">Birileri takip et ve paylaşımlarını burada gör!</p>
    </div>

    <!-- Daha fazla yükle -->
    <div id="post-load-more" class="hidden text-center mt-4">
        <button onclick="loadMorePosts()"
                class="text-sm font-semibold text-brand-600 hover:text-brand-700 bg-brand-50
                       hover:bg-brand-100 px-6 py-2.5 rounded-xl transition">
            Daha Fazla Göster
        </button>
    </div>
</div>

<!-- ═══════════════════════════════════════════
     AKTİVİTELER PANELİ
════════════════════════════════════════════ -->
<div id="panel-activities" class="hidden">

    <!-- Aktiviteler alt header -->
    <div class="sticky z-30 bg-white border-b border-gray-100" style="top: calc(4rem + 41px)">
        <!-- Konum + İlan Ver -->
        <div class="max-w-xl mx-auto px-4 pt-3 pb-2 flex items-center gap-2.5">
            <div class="flex-1 relative">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <input id="location-search" type="text" placeholder="Şehir veya konum ara..."
                       class="w-full bg-gray-50 border border-gray-200 rounded-xl pl-9 pr-10 py-2.5
                              text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-brand-300
                              focus:bg-white transition placeholder-gray-400">
                <button id="btn-my-location" title="Mevcut konumumu kullan"
                        class="absolute right-2.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-brand-600 transition">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                    </svg>
                </button>
                <div id="location-suggestions"
                     class="hidden absolute top-full left-0 right-0 mt-1.5 bg-white border border-gray-200
                            rounded-2xl shadow-xl z-50 max-h-56 overflow-y-auto"></div>
            </div>
            <a href="/ilan/olustur"
               class="shrink-0 inline-flex items-center gap-1.5 bg-brand-600 hover:bg-brand-700
                      text-white text-sm font-bold px-4 py-2.5 rounded-xl transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                </svg>
                <span class="hidden sm:inline">İlan Ver</span>
            </a>
        </div>

        <!-- İlan/Harita tabs + chips -->
        <div class="max-w-xl mx-auto px-4 pb-3 flex items-center gap-2">
            <div class="flex shrink-0 bg-gray-100 rounded-xl p-0.5">
                <button id="tab-feed" onclick="switchActivityTab('feed')"
                        class="tab-btn px-3.5 py-1.5 text-xs font-bold rounded-lg bg-white text-brand-600 shadow-sm transition">
                    İlanlar
                </button>
                <button id="tab-map" onclick="switchActivityTab('map')"
                        class="tab-btn px-3.5 py-1.5 text-xs font-semibold rounded-lg text-gray-500 hover:text-gray-700 transition">
                    🗺 Harita
                </button>
            </div>
            <div id="cat-scroll" class="flex items-center gap-1.5 overflow-x-auto flex-1">
                <button data-cat="" onclick="setCategory(this,'')" class="chip active">Tümü</button>
                <button data-cat="virtual" onclick="setCategory(this,'virtual')" class="chip">🎮 Sanal</button>
                <button data-cat="social" onclick="setCategory(this,'social')" class="chip">🤝 Sosyal</button>
                <button data-quick="1" onclick="setQuick(this,1)" class="chip">🟢 Şu An</button>
                <button data-quick="0" onclick="setQuick(this,0)" class="chip">🕐 Planlı</button>
                <select id="f-radius" onchange="applyInlineFilter()"
                        class="chip cursor-pointer appearance-none focus:outline-none"
                        style="background:#fff;color:#6b7280;padding:0.35rem 0.875rem;border:1.5px solid #e5e7eb;">
                    <option value="5">5 km</option>
                    <option value="10">10 km</option>
                    <option value="25" selected>25 km</option>
                    <option value="50">50 km</option>
                    <option value="100">100 km</option>
                    <option value="200">Tüm TR</option>
                </select>
                <select id="f-game" onchange="applyInlineFilter()"
                        class="chip cursor-pointer appearance-none focus:outline-none"
                        style="background:#fff;color:#6b7280;padding:0.35rem 0.875rem;border:1.5px solid #e5e7eb;">
                    <option value="">Tüm Oyunlar</option>
                    <option>Valorant</option><option>CS2</option><option>League of Legends</option>
                    <option>Fortnite</option><option>Minecraft</option><option>FIFA 25</option>
                    <option>GTA Online</option><option>Apex Legends</option><option>PUBG</option>
                </select>
            </div>
        </div>
    </div>

    <!-- İlan feed -->
    <div id="panel-listing-feed" class="max-w-xl mx-auto px-4 py-4">
        <p id="result-count" class="text-xs text-gray-400 font-medium mb-3">Yükleniyor...</p>

        <div id="skeleton-grid" class="flex flex-col gap-3">
            <?php for($i=0;$i<3;$i++): ?>
            <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden animate-pulse">
                <div class="flex items-center gap-3 px-4 py-3.5">
                    <div class="w-11 h-11 bg-gray-100 rounded-full shrink-0"></div>
                    <div class="flex-1">
                        <div class="h-3 bg-gray-100 rounded-full w-24 mb-2"></div>
                        <div class="h-2.5 bg-gray-100 rounded-full w-16"></div>
                    </div>
                </div>
                <div style="height:1px" class="bg-gray-50"></div>
                <div class="px-4 py-3">
                    <div class="flex gap-1.5 mb-2.5">
                        <div class="h-5 bg-gray-100 rounded-full w-20"></div>
                        <div class="h-5 bg-gray-100 rounded-full w-12"></div>
                    </div>
                    <div class="h-4 bg-gray-100 rounded-full w-4/5"></div>
                </div>
                <div style="height:1px" class="bg-gray-50"></div>
                <div class="flex gap-2 px-4 py-3">
                    <div class="flex-1 h-9 bg-gray-100 rounded-xl"></div>
                    <div class="w-20 h-9 bg-gray-50 rounded-xl"></div>
                </div>
            </div>
            <?php endfor; ?>
        </div>

        <div id="listings-grid" class="flex flex-col gap-3 hidden"></div>

        <div id="empty-state" class="hidden text-center py-20">
            <div class="w-16 h-16 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <svg class="w-7 h-7 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                </svg>
            </div>
            <h3 class="text-gray-800 font-bold mb-1">Bu bölgede ilan yok</h3>
            <p class="text-gray-400 text-sm mb-5">Mesafeyi artırın veya farklı filtre deneyin</p>
            <button onclick="resetFilters()"
                    class="text-sm font-bold bg-brand-600 hover:bg-brand-700 text-white px-6 py-2.5 rounded-xl transition">
                Filtreleri Sıfırla
            </button>
        </div>
    </div>

    <!-- Harita -->
    <div id="panel-map" class="hidden" style="height:calc(100vh - 200px);min-height:400px;position:relative;">
        <div id="live-map" class="w-full h-full"></div>
        <div id="map-count"
             class="absolute bottom-6 left-1/2 -translate-x-1/2 bg-white text-gray-700
                    font-semibold text-sm px-5 py-2 rounded-full border border-gray-200 shadow-lg z-[400] pointer-events-none">
            Yükleniyor...
        </div>
    </div>
</div>

<!-- ═══════════════════════════════════════════
     POST OLUŞTURMA MODAL
════════════════════════════════════════════ -->
<div id="post-modal" class="hidden fixed inset-0 z-[300] flex items-end sm:items-center justify-center">
    <div class="absolute inset-0 bg-black/40 backdrop-blur-sm" onclick="closePostModal()"></div>
    <div class="relative bg-white w-full sm:max-w-lg sm:mx-4 rounded-t-2xl sm:rounded-2xl
                shadow-2xl z-10 overflow-hidden">

        <!-- Modal header -->
        <div class="flex items-center justify-between px-4 py-3.5 border-b border-gray-100">
            <button onclick="closePostModal()" class="p-1.5 rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
            <h3 class="font-bold text-gray-900">Yeni Paylaşım</h3>
            <button id="post-submit-btn" onclick="submitPost()"
                    class="bg-brand-600 hover:bg-brand-700 text-white text-sm font-bold
                           px-4 py-1.5 rounded-xl transition disabled:opacity-40">
                Paylaş
            </button>
        </div>

        <!-- Modal body -->
        <div class="px-4 py-3">
            <div class="flex items-start gap-3">
                <img id="modal-compose-avatar" src="/assets/img/default-avatar.svg"
                     class="w-10 h-10 rounded-full object-cover bg-gray-100 shrink-0" alt="">
                <textarea id="post-body" rows="4" maxlength="2000"
                          placeholder="Ne düşünüyorsun?"
                          class="flex-1 text-sm text-gray-900 placeholder-gray-400 resize-none
                                 focus:outline-none leading-relaxed"></textarea>
            </div>

            <!-- Resim önizleme -->
            <div id="post-img-preview" class="flex gap-2 mt-3 overflow-x-auto" style="display:none!important"></div>
        </div>

        <!-- Modal footer -->
        <div class="flex items-center gap-2 px-4 py-3 border-t border-gray-50">
            <label class="flex items-center gap-2 text-sm font-semibold text-gray-600
                          cursor-pointer hover:text-brand-600 transition px-3 py-2 rounded-xl hover:bg-gray-50">
                <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                Fotoğraf Ekle
                <input type="file" id="post-media-input" accept="image/*" multiple class="hidden" onchange="onMediaSelect(this)">
            </label>
            <span class="text-xs text-gray-300 ml-auto" id="char-count">0 / 2000</span>
        </div>
    </div>
</div>

<!-- ═══════════════════════════════════════════
     STORY VIEWER
════════════════════════════════════════════ -->
<div id="story-viewer" class="hidden fixed inset-0 z-[600] bg-black select-none">

    <!-- Progress bars -->
    <div id="sv-progress" class="absolute top-0 left-0 right-0 flex gap-1 px-3 pt-3 z-20"></div>

    <!-- Header -->
    <div class="absolute top-7 left-0 right-0 flex items-center justify-between px-4 z-20 pointer-events-none">
        <div class="flex items-center gap-2.5 pointer-events-auto">
            <img id="sv-avatar" src="/assets/img/default-avatar.svg"
                 class="w-9 h-9 rounded-full object-cover ring-2 ring-white/60 bg-gray-600">
            <div>
                <a id="sv-username-link" href="#" class="text-white text-sm font-bold hover:underline block leading-tight"></a>
                <span id="sv-time" class="text-white/60 text-xs"></span>
            </div>
        </div>
        <div class="flex items-center gap-2 pointer-events-auto">
            <button id="sv-delete-btn" onclick="deleteCurrentStory()" class="hidden text-white/70 hover:text-red-400 p-1.5 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
            </button>
            <button onclick="closeStoryViewer()" class="text-white/80 hover:text-white p-1.5 transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>

    <!-- Media -->
    <img id="sv-image" src="" class="absolute inset-0 w-full h-full object-contain" alt="">
    <video id="sv-video" class="absolute inset-0 w-full h-full object-contain hidden"
           playsinline autoplay muted loop></video>

    <!-- Caption -->
    <div id="sv-caption"
         class="absolute bottom-8 left-0 right-0 px-5 text-center hidden pointer-events-none">
        <span class="inline-block bg-black/50 text-white text-sm font-medium px-4 py-2 rounded-2xl
                     backdrop-blur-sm max-w-xs"></span>
    </div>

    <!-- Tap zones -->
    <div onclick="svPrev()" class="absolute left-0 top-0 w-1/3 h-full z-10 cursor-pointer"></div>
    <div onclick="svNext()" class="absolute right-0 top-0 w-1/3 h-full z-10 cursor-pointer"></div>

    <!-- Views badge (own stories) -->
    <div id="sv-views" class="hidden absolute bottom-8 right-5 flex items-center gap-1.5
                               bg-black/50 text-white text-xs font-semibold px-3 py-1.5 rounded-full backdrop-blur-sm">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
        </svg>
        <span id="sv-views-count">0</span>
    </div>
</div>

<!-- ═══════════════════════════════════════════
     STORY UPLOAD MODAL
════════════════════════════════════════════ -->
<div id="story-upload-modal" class="hidden fixed inset-0 z-[500] flex items-end sm:items-center justify-center">
    <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" onclick="closeStoryUpload()"></div>
    <div class="relative bg-white w-full sm:max-w-sm sm:mx-4 rounded-t-2xl sm:rounded-2xl shadow-2xl z-10 overflow-hidden">
        <div class="flex items-center justify-between px-4 py-3.5 border-b border-gray-100">
            <button onclick="closeStoryUpload()" class="p-1.5 rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
            <h3 class="font-bold text-gray-900">Hikaye Ekle</h3>
            <button onclick="submitStory()"
                    id="story-submit-btn"
                    class="bg-brand-600 hover:bg-brand-700 text-white text-sm font-bold px-4 py-1.5 rounded-xl transition disabled:opacity-40">
                Paylaş
            </button>
        </div>

        <!-- Preview -->
        <div id="story-preview-wrap" class="hidden relative bg-black aspect-[9/16] max-h-[50vh] overflow-hidden">
            <img id="story-preview-img" class="absolute inset-0 w-full h-full object-contain hidden">
            <video id="story-preview-vid" class="absolute inset-0 w-full h-full object-contain hidden" muted playsinline loop></video>
            <div class="absolute inset-0 flex items-end p-4">
                <input id="story-caption-input" type="text" maxlength="100" placeholder="Bir şeyler yaz..."
                       class="w-full bg-black/40 border border-white/30 text-white placeholder-white/50 rounded-xl
                              px-4 py-2 text-sm focus:outline-none backdrop-blur-sm">
            </div>
        </div>

        <!-- Upload area -->
        <label id="story-upload-area"
               class="flex flex-col items-center justify-center gap-3 cursor-pointer py-12 text-center">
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
            <input type="file" id="story-file-input" accept="image/*,video/*" class="hidden" onchange="onStoryFileSelect(this)">
        </label>
    </div>
</div>

<!-- ═══════════════════════════════════════════
     JS
════════════════════════════════════════════ -->
<script>
const DEFAULT_AVT = '/assets/img/default-avatar.svg';

// ── Ana sekme geçişi ──────────────────────────────────────────────
let activeMainTab = 'home';
let activitiesLoaded = false;

function switchMainTab(tab) {
    activeMainTab = tab;
    ['home', 'activities'].forEach(t => {
        document.getElementById('panel-' + t).classList.toggle('hidden', t !== tab);
        const btn = document.getElementById('mtab-' + t);
        btn.classList.toggle('active', t === tab);
    });

    if (tab === 'activities' && !activitiesLoaded) {
        activitiesLoaded = true;
        initActivityPanel();
    }
    if (tab === 'home' && !postsLoaded) {
        loadPosts();
    }
}

// ═══════════════════════════════════════════
// ANASAYFA - POSTS
// ═══════════════════════════════════════════
let postsLoaded = false;
let lastPostId  = 0;
let postHasMore = true;

async function loadPosts(append = false) {
    postsLoaded = true;
    if (!append) {
        document.getElementById('post-skeleton').classList.remove('hidden');
        document.getElementById('post-feed').classList.add('hidden');
        document.getElementById('post-empty').classList.add('hidden');
        document.getElementById('post-load-more').classList.add('hidden');
        lastPostId = 0;
    }

    const params = new URLSearchParams({ limit: 10, feed: 'following' });
    if (append && lastPostId) params.set('before_id', lastPostId);

    try {
        const r    = await fetch('/api/posts?' + params);
        const j    = await r.json();
        const list = j.data || [];

        document.getElementById('post-skeleton').classList.add('hidden');

        if (!list.length && !append) {
            document.getElementById('post-empty').classList.remove('hidden');
            return;
        }

        const feed = document.getElementById('post-feed');
        if (!append) feed.innerHTML = '';

        list.forEach(p => {
            feed.insertAdjacentHTML('beforeend', renderPost(p));
            lastPostId = p.id;
        });

        feed.classList.remove('hidden');
        postHasMore = list.length === 10;
        document.getElementById('post-load-more').classList.toggle('hidden', !postHasMore);
    } catch(e) {
        document.getElementById('post-skeleton').classList.add('hidden');
        showToast('Paylaşımlar yüklenemedi', 'error');
    }
}

function loadMorePosts() { loadPosts(true); }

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
            <a href="/profil/${escHtml(p.author.username)}" class="relative shrink-0">
                <img src="${p.author.avatar ? escHtml(p.author.avatar) : DEFAULT_AVT}"
                     onerror="this.src='${DEFAULT_AVT}'"
                     class="w-10 h-10 rounded-full object-cover bg-gray-100 ring-2 ring-gray-100" alt="">
                ${p.author.is_online ? `<span class="absolute -bottom-0.5 -right-0.5 w-2.5 h-2.5 bg-green-400 rounded-full border-2 border-white"></span>` : ''}
            </a>
            <div class="flex-1 min-w-0">
                <a href="/profil/${escHtml(p.author.username)}"
                   class="text-sm font-bold text-gray-900 hover:text-brand-600 transition block truncate leading-tight">
                    ${escHtml(p.author.username)}
                </a>
                <p class="text-xs text-gray-400 mt-0.5">${timeAgo(p.created_at)}</p>
            </div>
            ${deleteBtn}
        </div>

        ${p.body ? `<div class="px-4 pb-3">
            <p class="text-sm text-gray-800 leading-relaxed whitespace-pre-wrap">${escHtml(p.body)}</p>
            ${mediaHtml}</div>` : (mediaHtml ? `<div class="px-4 pb-3">${mediaHtml}</div>` : '')}

        <!-- Aksiyon çubuğu -->
        <div class="flex items-center gap-0.5 px-3 py-1.5 border-t border-gray-50">
            <button onclick="toggleLike(${p.id}, this)" data-liked="${iLiked ? 1 : 0}"
                    class="${likeClass}">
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
            <button onclick="toggleSave(${p.id}, this)" data-saved="${iSaved ? 1 : 0}"
                    class="${saveClass}">
                <svg class="w-[18px] h-[18px] shrink-0" fill="${iSaved ? 'currentColor' : 'none'}" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                </svg>
            </button>
        </div>

        <!-- Yorumlar bölümü -->
        <div id="comments-section-${p.id}" class="hidden border-t border-gray-50"></div>
    </article>`;
}

async function deletePost(id, btn) {
    if (!confirm('Bu paylaşımı silmek istediğinden emin misin?')) return;
    try {
        await api.delete('/api/posts/' + id);
        btn.closest('article').remove();
        showToast('Paylaşım silindi', 'success');
    } catch(e) {
        showToast('Silinemedi', 'error');
    }
}

// ─── Beğeni ───────────────────────────────────────────────────────
async function toggleLike(postId, btn) {
    if (!window.__user) { showToast('Beğenmek için giriş yap', 'warning'); return; }
    const liked  = btn.dataset.liked === '1';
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

// ─── Kaydet ───────────────────────────────────────────────────────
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

// ─── Yorumlar ─────────────────────────────────────────────────────
const _cmtLoaded = {};

function toggleComments(postId) {
    const section = document.getElementById(`comments-section-${postId}`);
    const isHidden = section.classList.contains('hidden');
    section.classList.toggle('hidden', !isHidden);
    if (isHidden && !_cmtLoaded[postId]) {
        _cmtLoaded[postId] = true;
        loadComments(postId);
    }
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
    } catch(e) {
        section.innerHTML = '<p class="px-4 py-3 text-xs text-gray-400">Yorumlar yüklenemedi.</p>';
    }
}

function renderCommentSection(postId, comments) {
    const section = document.getElementById(`comments-section-${postId}`);
    const listHtml = comments.length
        ? comments.map(c => commentRow(c, postId)).join('')
        : '<p class="text-xs text-gray-400 text-center py-2">Henüz yorum yok.</p>';

    const inputHtml = window.__user
        ? `<div class="flex items-center gap-2 px-4 py-3 border-t border-gray-50">
               <img src="${window.__user.avatar || DEFAULT_AVT}" onerror="this.src='${DEFAULT_AVT}'"
                    class="w-7 h-7 rounded-full object-cover shrink-0 bg-gray-100">
               <input type="text" placeholder="Yorum yaz..." maxlength="1000"
                      id="cmt-input-${postId}"
                      onkeydown="if(event.key==='Enter'){event.preventDefault();submitComment(${postId});}"
                      class="flex-1 text-sm bg-gray-50 border border-gray-200 rounded-full px-4 py-1.5
                             focus:outline-none focus:ring-2 focus:ring-brand-300 focus:bg-white transition placeholder-gray-400">
               <button onclick="submitComment(${postId})"
                       class="text-xs font-bold text-brand-600 hover:text-brand-700 shrink-0 transition">
                   Gönder
               </button>
           </div>`
        : `<p class="text-xs text-center text-gray-400 py-3 border-t border-gray-50">
               <a href="/giris" class="text-brand-600 font-semibold">Giriş yap</a> ve yorum yaz
           </p>`;

    section.innerHTML = `<div id="cmt-list-${postId}" class="px-4 pt-3 pb-1 space-y-3">${listHtml}</div>${inputHtml}`;
}

function commentRow(c, postId) {
    return `
    <div id="cmt-row-${c.id}" class="flex items-start gap-2">
        <a href="/profil/${escHtml(c.author.username)}" class="shrink-0">
            <img src="${c.author.avatar ? escHtml(c.author.avatar) : DEFAULT_AVT}"
                 onerror="this.src='${DEFAULT_AVT}'"
                 class="w-7 h-7 rounded-full object-cover bg-gray-100">
        </a>
        <div class="flex-1 min-w-0">
            <div class="bg-gray-50 rounded-2xl px-3 py-2">
                <a href="/profil/${escHtml(c.author.username)}"
                   class="text-xs font-bold text-gray-900 hover:text-brand-600 transition">${escHtml(c.author.username)}</a>
                <p class="text-sm text-gray-700 mt-0.5 leading-relaxed">${escHtml(c.body)}</p>
            </div>
            <p class="text-xs text-gray-400 mt-1 ml-2">${timeAgo(c.created_at)}</p>
        </div>
        ${c.is_mine ? `<button onclick="deleteComment(${postId}, ${c.id}, this)"
            class="shrink-0 p-1 mt-1 text-gray-300 hover:text-red-400 transition">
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
    input.disabled = true;
    input.value = '';
    try {
        const res  = await api.post(`/api/posts/${postId}/comments`, { body });
        const list = document.getElementById(`cmt-list-${postId}`);
        const emptyEl = list.querySelector('p.text-center');
        if (emptyEl) emptyEl.remove();
        list.insertAdjacentHTML('beforeend', commentRow(res.data, postId));
        const countEl = document.getElementById(`cmt-count-${postId}`);
        if (countEl) countEl.textContent = parseInt(countEl.textContent || '0') + 1;
        list.lastElementChild?.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    } catch(e) {
        showToast(e.message || 'Yorum gönderilemedi', 'error');
        input.value = body;
    } finally { input.disabled = false; input.focus(); }
}

async function deleteComment(postId, commentId, btn) {
    try {
        await api.delete(`/api/posts/${postId}/comments/${commentId}`);
        document.getElementById(`cmt-row-${commentId}`)?.remove();
        const countEl = document.getElementById(`cmt-count-${postId}`);
        if (countEl) countEl.textContent = Math.max(0, parseInt(countEl.textContent || '0') - 1);
    } catch(e) { showToast('Silinemedi', 'error'); }
}

// ── Post modal ────────────────────────────────────────────────────
let selectedFiles = [];

function openPostModal(focus = null) {
    if (!window.__user) { location.href = '/giris'; return; }
    document.getElementById('post-modal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
    if (focus === 'photo') {
        setTimeout(() => document.getElementById('post-media-input').click(), 100);
    } else {
        setTimeout(() => document.getElementById('post-body').focus(), 100);
    }
}

function closePostModal() {
    document.getElementById('post-modal').classList.add('hidden');
    document.body.style.overflow = '';
    document.getElementById('post-body').value = '';
    document.getElementById('char-count').textContent = '0 / 2000';
    document.getElementById('post-media-input').value = '';
    selectedFiles = [];
    const prev = document.getElementById('post-img-preview');
    prev.innerHTML = '';
    prev.style.display = 'none';
}

document.getElementById('post-body').addEventListener('input', function() {
    document.getElementById('char-count').textContent = this.value.length + ' / 2000';
});

function onMediaSelect(input) {
    const files = Array.from(input.files).slice(0, 4);
    selectedFiles = files;
    const preview = document.getElementById('post-img-preview');
    preview.innerHTML = '';
    files.forEach(f => {
        const url = URL.createObjectURL(f);
        const div = document.createElement('div');
        div.style.cssText = 'flex-shrink:0;width:80px;height:80px;border-radius:10px;overflow:hidden;position:relative;';
        div.innerHTML = `<img src="${url}" style="width:100%;height:100%;object-fit:cover">`;
        preview.appendChild(div);
    });
    preview.style.display = files.length ? 'flex' : 'none';
}

async function submitPost() {
    const body = document.getElementById('post-body').value.trim();
    if (!body && !selectedFiles.length) {
        showToast('Metin veya fotoğraf ekle', 'warning'); return;
    }

    const btn = document.getElementById('post-submit-btn');
    btn.disabled = true;
    btn.textContent = 'Paylaşılıyor...';

    const fd = new FormData();
    fd.append('body', body);
    selectedFiles.forEach(f => fd.append('media[]', f));

    try {
        await api.upload('/api/posts', fd);
        closePostModal();
        showToast('Paylaşıldı!', 'success');
        postsLoaded = false;
        loadPosts();
    } catch(e) {
        showToast(e.message || 'Hata oluştu', 'error');
    } finally {
        btn.disabled = false;
        btn.textContent = 'Paylaş';
    }
}

// ═══════════════════════════════════════════
// AKTİVİTELER - İLANLAR
// ═══════════════════════════════════════════
let map, markerCluster, mapInitialized = false;
let currentLat = 41.0082, currentLng = 28.9784;
let listings = [];
let activeActivityTab = 'feed';
const filters = { type: '', game: '', radius: '25', is_now: '' };

function initActivityPanel() {
    setupLocationInput('location-search', 'btn-my-location', 'location-suggestions');
    const cached = loadUserLocation();
    if (cached) {
        currentLat = cached.lat; currentLng = cached.lng;
        reverseGeocode(currentLat, currentLng).then(info => {
            const name = info?.address?.city || info?.address?.town || 'Mevcut Konum';
            document.getElementById('location-search').value = name;
        }).catch(() => {});
    } else {
        getUserLocation().then(({ lat, lng }) => {
            currentLat = lat; currentLng = lng;
            saveUserLocation(lat, lng);
            reverseGeocode(lat, lng).then(info => {
                const name = info?.address?.city || info?.address?.town || 'Mevcut Konum';
                document.getElementById('location-search').value = name;
            }).catch(() => {});
        }).catch(() => {});
    }
    loadListings();
}

function switchActivityTab(tab) {
    activeActivityTab = tab;
    document.getElementById('panel-listing-feed').classList.toggle('hidden', tab !== 'feed');
    document.getElementById('panel-map').classList.toggle('hidden', tab !== 'map');

    document.querySelectorAll('.tab-btn').forEach(btn => {
        const isActive = btn.id === 'tab-' + tab;
        btn.className = `tab-btn px-3.5 py-1.5 text-xs rounded-lg transition font-${isActive ? 'bold' : 'semibold'}
            ${isActive ? 'bg-white text-brand-600 shadow-sm' : 'text-gray-500 hover:text-gray-700'}`;
    });

    if (tab === 'map') {
        if (!mapInitialized) initMap();
        setTimeout(() => map && map.invalidateSize(), 150);
        renderMapMarkers();
    }
}

function setCategory(btn, type) {
    filters.type = type; filters.game = ''; filters.is_now = '';
    document.getElementById('f-game').value = '';
    highlightChip(btn); loadListings();
}
function setQuick(btn, val) {
    const s = String(val);
    filters.is_now = (filters.is_now === s) ? '' : s;
    highlightChip(filters.is_now !== '' ? btn : document.querySelector('[data-cat=""]'));
    loadListings();
}
function applyInlineFilter() {
    filters.radius = document.getElementById('f-radius').value;
    const g = document.getElementById('f-game').value;
    filters.game = g; if (g) filters.type = 'virtual';
    loadListings();
}
function resetFilters() {
    filters.type = ''; filters.game = ''; filters.radius = '25'; filters.is_now = '';
    document.getElementById('f-radius').value = '25';
    document.getElementById('f-game').value = '';
    highlightChip(document.querySelector('[data-cat=""]')); loadListings();
}
function highlightChip(activeBtn) {
    document.querySelectorAll('.chip[data-cat], .chip[data-quick]').forEach(b => b.classList.remove('active'));
    if (activeBtn) activeBtn.classList.add('active');
}

async function loadListings() {
    const params = new URLSearchParams({ lat: currentLat, lng: currentLng, radius: filters.radius, limit: 100 });
    if (filters.type)          params.set('activity_type', filters.type);
    if (filters.game)          params.set('game', filters.game);
    if (filters.is_now !== '') params.set('is_now', filters.is_now);

    document.getElementById('result-count').textContent = 'Aranıyor...';
    document.getElementById('skeleton-grid').classList.remove('hidden');
    document.getElementById('listings-grid').classList.add('hidden');
    document.getElementById('empty-state').classList.add('hidden');

    try {
        const r = await fetch('/api/listings?' + params);
        const j = await r.json();
        listings = j.data || [];
        renderFeed();
        if (activeActivityTab === 'map') renderMapMarkers();
    } catch(e) {
        showToast('İlanlar yüklenemedi', 'error');
        document.getElementById('skeleton-grid').classList.add('hidden');
    }
}

function renderFeed() {
    document.getElementById('skeleton-grid').classList.add('hidden');
    const grid = document.getElementById('listings-grid');
    if (!listings.length) {
        grid.classList.add('hidden');
        document.getElementById('empty-state').classList.remove('hidden');
        document.getElementById('result-count').textContent = 'Sonuç bulunamadı';
        return;
    }
    document.getElementById('result-count').textContent = `${listings.length} ilan bulundu`;
    grid.innerHTML = listings.map(postCard).join('');
    grid.classList.remove('hidden');
    document.getElementById('empty-state').classList.add('hidden');
}

function postCard(l) {
    const myId     = window.__user?.id;
    const isOwner  = myId && myId === l.user_id;
    const isSocial = l.activity_type === 'social';

    const badgesHtml = isSocial
        ? (l.activity_name ? `<span class="badge-pill" style="background:#fff7ed;color:#c2410c">${escHtml(l.activity_name)}</span>` : '')
        : [
            l.game_name ? `<span class="badge-pill" style="background:#f5f3ff;color:#7c3aed">${escHtml(l.game_name)}</span>` : '',
            l.platform  ? `<span class="badge-pill" style="background:#f3f4f6;color:#6b7280">${escHtml(l.platform)}</span>` : '',
            l.mode      ? `<span class="badge-pill" style="background:#f3f4f6;color:#6b7280">${escHtml(l.mode)}</span>` : '',
          ].filter(Boolean).join('');

    let actions;
    if (isOwner) {
        actions = `<a href="/ilan/${l.id}" class="flex-1 flex items-center justify-center text-xs font-medium
                      text-gray-400 bg-gray-50 hover:bg-gray-100 rounded-xl py-2.5 transition">
                      Kendi ilanın &nbsp;·&nbsp; Düzenle →</a>`;
    } else if (myId) {
        actions = `
        <button onclick="quickChat(${l.id},${l.user_id})" class="action-btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
            </svg>Mesaj At
        </button>
        <button onclick="quickFriendRequest(${l.user_id},this)" class="action-btn-secondary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
            </svg>Ekle
        </button>`;
    } else {
        actions = `<a href="/giris" class="action-btn-primary text-center">Giriş Yap &amp; Mesaj At</a>`;
    }

    return `
    <article class="bg-white rounded-2xl border border-gray-100 overflow-hidden hover:border-gray-200 hover:shadow-sm transition-all duration-200">
        <div class="flex items-center gap-3 px-4 py-3.5">
            <a href="/profil/${escHtml(l.author?.username || '')}" class="relative shrink-0">
                <img src="${l.author?.avatar ? escHtml(l.author.avatar) : DEFAULT_AVT}"
                     onerror="this.src='${DEFAULT_AVT}'"
                     class="w-11 h-11 rounded-full object-cover bg-gray-100 ring-2 ring-gray-100" alt="">
                ${l.author?.is_online ? `<span class="absolute -bottom-0.5 -right-0.5 w-3 h-3 bg-green-400 rounded-full border-2 border-white"></span>` : ''}
            </a>
            <div class="flex-1 min-w-0">
                <a href="/profil/${escHtml(l.author?.username || '')}"
                   class="text-sm font-bold text-gray-900 hover:text-brand-600 transition truncate leading-tight block">
                    ${escHtml(l.author?.username || '')}
                </a>
                <p class="text-xs text-gray-400 mt-0.5">
                    ${timeAgo(l.created_at)}${l.distance_km != null ? ` · 📍 ${l.distance_km} km` : ''}
                </p>
            </div>
            <span class="text-xl shrink-0 select-none">${isSocial ? '🤝' : '🎮'}</span>
        </div>
        <div class="h-px bg-gray-50 mx-4"></div>
        <a href="/ilan/${l.id}" class="block px-4 py-3 hover:opacity-80 transition-opacity">
            ${badgesHtml ? `<div class="flex flex-wrap gap-1.5 mb-2">${badgesHtml}</div>` : ''}
            <h3 class="text-gray-900 font-bold text-[15px] leading-snug">${escHtml(l.title)}</h3>
        </a>
        <div class="h-px bg-gray-50 mx-4"></div>
        <div class="flex gap-2 px-4 py-3">${actions}</div>
    </article>`;
}

// ── Harita ────────────────────────────────────────────────────────
function initMap() {
    mapInitialized = true;
    map = L.map('live-map', { zoomControl: true }).setView([currentLat, currentLng], 11);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© <a href="https://www.openstreetmap.org/copyright">OSM</a>', maxZoom: 19,
    }).addTo(map);
    markerCluster = L.markerClusterGroup({
        maxClusterRadius: 60,
        iconCreateFunction: c => L.divIcon({
            html: `<div class="c-cluster">${c.getChildCount()}</div>`,
            className: '', iconSize: [36, 36],
        }),
    });
    map.addLayer(markerCluster);
}

function renderMapMarkers() {
    if (!map || !markerCluster) return;
    markerCluster.clearLayers();
    const myId = window.__user?.id;
    let count = 0;
    listings.forEach(l => {
        if (!l.lat || !l.lng) return;
        count++;
        const isSocial = l.activity_type === 'social';
        const label    = isSocial ? (l.activity_name || 'Sosyal') : (l.game_name || l.title);
        const marker   = L.marker([l.lat, l.lng], {
            icon: L.divIcon({
                html: `<div class="c-pin ${isSocial ? 'c-pin-social' : ''}">${isSocial ? '🤝' : '🎮'} ${escHtml(String(label).substring(0, 16))}</div>`,
                className: '', iconAnchor: [0, 0],
            })
        });
        marker.bindPopup(`
            <div style="min-width:200px;padding:14px;font-family:Inter,system-ui,sans-serif;">
                <div style="display:flex;align-items:center;gap:8px;margin-bottom:10px;">
                    <img src="${l.author?.avatar || DEFAULT_AVT}" onerror="this.src='${DEFAULT_AVT}'"
                         style="width:30px;height:30px;border-radius:50%;object-fit:cover;background:#f3f4f6">
                    <div>
                        <div style="font-weight:700;font-size:13px;color:#111827">${escHtml(l.author?.username || '')}</div>
                        <div style="font-size:11px;color:#9ca3af">${timeAgo(l.created_at)}${l.distance_km != null ? ' · 📍 ' + l.distance_km + ' km' : ''}</div>
                    </div>
                </div>
                <div style="font-weight:700;font-size:13px;color:#111827;margin-bottom:4px">${escHtml(l.title)}</div>
                ${l.game_name || l.activity_name ? `<div style="font-size:11px;color:#6b7280;margin-bottom:10px">${escHtml(l.game_name || l.activity_name || '')}</div>` : '<div style="margin-bottom:10px"></div>'}
                <div style="display:flex;gap:8px">
                    <a href="/ilan/${l.id}" style="flex:1;background:#7c3aed;color:#fff;text-align:center;padding:7px;border-radius:10px;text-decoration:none;font-size:12px;font-weight:700">Detay</a>
                    ${myId && myId !== l.user_id ? `<button onclick="quickChat(${l.id},${l.user_id})" style="flex:1;background:#f9fafb;color:#374151;border:1px solid #e5e7eb;padding:7px;border-radius:10px;font-size:12px;cursor:pointer;font-weight:600">💬 Mesaj</button>` : ''}
                </div>
            </div>`, { maxWidth: 260 });
        markerCluster.addLayer(marker);
    });
    const el = document.getElementById('map-count');
    if (el) el.textContent = count ? `${count} ilan haritada` : 'Bu alanda ilan yok';
}

// ── Konum input ───────────────────────────────────────────────────
function setupLocationInput(inputId, btnId, sugId) {
    const sugEl = document.getElementById(sugId);
    let timer;
    document.getElementById(inputId)?.addEventListener('input', e => {
        clearTimeout(timer);
        const q = e.target.value.trim();
        if (q.length < 3) { sugEl?.classList.add('hidden'); return; }
        timer = setTimeout(async () => {
            try {
                const results = await geocodeAddress(q);
                if (!results?.length) { sugEl?.classList.add('hidden'); return; }
                sugEl.innerHTML = results.slice(0, 5).map(r => `
                    <button class="w-full text-left px-4 py-2.5 text-sm text-gray-700 hover:bg-brand-50
                                   hover:text-brand-700 transition truncate border-b border-gray-50 last:border-0"
                            onclick="selectLocation(${r.lat},${r.lon},${JSON.stringify(r.display_name.substring(0,60))})">
                        📍 ${escHtml(r.display_name.substring(0, 80))}
                    </button>`).join('');
                sugEl.classList.remove('hidden');
            } catch(e) {}
        }, 600);
    });
    document.getElementById(btnId)?.addEventListener('click', async () => {
        const btn = document.getElementById(btnId);
        const orig = btn.innerHTML;
        btn.innerHTML = '<div class="w-4 h-4 border-2 border-brand-400 border-t-transparent rounded-full animate-spin"></div>';
        try {
            const { lat, lng } = await getUserLocation();
            currentLat = lat; currentLng = lng;
            if (map) map.setView([lat, lng], 13);
            const info = await reverseGeocode(lat, lng).catch(() => null);
            const name = info?.address?.city || info?.address?.town || 'Mevcut Konum';
            document.getElementById(inputId).value = name;
            saveUserLocation(lat, lng);
            loadListings();
        } catch(e) {
            showToast('Konum alınamadı', 'warning');
        } finally { btn.innerHTML = orig; }
    });
}

function selectLocation(lat, lng, name) {
    currentLat = parseFloat(lat); currentLng = parseFloat(lng);
    document.getElementById('location-search').value = name;
    document.getElementById('location-suggestions')?.classList.add('hidden');
    if (map) map.setView([currentLat, currentLng], 12);
    loadListings();
}

document.addEventListener('click', e => {
    const inp = document.getElementById('location-search');
    const sug = document.getElementById('location-suggestions');
    if (inp && sug && !inp.contains(e.target) && !sug.contains(e.target)) sug.classList.add('hidden');
});

// ═══════════════════════════════════════════
// STORY SİSTEMİ
// ═══════════════════════════════════════════
let storyGroups   = [];
let svGroupIdx    = 0;
let svStoryIdx    = 0;
let svTimer       = null;
let svProgTimer   = null;
let svProgStart   = 0;
let svIsPaused    = false;
const SV_DURATION = 5000;

// ── Story balonlarını yükle ───────────────────────────────────────
async function loadStories() {
    if (!window.__user) return;
    try {
        const r = await fetch('/api/stories');
        if (!r.ok) return;
        const { data } = await r.json();
        storyGroups = data || [];
        renderStoryBubbles();
    } catch(e) {}
}

function renderStoryBubbles() {
    const row = document.getElementById('story-row');
    row.classList.remove('hidden');

    // Kendi balonum
    const myBubble = document.getElementById('my-story-bubble');
    const myRing   = document.getElementById('my-story-ring');
    myBubble.classList.remove('hidden');

    const myGroup = storyGroups.find(g => g.user.id === window.__user?.id);
    if (myGroup) {
        myRing.className = 'story-ring-mine rounded-full';
        // tıklayınca viewer açsın
        myBubble.querySelector('button').onclick = () => {
            const idx = storyGroups.indexOf(myGroup);
            openStoryViewer(idx);
        };
        document.getElementById('my-story-add').classList.add('hidden');
    } else {
        myRing.className = 'story-ring-seen rounded-full';
        myBubble.querySelector('button').onclick = openStoryUpload;
        document.getElementById('my-story-add').classList.remove('hidden');
    }

    // Diğerleri
    const othersEl = document.getElementById('other-story-bubbles');
    const others   = storyGroups.filter(g => g.user.id !== window.__user?.id);
    othersEl.innerHTML = others.map((g, relIdx) => {
        const absIdx    = storyGroups.indexOf(g);
        const ringClass = g.has_unseen ? 'story-ring-unseen' : 'story-ring-seen';
        const av        = g.user.avatar ? escHtml(g.user.avatar) : DEFAULT_AVT;
        return `
        <div class="flex flex-col items-center gap-1 shrink-0 w-[62px]">
            <button onclick="openStoryViewer(${absIdx})" class="${ringClass} rounded-full">
                <div class="w-[56px] h-[56px] rounded-full overflow-hidden bg-gray-100 ring-2 ring-white">
                    <img src="${av}" onerror="this.src='${DEFAULT_AVT}'"
                         class="w-full h-full object-cover">
                </div>
            </button>
            <span class="text-[10px] ${g.has_unseen ? 'text-gray-800 font-semibold' : 'text-gray-400'} truncate w-full text-center">
                ${escHtml(g.user.username)}
            </span>
        </div>`;
    }).join('');
}

// ── Viewer aç/kapat ───────────────────────────────────────────────
function openStoryViewer(groupIdx, storyIdx = 0) {
    svGroupIdx = groupIdx;
    svStoryIdx = storyIdx;
    document.getElementById('story-viewer').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
    svRender();
}

function closeStoryViewer() {
    document.getElementById('story-viewer').classList.add('hidden');
    document.body.style.overflow = '';
    svStop();
    const vid = document.getElementById('sv-video');
    vid.pause(); vid.src = '';
}

// ── Render current story ──────────────────────────────────────────
function svRender() {
    const group = storyGroups[svGroupIdx];
    if (!group) { closeStoryViewer(); return; }
    const story = group.stories[svStoryIdx];
    if (!story)  { closeStoryViewer(); return; }

    // Progress bars
    const progEl = document.getElementById('sv-progress');
    progEl.innerHTML = group.stories.map((_, i) => `
        <div class="sv-prog-bar">
            <div id="svp-${i}" class="sv-prog-fill" style="width:${i < svStoryIdx ? '100%' : '0%'}"></div>
        </div>`).join('');

    // Header
    const av = group.user.avatar || DEFAULT_AVT;
    document.getElementById('sv-avatar').src = av;
    const uLink = document.getElementById('sv-username-link');
    uLink.textContent = group.user.username;
    uLink.href = `/profil/${encodeURIComponent(group.user.username)}`;
    document.getElementById('sv-time').textContent = timeAgo(story.created_at);

    // Delete button (own stories)
    const delBtn = document.getElementById('sv-delete-btn');
    delBtn.classList.toggle('hidden', group.user.id !== window.__user?.id);

    // Views (own stories)
    const viewsEl = document.getElementById('sv-views');
    if (group.user.id === window.__user?.id && story.views_count !== undefined) {
        viewsEl.classList.remove('hidden');
        document.getElementById('sv-views-count').textContent = story.views_count ?? 0;
    } else {
        viewsEl.classList.add('hidden');
    }

    // Caption
    const captEl = document.getElementById('sv-caption');
    if (story.caption) {
        captEl.querySelector('span').textContent = story.caption;
        captEl.classList.remove('hidden');
    } else {
        captEl.classList.add('hidden');
    }

    // Media
    const imgEl = document.getElementById('sv-image');
    const vidEl = document.getElementById('sv-video');
    if (story.media_type === 'video') {
        imgEl.classList.add('hidden');
        vidEl.classList.remove('hidden');
        vidEl.src = story.media_url;
        vidEl.play().catch(() => {});
    } else {
        vidEl.classList.add('hidden'); vidEl.pause(); vidEl.src = '';
        imgEl.classList.remove('hidden');
        imgEl.src = story.media_url;
    }

    // Mark viewed + start timer
    fetch(`/api/stories/${story.id}/view`, { method: 'POST' }).catch(() => {});
    // Update has_unseen local state
    story.i_viewed = true;
    const allSeen = group.stories.every(s => s.i_viewed);
    if (allSeen) {
        group.has_unseen = false;
        renderStoryBubbles();
    }

    svStart();
}

function svStart() {
    svStop();
    svProgStart = Date.now();
    const fillEl = document.getElementById(`svp-${svStoryIdx}`);

    svProgTimer = setInterval(() => {
        if (svIsPaused) return;
        const pct = Math.min(((Date.now() - svProgStart) / SV_DURATION) * 100, 100);
        if (fillEl) fillEl.style.width = pct + '%';
    }, 30);

    svTimer = setTimeout(() => svNext(), SV_DURATION);
}

function svStop() {
    clearTimeout(svTimer);
    clearInterval(svProgTimer);
}

function svNext() {
    const group = storyGroups[svGroupIdx];
    if (!group) { closeStoryViewer(); return; }
    if (svStoryIdx < group.stories.length - 1) {
        svStoryIdx++;
        svRender();
    } else if (svGroupIdx < storyGroups.length - 1) {
        svGroupIdx++; svStoryIdx = 0;
        svRender();
    } else {
        closeStoryViewer();
    }
}

function svPrev() {
    if (svStoryIdx > 0) {
        svStoryIdx--;
        svRender();
    } else if (svGroupIdx > 0) {
        svGroupIdx--;
        svStoryIdx = storyGroups[svGroupIdx].stories.length - 1;
        svRender();
    }
}

// Story uzun basınca duraklat
document.addEventListener('DOMContentLoaded', () => {
    const viewer = document.getElementById('story-viewer');
    if (!viewer) return;
    viewer.addEventListener('mousedown', () => { svIsPaused = true; clearTimeout(svTimer); });
    viewer.addEventListener('mouseup',   () => {
        svIsPaused = false;
        const remaining = SV_DURATION - (Date.now() - svProgStart);
        if (remaining > 100) svTimer = setTimeout(() => svNext(), remaining);
        else svNext();
    });
    viewer.addEventListener('touchstart', e => {
        if (e.target.tagName === 'BUTTON' || e.target.tagName === 'A') return;
        svIsPaused = true; clearTimeout(svTimer);
    }, { passive: true });
    viewer.addEventListener('touchend',   () => {
        svIsPaused = false;
        const remaining = SV_DURATION - (Date.now() - svProgStart);
        if (remaining > 100) svTimer = setTimeout(() => svNext(), remaining);
        else svNext();
    }, { passive: true });
});

// Kendi story'sini sil
async function deleteCurrentStory() {
    const group = storyGroups[svGroupIdx];
    if (!group) return;
    const story = group.stories[svStoryIdx];
    if (!story || !confirm('Bu hikayeyi silmek istiyor musun?')) return;
    try {
        await api.delete(`/api/stories/${story.id}`);
        group.stories.splice(svStoryIdx, 1);
        if (!group.stories.length) {
            storyGroups.splice(svGroupIdx, 1);
            closeStoryViewer();
        } else {
            svStoryIdx = Math.min(svStoryIdx, group.stories.length - 1);
            svRender();
        }
        renderStoryBubbles();
        showToast('Hikaye silindi', 'success');
    } catch(e) { showToast('Silinemedi', 'error'); }
}

// ── Story Upload ──────────────────────────────────────────────────
let storyFile = null;

function openStoryUpload() {
    if (!window.__user) { location.href = '/giris'; return; }
    storyFile = null;
    document.getElementById('story-preview-wrap').classList.add('hidden');
    document.getElementById('story-upload-area').classList.remove('hidden');
    document.getElementById('story-caption-input').value = '';
    document.getElementById('story-upload-modal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeStoryUpload() {
    document.getElementById('story-upload-modal').classList.add('hidden');
    document.body.style.overflow = '';
    const vid = document.getElementById('story-preview-vid');
    vid.pause(); vid.src = '';
}

function onStoryFileSelect(input) {
    const file = input.files[0];
    if (!file) return;
    storyFile = file;

    const url     = URL.createObjectURL(file);
    const isVideo = file.type.startsWith('video/');
    const imgEl   = document.getElementById('story-preview-img');
    const vidEl   = document.getElementById('story-preview-vid');

    document.getElementById('story-upload-area').classList.add('hidden');
    document.getElementById('story-preview-wrap').classList.remove('hidden');

    if (isVideo) {
        imgEl.classList.add('hidden');
        vidEl.classList.remove('hidden');
        vidEl.src = url; vidEl.play().catch(() => {});
    } else {
        vidEl.classList.add('hidden');
        imgEl.classList.remove('hidden');
        imgEl.src = url;
    }
}

async function submitStory() {
    if (!storyFile) { showToast('Önce bir fotoğraf veya video seç', 'warning'); return; }
    const btn = document.getElementById('story-submit-btn');
    btn.disabled = true; btn.textContent = 'Paylaşılıyor...';
    const fd = new FormData();
    fd.append('media', storyFile);
    const caption = document.getElementById('story-caption-input').value.trim();
    if (caption) fd.append('caption', caption);
    try {
        await api.upload('/api/stories', fd);
        closeStoryUpload();
        showToast('Hikaye paylaşıldı!', 'success');
        await loadStories();
        // Kendi balonu tıklanabilir yap
        const myGroup = storyGroups.find(g => g.user.id === window.__user?.id);
        if (myGroup) {
            document.getElementById('my-story-bubble').querySelector('button').onclick = () => {
                const idx = storyGroups.indexOf(myGroup);
                openStoryViewer(idx);
            };
        }
    } catch(e) {
        showToast(e.message || 'Paylaşılamadı', 'error');
    } finally {
        btn.disabled = false; btn.textContent = 'Paylaş';
    }
}

// ── Init ──────────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
    // Avatar'ı compose kutusuna yansıt + story yükle
    const interval = setInterval(() => {
        if (window.__user) {
            clearInterval(interval);
            document.getElementById('post-compose-box').classList.remove('hidden');
            const av = window.__user.avatar || DEFAULT_AVT;
            document.getElementById('compose-avatar').src = av;
            document.getElementById('modal-compose-avatar').src = av;
            document.getElementById('my-story-avatar').src = av;
            loadStories();
        }
    }, 200);

    // Anasayfa postlarını yükle
    loadPosts();
});
</script>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/app.php';
?>
