@extends('layouts.app')

@section('content')
<div class="container text-center py-5">
    <h3>🛒 Keranjang Kosong</h3>
    <p>Silakan login terlebih dahulu untuk melihat keranjang belanja Anda.</p>
    <a href="{{ route('login') }}" class="btn btn-maroon">Login Sekarang</a>
</div>
@endsection
