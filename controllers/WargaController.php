<?php
include_once 'models/Warga.php';

class WargaController {
    private $model;

    public function __construct($conn) {
        $this->model = new Warga($conn);
    }

    // Tampilkan daftar data warga
    public function index() {
        $data = $this->model->getAll();
        include 'views/warga/data.php';
    }

    // Form tambah data
    public function form() {
        include 'views/template/header.php';
        include 'views/warga/form.php';
    }

    // Proses simpan data
    public function store() {
        $data = [
            ':nama' => $_POST['nama'],
            ':nik' => $_POST['nik'],
            ':alamat' => $_POST['alamat'],
            ':pekerjaan' => $_POST['pekerjaan']
        ];

        $this->model->store($data);
        header('Location: index.php?action=data_warga');
        exit;
    }

    // Form edit
    public function edit($id) {
        $warga = $this->model->getById($id);
        include 'views/template/header.php';
        include 'views/warga/edit.php';
    }

    // Proses update
    public function update() {
        $data = [
            ':id' => $_POST['id'],
            ':nama' => $_POST['nama'],
            ':nik' => $_POST['nik'],
            ':alamat' => $_POST['alamat'],
            ':pekerjaan' => $_POST['pekerjaan']
        ];

        $this->model->update($data);
        header('Location: index.php?action=data_warga');
        exit;
    }

    // Hapus data
    public function delete($id) {
        $this->model->delete($id);
        header('Location: index.php?action=data_warga');
        exit;
    }
}
?>
