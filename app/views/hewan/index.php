<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Data Hewan</h2>
    <div>
        <a href="<?= BASEURL ?>/hewan/create" class="btn btn-success">
            <i class="bi bi-plus-circle"></i> Tambah Hewan
        </a>
    </div>
</div>

<!-- Search Form -->
<form method="GET" action="<?= BASEURL ?>/hewan" class="mb-4">
    <div class="input-group">
        <input type="text" class="form-control" name="search" placeholder="Cari hewan..." value="<?= $data['keyword'] ?>">
        <button class="btn btn-outline-success" type="submit">
            <i class="bi bi-search"></i> Cari
        </button>
        <?php if($data['keyword']): ?>
            <a href="<?= BASEURL ?>/hewan" class="btn btn-outline-secondary">
                <i class="bi bi-x-circle"></i> Reset
            </a>
        <?php endif; ?>
    </div>
</form>

<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>NO</th>
                <th>Foto</th>
                <th>Nama Hewan</th>
                <th>Jenis</th>
                <th>Spesies</th>
                <th>Jenis Kelamin</th>
                <th>Kondisi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if(empty($data['hewan'])): ?>
                <tr>
                    <td colspan="8" class="text-center">Tidak ada data hewan</td>
                </tr>
            <?php else: ?>
                <?php $no = 1; ?>
                <?php foreach($data['hewan'] as $hewan): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td>
                        <?php if($hewan['foto']): ?>
                            <img src="<?= BASEURL ?>/uploads/<?= $hewan['foto'] ?>" alt="<?= $hewan['nama'] ?>" class="rounded" style="width: 50px; height: 50px; object-fit: cover;">
                        <?php else: ?>
                            <img src="https://via.placeholder.com/50" alt="No image" class="rounded">
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($hewan['nama']) ?></td>
                    <td><?= htmlspecialchars($hewan['jenis']) ?></td>
                    <td><?= htmlspecialchars($hewan['spesies']) ?></td>
                    <td><?= $hewan['jenis_kelamin'] ?></td>
                    <td>
                        <span class="badge bg-<?= $hewan['kondisi'] == 'Sehat' ? 'success' : ($hewan['kondisi'] == 'Sakit' ? 'danger' : 'warning') ?>">
                            <?= $hewan['kondisi'] ?>
                        </span>
                    </td>
                    <td>
                        <a href="<?= BASEURL ?>/hewan/detail/<?= $hewan['id'] ?>" class="btn btn-sm btn-info" title="Detail">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="<?= BASEURL ?>/hewan/edit/<?= $hewan['id'] ?>" class="btn btn-sm btn-warning" title="Edit">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <button onclick="confirmDelete(<?= $hewan['id'] ?>)" class="btn btn-sm btn-danger" title="Hapus">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script>
function confirmDelete(id) {
    if(confirm('Apakah Anda yakin ingin menghapus data hewan ini?')) {
        window.location.href = '<?= BASEURL ?>/hewan/delete/' + id;
    }
}
</script>