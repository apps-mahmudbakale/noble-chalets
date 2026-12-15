<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-surface">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Noble Chalets | StaySuite PMS' }}</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS CDN for instant robust rendering -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#4a3728',
                        'primary-container': '#4a3728',
                        'on-primary': '#ffffff',
                        'on-primary-container': '#ffffff',
                        secondary: '#705d4e',
                        'secondary-container': '#e8d7ca',
                        'on-secondary-container': '#4a3728',
                        surface: '#fff8f5',
                        'surface-dim': '#e8d7ca',
                        'surface-bright': '#fff8f5',
                        'surface-container': '#f5e6da',
                        'surface-container-low': '#fff1e8',
                        'surface-container-lowest': '#ffffff',
                        'surface-container-high': '#f0ded0',
                        'surface-container-highest': '#e8d7ca',
                        'on-surface': '#241a12',
                        'on-surface-variant': '#4a3728',
                        background: '#fff8f5',
                        'on-background': '#241a12',
                        outline: '#857366',
                        'outline-variant': '#d3c2b5',
                        'border-low': '#e8d7ca',
                        'navy-dark': '#241a12',
                        success: '#4b6b4e',
                        warning: '#a67c00',
                        danger: '#a63a3a',
                        error: '#a63a3a'
                    },
                    fontFamily: {
                        geist: ['Geist', 'sans-serif'],
                        inter: ['Inter', 'sans-serif'],
                        display: ['Libre Caslon Text', 'serif']
                    }
                }
            }
        }
    </script>
    <style>
        .glass-panel {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(226, 232, 240, 0.8);
        }
        .subtle-shadow {
            box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.04);
        }
    </style>
</head>
<body class="h-full font-['Inter',sans-serif] text-on-surface antialiased selection:bg-secondary-container selection:text-on-secondary-container">
    @if(($fullWidth ?? false) === true)
        {{ $slot }}
    @else
        <div class="min-h-full flex flex-col lg:flex-row">
            <!-- Sidebar -->
            <x-sidebar />

            <!-- Main Content Area -->
            <div class="flex-1 flex flex-col min-w-0 bg-surface overflow-y-auto">
                <x-header title="{{ $title ?? 'Dashboard' }}" subtitle="{{ $subtitle ?? '' }}" />

                <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-[1440px] w-full mx-auto">
                    @if (session('status'))
                        <div class="mb-4 px-4 py-3 rounded-lg bg-[#d1fae5] border border-[#10B981]/30 text-sm font-medium text-[#065f46]">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="mb-4 px-4 py-3 rounded-lg bg-red-50 border border-red-200 text-sm font-medium text-red-700">
                            {{ session('error') }}
                        </div>
                    @endif

                    {{ $slot }}
                </main>
            </div>
        </div>
    @endif
</body>
</html>
