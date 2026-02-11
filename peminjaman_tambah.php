
<div class="card mt-4">
    <div class="card-header d-flex justify-content-between align-items-center" style="background-color primary-dark border-radius: 12px 12px 0 0;">
        <h4 class="mb-0 text-dark fw-semibold">Peminjaman Buku</h4>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-12">
                <form method="POST">
                    <?php
                        if (isset($_POST['submit'])) {
                            $id_buku = trim($_POST['id_buku']);
                            $id_user = $_SESSION['user']['id_user'];
                            $tanggal_peminjaman = trim($_POST['tanggal_peminjaman']);
                            $tanggal_pengembalian = trim($_POST['tanggal_pengembalian']);
                            $status_peminjaman = 'dipinjam'; // Status default

                            // Menghitung selisih hari antara tanggal_peminjaman dan tanggal_pengembalian
                            $date1 = new DateTime($tanggal_peminjaman);
                            $date2 = new DateTime($tanggal_pengembalian);
                            $interval = $date1->diff($date2);
                            $hari_pinjam = $interval->days;

                            // Validasi jika tanggal_pengembalian lebih dari 6 hari
                            if ($hari_pinjam > 6) {
                                $status_peminjaman = 'terlambat'; // Jika lebih dari 6 hari, status "terlambat"
                            }

                            // Jika tanggal pengembalian lebih lama dari tanggal pengembalian yang sudah ditentukan, tandai terlambat
                            $tanggal_sekarang = new DateTime(); // tanggal saat ini
                            if ($date2 < $tanggal_sekarang) {
                                $status_peminjaman = 'terlambat';
                            }

                            // Validasi data tidak boleh kosong
                            if (empty($id_buku) || empty($tanggal_peminjaman) || empty($tanggal_pengembalian)) {
                                echo '<script>alert("Semua field wajib diisi!");</script>';
                            } else {
                                // Masukkan data ke database
                                $query = mysqli_query($koneksi, "INSERT INTO peminjaman(id_buku, id_user, tanggal_peminjaman, tanggal_pengembalian, status_peminjaman) 
                                VALUES('$id_buku', '$id_user', '$tanggal_peminjaman', '$tanggal_pengembalian', '$status_peminjaman')");
                                if ($query) {
                                    echo '<script>alert("Tambah Data Berhasil");</script>';
                                } else {
                                    echo '<script>alert("Tambah Data Gagal");</script>';
                                }
                            }
                        }
                    ?>
                    <div class="row mb-3">
                        <div class="col-md-2">Buku</div>
                        <div class="col-md-8">
                            <select name="id_buku" class="form-control" required>
                                <?php
                                    $buk = mysqli_query($koneksi, "SELECT*FROM buku");
                                    while($buku = mysqli_fetch_array($buk)){
                                        ?>
                                        <option value="<?php echo $buku['id_buku']; ?>"><?php echo $buku['judul']; ?></option>
                                        <?php
                                    }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-2">Tanggal Peminjaman</div>
                        <div class="col-md-8">
                            <input type="date" class="form-control" name="tanggal_peminjaman" id="tanggal_peminjaman" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-2">Tanggal Pengembalian</div>
                        <div class="col-md-8">
                            <input type="date" class="form-control" name="tanggal_pengembalian" id="tanggal_pengembalian" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-2">Status Peminjaman</div>
                        <div class="col-md-8">
                            <select name="status_peminjaman" class="form-control" required>
                                <option value="dipinjam">Dipinjam</option>
                                <option value="dikembalikan">Dikembalikan</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-2"></div>
                        <div class="col-md-8">
                            <button type="submit" class="btn btn-primary" name="submit" value="submit">Pinjam</button>
                            <button type="reset" class="btn btn-secondary">Reset</button>
                            <a href="?page=peminjaman" class="btn btn-danger">Kembali</a>
                        </div>
                    </div>
                </form> 
            </div>
        </div>
    </div>
</div>

<script>
// Mendapatkan tanggal hari ini dan tanggal 6 hari ke depan dalam format YYYY-MM-DD
var today = new Date().toISOString().split('T')[0];
var maxReturnDate = new Date();
maxReturnDate.setDate(maxReturnDate.getDate() + 6);
var maxReturnDateStr = maxReturnDate.toISOString().split('T')[0];

// Mengatur tanggal peminjaman otomatis ke tanggal hari ini
document.getElementById('tanggal_peminjaman').valueAsDate = new Date();

// Menambahkan atribut 'min' pada tanggal peminjaman (hari ini) dan tanggal pengembalian (maksimal 6 hari setelah peminjaman)
document.getElementById('tanggal_peminjaman').setAttribute('min', today);
document.getElementById('tanggal_pengembalian').setAttribute('min', today);

// Menjaga tanggal pengembalian tidak bisa dipilih lebih awal dari tanggal peminjaman
document.getElementById('tanggal_peminjaman').addEventListener('change', function() {
    var tanggalPeminjaman = this.value;
    var tanggalPengembalian = document.getElementById('tanggal_pengembalian');
    tanggalPengembalian.setAttribute('min', tanggalPeminjaman);
    // Mengatur tanggal pengembalian tidak bisa lebih dari 6 hari dari tanggal peminjaman
    var maxReturn = new Date(tanggalPeminjaman);
    maxReturn.setDate(maxReturn.getDate() + 6);
    tanggalPengembalian.setAttribute('max', maxReturn.toISOString().split('T')[0]);
});
</script>
