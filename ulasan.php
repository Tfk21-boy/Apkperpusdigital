<?php
if ($_SESSION['user']['level'] !== 'admin') {
    echo "<script>alert('Akses ditolak! Halaman ini hanya untuk admin.'); window.location.href='index.php';</script>";
    exit;
}
?>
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
<!-- Card Gabungan Header + Tabel -->
<div class="card mb-4">
    <!-- Header Section di Dalam Card -->
    <div class="card-header d-flex justify-content-between align-items-center" style="background-color primary-dark border-radius: 12px 12px 0 0;">
        <h4 class="mb-0 text-dark fw-semibold">Ulasan</h4>
        <a href="?page=ulasan_tambah" class="btn btn-primary">+ Tambah Data</a>
    </div>

    <!-- Isi Tabel -->
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover" id="dataTable" width="100%" cellspacing="0">
                <thead class="thead-light">
                    <tr>
                        <th width="5%">No</th>
                        <th>User</th>
                        <th>Buku</th>
                        <th>Ulasan</th>
                        <th width="10%">Rating</th>
                        <th width="20%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = 1;
                    $query = mysqli_query($koneksi, "
                        SELECT * FROM ulasan 
                        LEFT JOIN user ON user.id_user = ulasan.id_user 
                        LEFT JOIN buku ON buku.id_buku = ulasan.id_buku
                    ");
                    while($data = mysqli_fetch_array($query)){
                    ?>
                    <tr>
                        <td><?php echo $i++; ?></td>
                        <td><?php echo htmlspecialchars($data['nama']); ?></td>
                        <td><?php echo htmlspecialchars($data['judul']); ?></td>
                        <td><?php echo nl2br(htmlspecialchars($data['ulasan'])); ?></td>
                        <td><?php echo $data['rating']; ?> ⭐</td>
                        <td>
                            <a href="?page=ulasan_ubah&&id=<?php echo $data['id_ulasan']; ?>" class="btn btn-sm btn-info me-1">Ubah</a>
                            <a onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')" href="?page=ulasan_hapus&&id=<?php echo $data['id_ulasan']; ?>" class="btn btn-sm btn-danger">Hapus</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
