<?php
// Ambil detail buku berdasarkan ID
$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT buku.*, kategori.kategori, kategori.rak FROM buku LEFT JOIN kategori ON buku.id_kategori = kategori.id_kategori WHERE id_buku = '$id'");
$data = mysqli_fetch_array($query);
$cover = !empty($data['cover']) ? $data['cover'] : 'default.png';
?>

<!-- === DETAIL BUKU === -->

<div class="card p-4 mb-4">
    <div class="card-header d-flex justify-content-between align-items-center" style="background-color primary-dark border-radius: 12px 12px 0 0;">
        <h4 class="mb-0 text-dark fw-semibold">Detail Buku</h4>
    </div>
    <div class="row g-4 mt-2">
        <div class="col-md-4 text-center">
            <img src="assets/uploads/buku/<?= $cover ?>" alt="<?= $data['judul'] ?>" style="width: 100%; max-height: 300px; object-fit: cover; border-radius: 12px;">
        </div>
        <div class="col-md-8">
            <table class="table table-borderless">
                <tr><th>ID Buku</th><td>: <?= $data['id_buku']; ?></td></tr>
                <tr><th>ID Kategori</th><td>: <?= $data['id_kategori']; ?></td></tr>
                <tr><th>No Rak</th><td>: <?= htmlspecialchars($data['rak']); ?></td></tr>
                <tr><th>Judul</th><td>: <?= htmlspecialchars($data['judul']); ?></td></tr>
                <tr><th>Penulis</th><td>: <?= htmlspecialchars($data['penulis']); ?></td></tr>
                <tr><th>Penerbit</th><td>: <?= htmlspecialchars($data['penerbit']); ?></td></tr>
                <tr><th>Tahun Terbit</th><td>: <?= $data['tahun_terbit']; ?></td></tr>
                <tr><th>Desk / Sinopsis</th><td>: <?= nl2br(htmlspecialchars($data['deskripsi'])); ?></td></tr>
            </table>
        </div>
    </div>
</div>

