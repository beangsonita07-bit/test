<?php
session_start();
// Replace 'password123' with your actual secure password
if (isset($_POST['login'])) {
    if ($_POST['password'] === 'password123') {
        $_SESSION['admin_logged_in'] = true;
        header("Location: index.php");
        exit();
    } else {
        $error = "Invalid password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light">
    <div class="container d-flex justify-content-center align-items-center vh-100">
        <div class="card p-4 shadow-sm" style="width: 300px;">
            <h4 class="text-center">Admin Login</h4>
            <?php if(isset($error)) echo "<p class='text-danger text-center'>$error</p>"; ?>
            <form method="POST">
                <input type="password" name="password" class="form-control mb-3" placeholder="Enter Password" required>
                <button type="submit" name="login" class="btn btn-dark w-100">Login</button>
            </form>
        </div>
    </div>
</body>
</html>