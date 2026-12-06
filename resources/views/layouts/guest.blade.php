<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-mono text-[#00ff41] antialiased cyber-bg">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 px-4">
            <div class="mb-4 text-center">
                <a href="/" class="inline-flex items-center gap-2 font-mono text-xl font-bold tracking-widest text-[#00ff41] drop-shadow-[0_0_8px_rgba(0,255,65,0.6)]">
                    <span class="inline-block w-2.5 h-2.5 rounded-full bg-[#00ff41] animate-pulse"></span>
                    <span>&gt;_ FINSEC_OPS // AUTH</span>
                </a>
            </div>

            <!-- Ventana de Terminal -->
            <div class="w-full sm:max-w-md terminal-window rounded-lg overflow-hidden">
                <!-- Barra superior de la terminal -->
                <div class="flex items-center justify-between px-4 py-2.5 bg-black/80 border-b border-green-500/30">
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-rose-500/80"></span>
                        <span class="w-3 h-3 rounded-full bg-amber-400/80"></span>
                        <span class="w-3 h-3 rounded-full bg-[#00ff41]/80"></span>
                    </div>
                    <span class="text-xs font-mono text-green-400/80 tracking-wider">
                        root@finsec-ops:~/auth$
                    </span>
                    <span class="text-[10px] font-mono text-green-500/50">SSH</span>
                </div>

                <!-- Contenido del formulario -->
                <div class="px-6 py-6">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
