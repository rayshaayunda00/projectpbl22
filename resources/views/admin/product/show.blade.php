@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Detail Produk</h3>
        <a href="{{ route('admin.products.manage') }}" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h4>Informasi Produk</h4>
                    <table class="table table-bordered">
                        <tr>
                            <th width="30%">Nama Produk</th>
                            <td>{{ $product->nama_produk }}</td>
                        </tr>
                        <tr>
                            <th>Kategori</th>
                            <td>{{ $product->kategori }}</td>
                        </tr>
                        <tr>
                            <th>Bahan</th>
                            <td>{{ $product->bahan }}</td>
                        </tr>
                        <tr>
                            <th>Deskripsi</th>
                            <td>{{ $product->deskripsi }}</td>
                        </tr>
                        <tr>
                            <th>Pre-Order</th>
                            <td>
                                @if($product->pre_order)
                                    <span class="badge bg-success">YA</span>
                                @else
                                    <span class="badge bg-secondary">TIDAK</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Best Seller</th>
                            <td>
                                @if($product->is_best_seller)
                                    <span class="badge bg-warning text-dark">
                                        <i class="fas fa-fire me-1"></i> BEST SELLER
                                    </span>
                                @else
                                    <span class="badge bg-light text-dark border">
                                        <i class="fas fa-star me-1"></i> REGULAR
                                    </span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Harga Umum</th>
                            <td>
                                @if($product->harga)
                                    Rp {{ number_format($product->harga,0,',','.') }}
                                @else
                                    <em>-</em>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Stok Umum</th>
                            <td>{{ $product->stok ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                @if($product->pre_order)
                                    <span class="badge bg-info">PRE-ORDER</span>
                                @else
                                    <span class="badge bg-primary">READY STOCK</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Tanggal Dibuat</th>
                            <td>{{ $product->created_at->format('d M Y H:i') }}</td>
                        </tr>
                        <tr>
                            <th>Terakhir Diupdate</th>
                            <td>{{ $product->updated_at->format('d M Y H:i') }}</td>
                        </tr>
                    </table>
                </div>
                
                <div class="col-md-6">
                    <h4>Foto Produk</h4>
                    <div class="row">
                        @forelse($product->photos as $photo)
                            <div class="col-md-6 mb-3">
                                <img src="{{ asset('storage/'.$photo->path_gambar) }}" alt="Foto Produk" class="img-fluid rounded">
                            </div>
                        @empty
                            <div class="col-12">
                                <p class="text-muted">Tidak ada foto</p>
                            </div>
                        @endforelse
                    </div>
                    
                    <h4 class="mt-4">Panduan Ukuran</h4>
                    @if($product->panduan_ukuran)
                        <a href="{{ asset('storage/'.$product->panduan_ukuran) }}" target="_blank">
                            <img src="{{ asset('storage/'.$product->panduan_ukuran) }}" alt="Panduan Ukuran" class="img-fluid rounded">
                        </a>
                    @else
                        <p class="text-muted">Tidak ada panduan ukuran</p>
                    @endif
                </div>
            </div>
            
            <h4 class="mt-4">Ukuran dan Variasi</h4>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Nama Ukuran</th>
                            <th>Stok</th>
                            <th>Harga</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($product->sizes as $size)
                            <tr>
                                <td>
                                    <strong>{{ $size->nama_ukuran }}</strong>
                                </td>
                                <td>
                                    @if($size->stok > 0)
                                        <span class="badge bg-success">{{ $size->stok }} pcs</span>
                                    @else
                                        <span class="badge bg-danger">Habis</span>
                                    @endif
                                </td>
                                <td>
                                    @if($size->harga)
                                        <strong>Rp {{ number_format($size->harga,0,',','.') }}</strong>
                                    @else
                                        <em>-</em>
                                    @endif
                                </td>
                                <td>
                                    @if($size->stok > 0)
                                        <span class="badge bg-success">Tersedia</span>
                                    @else
                                        <span class="badge bg-danger">Kosong</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center">Tidak ada ukuran</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="mt-4">
                <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-warning">
                    <i class="fas fa-edit me-1"></i> Edit Produk
                </a>
                
                
                
                <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="d-inline">
                    @csrf 
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin hapus produk ini?')">
                        <i class="fas fa-trash me-1"></i> Hapus Produk
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

<style>
    .bg-maroon {
        background-color: #800000;
    }
    
    .badge.bg-warning.text-dark {
        background: linear-gradient(135deg, #d4af37, #f7ef8a) !important;
        border: 2px solid #d4af37;
        font-weight: 700;
        padding: 6px 12px;
    }
    
    .table th {
        background-color: #f8f9fa;
    }
    
    .table-bordered th,
    .table-bordered td {
        border: 1px solid #dee2e6;
    }
    
    .table tr:hover {
        background-color: #f8f9fa;
    }
    
    .card {
        border-radius: 10px;
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
    }
    
    .card-body h4 {
        color: #495057;
        border-bottom: 2px solid #e9ecef;
        padding-bottom: 10px;
        margin-bottom: 20px;
    }
    
    .img-fluid.rounded {
        border: 2px solid #e9ecef;
        transition: transform 0.3s ease;
    }
    
    .img-fluid.rounded:hover {
        transform: scale(1.02);
        border-color: #800000;
    }
</style>