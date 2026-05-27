<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'Bengkel Parts'))</title>
    <script>
        (function () {
            var saved = null;
            try {
                saved = localStorage.getItem('bengkel-theme');
            } catch (e) {
                saved = null;
            }
            var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
            var theme = (saved === 'light' || saved === 'dark') ? saved : (prefersDark ? 'dark' : 'light');
            document.documentElement.setAttribute('data-theme', theme);
        })();
    </script>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style> body.theme-bengkel { font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif; } </style>
</head>
<body class="theme-bengkel d-flex flex-column min-vh-100">
    @include('partials.navbar-bengkel')

    <main class="flex-grow-1">
        @if (session('success'))
            <div class="container pt-3">
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        @endif
        @if (session('error'))
            <div class="container pt-3">
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        @endif
        @if (session('warning'))
            <div class="container pt-3">
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    {{ session('warning') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        @endif
        <div class="container py-4 py-lg-5">
            @yield('content')
        </div>
    </main>

    @include('partials.footer-bengkel')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var body = document.body;
            var toggles = document.querySelectorAll('[data-theme-toggle]');
            var labels = document.querySelectorAll('[data-theme-label]');
            var initial = document.documentElement.getAttribute('data-theme') || 'dark';

            function persistTheme(next) {
                try {
                    localStorage.setItem('bengkel-theme', next);
                } catch (e) {
                    // Ignore storage errors; theme still applied for current page.
                }
            }

            function apply(next) {
                body.setAttribute('data-theme', next);
                document.documentElement.setAttribute('data-theme', next);
                persistTheme(next);

                // Update navbar class for Bootstrap compatibility
                var navbar = document.querySelector('.navbar-bengkel');
                if (navbar) {
                    if (next === 'dark') {
                        navbar.classList.remove('navbar-light');
                        navbar.classList.add('navbar-dark');
                    } else {
                        navbar.classList.remove('navbar-dark');
                        navbar.classList.add('navbar-light');
                    }
                }

                Array.prototype.forEach.call(labels, function (el) {
                    el.textContent = next === 'dark' ? 'Dark' : 'Light';
                });

                Array.prototype.forEach.call(toggles, function (el) {
                    el.setAttribute('aria-pressed', String(next === 'dark'));
                    var icon = el.querySelector('i');
                    if (icon) {
                        icon.className = next === 'dark' ? 'bi bi-moon-stars-fill' : 'bi bi-sun-fill';
                    }
                });
            }

            apply(initial);

            Array.prototype.forEach.call(toggles, function (btn) {
                btn.addEventListener('click', function () {
                    var current = body.getAttribute('data-theme') || 'dark';
                    apply(current === 'dark' ? 'light' : 'dark');
                });
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
