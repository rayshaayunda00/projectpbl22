@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="card p-4">
        <h4 class="mb-4">Edit Profil</h4>

        <form action="{{ route('user.profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label>Nama</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
            </div>

            <div class="mb-3">
                <label>No. Telepon</label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}">
            </div>

            <div class="mb-3">
                <label>Alamat</label>
                <textarea name="address" class="form-control" rows="3">{{ old('address', $user->address) }}</textarea>
            </div>

            <div class="mb-3">
                <label>Foto Profil</label><br>
                @if ($user->photo)
                    <img src="{{ asset('uploads/profile/' . $user->photo) }}" width="100" class="rounded mb-2">
                @endif
                <input type="file" name="photo" class="form-control">
            </div>

            <button type="submit" class="btn btn-maroon">Simpan Perubahan</button>
            <a href="{{ route('user.profile') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection
