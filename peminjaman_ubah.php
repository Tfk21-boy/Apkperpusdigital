<?php
$id = $_GET['id'];

// Ambil data peminjaman lama untuk referensi perubahan stok
$cekDataLama = mysqli_query($koneksi, "SELECT * FROM peminjaman WHERE id_peminjaman = $id");
$dataLama = mysqli_fetch_assoc($cekDataLama);
$old_id_buku = $dataLama['id_buku'];
?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center" style="background-color: var(--primary-dark); border-radius: 12px 12px 0 0;">
        <h4 class="mb-0 text-dark fw-semibold">Ubah Buku Yang Dipinjam</h4>
    </div>
    <div class="card-body">
        <form method="POST">
            <?php
            // Tombol Kembalikan
            if (isset($_POST['kembalikan'])) {
                $tanggal_pengembalian = date('Y-m-d');
                $status_peminjaman = 'dikembalikan';

                // Update status
                $query = mysqli_query($koneksi, "UPDATE peminjaman SET status_peminjaman='$status_peminjaman', tanggal_pengembalian='$tanggal_pengembalian' WHERE id_peminjaman=$id");

                // Kembalikan stok buku
                mysqli_query($koneksi, "UPDATE buku SET stok = stok + 1 WHERE id_buku = $old_id_buku");

                if ($query) {
                    echo '<script>alert("Buku berhasil dikembalikan!"); window.location.href="?page=peminjaman";</script>';
                } else {
                    echo '<script>alert("Gagal mengembalikan buku.");</script>';
                }
            }

            // Tombol Simpan
            if (isset($_POST['submit'])) {
                $id_buku = $_POST['id_buku'];
                $id_user = $_SESSION['user']['id_user'];
                $tanggal_peminjaman = $_POST['tanggal_peminjaman'];
                $tanggal_pengembalian = $_POST['tanggal_pengembalian'];
                $status_peminjaman = $_POST['status_peminjaman'];

                // Update data peminjaman
                $query = mysqli_query($koneksi, "UPDATE peminjaman SET 
                    id_buku='$id_buku', 
                    id_user='$id_user', 
                    tanggal_peminjaman='$tanggal_peminjaman', 
                    tanggal_pengembalian='$tanggal_pengembalian', 
                    status_peminjaman='$status_peminjaman' 
                    WHERE id_peminjaman=$id");

                if ($query) {
                    // Jika buku diganti, update stok
                    if ($id_buku != $old_id_buku) {
                        mysqli_query($koneksi, "UPDATE buku SET stok = stok + 1 WHERE id_buku = $old_id_buku"); // kembalikan stok lama
                        mysqli_query($koneksi, "UPDATE buku SET stok = stok - 1 WHERE id_buku = $id_buku");     // kurangi stok baru
                    }

                    echo '<script>alert("Ubah Data Berhasil"); window.location.href="?page=peminjaman";</script>';
                } else {
                    echo '<script>alert("Ubah Data gagal.");</script>';
                }
            }

            // Ambil data baru untuk form
            $query = mysqli_query($koneksi, "SELECT * FROM peminjaman WHERE id_peminjaman=$id");
            $data = mysqli_fetch_array($query);
            ?>

            <div class="row mb-3">
                <div class="col-md-2">Buku</div>
                <div class="col-md-8">
                    <select name="id_buku" class="form-control" required>
                        <?php
                        $buk = mysqli_query($koneksi, "SELECT * FROM buku");
                        while($buku = mysqli_fetch_array($buk)){
                            ?>
                            <option <?php if($buku['id_buku'] == $data['id_buku']) echo 'selected'; ?> value="<?= $buku['id_buku']; ?>">
                                <?= $buku['judul']; ?> (Stok: <?= $buku['stok']; ?>)
                            </option>
                            <?php
                        }
                        ?>
                    </select>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-2">Tanggal Peminjaman</div>
                <div class="col-md-8">
                    <input type="date" class="form-control" value="<?= $data['tanggal_peminjaman']; ?>" name="tanggal_peminjaman" required>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-2">Tanggal Pengembalian</div>
                <div class="col-md-8">
                    <input type="date" class="form-control" value="<?= $data['tanggal_pengembalian']; ?>" name="tanggal_pengembalian" required>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-2">Status Peminjaman</div>
                <div class="col-md-8">
                    <select name="status_peminjaman" class="form-control" required>
                        <option <?= $data['status_peminjaman'] == 'dipinjam' ? 'selected' : '' ?> value="dipinjam">Dipinjam</option>
                        <option <?= $data['status_peminjaman'] == 'dikembalikan' ? 'selected' : '' ?> value="dikembalikan">Dikembalikan</option>
                    </select>
                </div>
            </div>

            <div class="row">
                <div class="col-md-2"></div>
                <div class="col-md-8">
                    <button type="submit" class="btn btn-primary" name="submit">Simpan</button>
                    <?php if ($data['status_peminjaman'] == 'dipinjam' || $data['status_peminjaman'] == 'terlambat'): ?>
                        <button type="submit" class="btn btn-success" name="kembalikan" value="kembalikan"
                            onclick="return confirm('Apakah Anda yakin buku sudah dikembalikan?')">Kembalikan</button>
                    <?php endif; ?>

                    <button type="reset" class="btn btn-secondary">Reset</button>
                    <a href="?page=peminjaman" class="btn btn-danger">Kembali</a>
                </div>
            </div>
        </form>
    </div>
</div>
