<?php // app/views/transaksi/detail.php ?>

<h2 class="page-title"><i class="fas fa-eye me-2"></i>Detail Transaksi</h2>
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="index.php?page=transaksi">Transaksi</a></li>
        <li class="breadcrumb-item active">Detail</li>
    </ol>
</nav>

<div class="row">
    <div class="col-md-5">
        <div class="card mb-4">
            <div class="card-header"><i class="fas fa-info-circle me-2"></i>Informasi Transaksi</div>
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr>
                        <td class="text-muted" width="140">Kode Transaksi</td>
                        <td><strong><code><?= htmlspecialchars($trx->kode_transaksi) ?></code></strong></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Nama Pembeli</td>
                        <td><strong><?= htmlspecialchars($trx->nama_pembeli) ?></strong></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Tanggal</td>
                        <td><?= date('d F Y', strtotime($trx->tanggal)) ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Status</td>
                        <td>
                            <span class="badge badge-<?= $trx->status ?>">
                                <?= ucfirst($trx->status) ?>
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-muted">Keterangan</td>
                        <td><?= htmlspecialchars($trx->keterangan ?: '-') ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Total</td>
                        <td>
                            <strong style="color:var(--brown-mid); font-size:1.2rem">
                                Rp <?= number_format($trx->total, 0, ',', '.') ?>
                            </strong>
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Update Status -->
        <div class="card">
            <div class="card-header"><i class="fas fa-sync me-2"></i>Update Status</div>
            <div class="card-body d-flex gap-2 flex-wrap">
                <a href="index.php?page=transaksi&action=updateStatus&id=<?= $trx->id ?>&status=pending"
                   class="btn btn-warning btn-sm <?= $trx->status === 'pending' ? 'disabled' : '' ?>">Pending</a>
                <a href="index.php?page=transaksi&action=updateStatus&id=<?= $trx->id ?>&status=proses"
                   class="btn btn-info btn-sm <?= $trx->status === 'proses' ? 'disabled' : '' ?>">Proses</a>
                <a href="index.php?page=transaksi&action=updateStatus&id=<?= $trx->id ?>&status=selesai"
                   class="btn btn-success btn-sm <?= $trx->status === 'selesai' ? 'disabled' : '' ?>">Selesai</a>
                <a href="index.php?page=transaksi&action=updateStatus&id=<?= $trx->id ?>&status=batal"
                   class="btn btn-danger btn-sm <?= $trx->status === 'batal' ? 'disabled' : '' ?>">Batal</a>
            </div>
        </div>
    </div>

    <div class="col-md-7">
        <div class="card">
            <div class="card-header"><i class="fas fa-shopping-basket me-2"></i>Item Produk</div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama Produk</th>
                            <th>Harga</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($detail)): ?>
                        <tr><td colspan="5" class="text-center py-3 text-muted">Tidak ada detail.</td></tr>
                        <?php else: ?>
                        <?php $no = 1; foreach ($detail as $item): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($item->nama_produk) ?></td>
                            <td>Rp <?= number_format($item->harga_satuan, 0, ',', '.') ?></td>
                            <td><?= $item->jumlah ?>x</td>
                            <td><strong>Rp <?= number_format($item->subtotal, 0, ',', '.') ?></strong></td>
                        </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                    <tfoot>
                        <tr style="background:var(--cream)">
                            <td colspan="4" class="text-end fw-bold">TOTAL</td>
                            <td><strong style="color:var(--brown-mid)">Rp <?= number_format($trx->total, 0, ',', '.') ?></strong></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <div class="mt-3">
            <a href="index.php?page=transaksi" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Kembali
            </a>
        </div>
    </div>
</div>
