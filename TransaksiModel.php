<?php
// app/models/TransaksiModel.php

require_once __DIR__ . '/Model.php';

class TransaksiModel extends Model {
    protected $table = 'transaksi';

    public function getAll() {
        $stmt = $this->db->prepare(
            "SELECT * FROM transaksi ORDER BY id DESC"
        );
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function getDetail($id_transaksi) {
        $stmt = $this->db->prepare(
            "SELECT dt.*, p.nama_produk
             FROM detail_transaksi dt
             JOIN produk p ON dt.id_produk = p.id
             WHERE dt.id_transaksi = :id"
        );
        $stmt->bindParam(':id', $id_transaksi, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function create($data) {
        $this->db->beginTransaction();
        try {
            // Generate kode transaksi
            $kode = 'TRX-' . date('Ymd') . '-' . rand(100, 999);

            $stmt = $this->db->prepare(
                "INSERT INTO transaksi (kode_transaksi, nama_pembeli, tanggal, total, status, keterangan)
                 VALUES (:kode, :nama, :tanggal, :total, :status, :ket)"
            );
            $stmt->bindParam(':kode',   $kode);
            $stmt->bindParam(':nama',   $data['nama_pembeli']);
            $stmt->bindParam(':tanggal',$data['tanggal']);
            $stmt->bindParam(':total',  $data['total']);
            $stmt->bindParam(':status', $data['status']);
            $stmt->bindParam(':ket',    $data['keterangan']);
            $stmt->execute();

            $id_transaksi = $this->db->lastInsertId();

            // Insert detail transaksi
            if (!empty($data['detail'])) {
                foreach ($data['detail'] as $item) {
                    $subtotal = $item['jumlah'] * $item['harga_satuan'];
                    $stmt2 = $this->db->prepare(
                        "INSERT INTO detail_transaksi (id_transaksi, id_produk, jumlah, harga_satuan, subtotal)
                         VALUES (:id_tr, :id_pr, :jml, :harga, :sub)"
                    );
                    $stmt2->bindParam(':id_tr', $id_transaksi, PDO::PARAM_INT);
                    $stmt2->bindParam(':id_pr', $item['id_produk'], PDO::PARAM_INT);
                    $stmt2->bindParam(':jml',   $item['jumlah'], PDO::PARAM_INT);
                    $stmt2->bindParam(':harga', $item['harga_satuan']);
                    $stmt2->bindParam(':sub',   $subtotal);
                    $stmt2->execute();
                }
            }

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }

    public function updateStatus($id, $status) {
        $stmt = $this->db->prepare("UPDATE transaksi SET status=:status WHERE id=:id");
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
