<?php
include("connection.php");

if(isset($_POST['submit'])){

    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "INSERT INTO user (username, email, password) 
            VALUES ('$username', '$email', '$password')";

    if(mysqli_query($conn, $sql)){
        echo "Message Sent Successfully";
    } else {
        echo "Failed";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Book Shop</title>

<link rel="stylesheet" href="css/style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body style="background-color:#F5F5F5;">

<!-- NAVBAR -->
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


<!-- HEADER -->
<header class="text-center py-5">
    <h1 class="fw-bold">Contact Us</h1>
    <p>We are available 24/7</p>
</header>

<!-- CONTACT FORM -->
<div class="container py-5">
<div class="row g-4">

<div class="col-lg-7">
<div class="card p-4">

<h3>Send Message</h3>

<form method="POST">

<div class="mb-3">
<label>Full Name</label>
<input type="text" name="username" class="form-control">
</div>

<div class="mb-3">
<label>Email</label>
<input type="email" name="email" class="form-control">
</div>

<div class="mb-3">
<label>Password</label>
<input type="password" name="password" class="form-control">
</div>

<button type="submit" name="submit" class="btn btn-primary w-100">
Send Message
</button>

</form>

</div>
</div>


        <div class="col-lg-5">
            <div class="card p-4 h-100 bg-white">
                <h3 class="fw-bold mb-4">Quick Connect</h3>
                <div class="d-flex mb-4">
                    <i class="bi bi-geo-alt-fill fs-3 text-primary me-3"></i>
                    <div><h6 class="fw-bold mb-0">Location</h6><small>123 Sector, Dhaka, Bangladesh</small></div>
                </div>
                <div class="d-flex mb-4">
                    <i class="bi bi-telephone-fill fs-3 text-success me-3"></i>
                    <div><h6 class="fw-bold mb-0">Phone</h6><small>+880 123 456 7890</small></div>
                </div>
                <div class="d-flex mb-4">
                    <i class="bi bi-clock-fill fs-3 text-warning me-3"></i>
                    <div><h6 class="fw-bold mb-0">Office Hours</h6><small>Sat - Thu: 9 AM - 6 PM</small></div>
                </div>
                <hr>
                <h6 class="fw-bold mb-3">Join our Community</h6>
                <div class="d-flex gap-2">
                    <a href="#" class="btn btn-outline-primary rounded-circle"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="btn btn-outline-danger rounded-circle"><i class="bi bi-youtube"></i></a>
                    <a href="#" class="btn btn-outline-success rounded-circle"><i class="bi bi-whatsapp"></i></a>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="faq-section mb-5">
    <div class="container">
        <h2 class="text-center fw-bold mb-5">Frequently Asked Questions</h2>
        <div class="accordion shadow-sm rounded-4 overflow-hidden" id="faqAccordion">
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#q1">
                        What is the admission procedure?
                    </button>
                </h2>
                <div id="q1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                    <div class="accordion-body text-tertiary">
                        You can apply online through our Admission page or visit our campus directly with your previous academic certificates.
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#q2">
                        Do you provide job placement support?
                    </button>
                </h2>
                <div id="q2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body text-muted">
                        Yes, we have a dedicated career cell that helps students with internships and job placements in leading engineering firms.
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="container mb-5">
    <div class="newsletter-section text-center shadow-sm">
        <h3 class="fw-bold">Subscribe to our Newsletter</h3>
        <p class="text-muted mb-4">Stay updated with our latest courses and scholarship news.</p>
        <form class="d-flex justify-content-center px-3">
            <div class="input-group" style="max-width: 500px;">
                <input type="email" class="form-control rounded-start-pill ps-4" placeholder="Your Email Address">
                <button class="btn btn-dark rounded-end-pill px-4 fw-bold" type="button">Subscribe</button>
            </div>
        </form>
    </div>
</div>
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