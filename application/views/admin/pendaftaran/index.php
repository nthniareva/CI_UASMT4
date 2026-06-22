<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Data Pendaftaran Pasien</h6>
    </div>
    <div class="card-body">
        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
        <?php endif; ?>
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>No</th><th>Nama Pasien</th><th>Dokter</th><th>Spesialis</th>
                        <th>Tgl Kunjungan</th><th>Jam</th><th>Status</th><th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($pendaftaran as $p): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $p->nama_lengkap ?></td>
                        <td><?= $p->nama_dokter ?></td>
                        <td><?= $p->spesialis ?></td>
                        <td><?= date('d/m/Y', strtotime($p->tanggal_kunjungan)) ?></td>
                        <td><?= $p->jam_kunjungan ?></td>
                        <td>
                            <?php if ($p->status == 'Pending'): ?>
                                <span class="badge badge-warning">Pending</span>
                            <?php elseif ($p->status == 'Disetujui'): ?>
                                <span class="badge badge-success">Disetujui</span>
                            <?php else: ?>
                                <span class="badge badge-danger">Ditolak</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="<?= site_url('admin/pendaftaran/detail/' . $p->id_pendaftaran) ?>" class="btn btn-info btn-sm">Detail</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>