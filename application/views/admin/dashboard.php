<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-tachometer-alt mr-2"></i>Dashboard Admin</h1>
    <div>
        <a href="<?= site_url('admin/laporan') ?>" class="btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-download fa-sm text-white-50"></i> Generate Laporan
        </a>
    </div>
</div>

<!-- Welcome Card -->
<div class="card shadow mb-4 border-0" style="border-left: 4px solid #4e73df;">
    <div class="card-body">
        <div class="row align-items-center">
            <div class="col-auto">
                <i class="fas fa-hospital-user fa-4x text-primary"></i>
            </div>
            <div class="col">
                <h4 class="mb-2">Selamat Datang di Sistem Pendaftaran Pasien</h4>
                <p class="mb-0 text-gray-600">Kelola pendaftaran pasien, data dokter, dan laporan dengan mudah.</p>
                <small class="text-muted">Update terakhir: <?= date('d M Y H:i') ?></small>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2 stat-card">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Pendaftaran</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_pendaftaran ?></div>
                    </div>
                    <div class="col-auto"><i class="fas fa-calendar fa-2x text-gray-300"></i></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2 stat-card">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Pending</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $pending ?></div>
                    </div>
                    <div class="col-auto"><i class="fas fa-clock fa-2x text-gray-300"></i></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2 stat-card">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Disetujui</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $disetujui ?></div>
                    </div>
                    <div class="col-auto"><i class="fas fa-check-circle fa-2x text-gray-300"></i></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-danger shadow h-100 py-2 stat-card">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Ditolak</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $ditolak ?></div>
                    </div>
                    <div class="col-auto"><i class="fas fa-times-circle fa-2x text-gray-300"></i></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-xl-8 col-lg-7">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Statistik Pendaftaran</h6>
            </div>
            <div class="card-body">
                <canvas id="chartDashboard" height="80"></canvas>
            </div>
        </div>
    </div>
    <div class="col-xl-4 col-lg-5">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Informasi</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="font-weight-bold">Total Pasien Terdaftar</label>
                    <h3><?= $total_pasien ?></h3>
                </div>
                <hr>
                <hr>
                <div class="mb-3">
                    <label class="font-weight-bold">Total Dokter</label>
                    <h3><?php echo $this->db->count_all('dokter'); ?></h3>
                </div>
                <hr>
                <div class="text-center">
                    <a href="<?= site_url('admin/laporan') ?>" class="btn btn-primary btn-sm btn-block">
                        <i class="fas fa-chart-bar"></i> Lihat Laporan Lengkap
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Pendaftaran Terbaru -->
<div class="row">
    <div class="col-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-list mr-2"></i>Pendaftaran Terbaru</h6>
                <a href="<?= site_url('admin/pendaftaran') ?>" class="btn btn-sm btn-primary">Lihat Semua</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Pasien</th>
                                <th>Dokter</th>
                                <th>Tanggal Kunjungan</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $recent = $this->db->select('pendaftaran.*, pasien.nama_lengkap, dokter.nama_dokter')
                                               ->from('pendaftaran')
                                               ->join('pasien', 'pasien.id_pasien = pendaftaran.id_pasien')
                                               ->join('dokter', 'dokter.id_dokter = pendaftaran.id_dokter')
                                               ->order_by('pendaftaran.tanggal_daftar', 'DESC')
                                               ->limit(5)
                                               ->get()
                                               ->result();
                            $no = 1;
                            foreach($recent as $r): 
                            ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><i class="fas fa-user-circle mr-1"></i><?= $r->nama_lengkap ?></td>
                                <td><i class="fas fa-user-md mr-1"></i><?= $r->nama_dokter ?></td>
                                <td><i class="fas fa-calendar mr-1"></i><?= date('d M Y', strtotime($r->tanggal_kunjungan)) ?></td>
                                <td>
                                    <?php if($r->status == 'Pending'): ?>
                                        <span class="badge badge-warning"><?= $r->status ?></span>
                                    <?php elseif($r->status == 'Disetujui'): ?>
                                        <span class="badge badge-success"><?= $r->status ?></span>
                                    <?php else: ?>
                                        <span class="badge badge-danger"><?= $r->status ?></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="<?= site_url('admin/detail_pendaftaran/'.$r->id_pendaftaran) ?>" class="btn btn-info btn-sm">
                                        <i class="fas fa-eye"></i> Detail
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('chartDashboard');
    if(ctx) {
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Total', 'Pending', 'Disetujui', 'Ditolak'],
                datasets: [{
                    label: 'Jumlah Pendaftaran',
                    data: [<?= $total_pendaftaran ?>, <?= $pending ?>, <?= $disetujui ?>, <?= $ditolak ?>],
                    backgroundColor: [
                        'rgba(78, 115, 223, 0.8)',
                        'rgba(246, 194, 62, 0.8)',
                        'rgba(28, 200, 138, 0.8)',
                        'rgba(231, 74, 59, 0.8)'
                    ],
                    borderColor: [
                        'rgb(78, 115, 223)',
                        'rgb(246, 194, 62)',
                        'rgb(28, 200, 138)',
                        'rgb(231, 74, 59)'
                    ],
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });
    }
});
</script>
