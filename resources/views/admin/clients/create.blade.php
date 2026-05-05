@extends('layouts.app')

@section('title', 'Add Client')
@section('page-title', 'Add Client')
@section('page-subtitle', 'Register a new client account')

@section('header-actions')
    <a href="{{ route('admin.clients.index') }}" class="btn-secondary">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
        Back to Clients
    </a>
@endsection

@section('sidebar-links')
    @include('admin.partials.sidebar')
@endsection

@section('content')

    <div class="max-w-2xl">
        <div class="card">
            <form method="POST" action="{{ route('admin.clients.store') }}" class="space-y-6">
                @csrf

                {{-- ── Basic Info ──────────────────────────────────────────────── --}}
                <div>
                    <h3 class="font-bold text-slate-900 mb-4 pb-2 border-b border-slate-100"
                        style="font-family:'Sora',sans-serif;">Basic Information</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                        <div class="sm:col-span-2">
                            <label for="name" class="label">Client Name <span class="text-red-400">*</span></label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}"
                                placeholder="e.g. Rajesh Kumar" class="input @error('name') input-error @enderror" required>
                            @error('name')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="company" class="label">Company Name</label>
                            <input type="text" id="company" name="company" value="{{ old('company') }}"
                                placeholder="e.g. Rajesh & Co." class="input @error('company') input-error @enderror">
                            @error('company')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="industry" class="label">Industry</label>
                            <input type="text" id="industry" name="industry" value="{{ old('industry') }}"
                                placeholder="e.g. FMCG, Real Estate" class="input @error('industry') input-error @enderror">
                            @error('industry')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>
                </div>

                {{-- ── Contact ─────────────────────────────────────────────────── --}}
                <div>
                    <h3 class="font-bold text-slate-900 mb-4 pb-2 border-b border-slate-100"
                        style="font-family:'Sora',sans-serif;">Contact Details</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                        <div>
                            <label for="email" class="label">Email Address</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}"
                                placeholder="client@example.com" class="input @error('email') input-error @enderror">
                            @error('email')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="phone" class="label">Phone Number</label>
                            <input type="text" id="phone" name="phone" value="{{ old('phone') }}"
                                placeholder="+91 98765 43210" class="input @error('phone') input-error @enderror">
                            @error('phone')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="city" class="label">City</label>
                            <input type="text" id="city" name="city" value="{{ old('city') }}"
                                placeholder="e.g. Mumbai" class="input @error('city') input-error @enderror">
                            @error('city')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="state" class="label">State</label>
                            <input type="text" id="state" name="state" value="{{ old('state') }}"
                                placeholder="e.g. Maharashtra" class="input @error('state') input-error @enderror">
                            @error('state')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>
                </div>

                {{-- ── Status + Notes ──────────────────────────────────────────── --}}
                <div>
                    <h3 class="font-bold text-slate-900 mb-4 pb-2 border-b border-slate-100"
                        style="font-family:'Sora',sans-serif;">Status & Notes</h3>
                    <div class="space-y-4">

                        <div>
                            <label for="status" class="label">Status <span class="text-red-400">*</span></label>
                            <select id="status" name="status" class="input @error('status') input-error @enderror"
                                required>
                                <option value="active" @selected(old('status', 'active') === 'active')>Active</option>
                                <option value="prospect" @selected(old('status') === 'prospect')>Prospect</option>
                                <option value="inactive" @selected(old('status') === 'inactive')>Inactive</option>
                            </select>
                            @error('status')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="notes" class="label">Notes</label>
                            <textarea id="notes" name="notes" rows="3" placeholder="Any additional notes about this client…"
                                class="input resize-none @error('notes') input-error @enderror">{{ old('notes') }}</textarea>
                            @error('notes')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>
                </div>

                {{-- ── Actions ─────────────────────────────────────────────────── --}}
                <div class="flex items-center gap-3 pt-2">
                    <button type="submit" class="btn-primary">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                        </svg>
                        Add Client
                    </button>
                    <a href="{{ route('admin.clients.index') }}" class="btn-secondary">Cancel</a>
                </div>

            </form>
        </div>
    </div>

@endsection
