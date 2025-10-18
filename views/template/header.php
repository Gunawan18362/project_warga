<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sistem Data Warga</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="header">
  <h2>Kementerian Kependudukan</h2>
  <?php if (isset($_SESSION['user'])): ?>
    <a href="index.php?action=logout" class="logout-btn">Logout</a>
  <?php endif; ?>
</div>
