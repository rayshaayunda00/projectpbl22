@extends('layouts.app')

@section('title', 'Keranjang - Poppy Suhaimi Craft')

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
    --success: #28a745;
    --danger: #dc3545;
    --warning: #ffc107;
    --font-scale-mobile: 0.85;
}

/* ========== DESKTOP STYLES (TIDAK BERUBAH) ========== */

/* Cart Container */
.cart-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
    background: #ffffff;
    min-height: 100vh;
}

/* Page Header */
.cart-header {
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 30px;
    color: var(--maroon-dark);
    text-align: center;
    padding: 20px 0;
    background: linear-gradient(135deg, var(--cream) 0%, #ffffff 100%);
    border-radius: 16px;
    border: 1px solid var(--border);
}

.cart-header i {
    margin-right: 10px;
    color: var(--maroon);
}

/* Cart Items Container */
.cart-items-container {
    max-height: 60vh;
    overflow-y: auto;
    padding: 0 10px;
    margin: 0 -10px 30px;
    border-radius: 12px;
}

.cart-items-container::-webkit-scrollbar {
    width: 6px;
}

.cart-items-container::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

.cart-items-container::-webkit-scrollbar-thumb {
    background: var(--maroon);
    border-radius: 10px;
}

.cart-items-container::-webkit-scrollbar-thumb:hover {
    background: var(--maroon-dark);
}

/* Cart Item */
.cart-item {
    display: flex;
    align-items: center;
    padding: 25px;
    border: 1px solid var(--border);
    gap: 20px;
    background: white;
    border-radius: 16px;
    margin-bottom: 15px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
    position: relative;
}

.cart-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 30px rgba(139, 0, 0, 0.15);
    border-color: var(--maroon);
}

.cart-item.selected {
    border-color: var(--maroon);
    background: rgba(139, 0, 0, 0.02);
}

.cart-item:last-child {
    margin-bottom: 0;
}

/* Checkbox */
.custom-checkbox {
    width: 20px;
    height: 20px;
    cursor: pointer;
    border: 2px solid var(--border);
    border-radius: 6px;
    transition: all 0.3s ease;
}

.custom-checkbox:checked {
    background-color: var(--maroon);
    border-color: var(--maroon);
}

/* Product Image */
.product-image {
    width: 100px;
    height: 100px;
    object-fit: cover;
    border-radius: 12px;
    flex-shrink: 0;
    border: 2px solid var(--border);
    transition: all 0.3s ease;
}

.cart-item:hover .product-image {
    border-color: var(--maroon);
    transform: scale(1.05);
}

/* Product Info */
.product-info {
    flex: 1;
    min-width: 0;
}

.product-name {
    font-weight: 700;
    color: var(--gray-dark);
    margin-bottom: 8px;
    font-size: 1.1rem;
    line-height: 1.4;
}

.size-info {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 8px;
}

.size-badge {
    background: rgba(139, 0, 0, 0.1);
    color: var(--maroon);
    padding: 6px 12px;
    border-radius: 8px;
    font-size: 0.85rem;
    font-weight: 600;
    border: 1px solid var(--maroon);
}

.change-size-btn {
    background: none;
    border: none;
    color: var(--maroon);
    font-size: 0.85rem;
    cursor: pointer;
    padding: 4px 8px;
    border-radius: 6px;
    text-decoration: underline;
    transition: all 0.3s ease;
    font-weight: 500;
}

.change-size-btn:hover {
    background: var(--maroon);
    color: white;
    text-decoration: none;
}

.product-price {
    font-weight: 800;
    color: var(--maroon);
    font-size: 1.2rem;
}

.item-total-price {
    font-weight: 700;
    color: var(--maroon-dark);
    font-size: 1rem;
    margin-top: 4px;
}

/* Quantity Controls */
.quantity-controls {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-right: 20px;
}

.quantity-btn {
    width: 40px;
    height: 40px;
    border: 2px solid var(--maroon);
    border-radius: 10px;
    background: white;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: 1rem;
    color: var(--maroon);
    transition: all 0.3s ease;
    font-weight: bold;
}

.quantity-btn:hover:not(:disabled) {
    background: var(--maroon);
    color: white;
    transform: scale(1.1);
}

.quantity-btn:disabled {
    opacity: 0.4;
    cursor: not-allowed;
    border-color: var(--gray-medium);
    color: var(--gray-medium);
}

.quantity-input {
    width: 60px;
    height: 40px;
    border: 2px solid var(--maroon);
    border-radius: 10px;
    text-align: center;
    font-size: 1rem;
    font-weight: 700;
    color: var(--gray-dark);
}

.quantity-input:focus {
    outline: none;
    border-color: var(--maroon-dark);
    box-shadow: 0 0 0 3px rgba(139, 0, 0, 0.1);
}

/* Delete Button */
.delete-btn {
    background: transparent;
    border: 2px solid var(--danger);
    color: var(--danger);
    padding: 10px 16px;
    border-radius: 10px;
    cursor: pointer;
    font-size: 0.9rem;
    font-weight: 600;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 6px;
}

.delete-btn:hover {
    background: var(--danger);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(220, 53, 69, 0.3);
}

/* Checkout Section */
.checkout-section {
    margin-top: 30px;
    padding: 25px;
    border: 2px solid var(--border);
    background: white;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    position: sticky;
    bottom: 20px;
    backdrop-filter: blur(10px);
}

.select-all {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 1px solid var(--border);
}

.select-all label {
    font-weight: 600;
    color: var(--gray-dark);
    font-size: 1rem;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 8px;
}

.total-section {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.total-price {
    font-size: 1.5rem;
    font-weight: 800;
    color: var(--maroon);
}

.total-label {
    font-size: 1.1rem;
    color: var(--gray-dark);
    font-weight: 600;
}

.checkout-btn {
    background: var(--maroon);
    color: white;
    border: none;
    padding: 15px 35px;
    border-radius: 12px;
    font-weight: 700;
    cursor: pointer;
    font-size: 1.1rem;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 8px;
    box-shadow: 0 4px 15px rgba(139, 0, 0, 0.2);
}

.checkout-btn:hover:not(:disabled) {
    background: var(--maroon-dark);
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(139, 0, 0, 0.3);
}

.checkout-btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    transform: none;
    box-shadow: none;
}

/* Selected Count */
.selected-count {
    background: var(--maroon);
    color: white;
    border-radius: 20px;
    padding: 4px 12px;
    font-size: 0.85rem;
    font-weight: 600;
    margin-left: 8px;
}

/* Empty State */
.empty-cart {
    text-align: center;
    padding: 60px 20px;
    background: white;
    border-radius: 16px;
    border: 2px solid var(--border);
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
}

.empty-cart i {
    font-size: 4rem;
    color: var(--maroon);
    margin-bottom: 20px;
    opacity: 0.7;
}

.empty-cart h3 {
    font-weight: 700;
    color: var(--gray-dark);
    margin-bottom: 10px;
    font-size: 1.5rem;
}

.empty-cart p {
    color: var(--gray-medium);
    margin-bottom: 25px;
    font-size: 1.1rem;
}

.shop-now-btn {
    background: var(--maroon);
    color: white;
    border: none;
    padding: 12px 30px;
    border-radius: 10px;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
}

.shop-now-btn:hover {
    background: var(--maroon-dark);
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(139, 0, 0, 0.3);
    color: white;
}

/* Success/Error Messages */
.alert-success {
    background: rgba(40, 167, 69, 0.1);
    border: 1px solid var(--success);
    color: var(--success);
    border-radius: 10px;
    padding: 15px 20px;
    margin-bottom: 20px;
}

.alert-error {
    background: rgba(220, 53, 69, 0.1);
    border: 1px solid var(--danger);
    color: var(--danger);
    border-radius: 10px;
    padding: 15px 20px;
    margin-bottom: 20px;
}

/* Stock Warning */
.stock-warning {
    color: var(--danger);
    font-size: 0.8rem;
    font-weight: 600;
    margin-top: 4px;
    display: flex;
    align-items: center;
    gap: 4px;
}

/* Loading State */
.loading {
    opacity: 0.6;
    pointer-events: none;
}

/* Modal Header */
.modal-header.bg-maroon {
    background: var(--maroon) !important;
}

.btn-maroon {
    background: var(--maroon);
    color: white;
    border: none;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-maroon:hover {
    background: var(--maroon-dark);
    color: white;
    transform: translateY(-2px);
}

.btn-outline-maroon {
    color: var(--maroon);
    border: 2px solid var(--maroon);
    background: transparent;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn-outline-maroon:hover {
    background: var(--maroon);
    color: white;
}

/* Size Option Styles untuk Modal */
.size-option {
    flex: 1;
    min-width: 120px;
    padding: 15px;
    border: 2px solid var(--border);
    border-radius: 10px;
    background: white;
    cursor: pointer;
    transition: all 0.3s ease;
    text-align: center;
}

.size-option:hover:not(.disabled) {
    border-color: var(--maroon);
    background: rgba(139, 0, 0, 0.05);
}

.size-option.active {
    border-color: var(--maroon);
    background: rgba(139, 0, 0, 0.1);
    color: var(--maroon);
    font-weight: 600;
}

.size-option.disabled {
    opacity: 0.5;
    cursor: not-allowed;
    background: var(--gray-light);
}

.size-name {
    font-weight: 600;
    font-size: 1rem;
    margin-bottom: 5px;
}

.size-stock {
    font-size: 0.8rem;
    color: var(--gray-medium);
}

.size-stock.habis {
    color: var(--danger);
    font-weight: 600;
}

/* Quantity Controls di Modal */
.modal .quantity-btn {
    width: 45px;
    height: 45px;
}

.modal .quantity-input {
    width: 70px;
    height: 45px;
}

/* Thumbnail Styles */
.thumbnail-container-modal {
    position: absolute;
    bottom: 20px;
    left: 0;
    right: 0;
    z-index: 10;
    padding: 0 20px;
}

.thumbnail-scroll {
    display: flex;
    gap: 8px;
    overflow-x: auto;
    padding: 10px 0;
    justify-content: center;
}

.thumbnail-item {
    width: 60px;
    height: 60px;
    border-radius: 8px;
    overflow: hidden;
    cursor: pointer;
    border: 2px solid transparent;
    transition: all 0.2s;
    flex-shrink: 0;
}

.thumbnail-item.active-thumbnail {
    border-color: var(--maroon);
}

.thumbnail-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* Carousel Controls */
.carousel-control-custom {
    width: 40px;
    height: 40px;
    top: 50%;
    transform: translateY(-50%);
    opacity: 0;
    transition: opacity 0.3s;
}

.carousel:hover .carousel-control-custom {
    opacity: 1;
}

.carousel-control-prev-icon,
.carousel-control-next-icon {
    width: 20px;
    height: 20px;
    background-size: 20px 20px;
    border-radius: 50%;
    background-color: rgba(139, 0, 0, 0.8);
}

/* Animation */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.cart-item {
    animation: fadeInUp 0.5s ease forwards;
}

/* Modal Zoom Styles */
#zoomModal .modal-content {
    background: transparent;
    border: none;
    box-shadow: none;
}

#zoomModal .modal-dialog {
    max-width: 95vw;
    max-height: 95vh;
}

