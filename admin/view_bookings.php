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
          <th>Customer Name</th>
          <th>Customer Email</th>
          <th>Customer Mobile No</th>
          <th>Service Opted</th>
          <th>Check-In</th>
        </tr>
      </thead>
      <tbody>
        <!-- PHP code to fetch and display records from the database -->
        <?php
          // Replace with your database connection code
          $con=mysqli_connect("localhost","root","","bridal") or die('DATABASE connection failed');

          // Query to fetch records from the database
          $query = "SELECT * FROM `booking`";
          $result = mysqli_query($con, $query);

          // Loop through the records and display them in the table
          while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>".$row['booking_id']."</td>";
            echo "<td>".$row['cus_name']."</td>";
            echo "<td>".$row['cus_email']."</td>";
            echo "<td>".$row['cus_phno']."</td>";
            echo "<td>".$row['service']."</td>";
            echo "<td>".$row['date']."</td>";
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
