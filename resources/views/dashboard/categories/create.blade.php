@extends('layouts.dashboard')
@section('title', 'Tambah Kategori')
@section('content')
<div class="row">
    <div class="col-md-6">
        <h4>Tambah Kategori Baru</h4>
        <form action="{{ route('dashboard.categories.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label>Nama Kategori</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('dashboard.categories.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection