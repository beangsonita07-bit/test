<?php
// 1. Fetch current product data
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $result = $conn->query("SELECT * FROM products WHERE id = $id");
    
    if ($result->num_rows > 0) {
        $product = $result->fetch_assoc();
    } else {
        header("Location: index.php?page=post");
        exit();
    }
} else {
    header("Location: index.php?page=post");
    exit();
}

// 2. Process the Update
if (isset($_POST['update'])) {
    $id = intval($_POST['id']);
    $title = $conn->real_escape_string($_POST['title']);
    $price = floatval($_POST['price']);
    
    // Ensure price is not negative
    $price = ($price < 0) ? 0 : $price;

    $conn->query("UPDATE products SET title='$title', price=$price WHERE id=$id");
    
    header("Location: index.php?page=post");
    exit();
}
?>

<div class="card p-4 shadow-sm border-0">
    <h5 class="mb-4">Edit Product</h5>
    <form method="POST" action="index.php?page=edit&id=<?php echo $product['id']; ?>">
        <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
        
        <div class="mb-3">
            <label class="form-label">Product Title</label>
            <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($product['title']); ?>" required>
        </div>
        
        <div class="mb-3">
            <label class="form-label">Price ($)</label>
            <input type="number" step="0.01" name="price" class="form-control" value="<?php echo $product['price']; ?>" required>
        </div>
        
        <button type="submit" name="update" class="btn btn-primary px-4">Update Product</button>
        <a href="index.php?page=post" class="btn btn-light border">Cancel</a>
    </form>
</div>