.btn-close-custom {
    background: var(--maroon);
    border: none;
    color: white;
    font-size: 1.5rem;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
    opacity: 0.8;
    z-index: 1060;
}

.btn-close-custom:hover {
    opacity: 1;
    transform: scale(1.1);
    background: var(--maroon-dark);
}

.zoom-image-container {
    background: rgba(0, 0, 0, 0.9);
    border-radius: 8px;
    padding: 20px;
}

.zoom-image {
    transition: transform 0.3s ease;
    cursor: grab;
}

.zoom-image:active {
    cursor: grabbing;
}

/* Zoom Controls */
.zoom-controls {
    position: absolute;
    bottom: 20px;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    gap: 10px;
    z-index: 1050;
}

.zoom-btn {
    background: var(--maroon);
    color: white;
    border: none;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
}

.zoom-btn:hover {
    background: var(--maroon-dark);
    transform: scale(1.1);
}

/* Modal Konfirmasi Hapus Styles */
#deleteConfirmModal .modal-dialog {
    max-width: 400px;
}

#deleteConfirmModal .modal-content {
    border-radius: 16px;
    overflow: hidden;
}

#deleteConfirmModal .modal-header {
    border-bottom: none;
    padding: 20px 25px 10px;
}

#deleteConfirmModal .modal-body {
    padding: 20px 25px;
}

#deleteConfirmModal .modal-footer {
    padding: 15px 25px 25px;
    gap: 10px;
}

#deleteConfirmModal .btn {
    border-radius: 10px;
    font-weight: 600;
    padding: 10px 20px;
    transition: all 0.3s ease;
}

/* ========== MOBILE RESPONSIVE STYLES (MOBILE-FIRST) ========== */

@media (max-width: 768px) {
    /* Skala font global untuk mobile */
    html {
        font-size: 14px;
    }
    
    /* ========== NOTIFIKASI MOBILE ========== */
    .alert {
        padding: 10px 12px !important;
        margin: 0 8px 10px !important;
        font-size: 0.75rem !important;
        border-radius: 8px !important;
        line-height: 1.3;
        border-width: 1px !important;
    }
    
    /* ========== CART CONTAINER MOBILE ========== */
    .cart-container {
        padding: 10px 8px !important;
        min-height: calc(100vh - 50px);
    }
    
    /* ========== CART HEADER MOBILE ========== */
    .cart-header {
        font-size: 1.2rem !important;
        padding: 12px 0 !important;
        margin-bottom: 15px !important;
        border-radius: 10px;
    }
    
    /* ========== CART ITEM MOBILE - PERBAIKAN LAYOUT ========== */
    .cart-item {
        padding: 12px 10px !important;
        gap: 10px !important;
        display: grid !important;
        grid-template-columns: auto 1fr auto !important;
        grid-template-rows: auto auto auto !important;
        grid-template-areas: 
            "checkbox image info"
            "checkbox image quantity"
            "checkbox image delete";
        align-items: start !important;
        margin-bottom: 10px !important;
        border-radius: 10px !important;
        position: relative;
        min-height: 130px;
    }
    
    .cart-item:hover {
        transform: none;
    }
    
    /* ========== CHECKBOX MOBILE ========== */
    .custom-checkbox {
        grid-area: checkbox;
        width: 18px !important;
        height: 18px !important;
        margin-top: 4px;
        align-self: start;
    }
    
    /* ========== PRODUCT IMAGE MOBILE ========== */
    .product-image {
        grid-area: image;
        width: 70px !important;
        height: 70px !important;
        border-radius: 8px !important;
        margin-right: 10px;
        align-self: start;
    }
    
    /* ========== PRODUCT INFO MOBILE ========== */
    .product-info {
        grid-area: info;
        padding: 0 5px;
        width: 100% !important;
        margin-left: 0 !important;
    }
    
    .product-name {
        font-size: 0.8rem !important;
        margin-bottom: 4px;
        line-height: 1.2;
    }
    
    /* ========== SIZE INFO MOBILE ========== */
    .size-info {
        gap: 6px !important;
        margin-bottom: 4px;
        flex-wrap: wrap;
    }
    
    .size-badge {
        padding: 3px 8px !important;
        font-size: 0.65rem !important;
        border-radius: 5px;
    }
    
    .change-size-btn {
        font-size: 0.65rem !important;
        padding: 2px 6px;
    }
    
    /* ========== PRICE MOBILE ========== */
    .product-price {
        font-size: 0.85rem !important;
    }
    
    .item-total-price {
        font-size: 0.7rem !important;
    }
    
    /* ========== QUANTITY CONTROLS MOBILE ========== */
    .quantity-controls {
        grid-area: quantity;
        margin-right: 0 !important;
        justify-content: flex-start;
        margin-top: 8px;
        margin-bottom: 8px;
        gap: 8px;
        margin-left: 0;
        width: 100%;
    }
    
    .quantity-btn {
        width: 28px !important;
        height: 28px !important;
        font-size: 0.8rem !important;
        border-width: 1px;
        border-radius: 6px;
    }
    
    .quantity-input {
        width: 40px !important;
        height: 28px !important;
        font-size: 0.8rem !important;
        border-width: 1px;
        border-radius: 6px;
        padding: 0;
    }
    
    /* ========== DELETE BUTTON MOBILE ========== */
    .delete-btn {
        grid-area: delete;
        padding: 6px 10px !important;
        font-size: 0.7rem !important;
        justify-content: center;
        border-radius: 6px;
        border-width: 1px;
        margin-top: 5px;
        width: 100%;
    }
    
    /* ========== CHECKOUT SECTION MOBILE ========== */
    .checkout-section {
        padding: 15px 10px !important;
        border-radius: 12px 12px 0 0 !important;
        margin-top: 0;
        position: fixed !important;
        bottom: 0 !important;
        left: 0 !important;
        right: 0 !important;
        border: 1px solid var(--maroon);
        border-bottom: none;
        z-index: 1000;
        box-shadow: 0 -2px 15px rgba(0, 0, 0, 0.1);
    }
    
    /* ========== SELECT ALL MOBILE ========== */
    .select-all {
        gap: 8px !important;
        margin-bottom: 12px !important;
        padding-bottom: 10px;
        flex-wrap: wrap;
    }
    
    .select-all label {
        font-size: 0.8rem !important;
        flex: 1;
        min-width: 0;
    }
    
    .select-all .custom-checkbox {
        width: 16px !important;
        height: 16px !important;
        margin-right: 5px;
    }
    
    /* ========== TOTAL SECTION MOBILE ========== */
    .total-section {
        flex-direction: column !important;
        gap: 10px !important;
        align-items: stretch;
    }
    
    .total-label {
        font-size: 0.85rem !important;
    }
    
    .total-price {
        font-size: 1.1rem !important;
    }
    
    .selected-count {
        font-size: 0.65rem !important;
        padding: 2px 8px;
    }
    
    /* ========== CHECKOUT BUTTON MOBILE ========== */
    .checkout-btn {
        padding: 12px 20px !important;
        font-size: 0.9rem !important;
        width: 100% !important;
        justify-content: center;
        border-radius: 8px;
        margin-top: 8px;
    }
    
    .checkout-btn:hover:not(:disabled) {
        transform: none;
    }
    
    /* ========== EMPTY CART MOBILE ========== */
    .empty-cart {
        padding: 40px 15px !important;
        margin: 15px 8px;
        border-radius: 12px;
    }
    
    .empty-cart i {
        font-size: 2.5rem !important;
    }
    
    .empty-cart h3 {
        font-size: 1.1rem !important;
    }
    
    .empty-cart p {
        font-size: 0.9rem !important;
    }
    
    .shop-now-btn {
        padding: 10px 20px !important;
        font-size: 0.8rem !important;
        border-radius: 8px;
    }
    
    /* ========== MODAL SIZE CHANGE RESPONSIVE - MIRIP MODAL BELI ========== */
    #sizeChangeModal .modal-dialog {
        margin: 10px !important;
        max-width: calc(100% - 20px) !important;
        max-height: 85vh !important;
    }
    
    #sizeChangeModal .modal-content {
        border-radius: 12px !important;
        height: auto !important;
        max-height: 85vh !important;
        font-size: 0.85rem !important;
    }
    
    /* Single column layout - sama seperti modal beli */
    #sizeChangeModal .row {
        flex-direction: column !important;
        margin: 0 !important;
    }
    
    #sizeChangeModal .col-md-6 {
        width: 100% !important;
        padding: 0 !important;
    }
    
    /* Gambar produk mobile */
    #sizeChangeModal .col-md-6:first-child {
        height: 200px !important;
        min-height: 200px !important;
        max-height: 200px !important;
        overflow: hidden;
    }
    
    /* Info produk mobile */
    #sizeChangeModal .col-md-6:last-child {
        padding: 15px !important;
        height: auto !important;
        overflow-y: auto !important;
        max-height: calc(85vh - 200px);
    }
    
    /* Modal Header mobile */
    #sizeChangeModal .modal-header {
        padding: 12px 15px !important;
        position: sticky;
        top: 0;
        background: white;
        z-index: 10;
        border-bottom: 1px solid var(--border);
    }
    
    #sizeChangeModal .modal-title {
        font-size: 0.9rem !important;
        font-weight: 600;
    }
    
    .btn-close {
        width: 22px !important;
        height: 22px !important;
        font-size: 0.85rem !important;
        padding: 5px;
    }
    
    /* Konten info produk mobile */
    #sizeChangeModal h6 {
        font-size: 0.7rem !important;
        margin-bottom: 3px !important;
        color: var(--gray-medium);
    }
    
    #sizeChangeModal h5 {
        font-size: 0.9rem !important;
        margin-bottom: 8px !important;
        font-weight: 600 !important;
        line-height: 1.3;
        color: var(--gray-dark);
    }
    
    /* Harga mobile */
    #sizeChangeModal h3 {
        font-size: 1rem !important;
        margin-bottom: 5px !important;
        color: var(--maroon);
        font-weight: 700;
    }
    
    /* Label form mobile */
    #sizeChangeModal .form-label {
        font-size: 0.75rem !important;
        margin-bottom: 6px !important;
        font-weight: 500 !important;
        color: var(--gray-dark);
    }
    
    /* Ukuran options mobile */
    #sizeChangeModal .size-option {
        min-width: 45px !important;
        padding: 6px 8px !important;
        font-size: 0.7rem !important;
        border-radius: 6px !important;
        margin: 2px !important;
        border-width: 1.5px !important;
        flex: 0 0 calc(33.333% - 4px);
        max-width: calc(33.333% - 4px);
    }
    
    .size-badge {
        font-size: 0.5rem !important;
        padding: 1px 4px !important;
        top: -4px !important;
        right: -4px !important;
    }
    
    /* Quantity controls mobile */
    #sizeChangeModal .quantity-btn {
        width: 30px !important;
        height: 30px !important;
        font-size: 0.8rem !important;
        border-width: 1.5px;
    }
    
    #sizeChangeModal .quantity-input {
        width: 45px !important;
        height: 30px !important;
        font-size: 0.85rem !important;
        padding: 0 !important;
        text-align: center;
        border-width: 1.5px;
    }
    
    /* Stok info mobile */
    #sizeChangeModal .modalStokInfo {
        font-size: 0.7rem !important;
        color: var(--gray-medium);
    }
    
    /* Total harga mobile */
    #sizeChangeModal .bg-maroon-light {
        padding: 8px 10px !important;
        margin: 10px 0 !important;
        border-radius: 8px !important;
        background-color: rgba(139, 0, 0, 0.05) !important;
    }
    
    #sizeChangeModal .h5 {
        font-size: 0.9rem !important;
        font-weight: 600;
        color: var(--maroon-dark);
    }
    
    /* Tombol simpan mobile */
    #sizeChangeModal .btn-lg {
        padding: 10px 15px !important;
        font-size: 0.85rem !important;
        border-radius: 8px !important;
        margin-top: 10px !important;
        min-height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    /* Thumbnail hidden di mobile */
    #sizeChangeModal .thumbnail-container-modal {
        display: none !important;
    }
    
    /* Carousel controls mobile */
    #sizeChangeModal .carousel-control-custom {
        width: 30px !important;
        height: 30px !important;
        background-color: rgba(255, 255, 255, 0.9);
        border-radius: 50%;
    }
    
    #sizeChangeModal .carousel-control-prev-icon,
    #sizeChangeModal .carousel-control-next-icon {
        width: 1rem !important;
        height: 1rem !important;
        background-size: 1rem;
    }
    
    /* Panduan ukuran button mobile */
    #sizeChangeModal .btn-outline-maroon.btn-sm {
        padding: 4px 8px !important;
        font-size: 0.7rem !important;
        border-radius: 6px !important;
        border-width: 1.5px;
    }
    
    /* ========== DELETE CONFIRM MODAL MOBILE ========== */
    #deleteConfirmModal .modal-dialog {
        margin: 15px !important;
        max-width: calc(100% - 30px) !important;
        max-height: 60vh;
    }
    
    #deleteConfirmModal .modal-content {
        border-radius: 12px !important;
        max-height: 60vh;
    }
    
    #deleteConfirmModal .modal-header {
        padding: 12px 15px 8px !important;
    }
    
    #deleteConfirmModal .modal-title {
        font-size: 0.85rem !important;
        font-weight: 600;
    }
    
    #deleteConfirmModal .modal-body {
        padding: 12px 15px !important;
        font-size: 0.75rem !important;
        line-height: 1.4;
        text-align: center;
    }
    
    #deleteConfirmModal .modal-footer {
        padding: 10px 15px 15px !important;
        flex-direction: column !important;
        gap: 8px;
    }
    
    #deleteConfirmModal .btn {
        width: 100% !important;
        padding: 10px !important;
        font-size: 0.8rem !important;
        justify-content: center;
        border-radius: 8px;
        min-height: 36px;
    }
    
    /* ========== ZOOM MODAL MOBILE ========== */
    #zoomModal .modal-dialog {
        margin: 0 !important;
        max-width: 100% !important;
        height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    #zoomModal .modal-content {
        background: rgba(0, 0, 0, 0.95) !important;
        border-radius: 0 !important;
        height: 100vh;
    }
    
    #zoomModal .btn-close-custom {
        position: fixed !important;
        top: 15px !important;
        right: 15px !important;
        font-size: 1.3rem !important;
        width: 36px !important;
        height: 36px !important;
        z-index: 9999;
        background: rgba(0, 0, 0, 0.6);
    }
    
    #zoomModal .zoom-image-container {
        padding: 10px !important;
        display: flex;
        align-items: center;
        justify-content: center;
        height: 100vh;
    }
    
    #zoomModal .zoom-image {
        max-width: 100% !important;
        max-height: calc(100vh - 50px) !important;
        object-fit: contain;
    }
    
    #zoomModal .zoom-controls {
        bottom: 15px !important;
        gap: 8px;
    }
    
    #zoomModal .zoom-btn {
        width: 36px !important;
        height: 36px !important;
        font-size: 0.9rem !important;
    }
    
    /* ========== THUMBNAIL MODAL MOBILE ========== */
    .thumbnail-container-modal {
        bottom: 10px !important;
        padding: 0 10px !important;
    }
    
    .thumbnail-item {
        width: 50px !important;
        height: 50px !important;
        border-radius: 6px !important;
    }
    
    /* ========== CAROUSEL CONTROLS MOBILE ========== */
    .carousel-control-custom {
        width: 32px !important;
        height: 32px !important;
        opacity: 0.7 !important;
    }
    
    .carousel-control-prev-icon,
    .carousel-control-next-icon {
        width: 16px !important;
        height: 16px !important;
        background-size: 16px 16px;
    }
    
    /* Compact spacing untuk mobile */
    .mb-3 { margin-bottom: 0.5rem !important; }
    .mb-4 { margin-bottom: 0.7rem !important; }
    .mb-2 { margin-bottom: 0.3rem !important; }
    .mb-1 { margin-bottom: 0.2rem !important; }
    
    .p-4 { padding: 15px !important; }
    .p-3 { padding: 8px !important; }
    .mx-3 { margin-left: 0.5rem !important; margin-right: 0.5rem !important; }
    .ms-3 { margin-left: 0.5rem !important; }
    
    .gap-2 { gap: 4px !important; }
    .gap-3 { gap: 6px !important; }
    
    /* Flex wrap untuk ukuran options */
    #sizeChangeModal .d-flex.flex-wrap {
        gap: 4px !important;
    }
}

