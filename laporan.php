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
        <h4 class="mb-0 text-dark fw-semibold">Laporan Peminjaman Buku</h4>
    </div>
    <div class="card-body">
        <form method="GET" class="row g-2 mb-4">
            <input type="hidden" name="page" value="laporan">
            <div class="col-md-3">
                <label>Tanggal Dari:</label>
                <input type="date" name="tanggal_dari" class="form-control" 
                       value="<?= isset($_GET['tanggal_dari']) ? $_GET['tanggal_dari'] : '' ?>">
            </div>
            <div class="col-md-3">
                <label>Tanggal Sampai:</label>
                <input type="date" name="tanggal_sampai" class="form-control"
                       value="<?= isset($_GET['tanggal_sampai']) ? $_GET['tanggal_sampai'] : '' ?>">
            </div>
            <div class="col-md-3">
                <label>User:</label>
                <select name="id_user" class="form-control">
                    <option value="">-- Semua User --</option>
                    <?php
                    $users = mysqli_query($koneksi, "SELECT * FROM user");
                    while($u = mysqli_fetch_array($users)) {
                        $selected = (isset($_GET['id_user']) && $_GET['id_user'] == $u['id_user']) ? 'selected' : '';
                        echo "<option value='{$u['id_user']}' $selected>{$u['nama']}</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100 mt-4">
                    <i class="fa fa-filter"></i> Filter
                </button>
            </div>
            <div class="col-md-1">
                <a href="?page=laporan" class="btn btn-outline-secondary w-100 mt-4">
                    <i class="fa fa-sync-alt"></i>
                </a>
            </div>
        </form>

        <!-- Form untuk cetak -->
        <form method="GET" action="cetak.php" target="_blank" class="mb-4">
            <input type="hidden" name="tanggal_dari" value="<?= isset($_GET['tanggal_dari']) ? $_GET['tanggal_dari'] : '' ?>">
            <input type="hidden" name="tanggal_sampai" value="<?= isset($_GET['tanggal_sampai']) ? $_GET['tanggal_sampai'] : '' ?>">
            <input type="hidden" name="id_user" value="<?= isset($_GET['id_user']) ? $_GET['id_user'] : '' ?>">
            <button type="submit" class="btn btn-success">
                <i class="fa fa-print"></i> Cetak Laporan
            </button>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>User</th>
                        <th>Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Kembali</th>
                        <th>Status</th>
                        <th>Kontak</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                // Update status peminjaman otomatis jadi 'terlambat' jika lewat tanggal_pengembalian dan belum dikembalikan
                mysqli_query($koneksi, "
                    UPDATE peminjaman 
                    SET status_peminjaman = 'terlambat' 
                    WHERE status_peminjaman = 'dipinjam' 
                    AND tanggal_pengembalian < CURDATE()
                ");

                // Build query with filters
                $query = "SELECT p.*, u.nama, u.email, u.no_telepon, b.judul 
                          FROM peminjaman p
                          LEFT JOIN user u ON p.id_user = u.id_user 
                          LEFT JOIN buku b ON p.id_buku = b.id_buku
                          WHERE 1=1";
                
                // Date filters
                if(!empty($_GET['tanggal_dari'])) {
                    $query .= " AND p.tanggal_peminjaman >= '".$_GET['tanggal_dari']."'";
                }
                if(!empty($_GET['tanggal_sampai'])) {
                    $query .= " AND p.tanggal_peminjaman <= '".$_GET['tanggal_sampai']."'";
                }
                
                // User filter
                if(!empty($_GET['id_user'])) {
                    $query .= " AND p.id_user = ".$_GET['id_user'];
                }
                
                $query .= " ORDER BY p.tanggal_peminjaman DESC";
                
                $result = mysqli_query($koneksi, $query);
                
                if(mysqli_num_rows($result) > 0) {
                    $i = 1;
                    while($data = mysqli_fetch_array($result)) {
                        $status_class = [
                            'dipinjam' => 'bg-warning text-black',
                            'dikembalikan' => 'bg-success text-white',
                            'terlambat' => 'bg-danger text-white'
                        ];
                ?>
                <tr>
                    <td><?= $i++; ?></td>
                    <td>
                        <strong><?= htmlspecialchars($data['nama']) ?></strong><br>
                        <small class="text-muted"><?= $data['email'] ?></small>
                    </td>
                    <td><?= htmlspecialchars($data['judul']) ?></td>
                    <td><?= date('d M Y', strtotime($data['tanggal_peminjaman'])) ?></td>
                    <td><?= $data['tanggal_pengembalian'] ? date('d M Y', strtotime($data['tanggal_pengembalian'])) : '-' ?></td>
                    <td>
                        <span class="badge <?= $status_class[$data['status_peminjaman']] ?? 'bg-secondary' ?>">
                            <?= $data['status_peminjaman'] ?>
                        </span>
                    </td>
                    <td>
                        <?= $data['no_telepon'] ?: '-' ?><br>
                        <small class="text-muted"><?= !empty($data['alamat']) ? substr($data['alamat'], 0, 30).'...' : '-' ?></small>
                    </td>
                </tr>
                <?php 
                    }
                } else { 
                ?>
                <tr>
                    <td colspan="7" class="text-center py-4">
                        <i class="fas fa-exclamation-circle fa-2x mb-3 text-muted"></i><br>
                        Tidak ada data peminjaman
                    </td>
                </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>