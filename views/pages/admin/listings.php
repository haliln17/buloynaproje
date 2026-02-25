<?php
$pageTitle = 'Admin - İlanlar';
ob_start();
?>

<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="flex items-center gap-3 mb-6">
        <a href="/admin" class="text-gray-400 hover:text-gray-700 transition text-sm">← Admin</a>
        <h1 class="text-xl font-bold text-gray-900">İlanlar</h1>
    </div>

    <div class="flex gap-2 mb-5">
        <button onclick="loadListings('active')" id="btn-active"
            class="px-4 py-2 rounded-xl text-sm font-semibold bg-brand-600 text-white transition shadow-sm">Aktif</button>
        <button onclick="loadListings('closed')" id="btn-closed"
            class="px-4 py-2 rounded-xl text-sm font-semibold bg-white border border-gray-200 text-gray-600 hover:bg-gray-50 transition">Kapalı</button>
        <button onclick="loadListings('deleted')" id="btn-deleted"
            class="px-4 py-2 rounded-xl text-sm font-semibold bg-white border border-gray-200 text-gray-600 hover:bg-gray-50 transition">Silinmiş</button>
    </div>

    <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-500 text-xs uppercase border-b border-gray-100">
                <tr>
                    <th class="text-left px-5 py-3">İlan</th>
                    <th class="text-left px-5 py-3">Kullanıcı</th>
                    <th class="text-left px-5 py-3">Platform</th>
                    <th class="text-left px-5 py-3">Tarih</th>
                    <th class="text-right px-5 py-3">İşlem</th>
                </tr>
            </thead>
            <tbody id="listings-table" class="divide-y divide-gray-100">
                <tr><td colspan="5" class="text-center py-8 text-gray-400">Yükleniyor...</td></tr>
            </tbody>
        </table>
    </div>
    <div id="pagination" class="flex justify-center gap-2 mt-4"></div>
</div>

<script>
let currentPage = 1, activeStatus = 'active';

async function loadListings(status, page = 1) {
    activeStatus = status; currentPage = page;
    ['active','closed','deleted'].forEach(s => {
        document.getElementById('btn-' + s).className = `px-4 py-2 rounded-xl text-sm font-semibold transition ${s === status
            ? 'bg-brand-600 text-white shadow-sm'
            : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50'}`;
    });

    const { data } = await (await fetch(`/api/admin/listings?status=${status}&page=${page}`)).json();
    const tbody = document.getElementById('listings-table');

    tbody.innerHTML = (data.data || []).map(l => `
        <tr class="hover:bg-gray-50 transition">
            <td class="px-5 py-3">
                <a href="/ilan/${l.id}" class="font-semibold text-gray-900 hover:text-brand-600 transition">${escHtml(l.title)}</a>
                <div class="text-xs text-gray-400">${escHtml(l.game_name || l.activity_name || '')} #${l.id}</div>
            </td>
            <td class="px-5 py-3 text-gray-500">${escHtml(l.username)} <span class="text-gray-400 text-xs">${escHtml(l.email)}</span></td>
            <td class="px-5 py-3 text-gray-500">${escHtml(l.platform || '—')}</td>
            <td class="px-5 py-3 text-xs text-gray-400">${timeAgo(l.created_at)}</td>
            <td class="px-5 py-3 text-right">
                ${status !== 'deleted' ? `
                <button onclick="deleteListing(${l.id})"
                    class="text-xs font-medium text-red-500 hover:text-red-600 transition">Sil</button>` : '<span class="text-gray-300 text-xs">—</span>'}
            </td>
        </tr>
    `).join('') || '<tr><td colspan="5" class="text-center py-8 text-gray-400">İlan bulunamadı</td></tr>';

    const pages = Math.ceil((data.total || 0) / 30);
    document.getElementById('pagination').innerHTML = pages > 1
        ? Array.from({length: pages}, (_, i) => `
            <button onclick="loadListings('${status}', ${i+1})"
                class="w-8 h-8 rounded-lg text-sm font-medium transition ${currentPage===i+1
                    ? 'bg-brand-600 text-white shadow-sm'
                    : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50'}">${i+1}</button>`).join('')
        : '';
}

async function deleteListing(id) {
    if (!confirm(`İlan #${id} silinecek. Emin misiniz?`)) return;
    try {
        await api.delete(`/api/admin/listings/${id}`);
        showToast('İlan silindi', 'success');
        loadListings(activeStatus, currentPage);
    } catch(e) {
        showToast(e.message || 'Hata', 'error');
    }
}

function escHtml(s) {
    if (!s) return '';
    return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

document.addEventListener('DOMContentLoaded', () => loadListings('active'));
</script>

<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/app.php';
?>
