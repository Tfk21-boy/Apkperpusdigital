
<!-- Header Instansi -->
    <div class="card mb-4">
        <div class="card-body d-flex align-items-center" style="background-color: #FFC300; color: black;">
            <img src="assets/img/dprd.jpg" alt="Logo DPRD" 
                style="height: 60px; margin-right: 15px; border-radius: 50%; border: 2px solid white;">
            <div>
                <h4 class="mb-0">Perpustakaan DPRD Provinsi Jawa Barat</h4>
                <small>Jl. Diponegoro No. 27, Bandung, Jawa Barat 40115</small>
            </div>
        </div>
    </div>
<!-- Selamat Datang Card (Ditambahkan dari gambar) -->
<div class="card mb-4">
    <div class="card-body">
        <h4 class="mb-2">Selamat Datang <strong><?php echo htmlspecialchars($_SESSION['user']['nama']); ?></strong></h4>
        <p>Anda login sebagai <strong><?php echo ucfirst($_SESSION['user']['level']); ?></strong>. Anda memiliki akses penuh terhadap sistem.</p>
        <?php
        // Tampilkan notifikasi hanya untuk admin atau petugas
        if ($_SESSION['user']['level'] == 'admin' || $_SESSION['user']['level'] == 'petugas') {
            $cekNotif = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM peminjaman WHERE notifikasi = 'belum'");
            $jumlahNotif = mysqli_fetch_assoc($cekNotif)['total'];

            if ($jumlahNotif > 0) {
                echo '
                <div class="alert alert-warning mt-3" style="border-radius: 8px;">🔔 Ada <strong>' . $jumlahNotif . '</strong> peminjaman baru yang belum dicek.</div>';
            }
        }
        ?>
    </div>
</div>
<!-- Etalase Buku -->
<!-- Etalase Buku Horizontal Scroll -->
<div class="slider-container mb-4 mt-4">
    <div class="slider-track">
        <?php
        // Ambil data buku sekali
        $queryEtalase = mysqli_query($koneksi, "SELECT * FROM buku LIMIT 6");
        $bukuList = [];
        while ($buku = mysqli_fetch_array($queryEtalase)) {
            $bukuList[] = $buku;
        }

        // Tampilkan 2x agar bisa infinite scroll
        for ($i = 0; $i < 2; $i++) {
            foreach ($bukuList as $buku) {
                $cover = !empty($buku['cover']) ? $buku['cover'] : 'default.jpg';
        ?>
            <div class="card book-card">
                <img src="assets/uploads/buku/<?php echo $cover; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($buku['judul']); ?>">
                <div class="card-body p-2">
                    <h6 class="card-title text-center" style="font-size: 14px;"><?php echo htmlspecialchars($buku['judul']); ?></h6>
                </div>
            </div>
        <?php
            }
        }
        ?>
    </div>
</div>

<?php
$level = $_SESSION['user']['level'];
if ($level == 'admin' || $level == 'petugas') {
?>
<!-- Cards Section -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card bg-primary text-white mb-4">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="fs-2 fw-bold">
                        <?php echo mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM kategori")); ?>
                    </div>
                    <div>Total Kategori</div>
                </div>
                <i class="fas fa-tags fa-2x"></i>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link" href="?page=kategori">View Details</a>
                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card bg-warning text-white mb-4">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="fs-2 fw-bold">
                        <?php echo mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM buku")); ?>
                    </div>
                    <div>Total Buku</div>
                </div>
                <i class="fas fa-book fa-2x"></i>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link" href="?page=buku">View Details</a>
                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card bg-success text-white mb-4">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="fs-2 fw-bold">
                        <?php echo mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM ulasan")); ?>
                    </div>
                    <div>Total Ulasan</div>
                </div>
                <i class="fas fa-comments fa-2x"></i>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link" href="?page=ulasan">View Details</a>
                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card bg-danger text-white mb-4">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="fs-2 fw-bold">
                        <?php echo mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM user")); ?>
                    </div>
                    <div>Total User</div>
                </div>
                <i class="fas fa-users fa-2x"></i>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link" href="?page=manajemen_user">View Details</a>
                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
            </div>
        </div>
    </div>
</div>
<?php } ?>


