<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Title strictly VCD Vaishnava Songs Book -->
    <title>VCD Vaishnava Songs Book</title>
    
    <!-- Meta Tags for SEO -->
    <meta name="description" content="A simple, distraction-free devotional songbook for Gaudiya Vaishnava bhajans, kirtans, and prayers. Open lyrics in full screen, download PDFs, and share playlists.">
    <meta name="keywords" content="VCD, Vaishnava Songs Book, ISKCON, Tilak, Bhajans, Kirtans, Prabhupada, Devotional Songs, Fullscreen Lyrics">

    <!-- Favicon using ISKCON Tilak SVG data-URI -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Cpath d='M40,15 L40,70 Q40,80 50,80 Q60,80 60,70 L60,15 L54,15 L54,68 Q54,72 50,72 Q46,72 46,68 L46,15 Z' fill='%23f37021'/%3E%3Cpath d='M50,75 C44,82 40,87 47,93 C49,95 51,95 53,93 C60,87 56,82 50,75 Z' fill='%23f37021'/%3E%3C/svg%3E">

    <!-- Stylesheets -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    <!-- Inline script to prevent theme flash -->
    <script>
        (function() {
            const savedTheme = localStorage.getItem('vcd-theme') || 'saffron';
            document.documentElement.className = 'theme-' + savedTheme;
        })();
    </script>
</head>
<body class="theme-saffron">

    <!-- Header / Navigation -->
    <header class="site-header">
        <div class="container navbar">
            <div class="nav-brand">
                <a href="{{ route('home') }}" class="nav-brand">
                    <!-- ISKCON Tilak SVG Logo -->
                    <svg class="nav-logo" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
                        <path d="M40,15 L40,70 Q40,80 50,80 Q60,80 60,70 L60,15 L54,15 L54,68 Q54,72 50,72 Q46,72 46,68 L46,15 Z" fill="currentColor"/>
                        <path d="M50,75 C44,82 40,87 47,93 C49,95 51,95 53,93 C60,87 56,82 50,75 Z" fill="currentColor"/>
                    </svg>
                </a>
            </div>

            <button class="mobile-nav-toggle" aria-label="Toggle Navigation">☰</button>

            <ul class="nav-menu">
                <li class="nav-item {{ Route::is('home') ? 'active' : '' }}">
                    <a href="{{ route('home') }}" data-i18n="home">Home</a>
                </li>
                @auth
                    @if(Auth::user()->is_approved || Auth::user()->isAdmin())
                        <li class="nav-item {{ Route::is('songs.index') || Route::is('songs.show') ? 'active' : '' }}">
                            <a href="{{ route('songs.index') }}" data-i18n="library">Songs Library</a>
                        </li>
                        <li class="nav-item {{ Route::is('authors.index') || Route::is('authors.show') ? 'active' : '' }}">
                            <a href="{{ route('authors.index') }}" data-i18n="authors">Authors</a>
                        </li>
                        <li class="nav-item {{ Route::is('playlists.*') ? 'active' : '' }}">
                            <a href="{{ route('playlists.index') }}" data-i18n="playlists">Playlists</a>
                        </li>
                    @endif
                @endauth
                <li class="nav-item">
                    <a href="{{ route('home') }}#contact-section" data-i18n="contact_us">Contact Us</a>
                </li>
                @auth
                    @if(Auth::user()->isAdmin())
                        <li class="nav-item {{ Route::is('admin.*') ? 'active' : '' }}">
                            <a href="{{ route('admin.index') }}">Admin</a>
                        </li>
                    @endif
                @endauth
            </ul>

            <div class="nav-actions">
                <!-- Theme Customizer Dropdown -->
                <select id="theme-select" class="theme-selector" title="Select Theme Color">
                    <option value="saffron">Saffron</option>
                    <option value="lightblue">Light Blue</option>
                    <option value="yellow">Yellow</option>
                    <option value="lightgreen">Light Green</option>
                    <option value="black">Black</option>
                    <option value="white">White</option>
                </select>

                <!-- Language Switcher (English / Telugu Only) -->
                <select id="lang-select" class="theme-selector" style="width: auto; padding: 6px 8px;">
                    <option value="en">English</option>
                    <option value="te">తెలుగు</option>
                </select>

                <!-- User Session Links -->
                @auth
                    <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-secondary btn-sm" data-i18n="logout">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-secondary btn-sm" data-i18n="login">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm" data-i18n="register">Register</a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="container">
        <!-- Display Session Alerts -->
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if(session('info'))
            <div class="alert alert-info">
                {{ session('info') }}
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer>
        <div class="footer-bottom container">
            <p>&copy; {{ date('Y') }} VCD Vaishnava Songs Book. Preserving Gaudiya Vaishnava compositions.</p>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
