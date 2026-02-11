<div class="card mb-4">
        <div class="card-body d-flex align-items-center" style="background-color: #FFC300; color: black;">
            <img src="assets/img/dprd.jpg" alt="Logo DPRD" 
                style="height: 60px; margin-right: 15px; border-radius: 50%; border: 2px solid white;">
            <div>
                <h4 class="mb-0">Perpustakaan DPRD Provinsi Jawa Barat</h4>
                <small>Jl. Diponegoro No. 27, Bandung, Jawa Barat 40115</small>
            </div>
        </div>
    </div>
<!-- Card Gabungan Header + Tabel -->
<div class="card mb-4">
    <!-- Header -->
    <div class="card-header d-flex justify-content-between align-items-center" style="background-color primary-dark border-radius: 12px 12px 0 0;">
        <h4 class="mb-0 text-dark fw-semibold">Data Buku</h4>
        <a href="?page=buku_tambah" class="btn btn-primary">+ Tambah Data</a>
    </div>

    <!-- Body -->
    <div class="card-body">
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover" id="dataTable" width="100%" cellspacing="0">
            <thead class="thead-light">
                <tr>
                    <th width="5%">No</th>
                    <th>Rak</th> <!-- ✅ Tambahkan kolom Rak -->
                    <th>Kategori</th>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Penerbit</th>
                    <th>Terbit</th>
                    <th>Cover</th>
                    <th>Deskripsi</th>
                    <th width="15%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $i = 1;
                $query = mysqli_query($koneksi, "SELECT * FROM buku 
                                                 LEFT JOIN kategori ON buku.id_kategori = kategori.id_kategori");
                while ($data = mysqli_fetch_array($query)) {
                ?>
                <tr>
                    <td><?php echo $i++; ?></td>
                    <td><?php echo htmlspecialchars($data['rak']); ?></td> <!-- ✅ Tampilkan rak -->
                    <td><?php echo htmlspecialchars($data['kategori']); ?></td>
                    <td><?php echo htmlspecialchars($data['judul']); ?></td>
                    <td><?php echo htmlspecialchars($data['penulis']); ?></td>
                    <td><?php echo htmlspecialchars($data['penerbit']); ?></td>
                    <td><?php echo htmlspecialchars($data['tahun_terbit']); ?></td>
                    <td>
                        <?php
                            $coverFile = !empty($data['cover']) ? $data['cover'] : 'default.png';
                            $coverPath = 'assets/uploads/buku/' . $coverFile;
                        ?>
                        <img src="<?= file_exists($coverPath) ? $coverPath : 'assets/uploads/buku/default.png' ?>" alt="Cover" style="height: 80px; border-radius: 4px;">
                    </td>
                    <td><?php echo nl2br(htmlspecialchars($data['deskripsi'])); ?></td>
                    <td>
                        <a href="?page=buku_ubah&&id=<?php echo $data['id_buku']; ?>" class="btn btn-sm btn-info me-1">Ubah</a>
                        <a onclick="return confirm('Apakah anda yakin menghapus data ini?')" href="?page=buku_hapus&&id=<?php echo $data['id_buku']; ?>" class="btn btn-sm btn-danger">Hapus</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

</div>

