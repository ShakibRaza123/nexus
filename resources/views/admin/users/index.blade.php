@extends('layouts.app')

@section('title', 'Manage Users')
@section('page-title', 'Users')
@section('page-subtitle', 'Create and manage all user accounts')

@section('header-actions')
    <a href="{{ route('admin.users.create') }}" class="btn-primary">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
        </svg>
        New User
    </a>
@endsection

@section('sidebar-links')
    @include('admin.partials.sidebar')
@endsection

@section('content')

{{-- Filters --}}
<div class="card mb-6">
    <form method="GET" action="{{ route('admin.users') }}" class="flex flex-col sm:flex-row gap-3">
        <div class="flex-1">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Search by name, email or employee ID…"
                class="input"
            >
        </div>
        <div>
            <select name="role" class="input">
                <option value="">All Roles</option>
                <option value="admin"    @selected(request('role') === 'admin')>Admin</option>
                <option value="hr"       @selected(request('role') === 'hr')>HR Manager</option>
                <option value="accounts" @selected(request('role') === 'accounts')>Accounts</option>
                <option value="employee" @selected(request('role') === 'employee')>Employee</option>
            </select>
        </div>
        <button type="submit" class="btn-primary px-6">Filter</button>
        @if(request()->hasAny(['search', 'role']))
            <a href="{{ route('admin.users') }}" class="btn-secondary">Clear</a>
        @endif
    </form>
</div>

{{-- Table --}}
<div class="card p-0 overflow-hidden">
    <table class="w-full">
        <thead class="bg-slate-50 border-b border-slate-100">
            <tr>
                <th class="table-head">User</th>
                <th class="table-head hidden md:table-cell">Employee ID</th>
                <th class="table-head hidden lg:table-cell">Department</th>
                <th class="table-head">Role</th>
                <th class="table-head">Status</th>
                <th class="table-head text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-50">
            @forelse($users as $user)
                <tr class="hover:bg-slate-50/50 transition-colors">

                    {{-- User --}}
                    <td class="table-cell">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-brand-100 rounded-lg flex items-center justify-center shrink-0">
                                <span class="text-brand-600 text-xs font-bold font-display">
                                    {{ strtoupper(substr($user->name, 0, 2)) }}
                                </span>
                            </div>
                            <div>
                                <p class="font-medium text-slate-900">{{ $user->name }}</p>
                                <p class="text-xs text-slate-400">{{ $user->email }}</p>
                            </div>
                        </div>
                    </td>

                    {{-- Employee ID --}}
                    <td class="table-cell hidden md:table-cell">
                        <span class="font-mono text-xs text-slate-500">{{ $user->employee_id ?? '—' }}</span>
                    </td>

                    {{-- Department --}}
                    <td class="table-cell hidden lg:table-cell text-slate-500">
                        {{ $user->department ?? '—' }}
                    </td>

                    {{-- Role --}}
                    <td class="table-cell">
                        <span class="badge badge-{{ $user->role }}">{{ $user->role_label }}</span>
                    </td>

                    {{-- Status --}}
                    <td class="table-cell">
                        <span class="badge {{ $user->is_active ? 'badge-active' : 'badge-inactive' }}">
                            {{ $user->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>

                    {{-- Actions --}}
                    <td class="table-cell text-right">
                        <div class="flex items-center justify-end gap-1">

                            {{-- Edit --}}
                            <a href="{{ route('admin.users.edit', $user) }}" class="btn-ghost py-1.5 px-3 text-xs">
                                Edit
                            </a>

                            {{-- Toggle Status --}}
                            @if($user->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.users.toggle', $user) }}">
                                    @csrf @method('PATCH')
                                    <button type="submit"
                                            class="btn-ghost py-1.5 px-3 text-xs
                                                   {{ $user->is_active ? 'text-amber-500 hover:text-amber-700 hover:bg-amber-50' : 'text-green-600 hover:bg-green-50' }}">
                                        {{ $user->is_active ? 'Deactivate' : 'Activate' }}
                                    </button>
                                </form>

                                {{-- Delete --}}
                                <form method="POST" action="{{ route('admin.users.delete', $user) }}"
                                      onsubmit="return confirm('Delete {{ addslashes($user->name) }}? This cannot be undone.')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-danger py-1.5 px-3 text-xs">Delete</button>
                                </form>
                            @else
                                <span class="text-xs text-slate-300 px-3">—</span>
                            @endif

                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="table-cell text-center py-12 text-slate-400">
                        <div class="flex flex-col items-center gap-2">
                            <svg class="w-8 h-8 opacity-30" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                            </svg>
                            No users found. <a href="{{ route('admin.users.create') }}" class="text-brand-600 hover:underline">Create one</a>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Pagination --}}
    @if($users->hasPages())
        <div class="px-6 py-4 border-t border-slate-100 flex items-center justify-between">
            <p class="text-xs text-slate-400">
                Showing {{ $users->firstItem() }}–{{ $users->lastItem() }} of {{ $users->total() }} users
            </p>
            {{ $users->links() }}
        </div>
    @endif
</div>

@endsection
