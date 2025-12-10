@extends('layouts.master')

@section('content')

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    {{-- Tambahkan header sederhana dan tombol --}}
                    <h3 class="font-semibold text-lg text-gray-800 leading-tight mb-4">
                        Selamat Datang, {{ Auth::user()->name }}!
                    </h3>
                    
                    <p class="mb-4">Anda login sebagai **{{ Auth::user()->role }}**.</p>
                    
                    {{-- TOMBOL KE HALAMAN MAHASISWA --}}
                    <a href="{{ route('mahasiswa.index') }}" 
                       class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500 focus:outline-none focus:border-indigo-700 focus:ring ring-indigo-300 disabled:opacity-25 transition ease-in-out duration-150">
                        Lihat Data Mahasiswa
                    </a>
                    
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
@endsection