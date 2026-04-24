<?php
// app/controllers/KategoriController.php

require_once __DIR__ . '/../models/KategoriModel.php';

class KategoriController {
    private $model;

    public function __construct() {
        $this->model = new KategoriModel();
    }

    public function index() {
        $data['kategori'] = $this->model->getAll();
        $data['title']    = 'Halaman Kategori';
        $this->view('kategori/index', $data);
    }

    public function create() {
        $data['title'] = 'Tambah Kategori';
        $this->view('kategori/create', $data);
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $input = [
                'nama_kategori' => htmlspecialchars(trim($_POST['nama_kategori'])),
                'deskripsi'     => htmlspecialchars(trim($_POST['deskripsi'])),
            ];
            if ($this->model->create($input)) {
                $_SESSION['success'] = 'Kategori berhasil ditambahkan!';
            } else {
                $_SESSION['error'] = 'Gagal menambahkan kategori.';
            }
            header('Location: index.php?page=kategori');
            exit;
        }
    }

    public function edit() {
        $id            = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $data['row']   = $this->model->getById($id);
        $data['title'] = 'Edit Kategori';
        $this->view('kategori/edit', $data);
    }

    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id    = (int)$_POST['id'];
            $input = [
                'nama_kategori' => htmlspecialchars(trim($_POST['nama_kategori'])),
                'deskripsi'     => htmlspecialchars(trim($_POST['deskripsi'])),
            ];
            if ($this->model->update($id, $input)) {
                $_SESSION['success'] = 'Kategori berhasil diperbarui!';
            } else {
                $_SESSION['error'] = 'Gagal memperbarui kategori.';
            }
            header('Location: index.php?page=kategori');
            exit;
        }
    }

    public function delete() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($this->model->delete($id)) {
            $_SESSION['success'] = 'Kategori berhasil dihapus!';
        } else {
            $_SESSION['error'] = 'Gagal menghapus kategori.';
        }
        header('Location: index.php?page=kategori');
        exit;
    }

    private function view($view, $data = []) {
        extract($data);
        require_once __DIR__ . '/../views/layouts/header.php';
        require_once __DIR__ . "/../views/{$view}.php";
        require_once __DIR__ . '/../views/layouts/footer.php';
    }
}
