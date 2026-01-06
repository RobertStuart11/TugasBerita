@extends('layouts.dashboard')

@section('title', 'Tambah Berita Baru')

@section('content')
<div class="row">
    <div class="col-md-8">
        <h4>Tambah Berita Baru</h4>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('news.store') }}" method="POST">
            @csrf

            <!-- Judul -->
            <div class="mb-3">
                <label for="title" class="form-label">Judul Berita</label>
                <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
            </div>

            <!-- Cuplikan -->
            <div class="mb-3">
                <label for="excerpt" class="form-label">Cuplikan</label>
                <textarea name="excerpt" class="form-control" rows="3" required>{{ old('excerpt') }}</textarea>
            </div>

            <!-- Konten -->
            <div class="mb-3">
                <label for="content" class="form-label">Konten Berita</label>
                <textarea name="content" class="form-control" rows="8" required>{{ old('content') }}</textarea>
                <small class="text-muted">Masukkan konten HTML langsung (opsional: gunakan editor WYSIWYG nanti)</small>
            </div>

            <!-- Kategori -->
            <div class="mb-3">
                <label for="category_id" class="form-label">Kategori</label>
                <select name="category_id" class="form-select" required>
                    <option value="">Pilih Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Status -->
            <div class="mb-3">
                <label class="form-label">Status</label>
                <div>
                    <div class="form-check form-check-inline">
                        <input type="radio" name="status" value="draft" id="status-draft" class="form-check-input" {{ old('status', 'draft') == 'draft' ? 'checked' : '' }} required>
                        <label for="status-draft" class="form-check-label">Draft</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input type="radio" name="status" value="published" id="status-published" class="form-check-input" {{ old('status') == 'published' ? 'checked' : '' }} required>
                        <label for="status-published" class="form-check-label">Terbitkan</label>
                    </div>
                </div>
            </div>

            <!-- Tanggal Publikasi -->
            <div class="mb-3" id="published-at-group">
                <label for="published_at" class="form-label">Tanggal Publikasi</label>
                <input type="datetime-local" name="published_at" class="form-control" 
                       value="{{ old('published_at') ? \Carbon\Carbon::parse(old('published_at'))->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i') }}">
                <small class="text-muted">Wajib diisi jika status "Terbitkan"</small>
            </div>

            <!-- Tag -->
            <div class="mb-3">
                <label class="form-label">Tag</label>
                <div class="row">
                    @foreach($tags as $tag)
                    <div class="col-md-6">
                        <div class="form-check">
                            <input type="checkbox" name="tags[]" value="{{ $tag->id }}" id="tag-{{ $tag->id }}" 
                                   class="form-check-input" {{ in_array($tag->id, old('tags', [])) ? 'checked' : '' }}>
                            <label for="tag-{{ $tag->id }}" class="form-check-label">{{ $tag->name }}</label>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan Berita</button>
                <a href="{{ route('news.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<script>
// Tampilkan/sembunyikan tanggal publikasi berdasarkan status
document.addEventListener('DOMContentLoaded', function() {
    const statusDraft = document.getElementById('status-draft');
    const statusPublished = document.getElementById('status-published');
    const publishedAtGroup = document.getElementById('published-at-group');

    function togglePublishedAt() {
        if (statusPublished.checked) {
            publishedAtGroup.style.display = 'block';
        } else {
            publishedAtGroup.style.display = 'none';
        }
    }

    statusDraft.addEventListener('change', togglePublishedAt);
    statusPublished.addEventListener('change', togglePublishedAt);
    togglePublishedAt(); // Inisialisasi
});
</script>
@endsection