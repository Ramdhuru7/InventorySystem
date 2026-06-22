<?php

require 'config.php';

$productId = $_GET['product_id'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $productId = $_POST['product_id'];
    $quantity = $_POST['quantity'];

    $url = API_BASE_URL . '/orders';

    $payload = json_encode([
        'product_id' => $productId,
        'quantity' => $quantity
    ]);

    $ch = curl_init($url);

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'X-API-TOKEN: inventory-secret-token'
]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);

    $response = curl_exec($ch);

    curl_close($ch);

    $result = json_decode($response, true);

    header("Location: products.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Buy Product</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h2>Buy Product</h2>

<form method="post">

    <input type="hidden"
           name="product_id"
           value="<?= $productId ?>">

    <div class="mb-3">
        <label>Quantity</label>

        <input type="number"
               name="quantity"
               value="1"
               min="1"
               class="form-control">
    </div>

    <button class="btn btn-success">
        Place Order
    </button>

</form>

</body>
</html>