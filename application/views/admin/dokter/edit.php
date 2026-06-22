<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-user-md mr-2"></i>Edit Dokter</h1>
    <a href="<?= site_url('dokter') ?>" class="btn btn-secondary btn-icon-split shadow-sm">
        <span class="icon text-white-50">
            <i class="fas fa-arrow-left"></i>
        </span>
        <span class="text">Kembali</span>
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-edit mr-2"></i>Form Edit Dokter
                </h6>
            </div>
            <div class="card-body">
                <form method="post" action="<?= site_url('dokter/edit/'.$dokter->id_dokter) ?>">
                    <div class="form-group">
                        <label for="nama_dokter"><i class="fas fa-user mr-1"></i>Nama Dokter <span class="text-danger">*</span></label>
                        <input type="text" name="nama_dokter" id="nama_dokter" 
                               class="form-control <?= form_error('nama_dokter') ? 'is-invalid' : '' ?>" 
                               value="<?= set_value('nama_dokter', $dokter->nama_dokter) ?>" required>
                        <?= form_error('nama_dokter', '<div class="invalid-feedback">', '</div>') ?>
                    </div>

                    <div class="form-group">
                        <label for="spesialis"><i class="fas fa-stethoscope mr-1"></i>Spesialis <span class="text-danger">*</span></label>
                        <select name="spesialis" id="spesialis" 
                                class="form-control <?= form_error('spesialis') ? 'is-invalid' : '' ?>" required>
                            <option value="">-- Pilih Spesialis --</option>
                            <option value="Penyakit Dalam" <?= set_select('spesialis', 'Penyakit Dalam', $dokter->spesialis == 'Penyakit Dalam') ?>>Penyakit Dalam</option>
                            <option value="Anak" <?= set_select('spesialis', 'Anak', $dokter->spesialis == 'Anak') ?>>Anak</option>
                            <option value="Bedah" <?= set_select('spesialis', 'Bedah', $dokter->spesialis == 'Bedah') ?>>Bedah</option>
                            <option value="Kandungan" <?= set_select('spesialis', 'Kandungan', $dokter->spesialis == 'Kandungan') ?>>Kandungan</option>
                            <option value="Mata" <?= set_select('spesialis', 'Mata', $dokter->spesialis == 'Mata') ?>>Mata</option>
                            <option value="THT" <?= set_select('spesialis', 'THT', $dokter->spesialis == 'THT') ?>>THT</option>
                            <option value="Jantung" <?= set_select('spesialis', 'Jantung', $dokter->spesialis == 'Jantung') ?>>Jantung</option>
                            <option value="Kulit" <?= set_select('spesialis', 'Kulit', $dokter->spesialis == 'Kulit') ?>>Kulit</option>
                            <option value="Gigi" <?= set_select('spesialis', 'Gigi', $dokter->spesialis == 'Gigi') ?>>Gigi</option>
                            <option value="Umum" <?= set_select('spesialis', 'Umum', $dokter->spesialis == 'Umum') ?>>Umum</option>
                        </select>
                        <?= form_error('spesialis', '<div class="invalid-feedback">', '</div>') ?>
                    </div>

                    <div class="form-group">
                        <label for="jadwal_praktek"><i class="fas fa-calendar-alt mr-1"></i>Jadwal Praktek <span class="text-danger">*</span></label>
                        <input type="text" name="jadwal_praktek" id="jadwal_praktek" 
                               class="form-control <?= form_error('jadwal_praktek') ? 'is-invalid' : '' ?>" 
                               value="<?= set_value('jadwal_praktek', $dokter->jadwal_praktek) ?>" required>
                        <?= form_error('jadwal_praktek', '<div class="invalid-feedback">', '</div>') ?>
                    </div>

                    <div class="form-group">
                        <label for="status"><i class="fas fa-toggle-on mr-1"></i>Status <span class="text-danger">*</span></label>
                        <select name="status" id="status" class="form-control" required>
                            <option value="Aktif" <?= set_select('status', 'Aktif', $dokter->status == 'Aktif') ?>>Aktif</option>
                            <option value="Tidak Aktif" <?= set_select('status', 'Tidak Aktif', $dokter->status == 'Tidak Aktif') ?>>Tidak Aktif</option>
                        </select>
                    </div>

                    <hr>
                    <div class="form-group mb-0">
                        <button type="submit" class="btn btn-primary btn-icon-split">
                            <span class="icon text-white-50">
                                <i class="fas fa-save"></i>
                            </span>
                            <span class="text">Update Data</span>
                        </button>
                        <a href="<?= site_url('dokter') ?>" class="btn btn-secondary">
                            <i class="fas fa-times mr-1"></i>Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
