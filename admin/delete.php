<?php
if(isset($_GET['id'])) {
    // Get the service ID from the URL
    $service_id_to_delete = $_GET['id'];

    // Database connection
    $con = mysqli_connect("localhost","root","","bridal") or die('DATABASE connection failed');

    // Delete the service from the database
    $delete_query = "DELETE FROM services WHERE service_id = $service_id_to_delete";
    $result = mysqli_query($con, $delete_query);

    if($result) {
        // If the deletion is successful, redirect back to the view service page
        echo "<script>alert('Service deleted Successfully')</script>";
        echo "<script>window.open('view_services.php','_self')</script>";
    } else {
        // If there is an error with the deletion, display an error message
        echo "<script>alert('Error: Unable to delete service')</script>";
        echo "<script>window.open('view_services.php','_self')</script>";
    }

    // Close the database connection
    mysqli_close($con);
} else {
    // If the service ID is not provided in the URL, redirect back to the view service page
    echo "<script>window.open('view_services.php','_self')</script>";
}
?>
