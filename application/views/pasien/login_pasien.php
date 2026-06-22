<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Login Pasien - Sistem Pendaftaran Pasien</title>

    <!-- Fonts -->
    <link href="<?= base_url('assets/vendor/fontawesome-free/css/all.min.css'); ?>" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900" rel="stylesheet">

    <!-- Styles -->
    <link href="<?= base_url('assets/css/sb-admin-2.min.css');?>" rel="stylesheet">
    <link href="<?= base_url('assets/css/custom-styles.css');?>" rel="stylesheet">
    
    <style>
        /* Enhanced Login Styles */
        .login-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%);
        }
        
        .login-wrapper::before {
            content: '';
            position: absolute;
            width: 200%;
            height: 200%;
            background: 
                radial-gradient(circle at 20% 50%, rgba(28, 200, 138, 0.3), transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(19, 133, 92, 0.3), transparent 50%);
            animation: gradientMove 15s ease infinite;
        }
        
        @keyframes gradientMove {
            0%, 100% { transform: translate(0, 0); }
            50% { transform: translate(50px, 50px); }
        }
        
        .particles {
            position: absolute;
            width: 100%;
            height: 100%;
            overflow: hidden;
        }
        
        .particle {
            position: absolute;
            background: rgba(255, 255, 255, 0.5);
            border-radius: 50%;
            animation: float 15s infinite;
        }
        
        .particle:nth-child(1) { width: 80px; height: 80px; left: 10%; animation-delay: 0s; }
        .particle:nth-child(2) { width: 60px; height: 60px; left: 30%; animation-delay: 2s; }
        .particle:nth-child(3) { width: 100px; height: 100px; left: 50%; animation-delay: 4s; }
        .particle:nth-child(4) { width: 70px; height: 70px; left: 70%; animation-delay: 6s; }
        .particle:nth-child(5) { width: 90px; height: 90px; left: 90%; animation-delay: 8s; }
        
        @keyframes float {
            0%, 100% { transform: translateY(100vh); opacity: 0; }
            10% { opacity: 1; }
            90% { opacity: 1; }
            100% { transform: translateY(-100px); opacity: 0; }
        }
        
        .glass-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            border-radius: 20px;
            overflow: hidden;
            animation: slideIn 0.8s ease-out;
        }
        
        @keyframes slideIn {
            from { opacity: 0; transform: scale(0.9) translateY(30px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }
        
        .glass-inner {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            margin: 3px;
            position: relative;
        }
        
        .login-icon {
            font-size: 5rem;
            background: linear-gradient(135deg, #1cc88a, #13855c);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: pulse 2s ease-in-out infinite;
            position: relative;
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        
        .title-gradient {
            background: linear-gradient(135deg, #1cc88a, #13855c);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 800;
            font-size: 2rem;
        }
        
        .input-modern {
            border-radius: 15px;
            border: 2px solid #e3e6f0;
            padding: 1rem 1rem 1rem 3rem;
            transition: all 0.3s ease;
        }
        
        .input-modern:focus {
            border-color: #1cc88a;
            box-shadow: 0 0 0 0.2rem rgba(28, 200, 138, 0.25);
            transform: translateY(-2px);
        }
        
        .input-icon {
            position: absolute;
            left: 1.2rem;
            top: 50%;
            transform: translateY(-50%);
            color: #1cc88a;
            font-size: 1.1rem;
        }
        
        .btn-modern {
            border-radius: 15px;
            padding: 1rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            background: linear-gradient(135deg, #1cc88a, #13855c);
            border: none;
            position: relative;
            overflow: hidden;
        }
        
        .btn-modern::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s;
        }
        
        .btn-modern:hover::before {
            left: 100%;
        }
        
        .btn-modern:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(28, 200, 138, 0.4);
        }
        
        .link-modern {
            color: #1cc88a;
            font-weight: 600;
            text-decoration: none;
            position: relative;
        }
        
        .link-modern::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(135deg, #1cc88a, #13855c);
            transition: width 0.3s;
        }
        
        .link-modern:hover {
            color: #13855c;
        }
        
        .link-modern:hover::after {
            width: 100%;
        }
    </style>
</head>

<body class="login-wrapper">
    <!-- Particles -->
    <div class="particles">
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
    </div>

    <div class="container" style="position: relative; z-index: 10;">
        <div class="row justify-content-center">
            <div class="col-xl-5 col-lg-6 col-md-8">
                <div class="glass-card my-5">
                    <div class="glass-inner p-5">
                        <!-- Logo & Title -->
                        <div class="text-center mb-4">
                            <div class="mb-4">
                                <i class="fas fa-user-injured login-icon"></i>
                            </div>
                            <h1 class="title-gradient mb-2">Portal Pasien</h1>
                            <p class="text-muted mb-1">Sistem Pendaftaran Pasien Online</p>
                            <p class="text-muted" style="font-size: 0.85rem;">
                                <i class="fas fa-heartbeat mr-1"></i>Cek Status & Riwayat Kunjungan
                            </p>
                        </div>

                        <!-- Alert Success -->
                        <?php if ($this->session->flashdata('success')): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius: 15px; border-left: 4px solid #1cc88a;">
                                <i class="fas fa-check-circle mr-2"></i><?= $this->session->flashdata('success'); ?>
                                <button type="button" class="close" data-dismiss="alert">
                                    <span>&times;</span>
                                </button>
                            </div>
                        <?php endif; ?>

                        <!-- Alert Error -->
                        <?php if ($this->session->flashdata('error')): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert" style="border-radius: 15px; border-left: 4px solid #e74a3b;">
                                <i class="fas fa-exclamation-circle mr-2"></i><?= $this->session->flashdata('error'); ?>
                                <button type="button" class="close" data-dismiss="alert">
                                    <span>&times;</span>
                                </button>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Form -->
                        <form method="post" action="<?= site_url('pasien/proses_login');?>">
                            <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                            
                            <div class="form-group">
                                <label class="font-weight-600 text-gray-700 mb-2">
                                    <i class="fas fa-user mr-1"></i>Username
                                </label>
                                <div style="position: relative;">
                                    <i class="fas fa-user input-icon"></i>
                                    <input type="text" name="username" class="form-control input-modern" placeholder="Masukkan username" required autofocus>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label class="font-weight-600 text-gray-700 mb-2">
                                    <i class="fas fa-lock mr-1"></i>Password
                                </label>
                                <div style="position: relative;">
                                    <i class="fas fa-lock input-icon"></i>
                                    <input type="password" name="password" class="form-control input-modern" placeholder="Masukkan password" required>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck">
                                    <label class="custom-control-label text-gray-700" for="customCheck">
                                        Ingat saya
                                    </label>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-modern btn-block text-white mb-3">
                                <i class="fas fa-sign-in-alt mr-2"></i>Masuk ke Portal
                            </button>
                        </form>
                        
                        <hr style="border-top: 2px solid #e3e6f0;">
                        
                        <div class="text-center mt-3">
                            <p class="mb-2">Belum punya akun?</p>
                            <a class="link-modern" href="<?= site_url('pasien/daftar') ?>">
                                <i class="fas fa-user-plus mr-1"></i>Daftar Sekarang
                            </a>
                        </div>
                        
                        <div class="text-center mt-3">
                            <a class="link-modern" href="<?= site_url() ?>">
                                <i class="fas fa-home mr-1"></i>Kembali ke Halaman Utama
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="<?= base_url('assets/vendor/jquery/jquery.min.js');?>"></script>
    <script src="<?= base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js');?>"></script>
    <script src="<?= base_url('assets/vendor/jquery-easing/jquery.easing.min.js');?>"></script>
    <script src="<?= base_url('assets/js/sb-admin-2.min.js');?>"></script>
</body>
</html>
