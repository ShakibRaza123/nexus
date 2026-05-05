@extends('layouts.app')

@section('title', 'Clients')
@section('page-title', 'Clients')
@section('page-subtitle', 'Manage all client accounts')

@section('header-actions')
    <a href="{{ route('admin.clients.create') }}" class="btn-primary">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
        </svg>
        Add Client
    </a>
@endsection

@section('sidebar-links')
    @include('admin.partials.sidebar')
@endsection

@section('content')

    {{-- ── Stat Cards ──────────────────────────────────────────────────────────── --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">

        <div class="stat-card">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 bg-slate-100">
                <svg class="w-5 h-5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
            </div>
            <div>
                <p class="text-2xl font-bold text-slate-900" style="font-family:'Sora',sans-serif;">{{ $stats['total'] }}
                </p>
                <p class="text-xs text-slate-400 mt-0.5">Total Clients</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0" style="background:#dcfce7;">
                <svg class="w-5 h-5" style="color:#16a34a;" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div>
                <p class="text-2xl font-bold text-slate-900" style="font-family:'Sora',sans-serif;">{{ $stats['active'] }}
                </p>
                <p class="text-xs text-slate-400 mt-0.5">Active</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0" style="background:#fef3c7;">
                <svg class="w-5 h-5" style="color:#d97706;" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div>
                <p class="text-2xl font-bold text-slate-900" style="font-family:'Sora',sans-serif;">{{ $stats['prospect'] }}
                </p>
                <p class="text-xs text-slate-400 mt-0.5">Prospects</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0" style="background:#fee2e2;">
                <svg class="w-5 h-5" style="color:#dc2626;" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                </svg>
            </div>
            <div>
                <p class="text-2xl font-bold text-slate-900" style="font-family:'Sora',sans-serif;">{{ $stats['inactive'] }}
                </p>
                <p class="text-xs text-slate-400 mt-0.5">Inactive</p>
            </div>
        </div>

    </div>

    {{-- ── Filter Bar ──────────────────────────────────────────────────────────── --}}
    <div class="card mb-6">
        <form method="GET" action="{{ route('admin.clients.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="flex-1">
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Search by name, company, email or phone…" class="input">
            </div>
            <div>
                <select name="status" class="input">
                    <option value="">All Status</option>
                    <option value="active" @selected(request('status') === 'active')>Active</option>
                    <option value="prospect" @selected(request('status') === 'prospect')>Prospect</option>
                    <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
                </select>
            </div>
            <button type="submit" class="btn-primary px-6">Filter</button>
            @if (request()->hasAny(['search', 'status']))
                <a href="{{ route('admin.clients.index') }}" class="btn-secondary">Clear</a>
            @endif
        </form>
    </div>

    {{-- ── Table ───────────────────────────────────────────────────────────────── --}}
    <div class="card p-0 overflow-hidden">
        <table class="w-full">
            <thead class="border-b border-slate-100" style="background:#f8fafc;">
                <tr>
                    <th class="table-head">Client</th>
                    <th class="table-head hidden md:table-cell">Company</th>
                    <th class="table-head hidden lg:table-cell">Contact</th>
                    <th class="table-head hidden lg:table-cell">Industry</th>
                    <th class="table-head">Status</th>
                    <th class="table-head hidden md:table-cell">Added By</th>
                    <th class="table-head text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($clients as $client)
                    <tr class="hover:bg-slate-50/50 transition-colors">

                        {{-- Client name + city --}}
                        <td class="table-cell">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0 text-xs font-bold text-white"
                                    style="background:linear-gradient(135deg,#6366f1,#8b5cf6);font-family:'Sora',sans-serif;">
                                    {{ $client->initials }}
                                </div>
                                <div>
                                    <p class="font-medium text-slate-900 text-sm">{{ $client->name }}</p>
                                    @if ($client->city)
                                        <p class="text-xs text-slate-400">
                                            {{ $client->city }}{{ $client->state ? ', ' . $client->state : '' }}</p>
                                    @endif
                                </div>
                            </div>
                        </td>

                        {{-- Company --}}
                        <td class="table-cell hidden md:table-cell text-slate-600">
                            {{ $client->company ?? '—' }}
                        </td>

                        {{-- Contact --}}
                        <td class="table-cell hidden lg:table-cell">
                            <div class="space-y-0.5">
                                @if ($client->email)
                                    <p class="text-xs text-slate-600">{{ $client->email }}</p>
                                @endif
                                @if ($client->phone)
                                    <p class="text-xs text-slate-400">{{ $client->phone }}</p>
                                @endif
                                @if (!$client->email && !$client->phone)
                                    <span class="text-xs text-slate-300">—</span>
                                @endif
                            </div>
                        </td>

                        {{-- Industry --}}
                        <td class="table-cell hidden lg:table-cell text-slate-500 text-xs">
                            {{ $client->industry ?? '—' }}
                        </td>

                        {{-- Status --}}
                        <td class="table-cell">
                            <span
                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                            @if ($client->status === 'active') bg-green-100 text-green-700
                            @elseif($client->status === 'prospect') bg-amber-100 text-amber-700
                            @else bg-red-100 text-red-600 @endif">
                                {{ $client->status_label }}
                            </span>
                        </td>

                        {{-- Added By --}}
                        <td class="table-cell hidden md:table-cell text-slate-400 text-xs">
                            {{ $client->createdBy->name }}
                        </td>

                        {{-- Actions --}}
                        <td class="table-cell text-right">
                            <div class="flex items-center justify-end gap-1">
                                <a href="{{ route('admin.clients.show', $client) }}"
                                    class="btn-ghost py-1.5 px-3 text-xs">
                                    View
                                </a>
                                <a href="{{ route('admin.clients.edit', $client) }}"
                                    class="btn-ghost py-1.5 px-3 text-xs">
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('admin.clients.destroy', $client) }}"
                                    onsubmit="return confirm('Delete {{ addslashes($client->name) }}? This cannot be undone.')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-danger py-1.5 px-3 text-xs">Delete</button>
                                </form>
                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="table-cell text-center py-16">
                            <div class="flex flex-col items-center gap-3">
                                <div class="w-14 h-14 bg-slate-100 rounded-2xl flex items-center justify-center">
                                    <svg class="w-7 h-7 text-slate-300" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                </div>
                                <p class="text-slate-400 text-sm">No clients found.</p>
                                <a href="{{ route('admin.clients.create') }}" class="btn-primary text-xs px-4 py-2">
                                    Add First Client
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if ($clients->hasPages())
            <div class="px-6 py-4 border-t border-slate-100 flex items-center justify-between">
                <p class="text-xs text-slate-400">
                    Showing {{ $clients->firstItem() }}–{{ $clients->lastItem() }} of {{ $clients->total() }} clients
                </p>
                {{ $clients->links() }}
            </div>
        @endif
    </div>

@endsection
