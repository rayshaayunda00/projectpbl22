@extends('layouts.admin')
@php
    use Illuminate\Support\Str;
@endphp

@section('title', 'Rating & Ulasan Customer')

@section('styles')
<style>
    /* ========== BASE STYLES (tidak berubah) ========== */
    .rating-stars {
        color: #ffc107;
    }
    .review-media {
        display: flex;
        gap: 10px;
        margin-top: 10px;
        flex-wrap: wrap;
    }
    .review-media img {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 8px;
        border: 2px solid #dee2e6;
        cursor: pointer;
        transition: transform 0.2s, border-color 0.2s;
    }
    .review-media img:hover {
        transform: scale(1.05);
        border-color: #8B0000;
    }
    .stats-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        transition: transform 0.2s;
    }
    .stats-card:hover {
        transform: translateY(-5px);
    }
    .rating-badge {
        padding: 4px 8px;
        border-radius: 12px;
        font-size: 0.75rem;
        font-weight: 600;
    }
    .rating-5 { background: #d4edda; color: #155724; }
    .rating-4 { background: #cce7ff; color: #004085; }
    .rating-3 { background: #fff3cd; color: #856404; }
    .rating-2 { background: #ffeaa7; color: #856404; }
    .rating-1 { background: #f8d7da; color: #721c24; }
    
    .custom-order-badge {
        background: linear-gradient(135deg, #8B0000, #a52a2a);
        color: white;
        padding: 2px 6px;
        border-radius: 6px;
        font-size: 0.7rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: inline-flex;
        align-items: center;
        gap: 2px;
        margin-left: 5px;
    }
    
    .stats-loading {
        opacity: 0.7;
    }
    .pulse {
        animation: pulse 1.5s infinite;
    }
    @keyframes pulse {
        0% { opacity: 1; }
        50% { opacity: 0.5; }
        100% { opacity: 1; }
    }
    
    .table-hover tbody tr {
        transition: background-color 0.2s;
    }
    .table-hover tbody tr:hover {
        background-color: rgba(139, 0, 0, 0.05);
    }
    
    .card {
        border: none;
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        border-radius: 0.35rem;
    }
    .card-header {
        background-color: #f8f9fc;
        border-bottom: 1px solid #e3e6f0;
        padding: 1rem 1.35rem;
    }
    
    .btn {
        border-radius: 0.35rem;
        font-weight: 500;
    }
    .btn-group .btn {
        border-radius: 0;
    }
    .btn-group .btn:first-child {
        border-top-left-radius: 0.35rem;
        border-bottom-left-radius: 0.35rem;
    }
    .btn-group .btn:last-child {
        border-top-right-radius: 0.35rem;
        border-bottom-right-radius: 0.35rem;
    }
    
    .form-control, .form-select {
        border-radius: 0.35rem;
        border: 1px solid #d1d3e2;
    }
    .form-control:focus, .form-select:focus {
        border-color: #8B0000;
        box-shadow: 0 0 0 0.2rem rgba(139, 0, 0, 0.25);
    }
    
    .form-check-input:checked {
        background-color: #8B0000;
        border-color: #8B0000;
    }
    
    .media-count-badge {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 60px;
        height: 60px;
        background-color: #f8f9fc;
        border: 2px dashed #d1d3e2;
        border-radius: 8px;
        font-weight: 600;
        color: #6c757d;
        cursor: pointer;
        transition: all 0.2s;
    }
    .media-count-badge:hover {
        background-color: #e9ecef;
        border-color: #8B0000;
        color: #8B0000;
    }
    
    /* ========== TABLE RESPONSIVE STYLES (TANPA SCROLL) ========== */
    
    /* Desktop: Tabel normal */
    .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    
    /* Mobile: Card view untuk tabel */
    @media (max-width: 768px) {
        /* Sembunyikan tabel normal di mobile */
        .table-responsive {
            overflow-x: visible;
        }
        
        .table-responsive table {
            display: none;
        }
        
        /* Mobile Card View */
        .mobile-table-view {
            display: block;
        }
        
        .mobile-table-card {
            background: white;
            border-radius: 8px;
            border: 1px solid #e9ecef;
            margin-bottom: 15px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            transition: all 0.2s ease;
        }
        
        .mobile-table-card:hover {
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transform: translateY(-2px);
        }
        
        .card-row {
            padding: 15px;
            border-bottom: 1px solid #f1f3f4;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        
        .card-row:last-child {
            border-bottom: none;
        }
        
        .card-cell {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }
        
        .card-cell-label {
            font-weight: 600;
            color: #495057;
            font-size: 0.85rem;
            flex: 0 0 40%;
            padding-right: 10px;
        }
        
        .card-cell-value {
            flex: 1;
            text-align: right;
            font-size: 0.9rem;
            color: #212529;
            word-break: break-word;
        }
        
        /* Highlight untuk status/aksi khusus */
        .card-cell.highlight {
            background: rgba(139, 0, 0, 0.05);
            padding: 10px;
            border-radius: 6px;
            margin-top: 5px;
        }
        
        /* Badge di mobile */
        .mobile-badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
            margin: 2px 0;
        }
        
        /* Aksi tombol di mobile */
        .mobile-actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            justify-content: flex-end;
            margin-top: 10px;
        }
        
        .mobile-actions .btn {
            flex: 1;
            min-width: 70px;
            padding: 6px 12px;
            font-size: 0.8rem;
        }
        
        /* Gambar/media di mobile */
        .mobile-media {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 5px;
        }
        
        .mobile-media img {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid #dee2e6;
        }
        
        /* Rating stars di mobile */
        .mobile-rating {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .mobile-rating .stars {
            color: #ffc107;
            font-size: 0.9rem;
        }
    }
    
    /* Desktop: Tampilkan tabel normal, sembunyikan card view */
    @media (min-width: 769px) {
        .table-responsive {
            overflow-x: auto;
        }
        
        .mobile-table-view {
            display: none;
        }
        
        .table-responsive table {
            display: table;
        }
    }
    
    /* ========== PAGINATION STYLES ========== */
    .pagination-container {
        background: linear-gradient(135deg, #f8fafc, #e2e8f0);
        padding: 15px 25px;
        border-top: 1px solid #e9ecef;
        border-radius: 0 0 0.35rem 0.35rem;
    }
    
    .pagination-custom {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 5px;
        margin: 0;
        padding: 0;
        flex-wrap: wrap;
    }
    
    .pagination-custom .page-item {
        margin: 0;
    }
    
    .pagination-custom .page-link {
        border: 1px solid #dee2e6;
        border-radius: 6px;
        padding: 8px 14px;
        font-weight: 600;
        color: #495057;
        background: white;
        transition: all 0.2s ease;
        min-width: 42px;
        text-align: center;
    }
    
    .pagination-custom .page-link:hover {
        background: #f8f9fa;
        border-color: #8B0000;
        color: #8B0000;
        transform: translateY(-1px);
        box-shadow: 0 2px 5px rgba(139, 0, 0, 0.2);
    }
    
    .pagination-custom .page-item.active .page-link {
        background: linear-gradient(135deg, #8B0000, #a52a2a);
        border-color: #8B0000;
        color: white;
        box-shadow: 0 4px 8px rgba(139, 0, 0, 0.3);
    }
    
    .pagination-custom .page-item.disabled .page-link {
        color: #adb5bd;
        background: #f8f9fa;
        border-color: #e9ecef;
        cursor: not-allowed;
        opacity: 0.6;
    }
    
    .pagination-custom .page-link .fa-chevron-left,
    .pagination-custom .page-link .fa-chevron-right {
        font-size: 0.8rem;
    }
    
    .pagination-custom .page-item.ellipsis {
        display: inline-block;
        padding: 8px 5px;
        color: #6c757d;
        font-weight: 600;
    }
    
    .pagination-info {
        color: #6c757d;
        font-size: 0.9rem;
        font-weight: 500;
        margin-right: 20px;
    }
    
    /* ========== NOTIFICATION STYLES ========== */
    .notification-container {
        position: fixed;
        top: 80px;
        right: 20px;
        z-index: 9999;
        display: flex;
        flex-direction: column;
        gap: 10px;
        max-width: 350px;
    }
    
    .notification {
        background: white;
        border-radius: 8px;
        padding: 15px 20px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        display: flex;
        align-items: center;
        gap: 12px;
        animation: slideInRight 0.3s ease, fadeOut 0.3s ease 4.7s forwards;
        position: relative;
        overflow: hidden;
        border-left: 4px solid #8B0000;
    }
    
    .notification::before {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 3px;
        background: #8B0000;
        animation: progressBar 5s linear forwards;
    }
    
    .notification.success {
        border-left-color: #28a745;
    }
    
    .notification.success::before {
        background: #28a745;
    }
    
    .notification.warning {
        border-left-color: #ffc107;
    }
    
    .notification.warning::before {
        background: #ffc107;
    }
    
    .notification.error {
        border-left-color: #dc3545;
    }
    
    .notification.error::before {
        background: #dc3545;
    }
    
    .notification.info {
        border-left-color: #17a2b8;
    }
    
    .notification.info::before {
        background: #17a2b8;
    }
    
    .notification-icon {
        font-size: 1.2rem;
        flex-shrink: 0;
    }
    
    .notification.success .notification-icon {
        color: #28a745;
    }
    
    .notification.warning .notification-icon {
        color: #ffc107;
    }
    
    .notification.error .notification-icon {
        color: #dc3545;
    }
    
    .notification.info .notification-icon {
        color: #17a2b8;
    }
    
    .notification-content {
        flex: 1;
    }
    
    .notification-title {
        font-weight: 600;
        font-size: 0.9rem;
        margin-bottom: 3px;
        color: #343a40;
    }
    
    .notification-message {
        font-size: 0.85rem;
        color: #6c757d;
        line-height: 1.4;
    }
    
    .notification-close {
        background: none;
        border: none;
        color: #adb5bd;
        cursor: pointer;
        padding: 0;
        font-size: 0.9rem;
        transition: color 0.2s;
        flex-shrink: 0;
    }
    
    .notification-close:hover {
        color: #dc3545;
    }
    
    /* ========== TOAST STYLES ========== */
    .toast-container {
        position: fixed;
        bottom: 20px;
        right: 20px;
        z-index: 9998;
        display: flex;
        flex-direction: column;
        gap: 10px;
        max-width: 300px;
    }
    
    .toast {
        background: rgba(52, 58, 64, 0.95);
        color: white;
        border-radius: 6px;
        padding: 12px 16px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        animation: slideInUp 0.3s ease;
        display: flex;
        align-items: center;
        gap: 10px;
        backdrop-filter: blur(5px);
    }
    
    .toast-icon {
        font-size: 1rem;
        color: #8B0000;
    }
    
    .toast-message {
        font-size: 0.85rem;
        flex: 1;
    }
    
    /* ========== LOADING INDICATOR ========== */
    .loading-overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.7);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        z-index: 9999;
        backdrop-filter: blur(3px);
    }
    
    .loading-spinner {
        width: 50px;
        height: 50px;
        border: 3px solid rgba(255, 255, 255, 0.3);
        border-radius: 50%;
        border-top-color: #8B0000;
        animation: spin 1s ease-in-out infinite;
    }
    
    .loading-text {
        color: white;
        margin-top: 15px;
        font-size: 0.9rem;
    }
    
    /* ========== EMPTY STATE ========== */
    .empty-state {
        padding: 3rem 1rem;
        text-align: center;
        color: #6c757d;
    }
    
    .empty-state i {
        font-size: 4rem;
        margin-bottom: 1rem;
        opacity: 0.5;
    }
    
    .empty-state h5 {
        font-weight: 600;
        margin-bottom: 0.5rem;
        color: #495057;
    }
    
    .empty-state p {
        font-size: 0.9rem;
        max-width: 400px;
        margin: 0 auto 1.5rem;
    }
    
    /* ========== ANIMATIONS ========== */
    @keyframes slideInRight {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes slideInUp {
        from {
            transform: translateY(100%);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }
    
    @keyframes fadeOut {
        to {
            opacity: 0;
            transform: translateX(100%);
        }
    }
    
    @keyframes progressBar {
        from {
            width: 100%;
        }
        to {
            width: 0%;
        }
    }
    
    @keyframes spin {
        to {
            transform: rotate(360deg);
        }
    }
    
    /* ========== RESPONSIVE STYLES ========== */
    
    /* ========== TABLET (max-width: 991px) ========== */
    @media (max-width: 991px) {
        .stats-card {
            padding: 15px;
            margin-bottom: 15px;
        }
        
        .review-media img {
            width: 55px;
            height: 55px;
        }
        
        .media-count-badge {
            width: 55px;
            height: 55px;
        }
        
        .notification-container {
            top: 70px;
            right: 15px;
            max-width: 300px;
        }
        
        .notification {
            padding: 12px 16px;
        }
        
        .notification-title {
            font-size: 0.85rem;
        }
        
        .notification-message {
            font-size: 0.8rem;
        }
        
        .toast-container {
            bottom: 15px;
            right: 15px;
            max-width: 280px;
        }
        
        .toast {
            padding: 10px 14px;
        }
        
        .pagination-container {
            padding: 12px 20px;
        }
        
        .pagination-custom .page-link {
            padding: 6px 12px;
            min-width: 38px;
            font-size: 0.85rem;
        }
    }
    
    /* ========== MOBILE (max-width: 768px) ========== */
    @media (max-width: 768px) {
        .stats-card {
            padding: 12px;
            margin-bottom: 12px;
        }
        
        .review-media {
            gap: 8px;
        }
        
        .review-media img {
            width: 50px;
            height: 50px;
        }
        
        .media-count-badge {
            width: 50px;
            height: 50px;
            font-size: 0.9rem;
        }
        
        .notification-container {
            top: 60px;
            right: 10px;
            left: 10px;
            max-width: none;
        }
        
        .notification {
            padding: 10px 14px;
            border-left-width: 3px;
        }
        
        .notification-icon {
            font-size: 1rem;
        }
        
        .notification-title {
            font-size: 0.82rem;
        }
        
        .notification-message {
            font-size: 0.78rem;
        }
        
        .toast-container {
            bottom: 10px;
            right: 10px;
            left: 10px;
            max-width: none;
        }
        
        .toast {
            padding: 8px 12px;
        }
        
        .toast-message {
            font-size: 0.8rem;
        }
        
        .empty-state {
            padding: 2rem 1rem;
        }
        
        .empty-state i {
            font-size: 3rem;
        }
        
        .empty-state h5 {
            font-size: 1.1rem;
        }
        
        .empty-state p {
            font-size: 0.85rem;
        }
        
        .pagination-container {
            padding: 10px 15px;
            flex-direction: column;
            gap: 10px;
        }
        
        .pagination-info {
            font-size: 0.8rem;
            margin-right: 0;
            margin-bottom: 8px;
            text-align: center;
        }
        
        .pagination-custom .page-link {
            padding: 5px 10px;
            min-width: 36px;
            font-size: 0.82rem;
        }
        
        /* Show only first, last, prev, next, and active pages on mobile */
        .pagination-custom .page-item:not(.active):not(:first-child):not(:last-child):not(.prev):not(.next) {
            display: none;
        }
        
        .pagination-custom .page-item.ellipsis {
            display: inline-block !important;
        }
        
        /* Mobile table card styles */
        .mobile-table-card {
            padding: 12px;
        }
        
        .card-row {
            padding: 12px;
            gap: 10px;
        }
        
        .card-cell-label {
            font-size: 0.8rem;
        }
        
        .card-cell-value {
            font-size: 0.85rem;
        }
        
        .mobile-actions {
            gap: 6px;
        }
        
        .mobile-actions .btn {
            font-size: 0.75rem;
            padding: 5px 10px;
        }
    }
    
    /* ========== SMALL MOBILE (max-width: 576px) ========== */
    @media (max-width: 576px) {
        .stats-card {
            padding: 10px;
        }
        
        .review-media {
            gap: 6px;
        }
        
        .review-media img {
            width: 45px;
            height: 45px;
            border-width: 1px;
        }
        
        .media-count-badge {
            width: 45px;
            height: 45px;
            font-size: 0.85rem;
            border-width: 1px;
        }
        
        .notification-container {
            top: 55px;
            right: 8px;
            left: 8px;
        }
        
        .notification {
            padding: 8px 12px;
            border-left-width: 3px;
        }
        
        .notification-icon {
            font-size: 0.9rem;
        }
        
        .notification-title {
            font-size: 0.8rem;
            margin-bottom: 2px;
        }
        
        .notification-message {
            font-size: 0.75rem;
            line-height: 1.3;
        }
        
        .notification-close {
            font-size: 0.8rem;
        }
        
        .toast-container {
            bottom: 8px;
            right: 8px;
            left: 8px;
        }
        
        .toast {
            padding: 6px 10px;
            border-radius: 4px;
        }
        
        .toast-message {
            font-size: 0.75rem;
        }
        
        .empty-state {
            padding: 1.5rem 0.75rem;
        }
        
        .empty-state i {
            font-size: 2.5rem;
        }
        
        .empty-state h5 {
            font-size: 1rem;
        }
        
        .empty-state p {
            font-size: 0.8rem;
        }
        
        .pagination-container {
            padding: 8px 12px;
            gap: 8px;
        }
        
        .pagination-custom .page-link {
            padding: 4px 8px;
            min-width: 32px;
            font-size: 0.75rem;
            border-radius: 4px;
        }
        
        .pagination-info {
            font-size: 0.75rem;
        }
        
        /* Adjust spacing for mobile */
        .table-responsive {
            margin-bottom: 10px;
        }
        
        .card-header {
            padding: 0.75rem 1rem;
        }
        
        .btn-sm {
            padding: 0.25rem 0.5rem;
            font-size: 0.8rem;
        }
        
        /* Mobile table card styles */
        .mobile-table-card {
            padding: 10px;
        }
        
        .card-row {
            padding: 10px;
            gap: 8px;
        }
        
        .card-cell {
            flex-direction: column;
            align-items: stretch;
        }
        
        .card-cell-label {
            flex: none;
            margin-bottom: 4px;
            font-size: 0.78rem;
        }
        
        .card-cell-value {
            text-align: left;
            font-size: 0.82rem;
        }
        
        .mobile-actions {
            flex-direction: column;
            gap: 5px;
        }
        
        .mobile-actions .btn {
            width: 100%;
        }
    }
    
    /* ========== EXTRA SMALL MOBILE (max-width: 480px) ========== */
    @media (max-width: 480px) {
        .review-media img {
            width: 40px;
            height: 40px;
        }
        
        .media-count-badge {
            width: 40px;
            height: 40px;
            font-size: 0.8rem;
        }
        
        .notification-container {
            top: 50px;
        }
        
        .notification {
            padding: 6px 10px;
            gap: 8px;
        }
        
        .notification-title {
            font-size: 0.78rem;
        }
        
        .notification-message {
            font-size: 0.72rem;
        }
        
        .toast {
            padding: 5px 8px;
        }
        
        .toast-message {
            font-size: 0.7rem;
        }
        
        .pagination-custom .page-link {
            padding: 3px 6px;
            min-width: 30px;
            font-size: 0.7rem;
        }
        
        /* Mobile table card styles */
        .mobile-table-card {
            padding: 8px;
        }
        
        .card-row {
            padding: 8px;
            gap: 6px;
        }
        
        .card-cell-label {
            font-size: 0.75rem;
        }
        
        .card-cell-value {
            font-size: 0.78rem;
        }
    }
    
    /* ========== DESKTOP STYLES (tidak berubah) ========== */
    @media (min-width: 992px) {
        .notification-container {
            top: 80px;
            right: 20px;
            max-width: 350px;
        }
        
        .notification {
            padding: 15px 20px;
        }
        
        .review-media img {
            width: 60px;
            height: 60px;
        }
        
        .media-count-badge {
            width: 60px;
            height: 60px;
        }
        
        .stats-card {
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .pagination-container {
            padding: 15px 25px;
        }
        
        .pagination-custom .page-link {
            padding: 8px 14px;
            min-width: 42px;
        }
    }
</style>


@endsection

@section('content')
<div class="container-fluid">
    <!-- Page Title -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="page-title-box d-flex align-items-center justify-content-between">
                <h4 class="mb-0">Rating & Ulasan Customer</h4>
                <div class="page-title-right">
                    <button type="button" class="btn btn-outline-danger" onclick="bulkDelete()">
                        <i class="fas fa-trash me-1"></i> Hapus Massal
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-xl-4 col-md-6">
            <div class="stats-card" id="totalReviewsCard">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h4 class="mb-0 pulse" id="totalReviews">{{ $initialStats['total_reviews'] }}</h4>
                        <p class="mb-0 opacity-75">Total Ulasan</p>
                    </div>
                    <div class="flex-shrink-0">
                        <i class="fas fa-star fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-md-6">
            <div class="stats-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);" id="avgRatingCard">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h4 class="mb-0 pulse" id="avgRating">{{ $initialStats['avg_rating'] }}</h4>
                        <p class="mb-0 opacity-75">Rating Rata-rata</p>
                    </div>
                    <div class="flex-shrink-0">
                        <i class="fas fa-chart-line fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-md-6">
            <div class="stats-card" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);" id="todayReviewsCard">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h4 class="mb-0 pulse" id="todayReviews">{{ $initialStats['today_reviews'] }}</h4>
                        <p class="mb-0 opacity-75">Ulasan Hari Ini</p>
                    </div>
                    <div class="flex-shrink-0">
                        <i class="fas fa-calendar-day fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Rating Distribution -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Distribusi Rating</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col">
                            <div class="rating-badge rating-5 mb-2">5 Bintang</div>
                            <h4>{{ $ratingStats['5_star'] }}</h4>
                        </div>
                        <div class="col">
                            <div class="rating-badge rating-4 mb-2">4 Bintang</div>
                            <h4>{{ $ratingStats['4_star'] }}</h4>
                        </div>
                        <div class="col">
                            <div class="rating-badge rating-3 mb-2">3 Bintang</div>
                            <h4>{{ $ratingStats['3_star'] }}</h4>
                        </div>
                        <div class="col">
                            <div class="rating-badge rating-2 mb-2">2 Bintang</div>
                            <h4>{{ $ratingStats['2_star'] }}</h4>
                        </div>
                        <div class="col">
                            <div class="rating-badge rating-1 mb-2">1 Bintang</div>
                            <h4>{{ $ratingStats['1_star'] }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters and Search -->
    <div class="row mb-3">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form method="GET" class="row g-3 align-items-end">
                        <div class="col-md-4">
                            <label class="form-label">Pencarian</label>
                            <input type="text" name="search" class="form-control" 
                                   placeholder="Cari nama customer, produk, atau isi ulasan..." 
                                   value="{{ request('search') }}">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Rating</label>
                            <select name="rating" class="form-select">
                                <option value="">Semua Rating</option>
                                <option value="5" {{ request('rating') == '5' ? 'selected' : '' }}>5 Bintang</option>
                                <option value="4" {{ request('rating') == '4' ? 'selected' : '' }}>4 Bintang</option>
                                <option value="3" {{ request('rating') == '3' ? 'selected' : '' }}>3 Bintang</option>
                                <option value="2" {{ request('rating') == '2' ? 'selected' : '' }}>2 Bintang</option>
                                <option value="1" {{ request('rating') == '1' ? 'selected' : '' }}>1 Bintang</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Jenis Pesanan</label>
                            <select name="order_type" class="form-select">
                                <option value="">Semua Jenis</option>
                                <option value="regular" {{ request('order_type') == 'regular' ? 'selected' : '' }}>Regular</option>
                                <option value="custom" {{ request('order_type') == 'custom' ? 'selected' : '' }}>Custom Order</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-search me-1"></i> Terapkan Filter
                            </button>
                        </div>
                        <div class="col-md-2">
                            <a href="{{ route('admin.reviews.index') }}" class="btn btn-outline-secondary w-100">
                                <i class="fas fa-refresh me-1"></i> Reset
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Reviews Table -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-centered mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th width="50">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="selectAll" onchange="toggleSelectAll()">
                                        </div>
                                    </th>
                                    <th>Customer & Produk</th>
                                    <th>Rating</th>
                                    <th>Ulasan</th>
                                    <th>Media</th>
                                    <th>Tanggal</th>
                                    <th width="120">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($reviews as $review)
                                <tr>
                                    <td>
                                        <div class="form-check">
                                            <input class="form-check-input review-checkbox" type="checkbox" value="{{ $review->id }}">
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="{{ $review->user->photo ? asset('uploads/profile/' . $review->user->photo) : 'https://ui-avatars.com/api/?name=' . urlencode($review->user->name) . '&background=8B0000&color=fff&size=100' }}" 
                                                 class="rounded-circle me-3" width="40" height="40" alt="{{ $review->user->name }}">
                                            <div>
                                                <h6 class="mb-1">{{ $review->user->name }}</h6>
                                                @php
                                                    $isCustomOrder = $review->orderItem && $review->orderItem->order && $review->orderItem->order->jenis_pesanan == 'custom';
                                                @endphp
                                                <small class="text-muted">
                                                    @if($isCustomOrder)
                                                        <span class="d-flex align-items-center">
                                                            <span>{{ $review->orderItem->jenis_produk ?? 'Custom Order' }}</span>
                                                            <span class="custom-order-badge">
                                                                <i class="fas fa-palette me-1"></i>Custom
                                                            </span>
                                                        </span>
                                                    @else
                                                        {{ $review->product->nama_produk ?? 'Produk tidak ditemukan' }}
                                                    @endif
                                                </small>
                                                @if($isCustomOrder && $review->orderItem && $review->orderItem->deskripsi_custom)
                                                <div class="mt-1">
                                                    <small class="text-muted">
                                                        <strong>Deskripsi:</strong> {{ Str::limit($review->orderItem->deskripsi_custom, 50) }}
                                                    </small>
                                                </div>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="rating-stars">
                                            @for($i = 1; $i <= 5; $i++)
                                                <i class="fas fa-star{{ $i <= $review->rating ? '' : '-half-alt' }}"></i>
                                            @endfor
                                        </div>
                                        <small class="text-muted">({{ $review->rating }}/5)</small>
                                    </td>
                                    <td>
                                        <div class="review-text">
                                            @if($review->review_text && strlen($review->review_text) > 100)
                                                {{ substr($review->review_text, 0, 100) }}...
                                                <a href="#" data-bs-toggle="modal" data-bs-target="#reviewModal{{ $review->id }}" class="text-primary">Lihat selengkapnya</a>
                                            @else
                                                {{ $review->review_text ?? '-' }}
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        @php
                                            // Menggunakan accessor media_urls yang sudah ada di model
                                            $mediaUrls = $review->media_urls;
                                        @endphp
                                        @if(count($mediaUrls) > 0)
                                            <div class="review-media">
                                                @foreach(array_slice($mediaUrls, 0, 3) as $mediaUrl)
                                                <img src="{{ $mediaUrl }}" 
                                                     alt="Review Media" 
                                                     onclick="showImage('{{ $mediaUrl }}')">
                                                @endforeach
                                                @if(count($mediaUrls) > 3)
                                                <div class="media-count-badge" onclick="showMediaGallery({{ $review->id }})">
                                                    +{{ count($mediaUrls) - 3 }}
                                                </div>
                                                @endif
                                            </div>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>{{ $review->created_at->format('d M Y H:i') }}</td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('admin.reviews.show', $review) }}" 
                                               class="btn btn-outline-primary" 
                                               title="Lihat Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <form action="{{ route('admin.reviews.destroy', $review) }}" 
                                                  method="POST" class="d-inline" 
                                                  onsubmit="return confirm('Hapus ulasan ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger" title="Hapus">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                
                                <!-- Modal untuk ulasan lengkap -->
                                <div class="modal fade" id="reviewModal{{ $review->id }}" tabindex="-1">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Detail Ulasan</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <div class="mb-3">
                                                            <strong>Customer:</strong><br>
                                                            <div class="d-flex align-items-center mt-1">
                                                                <img src="{{ $review->user->photo ? asset('uploads/profile/' . $review->user->photo) : 'https://ui-avatars.com/api/?name=' . urlencode($review->user->name) . '&background=8B0000&color=fff&size=100' }}" 
                                                                     class="rounded-circle me-2" width="30" height="30" alt="{{ $review->user->name }}">
                                                                {{ $review->user->name }}
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="mb-3">
                                                            <strong>Rating:</strong><br>
                                                            <div class="rating-stars mt-1">
                                                                @for($i = 1; $i <= 5; $i++)
                                                                    <i class="fas fa-star{{ $i <= $review->rating ? '' : '-half-alt' }}"></i>
                                                                @endfor
                                                                <span class="ms-1">({{ $review->rating }}/5)</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="mb-3">
                                                            <strong>Tanggal:</strong><br>
                                                            <span class="mt-1">{{ $review->created_at->format('d M Y H:i') }}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <strong>Produk:</strong><br>
                                                    @if($isCustomOrder)
                                                        <div class="mt-1">
                                                            {{ $review->orderItem->jenis_produk ?? 'Custom Order' }}
                                                            <span class="custom-order-badge">
                                                                <i class="fas fa-palette me-1"></i>Custom
                                                            </span>
                                                        </div>
                                                        @if($review->orderItem && $review->orderItem->deskripsi_custom)
                                                        <div class="mt-2 p-2 bg-light rounded">
                                                            <strong>Deskripsi Custom:</strong><br>
                                                            {{ $review->orderItem->deskripsi_custom }}
                                                        </div>
                                                        @endif
                                                    @else
                                                        <div class="mt-1">{{ $review->product->nama_produk ?? 'Produk tidak ditemukan' }}</div>
                                                    @endif
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <strong>Ulasan:</strong><br>
                                                    <div class="mt-1 p-3 bg-light rounded">
                                                        {{ $review->review_text ?? '-' }}
                                                    </div>
                                                </div>
                                                
                                                @if(count($mediaUrls) > 0)
                                                <div class="mb-3">
                                                    <strong>Media ({{ count($mediaUrls) }}):</strong>
                                                    <div class="review-media mt-2">
                                                        @foreach($mediaUrls as $mediaUrl)
                                                        <img src="{{ $mediaUrl }}" 
                                                             alt="Review Media" 
                                                             onclick="showImage('{{ $mediaUrl }}')">
                                                        @endforeach
                                                    </div>
                                                </div>
                                                @endif
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <div class="empty-state">
                                            <i class="fas fa-star"></i>
                                            <h5>Tidak ada ulasan ditemukan</h5>
                                            <p class="text-muted">Coba ubah filter pencarian Anda</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Enhanced Pagination - DIPERBAIKI -->
    @if($reviews->total() > 10)
    <div class="row mt-3">
        <div class="col-12">
            <div class="pagination-container">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <div class="pagination-info">
                        Menampilkan <strong>{{ $reviews->firstItem() ?? 0 }}</strong> - 
                        <strong>{{ $reviews->lastItem() ?? 0 }}</strong> dari 
                        <strong>{{ $reviews->total() }}</strong> ulasan
                    </div>
                    
                    <nav aria-label="Page navigation">
                        <ul class="pagination pagination-custom">
                            {{-- Previous Page Link --}}
                            @if ($reviews->onFirstPage())
                                <li class="page-item disabled">
                                    <span class="page-link" aria-hidden="true">
                                        <i class="fas fa-chevron-left"></i>
                                    </span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a class="page-link" href="{{ $reviews->previousPageUrl() }}" aria-label="Previous">
                                        <i class="fas fa-chevron-left"></i>
                                    </a>
                                </li>
                            @endif
                            
                            {{-- Pagination Elements --}}
                            @php
                                // Custom pagination logic to show limited page numbers
                                $current = $reviews->currentPage();
                                $last = $reviews->lastPage();
                                $start = max(1, $current - 1);
                                $end = min($last, $current + 1);
                                
                                // Adjust start and end to show 3 pages if possible
                                if ($end - $start < 2) {
                                    if ($start > 1) {
                                        $start = max(1, $end - 2);
                                    } elseif ($end < $last) {
                                        $end = min($last, $start + 2);
                                    }
                                }
                                
                                // Always show page 1
                                if ($start > 1) {
                                    echo '<li class="page-item"><a class="page-link" href="' . $reviews->url(1) . '">1</a></li>';
                                    if ($start > 2) {
                                        echo '<li class="page-item disabled ellipsis"><span class="page-link">...</span></li>';
                                    }
                                }
                                
                                // Show page numbers
                                for ($page = $start; $page <= $end; $page++) {
                                    if ($page == $current) {
                                        echo '<li class="page-item active"><span class="page-link">' . $page . '</span></li>';
                                    } else {
                                        echo '<li class="page-item"><a class="page-link" href="' . $reviews->url($page) . '">' . $page . '</a></li>';
                                    }
                                }
                                
                                // Always show last page if needed
                                if ($end < $last) {
                                    if ($end < $last - 1) {
                                        echo '<li class="page-item disabled ellipsis"><span class="page-link">...</span></li>';
                                    }
                                    echo '<li class="page-item"><a class="page-link" href="' . $reviews->url($last) . '">' . $last . '</a></li>';
                                }
                            @endphp
                            
                            {{-- Next Page Link --}}
                            @if ($reviews->hasMorePages())
                                <li class="page-item">
                                    <a class="page-link" href="{{ $reviews->nextPageUrl() }}" aria-label="Next">
                                        <i class="fas fa-chevron-right"></i>
                                    </a>
                                </li>
                            @else
                                <li class="page-item disabled">
                                    <span class="page-link" aria-hidden="true">
                                        <i class="fas fa-chevron-right"></i>
                                    </span>
                                </li>
                            @endif
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

<!-- Image Modal -->
<div class="modal fade" id="imageModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Preview Media</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <img id="modalImage" src="" class="img-fluid rounded" alt="Preview">
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Load review stats dengan error handling
    function loadReviewStats() {
        // Show loading state
        document.querySelectorAll('.pulse').forEach(el => {
            el.classList.add('pulse');
        });

        fetch('{{ route("admin.reviews.stats") }}')
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                // Update stats
                document.getElementById('totalReviews').textContent = data.total_reviews;
                document.getElementById('avgRating').textContent = data.avg_rating;
                document.getElementById('todayReviews').textContent = data.today_reviews;
                
                // Remove loading animation
                document.querySelectorAll('.pulse').forEach(el => {
                    el.classList.remove('pulse');
                });
            })
            .catch(error => {
                console.error('Error loading review stats:', error);
                // Tetap tampilkan data dari PHP sebagai fallback
                document.querySelectorAll('.pulse').forEach(el => {
                    el.classList.remove('pulse');
                });
            });
    }

    // Show image in modal
    function showImage(src) {
        document.getElementById('modalImage').src = src;
        new bootstrap.Modal(document.getElementById('imageModal')).show();
    }

    // Show all media in a gallery view
    function showMediaGallery(reviewId) {
        // In a real implementation, this would open a gallery with all images
        // For now, we'll just open the review modal
        const modal = new bootstrap.Modal(document.getElementById('reviewModal' + reviewId));
        modal.show();
    }

    // Bulk selection
    function toggleSelectAll() {
        const checkboxes = document.querySelectorAll('.review-checkbox');
        const selectAll = document.getElementById('selectAll');
        
        checkboxes.forEach(checkbox => {
            checkbox.checked = selectAll.checked;
        });
    }

    // Bulk delete
    function bulkDelete() {
        const selectedIds = Array.from(document.querySelectorAll('.review-checkbox:checked'))
            .map(checkbox => checkbox.value);

        if (selectedIds.length === 0) {
            alert('Pilih setidaknya satu ulasan untuk dihapus.');
            return;
        }

        if (confirm(`Apakah Anda yakin ingin menghapus ${selectedIds.length} ulasan? Tindakan ini tidak dapat dibatalkan.`)) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '{{ route("admin.reviews.bulk-action") }}';
            
            const csrfToken = document.createElement('input');
            csrfToken.type = 'hidden';
            csrfToken.name = '_token';
            csrfToken.value = '{{ csrf_token() }}';
            form.appendChild(csrfToken);

            const actionInput = document.createElement('input');
            actionInput.type = 'hidden';
            actionInput.name = 'action';
            actionInput.value = 'delete';
            form.appendChild(actionInput);

            selectedIds.forEach(id => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'selected_ids[]';
                input.value = id;
                form.appendChild(input);
            });

            document.body.appendChild(form);
            form.submit();
        }
    }

    // Load stats on page load
    document.addEventListener('DOMContentLoaded', function() {
        loadReviewStats();
        
        // Auto refresh stats every 30 seconds
        setInterval(loadReviewStats, 30000);
        
        // Smooth scroll to top on pagination click
        const paginationLinks = document.querySelectorAll('.pagination-custom a.page-link');
        paginationLinks.forEach(link => {
            link.addEventListener('click', function() {
                setTimeout(() => {
                    window.scrollTo({
                        top: 0,
                        behavior: 'smooth'
                    });
                }, 100);
            });
        });
    });
</script>
@endsection