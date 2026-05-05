<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 — Page Not Found</title>
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-slate-950 flex items-center justify-center p-4">

<div class="text-center max-w-md">
    <p class="font-mono text-brand-400 text-sm font-medium tracking-widest mb-3">ERROR 404</p>
    <h1 class="font-display font-bold text-white text-3xl mb-3">Page Not Found</h1>
    <p class="text-slate-400 text-sm mb-8">The page you're looking for doesn't exist or has been moved.</p>
    @auth
        <a href="{{ url()->previous() }}" class="btn-primary">Go Back</a>
    @else
        <a href="{{ route('login') }}" class="btn-primary">Back to Login</a>
    @endauth
</div>

</body>
</html>
