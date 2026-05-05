@extends('layouts.app')

@section('title', 'Quarter1')
@section('page-title', 'Quarter1')
@section('page-subtitle', 'Manage projected & actual quarter1 — FY 2026–27')

@section('header-actions')
    <a href="{{ route('admin.quarter1.create') }}" class="btn-primary">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
        </svg>
        Add Quarter1
    </a>
@endsection

@section('sidebar-links')
    @include('admin.partials.sidebar')
@endsection

@section('content')

    {{-- ── Stat Cards ───────────────────────────────────────────────────────────── --}}
    @php
        $firstRowIds = \App\Models\Quarter1::groupBy('client_id')->selectRaw('MIN(id) as first_id')->pluck('first_id');

        $clientRows = \App\Models\Quarter1::whereIn('id', $firstRowIds)->get();

        $sumQ1 = $clientRows->sum('q1_projected');
        $sumAprP = $clientRows->sum('apr_projected');
        $sumAprA = $clientRows->sum('apr_actual');
        $sumMayP = $clientRows->sum('may_projected');
        $sumMayA = $clientRows->sum('may_actual');
        $sumJunP = $clientRows->sum('jun_projected');
        $sumJunA = $clientRows->sum('jun_actual');

        // ✅ YTD = ALL rows ka actual sum (not just first row)
        $sumYTD =
            \App\Models\Quarter1::sum('apr_actual') +
            \App\Models\Quarter1::sum('may_actual') +
            \App\Models\Quarter1::sum('jun_actual');

        $aprAchiev = $sumAprP > 0 ? round(($sumAprA / $sumAprP) * 100) : 0;
    @endphp

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">

        <div class="stat-card">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0" style="background:#ede9fe;">
                <svg class="w-5 h-5" style="color:#7c3aed;" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
            </div>
            <div>
                <p class="text-2xl font-bold text-slate-900" style="font-family:'Sora',sans-serif;">{{ $total }}</p>
                <p class="text-xs text-slate-400 mt-0.5">Total Rows</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0" style="background:#dcfce7;">
                <svg class="w-5 h-5" style="color:#16a34a;" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div>
                <p class="text-2xl font-bold text-slate-900" style="font-family:'Sora',sans-serif;">
                    ₹{{ number_format($sumQ1) }}
                </p>
                <p class="text-xs text-slate-400 mt-0.5">Q1 NSR Projected</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0" style="background:#fef3c7;">
                <svg class="w-5 h-5" style="color:#d97706;" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                </svg>
            </div>
            <div>
                <p class="text-2xl font-bold text-slate-900" style="font-family:'Sora',sans-serif;">
                    ₹{{ number_format($sumYTD) }}
                </p>
                <p class="text-xs text-slate-400 mt-0.5">YTD Actuals</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0"
                style="background:{{ $aprAchiev >= 80 ? '#dcfce7' : ($aprAchiev >= 50 ? '#fef3c7' : '#fee2e2') }};">
                <svg class="w-5 h-5"
                    style="color:{{ $aprAchiev >= 80 ? '#16a34a' : ($aprAchiev >= 50 ? '#d97706' : '#dc2626') }};"
                    fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div>
                <p class="text-2xl font-bold text-slate-900" style="font-family:'Sora',sans-serif;">
                    {{ $aprAchiev }}%
                </p>
                <p class="text-xs text-slate-400 mt-0.5">Apr Achievement</p>
            </div>
        </div>

    </div>

    {{-- ── Search ───────────────────────────────────────────────────────────────── --}}
    <div class="card mb-6">
        <form method="GET" action="{{ route('admin.quarter1.index') }}" class="flex gap-3">
            <div class="flex-1">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by client name…"
                    class="input">
            </div>
            <button type="submit" class="btn-primary px-6">Search</button>
            @if (request('search'))
                <a href="{{ route('admin.quarter1.index') }}" class="btn-secondary">Clear</a>
            @endif
        </form>
    </div>

    {{-- ── Table ────────────────────────────────────────────────────────────────── --}}
    <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden"
        style="box-shadow:0 1px 3px rgba(0,0,0,.08),0 8px 24px rgba(0,0,0,.04);">

        {{-- Table header --}}
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
            <h3 class="font-bold text-slate-900" style="font-family:'Sora',sans-serif;">
                Quarter1 Records
            </h3>
            <div class="flex items-center gap-3 text-xs text-slate-400">
                <span class="flex items-center gap-1">
                    <span class="w-2 h-2 rounded-full bg-green-400"></span> Actuals
                </span>
                <span class="flex items-center gap-1">
                    <span class="w-2 h-2 rounded-full bg-red-400"></span> Zero / Pending
                </span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead style="background:#f8fafc;border-bottom:1px solid #e2e8f0;">
                    <tr>
                        <th class="table-head text-left sticky left-0 z-10 border-r border-slate-100 min-w-[160px]"
                            style="background:#f8fafc;">
                            Client
                        </th>
                        <th class="table-head text-left min-w-[130px]">Employee</th>
                        <th class="table-head text-left min-w-[120px]">Category</th>
                        <th class="table-head text-right min-w-[110px]" style="background:#eff6ff;">Q1 NSR</th>
                        <th class="table-head text-right min-w-[130px]" style="background:#f5f7ff;">
                            Apr '26<br><span class="font-normal normal-case text-slate-400">Proj / Actual</span>
                        </th>
                        <th class="table-head text-right min-w-[130px]" style="background:#f5f7ff;">
                            May '26<br><span class="font-normal normal-case text-slate-400">Proj / Actual</span>
                        </th>
                        <th class="table-head text-right min-w-[130px]" style="background:#f5f7ff;">
                            Jun '26<br><span class="font-normal normal-case text-slate-400">Proj / Actual</span>
                        </th>
                        <th class="table-head text-center min-w-[100px]">Status</th>
                        <th class="table-head text-right min-w-[80px]">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-50">
                    @forelse($quarter1 as $row)
                        <tr class="hover:bg-slate-50/50 transition-colors">

                            {{-- Client --}}
                            <td class="table-cell sticky left-0 z-10 bg-white border-r border-slate-100">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-lg flex items-center justify-center text-white text-xs font-bold shrink-0"
                                        style="background:linear-gradient(135deg,#6366f1,#8b5cf6);font-family:'Sora',sans-serif;">
                                        {{ strtoupper(substr($row->client->name ?? 'NA', 0, 2)) }}
                                    </div>
                                    <span
                                        class="font-medium text-slate-900 text-xs">{{ $row->client->name ?? '—' }}</span>
                                </div>
                            </td>

                            {{-- Employee --}}
                            <td class="table-cell">
                                @if ($row->user)
                                    <div class="flex items-center gap-1.5">
                                        <div class="w-5 h-5 rounded-md flex items-center justify-center text-white text-xs font-bold shrink-0"
                                            style="background:#0ea5e9;">
                                            {{ strtoupper(substr($row->user->name, 0, 1)) }}
                                        </div>
                                        <span class="text-sky-600 text-xs font-medium">{{ $row->user->name }}</span>
                                    </div>
                                @else
                                    <span class="text-xs text-slate-300">Not Assigned</span>
                                @endif
                            </td>

                            {{-- Category --}}
                            <td class="table-cell">
                                @if ($row->category)
                                    <span
                                        class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-violet-100 text-violet-700">
                                        {{ $row->category->name }}
                                    </span>
                                @else
                                    <span class="text-xs text-slate-300">—</span>
                                @endif
                            </td>

                            {{-- Q1 --}}
                            <td class="table-cell text-right font-semibold text-slate-700 text-xs"
                                style="background:#fafbff;">
                                ₹{{ number_format($row->q1_projected) }}
                            </td>

                            {{-- Apr --}}
                            <td class="table-cell text-right" style="background:#fafbff;">
                                <div class="text-xs text-slate-600">₹{{ number_format($row->apr_projected) }}</div>
                                <div
                                    class="text-xs font-semibold mt-0.5
                                {{ $row->apr_actual > 0 ? 'text-green-600' : 'text-red-500' }}">
                                    ₹{{ number_format($row->apr_actual) }}
                                </div>
                            </td>

                            {{-- May --}}
                            <td class="table-cell text-right" style="background:#fafbff;">
                                <div class="text-xs text-slate-600">₹{{ number_format($row->may_projected) }}</div>
                                <div
                                    class="text-xs font-semibold mt-0.5
                                {{ $row->may_actual > 0 ? 'text-green-600' : 'text-red-500' }}">
                                    ₹{{ number_format($row->may_actual) }}
                                </div>
                            </td>

                            {{-- Jun --}}
                            <td class="table-cell text-right" style="background:#fafbff;">
                                <div class="text-xs text-slate-600">₹{{ number_format($row->jun_projected) }}</div>
                                <div
                                    class="text-xs font-semibold mt-0.5
                                {{ $row->jun_actual > 0 ? 'text-green-600' : 'text-red-500' }}">
                                    ₹{{ number_format($row->jun_actual) }}
                                </div>
                            </td>

                            {{-- Status --}}
                            <td class="table-cell text-center">
                                <span
                                    class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold
                                {{ $row->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-600' }}">
                                    <span
                                        class="w-1.5 h-1.5 rounded-full mr-1.5
                                    {{ $row->status === 'active' ? 'bg-green-500' : 'bg-red-400' }}"></span>
                                    {{ ucfirst($row->status) }}
                                </span>
                            </td>

                            {{-- Actions --}}
                            <td class="table-cell text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('admin.quarter1.edit', $row) }}"
                                        class="btn-ghost py-1.5 px-3 text-xs">Edit</a>
                                    <form method="POST" action="{{ route('admin.quarter1.destroy', $row) }}"
                                        onsubmit="return confirm('Delete this quarter1 row?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn-danger py-1.5 px-3 text-xs">Del</button>
                                    </form>
                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-16 text-center">
                                <div class="flex flex-col items-center gap-3">
                                    <div class="w-14 h-14 rounded-2xl flex items-center justify-center bg-slate-100">
                                        <svg class="w-7 h-7 text-slate-300" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                        </svg>
                                    </div>
                                    <p class="text-slate-400 text-sm">No quarter1 data found.</p>
                                    <a href="{{ route('admin.quarter1.create') }}" class="btn-primary text-xs px-4 py-2">
                                        Add First Entry
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($quarter1->hasPages())
            <div class="px-6 py-4 border-t border-slate-100 flex items-center justify-between">
                <p class="text-xs text-slate-400">
                    Showing {{ $quarter1->firstItem() }}–{{ $quarter1->lastItem() }}
                    of {{ $quarter1->total() }} rows
                </p>
                {{ $quarter1->links() }}
            </div>
        @endif
    </div>

@endsection
