<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-user-md mr-2"></i>Data Dokter</h1>
    <a href="<?= site_url('dokter/tambah') ?>" class="btn btn-primary btn-icon-split shadow-sm">
        <span class="icon text-white-50">
            <i class="fas fa-plus"></i>
        </span>
        <span class="text">Tambah Dokter</span>
    </a>
</div>

<?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle mr-2"></i><?= $this->session->flashdata('success'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
<?php endif; ?>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-list mr-2"></i>Daftar Dokter
        </h6>
    </div>
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-6">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" id="searchDokter" class="form-control" placeholder="Cari nama dokter atau spesialis...">
                </div>
            </div>
        </div>
        
        <div class="table-responsive">
            <table class="table table-hover" id="tableDokter">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="30%">Nama Dokter</th>
                        <th width="20%">Spesialis</th>
                        <th width="25%">Jadwal Praktek</th>
                        <th width="10%">Status</th>
                        <th width="10%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach($dokter as $d): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td>
                            <i class="fas fa-user-md mr-2 text-primary"></i>
                            <strong><?= $d->nama_dokter ?></strong>
                        </td>
                        <td>
                            <span class="badge badge-info"><?= $d->spesialis ?></span>
                        </td>
                        <td>
                            <i class="fas fa-clock mr-1"></i>
                            <?= $d->jadwal_praktek ?>
                        </td>
                        <td>
                            <?php if($d->status == 'Aktif'): ?>
                                <span class="badge badge-success">Aktif</span>
                            <?php else: ?>
                                <span class="badge badge-secondary">Tidak Aktif</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="<?= site_url('dokter/detail/'.$d->id_dokter) ?>" 
                                   class="btn btn-info btn-sm" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="<?= site_url('dokter/edit/'.$d->id_dokter) ?>" 
                                   class="btn btn-warning btn-sm" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="<?= site_url('dokter/hapus/'.$d->id_dokter) ?>" 
                                   class="btn btn-danger btn-sm" 
                                   onclick="return confirm('Yakin ingin menghapus dokter ini?')" 
                                   title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchDokter');
    const table = document.getElementById('tableDokter');
    const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');

    searchInput.addEventListener('keyup', function() {
        const searchTerm = this.value.toLowerCase();

        for(let row of rows) {
            const namaDokter = row.cells[1].textContent.toLowerCase();
            const spesialis = row.cells[2].textContent.toLowerCase();
            
            if(namaDokter.includes(searchTerm) || spesialis.includes(searchTerm)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        }
    });
});
</script>
