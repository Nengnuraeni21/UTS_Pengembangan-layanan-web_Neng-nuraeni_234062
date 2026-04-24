<?php
// app/controllers/HomeController.php

require_once __DIR__ . '/../models/KategoriModel.php';
require_once __DIR__ . '/../models/ProdukModel.php';
require_once __DIR__ . '/../models/SupplierModel.php';
require_once __DIR__ . '/../models/TransaksiModel.php';

class HomeController {
    public function index() {
        $kategoriModel = new KategoriModel();
        $produkModel   = new ProdukModel();
        $supplierModel = new SupplierModel();
        $transaksiModel = new TransaksiModel();

        $data['total_kategori']  = count($kategoriModel->getAll());
        $data['total_produk']    = count($produkModel->getAll());
        $data['total_supplier']  = count($supplierModel->getAll());
        $data['total_transaksi'] = count($transaksiModel->getAll());
        $data['title']           = 'Dashboard - Cake and Coffee';

        extract($data);
        require_once __DIR__ . '/../views/layouts/header.php';
        require_once __DIR__ . '/../views/home/index.php';
        require_once __DIR__ . '/../views/layouts/footer.php';
    }
}
