<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 — Access Denied</title>
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-slate-950 flex items-center justify-center p-4">

<div class="text-center max-w-md">

    {{-- Icon --}}
    <div class="inline-flex items-center justify-center w-20 h-20 bg-red-500/10 border border-red-500/20 rounded-3xl mb-6">
        <svg class="w-9 h-9 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
            <path stroke-linecap="round" stroke-linejoin="round"
                  d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
        </svg>
    </div>

    {{-- Code --}}
    <p class="font-mono text-red-400 text-sm font-medium tracking-widest mb-3">ERROR 403</p>

    {{-- Heading --}}
    <h1 class="font-display font-bold text-white text-3xl mb-3">Access Denied</h1>

    {{-- Message --}}
    <p class="text-slate-400 text-sm mb-8 leading-relaxed">
        {{ $exception->getMessage() ?: "You don't have permission to access this area. Contact your administrator if you believe this is a mistake." }}
    </p>

    {{-- Actions --}}
    <div class="flex items-center justify-center gap-3">
        @auth
            <a href="{{ url()->previous() }}" class="btn-secondary">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Go Back
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-danger">Sign Out</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="btn-primary">Back to Login</a>
        @endauth
    </div>
</div>

</body>
</html>
