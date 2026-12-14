
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'SeaQuest - Ocean Adventure')</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- CSS Website -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    
<!-- Navbar -->
<header class="navbar">
    <div class="container navbar-content">

        <a href="{{ route('home') }}" class="logo">
            <span>🌊</span> SeaQuest
        </a>

        <nav class="navbar-menu">
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('about') }}">About</a>
            <a href="{{ route('home') }}#discovery">Discovery</a>
        </nav>

        <a href="{{ route('home') }}#discovery" class="nav-button">
            Explore Now
        </a>

    </div>
</header>


    <!-- Isi halaman akan ditampilkan di sini -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer" id="contact">
        <div class="container">
            <h3>🌊 SeaQuest</h3>
            <p>Explore the ocean, discover the wonders.</p>
            <p class="copyright">
                &copy; {{ date('Y') }} SeaQuest. All rights reserved.
            </p>
        </div>
    </footer>

</body>
</html>
