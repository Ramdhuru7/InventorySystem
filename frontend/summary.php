<?php

require 'config.php';

$data = callApi('/orders/summary');

?>

<!DOCTYPE html>
<html>
<head>
    <title>Sales Summary</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body class="container mt-5">

<h2>Sales Summary</h2>

<div class="card p-4">

    <p>
        <strong>Total Orders:</strong>
        <?= $data['total_orders'] ?>
    </p>

    <p>
        <strong>Total Sales:</strong>
        <?= $data['total_sales'] ?>
    </p>

    <p>
        <strong>Top Selling Product:</strong>
        <?= $data['top_selling_product'] ?>
    </p>

    <p>
        <strong>Units Sold:</strong>
        <?= $data['units_sold'] ?>
    </p>

</div>

</body>
</html>