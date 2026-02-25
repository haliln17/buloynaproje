<?php
$pageTitle = 'Sayfa Bulunamadı';
ob_start();
?>
<div class="min-h-screen bg-gray-950 flex items-center justify-center px-4">
    <div class="text-center">
        <div class="text-8xl font-black text-gray-800 mb-4">404</div>
        <h1 class="text-2xl font-bold text-white mb-2">Sayfa Bulunamadı</h1>
        <p class="text-gray-400 mb-8">Aradığın sayfa mevcut değil veya taşındı.</p>
        <div class="flex gap-3 justify-center">
            <a href="/" class="bg-brand-600 hover:bg-brand-500 text-white font-medium px-6 py-3 rounded-xl transition">Ana Sayfa</a>
            <a href="/kesfet" class="bg-gray-800 hover:bg-gray-700 text-gray-300 font-medium px-6 py-3 rounded-xl transition">Keşfet</a>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/app.php';
?>
