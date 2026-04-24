<?php
// app/controllers/TransaksiController.php

require_once __DIR__ . '/../models/TransaksiModel.php';
require_once __DIR__ . '/../models/ProdukModel.php';

class TransaksiController {
    private $model;
    private $produkModel;

    public function __construct() {
        $this->model       = new TransaksiModel();
        $this->produkModel = new ProdukModel();
    }

    public function index() {
        $data['transaksi'] = $this->model->getAll();
        $data['title']     = 'Halaman Transaksi';
        $this->view('transaksi/index', $data);
    }

    public function create() {
        $data['produk'] = $this->produkModel->getAll();
        $data['title']  = 'Tambah Transaksi';
        $this->view('transaksi/create', $data);
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Bangun array detail dari POST
            $detail = [];
            if (!empty($_POST['id_produk'])) {
                foreach ($_POST['id_produk'] as $i => $id_pr) {
                    $jumlah       = (int)$_POST['jumlah'][$i];
                    $harga_satuan = (float)$_POST['harga_satuan'][$i];
                    $detail[]     = [
                        'id_produk'    => (int)$id_pr,
                        'jumlah'       => $jumlah,
                        'harga_satuan' => $harga_satuan,
                    ];
                }
            }

            $total = array_sum(array_map(fn($d) => $d['jumlah'] * $d['harga_satuan'], $detail));

            $input = [
                'nama_pembeli' => htmlspecialchars(trim($_POST['nama_pembeli'])),
                'tanggal'      => $_POST['tanggal'],
                'total'        => $total,
                'status'       => 'pending',
                'keterangan'   => htmlspecialchars(trim($_POST['keterangan'] ?? '')),
                'detail'       => $detail,
            ];

            if ($this->model->create($input)) {
                $_SESSION['success'] = 'Transaksi berhasil disimpan!';
            } else {
                $_SESSION['error'] = 'Gagal menyimpan transaksi.';
            }
            header('Location: index.php?page=transaksi');
            exit;
        }
    }

    public function detail() {
        $id              = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $data['trx']     = $this->model->getById($id);
        $data['detail']  = $this->model->getDetail($id);
        $data['title']   = 'Detail Transaksi';
        $this->view('transaksi/detail', $data);
    }

    public function updateStatus() {
        $id     = isset($_GET['id'])     ? (int)$_GET['id']     : 0;
        $status = isset($_GET['status']) ? $_GET['status']       : 'pending';
        $allowed = ['pending','proses','selesai','batal'];
        if (in_array($status, $allowed)) {
            $this->model->updateStatus($id, $status);
            $_SESSION['success'] = 'Status transaksi diperbarui!';
        }
        header('Location: index.php?page=transaksi');
        exit;
    }

    public function delete() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($this->model->delete($id)) {
            $_SESSION['success'] = 'Transaksi berhasil dihapus!';
        } else {
            $_SESSION['error'] = 'Gagal menghapus transaksi.';
        }
        header('Location: index.php?page=transaksi');
        exit;
    }

    private function view($view, $data = []) {
        extract($data);
        require_once __DIR__ . '/../views/layouts/header.php';
        require_once __DIR__ . "/../views/{$view}.php";
        require_once __DIR__ . '/../views/layouts/footer.php';
    }
}
