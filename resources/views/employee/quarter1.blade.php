@extends('layouts.app')

@section('title', 'Target FY26–27')
@section('page-title', 'Target FY26–27')
@section('page-subtitle', 'Projected Quarterwise NSR Target Plan')

@section('sidebar-links')
    @include('employee.partials.sidebar')
@endsection


@section('content')

    @php
        // Client total rows (is_total=1), fallback to first row per client
        $clientTotalRows = $quarter1->where('is_total', 1);
        if ($clientTotalRows->isEmpty()) {
            $clientTotalRows = $quarter1->groupBy('client_id')->map(fn($g) => $g->sortBy('id')->first())->values();
        }

        $totalAprP = $clientTotalRows->sum('apr_projected');

        // 🔥 FIX (IMPORTANT)
        $totalAprA = $clientTotalRows->sum('client_apr_actual');

        $totalMayP = $clientTotalRows->sum('may_projected');
        $totalMayA = $clientTotalRows->sum('client_may_actual'); // 🔥 FIX

        $totalJunP = $clientTotalRows->sum('jun_projected');
        $totalJunA = $clientTotalRows->sum('client_jun_actual'); // 🔥 FIX

        // 🔥 FIX YTD (client se)
        $totalYTD =
            $clientTotalRows->sum('client_apr_actual') +
            $clientTotalRows->sum('client_may_actual') +
            $clientTotalRows->sum('client_jun_actual');

    @endphp
    {{-- ── Summary Cards ────────────────────────────────────────────────────────── --}}
    {{-- ── Summary Cards ────────────────────────────────────────────────────────── --}}


    {{-- ── Main Table Card ──────────────────────────────────────────────────────── --}}
    <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden"
        style="box-shadow:0 1px 3px rgba(0,0,0,.08),0 8px 24px rgba(0,0,0,.04);">

        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
            <div>
                <h3 class="font-bold text-slate-900" style="font-family:'Sora',sans-serif;">
                    Quarterwise NSR Target — FY 2026–27
                </h3>
                <p class="text-xs  mt-0.5">
                    Updated by: <span class="text-slate-600 font-medium">Rajesh Sir</span>
                    &nbsp;·&nbsp; Refreshes every 15 days
                </p>
            </div>
            <span class="hidden md:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-medium"
                style="background:#eff6ff;color:#1d4ed8;">
                <span class="w-2 h-2 rounded-full" style="background:#1d4ed8;"></span>
                Q1: Apr–Jun 2026
            </span>
        </div>

        <div class="flex items-center gap-4 px-6 py-2.5 border-b border-slate-100 overflow-x-auto"
            style="background:#fafafa;">
            <span class="text-xs text-slate-500 whitespace-nowrap">Legend:</span>
            <span class="flex items-center gap-1.5 text-xs text-slate-600 whitespace-nowrap">
                <span class="w-3 h-3 rounded" style="background:#f0f4ff;border:1px solid #c7d2fe;"></span>Projected
            </span>
            <span class="flex items-center gap-1.5 text-xs text-slate-600 whitespace-nowrap">
                <span class="w-3 h-3 rounded" style="background:#fef2f2;border:1px solid #fecaca;"></span>Actuals
            </span>
            <span class="flex items-center gap-1.5 text-xs text-slate-600 whitespace-nowrap">
                <span class="w-3 h-3 rounded" style="background:#f0fdf4;border:1px solid #bbf7d0;"></span>YTD
            </span>
            <span class="flex items-center gap-1.5 text-xs font-medium text-slate-700 whitespace-nowrap ml-auto">
                <span class="w-3 h-3 rounded" style="background:#f8fafc;border:1px solid #cbd5e1;"></span>Client Total Row
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm" id="targetTable">
                <thead style="background:#f8fafc;border-bottom:2px solid #e2e8f0;">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider
                                       sticky left-0 z-10 border-r border-slate-200 min-w-[200px]"
                            style="background:#f8fafc;">
                            Client · Category
                        </th>
                        {{-- April --}}
                        <th class="px-4 py-3 text-right text-xs font-semibold  min-w-[110px]" style="background:#f9fafb;">
                            April Target
                        </th>
                        <th class="px-4 py-3 text-center text-xs font-semibold text-red-500 min-w-[130px]"
                            style="background:#fff5f5;border:1px solid #fecaca;">
                            ✏ April Actual
                        </th>
                        {{-- May --}}
                        <th class="px-4 py-3 text-right text-xs font-semibold  min-w-[110px]" style="background:#f9fafb;">
                            May Target
                        </th>
                        <th class="px-4 py-3 text-center text-xs font-semibold text-red-500 min-w-[130px]"
                            style="background:#fff5f5;border:1px solid #fecaca;">
                            ✏ May Actual
                        </th>
                        {{-- Jun --}}
                        <th class="px-4 py-3 text-right text-xs font-semibold  min-w-[110px]" style="background:#f9fafb;">
                            June Target
                        </th>
                        <th class="px-4 py-3 text-center text-xs font-semibold text-red-500 min-w-[130px]"
                            style="background:#fff5f5;border:1px solid #fecaca;">
                            ✏ June Actual
                        </th>
                        {{-- Totals --}}
                        <th class="px-4 py-3 text-right text-xs font-semibold text-indigo-600 min-w-[130px]"
                            style="background:#eff6ff;border:1px solid #c7d2fe;">
                            Total Q1 Target
                        </th>
                        <th class="px-4 py-3 text-right text-xs font-semibold text-green-600 min-w-[130px]"
                            style="background:#f0fdf4;border:1px solid #bbf7d0;">
                            Total Q1 Actual
                        </th>
                        <th class="px-4 py-3 text-center text-xs font-semibold text-green-600 min-w-[100px]"
                            style="background:#f0fdf4;border:1px solid #bbf7d0;">
                            YTD %
                        </th>
                    </tr>
                </thead>

                <tbody>
                    @php
                        $grouped = $quarter1->groupBy('client_id');
                    @endphp

                    @forelse($grouped as $clientId => $rows)
                        @php
                            $clientRow = $rows->firstWhere('is_total', 1) ?? $rows->first();

                            if ($clientRow instanceof \Illuminate\Support\Collection) {
                                $clientRow = $clientRow->first();
                            }

                            if (!$clientRow) {
                                continue;
                            }

                            $clientIdSafe = $clientRow->id ?? 0;

                            // TARGETS
                            $apr_p = $clientRow->apr_projected ?? 0;
                            $may_p = $clientRow->may_projected ?? 0;
                            $jun_p = $clientRow->jun_projected ?? 0;

                            // ACTUALS (Accounts wala exact data)
                            $apr_a = $clientRow->client_apr_actual ?? 0;
                            $may_a = $clientRow->client_may_actual ?? 0;
                            $jun_a = $clientRow->client_jun_actual ?? 0;

                            // YTD
                            $ytd = $apr_a + $may_a + $jun_a;

                            // 🔥 FINAL % FIX (Q1 based)
                            $totalTarget = $apr_p + $may_p + $jun_p;
                            $totalActual = $apr_a + $may_a + $jun_a;

                            $achiev = $totalTarget > 0 ? round(($totalActual / $totalTarget) * 100) : 0;

                            // CATEGORY ROWS
                            $categoryRows = $rows->filter(
                                fn($r) => is_object($r) && isset($r->id) && $r->id != $clientIdSafe,
                            );

                            $clientName = $clientRow->client->name ?? '—';
                            $initials = strtoupper(substr($clientName, 0, 2));
                        @endphp
                        {{-- CLIENT TOTAL ROW (Bold) --}}
                        <tr style="background:#f8fafc;border-top:2px solid #e2e8f0;border-bottom:1px solid #e2e8f0;">
                            <td class="px-5 py-3 sticky left-0 z-10 border-r border-slate-200" style="background:#f8fafc;">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg flex items-center justify-center text-white text-xs font-bold shrink-0"
                                        style="background:linear-gradient(135deg,#6366f1,#8b5cf6);font-family:'Sora',sans-serif;">
                                        {{ $initials }}
                                    </div>
                                    <span class="font-bold text-slate-900 text-sm">{{ $clientName }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-right font-bold text-slate-900 text-sm"
                                style="background:#eff6ff;border-left:2px solid #c7d2fe;">
                                ₹{{ number_format($apr_p) }} {{-- April Target --}}
                            </td>

                            <td class="px-4 py-3 text-right font-semibold text-sm"
                                style="background:#fff5f5;color:#dc2626;">
                                ₹{{ number_format($apr_a) }}
                            </td>
                            <td class="px-4 py-3 text-right font-semibold text-slate-700 text-sm"
                                style="background:#f5f7ff;">
                                ₹{{ number_format($may_p) }}
                            </td>
                            <td class="px-4 py-3 text-right font-semibold text-sm"
                                style="background:#fff5f5;color:#dc2626;">
                                ₹{{ number_format($may_a) }}
                            </td>
                            <td class="px-4 py-3 text-right font-semibold text-slate-700 text-sm"
                                style="background:#f5f7ff;">
                                ₹{{ number_format($jun_p) }}
                            </td>
                            <td class="px-4 py-3 text-right font-semibold text-sm"
                                style="background:#fff5f5;color:#dc2626;">
                                ₹{{ number_format($jun_a) }}
                            </td>
                            <td class="px-4 py-2.5 text-right text-xs font-semibold">
                                ₹{{ number_format(($apr_p ?? 0) + ($may_p ?? 0) + ($jun_p ?? 0)) }}
                            </td>

                            <td class="px-4 py-3 text-right" style="background:#f0fdf4;border-right:2px solid #bbf7d0;">
                                <div class="flex flex-col items-end gap-1">
                                    <span class="font-bold text-slate-900 text-sm">
                                        ₹{{ number_format(
                                            ($clientRow->client_apr_actual ?? 0) + ($clientRow->client_may_actual ?? 0) + ($clientRow->client_jun_actual ?? 0),
                                        ) }}
                                    </span>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-center" style="background:#f0fdf4;border-right:2px solid #bbf7d0;">
                                <div class="flex justify-center items-center h-full">
                                    <span
                                        class="inline-flex items-center justify-center px-2 py-0.5 rounded text-xs font-semibold
                            {{ $achiev >= 80 ? 'bg-green-100 text-green-700' : ($achiev >= 50 ? 'bg-amber-100 text-amber-700' : 'bg-red-100 text-red-600') }}">
                                        {{ $achiev }}%
                                    </span>
                                </div>
                            </td>
                        </tr>

                        {{-- CATEGORY ROWS — shown for reference, NOT in grand total --}}
                        @foreach ($categoryRows as $row)
                            @php
                                // 🔥 CATEGORY % CALCULATION (NEW)
                                $rowTarget =
                                    ($row->apr_projected ?? 0) +
                                    ($row->may_projected ?? 0) +
                                    ($row->jun_projected ?? 0);
                                $rowActual =
                                    ($row->apr_actual ?? 0) + ($row->may_actual ?? 0) + ($row->jun_actual ?? 0);

                                $rowAchiev = $rowTarget > 0 ? round(($rowActual / $rowTarget) * 100) : 0;
                            @endphp
                            <tr class="border-b border-slate-50 hover:bg-indigo-50/20 transition-colors">
                                <td class="pl-16 pr-4 py-2.5 sticky left-0 z-10 border-r border-slate-100 bg-white">
                                    <div class="flex items-center gap-2">
                                        <span class="w-1.5 h-1.5 rounded-full bg-indigo-300 shrink-0"></span>
                                        <span class="text-slate-500 text-xs">{{ $row->category->name ?? '—' }}</span>
                                    </div>
                                </td>


                                <td class="px-4 py-2.5 text-right text-slate-600 text-xs" style="background:#fafbff;">
                                    ₹{{ number_format($row->apr_projected) }}
                                </td>
                                <td class="px-4 py-2.5 text-right text-xs font-medium"
                                    style="background:#fffafa;color:#dc2626;">
                                    ₹{{ number_format($row->apr_actual ?? 0) }}
                                </td>
                                <td class="px-4 py-2.5 text-right text-slate-600 text-xs" style="background:#fafbff;">
                                    ₹{{ number_format($row->may_projected) }}
                                </td>
                                <td class="px-4 py-2.5 text-right text-xs font-medium"
                                    style="background:#fffafa;color:#dc2626;">
                                    ₹{{ number_format($row->may_actual ?? 0) }}
                                </td>
                                <td class="px-4 py-2.5 text-right text-slate-600 text-xs" style="background:#fafbff;">
                                    ₹{{ number_format($row->jun_projected) }}
                                </td>
                                <td class="px-4 py-2.5 text-right text-xs font-medium"
                                    style="background:#fffafa;color:#dc2626;">
                                    ₹{{ number_format($row->jun_actual ?? 0) }}
                                </td>
                                <td class="px-4 py-2.5 text-right text-xs font-semibold">
                                    ₹{{ number_format(($row->apr_projected ?? 0) + ($row->may_projected ?? 0) + ($row->jun_projected ?? 0)) }}
                                </td>
                                <td class="px-4 py-2.5 text-right"
                                    style="background:#f7fef9;border-right:2px solid #bbf7d0;">
                                    <span class="font-semibold text-slate-700 text-xs">
                                        ₹{{ number_format(($row->apr_actual ?? 0) + ($row->may_actual ?? 0) + ($row->jun_actual ?? 0)) }}
                                    </span>
                                </td>

                                <td class="px-4 py-2.5 text-center" style="background:#f0fdf4;">
                                    <span
                                        class="inline-flex items-center justify-center px-2 py-0.5 rounded text-xs font-semibold
                                        {{ $rowAchiev >= 80
                                            ? 'bg-green-100 text-green-700'
                                            : ($rowAchiev >= 50
                                                ? 'bg-amber-100 text-amber-700'
                                                : 'bg-red-100 text-red-600') }}">
                                        {{ $rowAchiev }}%
                                    </span>
                                </td>
                            </tr>
                        @endforeach

                    @empty
                        <tr>
                            <td colspan="9" class="px-6 py-20 text-center">
                                <div class="flex flex-col items-center gap-3">
                                    <div class="w-14 h-14 rounded-2xl flex items-center justify-center"
                                        style="background:#ede9fe;">
                                        <svg class="w-7 h-7" style="color:#7c3aed;" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor" stroke-width="1.5">
                                            <circle cx="12" cy="12" r="10" />
                                            <circle cx="12" cy="12" r="6" />
                                            <circle cx="12" cy="12" r="2" />
                                        </svg>
                                    </div>
                                    <p class="text-slate-500 text-sm font-medium">No target data available yet.</p>
                                    <p class=" text-xs">Data will appear here once added by admin.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-3 border-t border-slate-100 flex items-center justify-between flex-wrap gap-2"
            style="background:#fafafa;">
            <p class="text-xs ">
                All values in <strong class="text-slate-600">INR (₹)</strong> &nbsp;·&nbsp;
                Actuals in <span class="text-red-500 font-medium">red</span> &nbsp;·&nbsp;
                YTD in <span class="text-green-600 font-medium">green</span>
            </p>
            <p class="text-xs ">
                Q1: Apr–Jun
            </p>
        </div>
    </div>

@endsection
