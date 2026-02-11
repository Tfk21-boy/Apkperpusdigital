<?php
    include "koneksi.php";
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Register ke Perpustakaan Digital</title>
        <link href="css/styles.css" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
        <style>
            /* Warna utama */
            .bg-primary {
                background-color:#FFEA00 !important; /* Kuning kalem */
            }

            /* Warna tombol */
            .btn-primary {
                background-color: #f1c40f;
                border-color: #f1c40f;
            }

            .btn-primary:hover {
                background-color: #d4ac0d;
                border-color: #d4ac0d;
            }

            .btn-danger {
                background-color: #e74c3c;
                border-color: #e74c3c;
            }

            .btn-danger:hover {
                background-color: #c0392b;
                border-color: #c0392b;
            }
        </style>
    </head>
    <body class="bg-primary">
        <div id="layoutAuthentication">
            <div id="layoutAuthentication_content">
                <main>
                    <div class="container">
                        <div class="row justify-content-center">
                            <div class="col-lg-5">
                                <div class="card shadow-lg border-0 rounded-lg mt-5">
                                    <div class="card-header"><h3 class="text-center font-weight-light my-4">Register Perpustakaan</h3></div>
                                    <div class="card-body">
                                        <?php
                                            if (isset($_POST['register'])) {
                                                $nama = trim($_POST['nama']);
                                                $email = trim($_POST['email']);
                                                $alamat = trim($_POST['alamat']);
                                                $no_telepon = trim($_POST['no_telepon']);
                                                $username = trim($_POST['username']);
                                                $password = trim($_POST['password']);
                                                $level = trim($_POST['level']);
                                            
                                                // Validasi input tidak boleh kosong
                                                if (empty($nama) || empty($email) || empty($alamat) || empty($no_telepon) || empty($username) || empty($password) || empty($level)) {
                                                    echo '<script>alert("Semua field wajib diisi!");</script>';
                                                } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                                                    echo '<script>alert("Email tidak valid!");</script>';
                                                } else {
                                                     // Mendapatkan URL Gravatar
                                                    $emailHash = md5(strtolower(trim($email)));
                                                    $foto = "https://www.gravatar.com/avatar/$emailHash";
                                                    // Masukkan ke database
                                                    $password = md5($password); // Enkripsi password
                                                    $insert = mysqli_query($koneksi, "INSERT INTO user(nama, email, alamat, no_telepon, username, password, level,foto) 
                                                                                      VALUES('$nama', '$email', '$alamat', '$no_telepon', '$username', '$password', '$level','$foto')");
                                                    if ($insert) {
                                                        echo '<script>alert("Registrasi berhasil! Silakan login."); location.href="login.php";</script>';
                                                    } else {
                                                        echo '<script>alert("Registrasi gagal, silakan coba lagi.");</script>';
                                                    }
                                                }
                                            }
                                        ?>
                                        <form method="post">
                                            <div class="form-group">
                                                <label class="small mb-1">Nama Lengkap</label>
                                                <input class="form-control pay-4" id="inputEmail" type="text" required name="nama" placeholder="Masukan Nama Lengkap" />
                                            </div>
                                            <div class="form-group">
                                                <label class="small mb-1">Email Address</label>
                                                <input class="form-control pay-4" id="inputEmail" type="text" required name="email" placeholder="Masukan Alamat Email" />
                                            </div>
                                            <div class="form-group">
                                                <label class="small mb-1">No. Telepon</label>
                                                <input class="form-control pay-4" id="inputEmail" type="text" required name="no_telepon" placeholder="Masukan No. Telepon" />
                                            </div>
                                            <div class="form-group">
                                                <label class="small mb-1">Alamat</label>
                                                <textarea name="alamat" rows="5" required class="form-control"></textarea>
                                            </div>
                                            <div class="form-group">
                                                <label class="small mb-1" for="inputEmail">Username</label>
                                                <input class="form-control pay-4" id="inputEmail" required type="text" name="username" placeholder="Input Username" />
                                            </div>
                                            <div class="form-group">
                                                <label class="small mb-1" for="inputPassword">Password</label>
                                                <input class="form-control pay-4" id="inputPassword" required name="password" type="password" placeholder="Password" />
                                            </div>
                                            <input type="hidden" name="level" value="peminjam">
                                            <div class="d-flex align-items-center justify-content-between mt-4 mb-0">
                                                <button class="btn btn-primary" type="submit" name="register" value="register">Register</button>
                                                <a class="btn btn-danger" href="login.php">Login</a>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="card-footer text-center py-3">
                                        <div class="small">&copy; 2025 Perpustakaan Digiatal</div>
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
</html>
