<?php
@session_start();
$con = mysqli_connect("localhost", "root", "", "bridal") or die('DATABASE connection failed');

if (isset($_POST['insert_service'])) {
    $service_name = $_POST['service_name'];
    $service_description = $_POST['package_description'];
    $service_price = $_POST['service_price'];

    // Accessing images
    $service_image = $_FILES['service_image']['name'];
    // Accessing image tmp name
    $temp_image = $_FILES['service_image']['tmp_name'];

    // Validation
    if ($service_name == '' || $service_description == '' || $service_price == '' || $service_image == '') {
        echo "<script>alert('Please fill all the fields')</script>";
    } elseif (!preg_match("/^[a-zA-Z\s]+$/", $service_name)) {
        echo "<script>alert('Invalid service name format. Please use letters only.')</script>";
    } elseif (!is_numeric($service_price)) {
        echo "<script>alert('Invalid price format. Please enter a valid number.')</script>";
    } else {
        // Moving the image into a new folder
        move_uploaded_file($temp_image, "./service_images/$service_image");

        // Inserting services
        $insert_services = "INSERT INTO `services` (service_name, service_description, service_image, service_price, date) VALUES ('$service_name','$service_description','$service_image','$service_price', NOW())";
        $result_query = mysqli_query($con, $insert_services);
        if ($result_query) {
            echo "<script>alert('Service inserted successfully')</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insert services</title>
    <style>
        .container {
            max-width: 400px;
            margin: 0 auto;
            padding: 20px;
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
        }

        input[type="text"],
        input[type="file"] {
            width: 100%;
            padding: 8px;
            border-radius: 4px;
            border: 1px solid #ccc;
        }

        input[type="submit"] {
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 8px 16px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
            cursor: pointer;
        }
    </style>
</head>
<body>
<div class="container">    
        <h1 >Insert services</h1>
        <!-- enctype="multipart/form.data" this code will allow us to insert images into the form -->
        <form action="" method="post" enctype="multipart/form-data">
            
            <div class="form-group">
                <label for="service_name">Service Name</label>
                <input type="text" name="service_name" id="service_name"  placeholder="Enter service name" autocomplete="off" required="required">
            </div>
            
           
            <div class="form-group">
            <label for="package_description" class="form-label">Service Description</label>
                <textarea name="package_description" id="package_description" cols="30" rows="10"></textarea>
            </div>

        
             <div class="form-group">
                <label for="service_image" >Service Image</label>
                <input type="file" name="service_image" id="service_image"  required="required">
            </div>

             
             <div class="form-group">
                <label for="service_price" class="form-label">service Price</label>
                <input type="text" name="service_price" id="service_price" class="form-control" placeholder="Enter service price" required="required">
            </div>
           
             
            <div class="form-group">
                <input type="submit" name="insert_service"  value="Insert Service">
               
            </div>
        </form>
    </div>
</body>
</body>
</html>

