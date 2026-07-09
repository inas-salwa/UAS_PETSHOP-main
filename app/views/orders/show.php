<?php
$statusOptions = [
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
        <h1><?= htmlspecialchars($title ?? 'Detail Pesanan') ?></h1>
        <p>Kode Pesanan: <strong><?= htmlspecialchars($order['order_code']) ?></strong></p>
    </div>
    <div class="page-actions">
        <a class="btn btn-outline" href="<?= BASE_URL ?>index.php?url=order">
            &larr; Kembali
        </a>
    </div>
</div>

<div class="content-card">
    <h3>Informasi <?= $isAdmin ? 'Customer & ' : '' ?>Pengiriman</h3>
    <?php if ($isAdmin): ?>
        <p><strong>Nama:</strong> <?= htmlspecialchars($order['name']) ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($order['email']) ?></p>
    <?php endif; ?>
    <p><strong>Status:</strong> <?= $statusOptions[$order['status']] ?? htmlspecialchars($order['status']) ?></p>
    <p><strong>Penerima:</strong> <?= htmlspecialchars($order['recipient']) ?></p>
    <p><strong>Telepon:</strong> <?= htmlspecialchars($order['phone']) ?></p>
    <p><strong>Alamat:</strong> <?= htmlspecialchars($order['address']) ?>, <?= htmlspecialchars($order['city']) ?>, <?= htmlspecialchars($order['province']) ?> <?= htmlspecialchars($order['postal_code']) ?></p>
    <p><strong>Kurir:</strong> <?= htmlspecialchars($order['courier']) ?> - <?= htmlspecialchars($order['courier_service']) ?></p>
    <?php if (!empty($order['note'])): ?>
        <p><strong>Catatan:</strong> <?= htmlspecialchars($order['note']) ?></p>
    <?php endif; ?>
</div>

<div class="content-card table-card">
    <h3>Item Pesanan</h3>
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?= htmlspecialchars($item['product_name']) ?></td>
                        <td>Rp <?= number_format((float) $item['price'], 0, ',', '.') ?></td>
                        <td><?= (int) $item['qty'] ?></td>
                        <td>Rp <?= number_format((float) $item['subtotal'], 0, ',', '.') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" style="text-align:right"><strong>Subtotal</strong></td>
                    <td>Rp <?= number_format((float) $order['subtotal'], 0, ',', '.') ?></td>
                </tr>
                <tr>
                    <td colspan="3" style="text-align:right"><strong>Ongkir</strong></td>
                    <td>Rp <?= number_format((float) $order['shipping_cost'], 0, ',', '.') ?></td>
                </tr>
                <tr>
                    <td colspan="3" style="text-align:right"><strong>Total</strong></td>
                    <td><strong>Rp <?= number_format((float) $order['total'], 0, ',', '.') ?></strong></td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<?php if ($isAdmin): ?>
    <div class="content-card">
        <h3>Update Status Pesanan</h3>
        <form action="<?= BASE_URL ?>index.php?url=order/updatestatus/<?= (int) $order['id'] ?>" method="POST">
            <div class="mb-3">
                <select name="status" class="form-select">
                    <?php foreach ($statusOptions as $value => $label): ?>
                        <option value="<?= $value ?>" <?= $order['status'] === $value ? 'selected' : '' ?>>
                            <?= $label ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Simpan Status</button>
        </form>
    </div>
<?php endif; ?>