<?= $this->extend('beranda/template/index'); ?>

<?= $this->section('page-Content'); ?>

<!-- Hero Start -->
<div class="container-fluid py-3 mb-0 pt-4 mt-4">
    <div class="container py-3 mt-4 pt-4">
        <div class="row g-5 align-items-center mt-1 ">
            <div class="col-md-12 col-lg-5">
                <h5 class="mb-3 text-dark" style="font-size:16pt;">Inovasi Lokal, Kualitas Terpercaya</h5>
                <h1 class="mb-5 display-3 text-primary" style="font-size:30pt;">Selamat Berbelanja &amp; Jelajahi Produk UMKM Mekarsari</h1>
                <div class="position-relative mx-auto">
                    <form action="<?= base_url('produk') ?>" method="GET">
                        <input type="search" name="keyword" class="form-control border-2 border-secondary w-75 py-3 px-4 rounded-pill" placeholder="Cari Produk & UMKM" aria-describedby="search-icon-1">
                        <button type="submit" class="btn btn-primary border-2 border-secondary py-3 px-4 position-absolute rounded-pill text-white h-100" style="top: 0; right: 25%;">
                            <i class="fa fa-search" type="submit"></i>
                        </button>
                    </form>
                </div>
            </div>
            <div class="col-md-12 col-lg-7">
                <div id="carouselId" class="carousel slide position-relative" data-bs-ride="carousel">
                    <div class="carousel-inner" role="listbox">
                        <?php if (!empty($gambarList)): ?>
                            <?php foreach ($gambarList as $index => $gambar): ?>
                                <div class="carousel-item rounded <?= $index === 0 ? 'active' : '' ?>">
                                    <img src="<?= base_url('beranda/img/' . $gambar['nama_gambar']); ?>" class="img-fluid w-100 h-100 bg-secondary rounded" alt="<?= $gambar['nama_gambar']; ?>">
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="carousel-item rounded active">
                                <img src="<?= base_url('/img/defolt.jpg'); ?>" class="img-fluid w-100 h-100 bg-secondary rounded" alt="Default slide">
                            </div>
                        <?php endif; ?>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselId" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carouselId" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </div>

        </div>
    </div>
</div>
<!-- Hero End -->

<!-- Kategori -->
<div class="container-fluid fruite py-0 mb-5">
    <div class="container py-0 mb-5">
        <div class="tab-class text-center">
            <div class="row g-4">
                <div class="col-md-12 text-center mb-5">
                    <h1>Kategori</h1>
                </div>
            </div>
            <div class="tab-content mb-5">
                <div id="tab-1" class="tab-pane fade show p-0 active">
                    <div class="row g-4">
                        <div class="col-lg-12">
                            <div class="row g-4 justify-content-center">
                                <?php foreach ($kategori as $k) : ?>
                                    <div class="col-md-2 col-lg-2 mb-2 col-xl-2 col-6">
                                        <div class="rounded position-relative border border-secondary fruite-item justify-content-center">
                                            <a href="<?= base_url('produk?kategori=') . urlencode($k['kategori']) ?>">
                                                <div class="fruite-img">
                                                    <img src="<?= base_url($k['img_kategori']) ?>" class="img-fluid w-100 rounded-top" alt="">
                                                </div>
                                                <div class="p-4 border-top-0 rounded-bottom">
                                                    <h4><?= $k['kategori'] ?></h4>
                                                    <div class="d-flex justify-content-center flex-lg-wrap">
                                                        <a href="<?= base_url('produk?kategori=') . urlencode($k['kategori']) ?>" class="btn border border-secondary rounded-pill px-3 text-primary">Lihat</a>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Kategori -->

