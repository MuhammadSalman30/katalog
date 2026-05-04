<style>
    .form-control{
        width:16rem;
    }
</style>
<div class="container-fluid fixed-top shadow">
    <div class="container ">
        
    
        <nav class="navbar navbar-light bg-white navbar-expand-xl">
            
                <img src="<?= base_url('img/KatalogLogo.png') ?>" alt="" class="img-fluid img-logo"></h1>
            
            <button class="navbar-toggler py-2 px-3" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="fa fa-bars text-primary"></span>
            </button>
            <div class="collapse navbar-collapse bg-white rounded" id="navbarCollapse">
                <div class="navbar-nav mx-auto">
                    <a href="<?= base_url('/'); ?>" class="nav-item nav-link">Beranda</a>
                    <a href="<?= base_url('produk'); ?>" class="nav-item nav-link">Produk &amp; Jasa</a>
                    <a href="<?= base_url('umkms'); ?>" class="nav-item nav-link">UMKM</a>
                    <div class="nav-item dropdown">
                                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Tentang</a>
                                <div class="dropdown-menu m-0 bg-secondary rounded-0">
                                    <a href="<?= base_url('tentang'); ?>" class="dropdown-item">Tentang UMKM</a>
                                    <a href="<?= base_url('kontak'); ?>" class="dropdown-item">Kontak UMKM</a>
                                    <a href="<?= base_url('galeri'); ?>" class="dropdown-item">Galeri UMKM</a>
                                </div>
                    </div>
                </div>
                <div class="d-flex m-3 justify-content-between rounded">
                    <div class="position-relative">
                        <form action="<?= base_url('produk') ?>" method="GET">
                            <input type="search" name="keyword" class="form-control border-2 border-secondary rounded-pill" placeholder="Cari Produk & UMKM" aria-describedby="search-icon-1">
                            <button type="submit" class="btn btn-primary border border-secondary py-3 px-4 position-absolute rounded-pill text-white d-flex align-items-center justify-content-start" style="bottom: 0; right: 0; height: 100%;"><i class="fa fa-search" type="submit"></i></button>
                        </form>
                    </div>
                    <a href="<?= base_url('/login') ?>" class="btn border border-secondary rounded-pill px-3 mx-2 text-primary ms-2"> Login
                    </a>
                </div>
            </div>
        </nav>
        </div>
</div>
<script>
    // Ambil URL saat ini
    var currentUrl = window.location.href;

    // Loop melalui setiap item navigasi
    var navItems = document.querySelectorAll('.nav-item');
    navItems.forEach(function(item) {
        // Ambil URL dari item navigasi
        var itemUrl = item.getAttribute('href');

        // Jika URL saat ini adalah sama dengan URL item navigasi atau URL item navigasi adalah sub-path yang tepat
        if (currentUrl === itemUrl || currentUrl.startsWith(itemUrl + "/")) {
            // Tambahkan kelas 'active' jika terdapat kemiripan
            item.classList.add('active');
        }
    });
</script>