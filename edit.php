<?php // app/views/supplier/edit.php ?>

<h2 class="page-title"><i class="fas fa-edit me-2"></i>Edit Supplier</h2>
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="index.php?page=supplier">Supplier</a></li>
        <li class="breadcrumb-item active">Edit</li>
    </ol>
</nav>

<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card">
            <div class="card-header"><i class="fas fa-truck me-2"></i>Form Edit Supplier</div>
            <div class="card-body p-4">
                <form method="POST" action="index.php?page=supplier&action=update">
                    <input type="hidden" name="id" value="<?= $row->id ?>">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Supplier <span class="text-danger">*</span></label>
                        <input type="text" name="nama_supplier" class="form-control"
                               value="<?= htmlspecialchars($row->nama_supplier) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="3"><?= htmlspecialchars($row->alamat) ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Telepon</label>
                        <input type="text" name="telepon" class="form-control"
                               value="<?= htmlspecialchars($row->telepon) ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email" class="form-control"
                               value="<?= htmlspecialchars($row->email) ?>">
                    </div>
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-warning px-4">
                            <i class="fas fa-save me-2"></i>Update
                        </button>
                        <a href="index.php?page=supplier" class="btn btn-secondary px-4">
                            <i class="fas fa-arrow-left me-2"></i>Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
