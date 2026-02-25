<?php
$pageTitle = 'Admin - Kullanıcılar';
ob_start();
?>

<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="flex items-center gap-3 mb-6">
        <a href="/admin" class="text-gray-400 hover:text-gray-700 transition text-sm">← Admin</a>
        <h1 class="text-xl font-bold text-gray-900">Kullanıcılar</h1>
    </div>

    <div class="flex gap-3 mb-5">
        <input type="text" id="search-q" placeholder="Kullanıcı adı veya e-posta..."
            class="flex-1 bg-white border border-gray-300 text-gray-900 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-400 focus:border-transparent placeholder-gray-400">
        <button onclick="loadUsers(1)" class="bg-brand-600 hover:bg-brand-700 text-white px-5 py-2.5 rounded-xl text-sm font-semibold transition shadow-sm">Ara</button>
    </div>

    <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wide border-b border-gray-100">
                <tr>
                    <th class="text-left px-5 py-3">Kullanıcı</th>
                    <th class="text-left px-5 py-3">E-posta</th>
                    <th class="text-left px-5 py-3">Durum</th>
                    <th class="text-left px-5 py-3">Kayıt</th>
                    <th class="text-right px-5 py-3">İşlem</th>
                </tr>
            </thead>
            <tbody id="users-table" class="divide-y divide-gray-100">
                <tr><td colspan="5" class="text-center py-8 text-gray-400">Yükleniyor...</td></tr>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div id="pagination" class="flex justify-center gap-2 mt-4"></div>
</div>

<script>
let currentPage = 1;

async function loadUsers(page = 1) {
    currentPage = page;
    const q = document.getElementById('search-q').value;
    const params = new URLSearchParams({ page, q });
    const { data } = await (await fetch('/api/admin/users?' + params)).json();

    const tbody = document.getElementById('users-table');
    tbody.innerHTML = (data.data || []).map(u => `
        <tr class="hover:bg-gray-50 transition">
            <td class="px-5 py-3">
                <div class="font-semibold text-gray-900">${escHtml(u.username)}</div>
                <div class="text-xs text-gray-400">#${u.id}</div>
            </td>
            <td class="px-5 py-3 text-gray-500">${escHtml(u.email)}</td>
            <td class="px-5 py-3">
                <span class="text-xs px-2 py-0.5 rounded-full font-medium ${u.is_banned ? 'bg-red-100 text-red-600' : 'bg-green-100 text-green-700'}">
                    ${u.is_banned ? 'Askıda' : 'Aktif'}
                </span>
                ${u.role === 'admin' ? '<span class="ml-1 text-xs bg-purple-100 text-purple-700 px-2 py-0.5 rounded-full font-medium">Admin</span>' : ''}
            </td>
            <td class="px-5 py-3 text-gray-400 text-xs">${formatDate(u.created_at)}</td>
            <td class="px-5 py-3 text-right">
                ${u.role !== 'admin' ? `
                <button onclick="${u.is_banned ? 'unbanUser' : 'banUser'}(${u.id})"
                    class="text-xs font-medium ${u.is_banned ? 'text-green-600 hover:text-green-700' : 'text-red-500 hover:text-red-600'} transition">
                    ${u.is_banned ? 'Askıyı Kaldır' : 'Askıya Al'}
                </button>` : '<span class="text-gray-300 text-xs">—</span>'}
            </td>
        </tr>
    `).join('') || '<tr><td colspan="5" class="text-center py-8 text-gray-400">Kullanıcı bulunamadı</td></tr>';

    // Pagination
    const total = data.total || 0;
    const pages = Math.ceil(total / 30);
    const pEl = document.getElementById('pagination');
    pEl.innerHTML = pages > 1 ? Array.from({length: pages}, (_, i) => `
        <button onclick="loadUsers(${i+1})"
            class="w-8 h-8 rounded-lg text-sm font-medium transition ${currentPage === i+1
                ? 'bg-brand-600 text-white shadow-sm'
                : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50'}">
            ${i+1}
        </button>`).join('') : '';
}

async function banUser(id) {
    if (!confirm('Kullanıcı askıya alınacak. Emin misiniz?')) return;
    try {
        await api.post(`/api/admin/users/${id}/ban`);
        showToast('Kullanıcı askıya alındı', 'success');
        loadUsers(currentPage);
    } catch(e) {
        showToast(e.message || 'Hata', 'error');
    }
}

async function unbanUser(id) {
    try {
        await api.post(`/api/admin/users/${id}/unban`);
        showToast('Askı kaldırıldı', 'success');
        loadUsers(currentPage);
    } catch(e) {
        showToast(e.message || 'Hata', 'error');
    }
}

function escHtml(s) {
    if (!s) return '';
    return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

document.addEventListener('DOMContentLoaded', () => loadUsers(1));
document.getElementById('search-q').addEventListener('keydown', e => { if (e.key === 'Enter') loadUsers(1); });
</script>

<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/app.php';
?>
