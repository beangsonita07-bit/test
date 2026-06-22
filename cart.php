<?php
session_start();
include 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Shopping Cart</title>
</head>
<body class="bg-light">
    <div class="container py-5">
        <h2 class="mb-4">Your Shopping Cart</h2>
        
        <?php if (empty($_SESSION['cart'])): ?>
            <div class="alert alert-info">Your cart is empty.</div>
            <a href="index.php?page=store" class="btn btn-dark">Return to Store</a>
        <?php else: ?>
            <table class="table bg-white shadow-sm rounded">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $total = 0;
                    // Loop through each product ID stored in the session
                    foreach ($_SESSION['cart'] as $id):
                        $product = $conn->query("SELECT * FROM products WHERE id = $id")->fetch_assoc();
                        if ($product): $total += $product['price']; ?>
                        <tr>
                            <td><?php echo htmlspecialchars($product['title']); ?></td>
                            <td>$<?php echo number_format($product['price'], 2); ?></td>
                            <td>
                                <a href="remove_from_cart.php?id=<?php echo $id; ?>" class="btn btn-danger btn-sm">Remove</a>
                            </td>
                        </tr>
                    <?php endif; endforeach; ?>
                </tbody>
            </table>
            <div class="text-end">
                <h4>Total: $<?php echo number_format($total, 2); ?></h4>
                <a href="#" class="btn btn-success btn-lg mt-3">Checkout Now</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>