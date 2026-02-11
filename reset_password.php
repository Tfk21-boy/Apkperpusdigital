<?php
include "koneksi.php";

$error = '';
$success = '';

if(isset($_GET['token'])) {
    $token = $_GET['token'];
    
    // Cek token di database
    $check = mysqli_query($koneksi, "SELECT * FROM user WHERE reset_token='$token' AND reset_expiry > NOW()");
    
    if(mysqli_num_rows($check) > 0) {
        $user = mysqli_fetch_assoc($check);
        
        if(isset($_POST['reset'])) {
            $password = trim($_POST['password']);
            $confirm_password = trim($_POST['confirm_password']);
            
            if(empty($password) || empty($confirm_password)) {
                $error = "Password tidak boleh kosong!";
            } elseif($password != $confirm_password) {
                $error = "Password tidak cocok!";
            } elseif(strlen($password) < 8) {
                $error = "Password minimal 8 karakter!";
            } else {
                // Update password dan hapus token
                $hashed_password = md5($password);
                mysqli_query($koneksi, "UPDATE user SET password='$hashed_password', reset_token=NULL, reset_expiry=NULL WHERE id=".$user['id']);
                
                $success = "Password berhasil direset! Silakan login dengan password baru Anda.";
            }
        }
    } else {
        $error = "Token tidak valid atau sudah kadaluarsa!";
        header("Refresh: 3; url=forgot-password.php");
    }
} else {
    header("Location: forgot-password.php");
    exit();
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
        <title>Reset Password - Perpustakaan Digital</title>
        <link href="css/styles.css" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
        <style>
            .bg-primary {
                background-color: rgb(225, 208, 138) !important;
            }
            
            .card {
                border-radius: 10px;
                box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            }
            
            .btn-primary {
                background-color: #f1c40f;
                border-color: #f1c40f;
                color: #000;
            }
            
            .password-container {
                position: relative;
            }
            
            .toggle-password {
                position: absolute;
                right: 10px;
                top: 50%;
                transform: translateY(-50%);
                cursor: pointer;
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
                                    <div class="card-header">
                                        <h3 class="text-center font-weight-light my-4">Reset Password</h3>
                                    </div>
                                    <div class="card-body">
                                        <?php if($error): ?>
                                        <div class="alert alert-danger alert-dismissible fade show">
                                            <?php echo $error; ?>
                                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                        </div>
                                        <?php endif; ?>
                                        
                                        <?php if($success): ?>
                                        <div class="alert alert-success alert-dismissible fade show">
                                            <?php echo $success; ?>
                                            <div class="mt-3 text-center">
                                                <a href="login.php" class="btn btn-primary">Login Sekarang</a>
                                            </div>
                                        </div>
                                        <?php else: ?>
                                        
                                        <form method="post">
                                            <div class="form-group mb-4">
                                                <label class="small mb-1">Password Baru</label>
                                                <div class="password-container">
                                                    <input class="form-control py-3" type="password" name="password" placeholder="Minimal 8 karakter" required />
                                                    <i class="fas fa-eye toggle-password" onclick="togglePassword(this)"></i>
                                                </div>
                                            </div>
                                            
                                            <div class="form-group mb-4">
                                                <label class="small mb-1">Konfirmasi Password</label>
                                                <input class="form-control py-3" type="password" name="confirm_password" placeholder="Ketik ulang password" required />
                                            </div>
                                            
                                            <div class="d-flex align-items-center justify-content-between mt-4 mb-0">
                                                <button class="btn btn-primary" type="submit" name="reset">
                                                    <i class="fas fa-sync-alt me-2"></i> Reset Password
                                                </button>
                                            </div>
                                        </form>
                                        <?php endif; ?>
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
            function togglePassword(icon) {
                const input = icon.previousElementSibling;
                if(input.type === "password") {
                    input.type = "text";
                    icon.classList.replace("fa-eye", "fa-eye-slash");
                } else {
                    input.type = "password";
                    icon.classList.replace("fa-eye-slash", "fa-eye");
                }
            }
        </script>
    </body>
</html>