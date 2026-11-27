<?php
require 'config.php';
require_login();

$q = trim($_GET['q'] ?? '');
if ($q !== '') {
    $stmt = $pdo->prepare('SELECT * FROM products WHERE name LIKE ? OR category LIKE ? ORDER BY id DESC');
    $stmt->execute(["%$q%", "%$q%"]);
} else {
    $stmt = $pdo->query('SELECT * FROM products ORDER BY id DESC');
}
$products = $stmt->fetchAll();

$stats = $pdo->query('SELECT COUNT(*) c, COALESCE(SUM(quantity),0) s, COALESCE(SUM(quantity*price),0) v,
                      COALESCE(SUM(quantity < 5),0) low FROM products')->fetch();

$msg = $_GET['msg'] ?? '';
$messages = ['added' => 'Ürün eklendi.', 'updated' => 'Ürün güncellendi.', 'deleted' => 'Ürün silindi.'];

include 'header.php';
?>
<div class="container">

  <?php if (isset($messages[$msg])): ?>
    <div class="alert alert-success alert-dismissible fade show">
      <?= $messages[$msg] ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php endif; ?>

  <div class="row g-3 mb-4">
    <div class="col-6 col-md-3"><div class="card text-bg-primary"><div class="card-body">
      <div class="small">Ürün Çeşidi</div><div class="fs-3"><?= $stats['c'] ?></div></div></div></div>
    <div class="col-6 col-md-3"><div class="card text-bg-success"><div class="card-body">
      <div class="small">Toplam Stok</div><div class="fs-3"><?= $stats['s'] ?></div></div></div></div>
    <div class="col-6 col-md-3"><div class="card text-bg-info"><div class="card-body">
      <div class="small">Stok Değeri</div><div class="fs-3"><?= number_format($stats['v'], 2, ',', '.') ?> ₺</div></div></div></div>
    <div class="col-6 col-md-3"><div class="card text-bg-danger"><div class="card-body">
      <div class="small">Kritik Stok (&lt;5)</div><div class="fs-3"><?= $stats['low'] ?></div></div></div></div>
  </div>

  <div class="card shadow-sm">
    <div class="card-header d-flex flex-wrap justify-content-between gap-2">
      <form class="d-flex gap-2" method="get">
        <input type="text" name="q" value="<?= $q ?>" class="form-control" placeholder="Ürün veya kategori ara...">
        <button class="btn btn-outline-secondary"><i class="bi bi-search"></i></button>
      </form>
      <a href="form.php" class="btn btn-success"><i class="bi bi-plus-lg"></i> Yeni Ürün</a>
    </div>
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr><th>#</th><th>Ürün</th><th>Kategori</th><th>Adet</th><th>Fiyat</th><th class="text-end">İşlem</th></tr>
        </thead>
        <tbody>
        <?php foreach ($products as $p): ?>
          <tr>
            <td><?= $p['id'] ?></td>
            <td><?= $p['name'] ?></td>
            <td><span class="badge text-bg-secondary"><?= $p['category'] ?></span></td>
            <td>
              <?= $p['quantity'] ?>
              <?php if ($p['quantity'] < 5): ?><span class="badge text-bg-danger">Kritik</span><?php endif; ?>
            </td>
            <td><?= number_format($p['price'], 2, ',', '.') ?> ₺</td>
            <td class="text-end">
              <a href="form.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-primary"><i class="bi bi-pencil"></i></a>
              <form action="delete.php" method="post" class="d-inline"
                    onsubmit="return confirm('Bu ürün silinsin mi?')">
                <input type="hidden" name="id" value="<?= $p['id'] ?>">
                <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (!$products): ?>
          <tr><td colspan="6" class="text-center text-muted py-4">Kayıt bulunamadı.</td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php include 'footer.php'; ?>
