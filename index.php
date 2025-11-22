<!DOCTYPE html>
<html lang="en">
<head>
  <title>Bridilicious</title>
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
        pagination: true,
        pagNums: false,
        slideshow: 8000,
        numStatus: false,
        banners: false,
        waitBannerAnimation: false,
        progressBar: false
      })
    });
  </script>
  <!--[if lt IE 9]>
  <script src="js/html5shiv.js"></script>
  <link rel="stylesheet" media="screen" href="css/ie.css">
  <![endif]-->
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
    .grid_12 {
  display: flex;
  justify-content: center;
}

.banners {
  display: flex;
  gap: 20px;
}

.maxheight {
  flex-basis: 33.33%;
  background-color: #f8f8f8;
  padding: 20px;
  border-radius: 5px;
  box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
}

.maxheight h2 {
  font-size: 18px;
  margin-bottom: 10px;
}

.maxheight p {
  font-size: 14px;
  line-height: 1.5;
}


  </style>
</head>

<body class="page1">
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
              <li><a href="contact-us.php">Contact</a></li> 
            </ul>
            
            <li class="login-icon"><a href="logout.php"><i class="fas fa-user"></i></a></li>
          </nav>
          <div class="clear"></div>
        </div>
        <div class="clear"></div>
      </div>
    </div>
  </header>
  <div>
    <img src="./images/bride.jpg" alt="brideimg" style="margin-top:10px;">
  </div>
  <div class="content page1">
    <div class="container_12">
      <div class="grid_10">
        <h2>Welcome to Bridilicious</h2>
        <img src="./images/slide.jpeg" alt="" class="img_inner fleft">
        <div class="extra_wrapper style1" style="font-family: cursive; font-size: 17px;">
          <p>Bridal services refer to a range of specialized services aimed at assisting brides in creating their ideal wedding day look and ensuring a smooth and stress-free experience leading up to their wedding. These services are typically offered by professionals who specialize in bridal beauty and wedding planning.
            <br><br><br>
            Bridal services encompass various aspects, including hair styling, makeup application, dress selection and fitting, and overall bridal styling. The professionals providing these services are often experienced hairstylists, makeup artists, bridal consultants, and wedding planners</p>
        </div>
        <div class="grid_12">
  <div class="banners">
    <div class="maxheight">
      <h2>Hair Styling</h2>
      <p>Bridal hair stylists are skilled in creating exquisite hairstyles that complement the bride's overall look and personal style. They offer consultations to understand the bride's preferences, whether it's an elegant updo, loose curls, braids, or any other desired style. They consider the bride's hair texture, length, and wedding theme to create a stunning hairstyle that lasts throughout the day</p>
    </div>
    <div class="maxheight">
      <h2>Makeup Application</h2>
      <p>Bridal makeup artists specialize in creating flawless and long-lasting makeup looks that enhance the bride's natural beauty. They work closely with the bride to understand her preferred makeup style, whether it's a natural, dewy look or a more glamorous and bold appearance. Bridal makeup artists use high-quality products and techniques to ensure the makeup withstands tears, hugs, and the demands of the wedding day</p>
    </div>
    <div class="maxheight">
      <h2>Bridal Styling</h2>
      <p>Bridal stylists provide comprehensive styling services, focusing on coordinating the bride's entire look. They take into account the dress, accessories, hairstyle, and makeup to create a cohesive and harmonious appearance. Bridal stylists work closely with the bride to understand her vision, offering guidance on jewelry, veils, headpieces, and other accessories that will complement her overall look.</p>
    </div>
  </div>
</div>
</div>
    </div>
  </div>
  <br> 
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

