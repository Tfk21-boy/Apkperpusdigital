<?php
include('koneksi.php');

$id_user = $_SESSION['user']['id_user'];
$query = mysqli_query($koneksi, "SELECT * FROM user WHERE id_user='$id_user'");
$user = mysqli_fetch_assoc($query);

if (!$user) {
    echo '<script>alert("Data pengguna tidak ditemukan."); location.href="login.php";</script>';
    exit();
}

// 1. SETTING PATH FOTO
$folder_upload = 'assets/uploads/profiles/';
$foto_default = 'assets/images/default-profile.jpg';
$foto_nama_file = $user['username'] . '.jpg';
$path_foto = $folder_upload . $foto_nama_file;

// Buat folder jika belum ada
if (!file_exists($folder_upload)) {
    mkdir($folder_upload, 0777, true);
}

// 2. PROSES UPLOAD FOTO
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['foto_profil'])) {
    $file_sementara = $_FILES['foto_profil']['tmp_name'];
    $nama_file = $_FILES['foto_profil']['name'];
    $ukuran_file = $_FILES['foto_profil']['size'];

    // Validasi gambar
    $cek_gambar = getimagesize($file_sementara);
    if ($cek_gambar === false) {
        echo '<script>alert("File harus berupa gambar (JPG/PNG).");</script>';
    } elseif ($ukuran_file > 2000000) {
        echo '<script>alert("Ukuran file terlalu besar. Maksimal 2MB.");</script>';
    } elseif (!in_array(strtolower(pathinfo($nama_file, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png'])) {
        echo '<script>alert("Hanya format JPG/JPEG/PNG yang diperbolehkan.");</script>';
    } else {
        // Upload dan timpa file lama
        if (move_uploaded_file($file_sementara, $path_foto)) {
            echo '<script>alert("Foto profil berhasil diupdate!");</script>';
        } else {
            echo '<script>alert("Gagal mengupload foto. Coba lagi.");</script>';
        }
    }
}

// 3. PROSES UPDATE PROFIL
if (isset($_POST['update_profil'])) {
    $nama       = trim($_POST['nama']);
    $username   = trim($_POST['username']);
    $email      = trim($_POST['email']);
    $alamat     = trim($_POST['alamat']);
    $no_telepon = trim($_POST['no_telepon']);
    $level      = trim($_POST['level']);

    if (empty($nama) || empty($username) || empty($email) || empty($alamat) || empty($no_telepon) || empty($level)) {
        echo '<script>alert("Semua kolom wajib diisi!");</script>';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo '<script>alert("Format email tidak valid!");</script>';
    } else {
        $update = mysqli_query($koneksi, "UPDATE user SET 
            nama='$nama', 
            username='$username', 
            email='$email', 
            alamat='$alamat', 
            no_telepon='$no_telepon', 
            level='$level'
            WHERE id_user='$id_user'");

        if ($update) {
            $_SESSION['user']['username'] = $username; // update sesi juga
            echo '<script>alert("Profil berhasil diperbarui!"); location.href="profil.php";</script>';
        } else {
            echo '<script>alert("Gagal update profil: ' . mysqli_error($koneksi) . '");</script>';
        }
    }
}

// 4. TAMPILKAN FOTO PROFIL DENGAN VERSI (untuk bypass cache)
$foto_tampil = file_exists($path_foto) ? $path_foto . '?v=' . filemtime($path_foto) : $foto_default;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Pengguna</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        body {
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('assets/img/gedung_sate.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            min-height: 100vh;
        }

        .card {
            background-color: rgba(255, 255, 255, 0.9);
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            overflow: hidden;
        }

        .profile-header {
            background: linear-gradient(135deg,#FFD700 0%,rgb(0, 0, 0) 100%);
            color: white;
            padding: 20px;
            text-align: center;
        }

        .profile-photo-container {
            position: relative;
            width: 150px;
            margin: 0 auto;
        }

        .profile-photo {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 5px solid white;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .btn-upload {
            position: absolute;
            bottom: 10px;
            right: 10px;
            background: #4e73df;
            color: white;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .btn-upload:hover {
            background: #2e59d9;
        }

        #fileInput {
            display: none;
        }

        .profile-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 10px;
        }

        .profile-table th {
            width: 30%;
            background-color: #f8f9fa;
            padding: 12px 15px;
            font-weight: 600;
            border-radius: 5px 0 0 5px;
        }

        .profile-table td {
            padding: 12px 15px;
            background-color: white;
            border-radius: 0 5px 5px 0;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }

        .modal-content {
            border-radius: 15px;
            overflow: hidden;
        }

        .modal-header {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: white;
        }
    </style>
</head>
<body>
    <div id="layoutAuthentication">
        <div id="layoutAuthentication_content">
            <main>
                <div class="container py-5">
                    <div class="row justify-content-center">
                        <div class="col-lg-8">
                            <div class="card">
                                <div class="profile-header">
                                    <form method="post" enctype="multipart/form-data" id="photoForm">
                                        <div class="profile-photo-container">
                                            <img src="<?= $foto_tampil ?>" alt="Foto Profil" style="width: 120px; height: 120px; border-radius: 50%;>" 
                                                 class="profile-photo" 
                                                 id="photoPreview"
                                                 alt="Foto Profil">
                                            <div class="btn-upload" onclick="document.getElementById('fileInput').click()">
                                                <i class="fas fa-camera"></i>
                                            </div>
                                            <input type="file" id="fileInput" name="foto_profil" accept="image/*" onchange="previewPhoto()">
                                        </div>
                                    </form>
                                    <h3 class="text-white mt-3"><?php echo $user['nama']; ?></h3>
                                    <p class="text-white-50"><?php echo ucfirst($user['level']); ?></p>
                                </div>
                                
                                <div class="card-body">
                                    <table class="profile-table">
                                        <tr>
                                            <th>Nama Lengkap</th>
                                            <td><?php echo $user['nama']; ?></td>
                                        </tr>
                                        <tr>
                                            <th>ID User</th>
                                            <td><?php echo $user['id_user']; ?></td>
                                        </tr>
                                        <tr>
                                            <th>Username</th>
                                            <td><?php echo $user['username']; ?></td>
                                        </tr>
                                        <tr>
                                            <th>Email</th>
                                            <td><?php echo $user['email']; ?></td>
                                        </tr>
                                        <tr>
                                            <th>No. Telepon</th>
                                            <td><?php echo $user['no_telepon']; ?></td>
                                        </tr>
                                        <tr>
                                            <th>Alamat</th>
                                            <td><?php echo $user['alamat']; ?></td>
                                        </tr>
                                        <tr>
                                            <th>Level</th>
                                            <td><?php echo $user['level']; ?></td>
                                        </tr>
                                    </table>
                                    
                                    <div class="text-center mt-4">
                                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                                            <i class="fas fa-edit me-2"></i> Edit Profil
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Edit Profile Modal -->
    <div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Profil Pengguna</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form method="post">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama Lengkap</label>
                                <input class="form-control" type="text" name="nama" value="<?php echo $user['nama']; ?>" required />
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Username</label>
                                <input class="form-control" type="text" name="username" value="<?php echo $user['username']; ?>" required />
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email</label>
                                <input class="form-control" type="email" name="email" value="<?php echo $user['email']; ?>" required />
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">No. Telepon</label>
                                <input class="form-control" type="text" name="no_telepon" value="<?php echo $user['no_telepon']; ?>" required />
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Alamat</label>
                            <textarea class="form-control" name="alamat" rows="3" required><?php echo $user['alamat']; ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Level</label>
                            <input type="text" class="form-control" value="<?= ucfirst($user['level']) ?>" disabled>
                            <input type="hidden" name="level" value="<?= $user['level'] ?>">
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                            <button type="submit" name="update_profil" class="btn btn-primary">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function previewPhoto() {
            const fileInput = document.getElementById('fileInput');
            const photoPreview = document.getElementById('photoPreview');
            
            if (fileInput.files && fileInput.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    photoPreview.src = e.target.result;
                    
                    // Otomatis submit form setelah memilih foto
                    const form = document.getElementById('photoForm');
                    const formData = new FormData(form);
                    
                    fetch('profil.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => {
                        if (response.ok) {
                            location.reload(); // Refresh halaman setelah upload
                        }
                    });
                }
                
                reader.readAsDataURL(fileInput.files[0]);
            }
        }
    </script>
</body>
</html>