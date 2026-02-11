
<div class="card mt-4">
    <div class="card-header d-flex justify-content-between align-items-center" style="background-color primary-dark border-radius: 12px 12px 0 0;">
        <h4 class="mb-0 text-dark fw-semibold">Ubah Data Buku</h4>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-12">
                <form method="POST" enctype="multipart/form-data">
                    <?php
                    $id = $_GET['id'];
                    $query = mysqli_query($koneksi, "SELECT * FROM buku WHERE id_buku=$id");
                    $data = mysqli_fetch_array($query);

                    if (isset($_POST['submit'])) {
                        $id_kategori = $_POST['id_kategori'];
                        $judul = $_POST['judul'];
                        $penulis = $_POST['penulis'];
                        $penerbit = $_POST['penerbit'];
                        $tahun_terbit = $_POST['tahun_terbit'];
                        $deskripsi = $_POST['deskripsi'];

                        $cover_lama = $data['cover'];
                        $cover_baru = $_FILES['cover']['name'];
                        $tmp = $_FILES['cover']['tmp_name'];

                        if (!empty($cover_baru)) {
                            $folder = "assets/uploads/buku/";
                            $filename = time() . '_' . $cover_baru;
                            move_uploaded_file($tmp, $folder . $filename);

                            // Hapus cover lama kalau ada
                            if (!empty($cover_lama) && file_exists($folder . $cover_lama)) {
                                unlink($folder . $cover_lama);
                            }
                        } else {
                            $filename = $cover_lama; // tetap pakai cover lama jika tidak ganti
                        }

                        $query = mysqli_query($koneksi, "UPDATE buku SET 
                            id_kategori='$id_kategori', 
                            judul='$judul', 
                            penulis='$penulis', 
                            penerbit='$penerbit', 
                            tahun_terbit='$tahun_terbit', 
                            deskripsi='$deskripsi', 
                            cover='$filename' 
                            WHERE id_buku=$id");

                        if ($query) {
                            echo '<script>alert("Ubah Data Berhasil"); location.href="?page=buku";</script>';
                        } else {
                            echo '<script>alert("Ubah Data Gagal.");</script>';
                        }
                    }
                    ?>
                    <div class="row mb-3">
                        <div class="col-md-2">Nama Kategori</div>
                        <div class="col-md-8">
                            <select name="id_kategori" class="form-control">
                                <?php
                                $kat = mysqli_query($koneksi, "SELECT * FROM kategori");
                                while ($kategori = mysqli_fetch_array($kat)) {
                                ?>
                                    <option value="<?= $kategori['id_kategori']; ?>" <?= $kategori['id_kategori'] == $data['id_kategori'] ? 'selected' : ''; ?>>
                                        <?= $kategori['kategori']; ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-2">Judul</div>
                        <div class="col-md-8"><input type="text" class="form-control" name="judul" value="<?= $data['judul']; ?>"></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-2">Penulis</div>
                        <div class="col-md-8"><input type="text" class="form-control" name="penulis" value="<?= $data['penulis']; ?>"></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-2">Penerbit</div>
                        <div class="col-md-8"><input type="text" class="form-control" name="penerbit" value="<?= $data['penerbit']; ?>"></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-2">Tahun Terbit</div>
                        <div class="col-md-8"><input type="number" class="form-control" name="tahun_terbit" value="<?= $data['tahun_terbit']; ?>"></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-2">Deskripsi</div>
                        <div class="col-md-8">
                            <textarea name="deskripsi" rows="5" class="form-control"><?= $data['deskripsi']; ?></textarea>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-2">Cover Buku</div>
                        <div class="col-md-8">
                            <input type="file" name="cover" class="form-control" accept="image/*">
                            <?php if (!empty($data['cover'])): ?>
                                <img src="assets/uploads/buku/<?= $data['cover']; ?>" alt="cover" width="100" class="mt-2">
                            <?php endif; ?>
                            <small class="text-muted d-block">Kosongkan jika tidak ingin mengubah cover</small>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-2"></div>
                        <div class="col-md-8">
                            <button type="submit" class="btn btn-primary" name="submit">Simpan</button>
                            <a href="?page=buku" class="btn btn-danger">Kembali</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