/* Mobile kecil (max-width: 576px) */
@media (max-width: 576px) {
    html {
        font-size: 13px;
    }
    
    /* ========== CART CONTAINER MOBILE KECIL ========== */
    .cart-container {
        padding: 8px 6px !important;
    }
    
    /* ========== CART HEADER MOBILE KECIL ========== */
    .cart-header {
        font-size: 1.1rem !important;
        padding: 10px 0 !important;
        margin: 0 6px 12px !important;
        border-radius: 8px;
    }
    
    /* ========== CART ITEM MOBILE KECIL ========== */
    .cart-item {
        padding: 10px 8px !important;
        gap: 8px !important;
        border-radius: 8px;
        min-height: 120px;
        margin-bottom: 8px !important;
    }
    
    /* ========== CHECKBOX MOBILE KECIL ========== */
    .custom-checkbox {
        width: 16px !important;
        height: 16px !important;
    }
    
    /* ========== PRODUCT IMAGE MOBILE KECIL ========== */
    .product-image {
        width: 65px !important;
        height: 65px !important;
        margin-right: 8px;
    }
    
    /* ========== PRODUCT INFO MOBILE KECIL ========== */
    .product-info {
        padding: 0 4px;
    }
    
    .product-name {
        font-size: 0.75rem !important;
    }
    
    /* ========== SIZE BADGE MOBILE KECIL ========== */
    .size-badge {
        padding: 2px 6px !important;
        font-size: 0.6rem !important;
    }
    
    .change-size-btn {
        font-size: 0.6rem !important;
    }
    
    /* ========== PRICE MOBILE KECIL ========== */
    .product-price {
        font-size: 0.8rem !important;
    }
    
    .item-total-price {
        font-size: 0.65rem !important;
    }
    
    /* ========== QUANTITY CONTROLS MOBILE KECIL ========== */
    .quantity-controls {
        gap: 6px;
        margin-top: 6px;
    }
    
    .quantity-btn {
        width: 26px !important;
        height: 26px !important;
        font-size: 0.75rem !important;
    }
    
    .quantity-input {
        width: 38px !important;
        height: 26px !important;
        font-size: 0.75rem !important;
    }
    
    /* ========== DELETE BUTTON MOBILE KECIL ========== */
    .delete-btn {
        padding: 5px 8px !important;
        font-size: 0.65rem !important;
    }
    
    /* ========== CHECKOUT SECTION MOBILE KECIL ========== */
    .checkout-section {
        padding: 12px 8px !important;
        border-width: 1px;
    }
    
    /* ========== SELECT ALL MOBILE KECIL ========== */
    .select-all label {
        font-size: 0.75rem !important;
    }
    
    .select-all .custom-checkbox {
        width: 15px !important;
        height: 15px !important;
    }
    
    /* ========== TOTAL MOBILE KECIL ========== */
    .total-label {
        font-size: 0.8rem !important;
    }
    
    .total-price {
        font-size: 1rem !important;
    }
    
    .selected-count {
        font-size: 0.6rem !important;
    }
    
    /* ========== CHECKOUT BUTTON MOBILE KECIL ========== */
    .checkout-btn {
        padding: 10px 16px !important;
        font-size: 0.85rem !important;
    }
    
    /* ========== EMPTY CART MOBILE KECIL ========== */
    .empty-cart {
        padding: 30px 12px !important;
        margin: 12px 6px;
    }
    
    .empty-cart i {
        font-size: 2.2rem !important;
    }
    
    .empty-cart h3 {
        font-size: 1rem !important;
    }
    
    .empty-cart p {
        font-size: 0.85rem !important;
    }
    
    .shop-now-btn {
        padding: 8px 16px !important;
        font-size: 0.75rem !important;
    }
    
    /* ========== NOTIFIKASI MOBILE KECIL ========== */
    .alert {
        padding: 8px 10px !important;
        margin: 0 6px 8px !important;
        font-size: 0.7rem !important;
    }
    
    /* ========== MODAL SIZE CHANGE MOBILE KECIL ========== */
    #sizeChangeModal .modal-dialog {
        margin: 8px !important;
        max-width: calc(100% - 16px) !important;
    }
    
    #sizeChangeModal .col-md-6:first-child {
        height: 180px !important;
        min-height: 180px !important;
        max-height: 180px !important;
    }
    
    #sizeChangeModal .col-md-6:last-child {
        padding: 12px !important;
        max-height: calc(85vh - 180px);
    }
    
    #sizeChangeModal .modal-title {
        font-size: 0.85rem !important;
    }
    
    #sizeChangeModal h5 {
        font-size: 0.85rem !important;
    }
    
    #sizeChangeModal h3 {
        font-size: 0.95rem !important;
    }
    
    #sizeChangeModal .size-option {
        min-width: 42px !important;
        padding: 5px 7px !important;
        font-size: 0.65rem !important;
        flex: 0 0 calc(33.333% - 4px);
    }
    
    #sizeChangeModal .quantity-btn {
        width: 28px !important;
        height: 28px !important;
    }
    
    #sizeChangeModal .quantity-input {
        width: 42px !important;
        height: 28px !important;
        font-size: 0.8rem !important;
    }
    
    #sizeChangeModal .btn-lg {
        padding: 9px 13px !important;
        font-size: 0.8rem !important;
        min-height: 38px;
    }
    
    .carousel-control-custom {
        width: 28px !important;
        height: 28px !important;
    }
}

