@extends('layouts.app')

@section('title', 'Admin Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Overview of all users and system activity')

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

{{-- Stat Grid --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">

    <div class="stat-card">
        <div class="w-10 h-10 bg-slate-100 rounded-xl flex items-center justify-center shrink-0">
            <svg class="w-5 h-5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
        </div>
        <div>
            <p class="text-2xl font-display font-bold text-slate-900">{{ $stats['total'] }}</p>
            <p class="text-xs text-slate-400 mt-0.5">Total Users</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="w-10 h-10 bg-emerald-50 rounded-xl flex items-center justify-center shrink-0">
            <svg class="w-5 h-5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <div>
            <p class="text-2xl font-display font-bold text-slate-900">{{ $stats['active'] }}</p>
            <p class="text-xs text-slate-400 mt-0.5">Active</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="w-10 h-10 bg-red-50 rounded-xl flex items-center justify-center shrink-0">
            <svg class="w-5 h-5 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
            </svg>
        </div>
        <div>
            <p class="text-2xl font-display font-bold text-slate-900">{{ $stats['inactive'] }}</p>
            <p class="text-xs text-slate-400 mt-0.5">Inactive</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="w-10 h-10 bg-brand-50 rounded-xl flex items-center justify-center shrink-0">
            <svg class="w-5 h-5 text-brand-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
        </div>
        <div>
            <p class="text-2xl font-display font-bold text-slate-900">{{ $stats['employees'] }}</p>
            <p class="text-xs text-slate-400 mt-0.5">Employees</p>
        </div>
    </div>
</div>

{{-- Lower grid --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Role Breakdown --}}
    <div class="card">
        <h2 class="font-display font-bold text-slate-900 mb-4">Users by Role</h2>
        <div class="space-y-3">
            @foreach([
                ['label' => 'Administrator', 'key' => 'admins',    'dot' => 'bg-violet-500'],
                ['label' => 'HR Manager',    'key' => 'hr',        'dot' => 'bg-emerald-500'],
                ['label' => 'Accounts',      'key' => 'accounts',  'dot' => 'bg-amber-500'],
                ['label' => 'Employee',      'key' => 'employees', 'dot' => 'bg-sky-500'],
            ] as $row)
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full {{ $row['dot'] }}"></span>
                        <span class="text-sm text-slate-600">{{ $row['label'] }}</span>
                    </div>
                    <span class="text-sm font-semibold text-slate-900">{{ $stats[$row['key']] }}</span>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Recent Users --}}
    <div class="card">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-display font-bold text-slate-900">Recently Added</h2>
            <a href="{{ route('admin.users') }}" class="text-brand-600 text-xs font-medium hover:underline">View all →</a>
        </div>
        <div class="space-y-3">
            @foreach($recentUsers as $user)
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-brand-100 rounded-lg flex items-center justify-center shrink-0">
                        <span class="text-brand-600 text-xs font-bold font-display">{{ strtoupper(substr($user->name, 0, 2)) }}</span>
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-medium text-slate-800 truncate">{{ $user->name }}</p>
                        <p class="text-xs text-slate-400 truncate">{{ $user->email }}</p>
                    </div>
                    <span class="badge badge-{{ $user->role }}">{{ $user->role_label }}</span>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Recent Activity --}}
    <div class="card">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-display font-bold text-slate-900">Recent Activity</h2>
            <a href="{{ route('admin.activity') }}" class="text-brand-600 text-xs font-medium hover:underline">View all →</a>
        </div>
        <div class="space-y-3">
            @forelse($recentActivity as $log)
                <div class="flex items-start gap-2.5">
                    <div class="w-1.5 h-1.5 rounded-full bg-brand-400 mt-1.5 shrink-0"></div>
                    <div class="min-w-0">
                        <p class="text-xs text-slate-700">
                            <span class="font-medium">{{ $log->user->name }}</span>
                            — {{ $log->action_label }}
                            @if($log->subject)
                                <span class="text-slate-400">· {{ $log->subject }}</span>
                            @endif
                        </p>
                        <p class="text-xs text-slate-400 mt-0.5">{{ $log->created_at->diffForHumans() }}</p>
                    </div>
                </div>
            @empty
                <p class="text-xs text-slate-400">No activity yet.</p>
            @endforelse
        </div>
    </div>

</div>

@endsection
