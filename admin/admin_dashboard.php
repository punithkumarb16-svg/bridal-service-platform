<?php
session_start();

// Check if the admin session is not set
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php"); // Redirect to the admin login page
    exit();
}

// Logout functionality
if (isset($_POST['logout'])) {
  // Destroy session and redirect to admin login page
  session_destroy();
  header("Location: admin_login.php");
  exit();
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="styles.css">
  <style>
    /* Additional CSS styling for the content sections */
    .content-section {
      display: none;
    }
  </style>
  <script>
    // JavaScript code to handle navigation and content display
    document.addEventListener("DOMContentLoaded", function() {
      var navLinks = document.querySelectorAll("nav ul li a");
      var contentSections = document.querySelectorAll(".content-section");

      // Function to show the selected content section and hide others
      function showContentSection(sectionId) {
        contentSections.forEach(function(section) {
          if (section.id === sectionId) {
            section.style.display = "block";
          } else {
            section.style.display = "none";
          }
        });
      }

      // Add click event listeners to the navigation links
      navLinks.forEach(function(link) {
        link.addEventListener("click", function(event) {
          event.preventDefault();
          var sectionId = this.getAttribute("href").slice(1);
          showContentSection(sectionId);
        });
      });
    });
  </script>
</head>
<body>
  <header>
    <h1>Admin Dashboard</h1>
  </header>
  
  <nav>
    <ul>
      <li><a href="#insert-service">Insert Service</a></li>
      <li><a href="#display-services">Display Services</a></li>
      <li><a href="#view-users">View Users</a></li>
      <li><a href="#view-payments">View Payments</a></li>
      <li><a href="#view-bookings">View Bookings</a></li>
      <li><a href="#view-messages">View Messages</a></li>
      <li><a href="#logout">Logout</a></li>
    </ul>
  </nav>
  
  <main>
    <section id="insert-service" class="content-section">
      <!-- Content for "Insert Service" section goes here -->
      <h2>Insert Service</h2>
      <?php include('insert_service.php'); ?>
    </section>
    
    <section id="display-services" class="content-section">
      <!-- Content for "Display Services" section goes here -->
      <h2>Display Services</h2>
      <?php include('view_services.php'); ?>
    </section>
    
    <section id="view-users" class="content-section">
      <!-- Content for "View Users" section goes here -->
      <h2>View Users</h2>
      <?php include('view_users.php'); ?>
    </section>
    
    <section id="view-payments" class="content-section">
      <h2>View Payments</h2>
      <?php include('view_payments.php'); ?>
    </section>
    <section id="view-bookings" class="content-section">
      <h2>View Bookings</h2>
      <?php include('view_bookings.php'); ?>
    </section>
    <section id="view-messages" class="content-section">
      <h2>View Messages</h2>
      <?php include('view_messages.php'); ?>
    </section>
    <section id="logout" class="content-section">
    <!-- Logout form -->
      <form method="POST" action="">
        <input type="submit" name="logout" value="Logout">
      </form>
    </section>
  </main>
  
  <footer>
    <p>&copy; 2023 Your Company. All rights reserved.</p>
  </footer>
</body>
</html>
