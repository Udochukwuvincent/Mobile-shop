<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mobile shopee</title>
        <!-- Bootstrap Cdn -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
   
   <!-- Owl-carousel CDN -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" integrity="sha512-tS3S5qG0BlhnQROyJXvNjeEM4UpMXHrQfTGmbQ1gKmelCxlSEBUaxhRBj/EFTzpbP4RVSrpEikbmdJobCvhE3g==" crossorigin="anonymous" referrerpolicy="no-referrer" />
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css" integrity="sha512-sMXtMNL1zRzolHYKEujM2AqCLUR9F2C4/05cdbxjjLSRvMQIciEPCQZo++nk7go3BtSuK9kfa/s+a4f4i5pLkw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
   
   <!-- Font awesome icons -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

   <!-- Custom CSS file -->
    <link rel="stylesheet" href="style.css">


    <?php
     //Require function php
     require('functions.php');
    ?>


</head>


<body>
    
 <!-- Start #header -->
  <header id="header">
    <div class="strip d-flex justify-content-between px-4 py-1 bg-light">
    <div class=" bg-light" style="white-space: nowrap;">
  <p class="font-rale font-size-12 text-black-50 m-0 d-inline-block animate-scroll">
    Jordan Calderon 430-985 Eleifend St. Duluth Washington 92611 (427) 930-5255
  </p>
</div>      
  <div class="font-rale font-size-14">
            <!-- <a href="#" class="px-3 border-right border-left text-dark text-decoration-none">Login</a> -->
            <a href="cart.php" class="px-3 border-right text-dark text-decoration-none">Wishlist(<?php echo count($product->getData('wishlist'));  ?>)</a>
        </div>
    </div>
    <!-- primary Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark color-second-bg">
        <div class="container-fluid">
          <a class="navbar-brand" href="index.php">Mobile Shopee</a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 m-auto font-rubik">

              <li class="nav-item">
                <a class="nav-link" href="index.php">Home</a>
              </li>

              

              <li class="nav-item dropdown">
                 <a class="nav-link dropdown-toggle" href="#" id="productsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    Products
                  </a>
                  <ul class="dropdown-menu" aria-labelledby="productsDropdown">
                    <li><a class="dropdown-item" href="#new-phones">New Phones</a></li>
                    <li><a class="dropdown-item" href="#top-sale">Top Sales</a></li>
                    <li><a class="dropdown-item" href="#special-price">Special Price</a></li>
                  </ul>
                </li>

              <li class="nav-item">
                <a class="nav-link" href="#blogs">Blog</a>
               </li> 

              <!-- <li class="nav-item">
                <a class="nav-link" href="#">Category</a>
              </li>

              <li class="nav-item">
                <a class="nav-link" href="#">Coming Soon</a>
              </li>  -->

            </ul>
            <form action="#" class="font-size-14 font-rale">
                <a href="cart.php" class="py-2 rounded-pill color-primary-bg">
                    <span class="font-size-16 px-2 text-white">
                        <i class="fas fa-shopping-cart"></i>
                    </span>
                    <span class="px-3 py-2 rounded-pill text-black bg-light"><?php echo count($product->getData('cart'));  ?></span>
                </a>
            </form>
          </div>
        </div>
      </nav>
      <!--!primary Navigation -->
  </header>
  <!-- !Start #header -->


  <!-- Start #main-site -->
    <main id="main-site">