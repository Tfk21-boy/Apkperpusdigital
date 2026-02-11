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
    <!-- Header Card -->
    <div class="card-header d-flex justify-content-between align-items-center" style="background-color: var(--primary-dark); border-radius: 12px 12px 0 0;">
        <h4 class="mb-0 text-dark fw-semibold">Kategori</h4>
        <a href="?page=kategori_tambah" class="btn btn-primary">+ Tambah Data</a>
    </div>

    <!-- Body Card -->
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover" id="dataTable" width="100%" cellspacing="0">
                <thead class="thead-light">
                    <tr>
                        <th width="5%">No</th>
                        <th>Nama Kategori</th>
                        <th>Rak</th>
                        <th width="20%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = 1;
                    $query = mysqli_query($koneksi, "SELECT * FROM kategori");
                    while($data = mysqli_fetch_array($query)){
                    ?>
                    <tr>
                        <td><?= $i++; ?></td>
                        <td><?= htmlspecialchars($data['kategori']); ?></td>
                        <td><?= htmlspecialchars($data['rak']); ?></td>
                        <td>
                            <a href="?page=kategori_ubah&&id=<?= $data['id_kategori']; ?>" class="btn btn-sm btn-info me-1">Ubah</a>
                            <a onclick="return confirm('Apakah anda yakin menghapus data ini?')" href="?page=kategori_hapus&&id=<?= $data['id_kategori']; ?>" class="btn btn-sm btn-danger">Hapus</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