/* Mobile ekstra kecil (max-width: 400px) */
@media (max-width: 400px) {
    html {
        font-size: 12px;
    }
    
    /* ========== CART CONTAINER MOBILE EKSTRA KECIL ========== */
    .cart-container {
        padding: 6px 4px !important;
    }
    
    /* ========== CART HEADER MOBILE EKSTRA KECIL ========== */
    .cart-header {
        font-size: 1rem !important;
        padding: 8px 0 !important;
        margin: 0 4px 10px !important;
        border-radius: 6px;
    }
    
    /* ========== CART ITEM MOBILE EKSTRA KECIL ========== */
    .cart-item {
        padding: 8px 6px !important;
        gap: 6px !important;
        border-radius: 6px;
        min-height: 110px;
        margin-bottom: 6px !important;
    }
    
    /* ========== CHECKBOX MOBILE EKSTRA KECIL ========== */
    .custom-checkbox {
        width: 14px !important;
        height: 14px !important;
    }
    
    /* ========== PRODUCT IMAGE MOBILE EKSTRA KECIL ========== */
    .product-image {
        width: 60px !important;
        height: 60px !important;
        margin-right: 6px;
    }
    
    /* ========== PRODUCT INFO MOBILE EKSTRA KECIL ========== */
    .product-info {
        padding: 0 3px;
    }
    
    .product-name {
        font-size: 0.7rem !important;
    }
    
    /* ========== SIZE BADGE MOBILE EKSTRA KECIL ========== */
    .size-badge {
        padding: 2px 4px !important;
        font-size: 0.55rem !important;
    }
    
    /* ========== PRICE MOBILE EKSTRA KECIL ========== */
    .product-price {
        font-size: 0.75rem !important;
    }
    
    .item-total-price {
        font-size: 0.6rem !important;
    }
    
    /* ========== QUANTITY CONTROLS MOBILE EKSTRA KECIL ========== */
    .quantity-controls {
        gap: 4px;
        margin-top: 4px;
    }
    
    .quantity-btn {
        width: 24px !important;
        height: 24px !important;
        font-size: 0.7rem !important;
    }
    
    .quantity-input {
        width: 35px !important;
        height: 24px !important;
        font-size: 0.7rem !important;
    }
    
    /* ========== DELETE BUTTON MOBILE EKSTRA KECIL ========== */
    .delete-btn {
        padding: 4px 6px !important;
        font-size: 0.6rem !important;
        margin-top: 4px;
    }
    
    /* ========== CHECKOUT SECTION MOBILE EKSTRA KECIL ========== */
    .checkout-section {
        padding: 10px 6px !important;
    }
    
    .total-label {
        font-size: 0.75rem !important;
    }
    
    .total-price {
        font-size: 0.9rem !important;
    }
    
    .checkout-btn {
        padding: 8px 12px !important;
        font-size: 0.8rem !important;
    }
    
    /* ========== NOTIFIKASI MOBILE EKSTRA KECIL ========== */
    .alert {
        padding: 6px 8px !important;
        margin: 0 4px 6px !important;
        font-size: 0.65rem !important;
    }
    
    /* ========== MODAL SIZE CHANGE MOBILE EKSTRA KECIL ========== */
    #sizeChangeModal .modal-dialog {
        margin: 6px !important;
        max-width: calc(100% - 12px) !important;
    }
    
    #sizeChangeModal .col-md-6:first-child {
        height: 160px !important;
        min-height: 160px !important;
        max-height: 160px !important;
    }
    
    #sizeChangeModal .col-md-6:last-child {
        padding: 10px !important;
        max-height: calc(85vh - 160px);
    }
    
    #sizeChangeModal .size-option {
        min-width: 38px !important;
        padding: 4px 6px !important;
        font-size: 0.6rem !important;
        flex: 0 0 calc(33.333% - 4px);
    }
    
    #sizeChangeModal .btn-lg {
        padding: 8px 12px !important;
        font-size: 0.75rem !important;
        min-height: 36px;
    }
    
    #sizeChangeModal .modal-title {
        font-size: 0.8rem !important;
    }
    
    #zoomModal .btn-close-custom {
        top: 10px !important;
        right: 10px !important;
        width: 32px !important;
        height: 32px !important;
        font-size: 1.1rem !important;
    }
}

/* ========== MEDIA QUERY UNTUK DESKTOP TETAP ========== */
@media (min-width: 769px) {
    /* Semua desktop styles sudah didefinisikan di atas */
    /* Tidak perlu perubahan karena kita ingin mempertahankan UI desktop */
}

/* ========== PERBAIKAN UTAMA: CART ITEM LAYOUT FIX ========== */
@media (max-width: 768px) {
    .cart-item {
        display: grid !important;
        grid-template-columns: auto 70px 1fr !important;
        grid-template-rows: auto auto auto !important;
        grid-template-areas: 
            "checkbox image info"
            "checkbox image quantity"
            "checkbox image delete";
    }
}

/* ========== PERBAIKAN UTAMA: MODAL SIZE CHANGE FIX ========== */
@media (max-width: 768px) {
    #sizeChangeModal .size-option {
        flex: 0 0 calc(33.333% - 4px) !important;
        max-width: calc(33.333% - 4px) !important;
        box-sizing: border-box;
    }
}

/* ========== PERBAIKAN: SCROLLABLE CART ITEMS ========== */
@media (max-width: 768px) {
    .cart-items-container {
        max-height: calc(100vh - 220px);
        overflow-y: auto;
        padding: 0 5px;
        margin: 0 -5px 20px;
    }
}
</style>
@endsection

@section('content')
<div class="cart-container">
    <!-- Page Header -->
    <h1 class="cart-header">
        <i class="fas fa-shopping-cart"></i>Keranjang Belanja
    </h1>

    @if(session('success'))
        <div class="alert alert-success">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
        </div>
    @endif

    @if($items->isEmpty())
        <!-- Empty Cart State -->
        <div class="empty-cart">
            <i class="fas fa-shopping-cart"></i>
            <h3>Keranjang Belanja Kosong</h3>
            <p>Yuk, temukan produk menarik dan mulai berbelanja!</p>
            <a href="{{ route('product.index') }}" class="shop-now-btn">
                <i class="fas fa-store me-2"></i>Belanja Sekarang
            </a>
        </div>
    @else
        <!-- Info Multiple Checkout -->
        <div class="checkout-multiple-info" id="checkoutMultipleInfo">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="badge me-2">
                        <i class="fas fa-info-circle me-1"></i>Multiple Checkout
                    </span>
                    <span class="text-muted">Pilih beberapa produk untuk checkout sekaligus</span>
                </div>
                <button type="button" class="btn btn-sm btn-outline-maroon" onclick="clearSelection()">
                    <i class="fas fa-times me-1"></i>Batal Pilih
                </button>
            </div>
        </div>

        <!-- Cart Items dengan Scroll -->
        <div class="cart-items-container">
            @foreach($items as $item)
                @include('cart.cart-item', ['item' => $item])
            @endforeach
        </div>

        <!-- Checkout Section -->
        <div class="checkout-section">
            <div class="select-all">
                <input type="checkbox" id="select-all" class="custom-checkbox">
                <label for="select-all" class="font-medium text-gray-700">
                    Pilih Semua
                    <span class="selected-count" id="selected-count">0</span>
                </label>
            </div>
            
            <div class="total-section">
                <div>
                    <span class="total-label">Total Pembayaran:</span>
                    <span class="total-price" id="total-price">Rp 0</span>
                </div>
                <button class="checkout-btn" id="checkout-btn" onclick="checkoutSelectedItems()" disabled>
                    <i class="fas fa-credit-card me-2"></i>
                    Checkout 
                    <span id="checkout-count">(0)</span>
                </button>
            </div>
        </div>
    @endif
</div>

<!-- ========== MODAL UBAH UKURAN ========== -->
<div class="modal fade" id="changeSizeModal" tabindex="-1" aria-labelledby="changeSizeModalLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-fullscreen-md-down">
        <div class="modal-content border-0 shadow-lg">
            <!-- Header -->
            <div class="modal-header bg-maroon text-white position-relative">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-arrows-alt-h me-2"></i>Pilih Varian Lain
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-0">
                <div class="row g-0">
                    <!-- Gambar Produk -->
                    <div class="col-md-6">
                        <div class="position-relative h-100">
                            <div id="changeSizeModalCarousel" class="carousel slide h-100" data-bs-ride="false">
                                <div class="carousel-inner h-100" id="changeSizeModalCarouselInner">
                                    <!-- Gambar akan diisi via JavaScript -->
                                </div>

                                <button class="carousel-control-prev carousel-control-custom" type="button" data-bs-target="#changeSizeModalCarousel" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon bg-maroon rounded-circle"></span>
                                </button>
                                <button class="carousel-control-next carousel-control-custom" type="button" data-bs-target="#changeSizeModalCarousel" data-bs-slide="next">
                                    <span class="carousel-control-next-icon bg-maroon rounded-circle"></span>
                                </button>
                            </div>

                            <!-- Thumbnail -->
                            <div class="thumbnail-container-modal" id="changeSizeModalThumbnailContainer">
                                <div class="thumbnail-scroll" id="changeSizeModalThumbnailScroll">
                                    <!-- Thumbnail akan diisi via JavaScript -->
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Info Produk -->
                    <div class="col-md-6">
                        <div class="p-4 h-100 d-flex flex-column">
                            <div class="mb-3">
                                <h6 class="text-muted mb-1" id="changeSizeModalKategori">Produk</h6>
                                <h5 class="fw-bold text-maroon mb-2" id="changeSizeModalNamaProduk">Nama Produk</h5>
                            </div>
                            
                            <!-- Harga -->
                            <div class="mb-4">
                                <h3 class="h4 text-danger fw-bold mb-1" id="changeSizeModalHarga">
                                    Rp 0
                                </h3>
                            </div>

                            <!-- Panduan Ukuran -->
                            <div class="mb-4" id="changeSizeModalPanduanContainer" style="display: none;">
                                <button type="button" class="btn btn-outline-maroon btn-sm" id="changeSizeModalPanduanBtn">
                                    <i class="fas fa-ruler me-1"></i>Panduan Ukuran
                                </button>
                            </div>

                            <!-- Pilihan Ukuran -->
                            <div class="mb-4" id="changeSizeModalUkuranContainer">
                                <label class="form-label fw-semibold text-dark mb-3">
                                    <i class="fas fa-arrows-alt-h me-1"></i>Pilih Ukuran Baru:
                                </label>
                                <div class="d-flex flex-wrap gap-2" id="changeSizeModalUkuranOptions">
                                    <!-- Pilihan ukuran akan diisi via JavaScript -->
                                </div>
                            </div>

                            <!-- Jumlah -->
                            <div class="mb-4">
                                <label class="form-label fw-semibold text-dark mb-3">
                                    <i class="fas fa-calculator me-1"></i>Jumlah:
                                </label>
                                <div class="d-flex align-items-center">
                                    <button type="button" class="btn btn-outline-maroon quantity-btn rounded-circle" id="changeSizeModalMinus">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                    <input type="number" id="changeSizeModalQty" class="form-control text-center mx-3 quantity-input" 
                                           value="1" min="1" max="10">
                                    <button type="button" class="btn btn-outline-maroon quantity-btn rounded-circle" id="changeSizeModalPlus">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                    <small class="ms-3 text-muted" id="changeSizeModalStokInfo">
                                        Stok: <span class="fw-bold">0</span>
                                    </small>
                                </div>
                            </div>

                            <!-- Total -->
                            <div class="bg-maroon-light rounded p-3 mb-4">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="fw-semibold text-dark">Total Harga Baru:</span>
                                    <span class="h5 text-danger fw-bold mb-0" id="changeSizeModalTotalHarga">
                                        Rp 0
                                    </span>
                                </div>
                            </div>

                            <!-- Tombol -->
                            <div class="mt-auto">
                                <button type="button" onclick="confirmSizeChange()" class="btn btn-maroon btn-lg w-100 py-3" id="changeSizeModalConfirmBtn">
                                    <i class="fas fa-check me-2"></i>Konfirmasi Perubahan
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Panduan Ukuran -->
<div class="modal fade" id="panduanModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-maroon text-white">
                <h5 class="modal-title fw-bold"><i class="fas fa-ruler-combined me-2"></i>Panduan Ukuran</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-0">
                <img id="panduanUkuranImage" src="" class="img-fluid rounded" alt="Panduan Ukuran" style="max-height: 80vh; object-fit: contain;">
            </div>
        </div>
    </div>
