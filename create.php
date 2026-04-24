<?php // app/views/transaksi/create.php ?>

<h2 class="page-title"><i class="fas fa-cart-plus me-2"></i>Buat Transaksi</h2>
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="index.php?page=transaksi">Transaksi</a></li>
        <li class="breadcrumb-item active">Buat Baru</li>
    </ol>
</nav>

<!-- Simpan data produk untuk JS -->
<script>
const produkData = {
    <?php foreach ($produk as $p): ?>
    <?= $p->id ?>: { nama: "<?= addslashes($p->nama_produk) ?>", harga: <?= $p->harga ?> },
    <?php endforeach; ?>
};
</script>

<div class="card">
    <div class="card-header"><i class="fas fa-receipt me-2"></i>Form Transaksi Penjualan</div>
    <div class="card-body p-4">
        <form method="POST" action="index.php?page=transaksi&action=store" id="formTransaksi">
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Nama Pembeli <span class="text-danger">*</span></label>
                    <input type="text" name="nama_pembeli" class="form-control"
                           placeholder="Nama pelanggan..." required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Tanggal <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal" class="form-control"
                           value="<?= date('Y-m-d') ?>" required>
                </div>
                <div class="col-md-12">
                    <label class="form-label fw-semibold">Keterangan</label>
                    <input type="text" name="keterangan" class="form-control"
                           placeholder="Catatan tambahan (opsional)...">
                </div>
            </div>

            <hr>
            <h6 class="fw-bold mb-3" style="color:var(--brown-mid)"><i class="fas fa-shopping-cart me-2"></i>Detail Produk</h6>

            <div id="detail-produk">
                <!-- Row pertama -->
                <div class="row g-2 mb-2 produk-row">
                    <div class="col-md-5">
                        <select name="id_produk[]" class="form-select produk-select" onchange="updateHarga(this)" required>
                            <option value="">-- Pilih Produk --</option>
                            <?php foreach ($produk as $p): ?>
                            <option value="<?= $p->id ?>"><?= htmlspecialchars($p->nama_produk) ?> (Rp <?= number_format($p->harga,0,',','.') ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <input type="number" name="jumlah[]" class="form-control jumlah-input"
                               placeholder="Qty" min="1" value="1" onchange="hitungTotal()" required>
                    </div>
                    <div class="col-md-3">
                        <input type="number" name="harga_satuan[]" class="form-control harga-input"
                               placeholder="Harga satuan" readonly>
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-outline-danger w-100" onclick="hapusRow(this)">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            </div>

            <button type="button" class="btn btn-outline-success btn-sm mt-2" onclick="tambahRow()">
                <i class="fas fa-plus me-1"></i> Tambah Produk
            </button>

            <hr class="mt-4">
            <div class="row justify-content-end">
                <div class="col-md-4">
                    <div class="card" style="background:var(--brown-dark); color:var(--accent)">
                        <div class="card-body text-center">
                            <div style="font-size:0.9rem">TOTAL PEMBAYARAN</div>
                            <div id="total-display" style="font-family:'Playfair Display',serif; font-size:1.8rem; font-weight:700">
                                Rp 0
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="fas fa-save me-2"></i>Simpan Transaksi
                </button>
                <a href="index.php?page=transaksi" class="btn btn-secondary px-4">
                    <i class="fas fa-arrow-left me-2"></i>Batal
                </a>
            </div>
        </form>
    </div>
</div>

<script>
function updateHarga(select) {
    const row   = select.closest('.produk-row');
    const idPr  = select.value;
    const harga = idPr && produkData[idPr] ? produkData[idPr].harga : 0;
    row.querySelector('.harga-input').value = harga;
    hitungTotal();
}

function hitungTotal() {
    let total = 0;
    document.querySelectorAll('.produk-row').forEach(row => {
        const qty   = parseFloat(row.querySelector('.jumlah-input').value)   || 0;
        const harga = parseFloat(row.querySelector('.harga-input').value) || 0;
        total += qty * harga;
    });
    document.getElementById('total-display').textContent =
        'Rp ' + total.toLocaleString('id-ID');
}

function tambahRow() {
    const tmpl = document.querySelector('.produk-row').cloneNode(true);
    tmpl.querySelector('.produk-select').value  = '';
    tmpl.querySelector('.jumlah-input').value   = 1;
    tmpl.querySelector('.harga-input').value    = '';
    tmpl.querySelector('.produk-select').onchange = function() { updateHarga(this); };
    tmpl.querySelector('.jumlah-input').onchange  = function() { hitungTotal(); };
    document.getElementById('detail-produk').appendChild(tmpl);
}

function hapusRow(btn) {
    const rows = document.querySelectorAll('.produk-row');
    if (rows.length > 1) {
        btn.closest('.produk-row').remove();
        hitungTotal();
    }
}
</script>
