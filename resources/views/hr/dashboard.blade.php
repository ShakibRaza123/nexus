@extends('layouts.app')

@section('title', 'HR Dashboard')
@section('page-title', 'HR Dashboard')
@section('page-subtitle', 'Human Resources workspace')

@section('sidebar-links')
    <a href="{{ route('hr.dashboard') }}" class="sidebar-link active">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
        </svg>
        Dashboard
    </a>
@endsection

@section('content')

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Welcome Card --}}
    <div class="lg:col-span-3 card bg-gradient-to-br from-emerald-600 to-teal-700 border-0 text-white">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 bg-white/20 rounded-2xl flex items-center justify-center">
                <svg class="w-7 h-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <div>
                <h2 class="font-display font-bold text-xl">Welcome, {{ auth()->user()->name }}</h2>
                <p class="text-emerald-100 text-sm mt-0.5">HR Manager · {{ date('l, d F Y') }}</p>
            </div>
        </div>
    </div>

    {{-- Quick Action Cards --}}
    @foreach([
        ['title' => 'Employee Records', 'desc' => 'View and manage personnel files', 'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', 'color' => 'bg-emerald-50 text-emerald-600'],
        ['title' => 'Leave Requests', 'desc' => 'Review pending leave applications', 'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z', 'color' => 'bg-sky-50 text-sky-600'],
        ['title' => 'Payroll Summary', 'desc' => 'Current period payroll overview', 'icon' => 'M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z', 'color' => 'bg-amber-50 text-amber-600'],
    ] as $item)
        <div class="card hover:shadow-md transition-shadow cursor-pointer">
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 {{ $item['color'] }} rounded-xl flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/>
                    </svg>
                </div>
                <div>
                    <p class="font-medium text-slate-900">{{ $item['title'] }}</p>
                    <p class="text-xs text-slate-400 mt-0.5">{{ $item['desc'] }}</p>
                </div>
            </div>
        </div>
    @endforeach

</div>

@endsection
