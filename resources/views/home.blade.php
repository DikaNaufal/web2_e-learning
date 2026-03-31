@extends('layouts.app')

@section('content')
    <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="https://placehold.co/1200x400/2F855A/FFF?text=Selamat+Datang+di+EcoAgro" class="d-block w-100 object-fit-cover" alt="Banner 1" style="height: 400px;">
                <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded p-3">
                    <h2 class="fw-bold">{{ $title }}</h2>
                    <p>{{ $tagline }}</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="https://placehold.co/1200x400/48BB78/FFF?text=Pertanian+Modern+&+Berkelanjutan" class="d-block w-100 object-fit-cover" alt="Banner 2" style="height: 400px;">
                <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded p-3">
                    <h2 class="fw-bold">Teknologi untuk Petani</h2>
                    <p>Meningkatkan hasil panen dengan data yang akurat.</p>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
        </button>
    </div>

    <div class="container mt-5">
        <div class="row align-items-center mb-5" id="tentang">
            <div class="col-md-6 text-center text-md-start">
                <h1 class="text-primary-green fw-bold mb-3">{{ $title }}</h1>
                <p class="lead">{{ $description }}</p>
                <button class="btn btn-green px-4 py-2 mt-2 shadow-sm">Pelajari Lebih Lanjut</button>
            </div>
            <div class="col-md-6 mt-4 mt-md-0">
                <img src="https://tse4.mm.bing.net/th/id/OIP.s_d_VmHwyeihL3uWRcWvhAHaFV?pid=Api&P=0&h=180" alt="Ilustrasi" class="img-fluid rounded shadow">
            </div>
        </div>

        <hr class="text-success my-5">

        <div class="row text-center mb-4" id="fitur">
            <div class="col-12">
                <h2 class="text-primary-green fw-bold">Fitur Unggulan Kami</h2>
                <p class="text-muted">Modul sistem informasi yang tersedia untuk pengguna.</p>
            </div>
        </div>

        <div class="row g-4">
            @foreach($features as $index => $feature)
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100 shadow-sm feature-card border-0">
                        <div class="card-body">
                            <h5 class="card-title fw-bold text-primary-green">{{ $index + 1 }}. {{ $feature }}</h5>
                            <p class="card-text text-muted mt-3">Modul terintegrasi untuk mendukung proses operasional {{ strtolower($feature) }} secara otomatis.</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection