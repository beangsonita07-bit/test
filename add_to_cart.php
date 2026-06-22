<?php
session_start();

// Check if a product ID was sent in the URL
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // Create the cart session array if it doesn't exist
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    // Add product ID to the cart if it's not already there
    if (!in_array($id, $_SESSION['cart'])) {
        $_SESSION['cart'][] = $id;
    }
}

// Send the user back to the store page
header("Location: index.php?page=store");
exit();
?>