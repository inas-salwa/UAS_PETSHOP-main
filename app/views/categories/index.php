<div class="page-header">
    <div>
        <h1><?= htmlspecialchars($title ?? 'Data Kategori') ?></h1>
        <p>Kelola daftar kategori produk pet shop.</p>
    </div>
    <div class="page-actions">
        <a href="<?= BASE_URL ?>index.php?url=category/create" class="btn btn-primary">
            + Tambah Kategori
        </a>
    </div>
</div>

<?php if (!empty($_SESSION['success'])): ?>
    <div class="alert alert-success"><?= htmlspecialchars($_SESSION['success']) ?></div>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<?php if (!empty($_SESSION['error'])): ?>
    <div class="alert alert-error"><?= htmlspecialchars($_SESSION['error']) ?></div>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>

<div class="content-card table-card">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Kategori</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($categories)): ?>
                    <?php foreach ($categories as $i => $category): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= htmlspecialchars($category['name']) ?></td>
                            <td>
                                <a href="<?= BASE_URL ?>index.php?url=category/edit/<?= $category['id'] ?>"
                                   class="btn btn-outline btn-sm">
                                    Edit
                                </a>
                                <a href="<?= BASE_URL ?>index.php?url=category/delete/<?= $category['id'] ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Yakin ingin menghapus kategori ini?')">
                                    Hapus
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3">
                            <div class="empty-state">
                                <h3>Belum ada kategori</h3>
                                <p>Klik tombol "+ Tambah Kategori" untuk mulai menambahkan data.</p>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>