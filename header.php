 <!-- header area -->
 <header class="header">
     <div class="main-navigation">
         <nav class="navbar navbar-expand-lg">
             <div class="container position-relative">
                 <a class="navbar-brand" href="index.php">
                     <img src="assets/img/logo/logo-light.png" class="logo-display" alt="logo">
                     <img src="assets/img/logo/logo.png" class="logo-scrolled" alt="logo">
                 </a>
                 <div class="mobile-menu-right">
                     <!-- <div class="search-btn">
                         <button type="button" class="nav-right-link search-box-outer"><i class="far fa-search"></i></button>
                     </div> -->
                     <!-- <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                         data-bs-target="#main_nav" aria-expanded="false" aria-label="Toggle navigation">
                         <span class="navbar-toggler-mobile-icon"><i class="far fa-bars"></i></span>
                     </button> -->
                     <button class="ax-mobile-toggle" type="button"
                         data-bs-toggle="collapse"
                         data-bs-target="#main_nav"
                         aria-controls="main_nav"
                         aria-expanded="false"
                         aria-label="Toggle navigation">

                         <span class="ax-toggle-lines">
                             <span class="ax-toggle-line"></span>
                             <span class="ax-toggle-line"></span>
                             <span class="ax-toggle-line"></span>
                         </span>

                     </button>

                     <style>
                         /* ==========================================
   ALUMATRIX EXIM - MOBILE NAVBAR TOGGLE
========================================== */

                         .ax-mobile-toggle {
                             display: none;
                             width: 46px;
                             height: 46px;
                             padding: 0;
                             border: 1px solid #FFAA00;
                             border-radius: 5px;
                             background: #111111;
                             align-items: center;
                             justify-content: center;
                             cursor: pointer;
                             outline: none;
                             box-shadow: none;
                             transition: all 0.3s ease;
                         }

                         .ax-mobile-toggle:hover {
                             background: #FFAA00;
                             border-color: #FFAA00;
                         }

                         .ax-toggle-lines {
                             width: 23px;
                             height: 18px;
                             display: flex;
                             flex-direction: column;
                             justify-content: space-between;
                             position: relative;
                         }

                         .ax-toggle-line {
                             display: block;
                             width: 23px;
                             height: 2px;
                             border-radius: 5px;
                             background: #FFAA00;
                             transition: all 0.3s ease;
                         }

                         .ax-mobile-toggle:hover .ax-toggle-line {
                             background: #111111;
                         }

                         /* Active Toggle - Cross Icon */

                         .ax-mobile-toggle[aria-expanded="true"] .ax-toggle-line:nth-child(1) {
                             transform: translateY(8px) rotate(45deg);
                         }

                         .ax-mobile-toggle[aria-expanded="true"] .ax-toggle-line:nth-child(2) {
                             opacity: 0;
                             transform: translateX(-10px);
                         }

                         .ax-mobile-toggle[aria-expanded="true"] .ax-toggle-line:nth-child(3) {
                             transform: translateY(-8px) rotate(-45deg);
                         }

                         /* Focus */

                         .ax-mobile-toggle:focus,
                         .ax-mobile-toggle:focus-visible {
                             outline: none;
                             box-shadow: 0 0 0 3px rgba(255, 170, 0, 0.2);
                         }

                         /* Mobile Navbar */

                         @media (max-width: 991px) {

                             .ax-mobile-toggle {
                                 display: flex;
                             }

                         }
                     </style>
                     <script>
                         document.addEventListener("DOMContentLoaded", function() {

                             const axToggle = document.querySelector(".ax-mobile-toggle");
                             const axMenu = document.querySelector("#main_nav");

                             if (!axToggle || !axMenu) return;

                             axMenu.addEventListener("show.bs.collapse", function() {
                                 axToggle.setAttribute("aria-expanded", "true");
                             });

                             axMenu.addEventListener("hide.bs.collapse", function() {
                                 axToggle.setAttribute("aria-expanded", "false");
                             });

                         });
                     </script>
                 </div>
                 <div class="collapse navbar-collapse" id="main_nav">
                     <ul class="navbar-nav">
                         <li class="nav-item dropdown">
                             <a class="nav-link  active" href="index.php" data-bs-toggle="#">Home</a>
                             <!-- <ul class="dropdown-menu fade-down">
                                    <li><a class="dropdown-item" href="index.html">Home Page 01</a></li>
                                    <li><a class="dropdown-item" href="index-2.html">Home Page 02</a></li>
                                    <li><a class="dropdown-item" href="index.php">Home</a></li>
                                </ul> -->
                         </li>
                         <li class="nav-item"><a class="nav-link" href="#">About Us</a></li>
                         <!-- <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Services</a>
                                <ul class="dropdown-menu fade-down">
                                    <li><a class="dropdown-item" href="service.html">Services One</a></li>
                                    <li><a class="dropdown-item" href="service-2.html">Services Two</a></li>
                                    <li><a class="dropdown-item" href="service-single.html">Service Single</a></li>
                                </ul>
                            </li> -->
                         <li class="nav-item dropdown">
                             <a class="nav-link " href="#" data-bs-toggle="dropdown">Our Services ></a>
                             <ul class="dropdown-menu fade-down" style="height: 400px; overflow-y: auto;">
                                 <li><a class="dropdown-item" href="#">Slim Sliding Doors</a></li>
                                 <li><a class="dropdown-item" href="#">Lift & Slide Doors</a></li>
                                 <li><a class="dropdown-item" href="#">Bi-Fold Doors</a></li>
                                 <li><a class="dropdown-item" href="#">Casement Windows</a></li>
                                 <li><a class="dropdown-item" href="#">Tilt & Turn Windows</a></li>
                                 <li><a class="dropdown-item" href="#">Sliding Windows</a></li>
                                 <li><a class="dropdown-item" href="#">Thermal Break Systems</a></li>
                                 <li><a class="dropdown-item" href="#">Minimal Frame Systems</a></li>
                                 <li><a class="dropdown-item" href="#">Curtain Wall Systems</a></li>
                                 <li><a class="dropdown-item" href="#">Aluminium Partitions</a></li>
                                 <li><a class="dropdown-item" href="#">Aluminium Glass Railings</a></li>
                                 <li><a class="dropdown-item" href="#">Skylight Systems</a></li>
                                 <!-- <li class="dropdown-submenu">
                                        <a class="dropdown-item dropdown-toggle" href="#">Authentication</a>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item" href="login.html">Login</a></li>
                                            <li><a class="dropdown-item" href="register.html">Register</a></li>
                                            <li><a class="dropdown-item" href="forgot-password.html">Forgot Password</a>
                                            </li>
                                        </ul>
                                    </li> -->
                                 <!-- <li><a class="dropdown-item" href="pricing.html">Pricing Plan</a></li>
                                    <li><a class="dropdown-item" href="faq.html">Faq</a></li>
                                    <li><a class="dropdown-item" href="testimonial.html">Testimonials</a></li>
                                    <li><a class="dropdown-item" href="404.html">404 Error</a></li>
                                    <li><a class="dropdown-item" href="coming-soon.html">Coming Soon</a></li>
                                    <li><a class="dropdown-item" href="terms.html">Terms Of Service</a></li>
                                    <li><a class="dropdown-item" href="privacy.html">Privacy Policy</a></li> -->
                             </ul>
                         </li>
                         <li class="nav-item dropdown">
                             <a class="nav-link" href="#" data-bs-toggle="dropdown">Our Gallery</a>
                             <!-- <ul class="dropdown-menu fade-down">
                                 <li><a class="dropdown-item" href="portfolio.html">Portfolio One</a></li>
                                 <li><a class="dropdown-item" href="portfolio-2.html">Portfolio Two</a></li>
                                 <li><a class="dropdown-item" href="portfolio-single.html">Portfolio Single</a></li>
                             </ul> -->
                         </li>
                         <!-- <li class="nav-item dropdown">
                             <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Blog</a>
                             <ul class="dropdown-menu fade-down">
                                 <li><a class="dropdown-item" href="blog.html">Blog</a></li>
                                 <li><a class="dropdown-item" href="blog-single.html">Blog Single</a></li>
                             </ul>
                         </li> -->
                         <li class="nav-item"><a class="nav-link" href="#">Documents</a></li>
                         <li class="nav-item"><a class="nav-link" href="#">Contact Us</a></li>
                     </ul>
                     <div class="nav-right">
                         <!-- <div class="search-btn">
                             <button type="button" class="nav-right-link search-box-outer"><i class="far fa-search"></i></button>
                         </div> -->
                         <div class="nav-right-btn mt-2">
                             <a href="#" class="theme-btn">Get A Quote<i class="fas fa-arrow-right-long"></i></a>
                         </div>
                     </div>
                 </div>
             </div>
         </nav>
     </div>
 </header>
 <!-- header area end -->


 <!-- popup search -->
 <!-- <div class="search-popup">
     <button class="close-search"><span class="far fa-times"></span></button>
     <form action="#">
         <div class="form-group">
             <input type="search" name="search-field" placeholder="Search Here..." required>
             <button type="submit"><i class="far fa-search"></i></button>
         </div>
     </form>
 </div> -->
 <!-- popup search end -->