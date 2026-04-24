<?php
// app/controllers/SupplierController.php

require_once __DIR__ . '/../models/SupplierModel.php';

class SupplierController {
    private $model;

    public function __construct() {
        $this->model = new SupplierModel();
    }

    public function index() {
        $data['supplier'] = $this->model->getAll();
        $data['title']    = 'Halaman Supplier';
        $this->view('supplier/index', $data);
    }

    public function create() {
        $data['title'] = 'Tambah Supplier';
        $this->view('supplier/create', $data);
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $input = [
                'nama_supplier' => htmlspecialchars(trim($_POST['nama_supplier'])),
                'alamat'        => htmlspecialchars(trim($_POST['alamat'])),
                'telepon'       => htmlspecialchars(trim($_POST['telepon'])),
                'email'         => htmlspecialchars(trim($_POST['email'])),
            ];
            if ($this->model->create($input)) {
                $_SESSION['success'] = 'Supplier berhasil ditambahkan!';
            } else {
                $_SESSION['error'] = 'Gagal menambahkan supplier.';
            }
            header('Location: index.php?page=supplier');
            exit;
        }
    }

    public function edit() {
        $id            = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $data['row']   = $this->model->getById($id);
        $data['title'] = 'Edit Supplier';
        $this->view('supplier/edit', $data);
    }

    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id    = (int)$_POST['id'];
            $input = [
                'nama_supplier' => htmlspecialchars(trim($_POST['nama_supplier'])),
                'alamat'        => htmlspecialchars(trim($_POST['alamat'])),
                'telepon'       => htmlspecialchars(trim($_POST['telepon'])),
                'email'         => htmlspecialchars(trim($_POST['email'])),
            ];
            if ($this->model->update($id, $input)) {
                $_SESSION['success'] = 'Supplier berhasil diperbarui!';
            } else {
                $_SESSION['error'] = 'Gagal memperbarui supplier.';
            }
            header('Location: index.php?page=supplier');
            exit;
        }
    }

    public function delete() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($this->model->delete($id)) {
            $_SESSION['success'] = 'Supplier berhasil dihapus!';
        } else {
            $_SESSION['error'] = 'Gagal menghapus supplier.';
        }
        header('Location: index.php?page=supplier');
        exit;
    }

    private function view($view, $data = []) {
        extract($data);
        require_once __DIR__ . '/../views/layouts/header.php';
        require_once __DIR__ . "/../views/{$view}.php";
        require_once __DIR__ . '/../views/layouts/footer.php';
    }
}
