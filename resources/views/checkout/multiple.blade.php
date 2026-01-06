@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h2 class="mb-4">Ringkasan Pesanan</h2>

    <div class="card p-4 shadow-sm">
        <form id="checkoutMultipleForm" action="{{ route('checkout.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="is_multiple" value="true">
            
            <!-- FORM ALAMAT -->
            <h5 class="mb-3">Alamat Pengiriman</h5>
            <div class="mb-3">
                <label class="form-label">Nama Penerima</label>
                <input type="text" name="nama_penerima" class="form-control" value="{{ old('nama_penerima') }}" required>
                @error('nama_penerima')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">No. Telepon</label>
                <input type="text" name="telepon" class="form-control" value="{{ old('telepon') }}" required>
                @error('telepon')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Provinsi</label>
                <input type="text" name="provinsi" class="form-control" value="{{ old('provinsi') }}" required>
                @error('provinsi')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Kota / Kabupaten</label>
                <input type="text" name="kota" class="form-control" value="{{ old('kota') }}" required>
                @error('kota')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Kecamatan</label>
                <input type="text" name="kecamatan" class="form-control" value="{{ old('kecamatan') }}" required>
                @error('kecamatan')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Desa / Kelurahan</label>
                <input type="text" name="desa" class="form-control" value="{{ old('desa') }}">
                @error('desa')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Kode Pos</label>
                <input type="text" name="kode_pos" class="form-control" value="{{ old('kode_pos') }}" required maxlength="10">
                @error('kode_pos')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Alamat Lengkap</label>
                <textarea name="alamat_lengkap" class="form-control" rows="2" required>{{ old('alamat_lengkap') }}</textarea>
                @error('alamat_lengkap')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Koordinat Lokasi</label>
                <input type="text" name="jarak_koordinat" class="form-control" 
                       value="{{ old('jarak_koordinat') }}" 
                       placeholder="Contoh: -0.9561957154993589,100.38815976596122" required>
                <div class="form-text">
                    Masukkan koordinat dalam format: latitude,longitude
                </div>
                @error('jarak_koordinat')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
                <div id="coordinate-validation" class="mt-2"></div>
            </div>
            <div class="mb-3">
                <label class="form-label">Catatan (opsional)</label>
                <textarea name="catatan" class="form-control" rows="2">{{ old('catatan') }}</textarea>
                @error('catatan')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <!-- PRODUK MULTIPLE -->
            <hr>
            <h5 class="mt-3 mb-3">Produk Dipesan</h5>
            
            @foreach($cartItems as $item)
            <div class="product-item bg-light rounded p-3 mb-3">
                <div class="row align-items-center">
                    <div class="col-auto">
                        <img src="{{ $item['product']->photos->first() ? asset('storage/' . $item['product']->photos->first()->path_gambar) : 'https://via.placeholder.com/100/FFF8F0/8B0000?text=Poppy+Craft' }}" 
                            width="100" height="100" class="rounded border" style="object-fit: cover;"
                            onerror="this.src='https://via.placeholder.com/100/FFF8F0/8B0000?text=Poppy+Craft'">
                    </div>
                    <div class="col">
                        <strong class="d-block mb-1">{{ $item['product']->nama_produk }}</strong>
                        <div class="text-muted small mb-1">
                            <span class="badge bg-maroon">{{ $item['product']->kategori }}</span>
                        </div>
                        <small class="text-muted">
                            Ukuran: <strong>{{ $item['size'] ? $item['size']->nama_ukuran : 'Standard' }}</strong> | 
                            Qty: <strong>{{ $item['quantity'] }}</strong>
                        </small>
                    </div>
                    <div class="col-auto text-end">
                        <div class="h6 text-maroon mb-0">Rp{{ number_format($item['price'], 0, ',', '.') }}</div>
                        <div class="small text-muted">× {{ $item['quantity'] }}</div>
                        <div class="fw-bold text-dark mt-1">Rp{{ number_format($item['subtotal'], 0, ',', '.') }}</div>
                    </div>
                </div>
                <input type="hidden" name="cart_items[{{ $loop->index }}][cart_item_id]" value="{{ $item['cart_item']->id }}">
                <input type="hidden" name="cart_items[{{ $loop->index }}][quantity]" value="{{ $item['quantity'] }}">
            </div>
            @endforeach

            <!-- ONGKOS KIRIM -->
            <hr>
            <h5 class="mt-3 mb-3">Ongkos Kirim</h5>
            
            <div class="shipping-option mb-2">
                <input class="form-check-input" type="radio" name="ongkir" id="ongkirPadang" value="15000" 
                       {{ old('ongkir') == '15000' ? 'checked' : '' }} required>
                <label class="form-check-label fw-medium" for="ongkirPadang">
                    <i class="fas fa-truck me-2"></i>Dalam Kota Padang - Rp15.000
                </label>
            </div>

            <div class="shipping-option mb-2">
                <input class="form-check-input" type="radio" name="ongkir" id="ongkirLuar" value="35000"
                       {{ old('ongkir') == '35000' ? 'checked' : '' }}>
                <label class="form-check-label fw-medium" for="ongkirLuar">
                    <i class="fas fa-shipping-fast me-2"></i>Luar Kota Padang - Rp35.000
                </label>
            </div>
            @error('ongkir')
                <div class="text-danger small">{{ $message }}</div>
            @enderror

            <!-- METODE PEMBAYARAN -->
            <hr>
            <h5 class="mt-3 mb-3">Metode Pembayaran</h5>
            
            <div class="payment-option mb-2">
                <input class="form-check-input" type="radio" name="payment_method" id="payCOD" value="cod" 
                       {{ old('payment_method', 'cod') == 'cod' ? 'checked' : '' }}>
                <label class="form-check-label fw-medium" for="payCOD">
                    <i class="fas fa-money-bill-wave me-2"></i>COD (Bayar di tempat)
                </label>
            </div>

            <div class="payment-option mb-2">
                <input class="form-check-input" type="radio" name="payment_method" id="payTF" value="transfer"
                       {{ old('payment_method') == 'transfer' ? 'checked' : '' }}>
                <label class="form-check-label fw-medium" for="payTF">
                    <i class="fas fa-university me-2"></i>Transfer Bank
                </label>
                <div class="payment-desc small text-muted ms-4 mt-1">
                    BNI - Imelda Lovita - 0972747490
                </div>
                
                <!-- FORM BUKTI TRANSFER UNTUK TRANSFER BANK -->
                <div id="buktiTransferWrapper" class="mt-3 p-3 bg-light rounded" 
                     style="display: {{ old('payment_method') == 'transfer' ? 'block' : 'none' }};">
                    <div class="mb-2">
                        <label class="form-label fw-medium">Upload Bukti Transfer</label>
                        <input type="file" name="bukti_transfer" class="form-control" accept="image/*" id="buktiTransfer"
                               {{ old('payment_method') == 'transfer' ? '' : 'disabled' }}>
                        <div class="form-text">Format: JPG, PNG (Max: 2MB)</div>
                        @error('bukti_transfer')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div id="buktiTransferPreview" class="mt-2 text-center" style="display:none;">
                        <img id="previewTransferImage" src="#" alt="Preview Bukti Transfer" class="img-thumbnail" style="max-height: 150px;">
                        <button type="button" class="btn btn-sm btn-outline-danger mt-2" onclick="removeBuktiPreview('transfer')">
                            <i class="fas fa-times me-1"></i>Hapus
                        </button>
                    </div>
                </div>
            </div>

            <!-- METODE PEMBAYARAN QRIS -->
            <div class="payment-option mb-2">
                <input class="form-check-input" type="radio" name="payment_method" id="payQRIS" value="qris"
                       {{ old('payment_method') == 'qris' ? 'checked' : '' }}>
                <label class="form-check-label fw-medium" for="payQRIS">
                    <i class="fas fa-qrcode me-2"></i>QRIS
                </label>
                <div class="payment-desc small text-muted ms-4 mt-1">
                    Scan kode QR untuk pembayaran
                </div>
                
                <!-- GAMBAR QRIS -->
                <div id="qrisWrapper" class="mt-3 p-3 bg-light rounded text-center" 
                     style="display: {{ old('payment_method') == 'qris' ? 'block' : 'none' }};">
                    <div class="mb-3">
                        <h6 class="fw-bold text-maroon">Scan Kode QRIS Berikut</h6>
                        @if(file_exists(public_path('storage/images/qris.png')))
                            <img src="{{ asset('storage/images/qris.png') }}" alt="QR Code QRIS" class="img-fluid rounded border" style="max-width: 250px;">
                        @elseif(file_exists(public_path('images/qris.png')))
                            <img src="{{ asset('images/qris.png') }}" alt="QR Code QRIS" class="img-fluid rounded border" style="max-width: 250px;">
                        @else
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle"></i> Gambar QRIS belum tersedia
                            </div>
                        @endif
                        <div class="form-text mt-2">
                            Gunakan aplikasi e-wallet atau mobile banking untuk scan QRIS
                        </div>
                    </div>
                    
                    <!-- FORM BUKTI TRANSFER UNTUK QRIS -->
                    <div class="mt-3 pt-3 border-top">
                        <div class="mb-2">
                            <label class="form-label fw-medium">Upload Bukti Pembayaran QRIS</label>
                            <input type="file" name="bukti_transfer" class="form-control" accept="image/*" id="buktiQris"
                                   {{ old('payment_method') == 'qris' ? '' : 'disabled' }}>
                            <div class="form-text">Format: JPG, PNG (Max: 2MB)</div>
                            @error('bukti_transfer')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div id="buktiQrisPreview" class="mt-2 text-center" style="display:none;">
                            <img id="previewQrisImage" src="#" alt="Preview Bukti QRIS" class="img-thumbnail" style="max-height: 150px;">
                            <button type="button" class="btn btn-sm btn-outline-danger mt-2" onclick="removeBuktiPreview('qris')">
                                <i class="fas fa-times me-1"></i>Hapus
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            @error('payment_method')
                <div class="text-danger small">{{ $message }}</div>
            @enderror

            <!-- RINGKASAN TOTAL -->
            <hr>
            <div class="summary-section bg-light rounded p-4">
                <h5 class="mb-3 text-center">Ringkasan Biaya</h5>
                
                <div class="d-flex justify-content-between mb-2">
                    <span>Subtotal Produk:</span>
                    <span id="subText">Rp{{ number_format($totalSubtotal, 0, ',', '.') }}</span>
                </div>
                
                <div class="d-flex justify-content-between mb-2">
                    <span>Ongkos Kirim:</span>
                    <span id="ongkirText">Rp{{ number_format(old('ongkir', 0), 0, ',', '.') }}</span>
                </div>
                
                <hr class="my-3">
                
                <div class="d-flex justify-content-between align-items-center">
                    <strong class="h5 mb-0">Total:</strong>
                    <strong class="h4 text-maroon mb-0" id="totalText">
                        Rp{{ number_format($totalSubtotal + old('ongkir', 0), 0, ',', '.') }}
                    </strong>
                </div>
            </div>

            <!-- BUTTON -->
            <div class="text-center mt-4">
                <button type="submit" class="btn btn-maroon btn-lg px-5 py-3">
                    <i class="fas fa-shopping-bag me-2"></i>Buat Pesanan
                </button>
                <a href="{{ route('cart.index') }}" class="btn btn-outline-secondary ms-2">
                    <i class="fas fa-arrow-left me-2"></i>Kembali ke Keranjang
                </a>
            </div>
        </form>
    </div>
