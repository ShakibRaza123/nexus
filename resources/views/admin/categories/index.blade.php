    @extends('layouts.app')

    @section('title', 'Categories')
    @section('page-title', 'Categories')
    @section('page-subtitle', 'Manage all categories')

    @section('header-actions')
        <a href="{{ route('admin.categories.create') }}" class="btn-primary">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            Add Category
        </a>
    @endsection

    @section('sidebar-links')
        @include('admin.partials.sidebar')
    @endsection

    @section('content')

        {{-- ── Stat Card ────────────────────────────────────────────────────────────── --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
            <div class="stat-card">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0" style="background:#ede9fe;">
                    <svg class="w-5 h-5" style="color:#7c3aed;" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z" />
                    </svg>
                </div>
                <div>
                    <p class="text-2xl font-bold text-slate-900" style="font-family:'Sora',sans-serif;">
                        {{ $total }}
                    </p>
                    <p class="text-xs text-slate-400 mt-0.5">Total Categories</p>
                </div>
            </div>
        </div>

        {{-- ── Search ───────────────────────────────────────────────────────────────── --}}
        <div class="card mb-6">
            <form method="GET" action="{{ route('admin.categories.index') }}" class="flex gap-3">
                <div class="flex-1">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search categories…"
                        class="input">
                </div>
                <button type="submit" class="btn-primary px-6">Search</button>
                @if (request('search'))
                    <a href="{{ route('admin.categories.index') }}" class="btn-secondary">Clear</a>
                @endif
            </form>
        </div>

        {{-- ── Table ────────────────────────────────────────────────────────────────── --}}
        <div class="card p-0 overflow-hidden">
            <table class="w-full">
                <thead class="border-b border-slate-100" style="background:#f8fafc;">
                    <tr>
                        <th class="table-head">#</th>
                        <th class="table-head">Category Name</th>
                        <th class="table-head hidden md:table-cell">Added By</th>
                        <th class="table-head hidden md:table-cell">Created On</th>
                        <th class="table-head text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($categories as $category)
                        <tr class="hover:bg-slate-50/50 transition-colors">

                            {{-- # --}}
                            <td class="table-cell text-slate-400 text-xs w-12">
                                {{ $categories->firstItem() + $loop->index }}
                            </td>

                            {{-- Name --}}
                            <td class="table-cell">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl flex items-center justify-center text-xs font-bold text-white shrink-0"
                                        style="background:linear-gradient(135deg,#7c3aed,#6366f1);font-family:'Sora',sans-serif;">
                                        {{ $category->initials }}
                                    </div>
                                    <p class="font-medium text-slate-900 text-sm">{{ $category->name }}</p>
                                </div>
                            </td>

                            {{-- Added By --}}
                            <td class="table-cell hidden md:table-cell text-slate-400 text-xs">
                                {{ $category->createdBy->name }}
                            </td>

                            {{-- Date --}}
                            <td class="table-cell hidden md:table-cell text-slate-400 text-xs">
                                {{ $category->created_at->format('d M Y') }}
                            </td>

                            {{-- Actions --}}
                            <td class="table-cell text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('admin.categories.edit', $category) }}"
                                        class="btn-ghost py-1.5 px-3 text-xs">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}"
                                        onsubmit="return confirm('Delete \'{{ addslashes($category->name) }}\'?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn-danger py-1.5 px-3 text-xs">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="table-cell text-center py-16">
                                <div class="flex flex-col items-center gap-3">
                                    <div class="w-14 h-14 bg-slate-100 rounded-2xl flex items-center justify-center">
                                        <svg class="w-7 h-7 text-slate-300" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z" />
                                        </svg>
                                    </div>
                                    <p class="text-slate-400 text-sm">No categories found.</p>
                                    <a href="{{ route('admin.categories.create') }}" class="btn-primary text-xs px-4 py-2">
                                        Add First Category
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            @if ($categories->hasPages())
                <div class="px-6 py-4 border-t border-slate-100 flex items-center justify-between">
                    <p class="text-xs text-slate-400">
                        Showing {{ $categories->firstItem() }}–{{ $categories->lastItem() }}
                        of {{ $categories->total() }} categories
                    </p>
                    {{ $categories->links() }}
                </div>
            @endif
        </div>

    @endsection
