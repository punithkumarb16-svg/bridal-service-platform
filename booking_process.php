<?php
$con=mysqli_connect("localhost","root","","bridal") or die('DATABASE connection failed');
@session_start();

if(isset($_GET['service_no'])){
  $sid=$_GET['service_no'];
  $select="select * from `services` where service_id=$sid";
  $result_query=mysqli_query($con,$select);
  $row_fetch=mysqli_fetch_assoc($result_query);
  $service_package=$row_fetch['service_name'];
  $service_price=$row_fetch['service_price'];
}

if(isset($_POST['submit_booking'])){
    $cus_name=$_POST['name'];
    $cus_email=$_POST['email'];
    $phno=$_POST['phone'];
    $service=$_POST['service_name'];
    $date=$_POST['check-in'];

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
    
    // Usage example:
    if (!validateIndianPhoneNumber($phno)) {
      echo '<script>alert("Invalid Indian phone number.")</script>';
    }
    elseif (!preg_match("/^[a-zA-Z\s]+$/", $cus_name)) {     
      echo '<script>alert("Invalid name format.")</script>';
  }
  elseif (!filter_var($cus_email, FILTER_VALIDATE_EMAIL)) {
    echo '<script>alert("Invalid email format.")</script>';
  }
    else{
    $query=mysqli_query($con,"SELECT * FROM booking WHERE date='$date'")or die('query failed');
    if(mysqli_num_rows($query)>=3){
      echo'<script>alert("No slots are available for the selected date")</script>';
    }else{
      $insert_query="insert into booking (cus_name,cus_email,cus_phno,date,service) values ('$cus_name', '$cus_email', $phno,'$date','$service')";
      $result=mysqli_query($con,$insert_query);
      if($result){
          echo "<script>alert('Booking Confirmed Successfully')</script>";
          echo "<script>window.open('payment.php?service_name=".urlencode($service_package)."&service_price=".urlencode($service_price)."&cus_name=".urlencode($cus_name)."','_self')</script>";
      }
    }}
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Bridal Services Booking Form</title>
  <style>
    body {
      background-image: url('./images/bride-background.jpg');
      background-size: cover;
      font-family: Arial, sans-serif;
      color: #fff;
    }

    .container {
      background-color: rgba(0, 0, 0, 0.6);
      border-radius: 5px;
      padding: 20px;
      width: 800px;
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
    input[type="date"] {
      width: 100%;
      padding: 10px;
      border-radius: 3px;
      border: none;
      background-color: rgba(255, 255, 255, 0.8);
      color: #333;
      margin-top: 5px;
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

    textarea {
      height: 100px;
    }
  </style>
  <script>
    function validatePhoneNumber() {
      var phoneNumber = document.getElementById("phone").value;
      var regex = /^\d{10}$/; // Regular expression for 10-digit phone number

      if (regex.test(phoneNumber)) {
        // Valid phone number
        alert("Phone number is valid!");
      } else {
        // Invalid phone number
        alert("Phone number is invalid! Please enter a 10-digit phone number.");
      }
    }
  </script>
</head>
<body>
  <div class="container">
    <h2>Bridal Services Booking Form</h2>
    <form action="" method="POST">
      <div class="form-group">
        <label for="name">Your Name:</label>
        <input type="text" id="name" name="name" required>
      </div>
      <div class="form-group">
        <label for="email">Email Address:</label>
        <input type="email" id="email" name="email" required>
      </div>
      <div class="form-group">
        <label for="phone">Phone Number:</label>
        <input type="text" id="phone" name="phone" required>
      </div>
      <div class="form-group">
        <label for="service_name">Select Service:</label>
        <select id="service_name" name="service_name" required>
          <option value="<?php echo $service_package; ?>"><?php echo $service_package; ?></option>
        </select>
      </div>
      <div class="form-group">
        <label for="check-in">Date:</label>
        <input type="date" id="check-in" name="check-in" required>
      </div>
      <input type="submit" name="submit_booking" value="Submit Booking">
    </form>
  </div>
  <footer class="footer">
    <div class="container_12">
      <ul class="social-icons">
        <li><a href="#" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
        <li><a href="#" target="_blank"><i class="fab fa-instagram"></i></a></li>
        <li><a href="#" target="_blank"><i class="fab fa-twitter"></i></a></li>
        <li><a href="#" target="_blank"><i class="fab fa-pinterest"></i></a></li>
        <li><a href="#" target="_blank"><i class="fab fa-youtube"></i></a></li>
      </ul>
      <p class="rights">All rights reserved.</p>
    </div>
  </footer>
</body>
</html>
