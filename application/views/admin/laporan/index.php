<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Laporan Statistik Pendaftaran</h6>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-4">
                <div class="card bg-primary text-white mb-3">
                    <div class="card-body text-center">
                        <h5>Total Pendaftaran</h5>
                        <h2><?= $total_pendaftaran ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-success text-white mb-3">
                    <div class="card-body text-center">
                        <h5>Disetujui</h5>
                        <h2><?= $disetujui ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-danger text-white mb-3">
                    <div class="card-body text-center">
                        <h5>Ditolak</h5>
                        <h2><?= $ditolak ?></h2>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="text-center mt-3">
            <a href="<?= site_url('admin/laporan/csv') ?>" class="btn btn-success">
                <i class="fas fa-download"></i> Download CSV
            </a>
            <a href="<?= site_url('admin/laporan/pdf') ?>" class="btn btn-danger">
                <i class="fas fa-file-pdf"></i> Download PDF
            </a>
        </div>
    </div>
</div>