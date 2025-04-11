<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Pet Mate</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Free HTML Templates" name="keywords">
    <meta content="Free HTML Templates" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
    <link href="css/styleF.css" rel="stylesheet">

    <style>
        .product-scroller {
            display: flex;
            overflow-x: auto;
            scroll-behavior: smooth;
            width: 100%;
        }

        .product-item-container {
            min-width: 33.3333%;
            flex-shrink: 0;
            margin: 0 15px;
        }

        .fixed-size {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        /* Profile container styles */
        #profileContainer {
            display: none;
            position: absolute;
            top: 70px;
            right: 10px;
            width: 250px;
            background-color: #fefefe;
            box-shadow: 0px 0px 10px 0px rgba(0, 0, 0, 0.1);
            padding: 15px;
            z-index: 1000;
        }

        #profileContainer img {
            width: 100%;
            height: auto;
            border-radius: 50%;
            margin-bottom: 10px;
        }

        #profileContainer p {
            margin: 5px 0;
            font-size: 14px;
        }

        .close-profile {
            text-align: right;
            cursor: pointer;
        }

        .edit-profile-btn {
            display: block;
            margin: 10px 0;
            padding: 10px;
            background-color: #FFD333;
            color: white;
            text-align: center;
            border-radius: 5px;
            text-decoration: none;
        }

        .edit-profile-btn:hover {
            background-color: #0056b3;
        }
    </style>
</head>

