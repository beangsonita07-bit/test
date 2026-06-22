<?php 
include_once 'db.php'; 

// 1. Get Category Filter from URL
$cat_filter = isset($_GET['cat']) ? intval($_GET['cat']) : null;
$search = isset($_GET['q']) ? $conn->real_escape_string($_GET['q']) : null;

// 2. Build Query
$query = "SELECT * FROM products";
if ($cat_filter) {
    $query .= " WHERE category_id = $cat_filter";
} elseif ($search) {
    $query .= " WHERE title LIKE '%$search%'";
}
$query .= " ORDER BY id DESC";
$products = $conn->query($query);
?>

<div class="container py-5">
    <h2 class="text-center mb-4" style="font-family: serif;">Our Smartphone Collection</h2>
    
    <div class="row mb-5 justify-content-center">
        <div class="col-md-8 text-center">
            <a href="index.php?page=store" class="btn btn-sm btn-outline-dark m-1">All</a>
            <?php 
            $cats = $conn->query("SELECT * FROM categories");
            while($c = $cats->fetch_assoc()): ?>
                <a href="index.php?page=store&cat=<?php echo $c['id']; ?>" class="btn btn-sm btn-outline-dark m-1">
                    <?php echo htmlspecialchars($c['name']); ?>
                </a>
            <?php endwhile; ?>
        </div>
    </div>

    <div class="row row-cols-1 row-cols-md-3 g-4">
        <?php if($products && $products->num_rows > 0): while($row = $products->fetch_assoc()): ?>
        <div class="col">
            <div class="card h-100 border-0 shadow-sm" style="border-radius: 12px; overflow: hidden;">
                <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>" class="card-img-top" alt="Product" style="height: 200px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="card-title"><?php echo htmlspecialchars($row['title']); ?></h5>
                    <p class="text-muted small">
                        <?php echo !empty($row['description']) ? substr(htmlspecialchars($row['description']), 0, 80) . '...' : 'No description available.'; ?>
                    </p>
                    <h6 class="text-primary">$<?php echo number_format($row['price'], 2); ?></h6>
                </div>
                <div class="card-footer bg-transparent border-0 pb-3">
                    <a href="details.php?id=<?php echo $row['id']; ?>" class="btn btn-dark w-100 shadow-sm">View Details</a>
                </div>
            </div>
        </div>
        <?php endwhile; else: ?>
            <div class="col-12 text-center py-5">
                <p class="text-muted">No products found.</p>
            </div>
        <?php endif; ?>
    </div>
</div>