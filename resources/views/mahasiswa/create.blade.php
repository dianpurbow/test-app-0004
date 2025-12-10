@extends('layouts.app')

@section('title', 'Tambah Mahasiswa Baru')

@section('content')
<div class="container content-section">
    <h1 class="page-title">Tambah Data Mahasiswa</h1>

    {{-- Tampilkan error validasi --}}
    @if ($errors->any())
        <div style="background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
            <strong>Whoops!</strong> Ada masalah dengan input Anda.<br><br>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('mahasiswa.store') }}" method="POST" class="contact-form">
        @csrf
        <div class="form-group">
            <label for="nim">NIM</label>
            <input type="text" id="nim" name="nim" class="form-control" value="{{ old('nim') }}" required>
        </div>
        <div class="form-group">
            <label for="nama">Nama Lengkap</label>
            <input type="text" id="nama" name="nama" class="form-control" value="{{ old('nama') }}" required>
        </div>
        <div class="form-group">
            <label for="fakultas">Fakultas</label>
            <input type="text" id="fakultas" name="fakultas" class="form-control" value="{{ old('fakultas') }}" required>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('mahasiswa.index') }}" class="btn" style="background-color: #6c757d; color: white;">Batal</a>
    </form>
</div>
@endsection
