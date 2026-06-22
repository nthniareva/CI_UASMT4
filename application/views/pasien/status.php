<div class="card shadow mb-4">
    <div class="card-header py-3">
        <div class="row">
            <div class="col-md-6">
                <h6 class="m-0 font-weight-bold text-primary">Status Pendaftaran</h6>
            </div>
            <div class="col-md-6 text-right">
                <a href="<?= site_url('pasien/form') ?>" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Daftar Baru
                </a>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="alert alert-info">
            <i class="fas fa-user"></i> Halo, <strong><?= $this->session->userdata('nama_pasien') ?></strong>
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
            <!-- <a href="<?= site_url('pasien/logout') ?>" class="btn btn-danger btn-sm">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a> -->
        </div>
    </div>
</div>