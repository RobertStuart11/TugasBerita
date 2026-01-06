@extends('layouts.dashboard')

@section('title', 'Dashboard Admin')

@section('content')
<div class="row g-4">
    <!-- Statistik -->
    <div class="col-md-4">
        <div class="card bg-gradient-primary text-white shadow-sm h-100 border-0">
            <div class="card-body d-flex align-items-center">
                <div class="me-3">
                    <i class="bi bi-newspaper fs-2"></i>
                </div>
                <div>
                    <h6 class="card-title mb-1">Total Berita</h6>
                    <p class="display-5 fw-bold mb-0">{{ \App\Models\News::count() }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card bg-gradient-success text-white shadow-sm h-100 border-0">
            <div class="card-body d-flex align-items-center">
                <div class="me-3">
                    <i class="bi bi-check-circle fs-2"></i>
                </div>
                <div>
                    <h6 class="card-title mb-1">Berita Terbit</h6>
                    <p class="display-5 fw-bold mb-0">{{ \App\Models\News::where('status', 'published')->count() }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card bg-gradient-info text-white shadow-sm h-100 border-0">
            <div class="card-body d-flex align-items-center">
                <div class="me-3">
                    <i class="bi bi-tags fs-2"></i>
                </div>
                <div>
                    <h6 class="card-title mb-1">Kategori</h6>
                    <p class="display-5 fw-bold mb-0">{{ \App\Models\Category::count() }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Aksi Cepat -->
<div class="row g-4 mt-4">
    <div class="col-md-6">
        <a href="{{ route('news.create') }}" class="btn btn-success w-100 rounded-pill py-3 shadow-sm">
            <i class="bi bi-plus-circle me-2"></i> Tambah Berita
        </a>
    </div>
    <div class="col-md-6">
        <a href="{{ route('categories.create') }}" class="btn btn-info w-100 rounded-pill py-3 shadow-sm">
            <i class="bi bi-folder-plus me-2"></i> Tambah Kategori
        </a>
    </div>
</div>

<!-- Daftar Berita Terbaru -->
<div class="row g-4 mt-4">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header d-flex justify-content-between align-items-center bg-white">
                <h5 class="mb-0">Berita Terbaru</h5>
                <a href="{{ route('news.index') }}" class="btn btn-sm btn-outline-secondary">
                    Lihat Semua
                </a>
            </div>
            <div class="card-body">
                @forelse(\App\Models\News::latest()->take(5)->get() as $news)
                    <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
                        <div>
                            <h6 class="mb-1">
                                <a href="{{ route('news.edit', $news) }}" class="text-dark text-decoration-none">
                                    {{ Str::limit($news->title, 40) }}
                                </a>
                            </h6>
                            <small class="text-muted d-block">
                                {{ $news->published_at ? \Carbon\Carbon::parse($news->published_at)->format('d M Y') : 'Tanggal tidak tersedia' }} • 
                                <span class="badge bg-light text-dark">{{ $news->category->name }}</span>
                            </small>
                        </div>
                        <span class="badge {{ $news->status === 'published' ? 'bg-success' : 'bg-warning' }}">
                            {{ ucfirst($news->status) }}
                        </span>
                    </div>
                @empty
                    <p class="text-muted">Belum ada berita.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Profil Pengguna -->
    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white">
                <h5 class="mb-0">Profil Saya</h5>
            </div>
            <div class="card-body text-center">
                @if(Auth::user()->profile?->photo_url)
                    <img src="{{ Auth::user()->profile->photo_url }}" 
                         class="rounded-circle mb-3" 
                         alt="Foto {{ Auth::user()->name }}" 
                         width="80" height="80"
                         style="border: 3px solid #0d6efd;">
                @endif
                <h6>{{ Auth::user()->name }}</h6>
                <p class="text-muted mb-1">{{ Auth::user()->email }}</p>
                <p class="text-muted mb-3">{{ Auth::user()->profile?->bio ?? 'Belum ada bio.' }}</p>
                <a href="{{ route('profile.edit') }}" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-pencil me-1"></i> Edit Profil
                </a>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-gradient-primary {
        background: linear-gradient(135deg, #0d6efd, #0b5ed7);
    }
    .bg-gradient-success {
        background: linear-gradient(135deg, #198754, #157347);
    }
    .bg-gradient-info {
        background: linear-gradient(135deg, #0dcaf0, #0dcaf0);
    }
    .card {
        transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
    }
    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.1) !important;
    }
    .card-header {
        border-bottom: 1px solid #dee2e6;
    }
    .badge.bg-light.text-dark {
        font-size: 0.75rem;
        padding: 0.5em 0.75em;
    }
    .btn.btn-outline-primary {
        border-color: #0d6efd;
        color: #0d6efd;
    }
    .btn.btn-outline-primary:hover {
        background-color: #0d6efd;
        color: white;
    }
</style>
@endsection