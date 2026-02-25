<?php
$pageTitle = 'Admin - Raporlar';
ob_start();
?>

<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="flex items-center gap-3 mb-6">
        <a href="/admin" class="text-gray-400 hover:text-gray-700 transition text-sm">← Admin</a>
        <h1 class="text-xl font-bold text-gray-900">Raporlar</h1>
    </div>

    <div class="flex gap-2 mb-5">
        <button onclick="loadReports('open')" id="btn-open"
            class="px-4 py-2 rounded-xl text-sm font-semibold bg-brand-600 text-white transition shadow-sm">Açık</button>
        <button onclick="loadReports('reviewed')" id="btn-reviewed"
            class="px-4 py-2 rounded-xl text-sm font-semibold bg-white border border-gray-200 text-gray-600 hover:bg-gray-50 transition">İncelendi</button>
        <button onclick="loadReports('dismissed')" id="btn-dismissed"
            class="px-4 py-2 rounded-xl text-sm font-semibold bg-white border border-gray-200 text-gray-600 hover:bg-gray-50 transition">Reddedildi</button>
    </div>

    <div id="reports-list" class="space-y-3">
        <div class="text-center py-8 text-gray-400">Yükleniyor...</div>
    </div>
</div>

<script>
let activeStatus = 'open';

async function loadReports(status) {
    activeStatus = status;
    ['open','reviewed','dismissed'].forEach(s => {
        document.getElementById('btn-' + s).className = `px-4 py-2 rounded-xl text-sm font-semibold transition ${s === status
            ? 'bg-brand-600 text-white shadow-sm'
            : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50'}`;
    });

    const { data } = await (await fetch(`/api/admin/reports?status=${status}`)).json();
    const container = document.getElementById('reports-list');

    if (!data.data || !data.data.length) {
        container.innerHTML = '<div class="bg-white border border-gray-200 rounded-2xl text-center py-12 text-gray-400">Rapor yok</div>';
        return;
    }

    container.innerHTML = data.data.map(r => `
        <div class="bg-white border border-gray-200 rounded-2xl p-5 shadow-sm">
            <div class="flex items-start justify-between gap-4">
                <div class="flex-1">
                    <div class="flex items-center gap-2 mb-2 flex-wrap">
                        <span class="text-xs font-medium ${r.target_type === 'listing' ? 'bg-blue-100 text-blue-600' : 'bg-orange-100 text-orange-600'} px-2 py-0.5 rounded-full">
                            ${r.target_type === 'listing' ? '📋 İlan' : '👤 Kullanıcı'} #${r.target_id}
                        </span>
                        <span class="text-xs bg-gray-100 text-gray-600 px-2 py-0.5 rounded-full">${escHtml(r.reason)}</span>
                    </div>
                    <p class="text-sm text-gray-700">${escHtml(r.description || '—')}</p>
                    <p class="text-xs text-gray-400 mt-2">
                        Raporlayan: <span class="text-gray-600 font-medium">${escHtml(r.reporter_username)}</span>
                        · ${timeAgo(r.created_at)}
                    </p>
                    ${r.target_type === 'listing'
                        ? `<a href="/ilan/${r.target_id}" target="_blank" class="text-xs text-brand-600 hover:underline mt-1 inline-block font-medium">İlanı Görüntüle →</a>`
                        : `<a href="/profil/${r.target_id}" target="_blank" class="text-xs text-brand-600 hover:underline mt-1 inline-block font-medium">Profili Görüntüle →</a>`}
                </div>
                ${status === 'open' ? `
                <div class="flex gap-2 shrink-0">
                    <button onclick="resolveReport(${r.id}, 'reviewed')"
                        class="bg-green-600 hover:bg-green-700 text-white text-xs font-semibold px-3 py-1.5 rounded-lg transition shadow-sm">İncelendi</button>
                    <button onclick="resolveReport(${r.id}, 'dismissed')"
                        class="bg-gray-100 hover:bg-gray-200 text-gray-600 text-xs font-semibold px-3 py-1.5 rounded-lg transition">Reddet</button>
                    ${r.target_type === 'listing' ? `
                    <button onclick="deleteListing(${r.target_id})"
                        class="bg-red-50 hover:bg-red-100 text-red-600 text-xs font-semibold px-3 py-1.5 rounded-lg transition border border-red-200">Sil</button>` : ''}
                </div>` : ''}
            </div>
        </div>
    `).join('');
}

async function resolveReport(id, status) {
    try {
        await api.post(`/api/admin/reports/${id}`, { status });
        showToast('Rapor güncellendi', 'success');
        loadReports(activeStatus);
    } catch(e) {
        showToast(e.message || 'Hata', 'error');
    }
}

async function deleteListing(id) {
    if (!confirm(`İlan #${id} silinecek. Emin misiniz?`)) return;
    try {
        await api.delete(`/api/admin/listings/${id}`);
        showToast('İlan silindi', 'success');
    } catch(e) {
        showToast(e.message || 'Hata', 'error');
    }
}

function escHtml(s) {
    if (!s) return '';
    return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

document.addEventListener('DOMContentLoaded', () => loadReports('open'));
</script>

<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/app.php';
?>
