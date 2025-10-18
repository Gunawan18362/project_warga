<div class="container">
  <h2>Edit Data Warga Kecamatan Balung</h2>

  <form action="index.php?action=update_warga" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?= htmlspecialchars($warga['id']) ?>">
    <input type="hidden" name="foto_lama" value="<?= htmlspecialchars($warga['foto']) ?>">

    <div class="form-group">
      <label>Nama Lengkap</label>
      <input type="text" name="nama" class="form-control" 
             value="<?= htmlspecialchars($warga['nama']) ?>" required>
    </div>

    <div class="form-group">
      <label>NIK</label>
      <input type="text" name="nik" class="form-control" 
             value="<?= htmlspecialchars($warga['nik']) ?>" required>
    </div>

    <div class="form-group">
      <label>Alamat</label>
      <textarea name="alamat" class="form-control" required><?= htmlspecialchars($warga['alamat']) ?></textarea>
    </div>

    <div class="form-group">
      <label>Pekerjaan</label>
      <input type="text" name="pekerjaan" class="form-control" 
             value="<?= htmlspecialchars($warga['pekerjaan']) ?>" required>
    </div>

    <div style="text-align:center; margin-top:20px;">
      <button type="submit" class="btn btn-success">Simpan Perubahan</button>
      <a href="index.php?action=data_warga" class="btn btn-secondary">Batal</a>
    </div>
  </form>
</div>
