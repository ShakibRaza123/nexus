<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Quarter1;
use App\Models\Client;
use App\Models\Category;
use App\Models\User;
use DB;

class Quarter1Controller extends Controller
{
    /**
     * Display a listing of all Quarter1 records
     */
    public function index(Request $request)
    {
        $query = Quarter1::with(['client', 'category', 'user']);

        if ($request->filled('search')) {
            $query->whereHas('client', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%');
            });
        }

        $total = Quarter1::count();

        // Pick first row per client (MIN id) — this is the client summary row
        $firstRowIds = Quarter1::groupBy('client_id')
            ->selectRaw('MIN(id) as first_id')
            ->pluck('first_id');

        $clientRows = Quarter1::whereIn('id', $firstRowIds)->get();

        // Calculate summary totals
        $summaryTotals = (object) [
            'sumQ1'   => Quarter1::sum('q1_nsr_projected'),
            'sumAprP' => Quarter1::sum('apr_projected'),
            'sumAprA' => Quarter1::sum('apr_actual'),
            'sumMayP' => Quarter1::sum('may_projected'),
            'sumMayA' => Quarter1::sum('may_actual'),
            'sumJunP' => Quarter1::sum('jun_projected'),
            'sumJunA' => Quarter1::sum('jun_actual'),
        ];

        $quarter1 = $query->latest()->paginate(15)->withQueryString();

