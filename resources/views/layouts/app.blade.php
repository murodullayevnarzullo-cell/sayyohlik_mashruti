<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sayyohlik Marshrutlari')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background-color: #f5f7fa; font-family: 'Segoe UI', sans-serif; }
        .navbar { background-color: #004080;}
        .navbar-brand { color: #fff !important; font-weight: bold; }
        .navbar-nav .nav-link { color: #e2e2e2 !important; font-weight: 500; }
        .navbar-nav .nav-link:hover { color: #fff !important; text-decoration: underline; }
        .content { margin-top: 30px; }
        footer { background-color: #004080; color: white; text-align: center; padding: 15px; position: fixed; bottom: 0; width: 100%; }
        .search-box { width: 300px; }

    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid" >
            <a class="navbar-brand" href="{{ route('home') }}">Sayyohlik</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon bg-light"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <!-- Bo'sh, hozircha boshqa linklar yo'q -->
                </ul>

                <!-- Qidiruv -->
                <form class="d-flex" role="search" method="GET" action="{{ route('home') }}">
                    <input class="form-control me-2 search-box" type="search" name="q" placeholder="Qidiruv..." aria-label="Search">
                    <button class="btn btn-outline-light" type="submit">Qidir</button>
                </form>

                <!-- Logout -->
                <form action="{{ route('logout') }}" method="POST" class="d-inline ms-3">
                    @csrf
                    <button type="submit" class="btn btn-danger">Chiqish</button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Content -->
    <div class="container content">
        @yield('content')
    </div>

    <!-- Footer -->
    <footer>
        &copy; {{ date('Y') }} Sayyohlik Marshrutlari
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
