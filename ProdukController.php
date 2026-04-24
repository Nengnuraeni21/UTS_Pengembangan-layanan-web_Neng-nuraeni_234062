<?php
// app/controllers/ProdukController.php

require_once __DIR__ . '/../models/ProdukModel.php';
require_once __DIR__ . '/../models/KategoriModel.php';
require_once __DIR__ . '/../models/SupplierModel.php';

class ProdukController {
    private $model;
    private $kategoriModel;
    private $supplierModel;

    public function __construct() {
        $this->model         = new ProdukModel();
        $this->kategoriModel = new KategoriModel();
        $this->supplierModel = new SupplierModel();
    }

    public function index() {
        $data['produk']  = $this->model->getAll();
        $data['title']   = 'Halaman Produk';
        $this->view('produk/index', $data);
    }

    public function create() {
        $data['kategori'] = $this->kategoriModel->getAll();
        $data['supplier'] = $this->supplierModel->getAll();
        $data['title']    = 'Tambah Produk';
        $this->view('produk/create', $data);
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $input = [
                'id_kategori' => (int)$_POST['id_kategori'],
                'id_supplier' => (int)$_POST['id_supplier'],
                'nama_produk' => htmlspecialchars(trim($_POST['nama_produk'])),
                'deskripsi'   => htmlspecialchars(trim($_POST['deskripsi'])),
                'harga'       => (float)$_POST['harga'],
                'stok'        => (int)$_POST['stok'],
            ];
            if ($this->model->create($input)) {
                $_SESSION['success'] = 'Produk berhasil ditambahkan!';
            } else {
                $_SESSION['error'] = 'Gagal menambahkan produk.';
            }
            header('Location: index.php?page=produk');
            exit;
        }
    }

    public function edit() {
        $id              = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $data['row']     = $this->model->getById($id);
        $data['kategori'] = $this->kategoriModel->getAll();
        $data['supplier'] = $this->supplierModel->getAll();
        $data['title']   = 'Edit Produk';
        $this->view('produk/edit', $data);
    }

    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id    = (int)$_POST['id'];
            $input = [
                'id_kategori' => (int)$_POST['id_kategori'],
                'id_supplier' => (int)$_POST['id_supplier'],
                'nama_produk' => htmlspecialchars(trim($_POST['nama_produk'])),
                'deskripsi'   => htmlspecialchars(trim($_POST['deskripsi'])),
                'harga'       => (float)$_POST['harga'],
                'stok'        => (int)$_POST['stok'],
            ];
            if ($this->model->update($id, $input)) {
                $_SESSION['success'] = 'Produk berhasil diperbarui!';
            } else {
                $_SESSION['error'] = 'Gagal memperbarui produk.';
            }
            header('Location: index.php?page=produk');
            exit;
        }
    }

    public function delete() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($this->model->delete($id)) {
            $_SESSION['success'] = 'Produk berhasil dihapus!';
        } else {
            $_SESSION['error'] = 'Gagal menghapus produk.';
        }
        header('Location: index.php?page=produk');
        exit;
    }

    private function view($view, $data = []) {
        extract($data);
        require_once __DIR__ . '/../views/layouts/header.php';
        require_once __DIR__ . "/../views/{$view}.php";
        require_once __DIR__ . '/../views/layouts/footer.php';
    }
}
