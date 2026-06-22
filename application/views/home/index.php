<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>RS Online - Sistem Pendaftaran Pasien</title>

    <!-- Fonts -->
    <link href="<?= base_url('assets/vendor/fontawesome-free/css/all.min.css'); ?>" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Styles -->
    <link href="<?= base_url('assets/css/sb-admin-2.min.css');?>" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
        }
        
        /* Hero Section */
        .hero-section {
            min-height: 70vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            padding: 4rem 0;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            width: 200%;
            height: 200%;
            background: 
                radial-gradient(circle at 20% 50%, rgba(120, 119, 198, 0.3), transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(252, 70, 107, 0.3), transparent 50%);
            animation: gradientMove 20s ease infinite;
        }
        
        @keyframes gradientMove {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            50% { transform: translate(50px, 50px) rotate(180deg); }
        }
        
        /* Floating Elements */
        .float-shape {
            position: absolute;
            border-radius: 50%;
            opacity: 0.1;
            animation: float 20s infinite ease-in-out;
        }
        
        .shape-1 { width: 300px; height: 300px; background: #fff; top: 10%; left: 10%; animation-delay: 0s; }
        .shape-2 { width: 200px; height: 200px; background: #fff; top: 60%; right: 10%; animation-delay: 3s; }
        .shape-3 { width: 150px; height: 150px; background: #fff; bottom: 10%; left: 30%; animation-delay: 6s; }
        
        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-50px) rotate(180deg); }
        }
        
        /* Hero Content */
        .hero-content {
            position: relative;
            z-index: 10;
            text-align: center;
            color: white;
            padding: 2rem;
        }
        
        .hero-icon {
            font-size: 6rem;
            animation: pulse 2s ease-in-out infinite;
            margin-bottom: 1rem;
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }
        
        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 1rem;
            animation: slideInDown 1s ease-out;
        }
        
        .hero-subtitle {
            font-size: 1.3rem;
            font-weight: 300;
            margin-bottom: 3rem;
            opacity: 0.95;
            animation: slideInUp 1s ease-out;
        }
        
        @keyframes slideInDown {
            from { opacity: 0; transform: translateY(-50px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes slideInUp {
            from { opacity: 0; transform: translateY(50px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        /* Cards Section */
        .cards-section {
            position: relative;
            z-index: 10;
            margin-top: -100px;
            padding: 0 2rem 4rem;
        }
        
        .access-card {
            background: white;
            border-radius: 25px;
            padding: 3rem 2rem;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
            animation: fadeInUp 0.8s ease-out;
            animation-fill-mode: both;
        }
        
        .access-card:nth-child(1) { animation-delay: 0.2s; }
        .access-card:nth-child(2) { animation-delay: 0.4s; }
        
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .access-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            transform: scaleX(0);
            transition: transform 0.4s ease;
        }
        
        .access-card:hover::before {
            transform: scaleX(1);
        }
        
        .access-card:hover {
            transform: translateY(-15px);
            box-shadow: 0 30px 80px rgba(102, 126, 234, 0.3);
        }
        
        .card-icon {
            font-size: 4rem;
            margin-bottom: 1.5rem;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: inline-block;
            animation: iconBounce 2s ease-in-out infinite;
        }
        
        @keyframes iconBounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        
        .card-title {
            font-size: 2rem;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 1rem;
        }
        
        .card-description {
            color: #718096;
            font-size: 1.1rem;
            margin-bottom: 2rem;
            line-height: 1.6;
        }
        
        .card-features {
            list-style: none;
            padding: 0;
            margin-bottom: 2rem;
            text-align: left;
        }
        
        .card-features li {
            padding: 0.5rem 0;
            color: #4a5568;
            font-size: 0.95rem;
        }
        
        .card-features li i {
            color: #667eea;
            margin-right: 0.5rem;
            width: 20px;
        }
        
        /* Buttons */
        .btn-modern {
            padding: 1rem 2.5rem;
            border-radius: 50px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 0.9rem;
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
            border: none;
            margin: 0.5rem;
        }
        
        .btn-primary-modern {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
        }
        
        .btn-primary-modern::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s;
        }
        
        .btn-primary-modern:hover::before {
            left: 100%;
        }
        
        .btn-primary-modern:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
            color: white;
        }
        
        .btn-outline-modern {
            background: transparent;
            border: 2px solid #667eea;
            color: #667eea;
        }
        
        .btn-outline-modern:hover {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border-color: transparent;
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
        }
        
        /* Features Section */
        .features-section {
            padding: 5rem 2rem;
            background: #f7fafc;
        }
        
        .feature-item {
            text-align: center;
            padding: 2rem;
            transition: transform 0.3s ease;
        }
        
        .feature-item:hover {
            transform: translateY(-10px);
        }
        
        .feature-icon {
            font-size: 3rem;
            color: #667eea;
            margin-bottom: 1rem;
        }
        
        .feature-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 0.5rem;
        }
        
        .feature-text {
            color: #718096;
            font-size: 0.95rem;
        }
        
        /* Scroll Down Indicator */
        .scroll-indicator {
            position: absolute;
            bottom: 2rem;
            left: 50%;
            transform: translateX(-50%);
            animation: bounce 2s infinite;
            cursor: pointer;
            z-index: 10;
        }
        
        @keyframes bounce {
            0%, 100% { transform: translateX(-50%) translateY(0); }
            50% { transform: translateX(-50%) translateY(10px); }
        }
        
        .scroll-indicator i {
            font-size: 2rem;
            color: white;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .hero-title { font-size: 2.5rem; }
            .hero-subtitle { font-size: 1rem; }
            .hero-icon { font-size: 4rem; }
            .card-icon { font-size: 3rem; }
            .btn-modern { padding: 0.8rem 2rem; }
        }
    </style>
</head>
<body>
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="float-shape shape-1"></div>
        <div class="float-shape shape-2"></div>
        <div class="float-shape shape-3"></div>
        
        <div class="container hero-content">
            <div class="hero-icon">
                <i class="fas fa-hospital-user"></i>
            </div>
            <h1 class="hero-title">RS Online</h1>
            <p class="hero-subtitle">
                Sistem Pendaftaran Pasien Online yang Modern, Cepat, dan Mudah
            </p>
        </div>
        
        <div class="scroll-indicator">
            <i class="fas fa-chevron-down"></i>
        </div>
    </section>

    <!-- Cards Section -->
    <section class="cards-section">
        <div class="container">
            <div class="row justify-content-center">
                <!-- Pasien Card -->
                <div class="col-lg-5 col-md-6 mb-4">
                    <div class="access-card">
                        <div class="card-icon">
                            <i class="fas fa-user-injured"></i>
                        </div>
                        <h2 class="card-title">Portal Pasien</h2>
                        <p class="card-description">
                            Akses layanan kesehatan dengan mudah dan cepat melalui sistem online kami
                        </p>
                        <ul class="card-features">
                            <li><i class="fas fa-check-circle"></i> Pendaftaran online 24/7</li>
                            <li><i class="fas fa-check-circle"></i> Cek status pendaftaran</li>
                            <li><i class="fas fa-check-circle"></i> Riwayat kunjungan</li>
                            <li><i class="fas fa-check-circle"></i> Pilih dokter & jadwal</li>
                        </ul>
                        <div>
                            <a href="<?= site_url('pasien/login') ?>" class="btn btn-primary-modern">
                                <i class="fas fa-sign-in-alt mr-2"></i>Login Pasien
                            </a>
                            <a href="<?= site_url('pasien/daftar') ?>" class="btn btn-outline-modern">
                                <i class="fas fa-user-plus mr-2"></i>Registrasi
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Admin Card -->
                <div class="col-lg-5 col-md-6 mb-4">
                    <div class="access-card">
                        <div class="card-icon">
                            <i class="fas fa-user-shield"></i>
                        </div>
                        <h2 class="card-title">Portal Admin</h2>
                        <p class="card-description">
                            Kelola sistem pendaftaran, data pasien, dan laporan dengan dashboard modern
                        </p>
                        <ul class="card-features">
                            <li><i class="fas fa-check-circle"></i> Dashboard analytics</li>
                            <li><i class="fas fa-check-circle"></i> Manajemen pendaftaran</li>
                            <li><i class="fas fa-check-circle"></i> Data pasien & dokter</li>
                            <li><i class="fas fa-check-circle"></i> Generate laporan</li>
                        </ul>
                        <div>
                            <a href="<?= site_url('login') ?>" class="btn btn-primary-modern">
                                <i class="fas fa-shield-alt mr-2"></i>Login Admin
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section">
        <div class="container">
            <div class="text-center mb-5">
                <h2 style="font-size: 2.5rem; font-weight: 700; color: #2d3748;">Mengapa Memilih Kami?</h2>
                <p style="color: #718096; font-size: 1.1rem;">Layanan terbaik untuk kesehatan Anda</p>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <h3 class="feature-title">Akses 24/7</h3>
                        <p class="feature-text">Daftar kapan saja, dimana saja tanpa batasan waktu</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <h3 class="feature-title">Responsive Design</h3>
                        <p class="feature-text">Akses dari smartphone, tablet, atau desktop</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h3 class="feature-title">Aman & Terpercaya</h3>
                        <p class="feature-text">Data Anda dilindungi dengan sistem keamanan terbaik</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer style="background: #2d3748; color: white; padding: 2rem; text-align: center;">
        <div class="container">
            <p style="margin: 0;">© 2026 RS Online. All Rights Reserved.</p>
            <p style="margin: 0.5rem 0 0; opacity: 0.7; font-size: 0.9rem;">
                Sistem Pendaftaran Pasien Online
            </p>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="<?= base_url('assets/vendor/jquery/jquery.min.js');?>"></script>
    <script src="<?= base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js');?>"></script>
    
    <script>
        // Smooth scroll for scroll indicator
        document.querySelector('.scroll-indicator').addEventListener('click', function() {
            document.querySelector('.cards-section').scrollIntoView({ 
                behavior: 'smooth' 
            });
        });
        
        // Add entrance animations on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -100px 0px'
        };
        
        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if(entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);
        
        document.querySelectorAll('.feature-item').forEach(item => {
            item.style.opacity = '0';
            item.style.transform = 'translateY(30px)';
            item.style.transition = 'all 0.6s ease';
            observer.observe(item);
        });
    </script>
</body>
</html>
