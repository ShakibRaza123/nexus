@extends('layouts.app')

@section('title', 'Activity Log')
@section('page-title', 'Activity Log')
@section('page-subtitle', 'Complete audit trail of admin and user actions')

@section('sidebar-links')
    @include('admin.partials.sidebar')
@endsection

@section('content')

    <div class="card p-0 overflow-hidden">
        <table class="w-full">
            <thead class="bg-slate-50 border-b border-slate-100">
                <tr>
                    <th class="table-head">Action</th>
                    <th class="table-head">Performed By</th>
                    <th class="table-head hidden md:table-cell">Subject</th>
                    <th class="table-head hidden lg:table-cell">IP Address</th>
                    <th class="table-head hidden lg:table-cell">Note</th>
                    <th class="table-head">When</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($logs as $log)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="table-cell">
                            <span class="badge {{ $log->action_color }}">{{ $log->action_label }}</span>
                        </td>
                        <td class="table-cell">
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 bg-brand-100 rounded-md flex items-center justify-center shrink-0">
                                    <span class="text-brand-600 text-xs font-bold font-display">
                                        {{ strtoupper(substr($log->user->name, 0, 1)) }}
                                    </span>
                                </div>
                                <span class="text-sm text-slate-700">{{ $log->user->name }}</span>
                            </div>
                        </td>
                        <td class="table-cell hidden md:table-cell text-slate-500">
                            {{ $log->subject ?? '—' }}
                        </td>
                        <td class="table-cell hidden lg:table-cell">
                            <span class="font-mono text-xs text-slate-400">{{ $log->ip_address ?? '—' }}</span>
                        </td>
                        <td class="table-cell hidden lg:table-cell text-slate-500 text-xs">
                            {{ $log->note ?? '—' }}
                        </td>
                        <td class="table-cell text-slate-400 text-xs whitespace-nowrap">
                            <span title="{{ $log->created_at->format('d M Y, H:i:s') }}">
                                {{ $log->created_at->diffForHumans() }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="table-cell text-center py-12 text-slate-400">
                            No activity recorded yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if ($logs->hasPages())
            <div class="px-6 py-4 border-t border-slate-100 flex items-center justify-between">
                <p class="text-xs text-slate-400">
                    Showing {{ $logs->firstItem() }}–{{ $logs->lastItem() }} of {{ $logs->total() }} entries
                </p>
                {{ $logs->links() }}
            </div>
        @endif
    </div>

@endsection
