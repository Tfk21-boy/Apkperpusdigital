<?php
include 'koneksi.php';

if ($_SESSION['user']['level'] !== 'admin') {
    echo "<script>alert('Akses ditolak.'); window.location.href='index.php';</script>";
    exit;
}

$tanggalHariIni = date('Y-m-d');

$query = mysqli_query($koneksi, "
    SELECT u.id_user, u.nama, u.username, u.level, aktivitas.aksi 
    FROM (
        SELECT id_user, 'Peminjaman' AS aksi FROM peminjaman WHERE DATE(tanggal_peminjaman) = '$tanggalHariIni'
        UNION ALL
        SELECT id_user, 'Pengembalian' AS aksi FROM peminjaman WHERE tanggal_pengembalian IS NOT NULL AND DATE(tanggal_pengembalian) = '$tanggalHariIni'
        UNION ALL
        SELECT id_user, 'Ulasan' AS aksi FROM ulasan WHERE DATE(tanggal) = '$tanggalHariIni'
    ) AS aktivitas
    JOIN user u ON u.id_user = aktivitas.id_user
    ORDER BY u.nama ASC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Update Hari Ini</title>
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-warning text-black">
            <h5 class="mb-0">📋 Aktivitas User Hari Ini (<?= date('d M Y') ?>)</h5>
        </div>
        <div class="card-body">
            <?php if (mysqli_num_rows($query) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 50px;">No</th>
                                <th>Nama</th>
                                <th>Username</th>
                                <th>Level</th>
                                <th>Aktivitas</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1;
                            while($user = mysqli_fetch_assoc($query)):
                                $badgeClass = match($user['aksi']) {
                                    'Peminjaman' => 'bg-warning text-dark',
                                    'Pengembalian' => 'bg-success',
                                    'Ulasan' => 'bg-primary',
                                    default => 'bg-secondary'
                                };
                            ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= htmlspecialchars($user['nama']) ?></td>
                                <td><?= htmlspecialchars($user['username']) ?></td>
                                <td><span class="badge bg-secondary text-capitalize"><?= $user['level'] ?></span></td>
                                <td><span class="badge <?= $badgeClass ?>"><?= $user['aksi'] ?></span></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-info mb-0">Tidak ada aktivitas dari user hari ini.</div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