<!-- UMKM -->
<div class="container-fluid banner bg-primary py-5">
    <div class="container py-5">
        <div class="tab-class text-center">
            <div class="row g-4">
                <div class="col-md-12 text-center mb-5">
                    <h1 class="text-white">UMKM</h1>
                </div>
            </div>
            <div class="tab-content">
                <div id="tab-1" class="tab-pane fade show p-0 active">
                    <div class="horizontal-scroll row g-4">
                        <div class="row g-3">
                            <?php foreach ($q_kul as $k) : ?>
                                <div class="col-md-4 col-lg-2 mb-4 col-xl-2 col-6">
                                    <div class="rounded position-relative border border-white fruite-item bg-white">
                                        <a href="<?= base_url('umkm/') . urlencode($k['username']) ?>">
                                            <div class="fruite-img">
                                                <img src="<?= base_url($k['user_img']) ?>" class="img-fluid w-100 rounded-top" alt="">
                                            </div>
                                            <div class="p-4 border-top-0 rounded-bottom">
                                                <p class="text-center text-dark fw-bold fs-5">
                                                    <?php
                                                    if ($k['nama_umkm']) {
                                                        $nama_umkm = $k['nama_umkm'];
                                                        $kata = explode(' ', $nama_umkm);
                                                        // Memisahkan kata-kata
                                                        if (count($kata) > 1) {
                                                            echo $kata[0] . ' </br>' . $kata[1]; // Menampilkan dua kata pertama
                                                        } else {
                                                            echo $nama_umkm . '</br> &nbsp;'; // Menampilkan seluruh nama jika kurang dari atau sama dengan 2 kata
                                                        }
                                                    } else {
                                                        echo "Brand UMKM";
                                                    }
                                                    ?>
                                                </p>
                                                <p>
                                                    <?php if($k['fullname']):?>
                                                    <?= explode(' ', trim($k['fullname']))[0]; ?>
                                                    <?php elseif(!$k['fullname']) : ?>
                                                    Nama Pemilik
                                                    <?php  endif?>
                                                    </p>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="tab-class text-center pt-2 mt-3">
            <div class="row g-4 justify-content-end">
                <div class="col-md-6 col-lg-4 mb-4 col-xl-3 col-6 text-end">
                    <div class="d-flex justify-content-center flex-lg-wrap">
                        <a href="<?= base_url('/umkms'); ?>" class="btn text-dark  border border-secondary rounded-pill px-3">
                            Lihat Selengkapnya
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End UMKM -->

<!-- Tujuan Start -->
<div class="container-fluid featurs py-5">
    <div class="container py-5">
        <div class="row g-3">
            <div class="col-md-12 text-center mb-5" >
                <h1 >Misi UMKM Mekarsari</h1>
            </div>
            <div class="col-md-6 col-lg-4 col-6">
                <div class="featurs-item text-center rounded bg-light p-4">
                    <div class="featurs-icon btn-square rounded-circle bg-secondary mb-5 mx-auto">
                        <i class="fas fa-network-wired fa-3x text-white"></i>
                    </div>
                    <div class="featurs-content text-dark fw-bold text-center">
                        <p class="mb-0">Mencetak 4.000 wirausaha di Kelurahan Mekarsari
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 col-6">
                <div class="featurs-item text-center rounded bg-light p-4">
                    <div class="featurs-icon btn-square rounded-circle bg-secondary mb-5 mx-auto">
                        <i class="fas fa-handshake fa-3x text-white"></i>
                    </div>
                    <div class="featurs-content text-dark fw-bold text-center">
                        <p class="mb-0">Menjadi wadah sinergitas antar para pelaku usaha di Kelurahan Mekarsari</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 col-6">
                <div class="featurs-item text-center rounded bg-light p-4">
                    <div class="featurs-icon btn-square rounded-circle bg-secondary mb-5 mx-auto">
                        <i class="fas fa-bullhorn fa-3x text-white"></i>
                    </div>
                    <div class="featurs-content text-dark fw-bold text-center">
                        <p class="mb-0">Memperluas pemasaran bagi para pelaku usaha di Kelurahan Mekarsari
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 col-6">
                <div class="featurs-item text-center rounded bg-light p-4">
                    <div class="featurs-icon btn-square rounded-circle bg-secondary mb-5 mx-auto">
                        <i class="fas fa-chart-line fa-3x text-white"></i>
                    </div>
                    <div class="featurs-content text-dark fw-bold text-center">
                        <p class="mb-0">Meningkatkan kesejahteraan dan kemandirian pelaku usaha di Kelurahan
                            Mekarsari
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 col-6">
                <div class="featurs-item text-center rounded bg-light p-4">
                    <div class="featurs-icon btn-square rounded-circle bg-secondary mb-5 mx-auto">
                        <i class="fas fa-chalkboard-teacher fa-3x text-white"></i>
                    </div>
                    <div class="featurs-content text-dark fw-bold text-center">
                        <p class="mb-0">Mengadakan pembinaan bagi calon pengusaha baru di lingkungan kecamatan
                            Mekarsari
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 col-6">
                <div class="featurs-item text-center rounded bg-light p-4">
                    <div class="featurs-icon btn-square rounded-circle bg-secondary mb-5 mx-auto">
                        <i class="fas fa-users fa-3x text-white"></i>
                    </div>
                    <div class="featurs-content text-dark fw-bold text-center">
                        <p class="mb-0">Menjadi fasilitator pelatihan dan memberikan informasi dalam dunia usaha 
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Tujuan End -->

<?= $this->endSection(); ?>
