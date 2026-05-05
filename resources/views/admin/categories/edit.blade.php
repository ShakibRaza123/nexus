@extends('layouts.app')

@section('title', 'Edit Category')
@section('page-title', 'Edit Category')
@section('page-subtitle', 'Update category name')

@section('header-actions')
    <a href="{{ route('admin.categories.index') }}" class="btn-secondary">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
        Back
    </a>
@endsection

@section('sidebar-links')
    @include('admin.partials.sidebar')
@endsection

@section('content')

    <div class="max-w-md space-y-5">

        {{-- Edit Form --}}
        <div class="card">

            <div class="flex items-center gap-3 mb-6 pb-5 border-b border-slate-100">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0" style="background:#ede9fe;">
                    <svg class="w-5 h-5" style="color:#7c3aed;" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                </div>
                <div>
                    <p class="font-bold text-slate-900 text-sm" style="font-family:'Sora',sans-serif;">
                        Editing: {{ $category->name }}
                    </p>
                    <p class="text-xs text-slate-400 mt-0.5">Update the category name below</p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.categories.update', $category) }}">
                @csrf @method('PUT')

                <div class="mb-5">
                    <label for="name" class="label">
                        Category Name <span class="text-red-400">*</span>
                    </label>
                    <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}" autofocus
                        class="input @error('name') input-error @enderror" required>
                    @error('name')
                        <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center gap-3">
                    <button type="submit" class="btn-primary">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        Save Changes
                    </button>
                    <a href="{{ route('admin.categories.index') }}" class="btn-secondary">Cancel</a>
                </div>
            </form>
        </div>

        {{-- Danger Zone --}}
        <div class="card border border-red-100">
            <p class="font-bold text-red-600 text-sm mb-1" style="font-family:'Sora',sans-serif;">
                Danger Zone
            </p>
            <p class="text-xs text-slate-400 mb-4">
                Permanently delete this category. This cannot be undone.
            </p>
            <form method="POST" action="{{ route('admin.categories.destroy', $category) }}"
                onsubmit="return confirm('Delete \'{{ addslashes($category->name) }}\'? This cannot be undone.')">
                @csrf @method('DELETE')
                <button type="submit" class="btn-danger text-xs px-4 py-2">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                    Delete Category
                </button>
            </form>
        </div>

    </div>

@endsection
