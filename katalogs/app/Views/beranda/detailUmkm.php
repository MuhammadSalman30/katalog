<?= $this->extend('beranda/template/index'); ?>
<?= $this->section('page-Content'); ?>
<div class="container-fluid py-4 mt-5">
	<div class="container py-4 mt-5">
		<div class="row g-4 mb-5">
			<div class="col-lg-12 col-xl-12">
				<?php foreach ($umkm as $pr) : ?>
				<div class="row g-4 justify-content-center">
					<div class="col-lg-3 mx-5">
						<div class="">
							<a href="#">
								<center><img src="<?= base_url('') . $pr['user_img'] ?>" class="img-fluid " alt="Image"></center>
							</a>
						</div>
					</div>
					<div class="col-lg-6">
						<h4 class="fw-bold mb-3 text-center"><?= $pr['nama_umkm'] ?></h4>
						<table class="table table-borderless text-dark mb-4">
							<tbody>
								<tr>
									<td><i class="fas fa-user fa-xl text-secondary"></i></td>
									<td>: <?= ucwords($pr['fullname']) ?></td>
								</tr>
								<tr>
									<td><i class="fas fa-address-book text-secondary"></i></td>
									<td>: <?= $pr['notlp'] ?></td>
								</tr>
								<tr>
									<td><i class="fab fa-instagram fa-xl text-secondary"></i></td>
									<td>: 
										<?php 
											if (empty($pr['ig_user'])) {
											echo "belum tersedia";
											} 
											    echo '<a href="https://instagram.com/'.$pr['ig_user'].'" >'.$pr['ig_user'].'</a>';
											?> 
									</td>
								</tr>
								<tr>
									<td><i class="fas fa-map-marker-alt fa-xl text-secondary"></i></td>
									<td>: <?= $pr['alamat'] ?></td>
								</tr>
							</tbody>
						</table>
<?php
if (empty($pr['notlp'])) {
    $ntlp = 'Nomor telepon tidak tersedia'; // Atau berikan nilai default jika kosong
} elseif (substr($pr['notlp'], 0, 1) == '0') {
    $ntlp = '62' . substr($pr['notlp'], 1);
} elseif (substr($pr['notlp'], 0, 2) == '62') {
    $ntlp = $pr['notlp']; // Jika sudah dalam format 62, gunakan nomor apa adanya
} else {
    $ntlp = '62' . $pr['notlp'];
}
?>

						<a href="https://wa.me/<?= $ntlp?>" class="btn border border-secondary rounded-pill px-4 py-2 mb-4 text-primary"><i class="fab fa-whatsapp me-2 text-primary"></i>Pesan Via Whatssapp</a>
					</div>
				</div>
				<?php endforeach; ?>
			</div>
			<div class="row g-4 justify-content-center">
				<div class="col-lg-8 py-5" >
					<div class="row g-4 justify-content-center">
						<?php foreach ($umkm as $pr) : ?>
						<center>
							<h2>
								Daftar Produk 
							</h2>
						</center>
						<?php endforeach; ?>
						<?php foreach ($produk as $pr) : ?>
						<div class="col-md-6 col-lg-6 col-xl-3 col-4 mt-4 m-0 px-2" data-bs-toggle="modal" data-bs-target="#detailProdukModal<?= $pr['id_produk'] ?>">
							<div class="rounded position-relative fruite-item">
								<div class="fruite-img">
									<img src=" <?= base_url() . $pr['img_produk'] ?>" class="img-fluid w-100 rounded-top" alt="">
								</div>
								<div class="py-4  border border-secondary border-top-0 rounded-bottom text-dark">
									<?php
										$nama_produk = $pr['nama_produk'];
										if (strlen($nama_produk) > 10) {
										    echo '<p class="text-center m-0 p-0 text-dark" style="font-size: 10pt; font-weight: bold; ">' . substr($nama_produk, 0, 10) . '..</p>';
										} else {
										    echo '<p class="text-center m-0 p-0 text-dark" style="font-size: 10pt; font-weight: bold; ">' . $nama_produk . '</p>';
										}
										?>
									<p class="text-dark text-center py-0 fw-bold mb-0" style="font-size:8pt">
										Rp. <?= $harga_format = number_format($pr['harga_produk'], 0, ',', '.'); ?>
									</p>
									<div class="d-flex justify-content-end flex-lg-wrap mt-2">
										<?php
											if ($pr['notlp']) {
											    if (substr($pr['notlp'], 0, 1) === '0') {
											        $notlp = substr($pr['notlp'], 1);
											
											        $notlp = '62' . $notlp;
											    } ?>
										<?php } ?>
									</div>
								</div>
							</div>
						</div>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!--Modal-->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<?php foreach ($produk as $product) : ?>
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
                    <a type="button" href="https://api.whatsapp.com/send/?phone=<?= $notlp ?>&text=Apakah%20produk%20<?= $product['nama_produk'] ?>%20masih%20ada%3F&type=phone_number&app_absent=0" class="btn btn-primary">Beli <i class="fab fa-whatsapp fa-lg"></i></a>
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