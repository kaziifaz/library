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
    </nav>>

    <div class="container mt-5">
    <div class="text-center mb-5">
        <h1 class="fw-bold">All Engineering Books</h1>
        <p class="text-muted">Browse our extensive collection of diploma and CSE resources.</p>
        <hr class="mx-auto" style="width: 60px; height: 4px; background-color: #0d6efd; opacity: 1;">
    </div>

    <div class="row g-4">

        <!-- Book 17 -->
        <div class="col-lg-3 col-md-4 col-sm-6">
            <div class="card h-100 border-0 shadow-sm book-card text-center p-3">
                <img src="images/book1.png" class="card-img-top mx-auto" style="height: 200px;">
                <div class="card-body">
                    <span class="badge bg-light text-primary mb-2">CSE</span>
                    <h6 class="fw-bold">Motion Graphics</h6>
                    <p class="text-primary fw-bold">$350</p>
                    <a href="details.php?subject=motion" class="btn btn-primary btn-sm w-100 rounded-pill">Details</a>
                </div>
            </div>
        </div>

        <!-- Book 18 -->
        <div class="col-lg-3 col-md-4 col-sm-6">
            <div class="card h-100 border-0 shadow-sm book-card text-center p-3">
                <img src="images/book2.png" class="card-img-top mx-auto" style="height: 200px;">
                <div class="card-body">
                    <span class="badge bg-light text-success mb-2">Design</span>
                    <h6 class="fw-bold">Graphics Design</h6>
                    <p class="text-primary fw-bold">$420</p>
                    <a href="details.php?subject=graphics" class="btn btn-primary btn-sm w-100 rounded-pill">Details</a>
                </div>
            </div>
        </div>

        <!-- Book 19 -->
        <div class="col-lg-3 col-md-4 col-sm-6">
            <div class="card h-100 border-0 shadow-sm book-card text-center p-3">
                <img src="images/pic2.png" class="card-img-top mx-auto" style="height: 200px;">
                <div class="card-body">
                    <span class="badge bg-light text-info mb-2">CSE</span>
                    <h6 class="fw-bold">Computer Architecture</h6>
                    <p class="text-primary fw-bold">$420</p>
                    <a href="details.php?subject=architecture" class="btn btn-primary btn-sm w-100 rounded-pill">Details</a>
                </div>
            </div>
        </div>

        <!-- Book 20 -->
        <div class="col-lg-3 col-md-4 col-sm-6">
            <div class="card h-100 border-0 shadow-sm book-card text-center p-3">
                <img src="images/pic3.png" class="card-img-top mx-auto" style="height: 200px;">
                <div class="card-body">
                    <span class="badge bg-light text-dark mb-2">CSE</span>
                    <h6 class="fw-bold">Operating System</h6>
                    <p class="text-primary fw-bold">$420</p>
                    <a href="details.php?subject=system" class="btn btn-primary btn-sm w-100 rounded-pill">Details</a>
                </div>
            </div>
        </div>

    </div>
