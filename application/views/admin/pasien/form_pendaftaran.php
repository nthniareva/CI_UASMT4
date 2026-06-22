<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Form Pendaftaran Berobat - Rumah Sakit</title>

    <link href="<?= base_url('assets/vendor/fontawesome-free/css/all.min.css'); ?>" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="<?= base_url('assets/css/sb-admin-2.min.css');?>" rel="stylesheet">
    
    <style>
        /* Ukuran normal */
        .form-group {
            margin-bottom: 1rem;
        }
        .form-group label {
            margin-bottom: 0.25rem;
            font-weight: 500;
            font-size: 0.9rem;
        }
        .form-control-user {
            border-radius: 25px;
            padding: 8px 15px;
            height: auto;
            font-size: 0.9rem;
        }
        select.form-control-user {
            height: auto;
            padding: 8px 15px;
        }
        textarea.form-control-user {
            padding: 8px 15px;
        }
        .btn-user {
            padding: 10px;
            font-size: 0.9rem;
        }
        .card .p-5 {
            padding: 1.5rem !important;
        }
        .h4 {
            font-size: 1.3rem;
        }
        .alert {
            padding: 0.75rem 1rem;
            font-size: 0.9rem;
        }
    </style>
</head>

<body class="bg-gradient-primary">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-6 col-lg-7 col-md-9">
                <div class="card o-hidden border-0 shadow-lg my-4">
                    <div class="card-body p-0">
                        <div class="p-4">
                            <div class="text-center">
                                <h1 class="h4 text-gray-900 mb-3">Form Pendaftaran Berobat</h1>
                            </div>
                            
                            <div class="alert alert-info py-2">
                                <i class="fas fa-user"></i> <strong><?= $this->session->userdata('nama_pasien') ?></strong>
                            </div>
                            
                            <?php if ($this->session->flashdata('success')): ?>
                                <div class="alert alert-success py-2"><?= $this->session->flashdata('success'); ?></div>
                            <?php endif; ?>
                            
                            <form method="post" action="<?= site_url('pasien/simpan');?>">
                                
                                <div class="form-group">
                                    <label>Pilih Dokter Spesialis</label>
                                    <select name="id_dokter" class="form-control form-control-user" required>
                                        <option value="">-- Pilih Dokter --</option>
                                        <?php foreach ($dokter as $d): ?>
                                            <option value="<?= $d->id_dokter ?>">
                                                <?= $d->nama_dokter ?> - <?= $d->spesialis ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <?= form_error('id_dokter', '<small class="text-danger">', '</small>') ?>
                                </div>
                                
                                <div class="form-group">
                                    <label>Keluhan Penyakit</label>
                                    <textarea name="keluhan_penyakit" class="form-control form-control-user" rows="3" 
                                        placeholder="Jelaskan keluhan penyakit Anda..." required></textarea>
                                    <?= form_error('keluhan_penyakit', '<small class="text-danger">', '</small>') ?>
                                </div>
                                
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label>Tanggal Kunjungan</label>
                                        <input type="date" name="tanggal_kunjungan" class="form-control form-control-user" required>
                                        <?= form_error('tanggal_kunjungan', '<small class="text-danger">', '</small>') ?>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label>Jam Kunjungan</label>
                                        <input type="time" name="jam_kunjungan" class="form-control form-control-user" required>
                                        <?= form_error('jam_kunjungan', '<small class="text-danger">', '</small>') ?>
                                    </div>
                                </div>
                                
                                <button type="submit" class="btn btn-primary btn-user btn-block">
                                    Daftar Sekarang
                                </button>
                            </form>
                            <hr class="my-3">
                            <div class="text-center">
                                <a class="small" href="<?= site_url('pasien/status') ?>">Lihat Status Pendaftaran</a> |
                                <a class="small" href="<?= site_url('pasien/logout') ?>">Logout</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="<?= base_url('assets/vendor/jquery/jquery.min.js');?>"></script>
    <script src="<?= base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js');?>"></script>
    <script src="<?= base_url('assets/js/sb-admin-2.min.js');?>"></script>

</body>
</html>