<?php
$con=mysqli_connect("localhost","root","","bridal") or die('DATABASE connection failed');
if(isset($_GET['delete'])){
    $delete_id=$_GET['delete'];
    $delete_query="delete from `services` where service_id=$delete_id";
    $result=mysqli_query($con,$delete_query);
    if($result){
        echo "<script>alert('Product data deleted Successfully')</script>";
        echo "<script>window.open('index.php','_self')</script>";
    }
}


?>
<!DOCTYPE html>
<html>
<head>
  <title>Records Display</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f2f2f2;
    }

    .container {
      max-width: 800px;
      margin: 0 auto;
      padding: 20px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
      background-color: #fff;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.3);
    }

    table thead {
      background-color: #f5f5f5;
    }

    table th, table td {
      padding: 10px;
      text-align: left;
    }

    table tr:nth-child(even) {
      background-color: #f2f2f2;
    }

    table tr:hover {
      background-color: #e0e0e0;
    }

    img {
      max-width: 100px;
      max-height: 100px;
    }

    .btn {
      display: inline-block;
      padding: 5px 10px;
      background-color: #4CAF50;
      color: white;
      text-decoration: none;
      border-radius: 3px;
      margin-right: 5px;
    }

    .btn-edit {
      background-color: #2196F3;
    }

    .btn-delete {
      background-color: #F44336;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Records Display</h2>

    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Service Name</th>
          <th>Service Price</th>
          <th>Image</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <!-- PHP code to fetch and display records from the database -->
        <?php
          // Replace with your database connection code
          $con=mysqli_connect("localhost","root","","bridal") or die('DATABASE connection failed');

          // Query to fetch records from the database
          $query = "SELECT * FROM `services`";
          $result = mysqli_query($con, $query);

          // Loop through the records and display them in the table
          while ($row = mysqli_fetch_assoc($result)) {
            $service_image=$row['service_image'];
            echo "<tr>";
            echo "<td>".$row['service_id']."</td>";
            echo "<td>".$row['service_name']."</td>";
            echo "<td>".$row['service_price']."</td>";
            echo "<td><img src='../service_images/$service_image'  alt='Image'></td>";
            echo "<td>";
            echo "<a href='delete.php?id=".$row['service_id']."' class='btn btn-delete'>Delete</a>";
            echo "</td>";
            echo "</tr>";
          }

          // Close the database connection
          mysqli_close($con);
        ?>
      </tbody>
    </table>
  </div>
</body>
</html>
