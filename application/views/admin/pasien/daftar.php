<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Registrasi Pasien - Sistem Pendaftaran Pasien</title>

    <!-- Custom fonts for this template-->
    <link href="<?= base_url('assets/vendor/fontawesome-free/css/all.min.css'); ?>" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="<?= base_url('assets/css/sb-admin-2.min.css');?>" rel="stylesheet">

</head>

<body class="bg-gradient-primary">

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-xl-8 col-lg-9 col-md-10">

                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-0">
                        <div class="p-5">
                            <div class="text-center">
                                <h1 class="h4 text-gray-900 mb-4">Registrasi Pasien Baru</h1>
                                <p class="mb-4">Silakan isi data diri Anda dengan lengkap!</p>
                            </div>
                            
                            <?php if ($this->session->flashdata('error')): ?>
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <?= $this->session->flashdata('error'); ?>
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                            <?php endif; ?>
                            
                            <form class="user" method="post" action="<?= site_url('pasien/daftar');?>">
                                <div class="form-group">
                                    <input type="text" name="username" class="form-control form-control-user"
                                        placeholder="Username" required>
                                    <?= form_error('username', '<small class="text-danger">', '</small>') ?>
                                </div>
                                
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <input type="password" name="password" class="form-control form-control-user"
                                            placeholder="Password (min 6 karakter)" required>
                                        <?= form_error('password', '<small class="text-danger">', '</small>') ?>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <input type="password" name="konfirmasi_password" class="form-control form-control-user"
                                            placeholder="Konfirmasi Password" required>
                                        <?= form_error('konfirmasi_password', '<small class="text-danger">', '</small>') ?>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <input type="text" name="nama_lengkap" class="form-control form-control-user"
                                        placeholder="Nama Lengkap" required>
                                    <?= form_error('nama_lengkap', '<small class="text-danger">', '</small>') ?>
                                </div>
                                
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <input type="date" name="tanggal_lahir" class="form-control form-control-user"
                                            placeholder="Tanggal Lahir" required>
                                        <?= form_error('tanggal_lahir', '<small class="text-danger">', '</small>') ?>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <input type="text" name="no_telepon" class="form-control form-control-user"
                                            placeholder="No Telepon" required>
                                        <?= form_error('no_telepon', '<small class="text-danger">', '</small>') ?>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <textarea name="alamat" class="form-control" rows="3" 
                                        placeholder="Alamat Lengkap" required></textarea>
                                    <?= form_error('alamat', '<small class="text-danger">', '</small>') ?>
                                </div>
                                
                                <div class="form-group">
                                    <input type="email" name="email" class="form-control form-control-user"
                                        placeholder="Email" required>
                                    <?= form_error('email', '<small class="text-danger">', '</small>') ?>
                                </div>
                                
                                <button type="submit" class="btn btn-primary btn-user btn-block">
                                    Daftar Sekarang
                                </button>
                            </form>
                            <hr>
                            <div class="text-center">
                                <a class="small" href="<?= site_url('pasien/login') ?>">Sudah punya akun? Login disini!</a>
                            </div>
                            <div class="text-center">
                                <a class="small" href="<?= site_url() ?>">Kembali ke Halaman Utama</a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="<?= base_url('assets/vendor/jquery/jquery.min.js');?>"></script>
    <script src="<?= base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js');?>"></script>

    <!-- Core plugin JavaScript-->
    <script src="<?= base_url('assets/vendor/jquery-easing/jquery.easing.min.js');?>"></script>

    <!-- Custom scripts for all pages-->
    <script src="<?= base_url('assets/js/sb-admin-2.min.js');?>"></script>

</body>

</html>