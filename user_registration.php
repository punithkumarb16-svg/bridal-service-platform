<?php
@session_start();
$con = mysqli_connect("localhost", "root", "", "bridal") or die('DATABASE connection failed');

function validateIndianPhoneNumber($number) {
  // Remove any non-digit characters from the number
  $number = preg_replace('/[^0-9]/', '', $number);
  
  // Check if the number is 10 digits long and starts with a valid Indian mobile number prefix
  if (preg_match('/^[6789]\d{9}$/', $number)) {
    return true; // Valid Indian phone number
  } else {
    return false; // Invalid Indian phone number
  }
}

if (isset($_POST['register'])) {
    $uname = $_POST['uname'];
    $uemail = $_POST['email'];
    $upass = $_POST['password'];
    $cnfpass = $_POST['confirm-password'];
    $uaddress = $_POST['address'];
    $ucontact = $_POST['phone'];

    // Validate name
    if (!preg_match("/^[a-zA-Z\s]+$/", $uname)) {
        echo '<script>alert("Invalid name format.")</script>';
    }
    // Validate email
    elseif (!filter_var($uemail, FILTER_VALIDATE_EMAIL)) {
        echo '<script>alert("Invalid email format.")</script>';
    }
    // Validate password length
    elseif (strlen($upass) < 6) {
        echo '<script>alert("Password should be at least 6 characters long.")</script>';
    }
    // Validate password match
    elseif ($upass != $cnfpass) {
        echo '<script>alert("Passwords do not match.")</script>';
    }
    // Validate Indian phone number
    elseif (!validateIndianPhoneNumber($ucontact)) {
        echo '<script>alert("Invalid Indian phone number.")</script>';
    } else {
        $select_query = "select * from `create_account` where name='$uname' or email='$uemail'";
        $result = mysqli_query($con, $select_query);
        $count = mysqli_num_rows($result);

        if ($count > 0) {
            echo "<script>alert('Username and email already exist')</script>";
        } else {
            $insert_query = "insert into `create_account` (name,email,password,mobile,address) values ('$uname','$uemail','$upass','$ucontact','$uaddress')";
            $result_query = mysqli_query($con, $insert_query);

            if ($result_query) {
                echo "<script>alert('User data inserted successfully!!')</script>";
            } else {
                die(mysqli_error($con));
            }
        }
    }
}
?>



<!DOCTYPE html>
<html>
<head>
  <title>User Registration Form</title>
  <style>
   body {
    background-image: url('./images/login_bg2.jpg');
  font-family: Arial, sans-serif;
}

.container {
  background-color: #fff;
  border-radius: 5px;
  padding: 20px;
  width: 500px;
  margin: 0 auto;
  margin-top: 100px;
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

input[type="text"],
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


  </style>
</head>
<body>
  <div class="container">
    <h2>User Registration</h2>
    <form action="" method="post">
      <div class="form-group">
        <label for="name">Username:</label>
        <input type="text" id="name" name="uname" required autocomplete="off">
      </div>
      <div class="form-group">
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required autocomplete="off">
      </div>
      <div class="form-group">
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>
      </div>
      <div class="form-group">
        <label for="confirm-password">Confirm Password:</label>
        <input type="password" id="confirm-password" name="confirm-password" required>
      </div>
      <div class="form-group">
        <label for="confirm-password">Phone No:</label>
        <input type="text" id="phone" name="phone" required autocomplete="off">
      </div>
      <div class="form-group">
        <label for="address">Address:</label>
        <input type="text" id="address" name="address" required autocomplete="off">
      </div>
      <div class="form-group">
        <input type="submit" name="register" value="Register">
      </div>
    </form>
  </div>
</body>
</html>
