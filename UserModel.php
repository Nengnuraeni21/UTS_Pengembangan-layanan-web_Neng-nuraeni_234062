<?php
// app/models/UserModel.php

require_once __DIR__ . '/Model.php';

class UserModel extends Model {
    public function findByUsername($username) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE username = :username LIMIT 1");
        $stmt->execute([':username' => $username]);
        return $stmt->fetch();
    }
}
