<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login — XYZ Portal</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Sora:wght@600;700;800&family=DM+Sans:wght@300;400;500&family=JetBrains+Mono:wght@400;500&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="login-body">

    <div class="login-wrapper">

        {{-- ── LEFT PANEL ───────────────────────────────────────────────────────── --}}
        <div class="login-left">
            <div class="login-orb login-orb-1"></div>
            <div class="login-orb login-orb-2"></div>
            <div class="login-orb login-orb-3"></div>

            {{-- Brand --}}
            <div class="login-brand">
                <div class="login-brand-icon">E</div>
                <div>
                    <p class="login-brand-name">Eggfirst</p>
                    <p class="login-brand-sub">Internal Portal</p>
                </div>
            </div>

            {{-- Headline --}}
            <div class="login-headline">
                <h1>One door.<br><span>Four roles.</span></h1>
                <p class="login-tagline">
                    Login from a single URL — the system auto-detects your role and routes you to the right workspace.
                </p>
            </div>

            {{-- Role pills --}}
            <div class="login-roles">
                <div class="login-role-pill">
                    <span class="login-role-dot login-dot-admin"></span>
                    <span class="login-role-name">Administrator</span>
                    <span class="login-role-desc">Full control · User management</span>
                </div>
                <div class="login-role-pill">
                    <span class="login-role-dot login-dot-hr"></span>
                    <span class="login-role-name">HR Manager</span>
                    <span class="login-role-desc">People ops · Leave · Payroll</span>
                </div>
                <div class="login-role-pill">
                    <span class="login-role-dot login-dot-accounts"></span>
                    <span class="login-role-name">Accounts</span>
                    <span class="login-role-desc">Finance · Invoices · Reports</span>
                </div>
                <div class="login-role-pill">
                    <span class="login-role-dot login-dot-employee"></span>
                    <span class="login-role-name">Employee</span>
                    <span class="login-role-desc">Personal workspace</span>
                </div>
            </div>

            {{-- Footer --}}
            <p class="login-left-footer">© {{ date('Y') }} XYZ Corp — Internal Use Only</p>
        </div>

        {{-- ── RIGHT PANEL ──────────────────────────────────────────────────────── --}}
        <div class="login-right">

            {{-- URL bar --}}
            <div class="login-url-bar">
                <svg class="login-lock-icon" width="12" height="12" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2.5">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2" />
                    <path d="M7 11V7a5 5 0 0110 0v4" />
                </svg>
                <span class="login-url-text">
                    <span class="login-url-domain">xyz.com</span>/login
                </span>
            </div>

            {{-- Heading --}}
            <h2 class="login-form-title">Welcome back</h2>
            <p class="login-form-sub">Enter your credentials to access your workspace</p>

            {{-- Error --}}
            @if ($errors->any())
                <div class="login-error-alert">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <circle cx="12" cy="12" r="10" />
                        <line x1="12" y1="8" x2="12" y2="12" />
                        <line x1="12" y1="16" x2="12.01" y2="16" />
                    </svg>
                    {{ $errors->first('email') }}
                </div>
            @endif

            {{-- Form --}}
            <form method="POST" action="{{ route('login.post') }}" class="login-form" id="loginForm">
                @csrf

                <div class="login-field">
                    <label for="email" class="login-label">Email Address</label>
                    <div class="login-input-wrap">
                        <svg class="login-input-icon" width="14" height="14" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                            <polyline points="22,6 12,13 2,6" />
                        </svg>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                            placeholder="you@xyz.com" autocomplete="email" required
                            class="login-input @error('email') login-input-err @enderror">
                    </div>
                </div>

                <div class="login-field">
                    <label for="password" class="login-label">Password</label>
                    <div class="login-input-wrap">
                        <svg class="login-input-icon" width="14" height="14" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2" />
                            <path d="M7 11V7a5 5 0 0110 0v4" />
                        </svg>
                        <input type="password" id="password" name="password" placeholder="••••••••"
                            autocomplete="current-password" required class="login-input" id="passwordInput">
                        <button type="button" id="togglePwd" class="login-eye-btn" aria-label="Toggle password">
                            <svg id="eyeShow" width="14" height="14" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                            <svg id="eyeHide" class="login-hidden" width="14" height="14"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path
                                    d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19m-6.72-1.07a3 3 0 11-4.24-4.24" />
                                <line x1="1" y1="1" x2="23" y2="23" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="login-row">
                    <label class="login-remember">
                        <input type="checkbox" name="remember" id="remember" class="login-checkbox">
                        <span class="login-remember-text">Keep me signed in</span>
                    </label>
                </div>

                <button type="submit" class="login-btn" id="submitBtn">
                    <span id="btnText" class="login-btn-content">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="white"
                            stroke-width="2.5">
                            <path d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4M10 17l5-5-5-5M15 12H3"
                                stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        Sign in to Portal
                    </span>
                    <span id="btnLoading" class="login-btn-loading login-hidden">
                        <span class="login-spinner"></span>
                        Signing in…
                    </span>
                </button>
            </form>

            {{-- Divider --}}
            <div class="login-divider">
                <span class="login-divider-line"></span>
                <span class="login-divider-text">Demo quick access</span>
                <span class="login-divider-line"></span>
            </div>

            {{-- Quick login buttons --}}
            <div class="login-quick">
                @foreach ([['email' => 'admin@xyz.com', 'label' => 'Admin', 'color' => 'login-ql-admin'], ['email' => 'hr@xyz.com', 'label' => 'HR', 'color' => 'login-ql-hr'], ['email' => 'accounts@xyz.com', 'label' => 'Accounts', 'color' => 'login-ql-accounts'], ['email' => 'employee@xyz.com', 'label' => 'Employee', 'color' => 'login-ql-employee']] as $ql)
                    <button type="button" class="login-ql-btn" onclick="fillLogin('{{ $ql['email'] }}')">
                        <span class="login-ql-email">{{ $ql['email'] }}</span>
                        <span class="login-ql-badge {{ $ql['color'] }}">{{ $ql['label'] }}</span>
                    </button>
                @endforeach
            </div>

        </div>
    </div>

    <script>
        // Toggle password visibility
        const pwd = document.getElementById('password');
        const toggle = document.getElementById('togglePwd');
        const show = document.getElementById('eyeShow');
        const hide = document.getElementById('eyeHide');

        toggle.addEventListener('click', () => {
            const isPass = pwd.type === 'password';
            pwd.type = isPass ? 'text' : 'password';
            show.classList.toggle('login-hidden', isPass);
            hide.classList.toggle('login-hidden', !isPass);
        });

        // Quick fill
        function fillLogin(email) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = '';
            document.getElementById('password').focus();
        }

        // Loading state on submit
        document.getElementById('loginForm').addEventListener('submit', function() {
            document.getElementById('btnText').classList.add('login-hidden');
            document.getElementById('btnLoading').classList.remove('login-hidden');
            document.getElementById('submitBtn').disabled = true;
        });
    </script>

</body>

</html>
