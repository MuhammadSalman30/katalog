<?= $this->extend('beranda/template/index'); ?>

<?= $this->section('page-Content'); ?>

<div class="container-fluid contact py-5 my-5">
    <div class="container py-5">
        <div class="p-5 bg-light rounded ">
            <div class="row g-4 justify-content-center">
                <div class="col-12">
                    <div class="text-center mx-auto" style="max-width: 700px;">
                        <h1 class="text-primary">Galeri UMKM Mekarsari</h1>
                    </div>
                </div>
                <?php foreach($gambar as $kat) : ?>
                <div class="col-md-6 col-lg-4 col-xl-3">
                    <div class="rounded position-relative fruite-item">
                        <div class="fruite-img">
                            <img src="<?=base_url('beranda/img/'). $kat['nama_gambar']?>" class="img-fluid w-100 rounded-top" alt="">
                        </div>
                        <div class="p-4 border border-secondary border-top-0 rounded-bottom">
                            <h4 class="text-center" style="font-size: 14pt"><?= $kat['nama_keg']?></h4>
                            <p style="font-size: 10pt"><?= $kat['ket_gambar']?></p>
                            <p style="font-size: 10pt"><?= $kat['tanggal_gambar']?></p>
                            <div class="d-flex justify-content-end flex-lg-wrap">
                                <button class="btn border border-secondary rounded-pill px-3 text-primary" data-bs-toggle="modal" data-bs-target="#searchModal<?= $kat['id'] ?>">
                                    Lihat
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?php foreach($gambar as $kat) : ?>
<div class="modal fade" id="searchModal<?= $kat['id'] ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-lg"> <!-- Mengganti ukuran modal -->
        <div class="modal-content rounded">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel"><?= $kat['nama_keg'] ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-0 m-3">
                <div class="ratio ratio-16x9">
                    <img src="<?= base_url('beranda/img/') . $kat['nama_gambar'] ?>" class="img-fluid rounded" alt="">
                </div>   
            </div>
        </div>
    </div>
</div>



<?php endforeach; ?>


<?= $this->endSection(); ?>