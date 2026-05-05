@extends('layouts.app')

@section('title', 'My Dashboard')
@section('page-title', 'My Dashboard')
@section('page-subtitle', 'Your personal workspace')

@section('sidebar-links')
    @include('employee.partials.sidebar')
@endsection

@section('content')
    <div class="space-y-6">

        {{-- ── Welcome Banner ──────────────────────────────────────────────────── --}}
        <div class="rounded-2xl p-6 text-white flex items-center justify-between flex-wrap gap-4"
            style="background:linear-gradient(135deg,#6366f1,#4f46e5);">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl flex items-center justify-center text-white text-xl font-bold shrink-0"
                    style="background:rgba(255,255,255,0.2);font-family:'Sora',sans-serif;">
                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                </div>
                <div>
                    <h2 class="font-bold text-xl" style="font-family:'Sora',sans-serif;">
                        Good day, {{ auth()->user()->name }}!
                    </h2>
                    <p class="text-sm mt-0.5" style="color:rgba(255,255,255,0.75);">
                        {{ auth()->user()->department ?? 'Employee' }}
                        @if (auth()->user()->employee_id)
                            · {{ auth()->user()->employee_id }}
                        @endif
                        · {{ date('l, d F Y') }}
                    </p>
                </div>
            </div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold"
                style="background:rgba(255,255,255,0.15);">
                <span class="w-1.5 h-1.5 rounded-full bg-green-400 animate-pulse"></span>
                Active
            </span>
        </div>

        {{-- ── Stat Cards ───────────────────────────────────────────────────────── --}}


        {{-- ── Quick Access Cards ───────────────────────────────────────────────── --}}




    </div>
@endsection
