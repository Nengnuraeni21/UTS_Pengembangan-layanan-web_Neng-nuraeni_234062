<?php
// config/database.php

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'cake_and_coffee');

class Database {
    private $host   = DB_HOST;
    private $user   = DB_USER;
    private $pass   = DB_PASS;
    private $dbname = DB_NAME;

    private $conn;
    private $error;

    public function __construct() {
        $dsn = 'mysql:host=' . $this->host . ';dbname=' . $this->dbname . ';charset=utf8';
        $options = [
            PDO::ATTR_PERSISTENT         => true,
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
        ];
        try {
            $this->conn = new PDO($dsn, $this->user, $this->pass, $options);
            $this->initUsersTable();
        } catch (PDOException $e) {
            $this->error = $e->getMessage();
            die('Database Connection Error: ' . $this->error);
        }
    }

    private function initUsersTable() {
        // Buat tabel users otomatis jika belum ada
        $this->conn->exec("
            CREATE TABLE IF NOT EXISTS users (
                id         INT AUTO_INCREMENT PRIMARY KEY,
                nama       VARCHAR(100) NOT NULL,
                username   VARCHAR(50)  NOT NULL UNIQUE,
                password   VARCHAR(255) NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8
        ");

        // Insert admin default jika belum ada
        // password_hash() PHP langsung — selalu menghasilkan hash yang benar
        $stmt = $this->conn->prepare("SELECT COUNT(*) FROM users WHERE username = 'admin'");
        $stmt->execute();
        if ((int)$stmt->fetchColumn() === 0) {
            $hash = password_hash('admin123', PASSWORD_BCRYPT);
            $ins  = $this->conn->prepare(
                "INSERT INTO users (nama, username, password) VALUES ('Administrator', 'admin', :pw)"
            );
            $ins->execute([':pw' => $hash]);
        }
    }

    public function getConnection() {
        return $this->conn;
    }
}
