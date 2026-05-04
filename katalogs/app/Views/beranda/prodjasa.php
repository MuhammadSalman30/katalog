<?= $this->extend('beranda/template/index'); ?>

<?= $this->section('page-Content'); ?>


<!-- Produk Dan Jasa-->
<div class="container-fluid fruite py-5 my-2">
    <div class="container py-5 my-4">
        <div class="text-center">
            
        <h1 class="mb-4 text-primary ">Daftar Produk & Jasa</h1>
        </div>
        <div class="row g-4">
            <div class="col-lg-12">
                <div class="row g-4 mb-4">
                    <div class="col-lg-3">
                        <form action="<?= base_url('produk') ?>" method="GET" class="input-group w-100 mx-auto d-flex">
                            <input type="search" name="produk" class="form-control border-2 border-secondary w-100 px-3 rounded-pill" placeholder="Cari Produk" aria-describedby="search-icon-1">
                            <button id="search-icon-1" class="btn btn-primary border border-secondary py-3 px-4 position-absolute rounded-pill text-white d-flex align-items-center justify-content-center" style="bottom: 0; right: 0; height: 100%;"><i class="fa fa-search" type="submit"></i></button>
                        </form>
                    </div>
                    <div class="col-6"></div>
                </div>
                <div class="row g-4">
                   <div class="col-lg-2">
                        <div class="row g-4">
                            <div class="col-lg-12">
                                <div class="mb-3">
                                    <h4>Kategori</h4>
                                    <ul class="list-unstyled fruite-categorie">
                                        <?php foreach ($kategori as $kat) : ?>
                                            <li>
                                                <div class="d-flex justify-content-between align-items-center fruite-name fw-bold">
                                                    <a href="<?= base_url('produk?kategori=' . $kat['kategori']) ?>" >
                                                        <?= $kat['kategori'] ?>
                                                    </a>
                                                    <button class="btn btn-sm btn-link" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?= $kat['id_kat'] ?>">
                                                        <i class="bi bi-chevron-down"></i>
                                                    </button>
                                                </div>
                                                <div class="collapse" id="collapse<?= $kat['id_kat'] ?>">
                                                    <ul>
                                                        <?php foreach ($subkul as $sub) : ?>
                                                            <?php if ($sub['id_kat'] === $kat['id_kat']) : ?>
                                                                <li><a class="text-secondary" href="<?= base_url('produk?subkategori=' . $sub['subkat']) ?>">
                                                                        <?= $sub['subkat'] ?></a></li>
                                                            <?php endif; ?>
                                                        <?php endforeach; ?>
                                                    </ul>
                                                </div>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-10">
                        <div class="row g-4 justify-content-center">
                            <?php if (!empty($pesan)) : ?>
                                <div class="alert alert-warning col-lg-5" role="alert">
                                    <?= $pesan ?>
                                </div>
                            <?php endif; ?>

                            <?php foreach ($tab1 as $pr) : ?>
                                <div class="col-lg-4 col-xl-2 col-md-3 col-4">
                                    <div class="rounded position-relative border border-secondary fruite-item d-flex flex-column h-100" data-bs-toggle="modal" data-bs-target="#detailProdukModal<?= $pr['id_produk'] ?>">
                                        <div class="fruite-img ">
                                            <img src="<?php 
                                            if($pr['img_produk'] ){
                                            echo $pr['img_produk'];
                                            } else {
                                            echo base_url('img/produk/default.jpg');
                                            }?>" class="img-fluid w-100 rounded-top" alt="">
                                            

                                        </div>
                                        <div class="ps-2 text-center">
                                                
                                            <p class="ps-1 start-0 pb-0 top-2 text-primary border rounded bg-white opacity-75 w-auto bottom-0 start-0" style="font-size: 7pt; font-weight: bold; display: inline-block; margin-top:2px;">
                                                <?php
                                                
                                                if (strlen($pr['nama_umkm'])> 10){
                                                 echo substr($pr['nama_umkm'], 0, 10) . "..."; 
                                                 } else {
                                                 echo $pr['nama_umkm'] ? $pr['nama_umkm'] : "Nama UMKM"; 
                                                     
                                                 }
                                                 ?>&nbsp;
                                            </p>
                                        </div>
                                        
                                        <div class="p-0 border-top-0 mb-2 rounded-bottom flex-grow-1 ">
                                            <h4 class="text-center m-0" style="font-size: 10pt">
                                                <?php
                                                if (strlen($pr['nama_produk']) > 10) {
                                                    echo ucwords(substr($pr['nama_produk'], 0, 10) . "..");
                                                } else {
                                                    echo $pr['nama_produk'];
                                                } ?>
                                            </h4>
                                    
                                            <p class="text-dark text-center fw-bold m-1 " style="font-size: 8pt">
                                                Rp<?= $harga_format = number_format($pr['harga_produk'], 0, ',', '.'); ?>
                                            </p>
                                            <!--REVISI TANGGAL 30 AGUSTUS 2024-->
                                            <!--<p style="font-size: 10pt" class="px-2 text-center">-->
                                            <!--        <?php-->
                                            <!--            if (strlen($pr['ket_produk']) > 40) {-->
                                            <!--                echo substr($pr['ket_produk'], 0, 40) . "...";-->
                                            <!--            } else {-->
                                            <!--                echo $pr['ket_produk'];-->
                                            <!--            } ?>-->
                                            <!--</p>-->
                                        </div>
                                        <!--<div class="mt-0">-->
                                        <!--    <div class="d-flex justify-content-end mb-2 me-2">-->
                                        <!--        <a data-bs-toggle="modal" data-bs-target="#detailProdukModal<?= $pr['id_produk'] ?>" class="btn btn-sm border border-secondary px-2 text-primary" style="font-size:8pt;">-->
                                        <!--            Detail</a>-->
                                        <!--    </div>-->
                                        <!--</div>-->
                                    </div>

                                </div>
                            <?php endforeach; ?>
                            <div class="pagination d-flex justify-content-center mt-5">
                                <?= $pager->links() ?>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Fruits Shop End-->

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<?php foreach ($tab1 as $product) : ?>
<div class="modal fade" id="detailProdukModal<?= $product['id_produk'] ?>" tabindex="-1" aria-labelledby="editProdukModalLabel<?= $product['id_produk'] ?>" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editProdukModalLabel<?= $product['id_produk'] ?>">Detail Produk</h5>
                <button type="button" class="btn btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <ul class="nav nav-tabs mb-3" id="tabContent">
                    <li class="nav-item">
                        <a class="nav-link active" id="detail-tab" data-bs-toggle="tab" href="#detail-<?= $product['id_produk'] ?>" role="tab">Detail</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="testimoni-tab" data-bs-toggle="tab" href="#testimoni-<?= $product['id_produk'] ?>" role="tab">Testimoni</a>
                    </li>
                </ul>
                <div class="tab-content">
                    <!-- Detail Produk -->
                    <div class="tab-pane fade show active" id="detail-<?= $product['id_produk'] ?>" role="tabpanel">
                        <div class="row justify-content-center mb-2">
                            <div class="col-lg-4 col-6">
                                <!-- Carousel -->
                                <div id="carouselExample<?= $product['id_produk'] ?>" class="carousel slide" data-bs-ride="carousel" data-bs-interval="2000">
                                    <div class="carousel-inner">
                                        <div class="carousel-item active fruite-img">
                                            <img src="<?= base_url() . $product['img_produk'] ?>" class="img-fluid blur-img" alt="" data-bs-toggle="modal" data-bs-target="#fullscreenModal" data-src="<?= base_url() . $product['img_produk'] ?>">
                                        </div>
                                        <?php if ($product['img_produk2']) :?>
                                            <div class="carousel-item fruite-img">
                                                <img src="<?= base_url() . $product['img_produk2'] ?>" class="img-fluid blur-img" alt="" data-bs-toggle="modal" data-bs-target="#fullscreenModal" data-src="<?= base_url() . $product['img_produk2'] ?>">
                                            </div>
                                        <?php endif;?>
                                        <?php if ($product['img_produk3']) :?>
                                            <div class="carousel-item fruite-img">
                                                <img src="<?= base_url() . $product['img_produk3'] ?>" class="img-fluid blur-img" alt="" data-bs-toggle="modal" data-bs-target="#fullscreenModal" data-src="<?= base_url() . $product['img_produk3'] ?>">
                                            </div>
                                        <?php endif;?>
                                    </div>
                                    <button class="carousel-control-prev transparent-control" type="button" data-bs-target="#carouselExample<?= $product['id_produk'] ?>" data-bs-slide="prev">
                                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                        <span class="visually-hidden">Previous</span>
                                    </button>
                                    <button class="carousel-control-next transparent-control" type="button" data-bs-target="#carouselExample<?= $product['id_produk'] ?>" data-bs-slide="next">
                                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                        <span class="visually-hidden">Next</span>
                                    </button>
                                </div>

                                <div class="col-12 text-center mt-1 text-dark" style="font-size:10pt;">
                                    <strong><p><?= ucwords($product['nama_produk']) ?></p></strong>
                                </div>
                            </div>

                            <div class="col-lg-8 row">
                                <div class="col-12">
                                    <table class="table table-borderless mb-4" style="font-size:9pt;">
                                        <tbody>
                                            <tr>
                                                <td class="m-0 p-0">UMKM</td>
                                                <td class="m-0 p-0">&nbsp;&nbsp; </td>
                                                <td class="m-0 p-0 text-dark"><a href="<?= base_url('umkm/') . $product['username'] ?>"><?= $product['nama_umkm']?></a></td>
                                            </tr>
                                            <tr>
                                                <td class="m-0 p-0">Kategori</td>
                                                <td class="m-0 p-0">&nbsp;&nbsp; </td>
                                                <td class="m-0 p-0 text-dark"> <?= $product['subkat'] ?> (<?= $product['kategori'] ?>)</td>
                                            </tr>
                                            <tr>
                                                <td class="m-0 p-0">Harga</td>
                                                <td class="m-0 p-0">&nbsp;</td>
                                                <td class="m-0 p-0 text-dark">Rp<?= number_format($product['harga_produk'], 0, ',', '.'); ?>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="m-0 p-0">Stok</td>
                                                <td class="m-0 p-0">&nbsp;&nbsp; </td>
                                                <td class="m-0 p-0 text-dark"><?= number_format($product['stok_produk'], 0, ',', '.'); ?></td>
                                            </tr>
                                            <tr>
                                                <td class="m-0 p-0">Deskripsi</td>
                                                <td class="m-0 p-0">&nbsp;&nbsp; </td>
                                                <td class="m-0 p-0 text-dark"><?= ucfirst($product['ket_produk']) ?></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Testimoni -->
                    <div class="tab-pane fade" id="testimoni-<?= $product['id_produk'] ?>" role="tabpanel">
                        <div class="row">
                            <div class="col-12">
                                <h4>Testimoni Pelanggan</h4>
                                <ul class="list-group">
                                    <!-- Contoh testimoni -->
                                    <?php if (!empty($product['testimoni'])): ?>
                                        <?php foreach ($product['testimoni'] as $testi): ?>
                                            <li class="list-group-item pt-0">
                                                <div class="rating">
                                                    <?php
                                                    $bintangPenuh = floor($testi['bintang']);
                                                    $bintangSetengah = ($testi['bintang'] - $bintangPenuh) >= 0.5 ? 1 : 0;
            
                                                    echo str_repeat('<i class="fas fa-star"></i>', $bintangPenuh);
            
                                                    if ($bintangSetengah) {
                                                        echo '<i class="fas fa-star-half-alt"></i>';
                                                    }
            
                                                    if ($testi['bintang'] < 5 && $testi['bintang'] != 4.5) {
                                                        $bintangKosong = 5 - ($bintangPenuh + $bintangSetengah);
                                                        echo str_repeat('<i class="far fa-star"></i>', $bintangKosong);
                                                    }
                                                    ?>
                                                </div>
                                                <strong><?= $testi['nama_cus'] ?></strong>
                                                <p><?= $testi['ket_testi'] ?></p>
                                            </li>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <li class="list-group-item pb-1">Belum ada testimoni untuk produk ini.</li>
                                    <?php endif; ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <?php
                if ($product['notlp']) {
                    if (substr($product['notlp'], 0, 1) === '0') {
                        $notlp = substr($product['notlp'], 1);
                        $notlp = '62' . $notlp;
                    } ?>
                    <a type="button" 
   href="https://api.whatsapp.com/send/?phone=<?= $notlp ?>&text=Halo%2C%20saya%20tertarik%20dengan%20produk%20<?= urlencode($product['nama_produk']) ?>.%20Berikut%20gambarnya%3A%20<?= urlencode(base_url($product['img_produk'])) ?>&type=phone_number&app_absent=0" class="btn btn-primary">Beli <i class="fab fa-whatsapp fa-lg"></i></a>

                <?php } ?>
            </div>
        </div>
    </div>