        return view('admin.quarter1.index', compact(
            'quarter1', 'total', 'summaryTotals'
        ));
    }

    /**
     * Show the form for creating a new Quarter1 record
     */
    public function create()
    {
        $clients = Client::all();
        $categories = Category::all();
        $users = User::where('role', 'employee')->get();

        return view('admin.quarter1.create', compact('clients', 'categories', 'users'));
    }

    /**
     * Store a newly created Quarter1 record
     */
    public function store(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'category_id' => 'nullable|exists:categories,id',
            'user_id' => 'required|exists:users,id',
            'q1_nsr_projected' => 'nullable|numeric',
            'apr_projected' => 'nullable|numeric',
            'may_projected' => 'nullable|numeric',
            'jun_projected' => 'nullable|numeric',
        ]);

        Quarter1::create([
            'client_id' => $request->client_id,
            'category_id' => $request->category_id,
            'user_id' => $request->user_id,
            'is_total' => $request->has('is_total') ? 1 : 0,
            
            'q1_nsr_projected' => $request->q1_nsr_projected ?? 0,
            'apr_projected' => $request->apr_projected ?? 0,
            'may_projected' => $request->may_projected ?? 0,
            'jun_projected' => $request->jun_projected ?? 0,

            'apr_actual' => 0,
            'may_actual' => 0,
            'jun_actual' => 0,
            
            // NEW: Client-level actual columns
            'client_apr_actual' => 0,
            'client_may_actual' => 0,
            'client_jun_actual' => 0,

            'ytd_actual' => 0,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('admin.quarter1.index')
            ->with('success', 'Quarter1 record created successfully');
    }

    /**
     * Show the form for editing a Quarter1 record
     */
    public function edit(Quarter1 $quarter1)
    {
        $clients = Client::all();
        $categories = Category::all();
        $users = User::where('role', 'employee')->get();

        return view('admin.quarter1.edit', compact('quarter1', 'clients', 'categories', 'users'));
    }

    /**
     * Update a Quarter1 record
     */
    public function update(Request $request, Quarter1 $quarter1)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'category_id' => 'nullable|exists:categories,id',
            'user_id' => 'required|exists:users,id',
            'q1_nsr_projected' => 'nullable|numeric',
            'apr_projected' => 'nullable|numeric',
            'may_projected' => 'nullable|numeric',
            'jun_projected' => 'nullable|numeric',
        ]);

        $quarter1->update([
            'client_id' => $request->client_id,
            'category_id' => $request->category_id,
            'user_id' => $request->user_id,
            'is_total' => $request->has('is_total') ? 1 : 0,
            
            'q1_nsr_projected' => $request->q1_nsr_projected ?? $quarter1->q1_nsr_projected,
            'apr_projected' => $request->apr_projected ?? $quarter1->apr_projected,
            'may_projected' => $request->may_projected ?? $quarter1->may_projected,
            'jun_projected' => $request->jun_projected ?? $quarter1->jun_projected,
        ]);

        return redirect()
            ->route('admin.quarter1.index')
            ->with('success', 'Quarter1 record updated successfully');
    }

    /**
     * Delete a Quarter1 record
     */
    public function destroy(Quarter1 $quarter1)
    {
        $quarter1->delete();
        return redirect()
            ->route('admin.quarter1.index')
            ->with('success', 'Quarter1 record deleted successfully');
    }

    /**
     * ════════════════════════════════════════════════════════════════════════════════
     * ACTUALS UPDATE SECTION - For Employee Update Form
     * ════════════════════════════════════════════════════════════════════════════════
     */

    /**
     * Show the update actuals form for an employee
     * GET /accounts/update-actuals
     */
    public function updateActualsForm(Request $request)
    {
        $employees = User::where('role', 'employee')->orderBy('name')->get();
        $selectedEmployee = null;
        $quarter1 = collect();

        if ($request->filled('user_id')) {
            $selectedEmployee = User::find($request->user_id);
            
            if ($selectedEmployee) {
                $quarter1 = Quarter1::where('user_id', $selectedEmployee->id)
                    ->with(['client', 'category'])
                    ->orderBy('client_id')
                    ->orderBy('is_total', 'desc')
                    ->orderBy('id')
                    ->get();
            }
        }

        return view('accounts.update_actuals', compact('employees', 'selectedEmployee', 'quarter1'));
    }

    /**
     * Save actuals for an employee
     * POST /accounts/actuals/save
     * 
     * Handles:
     * - CATEGORY rows (is_total=0): Saves to apr_actual, may_actual, jun_actual
     * - CLIENT rows (is_total=1): Saves to client_apr_actual, client_may_actual, client_jun_actual
     */
    public function saveActuals(Request $request)
    {
        $userId = $request->input('user_id');
        
        if (!$userId) {
            return back()->with('error', 'Employee ID is required');
        }

        try {
            DB::beginTransaction();

            $rows = $request->input('rows', []);
            $savedCount = 0;

            foreach ($rows as $rowId => $data) {
                $quarter1 = Quarter1::findOrFail($rowId);

                // ── CATEGORY ROW ACTUALS (is_total = 0) ──
                if (!$quarter1->is_total) {
                    if (isset($data['apr_actual'])) {
                        $quarter1->apr_actual = max(0, (float)($data['apr_actual'] ?? 0));
                    }
                    if (isset($data['may_actual'])) {
                        $quarter1->may_actual = max(0, (float)($data['may_actual'] ?? 0));
                    }
                    if (isset($data['jun_actual'])) {
                        $quarter1->jun_actual = max(0, (float)($data['jun_actual'] ?? 0));
                    }
                }

                // ── CLIENT ROW ACTUALS (is_total = 1) ──
                if ($quarter1->is_total) {
                    if (isset($data['client_apr_actual'])) {
                        $quarter1->client_apr_actual = max(0, (float)($data['client_apr_actual'] ?? 0));
                    }
                    if (isset($data['client_may_actual'])) {
                        $quarter1->client_may_actual = max(0, (float)($data['client_may_actual'] ?? 0));
                    }
                    if (isset($data['client_jun_actual'])) {
                        $quarter1->client_jun_actual = max(0, (float)($data['client_jun_actual'] ?? 0));
                    }
                }

                // Save if any changes were made
                if ($quarter1->isDirty()) {
                    $quarter1->save();
                    $savedCount++;
                }
            }

            DB::commit();

            $employee = User::find($userId);
            $message = "✓ Actuals saved successfully for {$employee->name} ({$savedCount} rows updated)";
            
            return back()->with('success', $message);

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Actuals save error', [
                'user_id' => $userId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return back()->with('error', 'Error saving actuals: ' . $e->getMessage());
        }
    }

    /**
     * Get actuals data for an employee (API/AJAX)
     * GET /api/actuals/{user_id}
     */
    public function getActuals($userId)
    {
        try {
            $quarter1 = Quarter1::where('user_id', $userId)
                ->with(['client', 'category'])
                ->orderBy('client_id')
                ->orderBy('is_total', 'desc')
                ->orderBy('id')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $quarter1,
                'count' => $quarter1->count()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Recalculate client totals from category actuals
     * Syncs client_apr_actual, client_may_actual, client_jun_actual from sum of categories
     * 
     * POST /accounts/actuals/recalculate/{user_id}
     */
    public function recalculateClientTotals($userId)
    {
        try {
            DB::beginTransaction();

            // Get all client rows for this employee
            $clientRows = Quarter1::where('user_id', $userId)
                ->where('is_total', 1)
                ->get();

            foreach ($clientRows as $clientRow) {
                // Sum all category actuals for this client
                $categoryTotals = Quarter1::where('user_id', $userId)
                    ->where('client_id', $clientRow->client_id)
                    ->where('is_total', 0)
                    ->selectRaw('
                        SUM(apr_actual) as total_apr,
                        SUM(may_actual) as total_may,
                        SUM(jun_actual) as total_jun
                    ')
                    ->first();

                // Update client row with summed actuals
                $clientRow->client_apr_actual = $categoryTotals->total_apr ?? 0;
                $clientRow->client_may_actual = $categoryTotals->total_may ?? 0;
                $clientRow->client_jun_actual = $categoryTotals->total_jun ?? 0;
                $clientRow->save();
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Client totals recalculated successfully',
                'count' => $clientRows->count()
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Recalculate error', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get summary for an employee
     * Returns totals for all actuals
     */
    public function getActualsSummary($userId)
    {
        try {
            $summary = Quarter1::where('user_id', $userId)
                ->selectRaw('
                    SUM(apr_projected) as apr_target,
                    SUM(apr_actual) as apr_actual,
                    SUM(may_projected) as may_target,
                    SUM(may_actual) as may_actual,
                    SUM(jun_projected) as jun_target,
                    SUM(jun_actual) as jun_actual,
                    SUM(client_apr_actual + client_may_actual + client_jun_actual) as client_total_actual
                ')
                ->first();

            $summary->apr_achieved = $summary->apr_target > 0 
                ? round(($summary->apr_actual / $summary->apr_target) * 100) 
                : 0;
            $summary->may_achieved = $summary->may_target > 0 
                ? round(($summary->may_actual / $summary->may_target) * 100) 
                : 0;
            $summary->jun_achieved = $summary->jun_target > 0 
                ? round(($summary->jun_actual / $summary->jun_target) * 100) 
                : 0;

            $totalTarget = $summary->apr_target + $summary->may_target + $summary->jun_target;
            $totalActual = $summary->apr_actual + $summary->may_actual + $summary->jun_actual;
            $summary->q1_achieved = $totalTarget > 0 
                ? round(($totalActual / $totalTarget) * 100) 
                : 0;

            return response()->json([
                'success' => true,
                'data' => $summary
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }
}