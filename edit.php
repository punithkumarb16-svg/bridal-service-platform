
<?php
// Database connection
$con = mysqli_connect("localhost", "root", "", "bridal") or die('DATABASE connection failed');

// Check if service_id is provided in the URL
if (isset($_GET['edit'])) {
    $edit_id = $_GET['edit'];

    // Fetch service details from the database
    $fetch_service = "SELECT * FROM services WHERE service_id = $edit_id";
    $fetch_result = mysqli_query($con, $fetch_service);

    if (mysqli_num_rows($fetch_result) > 0) {
        $row = mysqli_fetch_assoc($fetch_result);
        $service_name = $row['service_name'];
        $serv_des = $row['service_description'];
        $serv_img = $row['service_image'];
        $service_price = $row['service_price'];
    } else {
        // Redirect to some error page or handle the case when service_id doesn't exist
        echo "<script>alert('Service not found.')</script>";
        exit;
    }
}

// Check if the form is submitted for service update
if (isset($_POST['edit_service'])) {
    $serv_name = $_POST['service_name'];
    $serv_des = $_POST['package_description'];
    $serv_image = $_FILES['service_image']['name'];
    $tmp_image = $_FILES['service_image']['tmp_name'];
    $serv_price = $_POST['service_price'];

    // Validate and sanitize user input
    $serv_name = mysqli_real_escape_string($con, trim($serv_name));
    $serv_des = mysqli_real_escape_string($con, trim($serv_des));
    $serv_price = mysqli_real_escape_string($con, trim($serv_price));

    // Move the uploaded image to the appropriate folder
    move_uploaded_file($tmp_image, "./service_images/$serv_image");

    // Update the service details in the database
    $update_query = "UPDATE services SET service_name='$serv_name', service_description='$serv_des', service_image='$serv_image', service_price='$serv_price', date=NOW() WHERE service_id=$edit_id";
    $result_query = mysqli_query($con, $update_query);

    if ($result_query) {
        echo "<script>alert('Service data updated successfully.')</script>";
        echo "<script>window.open('./admin/admin_dashboard.php','_self')</script>";
    } else {
        echo "<script>alert('Error: Unable to update service data.')</script>";
    }
}

// Close database connection
mysqli_close($con);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update services</title>
    <style>
        /* Your CSS styles here */
    </style>
</head>
<body>
    <div class="container">
        <h1>Insert services</h1>
        <!-- Your form here -->
        <form action="" method="post" enctype="multipart/form-data">
    <div class="form-group">
        <label for="service_name">Service Name</label>
        <input type="text" name="service_name" id="service_name" value="<?php echo isset($service_name) ? $service_name : ''; ?>" placeholder="Enter service name" autocomplete="off" required="required">
    </div>

    <div class="form-group">
        <label for="package_description" class="form-label">Service Description</label>
        <textarea name="package_description" id="package_description" cols="30" rows="10"><?php echo isset($serv_des) ? $serv_des : ''; ?></textarea>
    </div>

    <div class="form-group">
        <label for="service_image">Service Image</label>
        <input type="file" name="service_image" id="service_image" required="required">
    </div>

    <div class="form-group">
        <label for="service_price" class="form-label">Service Price</label>
        <input type="text" name="service_price" id="service_price" value="<?php echo  $serv_price ; ?>" class="form-control" placeholder="Enter service price" required="required">
    </div>

    <div class="form-group">
        <input type="submit" name="edit_service" value="Update Service">
    </div>
</form>

    </div>
</body>
</html>


