@extends('layouts.app')

@section('title', $client->name)
@section('page-title', $client->name)
@section('page-subtitle', $client->company ?? 'Client Details')

@section('header-actions')
    <a href="{{ route('admin.clients.edit', $client) }}" class="btn-primary">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
        </svg>
        Edit Client
    </a>
    <a href="{{ route('admin.clients.index') }}" class="btn-secondary">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
        All Clients
    </a>
@endsection

@section('sidebar-links')
    @include('admin.partials.sidebar')
@endsection

@section('content')

    <div class="max-w-2xl space-y-5">

        {{-- ── Profile Card ────────────────────────────────────────────────────── --}}
        <div class="card">
            <div class="flex items-center gap-5">
                <div class="w-16 h-16 rounded-2xl flex items-center justify-center text-white text-xl font-bold shrink-0"
                    style="background:linear-gradient(135deg,#6366f1,#8b5cf6);font-family:'Sora',sans-serif;">
                    {{ $client->initials }}
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-3 flex-wrap">
                        <h2 class="font-bold text-slate-900 text-xl" style="font-family:'Sora',sans-serif;">
                            {{ $client->name }}
                        </h2>
                        <span
                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                        @if ($client->status === 'active') bg-green-100 text-green-700
                        @elseif($client->status === 'prospect') bg-amber-100 text-amber-700
                        @else bg-red-100 text-red-600 @endif">
                            {{ $client->status_label }}
                        </span>
                    </div>
                    @if ($client->company)
                        <p class="text-slate-500 text-sm mt-0.5">{{ $client->company }}</p>
                    @endif
                    @if ($client->industry)
                        <p class="text-xs text-slate-400 mt-0.5">{{ $client->industry }}</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- ── Contact Details ─────────────────────────────────────────────────── --}}
        <div class="card">
            <h3 class="font-bold text-slate-900 mb-4" style="font-family:'Sora',sans-serif;">Contact Details</h3>
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">

                <div>
                    <dt class="label">Email</dt>
                    <dd class="text-slate-800">
                        @if ($client->email)
                            <a href="mailto:{{ $client->email }}" class="text-indigo-600 hover:underline">
                                {{ $client->email }}
                            </a>
                        @else
                            <span class="text-slate-300">Not provided</span>
                        @endif
                    </dd>
                </div>

                <div>
                    <dt class="label">Phone</dt>
                    <dd class="text-slate-800">
                        @if ($client->phone)
                            <a href="tel:{{ $client->phone }}" class="text-indigo-600 hover:underline">
                                {{ $client->phone }}
                            </a>
                        @else
                            <span class="text-slate-300">Not provided</span>
                        @endif
                    </dd>
                </div>

                <div>
                    <dt class="label">City</dt>
                    <dd class="text-slate-800">{{ $client->city ?? '—' }}</dd>
                </div>

                <div>
                    <dt class="label">State</dt>
                    <dd class="text-slate-800">{{ $client->state ?? '—' }}</dd>
                </div>

            </dl>
        </div>

        {{-- ── Notes ───────────────────────────────────────────────────────────── --}}
        @if ($client->notes)
            <div class="card">
                <h3 class="font-bold text-slate-900 mb-3" style="font-family:'Sora',sans-serif;">Notes</h3>
                <p class="text-slate-600 text-sm leading-relaxed">{{ $client->notes }}</p>
            </div>
        @endif

        {{-- ── Meta ────────────────────────────────────────────────────────────── --}}
        <div class="card">
            <h3 class="font-bold text-slate-900 mb-4" style="font-family:'Sora',sans-serif;">Record Info</h3>
            <dl class="grid grid-cols-2 sm:grid-cols-3 gap-4 text-sm">
                <div>
                    <dt class="label">Added By</dt>
                    <dd class="text-slate-800">{{ $client->createdBy->name }}</dd>
                </div>
                <div>
                    <dt class="label">Added On</dt>
                    <dd class="text-slate-800">{{ $client->created_at->format('d M Y') }}</dd>
                </div>
                <div>
                    <dt class="label">Last Updated</dt>
                    <dd class="text-slate-800">{{ $client->updated_at->diffForHumans() }}</dd>
                </div>
            </dl>
        </div>

        {{-- ── Danger Zone ─────────────────────────────────────────────────────── --}}
        <div class="card border border-red-100">
            <h3 class="font-bold text-red-600 mb-1 text-sm" style="font-family:'Sora',sans-serif;">Danger Zone</h3>
            <p class="text-xs text-slate-400 mb-4">Permanently delete this client. This action cannot be undone.</p>
            <form method="POST" action="{{ route('admin.clients.destroy', $client) }}"
                onsubmit="return confirm('Delete {{ addslashes($client->name) }}? This cannot be undone.')">
                @csrf @method('DELETE')
                <button type="submit" class="btn-danger text-xs px-4 py-2">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                    Delete Client
                </button>
            </form>
        </div>

    </div>

@endsection