</div>

<!-- Modal Zoom Gambar -->
<div class="modal fade" id="zoomModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content border-0 bg-transparent">
            <div class="modal-header border-0 position-absolute top-0 end-0 z-3">
                <button type="button" class="btn-close-custom bg-maroon rounded-circle" data-bs-dismiss="modal" aria-label="Close">
                    <span class="close-icon text-white">×</span>
                </button>
            </div>
            <div class="modal-body p-0 d-flex align-items-center justify-content-center">
                <div class="zoom-image-container position-relative w-100 h-100">
                    <img id="zoomImage" src="" class="zoom-image w-100 h-100" 
                         alt="Zoomed Product Image"
                         style="object-fit: contain; max-height: 90vh;">
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ========== MODAL KONFIRMASI HAPUS ========== -->
<div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-labelledby="deleteConfirmModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <!-- Header -->
            <div class="modal-header bg-danger text-white position-relative">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-exclamation-triangle me-2"></i>Konfirmasi Hapus
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body text-center p-4">
                <div class="mb-3">
                    <i class="fas fa-trash-alt fa-3x text-danger mb-3"></i>
                    <h5 class="fw-bold text-dark mb-2">Hapus Produk dari Keranjang?</h5>
                    <p class="text-muted mb-0" id="deleteProductName">Apakah Anda yakin ingin menghapus produk ini dari keranjang?</p>
                </div>
            </div>

            <div class="modal-footer border-0 justify-content-center">
                <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>Batal
                </button>
                <button type="button" class="btn btn-danger px-4" id="confirmDeleteBtn">
                    <i class="fas fa-trash me-2"></i>Ya, Hapus
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
// Data untuk modal ubah ukuran
let currentCartItemId = null;
let selectedNewSizeId = null;
let selectedNewPrice = null;
let currentProductData = null;
let currentScale = 1;

// Data untuk checkbox dan total harga
let selectedItems = new Set();
let itemPrices = {};
let itemQuantities = {};

// ========== MULTIPLE CHECKOUT FUNCTIONALITY ==========

// Fungsi untuk checkout items yang dipilih
// ========== MULTIPLE CHECKOUT FUNCTIONALITY ==========

// Fungsi untuk checkout items yang dipilih
function checkoutSelectedItems() {
    const selectedCount = selectedItems.size;
    
    if (selectedCount === 0) {
        showWarningMessage('Pilih minimal satu produk untuk checkout');
        return;
    }

    // Siapkan data items yang dipilih
    const selectedItemsData = [];
    
    selectedItems.forEach(itemId => {
        const quantity = itemQuantities[itemId] || 1;
        selectedItemsData.push({
            cart_item_id: parseInt(itemId),
            quantity: quantity
        });
    });

    console.log('Selected items for checkout:', selectedItemsData);

    // Tampilkan loading state
    const checkoutBtn = document.getElementById('checkout-btn');
    const originalText = checkoutBtn.innerHTML;
    checkoutBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Memproses...';
    checkoutBtn.disabled = true;
    checkoutBtn.classList.add('checkout-loading');

    // PERBAIKAN: Ganti route ke 'checkout.multiple.process'
    fetch('{{ route("checkout.multiple.process") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            selected_items: selectedItemsData
        })
    })
    .then(response => {
        console.log('Checkout response status:', response.status);
        
        if (!response.ok) {
            return response.json().then(err => {
                throw new Error(err.message || `HTTP error! status: ${response.status}`);
            });
        }
        return response.json();
    })
    .then(data => {
        console.log('Checkout response:', data);
        
        if (data.success) {
            showSuccessMessage(data.message || 'Produk berhasil diproses untuk checkout');
            
            // PERBAIKAN: Redirect ke 'checkout.multiple'
            setTimeout(() => {
                window.location.href = data.redirect_url || '{{ route("checkout.multiple") }}';
            }, 1000);
            
        } else {
            throw new Error(data.message || 'Gagal memproses checkout');
        }
    })
    .catch(error => {
        console.error('Error during checkout:', error);
        
        // Reset button state
        checkoutBtn.innerHTML = originalText;
        checkoutBtn.disabled = false;
        checkoutBtn.classList.remove('checkout-loading');
        
        // Tampilkan error message
        let errorMessage = 'Terjadi kesalahan saat memproses checkout';
        if (error.message.includes('Network')) {
            errorMessage = 'Koneksi jaringan bermasalah. Silakan coba lagi.';
        } else {
            errorMessage = error.message;
        }
        
        showErrorMessage(errorMessage);
    });
}

// Fungsi untuk clear selection
function clearSelection() {
    selectedItems.clear();
    
    // Uncheck semua checkbox
    document.querySelectorAll('.item-checkbox').forEach(checkbox => {
        checkbox.checked = false;
    });
    
    document.getElementById('select-all').checked = false;
    
    updateSelectionUI();
    updateTotalPrice();
    toggleMultipleCheckoutInfo();
}

// Toggle info multiple checkout
function toggleMultipleCheckoutInfo() {
    const infoElement = document.getElementById('checkoutMultipleInfo');
    if (infoElement) {
        if (selectedItems.size > 1) {
            infoElement.style.display = 'block';
        } else {
            infoElement.style.display = 'none';
        }
    }
}

// ========== CHECKBOX & TOTAL HARGA FUNCTIONALITY ==========

// Initialize item prices dan quantities
function initializeItemPrices() {
    document.querySelectorAll('.cart-item').forEach(item => {
        const itemId = item.querySelector('.item-checkbox').dataset.itemId;
        const priceElement = item.querySelector('.product-price');
        
        if (priceElement) {
            const price = parseInt(priceElement.textContent.replace(/[^\d]/g, ''));
            const quantityInput = item.querySelector('.quantity-input');
            const quantity = quantityInput ? parseInt(quantityInput.value) : 1;
            
            itemPrices[itemId] = price * quantity;
            itemQuantities[itemId] = quantity;
            
            // Update item total display
            updateItemTotalDisplay(itemId, price * quantity);
        }
    });
}

// Update item total display
function updateItemTotalDisplay(itemId, total) {
    const item = document.querySelector(`.cart-item [data-item-id="${itemId}"]`)?.closest('.cart-item');
    if (!item) return;
    
    let totalElement = item.querySelector('.item-total-price');
    
    if (!totalElement) {
        totalElement = document.createElement('div');
        totalElement.className = 'item-total-price';
        const productInfo = item.querySelector('.product-info');
        if (productInfo) {
            productInfo.appendChild(totalElement);
        }
    }
    
    totalElement.textContent = `Total: ${formatRupiah(total)}`;
}

// Update quantity dan recalculate
function updateQuantity(itemId, quantity) {
    const item = document.querySelector(`.quantity-input[data-item-id="${itemId}"]`)?.closest('.cart-item');
    if (!item) return;
    
    const priceElement = item.querySelector('.product-price');
    if (priceElement) {
        const price = parseInt(priceElement.textContent.replace(/[^\d]/g, ''));
        const total = price * quantity;
        
        itemPrices[itemId] = total;
        itemQuantities[itemId] = quantity;
        updateItemTotalDisplay(itemId, total);
        
        // Update checkbox selection jika item is selected
        if (selectedItems.has(itemId)) {
            updateTotalPrice();
        }
    }
}

// Toggle item selection
function toggleItemSelection(itemId, isChecked) {
    if (isChecked) {
        selectedItems.add(itemId);
    } else {
        selectedItems.delete(itemId);
    }
    
    updateSelectionUI();
    updateTotalPrice();
    toggleMultipleCheckoutInfo();
}

// Select all items
function selectAllItems(isChecked) {
    const checkboxes = document.querySelectorAll('.item-checkbox');
    selectedItems.clear();
    
    checkboxes.forEach(checkbox => {
        checkbox.checked = isChecked;
        if (isChecked) {
            selectedItems.add(checkbox.dataset.itemId);
        }
    });
    
    updateSelectionUI();
    updateTotalPrice();
    toggleMultipleCheckoutInfo();
}

// Update selection UI
function updateSelectionUI() {
    const selectedCount = selectedItems.size;
    const selectedCountElement = document.getElementById('selected-count');
    const checkoutCountElement = document.getElementById('checkout-count');
    const checkoutBtn = document.getElementById('checkout-btn');
    const selectAllCheckbox = document.getElementById('select-all');
    
    if (selectedCountElement) selectedCountElement.textContent = selectedCount;
    if (checkoutCountElement) checkoutCountElement.textContent = selectedCount;
    
    // Update checkout button state
    if (checkoutBtn) {
        checkoutBtn.disabled = selectedCount === 0;
    }
    
    // Update select all checkbox state
    if (selectAllCheckbox) {
        const totalItems = document.querySelectorAll('.item-checkbox').length;
        selectAllCheckbox.checked = selectedCount === totalItems && totalItems > 0;
        selectAllCheckbox.indeterminate = selectedCount > 0 && selectedCount < totalItems;
    }
    
    // Update cart item selected state
    document.querySelectorAll('.cart-item').forEach(item => {
        const itemId = item.querySelector('.item-checkbox').dataset.itemId;
        if (selectedItems.has(itemId)) {
            item.classList.add('selected');
        } else {
            item.classList.remove('selected');
        }
    });
}

// Update total price
function updateTotalPrice() {
    let total = 0;
    
    selectedItems.forEach(itemId => {
        total += itemPrices[itemId] || 0;
    });
    
    const totalPriceElement = document.getElementById('total-price');
    if (totalPriceElement) {
        totalPriceElement.textContent = formatRupiah(total);
    }
}

// ========== ZOOM FUNCTIONALITY ==========

function openZoomModal(imageUrl) {
    const zoomImage = document.getElementById('zoomImage');
    if (zoomImage) {
        zoomImage.src = imageUrl;
        resetZoom();
        
        const zoomModal = new bootstrap.Modal(document.getElementById('zoomModal'));
        zoomModal.show();
    }
}

