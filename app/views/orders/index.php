<?php
$statusLabel = [
    'pending'    => 'Menunggu Pembayaran',
    'paid'       => 'Sudah Dibayar',
    'processing' => 'Diproses',
    'shipped'    => 'Dikirim',
    'delivered'  => 'Selesai',
    'cancelled'  => 'Dibatalkan',
];

$isAdmin = $isAdmin ?? false;
?>

<div class="page-header">
    <div>
        <h1><?= htmlspecialchars($title ?? ($isAdmin ? 'Data Pesanan' : 'Pesanan Saya')) ?></h1>
        <p>
            <?= $isAdmin
                ? 'Pantau dan kelola status pesanan yang masuk dari customer.'
                : 'Riwayat pesanan yang pernah Anda buat.' ?>
        </p>
    </div>
</div>

<div class="content-card table-card">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Pesanan</th>
                    <?php if ($isAdmin): ?>
                        <th>Customer</th>
                    <?php endif; ?>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($orders)): ?>
                    <?php foreach ($orders as $i => $order): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= htmlspecialchars($order['order_code']) ?></td>
                            <?php if ($isAdmin): ?>
                                <td><?= htmlspecialchars($order['customer']) ?></td>
                            <?php endif; ?>
                            <td>Rp <?= number_format((float) $order['total'], 0, ',', '.') ?></td>
                            <td><?= $statusLabel[$order['status']] ?? htmlspecialchars($order['status']) ?></td>
                            <td><?= date('d M Y H:i', strtotime($order['created_at'])) ?></td>
                            <td>
                                <div class="page-actions">
                                    <a class="btn btn-outline btn-sm" href="<?= BASE_URL ?>index.php?url=order/show/<?= (int) $order['id'] ?>">
                                        Detail
                                    </a>
                                    <?php if ($isAdmin): ?>
                                        <a class="btn btn-danger btn-sm"
                                           href="<?= BASE_URL ?>index.php?url=order/delete/<?= (int) $order['id'] ?>"
                                           onclick="return confirm('Yakin ingin menghapus pesanan ini?')">
                                            Hapus
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="<?= $isAdmin ? 7 : 6 ?>">
                            <div class="empty-state">
                                <h3>Belum ada pesanan</h3>
                                <p>
                                    <?= $isAdmin
                                        ? 'Pesanan dari customer akan muncul di sini.'
                                        : 'Anda belum pernah melakukan pemesanan.' ?>
                                </p>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>