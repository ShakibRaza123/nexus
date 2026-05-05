@extends('layouts.app')

@section('title', 'Quarte 1')
@section('page-title', 'Quarte 1')
@section('page-subtitle', 'Select an employee and update their monthly actuals')

@section('sidebar-links')
    @include('accounts.partials.sidebar')
@endsection

@section('content')

    {{-- ── Employee Selector ────────────────────────────────────────────────────── --}}
    <div class="card mb-6">
        <div class="flex items-center gap-3 mb-5 pb-4 border-b border-slate-100">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0" style="background:#fef3c7;">
                <svg class="w-5 h-5" style="color:#d97706;" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
            </div>
            <div>
                <p class="font-bold text-slate-900 text-sm" style="font-family:'Sora',sans-serif;">
                    Select Employee to Update Actuals
                </p>
                <p class="text-xs  mt-0.5">Choose an employee — their quarter1 table will load for editing</p>
            </div>
        </div>

        <form method="GET" action="{{ route('accounts.quarter1') }}" class="flex gap-3 flex-wrap">
            <div class="flex-1 min-w-[240px]">
                <label class="label">Employee</label>
                <select name="user_id" class="input" onchange="this.form.submit()">
                    <option value="">— Select employee —</option>
                    @foreach ($employees as $emp)
                        <option value="{{ $emp->id }}" @selected(request('user_id') == $emp->id)>
                            {{ $emp->name }}
                            @if ($emp->department)
                                — {{ $emp->department }}
                            @endif
                        </option>
                    @endforeach
                </select>
            </div>
            @if (request('user_id'))
                <div class="flex items-end">
                    <a href="{{ route('accounts.quarter1') }}" class="btn-secondary">Clear</a>
                </div>
            @endif
        </form>
    </div>

    {{-- ── Selected Employee Banner ─────────────────────────────────────────────── --}}
    @if ($selectedEmployee)
        <div class="flex items-center gap-4 mb-5 p-4 rounded-2xl border border-amber-100" style="background:#fffbeb;">
            <div class="w-12 h-12 rounded-xl flex items-center justify-center text-white font-bold shrink-0"
                style="background:linear-gradient(135deg,#f59e0b,#d97706);font-family:'Sora',sans-serif;">
                {{ strtoupper(substr($selectedEmployee->name, 0, 2)) }}
            </div>
            <div class="flex-1 min-w-0">
                <p class="font-bold text-slate-900" style="font-family:'Sora',sans-serif;">{{ $selectedEmployee->name }}</p>
                <p class="text-xs text-slate-500 mt-0.5">
                    {{ $selectedEmployee->department ?? 'No Department' }}
                    @if ($selectedEmployee->employee_id)
                        &nbsp;·&nbsp; {{ $selectedEmployee->employee_id }}
                    @endif
                </p>
            </div>
            <div class="text-right shrink-0">
                <p class="text-xs ">Quarter1 rows</p>
                <p class="text-2xl font-bold text-slate-900" style="font-family:'Sora',sans-serif;">{{ $quarter1->count() }}
                </p>
            </div>
        </div>
    @endif

    {{-- ── Main Update Form ─────────────────────────────────────────────────────── --}}
    @if ($selectedEmployee && $quarter1->isNotEmpty())

        <div class="flex items-center justify-between mb-3">
            <p class="text-xs ">
                <span class="font-medium text-slate-600">Tip:</span>
                Fill Actuals — Total & YTD% will auto-calculate.
            </p>
            @if ($quarter1->whereNotNull('updated_at')->isNotEmpty())
                <p class="text-xs ">
                    Last saved: <span
                        class="font-medium text-slate-600">{{ $quarter1->max('updated_at')?->diffForHumans() ?? '—' }}</span>
                </p>
            @endif
        </div>

        <form method="POST" action="{{ route('accounts.actuals.save') }}" id="actualsForm">
            @csrf
            <input type="hidden" name="user_id" value="{{ $selectedEmployee->id }}">

            <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden"
                style="box-shadow:0 1px 3px rgba(0,0,0,.08),0 8px 24px rgba(0,0,0,.04);">

                {{-- Header --}}
                <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
                    <div>
                        <h3 class="font-bold text-slate-900 text-sm" style="font-family:'Sora',sans-serif;">
                            Actuals Update — {{ $selectedEmployee->name }}
                        </h3>
                        <p class="text-xs  mt-0.5">FY 2026–27 · Q1 (Apr–Jun 2026)</p>
                    </div>
                    <button type="submit" class="btn-primary">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        Save Actuals
                    </button>
                </div>

                {{-- Legend --}}
                <div class="flex items-center gap-5 px-6 py-2.5 border-b border-slate-100 flex-wrap"
                    style="background:#fafafa;">
                    <span class="flex items-center gap-1.5 text-xs text-slate-500">
                        <span class="w-3 h-3 rounded border" style="background:#f9fafb;border-color:#e2e8f0;"></span>
                        Target (locked)
                    </span>
                    <span class="flex items-center gap-1.5 text-xs text-red-500 font-medium">
                        <span class="w-3 h-3 rounded border" style="background:#fff5f5;border-color:#fca5a5;"></span>
                        ✏ Actuals (editable)
                    </span>
                    <span class="flex items-center gap-1.5 text-xs text-green-600 font-medium">
                        <span class="w-3 h-3 rounded border" style="background:#f0fdf4;border-color:#86efac;"></span>
                        Auto-calculated
                    </span>
                </div>

                {{-- Table --}}
                <div class="overflow-x-auto">

                    <!-- 🔥 THIS IS MAIN FIX -->
                    <div style="max-height: 450px; overflow-y: auto;">

                        <table class="w-full text-sm">
                            <thead style="background:#f8fafc;border-bottom:2px solid #e2e8f0;">
                                <tr>
                                    <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider
                                       sticky left-0 z-10 border-r border-slate-200 min-w-[200px]"
                                        style="background:#f8fafc;">
                                        Client · Category
                                    </th>
                                    {{-- April --}}
                                    <th class="px-4 py-3 text-right text-xs font-semibold  min-w-[110px]"
                                        style="background:#f9fafb;">
                                        April Target
                                    </th>
                                    <th class="px-4 py-3 text-center text-xs font-semibold text-red-500 min-w-[130px]"
                                        style="background:#fff5f5;border:1px solid #fecaca;">
                                        ✏ April Actual
                                    </th>
                                    {{-- May --}}
                                    <th class="px-4 py-3 text-right text-xs font-semibold  min-w-[110px]"
                                        style="background:#f9fafb;">
                                        May Target
                                    </th>
                                    <th class="px-4 py-3 text-center text-xs font-semibold text-red-500 min-w-[130px]"
                                        style="background:#fff5f5;border:1px solid #fecaca;">
                                        ✏ May Actual
                                    </th>
                                    {{-- Jun --}}
                                    <th class="px-4 py-3 text-right text-xs font-semibold  min-w-[110px]"
                                        style="background:#f9fafb;">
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
                                @php $grouped = $quarter1->groupBy('client_id'); @endphp

                                @foreach ($grouped as $clientId => $rows)
                                    @php
                                        $clientRow = $rows->where('is_total', 1)->first();
                                        if ($clientRow) {
                                            $categoryRows = $rows->where('id', '!=', $clientRow->id);
                                        } else {
                                            $clientRow = $rows->sortBy('id')->first();
                                            $categoryRows = $rows->where('id', '!=', $clientRow->id);
                                        }
                                        $clientName = $clientRow->client->name ?? '—';
                                        $initials = strtoupper(substr($clientName, 0, 2));

                                        // Client totals using client_apr_actual, client_may_actual, client_jun_actual
                                        $cAprT = $clientRow->apr_projected;
                                        $cAprA = $clientRow->client_apr_actual; // ⭐ UPDATED: Use client_apr_actual
                                        $cMayT = $clientRow->may_projected;
                                        $cMayA = $clientRow->client_may_actual; // ⭐ UPDATED: Use client_may_actual
                                        $cJunT = $clientRow->jun_projected;
                                        $cJunA = $clientRow->client_jun_actual; // ⭐ UPDATED: Use client_jun_actual
                                        $cTotalT = $cAprT + $cMayT + $cJunT;
                                        $cTotalA = $cAprA + $cMayA + $cJunA;
                                        $cYTD = $cTotalT > 0 ? round(($cTotalA / $cTotalT) * 100) : 0;
                                    @endphp

                                    {{-- ═══════════════════════════════════════════════════════════════════════════════
                                    CLIENT ROW - NOW WITH EDITABLE INPUT FIELDS FOR ACTUALS ⭐
                                    ═══════════════════════════════════════════════════════════════════════════════ --}}
                                    <tr style="background:#f8fafc;border-top:2px solid #e2e8f0;">
                                        <input type="hidden" name="rows[{{ $clientRow->id }}][id]"
                                            value="{{ $clientRow->id }}">
                                        <td class="px-5 py-3 sticky left-0 z-10 border-r border-slate-200"
                                            style="background:#f8fafc;">
                                            <div class="flex items-center gap-2.5">
                                                <div class="w-8 h-8 rounded-lg flex items-center justify-center text-white text-xs font-bold shrink-0"
                                                    style="background:linear-gradient(135deg,#f59e0b,#d97706);font-family:'Sora',sans-serif;">
                                                    {{ $initials }}
                                                </div>
                                                <div>
                                                    <span
                                                        class="font-bold text-slate-900 text-xs block">{{ $clientName }}</span>

                                                </div>
                                            </div>
                                        </td>

                                        {{-- APRIL TARGET (locked) --}}
                                        <td class="px-4 py-3 text-right  text-xs" style="background:#f9fafb;">
                                            ₹{{ number_format($cAprT) }}
                                        </td>

                                        {{-- APRIL ACTUAL (NEW: EDITABLE INPUT) ⭐ --}}
                                        <td class="px-2.5 py-2" style="background:#fff8f8;">
                                            <div class="relative">
                                                <span
                                                    class="absolute left-2.5 top-1/2 -translate-y-1/2 text-red-300 text-xs pointer-events-none">₹</span>

                                                <input type="number"
                                                    name="rows[{{ $clientRow->id }}][client_apr_actual]"
                                                    value="{{ old("rows.{$clientRow->id}.client_apr_actual", $clientRow->client_apr_actual ?? 0) }}"
                                                    min="0" step="0.01" data-target="{{ $cTotalT }}"
                                                    readonly
                                                    class="client-apr-actual-{{ $clientRow->id }} w-full pl-6 pr-2 py-1.5 text-right text-xs font-semibold text-red-600
                                                rounded-lg border border-red-200 bg-gray-100 cursor-not-allowed">

                                            </div>
                                        </td>

                                        {{-- MAY TARGET (locked) --}}
                                        <td class="px-4 py-3 text-right  text-xs" style="background:#f9fafb;">
                                            ₹{{ number_format($cMayT) }}
                                        </td>

                                        {{-- MAY ACTUAL (NEW: EDITABLE INPUT) ⭐ --}}
                                        <td class="px-2.5 py-2" style="background:#fff8f8;">
                                            <div class="relative">
                                                <span
                                                    class="absolute left-2.5 top-1/2 -translate-y-1/2 text-red-300 text-xs pointer-events-none">₹</span>

                                                <input type="number"
                                                    name="rows[{{ $clientRow->id }}][client_may_actual]"
                                                    value="{{ old("rows.{$clientRow->id}.client_may_actual", $clientRow->client_may_actual ?? 0) }}"
                                                    min="0" step="0.01" data-target="{{ $cTotalT }}"
                                                    readonly
                                                    class="client-may-actual-{{ $clientRow->id }} w-full pl-6 pr-2 py-1.5 text-right text-xs font-semibold text-red-600
                   rounded-lg border border-red-200 bg-gray-100 cursor-not-allowed">
                                            </div>
                                        </td>

                                        {{-- JUNE TARGET (locked) --}}
                                        <td class="px-4 py-3 text-right  text-xs" style="background:#f9fafb;">
                                            ₹{{ number_format($cJunT) }}
                                        </td>

                                        {{-- JUNE ACTUAL (NEW: EDITABLE INPUT) ⭐ --}}
                                        <td class="px-2.5 py-2" style="background:#fff8f8;">
                                            <div class="relative">
                                                <span
                                                    class="absolute left-2.5 top-1/2 -translate-y-1/2 text-red-300 text-xs pointer-events-none">₹</span>
                                                <input type="number"
                                                    name="rows[{{ $clientRow->id }}][client_jun_actual]"
                                                    value="{{ old("rows.{$clientRow->id}.client_jun_actual", $clientRow->client_jun_actual ?? 0) }}"
                                                    min="0" step="0.01" data-target="{{ $cTotalT }}"
                                                    readonly
                                                    class="client-jun-actual-{{ $clientRow->id }} w-full pl-6 pr-2 py-1.5 text-right text-xs font-semibold text-red-600
           rounded-lg border border-red-200 bg-gray-100 cursor-not-allowed">
                                            </div>
                                        </td>

                                        {{-- TOTAL Q1 TARGET (auto-calculated) --}}
                                        <td class="px-4 py-3 text-right font-bold text-indigo-700 text-xs"
                                            style="background:#eff6ff;">₹{{ number_format($cTotalT) }}</td>

                                        {{-- TOTAL Q1 ACTUAL (auto-calculated JS) ⭐ --}}
                                        <td class="px-4 py-3 text-right font-bold text-green-700 text-xs client-total-actual-{{ $clientRow->id }}"
                                            style="background:#f0fdf4;">₹{{ number_format($cTotalA) }}</td>

                                        {{-- YTD % (auto-calculated JS) ⭐ --}}
                                        <td class="px-4 py-3 text-center client-ytd-pct-{{ $clientRow->id }}"
                                            style="background:#f0fdf4;">
                                            <span
                                                class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold
                                        {{ $cYTD >= 80 ? 'bg-green-100 text-green-700' : ($cYTD >= 50 ? 'bg-amber-100 text-amber-700' : 'bg-red-100 text-red-600') }}">
                                                {{ $cYTD }}%
                                            </span>
                                        </td>
                                    </tr>

                                    {{-- ═══════════════════════════════════════════════════════════════════════════════
                                    CATEGORY ROWS (unchanged)
                                    ═══════════════════════════════════════════════════════════════════════════════ --}}
                                    @foreach ($categoryRows as $row)
                                        @php
                                            $rowTotalT =
                                                $row->apr_projected + $row->may_projected + $row->jun_projected;
                                            $rowTotalA = $row->apr_actual + $row->may_actual + $row->jun_actual;
                                            $rowYTD = $rowTotalT > 0 ? round(($rowTotalA / $rowTotalT) * 100) : 0;
                                        @endphp
                                        <tr class="border-b border-slate-50 hover:bg-amber-50/20 transition-colors"
                                            data-row="{{ $row->id }}" data-client="{{ $clientRow->id }}">

                                            <td
                                                class="pl-14 pr-4 py-2.5 sticky left-0 z-10 border-r border-slate-100 bg-white">
                                                <div class="flex items-center gap-2">
                                                    <span class="w-1.5 h-1.5 rounded-full shrink-0"
                                                        style="background:#f59e0b;"></span>
                                                    <span
                                                        class="text-slate-600 text-xs font-medium">{{ $row->category->name ?? '—' }}</span>
                                                </div>
                                                <input type="hidden" name="rows[{{ $row->id }}][id]"
                                                    value="{{ $row->id }}">
                                            </td>

                                            {{-- April Target locked --}}
                                            <td class="px-4 py-2.5 text-right  text-xs" style="background:#f9fafb;">
                                                ₹{{ number_format($row->apr_projected) }}
                                            </td>
                                            {{-- April Actual editable --}}
                                            <td class="px-2.5 py-2" style="background:#fff8f8;">
                                                <div class="relative">
                                                    <span
                                                        class="absolute left-2.5 top-1/2 -translate-y-1/2 text-red-300 text-xs pointer-events-none">₹</span>

                                                    <input type="number" name="rows[{{ $row->id }}][apr_actual]"
                                                        value="{{ old("rows.{$row->id}.apr_actual", $row->apr_actual ?? 0) }}"
                                                        min="0" step="0.01" {{-- ✅ TOTAL TARGET (used for %) --}}
                                                        data-target="{{ $row->apr_projected + $row->may_projected + $row->jun_projected }}"
                                                        {{-- ✅ CLIENT LINK (VERY IMPORTANT) --}} data-client="{{ $clientRow->id }}"
                                                        {{-- ✅ MAIN FUNCTION CALL --}}
                                                        oninput="calcRow({{ $row->id }}, {{ $clientRow->id }})"
                                                        class="apr-actual-{{ $row->id }} w-full pl-6 pr-2 py-1.5 text-right text-xs font-semibold text-red-600
                                                    rounded-lg border border-red-200 bg-white focus:outline-none focus:ring-2
                                                    focus:ring-red-400 focus:border-transparent transition-all hover:border-red-400">

                                                </div>
                                            </td>

                                            {{-- May Target locked --}}
                                            <td class="px-4 py-2.5 text-right  text-xs" style="background:#f9fafb;">
                                                ₹{{ number_format($row->may_projected) }}
                                            </td>
                                            {{-- May Actual editable --}}
                                            <td class="px-2.5 py-2" style="background:#fff8f8;">
                                                <div class="relative">
                                                    <span
                                                        class="absolute left-2.5 top-1/2 -translate-y-1/2 text-red-300 text-xs pointer-events-none">₹</span>

                                                    <input type="number" name="rows[{{ $row->id }}][may_actual]"
                                                        value="{{ old("rows.{$row->id}.may_actual", $row->may_actual ?? 0) }}"
                                                        min="0" step="0.01" data-client="{{ $clientRow->id }}"
                                                        oninput="calcRow({{ $row->id }}, {{ $clientRow->id }})"
                                                        class="may-actual-{{ $row->id }} w-full pl-6 pr-2 py-1.5 text-right text-xs font-semibold text-red-600
                                                    rounded-lg border border-red-200 bg-white focus:outline-none focus:ring-2
                                                    focus:ring-red-400 focus:border-transparent transition-all hover:border-red-400">
                                                </div>
                                            </td>

                                            {{-- Jun Target locked --}}
                                            <td class="px-4 py-2.5 text-right  text-xs" style="background:#f9fafb;">
                                                ₹{{ number_format($row->jun_projected) }}
                                            </td>
                                            {{-- Jun Actual editable --}}
                                            <td class="px-2.5 py-2" style="background:#fff8f8;">
                                                <div class="relative">
                                                    <span
                                                        class="absolute left-2.5 top-1/2 -translate-y-1/2 text-red-300 text-xs pointer-events-none">₹</span>

                                                    <input type="number" name="rows[{{ $row->id }}][jun_actual]"
                                                        value="{{ old("rows.{$row->id}.jun_actual", $row->jun_actual ?? 0) }}"
                                                        min="0" step="0.01" data-client="{{ $clientRow->id }}"
                                                        oninput="calcRow({{ $row->id }}, {{ $clientRow->id }})"
                                                        class="jun-actual-{{ $row->id }} w-full pl-6 pr-2 py-1.5 text-right text-xs font-semibold text-red-600
                                                    rounded-lg border border-red-200 bg-white focus:outline-none focus:ring-2
                                                    focus:ring-red-400 focus:border-transparent transition-all hover:border-red-400">
                                                </div>
                                            </td>

                                            {{-- Total Q1 Target (auto) --}}
                                            <td class="px-4 py-2.5 text-right text-indigo-700 font-semibold text-xs"
                                                style="background:#eff6ff;">
                                                ₹{{ number_format($rowTotalT) }}
                                            </td>

                                            {{-- Total Q1 Actual (auto JS) --}}
                                            <td class="px-4 py-2.5 text-right text-green-700 font-bold text-xs total-actual-{{ $row->id }}"
                                                style="background:#f0fdf4;">
                                                ₹{{ number_format($rowTotalA) }}
                                            </td>

                                            {{-- YTD % (auto JS) --}}
                                            <td class="px-4 py-2.5 text-center ytd-pct-{{ $row->id }}"
                                                style="background:#f0fdf4;">
                                                <span
                                                    class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold
                                            {{ $rowYTD >= 80 ? 'bg-green-100 text-green-700' : ($rowYTD >= 50 ? 'bg-amber-100 text-amber-700' : 'bg-red-100 text-red-600') }}">
                                                    {{ $rowYTD }}%
                                                </span>
                                            </td>

                                        </tr>
                                    @endforeach
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- Footer --}}
                    <div class="px-6 py-4 border-t border-slate-100 flex items-center justify-between"
                        style="background:#fafafa;">
                        <div>
                            <p id="dirtyMsg" class="text-xs font-medium text-amber-600" style="display:none;">
                                ⚠ Unsaved changes — click Save to confirm
                            </p>
                            <p id="cleanMsg" class="text-xs ">All values are saved</p>
                        </div>
                        <button type="submit" class="btn-primary">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                            Save Actuals
                        </button>
                    </div>
                </div>
        </form>
    @elseif($selectedEmployee && $quarter1->isEmpty())
        <div class="card text-center py-12">
            <p class="text-slate-500 font-medium">No quarter1 rows assigned to
                <strong>{{ $selectedEmployee->name }}</strong>.
            </p>
            <p class="text-xs  mt-1">Ask admin to add quarter1 entries for this employee.</p>
        </div>
    @else
        <div class="card py-16 text-center">
            <div class="w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-4" style="background:#fef3c7;">
                <svg class="w-8 h-8" style="color:#d97706;" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
            </div>
            <p class="text-slate-500 font-medium text-sm">Select an employee above</p>
            <p class="text-xs  mt-1">Their data will load for actuals update</p>
        </div>
    @endif

    <script>
        let dirty = false;

        function markDirty() {
            if (!dirty) {
                dirty = true;
                document.getElementById('dirtyMsg').style.display = 'block';
                document.getElementById('cleanMsg').style.display = 'none';
            }
        }

        /**
         * CATEGORY ROW CALC + CLIENT AUTO SUM 🔥
         */
        function calcRow(rowId, clientRowId) {
            markDirty();

            const apr = parseFloat(document.querySelector(`.apr-actual-${rowId}`)?.value) || 0;
            const may = parseFloat(document.querySelector(`.may-actual-${rowId}`)?.value) || 0;
            const jun = parseFloat(document.querySelector(`.jun-actual-${rowId}`)?.value) || 0;

            const totalActual = apr + may + jun;

            const targetInput = document.querySelector(`.apr-actual-${rowId}`);
            const totalTarget = parseFloat(targetInput?.dataset.target) || 0;

            const pct = totalTarget > 0 ? Math.round((totalActual / totalTarget) * 100) : 0;

            // CATEGORY UPDATE
            const totalCell = document.querySelector(`.total-actual-${rowId}`);
            if (totalCell) totalCell.textContent = '₹' + totalActual.toLocaleString('en-IN');

            const ytdCell = document.querySelector(`.ytd-pct-${rowId}`);
            if (ytdCell) {
                const color = pct >= 80 ? 'bg-green-100 text-green-700' :
                    pct >= 50 ? 'bg-amber-100 text-amber-700' :
                    'bg-red-100 text-red-600';

                ytdCell.innerHTML =
                    `<span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold ${color}">${pct}%</span>`;
            }

            // 🔥 CLIENT AUTO CALCULATION (MAIN FIX)
            let totalApr = 0;
            let totalMay = 0;
            let totalJun = 0;

            document.querySelectorAll(`tr[data-client="${clientRowId}"]`).forEach(row => {
                totalApr += parseFloat(row.querySelector('input[name*="apr_actual"]')?.value) || 0;
                totalMay += parseFloat(row.querySelector('input[name*="may_actual"]')?.value) || 0;
                totalJun += parseFloat(row.querySelector('input[name*="jun_actual"]')?.value) || 0;
            });

            // UPDATE CLIENT INPUT FIELDS
            const aprInput = document.querySelector(`.client-apr-actual-${clientRowId}`);
            const mayInput = document.querySelector(`.client-may-actual-${clientRowId}`);
            const junInput = document.querySelector(`.client-jun-actual-${clientRowId}`);

            if (aprInput) aprInput.value = totalApr;
            if (mayInput) mayInput.value = totalMay;
            if (junInput) junInput.value = totalJun;

            // UPDATE CLIENT TOTAL + %
            calcClientRow(clientRowId);
        }

        /**
         * CLIENT ROW CALC
         */
        function calcClientRow(clientRowId) {
            markDirty();

            const apr = parseFloat(document.querySelector(`.client-apr-actual-${clientRowId}`)?.value) || 0;
            const may = parseFloat(document.querySelector(`.client-may-actual-${clientRowId}`)?.value) || 0;
            const jun = parseFloat(document.querySelector(`.client-jun-actual-${clientRowId}`)?.value) || 0;

            const totalActual = apr + may + jun;

            const targetInput = document.querySelector(`.client-apr-actual-${clientRowId}`);
            const totalTarget = parseFloat(targetInput?.dataset.target) || 0;

            const pct = totalTarget > 0 ? Math.round((totalActual / totalTarget) * 100) : 0;

            const totalCell = document.querySelector(`.client-total-actual-${clientRowId}`);
            if (totalCell) totalCell.textContent = '₹' + totalActual.toLocaleString('en-IN');

            const ytdCell = document.querySelector(`.client-ytd-pct-${clientRowId}`);
            if (ytdCell) {
                const color = pct >= 80 ? 'bg-green-100 text-green-700' :
                    pct >= 50 ? 'bg-amber-100 text-amber-700' :
                    'bg-red-100 text-red-600';

                ytdCell.innerHTML =
                    `<span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold ${color}">${pct}%</span>`;
            }
        }

        window.addEventListener('beforeunload', function(e) {
            if (dirty) {
                e.preventDefault();
                e.returnValue = '';
            }
        });

        document.getElementById('actualsForm')?.addEventListener('submit', function() {
            dirty = false;
        });
    </script>

@endsection