function zoomIn() {
    currentScale += 0.2;
    applyZoom();
}

function zoomOut() {
    currentScale = Math.max(0.5, currentScale - 0.2);
    applyZoom();
}

function resetZoom() {
    currentScale = 1;
    applyZoom();
}

function applyZoom() {
    const zoomImage = document.getElementById('zoomImage');
    if (zoomImage) {
        zoomImage.style.transform = `scale(${currentScale})`;
        zoomImage.style.transformOrigin = 'center center';
    }
}

// ========== MODAL UKURAN FUNCTIONALITY ==========

// Fungsi untuk membuka modal ubah ukuran - SOLUSI BARU
function openSizeChangeModal(productId, currentSizeId, cartItemId, productData = null) {
    console.log('Opening size modal:', { productId, currentSizeId, cartItemId, productData });
    
    // Reset state
    window.currentCartItemId = cartItemId;
    window.selectedNewSizeId = null;
    window.selectedNewPrice = null;
    
    // Tampilkan modal dulu
    const changeSizeModal = new bootstrap.Modal(document.getElementById('changeSizeModal'));
    changeSizeModal.show();
    
    // Jika productData sudah diberikan, langsung gunakan
    if (productData) {
        console.log('Using provided product data');
        populateSizeChangeModal(productData, currentSizeId);
        return;
    }
    
    // Tampilkan loading state
    const modalBody = document.querySelector('#changeSizeModal .modal-body');
    if (modalBody) {
        modalBody.innerHTML = `
            <div class="d-flex justify-content-center align-items-center" style="height: 400px;">
                <div class="text-center">
                    <div class="spinner-border text-maroon" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-2 text-muted">Memuat data produk...</p>
                </div>
            </div>
        `;
    }
    
    // Coba ambil data dari endpoint yang tersedia
    const endpoints = [
        `/api/products/${productId}`,
        `/products/${productId}`,
        `/api/product/${productId}`,
        `/product/${productId}/data`
    ];
    
    let currentEndpointIndex = 0;
    
    function tryNextEndpoint() {
        if (currentEndpointIndex >= endpoints.length) {
            // Semua endpoint gagal, coba gunakan data dari DOM
            tryGetProductDataFromDOM(productId, currentSizeId);
            return;
        }
        
        const endpoint = endpoints[currentEndpointIndex];
        console.log('Trying endpoint:', endpoint);
        
        fetch(endpoint)
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                console.log('Product data loaded from API:', data);
                
                let productData = null;
                if (data.product) productData = data.product;
                else if (data.data) productData = data.data;
                else if (data.id) productData = data;
                
                if (productData) {
                    populateSizeChangeModal(productData, currentSizeId);
                } else {
                    throw new Error('Format data tidak dikenali');
                }
            })
            .catch(error => {
                console.error(`Error loading from ${endpoint}:`, error);
                currentEndpointIndex++;
                setTimeout(tryNextEndpoint, 500);
            });
    }
    
    // Mulai mencoba endpoint
    tryNextEndpoint();
}

// Fungsi untuk mendapatkan data produk dari DOM
function tryGetProductDataFromDOM(productId, currentSizeId) {
    console.log('Trying to get product data from DOM');
    
    // Coba ambil data dari elemen tersembunyi di halaman
    const productElement = document.querySelector(`[data-product-id="${productId}"]`);
    
    if (productElement) {
        const productData = {
            id: productId,
            nama_produk: productElement.dataset.productName || 'Produk',
            kategori: productElement.dataset.category || 'Produk',
            harga: parseInt(productElement.dataset.price) || 0,
            photos: productElement.dataset.images ? JSON.parse(productElement.dataset.images) : [],
            sizes: productElement.dataset.sizes ? JSON.parse(productElement.dataset.sizes) : [],
            panduan_ukuran: productElement.dataset.sizeGuide || null
        };
        
        populateSizeChangeModal(productData, currentSizeId);
    } else {
        // Buat data minimal
        const minimalData = {
            id: productId,
            nama_produk: 'Produk',
            kategori: 'Produk',
            harga: 0,
            photos: [],
            sizes: [],
            panduan_ukuran: null
        };
        
        populateSizeChangeModal(minimalData, currentSizeId);
        showWarningMessage('Data produk terbatas, beberapa fitur mungkin tidak tersedia');
    }
}

