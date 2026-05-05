<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Quarter1;
use App\Models\User;

class AccountsController extends Controller
{
    // ── Existing Pages ────────────────────────────────────────────────────────

    public function dashboard()
    {
        return view('accounts.dashboard');
    }

    public function target()
    {
        return view('accounts.target');
    }

    public function kpiSheet()
    {
        return view('accounts.kpi_sheet');
    }

    public function kpiDoc()
    {
        return view('accounts.kpi_doc');
    }

    public function checklist()
    {
        return view('accounts.checklist');
    }

    // ══════════════════════════════════════════════════════════════════════════
    // UPDATE ACTUALS
    // ══════════════════════════════════════════════════════════════════════════

    public function showActuals(\Illuminate\Http\Request $request)
    {
        $employees = User::where('is_active', true)
            ->whereIn('role', ['employee', 'hr', 'accounts'])
            ->orderBy('name')
            ->get();

        $selectedEmployee = null;
        $quarter1 = collect();

        if ($request->filled('user_id')) {
            $selectedEmployee = User::find($request->user_id);

            if ($selectedEmployee) {
                $quarter1 = Quarter1::with(['client', 'category'])
                    ->where('user_id', $selectedEmployee->id)
                    ->orderBy('client_id')
                    ->orderByDesc('is_total')
                    ->get();
            }
        }

        return view('accounts.quarter1', compact('employees', 'selectedEmployee', 'quarter1'));
    }

    public function saveActuals(\Illuminate\Http\Request $request)
{
    $request->validate([
        'user_id' => ['required', 'exists:users,id'],
        'rows' => ['required', 'array'],
        'rows.*.id' => ['required', 'exists:quarter1,id'],

        // CATEGORY
        'rows.*.apr_actual' => ['nullable', 'numeric', 'min:0'],
        'rows.*.may_actual' => ['nullable', 'numeric', 'min:0'],
        'rows.*.jun_actual' => ['nullable', 'numeric', 'min:0'],

        // CLIENT ⭐
        'rows.*.client_apr_actual' => ['nullable','numeric','min:0'],
        'rows.*.client_may_actual' => ['nullable','numeric','min:0'],
        'rows.*.client_jun_actual' => ['nullable','numeric','min:0'],
    ]);

    $user = User::findOrFail($request->user_id);
    $updated = 0;

   foreach ($request->rows as $rowData) {

    // ❗ Skip if ID missing (safety)
    if (empty($rowData['id'])) continue;

    // ✅ FIX: user_id condition add kiya (security + correct mapping)
    $row = Quarter1::where('id', $rowData['id'])
        ->where('user_id', $user->id) // 🔥 IMPORTANT ADD
        ->first();

    // ❗ Skip if row not found
    if (!$row) continue;

    // =========================
    // CATEGORY ROW (Retainer / Upsell etc.)
    // =========================
    if ($row->is_total == 0) {

        // ✅ Safe values (default 0)
        $apr = $rowData['apr_actual'] ?? 0;
        $may = $rowData['may_actual'] ?? 0;
        $jun = $rowData['jun_actual'] ?? 0;

        $row->update([
            'apr_actual' => $apr,   // ✅ Category April actual save
            'may_actual' => $may,   // ✅ Category May actual save
            'jun_actual' => $jun,   // ✅ Category June actual save

            // 🔥 NEW: YTD auto calculate (added)
            'ytd_actual' => $apr + $may + $jun,
        ]);
    }

    // =========================
    // CLIENT ROW (Total row)
    // =========================
    if ($row->is_total == 1) {

        // ✅ Safe values (default 0)
        $apr = $rowData['client_apr_actual'] ?? 0;
        $may = $rowData['client_may_actual'] ?? 0;
        $jun = $rowData['client_jun_actual'] ?? 0;

        $row->update([
            'client_apr_actual' => $apr,  // ✅ Client April total save
            'client_may_actual' => $may,  // ✅ Client May total save
            'client_jun_actual' => $jun,  // ✅ Client June total save

            // 🔥 NEW: YTD auto calculate (added)
            'ytd_actual' => $apr + $may + $jun,
        ]);
    }

    // ✅ Count updated rows (for log / message)
    $updated++;
}

    ActivityLog::record(
        'updated_actuals',
        $user->name,
        "Updated {$updated} rows by " . auth()->user()->name
    );

    return redirect()
        ->route('accounts.quarter1', ['user_id' => $user->id])
        ->with('success', "Actuals for \"{$user->name}\" saved successfully.");
}
}