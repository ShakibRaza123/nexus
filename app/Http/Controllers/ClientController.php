<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ClientController extends Controller
{
    // ── List ──────────────────────────────────────────────────────────────────
    public function index(Request $request)
    {
        $query = Client::with('createdBy');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%$s%")
                  ->orWhere('company', 'like', "%$s%")
                  ->orWhere('email', 'like', "%$s%")
                  ->orWhere('phone', 'like', "%$s%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $clients = $query->latest()->paginate(10)->withQueryString();

        $stats = [
            'total'    => Client::count(),
            'active'   => Client::where('status', 'active')->count(),
            'inactive' => Client::where('status', 'inactive')->count(),
            'prospect' => Client::where('status', 'prospect')->count(),
        ];

        return view('admin.clients.index', compact('clients', 'stats'));
    }

    // ── Create Form ───────────────────────────────────────────────────────────
    public function create()
    {
        return view('admin.clients.create');
    }

    // ── Store ─────────────────────────────────────────────────────────────────
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'fearures1'  => ['nullable', 'string', 'max:255'],
            'fearures2'    => ['nullable', 'email', 'max:255'],
            'phone'    => ['nullable', 'string', 'max:20'],
            'city'     => ['nullable', 'string', 'max:100'],
            'state'    => ['nullable', 'string', 'max:100'],
            'industry' => ['nullable', 'string', 'max:100'],
            'status'   => ['required', Rule::in(['active', 'inactive', 'prospect'])],
            'notes'    => ['nullable', 'string', 'max:1000'],
        ]);

        $data['created_by'] = auth()->id();

        $client = Client::create($data);

        ActivityLog::record('created_client', $client->name, $client->company ?? '');

        return redirect()->route('admin.clients.index')
            ->with('success', "Client \"{$client->name}\" added successfully.");
    }

    // ── Show ──────────────────────────────────────────────────────────────────
    public function show(Client $client)
    {
        return view('admin.clients.show', compact('client'));
    }

    // ── Edit Form ─────────────────────────────────────────────────────────────
    public function edit(Client $client)
    {
        return view('admin.clients.edit', compact('client'));
    }

    // ── Update ────────────────────────────────────────────────────────────────
    public function update(Request $request, Client $client)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'company'  => ['nullable', 'string', 'max:255'],
            'email'    => ['nullable', 'email', 'max:255'],
            'phone'    => ['nullable', 'string', 'max:20'],
            'city'     => ['nullable', 'string', 'max:100'],
            'state'    => ['nullable', 'string', 'max:100'],
            'industry' => ['nullable', 'string', 'max:100'],
            'status'   => ['required', Rule::in(['active', 'inactive', 'prospect'])],
            'notes'    => ['nullable', 'string', 'max:1000'],
        ]);

        $client->update($data);

        ActivityLog::record('updated_client', $client->name, $client->company ?? '');

        return redirect()->route('admin.clients.index')
            ->with('success', "Client \"{$client->name}\" updated successfully.");
    }

    // ── Delete ────────────────────────────────────────────────────────────────
    public function destroy(Client $client)
    {
        $name = $client->name;
        $client->delete();

        ActivityLog::record('deleted_client', $name);

        return redirect()->route('admin.clients.index')
            ->with('success', "Client \"{$name}\" has been deleted.");
    }
}