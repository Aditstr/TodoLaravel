<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'ToDo List App') }}</title>

    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}" defer></script>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet" type="text/css">

    <!-- Styles -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    
    <style>
        /* Dark Mode Styles */
        body {
            transition: background-color 0.3s ease, color 0.3s ease;
        }
        
        body.dark-mode {
            background-color: #1a1a1a;
            color: #e0e0e0;
        }
        
        body.dark-mode .navbar-laravel {
            background-color: #2d2d2d !important;
            border-bottom: 1px solid #404040;
        }
        
        body.dark-mode .navbar-light .navbar-brand,
        body.dark-mode .navbar-light .navbar-nav .nav-link {
            color: #e0e0e0 !important;
        }
        
        body.dark-mode .navbar-light .navbar-nav .nav-link:hover {
            color: #ffffff !important;
        }
        
        body.dark-mode .card {
            background-color: #2d2d2d;
            border-color: #404040;
            color: #e0e0e0;
        }
        
        body.dark-mode .card-header {
            background-color: #363636;
            border-bottom: 1px solid #404040;
            color: #e0e0e0;
        }
        
        body.dark-mode .table {
            color: #e0e0e0;
            background-color: #2d2d2d;
        }
        
        body.dark-mode .table-bordered {
            border-color: #404040;
        }
        
        body.dark-mode .table-bordered th,
        body.dark-mode .table-bordered td {
            border-color: #404040;
        }
        
        body.dark-mode .form-control {
            background-color: #363636;
            border-color: #404040;
            color: #e0e0e0;
        }
        
        body.dark-mode .form-control:focus {
            background-color: #404040;
            border-color: #5a5a5a;
            color: #e0e0e0;
        }
        
        body.dark-mode .form-control::placeholder {
            color: #888;
        }
        
        body.dark-mode .btn-light {
            background-color: #404040;
            border-color: #5a5a5a;
            color: #e0e0e0;
        }
        
        body.dark-mode .btn-light:hover {
            background-color: #4a4a4a;
            border-color: #6a6a6a;
            color: #ffffff;
        }
        
        body.dark-mode .alert-success {
            background-color: #1e4620;
            border-color: #2d6a2f;
            color: #a3d9a5;
        }
        
        body.dark-mode .alert-danger {
            background-color: #4a1e1e;
            border-color: #6a2d2d;
            color: #f5a9a9;
        }
        
        body.dark-mode .text-muted {
            color: #999 !important;
        }
        
        body.dark-mode .dropdown-menu {
            background-color: #2d2d2d;
            border-color: #404040;
        }
        
        body.dark-mode .dropdown-item {
            color: #e0e0e0;
        }
        
        body.dark-mode .dropdown-item:hover {
            background-color: #404040;
            color: #ffffff;
        }
        
        /* Dark Mode Toggle Button */
        .dark-mode-toggle {
            cursor: pointer;
            font-size: 1.2rem;
            padding: 0.5rem 1rem;
            background: none;
            border: none;
            color: inherit;
            transition: transform 0.3s ease;
        }
        
        .dark-mode-toggle:hover {
            transform: scale(1.1);
        }
        
        body.dark-mode .dark-mode-toggle {
            color: #ffd700;
        }
    </style>
</head>
<body>
    <div id="app">
        <nav class="navbar navbar-expand-md navbar-light navbar-laravel">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}">
                    {{ config('app.name', 'ToDo List App') }}
                </a>
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    @auth
                        <ul class="navbar-nav mr-auto">
                            <li class="nav-item">
                                <a class="nav-link" href="/todo">TODO</a>
                            </li>
                        </ul>
                    @endauth

                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ml-auto">
                        <!-- Dark Mode Toggle -->
                        <li class="nav-item">
                            <button class="dark-mode-toggle" id="darkModeToggle" title="Toggle Dark Mode">
                                <span id="darkModeIcon">🌙</span>
                            </button>
                        </li>
                        
                        <!-- Authentication Links -->
                        @guest
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                            </li>
                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    {{ Auth::user()->name }} <span class="caret"></span>
                                </a>

                                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        {{ __('Logout') }}
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <main class="py-4">
            @include('layouts.message')
            @yield('content')
        </main>
    </div>
    
    
    <script>
        // Dark Mode Toggle Functionality
        document.addEventListener('DOMContentLoaded', function() {
            const darkModeToggle = document.getElementById('darkModeToggle');
            const darkModeIcon = document.getElementById('darkModeIcon');
            const body = document.body;
            
            // Safety check
            if (!darkModeToggle || !darkModeIcon) {
                console.error('Dark mode elements not found');
                return;
            }
            
            // Check for saved dark mode preference
            const isDarkMode = localStorage.getItem('darkMode') === 'true';
            
            // Apply saved preference on page load
            if (isDarkMode) {
                body.classList.add('dark-mode');
                darkModeIcon.textContent = '☀️';
            }
            
            // Toggle dark mode
            darkModeToggle.addEventListener('click', function() {
                body.classList.toggle('dark-mode');
                const isNowDarkMode = body.classList.contains('dark-mode');
                
                // Update icon
                darkModeIcon.textContent = isNowDarkMode ? '☀️' : '🌙';
                
                // Save preference to localStorage
                localStorage.setItem('darkMode', isNowDarkMode);
                
                console.log('Dark mode toggled:', isNowDarkMode);
            });
            
            console.log('Dark mode initialized');
        });
    </script>

</body>
</html>
