@extends('layouts.app')

@section('title', 'Checklist')
@section('page-title', 'Checklist')
@section('page-subtitle', 'Tasks, compliance and audit checklist — FY 2026–27')

@section('sidebar-links')
    @include('accounts.partials.sidebar')
@endsection

@section('content')
    <div class="flex flex-col items-center justify-center min-h-[62vh] text-center px-4">

        <div class="relative mb-8">
            <div class="w-24 h-24 rounded-3xl flex items-center justify-center mx-auto" style="background:#dcfce7;">
                <svg class="w-12 h-12" style="color:#16a34a;" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                </svg>
            </div>
            <div class="absolute inset-0 w-24 h-24 rounded-3xl mx-auto animate-ping opacity-20" style="background:#16a34a;">
            </div>
        </div>

        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold mb-4"
            style="background:#dcfce7; color:#16a34a; font-family:'Sora',sans-serif;">
            <span class="w-1.5 h-1.5 rounded-full animate-pulse" style="background:#16a34a;"></span>
            Coming Soon
        </span>

        <h2 class="text-3xl font-bold text-slate-900 mb-3" style="font-family:'Sora',sans-serif;">Checklist</h2>

        <p class="text-slate-500 text-sm max-w-sm leading-relaxed mb-8">
            This section is currently under development.<br>
            The <strong class="text-slate-700">Checklist</strong> module will be available soon.
        </p>

        <div class="w-64 mb-8">
            <div class="flex justify-between text-xs text-slate-400 mb-1.5">
                <span>Development progress</span>
                <span style="color:#16a34a;">In Progress</span>
            </div>
            <div class="h-1.5 bg-slate-100 rounded-full overflow-hidden">
                <div class="h-full rounded-full" style="background:#16a34a; width:20%;"></div>
            </div>
        </div>

        <a href="{{ route('accounts.dashboard') }}"
            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-medium text-white no-underline"
            style="background:#16a34a;">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Back to Dashboard
        </a>
    </div>
@endsection
