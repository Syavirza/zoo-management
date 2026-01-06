<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Data Perawatan Hewan</h2>
    <div>
        <a href="<?= BASEURL ?>/perawatan/create" class="btn btn-success">
            <i class="bi bi-plus-circle"></i> Tambah Perawatan
        </a>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Tanggal Masuk</th>
                <th>Tanggal Keluar</th>
                <th>Nama Hewan</th>
                <th>Diagnosa</th>
                <th>Status</th>
                <th>Biaya</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if(empty($data['perawatan'])): ?>
                <tr>
                    <td colspan="8" class="text-center">Tidak ada data perawatan</td>
                </tr>
            <?php else: ?>
                <?php $no = 1; ?>
                <?php foreach($data['perawatan'] as $p): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= date('d/m/Y', strtotime($p['tanggal_masuk'])) ?></td>
                    <td><?= $p['tanggal_keluar'] ? date('d/m/Y', strtotime($p['tanggal_keluar'])) : '-' ?></td>
                    <td><?= htmlspecialchars($p['nama_hewan']) ?> (<?= $p['jenis_hewan'] ?>)</td>
                    <td><?= strlen($p['diagnosa']) > 50 ? substr($p['diagnosa'], 0, 50) . '...' : $p['diagnosa'] ?></td>
                    <td>
                        <span class="badge bg-<?= $p['status'] == 'Sembuh' ? 'success' : ($p['status'] == 'Rawat Inap' ? 'warning' : 'info') ?>">
                            <?= $p['status'] ?>
                        </span>
                    </td>
                    <td>Rp <?= number_format($p['biaya'], 0, ',', '.') ?></td>
                    <td>
                        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#statusModal<?= $p['id'] ?>">
                            <i class="bi bi-arrow-repeat"></i> Status
                        </button>
                    </td>
                </tr>
                
                <!-- Modal Update Status -->
                <div class="modal fade" id="statusModal<?= $p['id'] ?>" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form method="POST" action="<?= BASEURL ?>/perawatan/updateStatus/<?= $p['id'] ?>">
                                <div class="modal-header">
                                    <h5 class="modal-title">Update Status Perawatan</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label for="status<?= $p['id'] ?>" class="form-label">Status</label>
                                        <select class="form-select" id="status<?= $p['id'] ?>" name="status" required>
                                            <option value="Rawat Inap" <?= $p['status'] == 'Rawat Inap' ? 'selected' : '' ?>>Rawat Inap</option>
                                            <option value="Sembuh" <?= $p['status'] == 'Sembuh' ? 'selected' : '' ?>>Sembuh</option>
                                            <option value="Pulang" <?= $p['status'] == 'Pulang' ? 'selected' : '' ?>>Pulang</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="tanggal_keluar<?= $p['id'] ?>" class="form-label">Tanggal Keluar</label>
                                        <input type="date" class="form-control" id="tanggal_keluar<?= $p['id'] ?>" name="tanggal_keluar" value="<?= $p['tanggal_keluar'] ?>">
                                        <small class="text-muted">Diisi jika hewan sudah keluar</small>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>