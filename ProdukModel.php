<?php
// app/models/ProdukModel.php

require_once __DIR__ . '/Model.php';

class ProdukModel extends Model {
    protected $table = 'produk';

    public function getAll() {
        $stmt = $this->db->prepare(
            "SELECT p.*, k.nama_kategori, s.nama_supplier
             FROM produk p
             JOIN kategori k ON p.id_kategori = k.id
             JOIN supplier s ON p.id_supplier = s.id
             ORDER BY p.id DESC"
        );
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function create($data) {
        $stmt = $this->db->prepare(
            "INSERT INTO produk (id_kategori, id_supplier, nama_produk, deskripsi, harga, stok)
             VALUES (:id_kategori, :id_supplier, :nama, :deskripsi, :harga, :stok)"
        );
        $stmt->bindParam(':id_kategori', $data['id_kategori'], PDO::PARAM_INT);
        $stmt->bindParam(':id_supplier', $data['id_supplier'], PDO::PARAM_INT);
        $stmt->bindParam(':nama',        $data['nama_produk']);
        $stmt->bindParam(':deskripsi',   $data['deskripsi']);
        $stmt->bindParam(':harga',       $data['harga']);
        $stmt->bindParam(':stok',        $data['stok'], PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function update($id, $data) {
        $stmt = $this->db->prepare(
            "UPDATE produk SET id_kategori=:id_kategori, id_supplier=:id_supplier,
             nama_produk=:nama, deskripsi=:deskripsi, harga=:harga, stok=:stok
             WHERE id=:id"
        );
        $stmt->bindParam(':id_kategori', $data['id_kategori'], PDO::PARAM_INT);
        $stmt->bindParam(':id_supplier', $data['id_supplier'], PDO::PARAM_INT);
        $stmt->bindParam(':nama',        $data['nama_produk']);
        $stmt->bindParam(':deskripsi',   $data['deskripsi']);
        $stmt->bindParam(':harga',       $data['harga']);
        $stmt->bindParam(':stok',        $data['stok'], PDO::PARAM_INT);
        $stmt->bindParam(':id',          $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
