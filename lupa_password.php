<?php
    include "koneksi.php";
    
    $error = '';
    $success = '';
    
    if(isset($_POST['reset'])) {
        $email = trim($_POST['email']);
        $new_password = trim($_POST['new_password']);
        $confirm_password = trim($_POST['confirm_password']);
        
        // Validasi input
        if(empty($email)) {
            $error = "Email wajib diisi!";
        } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Format email tidak valid!";
        } elseif(empty($new_password)) {
            $error = "Password baru wajib diisi!";
        } elseif(strlen($new_password) < 8) {
            $error = "Password minimal 8 karakter!";
        } elseif($new_password !== $confirm_password) {
            $error = "Konfirmasi password tidak cocok!";
        } else {
            // Cek apakah email terdaftar
            $check = mysqli_query($koneksi, "SELECT * FROM user WHERE email='$email'");
            if(mysqli_num_rows($check) > 0) {
                // Hash password baru
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                
                // Update password hanya untuk user dengan email yang sesuai
                $update = mysqli_query($koneksi, "UPDATE user SET password='$hashed_password' WHERE email='$email'");
                
                if($update) {
                    $success = "Password berhasil direset! Silakan login dengan password baru Anda.";
                } else {
                    $error = "Gagal mereset password. Silakan coba lagi.";
                }
            } else {
                $error = "Email tidak terdaftar!";
            }
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Lupa Password - Perpustakaan Digital</title>
        <link href="css/styles.css" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
        <style>
            /* Warna utama */
            .bg-primary {
                background-color: rgb(225, 208, 138) !important; /* Kuning kalem */
            }

            /* Card styling */
            .card {
                border-radius: 10px;
                box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            }

            /* Warna tombol */
            .btn-primary {
                background-color: #f1c40f;
                border-color: #f1c40f;
                color: #000;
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
            
            /* Animasi */
            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(10px); }
                to { opacity: 1; transform: translateY(0); }
            }
            
            .animated {
                animation: fadeIn 0.5s ease-out;
            }
            
            /* Alert styling */
            .alert-custom {
                border-radius: 8px;
                border-left: 4px solid;
            }
            
            /* Password strength indicator */
            .password-strength {
                height: 5px;
                margin-top: 5px;
                background: #eee;
                border-radius: 3px;
                overflow: hidden;
            }
            
            .password-strength span {
                display: block;
                height: 100%;
                transition: width 0.3s;
            }
            
            .strength-0 { width: 20%; background: #e74c3c; }
            .strength-1 { width: 40%; background: #e67e22; }
            .strength-2 { width: 60%; background: #f1c40f; }
            .strength-3 { width: 80%; background: #2ecc71; }
            .strength-4 { width: 100%; background: #27ae60; }
        </style>
    </head>
    <body class="bg-primary">
        <div id="layoutAuthentication">
            <div id="layoutAuthentication_content">
                <main>
                    <div class="container">
                        <div class="row justify-content-center">
                            <div class="col-lg-5">
                                <div class="card shadow-lg border-0 rounded-lg mt-5 animated">
                                    <div class="card-header">
                                        <h3 class="text-center font-weight-light my-4">Reset Password</h3>
                                    </div>
                                    <div class="card-body">
                                        <?php if($error): ?>
                                        <div class="alert alert-danger alert-custom alert-dismissible fade show">
                                            <?php echo $error; ?>
                                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                        </div>
                                        <?php endif; ?>
                                        
                                        <?php if($success): ?>
                                        <div class="alert alert-success alert-custom alert-dismissible fade show">
                                            <?php echo $success; ?>
                                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                        </div>
                                        <?php endif; ?>
                                        
                                        <p class="text-center mb-4">Masukkan email dan password baru Anda</p>
                                        
                                        <form method="post">
                                            <div class="form-group mb-4">
                                                <label class="small mb-1">Email Terdaftar</label>
                                                <div class="input-group">
                                                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                                    <input class="form-control py-3" type="email" name="email" placeholder="contoh@email.com" required />
                                                </div>
                                            </div>
                                            
                                            <div class="form-group mb-3">
                                                <label class="small mb-1">Password Baru</label>
                                                <div class="input-group">
                                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                                    <input class="form-control py-3" type="password" name="new_password" id="new_password" placeholder="Minimal 8 karakter" required />
                                                    <button class="input-group-text toggle-password" type="button">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                </div>
                                                <div class="password-strength mt-2">
                                                    <span id="password-strength-bar"></span>
                                                </div>
                                                <small class="text-muted">Password harus minimal 8 karakter</small>
                                            </div>
                                            
                                            <div class="form-group mb-4">
                                                <label class="small mb-1">Konfirmasi Password Baru</label>
                                                <div class="input-group">
                                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                                    <input class="form-control py-3" type="password" name="confirm_password" id="confirm_password" placeholder="Ketik ulang password" required />
                                                    <button class="input-group-text toggle-password" type="button">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                </div>
                                                <div id="password-match" class="small mt-1"></div>
                                            </div>
                                            
                                            <div class="d-flex align-items-center justify-content-between mt-4 mb-0">
                                                <button class="btn btn-primary" type="submit" name="reset">
                                                    <i class="fas fa-sync-alt me-2"></i> Reset Password
                                                </button>
                                                <a class="btn btn-danger" href="login.php">
                                                    <i class="fas fa-arrow-left me-2"></i> Kembali
                                                </a>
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
        <script>
            // Toggle password visibility
            document.querySelectorAll('.toggle-password').forEach(button => {
                button.addEventListener('click', function() {
                    const input = this.parentElement.querySelector('input');
                    const icon = this.querySelector('i');
                    if (input.type === 'password') {
                        input.type = 'text';
                        icon.classList.replace('fa-eye', 'fa-eye-slash');
                    } else {
                        input.type = 'password';
                        icon.classList.replace('fa-eye-slash', 'fa-eye');
                    }
                });
            });
            
            // Password strength indicator
            document.getElementById('new_password').addEventListener('input', function() {
                const password = this.value;
                const strengthBar = document.getElementById('password-strength-bar');
                let strength = 0;
                
                if (password.length >= 8) strength++;
                if (password.match(/[a-z]+/)) strength++;
                if (password.match(/[A-Z]+/)) strength++;
                if (password.match(/[0-9]+/)) strength++;
                if (password.match(/[$@#&!]+/)) strength++;
                
                strengthBar.className = '';
                strengthBar.classList.add('strength-' + Math.min(strength, 4));
            });
            
            // Password match checker
            document.getElementById('confirm_password').addEventListener('input', function() {
                const confirm = this.value;
                const password = document.getElementById('new_password').value;
                const matchText = document.getElementById('password-match');
                
                if (confirm === '') {
                    matchText.textContent = '';
                    matchText.style.color = '';
                } else if (confirm === password) {
                    matchText.textContent = 'Password cocok';
                    matchText.style.color = 'green';
                } else {
                    matchText.textContent = 'Password tidak cocok';
                    matchText.style.color = 'red';
                }
            });
            
            // Animasi tombol saat diklik
            document.querySelector('button[type="submit"]').addEventListener('click', function() {
                this.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Memproses...';
            });
        </script>
    </body>
</html>