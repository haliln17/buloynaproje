<?php
$pageTitle = 'Mesajlar';
ob_start();
?>

<div class="max-w-3xl mx-auto px-4 py-8">

    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Mesajlar</h1>
            <p class="text-sm text-gray-500 mt-0.5">Tüm sohbetlerin</p>
        </div>
        <span id="total-unread" class="hidden bg-brand-600 text-white text-xs font-bold px-3 py-1 rounded-full"></span>
    </div>

    <div id="convs-list" class="space-y-2">
        <!-- Skeleton -->
        <?php for($i=0;$i<4;$i++): ?>
        <div class="bg-white rounded-2xl border border-gray-100 p-4 flex items-center gap-4 animate-pulse">
            <div class="w-12 h-12 bg-gray-200 rounded-full shrink-0"></div>
            <div class="flex-1"><div class="h-3.5 bg-gray-200 rounded w-32 mb-2"></div><div class="h-3 bg-gray-100 rounded w-48"></div></div>
        </div>
        <?php endfor; ?>
    </div>
</div>

<script>
const DEFAULT_AVT = '/assets/img/default-avatar.svg';

async function loadConversations() {
    const r = await fetch('/api/conversations');
    if (r.status === 401) { location.href = '/giris'; return; }
    const { data } = await r.json();

    const container = document.getElementById('convs-list');

    if (!data || !data.length) {
        container.innerHTML = `
        <div class="text-center py-20">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-brand-50 rounded-full mb-4">
                <svg class="w-10 h-10 text-brand-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
            </div>
            <h3 class="text-gray-700 font-bold text-lg mb-1">Henüz mesajın yok</h3>
            <p class="text-gray-400 text-sm mb-4">Bir ilan üzerinden mesaj göndererek başlayabilirsin.</p>
            <a href="/kesfet" class="inline-flex items-center gap-2 bg-brand-600 hover:bg-brand-700 text-white font-semibold px-5 py-2.5 rounded-full text-sm transition shadow-sm">
                İlanları Keşfet →
            </a>
        </div>`;
        return;
    }

    let totalUnread = 0;
    container.innerHTML = data.map(c => {
        totalUnread += c.unread_count || 0;
        const hasUnread = c.unread_count > 0;
        return `
        <a href="/mesajlar/${c.id}"
            class="flex items-center gap-4 bg-white hover:bg-gray-50 border ${hasUnread ? 'border-brand-200 shadow-sm' : 'border-gray-100'} rounded-2xl p-4 transition group">
            <div class="relative shrink-0">
                <img src="${c.other_user.avatar || DEFAULT_AVT}" onerror="this.src='${DEFAULT_AVT}'"
                    class="w-12 h-12 rounded-full object-cover bg-gray-100">
                ${c.other_user.is_online ? `<span class="absolute -bottom-0.5 -right-0.5 w-3.5 h-3.5 bg-green-500 border-2 border-white rounded-full"></span>` : ''}
            </div>
            <div class="flex-1 min-w-0">
                <div class="flex items-center justify-between mb-0.5">
                    <span class="font-bold text-gray-900 ${hasUnread ? '' : 'font-semibold'}">${escHtml(c.other_user.username)}</span>
                    <span class="text-xs text-gray-400">${c.last_message_time ? timeAgo(c.last_message_time) : ''}</span>
                </div>
                ${c.listing_title ? `<div class="text-xs text-brand-500 font-medium mb-0.5">📋 ${escHtml(c.listing_title)}</div>` : ''}
                <div class="text-sm ${hasUnread ? 'text-gray-800 font-medium' : 'text-gray-500'} truncate">
                    ${c.last_message ? escHtml(c.last_message) : '<span class="italic text-gray-400">Henüz mesaj yok</span>'}
                </div>
            </div>
            ${hasUnread ? `<div class="shrink-0 bg-brand-600 text-white text-xs font-bold min-w-5 h-5 px-1.5 rounded-full flex items-center justify-center">${c.unread_count}</div>` : ''}
        </a>`;
    }).join('');

    if (totalUnread > 0) {
        const badge = document.getElementById('total-unread');
        badge.textContent = totalUnread + ' okunmamış';
        badge.classList.remove('hidden');
    }
}

function escHtml(s) {
    if (!s) return '';
    return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

document.addEventListener('DOMContentLoaded', loadConversations);
</script>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/app.php';
?>
