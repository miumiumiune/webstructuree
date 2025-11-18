<!DOCTYPE html>
<html>

<head>
  <!-- Basic -->
  <?php
    include("indexhead.php");
  ?>
</head>

<body class="sub_page">
<?php
    include("head.php");
  ?>
    <!-- end header section -->
    <!-- slider section -->
    
    <?php
      include("head-banner.php")
    ?>
  </div>

  <!-- nav section -->

  <?php
    include("nav.php");
  ?>

  <!-- end nav section -->


  <!-- contact section -->
  <section class="contact_section layout_padding">
    <div class="container-fluid">
      <div class="row">
        <div class="offset-lg-2 col-md-10 offset-md-1">
          <div class="heading_container">
            <hr>
            <h2>
              Request A call back
            </h2>
          </div>
        </div>
      </div>

      <div class="layout_padding2-top">
        <div class="row">
          <div class="col-lg-4 offset-lg-2 col-md-5 offset-md-1">
          <form method="post" action="../../controller/controller.php">
              <div class="contact_form-container">
                <div>
                  <div>
                    <input type="text" placeholder="Username" name="username"/>
                  </div>
                  <div>
                    <input type="password" placeholder="Password" name="password" />
                  </div>
                  <div>
                    <button type="submit" name="submit_login">
                      Send
                    </button>
                  </div>
                  <div style="margin-top: 15px; text-align: center;">
        <span>Don't have an account? </span>
        <a href="register.php">Sign up here</a>
      </div>
                </div>
              </div>
            </form>
          </div>
          <div class="col-md-6 px-0">
          <a href="">
            <img src="images/banner/7.png" alt="" style="border: 2px solid #000; border-radius: 15px;width: 150%; max-width: 700px; height: auto;">
          </a>
        </div>

        </div>
      </div>
    </div>
  </section>

  
  <!-- end contact section -->


  <!-- info section -->

  <section class="info_section layout_padding">
    <div class="container">
      <div class="info_logo">
        <h2>
          Modern Furniture
        </h2>
      </div>
      <div class="info_contact">
        <div class="row">
          <div class="col-md-4">
            <a href="">
              <img src="images/location.png" alt="">
              <span>
              110 Hoàn Kiếm, Ba Đình, Hà Nội
              </span>
            </a>
          </div>
          <div class="col-md-4">
            <a href="">
              <img src="images/call.png" alt="">
              <span>
                Call : +012334567890
              </span>
            </a>
          </div>
          <div class="col-md-4">
            <a href="">
              <img src="images/mail.png" alt="">
              <span>
                Furniture@gmail.com
              </span>
            </a>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-md-8 col-lg-9">
          <div class="info_form">
            <form action="">
              <input type="text" placeholder="Enter your email">
              <button>
                subscribe
              </button>
            </form>
          </div>
        </div>
        <div class="col-md-4 col-lg-3">
          <div class="info_social">
            <div>
              <a href="">
                <img src="images/facebook-logo-button.png" alt="">
              </a>
            </div>
            <div>
              <a href="">
                <img src="images/twitter-logo-button.png" alt="">
              </a>
            </div>
            <div>
              <a href="">
                <img src="images/linkedin.png" alt="">
              </a>
            </div>
            <div>
              <a href="">
                <img src="images/instagram.png" alt="">
              </a>
            </div>
          </div>
        </div>
      </div>

    </div>
  </section>

  <!-- end info section -->


  <!-- footer section -->
  <?php
    include("footer.php");
  ?>
  <!-- footer section -->


  <script type="text/javascript" src="js/jquery-3.4.1.min.js"></script>
  <?php
    include("script.php");
  ?>

</body>

</html>