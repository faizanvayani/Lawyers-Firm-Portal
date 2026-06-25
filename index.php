<?php

include("connection.php");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lawyers</title>
    <!-- CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="CSS/styles.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="CSS/animate.min.css" rel="stylesheet">
    <link href="CSS/owl.carousel.min.css" rel="stylesheet">
</head>
<body>
    <div class="wrapper">
        <!-- top logo bar start -->
        <div class="top-bar">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-5">
                        <div class="logo text-uppercase">
                            <a href="index.php"> 
                            <img src="images/logo.png" width="150" height="120" alt="">
                            
                                <h1>lawyers</h1>
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="top-bar-right">
                            <div class="text">
                                <h2>24/7 Service</h2>
                            </div>
                            <div class="text">
                                <h2>Contact Us +92123456789</h2>
                            </div>
                            <div class="social">
                                <a href="https://www.twitter.com/"><i class="fab fa-twitter"></i></a>
                                <a href="https://www.web.whatsapp.com/"><i class="fab fa-whatsapp"></i></a>
                                <a href="https://www.facebook.com/"><i class="fab fa-facebook-f"></i></a>
                                <a href="https://www.instagram.com/"><i class="fab fa-instagram"></i></a>
                                <a href="https://www.linkedin-in.com/"><i class="fab fa-linkedin-in"></i></a>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <!-- top logo bar end -->
    <!-- navbar start -->

    <div class="nav-bar">
        <div class="container-fluid">
            <nav class="navbar navbar-expand-lg  navbar-dark">
                <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse justify-content-between" id="navbarCollapse">
                    <div class="navbar-nav mr-auto">
                        <a href="index.php" class="nav-item nav-link ">Home</a>
                        <a href="Practice.html" class="nav-item nav-link">Practice</a>
                        <a href="Attorneys.html" class="nav-item nav-link">Attorneys</a>
                        <a href="Case Studies.html" class="nav-item nav-link">Case Studies</a>
                        <a href="About.html" class="nav-item nav-link">About</a>
                        <a href="Contact us.html" class="nav-item nav-link">Contact</a>
                    </div>
                    <div class="ml-auto">
                        <a class="btn" href="sign-in.php">SIGN IN</a>
                        <a class="btn" href="sign-in.php">Logout</a>
                    </div>
                </div>
            </nav>
        </div>
    </div>
    <!-- navbar end -->

 <!-- Carousel Start -->
 <div id="carousel" class="carousel slide" data-ride="carousel">
    <ol class="carousel-indicators">
        <li data-target="#carousel" data-slide-to="0" class="active"></li>
        <li data-target="#carousel" data-slide-to="1"></li>
        <li data-target="#carousel" data-slide-to="2"></li>
    </ol>
    <div class="carousel-inner">
        <div class="carousel-item active">
            <img src="images/Carousel01.jpg" alt="Carousel Image">
            <div class="carousel-caption">
                <h1 class="animated fadeInLeft">We fight for your justice</h1>
              
                <a class="btn animated fadeInUp" href="#">Get free consultation</a>
            </div>
        </div>

        <div class="carousel-item">
            <img src="images/Carousel02.jpg" alt="Carousel Image">
            <div class="carousel-caption">
                <h1 class="animated fadeInLeft">We prepared to oppose for you</h1>
               
                <a class="btn animated fadeInUp" href="#">Get free consultation</a>
            </div>
        </div>

        <div class="carousel-item">
            <img src="images/Carousel03.jpg" alt="Carousel Image">
            <div class="carousel-caption">
                <h1 class="animated fadeInLeft">We fight for your privilege</h1>
                
                <a class="btn animated fadeInUp" href="#">Get free consultation</a>
            </div>
        </div>
    </div>

    <a class="carousel-control-prev" href="#carousel" role="button" data-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="sr-only">Previous</span>
    </a>
    <a class="carousel-control-next" href="#carousel" role="button" data-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="sr-only">Next</span>
    </a>
