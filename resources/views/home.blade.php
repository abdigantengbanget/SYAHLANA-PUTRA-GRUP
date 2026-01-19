<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $name }} - Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        body { font-family: 'Poppins', sans-serif; padding-top: 70px; background-color: #f9f9f9; }
        :root {
            --primary-red: #c62828;
            --primary-green: #2e7d32;
            --light-cream: #fffdf5;
        }
        .navbar-custom { background-color: var(--primary-green); }
        .hero-section {
            background: linear-gradient(135deg, var(--primary-red) 0%, #8e0000 100%);
            color: white; padding: 120px 0 80px; border-bottom-right-radius: 50px; overflow: hidden;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
        }
        .btn-custom-green {
            background-color: var(--primary-green); 
            border: none; color: white; padding: 14px 30px; 
            border-radius: 30px; font-weight: 600; 
            transition: transform 0.3s, background-color 0.3s;
        }
        .btn-custom-green:hover { background-color: #1b5e20; transform: translateY(-3px); }
        .card-feature { border: none; border-top: 5px solid var(--primary-red); 
                        transition: transform 0.3s; 
                        background: white; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1); }
        .card-feature:hover { transform: translateY(-10px); box-shadow: 0 10px 20px rgba(0,0,0,0.2); }
        .section-title { color: var(--primary-red); font-weight: 700; margin-bottom: 10px; }
        .section-subtitle { color: var(--primary-green); font-weight: 600; text-transform: uppercase; letter-spacing: 1px; }
        footer { background-color: #1a1a1a; color: white; padding: 40px 0; }
        .footer-accent { color: var(--primary-red); }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom fixed-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">
                <span style="color: #ffeb3b;">✦</span> {{ $name }}
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link active" href="{{ route('home') }}">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('products.index') }}">Produk</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('testimoni.index') }}">Testimoni</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <h1 class="display-3 fw-bold mb-3">{{ $name }}</h1>
                    <h4 class="fw-light mb-4">{{ $tagline }}</h4>
                    <p class="lead mb-4 opacity-75">Kualitas, Rasa, dan Konsistensi sejak 2017 dari Gresik untuk Jawa Timur.</p>
                    <a href="#tentang" class="btn btn-custom-green btn-lg shadow">Tentang Kami</a>
                    <a href="{{ route('products.index') }}" class="btn btn-outline-light btn-lg ms-2 rounded-pill">Lihat Produk</a>
                </div>
                <div class="col-lg-5 d-none d-lg-block">
                    <img src="{{ asset('img/petis-hero.jpg') }}" alt="Hero" class="img-fluid rounded-4 shadow-lg border border-white border-5" style="transform: rotate(-3deg);">
                </div>
            </div>
        </div>
    </header>

    <!-- Tentang Kami Section -->
    <section id="tentang" class="py-5" style="background-color: var(--light-cream);">
        <div class="container py-4">
            <div class="row align-items-center">
                <div class="col-md-5 mb-4">
                    <img src="{{ asset('img/pabrik-petis.jpg') }}" class="img-fluid rounded-4 shadow border border-5 border-white">
                </div>
                <div class="col-md-7 ps-md-5">
                    <span class="section-subtitle">Profil Perusahaan</span>
                    <h2 class="section-title display-6">Perjalanan Kami</h2>
                    <p class="text-secondary">{{ $description }}</p>
                    <hr class="text-danger opacity-100" style="width: 50px; border-width: 3px;">
                    <p class="text-dark">{{ $history }}</p>
                    
                    <div class="row mt-4 bg-white p-3 rounded-4 shadow-sm border border-light text-center">
                        <div class="col-4 border-end"><h3 class="fw-bold text-success mb-0">2017</h3><small class="text-muted">Berdiri</small></div>
                        <div class="col-4 border-end"><h3 class="fw-bold text-danger mb-0">Gresik</h3><small class="text-muted">Lokasi</small></div>
                        <div class="col-4"><h3 class="fw-bold text-success mb-0">Jatim</h3><small class="text-muted">Jangkauan</small></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Keunggulan Section -->
    <section class="py-5 bg-white">
        <div class="container">
            <div class="text-center mb-5">
                <span class="section-subtitle">Kenapa Memilih Kami?</span>
                <h2 class="section-title">Komitmen Kualitas</h2>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card card-feature h-100 p-4 text-center">
                        <i class="bi bi-award-fill text-success mb-3" style="font-size: 3rem;"></i>
                        <h4 class="fw-bold">Bahan Baku Terbaik</h4>
                        <p class="text-muted small">Udang pilihan untuk menghasilkan petis berkualitas tinggi.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card card-feature h-100 p-4 text-center" style="border-color: var(--primary-green);">
                        <i class="bi bi-heart-fill text-danger mb-3" style="font-size: 3rem;"></i>
                        <h4 class="fw-bold">Cita Rasa Khas</h4>
                        <p class="text-muted small">Resep otentik yang menjaga rasa asli Jawa Timur.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card card-feature h-100 p-4 text-center">
                        <i class="bi bi-check-circle-fill text-success mb-3" style="font-size: 3rem;"></i>
                        <h4 class="fw-bold">Konsistensi</h4>
                        <p class="text-muted small">Produksi terkontrol memastikan rasa yang selalu sama.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-5" id="kontak">
        <div class="container">
            <div class="row">
                <div class="col-md-5 mb-4">
                    <h4 class="fw-bold mb-3 text-white">{{ $name }}</h4>
                    <p class="text-secondary">UMKM Kebanggaan Gresik yang menghadirkan cita rasa petis udang terbaik untuk keluarga Indonesia.</p>
                </div>
                <div class="col-md-3 mb-4">
                    <h5 class="fw-bold mb-3 footer-accent">Navigasi</h5>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('home') }}" class="text-decoration-none text-secondary small">Beranda</a></li>
                        <li><a href="{{ route('products.index') }}" class="text-decoration-none text-secondary small">Produk</a></li>
                        <li><a href="{{ route('testimoni.index') }}" class="text-decoration-none text-secondary small">Testimoni</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-4">
                    <h5 class="fw-bold mb-3 footer-accent">Hubungi Kami</h5>
                    <p class="text-secondary mb-1 small">Desa Sukorejo, Kec. Sidayu, Gresik</p>
                    <p class="text-secondary mb-1 small">Email: syahlanapg@gmail.com</p>
                    <p class="text-secondary mb-1 small">WhatsApp: 0881-7135-280</p>
                </div>
            </div>
            <hr class="border-secondary text-center">
            <p class="text-center text-secondary mb-0 small">&copy; 2017-{{ date('Y') }} {{ $name }}.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>