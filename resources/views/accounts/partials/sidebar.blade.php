{{-- ── Main ─────────────────────────────────────────────────────────────────── --}}
<a href="{{ route('accounts.dashboard') }}"
    class="sidebar-link {{ request()->routeIs('accounts.dashboard') ? 'active' : '' }}">
    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round"
            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
    </svg>
    Dashboard
</a>

{{-- ── Section: FY 2026–27 ─────────────────────────────────────────────────── --}}
<p class="px-4 pt-5 pb-1.5 text-xs font-medium uppercase tracking-widest" style="color:#334155;">
    FY 2026–27
</p>

<div x-data="{ open: {{ request()->routeIs('accounts.quarter1*') ? 'true' : 'false' }} }">

    <!-- Parent -->
    <button @click="open = !open"
        class="sidebar-link w-full flex items-center justify-between
        {{ request()->routeIs('accounts.target*') ? 'active' : '' }}">

        <div class="flex items-center gap-2">
            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10" />
                <circle cx="12" cy="12" r="6" />
                <circle cx="12" cy="12" r="2" />
            </svg>
            <span>Target FY26–27</span>
        </div>

        <!-- Arrow -->
        <svg :class="open ? 'rotate-180' : ''" class="w-4 h-4 transition-transform duration-300" fill="none"
            viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-width="2" d="M19 9l-7 7-7-7" />
        </svg>
    </button>

    <!-- Dropdown -->
    <div x-show="open" x-transition class="ml-6 mt-2 space-y-1">

        <a href="{{ route('accounts.quarter1') }}"
            class="flex items-center gap-2 px-3 py-2 rounded-md text-sm transition-all
            {{ request()->routeIs('accounts.quarter1') ? 'bg-indigo-500 text-white' : 'text-slate-400 hover:bg-slate-700 hover:text-white' }}">

            <!-- SVG Icon -->
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 3v18h18M9 17V9m4 8V5m4 12v-6" />
            </svg>

            <span>Q1</span>
        </a>

    </div>

</div>
<a href="{{ route('accounts.kpi_sheet') }}"
    class="sidebar-link {{ request()->routeIs('accounts.kpi_sheet') ? 'active' : '' }}">
    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round"
            d="M9 17v-2m3 2v-4m3 4v-6M4 20h16a1 1 0 001-1V5a1 1 0 00-1-1H4a1 1 0 00-1 1v14a1 1 0 001 1z" />
    </svg>
    KPI Sheet
</a>

<a href="{{ route('accounts.kpi_doc') }}"
    class="sidebar-link {{ request()->routeIs('accounts.kpi_doc') ? 'active' : '' }}">
    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round"
            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414A1 1 0 0119 9.414V19a2 2 0 01-2 2z" />
    </svg>
    KPI Supporting Doc
</a>

<a href="{{ route('accounts.checklist') }}"
    class="sidebar-link {{ request()->routeIs('accounts.checklist') ? 'active' : '' }}">
    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round"
            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
    </svg>
    Checklist
</a>

{{-- ── Section: Actions ─────────────────────────────────────────────────────── --}}
<p class="px-4 pt-5 pb-1.5 text-xs font-medium uppercase tracking-widest" style="color:#334155;">
    Actions
</p>
