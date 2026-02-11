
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

<?php
$where = "";
if (isset($_GET['baru']) && $_GET['baru'] == 1) {
    $where = "WHERE notifikasi = 'belum'";
} elseif ($_SESSION['user']['level'] == 'user') {
    $id_user = $_SESSION['user']['id_user'];
    $where = "WHERE peminjaman.id_user = '$id_user'";
}

$query = mysqli_query($koneksi, "SELECT * FROM peminjaman 
    LEFT JOIN user ON user.id_user = peminjaman.id_user 
    LEFT JOIN buku ON buku.id_buku = peminjaman.id_buku 
    $where
    ORDER BY peminjaman.id_peminjaman DESC");
?>

<!-- === PENCARIAN === -->
<form method="get" class="mb-3">
    <input type="hidden" name="page" value="peminjaman">
    <div class="input-group">
        <input type="text" name="search" class="form-control" placeholder="Cari judul buku..." value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
        <button class="btn btn-primary" type="submit">
            <i class="fas fa-search"></i> Cari
        </button>
        <a href="?page=peminjaman" class="btn btn-outline-secondary">
            <i class="fas fa-sync-alt"></i> Reset
        </a>
    </div>
</form>

<!-- === ETALASE BUKU (1 BARIS SCROLLABLE) === -->
<div class="etalase-scroll mb-4">
    <?php
    $search = isset($_GET['search']) ? mysqli_real_escape_string($koneksi, $_GET['search']) : '';
    $queryEtalase = mysqli_query($koneksi, "SELECT * FROM buku WHERE judul LIKE '%$search%' LIMIT 18");
    while ($buku = mysqli_fetch_array($queryEtalase)) {
        $cover = !empty($buku['cover']) ? $buku['cover'] : 'default.png';
    ?>
        <a href="?page=detail_buku&id=<?= $buku['id_buku']; ?>" class="text-decoration-none text-dark">
            <div class="book-card me-3">
                <img src="assets/uploads/buku/<?= $cover; ?>" class="book-cover" alt="<?= htmlspecialchars($buku['judul']); ?>">
                <div class="book-info text-center p-2">
                    <div class="book-title"><?= htmlspecialchars($buku['judul']); ?></div>
                    <div class="book-year text-muted small"><?= $buku['tahun_terbit']; ?></div>
                </div>
            </div>
        </a>
    <?php } ?>
</div>


<!-- === DAFTAR PEMINJAMAN USER === -->
<div class="card">
    <div class="card-header" style="background-color: var(--header-soft); border-radius: 12px 12px 0 0;">
        <h5 class="mb-0 fw-semibold text-dark">Daftar Peminjaman Anda</h5>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>User</th>
                    <th>Buku</th>
                    <th>Tanggal Peminjaman</th>
                    <th>Tanggal Pengembalian</th>
                    <th>Status</th>
                    <th width="180">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $i = 1;
                $query = mysqli_query($koneksi, "SELECT * FROM peminjaman 
                    LEFT JOIN user ON user.id_user = peminjaman.id_user 
                    LEFT JOIN buku ON buku.id_buku = peminjaman.id_buku 
                    WHERE peminjaman.id_user = " . $_SESSION['user']['id_user']);

                if (mysqli_num_rows($query) > 0):
                    while ($data = mysqli_fetch_array($query)) {
                ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td><?= $data['nama'] ?></td>
                    <td><?= $data['judul'] ?></td>
                    <td><?= $data['tanggal_peminjaman'] ?></td>
                    <td><?= $data['tanggal_pengembalian'] ?></td>
                    <td>
                        <?php 
                        $status = strtolower($data['status_peminjaman']);
                        if ($status == 'dipinjam') {
                            echo '<span class="badge bg-warning text-dark">Dipinjam</span>';
                        } elseif ($status == 'dikembalikan') {
                            echo '<span class="badge bg-success">Dikembalikan</span>';
                        } elseif ($status == 'terlambat') {
                            echo '<span class="badge bg-danger">Terlambat</span>';
                        } else {
                            echo '<span class="badge bg-secondary">' . htmlspecialchars($data['status_peminjaman']) . '</span>';
                        }
                        ?>
                    </td>
                    <td class="text-center align-middle">
                        <div class="d-grid gap-2">
                            <?php if ($data['notifikasi'] == 'belum'): ?>
                                <span class="badge bg-warning text-dark">Baru</span>
                            <?php endif; ?>
                            <a href="?page=peminjaman_ubah&&id=<?= $data['id_peminjaman']; ?>" class="btn btn-info btn-sm">Ubah / Kembali</a>
                            <a onclick="return confirm('Apakah anda yakin menghapus data ini?')" href="?page=peminjaman_hapus&&id=<?= $data['id_peminjaman']; ?>" class="btn btn-danger btn-sm">Hapus</a>
                        </div>
                    </td>
                </tr>
                
                <?php 
                    }
                else: ?>
                <tr>
                    <td colspan="7" class="text-center py-4">
                        <i class="fas fa-book-open fa-2x mb-3 text-muted"></i><br>
                        Belum ada riwayat peminjaman
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>


<style>
    .book-card {
    background-color: #FFFDE7;
    border-radius: 12px;
    overflow: hidden;
    transition: all 0.3s ease;
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    border: 1px solid #f4f4f4;
}

.book-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 10px 20px rgba(255, 195, 0, 0.25);
    cursor: pointer;
}

.book-cover {
    width: 100%;
    height: 200px;
    object-fit: cover;
    border-radius: 12px 12px 0 0;
}

.book-title {
    font-size: 13px;
    font-weight: 600;
    color: #333;
    line-height: 1.2em;
    min-height: 36px;
    overflow: hidden;
}

.etalase-scroll {
    display: flex;
    overflow-x: auto;
    padding-bottom: 10px;
    scroll-behavior: smooth;
}

.etalase-scroll::-webkit-scrollbar {
    height: 8px;
}

.etalase-scroll::-webkit-scrollbar-thumb {
    background-color: #ccc;
    border-radius: 10px;
}

.book-card {
    width: 140px;
    flex: 0 0 auto;
    border: 1px solid #ddd;
    border-radius: 10px;
    background-color: #fff;
    box-shadow: 0 2px 6px rgba(0,0,0,0.05);
    transition: transform 0.2s;
}

.book-card:hover {
    transform: translateY(-3px);
}

.book-cover {
    width: 100%;
    height: 180px;
    object-fit: cover;
    border-top-left-radius: 10px;
    border-top-right-radius: 10px;
}

.book-title {
    font-size: 14px;
    font-weight: bold;
    overflow: hidden;
    white-space: nowrap;
    text-overflow: ellipsis;
}

</style>