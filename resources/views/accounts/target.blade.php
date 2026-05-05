@extends('layouts.app')

@section('title', 'Target FY26–27')
@section('page-title', 'Target FY26–27')
@section('page-subtitle', 'Annual targets and goals for Financial Year 2026–27')

@section('sidebar-links')
    @include('accounts.partials.sidebar')
@endsection

@section('content')
    <div class="flex flex-col items-center justify-center min-h-[62vh] text-center px-4">

        <div class="relative mb-8">
            <div class="w-24 h-24 rounded-3xl flex items-center justify-center mx-auto" style="background:#fef3c7;">
                <svg class="w-12 h-12" style="color:#d97706;" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="1.5">
                    <circle cx="12" cy="12" r="10" />
                    <circle cx="12" cy="12" r="6" />
                    <circle cx="12" cy="12" r="2" />
                </svg>
            </div>
            <div class="absolute inset-0 w-24 h-24 rounded-3xl mx-auto animate-ping opacity-20" style="background:#d97706;">
            </div>
        </div>

        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold mb-4"
            style="background:#fef3c7; color:#d97706; font-family:'Sora',sans-serif;">
            <span class="w-1.5 h-1.5 rounded-full animate-pulse" style="background:#d97706;"></span>
            Coming Soon
        </span>

        <h2 class="text-3xl font-bold text-slate-900 mb-3" style="font-family:'Sora',sans-serif;">
            Target FY26–27
        </h2>

        <p class="text-slate-500 text-sm max-w-sm leading-relaxed mb-8">
            This section is currently under development.<br>
            The <strong class="text-slate-700">Target FY26–27</strong> module will be available soon.
        </p>

        <div class="w-64 mb-8">
            <div class="flex justify-between text-xs text-slate-400 mb-1.5">
                <span>Development progress</span>
                <span style="color:#d97706;">In Progress</span>
            </div>
            <div class="h-1.5 bg-slate-100 rounded-full overflow-hidden">
                <div class="h-full rounded-full" style="background:#d97706; width:35%;"></div>
            </div>
        </div>

        <a href="{{ route('accounts.dashboard') }}"
            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-medium text-white no-underline transition-all duration-200"
            style="background:#d97706;">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Back to Dashboard
        </a>
    </div>
@endsection
