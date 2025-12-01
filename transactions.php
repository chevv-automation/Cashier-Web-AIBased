<?php
require 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);
    if (!$data) {
        echo json_encode(["success" => false, "message" => "No data received"]);
        exit;
    }

    $user_id = $data['user_id'];
    $subtotal = $data['subtotal'];
    $discount = $data['discount'];
    $tax = $data['tax'];
    $total = $data['total'];
    $paid = $data['paid'];
    $items = $data['items'];

    // Simpan ke tabel transaksi
    $stmt = $pdo->prepare("INSERT INTO transactions (user_id, subtotal, discount, tax, total, paid) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$user_id, $subtotal, $discount, $tax, $total, $paid]);
    $transaction_id = $pdo->lastInsertId();

    // Simpan item transaksi
    $stmt_item = $pdo->prepare("INSERT INTO transaction_items (transaction_id, product_id, qty) VALUES (?, ?, ?)");
    foreach ($items as $item) {
        $stmt_item->execute([$transaction_id, $item['id'], $item['qty']]);
    }

    echo json_encode(["success" => true, "transaction_id" => $transaction_id]);
    exit;
}
?>

<?php
require 'includes/db.php';
require 'includes/functions.php';
require_login();

$from = $_GET['from'] ?? null;
$to = $_GET['to'] ?? null;

// simple filter
$sql = "SELECT t.*, u.username FROM transactions t LEFT JOIN users u ON t.user_id=u.id";
$params = [];
if ($from && $to) {
    $sql .= " WHERE t.created_at BETWEEN ? AND ?";
    $params[] = $from . ' 00:00:00';
    $params[] = $to . ' 23:59:59';
}
$sql .= " ORDER BY t.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

// CSV export
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="transactions.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['ID','User','Total','Discount','Tax','Paid','Created At']);
    foreach($rows as $r) {
        fputcsv($out, [$r['id'],$r['username'],$r['total'],$r['discount'],$r['tax'],$r['paid'],$r['created_at']]);
    }
    exit;
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Transaksi - Kasir</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <div class="layout">
    <aside class="sidebar">
      <h3>Kasir</h3>
      <nav>
        <a href="dashboard.php">POS</a>
        <a href="products.php">Produk</a>
        <a href="transactions.php" class="active">Transaksi</a>
        <a href="index.php?logout=1">Keluar</a>
      </nav>
    </aside>

    <main class="content">
      <header>
        <h2>Riwayat Transaksi</h2>
      </header>

      <section>
        <form method="get" class="filter-form">
          <input type="date" name="from" value="<?=htmlspecialchars($from ?? '')?>" placeholder="Dari Tanggal">
          <input type="date" name="to" value="<?=htmlspecialchars($to ?? '')?>" placeholder="Sampai Tanggal">
          <button type="submit">Filter</button>
          <a href="?export=csv<?= $from && $to ? "&from={$from}&to={$to}" : '' ?>" class="btn">Ekspor CSV</a>
        </form>

        <table class="table">
          <thead>
            <tr>
              <th>ID</th>
              <th>Pengguna</th>
              <th>Total</th>
              <th>Dibayar</th>
              <th>Tanggal</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($rows as $r): ?>
            <tr>
              <td><?=$r['id']?></td>
              <td><?=htmlspecialchars($r['username'])?></td>
              <td><?=formatRp($r['total'])?></td>
              <td><?=formatRp($r['paid'])?></td>
              <td><?=$r['created_at']?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </section>
    </main>
  </div>
</body>
</html>