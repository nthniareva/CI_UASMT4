<style>
.badge {
    padding: 3px 6px;
    font-size: 10px;
    border-radius: 10px;
    margin-left: 0.5rem;
}
.badge-danger {
    background-color: #e74a3b;
    color: white;
}
</style>

<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

<a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= site_url('admin/dashboard') ?>">
    <div class="sidebar-brand-icon rotate-15">
        <i class="fas fa-hospital-user"></i>
    </div>
    <div class="sidebar-brand-text rotate-n-15 mx-3">RS<sup>Online</sup></div>
</a>

<hr class="sidebar-divider my-0">

<li class="nav-item active">
    <a class="nav-link" href="<?= site_url('admin/dashboard') ?>">
        <i class="fas fa-fw fa-tachometer-alt"></i>
        <span>Dashboard</span>
    </a>
</li>

<hr class="sidebar-divider">

<li class="nav-item">
    <a class="nav-link" href="<?= site_url('admin/pendaftaran') ?>">
        <i class="fas fa-calendar-alt"></i>
        <span>Pendaftaran</span>
        <?php
        $this->db->where('status', 'Pending');
        $count = $this->db->count_all_results('pendaftaran');
        if ($count > 0): ?>
            <span class="badge badge-danger"><?= $count ?></span>
        <?php endif; ?>
    </a>
</li>

<li class="nav-item">
    <a class="nav-link" href="<?= site_url('admin/pasien') ?>">
        <i class="fas fa-users"></i>
        <span>Data Pasien</span>
    </a>
</li>

<li class="nav-item">
    <a class="nav-link" href="<?= site_url('dokter') ?>">
        <i class="fas fa-user-md"></i>
        <span>Data Dokter</span>
    </a>
</li>

<li class="nav-item">
    <a class="nav-link" href="<?= site_url('admin/laporan') ?>">
        <i class="fas fa-chart-bar"></i>
        <span>Laporan</span>
    </a>
</li>

<hr class="sidebar-divider d-none d-md-block">
</ul>

<div id="content-wrapper" class="d-flex flex-column">
<div id="content">