<!-- === FORM PEMINJAMAN TERKAIT BUKU INI === -->
<div class="card mt-4">
    <div class="card-header" style="background-color: var(--header-soft); border-radius: 12px 12px 0 0;">
        <h4 class="mb-0 text-dark fw-semibold">Peminjaman Buku</h4>
    </div>
    <div class="card-body">
        <form method="POST">
            <?php
            if (isset($_POST['submit'])) {
                $id_buku = trim($_POST['id_buku']);
                $id_user = $_SESSION['user']['id_user'];
                $tanggal_peminjaman = trim($_POST['tanggal_peminjaman']);
                $tanggal_pengembalian = trim($_POST['tanggal_pengembalian']);
                $status_peminjaman = 'dipinjam';

                // Cek jika field kosong
                if (empty($id_buku) || empty($tanggal_peminjaman) || empty($tanggal_pengembalian)) {
                    echo '<script>alert("Semua field wajib diisi!");</script>';
                } else {
                    // Cek stok buku
                    $cekStok = mysqli_query($koneksi, "SELECT stok FROM buku WHERE id_buku = '$id_buku'");
                    $stok = mysqli_fetch_assoc($cekStok)['stok'];

                    if ($stok < 1) {
                        echo '<script>alert("Maaf, stok buku tidak tersedia.");</script>';
                    } else {
                        // Cek apakah user sudah pinjam buku ini dan belum mengembalikan
                        $cekDuplikat = mysqli_query($koneksi, "SELECT * FROM peminjaman 
                            WHERE id_user = '$id_user' AND id_buku = '$id_buku' AND status_peminjaman = 'dipinjam'");

                        if (mysqli_num_rows($cekDuplikat) > 0) {
                            echo '<script>alert("Anda sudah meminjam buku ini dan belum mengembalikannya.");</script>';
                        } else {
                            // Hitung selisih hari
                            $date1 = new DateTime($tanggal_peminjaman);
                            $date2 = new DateTime($tanggal_pengembalian);
                            $interval = $date1->diff($date2);
                            $hari_pinjam = $interval->days;

                            if ($hari_pinjam > 6 || $date2 < new DateTime()) {
                                $status_peminjaman = 'terlambat';
                            }

                            // Insert ke tabel peminjaman
                            $query = mysqli_query($koneksi, "
                            INSERT INTO peminjaman(id_buku, id_user, tanggal_peminjaman, tanggal_pengembalian, status_peminjaman, notifikasi)
                            VALUES('$id_buku', '$id_user', '$tanggal_peminjaman', '$tanggal_pengembalian', '$status_peminjaman', 'belum')
                            ");
                            
                            if ($query) {
                                // Kurangi stok
                                mysqli_query($koneksi, "UPDATE buku SET stok = stok - 1 WHERE id_buku = '$id_buku'");
                                echo '<script>alert("Peminjaman berhasil!"); window.location.href="?page=peminjaman";</script>';
                            } else {
                                echo '<script>alert("Tambah Data Gagal.");</script>';
                            }
                        }
                    }
                }
            }
            ?>

            <!-- ID Buku -->
            <input type="hidden" name="id_buku" value="<?= $data['id_buku'] ?>">

            <div class="mb-3">
                <label class="form-label">Judul Buku</label>
                <input type="text" class="form-control" value="<?= htmlspecialchars($data['judul']) ?>" readonly>
            </div>
            <div class="mb-3">
                <label class="form-label">Tanggal Peminjaman</label>
                <input type="date" class="form-control" name="tanggal_peminjaman" id="tanggal_peminjaman" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Tanggal Pengembalian</label>
                <input type="date" class="form-control" name="tanggal_pengembalian" id="tanggal_pengembalian" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Status Peminjaman</label>
                <select name="status_peminjaman" class="form-control" required>
                    <option value="dipinjam">Dipinjam</option>
                    <option value="dikembalikan">Dikembalikan</option>
                </select>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" name="submit" class="btn btn-primary">Pinjam</button>
                <a href="?page=peminjaman" class="btn btn-secondary">← Kembali</a>
            </div>
        </form>
    </div>
</div>

<script>
// JS untuk atur tanggal otomatis dan batas maksimal 6 hari
let today = new Date().toISOString().split('T')[0];
let maxDate = new Date();
maxDate.setDate(maxDate.getDate() + 6);
let maxStr = maxDate.toISOString().split('T')[0];

document.getElementById('tanggal_peminjaman').value = today;
document.getElementById('tanggal_peminjaman').setAttribute('min', today);
document.getElementById('tanggal_pengembalian').setAttribute('min', today);

document.getElementById('tanggal_peminjaman').addEventListener('change', function () {
    let start = new Date(this.value);
    let maxEnd = new Date(start);
    maxEnd.setDate(maxEnd.getDate() + 6);
    document.getElementById('tanggal_pengembalian').setAttribute('min', this.value);
    document.getElementById('tanggal_pengembalian').setAttribute('max', maxEnd.toISOString().split('T')[0]);
});
</script>

<?php
// Jika user submit ulasan
if (isset($_POST['submit_ulasan'])) {
    $id_user = $_SESSION['user']['id_user'];
    $id_buku = $data['id_buku'];
    $ulasan = mysqli_real_escape_string($koneksi, $_POST['ulasan']);
    $rating = (int) $_POST['rating'];

    if (!empty($ulasan) && $rating >= 1 && $rating <= 5) {
        $query = mysqli_query($koneksi, "
            INSERT INTO ulasan (id_user, id_buku, ulasan, rating)
            VALUES ('$id_user', '$id_buku', '$ulasan', '$rating')
        ");
        if ($query) {
            echo '<script>alert("Ulasan berhasil ditambahkan."); window.location.href=window.location.href;</script>';
        } else {
            echo '<script>alert("Gagal menyimpan ulasan.");</script>';
        }
    } else {
        echo '<script>alert("Mohon isi ulasan dan beri rating antara 1 - 5.");</script>';
    }
}
?>

<div class="card mt-4">
    <div class="card-header" style="background-color: var(--header-soft); border-radius: 12px 12px 0 0;">
        <h4 class="mb-0 text-dark fw-semibold">Tulis Ulasan Anda</h4>
    </div>
    <div class="card-body">
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Rating (1-5)</label>
                <select name="rating" class="form-control" required>
                    <option value="">Pilih Rating</option>
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <option value="<?= $i ?>"><?= $i ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Ulasan</label>
                <textarea name="ulasan" class="form-control" rows="3" required></textarea>
            </div>
            <button type="submit" name="submit_ulasan" class="btn btn-success">Kirim Ulasan</button>
        </form>
    </div>
</div>

<!-- === Recent Reviews Section (Modern Card Style) === -->
<div class="card mt-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Ulasan Terbaru</h5>
        <a href="?page=ulasan&id=<?= $data['id_buku'] ?>" class="btn btn-sm btn-primary">Lihat Semua</a>
    </div>
    <div class="card-body">
        <?php
        $queryUlasan = mysqli_query($koneksi, "
            SELECT ulasan.*, user.nama, user.username, buku.judul 
            FROM ulasan 
            LEFT JOIN user ON user.id_user = ulasan.id_user 
            LEFT JOIN buku ON buku.id_buku = ulasan.id_buku
            WHERE ulasan.id_buku = '{$data['id_buku']}'
            ORDER BY ulasan.id_ulasan DESC 
            LIMIT 5
        ");
        if (mysqli_num_rows($queryUlasan) > 0):
            while($ulasan = mysqli_fetch_array($queryUlasan)):
        ?>
        <div class="review-card mb-3 p-3 border rounded shadow-sm">
            <div class="d-flex align-items-center mb-2">
                <?php 
                    $username = $ulasan['username'];
                    $fotoPath = 'assets/uploads/profiles/' . $username . '.jpg';
                    $foto = file_exists($fotoPath) ? $fotoPath : 'assets/img/avatar.png';
                ?>
                <img src="<?= $foto ?>" alt="Avatar" class="review-avatar me-3" style="width:40px;height:40px;border-radius:50%;object-fit:cover;">
                <div>
                    <div class="fw-semibold"><?= htmlspecialchars($ulasan['nama']) ?></div>
                    <div class="text-muted small">Buku: <?= htmlspecialchars($ulasan['judul']) ?></div>
                </div>
            </div>
            <div class="review-content mb-2 text-muted">
                <?= nl2br(htmlspecialchars(strlen($ulasan['ulasan']) > 100 ? substr($ulasan['ulasan'], 0, 100) . '...' : $ulasan['ulasan'])) ?>
            </div>
            <div class="review-rating text-warning">
                <?php 
                    for ($j = 1; $j <= 5; $j++) {
                        echo $j <= $ulasan['rating'] ? '★' : '☆';
                    }
                ?>
            </div>
        </div>
        <?php endwhile; else: ?>
            <p class="text-muted">Belum ada ulasan untuk buku ini.</p>
        <?php endif; ?>
    </div>
</div>


<style>
.book-card {
    cursor: pointer;
    transition: transform 0.3s ease;
}
.book-card:hover {
    transform: scale(1.02);
}

.review-card {
    background-color: #f9f9f9;
    border-radius: 12px;
}

.review-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    object-fit: cover;
}

.review-rating {
    font-size: 1.1rem;
}

</style>
