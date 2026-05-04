<?php
// ১. সেশন এবং আউটপুট বাফারিং শুরু
ob_start();
session_start();

// ২. সিকিউরিটি চেক
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header("Location: login.php");
    exit(); 
}

include("connection.php");

// ৩. ডিলিট লজিক
if(isset($_GET['delete_id'])){
    $id = $_GET['delete_id'];
    $delete_query = "DELETE FROM bk WHERE id = $id";
    if(mysqli_query($conn, $delete_query)){
        header("Location: add.php"); 
        exit();
    }
}

// ৪. কাউন্ট ফাংশন: ড্যাশবোর্ডের জন্য ডাটা আনা (ফিক্সড অংশ)

// মোট বই কতগুলো আছে
$total_query = "SELECT COUNT(*) as total FROM bk";
$total_res = mysqli_query($conn, $total_query);
$total_books = mysqli_fetch_assoc($total_res)['total'];

// স্টুডেন্টদের পাঠানো রিকোয়েস্টের সংখ্যা বের করা
// এখানে আমরা $my_borrowed ভেরিয়েবলটি ডিক্লেয়ার করলাম
$borrow_query = "SELECT COUNT(*) as borrowed FROM book_request";
$borrow_res = mysqli_query($conn, $borrow_query);

if($borrow_res){
    $my_borrowed = mysqli_fetch_assoc($borrow_res)['borrowed'];
} else {
    $my_borrowed = 0; // যদি টেবিল না থাকে বা এরর হয় তবে ০ দেখাবে
}

// ৫. বইয়ের লিস্ট দেখানোর জন্য কুয়েরি
$query = "SELECT * FROM bk ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Library | Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f7f6; }
        .card { border: none; transition: 0.3s; }
        .card:hover { transform: translateY(-5px); }
        .stats-card { border-radius: 15px; border-left: 5px solid; }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">📚 Library Admin</a>
        <div class="ms-auto">
            <a href="add.php" class="btn btn-warning btn-sm mx-1">Add New Book</a>
            <a href="logout.php" class="btn btn-danger btn-sm mx-1">Logout</a>
        </div>
    </div>
</nav>

<div class="container py-5">
    
    <!-- ✅ ড্যাশবোর্ড স্ট্যাটাস কার্ডস -->
    <div class="row mb-5">
        <!-- Total Books Card -->
        <div class="col-md-6 mb-3">
            <div class="card stats-card shadow-sm p-4 bg-white" style="border-left-color: #0d6efd;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted text-uppercase small">Total Books</h6>
                        <h2 class="fw-bold mb-0"><?php echo $total_books; ?></h2>
                    </div>
                    <div class="bg-primary bg-opacity-10 p-3 rounded">🔵</div>
                </div>
            </div>
        </div>

        <!-- Borrowed Books Card -->
        <div class="col-md-6 mb-3">
            <div class="card stats-card shadow-sm p-4 bg-white" style="border-left-color: #198754;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted text-uppercase small">Total Requests</h6>
                        <!-- এখন আর Undefined এরর আসবে না -->
                        <h2 class="fw-bold mb-0"><?php echo $my_borrowed; ?></h2>
                    </div>
                    <div class="bg-success bg-opacity-10 p-3 rounded">🟢</div>
                </div>
            </div>
        </div>
    </div>

    <h3 class="fw-bold mb-4">Book Collection Management</h3>

    <!-- ✅ বইয়ের লিস্ট -->
    <div class="row">
        <?php if(mysqli_num_rows($result) > 0) { ?>
            <?php while($row = mysqli_fetch_assoc($result)) { ?>
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm h-100">
                        <img src="images/<?php echo $row['image']; ?>" 
                             class="card-img-top" 
                             style="height: 250px; object-fit: cover;" 
                             alt="Book Cover">
                        
                        <div class="card-body">
                            <h5 class="fw-bold"><?php echo $row['book_name']; ?></h5>
                            <p class="text-muted mb-2">Author: <?php echo $row['author']; ?></p>
                            
                            <div class="d-grid gap-2 d-md-flex justify-content-md-between mt-3">
                                <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-primary btn-sm flex-grow-1">Edit</a>
                                <a href="?delete_id=<?php echo $row['id']; ?>" 
                                   class="btn btn-danger btn-sm flex-grow-1"
                                   onclick="return confirm('আপনি কি নিশ্চিত?')">Delete</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
        <?php } else { ?>
            <div class="col-12 text-center py-5">
                <p class="text-muted">কোনো বই খুঁজে পাওয়া যায়নি।</p>
            </div>
        <?php } ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>