@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <!-- Judul Berita -->
            <h1 class="display-5 fw-bold mb-3">{{ $news->title }}</h1>

            <!-- Meta Informasi -->
            <div class="d-flex justify-content-between align-items-center mb-4 p-3 bg-light rounded">
                <div>
                    <span class="badge bg-primary me-2">{{ $news->category->name }}</span>
                    <small class="text-muted">
                        Oleh <strong>{{ $news->author->name }}</strong> • 
                        {{ $news->published_at ? \Carbon\Carbon::parse($news->published_at)->format('d M Y H:i') : 'Tanggal tidak tersedia' }}
                    </small>
                </div>
                <a href="{{ route('news.index') }}" class="btn btn-outline-secondary btn-sm">&larr; Kembali ke Beranda</a>
            </div>

            <!-- Konten Berita -->
            <div class="mb-5">
                {!! $news->content !!}
            </div>

            <!-- Profil Penulis -->
            @if($news->author->profile)
                <div class="card mb-4">
                    <div class="card-body d-flex">
                        @if($news->author->profile->photo_url)
                            <img src="{{ $news->author->profile->photo_url }}" 
                                 class="rounded-circle me-3" 
                                 alt="Foto {{ $news->author->name }}" 
                                 width="80" height="80">
                        @endif
                        <div>
                            <h5 class="card-title mb-1">{{ $news->author->name }}</h5>
                            <p class="text-muted mb-1">{{ $news->author->email }}</p>
                            <p class="mb-0">{{ $news->author->profile->bio ?? 'Belum ada bio.' }}</p>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Tag -->
            <div class="mt-4">
                <h6>Tag:</h6>
                <div>
                    @foreach($news->tags as $tag)
                        <span class="badge bg-secondary me-2">{{ $tag->name }}</span>
                    @endforeach
                    @if($news->tags->isEmpty())
                        <span class="text-muted">Tidak ada tag</span>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection