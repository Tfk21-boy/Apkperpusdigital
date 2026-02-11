<?php
// Cek hak akses hanya untuk admin
if($_SESSION['user']['level'] != 'admin') {
    header('location: ?page=unauthorized');
    exit();
}

// PROSES BACKUP
if(isset($_POST['backup_now'])) {
    $backup_file = 'backup/backup-' . date("Y-m-d-H-i-s") . '.sql';
    
    // Perintah untuk backup database
    $command = "mysqldump --user=username --password=password --host=localhost nama_database > $backup_file";
    system($command);
    
    // Beri pesan sukses
    echo '<script>alert("Backup berhasil disimpan di: '.$backup_file.'");</script>';
}
?>

<div class="card shadow">
    <div class="card-header bg--primary-dark black">
        <h5 class="mb-0"><i class="fas fa-database me-2"></i>Backup Sistem</h5>
    </div>
    <div class="card-body">
        <div class="alert alert-info">
            <i class="fas fa-info-circle me-2"></i> Backup akan menyimpan seluruh data database ke dalam file SQL.
        </div>
        
        <!-- Form Backup -->
        <form method="post">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Nama File Backup</label>
                        <input type="text" class="form-control" 
                               value="backup-<?= date('Y-m-d'); ?>.sql" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Lokasi Penyimpanan</label>
                        <input type="text" class="form-control" 
                               value="folder/backup/" readonly>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="d-flex align-items-center h-100">
                        <button type="submit" name="backup_now" class="btn btn-danger btn-lg w-100">
                            <i class="fas fa-file-export me-2"></i> EKSPOR SEKARANG
                        </button>
                    </div>
                </div>
            </div>
        </form>
        
        <!-- Daftar Backup yang Ada -->
        <div class="mt-5">
            <h5><i class="fas fa-history me-2"></i>Backup Tersedia</h5>
            <div class="list-group">
                <?php
                $backups = glob('backup/*.sql');
                rsort($backups); // Urutkan dari yang terbaru
                
                foreach($backups as $file) {
                    $filename = basename($file);
                    $filesize = round(filesize($file) / 1024) . ' KB';
                    $filedate = date('d M Y H:i', filemtime($file));
                    
                    echo '<div class="list-group-item list-group-item-action">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <i class="fas fa-file-alt me-2"></i> '.$filename.'
                                </div>
                                <div>
                                    <span class="badge bg-secondary me-2">'.$filedate.'</span>
                                    <span class="badge bg-info">'.$filesize.'</span>
                                </div>
                            </div>
                          </div>';
                }
                ?>
            </div>
        </div>
    </div>
</div>