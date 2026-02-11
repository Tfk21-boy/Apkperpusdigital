<?php
ob_start();
// Cek hak akses hanya untuk admin
if ($_SESSION['user']['level'] != 'admin') {
    header('location: ?page=unauthorized');
    exit();
}

include "koneksi.php";

// === Tambah User ===
if (isset($_POST['simpan_user'])) {
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $alamat = trim($_POST['alamat']);
    $no_telepon = trim($_POST['no_telepon']);
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $level = trim($_POST['level']);

    if (empty($nama) || empty($email) || empty($alamat) || empty($no_telepon) || empty($username) || empty($password) || empty($level)) {
        $_SESSION['error_msg'] = "Semua field wajib diisi!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error_msg'] = "Email tidak valid!";
    } else {
        $emailHash = md5(strtolower(trim($email)));
        $foto = "https://www.gravatar.com/avatar/$emailHash";
        $password = md5($password);
        $query = "INSERT INTO user (nama, email, alamat, no_telepon, username, password, level, foto) 
                  VALUES ('$nama', '$email', '$alamat', '$no_telepon', '$username', '$password', '$level', '$foto')";
        if (mysqli_query($koneksi, $query)) {
            $_SESSION['success_msg'] = "User berhasil ditambahkan!";
        } else {
            $_SESSION['error_msg'] = "Gagal menambahkan user: " . mysqli_error($koneksi);
        }
    }
}

// === Edit User ===
if (isset($_POST['update_user'])) {
    $id = $_POST['id_user'];
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $no_telepon = mysqli_real_escape_string($koneksi, $_POST['no_telepon']);
    $level = mysqli_real_escape_string($koneksi, $_POST['level']);

    $query = "UPDATE user SET 
              nama='$nama', 
              username='$username', 
              email='$email', 
              alamat='$alamat', 
              no_telepon='$no_telepon', 
              level='$level' 
              WHERE id_user='$id'";

    if (mysqli_query($koneksi, $query)) {
        $_SESSION['success_msg'] = "Data user berhasil diperbarui!";
        header("Location: ?page=manajemen_user");
        exit();
    } else {
        $_SESSION['error_msg'] = "Gagal memperbarui user: " . mysqli_error($koneksi);
    }
}

// === Reset Password ===
if (isset($_GET['reset_password'])) {
    $id = $_GET['reset_password'];
    $password_default = md5('password123');
    $query = "UPDATE user SET password='$password_default' WHERE id_user='$id'";
    if (mysqli_query($koneksi, $query)) {
        $_SESSION['success_msg'] = "Password user berhasil direset ke 'password123'!";
        header("Location: ?page=manajemen_user");
        exit();
    } else {
        $_SESSION['error_msg'] = "Gagal reset password: " . mysqli_error($koneksi);
    }
}

// === Hapus User ===
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']); // pastikan hanya angka

    // Optional: validasi apakah user tersebut ada dulu
    $cek = mysqli_query($koneksi, "SELECT id_user FROM user WHERE id_user = $id");
    if (mysqli_num_rows($cek) > 0) {
        mysqli_query($koneksi, "DELETE FROM user WHERE id_user = $id");
        $_SESSION['success_msg'] = "User berhasil dihapus!";
    } else {
        $_SESSION['error_msg'] = "User tidak ditemukan.";
    }

    header("Location: ?page=manajemen_user");
    exit();
}


// === Pencarian User ===
$search = isset($_GET['search']) ? $_GET['search'] : '';
$query = "SELECT * FROM user";
if (!empty($search)) {
    $query .= " WHERE nama LIKE '%$search%' OR username LIKE '%$search%' OR email LIKE '%$search%'";
}
$query .= " ORDER BY nama ASC";
$users = mysqli_query($koneksi, $query);
$total_data = mysqli_num_rows($users);
?>

