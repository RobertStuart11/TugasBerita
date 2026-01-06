@extends('layouts.dashboard')

@section('title', 'Edit Profil')

@section('content')
<div class="row">
    <div class="col-md-6">
        <h4>Profil Saya</h4>
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        <form action="{{ route('profile.update') }}" method="POST">
            @csrf
            @method('PATCH')
            
            <div class="mb-3">
                <label>Nama</label>
                <input type="text" class="form-control" value="{{ Auth::user()->name }}" disabled>
            </div>
            
            <div class="mb-3">
                <label>Email</label>
                <input type="email" class="form-control" value="{{ Auth::user()->email }}" disabled>
            </div>
            
            <div class="mb-3">
                <label>Bio</label>
                <textarea name="bio" class="form-control" rows="3">{{ Auth::user()->profile?->bio }}</textarea>
            </div>
            
            <div class="mb-3">
                <label>Nomor Telepon</label>
                <input type="text" name="phone" class="form-control" value="{{ Auth::user()->profile?->phone }}">
            </div>
            
            <div class="mb-3">
                <label>URL Foto Profil</label>
                <input type="url" name="photo_url" class="form-control" value="{{ Auth::user()->profile?->photo_url }}">
                <small class="text-muted">Contoh: https://via.placeholder.com/150</small>
            </div>
            
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </form>
    </div>
</div>
@endsection
