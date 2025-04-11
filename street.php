


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Pate Mate</title>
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
        * {box-sizing: border-box;}

        /* Button used to open the chat form - fixed at the bottom of the page */
        .open-button {
            padding:10px 40px;
            background-color: #04AA6D;
            color: white;
            font-size:17px;
            max-width:300px;
            border-radius:20px;
            border: none;
            cursor: pointer;
            position: fixed;
            bottom: 23px;
            right: 28px;  
        }

        /* The popup chat - hidden by default */
        .chat-popup {
            display: none;
            position: fixed;
            bottom: 0;
            right: 15px;
            z-index: 9;
        }

        /* Add styles to the form container */
        .form-container {
            max-width: 300px;
            padding: 10px;
            border-radius:20px;
            background-color: white;
            color:#777;
        }

        /* Full-width textarea */
        .form-container textarea {
            width: 100%;
            padding: 15px;
            margin: 5px 0 22px 0;
            border: none;
            border-radius:20px;
            background: #ddd;
            resize: none;
            min-height: 200px;
            color:#777;
        }

        /* When the textarea gets focus, do something */
        .form-container textarea:focus {
            background-color: #ddd;
            outline: none;
        }

        /* Set a style for the submit/send button */
        .form-container .btn {
            background-color: #04AA6D;
            color: white;
            font-size:17px;
            padding: 10px 20px;
            border: none;
            border-radius:20px;
            cursor: pointer;
            width: 100%;
            margin-bottom:10px;
        }

        /* Add a red background color to the cancel button */
        .form-container .cancel {
            background-color: #1974D2;
        }

        /* Add some hover effects to buttons */
        .form-container .btn:hover, .open-button:hover {
            opacity: 0.8;
        }
        
    .chat-popup {
        display: none;
        position: fixed;
        bottom: 15px;
        right: 15px;
        max-width: 300px;
        background-color: #f1f1f1;
        padding: 15px;
        border: 1px solid #ccc;
        border-radius: 5px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        z-index: 1000;
    }

    .form-container {
        max-width: 100%;
    }

   

    .form-group {
        margin-bottom: 15px;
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
        &nbsp&nbsp&nbsp  <button class="btn btn-sm btn-light" type="button" onclick="window.location.href ='logout.php'">Log Out</button>
            </div>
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
            <div class="col-lg-4 col-6 text-left">
                
            </div>
            <div class="col-lg-4 col-6 text-right">
                
            </div>
        </div>
    </div>

        <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
    
        <script>
        document.getElementById("ContactUsLink").addEventListener("click", function(event) {
          event.preventDefault(); // Prevent default link behavior
          
          // Scroll to the footer
          document.getElementById("footer-2-cols").scrollIntoView({ behavior: "smooth" });
      })
      
      </script>
        <!-- Topbar End -->


        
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
                            <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">Pet Market <i class="fa fa-angle-right float-right mt-1"></i></a>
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
                      
                    </div>
                </nav>
            </div>
        </div>
    </div>
    <!-- Navbar End -->

    <!-- Breadcrumb Start -->
    <div class="container-fluid">
        <div class="row px-xl-5">
            <div class="col-12">
                <nav class="breadcrumb bg-light mb-30">
                    <a class="breadcrumb-item text-dark" href="#">Home</a>
                    <a class="breadcrumb-item text-dark" href="#">Service</a>
                    <span class="breadcrumb-item active">Street Dogs</span>
                </nav>
            </div>
        </div>
    </div>
    <!-- Breadcrumb End -->

    <!-- Video Start -->
    <div class="container-fluid mb-30">
        <div class="row px-xl-5">
            <div class="col-12">
                <div class="video-container">
                    <video width="100%" height="auto" loop autoplay muted>
                        <source src="video/videoplayback.mp4" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                </div>
            </div>
        </div>
    </div>
    <!-- Video End -->

 <!-- Chat Box Start -->
<button class="open-button btn btn-primary" onclick="openForm()">Open Chat</button>
<div class="chat-popup" id="myForm">
    <form action="submit_chat.php" method="post" class="form-container" id="chatForm">
        <h4 class="text-center">Chat</h4>
        <div class="form-group">
            <label for="sender_name"><b>Your Name</b></label>
            <input type="text" class="form-control" id="sender_name" name="sender_name" placeholder="Enter your name" required>
        </div>
        <div class="form-group">
            <label for="location"><b>Location</b></label>
            <input type="text" class="form-control" id="location" name="location" placeholder="Enter your location" required>
        </div>
        <div class="form-group">
            <label for="contact_number"><b>Contact Number</b></label>
            <input type="text" class="form-control" id="contact_number" name="contact_number" placeholder="Enter your contact number" required>
        </div>
        <div class="form-group">
            <label for="msg"><b>Message</b></label>
            <textarea class="form-control" id="msg" name="msg" rows="3" placeholder="Type message.." required></textarea>
        </div>
        <button type="submit" class="btn btn-success">Send</button>
        <button type="button" class="btn btn-danger" onclick="closeForm()">Close</button>
    </form>
</div>
<!-- Chat Box End -->

<script>
    function openForm() {
        document.getElementById("myForm").style.display = "block";
    }

    function closeForm() {
        document.getElementById("myForm").style.display = "none";
    }

    document.getElementById("chatForm").addEventListener("submit", function(event) {
        event.preventDefault(); // Prevent default form submission
        const formData = new FormData(this);
        fetch("submit_chat.php", {
            method: "POST",
            body: formData
        })
        .then(response => response.text())
        .then(data => {
            console.log(data);
            alert("Message sent successfully!");
            this.reset();
            closeForm();
        })
        .catch(error => {
            console.error("Error:", error);
        });
    });
</script>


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
                            <li role="menuitem"><a href="street.html">Street Dogs</a></li>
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