<?php
// app/models/KategoriModel.php

require_once __DIR__ . '/Model.php';

class KategoriModel extends Model {
    protected $table = 'kategori';

    public function create($data) {
        $stmt = $this->db->prepare(
            "INSERT INTO kategori (nama_kategori, deskripsi) VALUES (:nama, :deskripsi)"
        );
        $stmt->bindParam(':nama',     $data['nama_kategori']);
        $stmt->bindParam(':deskripsi', $data['deskripsi']);
        return $stmt->execute();
    }

    public function update($id, $data) {
        $stmt = $this->db->prepare(
            "UPDATE kategori SET nama_kategori = :nama, deskripsi = :deskripsi WHERE id = :id"
        );
        $stmt->bindParam(':nama',     $data['nama_kategori']);
        $stmt->bindParam(':deskripsi', $data['deskripsi']);
        $stmt->bindParam(':id',       $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