</div>

<style>
.btn-maroon { background-color: #8B0000; border-color: #8B0000; color: white; }
.btn-maroon:hover { background-color: #5a0000; border-color: #5a0000; color: white; }
.text-maroon { color: #8B0000 !important; }
.bg-maroon { background-color: #8B0000 !important; }
.payment-option, .shipping-option { padding: 12px 15px; border: 2px solid #e9ecef; border-radius: 10px; margin-bottom: 10px; }
.payment-option:hover, .shipping-option:hover { border-color: #8B0000; background-color: rgba(139, 0, 0, 0.02); }
.form-check-input:checked { background-color: #8B0000; border-color: #8B0000; }
.summary-section { border-left: 4px solid #8B0000; }
.product-item { border-left: 4px solid #8B0000; }
</style>

<script>
// JavaScript untuk multiple checkout
document.addEventListener('DOMContentLoaded', function() {
    console.log('Multiple Checkout JavaScript loaded!');
    
    const subtotal = {{ $totalSubtotal }};
    let ongkir = {{ old('ongkir', 0) }};
    
    function updateTotal() {
        const total = subtotal + ongkir;
        document.getElementById('ongkirText').textContent = 'Rp' + ongkir.toLocaleString('id-ID');
        document.getElementById('totalText').textContent = 'Rp' + total.toLocaleString('id-ID');
    }
    
    const ongkirRadios = document.querySelectorAll('input[name="ongkir"]');
    ongkirRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            ongkir = parseInt(this.value);
            updateTotal();
        });
    });
    
    const paymentRadios = document.querySelectorAll('input[name="payment_method"]');
    const buktiTransferWrapper = document.getElementById('buktiTransferWrapper');
    const buktiTransferInput = document.getElementById('buktiTransfer');
    const qrisWrapper = document.getElementById('qrisWrapper');
    const buktiQrisInput = document.getElementById('buktiQris');
    
    paymentRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            const value = this.value;
            
            buktiTransferWrapper.style.display = 'none';
            qrisWrapper.style.display = 'none';
            buktiTransferInput.disabled = true;
            buktiTransferInput.required = false;
            buktiQrisInput.disabled = true;
            buktiQrisInput.required = false;
            
            removeBuktiPreview('transfer');
            removeBuktiPreview('qris');
            
            if (value === 'transfer') {
                buktiTransferWrapper.style.display = 'block';
                buktiTransferInput.disabled = false;
                buktiTransferInput.required = true;
            } else if (value === 'qris') {
                qrisWrapper.style.display = 'block';
                buktiQrisInput.disabled = false;
                buktiQrisInput.required = true;
            }
        });
    });
    
    // Handle file previews
    function handleFilePreview(e, type) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                if (type === 'transfer') {
                    document.getElementById('previewTransferImage').src = e.target.result;
                    document.getElementById('buktiTransferPreview').style.display = 'block';
                } else {
                    document.getElementById('previewQrisImage').src = e.target.result;
                    document.getElementById('buktiQrisPreview').style.display = 'block';
                }
            }
            reader.readAsDataURL(file);
        }
    }
    
    window.removeBuktiPreview = function(type) {
        if (type === 'transfer') {
            buktiTransferInput.value = '';
            document.getElementById('buktiTransferPreview').style.display = 'none';
            document.getElementById('previewTransferImage').src = '#';
        } else {
            buktiQrisInput.value = '';
            document.getElementById('buktiQrisPreview').style.display = 'none';
            document.getElementById('previewQrisImage').src = '#';
        }
    }
    
    if (buktiTransferInput) {
        buktiTransferInput.addEventListener('change', function(e) {
            handleFilePreview(e, 'transfer');
        });
    }
    
    if (buktiQrisInput) {
        buktiQrisInput.addEventListener('change', function(e) {
            handleFilePreview(e, 'qris');
        });
    }
    
    // Validasi form
    const form = document.getElementById('checkoutMultipleForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            const ongkirSelected = document.querySelector('input[name="ongkir"]:checked');
            if (!ongkirSelected) {
                e.preventDefault();
                alert('Silakan pilih opsi ongkos kirim');
                return;
            }
            
            const paymentMethodRadio = document.querySelector('input[name="payment_method"]:checked');
            if (!paymentMethodRadio) {
                e.preventDefault();
                alert('Silakan pilih metode pembayaran');
                return;
            }
            
            const paymentMethod = paymentMethodRadio.value;
            let buktiFile = null;
            
            if (paymentMethod === 'transfer') {
                buktiFile = buktiTransferInput ? buktiTransferInput.files[0] : null;
            } else if (paymentMethod === 'qris') {
                buktiFile = buktiQrisInput ? buktiQrisInput.files[0] : null;
            }
            
            if (paymentMethod === 'transfer' || paymentMethod === 'qris') {
                if (!buktiFile) {
                    e.preventDefault();
                    alert('Silakan upload bukti pembayaran');
                    return;
                }
                
                if (buktiFile.size > 2 * 1024 * 1024) {
                    e.preventDefault();
                    alert('Ukuran file bukti pembayaran maksimal 2MB');
                    return;
                }
                
                const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png'];
                if (!allowedTypes.includes(buktiFile.type)) {
                    e.preventDefault();
                    alert('Format file tidak didukung. Gunakan JPG, JPEG, atau PNG');
                    return;
                }
            }
            
            // Validasi koordinat
            const coordinateInput = document.querySelector('input[name="jarak_koordinat"]');
            const coordinateValue = coordinateInput.value.trim();
            if (coordinateValue) {
                const coordinateRegex = /^-?\d+\.?\d*,\s*-?\d+\.?\d*$/;
                if (!coordinateRegex.test(coordinateValue.replace(/\s/g, ''))) {
                    e.preventDefault();
                    alert('Format koordinat tidak valid. Gunakan format: latitude,longitude (contoh: -0.9561957154993589,100.38815976596122)');
                    coordinateInput.focus();
                    return;
                }
            }
            
            // Loading state
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Memproses...';
            submitBtn.disabled = true;
            
            setTimeout(() => {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }, 10000);
        });
    }
    
    // Validasi koordinat real-time
    const coordinateInput = document.querySelector('input[name="jarak_koordinat"]');
    const validationDiv = document.getElementById('coordinate-validation');
    
    if (coordinateInput && validationDiv) {
        coordinateInput.addEventListener('blur', function() {
            const coordinateValue = this.value.trim();
            
            if (!coordinateValue) {
                validationDiv.innerHTML = '';
                return;
            }
            
            const coordinateRegex = /^-?\d+\.?\d*,\s*-?\d+\.?\d*$/;
            const cleanedValue = coordinateValue.replace(/\s/g, '');
            
            if (!coordinateRegex.test(cleanedValue)) {
                validationDiv.innerHTML = `
                    <div class="alert alert-danger py-2">
                        <i class="fas fa-exclamation-circle"></i> 
                        Format koordinat tidak valid. Gunakan: latitude,longitude
                    </div>
                `;
                return;
            }
            
            validationDiv.innerHTML = `
                <div class="alert alert-info py-2">
                    <i class="fas fa-spinner fa-spin me-2"></i> 
                    Memvalidasi koordinat...
                </div>
            `;
            
            fetch('{{ route("checkout.validate-coordinates") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    jarak_koordinat: coordinateValue
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    validationDiv.innerHTML = `
                        <div class="alert alert-success py-2">
                            <i class="fas fa-check-circle"></i> 
                            Koordinat valid: Latitude ${data.latitude}, Longitude ${data.longitude}
                        </div>
                    `;
                } else {
                    validationDiv.innerHTML = `
                        <div class="alert alert-danger py-2">
                            <i class="fas fa-exclamation-circle"></i> 
                            ${data.message}
                        </div>
                    `;
                }
            })
            .catch(error => {
                validationDiv.innerHTML = `
                    <div class="alert alert-danger py-2">
                        <i class="fas fa-exclamation-circle"></i> 
                        Terjadi kesalahan saat validasi koordinat
                    </div>
                `;
            });
        });
        
        coordinateInput.addEventListener('input', function() {
            validationDiv.innerHTML = '';
        });
    }
    
    updateTotal();
    
    // Auto-select values dari old input
    @if(old('ongkir'))
        const selectedOngkir = document.querySelector('input[name="ongkir"][value="{{ old('ongkir') }}"]');
        if (selectedOngkir) {
            selectedOngkir.checked = true;
            ongkir = parseInt(selectedOngkir.value);
            updateTotal();
        }
    @endif
    
    @if(old('payment_method'))
        const selectedPayment = document.querySelector('input[name="payment_method"][value="{{ old('payment_method') }}"]');
        if (selectedPayment) {
            selectedPayment.checked = true;
            selectedPayment.dispatchEvent(new Event('change'));
        }
    @endif
});

// Handle error gambar
document.querySelectorAll('.product-item img').forEach(img => {
    img.onerror = function() {
        this.src = 'https://via.placeholder.com/100/FFF8F0/8B0000?text=Poppy+Craft';
    };
});
</script>
@endsection