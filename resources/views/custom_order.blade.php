@extends('layouts.app')

@section('styles')
<style>
    :root {
        --maroon: #8B0000;
        --maroon-dark: #5a0000;
        --maroon-light: #a52a2a;
        --gold: #D4AF37;
        --cream: #FFF8F0;
        --gray-light: #f8f9fa;
        --gray-medium: #6c757d;
        --gray-dark: #343a40;
        --border: rgba(139, 0, 0, 0.08);
        --font-scale-mobile: 0.85;
    }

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
        font-size: 1rem;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 48px;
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
        background: transparent;
        cursor: pointer;
        font-size: 0.95rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        min-height: 44px;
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
        padding: 0 20px;
    }

    .feature-card {
        background-color: #f8f9fa;
        border: 1px solid #eee;
        border-radius: 20px;
        padding: 30px 20px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
        text-align: center;
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .feature-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(139, 0, 0, 0.15);
        border-color: var(--maroon-light);
    }

    .feature-icon {
        font-size: 2.2rem;
        margin-bottom: 10px;
        color: var(--maroon);
    }

    .feature-title {
        font-weight: 700;
        color: var(--maroon-dark);
        margin-bottom: 5px;
        font-size: 1.1rem;
    }

    .feature-text {
        color: #6c757d;
        font-size: 0.95rem;
        line-height: 1.5;
        margin: 0;
    }

    /* Loading spinner */
    .loading-spinner {
        display: none;
        width: 20px;
        height: 20px;
        border: 2px solid #ffffff;
        border-radius: 50%;
        border-top-color: transparent;
        animation: spin 1s linear infinite;
        margin-right: 8px;
    }

    @keyframes spin {
        to { transform: rotate(360deg); }
    }

    .btn-loading .loading-spinner {
        display: inline-block;
    }

    .btn-loading .btn-text {
        display: none;
    }

    /* Alert info */
    .alert-info-custom {
        background: linear-gradient(135deg, #e3f2fd, #bbdefb);
        border: 1px solid #90caf9;
        border-radius: 15px;
        color: #1565c0;
        padding: 15px 20px;
        margin: 20px 0;
        font-size: 0.95rem;
    }

    .whatsapp-icon {
        color: #25D366;
        font-size: 1.2rem;
        margin-right: 5px;
    }

    /* ========== MOBILE RESPONSIVE ========== */
    @media (max-width: 768px) {
        /* Skala font global untuk mobile */
        html {
            font-size: 14px;
        }
        
        /* ========== BUTTONS MOBILE ========== */
        .btn-custom-submit {
            width: 100% !important;
            padding: 12px 20px !important;
            font-size: 0.95rem !important;
            border-radius: 25px;
            min-height: 44px;
            margin: 0 10px !important;
            box-shadow: 0 4px 12px rgba(139, 0, 0, 0.15);
        }
        
        .btn-custom-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(139, 0, 0, 0.25);
        }
        
        .btn-outline-maroon {
            width: 100% !important;
            padding: 10px 20px !important;
            font-size: 0.9rem !important;
            border-radius: 25px;
            min-height: 42px;
            margin: 0 10px !important;
            border-width: 1.5px;
        }
        
        .btn-outline-maroon:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(139, 0, 0, 0.1);
        }
        
        /* Button container untuk mobile */
        .button-group-mobile {
            display: flex;
            flex-direction: column;
            gap: 10px;
            width: 100%;
            padding: 0 10px;
            margin-bottom: 20px;
        }
        
        /* Loading spinner mobile */
        .loading-spinner {
            width: 18px;
            height: 18px;
            border-width: 1.5px;
            margin-right: 6px;
        }
        
        /* ========== FEATURES SECTION MOBILE ========== */
        .features-section {
            margin-top: 40px !important;
            padding: 0 10px !important;
        }
        
        .feature-card {
            margin: 0 10px 15px !important;
            padding: 20px 15px !important;
            border-radius: 15px;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.04);
        }
        
        .feature-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(139, 0, 0, 0.1);
        }
        
        .feature-icon {
            font-size: 1.8rem !important;
            margin-bottom: 8px;
        }
        
        .feature-title {
            font-size: 1rem !important;
            margin-bottom: 4px;
        }
        
        .feature-text {
            font-size: 0.85rem !important;
            line-height: 1.4;
        }
        
        /* Features grid mobile: 2 kolom atau 1 kolom */
        .features-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            margin: 0;
        }
        
        /* ========== ALERT INFO MOBILE ========== */
        .alert-info-custom {
            margin: 15px 10px !important;
            padding: 12px 15px !important;
            border-radius: 12px;
            font-size: 0.85rem !important;
            line-height: 1.4;
        }
        
        .whatsapp-icon {
            font-size: 1rem !important;
            margin-right: 4px;
        }
        
        /* Compact spacing untuk mobile */
        .mb-3 { margin-bottom: 0.4rem !important; }
        .mb-4 { margin-bottom: 0.6rem !important; }
        .mb-2 { margin-bottom: 0.2rem !important; }
        .mb-1 { margin-bottom: 0.1rem !important; }
        
        .p-4 { padding: 12px !important; }
        .p-3 { padding: 6px !important; }
        .mx-3 { margin-left: 0.4rem !important; margin-right: 0.4rem !important; }
        .ms-3 { margin-left: 0.4rem !important; }
        
        .gap-2 { gap: 3px !important; }
        
        /* Button gap untuk mobile */
        .gap-3 { gap: 10px !important; }
    }
    
    /* Mobile kecil (max-width: 576px) */
    @media (max-width: 576px) {
        html {
            font-size: 13px;
        }
        
        /* ========== BUTTONS MOBILE KECIL ========== */
        .btn-custom-submit {
            padding: 11px 18px !important;
            font-size: 0.9rem !important;
            min-height: 42px;
            margin: 0 8px !important;
            border-radius: 22px;
        }
        
        .btn-outline-maroon {
            padding: 9px 18px !important;
            font-size: 0.85rem !important;
            min-height: 40px;
            margin: 0 8px !important;
            border-radius: 22px;
        }
        
        /* ========== FEATURES SECTION MOBILE KECIL ========== */
        .features-section {
            margin-top: 30px !important;
            padding: 0 8px !important;
        }
        
        .feature-card {
            margin: 0 8px 12px !important;
            padding: 18px 12px !important;
            border-radius: 12px;
        }
        
        .feature-icon {
            font-size: 1.6rem !important;
        }
        
        .feature-title {
            font-size: 0.95rem !important;
        }
        
        .feature-text {
            font-size: 0.8rem !important;
        }
        
        /* Features grid mobile kecil: 2 kolom */
        .features-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }
        
        /* ========== ALERT INFO MOBILE KECIL ========== */
        .alert-info-custom {
            margin: 12px 8px !important;
            padding: 10px 12px !important;
            border-radius: 10px;
            font-size: 0.8rem !important;
        }
        
        .whatsapp-icon {
            font-size: 0.9rem !important;
        }
    }
    
    /* Mobile ekstra kecil (max-width: 400px) */
    @media (max-width: 400px) {
        html {
            font-size: 12px;
        }
        
        /* ========== BUTTONS MOBILE EKSTRA KECIL ========== */
        .btn-custom-submit {
            padding: 10px 16px !important;
            font-size: 0.85rem !important;
            min-height: 40px;
            margin: 0 6px !important;
            border-radius: 20px;
            box-shadow: 0 3px 10px rgba(139, 0, 0, 0.12);
        }
        
        .btn-custom-submit:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(139, 0, 0, 0.2);
        }
        
        .btn-outline-maroon {
            padding: 8px 16px !important;
            font-size: 0.8rem !important;
            min-height: 38px;
            margin: 0 6px !important;
            border-radius: 20px;
            border-width: 1px;
        }
        
        .btn-outline-maroon:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(139, 0, 0, 0.08);
        }
        
        /* ========== FEATURES SECTION MOBILE EKSTRA KECIL ========== */
        .features-section {
            margin-top: 25px !important;
            padding: 0 6px !important;
        }
        
        .feature-card {
            margin: 0 6px 10px !important;
            padding: 15px 10px !important;
            border-radius: 10px;
        }
        
        .feature-icon {
            font-size: 1.4rem !important;
            margin-bottom: 6px;
        }
        
        .feature-title {
            font-size: 0.9rem !important;
        }
        
        .feature-text {
            font-size: 0.75rem !important;
        }
        
        /* Features grid mobile ekstra kecil: 1 kolom untuk layar sangat kecil */
        .features-grid {
            grid-template-columns: 1fr !important;
            gap: 8px;
        }
        
        /* ========== ALERT INFO MOBILE EKSTRA KECIL ========== */
        .alert-info-custom {
            margin: 10px 6px !important;
            padding: 8px 10px !important;
            border-radius: 8px;
            font-size: 0.75rem !important;
        }
        
        .whatsapp-icon {
            font-size: 0.8rem !important;
        }
        
        /* Loading spinner mobile ekstra kecil */
        .loading-spinner {
            width: 16px;
            height: 16px;
            margin-right: 4px;
        }
    }

    /* Responsive Design untuk features grid */
    @media (min-width: 768px) {
        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }
    }

    @media (max-width: 767px) and (min-width: 577px) {
        .features-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }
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

    @if(session('error'))
        <div class="alert alert-danger text-center">
            {{ session('error') }}
        </div>
    @endif

    <div class="row justify-content-center">
        <div class="col-md-8">
            <!-- Info Box -->
            <div class="alert alert-info-custom mb-4">
                <div class="d-flex align-items-center">
                    <i class="fab fa-whatsapp whatsapp-icon"></i>
                    <div>
                        <strong>Pesanan akan dikirim ke WhatsApp kami</strong>
                        <br>
                        <small>Setelah mengisi form, Anda akan diarahkan ke WhatsApp untuk mengirim gambar referensi (jika ada)</small>
                    </div>
                </div>
            </div>

            <form id="customOrderForm" class="p-4 bg-white rounded-4 shadow-sm">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="nama" id="nama" class="form-control" value="" required>
                    <div class="invalid-feedback">Harap isi nama lengkap</div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Alamat Lengkap <span class="text-danger">*</span></label>
                    <textarea name="alamat" id="alamat" class="form-control" rows="3" placeholder="Isi alamat lengkap untuk pengiriman pesanan" required></textarea>
                    <div class="invalid-feedback">Harap isi alamat lengkap</div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Jenis Produk <span class="text-danger">*</span></label>
                    <input type="text" name="jenis_produk" id="jenis_produk" class="form-control" placeholder="Contoh: Tas rajutan, Dompet rajut, Aksesori rajut, dll." required>
                    <div class="invalid-feedback">Harap isi jenis produk</div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Deskripsi Custom <span class="text-danger">*</span></label>
                    <textarea name="deskripsi" id="deskripsi" class="form-control" rows="5" placeholder="Jelaskan detail pesanan Anda secara lengkap:
