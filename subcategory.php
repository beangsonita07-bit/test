<?php
// Handle Subcategory Saving
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_subcategory'])) {
    if (!empty($_POST['subcategory_name']) && !empty($_POST['category_id'])) {
        $cat_id = intval($_POST['category_id']);
        $subcat_name = $conn->real_escape_string($_POST['subcategory_name']);
        $conn->query("INSERT INTO subcategories (category_id, name) VALUES ($cat_id, '$subcat_name')");
        
        // Refresh to prevent double-posting
        echo "<script>window.location.href='index.php?page=subcategory';</script>";
        exit;
    }
}

// Fetch lists
$all_cats = $conn->query("SELECT * FROM categories ORDER BY name ASC");
$subcats_list = $conn->query("SELECT s.*, c.name as cat_name FROM subcategories s JOIN categories c ON s.category_id = c.id ORDER BY s.id DESC");
?>

<div class="row g-4" style="font-family: 'Inter', sans-serif;">
    <div class="col-md-4">
        <div class="card bg-white border shadow-sm p-4" style="border-radius: 12px;">
            <h5 class="fw-normal text-dark mb-1" style="font-family: serif;">Add Device Brand</h5>
            <p class="text-muted small mb-4">Link a brand to an operating system.</p>
            
            <form action="index.php?page=subcategory" method="POST">
                <div class="mb-3">
                    <label class="text-uppercase text-muted fw-semibold mb-2" style="font-size: 0.7rem;">Parent Ecosystem</label>
                    <select name="category_id" class="form-select" required>
                        <option value="">-- Choose Ecosystem --</option>
                        <?php while($c = $all_cats->fetch_assoc()): ?>
                            <option value="<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['name']); ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="text-uppercase text-muted fw-semibold mb-2" style="font-size: 0.7rem;">Brand Name</label>
                    <input type="text" name="subcategory_name" class="form-control" placeholder="e.g., iPhone" required>
                </div>
                <button type="submit" name="save_subcategory" class="btn btn-dark w-100 rounded-pill">Save SubCategory</button>
            </form>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card bg-white border shadow-sm p-4" style="border-radius: 12px;">
            <h5 class="fw-normal text-dark mb-4" style="font-family: serif;">Brand Distribution Mapping</h5>
            <table class="table align-middle">
                <thead>
                    <tr class="text-uppercase text-muted small">
                        <th>Brand Name</th>
                        <th>Ecosystem Core</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($subcats_list && $subcats_list->num_rows > 0): while($row = $subcats_list->fetch_assoc()): ?>
                    <tr>
                        <td class="fw-semibold text-dark"><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><span class="badge bg-light text-dark border"><?php echo htmlspecialchars($row['cat_name']); ?></span></td>
                    </tr>
                    <?php endwhile; else: ?><tr><td colspan="2" class="text-center py-3">No brands registered.</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>