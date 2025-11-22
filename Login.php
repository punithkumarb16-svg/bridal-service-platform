<?php
$con=mysqli_connect("localhost","root","","bridal") or die('DATABASE connection failed');
@session_start();
if(isset($_POST['login'])){
  $uemail = $_POST['email'];
  $upass = $_POST['password'];

  // Validate the email address
  if(filter_var($uemail, FILTER_VALIDATE_EMAIL)){
    $select = "select * from `create_account` where email='$uemail'";
    $result = mysqli_query($con, $select);
    $row_count = mysqli_num_rows($result);
    $row_data = mysqli_fetch_assoc($result);
    if($row_count > 0 && $upass == $row_data['password']){
      echo "<script>alert('User logged in successfully!!!')</script>";
      echo "<script>window.open('index.php','_self')</script>";
    } else {
      echo "<script>alert('Invalid Credentials!!!')</script>";
    }
  } else {
    echo "<script>alert('Invalid email format!!!')</script>";
  }
}

?>

<!DOCTYPE html>
<html>
<head>
  <link rel="stylesheet" href="./css/style.css">
  <title>Login Form</title>
  <style>
    body {
  background-image: url('./images/login_bg3.jpg');
  background-size: cover;
  font-family: Arial, sans-serif;
}

.container {
  background-color: rgba(255, 255, 255, 0.8);
  border-radius: 5px;
  padding: 20px;
  width: 500px;
  margin: 0 auto;
  margin-top: 200px;
  box-shadow: 0 2px 5px rgba(0, 0, 0, 0.3);
  text-align: center;
}

.container h2 {
  margin-bottom: 20px;
}

.form-group {
  text-align: left;
  margin-bottom: 15px;
}

label {
  font-weight: bold;
}

input[type="email"],
input[type="password"] {
  width: 100%;
  padding: 10px;
  border-radius: 3px;
  border: 1px solid #ccc;
  box-sizing: border-box;
}

input[type="submit"] {
  background-color: #4CAF50;
  color: white;
  border: none;
  padding: 10px;
  width: 100%;
  cursor: pointer;
  border-radius: 3px;
  margin-top: 10px;
}

input[type="submit"]:hover {
  background-color: #45a049;
}

.register-link {
  margin-top: 20px;
  color: black;
  font-size: 14px;
}

.register-link a {
  color: red;
  text-decoration: underline;
}

.register-link a:hover {
  color: #ddd;
}

  </style>
</head>
<body>

<header>
  <div class="container_12">
    <div class="grid_12">
      <h1><a href="" style="height: 70px; width: 70px;"><img src="./images/logo.jpeg" alt=""></a></h1>
      <h1 style="color:white;font-size:50px;margin-left:300px;margin-top:20px;">Bridilicious</h1>
      <div class="menu_block">
        <nav>
          <ul class="sf-menu">
          <li class="current"><a href="Login.php">User</a></li>
          <li class="current"><a href="admin/admin_login.php">admin</a></li>
        </ul>
        <nav>
    </div>
   </div>
  </div>
</header>

  <div class="container">
    <h2>Login</h2>
    <form action="" method="post">
      <div class="form-group">
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required autocomplete="off">
      </div>
      <div class="form-group">
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>
      </div>
      <div class="form-group">
        <input type="submit"name="login" value="Login">
      </div>
    </form>
    <div class="register-link">
      Don't have an account? <a href="user_registration.php">Register</a>
    </div>
  </div>
</body>
</html>
