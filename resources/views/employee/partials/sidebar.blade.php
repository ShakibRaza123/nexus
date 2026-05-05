{{-- ── Main ─────────────────────────────────────────────────────────────────── --}}
<a href="{{ route('employee.dashboard') }}"
    class="sidebar-link {{ request()->routeIs('employee.dashboard') ? 'active' : '' }}">
    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round"
            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
    </svg>
    Dashboard
</a>

{{-- ── Section: My Work ─────────────────────────────────────────────────────── --}}
<p class="px-4 pt-5 pb-1.5 text-xs font-medium uppercase tracking-widest" style="color:#334155;">My Work</p>

<div x-data="{ open: {{ request()->routeIs('employee.quarter*') ? 'true' : 'false' }} }">

    <!-- Parent -->
    <button @click="open = !open"
        class="w-full flex items-center justify-between px-3 py-2 rounded-lg transition-all duration-200
        {{ request()->routeIs('employee.quarter*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-700' }}">

        <div class="flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
            </svg>
            <span class="font-medium">Target FY26–27</span>
        </div>

        <!-- Arrow -->
        <svg :class="open ? 'rotate-180' : ''" class="w-4 h-4 transition-transform duration-300" fill="none"
            viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-width="2" d="M19 9l-7 7-7-7" />
        </svg>
    </button>

    <!-- Dropdown -->
    <div x-show="open" x-transition class="mt-2 ml-4 border-l border-slate-600 pl-3 space-y-1">

        <a href="{{ route('employee.quarter1') }}"
            class="flex items-center gap-2 px-3 py-2 rounded-md text-sm transition-all
    {{ request()->routeIs('employee.quarter1') ? 'bg-indigo-500 text-white' : 'text-slate-400 hover:bg-slate-700 hover:text-white' }}">

            <!-- SVG Icon -->
            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>

            <!-- Text -->
            <span>Q1</span>

        </a>

        <!-- Future -->
        <!--
        <a href="#" class="block px-3 py-2 text-slate-400 hover:bg-slate-700 rounded-md">Q2</a>
        --> 

    </div>

</div>

<a href="{{ route('employee.checklist') }}"
    class="sidebar-link {{ request()->routeIs('employee.checklist') ? 'active' : '' }}">
    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round"
            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
    </svg>
    Checklist
</a>

<a href="{{ route('employee.kpi_doc') }}"
    class="sidebar-link {{ request()->routeIs('employee.kpi_doc') ? 'active' : '' }}">
    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round"
            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
    </svg>
    KPI Document
</a>

{{-- ── Section: Company ─────────────────────────────────────────────────────── --}}
<p class="px-4 pt-5 pb-1.5 text-xs font-medium uppercase tracking-widest" style="color:#334155;">Company</p>

<a href="{{ route('employee.kpi_sheet') }}"
    class="sidebar-link {{ request()->routeIs('employee.kpi_sheet') ? 'active' : '' }}">
    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round"
            d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
    </svg>
    KPI Sheet
    <span class="ml-auto text-xs font-semibold px-2 py-0.5 rounded-full"
        style="background:rgba(239,68,68,0.2);color:#fca5a5;">2</span>
</a>
