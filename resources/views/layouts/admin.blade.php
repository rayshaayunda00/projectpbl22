<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - PICRAFT</title>
    
    <!-- CSS Libraries -->
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
     
<style>
    :root {
        --sidebar-bg: #800020;
        --sidebar-hover: #9a2a45;
        --primary-color: #800020;
        --secondary-color: #d4af37;
        --sidebar-width: 250px;
        --sidebar-collapsed: 70px;
    }
    
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #f8f9fa;
        overflow-x: hidden;
    }
    
    /* Sidebar Styles */
    .sidebar {
        background-color: var(--sidebar-bg);
        color: white;
        height: 100vh;
        position: fixed;
        padding: 0;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        z-index: 1000;
        width: var(--sidebar-width);
        transition: width 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        overflow-x: hidden;
        overflow-y: auto;
    }
    
    .sidebar.collapsed {
        width: var(--sidebar-collapsed);
    }
    
    .sidebar-header {
        padding: 1.2rem 1rem;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        display: flex;
        justify-content: space-between;
        align-items: center;
        height: 70px;
        position: sticky;
        top: 0;
        background-color: var(--sidebar-bg);
        z-index: 1002;
    }
    
    .sidebar-brand {
        font-weight: 700;
        font-size: 1.4rem;
        color: white;
        text-decoration: none;
        display: flex;
        align-items: center;
        white-space: nowrap;
        transition: opacity 0.2s ease;
    }
    
    .logo-container {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background-color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 10px;
        overflow: hidden;
        box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        transition: opacity 0.2s ease;
        flex-shrink: 0;
    }
    
    .logo-container img {
        width: 32px;
        height: 32px;
        object-fit: contain;
    }
    
    .sidebar.collapsed .logo-container {
        opacity: 0;
        width: 0;
        margin-right: 0;
    }
    
    .brand-text {
        opacity: 1;
        transition: opacity 0.2s ease;
        color: white;
        font-weight: 600;
        white-space: nowrap;
    }
    
    .sidebar.collapsed .brand-text {
        opacity: 0;
        width: 0;
    }
    
    .toggle-btn {
        background: none;
        border: none;
        color: white;
        font-size: 1.5rem;
        cursor: pointer;
        padding: 8px;
        border-radius: 6px;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: rgba(255, 255, 255, 0.2);
        transition: all 0.3s ease;
        flex-shrink: 0;
    }
    
    .toggle-btn:hover {
        background-color: rgba(255, 255, 255, 0.3);
    }
    
    .sidebar.collapsed .toggle-btn {
        margin: 0 auto;
        background-color: rgba(255, 255, 255, 0.25);
    }
    
    .sidebar-nav {
        padding: 1rem 0;
        margin-top: 10px;
    }
    
    .nav-item {
        margin-bottom: 0.3rem;
    }
    
    .nav-link {
        color: rgba(255, 255, 255, 0.9);
        padding: 0.9rem 1.5rem;
        border-left: 3px solid transparent;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        white-space: nowrap;
        cursor: pointer;
        text-decoration: none;
        position: relative;
    }
    
    .nav-link:hover, .nav-link.active {
        background-color: var(--sidebar-hover);
        color: white;
        border-left: 3px solid var(--secondary-color);
    }
    
    .nav-link i {
        width: 24px;
        margin-right: 15px;
        min-width: 24px;
        text-align: center;
        font-size: 1.2rem;
        flex-shrink: 0;
        transition: margin 0.2s ease;
    }
    
    .sidebar.collapsed .nav-link i {
        margin-right: 0;
    }
    
    .link-text {
        opacity: 1;
        transition: opacity 0.15s ease;
        white-space: nowrap;
    }
    
    .sidebar.collapsed .link-text {
        opacity: 0;
        width: 0;
        height: 0;
        overflow: hidden;
    }
    
    .logout-link {
        color: rgba(255, 255, 255, 0.9);
        padding: 0.9rem 1.5rem;
        border-left: 3px solid transparent;
        transition: all 0.2s ease;
        cursor: pointer;
        margin-top: 1rem;
        display: flex;
        align-items: center;
        white-space: nowrap;
        text-decoration: none;
    }
    
    .logout-link:hover {
        background-color: rgba(180, 30, 50, 0.8);
        color: white;
        border-left: 3px solid #ff4757;
    }
    
    .logout-link i {
        width: 24px;
        margin-right: 15px;
        min-width: 24px;
        text-align: center;
        font-size: 1.2rem;
        flex-shrink: 0;
        transition: margin 0.2s ease;
    }
    
    .sidebar.collapsed .logout-link i {
        margin-right: 0;
    }
    
    .logout-text {
        opacity: 1;
        transition: opacity 0.15s ease;
        white-space: nowrap;
    }
    
    .sidebar.collapsed .logout-text {
        opacity: 0;
        width: 0;
        height: 0;
        overflow: hidden;
    }
    
    /* Main Content Styles - FIXED */
    .main-content {
        margin-left: var(--sidebar-width);
        padding: 20px;
        width: calc(100% - var(--sidebar-width));
        transition: margin-left 0.3s cubic-bezier(0.4, 0, 0.2, 1), width 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        min-height: 100vh;
        background-color: #f8f9fa;
    }
    
    .main-content.expanded {
        margin-left: var(--sidebar-collapsed);
        width: calc(100% - var(--sidebar-collapsed));
    }
    
    /* IMPORTANT: Force Bootstrap styles to work in main content */
    .main-content .btn {
        display: inline-block !important;
        font-weight: 400 !important;
        line-height: 1.5 !important;
        text-align: center !important;
        text-decoration: none !important;
        vertical-align: middle !important;
        cursor: pointer !important;
        border: 1px solid transparent !important;
        padding: 0.375rem 0.75rem !important;
        font-size: 1rem !important;
        border-radius: 0.375rem !important;
        transition: all 0.15s ease-in-out !important;
    }
    
    .main-content .btn-primary {
        color: #fff !important;
        background-color: #0d6efd !important;
        border-color: #0d6efd !important;
    }
    
    .main-content .btn-success {
        color: #fff !important;
        background-color: #198754 !important;
        border-color: #198754 !important;
    }
    
    .main-content .btn-danger {
        color: #fff !important;
        background-color: #dc3545 !important;
        border-color: #dc3545 !important;
    }
    
    .main-content .btn-warning {
        color: #000 !important;
        background-color: #ffc107 !important;
        border-color: #ffc107 !important;
    }
    
    .main-content .btn-outline-primary {
        color: #0d6efd !important;
        border-color: #0d6efd !important;
        background-color: transparent !important;
    }
    
    .main-content .btn-outline-danger {
        color: #dc3545 !important;
        border-color: #dc3545 !important;
        background-color: transparent !important;
    }
    
    .main-content .btn-outline-secondary {
        color: #6c757d !important;
        border-color: #6c757d !important;
        background-color: transparent !important;
    }
    
    .main-content .badge {
        display: inline-block !important;
        padding: 0.35em 0.65em !important;
        font-size: 0.75em !important;
        font-weight: 700 !important;
        line-height: 1 !important;
        text-align: center !important;
        white-space: nowrap !important;
        vertical-align: baseline !important;
        border-radius: 0.375rem !important;
    }
    
    .main-content .bg-primary { background-color: #0d6efd !important; }
    .main-content .bg-success { background-color: #198754 !important; }
    .main-content .bg-danger { background-color: #dc3545 !important; }
    .main-content .bg-warning { background-color: #ffc107 !important; }
    .main-content .bg-info { background-color: #0dcaf0 !important; }
    
    .main-content .text-primary { color: #0d6efd !important; }
    .main-content .text-success { color: #198754 !important; }
    .main-content .text-danger { color: #dc3545 !important; }
    .main-content .text-warning { color: #ffc107 !important; }
    .main-content .text-info { color: #0dcaf0 !important; }
    .main-content .text-muted { color: #6c757d !important; }
    .main-content .text-dark { color: #212529 !important; }
    .main-content .text-white { color: #fff !important; }
    
    .main-content .card {
        background-color: #fff !important;
        border: 1px solid rgba(0, 0, 0, 0.125) !important;
        border-radius: 0.375rem !important;
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075) !important;
    }
    
    .main-content .alert {
        border: 1px solid transparent !important;
        border-radius: 0.375rem !important;
        padding: 1rem !important;
        margin-bottom: 1rem !important;
    }
    
    .main-content .alert-success {
        color: #0f5132 !important;
        background-color: #d1e7dd !important;
        border-color: #badbcc !important;
    }
    
    .main-content .alert-danger {
        color: #842029 !important;
        background-color: #f8d7da !important;
        border-color: #f5c2c7 !important;
    }
    
    .main-content .alert-info {
        color: #055160 !important;
        background-color: #cff4fc !important;
        border-color: #b6effb !important;
    }
    
    .main-content .table {
        width: 100% !important;
        margin-bottom: 1rem !important;
        color: #212529 !important;
        border-collapse: collapse !important;
    }
    
    .main-content .table th,
    .main-content .table td {
        padding: 0.75rem !important;
        vertical-align: top !important;
        border-top: 1px solid #dee2e6 !important;
    }
    
    .main-content .table thead th {
        vertical-align: bottom !important;
        border-bottom: 2px solid #dee2e6 !important;
    }
    
    /* Top Bar Styles */
    .top-bar {
        background-color: white;
        padding: 1rem 1.5rem;
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        margin-bottom: 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .user-profile {
        display: flex;
        align-items: center;
    }
    
    .avatar {
        width: 45px;
        height: 45px;
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: bold;
        font-size: 1.2rem;
        flex-shrink: 0;
    }
    
    .welcome-card {
        background: linear-gradient(120deg, var(--primary-color), #a53d56);
        color: white;
        border-radius: 12px;
        border: none;
        box-shadow: 0 10px 20px rgba(128, 0, 32, 0.3);
    }
    
    .content-card {
        background-color: white;
        border-radius: 12px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        border: none;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
    }
    
    .badge-premium {
        background: linear-gradient(45deg, var(--primary-color), var(--sidebar-hover));
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-weight: 600;
        box-shadow: 0 4px 6px rgba(128, 0, 32, 0.2);
    }
    
    /* Custom colors */
    .text-primary-custom {
        color: var(--primary-color) !important;
    }
    
    .text-success-custom {
        color: #28a745 !important;
    }
    
    .text-info-custom {
        color: #17a2b8 !important;
    }
    
    /* Smooth transitions */
    * {
        transition: color 0.2s ease, background-color 0.2s ease, border-color 0.2s ease;
    }
    
    /* Toggle button yang selalu terlihat di sidebar tertutup */
    .sidebar.collapsed .sidebar-header {
        display: flex;
        justify-content: center;
        padding: 1rem 0.5rem;
    }
    
    .sidebar.collapsed .toggle-btn {
        margin: 0;
        font-size: 1.8rem;
        width: 45px;
        height: 45px;
    }
    
    /* Mobile Toggle Button */
    .mobile-toggle-btn {
        background: none;
        border: none;
        color: var(--primary-color);
        font-size: 1.5rem;
        cursor: pointer;
        padding: 8px 12px;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: rgba(128, 0, 32, 0.1);
        transition: all 0.3s ease;
        margin-right: 15px;
    }
    
    .mobile-toggle-btn:hover {
        background-color: rgba(128, 0, 32, 0.2);
    }
    
    /* Chart Styles */
    .chart-container {
        position: relative;
        height: 300px;
        width: 100%;
        min-height: 300px;
    }
    .chart-container-pie {
        position: relative;
        height: 250px;
        width: 100%;
        min-height: 250px;
    }
    #revenueChart, #paymentMethodChart {
        width: 100% !important;
        height: 100% !important;
    }
    
    /* ========== RESPONSIVE MOBILE STYLES ========== */
    
    /* ========== TABLET (max-width: 991px) ========== */
    @media (max-width: 991px) {
        /* Sidebar adjustment for tablet */
        .sidebar {
            width: var(--sidebar-collapsed);
            transform: translateX(-100%);
        }
        
        .sidebar.mobile-expanded {
            width: var(--sidebar-width);
            transform: translateX(0);
            z-index: 1001;
        }
        
        /* Brand and link text hidden by default on mobile */
        .brand-text, .link-text, .logout-text {
            opacity: 0;
            width: 0;
            height: 0;
            overflow: hidden;
        }
        
        .logo-container {
            opacity: 0;
            width: 0;
            margin-right: 0;
        }
        
        /* Show brand and link text when sidebar expanded */
        .sidebar.mobile-expanded .brand-text,
        .sidebar.mobile-expanded .link-text,
        .sidebar.mobile-expanded .logout-text {
            opacity: 1;
            width: auto;
            height: auto;
            overflow: visible;
        }
        
        .sidebar.mobile-expanded .logo-container {
            opacity: 1;
            width: 40px;
            margin-right: 10px;
        }
        
        /* Main content full width on tablet */
        .main-content {
            margin-left: 0 !important;
            width: 100% !important;
            padding: 15px;
        }
        
        .main-content.mobile-expanded {
            margin-left: 0 !important;
            width: 100% !important;
        }
        
        /* Mobile overlay for sidebar */
        .mobile-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 999;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .mobile-overlay.active {
            display: block;
            opacity: 1;
        }
        
        /* Adjust icon spacing */
        .nav-link i,
        .logout-link i {
            margin-right: 0;
        }
        
        .sidebar.mobile-expanded .nav-link i,
        .sidebar.mobile-expanded .logout-link i {
            margin-right: 15px;
        }
        
        /* Show mobile toggle button */
        .mobile-toggle-btn {
            display: flex !important;
        }
        
        /* Tablet specific sidebar header */
        .sidebar-header {
            padding: 1rem 0.8rem;
            height: 65px;
        }
        
        /* Tablet top bar adjustments */
        .top-bar {
            padding: 0.9rem 1.2rem;
            margin-bottom: 1.2rem;
        }
        
        /* Tablet card adjustments */
        .content-card {
            padding: 1.2rem;
            margin-bottom: 1.2rem;
        }
        
        /* Tablet chart adjustments */
        .chart-container {
            height: 250px;
            min-height: 250px;
        }
        
        .chart-container-pie {
            height: 200px;
            min-height: 200px;
        }
    }
    
    /* ========== MOBILE (max-width: 767px) ========== */
    @media (max-width: 767px) {
        html {
            font-size: 14px;
        }
        
        /* Main content padding reduced */
        .main-content {
            padding: 12px !important;
        }
        
        /* Top bar mobile optimization */
        .top-bar {
            flex-direction: column;
            align-items: flex-start;
            gap: 12px;
            padding: 0.8rem 1rem;
            margin-bottom: 1rem;
        }
        
        .mobile-toggle-btn {
            align-self: flex-start;
            margin-bottom: 8px;
        }
        
        .user-profile {
            width: 100%;
            justify-content: space-between;
        }
        
        /* Card adjustments for mobile */
        .content-card {
            padding: 1rem;
            margin-bottom: 1rem;
            border-radius: 10px;
        }
        
        /* Table responsiveness for mobile */
        .main-content .table {
            display: block;
            overflow-x: auto;
        }
        
        .main-content .table th,
        .main-content .table td {
            padding: 0.6rem !important;
            font-size: 0.9rem;
        }
        
        /* Alert adjustments for mobile */
        .main-content .alert {
            padding: 0.8rem !important;
            font-size: 0.9rem;
        }
        
        /* Button adjustments for mobile */
        .main-content .btn {
            padding: 0.3rem 0.6rem !important;
            font-size: 0.9rem !important;
        }
        
        /* Chart adjustments for mobile */
        .chart-container {
            height: 220px;
            min-height: 220px;
        }
        
        .chart-container-pie {
            height: 180px;
            min-height: 180px;
        }
        
        /* Avatar size adjustment */
        .avatar {
            width: 40px;
            height: 40px;
            font-size: 1rem;
        }
        
        /* Badge premium adjustment */
        .badge-premium {
            padding: 0.4rem 0.8rem;
            font-size: 0.85rem;
        }
    }
    
    /* ========== SMALL MOBILE (max-width: 575px) ========== */
    @media (max-width: 575px) {
        html {
            font-size: 13px;
        }
        
        /* Main content padding further reduced */
        .main-content {
            padding: 10px !important;
        }
        
        /* Sidebar mobile width adjustment */
        .sidebar.mobile-expanded {
            width: 220px;
        }
        
        /* Top bar adjustments */
        .top-bar {
            padding: 0.7rem 0.9rem;
            margin-bottom: 0.9rem;
            border-radius: 8px;
        }
        
        /* Card adjustments */
        .content-card {
            padding: 0.9rem;
            margin-bottom: 0.9rem;
            border-radius: 8px;
        }
        
        /* Table adjustments */
        .main-content .table th,
        .main-content .table td {
            padding: 0.5rem !important;
            font-size: 0.85rem;
        }
        
        /* Button adjustments */
        .main-content .btn {
            padding: 0.25rem 0.5rem !important;
            font-size: 0.85rem !important;
            border-radius: 0.3rem !important;
        }
        
        /* Chart adjustments */
        .chart-container {
            height: 200px;
            min-height: 200px;
        }
        
        .chart-container-pie {
            height: 160px;
            min-height: 160px;
        }
        
        /* Nav link adjustments */
        .nav-link {
            padding: 0.8rem 1rem;
        }
        
        .sidebar.mobile-expanded .nav-link {
            padding: 0.8rem 1.2rem;
        }
        
        /* Logout link adjustments */
        .logout-link {
            padding: 0.8rem 1rem;
        }
        
        .sidebar.mobile-expanded .logout-link {
            padding: 0.8rem 1.2rem;
        }
        
        /* Mobile toggle button adjustments */
        .mobile-toggle-btn {
            padding: 6px 10px;
            font-size: 1.3rem;
        }
    }
    
    /* ========== EXTRA SMALL MOBILE (max-width: 480px) ========== */
    @media (max-width: 480px) {
        html {
            font-size: 12px;
        }
        
        /* Sidebar adjustments */
        .sidebar.mobile-expanded {
            width: 200px;
        }
        
        .sidebar-header {
            height: 60px;
            padding: 0.8rem 0.7rem;
        }
        
        .toggle-btn {
            width: 35px;
            height: 35px;
            font-size: 1.3rem;
        }
        
        /* Nav icon adjustments */
        .nav-link i {
            width: 20px;
            font-size: 1rem;
        }
        
        .sidebar.mobile-expanded .nav-link i {
            width: 24px;
            font-size: 1.2rem;
        }
        
        /* Main content adjustments */
        .main-content {
            padding: 8px !important;
        }
        
        /* Welcome card adjustments */
        .welcome-card {
            padding: 1rem !important;
        }
        
        .welcome-card h4 {
            font-size: 1.1rem !important;
        }
        
        .welcome-card p {
            font-size: 0.9rem !important;
        }
        
        /* Avatar adjustments */
        .avatar {
            width: 35px;
            height: 35px;
            font-size: 0.9rem;
        }
        
        /* Chart final adjustments */
        .chart-container {
            height: 180px;
            min-height: 180px;
        }
        
        .chart-container-pie {
            height: 150px;
            min-height: 150px;
        }
        
        /* Alert final adjustments */
        .main-content .alert {
            padding: 0.7rem !important;
            font-size: 0.85rem !important;
        }
    }
    
    /* Desktop - sembunyikan mobile toggle button */
    @media (min-width: 992px) {
        .mobile-toggle-btn {
            display: none !important;
        }
        
        .mobile-overlay {
            display: none !important;
        }
    }
    
    /* Desktop - Mobile expanded state fix */
    @media (min-width: 992px) {
        .sidebar.mobile-expanded {
            width: var(--sidebar-width) !important;
            transform: translateX(0) !important;
        }
        
        .sidebar.mobile-expanded .brand-text,
        .sidebar.mobile-expanded .link-text,
        .sidebar.mobile-expanded .logout-text {
            opacity: 1 !important;
            width: auto !important;
            height: auto !important;
            overflow: visible !important;
        }
        
        .sidebar.mobile-expanded .logo-container {
            opacity: 1 !important;
            width: 40px !important;
            margin-right: 10px !important;
        }
    }

    /* Menghilangkan flash saat load */
    .sidebar, .main-content {
        visibility: visible;
    }
</style>
    
    <!-- Additional Styles from Child Views -->
    @yield('styles')
</head>
<body>
    <!-- Mobile Overlay -->
    <div class="mobile-overlay" id="mobileOverlay"></div>

    <div class="container-fluid p-0">
        <div class="row g-0">
            <!-- Sidebar -->
            <div class="col-md-2 sidebar" id="sidebar">
                <div class="sidebar-header">
                    <a href="#" class="sidebar-brand">
                        <div class="logo-container">
                            <img src="{{ asset('storage/images/image.png') }}" 
                                 alt="PICRAFT Logo" 
                                 width="40" height="40" class="rounded-circle">
                        </div>
                        <span class="brand-text">PYCRAFT</span>
                    </a>
                    <button class="toggle-btn" id="sidebarToggle">
                        <i class="bi bi-list"></i>
                    </button>
                </div>
                
                <div class="sidebar-nav">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a href="{{ route('admin.dashboard') }}" class="nav-link" data-page="dashboard">
                                <i class="bi bi-speedometer2"></i> <span class="link-text">Dashboard</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.customers.index') }}" class="nav-link" data-page="customers">
                                <i class="bi bi-people"></i> <span class="link-text">Customer</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.chats.index') }}" class="nav-link" data-page="chats">
                                <i class="bi bi-chat-dots"></i> <span class="link-text">Chat Customer</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.reviews.index') }}" class="nav-link" data-page="reviews">
                                <i class="bi bi-star"></i> <span class="link-text">Rating dan Ulasan</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.products.manage') }}" class="nav-link" data-page="products">
                                <i class="bi bi-box-seam"></i> <span class="link-text">Kelola Produk</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.orders.index') }}" class="nav-link" data-page="orders">
                                <i class="bi bi-cart-check"></i> <span class="link-text">Kelola Pesanan</span>
                            </a>
                        </li>
                        <!-- Ini yang benar -->
<a href="{{ route('admin.laporan-keuangan.dashboard') }}" class="nav-link active" data-page="reports">
    <i class="bi bi-graph-up"></i> <span class="link-text">Kelola Keuangan</span>
</a>

                        </li>
                    </ul>
                    
                    <!-- Logout Button -->
                    <div class="logout-link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="bi bi-box-arrow-right"></i> <span class="logout-text">Log Out</span>
                    </div>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-10 main-content" id="mainContent">
                <!-- Top Bar -->
                <div class="top-bar">
                    <div class="d-flex align-items-center">
                        <!-- Mobile Toggle Button -->
                        <button class="mobile-toggle-btn" id="mobileToggle">
                            <i class="bi bi-list"></i>
                        </button>
                        <div>
                            <h4 class="mb-0 d-inline-block">@yield('title', 'Dashboard')</h4>
                            <small class="text-muted d-block mt-1">Poppy Suhaimi Craft Information System</small>
                        </div>
                    </div>
                    <div class="user-profile">
                        <span class="badge-premium me-3">Admin Panel</span>
                        <div class="avatar me-2">
                            {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                        </div>
                        <span>{{ Auth::user()->name ?? 'Guest' }}</span>
                    </div>
                </div>
                
                <!-- Alert Messages -->
                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                <!-- Content Area -->
                @yield('content')
            </div>
        </div>
    </div>

    <!-- JavaScript Libraries -->
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    
    <!-- Additional Scripts from Child Views -->
    @yield('scripts')
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('mainContent');
            const sidebarToggle = document.getElementById('sidebarToggle');
            const mobileToggle = document.getElementById('mobileToggle');
            const mobileOverlay = document.getElementById('mobileOverlay');
            const navLinks = document.querySelectorAll('.nav-link');
            
            // Check if we're on mobile
            const isMobile = window.matchMedia('(max-width: 768px)').matches;
            
            // Set sidebar default state to open
            if (!isMobile) {
                // Desktop: Pastikan sidebar terbuka secara default
                sidebar.classList.remove('collapsed');
                mainContent.classList.remove('expanded');
                localStorage.setItem('sidebarCollapsed', 'false');
            } else {
                // Mobile: Pastikan sidebar tertutup secara default
                sidebar.classList.remove('mobile-expanded');
                mainContent.classList.remove('mobile-expanded');
            }
            
            // Fungsi untuk toggle sidebar
            function toggleSidebar() {
                if (isMobile) {
                    // Mobile behavior
                    const isExpanded = sidebar.classList.contains('mobile-expanded');
                    if (isExpanded) {
                        closeMobileSidebar();
                    } else {
                        openMobileSidebar();
                    }
                } else {
                    // Desktop behavior
                    const isCollapsed = sidebar.classList.contains('collapsed');
                    if (isCollapsed) {
                        openDesktopSidebar();
                    } else {
                        closeDesktopSidebar();
                    }
                }
            }
            
            // Fungsi untuk membuka sidebar di mobile
            function openMobileSidebar() {
                sidebar.classList.add('mobile-expanded');
                mainContent.classList.add('mobile-expanded');
                mobileOverlay.classList.add('active');
                document.body.style.overflow = 'hidden';
            }
            
            // Fungsi untuk menutup sidebar di mobile
            function closeMobileSidebar() {
                sidebar.classList.remove('mobile-expanded');
                mainContent.classList.remove('mobile-expanded');
                mobileOverlay.classList.remove('active');
                document.body.style.overflow = '';
            }
            
            // Fungsi untuk membuka sidebar di desktop
            function openDesktopSidebar() {
                sidebar.classList.remove('collapsed');
                mainContent.classList.remove('expanded');
                localStorage.setItem('sidebarCollapsed', 'false');
            }
            
            // Fungsi untuk menutup sidebar di desktop
            function closeDesktopSidebar() {
                sidebar.classList.add('collapsed');
                mainContent.classList.add('expanded');
                localStorage.setItem('sidebarCollapsed', 'true');
            }
            
            // Fungsi untuk menentukan halaman aktif berdasarkan URL
            function setActivePage() {
                const currentPath = window.location.pathname;
                
                // Hapus kelas active dari semua link
                navLinks.forEach(link => {
                    link.classList.remove('active');
                });
                
                // Tentukan halaman aktif berdasarkan URL
                let activePage = 'dashboard';
                
                if (currentPath.includes('customers')) {
                    activePage = 'customers';
                } else if (currentPath.includes('chats')) {
                    activePage = 'chats';
                } else if (currentPath.includes('reviews')) {
                    activePage = 'reviews';
                } else if (currentPath.includes('products')) {
                    activePage = 'products';
                } else if (currentPath.includes('orders')) {
                    activePage = 'orders';
                } else if (currentPath.includes('laporan-keuangan')) {
                    activePage = 'reports';
                }
                
                // Temukan dan aktifkan link yang sesuai
                const activeLink = document.querySelector(`.nav-link[data-page="${activePage}"]`);
                if (activeLink) {
                    setTimeout(() => {
                        activeLink.classList.add('active');
                    }, 10);
                    
                    localStorage.setItem('activeNavItem', activePage);
                }
            }
            
            // Panggil fungsi untuk mengatur halaman aktif
            setActivePage();
            
            // Tambahkan event listener untuk setiap link di sidebar
            navLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    // Untuk link yang belum ada href-nya, prevent default
                    if (this.getAttribute('href') === '#') {
                        e.preventDefault();
                    }
                    
                    // Hapus kelas active dari semua link
                    navLinks.forEach(link => {
                        link.classList.remove('active');
                    });
                    
                    // Tambahkan kelas active ke link yang diklik
                    this.classList.add('active');
                    
                    // Simpan status aktif di localStorage
                    localStorage.setItem('activeNavItem', this.getAttribute('data-page'));
                    
                    // Di mobile, tutup sidebar setelah mengklik link
                    if (isMobile) {
                        closeMobileSidebar();
                    }
                });
            });
            
            // Toggle sidebar dengan sidebar toggle button
            sidebarToggle.addEventListener('click', function(e) {
                e.stopPropagation();
                toggleSidebar();
            });
            
            // Toggle sidebar dengan mobile toggle button
            mobileToggle.addEventListener('click', function(e) {
                e.stopPropagation();
                toggleSidebar();
            });
            
            // Close sidebar when clicking on overlay
            mobileOverlay.addEventListener('click', function() {
                closeMobileSidebar();
            });
            
            // Close sidebar when clicking outside on mobile
            document.addEventListener('click', function(e) {
                if (isMobile && sidebar.classList.contains('mobile-expanded')) {
                    if (!sidebar.contains(e.target) && !mobileToggle.contains(e.target)) {
                        closeMobileSidebar();
                    }
                }
            });
            
            // Handle window resize
            window.addEventListener('resize', function() {
                const isMobileNow = window.matchMedia('(max-width: 768px)').matches;
                
                if (isMobileNow && !isMobile) {
                    closeMobileSidebar();
                } else if (!isMobileNow && isMobile) {
                    closeMobileSidebar();
                }
            });
            
            // Load sidebar state from localStorage
            if (!isMobile) {
                const sidebarCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
                if (sidebarCollapsed) {
                    closeDesktopSidebar();
                } else {
                    openDesktopSidebar();
                }
            }
            
            // Load active nav item from localStorage
            const activeNavItem = localStorage.getItem('activeNavItem');
            if (activeNavItem) {
                const activeLink = document.querySelector(`.nav-link[data-page="${activeNavItem}"]`);
                if (activeLink) {
                    navLinks.forEach(link => link.classList.remove('active'));
                    setTimeout(() => {
                        activeLink.classList.add('active');
                    }, 10);
                }
            }
            
            // Mencegah flash saat load
            document.body.style.visibility = 'visible';
        });
    </script>
</body>
</html>