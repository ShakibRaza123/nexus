@extends('layouts.app')

@section('title', 'Add Quarter1')
@section('page-title', 'Add Quarter1')
@section('page-subtitle', 'Enter projected & actual Quarter1 for a client')

@section('header-actions')
    <a href="{{ route('admin.quarter1.index') }}" class="btn-secondary">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
        Back to Quarter1
    </a>
@endsection

@section('sidebar-links')
    @include('admin.partials.sidebar')
@endsection

@section('content')

    <div class="max-w-2xl">
        <div class="card">

            {{-- Card heading --}}
            <div class="flex items-center gap-3 mb-6 pb-5 border-b border-slate-100">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0" style="background:#dcfce7;">
                    <svg class="w-5 h-5" style="color:#16a34a;" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <p class="font-bold text-slate-900 text-sm" style="font-family:'Sora',sans-serif;">
                        New Quarter1 Entry
                    </p>
                    <p class="text-xs text-slate-400 mt-0.5">Fill in projected values. Actuals can be updated later.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.quarter1.store') }}" class="space-y-6">
                @csrf

                {{-- ── Assignment ──────────────────────────────────────────────── --}}
                <div>
                    <h3 class="font-bold text-slate-900 mb-4 pb-2 border-b border-slate-100 text-sm"
                        style="font-family:'Sora',sans-serif;">Assignment</h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                        <div>
                            <label class="label">Client <span class="text-red-400">*</span></label>
                            <select name="client_id" class="input @error('client_id') input-error @enderror" required>
                                <option value="">Select client…</option>
                                @foreach ($clients as $c)
                                    <option value="{{ $c->id }}" @selected(old('client_id') == $c->id)>
                                        {{ $c->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('client_id')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="label">Category</label>
                            <select name="category_id" class="input @error('category_id') input-error @enderror">
                                <option value="">Select category…</option>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->id }}" @selected(old('category_id') == $cat->id)>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label class="label">Assign Employee <span class="text-red-400">*</span></label>
                            <select name="user_id" class="input @error('user_id') input-error @enderror" required>
                                <option value="">Select employee…</option>
                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}" @selected(old('user_id') == $user->id)>
                                        {{ $user->name }}
                                        @if ($user->department)
                                            — {{ $user->department }}
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                            @error('user_id')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    {{-- Client Total checkbox --}}
                    <div class="mt-4 flex items-center gap-3 p-3 rounded-xl border border-slate-100"
                        style="background:#fafafa;">
                        <input type="checkbox" id="is_total" name="is_total" value="1" @checked(old('is_total'))
                            class="w-4 h-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                        <label for="is_total" class="text-sm text-slate-700 cursor-pointer">
                            <span class="font-medium">Mark as Client Total Row</span>
                            <span class="text-slate-400 text-xs block mt-0.5">
                                This row represents the aggregated total for the client
                            </span>
                        </label>
                    </div>
                </div>

                {{-- ── Q1 Projected ─────────────────────────────────────────────── --}}
                <div>
                    <h3 class="font-bold text-slate-900 mb-4 pb-2 border-b border-slate-100 text-sm"
                        style="font-family:'Sora',sans-serif;">
                        Q1 — NSR Projected
                        <span class="text-slate-400 font-normal ml-1 text-xs">Apr–Jun 2026</span>
                    </h3>
                    <div>
                        <label class="label">Q1 NSR Projected</label>
                        <div class="relative">
                            <span
                                class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-sm font-medium">₹</span>
                            <input type="number" name="q1_projected" value="{{ old('q1_projected', 0) }}" placeholder="0"
                                class="input pl-8 @error('q1_projected') input-error @enderror">
                        </div>
                        @error('q1_projected')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- ── Monthly Projections ───────────────────────────────────────── --}}
                <div>
                    <h3 class="font-bold text-slate-900 mb-4 pb-2 border-b border-slate-100 text-sm"
                        style="font-family:'Sora',sans-serif;">
                        Monthly Projections
                    </h3>

                    <div class="space-y-4">

                        {{-- April --}}
                        <div class="p-4 rounded-xl border border-slate-100" style="background:#f8fafc;">
                            <p class="text-xs font-semibold text-slate-600 uppercase tracking-wider mb-3">
                                April 2026
                            </p>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="label">Projected</label>
                                    <div class="relative">
                                        <span
                                            class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-sm">₹</span>
                                        <input type="number" name="apr_projected" value="{{ old('apr_projected', 0) }}"
                                            class="input pl-8 @error('apr_projected') input-error @enderror">
                                    </div>
                                </div>
                                <div>
                                    <label class="label">Actuals</label>
                                    <div class="relative">
                                        <span
                                            class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-sm">₹</span>
                                        <input type="number" name="apr_actual" value="{{ old('apr_actual', 0) }}"
                                            class="input pl-8 @error('apr_actual') input-error @enderror">
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- May --}}
                        <div class="p-4 rounded-xl border border-slate-100" style="background:#f8fafc;">
                            <p class="text-xs font-semibold text-slate-600 uppercase tracking-wider mb-3">
                                May 2026
                            </p>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="label">Projected</label>
                                    <div class="relative">
                                        <span
                                            class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-sm">₹</span>
                                        <input type="number" name="may_projected" value="{{ old('may_projected', 0) }}"
                                            class="input pl-8 @error('may_projected') input-error @enderror">
                                    </div>
                                </div>
                                <div>
                                    <label class="label">Actuals</label>
                                    <div class="relative">
                                        <span
                                            class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-sm">₹</span>
                                        <input type="number" name="may_actual" value="{{ old('may_actual', 0) }}"
                                            class="input pl-8 @error('may_actual') input-error @enderror">
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- June --}}
                        <div class="p-4 rounded-xl border border-slate-100" style="background:#f8fafc;">
                            <p class="text-xs font-semibold text-slate-600 uppercase tracking-wider mb-3">
                                June 2026
                            </p>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="label">Projected</label>
                                    <div class="relative">
                                        <span
                                            class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-sm">₹</span>
                                        <input type="number" name="jun_projected" value="{{ old('jun_projected', 0) }}"
                                            class="input pl-8 @error('jun_projected') input-error @enderror">
                                    </div>
                                </div>
                                <div>
                                    <label class="label">Actuals</label>
                                    <div class="relative">
                                        <span
                                            class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-sm">₹</span>
                                        <input type="number" name="jun_actual" value="{{ old('jun_actual', 0) }}"
                                            class="input pl-8 @error('jun_actual') input-error @enderror">
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                {{-- ── Actions ─────────────────────────────────────────────────── --}}
                <div class="flex items-center gap-3 pt-2">
                    <button type="submit" class="btn-primary flex-1">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        Save Quarter1
                    </button>
                    <a href="{{ route('admin.quarter1.index') }}" class="btn-secondary">Cancel</a>
                </div>

            </form>
        </div>
    </div>

@endsection
