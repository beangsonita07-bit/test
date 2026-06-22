<?php 
// 1. Handle Publishing Logic
if(isset($_POST['publish']) && !empty($_FILES['image']['name'])) {
    $title = $conn->real_escape_string($_POST['title']);
    $price = floatval($_POST['price']);
    $cat_id = intval($_POST['category_id']); 
    $imageName = time() . "_" . basename($_FILES['image']['name']);
    
    if(move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . $imageName)) {
        $stmt = $conn->prepare("INSERT INTO products (title, price, image, category_id) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sdsi", $title, $price, $imageName, $cat_id);
        $stmt->execute();
        $stmt->close();
        header("Location: index.php?page=post");
        exit();
    }
}

// 2. Fetch products joined with categories
$result = $conn->query("
    SELECT products.*, categories.name AS cat_name 
    FROM products 
    LEFT JOIN categories ON products.category_id = categories.id 
    ORDER BY products.id DESC
");
?>

<div class="row">
    <div class="col-md-4">
        <div class="card p-4 mb-4 shadow-sm">
            <h5 class="mb-3">Publish New Product</h5>
            <form method="POST" enctype="multipart/form-data">
                <div class="mb-2"><input type="text" name="title" class="form-control" placeholder="Product Name" required></div>
                <div class="mb-2"><input type="number" step="0.01" name="price" class="form-control" placeholder="Price" required></div>
                <div class="mb-2">
                    <select name="category_id" class="form-control" required>
                        <option value="">Select Category</option>
                        <?php
                        $cats = $conn->query("SELECT id, name FROM categories");
                        while($cat = $cats->fetch_assoc()) echo "<option value='".$cat['id']."'>".htmlspecialchars($cat['name'])."</option>";
                        ?>
                    </select>
                </div>
                <div class="mb-3"><input type="file" name="image" class="form-control" accept="image/*" required></div>
                <button type="submit" name="publish" class="btn btn-dark w-100">Publish Product</button>
            </form>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card p-4 shadow-sm">
            <h5>Product Management</h5>
            <div class="table-responsive">
                <table class="table table-hover mt-3">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Title</th>
                            <th>Price</th>
                            <th>Category</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if($result->num_rows > 0): while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><img src="uploads/<?php echo htmlspecialchars($row['image']); ?>" width="50" class="rounded"></td>
                            <td><?php echo htmlspecialchars($row['title']); ?></td>
                            <td>$<?php echo number_format($row['price'], 2); ?></td>
                            <td><?php echo htmlspecialchars($row['cat_name'] ?? 'Uncategorized'); ?></td>
                            <td>
                                <a href="index.php?page=edit&id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                                <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this?')">Delete</a>
                            </td>
                        </tr>
                        <?php endwhile; else: ?>
                        <tr><td colspan="5" class="text-center">No products found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>