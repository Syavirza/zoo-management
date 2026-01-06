<div class="card">
    <div class="card-header bg-success text-white">
        <h4 class="mb-0"><i class="bi bi-plus-circle"></i> Tambah Data Hewan</h4>
    </div>
    <div class="card-body">
        <form method="POST" action="<?php echo BASEURL; ?>/hewan/create" enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama Hewan *</label>
                        <input type="text" class="form-control" id="nama" name="nama" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="jenis" class="form-label">Jenis Hewan *</label>
                        <select class="form-select" id="jenis" name="jenis" required>
                            <option value="">Pilih Jenis</option>
                            <option value="Mamalia">Mamalia</option>
                            <option value="Unggas">Unggas</option>
                            <option value="Reptil">Reptil</option>
                            <option value="Amfibi">Amfibi</option>
                            <option value="Ikan">Ikan</option>
                            <option value="Serangga">Serangga</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="spesies" class="form-label">Spesies</label>
                        <input type="text" class="form-control" id="spesies" name="spesies">
                    </div>
                    
                    <div class="mb-3">
                        <label for="jenis_kelamin" class="form-label">Jenis Kelamin *</label>
                        <select class="form-select" id="jenis_kelamin" name="jenis_kelamin" required>
                            <option value="">Pilih Jenis Kelamin</option>
                            <option value="Jantan">Jantan</option>
                            <option value="Betina">Betina</option>
                        </select>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                        <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir">
                    </div>
                    
                    <div class="mb-3">
                        <label for="tanggal_masuk" class="form-label">Tanggal Masuk *</label>
                        <input type="date" class="form-control" id="tanggal_masuk" name="tanggal_masuk" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="kondisi" class="form-label">Kondisi *</label>
                        <select class="form-select" id="kondisi" name="kondisi" required>
                            <option value="Sehat">Sehat</option>
                            <option value="Sakit">Sakit</option>
                            <option value="Sedang Dirawat">Sedang Dirawat</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="foto" class="form-label">Foto Hewan</label>
                        <input type="file" class="form-control" id="foto" name="foto" accept="image/*">
                        <small class="text-muted">Format: JPG, PNG, maksimal 2MB</small>
                        <div id="preview" class="mt-2" style="display:none;">
                            <img id="previewImage" src="#" alt="Preview" style="max-width: 200px; max-height: 200px;">
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="mb-3">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3"></textarea>
            </div>
            
            <div class="d-flex justify-content-between">
                <a href="<?php echo BASEURL; ?>/hewan" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-save"></i> Simpan Data
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Preview image
document.getElementById('foto').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('preview');
            const previewImage = document.getElementById('previewImage');
            previewImage.src = e.target.result;
            preview.style.display = 'block';
        }
        reader.readAsDataURL(file);
    }
});
</script>