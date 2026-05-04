<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="css/style.css">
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
        <form class="d-flex" role="search" action="search_results.php" method="GET">
    <input class="form-control me-2 rounded-pill" type="search" name="query" placeholder="Search books...">
    <button class="btn btn-outline-primary rounded-pill" type="submit">Search</button>
</form>
            </div>
        </div>
    </nav>

 

    <header class="bg-white text-dark text-center py-5 shadow">
        <div class="container py-5">
            <h1 class="display-4 fw-bold mb-3">Explore the World of Engineering</h1>
            <p class="lead mb-4 mx-auto" style="max-width: 750px;">
                Discover a comprehensive collection of essential books for Diploma and CSE students. 
                Find high-quality academic resources to boost your engineering career today.
            </p>
            
    </header>

    <section id="collections" class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Our Top Collections</h2>
                <hr class="mx-auto" style="width: 60px; height: 3px; background-color: #0d6efd; opacity: 1;">
            </div>

            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 border-0 shadow-sm p-4 rounded-4">
                        <h5 class="fw-bold mb-4 text-warning">⭐ Top Rated</h5>
                        <div class="d-flex align-items-center mb-3">
                            <img src="images/book1.png" class="rounded shadow-sm" style="width: 55px; height: 75px; object-fit: cover;">
                            <div class="ms-3">
                                <h6 class="mb-0 fw-bold small">Data Science 101</h6>
                                <span class="text-primary fw-bold small">$450</span>
                            </div>
                        </div>
                        <hr class="opacity-25">
                        <div class="d-flex align-items-center mb-3">
                            <img src="images/book2.png" class="rounded shadow-sm" style="width: 55px; height: 75px; object-fit: cover;">
                            <div class="ms-3">
                                <h6 class="mb-0 fw-bold small">C++ Guide</h6>
                                <span class="text-primary fw-bold small">$520</span>
                            </div>
                        </div>
                        <hr class="opacity-25">
                        <div class="d-flex align-items-center">
                            <img src="images/book3.png" class="rounded shadow-sm" style="width: 55px; height: 75px; object-fit: cover;">
                            <div class="ms-3">
                                <h6 class="mb-0 fw-bold small">Networking Basics</h6>
                                <span class="text-primary fw-bold small">$680</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 border-0 shadow-sm p-4 rounded-4">
                        <h5 class="fw-bold mb-4 text-success">🔥 Best Sellers</h5>
                        <div class="d-flex align-items-center mb-3">
                            <img src="images/pic1.png" class="rounded shadow-sm" style="width: 55px; height: 75px; object-fit: cover;">
                            <div class="ms-3">
                                <h6 class="mb-0 fw-bold small">Python Masterclass</h6>
                                <span class="text-primary fw-bold small">$390</span>
                            </div>
                        </div>
                        <hr class="opacity-25">
                        <div class="d-flex align-items-center mb-3">
                            <img src="images/pic2.png" class="rounded shadow-sm" style="width: 55px; height: 75px; object-fit: cover;">
                            <div class="ms-3">
                                <h6 class="mb-0 fw-bold small">Clean Code</h6>
                                <span class="text-primary fw-bold small">$850</span>
                            </div>
                        </div>
                        <hr class="opacity-25">
                        <div class="d-flex align-items-center">
                            <img src="images/pic3.png" class="rounded shadow-sm" style="width: 55px; height: 75px; object-fit: cover;">
                            <div class="ms-3">
                                <h6 class="mb-0 fw-bold small">The Pragmatic Pro</h6>
                                <span class="text-primary fw-bold small">$720</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 border-0 shadow-sm p-4 rounded-4">
                        <h5 class="fw-bold mb-4 text-primary">🆕 New Arrivals</h5>
                        <div class="d-flex align-items-center mb-3">
                            <img src="images/pic4.png" class="rounded shadow-sm" style="width: 55px; height: 75px; object-fit: cover;">
                            <div class="ms-3">
                                <h6 class="mb-0 fw-bold small">Cyber Security</h6>
                                <span class="text-primary fw-bold small">$900</span>
                            </div>
                        </div>
                        <hr class="opacity-25">
                        <div class="d-flex align-items-center mb-3">
                            <img src="images/pic5.png" class="rounded shadow-sm" style="width: 55px; height: 75px; object-fit: cover;">
                            <div class="ms-3">
                                <h6 class="mb-0 fw-bold small">Blockchain Intro</h6>
                                <span class="text-primary fw-bold small">$550</span>
                            </div>
                        </div>
                        <hr class="opacity-25">
                        <div class="d-flex align-items-center">
                            <img src="images/pic6.png" class="rounded shadow-sm" style="width: 55px; height: 75px; object-fit: cover;">
                            <div class="ms-3">
                                <h6 class="mb-0 fw-bold small">Artificial Intel</h6>
                                <span class="text-primary fw-bold small">$610</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-light shadow-sm mt-5">
        <div class="container">
            <div class="row align-items-center p-4 bg-white rounded-4 shadow-sm text-dark">
                <div class="col-lg-7">
                    <h3 class="fw-bold mb-1">Get 20% Discount on Your First Order!</h3>
                    <p class="mb-lg-0 text-muted">Subscribe to our newsletter for latest updates and offers.</p>
                </div>
                <div class="col-lg-5">
                    <div class="input-group">
                        <input type="email" class="form-control rounded-start-pill border-1" placeholder="Enter your email">
                        <button class="btn btn-dark rounded-end-pill px-4" type="button">Subscribe</button>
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