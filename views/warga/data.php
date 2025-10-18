<?php
$wargaModel = new Warga($conn);
$data = $wargaModel->getAll();
?>

<div class="container mt-5">
  <h2>Data Warga Kecamatan Balung</h2>
  <a href="index.php?action=form_warga" class="btn btn-success mb-3">+ Tambah Warga</a>

  <table class="table table-bordered">
    <thead>
      <tr>
        <th>No</th>
        <th>Nama</th>
        <th>NIK</th>
        <th>Alamat</th>
        <th>Pekerjaan</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php if (!empty($data)): ?>
        <?php foreach ($data as $i => $row): ?>
          <tr>
            <td><?= $i + 1 ?></td>
            <td><?= htmlspecialchars($row['nama']) ?></td>
            <td><?= htmlspecialchars($row['nik']) ?></td>
            <td><?= htmlspecialchars($row['alamat']) ?></td>
            <td><?= htmlspecialchars($row['pekerjaan']) ?></td>
            <td>
              <a href="index.php?action=edit_warga&id=<?= $row['id'] ?>" class="btn btn-primary">Edit</a>
              <a href="index.php?action=delete_warga&id=<?= $row['id'] ?>"
                 class="btn btn-secondary"
                 onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr><td colspan="7" class="text-center">Belum ada data</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
