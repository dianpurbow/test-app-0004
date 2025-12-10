@extends('layouts.master')

@section('title', 'Data Mahasiswa')

@section('content')

<div class="container content-section">
    <h1 class="page-title">Data Mahasiswa</h1>

    {{-- Tampilkan notifikasi sukses --}}
    @if (session('success'))
        <div style="background-color: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
            {{ session('success') }}
        </div>
    @endif

    {{-- 1. Sembunyikan Tombol Tambah dari Pengunjung --}}
    @can('isAdmin')
        <a href="{{ route('mahasiswa.create') }}" class="btn btn-success" style="margin-bottom: 20px;">+ Tambah Mahasiswa Baru</a>
    @endcan

    <div class="table-container">
        <table class="styled-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Fakultas</th>
                    {{-- 2. Sembunyikan Kolom Header Aksi dari Pengunjung --}}
                    @can('isAdmin')
                        <th>Aksi</th>
                    @endcan
                </tr>
            </thead>
            <tbody>
                @forelse ($mahasiswas as $mahasiswa)
                    <tr>
                        <td>{{ $loop->iteration + $mahasiswas->firstItem() - 1 }}</td>
                        <td>{{ $mahasiswa->nim }}</td>
                        <td>{{ $mahasiswa->nama }}</td>
                        <td>{{ $mahasiswa->fakultas }}</td>
                        
                        {{-- 3. Sembunyikan Kolom Tombol Aksi dari Pengunjung --}}
                        @can('isAdmin')
                            <td class="action-buttons">
                                <a href="{{ route('mahasiswa.edit', $mahasiswa->id) }}" class="btn btn-warning">Edit</a>
                                
                                <form action="{{ route('mahasiswa.destroy', $mahasiswa->id) }}" method="POST" class="delete-form">
                                    @csrf
                                    @method('DELETE')
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Hapus</button>
                                </form>
                            </td>
                        @endcan
                        
                    </tr>
                @empty
                    <tr>
                        {{-- 4. Sesuaikan Colspan jika tidak ada data --}}
                        @can('isAdmin')
                            <td colspan="5" style="text-align: center;">Tidak ada data mahasiswa.</td>
                        @else
                            <td colspan="4" style="text-align: center;">Tidak ada data mahasiswa.</td>
                        @endcan
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div style="margin-top: 20px;">
        {{ $mahasiswas->links() }}
    </div>

</div>

@endsection