@extends('layouts.admin')

@section('content')
<div class="container">
    <h3>Daftar Produk</h3>
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary mb-3">+ Tambah Produk</a>

       <!-- Statistik Produk -->
    <div class="row mb-4">
        <!-- Card Total Produk dengan Dropdown -->
        <div class="col-md-4">
            <div class="card text-white p-3" style="background-color: #800000;">
                <h5 class="mb-3">Total Produk</h5>
                <div class="dropdown mb-3">
                    <button class="btn btn-sm btn-outline-light dropdown-toggle" type="button" id="kategoriDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        Pilih Kategori Total
                    </button>
                    <ul class="dropdown-menu" aria-labelledby="kategoriDropdown">
                        <li><a class="dropdown-item kategori-item" href="#" data-kategori="semua">Semua</a></li>
                        <li><a class="dropdown-item kategori-item" href="#" data-kategori="anak">Anak-anak</a></li>
                        <li><a class="dropdown-item kategori-item" href="#" data-kategori="remaja">Remaja</a></li>
                        <li><a class="dropdown-item kategori-item" href="#" data-kategori="dewasa">Dewasa</a></li>
                    </ul>
                </div>
                <h3 id="totalProduk">{{ $statistik['total'] }}</h3>
                <p id="kategoriLabel" class="mb-0">Semua Produk</p>
            </div>
        </div>
        
        <!-- Card Pre-Order -->
        <div class="col-md-4">
            <div class="card bg-success text-white text-center p-3">
                <h5>Pre-Order</h5>
                <h3>{{ $statistik['preorder'] }}</h3>
                <p class="mb-0">Jumlah Produk Pre-Order</p>
            </div>
        </div>
        
        <!-- Card Ready Stock -->
        <div class="col-md-4">
            <div class="card bg-info text-white text-center p-3">
                <h5>Ready Stock</h5>
                <h3>{{ $statistik['ready'] }}</h3>
                <p class="mb-0">Jumlah Produk Ready</p>
            </div>
        </div>
    </div>


    <table class="table table-bordered">
        <thead class="table-light">
            <tr>
                <th>No</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Harga Umum</th>
                <th>Stok Umum</th>
                <th>Bahan</th>
                <th>Deskripsi</th>
                <th>Pre-Order</th>
                <th>Ukuran</th>
                <th>Foto Produk</th>
                <th>Panduan Ukuran</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        @forelse($produk as $index => $p)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $p->nama_produk }}</td>
                <td>{{ $p->kategori }}</td>
                <td>
                    @if($p->harga)
                        Rp {{ number_format($p->harga,0,',','.') }}
                    @else
                        <em>-</em>
                    @endif
                </td>
                <td>{{ $p->stok ?? '-' }}</td>
                <td>{{ $p->bahan }}</td>
                <td>{{ Str::limit($p->deskripsi, 50) }}</td>
                <td>
                    @if($p->pre_order)
                        <span class="badge bg-success">YA</span>
                    @else
                        <span class="badge bg-secondary">TIDAK</span>
                    @endif
                </td>
                <td>
                    @forelse($p->sizes as $s)
                        <strong>{{ $s->nama_ukuran }}</strong><br>
                        Stok: {{ $s->stok ?? '-' }}<br>
                        Harga: Rp {{ $s->harga ? number_format($s->harga,0,',','.') : '-' }}<br>
                        <hr>
                    @empty
                        <em>Tidak ada ukuran</em>
                    @endforelse
                </td>
                <td>
                    @forelse($p->photos as $photo)
                        <img src="{{ asset('storage/'.$photo->path_gambar) }}" alt="Foto Produk" width="80" class="mb-2 rounded">
                    @empty
                        <em>Tidak ada foto</em>
                    @endforelse
                </td>
                <td>
                    @if($p->panduan_ukuran)
                        <a href="{{ asset('storage/'.$p->panduan_ukuran) }}" target="_blank">
                            <img src="{{ asset('storage/'.$p->panduan_ukuran) }}" alt="Panduan Ukuran" width="80" class="mb-2 rounded">
                        </a>
                    @else
                        <em>-</em>
                    @endif
                </td>
                <td>
                    <a href="{{ route('admin.product.show', $p->id) }}" class="btn btn-info btn-sm mb-1">Detail</a>
                    <a href="{{ route('admin.products.edit', $p->id) }}" class="btn btn-warning btn-sm mb-1">Edit</a>
                    
                    <form action="{{ route('admin.products.destroy', $p->id) }}" method="POST" class="d-inline">
                        @csrf 
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus produk ini?')">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="12" class="text-center">Belum ada produk</td>
            </tr>
        @endforelse
        </tbody>
    </table>
    
    <!-- Pagination -->
    <div class="d-flex justify-content-center">
        {{ $produk->links() }}
    </div>
</div>
@endsection


<script>
document.addEventListener('DOMContentLoaded', function() {
    const kategoriItems = document.querySelectorAll('.kategori-item');
    const totalProdukElement = document.getElementById('totalProduk');
    const kategoriLabelElement = document.getElementById('kategoriLabel');
    const dropdownToggle = document.getElementById('kategoriDropdown');
    
    // Data statistik dari PHP (dikonversi ke JavaScript)
    const statistik = {
        'semua': {{ $statistik['total'] }},
        'anak': {{ $statistik['anak'] }},
        'remaja': {{ $statistik['remaja'] }},
        'dewasa': {{ $statistik['dewasa'] }}
    };
    
    // Label untuk setiap kategori
    const kategoriLabels = {
        'semua': 'Semua Produk',
        'anak': 'Produk Anak-anak',
        'remaja': 'Produk Remaja',
        'dewasa': 'Produk Dewasa'
    };
    
    // Tambahkan event listener untuk setiap item dropdown
    kategoriItems.forEach(item => {
        item.addEventListener('click', function(e) {
            e.preventDefault();
            
            const kategori = this.getAttribute('data-kategori');
            const total = statistik[kategori];
            const label = kategoriLabels[kategori];
            
            // Update tampilan
            totalProdukElement.textContent = total;
            kategoriLabelElement.textContent = label;
            
            // Update teks dropdown
            dropdownToggle.textContent = this.textContent;
        });
    });
});
</script>

<style>
    .card[style*="background-color: #800000"] {
        background-color: #800000 !important;
    }
    .btn-maroon {
        background-color: #800000;
        color: white;
    }
    .btn-maroon:hover {
        background-color: #600000;
        color: white;
    }
    .dropdown-menu {
        background-color: #800000;
        border: 1px solid rgba(255, 255, 255, 0.2);
    }
    .dropdown-item {
        color: white;
    }
    .dropdown-item:hover {
        background-color: rgba(255, 255, 255, 0.1);
        color: white;
    }
</style>