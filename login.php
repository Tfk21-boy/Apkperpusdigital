<?php
include "koneksi.php";

// Cek jika ada cookie tersimpan
$remembered_username = isset($_COOKIE['remember_username']) ? $_COOKIE['remember_username'] : '';
$remembered_password = isset($_COOKIE['remember_password']) ? $_COOKIE['remember_password'] : '';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password_input = md5($_POST['password']);

    $data = mysqli_query($koneksi, "SELECT * FROM user WHERE username='$username' AND password='$password_input'");
    $cek = mysqli_num_rows($data);
    if ($cek > 0) {
        $user_data = mysqli_fetch_array($data);
        $_SESSION['user'] = $user_data;
        $_SESSION['id_user'] = $user_data['id_user'];
        $_SESSION['level'] = $user_data['level'];

        // Jika "Ingatkan Saya" dicentang, simpan cookie selama 7 hari
        if (isset($_POST['remember'])) {
            setcookie('remember_username', $username, time() + (86400 * 7), "/");
            setcookie('remember_password', $_POST['password'], time() + (86400 * 7), "/");
        } else {
            setcookie('remember_username', '', time() - 3600, "/");
            setcookie('remember_password', '', time() - 3600, "/");
        }

        echo '<script>alert("Selamat Datang, login Berhasil"); location.href="index.php";</script>';
    } else {
        echo '<script>alert("Maaf, Username/Password SALAH")</script>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"> <!-- Changed to UTF-8 explicitly -->
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Updated viewport -->
    <title>Login ke Perpustakaan Digital</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    
    <style>
        /* Gen-Z Yellow Color Palette */
        :root {
            --yellow-vibrant: #FFEA00;
            --yellow-muted: #FFF9A5;
            --yellow-dark: #FFD600;
            --yellow-light: #FFFACD;
            --dark: #1A1A1A;
            --light: #FFFDF7;
            --accent: #FF5E5B;
        }

        body {
            background: linear-gradient(-45deg, #FFEA00, #FFD600, #FFF9A5, #FFFACD);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .card {
            border: none;
            border-radius: 20px;
            overflow: hidden;
            backdrop-filter: blur(12px);
            background-color: rgba(255, 255, 255, 0.85);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .logo-animated {
            animation: float 3s ease-in-out infinite;
            width: 100px;
            margin-bottom: 15px;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .btn-primary {
            background-color: var(--yellow-dark);
            border: none;
            color: var(--dark);
            font-weight: 600;
            padding: 10px 20px;
            border-radius: 10px;
        }

        .form-control {
            border-radius: 10px;
            padding: 12px 15px;
        }

        /* Fix for text display issues */
        body, input, button, a {
            text-rendering: optimizeLegibility;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card">
                    <div class="card-header bg-transparent border-0 text-center">
                        <img src="assets/img/logo.png" alt="Logo" class="logo-animated">
                        <h3 class="mt-2">Perpustakaan DPRD</h3>
                    </div>
                    <div class="card-body">
                        <?php
                        if (isset($_POST['login'])) {
                            $username = $_POST['username'];
                            $password = md5($_POST['password']);

                            $data = mysqli_query($koneksi, "SELECT * FROM user WHERE username='$username' AND password='$password'");
                            $cek = mysqli_num_rows($data);
                            if ($cek > 0) {
                                $user_data = mysqli_fetch_array($data);
                                $_SESSION['user'] = $user_data;
                                $_SESSION['id_user'] = $user_data['id_user']; // ✅ tambahkan ini
                                $_SESSION['level'] = $user_data['level'];     // ✅ optional
                                echo '<script>alert("Selamat Datang, login Berhasil"); location.href="index.php";</script>';
                            } else {
                                echo '<script>alert("Maaf, Username/Password SALAH")</script>';
                            }
                        }
                        ?>
                        <form method="post">
                            <div class="mb-3">
                                <label for="username" class="form-label">Username</label>
                                <input type="text" class="form-control" id="username" name="username" placeholder="Masukkan username"
                                    value="<?= htmlspecialchars($remembered_username) ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <div class="input-group">
                                    <input type="password" class="form-control" id="password" name="password"
                                        placeholder="Masukkan password" value="<?= htmlspecialchars($remembered_password) ?>" required>
                                    <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember"
                                    <?= ($remembered_username ? 'checked' : '') ?>>
                                <label class="form-check-label" for="remember">
                                    Ingatkan Saya
                                </label>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" name="login" class="btn btn-primary">Login</button>
                            </div>
                        </form>

                        <div class="text-center mt-3">
                            <span class="mx-2">Tidak Punya Akun?</span>
                            <a href="register.php" class="btn btn-link">Register</a>
                          <!--  <span class="mx-2">|</span>
                            <a href="lupa_password.php" class="btn btn-link">Lupa Password?</a> -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle password visibility
        document.getElementById('togglePassword').addEventListener('click', function() {
            const password = document.getElementById('password');
            const icon = this.querySelector('i');
            if (password.type === 'password') {
                password.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                password.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        });
    </script>
</body>
</html>