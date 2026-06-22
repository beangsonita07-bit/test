<?php
include 'db.php';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$product = $conn->query("SELECT * FROM products WHERE id = $id")->fetch_assoc();

if (!$product) {
    echo "<h2>Product not found.</h2>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <title><?php echo htmlspecialchars($product['title']); ?></title>
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row">
            <div class="col-md-6">
                <img src="uploads/<?php echo htmlspecialchars($product['image']); ?>" class="img-fluid rounded shadow" alt="Product Image">
            </div>
            <div class="col-md-6">
                <h1><?php echo htmlspecialchars($product['title']); ?></h1>
                <h3 class="text-primary">$<?php echo number_format($product['price'], 2); ?></h3>
                <p class="mt-4"><?php echo nl2br(htmlspecialchars($product['description'] ?? 'No description provided.')); ?></p>
                <a href="index.php?page=store" class="btn btn-dark mt-3">Back to Store</a>
            </div>
        </div>
    </div>
</body>
</html>