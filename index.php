<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Shop</title>
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    	/* মাউস (Hover) করলে ড্রপডাউন মেনু দেখানোর জন্য */
@media (min-width: 992px) {
    .custom-dropdown:hover .dropdown-menu {
        display: block !important;
        margin-top: 0; 
    }
}

/* মোবাইল ভার্সনে ড্রপডাউন ঠিক রাখার জন্য */
@media (max-width: 991px) {
    .custom-dropdown .dropdown-menu {
        display: block;
        position: static;
        float: none;
    }
}
    </style>
</head>
<body style="background-color: #F5F5F5;">

    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold text-dark" href="#">BOOK LIBRARY</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="about.php">about</a></li>
                     <li class="nav-item"><a class="nav-link" href="blocks.php">blocks</a></li>
                      <li class="nav-item"><a class="nav-link" href="contact.php">contact</a></li>
                       
                   <li class="nav-item dropdown custom-dropdown">
    <a class="nav-link" href="pages.php">
        Pages
    </a>
    <ul class="dropdown-menu">
        <li><a class="dropdown-item" href="all-books.php">All Books</a></li>
        <li><a class="dropdown-item" href="catagories.php">Categories</a></li>
        <li><a class="dropdown-item" href="best-sellers.php">Best Sellers</a></li>
        <li><hr class="dropdown-divider"></li>
        <li><a class="dropdown-item" href="request-books.php">Request a Book</a></li>
        <li><a class="dropdown-item" href="faq.php">FAQ</a></li>
    </ul>
</li>
           </ul>
       </li>
                </ul>
                <div class="d-flex ms-lg-3">
    <a href="admin.php" class="btn btn-dark btn-sm me-2">Admin Portal</a>
    <a href="student.php" class="btn btn-outline-primary btn-sm">Student Portal</a>
</div>
            <form class="d-flex" role="search" action="search_results.php" method="GET">
    <input class="form-control me-2 rounded-pill" type="search" name="query" placeholder="Search books...">
    <button class="btn btn-outline-primary rounded-pill" type="submit">Search</button>
