<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Status Pendaftaran - Rumah Sakit</title>

    <!-- Custom fonts for this template-->
    <link href="<?= base_url('assets/vendor/fontawesome-free/css/all.min.css'); ?>" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="<?= base_url('assets/css/sb-admin-2.min.css');?>" rel="stylesheet">
    <link href="<?= base_url('assets/vendor/datatables/dataTables.bootstrap4.min.css')?>" rel="stylesheet">

</head>

<body class="bg-gradient-primary">

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-xl-10 col-lg-11 col-md-12">

                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-0">
                        <div class="p-5">
                            <div class="text-center">
                                <h1 class="h4 text-gray-900 mb-4">Status Pendaftaran</h1>
                                <p class="mb-4">Berikut adalah status pendaftaran berobat Anda.</p>
                            </div>
                            
                            <div class="alert alert-info alert-dismissible fade show" role="alert">
                                <i class="fas fa-user"></i> Halo, <strong><?= $this->session->userdata('nama_pasien') ?></strong>
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            
                            <?php if (empty($pendaftaran)): ?>
                                <div class="alert alert-warning text-center">
                                    <i class="fas fa-info-circle"></i> Belum ada pendaftaran. 
                                    <a href="<?= site_url('pasien/form') ?>" class="alert-link">Daftar berobat sekarang!</a>
                                </div>
                            <?php else: ?>
                                <div class="table-responsive">
                                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Tanggal Daftar</th>
                                                <th>Dokter</th>
                                                <th>Spesialis</th>
                                                <th>Tanggal Kunjungan</th>
                                                <th>Jam</th>
                                                <th>Status</th>
                                                <th>Catatan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $no = 1; foreach ($pendaftaran as $p): ?>
                                            <tr>
                                                <td><?= $no++ ?></td>
                                                <td><?= date('d/m/Y H:i', strtotime($p->tanggal_daftar)) ?></td>
                                                <td><?= $p->nama_dokter ?></td>
                                                <td><?= $p->spesialis ?></td>
                                                <td><?= date('d/m/Y', strtotime($p->tanggal_kunjungan)) ?></td>
                                                <td><?= $p->jam_kunjungan ?></td>
                                                <td>
                                                    <?php if ($p->status == 'Pending'): ?>
                                                        <span class="badge badge-warning">Dalam Proses</span>
                                                    <?php elseif ($p->status == 'Disetujui'): ?>
                                                        <span class="badge badge-success">Disetujui</span>
                                                    <?php else: ?>
                                                        <span class="badge badge-danger">Ditolak</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td><?= $p->catatan_admin ?? '-' ?></td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
                            
                            <hr>
                            <div class="text-center">
                                <a href="<?= site_url('pasien/form') ?>" class="btn btn-primary btn-sm">
                                    <i class="fas fa-plus"></i> Daftar Baru
                                </a>
                                <a href="<?= site_url('pasien/logout') ?>" class="btn btn-danger btn-sm">
                                    <i class="fas fa-sign-out-alt"></i> Logout
                                </a>
                            </div>
                            <div class="text-center mt-3">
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
    <script src="<?= base_url('assets/vendor/datatables/jquery.dataTables.min.js'); ?>"></script>
    <script src="<?= base_url('assets/vendor/datatables/dataTables.bootstrap4.min.js'); ?>"></script>
    
    <script>
        $(document).ready(function() {
            $('#dataTable').DataTable({
                "language": {
                    "search": "Cari :",
                    "lengthMenu": "Tampilkan _MENU_ data",
                    "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                    "paginate": { "previous": "Sebelumnya", "next": "Berikutnya" }
                }
            });
        });
    </script>

</body>

</html>