<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — Eggfirst</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Sora:wght@600;700;800&family=DM+Sans:wght@300;400;500&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-50">

    {{-- ══════════════════════════════════════════════════════════════
     SIGN OUT CONFIRMATION MODAL
══════════════════════════════════════════════════════════════ --}}
    <div id="signoutModal" class="so-overlay" style="display:none;">
        <div class="so-modal">
            <div class="so-icon-wrap">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
            </div>
            <h3 class="so-title">Sign out?</h3>
            <p class="so-desc">You'll be logged out of <strong>{{ auth()->user()->name ?? 'your account' }}</strong> and
                redirected to the login page.</p>
            <div class="so-actions">
                <button type="button" onclick="closeSignout()" class="so-btn-cancel">Cancel</button>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="so-btn-confirm">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        Yes, Sign Out
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════════════
     NOTIFICATION PANEL (slide-in from right)
══════════════════════════════════════════════════════════════ --}}
    <div id="notifBackdrop" onclick="closeNotif()"
        style="display:none;position:fixed;inset:0;z-index:40;background:rgba(0,0,0,0.2);"></div>

    <div id="notifPanel"
        style="display:none;position:fixed;top:0;right:0;width:360px;height:100vh;z-index:50;
            background:#fff;box-shadow:-8px 0 40px rgba(0,0,0,0.12);
            display:flex;flex-direction:column;transform:translateX(100%);
            transition:transform 0.25s ease;"
        id="notifPanel">

        {{-- Panel header --}}
        <div
            style="display:flex;align-items:center;justify-content:space-between;
                padding:1.25rem 1.5rem;border-bottom:1px solid #f1f5f9;">
            <div>
                <p style="font-family:'Sora',sans-serif;font-weight:700;font-size:1rem;color:#0f172a;">
                    Notifications
                </p>
                <p style="font-size:0.75rem;color:#94a3b8;margin-top:0.125rem;">
                    Your latest updates
                </p>
            </div>
            <button onclick="closeNotif()"
                style="width:32px;height:32px;border-radius:8px;border:none;background:#f8fafc;
                       cursor:pointer;display:flex;align-items:center;justify-content:center;color:#64748b;">
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        {{-- Notifications list --}}
        <div style="flex:1;overflow-y:auto;padding:1rem 1.5rem;display:flex;flex-direction:column;gap:0.75rem;">

            {{-- Unread notif --}}
            <div
                style="display:flex;gap:0.75rem;padding:0.875rem;border-radius:0.75rem;
                    background:#f0f4ff;border:1px solid #e0e7ff;">
                <div
                    style="width:36px;height:36px;border-radius:10px;background:#6366f1;
                        display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="white"
                        stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <div style="flex:1;min-width:0;">
                    <p style="font-size:0.8125rem;font-weight:600;color:#1e293b;">Leave Request Approved</p>
                    <p style="font-size:0.75rem;color:#64748b;margin-top:0.25rem;line-height:1.5;">
                        Your leave request for 24–25 April has been approved by HR.
                    </p>
                    <p style="font-size:0.6875rem;color:#94a3b8;margin-top:0.375rem;">2 hours ago</p>
                </div>
                <div style="width:8px;height:8px;border-radius:50%;background:#6366f1;flex-shrink:0;margin-top:4px;">
                </div>
            </div>

            {{-- Unread notif --}}
            <div
                style="display:flex;gap:0.75rem;padding:0.875rem;border-radius:0.75rem;
                    background:#f0fdf4;border:1px solid #dcfce7;">
                <div
                    style="width:36px;height:36px;border-radius:10px;background:#16a34a;
                        display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="white"
                        stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div style="flex:1;min-width:0;">
                    <p style="font-size:0.8125rem;font-weight:600;color:#1e293b;">Payslip Available</p>
                    <p style="font-size:0.75rem;color:#64748b;margin-top:0.25rem;line-height:1.5;">
                        Your payslip for March 2025 is now available for download.
                    </p>
                    <p style="font-size:0.6875rem;color:#94a3b8;margin-top:0.375rem;">Yesterday</p>
                </div>
                <div style="width:8px;height:8px;border-radius:50%;background:#16a34a;flex-shrink:0;margin-top:4px;">
                </div>
            </div>

            {{-- Read notif --}}
            <div
                style="display:flex;gap:0.75rem;padding:0.875rem;border-radius:0.75rem;
                    background:#f8fafc;border:1px solid #f1f5f9;">
                <div
                    style="width:36px;height:36px;border-radius:10px;background:#e2e8f0;
                        display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="#64748b"
                        stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
                    </svg>
                </div>
                <div style="flex:1;min-width:0;">
                    <p style="font-size:0.8125rem;font-weight:500;color:#475569;">Company Holiday Notice</p>
                    <p style="font-size:0.75rem;color:#94a3b8;margin-top:0.25rem;line-height:1.5;">
                        Office will remain closed on 1st May — Labour Day.
                    </p>
                    <p style="font-size:0.6875rem;color:#94a3b8;margin-top:0.375rem;">3 days ago</p>
                </div>
            </div>

            {{-- Read notif --}}
            <div
                style="display:flex;gap:0.75rem;padding:0.875rem;border-radius:0.75rem;
                    background:#f8fafc;border:1px solid #f1f5f9;">
                <div
                    style="width:36px;height:36px;border-radius:10px;background:#e2e8f0;
                        display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="#64748b"
                        stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </div>
                <div style="flex:1;min-width:0;">
                    <p style="font-size:0.8125rem;font-weight:500;color:#475569;">Profile Updated</p>
                    <p style="font-size:0.75rem;color:#94a3b8;margin-top:0.25rem;line-height:1.5;">
                        Your department was updated to GAM by admin.
                    </p>
                    <p style="font-size:0.6875rem;color:#94a3b8;margin-top:0.375rem;">5 days ago</p>
                </div>
            </div>

        </div>

        {{-- Panel footer --}}
        <div style="padding:1rem 1.5rem;border-top:1px solid #f1f5f9;">
            <button
                style="width:100%;padding:0.625rem;border-radius:0.75rem;border:1px solid #e2e8f0;
                       background:white;font-size:0.8125rem;color:#64748b;cursor:pointer;
                       font-family:'DM Sans',sans-serif;">
                Mark all as read
            </button>
        </div>
    </div>

    <div class="flex min-h-screen">

        {{-- ══════════════════════════════════════════════════════════════
         SIDEBAR
    ══════════════════════════════════════════════════════════════ --}}
        <aside class="w-64 flex flex-col fixed inset-y-0 left-0 z-30" style="background:#0f172a;">

            {{-- Logo --}}
            <div class="flex items-center gap-3 px-5 py-5" style="border-bottom:1px solid rgba(255,255,255,0.07);">
                <div class="shrink-0 flex items-center justify-center rounded-xl text-white font-bold text-sm"
                    style="width:36px;height:36px;background:linear-gradient(135deg,#6366f1,#8b5cf6);font-family:'Sora',sans-serif;">
                    E
                </div>
                <div>
                    <p class="text-white font-bold text-sm leading-none" style="font-family:'Sora',sans-serif;">
                        Eggfirst</p>
                    <p class="text-xs mt-0.5" style="color:#64748b;">Internal Portal</p>
                </div>
            </div>




            {{-- Navigation --}}
            <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-0.5">
                @yield('sidebar-links')
            </nav>

            {{-- Sign Out --}}
            <div class="px-3 pb-4 pt-3" style="border-top:1px solid rgba(255,255,255,0.07);">
                <button type="button" onclick="openSignout()"
                    class="flex items-center gap-3 w-full px-4 py-2.5 rounded-xl text-sm font-medium
                           transition-all duration-200 cursor-pointer border-0"
                    style="color:#94a3b8;background:transparent;"
                    onmouseover="this.style.background='rgba(239,68,68,0.1)';this.style.color='#fca5a5'"
                    onmouseout="this.style.background='transparent';this.style.color='#94a3b8'">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    Sign Out
                </button>
            </div>
        </aside>

        {{-- ══════════════════════════════════════════════════════════════
         MAIN CONTENT
    ══════════════════════════════════════════════════════════════ --}}
        <div class="flex-1 ml-64 flex flex-col min-h-screen">

            {{-- ── TOP BAR ──────────────────────────────────────────────── --}}
            <header
                class="h-16 bg-white border-b border-slate-100 flex items-center justify-between px-8 sticky top-0 z-20">

                {{-- Left: Page title --}}
                <div>
                    <h1 class="font-bold text-slate-900 text-lg leading-none" style="font-family:'Sora',sans-serif;">
                        @yield('page-title')
                    </h1>
                    <p class="text-slate-400 text-xs mt-0.5">@yield('page-subtitle')</p>
                </div>

                {{-- Right: Actions + Notification + Avatar --}}
                <div class="flex items-center gap-3">

                    {{-- Slot for page-specific buttons --}}
                    @yield('header-actions')

                    {{-- Notification Bell --}}
                    <button onclick="toggleNotif()" id="notifBtn"
                        class="relative flex items-center justify-center rounded-xl transition-all duration-200 border-0 cursor-pointer"
                        style="width:38px;height:38px;background:#f8fafc;border:1px solid #e2e8f0;"
                        onmouseover="this.style.background='#f1f5f9'" onmouseout="this.style.background='#f8fafc'">
                        <svg width="17" height="17" fill="none" viewBox="0 0 24 24" stroke="#64748b"
                            stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 00-9.33-4.993M9 17h6m-3 4a2 2 0 002-2H8a2 2 0 002 2z" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M6.343 6.343A6 6 0 006 9v5.158c0 .538-.214 1.055-.595 1.437L4 17h5" />
                        </svg>
                        {{-- Unread badge --}}
                        <span id="notifBadge"
                            style="position:absolute;top:6px;right:6px;width:8px;height:8px;
                                 border-radius:50%;background:#ef4444;border:2px solid white;"></span>
                    </button>

                    {{-- User avatar (quick profile) --}}
                    <a href="{{ route('profile.show') }}" class="no-underline">
                        <div class="flex items-center gap-2.5 px-3 py-1.5 rounded-xl transition-all duration-200 cursor-pointer"
                            style="background:#f8fafc;border:1px solid #e2e8f0;"
                            onmouseover="this.style.background='#f1f5f9'"
                            onmouseout="this.style.background='#f8fafc'">
                            <div class="w-6 h-6 rounded-lg flex items-center justify-center text-white text-xs font-bold shrink-0"
                                style="background:linear-gradient(135deg,#6366f1,#8b5cf6);font-family:'Sora',sans-serif;">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                            <span class="text-xs font-medium text-slate-700 max-w-[80px] truncate">
                                {{ auth()->user()->name }}
                            </span>
                        </div>
                    </a>
                </div>
            </header>

            {{-- Flash Messages --}}
            @if (session('success') || $errors->has('delete') || $errors->has('status'))
                <div class="px-8 pt-5 space-y-2">
                    @if (session('success'))
                        <div class="alert-success" id="flashSuccess">
                            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                            <span class="flex-1">{{ session('success') }}</span>
                            <button onclick="this.closest('#flashSuccess').remove()"
                                class="ml-auto shrink-0 opacity-50 hover:opacity-100 bg-transparent border-0 cursor-pointer text-green-700">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2.5">
                                    <line x1="18" y1="6" x2="6" y2="18" />
                                    <line x1="6" y1="6" x2="18" y2="18" />
                                </svg>
                            </button>
                        </div>
                    @endif
                    @if ($errors->has('delete') || $errors->has('status'))
                        <div class="alert-error">
                            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 9v2m0 4h.01M12 3a9 9 0 110 18A9 9 0 0112 3z" />
                            </svg>
                            {{ $errors->first('delete') ?: $errors->first('status') }}
                        </div>
                    @endif
                </div>
            @endif

            {{-- Page Content --}}
            <main class="flex-1 px-8 py-6">
                @yield('content')
            </main>

            {{-- Footer --}}
            <footer class="px-8 py-4 border-t border-slate-100">
                <p class="text-xs text-slate-400 text-center">
                    © {{ date('Y') }} Eggfirst Advertising & Design — Internal Use Only
                </p>
            </footer>
        </div>
    </div>

    {{-- ── Styles ─────────────────────────────────────────────────────────────── --}}
    <style>
        .so-overlay {
            position: fixed;
            inset: 0;
            z-index: 999;
            background: rgba(0, 0, 0, 0.55);
            display: flex;
            align-items: center;
            justify-content: center;
            animation: soFadeIn .15s ease;
        }

        @keyframes soFadeIn {
            from {
                opacity: 0
            }

            to {
                opacity: 1
            }
        }

        .so-modal {
            background: #fff;
            border-radius: 1.25rem;
            padding: 2rem;
            width: 100%;
            max-width: 360px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
            text-align: center;
            animation: soSlideUp .2s ease;
        }

        @keyframes soSlideUp {
            from {
                transform: translateY(12px);
                opacity: 0
            }

            to {
                transform: translateY(0);
                opacity: 1
            }
        }

        .so-icon-wrap {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: #fef2f2;
            color: #ef4444;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
        }

        .so-title {
            font-family: 'Sora', sans-serif;
            font-weight: 700;
            font-size: 1.125rem;
            color: #0f172a;
            margin-bottom: .375rem;
        }

        .so-desc {
            font-size: .8125rem;
            color: #64748b;
            line-height: 1.6;
            margin-bottom: 1.5rem;
        }

        .so-desc strong {
            color: #0f172a;
            font-weight: 600;
        }

        .so-actions {
            display: flex;
            gap: .75rem;
        }

        .so-btn-cancel {
            flex: 1;
            padding: .625rem 1rem;
            border-radius: .75rem;
            border: 1px solid #e2e8f0;
            background: #fff;
            font-size: .875rem;
            font-weight: 500;
            color: #64748b;
            cursor: pointer;
            transition: all .15s;
        }

        .so-btn-cancel:hover {
            background: #f8fafc;
        }

        .so-btn-confirm {
            flex: 1;
            padding: .625rem 1rem;
            border-radius: .75rem;
            border: none;
            background: #ef4444;
            font-size: .875rem;
            font-weight: 600;
            color: #fff;
            cursor: pointer;
            transition: all .15s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: .5rem;
        }

        .so-btn-confirm:hover {
            background: #dc2626;
        }
    </style>

    {{-- ── Scripts ────────────────────────────────────────────────────────────── --}}
    <script>
        // Sign out modal
        function openSignout() {
            document.getElementById('signoutModal').style.display = 'flex';
        }

        function closeSignout() {
            document.getElementById('signoutModal').style.display = 'none';
        }
        document.getElementById('signoutModal').addEventListener('click', function(e) {
            if (e.target === this) closeSignout();
        });

        // Notification panel
        let notifOpen = false;
        const panel = document.getElementById('notifPanel');
        const backdrop = document.getElementById('notifBackdrop');
        const badge = document.getElementById('notifBadge');

        function toggleNotif() {
            notifOpen = !notifOpen;
            if (notifOpen) {
                backdrop.style.display = 'block';
                panel.style.display = 'flex';
                setTimeout(() => panel.style.transform = 'translateX(0)', 10);
            } else {
                closeNotif();
            }
        }

        function closeNotif() {
            notifOpen = false;
            panel.style.transform = 'translateX(100%)';
            backdrop.style.display = 'none';
            setTimeout(() => {
                if (!notifOpen) panel.style.display = 'none';
            }, 250);
        }

        // Auto-dismiss success flash after 4s
        setTimeout(() => {
            const el = document.getElementById('flashSuccess');
            if (el) {
                el.style.transition = 'opacity .4s';
                el.style.opacity = '0';
                setTimeout(() => el.remove(), 400);
            }
        }, 4000);
    </script>

</body>

</html>
