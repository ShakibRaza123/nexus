<a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round"
            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
    </svg>
    Dashboard
</a>

{{-- ── Management ───────────────────────────────────────────────────────────── --}}
<p class="px-4 pt-5 pb-1.5 text-xs font-medium uppercase tracking-widest" style="color:#334155;">Management</p>

<a href="{{ route('admin.users') }}" class="sidebar-link {{ request()->routeIs('admin.users*') ? 'active' : '' }}">
    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round"
            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
    </svg>
    Manage Users
</a>

<a href="{{ route('admin.clients.index') }}"
    class="sidebar-link {{ request()->routeIs('admin.clients*') ? 'active' : '' }}">
    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round"
            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
    </svg>
    Clients
    @php
        try {
            $cc = \App\Models\Client::count();
        } catch (\Exception $e) {
            $cc = 0;
        }
    @endphp
    @if ($cc > 0)
        <span class="ml-auto text-xs font-semibold px-2 py-0.5 rounded-full"
            style="background:rgba(99,102,241,0.25);color:#a5b4fc;">{{ $cc }}</span>
    @endif
</a>

<a href="{{ route('admin.categories.index') }}"
    class="sidebar-link {{ request()->routeIs('admin.categories*') ? 'active' : '' }}">
    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round"
            d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z" />
    </svg>
    Categories
    @php
        try {
            $catCount = \App\Models\Category::count();
        } catch (\Exception $e) {
            $catCount = 0;
        }
    @endphp
    @if ($catCount > 0)
        <span class="ml-auto text-xs font-semibold px-2 py-0.5 rounded-full"
            style="background:rgba(124,58,237,0.2);color:#c4b5fd;">{{ $catCount }}</span>
    @endif
</a>

{{-- ── Finance ───────────────────────────────────────────────────────────────── --}}
<p class="px-4 pt-5 pb-1.5 text-xs font-medium uppercase tracking-widest" style="color:#334155;">Finance</p>

<a href="{{ route('admin.quarter1.index') }}"
    class="sidebar-link {{ request()->routeIs('admin.quarter1*') ? 'active' : '' }}">
    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round"
            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
    </svg>
    Quarter1
    @php
        try {
            $revCount = \App\Models\Quarter1::count();
        } catch (\Exception $e) {
            $revCount = 0;
        }
    @endphp
    @if ($revCount > 0)
        <span class="ml-auto text-xs font-semibold px-2 py-0.5 rounded-full"
            style="background:rgba(22,163,74,0.2);color:#86efac;">{{ $revCount }}</span>
    @endif
</a>

{{-- ── System ────────────────────────────────────────────────────────────────── --}}
<p class="px-4 pt-5 pb-1.5 text-xs font-medium uppercase tracking-widest" style="color:#334155;">System</p>

<a href="{{ route('admin.activity') }}"
    class="sidebar-link {{ request()->routeIs('admin.activity') ? 'active' : '' }}">
    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round"
            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
    </svg>
    Activity Log
</a>
