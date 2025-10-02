@extends('layouts.app')

@section('content')
<div class="container mt-5">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row">
        <div class="col-md-3">
            <div class="card p-3 text-center">
                <img src="{{ $user->photo ? asset('uploads/profile/' . $user->photo) : asset('images/default-user.png') }}"
                     class="rounded-circle mb-3" width="120" height="120" alt="Foto Profil">
                <h5>{{ $user->name }}</h5>
                <p class="text-muted">{{ $user->email }}</p>
                <a href="{{ route('user.profile.edit') }}" class="btn btn-maroon w-100">Edit Profil</a>
            </div>
        </div>

        <div class="col-md-9">
            <ul class="nav nav-tabs mb-3">
                <li class="nav-item">
                    <a class="nav-link active" data-bs-toggle="tab" href="#profil">Profil Saya</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#pesanan">Pesanan Saya</a>
                </li>
            </ul>

            <div class="tab-content">
                <!-- Tab Profil -->
                <div class="tab-pane fade show active" id="profil">
                    <div class="card p-4">
                        <h5>Informasi Akun</h5>
                        <p><strong>Nama:</strong> {{ $user->name }}</p>
                        <p><strong>Email:</strong> {{ $user->email }}</p>
                        <p><strong>No. Telepon:</strong> {{ $user->phone ?? '-' }}</p>
                        <p><strong>Alamat:</strong> {{ $user->address ?? '-' }}</p>
                    </div>
                </div>

                <!-- Tab Pesanan -->
                <div class="tab-pane fade" id="pesanan">
                    @include('user.orders')
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
