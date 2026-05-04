<?= $this->extend('beranda/template/index'); ?>

<?= $this->section('page-Content'); ?>


<!-- UMKMs-->
<div class="container-fluid fruite py-5 my-2">
    <div class="container py-5 my-4">
        <div class="text-center">
        <h1 class="mb-4 text-primary">Daftar UMKM</h1>
        </div>
        <div class="row g-4">
            <div class="col-lg-12">
                <div class="row g-4 mb-4">
                    <div class="col-xl-3">
                        <form action="<?= base_url('umkms') ?>" method="GET" class="input-group w-100 mx-auto d-flex">
                            <input type="search" name="username" class="form-control border-2 border-secondary w-100 px-5 rounded-pill" placeholder="Cari UMKM" aria-describedby="search-icon-1">
                            <button id="search-icon-1" class="btn btn-primary border border-secondary py-3 px-4 position-absolute rounded-pill text-white d-flex align-items-center justify-content-center" style="bottom: 0; right: 0; height: 100%;"><i class="fa fa-search" type="submit"></i></button>
                        </form>
                    </div>
                    <div class="col-6"></div>
                </div>
                <div class="row g-4 mt-4 justify-content-center">
                    
                    <div class="col-lg-11">
                        <div class="row g-4 justify-content-center">
                            <div class="row g-4 ">
                                
                               <?php if (session()->getFlashdata('error')): ?>
                                    <div class="alert alert-danger col-lg-5">
                                        <?= session()->getFlashdata('error'); ?>
                                    </div>
                                <?php elseif(!empty($pesan)) :?>
                                <div class="alert alert-warning col-lg-5" role="alert">
                                        <?= $pesan ?>
                                    </div>
                                <?php endif ; ?>
                                
                                <?php foreach ($users as $user) : ?>
                            
                                   <div class="col-md-3 col-lg-3 col-xl-3 col-6">
                                        <div class="rounded position-relative border border-secondary fruite-item">
                                            <a href="<?= base_url('umkm/') . $user['username'] ?>" class="text-decoration-none text-dark"> <!-- Tambahkan class untuk styling -->
                                                <div class="fruite-img">
                                                    <img src="<?= base_url('') . $user['user_img'] ?>" class="img-fluid w-100 rounded-top" alt="">
                                                </div>
                                                <div class="p-3 rounded-bottom justify-content-between">
                                                    <p class="text-center" style="font-size: 12pt; font-style: bold;">
                                                        <b><?= ucwords($user['nama_umkm'] ?: 'INI NAMA UMKM'); ?></b>
                                                    </p>
                                                    <table style="font-size: 10pt">
                                                        <tr style="vertical-align: top;">
                                                            <td><i class="fas fa-user fa-xs text-secondary"></i></td>
                                                            <td>: </td>
                                                            <td><?= ($user['fullname']); ?></td>
                                                        </tr>
                                                        <tr style="vertical-align: top;">
                                                            <td><i class="fab fa-instagram fa-xs text-secondary"></i></td>
                                                            <td>: </td>
                                                            <td>
                                                                <?php 
                                                                if (empty($user['ig_user'])) {
                                                                    echo "belum tersedia";
                                                                } else { ?>
                                                                    <a href="https://instagram.com/<?= $user['ig_user']?>" target="_blank"><?= substr($user['ig_user'], 0, 10)?>..</a>
                                                                <?php } ?>
                                                            </td>
                                                        </tr>
                                                        <tr style="vertical-align: top;">
                                                            <td><i class="fas fa-map-marker-alt fa-xs text-secondary"></i></td>
                                                            <td>: </td>
                                                            <td>
                                                                <?php 
                                                                echo (strlen($user['alamat']) > 50) ? substr($user['alamat'], 0, 47) . '<strong>...</strong>' : $user['alamat'];
                                                                ?>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </a>
                                            <div class="d-flex justify-content-end flex-lg-wrap py-3 px-3">
                                                <a href="<?= base_url('umkm/') . $user['username'] ?>" class="btn border border-secondary rounded-pill px-3 text-primary">Detail</a>
                                            </div>
                                        </div>
                                    </div>

                   
                                <?php endforeach; ?>
                            </div>
                            <div class="pagination d-flex justify-content-center">
                                <?= $pager->links() ?>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>