<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book shop</title>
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
<body>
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
        <form class="d-flex" role="search" action="search_results.php" method="GET">
    <input class="form-control me-2 rounded-pill" type="search" name="query" placeholder="Search books...">
    <button class="btn btn-outline-primary rounded-pill" type="submit">Search</button>
</form>
            </div>
        </div>
    </nav>
    <section class="py-5" style="background-color: #e9ecef; border-radius: 20px; margin: 20px 0;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4">
                <div class="p-lg-5 p-3">
                    <span class="badge bg-danger mb-3 px-3 py-2 rounded-pill">Special Offer</span>
                    <h2 class="fw-bold text-primary display-5">30% Discount on all items. Hurry Up!</h2>
                    <p class="text-muted lead mt-3">
                        Grab your favorite engineering, programming, and academic books at an unbeatable price. Whether you're upgrading your skills or preparing for exams, now is the perfect time to build your library.
                    </p>
                    
                    <div class="mt-4">
                        <a href="#" class="btn btn-primary btn-lg px-5 rounded-pill shadow">Shop Now</a>
                        <p class="small text-danger mt-3 fw-bold">* Offer valid until stocks last!</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 text-end">
                <img src="images/banner.png" class="img-fluid floating-animation" alt="Discount Offer" style="max-height: 400px;">
            </div>
        </div>
    </div>
</section>
<section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h6 class="text-primary fw-bold text-uppercase">Our Services</h6>
                <h2 class="fw-bold">Why Choose Ifaz Bookshop?</h2>
            </div>
            <div class="row g-4 justify-content-center">
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm p-4 text-center rounded-4 transition-hover">
                        <div class="mb-3 text-primary" style="font-size: 2.5rem;">📚</div>
                        <h5 class="fw-bold">Fast Delivery</h5>
                        <p class="text-muted small">We ensure your engineering resources reach your doorstep within 24-48 hours across Bangladesh.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm p-4 text-center rounded-4 transition-hover">
                        <div class="mb-3 text-success" style="font-size: 2.5rem;">💎</div>
                        <h5 class="fw-bold">Quality Books</h5>
                        <p class="text-muted small">Only authentic and latest editions of academic books are available in our collection.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm p-4 text-center rounded-4 transition-hover">
                        <div class="mb-3 text-danger" style="font-size: 2.5rem;">🎧</div>
                        <h5 class="fw-bold">24/7 Support</h5>
                        <p class="text-muted small">Got questions? Our dedicated support team is here to assist you with your orders anytime.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 ">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="p-5 rounded-4 h-100 shadow-sm border-start border-primary border-5" style="background-color: #f8f9fa;">
                        <h4 class="fw-bold text-primary">Our Mission</h4>
                        <p class="text-muted">Our mission is to democratize education by providing high-quality, authentic, and affordable books to students across Bangladesh. We strive to empower every learner with the resources they need to succeed.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-5 rounded-4 h-100 shadow-sm border-start border-success border-5" style="background-color: #f8f9fa;">
                        <h4 class="fw-bold text-success">Our Vision</h4>
                        <p class="text-muted">To become the nation's premier digital resource hub for technical excellence, fostering a culture where knowledge is just a single click away for every aspiring engineer.</p>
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