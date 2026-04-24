<?php
// app/models/SupplierModel.php

require_once __DIR__ . '/Model.php';

class SupplierModel extends Model {
    protected $table = 'supplier';

    public function create($data) {
        $stmt = $this->db->prepare(
            "INSERT INTO supplier (nama_supplier, alamat, telepon, email)
             VALUES (:nama, :alamat, :telepon, :email)"
        );
        $stmt->bindParam(':nama',    $data['nama_supplier']);
        $stmt->bindParam(':alamat',  $data['alamat']);
        $stmt->bindParam(':telepon', $data['telepon']);
        $stmt->bindParam(':email',   $data['email']);
        return $stmt->execute();
    }

    public function update($id, $data) {
        $stmt = $this->db->prepare(
            "UPDATE supplier SET nama_supplier=:nama, alamat=:alamat, telepon=:telepon, email=:email
             WHERE id=:id"
        );
        $stmt->bindParam(':nama',    $data['nama_supplier']);
        $stmt->bindParam(':alamat',  $data['alamat']);
        $stmt->bindParam(':telepon', $data['telepon']);
        $stmt->bindParam(':email',   $data['email']);
        $stmt->bindParam(':id',      $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
