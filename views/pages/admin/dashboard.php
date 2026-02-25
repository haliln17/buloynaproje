<?php
$pageTitle = 'Admin Panel';
ob_start();
?>

<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-xl font-bold text-gray-900">Admin Panel</h1>
        <span class="text-xs text-red-600 bg-red-50 border border-red-200 px-3 py-1 rounded-full font-semibold">Admin</span>
    </div>

    <!-- Hızlı navigasyon -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
        <a href="/admin/kullanicilar" class="bg-white border border-gray-200 hover:border-brand-300 hover:shadow-md rounded-2xl p-6 transition group">
            <div class="text-3xl mb-2">👥</div>
            <h3 class="text-gray-900 font-semibold group-hover:text-brand-600 transition">Kullanıcılar</h3>
            <p class="text-gray-400 text-sm mt-1">Kullanıcıları yönet, askıya al</p>
        </a>
        <a href="/admin/ilanlar" class="bg-white border border-gray-200 hover:border-brand-300 hover:shadow-md rounded-2xl p-6 transition group">
            <div class="text-3xl mb-2">📋</div>
            <h3 class="text-gray-900 font-semibold group-hover:text-brand-600 transition">İlanlar</h3>
            <p class="text-gray-400 text-sm mt-1">İlanları listele, sil</p>
        </a>
        <a href="/admin/raporlar" class="bg-white border border-gray-200 hover:border-brand-300 hover:shadow-md rounded-2xl p-6 transition group">
            <div class="text-3xl mb-2">⚠️</div>
            <h3 class="text-gray-900 font-semibold group-hover:text-brand-600 transition">Raporlar</h3>
            <p class="text-gray-400 text-sm mt-1" id="open-reports-count">Açık raporlar</p>
        </a>
    </div>

    <!-- Özet istatistikler -->
    <div id="admin-stats" class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="bg-white border border-gray-200 rounded-2xl p-5 text-center shadow-sm">
            <div class="text-2xl font-bold text-gray-900" id="stat-total-users">—</div>
            <div class="text-gray-400 text-sm mt-1">Toplam Kullanıcı</div>
        </div>
        <div class="bg-white border border-gray-200 rounded-2xl p-5 text-center shadow-sm">
            <div class="text-2xl font-bold text-gray-900" id="stat-total-listings">—</div>
            <div class="text-gray-400 text-sm mt-1">Aktif İlan</div>
        </div>
        <div class="bg-white border border-gray-200 rounded-2xl p-5 text-center shadow-sm">
            <div class="text-2xl font-bold text-red-500" id="stat-banned">—</div>
            <div class="text-gray-400 text-sm mt-1">Askıdaki Hesap</div>
        </div>
        <div class="bg-white border border-gray-200 rounded-2xl p-5 text-center shadow-sm">
            <div class="text-2xl font-bold text-yellow-500" id="stat-reports">—</div>
            <div class="text-gray-400 text-sm mt-1">Açık Rapor</div>
        </div>
    </div>
</div>

<script>
async function loadStats() {
    const [usersR, listingsR, reportsR] = await Promise.all([
        fetch('/api/admin/users?page=1'),
        fetch('/api/admin/listings?status=active&page=1'),
        fetch('/api/admin/reports?status=open&page=1'),
    ]);
    const u   = await usersR.json();
    const l   = await listingsR.json();
    const rep = await reportsR.json();

    document.getElementById('stat-total-users').textContent    = u.data?.total    ?? '—';
    document.getElementById('stat-total-listings').textContent = l.data?.total    ?? '—';
    document.getElementById('stat-reports').textContent        = rep.data?.total  ?? '—';

    const openRep = rep.data?.total ?? 0;
    if (openRep > 0) {
        const el = document.getElementById('open-reports-count');
        el.textContent = `${openRep} açık rapor bekliyor`;
        el.classList.add('text-yellow-500', 'font-semibold');
    }
}

document.addEventListener('DOMContentLoaded', loadStats);
</script>

<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/app.php';
?>
