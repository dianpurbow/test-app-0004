@extends('layouts.master')

@section('title', 'Contact Us')

@section('content')
<div class="container content-section">
    <h1 class="page-title">Hubungi Kami</h1>
    <p>Kami senang mendengar dari Anda. Silakan isi form di bawah ini.</p>
    <form action="#" method="POST" class="contact-form">
        <div class="form-group">
            <label for="name">Nama</label>
            <input type="text" id="name" name="name" required>
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>
        </div>
        <div class="form-group">
            <label for="message">Pesan</label>
            <textarea id="message" name="message" rows="5" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Kirim Pesan</button>
    </form>
</div>
@endsection