<div class="card shadow">
    <div class="card-header bg--primary-dark text-black">
        <h5 class="mb-0"><i class="fas fa-users-cog me-2"></i>Manajemen User</h5>
    </div>
    <div class="card-body">
        <?php
        // === TAMPILKAN FORM EDIT JIKA ADA ?page=manajemen_user&edit=id
        if (isset($_GET['edit'])):
            $id = $_GET['edit'];
            $result = mysqli_query($koneksi, "SELECT * FROM user WHERE id_user='$id'");
            $user_data = mysqli_fetch_assoc($result);
        ?>
        <hr class="my-4">
        <h5><i class="fas fa-user-edit me-2"></i>Edit User: <?= htmlspecialchars($user_data['nama']) ?></h5>
        <form method="post">
            <input type="hidden" name="id_user" value="<?= $user_data['id_user'] ?>">
            <div class="row">
                <div class="col-md-3 mb-3"><label>Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($user_data['nama']) ?>" required>
                </div>
                <div class="col-md-3 mb-3"><label>Username</label>
                    <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($user_data['username']) ?>" required>
                </div>
                <div class="col-md-3 mb-3"><label>Email</label>
                    <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user_data['email']) ?>" required>
                </div>
                <div class="col-md-3 mb-3"><label>Level</label>
                    <select name="level" class="form-select" required>
                        <option value="admin" <?= $user_data['level'] == 'admin' ? 'selected' : '' ?>>Admin</option>
                        <option value="petugas" <?= $user_data['level'] == 'petugas' ? 'selected' : '' ?>>Petugas</option>
                        <option value="peminjam" <?= $user_data['level'] == 'peminjam' ? 'selected' : '' ?>>Peminjam</option>
                    </select>
                </div>
                <div class="col-md-4 mb-3"><label>Alamat</label>
                    <textarea name="alamat" class="form-control" rows="2"><?= htmlspecialchars($user_data['alamat']) ?></textarea>
                </div>
                <div class="col-md-3 mb-3"><label>No. Telepon</label>
                    <input type="text" name="no_telepon" class="form-control" value="<?= htmlspecialchars($user_data['no_telepon']) ?>">
                </div>
                <div class="col-md-2 d-flex align-items-end mb-3">
                    <button type="submit" name="update_user" class="btn btn-primary w-100"><i class="fas fa-save me-1"></i> Update</button>
                </div>
                <div class="col-md-2 d-flex align-items-end mb-3">
                    <a href="?page=manajemen_user" class="btn btn-secondary w-100"><i class="fas fa-times me-1"></i> Batal</a>
                </div>
            </div>
        </form>
        <?php endif; ?>

        <?php if (isset($_SESSION['success_msg'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?= $_SESSION['success_msg'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['success_msg']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['error_msg'])): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <?= $_SESSION['error_msg'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['error_msg']); ?>
        <?php endif; ?>

        <form method="get" class="mb-4">
            <input type="hidden" name="page" value="manajemen_user">
            <div class="input-group">
                <input type="text" name="search" class="form-control"
                       placeholder="Cari user... (nama/username/email)" value="<?= htmlspecialchars($search) ?>">
                <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i> Cari</button>
                <a href="?page=manajemen_user" class="btn btn-outline-secondary"><i class="fas fa-sync-alt"></i> Reset</a>
            </div>
            <small class="text-muted">Total data: <?= $total_data ?> user</small>
        </form>

        <!-- === Form Tambah User === -->
        <div class="card mb-4">
            <div class="card-header bg-light">
                <h6 class="mb-0"><i class="fas fa-user-plus me-2"></i>Tambah User Baru</h6>
            </div>
            <div class="card-body">
                <form method="post">
                    <div class="row">
                        <div class="col-md-3 mb-3"><label>Nama Lengkap</label><input type="text" name="nama" class="form-control" required></div>
                        <div class="col-md-2 mb-3"><label>Username</label><input type="text" name="username" class="form-control" required></div>
                        <div class="col-md-2 mb-3"><label>Password</label><input type="password" name="password" class="form-control" required></div>
                        <div class="col-md-3 mb-3"><label>Email</label><input type="email" name="email" class="form-control" required></div>
                        <div class="col-md-2 mb-3">
                            <label>Level</label>
                            <select name="level" class="form-select" required>
                                <option value="admin">Admin</option>
                                <option value="petugas">Petugas</option>
                                <option value="peminjam">Peminjam</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3"><label>Alamat</label><textarea name="alamat" class="form-control" rows="1" required></textarea></div>
                        <div class="col-md-2 mb-3"><label>No. Telepon</label><input type="text" name="no_telepon" class="form-control" required></div>
                        <div class="col-md-2 d-flex align-items-end mb-3">
                            <button type="submit" name="simpan_user" class="btn btn-primary w-100"><i class="fas fa-save me-1"></i> Simpan</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- === Tabel User === -->
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Alamat</th>
                        <th>No Tlp</th>
                        <th>Level</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($total_data > 0): ?>
                        <?php while ($user = mysqli_fetch_assoc($users)): ?>
                            <tr>
                                <td><?= $user['id_user'] ?></td>
                                <td><?= htmlspecialchars($user['nama']) ?></td>
                                <td><?= htmlspecialchars($user['username']) ?></td>
                                <td><?= htmlspecialchars($user['email']) ?></td>
                                <td><?= htmlspecialchars($user['alamat']) ?></td>
                                <td><?= htmlspecialchars($user['no_telepon']) ?></td>
                                <td><span class="badge bg-<?= $user['level'] == 'admin' ? 'danger' : ($user['level'] == 'petugas' ? 'warning text-black' : 'success') ?>"><?= ucfirst($user['level']) ?></span></td>
                                <td>
                                    <a href="?page=manajemen_user&edit=<?= $user['id_user'] ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                                    <a href="?page=manajemen_user&hapus=<?= $user['id_user'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus user ini?')"><i class="fas fa-trash"></i></a>
                                    <a href="?page=manajemen_user&reset_password=<?= $user['id_user'] ?>" class="btn btn-sm btn-info" onclick="return confirm('Reset password user ini ke default?')"><i class="fas fa-key"></i></a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="8" class="text-center">Tidak ada data user</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