// Fungsi untuk mengisi modal dengan data produk
function populateSizeChangeModal(productData, currentSizeId) {
    try {
        console.log('Populating modal with:', productData);
        
        const modalBody = document.querySelector('#changeSizeModal .modal-body');
        if (!modalBody) return;

        modalBody.innerHTML = `
            <div class="row g-0">
                <div class="col-md-6">
                    <div class="position-relative h-100">
                        <div id="changeSizeModalCarousel" class="carousel slide h-100" data-bs-ride="false">
                            <div class="carousel-inner h-100" id="changeSizeModalCarouselInner">
                                <!-- Gambar akan diisi -->
                            </div>
                            <button class="carousel-control-prev carousel-control-custom" type="button" data-bs-target="#changeSizeModalCarousel" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon bg-maroon rounded-circle"></span>
                            </button>
                            <button class="carousel-control-next carousel-control-custom" type="button" data-bs-target="#changeSizeModalCarousel" data-bs-slide="next">
                                <span class="carousel-control-next-icon bg-maroon rounded-circle"></span>
                            </button>
                        </div>
                        <div class="thumbnail-container-modal" id="changeSizeModalThumbnailContainer">
                            <div class="thumbnail-scroll" id="changeSizeModalThumbnailScroll">
                                <!-- Thumbnail akan diisi -->
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-4 h-100 d-flex flex-column">
                        <div class="mb-3">
                            <h6 class="text-muted mb-1" id="changeSizeModalKategori">Produk</h6>
                            <h5 class="fw-bold text-maroon mb-2" id="changeSizeModalNamaProduk">Nama Produk</h5>
                        </div>
                        <div class="mb-4">
                            <h3 class="h4 text-danger fw-bold mb-1" id="changeSizeModalHarga">Rp 0</h3>
                        </div>
                        <div class="mb-4" id="changeSizeModalPanduanContainer" style="display: none;">
                            <button type="button" class="btn btn-outline-maroon btn-sm" id="changeSizeModalPanduanBtn">
                                <i class="fas fa-ruler me-1"></i>Panduan Ukuran
                            </button>
                        </div>
                        <div class="mb-4" id="changeSizeModalUkuranContainer">
                            <label class="form-label fw-semibold text-dark mb-3">
                                <i class="fas fa-arrows-alt-h me-1"></i>Pilih Ukuran Baru:
                            </label>
                            <div class="d-flex flex-wrap gap-2" id="changeSizeModalUkuranOptions">
                                <!-- Pilihan ukuran akan diisi -->
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-semibold text-dark mb-3">
                                <i class="fas fa-calculator me-1"></i>Jumlah:
                            </label>
                            <div class="d-flex align-items-center">
                                <button type="button" class="btn btn-outline-maroon quantity-btn rounded-circle" id="changeSizeModalMinus">
                                    <i class="fas fa-minus"></i>
                                </button>
                                <input type="number" id="changeSizeModalQty" class="form-control text-center mx-3 quantity-input" 
                                       value="1" min="1" max="10">
                                <button type="button" class="btn btn-outline-maroon quantity-btn rounded-circle" id="changeSizeModalPlus">
                                    <i class="fas fa-plus"></i>
                                </button>
                                <small class="ms-3 text-muted" id="changeSizeModalStokInfo">
                                    Stok: <span class="fw-bold">0</span>
                                </small>
                            </div>
                        </div>
                        <div class="bg-maroon-light rounded p-3 mb-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-semibold text-dark">Total Harga Baru:</span>
                                <span class="h5 text-danger fw-bold mb-0" id="changeSizeModalTotalHarga">Rp 0</span>
                            </div>
                        </div>
                        <div class="mt-auto">
                            <button type="button" onclick="confirmSizeChange()" class="btn btn-maroon btn-lg w-100 py-3" id="changeSizeModalConfirmBtn">
                                <i class="fas fa-check me-2"></i>Konfirmasi Perubahan
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;

        // Set informasi dasar
        document.getElementById('changeSizeModalKategori').textContent = productData.kategori || 'Produk';
        document.getElementById('changeSizeModalNamaProduk').textContent = productData.nama_produk || 'Nama Produk';

        // Setup gambar
        setupProductImages(productData);

        // Setup panduan ukuran
        setupPanduanUkuran(productData);

        // Setup ukuran options
        setupUkuranOptions(productData, currentSizeId);

        // Setup event listeners
        setupModalEventListeners();

        // Update total
        updateSizeModalTotalHarga();

    } catch (error) {
        console.error('Error in populateSizeChangeModal:', error);
        showModalError('Terjadi kesalahan: ' + error.message);
    }
}

// Setup product images
function setupProductImages(productData) {
    const carouselInner = document.getElementById('changeSizeModalCarouselInner');
    const thumbnailScroll = document.getElementById('changeSizeModalThumbnailScroll');
    
    if (!carouselInner || !thumbnailScroll) return;

    carouselInner.innerHTML = '';
    thumbnailScroll.innerHTML = '';
    
    let photos = [];
    
    // Handle berbagai format photos
    if (productData.photos && Array.isArray(productData.photos)) {
        photos = productData.photos;
    } else if (productData.images && Array.isArray(productData.images)) {
        photos = productData.images;
    } else if (productData.gambar) {
        photos = [{ path_gambar: productData.gambar }];
    }
    
    if (photos.length > 0) {
        photos.forEach((photo, index) => {
            const imageUrl = getImageUrl(photo);
            
            // Carousel item
            const carouselItem = document.createElement('div');
            carouselItem.className = `carousel-item h-100 ${index === 0 ? 'active' : ''}`;
            carouselItem.innerHTML = `
                <img src="${imageUrl}" 
                     class="d-block w-100 h-100 modal-product-image" 
                     alt="${productData.nama_produk}"
                     style="object-fit: contain; background-color: #f8f9fa; cursor: zoom-in;"
                     onclick="openZoomModal('${imageUrl}')">
            `;
            carouselInner.appendChild(carouselItem);
            
            // Thumbnail
            const thumbnailItem = document.createElement('div');
            thumbnailItem.className = `thumbnail-item ${index === 0 ? 'active-thumbnail' : ''}`;
            thumbnailItem.setAttribute('data-bs-target', '#changeSizeModalCarousel');
            thumbnailItem.setAttribute('data-bs-slide-to', index);
            thumbnailItem.innerHTML = `
                <img src="${imageUrl}" class="thumbnail-img" alt="Thumbnail ${index + 1}">
            `;
            thumbnailScroll.appendChild(thumbnailItem);
        });
        
        document.getElementById('changeSizeModalThumbnailContainer').style.display = 'block';
    } else {
        // Default image
        const defaultImage = 'https://via.placeholder.com/300/FFF8F0/8B0000?text=Poppy+Craft';
        carouselInner.innerHTML = `
            <div class="carousel-item active h-100">
                <img src="${defaultImage}" 
                     class="d-block w-100 h-100 modal-product-image" 
                     alt="${productData.nama_produk}"
                     style="object-fit: contain; background-color: #f8f9fa; cursor: zoom-in;"
                     onclick="openZoomModal('${defaultImage}')">
            </div>
        `;
        document.getElementById('changeSizeModalThumbnailContainer').style.display = 'none';
    }
}

// Helper function untuk mendapatkan URL gambar
function getImageUrl(photo) {
    if (typeof photo === 'string') return photo;
    if (photo.path_gambar) {
        return photo.path_gambar.startsWith('http') ? photo.path_gambar : `/storage/${photo.path_gambar}`;
    }
    if (photo.url) return photo.url;
    return 'https://via.placeholder.com/300/FFF8F0/8B0000?text=Poppy+Craft';
}

// Setup panduan ukuran
function setupPanduanUkuran(productData) {
    const panduanContainer = document.getElementById('changeSizeModalPanduanContainer');
    const panduanBtn = document.getElementById('changeSizeModalPanduanBtn');
    
    if (!panduanContainer || !panduanBtn) return;

    if (productData.panduan_ukuran) {
        let panduanImageUrl = productData.panduan_ukuran;
        if (!panduanImageUrl.startsWith('http') && !panduanImageUrl.startsWith('/storage/')) {
            panduanImageUrl = `/storage/${productData.panduan_ukuran}`;
        }
        
        panduanBtn.onclick = function() {
            document.getElementById('panduanUkuranImage').src = panduanImageUrl;
            new bootstrap.Modal(document.getElementById('panduanModal')).show();
        };
        
        panduanContainer.style.display = 'block';
    } else {
        panduanContainer.style.display = 'none';
    }
}

// Setup ukuran options
function setupUkuranOptions(productData, currentSizeId) {
    const ukuranOptions = document.getElementById('changeSizeModalUkuranOptions');
    if (!ukuranOptions) return;

    ukuranOptions.innerHTML = '';
    
    if (productData.sizes && productData.sizes.length > 0) {
        let selectedSize = null;
        
        productData.sizes.forEach((size, index) => {
            if (!size.nama_ukuran) return;
            
            const sizeOption = document.createElement('button');
            sizeOption.type = 'button';
            sizeOption.className = `size-option ${size.stok > 0 ? '' : 'disabled'} ${size.id == currentSizeId ? 'active' : ''}`;
            
            sizeOption.innerHTML = `
                <div class="text-center">
                    <div class="size-name">${size.nama_ukuran}</div>
                    <div class="size-stock ${size.stok === 0 ? 'habis' : ''}">
                        ${size.stok > 0 ? `Stok: ${size.stok}` : 'Habis'}
                    </div>
                </div>
            `;
            
            if (size.stok > 0) {
                sizeOption.onclick = function() {
                    document.querySelectorAll('#changeSizeModalUkuranOptions .size-option').forEach(opt => {
                        opt.classList.remove('active');
                    });
                    
                    this.classList.add('active');
                    selectedSize = size;
                    window.selectedNewSizeId = size.id;
                    window.selectedNewPrice = size.harga;
                    
                    updateHargaDanStok(size);
                };
                
                if ((size.id == currentSizeId) || (!selectedSize && index === 0)) {
                    selectedSize = size;
                    window.selectedNewSizeId = size.id;
                    window.selectedNewPrice = size.harga;
                    sizeOption.classList.add('active');
                }
            } else {
                sizeOption.disabled = true;
            }
            
            ukuranOptions.appendChild(sizeOption);
        });
        
        if (selectedSize) {
            updateHargaDanStok(selectedSize);
        }
    } else {
        // Jika tidak ada ukuran, gunakan harga produk
        const harga = productData.harga || 0;
        document.getElementById('changeSizeModalHarga').textContent = formatRupiah(harga);
        document.getElementById('changeSizeModalStokInfo').innerHTML = `Stok: <strong>0</strong>`;
        document.getElementById('changeSizeModalUkuranContainer').style.display = 'none';
    }
}

// Update harga dan stok
function updateHargaDanStok(size) {
    const harga = size.harga || 0;
    const stok = size.stok || 0;
    
    document.getElementById('changeSizeModalHarga').textContent = formatRupiah(harga);
    document.getElementById('changeSizeModalStokInfo').innerHTML = `Stok: <strong>${stok}</strong>`;
    
    const qtyInput = document.getElementById('changeSizeModalQty');
    qtyInput.max = stok;
    
    const currentQty = parseInt(qtyInput.value) || 1;
    if (currentQty > stok) {
        qtyInput.value = stok;
    }
    
    updateSizeModalTotalHarga();
}

// Setup event listeners
function setupModalEventListeners() {
    // Quantity controls
    const plusBtn = document.getElementById('changeSizeModalPlus');
    const minusBtn = document.getElementById('changeSizeModalMinus');
    const qtyInput = document.getElementById('changeSizeModalQty');
    
    if (plusBtn) {
        plusBtn.onclick = function() {
            const max = parseInt(qtyInput.max) || 999;
            let value = parseInt(qtyInput.value) || 1;
            if (value < max) {
                value++;
                qtyInput.value = value;
                updateSizeModalTotalHarga();
            }
        };
    }
    
    if (minusBtn) {
        minusBtn.onclick = function() {
            let value = parseInt(qtyInput.value) || 1;
            if (value > 1) {
                value--;
                qtyInput.value = value;
                updateSizeModalTotalHarga();
            }
        };
    }
    
    if (qtyInput) {
        qtyInput.onchange = qtyInput.oninput = function() {
            const max = parseInt(this.max) || 999;
            let value = parseInt(this.value) || 1;
            if (value < 1) value = 1;
            if (value > max) value = max;
            this.value = value;
            updateSizeModalTotalHarga();
        };
    }
}

// Update total harga
function updateSizeModalTotalHarga() {
    try {
        const hargaText = document.getElementById('changeSizeModalHarga').textContent;
        const harga = parseInt(hargaText.replace(/[^\d]/g, '')) || 0;
        const qty = parseInt(document.getElementById('changeSizeModalQty').value) || 1;
        const total = harga * qty;
        document.getElementById('changeSizeModalTotalHarga').textContent = formatRupiah(total);
    } catch (error) {
        console.error('Error update total:', error);
    }
}

// Konfirmasi perubahan ukuran
function confirmSizeChange() {
    if (!window.selectedNewSizeId) {
        alert('Pilih ukuran terlebih dahulu');
        return;
    }

    const quantity = document.getElementById('changeSizeModalQty').value || 1;
    const submitBtn = document.getElementById('changeSizeModalConfirmBtn');
    
    if (!submitBtn) return;

    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Memproses...';
    submitBtn.disabled = true;

    fetch(`/cart/update-size/${window.currentCartItemId}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ 
            product_size_id: window.selectedNewSizeId,
            quantity: quantity
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            bootstrap.Modal.getInstance(document.getElementById('changeSizeModal')).hide();
            showSuccessMessage('Ukuran dan jumlah berhasil diubah!');
            setTimeout(() => location.reload(), 1000);
        } else {
            alert(data.message || 'Gagal mengubah ukuran');
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan saat mengubah ukuran');
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    });
}

// ========== QUANTITY CONTROLS ==========

// Setup quantity controls
function setupQuantityControls() {
    document.addEventListener('click', function(e) {
        if (e.target.closest('.plus-btn')) {
            e.preventDefault();
            const btn = e.target.closest('.plus-btn');
            const itemId = btn.dataset.itemId;
            handleQuantityChange(itemId, 'increase');
        }
        
        if (e.target.closest('.minus-btn')) {
            e.preventDefault();
            const btn = e.target.closest('.minus-btn');
            const itemId = btn.dataset.itemId;
            handleQuantityChange(itemId, 'decrease');
        }
    });

    document.addEventListener('input', function(e) {
        if (e.target.classList.contains('quantity-input')) {
            const input = e.target;
            const itemId = input.dataset.itemId;
            
            clearTimeout(input.debounceTimeout);
            input.debounceTimeout = setTimeout(() => {
                handleManualQuantityChange(itemId, input.value);
            }, 1000);
        }
    });

    document.addEventListener('blur', function(e) {
        if (e.target.classList.contains('quantity-input')) {
            const input = e.target;
            const itemId = input.dataset.itemId;
            clearTimeout(input.debounceTimeout);
            handleManualQuantityChange(itemId, input.value);
        }
    }, true);
}

function handleQuantityChange(itemId, action) {
    const input = document.querySelector(`.quantity-input[data-item-id="${itemId}"]`);
    if (!input) return;

    let value = parseInt(input.value) || 1;
    const max = parseInt(input.max) || 999;
    const min = parseInt(input.min) || 1;

    input.dataset.previousValue = value;

    if (action === 'increase') {
        if (value < max) {
            value++;
        } else {
            showWarningMessage(`Stok tidak mencukupi. Stok maksimum: ${max}`);
            return;
        }
    } else if (action === 'decrease') {
        if (value > min) {
            value--;
        } else {
            return;
        }
    }

    input.value = value;
    updateQuantity(itemId, value);
    updateQuantityOnServer(itemId, value);
}

function handleManualQuantityChange(itemId, newValue) {
    const input = document.querySelector(`.quantity-input[data-item-id="${itemId}"]`);
    if (!input) return;

    let value = parseInt(newValue);
    const max = parseInt(input.max) || 999;
    const min = parseInt(input.min) || 1;

    if (isNaN(value) || value < min) {
        value = min;
        showWarningMessage(`Jumlah minimum adalah ${min}`);
    } else if (value > max) {
        value = max;
        showWarningMessage(`Stok tidak mencukupi. Stok maksimum: ${max}`);
    }

    input.value = value;
    
    const previousValue = parseInt(input.dataset.previousValue) || 1;
    if (value !== previousValue) {
        input.dataset.previousValue = value;
        updateQuantity(itemId, value);
        updateQuantityOnServer(itemId, value);
    }
}

