<?php
// FakeStore API URL
$url = "https://fakestoreapi.com/products";

// API se data fetch
$response = file_get_contents($url);

// JSON to PHP array
$products = json_decode($response, true);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Fake Store Products</title>
    <!-- <style>
        body {
            font-family: Arial;
            background: #f2f2f2;
        }
        h2 {
            text-align: center;
        }
        .container {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            padding: 20px;
        }
        .card {
            background: white;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 0 5px gray;
        }
        .card img {
            width: 100%;
            height: 180px;
            object-fit: contain;
        }
        .price {
            color: green;
            font-weight: bold;
        }
        .btn {
            background: black;
            color: white;
            padding: 8px;
            text-decoration: none;
            display: inline-block;
            margin-top: 10px;
        }
    </style> -->
</head>
<body>

<h2>Fake Store Products</h2>

<div class="container">
    <?php foreach($products as $product): ?>
        <div class="card">
            <img src="<?php echo $product['image']; ?>">
            <h3><?php echo $product['title']; ?></h3>
            <p class="price">$<?php echo $product['price']; ?></p>
            <p><?php echo substr($product['description'], 0, 70); ?>...</p>
            <a href="#" class="btn">Add to Cart</a>
        </div>
    <?php endforeach; ?>
</div>

</body>
</html>

