@extends('layouts.app')

@section('styles')
<style>
    /* Tombol utama (Kirim Pesanan) */
    .btn-custom-submit {
        background: linear-gradient(135deg, var(--maroon), #a00000);
        color: #fff;
        font-weight: 600;
        border: none;
        border-radius: 30px;
        padding: 10px 30px;
        transition: all 0.3s ease;
        box-shadow: 0 6px 15px rgba(139, 0, 0, 0.2);
    }

    .btn-custom-submit:hover {
        background: linear-gradient(135deg, #a00000, var(--maroon-dark));
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(139, 0, 0, 0.3);
        color: #fff;
    }

    /* Tombol kembali */
    .btn-outline-maroon {
        border: 2px solid var(--maroon);
        color: var(--maroon);
        font-weight: 600;
        border-radius: 30px;
        padding: 8px 25px;
        transition: all 0.3s ease;
    }

    .btn-outline-maroon:hover {
        background: var(--maroon);
        color: white;
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(139, 0, 0, 0.15);
    }

    /* Bagian keunggulan */
    .features-section {
        margin-top: 80px;
    }

    .feature-card {
        background-color: #f8f9fa;
        border: 1px solid #eee;
        border-radius: 20px;
        padding: 30px 20px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
    }

    .feature-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(139, 0, 0, 0.15);
    }

    .feature-icon {
        font-size: 2.2rem;
        margin-bottom: 10px;
    }

    .feature-title {
        font-weight: 700;
        color: var(--maroon-dark);
        margin-bottom: 5px;
    }

    .feature-text {
        color: #6c757d;
        font-size: 0.95rem;
    }
</style>
@endsection

@section('content')
<div class="container py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold" style="color: var(--maroon-dark);">Formulir Custom Order</h2>
        <p class="text-muted">Isi formulir di bawah untuk membuat pesanan sesuai keinginan Anda.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success text-center">
            {{ session('success') }}
        </div>
    @endif

    <div class="row justify-content-center">
        <div class="col-md-8">
            <form action="{{ route('custom.order.store') }}" method="POST" enctype="multipart/form-data" class="p-4 bg-white rounded-4 shadow-sm">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" value="{{ old('nama') }}" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Nomor Telepon</label>
                        <input type="text" name="telepon" class="form-control" value="{{ old('telepon') }}" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Jenis Produk</label>
                    <input type="text" name="jenis_produk" class="form-control" placeholder="Contoh: Tas kulit, Dompet, Aksesori" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Deskripsi Custom</label>
                    <textarea name="deskripsi" class="form-control" rows="5" placeholder="Jelaskan detail pesanan Anda, seperti warna, bahan, ukuran, dll." required></textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Upload Gambar Referensi (Opsional)</label>
                    <input type="file" name="file_referensi" class="form-control">
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    <a href="{{ url('/') }}" class="btn btn-outline-maroon">
                        ← Kembali
                    </a>

                    <button type="submit" class="btn btn-custom-submit">
                        Kirim Pesanan Custom ✨
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Bagian keunggulan -->
    <div class="features-section text-center">
        <div class="row justify-content-center">
            <div class="col-md-4 mb-4">
                <div class="feature-card">
                    <div class="feature-icon">🎨</div>
                    <h5 class="feature-title">Desain Unik</h5>
                    <p class="feature-text">Sesuai dengan selera dan kebutuhan Anda</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="feature-card">
                    <div class="feature-icon">⚡</div>
                    <h5 class="feature-title">Proses Cepat</h5>
                    <p class="feature-text">Respon 24 jam, pengerjaan 2-5 hari</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="feature-card">
                    <div class="feature-icon">🏆</div>
                    <h5 class="feature-title">Kualitas Terjamin</h5>
                    <p class="feature-text">Dikerjakan oleh pengrajin berpengalaman</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
