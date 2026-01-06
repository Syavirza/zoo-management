<div class="card">
    <div class="card-header bg-info text-white">
        <h4 class="mb-0"><i class="bi bi-info-circle"></i> Detail Hewan</h4>
    </div>
    <div class="card-body">
        <?php 
        $hewan = $data['hewan'] ?? [];
        if (empty($hewan)): 
        ?>
            <div class="alert alert-warning">
                <i class="bi bi-exclamation-triangle"></i> Data hewan tidak ditemukan!
            </div>
            <a href="<?php echo BASEURL; ?>/hewan" class="btn btn-primary">
                <i class="bi bi-arrow-left"></i> Kembali ke Daftar Hewan
            </a>
        <?php else: ?>
            <div class="row">
                <div class="col-md-4 text-center mb-3">
                    <!-- Foto Hewan -->
                    <?php 
                    $foto_path = '../../uploads/' . ($hewan['foto'] ?? '');
                    $foto_exists = !empty($hewan['foto']) && file_exists($foto_path);
                    ?>
                    
                    <div class="border rounded p-3 shadow-sm mb-3">
                        <?php if ($foto_exists): 
                            $foto_url = '../uploads/' . $hewan['foto'];
                        ?>
                            <img src="<?php echo $foto_url; ?>" 
                                 alt="<?php echo htmlspecialchars($hewan['nama']); ?>" 
                                 class="img-fluid rounded" 
                                 style="max-height: 250px; object-fit: cover;"
                                 onerror="this.onerror=null; this.src='https://via.placeholder.com/250x250?text=No+Image';">
                        <?php else: ?>
                            <div class="bg-light rounded d-flex align-items-center justify-content-center" 
                                 style="height: 250px;">
                                <div class="text-center">
                                    <i class="bi bi-image display-4 text-muted"></i>
                                    <p class="text-muted mt-2">Tidak ada foto</p>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Info File -->
                    <div class="small text-muted mt-2">
                        <?php if ($foto_exists): ?>
                            <p class="mb-1"><i class="bi bi-file-earmark-image"></i> <?php echo $hewan['foto']; ?></p>
                            <a href="<?php echo $foto_url; ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-box-arrow-up-right"></i> Buka Gambar
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="col-md-8">
                    <!-- Informasi Hewan -->
                    <div class="border rounded p-4 shadow-sm">
                        <h4 class="mb-3"><?php echo htmlspecialchars($hewan['nama']); ?></h4>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <th width="40%" class="text-muted">Jenis Hewan</th>
                                        <td><?php echo $hewan['jenis']; ?></td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted">Spesies</th>
                                        <td><?php echo htmlspecialchars($hewan['spesies'] ?? '-'); ?></td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted">Jenis Kelamin</th>
                                        <td>
                                            <span class="badge <?php echo $hewan['jenis_kelamin'] == 'Jantan' ? 'bg-primary' : 'bg-pink'; ?>">
                                                <?php echo $hewan['jenis_kelamin']; ?>
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted">Tanggal Lahir</th>
                                        <td>
                                            <?php 
                                            if (!empty($hewan['tanggal_lahir']) && $hewan['tanggal_lahir'] != '0000-00-00') {
                                                echo date('d/m/Y', strtotime($hewan['tanggal_lahir']));
                                            } else {
                                                echo '-';
                                            }
                                            ?>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <th width="40%" class="text-muted">Tanggal Masuk</th>
                                        <td><?php echo date('d/m/Y', strtotime($hewan['tanggal_masuk'])); ?></td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted">Kondisi</th>
                                        <td>
                                            <?php 
                                            $badge_class = 'bg-secondary';
                                            if ($hewan['kondisi'] == 'Sehat') $badge_class = 'bg-success';
                                            if ($hewan['kondisi'] == 'Sakit') $badge_class = 'bg-danger';
                                            if ($hewan['kondisi'] == 'Sedang Dirawat') $badge_class = 'bg-warning';
                                            ?>
                                            <span class="badge <?php echo $badge_class; ?>">
                                                <?php echo $hewan['kondisi']; ?>
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted">Tanggal Input</th>
                                        <td><?php echo date('d/m/Y H:i', strtotime($hewan['created_at'])); ?></td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted">ID</th>
                                        <td><code>#<?php echo str_pad($hewan['id'], 4, '0', STR_PAD_LEFT); ?></code></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        
                        <!-- Deskripsi -->
                        <div class="mt-4">
                            <h5 class="border-bottom pb-2"><i class="bi bi-card-text"></i> Deskripsi</h5>
                            <div class="p-3 bg-light rounded">
                                <?php if (!empty($hewan['deskripsi'])): ?>
                                    <?php echo nl2br(htmlspecialchars($hewan['deskripsi'])); ?>
                                <?php else: ?>
                                    <em class="text-muted">Tidak ada deskripsi</em>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <!-- Tombol Aksi -->
                        <div class="mt-4 pt-3 border-top">
                            <div class="d-flex justify-content-between">
                                <a href="<?php echo BASEURL; ?>/hewan" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left"></i> Kembali
                                </a>
                                
                                <div>
                                    <a href="<?php echo BASEURL; ?>/hewan/edit/<?php echo $hewan['id']; ?>" 
                                       class="btn btn-warning">
                                        <i class="bi bi-pencil"></i> Edit Data
                                    </a>
                                    
                                    <a href="<?php echo BASEURL; ?>/perawatan/create?hewan_id=<?php echo $hewan['id']; ?>" 
                                       class="btn btn-success">
                                        <i class="bi bi-heart-pulse"></i> Tambah Perawatan
                                    </a>
                                    
                                    <button type="button" class="btn btn-danger" 
                                            onclick="confirmDelete(<?php echo $hewan['id']; ?>)">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Riwayat Perawatan -->
            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header bg-warning text-white">
                            <h5 class="mb-0"><i class="bi bi-heart-pulse"></i> Riwayat Perawatan</h5>
                        </div>
                        <div class="card-body">
                            <?php
                            // Ambil data perawatan untuk hewan ini
                            $db = new Database();
                            $db->query('SELECT * FROM perawatan WHERE hewan_id = :id ORDER BY tanggal_masuk DESC');
                            $db->bind(':id', $hewan['id']);
                            $riwayat = $db->resultSet();
                            ?>
                            
                            <?php if (empty($riwayat)): ?>
                                <div class="text-center py-4">
                                    <i class="bi bi-check-circle display-4 text-success"></i>
                                    <p class="text-muted mt-2">Belum ada riwayat perawatan</p>
                                    <a href="<?php echo BASEURL; ?>/perawatan/create?hewan_id=<?php echo $hewan['id']; ?>" 
                                       class="btn btn-success btn-sm">
                                        <i class="bi bi-plus-circle"></i> Tambah Perawatan Pertama
                                    </a>
                                </div>
                            <?php else: ?>
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Tanggal Masuk</th>
                                                <th>Tanggal Keluar</th>
                                                <th>Diagnosa</th>
                                                <th>Pengobatan</th>
                                                <th>Biaya</th>
                                                <th>Status</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($riwayat as $row): ?>
                                            <tr>
                                                <td><?php echo date('d/m/Y', strtotime($row['tanggal_masuk'])); ?></td>
                                                <td>
                                                    <?php 
                                                    echo $row['tanggal_keluar'] ? date('d/m/Y', strtotime($row['tanggal_keluar'])) : '-';
                                                    ?>
                                                </td>
                                                <td><?php echo htmlspecialchars(substr($row['diagnosa'], 0, 50)); ?>...</td>
                                                <td><?php echo htmlspecialchars(substr($row['pengobatan'], 0, 50)); ?>...</td>
                                                <td>Rp <?php echo number_format($row['biaya'], 0, ',', '.'); ?></td>
                                                <td>
                                                    <?php 
                                                    $status_badge = 'bg-secondary';
                                                    if ($row['status'] == 'Sembuh') $status_badge = 'bg-success';
                                                    if ($row['status'] == 'Rawat Inap') $status_badge = 'bg-warning';
                                                    if ($row['status'] == 'Pulang') $status_badge = 'bg-info';
                                                    ?>
                                                    <span class="badge <?php echo $status_badge; ?>">
                                                        <?php echo $row['status']; ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <a href="#" class="btn btn-sm btn-outline-primary" 
                                                       data-bs-toggle="modal" 
                                                       data-bs-target="#modalPerawatan<?php echo $row['id']; ?>">
                                                        <i class="bi bi-eye"></i> Detail
                                                    </a>
                                                </td>
                                            </tr>
                                            
                                            <!-- Modal Detail Perawatan -->
                                            <div class="modal fade" id="modalPerawatan<?php echo $row['id']; ?>" tabindex="-1">
                                                <div class="modal-dialog modal-lg">
                                                    <div class="modal-content">
                                                        <div class="modal-header bg-warning text-white">
                                                            <h5 class="modal-title">Detail Perawatan</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <table class="table">
                                                                <tr>
                                                                    <th width="30%">Tanggal Masuk</th>
                                                                    <td><?php echo date('d/m/Y', strtotime($row['tanggal_masuk'])); ?></td>
                                                                </tr>
                                                                <tr>
                                                                    <th>Tanggal Keluar</th>
                                                                    <td>
                                                                        <?php 
                                                                        echo $row['tanggal_keluar'] ? 
                                                                            date('d/m/Y', strtotime($row['tanggal_keluar'])) : 
                                                                            '<em class="text-muted">Masih dirawat</em>';
                                                                        ?>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <th>Diagnosa</th>
                                                                    <td><?php echo nl2br(htmlspecialchars($row['diagnosa'])); ?></td>
                                                                </tr>
                                                                <tr>
                                                                    <th>Pengobatan</th>
                                                                    <td><?php echo nl2br(htmlspecialchars($row['pengobatan'])); ?></td>
                                                                </tr>
                                                                <tr>
                                                                    <th>Biaya</th>
                                                                    <td><strong>Rp <?php echo number_format($row['biaya'], 0, ',', '.'); ?></strong></td>
                                                                </tr>
                                                                <tr>
                                                                    <th>Status</th>
                                                                    <td>
                                                                        <span class="badge <?php echo $status_badge; ?>">
                                                                            <?php echo $row['status']; ?>
                                                                        </span>
                                                                    </td>
                                                                </tr>
                                                            </table>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
function confirmDelete(id) {
    if (confirm('Apakah Anda yakin ingin menghapus data hewan ini?\n\n⚠️ PERINGATAN: Semua data perawatan terkait juga akan dihapus!')) {
        window.location.href = '<?php echo BASEURL; ?>/hewan/delete/' + id;
    }
}
</script>

<style>
.bg-pink {
    background-color: #e83e8c !important;
    color: white;
}
</style>