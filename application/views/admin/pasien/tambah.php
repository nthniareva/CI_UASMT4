<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Tambah Pasien</h6>
    </div>
    <div class="card-body">
        <form action="<?= site_url('admin/pasien/tambah') ?>" method="post">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" class="form-control" required>
                <?= form_error('username', '<small class="text-danger">', '</small>') ?>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
                <?= form_error('password', '<small class="text-danger">', '</small>') ?>
            </div>
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama_lengkap" class="form-control" required>
                <?= form_error('nama_lengkap', '<small class="text-danger">', '</small>') ?>
            </div>
            <div class="form-group">
                <label>Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" class="form-control" required>
                <?= form_error('tanggal_lahir', '<small class="text-danger">', '</small>') ?>
            </div>
            <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamat" class="form-control" rows="3" required></textarea>
                <?= form_error('alamat', '<small class="text-danger">', '</small>') ?>
            </div>
            <div class="form-group">
                <label>No Telepon</label>
                <input type="text" name="no_telepon" class="form-control" required>
                <?= form_error('no_telepon', '<small class="text-danger">', '</small>') ?>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
                <?= form_error('email', '<small class="text-danger">', '</small>') ?>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="<?= site_url('admin/pasien') ?>" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>