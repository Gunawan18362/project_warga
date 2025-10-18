<?php
class Warga {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        $stmt = $this->conn->prepare("SELECT * FROM warga ORDER BY id DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function store($data) {
        $sql = "INSERT INTO warga (nama, nik, alamat, pekerjaan)
                VALUES (:nama, :nik, :alamat, :pekerjaan)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($data);
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM warga WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($data) {
        $sql = "UPDATE warga SET nama = :nama, nik = :nik, alamat = :alamat,
                pekerjaan = :pekerjaan WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($data);
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM warga WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
?>
