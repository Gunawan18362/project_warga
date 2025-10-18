<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register - Sistem Data Warga</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="auth-page">
    <div class="auth-card">
      <h4>Daftar Akun Baru</h4>

      <?php if (!empty($error)): ?>
        <div style="color: red; margin-bottom: 10px; font-weight: 500;">
          <?= htmlspecialchars($error) ?>
        </div>
      <?php endif; ?>

      <form action="index.php?action=register" method="POST">
        <input type="text" name="username" class="form-control" placeholder="Username" required>
        <input type="password" name="password" class="form-control" placeholder="Password" required>
        <input type="password" name="confirm" class="form-control" placeholder="Konfirmasi Password" required>
        <button type="submit" class="btn btn-primary">Daftar</button>
      </form>

      <p>Sudah punya akun? <a href="index.php?action=login">Login Sekarang</a></p>
    </div>
  </div>
</body>
</html>