<!-- Recent Reviews Section (Modern Card Style) -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Ulasan Terbaru</h5>
        <a href="?page=ulasan" class="btn btn-sm btn-primary">Lihat Semua</a>
    </div>
    <div class="card-body">
        <?php
        $query = mysqli_query($koneksi, "SELECT ulasan.*, user.nama, user.username, buku.judul, buku.cover 
                                 FROM ulasan 
                                 LEFT JOIN user ON user.id_user = ulasan.id_user 
                                 LEFT JOIN buku ON buku.id_buku = ulasan.id_buku
                                 ORDER BY ulasan.id_ulasan DESC LIMIT 5");
        while($data = mysqli_fetch_array($query)){
        ?>
        <div class="review-card d-flex justify-content-between align-items-start mb-3 p-3 border rounded shadow-sm">
            <div class="d-flex flex-grow-1">
                <?php 
                $username = $data['username'];
                $fotoPath = 'assets/uploads/profiles/' . $username . '.jpg';
                $foto = file_exists($fotoPath) ? $fotoPath : 'assets/img/avatar.png';

                // Cover buku
                $coverFile = $data['cover'];
                $coverPath = 'assets/uploads/buku/' . $coverFile;
                $cover = (!empty($coverFile) && file_exists($coverPath)) ? $coverPath : 'assets/uploads/buku/default.png';
                ?>
                <img src="<?= $foto ?>" alt="Avatar" class="review-avatar me-3" style="width:40px;height:40px;border-radius:50%;object-fit:cover;">
                <div>
                    <div class="fw-semibold"><?= htmlspecialchars($data['nama']) ?></div>
                    <div class="text-muted small">Buku: <?= htmlspecialchars($data['judul']) ?></div>
                    <div class="review-content text-muted small mt-2">
                        <?= nl2br(htmlspecialchars(strlen($data['ulasan']) > 100 ? substr($data['ulasan'], 0, 100) . '...' : $data['ulasan'])) ?>
                    </div>
                    <div class="review-rating text-warning mt-1">
                        <?php 
                        for ($j = 1; $j <= 5; $j++) {
                            echo $j <= $data['rating'] ? '★' : '☆';
                        }
                        ?>
                    </div>
                </div>
            </div>
            <div>
                <img src="<?= $cover ?>" alt="Cover Buku" style="width:60px; height:80px; object-fit:cover; border-radius:6px;">
            </div>
        </div>

                <?php } ?>
            </div>
        </div>

<style>
    .review-card {
        border: 1px solid #e3e6f0;
        border-radius: 12px;
        padding: 16px;
        margin-bottom: 16px;
        background-color: #fff;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }
    .review-avatar {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        object-fit: cover;
        margin-right: 15px;
        border: 1px solid #ccc;
    }
    .review-header {
        display: flex;
        align-items: center;
        margin-bottom: 8px;
    }
    .review-name {
        font-weight: bold;
        font-size: 1rem;
        margin-bottom: 2px;
    }
    .review-book {
        font-size: 0.875rem;
        color: #6c757d;
    }
    .review-content {
        font-size: 0.95rem;
        margin: 10px 0;
        color: #333;
    }
    .review-rating {
        color: #FFD700;
        font-size: 1.2em;
    }

<!-- Etalase Buku Auto-Slide -->
    .slider-container {
        overflow: hidden;
        position: relative;
        width: 100%;
    }

    .slider-track {
        display: flex;
        width: max-content;
        animation: scroll-left 30s linear infinite;
    }

    @keyframes scroll-left {
        0% { transform: translateX(0); }
        100% { transform: translateX(-50%); }
    }

    .book-card {
        flex: 0 0 auto;
        width: 160px;
        margin-right: 15px;
    }

    .book-card img {
        height: 180px;
        object-fit: cover;
    }
</style>
