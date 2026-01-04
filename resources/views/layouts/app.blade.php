<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'HospiCare')</title>
    
    <!-- Google Fonts - Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Styles Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-light-bg min-h-screen">
    <!-- Navigation -->
    <header class="bg-light-1 border-b border-light-border shadow-sm sticky top-0 z-50">
        <div class="container mx-auto px-6 py-4">
            <div class="flex justify-between items-center">
                <a href="/" class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-primary-600 rounded-lg flex items-center justify-center">
                        <span class="text-xl">🏥</span>
                    </div>
                    <div>
                        <h1 class="text-lg font-bold text-primary-500">HospiCare</h1>
                        <p class="text-text-muted text-xs">Gestion Hospitalière</p>
                    </div>
                </a>
                
                <nav class="flex items-center gap-2">
                    <a href="/" class="px-4 py-2 text-text-secondary hover:text-text-primary hover:bg-light-hover rounded-lg transition-all font-medium text-sm">
                        🏠 Accueil
                    </a>
                    <a href="/patients/liste" class="px-4 py-2 bg-primary-600 hover:bg-primary-500 text-light-1 rounded-lg transition-all font-medium text-sm">
                        👥 Patients
                    </a>
                </nav>
            </div>
        </div>
    </header>

    <!-- Contenu principal -->
    <main id="app">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-light-1 border-t border-light-border mt-12">
        <div class="container mx-auto px-6 py-6">
            <div class="flex flex-col md:flex-row justify-between items-center gap-4 text-sm">
                <div class="flex items-center gap-2 text-text-secondary">
                    <span class="text-lg">🏥</span>
                    <span class="font-medium">HospiCare - Système de Gestion Hospitalière</span>
                </div>
                
                <div class="text-text-muted">
                    <span>© {{ date('Y') }} Tous droits réservés</span>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
