<?php
$con=mysqli_connect("localhost","root","","bridal") or die('DATABASE connection failed');
function get_services(){
    global $con;
    $select="select * from `services`";
    $result=mysqli_query($con,$select);
    while($row=mysqli_fetch_assoc($result)){
        $service_id=$row['service_id'];
        $service_name=$row['service_name'];
        $service_description=$row['service_description'];
        $service_image=$row['service_image'];
        $service_price=$row['service_price'];
        echo "<div class='catalog'>
        <div class='service'>
          <img src='./service_images/$service_image' alt='Bride Service 1'>
          <h3 class='service-name' name='name'>$service_name</h3>
          <p class='service-name'>$service_description</p>
          <p class='service-price'>$service_price /-</p>
          <a href='booking_process.php?service_no=$service_id' class='book-now-btn'>Book Now</a>
          <br><br>
      </div>";
    }
}


function get_services_package(){
    global $con;
    $select="select * from `services` ";
    $result=mysqli_query($con,$select);
    while($row=mysqli_fetch_assoc($result)){
        $service_id=$row['service_id'];
        $service_name=$row['service_name'];
        $service_image=$row['service_image'];
        $service_price=$row['service_price'];
        $service_package=$row['package_description'];
        echo "<div class='container'>
        <h1>$service_name</h1>
        <img class='product-image' src='./service_images/$service_image' alt='Mehendi Ceremony Package'>
        <div class='key-features'>
            <h2>Key Features:</h2>
            <ul>
                <li>$service_package</li>
            </ul>
        </div>
        <div class='price'>
            Price: $service_price
        </div>
        <a href='booking_process.php' class='btn'>Book Now</a>
    </div>

";
    }
}


?>