<body>
    <!-- Topbar Start -->
    <div class="container-fluid">
        <div class="row bg-secondary py-1 px-xl-5">
            <div class="col-lg-6 d-none d-lg-block">
                <div class="d-inline-flex align-items-center h-100">
                    <a class="text-body mr-3" id="ContactUsLink" href="">Contact us</a>
                    <a class="text-body mr-3" href="read.html">Article</a>
                    <a class="text-body mr-3" href="">FAQs</a>
                </div>
            </div>
            <div class="col-lg-6 text-center text-lg-right">
                <div class="d-inline-flex align-items-center">
                    <div class="btn-group">
                        <button type="button" class="btn btn-sm btn-light" data-toggle="dropdown">
                            <?php echo isset($_SESSION['uname']) ? $_SESSION['uname'] : "Profile"; ?>
                        </button>
                        <?php if (!isset($_SESSION['uname'])): ?>
                            <div class="dropdown-menu dropdown-menu-right">
                                <button class="dropdown-item" type="button" onclick="window.location.href ='login.php'">Sign in</button>
                                <button class="dropdown-item" type="button" onclick="window.location.href ='register.php'">Sign up</button>
                            </div>
                        <?php else: ?>
                            <div class="dropdown-menu dropdown-menu-right">
                                <button class="dropdown-item" type="button" onclick="showProfile()">Profile</button>
                                <button class="dropdown-item" type="button" onclick="window.location.href ='logout.php'">Log Out</button>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="row align-items-center bg-light py-3 px-xl-5 d-none d-lg-flex">
            <div class="col-lg-4">
                <img class="logo" src="img/istockphoto-1180989037-612x612-removebg-preview.png">
                <a href="" class="text-decoration-none">
                    <span class="h1 text-uppercase text-primary bg-dark px-2">PET</span>
                    <span class="h1 text-uppercase text-dark bg-primary px-2 ml-n1">MATE</span>
                </a>
            </div>
            <div class="col-lg-4 col-6 text-left"></div>
            <div class="col-lg-4 col-6 text-right"></div>
        </div>
    </div>
    <!-- Topbar End -->

    <!-- Profile Container -->
    <div id="profileContainer">
        <div class="close-profile" onclick="closeProfile()">&times;</div>
        
        <div id="profileDetails"></div>
        
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>

    <script>
        document.getElementById("ContactUsLink").addEventListener("click", function(event) {
            event.preventDefault(); // Prevent default link behavior

            // Scroll to the footer
            document.getElementById("footer-2-cols").scrollIntoView({
                behavior: "smooth"
            });
        });

        function showProfile() {
            fetch('fetch_profile.php')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        
                        document.getElementById('profileDetails').innerHTML = `
                            <p><strong>Username:</strong> ${data.user.username}</p>
                            <p><strong>Email:</strong> ${data.user.email}</p>
                            <p><strong>Phone:</strong> ${data.user.phone}</p>
                        `;
                        document.getElementById('profileContainer').style.display = 'block';
                    } else {
                        alert('Failed to fetch profile details.');
                    }
                })
                .catch(error => {
                    console.error('Error fetching profile:', error);
                    alert('An error occurred while fetching profile details.');
                });
        }

        function closeProfile() {
            document.getElementById('profileContainer').style.display = 'none';
        }

        window.onclick = function(event) {
            var profileContainer = document.getElementById('profileContainer');
            if (event.target == profileContainer) {
                profileContainer.style.display = 'none';
            }
        }
    </script>

    <!-- Navbar Start -->
    <div class="container-fluid bg-dark mb-30">
        <div class="row px-xl-5">
            <div class="col-lg-3 d-none d-lg-block">
                <a class="btn d-flex align-items-center justify-content-between bg-primary w-100" data-toggle="collapse" href="#navbar-vertical" style="height: 65px; padding: 0 30px;">
                    <h6 class="text-dark m-0"><i class="fa fa-bars mr-2"></i>Service</h6>
                    <i class="fa fa-angle-down text-dark"></i>
                </a>
                <nav class="collapse position-absolute navbar navbar-vertical navbar-light align-items-start p-0 bg-light" id="navbar-vertical" style="width: calc(100% - 30px); z-index: 999;">
                    <div class="navbar-nav w-100">
                        
                        <a href="cross.php" class="nav-item nav-link">Cross Breeding</a>
                        <a href="shop.php" class="nav-item nav-link">Pet Accessories</a>
                        <a href="street.php" class="nav-item nav-link">Street Dogs</a> 
                        <div class="nav-item dropdown dropright">
                            <a href="" class="nav-link dropdown-toggle" data-toggle="dropdown">Pet Market <i class="fa fa-angle-right float-right mt-1"></i></a>
                            <div class="dropdown-menu position-absolute rounded-0 border-0 m-0">
                                <a href="dog.php" class="dropdown-item">Dogs</a>
                                <a href="cat.php" class="dropdown-item">Cats</a>
                               
                            </div>
                        </div>
                        
                    </div>
                </nav>
                
            </div>
            <div class="col-lg-9">
                <nav class="navbar navbar-expand-lg bg-dark navbar-dark py-3 py-lg-0 px-0">
                    <a href="" class="text-decoration-none d-block d-lg-none">
                        <span class="h1 text-uppercase text-dark bg-light px-2">PET</span>
                        <span class="h1 text-uppercase text-light bg-primary px-2 ml-n1">MATE</span>
                    </a>
                    <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse justify-content-between" id="navbarCollapse">
                        <div class="navbar-nav mr-auto py-0">
                            <a href="index.php" class="nav-item nav-link active">Home</a>
                            <div class="nav-item dropdown">
                                <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">Pets <i class="fa fa-angle-down mt-1"></i></a>
                                <div class="dropdown-menu bg-primary rounded-0 border-0 m-0">
                                    <a href="dog.php" class="dropdown-item">Dogs</a>
                                    <a href="cat.php" class="dropdown-item">Cats</a>
                                </div>
                            </div>
                            
                            
                            <a href="about.php" class="nav-item nav-link">About Us</a>
                        </div>
                        
                </nav>
            </div>
        </div>
    </div>
    <!-- Navbar End -->


    <!-- Carousel Start -->
    <div class="container-fluid mb-3">
        <div class="row px-xl-5">
            <div class="col-lg-8">
                <div id="header-carousel" class="carousel slide carousel-fade mb-30 mb-lg-0" data-ride="carousel">
                    <ol class="carousel-indicators">
                        <li data-target="#header-carousel" data-slide-to="0" class="active"></li>
                        <li data-target="#header-carousel" data-slide-to="1"></li>
                        <li data-target="#header-carousel" data-slide-to="2"></li>
                    </ol>
                    <div class="carousel-inner">
                        <div class="carousel-item position-relative active" style="height: 450px;">
                            <img class="position-absolute w-100 h-100" src="img/cross.jpg" style="object-fit: cover;">
                            <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
                                <div class="p-3" style="max-width: 700px;">
                                    <h1 class="display-4 text-white mb-3 animate__animated animate__fadeInDown">Cross Breeding</h1>
                                    <p class="mx-md-5 px-5 animate__animated animate__bounceIn">Dog crossbreeding is the practice of mating two different dog breeds to create a mixed breed or hybrid dog</p>
                                    <!-- <a class="btn btn-outline-light py-2 px-4 mt-3 animate__animated animate__fadeInUp" href="#">Shop Now</a> -->
                                </div>
                            </div>
                        </div>
                        <div class="carousel-item position-relative" style="height: 450px;">
                            <img class="position-absolute w-100 h-100" src="img/pa.png" style="object-fit: cover;">
                            <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
                                <div class="p-3" style="max-width: 700px;">
                                    <h1 class="display-4 text-white mb-3 animate__animated animate__fadeInDown">Pet Accessories</h1>
                                    <p class="mx-md-5 px-5 animate__animated animate__bounceIn">Pet accessories are items for pet care and comfort, including collars, leashes, bowls, beds, grooming tools, toys, and safety products. </p>
                                    <!-- <a class="btn btn-outline-light py-2 px-4 mt-3 animate__animated animate__fadeInUp" href="#">Shop Now</a> -->
                                </div>
                            </div>
                        </div>
                        <div class="carousel-item position-relative" style="height: 450px;">
                            <img class="position-absolute w-100 h-100" src="img/streat.png" style="object-fit: cover;">
                            <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
                                <div class="p-3" style="max-width: 700px;">
                                    <h1 class="display-4 text-white mb-3 animate__animated animate__fadeInDown">Street Dogs</h1>
                                    <p class="mx-md-5 px-5 animate__animated animate__bounceIn">Street dogs are free-roaming dogs that live on the streets without a permanent home or owner. They often rely on scavenging for food and may form loose packs for survival. These dogs can be stray pets, abandoned animals, or offspring of other street dogs.</p>
                                    <!-- <a class="btn btn-outline-light py-2 px-4 mt-3 animate__animated animate__fadeInUp" href="#">Shop Now</a> -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
    <!-- Carousel End -->


    <!-- Featured Start -->
    <div class="container-fluid pt-5">
        <div class="row px-xl-5 pb-3">
            <div class="col-lg-3 col-md-6 col-sm-12 pb-1">
                <div class="d-flex align-items-center bg-light mb-4" style="padding: 30px;">
                    <h1 class="fa fa-check text-primary m-0 mr-3"></h1>
                    <h5 class="font-weight-semi-bold m-0">Quality Product</h5>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-12 pb-1">
                <div class="d-flex align-items-center bg-light mb-4" style="padding: 30px;">
                    <h1 class="fa fa-shipping-fast text-primary m-0 mr-2"></h1>
                    <h5 class="font-weight-semi-bold m-0">Trust Service</h5>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-12 pb-1">
                <div class="d-flex align-items-center bg-light mb-4" style="padding: 30px;">
                    <h1 class="fas fa-shield-alt text-primary m-0 mr-3"></h1>
                    <h5 class="font-weight-semi-bold m-0">Caring For Pets</h5>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-12 pb-1">
                <div class="d-flex align-items-center bg-light mb-4" style="padding: 30px;">
                    <h1 class="fa fa-phone-volume text-primary m-0 mr-3"></h1>
                    <h5 class="font-weight-semi-bold m-0">24/7 Support</h5>
                </div>
            </div>
        </div>
    </div>
    <!-- Featured End -->


    <!-- Products Start -->
  <div class="container-fluid pt-5 pb-3">
        <h2 class="section-title position-relative text-uppercase mx-xl-5 mb-4">
            <span class="bg-secondary pr-3">Products</span>
        </h2>
        <div class="row px-xl-5">
            <?php include 'fetch_products.php'; ?>
        </div>
    </div>
    <!-- Products End -->

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#scrollRightButton').click(function() {
                $('#productScroller').animate({
                    scrollLeft: '+=540' // Adjust the scroll amount as needed
                }, 500); // Duration in milliseconds
            });
            $('#scrollLeftButton').click(function() {
                $('#productScroller').animate({
                    scrollLeft: '-=540' // Adjust the scroll amount as needed
                }, 500); // Duration in milliseconds
            });
        });
    </script>

    <!-- Offer Start -->
    <div class="container-fluid pt-5 pb-3">
        <div class="row px-xl-5">
            <div class="col-md-6">
                <div class="product-offer mb-30" style="height: 350px;">
                    <img class="img-fluid" src="img/vv.jpg" alt="">
                    
                </div>
            </div>
            <div class="col-md-6">
                <div class="product-offer mb-30" style="height: 350px;">
                    <img class="img-fluid" src="img/nn.jpg" alt="">
 
                </div>
            </div>
        </div>
    </div>
    <!-- Offer End -->


    <!-- Products Start -->
    <div class="container-fluid pt-5 pb-3">
        <h2 class="section-title position-relative text-uppercase mx-xl-5 mb-4"><span class="bg-secondary pr-3">Dogs</span></h2>
        <div class="row px-xl-5">
            <?php include 'fetch_dog_ads.php'; ?>
        </div>
    </div>

    <div class="container-fluid pt-5 pb-3">
        <h2 class="section-title position-relative text-uppercase mx-xl-5 mb-4"><span class="bg-secondary pr-3">Cats</span></h2>
        <div class="row px-xl-5">
            <?php include 'fetch_cat_ads.php'; ?>
        </div>
    </div>
    <!-- Products End -->

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#scrollRightButtonDogs').click(function() {
                $('#productScrollerDogs').animate({
                    scrollLeft: '+=540' // Adjust the scroll amount as needed
                }, 500); // Duration in milliseconds
            });
            $('#scrollLeftButtonDogs').click(function() {
                $('#productScrollerDogs').animate({
                    scrollLeft: '-=540' // Adjust the scroll amount as needed
                }, 500); // Duration in milliseconds
            });

            $('#scrollRightButtonCats').click(function() {
                $('#productScrollerCats').animate({
                    scrollLeft: '+=540' // Adjust the scroll amount as needed
                }, 500); // Duration in milliseconds
            });
            $('#scrollLeftButtonCats').click(function() {
                $('#productScrollerCats').animate({
                    scrollLeft: '-=540' // Adjust the scroll amount as needed
                }, 500); // Duration in milliseconds
            });
        });
    </script>


    <!-- Vendor Start -->
    <div class="container-fluid py-5">
        <div class="row px-xl-5">
            <div class="col">
                <div class="owl-carousel vendor-carousel">
                    <div class="bg-light p-4">
                        <img src="img/99.png" alt="">
                    </div>
                    <div class="bg-light p-4">
                        <img src="img/00.png" alt="">
                    </div>
                    <div class="bg-light p-4">
                        <img src="img/88.jpg" alt="">
                    </div>
                    <div class="bg-light p-4">
                        <img src="img/44.png" alt="">
                    </div>
                    <div class="bg-light p-4">
                        <img src="img/55.png" alt="">
                    </div>
                    <div class="bg-light p-4">
                        <img src="img/66.png" alt="">
                    </div>
                    
                   
                </div>
            </div>
        </div>
    </div>
    <!-- Vendor End -->

     <!-- Footer Start -->
     <footer id="footer-2-cols" class="site-footer">
        <div id="footer-container">
            <div id="footer-grid">
            <div id="left-footer-section" class="footer-section">
                    <div id="footer-search">
                        
                    </div>
                <div class="footer-information">
                    <p><img src="https://img.icons8.com/ios-filled/12/999999/marker.png">30/20, Deth street, Heaven</p>
                    <p><img src="https://img.icons8.com/ios-filled/12/999999/phone.png">+94 70–3025–160</p>
                    <p><img src="https://img.icons8.com/ios-filled/12/999999/mail.png">petmate@reply.io</p>
                    
                </div>
            </div>
            <div id="right-footer-section" class="footer-section">
                <div class="footer-links">
                    <ul>
                        <li role="menuitem"><a href="index.php">Home</a></li>
                        <li role="menuitem"><a href="shop.php">Pet Accessories</a></li>
                        <li role="menuitem"><a href="street.php">Street Dogs</a></li>
                        <li role="menuitem"><a href="cross.php">crossbreeding</a></li>
                        <li role="menuitem"><a href="about.php">About Us</a></li>
                        
                        
                    </ul>
                </div>
            </div>
        </div>
            <div id="copyright-information">
                <div id="footer-logo-section">
                    <div id="footer-logo">
                        <img src="img/istockphoto-1180989037-612x612-removebg-preview.png" alt="">
                    </div>
                </div>
                <div id="copyright-text">
                    &copy; Petmate. 2024. All rights reserved.
                </div>
                <div id="social-buttons">
                    <img src="https://img.icons8.com/ios-filled/25/999999/facebook--v1.png"/><img src="https://img.icons8.com/ios-filled/25/999999/telegram-app.png"/><img src="https://img.icons8.com/ios-filled/25/999999/pinterest--v1.png"/><img src="https://img.icons8.com/ios-filled/25/999999/instagram--v1.png"/>
                </div>
            </div>
    </div>
</footer>

    <!-- Footer End -->

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>



    <a href="#" class="btn btn-primary back-to-top"><i class="fa fa-angle-double-up"></i></a>
    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Contact Javascript File -->
    <script src="mail/jqBootstrapValidation.min.js"></script>
    <script src="mail/contact.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>