• Warna yang diinginkan
• Bahan yang diinginkan  
• Ukuran (panjang, lebar, tinggi)
• Model atau desain
• Kebutuhan khusus lainnya" required></textarea>
                    <div class="invalid-feedback">Harap isi deskripsi pesanan</div>
                </div>

                <div class="mb-4">
                    <div class="alert alert-warning">
                        <small>
                            <i class="fas fa-info-circle me-1"></i>
                            <strong>Untuk gambar referensi:</strong> Setelah mengirim form, Anda akan diarahkan ke WhatsApp. 
                            Silakan kirim gambar referensi Anda secara manual di chat WhatsApp.
                        </small>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    <a href="{{ url('/') }}" class="btn btn-outline-maroon">
                        ← Kembali
                    </a>

                    <button type="submit" id="submitBtn" class="btn btn-custom-submit">
                        <span class="loading-spinner"></span>
                        <span class="btn-text">Kirim ke WhatsApp 📱</span>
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

<!-- Modal Success -->
<div class="modal fade" id="successModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">✅ Pesanan Terkirim!</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <p class="mb-3">Pesanan custom Anda telah berhasil dikirim ke WhatsApp kami.</p>
                <div class="alert alert-info text-start">
                    <small>
                        <strong>Langkah selanjutnya:</strong><br>
                        1. Tunggu WhatsApp terbuka<br>
                        2. <strong>Kirim gambar referensi</strong> (jika ada) di chat yang sama<br>
                        3. Kami akan konfirmasi dalam 24 jam
                    </small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('customOrderForm');
    const submitBtn = document.getElementById('submitBtn');
    const phoneNumber = '6281992027569'; // Format internasional tanpa +

    // HAPUS DATA SEBELUMNYA DARI LOCALSTORAGE SAAT HALAMAN DIMUAT
    localStorage.removeItem('lastCustomOrder');

    // Reset form saat halaman dimuat
    form.reset();

    // Validasi form
    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        if (!validateForm()) {
            return;
        }

        // Tampilkan loading
        submitBtn.classList.add('btn-loading');
        submitBtn.disabled = true;

        try {
            await processCustomOrder();
        } catch (error) {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat mengirim pesanan. Silakan coba lagi.');
        } finally {
            // Sembunyikan loading
            submitBtn.classList.remove('btn-loading');
            submitBtn.disabled = false;
        }
    });

    function validateForm() {
        let isValid = true;
        const inputs = form.querySelectorAll('input[required], textarea[required]');
        
        inputs.forEach(input => {
            if (!input.value.trim()) {
                input.classList.add('is-invalid');
                isValid = false;
            } else {
                input.classList.remove('is-invalid');
            }
        });

        return isValid;
    }

    // Di file custom_order.blade.php - bagian scripts