</div>
<!-- Carousel End -->

 <!-- Top Feature Start-->
 <div class="feature-top">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-md-3 col-sm-6">
                <div class="feature-item">
                    <i class="far fa-check-circle"></i>
                    <h3>Legal</h3>
                    <p>Govt Approved</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="feature-item">
                    <i class="fa fa-user-tie"></i>
                    <h3>Attorneys</h3>
                    <p>Expert Attorneys</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="feature-item">
                    <i class="far fa-thumbs-up"></i>
                    <h3>Success</h3>
                    <p>99.99% Case Won</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="feature-item">
                    <i class="far fa-handshake"></i>
                    <h3>Support</h3>
                    <p>Quick Support</p>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Top Feature End-->


 <!-- Service Start -->
 <div class="service">
    <div class="container">
        <div class="section-header">
            <h2>Our Practices Areas</h2>
        </div>
        <div class="row">
            <div class="col-lg-4 col-md-6">
                <div class="service-item">
                    <div class="service-icon">
                        <i class="fa fa-landmark"></i>
                    </div>
                    <h3>Civil Law</h3>
                    <p>
                        Lorem ipsum dolor sit amet elit. Phasellus nec pretium mi. Curabitur facilisis ornare velit non
                    </p>
                    <a class="btn" href="#">Learn More</a>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="service-item">
                    <div class="service-icon">
                        <i class="fa fa-users"></i>
                    </div>
                    <h3>Family Law</h3>
                    <p>
                        Lorem ipsum dolor sit amet elit. Phasellus nec pretium mi. Curabitur facilisis ornare velit non
                    </p>
                    <a class="btn" href="#">Learn More</a>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="service-item">
                    <div class="service-icon">
                        <i class="fa fa-hand-holding-usd"></i>
                    </div>
                    <h3>Business Law</h3>
                    <p>
                        Lorem ipsum dolor sit amet elit. Phasellus nec pretium mi. Curabitur facilisis ornare velit non
                    </p>
                    <a class="btn" href="#">Learn More</a>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="service-item">
                    <div class="service-icon">
                        <i class="fa fa-graduation-cap"></i>
                    </div>
                    <h3>Education Law</h3>
                    <p>
                        Lorem ipsum dolor sit amet elit. Phasellus nec pretium mi. Curabitur facilisis ornare velit non
                    </p>
                    <a class="btn" href="#">Learn More</a>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="service-item">
                    <div class="service-icon">
                        <i class="fa fa-gavel"></i>
                    </div>
                    <h3>Criminal Law</h3>
                    <p>
                        Lorem ipsum dolor sit amet elit. Phasellus nec pretium mi. Curabitur facilisis ornare velit non
                    </p>
                    <a class="btn" href="#">Learn More</a>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="service-item">
                    <div class="service-icon">
                        <i class="fa fa-globe"></i>
                    </div>
                    <h3>Cyber Law</h3>
                    <p>
                        Lorem ipsum dolor sit amet elit. Phasellus nec pretium mi. Curabitur facilisis ornare velit non
                    </p>
                    <a class="btn" href="#">Learn More</a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Service End -->


 <!-- Feature Start -->
 <div class="feature">
    <div class="container">
        <div class="row">
            <div class="col-md-7">
                <div class="section-header">
                    <h2>Why Choose Us</h2>
                </div>
                <div class="row align-items-center feature-item">
                    <div class="col-5">
                        <div class="feature-icon">
                            <i class="fa fa-gavel"></i>
                        </div>
                    </div>
                    <div class="col-7">
                        <h3>Best law practices</h3>
                        <p>
                            Lorem ipsum dolor sit amet elit. Phasellus nec pretium mi. Curabitur facilisis ornare velit non vulputate.
                        </p>
                    </div>
                </div>
                <div class="row align-items-center feature-item">
                    <div class="col-5">
                        <div class="feature-icon">
                            <i class="fa fa-balance-scale"></i>
                        </div>
                    </div>
                    <div class="col-7">
                        <h3>Efficiency & Trust</h3>
                        <p>
                            Lorem ipsum dolor sit amet elit. Phasellus nec pretium mi. Curabitur facilisis ornare velit non vulputate.
                        </p>
                    </div>
                </div>
                <div class="row align-items-center feature-item">
                    <div class="col-5">
                        <div class="feature-icon">
                            <i class="far fa-smile"></i>
                        </div>
                    </div>
                    <div class="col-7">
                        <h3>Results you deserve</h3>
                        <p>
                            Lorem ipsum dolor sit amet elit. Phasellus nec pretium mi. Curabitur facilisis ornare velit non vulputate.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-5">
                <div class="feature-img">
                    <img src="images/Feature01.jpg" alt="Feature">
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Feature End -->


