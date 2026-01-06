<div class="card">
    <div class="card-header bg-success text-white">
        <h4 class="mb-0"><i class="bi bi-plus-circle"></i> Tambah Data Perawatan</h4>
    </div>
    <div class="card-body">
        <form method="POST" action="<?php echo BASEURL; ?>/perawatan/create">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="hewan_id" class="form-label">Pilih Hewan *</label>
                        <select class="form-select" id="hewan_id" name="hewan_id" required>
                            <option value="">-- Pilih Hewan --</option>
                            <?php foreach($data['hewan'] as $hewan): ?>
                                <option value="<?php echo $hewan['id']; ?>">
                                    <?php echo htmlspecialchars($hewan['nama']); ?> 
                                    (<?php echo $hewan['jenis']; ?> - <?php echo $hewan['kondisi']; ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="tanggal_masuk" class="form-label">Tanggal Masuk *</label>
                        <input type="date" class="form-control" id="tanggal_masuk" name="tanggal_masuk" 
                               value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="tanggal_keluar" class="form-label">Tanggal Keluar</label>
                        <input type="date" class="form-control" id="tanggal_keluar" name="tanggal_keluar">
                        <small class="text-muted">Isi jika hewan sudah keluar dari perawatan</small>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="status" class="form-label">Status *</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="Rawat Inap">Rawat Inap</option>
                            <option value="Sembuh">Sembuh</option>
                            <option value="Pulang">Pulang</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="biaya" class="form-label">Biaya Perawatan (Rp)</label>
                        <input type="number" class="form-control" id="biaya" name="biaya" 
                               min="0" step="50000" value="0">
                    </div>
                </div>
            </div>
            
            <div class="mb-3">
                <label for="diagnosa" class="form-label">Diagnosa *</label>
                <textarea class="form-control" id="diagnosa" name="diagnosa" rows="3" 
                          placeholder="Masukkan diagnosa penyakit..." required></textarea>
            </div>
            
            <div class="mb-3">
                <label for="pengobatan" class="form-label">Pengobatan *</label>
                <textarea class="form-control" id="pengobatan" name="pengobatan" rows="3" 
                          placeholder="Masukkan jenis pengobatan..." required></textarea>
            </div>
            
            <div class="d-flex justify-content-between">
                <a href="<?php echo BASEURL; ?>/perawatan" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-save"></i> Simpan Data Perawatan
                </button>
            </div>
        </form>
    </div>
</div>