<?php
@session_start();
include('./functions/function.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<title>Bride Service Catalog</title>
<meta charset="utf-8">
<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="css/slider.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<script src="js/jquery.js"></script>
<script src="js/jquery-migrate-1.1.1.js"></script>
<script src="js/superfish.js"></script>
<script src="js/jquery.equalheights.js"></script>
<script src="js/jquery.easing.1.3.js"></script>
<script src="js/tms-0.4.1.js"></script>
<script>
$(window).load(function () {
    $('.slider')._TMS({
        show: 0,
        pauseOnHover: false,
        prevBu: '.prev',
        nextBu: '.next',
        playBu: false,
        duration: 800,
        preset: 'fade',
        pagination: true, //'.pagination',true,'<ul></ul>'
        pagNums: false,
        slideshow: 8000,
        numStatus: false,
        banners: false,
        waitBannerAnimation: false,
        progressBar: false
    })
});
</script>
<style>
  .grid_12 {
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    header .menu_block {
      margin-right: 30px;
    }

    div h1 {
      margin: 0;
      font-weight: 100px;
      display: flex;
      font-size: 20px;
      padding-top: 20px;
    }

    #logo {
      height: 70px;
      width: 70px;
      margin-right: 500px;
    }

    .login-icon {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background-color: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
    }

    .login-icon i {
      color: #333;
      font-size: 24px;
    }
      .catalog {
      display: grid;
      grid-template-columns: repeat(2, 1); /* Adjust the number of columns as needed */
      grid-template-rows: repeat(2, 2); /* Add grid-template-rows property */
      grid-gap: 20px;
      margin-top: 10px;
    }

        .service {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .service img {
            width: 350px;
            height: 350px;
            object-fit: cover;
            margin-bottom: 10px;
        }

        .service-name {
            font-weight: bold;
            margin: 0;
            text-align:center;
            padding:5px,auto;
        }

        .service-price {
            margin: 5px 0;
            color:black;
            font-weight:bold;
            font-size:20px;
            color:crimson;
        }

        .book-now-btn {
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 8px 16px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
            margin-top: 10px;
            cursor: pointer;
        }
        h3{
          text-align:center;
          color:purple;
          font-size: 20px;
          font-weight:200;
          margin-top:5px;
        }
        p{
          color:black;
          font-size:14px;
          text-align:center;
        }
        body {
    background: radial-gradient(circle, #FFFF00, #FFA500);
}

.footer {
      background-color: purple;
      padding: 20px;
      text-align: center;
      position: absolute;
      bottom: 0;
      width: 100%;
    }

    .social-icons {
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

    </style>

</head>
<body  class="page1">
<header>
    <div class="container_12">
      <div class="grid_12">
        <div>
          <a href="./admin/admin_login.php">
            <img id="logo" src="./images/logo.jpeg" alt="">
          </a>
          <h1>BRIDILICIOUS</h1>
        </div>
        <div class="menu_block">
          <nav>
            <ul class="sf-menu">
              <li class=""><a href="index.php">Home</a></li>
              <li class="with_ul"><a href="about-us.php">About Us</a></li>
              <li><a href="services.php">Services</a></li>
              <!-- <li><a href="your-wishes.php">Your Wishes</a></li> -->
              <li><a href="contact-us.php">Contact Us</a></li> 
              <li class="login-icon"><a href="logout.php"><i class="fas fa-user"></i></a></li>
            </ul>
          </nav>
          <div class="clear"></div>
        </div>
        <div class="clear"></div>
      </div>
    </div>
  </header>
     <div> 
      <?php
      get_services();
      echo "<br>";
      ?>
    </div>
    <br><br><br>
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