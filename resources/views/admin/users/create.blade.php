@extends('layouts.app')

@section('title', 'Create User')
@section('page-title', 'Create User')
@section('page-subtitle', 'Add a new user account and assign a role')

@section('header-actions')
    <a href="{{ route('admin.users') }}" class="btn-secondary">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Back to Users
    </a>
@endsection

@section('sidebar-links')
    @include('admin.partials.sidebar')
@endsection

@section('content')

<div class="max-w-2xl">
    <div class="card">
        <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-6">
            @csrf

            {{-- Section: Identity --}}
            <div>
                <h3 class="font-display font-bold text-slate-900 mb-4 pb-2 border-b border-slate-100">Identity</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                    <div class="sm:col-span-2">
                        <label for="name" class="label">Full Name <span class="text-red-400">*</span></label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}"
                               placeholder="e.g. Priya Sharma"
                               class="input @error('name') input-error @enderror" required>
                        @error('name')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="label">Email Address <span class="text-red-400">*</span></label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                               placeholder="priya@xyz.com"
                               class="input @error('email') input-error @enderror" required>
                        @error('email')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="employee_id" class="label">Employee ID</label>
                        <input type="text" id="employee_id" name="employee_id" value="{{ old('employee_id') }}"
                               placeholder="e.g. EMP-001"
                               class="input font-mono @error('employee_id') input-error @enderror">
                        @error('employee_id')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="department" class="label">Department</label>
                        <input type="text" id="department" name="department" value="{{ old('department') }}"
                               placeholder="e.g. Finance, Marketing, Operations"
                               class="input @error('department') input-error @enderror">
                        @error('department')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Section: Access --}}
            <div>
                <h3 class="font-display font-bold text-slate-900 mb-4 pb-2 border-b border-slate-100">Access & Role</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                    <div>
                        <label for="role" class="label">Role <span class="text-red-400">*</span></label>
                        <select id="role" name="role"
                                class="input @error('role') input-error @enderror" required>
                            <option value="" disabled @selected(!old('role'))>Select role…</option>
                            <option value="admin"    @selected(old('role') === 'admin')>Administrator</option>
                            <option value="hr"       @selected(old('role') === 'hr')>HR Manager</option>
                            <option value="accounts" @selected(old('role') === 'accounts')>Accounts</option>
                            <option value="employee" @selected(old('role') === 'employee')>Employee</option>
                        </select>
                        @error('role')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-end pb-0.5">
                        <label class="flex items-center gap-2.5 cursor-pointer">
                            <input type="checkbox" name="is_active" value="1"
                                   @checked(old('is_active', true))
                                   class="w-4 h-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                            <span class="text-sm text-slate-700">Active account</span>
                        </label>
                    </div>
                </div>
            </div>

            {{-- Section: Password --}}
            <div>
                <h3 class="font-display font-bold text-slate-900 mb-4 pb-2 border-b border-slate-100">Password</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                    <div>
                        <label for="password" class="label">Password <span class="text-red-400">*</span></label>
                        <input type="password" id="password" name="password"
                               placeholder="Min. 8 characters"
                               class="input @error('password') input-error @enderror" required>
                        @error('password')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="label">Confirm Password <span class="text-red-400">*</span></label>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                               placeholder="Repeat password"
                               class="input" required>
                    </div>
                </div>
                <p class="mt-2 text-xs text-slate-400">Must be at least 8 characters with letters and numbers.</p>
            </div>

            {{-- Actions --}}
            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="btn-primary">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    Create User
                </button>
                <a href="{{ route('admin.users') }}" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

@endsection
