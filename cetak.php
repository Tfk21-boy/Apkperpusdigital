<?php
include "koneksi.php";
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Cek apakah user sudah login
if (!isset($_SESSION['id_user'])) {
    die("Akses ditolak. Anda harus login terlebih dahulu.");
}
$id_user_admin = $_SESSION['id_user'];

// Tangkap filter dari GET
$tanggal_dari = isset($_GET['tanggal_dari']) ? $_GET['tanggal_dari'] : '';
$tanggal_sampai = isset($_GET['tanggal_sampai']) ? $_GET['tanggal_sampai'] : '';
$id_user_filter = isset($_GET['id_user']) ? $_GET['id_user'] : '';

$where = [];
if ($tanggal_dari && $tanggal_sampai) {
    $where[] = "tanggal_peminjaman BETWEEN '$tanggal_dari' AND '$tanggal_sampai'";
}
if ($id_user_filter) {
    $where[] = "peminjaman.id_user = '$id_user_filter'";
}
$where_sql = count($where) > 0 ? "WHERE " . implode(" AND ", $where) : "";

// Cek apakah laporan ini sudah pernah dicetak oleh admin yang sama
$cek_laporan = mysqli_query($koneksi, "
    SELECT id_laporan FROM laporan 
    WHERE periode_awal = '$tanggal_dari' 
    AND periode_akhir = '$tanggal_sampai' 
    AND id_user = '$id_user_admin'
");

if (mysqli_num_rows($cek_laporan) == 0 && $tanggal_dari && $tanggal_sampai) {
    // Simpan ke tabel laporan
    $tanggal_cetak = date('Y-m-d H:i:s');
    mysqli_query($koneksi, "
        INSERT INTO laporan (id_user, periode_awal, periode_akhir, tanggal_cetak) 
        VALUES ('$id_user_admin', '$tanggal_dari', '$tanggal_sampai', '$tanggal_cetak')
    ");
    $id_laporan_baru = mysqli_insert_id($koneksi);

    // Update relasi ke peminjaman
    mysqli_query($koneksi, "
        UPDATE peminjaman 
        SET id_laporan = '$id_laporan_baru' 
        WHERE id_laporan IS NULL 
        AND tanggal_peminjaman BETWEEN '$tanggal_dari' AND '$tanggal_sampai'
        " . ($id_user_filter ? "AND id_user = '$id_user_filter'" : "") . "
    ");
}

// Ambil data untuk ditampilkan
$query = mysqli_query($koneksi, "
    SELECT * FROM peminjaman 
    LEFT JOIN user ON user.id_user = peminjaman.id_user 
    LEFT JOIN buku ON buku.id_buku = peminjaman.id_buku 
    $where_sql
");
?>

<h2 align="center">Laporan Peminjaman Buku</h2>
<p align="center">
    Periode: <?= date('d M Y', strtotime($tanggal_dari)) ?> - <?= date('d M Y', strtotime($tanggal_sampai)) ?>
</p>
<table border="1" cellspacing="0" cellpadding="5" width="100%">
    <tr>
        <th>No</th>
        <th>User</th>
        <th>Buku</th>
        <th>Tanggal Peminjaman</th>
        <th>Tanggal Pengembalian</th>
        <th>Status</th>
        <th>Email</th>
        <th>Telepon</th>
        <th>Alamat</th>
    </tr>
    <?php $i = 1; while($data = mysqli_fetch_array($query)) { ?>
    <tr>
        <td><?= $i++ ?></td>
        <td><?= $data['nama'] ?></td>
        <td><?= $data['judul'] ?></td>
        <td><?= $data['tanggal_peminjaman'] ?></td>
        <td><?= $data['tanggal_pengembalian'] ?: '-' ?></td>
        <td><?= $data['status_peminjaman'] ?></td>
        <td><?= $data['email'] ?></td>
        <td><?= $data['no_telepon'] ?></td>
        <td><?= $data['alamat'] ?></td>
    </tr>
    <?php } ?>
</table>

<script>
    window.print();
    setTimeout(() => window.close(), 200);
</script>
