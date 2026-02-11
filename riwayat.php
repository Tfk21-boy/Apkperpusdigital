<?php
// Cek login
if(!isset($_SESSION['user'])) {
    header('location: ?page=login');
    exit();
}

$id_user = $_SESSION['user']['id_user'];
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
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center" style="background-color: #FFC300; border-radius: 12px 12px 0 0;">
        <h4 class="mb-0 text-dark fw-semibold">Riwayat</h4>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-12">
                <!-- Form Pencarian -->
                <form method="get" class="mb-3">
                    <input type="hidden" name="page" value="riwayat">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="Cari judul buku..." value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
                        <button class="btn btn-primary" type="submit">
                            <i class="fas fa-search"></i> Cari
                        </button>
                        <a href="?page=riwayat" class="btn btn-outline-secondary">
                            <i class="fas fa-sync-alt"></i> Reset
                        </a>
                    </div>
                </form>

                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Judul Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Tanggal Kembali</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $search = isset($_GET['search']) ? $_GET['search'] : '';
                        
                        $query = "SELECT p.*, b.judul 
                                FROM peminjaman p
                                LEFT JOIN buku b ON p.id_buku = b.id_buku
                                WHERE p.id_user = '$id_user'";
                                
                        if(!empty($search)) {
                            $query .= " AND b.judul LIKE '%$search%'";
                        }
                        
                        $query .= " ORDER BY p.tanggal_peminjaman DESC";
                        
                        $result = mysqli_query($koneksi, $query);
                        $no = 1;
                        
                        if(mysqli_num_rows($result) > 0) {
                            while($data = mysqli_fetch_assoc($result)) {
                                $status_class = '';
                                switch(strtolower($data['status_peminjaman'])) {
                                    case 'dipinjam': $status_class = 'badge bg-warning text-dark'; break;
                                    case 'dikembalikan': $status_class = 'badge bg-success'; break;
                                    case 'terlambat': $status_class = 'badge bg-danger'; break;
                                    default: $status_class = 'badge bg-secondary';
                                }
                                ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= htmlspecialchars($data['judul']); ?></td>
                                    <td><?= date('d M Y', strtotime($data['tanggal_peminjaman'])); ?></td>
                                    <td>
                                        <?= $data['tanggal_pengembalian'] ? 
                                            date('d M Y', strtotime($data['tanggal_pengembalian'])) : '-' ?>
                                    </td>
                                    <td>
                                        <span class="<?= $status_class ?>">
                                            <?= ucfirst($data['status_peminjaman']); ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php
                            }
                        } else {
                            ?>
                            <tr>
                                <td colspan="5" class="text-center py-4">
                                    <i class="fas fa-book-open fa-2x mb-3 text-muted"></i><br>
                                    Belum ada riwayat peminjaman
                                </td>
                            </tr>
                            <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>