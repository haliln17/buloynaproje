<?php
$pageTitle = 'Kayıt Ol';
$extraHead = '<style>
.input-group { position: relative; }
.input-group .input-icon {
    position: absolute; left: 14px; top: 50%; transform: translateY(-50%);
    width: 18px; height: 18px; color: #9ca3af; pointer-events: none; transition: color .2s;
}
.input-group input:focus ~ .input-icon,
.input-group select:focus ~ .input-icon { color: #7c3aed; }
.input-group input,
.input-group select { padding-left: 42px; }
.auth-input {
    width: 100%; background: #fff; border: 1.5px solid #e5e7eb;
    color: #111827; border-radius: 12px; padding: 12px 16px;
    font-size: .875rem; outline: none; transition: border-color .2s, box-shadow .2s;
}
.auth-input:focus { border-color: #7c3aed; box-shadow: 0 0 0 3px rgba(124,58,237,.1); }
.auth-input::placeholder { color: #9ca3af; }
.auth-label { display: block; font-size: .8125rem; font-weight: 600; color: #374151; margin-bottom: 6px; }
.pass-bar { height: 5px; flex: 1; border-radius: 9999px; background: #e5e7eb; transition: background .3s; }
.btn-primary {
    width: 100%; background: #7c3aed; color: #fff; font-weight: 700;
    padding: 13px; border-radius: 12px; border: none; cursor: pointer;
    font-size: .9375rem; transition: background .2s, transform .1s, box-shadow .2s;
    box-shadow: 0 4px 14px rgba(124,58,237,.35);
}
.btn-primary:hover  { background: #6d28d9; box-shadow: 0 6px 20px rgba(124,58,237,.45); }
.btn-primary:active { transform: scale(.98); }
.btn-primary:disabled { opacity: .55; cursor: not-allowed; transform: none; box-shadow: none; }
@keyframes fadeUp { from { opacity:0; transform:translateY(16px); } to { opacity:1; transform:translateY(0); } }
.fade-up { animation: fadeUp .4s ease both; }
.left-panel-feature { display: flex; align-items: flex-start; gap: 12px; }
.left-panel-feature .icon-wrap {
    width: 36px; height: 36px; border-radius: 10px;
    background: rgba(255,255,255,.15); display: flex; align-items: center;
    justify-content: center; flex-shrink: 0;
}
</style>';
ob_start();
?>

<div class="min-h-screen bg-gray-50 flex">

    <!-- ── Sol Panel (desktop) ───────────────────────────────── -->
    <div class="hidden lg:flex lg:w-[420px] xl:w-[480px] bg-brand-700 flex-col justify-between p-10 relative overflow-hidden shrink-0">

        <!-- Arka plan dekorasyon -->
        <div class="absolute -top-24 -left-24 w-72 h-72 rounded-full bg-brand-600/50 blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-20 -right-16 w-80 h-80 rounded-full bg-brand-800/60 blur-3xl pointer-events-none"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-96 h-96 rounded-full bg-brand-500/10 blur-2xl pointer-events-none"></div>

        <!-- Logo + başlık -->
        <div class="relative z-10">
            <a href="/" class="inline-flex items-center gap-3 mb-12">
                <div class="w-11 h-11 bg-white/20 backdrop-blur rounded-2xl flex items-center justify-center shadow-lg">
                    <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                    </svg>
                </div>
                <span class="text-white font-extrabold text-2xl tracking-tight">Buloyna</span>
            </a>

            <h2 class="text-white font-extrabold text-3xl leading-tight mb-3">
                Yakınındaki<br>oyuncuları bul.
            </h2>
            <p class="text-brand-200 text-base leading-relaxed mb-10">
                Şehirde sana en yakın oyuncularla tanış, arkadaş ol, birlikte oyna.
            </p>

            <!-- Özellikler -->
            <div class="space-y-5">
                <div class="left-panel-feature">
                    <div class="icon-wrap">
                        <svg class="w-4.5 h-4.5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <div>
                        <p class="text-white font-semibold text-sm">Harita üzerinde keşfet</p>
                        <p class="text-brand-300 text-xs mt-0.5">Yakınındaki ilanları canlı haritada gör</p>
                    </div>
                </div>
                <div class="left-panel-feature">
                    <div class="icon-wrap">
                        <svg class="w-4.5 h-4.5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                    </div>
                    <div>
                        <p class="text-white font-semibold text-sm">Anlık mesajlaşma</p>
                        <p class="text-brand-300 text-xs mt-0.5">İlan sahipleriyle direkt iletişime geç</p>
                    </div>
                </div>
                <div class="left-panel-feature">
                    <div class="icon-wrap">
                        <svg class="w-4.5 h-4.5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                    </div>
                    <div>
                        <p class="text-white font-semibold text-sm">Sanal & sosyal aktiviteler</p>
                        <p class="text-brand-300 text-xs mt-0.5">Oyun, spor, kafe — her şey bir arada</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Alt link -->
        <div class="relative z-10">
            <p class="text-brand-300 text-sm">
                Zaten üye misin?
                <a href="/giris" class="text-white font-semibold hover:underline">Giriş Yap →</a>
            </p>
        </div>
    </div>

    <!-- ── Sağ: Form ──────────────────────────────────────────── -->
    <div class="flex-1 flex flex-col items-center justify-center px-4 py-10 sm:px-8">

        <!-- Mobile logo -->
        <div class="lg:hidden mb-8 text-center">
            <a href="/" class="inline-flex items-center gap-2.5 font-extrabold text-2xl text-brand-700">
                <div class="w-10 h-10 bg-brand-600 rounded-2xl flex items-center justify-center shadow-md">
                    <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                    </svg>
                </div>
                Buloyna
            </a>
        </div>

        <div class="w-full max-w-md fade-up">

            <!-- Başlık -->
            <div class="mb-8">
                <h1 class="text-2xl font-extrabold text-gray-900">Hesap Oluştur</h1>
                <p class="text-gray-500 text-sm mt-1">Ücretsiz, 30 saniyede başla</p>
            </div>

            <form id="register-form" class="space-y-4">

                <!-- Kullanıcı Adı -->
                <div>
                    <label class="auth-label">Kullanıcı Adı <span class="text-brand-500">*</span></label>
                    <div class="input-group">
                        <input type="text" id="username" name="username" required
                            placeholder="kullanici_adi"
                            pattern="[a-zA-Z0-9_]{3,30}"
                            class="auth-input">
                        <svg class="input-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </div>
                    <p class="text-xs text-gray-400 mt-1.5 ml-1">3-30 karakter · harf, rakam, alt çizgi</p>
                </div>

                <!-- E-posta -->
                <div>
                    <label class="auth-label">E-posta <span class="text-brand-500">*</span></label>
                    <div class="input-group">
                        <input type="email" id="email" name="email" required
                            placeholder="ornek@email.com"
                            class="auth-input">
                        <svg class="input-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </div>
                </div>

                <!-- Şehir + Yaş -->
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="auth-label">Şehir <span class="text-gray-400 font-normal">(opsiyonel)</span></label>
                        <div class="input-group">
                            <input type="text" id="city" name="city" maxlength="100"
                                placeholder="İstanbul"
                                class="auth-input">
                            <svg class="input-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                    </div>
                    <div>
                        <label class="auth-label">Yaş <span class="text-gray-400 font-normal">(opsiyonel)</span></label>
                        <div class="input-group">
                            <input type="number" id="age" name="age" min="13" max="100"
                                placeholder="25"
                                class="auth-input">
                            <svg class="input-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                    </div>
                </div>

                <!-- Şifre -->
                <div>
                    <label class="auth-label">Şifre <span class="text-brand-500">*</span></label>
                    <div class="input-group">
                        <input type="password" id="password" name="password" required
                            placeholder="En az 8 karakter"
                            class="auth-input pr-12">
                        <svg class="input-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        <button type="button" onclick="togglePass('password')"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition p-1">
                            <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </button>
                    </div>
                    <!-- Güç göstergesi -->
                    <div class="flex gap-1.5 mt-2">
                        <div class="pass-bar" id="ps1"></div>
                        <div class="pass-bar" id="ps2"></div>
                        <div class="pass-bar" id="ps3"></div>
                        <div class="pass-bar" id="ps4"></div>
                    </div>
                    <p id="pass-strength-label" class="text-xs mt-1 ml-0.5 text-gray-400 h-4"></p>
                </div>

                <!-- Şifre Tekrar -->
                <div>
                    <label class="auth-label">Şifre Tekrar <span class="text-brand-500">*</span></label>
                    <div class="input-group">
                        <input type="password" id="password_confirm" name="password_confirm" required
                            placeholder="Şifreni tekrar gir"
                            class="auth-input pr-12">
                        <svg class="input-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        <button type="button" onclick="togglePass('password_confirm')"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition p-1">
                            <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </button>
                    </div>
                    <p id="confirm-hint" class="text-xs mt-1.5 ml-0.5 h-4"></p>
                </div>

                <!-- Hata -->
                <div id="reg-error" class="hidden bg-red-50 border border-red-200 text-red-700 rounded-xl px-4 py-3 text-sm flex items-center gap-2">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <span id="reg-error-text"></span>
                </div>

                <!-- Şartlar -->
                <p class="text-xs text-gray-400 leading-relaxed">
                    Kayıt olarak
                    <a href="#" class="text-brand-600 hover:underline font-medium">Kullanım Şartları</a>'nı
                    ve <a href="#" class="text-brand-600 hover:underline font-medium">Gizlilik Politikası</a>'nı
                    kabul etmiş olursunuz.
                </p>

                <button type="submit" id="reg-btn" class="btn-primary">
                    Hesap Oluştur
                </button>
            </form>

            <!-- Giriş linki (mobile) -->
            <p class="lg:hidden text-center text-gray-500 text-sm mt-6">
                Zaten hesabın var mı?
                <a href="/giris" class="text-brand-600 hover:text-brand-700 font-semibold">Giriş Yap</a>
            </p>
        </div>
    </div>
</div>

<script>
function togglePass(id) {
    const el = document.getElementById(id);
    el.type = el.type === 'password' ? 'text' : 'password';
}

// Şifre güç göstergesi
document.getElementById('password').addEventListener('input', (e) => {
    const p = e.target.value;
    let score = 0;
    if (p.length >= 8)          score++;
    if (/[A-Z]/.test(p))        score++;
    if (/[0-9]/.test(p))        score++;
    if (/[^A-Za-z0-9]/.test(p)) score++;

    const barColors = ['', '#f87171', '#fb923c', '#facc15', '#22c55e'];
    const labels    = ['', 'Çok zayıf', 'Zayıf', 'Orta', 'Güçlü'];
    const labelCols = ['', '#ef4444', '#f97316', '#ca8a04', '#16a34a'];

    for (let i = 1; i <= 4; i++) {
        document.getElementById('ps' + i).style.background =
            i <= score ? barColors[score] : '#e5e7eb';
    }
    const lbl = document.getElementById('pass-strength-label');
    lbl.textContent = p.length ? labels[score] : '';
    lbl.style.color = labelCols[score] || '#9ca3af';

    checkConfirm();
});

// Şifre eşleşme
document.getElementById('password_confirm').addEventListener('input', checkConfirm);

function checkConfirm() {
    const pass    = document.getElementById('password').value;
    const confirm = document.getElementById('password_confirm').value;
    const hint    = document.getElementById('confirm-hint');
    const input   = document.getElementById('password_confirm');

    if (!confirm) {
        hint.textContent = '';
        input.style.borderColor = '';
        return;
    }
    if (pass === confirm) {
        hint.textContent  = '✓ Şifreler eşleşiyor';
        hint.style.color  = '#16a34a';
        input.style.borderColor = '#86efac';
        input.style.boxShadow   = '0 0 0 3px rgba(34,197,94,.1)';
    } else {
        hint.textContent  = '✗ Şifreler eşleşmiyor';
        hint.style.color  = '#ef4444';
        input.style.borderColor = '#fca5a5';
        input.style.boxShadow   = '0 0 0 3px rgba(239,68,68,.08)';
    }
}

function showError(msg) {
    const box = document.getElementById('reg-error');
    document.getElementById('reg-error-text').textContent = msg;
    box.classList.remove('hidden');
    box.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}

document.getElementById('register-form').addEventListener('submit', async (e) => {
    e.preventDefault();
    const btn     = document.getElementById('reg-btn');
    const pass    = document.getElementById('password').value;
    const confirm = document.getElementById('password_confirm').value;

    document.getElementById('reg-error').classList.add('hidden');

    if (pass !== confirm) { showError('Şifreler eşleşmiyor'); return; }

    btn.disabled    = true;
    btn.textContent = 'Hesap oluşturuluyor...';

    const ageVal  = document.getElementById('age').value;
    const cityVal = document.getElementById('city').value.trim();

    try {
        await api.post('/api/auth/register', {
            username:         document.getElementById('username').value.trim(),
            email:            document.getElementById('email').value.trim(),
            password:         pass,
            password_confirm: confirm,
            city:             cityVal || null,
            age:              ageVal ? parseInt(ageVal) : null,
        });
        showToast('Hesabın oluşturuldu! 🎉', 'success');
        setTimeout(() => location.href = '/kesfet', 700);
    } catch(err) {
        const msg = err.data?.errors
            ? Object.values(err.data.errors).join(' · ')
            : (err.message || 'Kayıt başarısız');
        showError(msg);
        btn.disabled    = false;
        btn.textContent = 'Hesap Oluştur';
    }
});
</script>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/app.php';
?>
