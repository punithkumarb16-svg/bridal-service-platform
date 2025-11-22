<?php
session_start();

if (isset($_POST['submit'])) {
    $cname = $_POST['fname'];
    $cmail = $_POST['email'];
    $message = $_POST['message'];
  
    // Validate and sanitize user input
    $cname = trim($cname);
    $cmail = filter_var($cmail, FILTER_VALIDATE_EMAIL);
    $message = trim($message);

    if (empty($cname) || empty($cmail) || empty($message)) {
        echo "<script>alert('Please fill all fields.')</script>";
    } else {
        // Database connection
        $con = mysqli_connect("localhost", "root", "", "bridal") or die('Database connection failed');

        // Prepared statement to prevent SQL injection
        $insert_query = "INSERT INTO message (cname, email, message) VALUES (?, ?, ?)";
        $stmt = mysqli_prepare($con, $insert_query);

        if ($stmt) {
            // Bind parameters and execute
            mysqli_stmt_bind_param($stmt, "sss", $cname, $cmail, $message);
            mysqli_stmt_execute($stmt);

            // Check if the data was inserted successfully
            if (mysqli_stmt_affected_rows($stmt) > 0) {
                echo "<script>alert('Thank you for your valuable Feedback!!!!!')</script>";
            } else {
                echo "<script>alert('Error: Unable to insert data.')</script>";
            }
        } else {
            echo "<script>alert('Error: Database query failed.')</script>";
        }

        // Close statement and connection
        mysqli_stmt_close($stmt);
        mysqli_close($con);
    }
}
?>





<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bridilicious</title>
    <link rel="stylesheet" href="home.css">
</head>
<body>
    <header>
      <div class="header-content flex-design">
      <div class="logo">
            <img src="./images/logo.jpeg" alt="">
        </div>
        <br>
        <ul class="nav-links flex-design">
            <li><a href="index.php">Home</a></li>
            <li><a href="services.php">Services</a></li>
            <li><a href="about-us.php">About Us</a></li>
            <li><a href="contact-us.php">Contact</a></li>
        </ul>
      <div class="text-center">
        <h1>Contact Us</h1>
      </div>
    </header>

    <main>
        <section class="map mt mb">
            <div class="map">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d31117.136035376614!2d77.59469977393765!3d12.866383696095536!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bae6b2e7ed4bbe9%3A0xed91a59cf1b1d5!2sAkshayanagar%2C%20Bengaluru%2C%20Karnataka!5e0!3m2!1sen!2sin!4v1686984441482!5m2!1sen!2sin" width="100%" height="300vh" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </section>
        <section class="form mt mb content">
            <h2 class="mb">Contact Us</h2>
            <form action="" method="post">
                <input type="text" placeholder="First Name" name="fname">
                <input type="text" placeholder="Email" name="email">
                <textarea name="message" rows="10" placeholder="Your Message" ></textarea>
                <input type="submit" class="btn" value="Submit" name="submit">
            </form>
        </section>
    </main>


    <footer>
        <div class="footer-content mt">
            <div class="footer-top">
               <div class="footer-top-container content flex-design">
                <div class="footer-logo">
                    <img src="./images/logo.jpeg" alt="">
                </div>
                <div class="footer-links">
                    <li><a href="index.php">Home</a></li><br>
                    <li><a href="services.php">Services</a></li><br>
                    <li><a href="about-us.php">About Us</a></li><br>
                    <li><a href="contact.php">Contact</a></li><br>
                </div>
                <div class="footer-college">
                    <h3>Bridilicious</h3>
                    <p>Joy of Love......</p>
                </div>
            </div>
               </div>
          
        </div>
                </footer>