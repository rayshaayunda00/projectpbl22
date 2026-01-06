<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Poppy Suhaimi Craft - Handmade Premium</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --maroon: #8B0000;
            --maroon-light: #A52A2A;
            --maroon-dark: #800020;
            --cream: #FFF5E1;
            --gold: #D4AF37;
            --dark: #3D0000;
            --gray-light: #f8f9fa;
            --gray-medium: #6c757d;
        }
        
        body { 
            font-family: 'Poppins', sans-serif;
            color: var(--dark);
            background-color: #fff;
            overflow-x: hidden;
            position: relative;
            font-size: 0.9rem;
        }
        
        /* Navbar Minimalis Modern - Mobile Optimized */
        .navbar {
            padding: 6px 0;
            transition: all 0.3s ease;
            background-color: rgba(255, 255, 255, 0.98) !important;
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(139, 0, 0, 0.08);
        }
        
        .navbar.scrolled {
            padding: 4px 0;
            box-shadow: 0 2px 20px rgba(139, 0, 0, 0.08);
        }
        
        /* Logo dan Brand di Tengah untuk Desktop */
        .navbar-brand {
            font-weight: 600;
            font-size: 1rem;
            display: flex;
            align-items: center;
        }
        
        .navbar-brand span.poppy {
            color: var(--maroon);
        }
        
        .navbar-brand span.craft {
            color: #000;
            font-weight: 400;
        }
        
        .navbar-brand img {
            transition: transform 0.3s ease;
            width: 28px;
            height: 28px;
        }
        
        .navbar-brand:hover img {
            transform: scale(1.05);
        }
        
        /* Mobile Toggler di Kiri */
        .navbar-toggler {
            border: none;
            padding: 4px 6px;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            order: -1;
            margin-right: auto;
            z-index: 1000;
        }
        
        .navbar-toggler:focus {
            box-shadow: none;
            outline: none;
        }
        
        .navbar-toggler-icon {
            width: 16px;
            height: 12px;
            position: relative;
            background: none !important;
        }
        
        .navbar-toggler-icon::before,
        .navbar-toggler-icon::after {
            content: '';
            position: absolute;
            left: 0;
            width: 100%;
            height: 2px;
            background-color: var(--maroon);
            transition: all 0.3s ease;
            border-radius: 1px;
        }
        
        .navbar-toggler-icon::before {
            top: 0;
        }
        
        .navbar-toggler-icon::after {
            bottom: 0;
        }
        
        .navbar-toggler-icon span {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            left: 0;
            width: 100%;
            height: 2px;
            background-color: var(--maroon);
            transition: all 0.3s ease;
            border-radius: 1px;
        }
        
        .navbar-toggler[aria-expanded="true"] .navbar-toggler-icon::before {
            transform: rotate(45deg) translate(3px, 3px);
        }
        
        .navbar-toggler[aria-expanded="true"] .navbar-toggler-icon::after {
            transform: rotate(-45deg) translate(3px, -3px);
        }
        
        .navbar-toggler[aria-expanded="true"] .navbar-toggler-icon span {
            opacity: 0;
        }
        
        /* Icons di Kanan untuk Mobile */
        .nav-icons-mobile {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-left: auto;
            order: 1;
            z-index: 1000;
        }
        
        .nav-icon-mobile {
            color: var(--maroon);
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            transition: all 0.3s ease;
            border: 1px solid rgba(139, 0, 0, 0.1);
            background: rgba(139, 0, 0, 0.02);
            text-decoration: none;
        }
        
        .nav-icon-mobile:hover {
            background-color: rgba(139, 0, 0, 0.08);
            border-color: rgba(139, 0, 0, 0.3);
            transform: translateY(-1px);
        }
        
        .icon-badge {
            position: absolute;
            top: -2px;
            right: -2px;
            background: var(--maroon);
            color: white;
            border-radius: 50%;
            width: 14px;
            height: 14px;
            font-size: 0.6rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 500;
        }
        
        .icon-badge.double-digit {
            width: 16px;
            height: 16px;
            font-size: 0.55rem;
        }
        
        /* Menu Items Minimalis */
        .navbar-nav .nav-link {
            font-weight: 400;
            margin: 0 4px;
            color: var(--gray-medium) !important;
            transition: all 0.3s ease;
            font-size: 0.85rem;
            padding: 6px 10px;
            border-radius: 6px;
            position: relative;
        }
        
        .navbar-nav .nav-link:hover {
            color: var(--maroon) !important;
            background-color: rgba(139, 0, 0, 0.04);
        }
        
        .navbar-nav .nav-link.active {
            color: var(--maroon) !important;
            font-weight: 500;
            position: relative;
        }
        
        /* Garis bawah untuk desktop */
        @media (min-width: 992px) {
            .navbar-nav .nav-link.active::before {
                content: '';
                position: absolute;
                bottom: 0;
                left: 50%;
                transform: translateX(-50%);
                width: 18px;
                height: 2px;
                background-color: var(--maroon);
                border-radius: 2px;
            }
        }
        
        /* Icons untuk Desktop */
        .nav-icons-desktop {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-left: 8px;
        }
        
        .nav-icon-desktop {
            color: var(--maroon);
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            transition: all 0.3s ease;
            border: 1px solid rgba(139, 0, 0, 0.1);
            background: rgba(139, 0, 0, 0.02);
            text-decoration: none;
        }
        
        .nav-icon-desktop:hover {
            background-color: rgba(139, 0, 0, 0.08);
            border-color: rgba(139, 0, 0, 0.3);
            transform: translateY(-1px);
        }
        
        /* Tombol Minimalis Modern */
        .btn-auth-group {
            display: flex;
            gap: 6px;
            margin-left: 10px;
        }
        
        .btn-minimal {
            background: transparent;
            border: 1px solid rgba(139, 0, 0, 0.2);
            color: var(--maroon);
            font-weight: 400;
            padding: 5px 12px;
            transition: all 0.3s ease;
            font-size: 0.8rem;
            border-radius: 6px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        
        .btn-minimal:hover {
            background: rgba(139, 0, 0, 0.05);
            border-color: var(--maroon);
            transform: translateY(-1px);
            box-shadow: 0 2px 8px rgba(139, 0, 0, 0.1);
        }
        
        .btn-minimal-primary {
            background: var(--maroon);
            border: 1px solid var(--maroon);
            color: white;
            font-weight: 400;
            padding: 5px 12px;
            transition: all 0.3s ease;
            font-size: 0.8rem;
            border-radius: 6px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        
        .btn-minimal-primary:hover {
            background: var(--maroon-dark);
            border-color: var(--maroon-dark);
            transform: translateY(-1px);
            color: white;
            box-shadow: 0 2px 8px rgba(139, 0, 0, 0.2);
        }

        /* ========== DROPDOWN USER STYLES ========== */
        
        /* Dropdown User untuk Desktop */
        .user-dropdown-desktop {
            display: flex;
            align-items: center;
            margin-left: 10px;
        }
        
        .user-dropdown-desktop .dropdown-toggle {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 5px 10px;
            border-radius: 6px;
            transition: all 0.3s ease;
            font-size: 0.8rem;
            color: var(--maroon);
            text-decoration: none;
            border: 1px solid rgba(139, 0, 0, 0.1);
            background: rgba(139, 0, 0, 0.02);
        }
        
        .user-dropdown-desktop .dropdown-toggle:hover {
            background: rgba(139, 0, 0, 0.05);
            border-color: rgba(139, 0, 0, 0.3);
            transform: translateY(-1px);
        }
        
        .user-dropdown-desktop .dropdown-toggle::after {
            margin-left: 4px;
            border-top-color: var(--maroon);
        }
        
        .user-dropdown-desktop .dropdown-menu {
            border: 1px solid rgba(139, 0, 0, 0.1);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            margin-top: 8px;
            padding: 6px 0;
            min-width: 170px;
        }
        
        .user-dropdown-desktop .dropdown-item {
            padding: 6px 14px;
            font-size: 0.8rem;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s ease;
            color: var(--dark);
        }
        
        .user-dropdown-desktop .dropdown-item:hover {
            background-color: rgba(139, 0, 0, 0.05);
            color: var(--maroon);
        }
        
        .user-dropdown-desktop .dropdown-item i {
            width: 14px;
            text-align: center;
            color: var(--maroon);
        }
        
        .user-dropdown-desktop .dropdown-divider {
            margin: 4px 0;
            border-top-color: rgba(139, 0, 0, 0.1);
        }
        
        /* ========== MOBILE SIDEBAR STYLES ========== */
        
        /* Overlay untuk sidebar mobile */
        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1040;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }
        
        .sidebar-overlay.show {
            opacity: 1;
            visibility: visible;
        }
        
        /* Sidebar container */
        .sidebar-container {
            position: fixed;
            top: 0;
            left: -300px;
            width: 280px;
            height: 100%;
            background: white;
            z-index: 1050;
            transition: all 0.3s ease;
            box-shadow: 2px 0 15px rgba(0, 0, 0, 0.1);
            overflow-y: auto;
            padding: 0;
        }
        
        .sidebar-container.show {
            left: 0;
        }
        
        /* Sidebar header dengan logo */
        .sidebar-header {
    padding: 16px 18px 12px; /* DIPERBESAR */
    border-bottom: 1px solid rgba(139, 0, 0, 0.1);
    background: linear-gradient(135deg, rgba(139, 0, 0, 0.03) 0%, rgba(255, 255, 255, 1) 100%);
}
        
      .sidebar-brand {
    display: flex;
    align-items: center;
    gap: 10px; /* DIPERBESAR */
    text-decoration: none;
}

.sidebar-brand img {
    width: 36px; /* DIPERBESAR dari 32px */
    height: 36px; /* DIPERBESAR dari 32px */
    border-radius: 50%;
    object-fit: cover;
}
        
 .sidebar-brand-text {
    display: flex;
    flex-direction: column;
}

.sidebar-brand .poppy {
    color: var(--maroon);
    font-weight: 600;
    font-size: 0.95rem; /* DIPERBESAR dari 0.85rem */
    line-height: 1.2;
}
        .sidebar-brand .craft {
    color: #000;
    font-weight: 400;
    font-size: 0.8rem; /* DIPERBESAR dari 0.7rem */
    line-height: 1.2;
}
        
        /* Sidebar body */
        .sidebar-body {
            padding: 10px 0; /* Lebih kecil */
        }
        
        /* Sidebar navigation */
        .sidebar-nav {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .sidebar-nav-item {
            margin-bottom: 1px; /* Lebih kecil */
        }
        
        .sidebar-nav-link {
            display: flex;
            align-items: center;
            gap: 10px; /* Lebih kecil */
            padding: 9px 16px; /* Lebih kecil */
            color: var(--dark);
            text-decoration: none;
            transition: all 0.2s ease;
            font-size: 0.75rem; /* Lebih kecil */
            border-left: 3px solid transparent;
        }
        
        .sidebar-nav-link:hover {
            background: rgba(139, 0, 0, 0.05);
            color: var(--maroon);
            border-left-color: rgba(139, 0, 0, 0.3);
        }
        
        .sidebar-nav-link.active {
            background: rgba(139, 0, 0, 0.08);
            color: var(--maroon);
            font-weight: 500;
            border-left-color: var(--maroon);
        }
        
        .sidebar-nav-link i {
            width: 14px; /* Lebih kecil */
            text-align: center;
            font-size: 0.75rem; /* Lebih kecil */
        }
        
        /* Sidebar user info - DIKECILKAN DAN TIDAK DEMPET */
        .sidebar-user {
            padding: 14px 16px 10px; /* Lebih kecil */
            border-top: 1px solid rgba(139, 0, 0, 0.1);
            background: rgba(139, 0, 0, 0.02);
        }
        
        .sidebar-user-info {
            display: flex;
            align-items: center;
            gap: 10px; /* Lebih kecil */
            margin-bottom: 10px; /* Lebih kecil */
        }
        
        .sidebar-user-avatar {
            width: 32px; /* Lebih kecil */
            height: 32px;
            border-radius: 50%;
            background: var(--maroon);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 500;
            font-size: 0.85rem; /* Lebih kecil */
            flex-shrink: 0; /* Agar tidak mengecil */
        }
        
        .sidebar-user-details {
            flex: 1;
            min-width: 0; /* Untuk ellipsis */
        }
        
        .sidebar-user-name {
            font-weight: 500;
            color: var(--maroon);
            font-size: 0.72rem; /* Lebih kecil */
            margin-bottom: 2px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        .sidebar-user-email {
            font-size: 0.65rem; /* Lebih kecil */
            color: var(--gray-medium);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        /* Auth buttons di sidebar */
        .sidebar-auth-buttons {
            padding: 14px 16px 10px; /* Lebih kecil */
            border-top: 1px solid rgba(139, 0, 0, 0.1);
        }
        
        .sidebar-auth-buttons .btn-minimal,
        .sidebar-auth-buttons .btn-minimal-primary {
            width: 100%;
            padding: 7px 12px; /* Lebih kecil */
            margin-bottom: 6px; /* Lebih kecil */
            font-size: 0.75rem; /* Lebih kecil */
            justify-content: center;
        }
        
        .sidebar-auth-buttons .btn-minimal-primary {
            margin-bottom: 0;
        }
        
        /* Sidebar logout dan profil */
        .sidebar-actions {
            padding: 10px 16px 14px; /* Lebih kecil */
            border-top: 1px solid rgba(139, 0, 0, 0.1);
        }
        
        .sidebar-actions .sidebar-action-btn {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 8px; /* Lebih kecil */
            padding: 7px 12px; /* Lebih kecil */
            background: transparent;
            border: 1px solid rgba(139, 0, 0, 0.1);
            border-radius: 6px;
            color: var(--dark);
            font-size: 0.75rem; /* Lebih kecil */
            transition: all 0.2s ease;
            cursor: pointer;
            text-decoration: none;
            margin-bottom: 6px; /* Lebih kecil */
        }
        
        .sidebar-actions .sidebar-action-btn:last-child {
            margin-bottom: 0;
        }
        
        .sidebar-actions .sidebar-action-btn:hover {
            background: rgba(139, 0, 0, 0.05);
            color: var(--maroon);
            border-color: rgba(139, 0, 0, 0.2);
        }
        
        .sidebar-actions .sidebar-action-btn i {
            width: 14px; /* Lebih kecil */
            text-align: center;
            font-size: 0.75rem; /* Lebih kecil */
        }
        
        /* ========== MOBILE RESPONSIVE STYLES ========== */
        
        @media (max-width: 991.98px) {
            .navbar {
                padding: 4px 0;
            }
            
            /* Sembunyikan brand di navbar mobile */
            .navbar-brand {
                display: none !important;
            }
            
            /* Sembunyikan semua elemen desktop di mobile */
            .navbar-collapse {
                display: none !important;
            }
            
            .btn-auth-group,
            .nav-icons-desktop,
            .user-dropdown-desktop {
                display: none !important;
            }
            
            .nav-icons-mobile {
                display: flex;
            }
        }
        
        /* Desktop Styles */
        @media (min-width: 992px) {
            .navbar-brand {
                display: flex !important;
            }
            
            .nav-icons-mobile,
            .sidebar-overlay,
            .sidebar-container {
                display: none !important;
            }
            
            .nav-icons-desktop {
                display: flex;
            }
            
            .btn-auth-group,
            .user-dropdown-desktop {
                display: flex;
            }
            
            .navbar-collapse {
                display: flex !important;
            }
        }
        
        /* Small Mobile */
        @media (max-width: 576px) {
            .container {
                padding-left: 12px;
                padding-right: 12px;
            }
            
            .nav-icons-mobile {
                gap: 4px;
            }
            
            .nav-icon-mobile {
                width: 30px;
                height: 30px;
            }
            
            .nav-icon-mobile i {
                font-size: 0.8rem;
            }
            
            .sidebar-container {
                width: 260px;
            }
            
            .sidebar-nav-link {
                padding: 8px 14px; /* Lebih kecil */
                font-size: 0.73rem; /* Lebih kecil */
            }
            
               .sidebar-brand img {
        width: 34px; /* DIPERBESAR dari 30px */
        height: 34px;
    }
    
    .sidebar-brand .poppy {
        font-size: 0.9rem; /* DIPERBESAR dari 0.82rem */
    }
    
    .sidebar-brand .craft {
        font-size: 0.75rem; /* DIPERBESAR dari 0.68rem */
    }
            
            /* User info lebih kecil di mobile kecil */
            .sidebar-user {
                padding: 12px 14px 8px; /* Lebih kecil */
            }
            
            .sidebar-user-avatar {
                width: 30px; /* Lebih kecil */
                height: 30px;
                font-size: 0.8rem; /* Lebih kecil */
            }
            
            .sidebar-user-name {
                font-size: 0.7rem; /* Lebih kecil */
            }
            
            .sidebar-user-email {
                font-size: 0.63rem; /* Lebih kecil */
            }
            
            .sidebar-actions .sidebar-action-btn {
                padding: 6px 10px; /* Lebih kecil */
                font-size: 0.73rem; /* Lebih kecil */
            }
        }

        /* ========== SECTION STYLES YANG LEBIH KECIL ========== */
        
        /* Section umum */
        .section-title {
            font-size: 1.4rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            color: var(--maroon-dark);
        }
        
        .section-subtitle {
            font-size: 0.95rem;
            color: var(--gray-medium);
            margin-bottom: 2rem;
        }
        
        /* Card untuk "Mengapa Memilih Kami" */
        .feature-card {
            border: none;
            border-radius: 10px;
            padding: 1.2rem;
            transition: all 0.3s ease;
            height: 100%;
            background: white;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(139, 0, 0, 0.12);
        }
        
        .feature-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            background: rgba(139, 0, 0, 0.08);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
        }
        
        .feature-icon i {
            font-size: 1.2rem;
            color: var(--maroon);
        }
        
        .feature-card h5 {
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--dark);
        }
        
        .feature-card p {
            font-size: 0.85rem;
            color: var(--gray-medium);
            line-height: 1.5;
            margin-bottom: 0;
        }
        
        /* Footer dengan margin yang sesuai - MINIMALIS DAN KECIL */
        .footer {
            background: linear-gradient(to bottom, var(--cream) 0%, #faf5ed 100%);
            padding: 25px 0 12px;
            margin-top: auto;
            position: relative;
            font-size: 0.8rem;
        }
        
        .footer h5 {
            font-weight: 700;
            margin-bottom: 10px;
            color: var(--maroon-dark);
            font-size: 1rem;
        }
        
        .footer h5 span.poppy {
            color: var(--maroon);
        }
        
        .footer h5 span.craft {
            color: #000;
        }
        
        .footer h6 {
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--maroon-dark);
            font-size: 0.9rem;
        }
        
        .footer p {
            color: #666;
            margin-bottom: 5px;
            font-size: 0.8rem;
            line-height: 1.4;
        }
        
        .footer ul {
            padding-left: 0;
            margin-bottom: 12px;
        }
        
        .footer ul li {
            margin-bottom: 5px;
        }
        
        .footer ul li a {
            color: #666;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-block;
            font-size: 0.8rem;
        }
        
        .footer ul li a:hover {
            color: var(--maroon);
            padding-left: 3px;
        }
        
        .social-icons {
            display: flex;
            gap: 8px;
            margin-top: 10px;
            justify-content: center;
        }
        
        .social-icon {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }
        
        .social-icon:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(139, 0, 0, 0.15);
        }
        
        .social-icon i {
            font-size: 14px;
            color: var(--maroon);
        }
        
        .social-icon.whatsapp:hover {
            background: #25D366;
        }
        
        .social-icon.instagram:hover {
            background: linear-gradient(45deg, #f09433, #e6683c, #dc2743, #cc2366, #bc1888);
        }
        
        .social-icon.tiktok:hover {
            background: #000000;
        }
        
        .social-icon.shopee:hover {
            background: #EE4D2D;
        }
        
        .social-icon.website:hover {
            background: var(--maroon);
        }
        
        .social-icon:hover i {
            color: white;
        }
        
        .copyright {
            margin-top: 15px;
            padding-top: 12px;
            border-top: 1px solid rgba(139, 0, 0, 0.1);
            color: #777;
            font-size: 0.75rem;
        }
        
        /* Contact Links */
        .contact-link {
            color: #666;
            text-decoration: none;
            transition: all 0.3s ease;
            font-size: 0.8rem;
        }
        
        .contact-link:hover {
            color: var(--maroon);
        }
        
        /* Footer Mobile Responsive - FONT LEBIH KECIL */
        @media (max-width: 768px) {
            .footer {
                padding: 20px 0 10px;
                font-size: 0.75rem; /* Lebih kecil */
            }
            
            .footer .row > div {
                margin-bottom: 18px; /* Lebih kecil */
                text-align: center;
            }
            
            .footer .row > div:last-child {
                margin-bottom: 0;
            }
            
            .footer h5 {
                font-size: 0.88rem; /* Lebih kecil */
                margin-bottom: 8px;
            }
            
            .footer h6 {
                font-size: 0.8rem; /* Lebih kecil */
                margin-bottom: 6px;
            }
            
            .footer p {
                font-size: 0.75rem; /* Lebih kecil */
                line-height: 1.3;
            }
            
            .footer ul {
                margin-bottom: 10px;
            }
            
            .footer ul li {
                margin-bottom: 4px;
            }
            
            .footer ul li a {
                font-size: 0.75rem; /* Lebih kecil */
            }
            
            .social-icons {
                gap: 6px;
                margin-top: 8px;
            }
            
            .social-icon {
                width: 32px;
                height: 32px;
            }
            
            .social-icon i {
                font-size: 13px;
            }
            
            .copyright {
                margin-top: 12px;
                padding-top: 10px;
                font-size: 0.7rem;
            }
        }
        
        @media (max-width: 576px) {
            .footer {
                padding: 16px 0 8px; /* Lebih kecil */
                font-size: 0.72rem; /* Lebih kecil */
            }
            
            .footer .row > div {
                margin-bottom: 16px; /* Lebih kecil */
            }
            
            .footer h5 {
                font-size: 0.85rem; /* Lebih kecil */
            }
            
            .footer h6 {
                font-size: 0.78rem; /* Lebih kecil */
            }
            
            .footer p {
                font-size: 0.72rem; /* Lebih kecil */
            }
            
            .footer ul li a {
                font-size: 0.72rem; /* Lebih kecil */
            }
            
            .social-icons {
                gap: 5px;
            }
            
            .social-icon {
                width: 30px;
                height: 30px;
            }
            
            .social-icon i {
                font-size: 12px; /* Lebih kecil */
            }
            
            .copyright {
                font-size: 0.68rem; /* Lebih kecil */
            }
        }
        
        /* Scroll to Top Button */
        .scroll-to-top {
            position: fixed;
            bottom: 15px;
            right: 15px;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background-color: var(--maroon);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
            opacity: 0;
            visibility: hidden;
            z-index: 1000;
            box-shadow: 0 3px 10px rgba(139, 0, 0, 0.25);
            border: none;
        }
        
        .scroll-to-top.show {
            opacity: 1;
            visibility: visible;
        }
        
        .scroll-to-top:hover {
            background-color: var(--maroon-dark);
            transform: translateY(-2px);
        }
        
        @media (max-width: 576px) {
            .scroll-to-top {
                bottom: 12px;
                right: 12px;
                width: 34px;
                height: 34px;
                font-size: 12px;
            }
        }
        
        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(15px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .animate-fadeInUp {
            animation: fadeInUp 0.8s ease forwards;
        }
        
        /* Mobile Bottom Spacing untuk Safe Area */
        @supports (padding: max(0px)) {
            .footer {
                padding-bottom: max(12px, env(safe-area-inset-bottom));
            }
        }

        /* Main content wrapper untuk footer positioning */
        .main-content {
            min-height: calc(100vh - 180px);
        }
    </style>
    @yield('styles')
</head>
<body>
    {{-- Navbar Minimalis Modern --}}
    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top" id="mainNavbar">
        <div class="container position-relative">
            {{-- Tombol Toggler di Kiri (Mobile) --}}
            <button class="navbar-toggler" type="button" id="sidebarToggle">
                <span class="navbar-toggler-icon">
                    <span></span>
                </span>
            </button>
            
            {{-- Logo dan Brand untuk Desktop --}}
            <a class="navbar-brand" href="{{ route('home') }}">
                <img src="{{ asset('storage/images/image.png') }}" 
                     alt="Poppy Suhaimi Craft" 
                     class="rounded-circle me-2" 
                     width="36" height="36"
                     onerror="this.style.display='none'">
                <span class="poppy">Poppy Suhaimi</span>
                <span class="craft ms-1">Craft</span>
            </a>
            
            {{-- Icons di Kanan (Mobile) --}}
            <div class="nav-icons-mobile">
                {{-- Keranjang --}}
                @auth
                    <a href="{{ route('cart.index') }}" class="nav-icon-mobile position-relative">
                        <i class="fas fa-shopping-cart fa-sm"></i>
                        @if($cartCount > 0)
                            <span class="icon-badge {{ $cartCount > 9 ? 'double-digit' : '' }}">{{ $cartCount }}</span>
                        @endif
                    </a>
                @else
                    <a href="{{ route('login') }}" class="nav-icon-mobile">
                        <i class="fas fa-shopping-cart fa-sm"></i>
                    </a>
                @endauth
                
                {{-- Lonceng Notifikasi --}}
                @auth
                    <a href="{{ route('notifications.index') }}" class="nav-icon-mobile position-relative">
                        <i class="fas fa-bell fa-sm"></i>
                        @if($notificationCount > 0)
                            <span class="icon-badge {{ $notificationCount > 9 ? 'double-digit' : '' }}">{{ $notificationCount }}</span>
                        @endif
                    </a>
                @else
                    <a href="{{ route('login') }}" class="nav-icon-mobile">
                        <i class="fas fa-bell fa-sm"></i>
                    </a>
                @endauth
            </div>
            
            {{-- Desktop Navigation --}}
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto mb-3 mb-lg-0">
                    <li class="nav-item">
                        <a href="{{ route('home') }}" class="nav-link" data-page="home">
                            <i class="fas fa-home me-1"></i> Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('product.index') }}" class="nav-link" data-page="product">
                            <i class="fas fa-box me-1"></i> Produk
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('tentang') }}" class="nav-link" data-page="tentang">
                            <i class="fas fa-info-circle me-1"></i> Tentang
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('lokasi') }}" class="nav-link" data-page="lokasi">
                            <i class="fas fa-map-marker-alt me-1"></i> Lokasi Kami
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('blog.index') }}" class="nav-link" data-page="blog">
                            <i class="fas fa-blog me-1"></i> Blog
                        </a>
                    </li>
                </ul>
                
                {{-- Desktop Auth & User Section --}}
                <div class="d-flex align-items-center">
                    {{-- Icons untuk Desktop --}}
                    <div class="nav-icons-desktop">
                        @auth
                            {{-- Keranjang --}}
                            <a href="{{ route('cart.index') }}" class="nav-icon-desktop position-relative">
                                <i class="fas fa-shopping-cart fa-sm"></i>
                                @if($cartCount > 0)
                                    <span class="icon-badge {{ $cartCount > 9 ? 'double-digit' : '' }}">{{ $cartCount }}</span>
                                @endif
                            </a>
                            
                            {{-- Notifikasi --}}
                            <a href="{{ route('notifications.index') }}" class="nav-icon-desktop position-relative">
                                <i class="fas fa-bell fa-sm"></i>
                                @if($notificationCount > 0)
                                    <span class="icon-badge {{ $notificationCount > 9 ? 'double-digit' : '' }}">{{ $notificationCount }}</span>
                                @endif
                            </a>
                        @else
                            {{-- Jika belum login --}}
                            <a href="{{ route('login') }}" class="nav-icon-desktop">
                                <i class="fas fa-shopping-cart fa-sm"></i>
                            </a>
                            <a href="{{ route('login') }}" class="nav-icon-desktop">
                                <i class="fas fa-bell fa-sm"></i>
                            </a>
                        @endauth
                    </div>

                    @auth
                        {{-- Dropdown User untuk Desktop --}}
                        <div class="user-dropdown-desktop">
                            <div class="dropdown">
                                <button class="btn-minimal dropdown-toggle" data-bs-toggle="dropdown"
                                        aria-expanded="false">
                                    <i class="fas fa-user me-1"></i> {{ Auth::user()->name }}
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <a href="{{ route('user.profile') }}" class="dropdown-item">
                                            <i class="fas fa-user-cog me-2"></i> Profil dan Pesanan
                                        </a>
                                    </li>
                                    <li>
                                        <form action="{{ route('logout') }}" method="POST">
                                            @csrf
                                            <button type="submit" class="dropdown-item">
                                                <i class="fas fa-sign-out-alt me-2"></i> Logout
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    @else
                        {{-- Jika belum login - TOMBOL AUTH DESKTOP --}}
                        <div class="btn-auth-group">
                            <a href="{{ route('login') }}" class="btn-minimal">Masuk</a>
                            <a href="{{ route('register') }}" class="btn-minimal-primary">Daftar</a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    {{-- Mobile Sidebar --}}
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    
    <div class="sidebar-container" id="sidebarContainer">
        {{-- Sidebar Header --}}
        <div class="sidebar-header">
            <a href="{{ route('home') }}" class="sidebar-brand" id="closeSidebar">
                <img src="{{ asset('storage/images/image.png') }}" 
                     alt="Poppy Suhaimi Craft" 
                     onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHZpZXdCb3g9IjAgMCA0MCA0MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHJlY3Qgd2lkdGg9IjQwIiBoZWlnaHQ9IjQwIiByeD0iMjAiIGZpbGw9IiM4QjAwMDAiLz4KPHBhdGggZD0iTTIwIDI0QzIyLjIwOTEgMjQgMjQgMjIuMjA5MSAyNCAyMEMyNCAxNy43OTA5IDIyLjIwOTEgMTYgMjAgMTZDMTcuNzkwOSAxNiAxNiAxNy43OTA5IDE2IDIwQzE2IDIyLjIwOTEgMTcuNzkwOSAyNCAyMCAyNFoiIGZpbGw9IndoaXRlIi8+CjxwYXRoIGQ9Ik0yNiAxNEMyNiAxNS4xMDQ2IDI1LjEwNDYgMTYgMjQgMTZIMTZDMTQuODk1NCAxNiAxNCAxNS4xMDQ2IDE0IDE0VjEyQzE0IDEwLjg5NTQgMTQuODk1NCAxMCAxNiAxMEgyNEMyNS4xMDQ2IDEwIDI2IDEwLjg5NTQgMjYgMTJWMTRaIiBmaWxsPSJ3aGl0ZSIvPgo8L3N2Zz4K'">
                <div class="sidebar-brand-text">
                    <span class="poppy">Poppy Suhaimi</span>
                    <span class="craft">Craft</span>
                </div>
            </a>
        </div>
        
        {{-- Sidebar Body --}}
        <div class="sidebar-body">
            <ul class="sidebar-nav">
                <li class="sidebar-nav-item">
                    <a href="{{ route('home') }}" class="sidebar-nav-link" data-page="home">
                        <i class="fas fa-home"></i>
                        Beranda
                    </a>
                </li>
                <li class="sidebar-nav-item">
                    <a href="{{ route('product.index') }}" class="sidebar-nav-link" data-page="product">
                        <i class="fas fa-box"></i>
                        Produk
                    </a>
                </li>
                <li class="sidebar-nav-item">
                    <a href="{{ route('tentang') }}" class="sidebar-nav-link" data-page="tentang">
                        <i class="fas fa-info-circle"></i>
                        Tentang
                    </a>
                </li>
                <li class="sidebar-nav-item">
                    <a href="{{ route('lokasi') }}" class="sidebar-nav-link" data-page="lokasi">
                        <i class="fas fa-map-marker-alt"></i>
                        Lokasi Kami
                    </a>
                </li>
                <li class="sidebar-nav-item">
                    <a href="{{ route('blog.index') }}" class="sidebar-nav-link" data-page="blog">
                        <i class="fas fa-blog"></i>
                        Blog
                    </a>
                </li>
            </ul>
        </div>
        
        {{-- Jika user sudah login --}}
        @auth
        <div class="sidebar-user">
            <div class="sidebar-user-info">
                <div class="sidebar-user-avatar">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div class="sidebar-user-details">
                    <div class="sidebar-user-name">{{ Auth::user()->name }}</div>
                    <div class="sidebar-user-email">{{ Auth::user()->email }}</div>
                </div>
            </div>
        </div>
        
        <div class="sidebar-actions">
            <a href="{{ route('user.profile') }}" class="sidebar-action-btn">
                <i class="fas fa-user-cog"></i>
                Profil dan Pesanan
            </a>
            
            <form action="{{ route('logout') }}" method="POST" class="w-100">
                @csrf
                <button type="submit" class="sidebar-action-btn w-100">
                    <i class="fas fa-sign-out-alt"></i>
                    Logout
                </button>
            </form>
        </div>
        @else
        {{-- Jika user belum login --}}
        <div class="sidebar-auth-buttons">
            <a href="{{ route('login') }}" class="btn-minimal">Masuk</a>
            <a href="{{ route('register') }}" class="btn-minimal-primary">Daftar</a>
        </div>
        @endauth
    </div>

    {{-- Content --}}
    <main class="main-content">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mx-3 mt-3" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show mx-3 mt-3" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="footer bg-light pt-5">
        <div class="container">
            <div class="row">
                {{-- Kiri --}}
                <div class="col-md-4 mb-4">
                    <h5><span class="poppy">Poppy Suhaimi</span> <span class="craft">Craft</span></h5>
                    <p>
                        UMKM kerajinan tangan yang menghadirkan produk berkualitas 
                        dengan sentuhan tradisional dan modern.
                    </p>
                    <a href="https://maps.app.goo.gl/oshnNCtYpDSRPQ8a7" 
                       target="_blank" 
                       class="text-decoration-none text-dark">
                        <small>
                            <i class="fas fa-map-marker-alt me-2"></i>
                            Dekat PAUD MUTIARA IV Gurun Laweh, Jl. Gurun Laweh No.8, 
                            RT.04/RW.004, Gurun Laweh Nan XX, Kec. Lubuk Begalung, 
                            Kota Padang, Sumatera Barat 25221
                        </small>
                    </a>
                </div>

                {{-- Tengah --}}
                <div class="col-md-4 mb-4">
                    <h6 class="fw-bold">Menu</h6>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('home') }}" class="text-decoration-none footer-link" data-page="home"><i class="fas fa-home me-1"></i> Beranda</a></li>
                        <li><a href="{{ route('product.index') }}" class="text-decoration-none footer-link" data-page="product"><i class="fas fa-box me-1"></i> Produk</a></li>
                        <li><a href="{{ route('tentang') }}" class="text-decoration-none footer-link" data-page="tentang"><i class="fas fa-info-circle me-1"></i> Tentang</a></li>
                        <li><a href="{{ route('lokasi') }}" class="text-decoration-none footer-link" data-page="lokasi"><i class="fas fa-map-marker-alt me-1"></i> Lokasi Kami</a></li>
                        <li><a href="{{ route('blog.index') }}" class="text-decoration-none footer-link" data-page="blog"><i class="fas fa-blog me-1"></i> Blog</a></li>
                    </ul>
                    
                    <div class="mt-4">
                        <h6 class="fw-bold">Jam Operasional</h6>
                        <p class="mb-1">Setiap Hari</p>
                        <p class="mb-0">09:00 - 21:00 WIB</p>
                    </div>
                </div>

                {{-- Kanan --}}
                <div class="col-md-4 mb-4">
                    <h6 class="fw-bold">Kontak & Social Media</h6>
                    <p>
                        <a href="mailto:info@poppycraft.com" class="contact-link">
                            <i class="fas fa-envelope me-2"></i> info@poppycraft.com
                        </a>
                    </p>
                    <p>
                        <a href="tel:+622280437155" class="contact-link">
                            <i class="fas fa-phone me-2"></i> +62 822-8043-7155
                        </a>
                    </p>
                    <p><i class="fas fa-clock me-2"></i> Setiap Hari: 09:00 - 21:00</p>

                    <div class="social-icons">
                        <a href="https://wa.me/6282280437155" class="social-icon whatsapp" target="_blank" aria-label="WhatsApp">
                            <i class="fab fa-whatsapp fa-lg"></i>
                        </a>
                        <a href="https://www.instagram.com/poppysuhaimicraft?igsh=MXAzMWlmcnp0eW1pdA==" 
                           class="social-icon instagram" target="_blank" aria-label="Instagram">
                            <i class="fab fa-instagram fa-lg"></i>
                        </a>
                        <a href="https://www.tiktok.com/@popp972?_t=ZS-8zr7BIV7LOs&_r=1" 
                           class="social-icon tiktok" target="_blank" aria-label="TikTok">
                            <i class="fab fa-tiktok fa-lg"></i>
                        </a>
                        <a href="https://id.shp.ee/n6QpXar" 
                           class="social-icon shopee" target="_blank" aria-label="Shopee">
                            <i class="fas fa-store fa-lg"></i>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Copyright --}}
            <div class="copyright text-center mt-4 border-top pt-3">
                <p class="mb-0">&copy; 2025 Poppy Suhaimi Craft. All rights reserved.</p>
            </div>
        </div>
    </footer>

    {{-- Scroll to Top Button --}}
    <div class="scroll-to-top" id="scrollToTop" aria-label="Scroll to top">
        <i class="fas fa-arrow-up"></i>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // ========== SIDEBAR FUNCTIONALITY ==========
        
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebarOverlay = document.getElementById('sidebarOverlay');
        const sidebarContainer = document.getElementById('sidebarContainer');
        const closeSidebar = document.getElementById('closeSidebar');
        
        // Toggle sidebar
        function toggleSidebar() {
            sidebarOverlay.classList.toggle('show');
            sidebarContainer.classList.toggle('show');
            document.body.style.overflow = sidebarContainer.classList.contains('show') ? 'hidden' : '';
        }
        
        // Close sidebar
        function closeSidebarFunc() {
            sidebarOverlay.classList.remove('show');
            sidebarContainer.classList.remove('show');
            document.body.style.overflow = '';
        }
        
        // Event listeners
        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', toggleSidebar);
        }
        
        if (sidebarOverlay) {
            sidebarOverlay.addEventListener('click', closeSidebarFunc);
        }
        
        if (closeSidebar) {
            closeSidebar.addEventListener('click', function(e) {
                e.preventDefault();
                closeSidebarFunc();
            });
        }
        
        // Close sidebar when clicking on sidebar links
        document.querySelectorAll('.sidebar-nav-link, .sidebar-action-btn, .btn-minimal, .btn-minimal-primary').forEach(link => {
            link.addEventListener('click', function() {
                setTimeout(closeSidebarFunc, 300);
            });
        });
        
        // Close sidebar with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && sidebarContainer.classList.contains('show')) {
                closeSidebarFunc();
            }
        });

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

        function fetchCartCount() {
            fetch('/api/cart/count')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        updateCartCount(data.count);
                    }
                })
                .catch(error => console.error('Error:', error));
        }

        function dispatchCartUpdate(count) {
            const event = new CustomEvent('cartUpdated', {
                detail: { cart_count: count }
            });
            document.dispatchEvent(event);
        }

        // ========== NAVBAR ACTIVE STATE MANAGEMENT ==========
        
        function setActiveNavItem() {
            const currentPath = window.location.pathname;
            const currentUrl = window.location.href;
            const navItems = document.querySelectorAll('.nav-link');
            const sidebarItems = document.querySelectorAll('.sidebar-nav-link');
            
            // Reset semua item
            navItems.forEach(item => item.classList.remove('active'));
            sidebarItems.forEach(item => item.classList.remove('active'));
            
            // Cari item yang sesuai
            let activeItem = null;
            let activeSidebarItem = null;
            
            // Check desktop nav items
            navItems.forEach(item => {
                const itemHref = item.getAttribute('href');
                const page = item.getAttribute('data-page');
                
                if (currentPath.includes('/product') && page === 'product') {
                    activeItem = item;
                } else if (currentPath.includes('/tentang') && page === 'tentang') {
                    activeItem = item;
                } else if (currentPath.includes('/lokasi') && page === 'lokasi') {
                    activeItem = item;
                } else if (currentPath.includes('/blog') && page === 'blog') {
                    activeItem = item;
                } else if ((currentPath === '/' || currentPath === '/home') && page === 'home') {
                    activeItem = item;
                }
            });
            
            // Check sidebar items
            sidebarItems.forEach(item => {
                const itemHref = item.getAttribute('href');
                const page = item.getAttribute('data-page');
                
                if (currentPath.includes('/product') && page === 'product') {
                    activeSidebarItem = item;
                } else if (currentPath.includes('/tentang') && page === 'tentang') {
                    activeSidebarItem = item;
                } else if (currentPath.includes('/lokasi') && page === 'lokasi') {
                    activeSidebarItem = item;
                } else if (currentPath.includes('/blog') && page === 'blog') {
                    activeSidebarItem = item;
                } else if ((currentPath === '/' || currentPath === '/home') && page === 'home') {
                    activeSidebarItem = item;
                }
            });
            
            // Set active items
            if (activeItem) activeItem.classList.add('active');
            if (activeSidebarItem) activeSidebarItem.classList.add('active');
        }

        // ========== INITIALIZATION ==========
        
        document.addEventListener('DOMContentLoaded', function() {
            console.log('🚀 DOM Content Loaded - Initializing');
            
            // Fetch cart count
            fetchCartCount();
            
            // Set active nav item
            setActiveNavItem();
            
            // Cart update listener
            document.addEventListener('cartUpdated', function(e) {
                if (e.detail && e.detail.cart_count !== undefined) {
                    updateCartCount(e.detail.cart_count);
                }
            });
            
            // Handle sidebar on resize
            window.addEventListener('resize', function() {
                if (window.innerWidth >= 992 && sidebarContainer.classList.contains('show')) {
                    closeSidebarFunc();
                }
            });
        });

        // ========== SCROLL TO TOP ==========
        const scrollToTopBtn = document.getElementById('scrollToTop');
        const navbar = document.getElementById('mainNavbar');
        
        window.addEventListener('scroll', function() {
            if (window.pageYOffset > 300) {
                scrollToTopBtn.classList.add('show');
                navbar.classList.add('scrolled');
            } else {
                scrollToTopBtn.classList.remove('show');
                navbar.classList.remove('scrolled');
            }
        });
        
        scrollToTopBtn.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    targetElement.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Handle page navigation
        window.addEventListener('popstate', function() {
            setActiveNavItem();
        });
    </script>
    @yield('scripts')
</body>
</html>