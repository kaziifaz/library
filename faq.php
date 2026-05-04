<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Shop | Ifaz</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #F5F5F5; }
        
        /* মাউস নিলেই ড্রপডাউন ওপেন হওয়ার জন্য */
        @media (min-width: 992px) {
            .custom-dropdown:hover .dropdown-menu {
                display: block !important;
                margin-top: 0;
            }
        }

        .book-card {
            transition: transform 0.3s ease;
            border-radius: 12px;
        }
        .book-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
        }
    </style>
</head>
<body>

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
     <div class="container mt-5">
        <div class="text-center mb-5">
            <h1 class="fw-bold">All Engineering Books</h1>
            <p class="text-muted">Browse our extensive collection of diploma and CSE resources.</p>
            <hr class="mx-auto" style="width: 60px; height: 4px; background-color: #0d6efd; opacity: 1;">
        </div>
<div class="row g-4">

    <!-- Python -->
    <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="card h-100 border-0 shadow-sm book-card text-center p-3">
            <img src="images/book1.png" class="card-img-top mx-auto" style="height: 200px;">
            <div class="card-body">
                <span class="badge bg-light text-primary mb-2">CSE</span>
                <h6 class="fw-bold">Python</h6>
                <p class="text-primary fw-bold">$350</p>
                <a href="details.php?subject=python" class="btn btn-primary btn-sm w-100 rounded-pill">Details</a>
            </div>
        </div>
    </div>

    <!-- Ruby -->
    <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="card h-100 border-0 shadow-sm book-card text-center p-3">
            <img src="images/book2.png" class="card-img-top mx-auto" style="height: 200px;">
            <div class="card-body">
                <span class="badge bg-light text-success mb-2">CSE</span>
                <h6 class="fw-bold">Ruby</h6>
                <p class="text-primary fw-bold">$420</p>
                <a href="details.php?subject=ruby" class="btn btn-primary btn-sm w-100 rounded-pill">Details</a>
            </div>
        </div>
    </div>

    <!-- C++ -->
    <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="card h-100 border-0 shadow-sm book-card text-center p-3">
            <img src="images/pic2.png" class="card-img-top mx-auto" style="height: 200px;">
            <div class="card-body">
                <span class="badge bg-light text-success mb-2">CSE</span>
                <h6 class="fw-bold">C++</h6>
                <p class="text-primary fw-bold">$420</p>
                <a href="details.php?subject=cpp" class="btn btn-primary btn-sm w-100 rounded-pill">Details</a>
            </div>
        </div>
    </div>

    <!-- Java -->
    <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="card h-100 border-0 shadow-sm book-card text-center p-3">
            <img src="images/pic4.png" class="card-img-top mx-auto" style="height: 200px;">
            <div class="card-body">
                <span class="badge bg-light text-success mb-2">CSE</span>
                <h6 class="fw-bold">Java</h6>
                <p class="text-primary fw-bold">$420</p>
                <a href="details.php?subject=java" class="btn btn-primary btn-sm w-100 rounded-pill">Details</a>
            </div>
        </div>
    </div>

</div>
</div> 
    <body>
    <div class="container mt-5">
        <div class="text-center mb-5">
            <h1 class="fw-bold">Frequently Asked Questions</h1>
            <p class="text-muted">Quick answers to common questions about our library.</p>
            <hr class="mx-auto" style="width: 60px; height: 4px; background-color: #0d6efd; opacity: 1;">
        </div>

        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="accordion shadow-sm" id="libraryFAQ">
                    <div class="accordion-item shadow-sm">
                        <h2 class="accordion-header">
                            <button class="accordion-button fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#q1">
                                How can I download the PDF?
                            </button>
                        </h2>
                        <div id="q1" class="accordion-collapse collapse show" data-bs-parent="#libraryFAQ">
                            <div class="accordion-body">
                                Select any book from 'All Books', click on 'Details', and you will find the download button there.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item shadow-sm">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#q2">
                                Is there any registration fee?
                            </button>
                        </h2>
                        <div id="q2" class="accordion-collapse collapse" data-bs-parent="#libraryFAQ">
                            <div class="accordion-body">
                                No, all engineering resources on this platform are currently free for diploma students.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item shadow-sm">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#q3">
                                How often are books updated?
                            </button>
                        </h2>
                        <div id="q3" class="accordion-collapse collapse" data-bs-parent="#libraryFAQ">
                            <div class="accordion-body">
                                We update our collection weekly with new syllabus-based books and previous year questions.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>```

    
