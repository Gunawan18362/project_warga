<?php
include "../template/header.php"; 
include "../../koneksi.php"; 
include "../../models/Warga.php"; 

$warga = new Warga($conn);
$dataWarga = $warga->getAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Warga</title>
</head>
<body>
    <h2>Data Warga</h2>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>NIK</th>
            <th>Alamat</th>
            <th>Pekerjaan</th>
            <th>Foto</th>
        </tr>

        <?php if (!empty($dataWarga)): ?>
            <?php $no = 1; foreach ($dataWarga as $row): ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($row['nama']); ?></td>
                    <td><?= htmlspecialchars($row['nik']); ?></td>
                    <td><?= htmlspecialchars($row['alamat']); ?></td>
                    <td><?= htmlspecialchars($row['pekerjaan']); ?></td>
                    <td>
                        <?php if (!empty($row['foto'])): ?>
                            <img src="../../uploads/<?= htmlspecialchars($row['foto']); ?>" width="80">
                        <?php else: ?>
                            Tidak ada
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="6" align="center">Tidak ada data warga</td></tr>
        <?php endif; ?>
    </table>
</body>
</html>
