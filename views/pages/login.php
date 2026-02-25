<?php
$pageTitle = 'Giriş Yap';
$extraHead = '<style>
/* ── Inputs ── */
.auth-input {
    width: 100%; background: #fafafa; border: 1.5px solid #e5e7eb;
    color: #111827; border-radius: 14px; padding: 14px 16px 14px 44px;
    font-size: .9rem; outline: none; transition: border-color .2s, box-shadow .2s, background .2s;
}
.auth-input:focus {
    border-color: #7c3aed;
    box-shadow: 0 0 0 4px rgba(124,58,237,.12);
    background: #fff;
}
.auth-input::placeholder { color: #9ca3af; }
.input-wrap { position: relative; }
.input-wrap .i-icon {
    position: absolute; left: 14px; top: 50%; transform: translateY(-50%);
    width: 18px; height: 18px; color: #9ca3af; pointer-events: none; transition: color .2s;
}
.input-wrap:focus-within .i-icon { color: #7c3aed; }

/* ── Social buttons ── */
.social-btn {
    width: 100%; display: flex; align-items: center; justify-content: center; gap: 10px;
    padding: 12px; border-radius: 14px; border: 1.5px solid #e5e7eb;
    background: #fff; font-size: .875rem; font-weight: 600; color: #374151;
    cursor: pointer; transition: border-color .2s, background .2s, box-shadow .15s;
}
.social-btn:hover { border-color: #d1d5db; background: #f9fafb; box-shadow: 0 2px 8px rgba(0,0,0,.06); }

/* ── Gradient login button ── */
.btn-login {
    width: 100%; padding: 14px; border-radius: 14px; border: none; cursor: pointer;
    font-size: .9375rem; font-weight: 700; color: #fff;
    background: linear-gradient(135deg, #7c3aed 0%, #4f46e5 100%);
    box-shadow: 0 4px 20px rgba(124,58,237,.4);
    transition: opacity .2s, transform .1s, box-shadow .2s;
}
.btn-login:hover  { opacity: .92; box-shadow: 0 6px 24px rgba(124,58,237,.5); }
.btn-login:active { transform: scale(.98); }
.btn-login:disabled { opacity: .55; cursor: not-allowed; transform: none; }

/* ── Left panel features ── */
.left-panel-feature { display: flex; align-items: flex-start; gap: 12px; }
.left-panel-feature .icon-wrap {
    width: 36px; height: 36px; border-radius: 10px;
    background: rgba(255,255,255,.15); display: flex; align-items: center;
    justify-content: center; flex-shrink: 0;
}

/* ── Fade in for right panel ── */
@keyframes fadeUp { from { opacity:0; transform:translateY(18px); } to { opacity:1; transform:translateY(0); } }
.fade-up { animation: fadeUp .45s ease both; }

/* ── Divider ── */
.or-divider { display:flex; align-items:center; gap:12px; color:#9ca3af; font-size:.8rem; font-weight:500; }
.or-divider::before, .or-divider::after { content:""; flex:1; height:1px; background:#e5e7eb; }
</style>';
ob_start();
?>

<div class="min-h-screen flex bg-gray-50">

    <!-- ════════════════════════════════════
         SOL: PANEL (register ile birebir aynı)
    ════════════════════════════════════ -->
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
                Tekrar<br>hoş geldin!
            </h2>
            <p class="text-brand-200 text-base leading-relaxed mb-10">
                Hesabına giriş yap, yakınındaki oyuncularla bağlantıya geç.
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
                Hesabın yok mu?
                <a href="/kayit" class="text-white font-semibold hover:underline">Kayıt Ol →</a>
            </p>
        </div>
    </div>

    <!-- ════════════════════════════════════
         SAĞ: FORM
    ════════════════════════════════════ -->
    <div class="flex-1 flex flex-col items-center justify-center px-5 py-10 sm:px-10 bg-white">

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

        <div class="w-full max-w-sm fade-up">

            <!-- Başlık -->
            <div class="mb-7">
                <h1 class="font-extrabold text-gray-900" style="font-size:1.65rem">Tekrar hoş geldin!</h1>
                <p class="text-gray-400 text-sm mt-1">Hesabına giriş yap, etkinlikleri keşfet</p>
            </div>

            <!-- Sosyal giriş -->
            <div class="space-y-3 mb-6">
                <a href="/auth/google" class="social-btn" style="text-decoration:none">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                        <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                        <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                        <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l3.66-2.84z" fill="#FBBC05"/>
                        <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                    </svg>
                    Google ile devam et
                </a>
                <button class="social-btn" onclick="showToast('Apple girişi yakında geliyor!', 'info')">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="#111827">
                        <path d="M17.05 20.28c-.98.95-2.05.8-3.08.35-1.09-.46-2.09-.48-3.24 0-1.44.62-2.2.44-3.06-.35C2.79 15.25 3.51 7.7 9.05 7.4c1.36.07 2.29.74 3.08.8 1.17-.24 2.29-.93 3.53-.84 1.5.12 2.63.72 3.37 1.84-3.06 1.87-2.38 5.98.48 7.13-.57 1.56-1.32 3.1-2.46 3.95zM12.03 7.25c-.15-2.23 1.66-4.07 3.74-4.25.29 2.58-2.34 4.5-3.74 4.25z"/>
                    </svg>
                    Apple ile devam et
                </button>
            </div>

            <div class="or-divider mb-6">veya e-posta ile giriş yap</div>

            <!-- Form -->
            <form id="login-form" class="space-y-4">

                <!-- E-posta -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">E-posta</label>
                    <div class="input-wrap">
                        <input type="email" id="email" name="email" required
                            placeholder="ornek@email.com"
                            class="auth-input">
                        <svg class="i-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </div>
                </div>

                <!-- Şifre -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Şifre</label>
                    <div class="input-wrap">
                        <input type="password" id="password" name="password" required
                            placeholder="••••••••"
                            class="auth-input" style="padding-right:48px">
                        <svg class="i-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        <button type="button" onclick="togglePass('password')"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition p-1">
                            <svg id="eye-icon-password" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </button>
                    </div>
                </div>

                <!-- Hata -->
                <div id="login-error" class="hidden bg-red-50 border border-red-200 text-red-700 rounded-xl px-4 py-3 text-sm flex items-center gap-2">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <span id="login-error-text"></span>
                </div>

                <!-- Login button -->
                <button type="submit" id="login-btn" class="btn-login mt-1">
                    Giriş Yap
                </button>
            </form>

            <!-- Kayıt linki -->
            <p class="text-center text-gray-400 text-sm mt-7">
                Hesabın yok mu?
                <a href="/kayit" class="text-brand-600 hover:text-brand-700 font-bold">Ücretsiz kayıt ol →</a>
            </p>
        </div>
    </div>
</div>

<script>
function togglePass(id) {
    const el = document.getElementById(id);
    el.type = el.type === 'password' ? 'text' : 'password';
}

document.getElementById('login-form').addEventListener('submit', async (e) => {
    e.preventDefault();
    const btn    = document.getElementById('login-btn');
    const errBox = document.getElementById('login-error');
    const errTxt = document.getElementById('login-error-text');

    btn.disabled    = true;
    btn.textContent = 'Giriş yapılıyor...';
    errBox.classList.add('hidden');

    try {
        await api.post('/api/auth/login', {
            email:    document.getElementById('email').value,
            password: document.getElementById('password').value,
        });
        showToast('Giriş başarılı!', 'success');
        setTimeout(() => location.href = '/kesfet', 500);
    } catch(err) {
        errTxt.textContent = err.message || 'E-posta veya şifre hatalı';
        errBox.classList.remove('hidden');
        errBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        btn.disabled    = false;
        btn.textContent = 'Giriş Yap';
    }
});
</script>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/app.php';
?>
