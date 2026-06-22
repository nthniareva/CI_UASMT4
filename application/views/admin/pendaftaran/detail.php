<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Detail Pendaftaran</h6>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <h5>Data Pasien</h5>
                <table class="table table-bordered">
                    <tr><th>Nama Lengkap</th><td><?= $pendaftaran->nama_lengkap ?></td></tr>
                    <tr><th>No Telepon</th><td><?= $pendaftaran->no_telepon ?></td></tr>
                    <tr><th>Alamat</th><td><?= $pendaftaran->alamat ?></td></tr>
                    <tr><th>Email</th><td><?= $pendaftaran->email ?></td></tr>
                </table>
            </div>
            <div class="col-md-6">
                <h5>Data Pendaftaran</h5>
                <table class="table table-bordered">
                    <tr><th>Dokter</th><td><?= $pendaftaran->nama_dokter ?></td></tr>
                    <tr><th>Spesialis</th><td><?= $pendaftaran->spesialis ?></td></tr>
                    <tr><th>Keluhan</th><td><?= $pendaftaran->keluhan_penyakit ?></td></tr>
                    <tr><th>Tgl Kunjungan</th><td><?= date('d/m/Y', strtotime($pendaftaran->tanggal_kunjungan)) ?> <?= $pendaftaran->jam_kunjungan ?></td></tr>
                    <tr><th>Status</th><td>
                        <?php if ($pendaftaran->status == 'Pending'): ?>
                            <span class="badge badge-warning">Pending</span>
                        <?php elseif ($pendaftaran->status == 'Disetujui'): ?>
                            <span class="badge badge-success">Disetujui</span>
                        <?php else: ?>
                            <span class="badge badge-danger">Ditolak</span>
                        <?php endif; ?>
                    </td>
                </table>
            </div>
        </div>

        <?php if ($pendaftaran->status == 'Pending'): ?>
        <div class="row mt-4">
            <div class="col-md-6">
                <form action="<?= site_url('admin/pendaftaran/setujui/' . $pendaftaran->id_pendaftaran) ?>" method="post">
                    <div class="form-group">
                        <label>Catatan (Opsional)</label>
                        <textarea name="catatan" class="form-control" rows="3"></textarea>
                    </div>
                    <button type="submit" class="btn btn-success">Setujui</button>
                </form>
            </div>
            <div class="col-md-6">
                <form action="<?= site_url('admin/pendaftaran/tolak/' . $pendaftaran->id_pendaftaran) ?>" method="post">
                    <div class="form-group">
                        <label>Alasan Penolakan</label>
                        <textarea name="catatan" class="form-control" rows="3" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-danger">Tolak</button>
                </form>
            </div>
        </div>
        <?php endif; ?>

        <div class="mt-3">
            <a href="<?= site_url('admin/pendaftaran') ?>" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</div>