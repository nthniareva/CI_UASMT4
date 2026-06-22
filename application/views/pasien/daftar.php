<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Registrasi Pasien - Sistem Pendaftaran Pasien</title>

    <!-- Fonts -->
    <link href="<?= base_url('assets/vendor/fontawesome-free/css/all.min.css'); ?>" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900" rel="stylesheet">

    <!-- Styles -->
    <link href="<?= base_url('assets/css/sb-admin-2.min.css');?>" rel="stylesheet">
    <link href="<?= base_url('assets/css/custom-styles.css');?>" rel="stylesheet">
    
    <style>
        .register-wrapper {
            position: relative;
            background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%);
            padding: 2rem 0 0 0;
            min-height: 100vh;
            overflow-x: hidden;
        }
        
        .register-wrapper::before {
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
        
        .glass-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            border-radius: 20px;
            overflow: hidden;
            animation: slideIn 0.8s ease-out;
            position: relative;
            z-index: 10;
        }
        
        @keyframes slideIn {
            from { opacity: 0; transform: scale(0.95) translateY(20px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }
        
        .glass-inner {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            margin: 3px;
        }
        
        .register-icon {
            font-size: 4rem;
            background: linear-gradient(135deg, #1cc88a, #13855c);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: pulse 2s ease-in-out infinite;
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
            font-size: 1.8rem;
        }
        
        .form-label {
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }
        
        .input-modern {
            border-radius: 12px;
            border: 2px solid #e3e6f0;
            padding: 0.8rem 1rem;
            transition: all 0.3s ease;
            font-size: 0.95rem;
        }
        
        .input-modern:focus {
            border-color: #1cc88a;
            box-shadow: 0 0 0 0.2rem rgba(28, 200, 138, 0.25);
            transform: translateY(-1px);
        }
        
        textarea.input-modern {
            resize: vertical;
            min-height: 100px;
        }
        
        .btn-modern {
            border-radius: 12px;
            padding: 1rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            background: linear-gradient(135deg, #1cc88a, #13855c);
            border: none;
            position: relative;
            overflow: hidden;
            font-size: 0.95rem;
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
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(28, 200, 138, 0.4);
        }
        
        .link-modern {
            color: #1cc88a;
            font-weight: 600;
            text-decoration: none;
            position: relative;
            transition: color 0.3s;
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
        
        .form-section {
            margin-bottom: 1.5rem;
        }
        
        .section-title {
            color: #1cc88a;
            font-weight: 700;
            font-size: 1.1rem;
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #e3e6f0;
        }
        
        .required-mark {
            color: #e74a3b;
            margin-left: 2px;
        }
    </style>
</head>

<body class="register-wrapper">
    <div class="container" style="position: relative; z-index: 10;">
        <div class="row justify-content-center">
            <div class="col-xl-8 col-lg-9 col-md-10">
                <div class="glass-card my-4 mb-0">
                    <div class="glass-inner p-4 p-md-5">
                        <!-- Header -->
                        <div class="text-center mb-4">
                            <div class="register-icon mb-3">
                                <i class="fas fa-user-plus"></i>
                            </div>
                            <h1 class="title-gradient mb-2">Registrasi Pasien Baru</h1>
                            <p class="text-muted mb-0">Silakan isi formulir di bawah ini dengan lengkap</p>
                            <p class="text-muted" style="font-size: 0.85rem;">
                                <i class="fas fa-info-circle mr-1"></i>Semua field wajib diisi
                            </p>
                        </div>

                        <!-- Alert -->
                        <?php if ($this->session->flashdata('error')): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert" style="border-radius: 12px; border-left: 4px solid #e74a3b;">
                                <i class="fas fa-exclamation-circle mr-2"></i><?= $this->session->flashdata('error'); ?>
                                <button type="button" class="close" data-dismiss="alert">
                                    <span>&times;</span>
                                </button>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Form -->
                        <form method="post" action="<?= site_url('pasien/daftar');?>">
                            <!-- Akun Section -->
                            <div class="form-section">
                                <div class="section-title">
                                    <i class="fas fa-user-lock mr-2"></i>Informasi Akun
                                </div>
                                
                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="fas fa-user mr-1"></i>Username <span class="required-mark">*</span>
                                    </label>
                                    <input type="text" name="username" class="form-control input-modern" 
                                           placeholder="Masukkan username (min 5 karakter)" 
                                           value="<?= set_value('username') ?>" required>
                                    <?= form_error('username', '<small class="text-danger">', '</small>') ?>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">
                                                <i class="fas fa-lock mr-1"></i>Password <span class="required-mark">*</span>
                                            </label>
                                            <input type="password" name="password" class="form-control input-modern" 
                                                   placeholder="Min 6 karakter" required>
                                            <?= form_error('password', '<small class="text-danger">', '</small>') ?>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">
                                                <i class="fas fa-lock mr-1"></i>Konfirmasi Password <span class="required-mark">*</span>
                                            </label>
                                            <input type="password" name="konfirmasi_password" class="form-control input-modern" 
                                                   placeholder="Ulangi password" required>
                                            <?= form_error('konfirmasi_password', '<small class="text-danger">', '</small>') ?>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Data Pribadi Section -->
                            <div class="form-section">
                                <div class="section-title">
                                    <i class="fas fa-id-card mr-2"></i>Data Pribadi
                                </div>
                                
                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="fas fa-signature mr-1"></i>Nama Lengkap <span class="required-mark">*</span>
                                    </label>
                                    <input type="text" name="nama_lengkap" class="form-control input-modern" 
                                           placeholder="Masukkan nama lengkap sesuai KTP" 
                                           value="<?= set_value('nama_lengkap') ?>" required>
                                    <?= form_error('nama_lengkap', '<small class="text-danger">', '</small>') ?>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">
                                                <i class="fas fa-calendar-alt mr-1"></i>Tanggal Lahir <span class="required-mark">*</span>
                                            </label>
                                            <input type="date" name="tanggal_lahir" class="form-control input-modern" 
                                                   value="<?= set_value('tanggal_lahir') ?>" required>
                                            <?= form_error('tanggal_lahir', '<small class="text-danger">', '</small>') ?>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">
                                                <i class="fas fa-phone mr-1"></i>No Telepon <span class="required-mark">*</span>
                                            </label>
                                            <input type="text" name="no_telepon" class="form-control input-modern" 
                                                   placeholder="Contoh: 081234567890" 
                                                   value="<?= set_value('no_telepon') ?>" required>
                                            <?= form_error('no_telepon', '<small class="text-danger">', '</small>') ?>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="fas fa-map-marked-alt mr-1"></i>Alamat Lengkap <span class="required-mark">*</span>
                                    </label>
                                    <textarea name="alamat" class="form-control input-modern" rows="3" 
                                              placeholder="Masukkan alamat lengkap (Jalan, RT/RW, Kelurahan, Kecamatan, Kota)" 
                                              required><?= set_value('alamat') ?></textarea>
                                    <?= form_error('alamat', '<small class="text-danger">', '</small>') ?>
                                </div>
                                
                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="fas fa-envelope mr-1"></i>Email <span class="required-mark">*</span>
                                    </label>
                                    <input type="email" name="email" class="form-control input-modern" 
                                           placeholder="contoh@email.com" 
                                           value="<?= set_value('email') ?>" required>
                                    <?= form_error('email', '<small class="text-danger">', '</small>') ?>
                                </div>
                            </div>
                            
                            <!-- Submit Button -->
                            <button type="submit" class="btn btn-modern btn-block text-white mb-3">
                                <i class="fas fa-user-plus mr-2"></i>Daftar Sekarang
                            </button>
                        </form>
                        
                        <hr style="border-top: 2px solid #e3e6f0;">
                        
                        <!-- Links -->
                        <div class="text-center mt-3">
                            <p class="mb-2">Sudah punya akun?</p>
                            <a class="link-modern" href="<?= site_url('pasien/login') ?>">
                                <i class="fas fa-sign-in-alt mr-1"></i>Login disini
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
