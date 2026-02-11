<?php
include('koneksi.php'); // Pastikan koneksi database sudah diatur

$username = $_SESSION['user']['username']; // Mengambil username dari session

// Ambil data pengguna berdasarkan username yang login
$query = mysqli_query($koneksi, "SELECT * FROM user WHERE username='$username'");
$user = mysqli_fetch_assoc($query);

if (!$user) {
    echo '<script>alert("Data tidak ditemukan."); location.href="login.php";</script>';
    exit();
}

// Proses update data
if (isset($_POST['update'])) {
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $alamat = trim($_POST['alamat']);
    $no_telepon = trim($_POST['no_telepon']);

    // Validasi input tidak boleh kosong
    if (empty($nama) || empty($email) || empty($alamat) || empty($no_telepon)) {
        echo '<script>alert("Semua field wajib diisi!");</script>';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo '<script>alert("Email tidak valid!");</script>';
    } else {
        // Update data pengguna di database
        $update = mysqli_query($koneksi, "UPDATE user SET nama='$nama', email='$email', alamat='$alamat', no_telepon='$no_telepon' WHERE username='$username'");
        if ($update) {
            echo '<script>alert("Profil berhasil diperbarui!"); location.href="profil.php";</script>';
        } else {
            echo '<script>alert("Gagal memperbarui profil, silakan coba lagi.");</script>';
        }
    }
}
?>

<body class="bg-primary">
    <div id="layoutAuthentication">
        <div id="layoutAuthentication_content">
            <main>
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-5">
                            <div class="card shadow-lg border-0 rounded-lg mt-5">
                                <div class="card-header">
                                    <h3 class="text-center font-weight-light my-4">Edit Profil</h3>
                                </div>
                                <div class="card-body">
                                    <form method="post">
                                        <div class="form-group">
                                            <label class="small mb-1">Nama Lengkap</label>
                                            <input class="form-control pay-4" type="text" name="nama" value="<?php echo $user['nama']; ?>" required />
                                        </div>
                                        <div class="form-group">
                                            <label class="small mb-1">Email</label>
                                            <input class="form-control pay-4" type="email" name="email" value="<?php echo $user['email']; ?>" required />
                                        </div>
                                        <div class="form-group">
                                            <label class="small mb-1">No. Telepon</label>
                                            <input class="form-control pay-4" type="text" name="no_telepon" value="<?php echo $user['no_telepon']; ?>" required />
                                        </div>
                                        <div class="form-group">
                                            <label class="small mb-1">Alamat</label>
                                            <textarea class="form-control" name="alamat" rows="5" required><?php echo $user['alamat']; ?></textarea>
                                        </div>
                                        <div class="form-group text-center">
                                            <?php
                                            // Membuat hash MD5 dari email untuk mendapatkan Gravatar
                                            $emailHash = md5(strtolower(trim($user['email'])));
                                            $foto = "https://www.gravatar.com/avatar/$emailHash?s=150&d=mp"; // Ukuran 150px, d=mp untuk default image
                                            ?>
                                            <img src="<?php echo $foto; ?>" alt="Foto Profil" class="img-thumbnail" width="150" />
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between mt-4 mb-0">
                                            <button class="btn btn-primary" type="submit" name="update">Update Profil</button>
                                            <a class="btn btn-secondary" href="profil.php">Kembali ke Profil</a>
                                        </div>
                                    </form>
                                </div>
                                <div class="card-footer text-center py-3">
                                    <div class="small">&copy; 2025 Perpustakaan Digital</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="js/scripts.js"></script>
</body>