async function processCustomOrder() {
    const orderData = {
        nama: document.getElementById('nama').value,
        alamat: document.getElementById('alamat').value,
        jenis_produk: document.getElementById('jenis_produk').value,
        deskripsi: document.getElementById('deskripsi').value,
        _token: '{{ csrf_token() }}'
    };

    try {
        // Kirim data ke server
        const response = await fetch('{{ route("custom.order.store") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify(orderData)
        });

        const result = await response.json();

        if (result.success) {
            // Simpan data ke localStorage
            localStorage.setItem('lastCustomOrder', JSON.stringify({
                ...orderData,
                invoice: result.invoice,
                timestamp: new Date().toLocaleString('id-ID')
            }));

            // Format pesan WhatsApp
            const message = result.whatsapp_message;
            const encodedMessage = encodeURIComponent(message);
            const phoneNumber = '6281992027569';
            const whatsappUrl = `https://api.whatsapp.com/send?phone=${phoneNumber}&text=${encodedMessage}`;

            // Tampilkan modal success
            const successModal = new bootstrap.Modal(document.getElementById('successModal'));
            successModal.show();

            // Buka WhatsApp setelah 2 detik
            setTimeout(() => {
                const link = document.createElement('a');
                link.href = whatsappUrl;
                link.target = '_blank';
                link.rel = 'noopener noreferrer';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);

                // Reset form setelah 3 detik
                setTimeout(() => {
                    form.reset();
                    form.querySelectorAll('.is-invalid').forEach(el => {
                        el.classList.remove('is-invalid');
                    });
                }, 3000);
            }, 2000);
        } else {
            alert('Gagal membuat pesanan: ' + result.message);
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Terjadi kesalahan saat mengirim pesanan. Silakan coba lagi.');
    }
}

    function formatWhatsAppMessage(data) {
        return `Halo Poppy Suhaimi Craft! Saya ingin memesan custom order:

📋 *DETAIL PESANAN CUSTOM*

👤 *Data Pemesan:*
• Nama: ${data.nama}
• Alamat: ${data.alamat}

🛍️ *Detail Produk:*
• Jenis Produk: ${data.jenis_produk}
• Deskripsi: 
${data.deskripsi}

⏰ *Waktu Order:* ${data.timestamp}

💡 *Untuk gambar referensi:* Saya akan kirim gambar referensi di chat ini.

_Saya menunggu konfirmasi dan informasi lebih lanjut mengenai harga dan waktu pengerjaan. Terima kasih!_`;
    }

    // Real-time validation
    form.querySelectorAll('input, textarea').forEach(input => {
        input.addEventListener('input', function() {
            if (this.value.trim()) {
                this.classList.remove('is-invalid');
            }
        });
        
        input.addEventListener('blur', function() {
            if (this.hasAttribute('required') && !this.value.trim()) {
                this.classList.add('is-invalid');
            }
        });
    });
});

// Fungsi untuk fallback jika JavaScript tidak bekerja
function submitFormFallback() {
    const message = `Halo Poppy Suhaimi Craft! Saya ingin memesan custom order:

📋 DETAIL PESANAN CUSTOM

👤 Data Pemesan:
• Nama: [Nama Anda]
• Alamat: [Alamat Lengkap]

🛍️ Detail Produk:
• Jenis Produk: [Jenis Produk]
• Deskripsi: 
[Deskripsi Pesanan]

_Saya menunggu konfirmasi dan informasi lebih lanjut mengenai harga dan waktu pengerjaan. Terima kasih!_`;

    alert('Silakan hubungi kami langsung di WhatsApp: 081992027569\n\nDengan format pesan:\n' + message);
    return false;
}
</script>

<!-- Fallback untuk non-JavaScript -->
<noscript>
    <style>
        .btn-custom-submit {
            background: #dc3545 !important;
        }
    </style>
    <script>
        document.getElementById('customOrderForm').onsubmit = submitFormFallback;
    </script>
</noscript>
@endsection