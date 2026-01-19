<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produk - {{ $name ?? 'Syahlana Putra Group' }}</title>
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
        .product-card { 
            border: none; border-radius: 15px; 
            background: white; transition: 0.3s; 
            box-shadow: 0 5px 15px rgba(0,0,0,0.05); 
            height: 100%; 
            padding: 20px; 
        }
        .product-card:hover { 
            transform: translateY(-5px); 
            box-shadow: 0 10px 20px rgba(0,0,0,0.15); 
        }
        .price-tag { color: var(--primary-red); font-size: 1.5rem; font-weight: 700; }
        .btn-order { 
            background-color: #25D366; color: white; 
            border: none; width: 100%; padding: 12px; 
            border-radius: 8px; font-weight: 600; 
            text-decoration: none; display: inline-block; 
            text-align: center; transition: background-color 0.3s; 
        }
        .btn-order:hover { background-color: #20ad5c; color: white; }
        footer { background-color: #1a1a1a; color: white; }
        .footer-accent { color: var(--primary-red); }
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
                    <li class="nav-item"><a class="nav-link active" href="{{ route('products.index') }}">Produk</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('testimoni.index') }}">Testimoni</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <header class="page-header text-center">
        <div class="container">
            <h1 class="display-5 fw-bold">Katalog Produk</h1>
            <p class="lead opacity-75">Pilihan Petis Udang Terbaik Khas Gresik</p>
        </div>
    </header>

    <section class="py-5">
        <div class="container">
            <div class="row g-4 justify-content-center">
                @foreach($products as $product)
                <div class="col-md-6 col-lg-4">
                    <div class="card product-card">
                        <div class="text-center mb-3">
                            <img src="{{ asset('img/'.$product['image']) }}" class="img-fluid rounded" style="max-height: 200px; width: 100%; object-fit: contain;" alt="{{ $product['name'] }}">
                        </div>
                        <h5 class="fw-bold text-dark">{{ $product['name'] }}</h5>
                        <p class="text-muted small">{{ $product['desc'] }}</p>
                        <div class="mb-3">
                            <label class="text-muted small">Harga Mulai:</label>
                            <div class="price-tag" id="price-display-{{ $product['id'] }}">
                                Rp {{ number_format($product['price'], 0, ',', '.') }}
                            </div>
                        </div>
                        
                        <select class="form-select mb-4" id="size-select-{{ $product['id'] }}" onchange="updatePrice({{ $product['id'] }}, '{{ $product['name'] }}')">
                            <option value="70000" data-size="4kg">4 Kg (Kecil)</option>
                            <option value="100000" data-size="6kg">6 Kg (Sedang)</option>
                            <option value="200000" data-size="12kg">12 Kg (Besar)</option>
                        </select>
                        
                        <a href="#" id="btn-wa-{{ $product['id'] }}" target="_blank" class="btn btn-order">
                            <i class="bi bi-whatsapp me-2"></i>Pesan Sekarang
                        </a>
                    </div>
                </div>
                @endforeach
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
            <hr class="border-secondary text-center">
            <p class="text-center text-secondary mb-0 small">&copy; 2017-{{ date('Y') }} {{ $name ?? 'Syahlana Putra Group' }}.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function updatePrice(id, productName) {
            const select = document.getElementById('size-select-' + id);
            const priceDisplay = document.getElementById('price-display-' + id);
            const waBtn = document.getElementById('btn-wa-' + id);

            const selectedPrice = select.value;
            const selectedSize = select.options[select.selectedIndex].getAttribute('data-size');

            // Format Rupiah
            const formatter = new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0
            });
            const formattedPrice = formatter.format(selectedPrice).replace('IDR', 'Rp');
            priceDisplay.innerText = formattedPrice;

            // Template Pesan WA (Perbaikan di sini)
            const msg = `Halo Syahlana Putra Group, saya ingin memesan:\n\n` + 
                        `*Produk:* ${productName}\n` +
                        `*Ukuran:* ${selectedSize}\n` +
                        `*Harga:* ${formattedPrice}\n\n` +
                        `*Data Pemesan:*\n` +
                        `*Nama:* \n` +
                        `*Alamat:* `;
            
            waBtn.href = "https://wa.me/628817135280?text=" + encodeURIComponent(msg);
        }

        // Jalankan inisialisasi saat halaman selesai dimuat
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('[id^="size-select-"]').forEach(el => {
                const id = el.id.split('-').pop();
                // Ambil nama produk dari elemen h5 di dalam card yang sama
                const productName = el.closest('.card').querySelector('h5').innerText;
                updatePrice(id, productName);
            });
        });
    </script>
</body>
</html>