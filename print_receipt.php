<?php
require 'includes/db.php';
require 'includes/functions.php';

$id = $_GET['id'] ?? 0;
if (!$id) die("ID transaksi tidak valid");

// Ambil transaksi
$stmt = $pdo->prepare("SELECT * FROM transactions WHERE id = ?");
$stmt->execute([$id]);
$transaction = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$transaction) die("Transaksi tidak ditemukan");

// Ambil item
$stmt_items = $pdo->prepare("
    SELECT ti.*, p.name, p.price 
    FROM transaction_items ti
    JOIN products p ON p.id = ti.product_id
    WHERE ti.transaction_id = ?
");
$stmt_items->execute([$id]);
$items = $stmt_items->fetchAll(PDO::FETCH_ASSOC);

// Hitung subtotal tiap item
$subtotal = 0;
foreach ($items as &$item) {
    $item['subtotal'] = $item['price'] * $item['qty'];
    $subtotal += $item['subtotal'];
}
unset($item);

// Pajak & total
$tax_amount = $transaction['tax'] ?? 0;
$discount = $transaction['discount'] ?? 0;
$total = $transaction['total'] ?? ($subtotal - $discount + $tax_amount);
$paid = $transaction['paid'] ?? 0;
$change = $paid - $total;

?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Struk Kasir #<?=htmlspecialchars($transaction['id'])?></title>
<style>
body { font-family: monospace; max-width: 300px; margin: auto; }
h2, h3 { text-align: center; margin: 0; }
table { width: 100%; border-collapse: collapse; margin: 10px 0; }
th, td { padding: 4px 0; text-align: left; }
.totals { border-top: 1px dashed #000; }
.footer { text-align: center; margin-top: 10px; font-size: 0.9em; }
</style>
</head>
<body>
<h2>Supermarket Chevv</h2>
<h3>Jl. Raya No.123, Bintoro</h3>
<hr>
<p>ID Transaksi: <?=htmlspecialchars($transaction['id'])?><br>
Tanggal: <?=htmlspecialchars($transaction['created_at'])?></p>

<table>
<thead>
<tr>
<th>Produk</th>
<th>Qty</th>
<th>Subtotal</th>
</tr>
</thead>
<tbody>
<?php foreach($items as $item): ?>
<tr>
<td><?=htmlspecialchars($item['name'])?></td>
<td><?=htmlspecialchars($item['qty'])?></td>
<td>Rp <?=number_format($item['subtotal'])?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>

<div class="totals">
<p>Subtotal: Rp <?=number_format($subtotal)?></p>
<p>Diskon: Rp <?=number_format($discount)?></p>
<p>Pajak(%): <?=number_format($tax_amount)?></p>
<p><strong>Total: Rp <?=number_format($total)?></strong></p>
<p>Bayar: Rp <?=number_format($paid)?></p>
<p>Kembalian: Rp <?=number_format($change)?></p>
</div>

<div class="footer">
<p>Terima kasih telah berbelanja!</p>
<p>--- Selamat Belanja Kembali ---</p>
</div>

<script>
// Popup print otomatis saat halaman terbuka
window.addEventListener("load", () => {
    window.print();
});
</script>
</body>
</html>
