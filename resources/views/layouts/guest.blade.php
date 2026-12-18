@php
    $orgName = \App\Support\AppSettings::get('org_name', config('app.name'));
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? $orgName }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen bg-canvas text-[15px] text-ink">
    <div class="relative flex min-h-screen items-center justify-center px-4 py-12">
        <div class="relative w-full max-w-md">
            <div class="mb-8 flex flex-col items-center text-center">
                <div class="mb-3 flex size-11 items-center justify-center rounded-2xl bg-ink font-mono text-sm font-semibold text-canvas shadow-xs">
                    {{ mb_strtoupper(mb_substr($orgName, 0, 2)) }}
                </div>
                <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ $orgName }}</h1>
                <p class="mt-1 text-xs font-medium text-muted">Portfolio Management System</p>
            </div>

            <div class="rounded-3xl border border-line bg-surface p-7 shadow-xs sm:p-8">
                {{ $slot }}
            </div>
        </div>
    </div>
    {{-- Served by the app's own Livewire route: no third-party CDN executes here. --}}
    @livewireScripts
</body>
</html>
