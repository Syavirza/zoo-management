<div class="row">
    <div class="col-md-12">
        <h2>Dashboard</h2>
        <p class="text-muted">Selamat datang, <?php echo $_SESSION['nama_lengkap']; ?>!</p>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-4 mb-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title">Total Hewan</h5>
                        <h2 class="mb-0"><?php echo $data['total_hewan']; ?></h2>
                    </div>
                    <i class="bi bi-emoji-smile display-4"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 mb-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title">Dalam Perawatan</h5>
                        <h2 class="mb-0"><?php echo $data['total_perawatan']; ?></h2>
                    </div>
                    <i class="bi bi-heart-pulse display-4"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 mb-3">
        <div class="card bg-danger text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title">Hewan Sakit</h5>
                        <h2 class="mb-0"><?php echo $data['total_sakit']; ?></h2>
                    </div>
                    <i class="bi bi-emoji-frown display-4"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="bi bi-info-circle"></i> Panduan Sistem</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6><i class="bi bi-check-circle text-success"></i> Data Hewan</h6>
                        <ul>
                            <li>Klik menu "Data Hewan" untuk melihat semua hewan</li>
                            <li>Gunakan tombol "Tambah Hewan" untuk menambahkan data baru</li>
                            <li>Klik ikon edit/hapus untuk mengubah atau menghapus data</li>
                            <li>Upload foto hewan dengan format JPG, PNG, maksimal 2MB</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h6><i class="bi bi-heart-pulse text-warning"></i> Perawatan Hewan</h6>
                        <ul>
                            <li>Klik menu "Perawatan" untuk melihat data perawatan</li>
                            <li>Gunakan tombol "Tambah Perawatan" untuk mencatat hewan sakit</li>
                            <li>Update status perawatan saat hewan sudah sembuh</li>
                            <li>Catat tanggal masuk dan keluar untuk laporan</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>