</form>
            </div>
        </div>
    </nav>

    <section class="banner py-5" style="background-color: #F5F5F5;">
        <div class="container">
            <div id="bannerCarousel" class="carousel " data-bs-ride="carousel">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <div class="row align-items-center g-0">
                            <div class="col-lg-5 text-start">
                                <div class="p-5">
                                    <h1 class="fw-bold">YOUR HEART IS THE SEA</h1>
                                    <p class="text-muted lead">Limited stock available stock it now</p>
                                    <a href="#" class="btn btn-danger btn-lg">shop collection</a>
                                </div>
                            </div>
                            <div class="col-lg-7">
                                <img src="images/book3.png" class="d-block w-100" alt="Book 1" style="height: 500px; object-fit: cover;">
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="row align-items-center g-0">
                            <div class="col-lg-5 text-start">
                                <div class="p-5">
                                    <h1 class="fw-bold">THE FINE PRINT</h1>
                                    <p class="text-muted lead">Best offer 30% grab it now</p>
                                    <a href="#" class="btn btn-success btn-lg">shop collection</a>
                                </div>
                            </div>
                            <div class="col-lg-7">
                                <img src="images/book2.png" class="d-block w-100" alt="Book 2" style="height: 500px; object-fit: cover;">
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="row align-items-center g-0">
                            <div class="col-lg-5 text-start">
                                <div class="p-5">
                                    <h1 class="fw-bold">HOW INNOVATION WORKS</h1>
                                    <p class="text-muted lead">Discount limited grab it now</p>
                                    <a href="#" class="btn btn-primary btn-lg">shop collection</a>
                                </div>
                            </div>
                            <div class="col-lg-7">
                                <img src="images/book1.png" class="d-block w-100" alt="Book 3" style="height: 500px; object-fit: cover;">
                            </div>
                        </div>
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#bannerCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon bg-dark rounded-circle" aria-hidden="true"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#bannerCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon bg-dark rounded-circle" aria-hidden="true"></span>
                </button>
            </div>
        </div>
    </section>

    <section class="services py-4">
        <div class="container">
              <div class="text-center mb-5">
                <h2 class="fw-bold">Our service</h2>
            </div>
            <div class="row g-4 text-center">
                <div class="col-md-4">
                     
                    <div class="p-4 shadow-sm rounded bg-white h-100 border-bottom border-primary border-3">
                        <div class="mb-3"><span style="font-size: 3rem;">🚚</span></div>
                        <h5 class="fw-bold">Free Shipping</h5>
                        <p class="text-muted mb-0">Free delivery on all orders over $1000.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-4 shadow-sm rounded bg-white h-100 border-bottom border-success border-3">
                        <div class="mb-3"><span style="font-size: 3rem;">💳</span></div>
                        <h5 class="fw-bold">Secure Payment</h5>
                        <p class="text-muted mb-0">100% safe and secure payment gateway.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-4 shadow-sm rounded bg-white h-100 border-bottom border-warning border-3">
                        <div class="mb-3"><span style="font-size: 3rem;">🎧</span></div>
                        <h5 class="fw-bold">24/7 Support</h5>
                        <p class="text-muted mb-0">We are here to help you anytime.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Our Collection</h2>
            </div>
            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
                <div class="col">
                    <div class="card h">
                        <img src="images/pic2.png" class="card-img-top w-100" alt="Book 1" style="height: 300px; object-fit: cover;">
                        <div class="card-body text-center">
                            <h6 class="fw-bold">Card 1</h6>
                            <p class="small text-muted">This book is so useful for learning about money management.</p>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card ">
                        <img src="images/pic1.png" class="card-img-top w-100" alt="Book 2" style="height: 300px; object-fit: cover;">
                        <div class="card-body text-center">
                            <h6 class="fw-bold">Card 2</h6>
                            <p class="small text-muted">A great resource for financial education and growth.</p>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card ">
                        <img src="images/pic3.png" class="card-img-top w-100" alt="Book 3" style="height: 300px; object-fit: cover;">
                        <div class="card-body text-center">
                            <h6 class="fw-bold">Card 3</h6>
                            <p class="small text-muted">Learn how to build wealth effectively and safely.</p>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card ">
                        <img src="images/pic4.png" class="card-img-top w-100" alt="Book 4" style="height: 300px; object-fit: cover;">
                        <div class="card-body text-center">
                            <h6 class="fw-bold">Card 4</h6>
                            <p class="small text-muted">Understand the value of money with this amazing read.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
     <section class="services py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Our Categories</h2>
            <p class="text-muted">Explore books by your interest</p>
        </div>
        <div class="row g-4 text-center">
            <div class="col-md-4">
                <div class="p-4 shadow-sm rounded bg-white h-100 border-bottom border-primary border-3">
                    <div class="category-icon-wrapper mx-auto mb-3">
                        <span class="emoji-icon">⚙️</span>
                    </div>
                    <h4 class="fw-bold">Engineering</h4>
                    <p class="text-muted">120+ Books Available</p>
                    <a href="#" class="btn btn-outline-primary btn-sm rounded-pill px-4">View All</a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="p-4 shadow-sm rounded bg-white h-100 border-bottom border-success border-3">
                    <div class="category-icon-wrapper mx-auto mb-3">
                        <span class="emoji-icon">💻</span>
                    </div>
                    <h4 class="fw-bold">Programming</h4>
                    <p class="text-muted">85+ Books Available</p>
                    <a href="#" class="btn btn-outline-success btn-sm rounded-pill px-4">View All</a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="p-4 shadow-sm rounded bg-white h-100 border-bottom border-warning border-3">
                    <div class="category-icon-wrapper mx-auto mb-3">
                        <span class="emoji-icon">📈</span>
                    </div>
                    <h4 class="fw-bold">Finance</h4>
                    <p class="text-muted">90+ Books Available</p>
                    <a href="#" class="btn btn-outline-warning btn-sm rounded-pill px-4">View All</a>
                </div>
            </div>
        </div>
    </div>
</section>
<footer class="footer shadow-sm rounded bg-white h-100 border-bottom border-warning border-3 py-5">
    <div class="container text-center">
        <div class="row">
            <div class="col-md-4">
                <h5>About Us</h5>
                <p class="small">We provide the best resources and books for engineers and students to help them grow.</p>
            </div>
            
            <div class="col-md-4">
                <h5>Quick Links</h5>
                <ul class="list-unstyled">
                    <li><a href="#" class="small text-secondary">Privacy Policy</a></li>
                    <li><a href="#" class="small text-secondary">Terms of Service</a></li>
                </ul>
            </div>
            
            <div class="col-md-4">
                <h5>Contact Info</h5>
                <p class="small">📍 Dhaka, Bangladesh<br>📞 +880 123 456789</p>
            </div>
        </div>
        
        <hr class="bg-secondary">
        
        <p class="mb-0 small text-secondary">&copy; 2026 Ifaz. All rights reserved.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>



</body>
</html>