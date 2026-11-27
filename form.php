<?php
// Hem ekleme hem güncelleme için ortak form (?id=5 varsa güncelleme)
require 'config.php';
require_login();

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$product = ['name' => '', 'category' => '', 'quantity' => 0, 'price' => 0];

if ($id) {
    $stmt = $pdo->prepare('SELECT * FROM products WHERE id = ?');
    $stmt->execute([$id]);
    $product = $stmt->fetch();
    if (!$product) { header('Location: index.php'); exit; }
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $quantity = filter_var($_POST['quantity'] ?? '', FILTER_VALIDATE_INT);
    $price    = filter_var($_POST['price'] ?? '', FILTER_VALIDATE_FLOAT);

    if ($name === '')                         $errors[] = 'Ürün adı boş olamaz.';
    if ($category === '')                     $errors[] = 'Kategori boş olamaz.';
    if ($quantity === false || $quantity < 0) $errors[] = 'Adet geçerli bir sayı olmalı.';
    if ($price === false || $price < 0)       $errors[] = 'Fiyat geçerli bir sayı olmalı.';

    if (!$errors) {
        if ($id) {
            $pdo->prepare('UPDATE products SET name=?, category=?, quantity=?, price=? WHERE id=?')
                ->execute([$name, $category, $quantity, $price, $id]);
            header('Location: index.php?msg=updated');
        } else {
            $pdo->prepare('INSERT INTO products (name, category, quantity, price) VALUES (?,?,?,?)')
                ->execute([$name, $category, $quantity, $price]);
            header('Location: index.php?msg=added');
        }
        exit;
    }
    $product = ['name' => $name, 'category' => $category, 'quantity' => $_POST['quantity'], 'price' => $_POST['price']];
}
include 'header.php';
?>
<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card shadow-sm">
        <div class="card-header"><?= $id ? 'Ürünü Güncelle' : 'Yeni Ürün Ekle' ?></div>
        <div class="card-body">
          <?php foreach ($errors as $err): ?><div class="alert alert-danger py-2"><?= $err ?></div><?php endforeach; ?>
          <form method="post">
            <input type="hidden" name="id" value="<?= $id ?>">
            <div class="mb-3"><label class="form-label">Ürün Adı</label>
              <input type="text" name="name" class="form-control" value="<?= $product['name'] ?>" required></div>
            <div class="mb-3"><label class="form-label">Kategori</label>
              <input type="text" name="category" class="form-control" value="<?= $product['category'] ?>" required></div>
            <div class="row">
              <div class="col mb-3"><label class="form-label">Adet</label>
                <input type="number" min="0" name="quantity" class="form-control" value="<?= $product['quantity'] ?>" required></div>
              <div class="col mb-3"><label class="form-label">Fiyat (₺)</label>
                <input type="number" min="0" step="0.01" name="price" class="form-control" value="<?= $product['price'] ?>" required></div>
            </div>
            <a href="index.php" class="btn btn-secondary">Geri</a>
            <button class="btn btn-success"><?= $id ? 'Güncelle' : 'Kaydet' ?></button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
<?php include 'footer.php'; ?>
