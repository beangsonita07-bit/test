session_start();
<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}
// ... rest of your index.php code follows
?>
<?php 
include 'db.php'; 
$page = $_GET['page'] ?? 'dashboard'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Flexy Dashboard</title>
</head>
<body>
    <div class="d-flex">
        <div class="bg-dark text-white p-3" style="width: 250px; min-height: 100vh;">
            <h4>Flexy</h4>
            <hr>
            <a href="index.php?page=dashboard" class="nav-link text-white py-2">Dashboard</a>
            <a href="index.php?page=category" class="nav-link text-white py-2">Category</a>
            <a href="index.php?page=post" class="nav-link text-white py-2">Post</a>
        </div>

        <div class="flex-grow-1 p-4">
            <?php
            // Security: Ensure only allowed files can be included
            $allowed_pages = ['dashboard', 'category', 'post', 'test'];
            if (in_array($page, $allowed_pages) && file_exists($page . ".php")) {
                include $page . ".php";
            } else {
                echo "<h2>Page not found.</h2>";
            }
            ?>
        </div>
    </div>
</body>
</html>