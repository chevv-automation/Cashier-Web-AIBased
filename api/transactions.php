<?php
header('Content-Type: application/json');

try {
    require '../includes/db.php';
    require '../includes/functions.php';

    // Ambil input JSON
    $input = json_decode(file_get_contents('php://input'), true);
    if (!$input) throw new Exception("Input kosong");

    $user_id = $input['user_id'] ?? 0;
    $subtotal = $input['subtotal'] ?? 0;
    $discount = $input['discount'] ?? 0;
    $tax = $input['tax'] ?? 0;
    $total = $input['total'] ?? 0;
    $paid = $input['paid'] ?? 0;
    $items = $input['items'] ?? [];

    if ($user_id <= 0) throw new Exception("User tidak valid");
    if (count($items) === 0) throw new Exception("Keranjang kosong");

    // Mulai transaction DB
    $pdo->beginTransaction();

    // Insert ke transactions
    $stmt = $pdo->prepare("INSERT INTO transactions (user_id, subtotal, discount, tax, total, paid) VALUES (?,?,?,?,?,?)");
    $stmt->execute([$user_id, $subtotal, $discount, $tax, $total, $paid]);
    $transaction_id = $pdo->lastInsertId();

    // Insert tiap item ke transaction_items
    $stmt_item = $pdo->prepare("INSERT INTO transaction_items (transaction_id, product_id, qty, price) VALUES (?,?,?,?)");
    foreach ($items as $item) {
         $stmt_check = $pdo->prepare("SELECT stock FROM products WHERE id = ?");
    $stmt_check->execute([$item['id']]);
    $row = $stmt_check->fetch(PDO::FETCH_ASSOC);
    if(!$row || $row['stock'] < $item['qty']){
        echo json_encode([
            'success'=>false, 
            'message'=>"Stok produk '{$item['name']}' tidak cukup"
        ]);
        exit;
    }
        if (!isset($item['id'],$item['qty'],$item['price'])) continue;
        $stmt_item->execute([$transaction_id, $item['id'], $item['qty'], $item['price']]);
        // kurangi stok produk
$stmt_stock = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
foreach($items as $item){
    $stmt_stock->execute([$item['qty'], $item['id']]);
}

    }

    $pdo->commit();

    echo json_encode(['success'=>true, 'transaction_id'=>$transaction_id]);

} catch (Exception $e) {
    if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack();
    echo json_encode(['success'=>false, 'message'=>$e->getMessage()]);
}
