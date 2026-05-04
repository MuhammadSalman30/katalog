<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="#">
        <div class="sidebar-brand-text mx-3 mb-4 mt-3 pt-2">
            <img src="<?= base_url('img/logoo.png') ?>" alt="" class="img-fluid" style="width: 55%; height: auto;">
        </div>
    </a>
    <?php if (in_groups('admin')) : ?>
        <!-- Divider -->
        <hr class="sidebar-divider">

        <!-- Heading -->
        <div class="sidebar-heading">
            UMKM Management
        </div>

        <!-- Nav Item - Dasbor -->
        <li class="nav-item">
            <a class="nav-link" href="<?= base_url('/admin/dashboard') ?>">
                <i class="fas fa-fw fa-tachometer-alt"></i>
                <span>Dasbor</span></a>
        </li>

        <!-- Nav Item - UMKM LIST -->
        <li class="nav-item">
            <a class="nav-link" href="<?= base_url('/admin/manage') ?>">
                <i class="fas fa-fw fa-user"></i>
                <span>UMKM List</span></a>
        </li>
        <hr class="sidebar-divider">

        <!-- Heading -->
        <div class="sidebar-heading">
            Katalog Management
        </div>

        <!-- Nav Item - Dasbor -->
        <li class="nav-item">
            <a class="nav-link" href="<?= base_url('/admin/katalog/index') ?>">
                <i class="fas fa-luggage-cart"></i>
                <span>Kategori List</span></a>
        </li>

        <!-- Nav Item - UMKM LIST -->
        <li class="nav-item">
            <a class="nav-link" href="<?= base_url('/admin/katalog/sub') ?>">
                <i class="fas fa-fw fa-suitcase"></i>
                <span>Sub Kategori List</span></a>
        </li>
        <!-- Nav Item - UMKM LIST -->
        <li class="nav-item">
            <a class="nav-link" href="<?= base_url('/admin/katalog/produk') ?>">
                <i class="fas fa-box"></i>
                <span>Produk List</span></a>
        </li>


    <?php endif; ?>
    <?php if (in_groups('umkm')) : ?>
        <hr class="sidebar-divider">
        <!-- Heading -->
        <div class="sidebar-heading">
            Dasbor
        </div>

        <!-- Nav Item - Profile Saya -->
        <li class="nav-item">
            <a class="nav-link" href="<?= base_url('/umkm/produk/index') ?>">
                <i class="fas fa-fw fa-box"></i>
                <span>Produk</span></a>
        </li>


    <?php endif; ?>
    <hr class="sidebar-divider">
    <!-- Heading -->
    <div class="sidebar-heading">
        Profile
    </div>

    <!-- Nav Item - Profile Saya -->
    <li class="nav-item">
        <a class="nav-link" href="<?= base_url('/profile') ?>">
            <i class="fas fa-fw fa-user"></i>
            <span>Profile Saya</span></a>
    </li>

    <!-- Nav Item - Profile Edit -->
    <li class="nav-item">
        <a class="nav-link" href="<?= base_url('/profile/edit') ?>">
            <i class="fas fa-fw fa-user-edit"></i>
            <span>Edit Profile</span></a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Nav Item - Logout -->
    <li class="nav-item">
        <a class="nav-link" href="<?= base_url('logout'); ?>">
            <i class="fas fa-fw fa-sign-out-alt"></i>
            <span>Keluar</span></a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>