</div>
    <div class="container py-5">
    
    <div class="text-center mb-5">
        <h2 class="section-title">Search All Books</h2>
        <div class="col-md-6 mx-auto mt-4">
            <div class="input-group mb-3 shadow-sm">
                <input type="text" class="form-control py-3 border-0" placeholder="বই বা লেখকের নাম লিখুন...">
                <button class="btn btn-primary px-4" type="button"><i class="bi bi-search"></i></button>
            </div>
        </div>
    </div>

    <div class="mb-5">
        <h2 class="section-title text-center">New Arrivals</h2>
        <div class="swiper mySwiper shadow-sm mt-4">
            <div class="swiper-wrapper">
                <div class="swiper-slide bg-white text-dark text-center">
                    <div><h3>New CSE Collection 2026</h3><p>Get the latest diploma resources</p></div>
                </div>
                <div class="swiper-slide bg-white text-dark text-center">
                    <div><h3>Civil Engineering Updates</h3><p>New structural analysis books</p></div>
                </div>
                <div class="swiper-slide bg-white text-dark text-center">
                    <div><h3>Limited Edition Authors</h3><p>Special discounts this month</p></div>
                </div>
            </div>
            <div class="swiper-pagination"></div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
    </div>

    <div class="mb-5">
        <h2 class="section-title text-center">Categories</h2>
        <div class="row g-4 text-center mt-2">
            <div class="col-md-3 col-6">
                <div class="p-4 bg-white shadow-sm cat-card">
                    <i class="bi bi-laptop display-6 mb-2"></i>
                    <h5>CSE</h5>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="p-4 bg-white shadow-sm cat-card">
                    <i class="bi bi-building display-6 mb-2"></i>
                    <h5>Civil</h5>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="p-4 bg-white shadow-sm cat-card">
                    <i class="bi bi-lightning-charge display-6 mb-2"></i>
                    <h5>EEE</h5>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="p-4 bg-white shadow-sm cat-card">
                    <i class="bi bi-gear display-6 mb-2"></i>
                    <h5>Mechanical</h5>
                </div>
            </div>
        </div>
    </div>

   <div class="mb-5">
    <h2 class="section-title text-center">Best Sellers</h2>
    <div class="row g-4 mt-2">
        
        <div class="col-lg-3 col-md-4 col-sm-6">
            <div class="card h-100 book-card p-3 shadow-sm border-0">
                <img src="images/pic1.png" class="card-img-top mx-auto" alt="Book" style="height: 200px; object-fit: contain;">
                <div class="card-body text-center">
                    <h6 class="fw-bold mb-1">Advanced Networking</h6>
                    <div class="rating mb-2">
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-half text-warning"></i>
                        <span class="text-muted small">(45 Reviews)</span>
                    </div>
                    <p class="text-primary fw-bold">$450</p>
                    <button class="btn btn-outline-primary btn-sm rounded-pill w-100">Add to Cart</button>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-4 col-sm-6">
            <div class="card h-100 book-card p-3 shadow-sm border-0">
                <img src="images/pic2.png" class="card-img-top mx-auto" alt="Book" style="height: 200px; object-fit: contain;">
                <div class="card-body text-center">
                    <h6 class="fw-bold mb-1">Data Structure</h6>
                    <div class="rating mb-2">
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star text-warning"></i>
                        <span class="text-muted small">(32 Reviews)</span>
                    </div>
                    <p class="text-primary fw-bold">$380</p>
                    <button class="btn btn-outline-primary btn-sm rounded-pill w-100">Add to Cart</button>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-4 col-sm-6">
            <div class="card h-100 book-card p-3 shadow-sm border-0">
                <img src="images/pic3.png" class="card-img-top mx-auto" alt="Book" style="height: 200px; object-fit: contain;">
                <div class="card-body text-center">
                    <h6 class="fw-bold mb-1">Digital Electronics</h6>
                    <div class="rating mb-2">
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                        <span class="text-muted small">(60 Reviews)</span>
                    </div>
                    <p class="text-primary fw-bold">$520</p>
                    <button class="btn btn-outline-primary btn-sm rounded-pill w-100">Add to Cart</button>
                </div>
            </div>
        </div>
         <div class="col-lg-3 col-md-4 col-sm-6">
            <div class="card h-100 book-card p-3 shadow-sm border-0">
                <img src="images/pic3.png" class="card-img-top mx-auto" alt="Book" style="height: 200px; object-fit: contain;">
                <div class="card-body text-center">
                    <h6 class="fw-bold mb-1">Digital Electronics</h6>
                    <div class="rating mb-2">
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                        <span class="text-muted small">(60 Reviews)</span>
                    </div>
                    <p class="text-primary fw-bold">$520</p>
                    <button class="btn btn-outline-primary btn-sm rounded-pill w-100">Add to Cart</button>
                </div>
            </div>
        </div>

    </div> </div> 
  
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Featured Authors</h2>
            <p class="text-muted">Meet the brilliant minds behind our collection</p>
            <hr class="mx-auto" style="width: 50px; height: 3px; background-color: #ffc107; border: none;">
        </div>

        <div class="row g-4">
            
            <div class="col-sm-6 col-lg-3">
                <div class="card text-center shadow-sm border-0 h-100 p-3">
                    <div class="mt-3">
                        <img src="images/auth4.jpeg" class="rounded-circle shadow-sm" style="width: 150px; height: 150px; object-fit: cover;" alt="Humayun Ahmed">
                    </div>
                    <div class="card-body d-flex flex-column">
                        <h6 class="card-title fw-bold mb-1">Humayun Ahmed</h6>
                        <small class="text-primary mb-3">Fiction & Drama</small>
                        <p class="card-text text-muted small">Legendary storyteller and creator of iconic characters like Himu.</p>
                      
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-lg-3">
                <div class="card text-center shadow-sm border-0 h-100 p-3">
                    <div class="mt-3">
                        <img src="images/auth3.jpeg" class="rounded-circle shadow-sm" style="width: 150px; height: 150px; object-fit: cover;" alt="J.K. Rowling">
                    </div>
                    <div class="card-body d-flex flex-column">
                        <h6 class="card-title fw-bold mb-1">J.K. Rowling</h6>
                        <small class="text-primary mb-3">Fantasy & Adventure</small>
                        <p class="card-text text-muted small">The visionary author behind the magical world of Harry Potter.</p>
                   
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-lg-3">
                <div class="card text-center shadow-sm border-0 h-100 p-3">
                    <div class="mt-3">
                        <img src="images/auth2.jpeg" class="rounded-circle shadow-sm" style="width: 150px; height: 150px; object-fit: cover;" alt="Rabindranath Tagore">
                    </div>
                    <div class="card-body d-flex flex-column">
                        <h6 class="card-title fw-bold mb-1">Rabindranath Tagore</h6>
                        <small class="text-primary mb-3">Poetry & Philosophy</small>
                        <p class="card-text text-muted small">Noble laureate poet who reshaped Bengali literature and music.</p>
                      
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-lg-3">
                <div class="card text-center shadow-sm border-0 h-100 p-3">
                    <div class="mt-3">
                        <img src="images/auth1.jpeg" class="rounded-circle shadow-sm" style="width: 150px; height: 150px; object-fit: cover;" alt="Kazi Nazrul Islam">
                    </div>
                    <div class="card-body d-flex flex-column">
                        <h6 class="card-title fw-bold mb-1">Kazi Nazrul Islam</h6>
                        <small class="text-primary mb-3">Poetry & Revolution</small>
                        <p class="card-text text-muted small">Our national Rebel Poet, voice of justice and inspiration.</p>
                     
                    </div>
                </div>
            </div>

        </div> </div> </section>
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

`

---



</div>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>



</body>
</html>