<?php
ob_start();
session_start();

/** 
 * সিকিউরিটি চেক:
 * login.php থেকে 'is_admin' সেট না থাকলে সরাসরি login.php-তে পাঠিয়ে দেবে।
 */
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header("Location: login.php");
    exit(); 
}

include("connection.php");
$msg = ""; 

if(isset($_POST['submit'])){
    $book_name   = mysqli_real_escape_string($conn, $_POST['book_name']);
    $author_name = mysqli_real_escape_string($conn, $_POST['author']); 
    $catagory    = isset($_POST['catagory']) ? mysqli_real_escape_string($conn, $_POST['catagory']) : '';
    $description = isset($_POST['description']) ? mysqli_real_escape_string($conn, $_POST['description']) : '';

    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
        $file_name = $_FILES['image']['name'];
        $tmp_name  = $_FILES['image']['tmp_name'];
        $new_name  = time() . "_" . $file_name;
        $folder    = "images/" . $new_name;

        if (!is_dir('images')) {
            mkdir('images', 0777, true);
        }

        if(move_uploaded_file($tmp_name, $folder)){
            // ডাটাবেস টেবিল 'bk' এবং কলাম 'author'
            $sql = "INSERT INTO bk (book_name, author, catagory, description, image)
                    VALUES ('$book_name', '$author_name', '$catagory', '$description', '$new_name')";

            if(mysqli_query($conn, $sql)){
                $msg = "<div class='alert alert-success mt-3 shadow-sm'>বইটি সফলভাবে সেভ হয়েছে!</div>";
            } else {
                $msg = "<div class='alert alert-danger mt-3 shadow-sm'>ডাটাবেস এরর: " . mysqli_error($conn) . "</div>";
            }
        } else {
            $msg = "<div class='alert alert-danger mt-3 shadow-sm'>ভুল: ইমেজ আপলোড ব্যর্থ।</div>";
        }
    } else {
        $msg = "<div class='alert alert-danger mt-3 shadow-sm'>ভুল: ছবি সিলেক্ট করুন।</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Portal | Add Book</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .card { border: none; border-radius: 15px; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#"><i class="fas fa-book-reader me-2"></i>EduLib</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <div class="ms-auto">
                <a href="dashboard.php" class="btn btn-outline-primary btn-sm me-2">Browse Books</a>
                <a href="add.php" class="btn btn-outline-primary btn-sm me-2">add books</a>
                <a href="mybook.php" class="btn btn-outline-secondary btn-sm me-2">My History</a>
                <a href="logout.php" class="btn btn-secondary btn-sm shadow-sm"><i class="fas fa-sign-out-alt"></i> Logout</a>
                  <a href="manage.php" class="btn btn-dark btn-sm shadow-sm"><i class="fas fa-sign-out-alt"></i> manage</a>
                  <a href="return.php" class="btn btn-light btn-sm shadow-sm"><i class="fas fa-sign-out-alt"></i> return</a>
                   
            </div>
        </div>
    </div>
</nav>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card shadow p-4">
                <h3 class="text-center mb-4 text-primary fw-bold">Add New Book</h3>
                <?php echo $msg; ?>
                <form method="POST" enctype="multipart/form-data" class="mt-3">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Book Name</label>
                        <input type="text" name="book_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Author Name</label>
                        <input type="text" name="author" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Category</label>
                        <input type="text" name="catagory" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Description</label>
                        <textarea name="description" class="form-control" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Book Image</label>
                        <input type="file" name="image" class="form-control" required accept="image/*">
                    </div>
                    <button type="submit" name="submit" class="btn btn-primary w-100 py-2 fw-bold">Add Book</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>