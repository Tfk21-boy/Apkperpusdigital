<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center" style="background-color: var(--primary-dark); border-radius: 12px 12px 0 0;">
        <h4 class="mb-0 text-dark fw-semibold">Tambah Kategori Buku</h4>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-12">
                <form method="POST">
                    <?php
                    if (isset($_POST['submit'])) {
                        $kategori = $_POST['kategori'];
                        $rak = $_POST['rak'];

                        $query = mysqli_query($koneksi, "INSERT INTO kategori(kategori, rak) VALUES('$kategori', '$rak')");

                        if ($query) {
                            echo '<script>alert("Tambah Data Berhasil"); location.href="?page=kategori";</script>';
                        } else {
                            echo '<script>alert("Tambah Data Gagal.");</script>';
                        }
                    }
                    ?>
                    <div class="row mb-3">
                        <div class="col-md-2">Nama Kategori</div>
                        <div class="col-md-8">
                            <input type="text" class="form-control" name="kategori" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-2">Rak</div>
                        <div class="col-md-8">
                            <input type="text" class="form-control" name="rak" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-2"></div>
                        <div class="col-md-8">
                            <button type="submit" class="btn btn-primary" name="submit" value="submit">Simpan</button>
                            <button type="reset" class="btn btn-secondary">Reset</button>
                            <a href="?page=kategori" class="btn btn-danger">Kembali</a>
                        </div>
                    </div>
                </form> 
            </div>
        </div>
    </div>
</div>