</div>
<?php endforeach; ?>

<!-- Modal Fullscreen Gambar -->
<div class="modal fade" id="fullscreenModal" tabindex="-1" aria-labelledby="fullscreenModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-fullscreen">
        <div class="modal-content">
            <div class="modal-body d-flex align-items-center">
                <div class="input-group w-75 mx-auto d-flex">
                    <div class="fruite-img">
                        <img id="fullscreenImage" src="" class="img-fluid w-100 rounded" alt="">
                    </div>
                </div>  
            </div>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var fullscreenModal = document.getElementById('fullscreenModal');
    var fullscreenImage = document.getElementById('fullscreenImage');
    
    document.querySelectorAll('[data-bs-toggle="modal"][data-bs-target="#fullscreenModal"]').forEach(function (element) {
        element.addEventListener('click', function () {
            fullscreenImage.src = this.getAttribute('data-src');
        });
    });
});
</script>

<style>


    .transparent-control .carousel-control-prev-icon,
    .transparent-control .carousel-control-next-icon {
        filter: opacity(50%);
        background-color: rgba(0, 0, 0, 0.3);
        border-radius: 50%;
    }

    .blur-img {
        filter: blur(5px);
        transition: filter 0.5s ease;
    }

    .carousel-item.active .blur-img {
        filter: none;
    }

    .rating {
        color: #FFD700;
        font-size: 1rem;
    }

    .rating i {
        margin-right: 2px;
    }
</style>

   


<?= $this->endSection(); ?>