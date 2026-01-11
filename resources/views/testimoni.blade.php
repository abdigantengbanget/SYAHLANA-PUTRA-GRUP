<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Testimoni - {{ $name ?? 'Syahlana Putra Group' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f8f9fa; padding-top: 80px; }
        :root {
            --primary-red: #c62828;
            --primary-green: #2e7d32;
        }
        .navbar-custom { background-color: var(--primary-green); }
        .page-header {
            background: linear-gradient(135deg, var(--primary-green) 0%, #1b5e20 100%);
            color: white; padding: 60px 0; border-bottom-right-radius: 50px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }
        .card { 
            border: none; border-radius: 15px; 
            background: white; box-shadow: 0 5px 15px rgba(0,0,0,0.05); 
            transition: 0.3s; 
        }
        .card:hover { 
            box-shadow: 0 10px 20px rgba(0,0,0,0.15); 
        }
        .btn-custom {
            background-color: var(--primary-red);
            color: white; 
            border: none; 
            padding: 10px 25px; 
            border-radius: 30px; 
            font-weight: 600; 
            transition: 0.3s;
        }
        .btn-custom:hover {
            background-color: #a52222;
            color: white;
        }
        .avatar {
            width: 45px;
            height: 45px;
            background-color: var(--primary-green);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 1.2rem;
        }
        .btn-delete {
            color: #dc3545;
            transition: 0.2s;
            background: transparent;
            border: none;
            padding: 0;
        }
        .btn-delete:hover {
            color: #a71d2a;
            transform: scale(1.1);
        }
        footer { background-color: #1a1a1a; color: white; }
        .footer-accent { color: var(--primary-red); }
        .text-warning { color: #FFA500 !important; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom fixed-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">
                <span style="color: #ffeb3b;">✦</span> {{ $name ?? 'Syahlana Putra Group' }}
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('products.index') }}">Produk</a></li>
                    <li class="nav-item"><a class="nav-link active" href="{{ route('testimoni.index') }}">Testimoni</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <header class="page-header text-center">
        <div class="container">
            <h1 class="display-5 fw-bold">Beri Ulasan untuk Produk Kami</h1>
            <p class="lead opacity-75">Kami menghargai pendapat Anda!</p>
        </div>
    </header>

    <section class="py-5">
        <div class="container">
            <!-- Alert Success -->
            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4 border-0 shadow-sm" role="alert" style="border-radius: 15px;">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            <div class="row justify-content-center mb-5">
                <div class="col-md-8">
                    <div class="card p-4">
                        <h5 class="fw-bold mb-4">Beri Ulasan</h5>
                        <form action="{{ route('testimoni.store') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Nama Lengkap</label>
                                <input type="text" name="nama" placeholder="Contoh: Budi Santoso" required class="form-control form-control-lg shadow-none" style="border-radius: 10px; font-size: 1rem;" />
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Rating Produk</label>
                                <select name="rating" class="form-select form-select-lg shadow-none" required style="border-radius: 10px; font-size: 1rem;">
                                    <option value="">Pilih Rating</option>
                                    <option value="5">⭐⭐⭐⭐⭐ (Sangat Puas)</option>
                                    <option value="4">⭐⭐⭐⭐ (Puas)</option>
                                    <option value="3">⭐⭐⭐ (Cukup)</option>
                                    <option value="2">⭐⭐ (Kurang)</option>
                                    <option value="1">⭐ (Sangat Kurang)</option>
                                </select>
                            </div>
                            <div class="mb-4">
                                <label class="form-label small fw-bold">Pesan Ulasan</label>
                                <textarea name="pesan" rows="4" placeholder="Ceritakan pengalaman Anda menggunakan produk kami..." required class="form-control shadow-none" style="border-radius: 10px;"></textarea>
                            </div>
                            <button type="submit" class="btn btn-custom w-100 py-3">Kirim Ulasan Sekarang</button>
                        </form>
                    </div>
                </div>
            </div>

            <h2 class="text-center fw-bold mb-4">Ulasan Pelanggan</h2>
            <div class="row g-4">
                @forelse($testimonials as $t)
                    <div class="col-md-6 col-lg-4">
                        <div class="card p-4 h-100 position-relative">
                            
                            <!-- TOMBOL HAPUS -->
                            <form action="{{ route('testimoni.destroy', $t->id) }}" method="POST" class="position-absolute" style="top: 15px; right: 20px;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-delete" title="Hapus Ulasan" onclick="return confirm('Apakah Anda yakin ingin menghapus ulasan dari {{ $t->nama }}?')">
                                    <i class="bi bi-trash3-fill fs-5"></i>
                                </button>
                            </form>

                            <div class="text-warning mb-2">
                                @for($i=0; $i<$t->rating; $i++) 
                                    <i class="bi bi-star-fill"></i> 
                                @endfor
                            </div>
                            <p class="text-dark fst-italic mb-4" style="flex-grow: 1;">"{{ $t->pesan }}"</p>
                            <hr class="opacity-10">
                            <div class="d-flex align-items-center mt-auto">
                                <div class="avatar me-3">{{ strtoupper(substr($t->nama, 0, 1)) }}</div>
                                <div>
                                    <h6 class="mb-0 fw-bold">{{ $t->nama }}</h6>
                                    <small class="text-success fw-semibold"><i class="bi bi-patch-check-fill"></i> Pelanggan Terverifikasi</small>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <i class="bi bi-chat-dots text-muted display-1"></i>
                        <p class="text-muted mt-3">Belum ada ulasan. Jadilah yang pertama memberikan ulasan!</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <footer class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-md-5 mb-4">
                    <h4 class="fw-bold mb-3 text-white">{{ $name ?? 'Syahlana Putra Group' }}</h4>
                    <p class="text-secondary small">UMKM Kebanggaan Gresik yang menghadirkan cita rasa petis udang terbaik untuk keluarga Indonesia.</p>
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
                    <p class="text-secondary small mb-1">WhatsApp: 0881-7135-280</p>
                    <p class="text-secondary small">Email: syahlanapg@gmail.com</p>
                </div>
            </div>
            <hr class="border-secondary">
            <p class="text-center text-secondary mb-0 small">&copy; 2017-{{ date('Y') }} {{ $name ?? 'Syahlana Putra Group' }}.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>