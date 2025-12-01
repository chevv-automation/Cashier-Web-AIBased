<?php
// dashboard.php
require 'includes/db.php';
require 'includes/functions.php';
require_login();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dasbor - Kasir</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>

<body data-user="<?=htmlspecialchars($_SESSION['user_id'])?>">
  <div class="layout">
    <aside class="sidebar">
      <h3>Kasir</h3>
      <nav>
        <a href="dashboard.php" class="active">POS</a>
        <a href="products.php">Produk</a>
        <a href="transactions.php">Transaksi</a>
        <a href="index.php?logout=1">Keluar</a>
      </nav>
    </aside>

    <main class="content">
      <header class="topbar">
        <div>Selamat datang, <?=htmlspecialchars($_SESSION['username'])?> (<?=htmlspecialchars($_SESSION['role'])?>)</div>
        <div id="datetime"></div>
      </header>

      <section class="pos-grid">
        <div class="left">
          <div class="search">
            <input id="search" placeholder="Cari produk atau kategori...">
          </div>
          <div class="product-grid" id="productList">
            <!-- Card produk akan di-render di sini via JS -->
          </div>
        </div>

        <div class="right">
          <div class="cart">
            <h3>Keranjang</h3>
            <ul id="cartItems"></ul>
            <div class="cart-summary">
              <div>Subtotal: <span id="subtotal">Rp 0</span></div>
              <div>Diskon: <input id="discount" type="number" value="0" min="0"></div>
              <div>Pajak (%): <input id="tax" type="number" value="0" min="0"></div>
              <div>Total: <strong id="total">Rp 0</strong></div>
              <div>Dibayar: <input id="paid" type="number" value="0" min="0"></div>
              <button id="checkoutBtn">Bayar</button>
            </div>
          </div>
        </div>
      </section>
    </main>
  </div>

  <script>const USER_ID = <?=json_encode($_SESSION['user_id'])?>;</script>
  <script src="assets/js/ui.js"></script>
  <script src="assets/js/app.js"></script>
</body>
</html>