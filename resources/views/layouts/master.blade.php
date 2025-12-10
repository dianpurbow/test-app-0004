<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Website Saya')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="container">
                <a href="{{ route('home') }}" class="brand">Dian Purbo Wicaksono</a>
                <div class="nav-links">
                    <a href="{{ route('home') }}" class="{{ request()->is('/') ? 'active' : '' }}">Home</a>
                    <a href="{{ route('about') }}" class="{{ request()->is('about') ? 'active' : '' }}">About</a>
                    <a href="{{ route('contact') }}" class="{{ request()->is('contact') ? 'active' : '' }}">Contact</a>
                    <a href="{{ route('mahasiswa.index') }}" class="{{ request()->is('mahasiswa*') ? 'active' : '' }}">Mahasiswa</a>

                    {{-- Tambahkan Logika Login/Register/Logout di Header Lama --}}
                    @auth
                        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                            @csrf
                            <a href="{{ route('logout') }}" 
                                onclick="event.preventDefault(); this.closest('form').submit();" style="margin-left: 10px;">
                                Logout
                            </a>
                        </form>
                    @else
                        <a href="{{ route('login') }}" style="margin-left: 10px;">Login</a>
                        <a href="{{ route('register') }}">Register</a>
                    @endauth
                </div>
            </div>
        </nav>
    </header>

    <main>
        @yield('content') {{-- PENTING: Tempat konten view Anda akan masuk --}}
    </main>

    <footer class="footer">
        <div class="container">
            <p>&copy; {{ date('Y') }} Dian Purbo Wicaksono. All Rights Reserved.</p>
        </div>
    </footer>

    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>