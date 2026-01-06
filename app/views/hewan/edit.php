<div class="card">
    <div class="card-header bg-warning text-white">
        <h4 class="mb-0"><i class="bi bi-pencil"></i> Edit Data Hewan</h4>
    </div>
    <div class="card-body">
        <form method="POST" action="<?= BASEURL ?>/hewan/edit/<?= $data['hewan']['id'] ?>" enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama Hewan *</label>
                        <input type="text" class="form-control" id="nama" name="nama" value="<?= htmlspecialchars($data['hewan']['nama']) ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="jenis" class="form-label">Jenis Hewan *</label>
                        <select class="form-select" id="jenis" name="jenis" required>
                            <option value="Mamalia" <?= $data['hewan']['jenis'] == 'Mamalia' ? 'selected' : '' ?>>Mamalia</option>
                            <option value="Unggas" <?= $data['hewan']['jenis'] == 'Unggas' ? 'selected' : '' ?>>Unggas</option>
                            <option value="Reptil" <?= $data['hewan']['jenis'] == 'Reptil' ? 'selected' : '' ?>>Reptil</option>
                            <option value="Amfibi" <?= $data['hewan']['jenis'] == 'Amfibi' ? 'selected' : '' ?>>Amfibi</option>
                            <option value="Ikan" <?= $data['hewan']['jenis'] == 'Ikan' ? 'selected' : '' ?>>Ikan</option>
                            <option value="Serangga" <?= $data['hewan']['jenis'] == 'Serangga' ? 'selected' : '' ?>>Serangga</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="spesies" class="form-label">Spesies</label>
                        <input type="text" class="form-control" id="spesies" name="spesies" value="<?= htmlspecialchars($data['hewan']['spesies']) ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label for="jenis_kelamin" class="form-label">Jenis Kelamin *</label>
                        <select class="form-select" id="jenis_kelamin" name="jenis_kelamin" required>
                            <option value="Jantan" <?= $data['hewan']['jenis_kelamin'] == 'Jantan' ? 'selected' : '' ?>>Jantan</option>
                            <option value="Betina" <?= $data['hewan']['jenis_kelamin'] == 'Betina' ? 'selected' : '' ?>>Betina</option>
                        </select>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                        <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" value="<?= $data['hewan']['tanggal_lahir'] ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label for="tanggal_masuk" class="form-label">Tanggal Masuk *</label>
                        <input type="date" class="form-control" id="tanggal_masuk" name="tanggal_masuk" value="<?= $data['hewan']['tanggal_masuk'] ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="kondisi" class="form-label">Kondisi *</label>
                        <select class="form-select" id="kondisi" name="kondisi" required>
                            <option value="Sehat" <?= $data['hewan']['kondisi'] == 'Sehat' ? 'selected' : '' ?>>Sehat</option>
                            <option value="Sakit" <?= $data['hewan']['kondisi'] == 'Sakit' ? 'selected' : '' ?>>Sakit</option>
                            <option value="Sedang Dirawat" <?= $data['hewan']['kondisi'] == 'Sedang Dirawat' ? 'selected' : '' ?>>Sedang Dirawat</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="foto" class="form-label">Foto Hewan</label>
                        <?php if($data['hewan']['foto']): ?>
                            <div class="mb-2">
                                <img src="<?= BASEURL ?>/uploads/<?= $data['hewan']['foto'] ?>" alt="Foto saat ini" style="width: 100px; height: 100px; object-fit: cover;" class="rounded">
                                <p class="text-muted small mt-1">Foto saat ini</p>
                            </div>
                        <?php endif; ?>
                        <input type="file" class="form-control" id="foto" name="foto" accept="image/*">
                        <small class="text-muted">Biarkan kosong jika tidak ingin mengubah foto</small>
                    </div>
                </div>
            </div>
            
            <div class="mb-3">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3"><?= htmlspecialchars($data['hewan']['deskripsi']) ?></textarea>
            </div>
            
            <div class="d-flex justify-content-between">
                <a href="<?= BASEURL ?>/hewan" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
                <button type="submit" class="btn btn-warning">
                    <i class="bi bi-save"></i> Update Data
                </button>
            </div>
        </form>
    </div>
</div>