@extends('layouts.app')

@section('title', 'Add Category')
@section('page-title', 'Add Category')
@section('page-subtitle', 'Create a new category')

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

    <div class="max-w-md">
        <div class="card">

            <div class="flex items-center gap-3 mb-6 pb-5 border-b border-slate-100">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0" style="background:#ede9fe;">
                    <svg class="w-5 h-5" style="color:#7c3aed;" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z" />
                    </svg>
                </div>
                <div>
                    <p class="font-bold text-slate-900 text-sm" style="font-family:'Sora',sans-serif;">
                        New Category
                    </p>
                    <p class="text-xs text-slate-400 mt-0.5">Enter a unique category name</p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.categories.store') }}">
                @csrf

                <div class="mb-5">
                    <label for="name" class="label">
                        Category Name <span class="text-red-400">*</span>
                    </label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}"
                        placeholder="e.g. Digital Marketing" autofocus class="input @error('name') input-error @enderror"
                        required>
                    @error('name')
                        <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center gap-3">
                    <button type="submit" class="btn-primary">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                        </svg>
                        Add Category
                    </button>
                    <a href="{{ route('admin.categories.index') }}" class="btn-secondary">Cancel</a>
                </div>
            </form>

        </div>
    </div>

@endsection
