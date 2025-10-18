<div class="container mt-5">
  <h2>Tambah Data Warga</h2>
  <form method="POST" action="index.php?action=store_warga" enctype="multipart/form-data">
    <div class="mb-3">
      <label>Nama</label>
      <input type="text" name="nama" class="form-control" required>
    </div>

    <div class="mb-3">
      <label>NIK</label>
      <input type="text" name="nik" class="form-control" required>
    </div>

    <div class="mb-3">
      <label>Alamat</label>
      <textarea name="alamat" class="form-control" required></textarea>
    </div>

    <div class="mb-3">
      <label>Pekerjaan</label>
      <input type="text" name="pekerjaan" class="form-control" required>
    </div>
    
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="index.php?action=data_warga" class="btn btn-secondary">Kembali</a>
  </form>
</div>
