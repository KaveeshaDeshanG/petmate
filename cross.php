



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
        #addAdBtn {
            font-size: 16px;
            padding: 10px 20px;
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
                    <span class="breadcrumb-item active">Crossbreeding</span>
                </nav>
            </div>
        </div>
    </div>
    <!-- Breadcrumb End -->
    

    <!-- Add New Advertisement Button Start -->
<div class="container-fluid mb-4">
    <div class="row px-xl-5">
        <div class="col-12 d-flex justify-content-end">
            <button id="addAdBtn" class="btn btn-primary" data-toggle="modal" data-target="#addAdModal">Add New Advertisement</button>
        </div>
    </div>
</div>
<!-- Add New Advertisement Button End -->

<!-- Modal Start -->
<div class="modal fade" id="addAdModal" tabindex="-1" aria-labelledby="addAdModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addAdModalLabel">New Advertisement</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="adForm">
                    <div class="form-group">
                        <label for="petName">Pet Name</label>
                        <input type="text" class="form-control" id="petName" required>
                    </div>
                    <div class="form-group">
                        <label for="category">Category</label>
                        <select class="form-control" id="category" required>
                            <option value="All Category">All Category</option>
                            <option value="Rottweiler">Rottweiler</option>
                            <option value="Boxer">Boxer</option>
                            <option value="Golden Retriever">Golden Retriever</option>
                            <option value="Beagle">Beagle</option>
                            <option value="German Shepherd">German Shepherd</option>
                            <option value="Doberman Pinscher">Doberman Pinscher</option>
                            <option value="Dalmatian">Dalmatian</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="details">Details</label>
                        <textarea class="form-control" id="details" rows="3" required></textarea>
                    </div>
                    <div class="form-group">
                        <label for="contactNumber">Contact Number</label>
                        <input type="tel" class="form-control" id="contactNumber" required>
                    </div>
                    <div class="form-group">
                        <label for="location">Location</label>
                        <input type="text" class="form-control" id="location" required>
                    </div>
                    <div class="form-group">
                        <label for="price">Price (LKR)</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">LKR</span>
                            </div>
                            <input type="number" class="form-control" id="price" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="image">Image</label>
                        <input type="file" class="form-control-file" id="image" accept="image/*" required>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" id="saveAdBtn" class="btn btn-primary">Save Advertisement</button>
            </div>
        </div>
    </div>
</div>
<!-- Modal End -->


<!-- Shop Start -->
<div class="container-fluid px-xl-5">
    <div class="row">
        <!-- Shop Product Start -->
        <div class="col-12">
            <div class="row">
                <!-- Display advertisements here -->
                <?php include 'fetch_ads.php'; ?>
            </div>
        </div>
        <!-- Shop Product End -->
    </div>
</div>
<!-- Shop End -->


   <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>


<script>
document.getElementById('saveAdBtn').addEventListener('click', function() {
    // Get form values
    let petName = document.getElementById('petName').value;
    let category = document.getElementById('category').value;
    let details = document.getElementById('details').value;
    let contactNumber = document.getElementById('contactNumber').value;
    let location = document.getElementById('location').value;
    let price = document.getElementById('price').value;
    let image = document.getElementById('image').files[0];  // Get the file object

    // Create a FormData object to send form data to PHP
    let formData = new FormData();
    formData.append('petName', petName);
    formData.append('category', category);
    formData.append('details', details);
    formData.append('contactNumber', contactNumber);
    formData.append('location', location);
    formData.append('price', price);  // Append price to formData
    formData.append('image', image);  // Append file object to formData

    // Send form data to PHP script using AJAX
    let xhr = new XMLHttpRequest();
    xhr.open('POST', 'save_ad.php', true);
    xhr.onload = function() {
        if (xhr.status === 200) {
            // Handle successful response
            console.log(xhr.responseText);
            // Close modal
            $('#addAdModal').modal('hide');
            // Reset form
            document.getElementById('adForm').reset();
        } else {
            // Handle error
            console.error('Error:', xhr.responseText);
        }
    };
    xhr.onerror = function() {
        console.error('Request failed');
    };
    xhr.send(formData);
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