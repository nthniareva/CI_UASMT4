<ul class="navbar-nav bg-gradient-success sidebar sidebar-dark accordion" id="accordionSidebar">

<a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= site_url('pasien/status') ?>">
    <div class="sidebar-brand-icon rotate-15">
        <i class="fas fa-hospital-user"></i>
    </div>
    <div class="sidebar-brand-text mx-3">RS<sup>Online</sup></div>
</a>

<hr class="sidebar-divider my-0">

<li class="nav-item active">
    <a class="nav-link" href="<?= site_url('pasien/status') ?>">
        <i class="fas fa-fw fa-tachometer-alt"></i>
        <span>Dashboard</span>
    </a>
</li>

<hr class="sidebar-divider">

<li class="nav-item">
    <a class="nav-link" href="<?= site_url('pasien/form') ?>">
        <i class="fas fa-calendar-alt"></i>
        <span>Pendaftaran Berobat</span>
    </a>
</li>

<li class="nav-item">
    <a class="nav-link" href="<?= site_url('pasien/status') ?>">
        <i class="fas fa-clock"></i>
        <span>Status Pendaftaran</span>
    </a>
</li>

<hr class="sidebar-divider d-none d-md-block">

<li class="nav-item">
    <a class="nav-link" href="<?= site_url('pasien/logout') ?>">
        <i class="fas fa-sign-out-alt"></i>
        <span>Logout</span>
    </a>
</li>

</ul>

<div id="content-wrapper" class="d-flex flex-column">
    <div id="content">