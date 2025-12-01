<?php
require 'includes/db.php';
require 'includes/functions.php';
require_login();
if ($_SESSION['role'] !== 'admin') {
    die('Access denied.');
}

// handle CRUD actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'create') {
        $name = $_POST['name']; $price = (int)$_POST['price']; $stock = (int)$_POST['stock']; $cat = $_POST['category'];
        $stmt = $pdo->prepare("INSERT INTO products (name,price,stock,category) VALUES (?,?,?,?)");
        $stmt->execute([$name,$price,$stock,$cat]);
        header('Location: products.php');
        exit;
    } elseif ($action === 'update') {
        $id = (int)$_POST['id']; $name = $_POST['name']; $price = (int)$_POST['price']; $stock = (int)$_POST['stock']; $cat = $_POST['category'];
        $stmt = $pdo->prepare("UPDATE products SET name=?,price=?,stock=?,category=? WHERE id=?");
        $stmt->execute([$name,$price,$stock,$cat,$id]);
        header('Location: products.php');
        exit;
    } elseif ($action === 'delete') {
        $id = (int)$_POST['id'];
        $stmt = $pdo->prepare("DELETE FROM products WHERE id=?");
        $stmt->execute([$id]);
        header('Location: products.php');
        exit;
    }
}

$products = $pdo->query("SELECT * FROM products ORDER BY created_at DESC")->fetchAll();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Produk - Kasir</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <div class="layout">
    <aside class="sidebar">
      <h3>Kasir</h3>
      <nav>
        <a href="dashboard.php">POS</a>
        <a href="products.php" class="active">Produk</a>
        <a href="transactions.php">Transaksi</a>
        <a href="index.php?logout=1">Keluar</a>
      </nav>
    </aside>

    <main class="content">
      <header>
        <h2>Kelola Produk</h2>
      </header>

      <section class="products-section">
        <div class="products-wrapper">
          <!-- Form tambah produk -->
          <form method="post" class="product-form">
            <input type="hidden" name="action" value="create">
            <div class="form-row">
              <input name="name" placeholder="Nama Produk" required>
              <input name="price" type="number" placeholder="Harga" required>
              <input name="stock" type="number" placeholder="Stok" required>
              <input name="category" placeholder="Kategori">
              <button type="submit" class="btn-add">Tambah Produk</button>
            </div>
          </form>

          <!-- Table -->
          <div class="table-wrapper">
            <table class="table">
              <thead>
                <tr>
                  <th>Nama</th>
                  <th>Harga</th>
                  <th>Stok</th>
                  <th>Kategori</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach($products as $p): ?>
                <tr>
                  <td><?=htmlspecialchars($p['name'])?></td>
                  <td><?=formatRp($p['price'])?></td>
                  <td><?=intval($p['stock'])?></td>
                  <td><?=htmlspecialchars($p['category'])?></td>
                  <td>
                    <form method="post" style="display:inline">
                      <input type="hidden" name="action" value="delete">
                      <input type="hidden" name="id" value="<?=$p['id']?>">
                      <button type="submit" class="btn-delete" onclick="return confirm('Hapus produk ini?')">Hapus</button>
                    </form>
                  </td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </section>
    </main>
  </div>
</body>
</html>