<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Каток') — {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=onest:400,500,600,700&display=swap" rel="stylesheet" />
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        colors: {
                            primary: { 50: '#f0f9ff', 100: '#e0f2fe', 200: '#bae6fd', 300: '#7dd3fc', 400: '#38bdf8', 500: '#0ea5e9', 600: '#0284c7', 700: '#0369a1', 800: '#075985', 900: '#0c4a6e' },
                            surface: { 50: '#f8fafc', 100: '#f1f5f9', 200: '#e2e8f0' }
                        },
                        boxShadow: { 'card': '0 4px 24px -2px rgba(0,0,0,0.08)', 'card-hover': '0 12px 32px -4px rgba(0,0,0,0.12)' }
                    }
                }
            }
        </script>
        <style type="text/tailwindcss">
            @keyframes fadeIn { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }
            .animate-fade-in { animation: fadeIn 0.5s ease-out forwards; }
        </style>
    @endif
    @stack('styles')
</head>
<body class="font-sans antialiased bg-surface-50 text-slate-800 min-h-screen flex flex-col">
    <header class="sticky top-0 z-50 bg-white/90 backdrop-blur-md border-b border-slate-200/80 shadow-sm">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 md:h-20">
                <a href="{{ route('home') }}" class="flex items-center gap-2 transition-opacity duration-250 hover:opacity-80">
                    <span class="text-xl font-bold text-primary-600">Каток</span>
                </a>
                <nav class="flex items-center gap-2 md:gap-4">
                    <a href="{{ route('home') }}#prices" class="hidden sm:inline-flex text-sm font-medium text-slate-600 hover:text-primary-600 transition-colors duration-200 py-2 px-3 rounded-lg hover:bg-primary-50">Услуги</a>
                    <a href="{{ route('order.create') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-primary-500 text-white text-sm font-semibold py-3 px-5 md:py-3 md:px-6 shadow-md hover:bg-primary-600 hover:shadow-lg hover:-translate-y-0.5 active:translate-y-0 transition-all duration-250">
                        Купить билет
                    </a>
                </nav>
            </div>
        </div>
    </header>

    <main class="flex-1">
        @if(session('success'))
            <div class="max-w-6xl mx-auto px-4 py-4">
                <div class="rounded-xl bg-green-50 border border-green-200 text-green-800 px-4 py-3 text-sm" role="alert">
                    {{ session('success') }}
                </div>
            </div>
        @endif
        @if(session('error'))
            <div class="max-w-6xl mx-auto px-4 py-4">
                <div class="rounded-xl bg-red-50 border border-red-200 text-red-800 px-4 py-3 text-sm" role="alert">
                    {{ session('error') }}
                </div>
            </div>
        @endif
        @if(session('info'))
            <div class="max-w-6xl mx-auto px-4 py-4">
                <div class="rounded-xl bg-primary-50 border border-primary-200 text-primary-800 px-4 py-3 text-sm" role="alert">
                    {{ session('info') }}
                </div>
            </div>
        @endif
        @yield('content')
    </main>

    <footer class="border-t border-slate-200 bg-white mt-auto">
        <div class="max-w-6xl mx-auto px-4 py-8 md:py-10">
            <p class="text-center text-sm text-slate-500">© {{ date('Y') }} Каток. Билеты и прокат коньков.</p>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
