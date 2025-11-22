<!DOCTYPE html>
<html>
<head>
  <title>About Us</title>
  <meta charset="utf-8">
  <link rel="stylesheet" href="./css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <style>
    body{
      overflow-x:hidden;
    }
    .footer {
      background-color: purple;
      padding: 20px;
      text-align: center;
      position: relative;
      bottom: 0;
      width: 100%;
      margin-top:100px;
    }

    .social-icons {
      margin-left:350px;
      list-style: none;
      padding: 0;
      margin-top: 10px;
    }

    .social-icons li {
      display: inline-block;
      margin-right: 10px;
    }

    .social-icons a {
      display: inline-block;
      width: 40px;
      height: 40px;
      line-height: 40px;
      border-radius: 50%;
      background-color: #333;
      color: #fff;
      font-size: 18px;
      transition: background-color 0.3s ease;
    }
    .social-icons a i{
      padding-top:5px;
    }
    .social-icons a:hover {
      background-color: #555;
    }

    .rights {
      margin-top: 10px;
      color: white;
      font-size:20px;
    }
    body {
      font-family: Arial, sans-serif;
      background: linear-gradient(135deg, #FF70A6, #FF9770);
    }
    
    h1 {
      color: #333;
    }

    p {
      color: white;
      font-size: 20px;
      font-family: cursive;
      margin-left: 10px;
  
    }
    
    .container {
      max-width: 1200px;
      margin: 0 auto;
    }
    
    .header {
      text-align: center;
      margin-bottom: 30px;
    }
    
    .image {
      float: right;
      width: 35%;
      padding-left: 20px;
    }
    
    img {
      max-width: 100%;
      height: auto;
    }
  </style>
</head>
<body>
<header>
  <div class="container_12">
    <div class="grid_12">
      <h1><a href="index.html" style="height: 70px; width: 70px;"><img src="./images/logo.jpeg" alt=""></a></h1>
      <div class="menu_block">
        <nav>
          <ul class="sf-menu">
            <li class=""><a href="index.php">Home</a></li>
            <li class="with_ul"><a href="about-us.php">About Us</a>
            </li>
            <li><a href="services.php">Services</a></li>
            <li><a href="contact-us.php">Contact Us</a></li>
          </ul>
        </nav>
        <div class="clear"></div>
      </div>
      <div class="clear"></div>
    </div>
  </div>
</header>
  <div class="container">
    <div class="header">
      <h1 style="font-size: 30px; margin-top:15px;">About Us</h1>
    </div>
    <div class="image">
      <img src="./images/about.jpg" alt="Company Logo">
    </div>
    <p>We are looking for a Bridal Stylist to help our clients choose their wedding dresses and create unique looks from head to toe.

      Bridal Stylist responsibilities include taking clients’ measurements, showcasing and recommending wedding gowns and providing personalized advice about wedding looks. To be successful in this role, you should combine your fashion knowledge with a customer service attitude to help our clients prepare themselves for their special day.<br/><br/>
      
      Ultimately, you will boost our store’s reputation as one of the best shops for soon-to-be brides.<br/><br/>

      Recommend bridal gowns based on each customer’s body type and personal taste.<br>
      Inform customers about the range of styles, colors and cuts they can select from.<br>
      Style bridal looks with jewelry, veils, gloves and headpieces.<br>
      Help brides try on dresses and accessories.<br>
      Take measurements and arrange alterations on dresses, as needed.<br>
      </p>
    <br/>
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