<!-- Best Laywers Start -->
<div class="team">
    <div class="container">
        <div class="section-header">
            <h2>Meet Our Expert Attorneys</h2>
        </div>
        <div class="row">
            <div class="col-lg-3 col-md-6">
                <div class="team-item">
                    <div class="team-img">
                        <img src="images/Junaid Almas Ali.jpg" alt="Team Image">
                    </div>
                    <div class="team-text">
                        <h2>Junaid Almas Ali</h2>
                        <p>Advocate High Court of Pakistan</p>
                        <div class="team-social">
                            <a class="social-tw" href=""><i class="fab fa-twitter"></i></a>
                            <a class="social-fb" href=""><i class="fab fa-facebook-f"></i></a>
                            <a class="social-li" href=""><i class="fab fa-linkedin-in"></i></a>
                            <a class="social-in" href=""><i class="fab fa-instagram"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="team-item">
                    <div class="team-img">
                        <img src="images/Aitzaz Ahsan.jpg" alt="Team Image">
                    </div>
                    <div class="team-text">
                        <h2>Aitzaz Ahsan</h2>
                        <p>Supreme Court of Pakistan</p>
                        <div class="team-social">
                            <a class="social-tw" href=""><i class="fab fa-twitter"></i></a>
                            <a class="social-fb" href=""><i class="fab fa-facebook-f"></i></a>
                            <a class="social-li" href=""><i class="fab fa-linkedin-in"></i></a>
                            <a class="social-in" href=""><i class="fab fa-instagram"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="team-item">
                    <div class="team-img">
                        <img src="images/Salman Akram Raja.jpg" alt="Team Image">
                    </div>
                    <div class="team-text">
                        <h2>Salman Akram Raja</h2>
                        <p>Supreme Court of Pakistan</p>
                        <div class="team-social">
                            <a class="social-tw" href=""><i class="fab fa-twitter"></i></a>
                            <a class="social-fb" href=""><i class="fab fa-facebook-f"></i></a>
                            <a class="social-li" href=""><i class="fab fa-linkedin-in"></i></a>
                            <a class="social-in" href=""><i class="fab fa-instagram"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="team-item">
                    <div class="team-img">
                        <img src="images/Naeem Bukhari.jpg" alt="Team Image">
                    </div>
                    <div class="team-text">
                        <h2>Naeem Bukhari</h2>
                        <p>Supreme Court of Pakistan</p>
                        <div class="team-social">
                            <a class="social-tw" href=""><i class="fab fa-twitter"></i></a>
                            <a class="social-fb" href=""><i class="fab fa-facebook-f"></i></a>
                            <a class="social-li" href=""><i class="fab fa-linkedin-in"></i></a>
                            <a class="social-in" href=""><i class="fab fa-instagram"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Best Laywers End -->


 <!-- FAQs Start -->
 <div class="faqs">
    <div class="container">
        <div class="row">
            <div class="col-md-5">
                <div class="faqs-img">
                    <img src="images/FAQs.jpg" alt="Image">
                </div>
            </div>
            <div class="col-md-7">
                <div class="section-header">
                    <h2>Have A Questions?</h2>
                </div>
                <div id="accordion">
                    <div class="card">
                        <div class="card-header">
                            <a class="card-link collapsed" data-toggle="collapse" href="#collapseOne" aria-expanded="true">
                                <span>1</span> What is Pakistan Code Website (PCW)? 
                            </a>
                        </div>
                        <div id="collapseOne" class="collapse show" data-parent="#accordion">
                            <div class="card-body">
                                The Pakistan Code Website (PCW) is an online bilingual official version of the primary and secondary legislation of the Federal Government.
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header">
                            <a class="card-link" data-toggle="collapse" href="#collapseTwo">
                                <span>2</span> Who manages PCW? 
                            </a>
                        </div>
                        <div id="collapseTwo" class="collapse" data-parent="#accordion">
                            <div class="card-body">
                                The Pakistan Code Website (PCW) is managed by Ministry of Law and Justice. For further details see `Overview’
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header">
                            <a class="card-link" data-toggle="collapse" href="#collapseThree">
                                <span>3</span> How can I use PCW? 
                            </a>
                        </div>
                        <div id="collapseThree" class="collapse" data-parent="#accordion">
                            <div class="card-body">
                                You may look for the laws in Alphabetical, Chronological (year-wise), Categorical and Division-wise. 
                                Moreover, free text search facility both in Urdu and English language is also available. 
        
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header">
                            <a class="card-link" data-toggle="collapse" href="#collapseFour">
                                <span>4</span>What legislation is held on PCW? 
                            </a>
                        </div>
                        <div id="collapseFour" class="collapse" data-parent="#accordion">
                            <div class="card-body">
                                The Pakistan Code Website (PCW) carries all type of legislation i.e. primary and secondary. 
                                Legislation is held in ‘revised’ form. 
                                This means that amendments made by subsequent legislations are incorporated into the main text.
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header">
                            <a class="card-link" data-toggle="collapse" href="#coladerlapseFive">
                                <span>5</span> Will I find new legislation on PCW? 
                            </a>
                        </div>
                        <div id="collapseFive" class="collapse" data-parent="#accordion">
                            <div class="card-body">
                                Yes. Newly enacted/enforced legislation is uploaded on the Pakistan Code Website (PCW) as soon as it is reasonably practicable after publication in the official Gazette.
                            </div>
                        </div>
                    </div> 
                </div>
                <a class="btn" href="#">Ask more</a>
            </div>
        </div>
    </div>
</div>
<!-- FAQs End -->


 <!-- Review Start -->
 <div class="testimonial">
    <div class="container">
        <div class="section-header">
            <h2>Review From Client</h2>
        </div>
        <div class="owl-carousel testimonials-carousel">
            <div class="testimonial-item">
                <div class="row align-items-center">
                    <div class="col-3">
                        <img src="images/Review01.jpg" alt="" width="250px" height="200px">
                    </div>
                    <div class="col-3">
                        <h2>	
                            Syed Ali Kamran
                            </h2>
                        <p>Profession</p>
                    </div>
                    <div class="col-6">
                        <p>
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Etiam accumsan lacus eget velit
                        </p>
                    </div>
                </div>
            </div>
            <div class="testimonial-item">
                <div class="row align-items-center">
                    <div class="col-3">
                        <img src="images/Review02.jpg" alt="" width="250px" height="200px">
                    </div>
                    <div class="col-3">
                        <h2>Faraz Anjum</h2>
                        <p>Profession</p>
                    </div>
                    <div class="col-6">
                        <p>
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Etiam accumsan lacus eget velit
                        </p>
                    </div>
                </div>
            </div>
            <div class="testimonial-item">
                <div class="row align-items-center">
                    <div class="col-3">
                        <img src="images/Review03.jpg" alt="" width="250px" height="200px">
                    </div>
                    <div class="col-3">
                        <h2>Uzma Zahid</h2>
                        <p>Profession</p>
                    </div>
                    <div class="col-6">
                        <p>
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Etiam accumsan lacus eget velit
                        </p>
                    </div>
                </div>
            </div>
            <div class="testimonial-item">
                <div class="row align-items-center">
                    <div class="col-3">
                        <img src="images/Review04.jpg" alt="" width="250px" height="200px">
                    </div>
                    <div class="col-3">
                        <h2>	
                            Zubair Bajwa
                            </h2>
                        <p>Profession</p>
                    </div>
                    <div class="col-6">
                        <p>
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Etiam accumsan lacus eget velit
                        </p>
                    </div>
                </div>
            </div>
            <div class="testimonial-item">
                <div class="row align-items-center">
                    <div class="col-3">
                        <img src="images/Review05.jpg" alt="" width="250px" height="200px">
                    </div>
                    <div class="col-3">
                        <h2>Afrasiab Khattak</h2>
                        <p>Profession</p>
                    </div>
                    <div class="col-6">
                        <p>
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Etiam accumsan lacus eget velit
                        </p>
                    </div>
                </div>
            </div>
            <div class="testimonial-item">
                <div class="row align-items-center">
                    <div class="col-3">
                        <img src="images/Review06.jpg" alt="" width="250px" height="200px">
                    </div>
                    <div class="col-3">
                        <h2>Farah Ejaz Baig</h2>
                        <p>Profession</p>
                    </div>
                    <div class="col-6">
                        <p>
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Etiam accumsan lacus eget velit
                        </p>
                    </div>
                </div>
            </div>
            <div class="testimonial-item">
                <div class="row align-items-center">
                    <div class="col-3">
                        <img src="images/Review07.jpg" alt="" width="250px" height="200px">
                    </div>
                    <div class="col-3">
                        <h2>Amir Ali Majid</h2>
                        <p>Profession</p>
                    </div>
                    <div class="col-6">
                        <p>
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Etiam accumsan lacus eget velit
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Review End -->

      <!-- Newsletter Start -->
      <div class="newsletter">
        <div class="container">
            <div class="section-header">
                <h2>Subscribe Our Newsletter</h2>
            </div>
            <div class="form">
                <input class="form-control" placeholder="Email here">
                <button class="btn">Submit</button>
            </div>
        </div>
    </div>
    <!-- Newsletter End -->


     <!-- Footer Start -->
     <div class="footer">
        <div class="container">
            <div class="row">
                
                <div class="col-md-6 col-lg-8">
                    <div class="row">
                <div class="col-md-6 col-lg-4">
                    <div class="footer-link">
                        <h2>Services Areas</h2>
                        <a href="Practice.html">Civil Law</a>
                        <a href="Practice.html">Family Law</a>
                        <a href="Practice.html">Business Law</a>
                        <a href="Practice.html">Education Law</a>
                        <a href="Practice.html">Immigration Law</a>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="footer-link">
                        <h2>Useful Pages</h2>
                        <a href="About.html">About Us</a>
                        <a href="Practice.html">Practices</a>
                        <a href="Attorneys.html">Attorneys</a>
                        <a href="Case Studies.html">Case Studies</a>
                        <a href="#">FAQs</a>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="footer-contact">
                        <h2>Get In Touch</h2>
                        <p><i class="fa fa-map-marker-alt"></i>123 Street, Islamabad, PAKISTAN</p>
                        <p><i class="fa fa-phone-alt"></i>+012 345 67890</p>
                        <p><i class="fa fa-envelope"></i>info@example.com</p>
                        <div class="footer-social">
                            <a href="https://www.twitter.com/"><i class="fab fa-twitter"></i></a>
                            <a href="https://www.facebook.com/"><i class="fab fa-facebook-f"></i></a>
                            <a href="https://www.youtube.com/"><i class="fab fa-youtube"></i></a>
                            <a href="https://www.instagram.com/"><i class="fab fa-instagram"></i></a>
                            <a href="https://www.linkedin-in.com/"><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                </div>
                </div>
            </div>
            </div>
        </div>
        <div class="container footer-menu">
            <div class="f-menu">
                <a href="#">Terms of use</a>
                <a href="#">Privacy policy</a>
                <a href="#">Cookies</a>
                <a href="#">Help</a>
                <a href="#">FQAs</a>
            </div>
        </div>
        <div class="container copyright">
            <div class="row">
                <div class="col-md-6">
                    <p>CopyRight&copy; All Right Reserved.</p>
                </div>
                <div class="col-md-6">
                    <p>Designed By FAIZAN VAYANI</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->

<!-- script start -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="JS/owl.carousel.min.js"></script>
<!-- script end -->
    
</body>
</html>