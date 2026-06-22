<?php
// Handle Category Saving
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_category'])) {
    if (!empty($_POST['category_name'])) {
        $cat_name = $conn->real_escape_string($_POST['category_name']);
        $conn->query("INSERT INTO categories (name) VALUES ('$cat_name')");
        // Redirect to clear POST data and refresh the list
        echo "<script>window.location.href='index.php?page=category';</script>";
        exit;
    }
}

// Fetch list
$categories_list = $conn->query("SELECT * FROM categories ORDER BY id DESC");
?>

<div class="row g-4" style="font-family: 'Inter', sans-serif;">
    <div class="col-md-4">
        <div class="card bg-white border shadow-sm p-4" style="border-radius: 12px;">
            <h5 class="fw-normal text-dark mb-1" style="font-family: serif;">Add Brand Ecosystem</h5>
            <p class="text-muted small mb-4">Create a new category classification.</p>
            
            <form action="index.php?page=category" method="POST">
                <div class="mb-3">
                    <label class="text-uppercase text-muted fw-semibold mb-2" style="font-size: 0.7rem;">Ecosystem Name</label>
                    <input type="text" name="category_name" class="form-control" placeholder="e.g., iOS, Android" required>
                </div>
                <button type="submit" name="save_category" class="btn btn-dark w-100 rounded-pill">Save Category</button>
            </form>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card bg-white border shadow-sm p-4" style="border-radius: 12px;">
            <h5 class="fw-normal text-dark mb-4" style="font-family: serif;">Active Ecosystem Records</h5>
            <table class="table align-middle">
                <thead>
                    <tr class="text-uppercase text-muted small">
                        <th>ID</th>
                        <th>Name</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($categories_list && $categories_list->num_rows > 0): while($row = $categories_list->fetch_assoc()): ?>
                    <tr>
                        <td class="fw-medium">#<?php echo $row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td>
                            <a href="delete_category.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this category?')">Delete</a>
                        </td>
                    </tr>
                    <?php endwhile; else: ?><tr><td colspan="3" class="text-center">No categories yet.</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>