<?php 
include 'db.php';

if(isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // 1. Get the image filename first so we can delete the actual file
    $res = $conn->query("SELECT image FROM products WHERE id = $id");
    if ($res && $res->num_rows > 0) {
        $row = $res->fetch_assoc();
        $imagePath = "uploads/" . $row['image'];
        
        // 2. Delete the file from the server if it exists
        if (!empty($row['image']) && file_exists($imagePath)) {
            unlink($imagePath);
        }
    }
    
    // 3. Delete the record from the 'products' table
    $conn->query("DELETE FROM products WHERE id = $id");
}

// Redirect back to the list
header("Location: index.php?page=post");
exit();
?>