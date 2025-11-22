<?php
session_start();

// Define the valid admin credentials
$validAdminName = "admin";
$validPassword = "admin@123";

// Check if the form is submitted
if (isset($_POST['submit'])) {
    $adminName = $_POST['admin_name'];
    $password = $_POST['password'];

    // Validate the admin credentials
    if ($adminName === $validAdminName && $password === $validPassword) {
        $_SESSION['admin'] = true; // Set admin session
        header("Location: admin_dashboard.php"); // Redirect to the admin dashboard
        exit();
    } else {
        $errorMessage = "Invalid credentials. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        body{
            background: radial-gradient(circle, #9b59b6, #3f51b5);
        }
    </style>
</head>
<body>
<header>
  <div class="container_12">
    <div class="grid_12">
      <h1><a href="" style="height: 70px; width: 70px;"><img src="../images/logo.jpeg" alt=""></a></h1>
      <div class="menu_block">
        <nav>
          <ul class="sf-menu">
          <li class="current"><a href="../Login.php">User</a></li>
          <li class="current"><a href="admin_login.php">admin</a></li>
        </ul>
        <nav>
    </div>
   </div>
  </div>
</header>
    <div class="container">
        <h2>Admin Login</h2>
        <?php if (isset($errorMessage)) { ?>
            <p class="error"><?php echo $errorMessage; ?></p>
        <?php } ?>
        <form method="POST" action="">
            <div class="form-group">
                <label for="admin_name">Admin Name:</label>
                <input type="text" id="admin_name" name="admin_name" required>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
            </div>
            <input type="submit" name="submit" value="Login">
        </form>
    </div>
</body>
</html>
