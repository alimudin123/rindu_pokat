<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rindu Pokat - Nikmatnya Alpukat Kocok</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght=300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8fdf4;
        }

        .navbar {
            background-color: #2d5a27 !important;
        }

        .hero-section {
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)),
            url("{{ asset('images/hero-pokat.jpeg') }}");
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            height: 70vh;
            display: flex;
            align-items: center;
            color: white;
            text-align: center;
        }

        .btn-pokat {
            background-color: #8bc34a;
            color: white;
            border-radius: 30px;
            padding: 10px 30px;
            font-weight: 600;
            border: none;
            transition: 0.2s;
        }

        .btn-pokat:hover {
            background-color: #689f38;
            color: white;
        }

        .card-produk {
            border: none;
            border-radius: 15px;
            transition: 0.3s;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        .card-produk:hover {
            transform: translateY(-8px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        footer {
            background-color: #2d5a27;
            color: white;
            padding: 20px 0;
        }

        .card-img-top {
            height: 220px;
            object-fit: cover;
            border-radius: 15px 15px 0 0;
            transition: transform 0.5s ease;
        }

        .card-produk:hover .card-img-top {
            transform: scale(1.03);
        }

        .nav-pills .nav-link.active {
            background-color: #2d5a27;
            color: white !important;
        }

        .nav-pills .nav-link {
            color: #2d5a27;
            font-weight: 600;
            border: 1px solid #2d5a27;
            margin: 0 5px;
            border-radius: 20px;
            padding: 8px 20px;
        }

        .menu-item {
            transition: all 0.4s ease;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark sticky-top shadow">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="{{ url('/') }}">
                <img src="{{ asset('images/logo.png') }}" alt="Logo Rindu Pokat" width="30" height="30" class="d-inline-block align-top me-2">
                RINDU POKAT
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link" href="#menu">Menu</a></li>

                    @auth
                    <li class="nav-item">
                        <a href="{{ route('dashboard') }}" class="btn btn-pokat btn-sm ms-lg-3">Dashboard</a>
                    </li>
                    @else
                    <li class="nav-item ms-lg-3">
                        <a href="{{ route('login') }}" class="nav-link fw-bold text-white">Login</a>
                    </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <header class="hero-section">
        <div class="container">
            <h1 class="display-4 fw-bold mb-3">Segarnya Aneka Ragam Minuman Dengan Berbagai Pilihan</h1>
            <p class="lead mb-4">Nikmati kelembutan alpukat kocok spesial untuk harimu.</p>
            <a href="#menu" class="btn btn-pokat">Lihat Menu</a>
        </div>
    </header>

    <section id="menu" class="py-5">
        <div class="container">
            <div class="text-center mb-4">
                <h2 class="fw-bold">Menu Kami</h2>
                <div style="width: 80px; height: 4px; background: #8bc34a; margin: 10px auto;"></div>
            </div>

            <div class="d-flex justify-content-center mb-5">
                <ul class="nav nav-pills" id="filter-menu">
                    <li class="nav-item"><button class="nav-link active" data-filter="all">Semua</button></li>
                    <li class="nav-item"><button class="nav-link" data-filter="minuman">Minuman</button></li>
                    <li class="nav-item"><button class="nav-link" data-filter="makanan">Makanan</button></li>
                </ul>
            </div>

            <div class="row g-4 mb-5">
                @php
                // REVISI DOSPEM: Filter menu utama berdasarkan kategori_id murni relasi tabel baru (1 = minuman, 2 = makanan)
                $menuUtama = $produks->whereIn('kategori_id', [1, 2]);
                @endphp

                @forelse($menuUtama as $p)
                <div class="col-md-4 menu-item" data-category="{{ $p->kategori->nama_kategori ?? 'umum' }}">
                    <div class="card card-produk h-100 d-flex flex-column overflow-hidden">
                        @if($p->foto)
                        <img src="{{ asset('storage/' . str_replace('\\', '/', $p->foto)) }}" class="card-img-top" alt="{{ $p->nama }}">
                        @else
                        <div class="card-img-top bg-light d-flex align-items-center justify-content-center text-muted italic" style="height: 220px;">No Photo</div>
                        @endif

                        <div class="card-body d-flex flex-column flex-grow-1 justify-content-between p-4">
                            <div class="mb-3">
                                <h5 class="card-title fw-bold text-gray-800 text-capitalize mb-1" style="min-height: 52px; line-height: 1.3;">
                                    {{ $p->nama }}
                                </h5>
                                <p class="card-text text-muted small mb-0" style="min-height: 40px;">
                                    {{ Str::limit($p->deskripsi, 80) }}
                                </p>
                            </div>

                            <div class="d-flex justify-content-between align-items-center pt-3 border-top border-light">
                                <div class="d-flex flex-column">
                                    <span class="text-muted uppercase font-semibold tracking-wider" style="font-size: 10px;">HARGA START</span>
                                    <span class="text-success fw-bold fs-5" style="color: #2d5a27 !important;">
                                        Rp {{ number_format($p->harga, 0, ',', '.') }}
                                    </span>
                                </div>

                                @if($p->stok > 0)
                                <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-2 font-semibold text-xs uppercase tracking-wide">
                                    ✓ Ready
                                </span>
                                @else
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-3 py-2 font-semibold text-xs uppercase tracking-wide">
                                    ✗ Habis
                                </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center py-5">
                    <p class="text-muted italic">Belum ada menu makanan atau minuman yang terdaftar.</p>
                </div>
                @endforelse
            </div>
        </div>
    </section>

    <footer class="text-center mt-5">
        <p>&copy; 2026 Rindu Pokat. All Rights Reserved.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // FILTER LOGIC
            const filterButtons = document.querySelectorAll('#filter-menu button');
            const menuItems = document.querySelectorAll('.menu-item');

            filterButtons.forEach(btn => {
                btn.addEventListener('click', function() {
                    filterButtons.forEach(b => b.classList.remove('active'));
                    this.classList.add('active');
                    const filter = this.dataset.filter;
                    menuItems.forEach(item => {
                        if (filter === 'all' || item.dataset.category === filter) {
                            item.style.display = 'block';
                        } else {
                            item.style.display = 'none';
                        }
                    });
                });
            });
        });
    </script>
</body>

</html>