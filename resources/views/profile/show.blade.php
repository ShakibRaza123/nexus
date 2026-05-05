@extends('layouts.app')

@section('title', 'My Profile')
@section('page-title', 'My Profile')
@section('page-subtitle', 'Manage your account details and security')

@section('sidebar-links')
    @if(auth()->user()->isAdmin())
        <a href="{{ route('admin.dashboard') }}" class="sidebar-link">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            Dashboard
        </a>
        <a href="{{ route('admin.users') }}" class="sidebar-link">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
            </svg>
            Manage Users
        </a>
    @elseif(auth()->user()->isHR())
        <a href="{{ route('hr.dashboard') }}" class="sidebar-link">Dashboard</a>
    @elseif(auth()->user()->isAccounts())
        <a href="{{ route('accounts.dashboard') }}" class="sidebar-link">Dashboard</a>
    @else
        <a href="{{ route('employee.dashboard') }}" class="sidebar-link">Dashboard</a>
    @endif

    <a href="{{ route('profile.show') }}" class="sidebar-link active">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
        </svg>
        My Profile
    </a>
@endsection

@section('content')

<div class="max-w-2xl space-y-6">

    {{-- Password success alert (separate key to avoid confusion with profile alert) --}}
    @if(session('password_success'))
        <div class="alert-success">
            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
            </svg>
            {{ session('password_success') }}
        </div>
    @endif

    {{-- ── Profile Info Card ────────────────────────────────────────────── --}}
    <div class="card">
        <div class="flex items-center gap-4 mb-6 pb-6 border-b border-slate-100">
            <div class="w-16 h-16 bg-brand-100 rounded-2xl flex items-center justify-center shrink-0">
                <span class="text-brand-600 text-xl font-bold font-display">
                    {{ strtoupper(substr($user->name, 0, 2)) }}
                </span>
            </div>
            <div>
                <h2 class="font-display font-bold text-slate-900 text-lg">{{ $user->name }}</h2>
                <div class="flex items-center gap-2 mt-1">
                    <span class="badge badge-{{ $user->role }}">{{ $user->role_label }}</span>
                    @if($user->employee_id)
                        <span class="text-xs font-mono text-slate-400">{{ $user->employee_id }}</span>
                    @endif
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
            @csrf @method('PUT')

            <div>
                <label for="name" class="label">Full Name</label>
                <input type="text" id="name" name="name"
                       value="{{ old('name', $user->name) }}"
                       class="input @error('name') input-error @enderror">
                @error('name')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="label">Email Address</label>
                <input type="email" id="email" value="{{ $user->email }}"
                       class="input bg-slate-50 text-slate-400 cursor-not-allowed" disabled>
                <p class="mt-1 text-xs text-slate-400">Email cannot be changed. Contact admin if needed.</p>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="label">Employee ID</label>
                    <input type="text" value="{{ $user->employee_id ?? '—' }}"
                           class="input bg-slate-50 font-mono text-slate-400 cursor-not-allowed" disabled>
                </div>
                <div>
                    <label for="department" class="label">Department</label>
                    <input type="text" id="department" name="department"
                           value="{{ old('department', $user->department) }}"
                           placeholder="Your department"
                           class="input @error('department') input-error @enderror">
                    @error('department')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="pt-2">
                <button type="submit" class="btn-primary">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                    Save Profile
                </button>
            </div>
        </form>
    </div>

    {{-- ── Change Password Card ─────────────────────────────────────────── --}}
    <div class="card">
        <h3 class="font-display font-bold text-slate-900 mb-1">Change Password</h3>
        <p class="text-xs text-slate-400 mb-5">Choose a strong password with letters and numbers. Saving will sign out all other devices.</p>

        <form method="POST" action="{{ route('profile.password') }}" class="space-y-4">
            @csrf @method('PUT')

            <div>
                <label for="current_password" class="label">Current Password</label>
                <input type="password" id="current_password" name="current_password"
                       placeholder="Your existing password"
                       class="input @error('current_password') input-error @enderror">
                @error('current_password')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="new_password" class="label">New Password</label>
                    <input type="password" id="new_password" name="password"
                           placeholder="Min. 8 characters"
                           class="input @error('password') input-error @enderror">
                    @error('password')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="password_confirmation" class="label">Confirm New Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation"
                           placeholder="Repeat new password"
                           class="input">
                </div>
            </div>

            <div class="pt-2">
                <button type="submit" class="btn-primary">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                    </svg>
                    Update Password
                </button>
            </div>
        </form>
    </div>

    {{-- ── Account Info Card ────────────────────────────────────────────── --}}
    <div class="card">
        <h3 class="font-display font-bold text-slate-900 mb-4">Account Details</h3>
        <dl class="grid grid-cols-2 gap-x-6 gap-y-3 text-sm">
            <div>
                <dt class="label">Account Created</dt>
                <dd class="text-slate-700">{{ $user->created_at->format('d M Y') }}</dd>
            </div>
            <div>
                <dt class="label">Last Updated</dt>
                <dd class="text-slate-700">{{ $user->updated_at->diffForHumans() }}</dd>
            </div>
            <div>
                <dt class="label">Account Status</dt>
                <dd>
                    <span class="badge {{ $user->is_active ? 'badge-active' : 'badge-inactive' }}">
                        {{ $user->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </dd>
            </div>
            <div>
                <dt class="label">Role</dt>
                <dd><span class="badge badge-{{ $user->role }}">{{ $user->role_label }}</span></dd>
            </div>
        </dl>
    </div>

</div>

@endsection