// Update quantity to server
function updateQuantityOnServer(itemId, quantity) {
    console.log('Updating quantity:', { itemId, quantity });
    
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
    
    // Show loading state
    const input = document.querySelector(`.quantity-input[data-item-id="${itemId}"]`);
    const plusBtn = document.querySelector(`.plus-btn[data-item-id="${itemId}"]`);
    const minusBtn = document.querySelector(`.minus-btn[data-item-id="${itemId}"]`);
    
    if (input) {
        input.disabled = true;
        input.classList.add('loading');
    }
    if (plusBtn) {
        plusBtn.disabled = true;
        plusBtn.classList.add('loading');
    }
    if (minusBtn) {
        minusBtn.disabled = true;
        minusBtn.classList.add('loading');
    }

    fetch(`/cart/update/${itemId}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json'
        },
        body: JSON.stringify({ 
            quantity: quantity
        })
    })
    .then(response => {
        console.log('Response status:', response.status);
        
        if (!response.ok) {
            return response.json().then(errorData => {
                throw new Error(errorData.message || `HTTP error! status: ${response.status}`);
            }).catch(() => {
                throw new Error(`HTTP error! status: ${response.status}`);
            });
        }
        return response.json();
    })
    .then(data => {
        console.log('Update success:', data);
        
        if (data.success) {
            updateQuantity(itemId, quantity);
            
            if (data.stock_available !== undefined && input) {
                input.max = data.stock_available;
            }
            
            showSuccessMessage(data.message || 'Quantity berhasil diupdate!');
            
            if (data.cart_count !== undefined) {
                updateCartCount(data.cart_count);
            }
        } else {
            throw new Error(data.message || 'Gagal mengupdate quantity');
        }
    })
    .catch(error => {
    console.error('Error updating quantity:', error);
    
    // Revert to previous value
    const previousValue = input?.dataset.previousValue || 1;
    if (input) {
        input.value = previousValue;
        updateQuantity(itemId, previousValue);
    }
    
    // Tampilkan pesan error yang spesifik
    let errorMessage = 'Gagal mengupdate quantity';
    
    if (error.message.includes('400')) {
        errorMessage = 'Stok tidak mencukupi. Silakan periksa jumlah yang diminta.';
    } else if (error.message.includes('Stok tidak mencukupi')) {
        // Extract stock information from error message
        const stockMatch = error.message.match(/Stok tersedia: (\d+)/);
        if (stockMatch) {
            errorMessage = `Stok tidak mencukupi. Stok tersedia: ${stockMatch[1]}`;
        } else {
            errorMessage = error.message;
        }
    } else if (error.message.includes('Network')) {
        errorMessage = 'Koneksi jaringan bermasalah. Silakan coba lagi.';
    } else {
        errorMessage = error.message;
    }
    
    showWarningMessage(errorMessage);
})
    .finally(() => {
        if (input) {
            input.disabled = false;
            input.classList.remove('loading');
        }
        if (plusBtn) {
            plusBtn.disabled = false;
            plusBtn.classList.remove('loading');
        }
        if (minusBtn) {
            minusBtn.disabled = false;
            minusBtn.classList.remove('loading');
        }
    });
}

// ========== DELETE FUNCTIONALITY ==========

let itemToDelete = null;

function showDeleteConfirmation(itemId, productName = 'produk ini') {
    itemToDelete = itemId;
    
    const productNameElement = document.getElementById('deleteProductName');
    if (productNameElement) {
        productNameElement.innerHTML = `Apakah Anda yakin ingin menghapus <strong>"${productName}"</strong> dari keranjang?`;
    }
    
    const deleteModal = new bootstrap.Modal(document.getElementById('deleteConfirmModal'));
    deleteModal.show();
    
    const modalContent = document.querySelector('#deleteConfirmModal .modal-content');
    modalContent.classList.add('delete-confirm-shake');
    setTimeout(() => {
        modalContent.classList.remove('delete-confirm-shake');
    }, 500);
}

function confirmDelete() {
    if (!itemToDelete) return;
    
    const deleteBtn = document.getElementById('confirmDeleteBtn');
    const originalText = deleteBtn.innerHTML;
    
    deleteBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Menghapus...';
    deleteBtn.disabled = true;
    
    const originalDeleteBtn = document.querySelector(`.delete-item-btn[data-item-id="${itemToDelete}"]`);
    if (originalDeleteBtn) {
        const originalBtnText = originalDeleteBtn.innerHTML;
        originalDeleteBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        originalDeleteBtn.disabled = true;
        originalDeleteBtn.classList.add('loading');
    }
    
    fetch(`/cart/remove/${itemToDelete}`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            _method: 'DELETE'
        })
    })
    .then(response => {
        console.log('Delete response status:', response.status);
        
        if (!response.ok) {
            return response.json().then(errorData => {
                throw new Error(errorData.message || `HTTP error! status: ${response.status}`);
            });
        }
        return response.json();
    })
    .then(data => {
        console.log('Delete success:', data);
        
        if (data.success) {
            bootstrap.Modal.getInstance(document.getElementById('deleteConfirmModal')).hide();
            
            showSuccessMessage(data.message || 'Produk berhasil dihapus dari keranjang!');
            
            if (selectedItems.has(itemToDelete)) {
                selectedItems.delete(itemToDelete);
                updateSelectionUI();
                updateTotalPrice();
            }
            
            if (data.cart_count !== undefined) {
                updateCartCount(data.cart_count);
            }
            
            const itemElement = document.querySelector(`.cart-item [data-item-id="${itemToDelete}"]`)?.closest('.cart-item');
            if (itemElement) {
                itemElement.style.opacity = '0';
                itemElement.style.transform = 'translateX(-100%)';
                setTimeout(() => {
                    itemElement.remove();
                    
                    const remainingItems = document.querySelectorAll('.cart-item').length;
                    if (remainingItems === 0) {
                        location.reload();
                    }
                }, 300);
            } else {
                setTimeout(() => {
                    location.reload();
                }, 1000);
            }
            
        } else {
            throw new Error(data.message || 'Gagal menghapus produk');
        }
    })
    .catch(error => {
        console.error('Error deleting item:', error);
        
        deleteBtn.innerHTML = originalText;
        deleteBtn.disabled = false;
        
        if (originalDeleteBtn) {
            originalDeleteBtn.innerHTML = '<i class="fas fa-trash"></i> Hapus';
            originalDeleteBtn.disabled = false;
            originalDeleteBtn.classList.remove('loading');
        }
        
        let errorMessage = 'Terjadi kesalahan saat menghapus produk';
        if (error.message.includes('Network response was not ok')) {
            errorMessage = 'Koneksi jaringan bermasalah. Silakan coba lagi.';
        } else if (error.message.includes('HTTP error')) {
            errorMessage = 'Terjadi kesalahan server. Silakan refresh halaman dan coba lagi.';
        } else {
            errorMessage = error.message;
        }
        
        showErrorMessage(errorMessage);
    })
    .finally(() => {
        itemToDelete = null;
    });
}

// ========== CART COUNT MANAGEMENT ==========

function updateCartCount(count) {
    const cartBadges = document.querySelectorAll('.icon-badge');
    
    cartBadges.forEach(badge => {
        const cartIcon = badge.closest('a[href*="cart"]');
        if (cartIcon) {
            if (count > 0) {
                badge.textContent = count;
                badge.style.display = 'flex';
                if (count > 9) {
                    badge.classList.add('double-digit');
                } else {
                    badge.classList.remove('double-digit');
                }
            } else {
                badge.style.display = 'none';
            }
        }
    });
}

// ========== HELPER FUNCTIONS ==========

function showSuccessMessage(message) {
    const alertDiv = document.createElement('div');
    alertDiv.className = 'alert alert-success alert-dismissible fade show position-fixed';
    alertDiv.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    alertDiv.innerHTML = `
        <div class="d-flex align-items-center">
            <i class="fas fa-check-circle me-2"></i>
            <div>${message}</div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
    `;
    document.body.appendChild(alertDiv);
    setTimeout(() => {
        if (alertDiv.parentNode) {
            alertDiv.remove();
        }
    }, 3000);
}

function showWarningMessage(message) {
    const existingAlert = document.querySelector('.alert-warning');
    if (existingAlert) {
        existingAlert.remove();
    }
    
    const alertDiv = document.createElement('div');
    alertDiv.className = 'alert alert-warning alert-dismissible fade show position-fixed';
    alertDiv.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    alertDiv.innerHTML = `
        <div class="d-flex align-items-center">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <div>${message}</div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
    `;
    document.body.appendChild(alertDiv);
    setTimeout(() => {
        if (alertDiv.parentNode) {
            alertDiv.remove();
        }
    }, 4000);
}

function showErrorMessage(message) {
    const existingAlert = document.querySelector('.alert-danger');
    if (existingAlert) {
        existingAlert.remove();
    }
    
    const alertDiv = document.createElement('div');
    alertDiv.className = 'alert alert-danger alert-dismissible fade show position-fixed';
    alertDiv.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    alertDiv.innerHTML = `
        <div class="d-flex align-items-center">
            <i class="fas fa-exclamation-circle me-2"></i>
            <div>${message}</div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
    `;
    document.body.appendChild(alertDiv);
    setTimeout(() => {
        if (alertDiv.parentNode) {
            alertDiv.remove();
        }
    }, 5000);
}

function formatRupiah(angka) {
    return 'Rp ' + parseInt(angka).toLocaleString('id-ID');
}

function showModalError(message) {
    const modalBody = document.querySelector('#changeSizeModal .modal-body');
    if (modalBody) {
        modalBody.innerHTML = `
            <div class="d-flex justify-content-center align-items-center" style="height: 400px;">
                <div class="text-center text-danger">
                    <i class="fas fa-exclamation-triangle fa-2x mb-3"></i>
                    <p>${message}</p>
                    <button class="btn btn-maroon btn-sm mt-2" onclick="location.reload()">
                        <i class="fas fa-redo me-1"></i>Refresh Halaman
                    </button>
                </div>
            </div>
        `;
    }
}

// Helper function untuk set element text
function setElementText(elementId, text) {
    const element = document.getElementById(elementId);
    if (element) {
        element.textContent = text;
    }
}

// ========== EVENT LISTENERS ==========

document.addEventListener('DOMContentLoaded', function() {
    console.log('Cart page loaded - All features initialized');

    // Initialize semua fitur
    initializeItemPrices();
    setupQuantityControls();

    // Select all checkbox
    const selectAllCheckbox = document.getElementById('select-all');
    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', function() {
            selectAllItems(this.checked);
        });
    }

    // Individual item checkboxes
    document.querySelectorAll('.item-checkbox').forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            toggleItemSelection(this.dataset.itemId, this.checked);
        });
    });

    // Delete buttons
    document.addEventListener('click', function(e) {
        if (e.target.closest('.delete-item-btn')) {
            const btn = e.target.closest('.delete-item-btn');
            const itemId = btn.dataset.itemId;
            const productName = btn.closest('.cart-item').querySelector('.product-name').textContent;
            
            showDeleteConfirmation(itemId, productName);
        }
    });

    // Konfirmasi delete button
    const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
    if (confirmDeleteBtn) {
        confirmDeleteBtn.addEventListener('click', confirmDelete);
    }

    // Reset state ketika modal konfirmasi ditutup
    const deleteModal = document.getElementById('deleteConfirmModal');
    if (deleteModal) {
        deleteModal.addEventListener('hidden.bs.modal', function() {
            itemToDelete = null;
            const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
            if (confirmDeleteBtn) {
                confirmDeleteBtn.innerHTML = '<i class="fas fa-trash me-2"></i>Ya, Hapus';
                confirmDeleteBtn.disabled = false;
            }
        });
    }

    // Event listener untuk modal thumbnail
    document.addEventListener('click', function(e) {
        if (e.target.closest('.thumbnail-item')) {
            const thumbnailItems = document.querySelectorAll('.thumbnail-item');
            thumbnailItems.forEach(item => item.classList.remove('active-thumbnail'));
            e.target.closest('.thumbnail-item').classList.add('active-thumbnail');
        }
    });

    // Hide multiple checkout info initially
    toggleMultipleCheckoutInfo();
});
</script>
@endsection