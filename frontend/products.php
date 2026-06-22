<?php

require 'config.php';

$data = callApi('/products');

?>

<!DOCTYPE html>
<html>
<head>
    <title>Products</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h2>Products</h2>

<table class="table table-bordered">
<tr>
    <th>Name</th>
    <th>Price</th>
    <th>Stock</th>
    <th>Action</th>
</tr>

<?php foreach($data['data'] as $product): ?>
<tr>
    <td><?= $product['name'] ?></td>
    <td><?= $product['price_cents'] ?></td>
    <td><?= $product['stock_quantity'] ?></td>
    <td>
        <a href="buy.php?product_id=<?= $product['id'] ?>"
           class="btn btn-primary">
           Buy
        </a>
    </td>
</tr>
<?php endforeach; ?>

</table>

</body>
</html>