<!DOCTYPE html>
<html>
<head>
    <title>Laporan Pendaftaran Pasien</title>
    <style>
        body { font-family: Arial, sans-serif; }
        h2 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #4CAF50; color: white; }
        .footer { margin-top: 30px; text-align: center; font-size: 12px; }
    </style>
</head>
<body>
    <h2>Laporan Pendaftaran Pasien</h2>
    <p>Periode: <?= date('d/m/Y H:i:s') ?></p>
    
    <h3>Statistik</h3>
    <table>
        <tr><th>Total Pendaftaran</th><td><?= $total_pendaftaran ?></td></tr>
        <tr><th>Disetujui</th><td><?= $disetujui ?></td></tr>
        <tr><th>Ditolak</th><td><?= $ditolak ?></td></tr>
    </table>
    
    <h3>Detail Pendaftaran</h3>
    <table>
        <thead><tr><th>No</th><th>Nama Pasien</th><th>Dokter</th><th>Spesialis</th><th>Tgl Kunjungan</th><th>Status</th></tr></thead>
        <tbody>
            <?php $no = 1; foreach ($pendaftaran as $p): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $p->nama_lengkap ?></td>
                <td><?= $p->nama_dokter ?></td>
                <td><?= $p->spesialis ?></td>
                <td><?= date('d/m/Y', strtotime($p->tanggal_kunjungan)) ?></td>
                <td><?= $p->status ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <div class="footer">Dicetak pada: <?= date('d/m/Y H:i:s') ?></div>
</body>
</html>