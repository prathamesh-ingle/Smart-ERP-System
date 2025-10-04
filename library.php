<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Library</title>
    <link rel="icon" type="image/png" href="img/icon.png">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Free HTML Templates" name="keywords">
    <meta content="Free HTML Templates" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet"> 

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
<!-- Topbar Start -->
    <div class="container-fluid d-none d-lg-block">
        <div class="row align-items-center py-4 px-xl-5">
            <div class="col-lg-5">
                <img class="img img-responsive img-fluid" src="img/logo.png">
            </div>
            <div class="col-lg-3 text-right">
                <div class="d-inline-flex align-items-center">
                    <a href="https://www.google.com/maps/place/Swami+Vivekanand+Institute+of+Polytechnic/@18.4137319,76.5372994,17z/data=!3m1!4b1!4m6!3m5!1s0x3bcf8153d4bfb3ab:0x44725d48bb4351f4!8m2!3d18.4137319!4d76.5398797!16s%2Fg%2F11b6t7c3r0?entry=ttu">               
                    <i class="fa fa-2x fa-map-marker-alt text-primary mr-3"></i></a>
                    <div class="text-left">
                        <h6 class="font-weight-semi-bold mb-1">Address</h6>
                        <small>SVIP,Near PVR Talkies,Latur-413531.</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-2 text-right">
                <div class="d-inline-flex align-items-center">
                    <i class="fa fa-2x fa-envelope text-primary mr-3"></i>
                    <div class="text-left">
                        <h6 class="font-weight-semi-bold mb-1">Email Us</h6>
                        <small>svipolylatur@gmail.com</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-2 text-right">
                <div class="d-inline-flex align-items-center">
                    <i class="fa fa-2x fa-phone text-primary mr-3"></i>
                    <div class="text-left">
                        <h6 class="font-weight-semi-bold mb-1">Call Us</h6>
                        <small>222404, 222504</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Topbar End -->


    <!-- Navbar Start -->
    <div class="container-fluid">
        <div class="row border-top px-xl-5">
            <div class="col-lg-12">
                <nav class="navbar navbar-expand-lg bg-light navbar-light py-3 py-lg-0 px-0">
                    <a href="" class="text-decoration-none d-block d-lg-none">
                       <img class="img img-responsive img-fluid" src="img/logo.png">
                    </a>
                    <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                        <span class="navbar-toggler-icon"></span>
                    </button> 
                        <div class="row collapse navbar-collapse justify-content-between" id="navbarCollapse">
                            <div class="col-lg-8">
                                <div class="navbar-nav py-0">
                                    <a href="index.php" class="nav-item nav-link">Home</a>
                                    <a href="about.php" class="nav-item nav-link">About</a>
                                    <a href="course.php" class="nav-item nav-link">Courses</a>
                                    <a href="Academics.php" class="nav-item nav-link">Academics</a>
                                    <a href="library.php" class="nav-item nav-link active">Library</a>
                                    <a href="Gallery.php" class="nav-item nav-link">Gallery</a>
                                    <!-- <a href="result.php" class="nav-item nav-link">Result </a> -->
                                    <a href="contact.php" class="nav-item nav-link">Contact</a>
                                </div>
                            </div>
                            <div class="col-lg-4 d-flex">
                                <a class="btn btn-primary py-2 px-4 ml-auto  d-lg-flex" href="admin-login.php">Admin</a>
                                <a class="btn btn-primary py-2 px-4 ml-auto  d-lg-flex" href="teach_login.php">Teacher</a>
                                <a class="btn btn-primary py-2 px-4 ml-auto  d-lg-flex" href="find-result.php">Student</a>
                            </div>
                        </div>
                </nav>
            </div>
        </div>
    </div>
    <!-- Navbar End -->

    <!-- Header Start -->
    <div class="container-fluid page-header-lib" style="margin-bottom: 90px;">
        <div class="container">
            <div class="d-flex flex-column justify-content-center" style="min-height: 700px">
                <h3 class="display-4 text-white text-uppercase">Library</h3>
                <div class="d-inline-flex text-white">
                    <p class="m-0 text-uppercase"><a class="text-white" href="index.php">Home</a></p>
                    <i class="fa fa-angle-double-right pt-1 px-3"></i>
                    <p class="m-0 text-uppercase">Library</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Header End -->


    <!-- Category Start -->
    <div class="container-fluid py-5">
        <div class="container pt-5 pb-3">
            <div class="text-center mb-5">
                <h1 class="text-primary text-uppercase mb-3" style="letter-spacing: 5px;"> Available Courses</h1>
            </div>
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="cat-item position-relative overflow-hidden rounded mb-2">
                        <img class="img-fluid" src="img/cat-1.jpg" alt="">
                        <a class="cat-overlay text-white text-decoration-none" href="ai.php">
                            <h4 class="text-white font-weight-medium">AI & ML</h4>
                            <span>Click to view details...</span>
                        </a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="cat-item position-relative overflow-hidden rounded mb-2">
                        <img class="img-fluid" src="img/cat-2.jpg" alt="">
                        <a class="cat-overlay text-white text-decoration-none" href="co.php">
                            <h4 class="text-white font-weight-medium">Computer Engg.</h4>
                            <span>Click to view details...</span>
                        </a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="cat-item position-relative overflow-hidden rounded mb-2">
                        <img class="img-fluid" src="img/cat-3.jpg" alt="">
                        <a class="cat-overlay text-white text-decoration-none" href="entc.php">
                            <h4 class="text-white font-weight-medium">EN & TC Engg.</h4>
                            <span>Click to view details...</span>
                        </a>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="cat-item position-relative overflow-hidden rounded mb-2">
                        <img class="img-fluid" src="img/cat-4.jpg" alt="">
                        <a class="cat-overlay text-white text-decoration-none" href="electrical.php">
                            <h4 class="text-white font-weight-medium">Electrical Engg.</h4>
                            <span>Click to view details...</span>
                        </a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="cat-item position-relative overflow-hidden rounded mb-2">
                        <img class="img-fluid" src="img/cat-5.jpg" alt="">
                        <a class="cat-overlay text-white text-decoration-none" href="Mechanical.php">
                            <h4 class="text-white font-weight-medium">Mechanical Engg.</h4>
                            <span>Click to view details...</span>
                        </a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="cat-item position-relative overflow-hidden rounded ">
                        <img class="img img-fluid" src="img/cat-6.jpg" alt="">
                        <a class="cat-overlay text-white text-decoration-none" href="civil.php">
                            <h4 class="text-white font-weight-medium">Civil Engg.</h4>
                            <span>Click to view details...</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Category End -->
            <br>
            <div class="row">
                <div class="col-lg-2"></div>
                <div class="col-lg-8 text-primary text-uppercase mb-4 " style="letter-spacing: 5px;">
                    <h4 style="color: #44425A;text-align: center;">Library Information</h4>
                     <table class="table table-bordered table-hover" style="text-align: center;">
                         <tr style="background-color: #D4D3D4;">
                             <th>Sr.No</th>
                             <th>Designation</th>
                             <th>Name</th>
                         </tr>
                         <tr class="text-primary text-lowercase mb-2" style="letter-spacing: 1px;">
                             <td>1</td>
                             <td>Librarean</td>
                             <td></td>
                         </tr>
                     </table>
                     <br>
                     <h4 style="color: #44425A;text-align: center;">Number Of Books</h4>
                     <table class="table table-bordered table-hover" style="text-align: center;">
                         <tr style="background-color: #D4D3D4;">
                             <th>Sr.No</th>
                             <th>Scheme</th>
                             <th>No. Of Book's</th>
                         </tr>
                         <tr class="text-primary text-lowercase mb-2" style="letter-spacing: 1px;">
                             <td>1</td>
                             <td>Book Bank</td>
                             <td>9822</td>
                         </tr>
                         <tr class="text-primary text-lowercase mb-2" style="letter-spacing: 1px;">
                             <td>2</td>
                             <td>Social Welfare</td>
                             <td>3292</td>
                         </tr>
                     </table>
                     <br>
                     <h4 style="color: #44425A;text-align: center;">Facility For Student</h4>
                     <table class="table table-bordered table-hover table-striped" style="text-align: center;">
                         
                         <tr class="text-primary text-lowercase mb-2" style="letter-spacing: 1px;"><td>Open Access</td></tr>
                         <tr class="text-primary text-lowercase mb-2" style="letter-spacing: 1px;"><td>Book Bank Facility</td></tr>
                         <tr class="text-primary text-lowercase mb-2" style="letter-spacing: 1px;"><td>Internet</td></tr>
                         <tr class="text-primary text-lowercase mb-2" style="letter-spacing: 1px;"> <td>Digital Library Attachment</td></tr>
                         <tr class="text-primary text-lowercase mb-2" style="letter-spacing: 1px;"><td>Reading Room Facility</td></tr>
                     </table>
                </div>
                <div class="col-lg-2"></div>
            </div>
        </div>
    </div>
    <!-- Category Start -->


    <!-- Footer Start -->
   <div class="container-fluid bg-dark text-white py-5 px-sm-3 px-lg-5" style="margin-top: 90px;">
        <div class="row pt-5">
            <div class="col-lg-7 col-md-12">
                <div class="row">
                    <div class="col-md-6 mb-5">
                        <h5 class="text-primary text-uppercase mb-4" style="letter-spacing: 5px;">Get In Touch</h5>
                        <p><i class="fa fa-map-marker-alt mr-2"></i>Swami Vivekanand Institute Of Polytechnic,Near PVR Talkies,Barshi Road, Kalamb Road, MIDC, Latur-413531.</p>
                        <p><i class="fa fa-phone-alt mr-2"></i>222404, 222504</p>
                        <p><i class="fa fa-envelope mr-2"></i>svipolylatur@gmail.com</p>
                        <div class="d-flex justify-content-start mt-4">
                            <a class="btn btn-outline-light btn-square mr-2" href="#"><i class="fab fa-twitter"></i></a>
                            <a class="btn btn-outline-light btn-square mr-2" href="#"><i class="fab fa-facebook-f"></i></a>
                            <a class="btn btn-outline-light btn-square mr-2" href="#"><i class="fab fa-linkedin-in"></i></a>
                            <a class="btn btn-outline-light btn-square" href="#"><i class="fab fa-instagram"></i></a>
                        </div>
                    </div>
                    <div class="col-md-6 mb-5">
                        <h5 class="text-primary text-uppercase mb-4" style="letter-spacing: 5px;">Our Department</h5>
                        <div class="d-flex flex-column justify-content-start">
                            <a class="text-white mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>AI & ML Dept.</a>
                            <a class="text-white mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>Computer  Dept.</a>
                            <a class="text-white mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>EN & TC Dept.</a>
                            <a class="text-white mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>Electrical Dept.</a>
                            <a class="text-white mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>Mechanical Dept.</a>
                            <a class="text-white mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>Civil Dept.</a>
                        </div>
                    </div>
                </div>
            </div>
             <div class="col-lg-5 col-md-12 mb-5">
                <h5 class="text-primary text-uppercase mb-4" style="letter-spacing: 5px;">Our Mission</h5>
                <p>To make use of modern technology for delivery of best educational practices to students.
                     To provide best laboratories to inculcate practical aspects of various subjects of students.
                     To motivate and promote intellectual ethical & cultural development of students.
                     To provide best options of employment to the students.
                     To undertake holistic development of students.
                     To provide renowned faculty for students.</p>
            </div>
        </div>
    </div>
    <div class="container-fluid bg-dark text-white border-top py-4 px-sm-3 px-md-5" style="border-color: rgba(256, 256, 256, .1) !important;">
        <div class="row">
            <div class="col-lg-6 text-center text-md-left mb-3 mb-md-0">
                <p class="m-0 text-white">&copy; <a href="#">SvipLatur</a>. All Rights Reserved. Designed by ................
                </p>
            </div>
            <div class="col-lg-6 text-center text-md-right">
                <ul class="nav d-inline-flex">
                    <li class="nav-item">
                        <a class="nav-link text-white py-0" href="#">Privacy</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white py-0" href="#">Terms</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white py-0" href="#">FAQs</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white py-0" href="#">Help</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <!-- Footer End -->
    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="fa fa-angle-double-up"></i></a>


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