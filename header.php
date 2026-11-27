<!doctype html>
<html lang="tr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Stok Takip Sistemi</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
<?php if (!empty($_SESSION['user_id'])): ?>
<nav class="navbar navbar-dark bg-dark mb-4">
  <div class="container">
    <a class="navbar-brand" href="index.php"><i class="bi bi-box-seam"></i> Stok Takip</a>
    <div class="text-white">
      <i class="bi bi-person-circle"></i> <?= $_SESSION['username'] ?>
      <a href="logout.php" class="btn btn-sm btn-outline-light ms-3">Çıkış</a>
    </div>
  </div>
</nav>
<?php endif; ?>
