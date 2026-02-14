<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mini Portal Akademik</title>
    
    {{-- Google Fonts: Plus Jakarta Sans (Modern Look) --}}
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    {{-- Bootstrap Icons CDN --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
  </head>
  <body class="d-flex flex-column min-vh-100">

    {{-- NAVBAR (Clean White Style) --}}
    <nav class="navbar navbar-expand-lg fixed-top shadow-sm">
      <div class="container">
        <a class="navbar-brand fw-extrabold fs-4" href="/" style="font-weight: 800; letter-spacing: -0.5px;">
    <i class="bi bi-mortarboard-fill text-primary me-2"></i>
    Portal<span class="text-primary">Akademik</span>
</a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav ms-auto fw-medium">
            <li class="nav-item">
              <a class="nav-link active text-primary" href="/">Mata Kuliah</a>
            </li>
            <li class="nav-item">
              <a class="nav-link text-secondary" href="#">Mahasiswa</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>

    {{-- CONTENT UTAMA (Diberi margin-top karena navbar fixed) --}}
    <main class="flex-grow-1" style="margin-top: 80px;">
        @yield('content')
    </main>

    {{-- FOOTER --}}
    <footer class="bg-white text-center py-4 border-top mt-auto">
        <div class="container">
            <small class="text-muted fw-medium">© 2026 Mini Portal Akademik - Tes Magang WHTECH</small>
        </div>
    </footer>

  </body>
</html>