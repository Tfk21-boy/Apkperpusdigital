<div class="card mt-4">
    <div class="card-header d-flex justify-content-between align-items-center" style="background-color: var(--primary-dark); border-radius: 12px 12px 0 0;">
        <h4 class="mb-0 text-dark fw-semibold">Ubah Kategori</h4>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-12">
                <form method="POST">
                    <?php
                        $id = $_GET['id'];
                        if(isset($_POST['submit'])) {
                            $kategori = $_POST['kategori'];
                            $rak = $_POST['rak'];

                            $query = mysqli_query($koneksi, "UPDATE kategori SET kategori='$kategori', rak='$rak' WHERE id_kategori=$id");

                            if($query) {
                                echo '<script>alert("Data berhasil diubah."); location.href="?page=kategori";</script>';
                            } else {
                                echo '<script>alert("Gagal mengubah data.");</script>';
                            }
                        }

                        $query = mysqli_query($koneksi, "SELECT * FROM kategori WHERE id_kategori=$id");
                        $data = mysqli_fetch_array($query);
                    ?>
                    <div class="row mb-3">
                        <div class="col-md-2">Nama Kategori</div>
                        <div class="col-md-8">
                            <input type="text" class="form-control" name="kategori" value="<?= htmlspecialchars($data['kategori']) ?>">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-2">Rak</div>
                        <div class="col-md-8">
                            <input type="text" class="form-control" name="rak" value="<?= htmlspecialchars($data['rak']) ?>">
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
