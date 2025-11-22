<?php
$con=mysqli_connect("localhost","root","","bridal") or die('DATABASE connection failed');

if(isset($_GET['service_name']) && isset($_GET['service_price']) && isset($_GET['cus_name'])){
  $service_name = $_GET['service_name'];
  $service_price = $_GET['service_price'];
  $cus_name = $_GET['cus_name'];
}

// Generate random invoice number
$invoice_number = mt_rand(100000, 999999);

if(isset($_POST['payment'])){
  $invoice=$_POST['invoice'];
  $cus_name=$_POST['cus_name'];
  $service=$_POST['service_name'];
  $price = $_POST['service_price'];
  $mode=$_POST['payment_method'];

  $insert="insert into `payments` (invoice_no,cus_name,service,total_amount,mode) values ($invoice,'$cus_name','$service',$price,'$mode')";
  
  $result=mysqli_query($con,$insert);
  if($result){
    echo "<script>alert('Payment done successfully!!!')</script>";
    echo "<script>window.open('index.php','_self')</script>";
  }

}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Payment Page</title>
  <style>
    body {
      background-color: #f2f2f2;
      font-family: Arial, sans-serif;
      color: #333;
    }

    .container {
      max-width: 600px;
      margin: 0 auto;
      padding: 20px;
      text-align: center;
    }

    h2 {
      margin-bottom: 20px;
    }

    label {
      display: block;
      font-weight: bold;
      margin-bottom: 5px;
    }
    input[type="text"]{
      width: 100%;
      padding: 10px;
      border-radius: 3px;
      border: none;
      background-color: rgba(255, 255, 255, 0.8);
      color: #333;
      margin-top: 5px;
      box-sizing: border-box;
    }

    input[type="radio"] {
      margin: 0 5px;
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
    <h2>Payment Page</h2>
    <form action="" method="POST">
      <div class="form-group">
      <label for="invoice">Invoice Number:</label>
        <input type="text" id="invoice" name="invoice" value="<?php echo $invoice_number; ?>" readonly required>
      </div>
      <div class="form-group">
        <label for="cus_name">Customer Name:</label>
        <input type="text" id="cus_name" name="cus_name" value="<?php echo $cus_name; ?>" required>
      </div>
      <div class="form-group">
        <label for="service_name">Service:</label>
        <input type="text" id="service_name" name="service_name" value="<?php echo $service_name; ?>" required>
      </div>
      <div class="form-group">
        <label for="service_price">Price:</label>
        <input type="text" name="service_price" value="<?php echo $service_price; ?>">
  </div>
      <div class="form-group">
        <label>Payment Method:</label>
        <input type="radio" id="method1" name="payment_method" value=" Card" required>
        <label for="method1"> Card</label>
        <input type="radio" id="method2" name="payment_method" value="Cash" required>
        <label for="method2">Cash</label>
      </div>
      <input type="submit" name="payment" value="Make Payment">
    </form>
  </div>
</body>
</html>
