<?php
    include "koneksi.php";
    if(!isset($_SESSION['user'])){
        header('location:login.php');
    }
    
    // Get current page for active menu highlighting
    $current_page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="Perpustakaan Digital Modern - Temukan dan pinjam buku favorit Anda" />
        <meta name="keywords" content="perpustakaan, buku digital, pinjam buku" />
        <meta name="author" content="Nama Anda" />
        <title>Perpustakaan DPRD JABAR</title>
        <link rel="icon" type="img/png" href="logo.png">

        <!-- Favicon -->
        <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
        
        <!-- Font Awesome -->
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
        
        <!-- Google Fonts -->
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

        <!-- Bootstrap Icons -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
        
        <!-- CSS Modern -->
        <link href="css/styles.css" rel="stylesheet" />
        <link href="css/modern-genz.css" rel="stylesheet" />
        
        <!-- DataTables CSS -->
        <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
        
        <!-- Custom CSS for icons -->
        <style>
            /* Ensure Font Awesome icons are displayed */
            .sb-nav-link-icon i {
                font-family: 'Font Awesome 6 Free' !important;
                font-weight: 900 !important;
                display: inline-block !important;
                font-style: normal !important;
                font-variant: normal !important;
                text-rendering: auto !important;
                -webkit-font-smoothing: antialiased !important;
            }
            
            /* Sidebar icon styling */
            .sb-sidenav-dark .sb-nav-link-icon i {
                color: rgba(255, 255, 255, 0.8) !important;
                font-size: 1rem !important;
            }
            
            /* Navbar logo adjustment */
            .navbar-brand img {
                height: 30px;
                margin-right: 10px;
            }
            
            /* Ensure proper spacing for icons */
            .sb-nav-link-icon {
                display: inline-block;
                width: 1.5rem;
                text-align: center;
                margin-right: 0.5rem;
            }
            
            /* Active menu item styling */
            .sb-sidenav-dark .nav-link.active {
                background-color: rgba(255, 255, 255, 0.2);
                color: white !important;
                border-left: 3px solid #fff;
            }
            
            /* Hover effect for menu items */
            .sb-sidenav-dark .nav-link:hover:not(.active) {
                background-color: rgba(255, 255, 255, 0.1);
            }
        </style>
    </head>
    <body class="sb-nav-fixed">
        <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
            <!-- Navbar Brand-->
            <a class="navbar-brand ps-3 d-flex align-items-center" href="index.php">
                <!-- Tambahkan img tag untuk logo -->
                <img src="assets/img/logo.png" alt="Logo Perpustakaan" height="30" class="me-2">
                <span class="fw-bold">PERPUSTAKAAN DPRD JABAR</span>
            </a>
            
            <!-- Mobile Toggle -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <!-- Navbar Items -->
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <!-- Sidebar Toggle-->
                <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle">
                    <i class="fas fa-bars"></i>
                </button>
                
                <!-- Search Bar -->
                <form class="d-none d-md-inline-block form-inline ms-auto me-0 me-md-3 my-2 my-md-0">
                    <div class="input-group shadow-sm">
                        <input class="form-control border-0" type="text" placeholder="Cari buku..." aria-label="Search">
                        <button class="btn btn-light" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </form>
                
            </div>
        </nav>
        <div id="layoutSidenav">
            <div id="layoutSidenav_nav">
                <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion" style="background-color: #2F2F2F;">
                    <div class="sb-sidenav-menu">
                        <div class="nav">
                            <div class="sb-sidenav-menu-heading text-uppercase small fw-bold text-muted">Menu Utama</div>
                            <a class="nav-link py-3 <?php echo ($current_page == 'dashboard' || $current_page == '') ? 'active' : ''; ?>" href="?">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Dashboard
                            </a>
                            <!-- ==================== MENU ADMIN & PETUGAS ==================== -->
                            <?php if ($_SESSION['user']['level'] == 'admin' || $_SESSION['user']['level'] == 'petugas'): ?>
                                <!-- ADMINISTRASI -->
                                <div class="sb-sidenav-menu-heading text-uppercase small fw-bold text-muted">Administrasi</div>

                                <a class="nav-link py-3 <?php echo ($current_page == 'kategori') ? 'active' : ''; ?>" href="?page=kategori">
                                    <div class="sb-nav-link-icon"><i class="fas fa-tags"></i></div>
                                    Kategori Buku
                                </a>
                                <a class="nav-link py-3 <?php echo ($current_page == 'buku') ? 'active' : ''; ?>" href="?page=buku">
                                    <div class="sb-nav-link-icon"><i class="fas fa-book"></i></div>
                                    Manajemen Buku
                                </a>
                                <a class="nav-link py-3 <?php echo ($current_page == 'user_update') ? 'active' : ''; ?>" href="?page=user_update">
                                    <div class="sb-nav-link-icon"><i class="fas fa-users"></i></div>
                                    User Aktif
                                </a>

                                <?php if ($_SESSION['user']['level'] == 'admin'): ?>
                                    <a class="nav-link py-3 <?php echo ($current_page == 'manajemen_user') ? 'active' : ''; ?>" href="?page=manajemen_user">
                                        <div class="sb-nav-link-icon"><i class="fas fa-users-cog"></i></div>
                                        Manajemen User
                                    </a>
                                <?php endif; ?>
                            <?php endif; ?>

                            <!-- ==================== MENU PEMINJAMAN (Admin, Petugas, Peminjam) ==================== -->
                            <?php if (in_array($_SESSION['user']['level'], ['admin', 'petugas', 'peminjam'])): ?>
                                <div class="sb-sidenav-menu-heading text-uppercase small fw-bold text-muted">Aksi</div>
                                
                                <a class="nav-link py-3 <?php echo ($current_page == 'peminjaman') ? 'active' : ''; ?>" href="?page=peminjaman">
                                    <div class="sb-nav-link-icon"><i class="fas fa-book-reader"></i></div>
                                    Peminjaman
                                </a>
                                <a class="nav-link py-3 <?php echo ($current_page == 'riwayat') ? 'active' : ''; ?>" href="?page=riwayat">
                                    <div class="sb-nav-link-icon"><i class="fas fa-history"></i></div>
                                    Riwayat Saya
                                </a>
                            <?php endif; ?>

                            <!-- ==================== MENU INTERAKSI ==================== -->
                            <?php if ($_SESSION['user']['level'] === 'admin'): ?>
                                <div class="sb-sidenav-menu-heading text-uppercase small fw-bold text-muted">Interaksi</div>
                                <a class="nav-link py-3 <?php echo ($current_page == 'ulasan') ? 'active' : ''; ?>" href="?page=ulasan">
                                    <div class="sb-nav-link-icon"><i class="fas fa-comment-dots"></i></div>
                                    Ulasan Buku
                                </a>
                            <?php endif; ?>
                            <!-- MENU LAPORAN (NON-PEMINJAM) -->
                            <?php if ($_SESSION['user']['level'] != 'peminjam'): ?>
                                <a class="nav-link py-3 <?php echo ($current_page == 'laporan') ? 'active' : ''; ?>" href="?page=laporan">
                                    <div class="sb-nav-link-icon"><i class="fas fa-chart-bar"></i></div>
                                    Laporan
                                </a>
                            <?php endif; ?>

                            <!-- ==================== MENU AKUN ==================== -->
                            <div class="sb-sidenav-menu-heading text-uppercase small fw-bold text-muted">Akun</div>
                            <a class="nav-link py-3 <?php echo ($current_page == 'profil') ? 'active' : ''; ?>" href="?page=profil">
                                <div class="sb-nav-link-icon"><i class="fas fa-user-cog"></i></div>
                                Pengaturan Profil
                            </a>
                            <a class="nav-link py-3" href="logout.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-sign-out-alt"></i></div>
                                Keluar
                            </a>

                    <div class="sb-sidenav-footer bg-dark">
                        <div class="small">Login sebagai:</div>
                        <div class="fw-bold text-white"><?php echo $_SESSION['user']['nama']; ?></div>
                        <div class="badge bg-info mt-2"><?php echo ucfirst($_SESSION['user']['level']); ?></div>
                    </div>
                </nav>
            </div>
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4 mt-4">

                      <?php 
                        $page = isset($_GET['page']) ? $_GET['page'] : 'home';
                        if(file_exists($page . '.php')){
                            include $page . '.php';
                        }else{
                            include '404.php';
                        }
                      ?>  
                    </div>
                </main>
                <footer class="py-4 mt-auto" style="background-color: var(--secondary);">
                    <div class="container-fluid px-4">
                        <div class="d-flex flex-column flex-md-row align-items-center justify-content-between small">
                            <div class="text-white mb-2 mb-md-0">
                                &copy; 2023 Perpustakaan Digital. All rights reserved.
                            </div>
                            <div class="d-flex">
                                <a href="#" class="text-white me-3 text-decoration-none">Privacy Policy</a>
                                <a href="#" class="text-white me-3 text-decoration-none">Terms & Conditions</a>
                                <a href="#" class="text-white text-decoration-none">Contact Us</a>
                            </div>
                        </div>
                    </div>
                </footer>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="js/scripts.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
        <script src="assets/demo/chart-area-demo.js"></script>
        <script src="assets/demo/chart-bar-demo.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script src="js/datatables-simple-demo.js"></script>
    </body>
</html>