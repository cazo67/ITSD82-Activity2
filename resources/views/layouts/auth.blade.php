<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ $title ?? 'Auth' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 flex items-center justify-center p-4">
    <div class="w-full max-w-6xl bg-white rounded-3xl shadow-soft overflow-hidden grid lg:grid-cols-2">
        {{-- LEFT PANEL --}}
        <div class="relative hidden lg:flex flex-col justify-between p-10 text-white bg-auth-brand">
            <div class="flex items-start justify-between">
                <div class="text-4xl font-bold leading-none">✳</div>
                <div class="h-10 w-10 rounded-2xl bg-white/15 backdrop-blur"></div>
            </div>

            <div class="space-y-3">
                <p class="text-sm/6 opacity-90">Welcome to</p>
                <h2 class="text-3xl font-semibold leading-tight">
                    Your personal hub for clarity and productivity
                </h2>
                <p class="text-sm opacity-85 max-w-md">
                    Track tasks, notes, and projects in one place — simple, clean, and fast.
                </p>
            </div>

            <div class="text-xs opacity-80">
                Built for Laboratory Activity 2 — Manual Auth + Unique UI
            </div>

            {{-- subtle glow blobs for uniqueness --}}
            <div class="pointer-events-none absolute -top-24 -left-24 h-72 w-72 rounded-full bg-white/10 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-28 -right-28 h-80 w-80 rounded-full bg-black/10 blur-3xl"></div>
        </div>

        {{-- RIGHT PANEL --}}
        <div class="p-8 md:p-10">
            {{ $slot }}
        </div>
    </div>
</body>
</html>
