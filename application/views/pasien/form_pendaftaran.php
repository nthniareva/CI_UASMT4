<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Form Pendaftaran Berobat</h6>
    </div>
    <div class="card-body">
        <div class="alert alert-info">
            <i class="fas fa-user"></i> Selamat Datang, <strong><?= $this->session->userdata('nama_pasien') ?></strong>
        </div>
        
        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success"><?= $this->session->flashdata('success'); ?></div>
        <?php endif; ?>
        
        <form method="post" action="<?= site_url('pasien/simpan');?>">
            
            <div class="form-group">
                <label>Pilih Dokter Spesialis</label>
                <select name="id_dokter" class="form-control" required>
                    <option value="">-- Pilih Dokter --</option>
                    <?php foreach ($dokter as $d): ?>
                        <option value="<?= $d->id_dokter ?>">
                            <?= $d->nama_dokter ?> - <?= $d->spesialis ?> (<?= $d->jadwal_praktek ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
                <?= form_error('id_dokter', '<small class="text-danger">', '</small>') ?>
            </div>
            
            <div class="form-group">
                <label>Keluhan Penyakit</label>
                <textarea name="keluhan_penyakit" class="form-control" rows="4" 
                    placeholder="Jelaskan keluhan penyakit Anda..." required></textarea>
                <?= form_error('keluhan_penyakit', '<small class="text-danger">', '</small>') ?>
            </div>
            
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label>Tanggal Kunjungan</label>
                    <input type="date" name="tanggal_kunjungan" class="form-control" required>
                    <?= form_error('tanggal_kunjungan', '<small class="text-danger">', '</small>') ?>
                </div>
                <div class="form-group col-md-6">
                    <label>Jam Kunjungan</label>
                    <input type="time" name="jam_kunjungan" class="form-control" required>
                    <?= form_error('jam_kunjungan', '<small class="text-danger">', '</small>') ?>
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary btn-block">
                Daftar Sekarang
            </button>
        </form>
        <hr>
        <div class="text-center">
            <a class="small" href="<?= site_url('pasien/status') ?>">Lihat Status Pendaftaran</a> |
            <a class="small" href="<?= site_url('pasien/logout') ?>">Logout</a>
        </div>
    </div>
</div>