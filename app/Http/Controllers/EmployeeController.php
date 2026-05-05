<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Client;
use App\Models\Quarter1;

class EmployeeController extends Controller
{
    // ── Shared data for all employee views ────────────────────────────────────
    private function sharedData(): array
    {
        return [
            'clients'    => Client::where('status', 'active')->orderBy('name')->get(),
            'categories' => Category::orderBy('name')->get(),
        ];
    }

    // ── Target FY26-27 — fetch quarter1 for logged-in user ───────────────────
public function quarter1()
{
    $quarter1 = Quarter1::with(['client', 'category'])
        ->where('user_id', auth()->id())
        ->orderBy('client_id')
        ->orderByDesc('is_total') // total row first
        ->orderBy('id')
        ->get();

    return view('employee.quarter1', array_merge(
        $this->sharedData(),
        compact('quarter1')
    ));
}

    // ── Other pages ───────────────────────────────────────────────────────────
    public function checklist()
    {
        return view('employee.checklist', $this->sharedData());
    }

            public function kpiDoc()
            {
                return view('employee.kpi_doc', $this->sharedData());
            }

                public function kpiSheet()
                {
                    return view('employee.kpi_sheet', $this->sharedData());
                }



    }