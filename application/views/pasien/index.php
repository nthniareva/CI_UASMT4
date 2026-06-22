<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Data Pasien</h6>
    </div>
    <div class="card-body">
        <a href="<?= site_url('admin/pasien/tambah') ?>" class="btn btn-primary mb-3">Tambah Pasien</a>
        
        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
        <?php endif; ?>
        
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>No</th><th>Username</th><th>Nama Lengkap</th><th>No Telepon</th><th>Email</th><th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($pasien as $p): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $p->username ?></td>
                        <td><?= $p->nama_lengkap ?></td>
                        <td><?= $p->no_telepon ?></td>
                        <td><?= $p->email ?></td>
                        <td>
                            <a href="<?= site_url('admin/pasien/edit/' . $p->id_pasien) ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="<?= site_url('admin/pasien/hapus/' . $p->id_pasien) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>