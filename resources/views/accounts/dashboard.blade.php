@extends('layouts.app')

@section('title', 'Accounts Dashboard')
@section('page-title', 'Accounts')
@section('page-subtitle', 'Finance & Accounts workspace — FY 2026–27')

@section('sidebar-links')
    @include('accounts.partials.sidebar')
@endsection

@section('content')

    <div class="space-y-6">

        {{-- ── Welcome Banner ──────────────────────────────────────────────────── --}}
        <div class="rounded-2xl p-6 flex items-center gap-5 text-white"
            style="background:linear-gradient(135deg,#f59e0b,#ea580c);">
            <div class="w-14 h-14 rounded-2xl flex items-center justify-center shrink-0"
                style="background:rgba(255,255,255,0.2);">
                <svg class="w-7 h-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div>
                <h2 class="font-bold text-xl leading-tight" style="font-family:'Sora',sans-serif;">
                    Welcome, {{ auth()->user()->name }}
                </h2>
                <p class="text-sm mt-0.5" style="color:rgba(255,255,255,0.8);">
                    Accounts · {{ date('l, d F Y') }}
                </p>
            </div>
        </div>

        {{-- ── FY 2026–27 Quick Access Cards ───────────────────────────────────── --}}
        <div>
            <h3 class="text-sm font-semibold text-slate-500 uppercase tracking-wider mb-4">FY 2026–27 — Quick Access</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

                {{-- 1. Target --}}
                <div class="card hover:shadow-lg transition-all duration-200 cursor-pointer group"
                    onclick="window.location='#target'">
                    <div class="flex flex-col gap-3">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background:#fef3c7;">
                            <svg class="w-5 h-5" style="color:#d97706;" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10" />
                                <circle cx="12" cy="12" r="6" />
                                <circle cx="12" cy="12" r="2" />
                            </svg>
                        </div>
                        <div>
                            <p class="font-semibold text-slate-900 text-sm group-hover:text-amber-600 transition-colors"
                                style="font-family:'Sora',sans-serif;">Target FY26–27</p>
                            <p class="text-xs text-slate-400 mt-0.5">Annual targets & goals</p>
                        </div>
                        <div class="flex items-center gap-1 text-xs font-medium" style="color:#d97706;">
                            View Target
                            <svg class="w-3 h-3 group-hover:translate-x-0.5 transition-transform" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                            </svg>
                        </div>
                    </div>
                </div>

                {{-- 2. KPI Sheet --}}
                <div class="card hover:shadow-lg transition-all duration-200 cursor-pointer group"
                    onclick="window.location='#kpi-sheet'">
                    <div class="flex flex-col gap-3">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background:#ede9fe;">
                            <svg class="w-5 h-5" style="color:#7c3aed;" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 17v-2m3 2v-4m3 4v-6M4 20h16a1 1 0 001-1V5a1 1 0 00-1-1H4a1 1 0 00-1 1v14a1 1 0 001 1z" />
                            </svg>
                        </div>
                        <div>
                            <p class="font-semibold text-slate-900 text-sm group-hover:text-violet-600 transition-colors"
                                style="font-family:'Sora',sans-serif;">KPI Sheet</p>
                            <p class="text-xs text-slate-400 mt-0.5">Key performance indicators</p>
                        </div>
                        <div class="flex items-center gap-1 text-xs font-medium" style="color:#7c3aed;">
                            Open Sheet
                            <svg class="w-3 h-3 group-hover:translate-x-0.5 transition-transform" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                            </svg>
                        </div>
                    </div>
                </div>

                {{-- 3. KPI Supporting Doc --}}
                <div class="card hover:shadow-lg transition-all duration-200 cursor-pointer group"
                    onclick="window.location='#kpi-doc'">
                    <div class="flex flex-col gap-3">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background:#dbeafe;">
                            <svg class="w-5 h-5" style="color:#1d4ed8;" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414A1 1 0 0119 9.414V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <div>
                            <p class="font-semibold text-slate-900 text-sm group-hover:text-blue-700 transition-colors"
                                style="font-family:'Sora',sans-serif;">KPI Supporting Doc</p>
                            <p class="text-xs text-slate-400 mt-0.5">Reference & methodology</p>
                        </div>
                        <div class="flex items-center gap-1 text-xs font-medium" style="color:#1d4ed8;">
                            View Doc
                            <svg class="w-3 h-3 group-hover:translate-x-0.5 transition-transform" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                            </svg>
                        </div>
                    </div>
                </div>

                {{-- 4. Checklist --}}
                <div class="card hover:shadow-lg transition-all duration-200 cursor-pointer group"
                    onclick="window.location='#checklist'">
                    <div class="flex flex-col gap-3">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background:#dcfce7;">
                            <svg class="w-5 h-5" style="color:#16a34a;" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                            </svg>
                        </div>
                        <div>
                            <p class="font-semibold text-slate-900 text-sm group-hover:text-green-700 transition-colors"
                                style="font-family:'Sora',sans-serif;">Checklist</p>
                            <p class="text-xs text-slate-400 mt-0.5">Tasks & compliance items</p>
                        </div>
                        <div class="flex items-center gap-1 text-xs font-medium" style="color:#16a34a;">
                            Open List
                            <svg class="w-3 h-3 group-hover:translate-x-0.5 transition-transform" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                            </svg>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        {{-- ── Bottom row: Invoices + Expenses + Reports ────────────────────────── --}}
        <div>
            <h3 class="text-sm font-semibold text-slate-500 uppercase tracking-wider mb-4">Finance Tools</h3>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

                @foreach ([['title' => 'Invoices', 'desc' => 'Manage outgoing and incoming invoices', 'bg' => '#fef3c7', 'color' => '#d97706', 'icon' => 'M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z'], ['title' => 'Expenses', 'desc' => 'Track and approve expense claims', 'bg' => '#ffe4e6', 'color' => '#e11d48', 'icon' => 'M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z'], ['title' => 'Reports', 'desc' => 'Monthly and quarterly financial reports', 'bg' => '#ede9fe', 'color' => '#7c3aed', 'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z']] as $item)
                    <div class="card hover:shadow-md transition-shadow cursor-pointer">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0"
                                style="background:{{ $item['bg'] }};">
                                <svg class="w-4 h-4" style="color:{{ $item['color'] }};" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}" />
                                </svg>
                            </div>
                            <div>
                                <p class="font-semibold text-slate-900 text-sm">{{ $item['title'] }}</p>
                                <p class="text-xs text-slate-400 mt-0.5">{{ $item['desc'] }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach

            </div>
        </div>

    </div>

@endsection
