<!DOCTYPE html>
<html lang="pt-BR" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Consulta de CEP e endereços brasileiros com mapa interativo. Busque por CEP ou endereço usando a API ViaCEP.">

    <title>{{ config('app.name', 'Consulta CEP') }}</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Leaflet.js 1.9.4 -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    <!-- Custom CSS -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark border-bottom border-secondary">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
                <i class="bi bi-geo-alt-fill text-primary fs-4"></i>
                <span class="fw-bold">Consulta CEP</span>
                <span class="badge bg-primary bg-opacity-25 text-primary ms-1 small">Brasil</span>
            </a>
        </div>
    </nav>

    <!-- Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="py-3 mt-auto border-top border-secondary">
        <div class="container text-center">
            <small class="text-secondary">
                Dados por <a href="https://viacep.com.br/" target="_blank" rel="noopener" class="text-decoration-none text-primary">ViaCEP</a>
                &bull; Mapas por <a href="https://www.openstreetmap.org/" target="_blank" rel="noopener" class="text-decoration-none text-primary">OpenStreetMap</a>
                &bull; Geocodificação por <a href="https://nominatim.org/" target="_blank" rel="noopener" class="text-decoration-none text-primary">Nominatim</a>
            </small>
        </div>
    </footer>

    <!-- Bootstrap 5.3 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Leaflet.js 1.9.4 -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <!-- Custom JS -->
    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
