@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="display-5 fw-bold">Berita Terbaru</h1>
        
        <!-- Filter Kategori -->
        <div class="dropdown">
            <button class="btn btn-outline-secondary dropdown-toggle" type="button" id="categoryFilter" data-bs-toggle="dropdown">
                {{ request('category') ? 'Kategori: ' . request('category') : 'Semua Kategori' }}
            </button>
            <ul class="dropdown-menu" aria-labelledby="categoryFilter">
                <li><a class="dropdown-item" href="{{ url('/') }}">Semua Kategori</a></li>
                @foreach($allCategories as $cat)
                    <li><a class="dropdown-item" href="{{ url('/?category=' . $cat->slug) }}">{{ $cat->name }}</a></li>
                @endforeach
            </ul>
        </div>
    </div>

    <div class="row g-4">
        @forelse($newsList as $news)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm border-0 rounded-3 overflow-hidden">
                    <!-- Gambar Thumbnail (opsional) -->
                    <div class="position-relative">
                        <img src="{{ asset('images.jpeg') }}" 
                            class="card-img-top" alt="{{ $news->title }}" style="height: 200px; object-fit: cover;">
                        <div class="position-absolute top-0 start-0 m-2">
                            <span class="badge bg-primary">{{ $news->category->name }}</span>
                        </div>
                    </div>

                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold mb-2">
                            <a href="{{ route('news.show', $news) }}" class="text-dark text-decoration-none">
                                {{ Str::limit($news->title, 50) }}
                            </a>
                        </h5>
                        
                        <p class="text-muted small mb-3">
                            Oleh <strong>{{ $news->author->name }}</strong> • 
                            {{ $news->published_at ? \Carbon\Carbon::parse($news->published_at)->format('d M Y') : 'Tanggal tidak tersedia' }}
                        </p>
                        
                        <p class="card-text mb-3 flex-grow-1">
                            {{ Str::limit($news->excerpt, 100) }}
                        </p>
                        
                        <!-- Tag -->
                        <div class="mb-3">
                            @foreach($news->tags as $tag)
                                <span class="badge bg-light text-dark me-1">{{ $tag->name }}</span>
                            @endforeach
                        </div>
                        
                        <a href="{{ route('news.show', $news) }}" class="btn btn-outline-primary btn-sm mt-auto">
                            Baca Selengkapnya →
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info text-center py-5">
                    <h5>Belum ada berita yang dipublikasikan.</h5>
                    <p>Silakan kembali nanti!</p>
                </div>
            </div>
        @endforelse
    </div>

    
</div>
@endsection