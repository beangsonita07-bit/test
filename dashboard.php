<?php
// Fetch counts
$total_products = $conn->query("SELECT COUNT(*) as total FROM products")->fetch_assoc()['total'] ?? 0;
$total_categories = $conn->query("SELECT COUNT(*) as total FROM categories")->fetch_assoc()['total'] ?? 0;
$recent_products = $conn->query("SELECT * FROM products ORDER BY id DESC LIMIT 5");
?>

<div class="container-fluid px-4 py-4">
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card p-3 border-0 shadow-sm bg-primary text-white">
                <h6>Total Products</h6>
                <h3><?php echo $total_products; ?></h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 border-0 shadow-sm bg-success text-white">
                <h6>Categories</h6>
                <h3><?php echo $total_categories; ?></h3>
            </div>
        </div>
    </div>

    <div class="card border shadow-sm p-4" style="border-radius: 12px;">
        <h5 class="mb-4">Recent Models Added</h5>
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Product Title</th>
                    <th>Price</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($recent_products && $recent_products->num_rows > 0): 
                    while($prod = $recent_products->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($prod['title']); ?></td>
                            <td>$<?php echo number_format($prod['price'], 2); ?></td>
                        </tr>
                    <?php endwhile; 
                else: ?>
                    <tr><td colspan="2">No products found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>