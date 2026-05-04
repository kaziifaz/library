<?php
session_start();
include("connection.php");
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 🔐 স্টুডেন্ট লগইন চেক
if (!isset($_SESSION['student_logged_in']) || $_SESSION['student_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

// সেশন থেকে স্টুডেন্ট আইডি নেওয়া
$student_id = $_SESSION['student_id'] ?? 0;

// 📊 ডাটা গণনার ফাংশন
function getCount($conn, $table, $condition = "1") {
    $sql = "SELECT COUNT(*) as total FROM $table WHERE $condition";
    $res = mysqli_query($conn, $sql);
    return ($res) ? mysqli_fetch_assoc($res)['total'] : 0;
}

// 📂 ডাটা সংগ্রহ
$total_books = getCount($conn, "bk"); 

// এখানে 'AND status = 'collected'' অংশটি সরিয়ে দেওয়া হয়েছে যাতে রিকোয়েস্ট করলেই সংখ্যা বাড়ে
$my_borrowed = getCount($conn, "book_request", "student_id = '$student_id'");

// সাম্প্রতিক ৩টি বই দেখানো
$recent = mysqli_query($conn, "SELECT * FROM bk ORDER BY id DESC LIMIT 3");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .navbar { background-color: #212529 !important; } /* অ্যাডমিন পেজের মত ডার্ক */
        .stat-card { border-radius: 10px; border-left: 5px solid #0d6efd; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">EduLib Student</a>
        <div class="ms-auto">
            <a href="student.php" class="btn btn-outline-light btn-sm active">Dashboard</a>
            <a href="logout.php" class="btn btn-danger btn-sm ms-2">Logout</a>
        </div>
    </div>
</nav>

<div class="container py-5">
    <h2 class="mb-4">Welcome, <?php echo $_SESSION['student_name'] ?? 'Scholar'; ?>!</h2>
    
    <div class="row g-4 mb-5 text-center">
        <div class="col-md-6">
            <div class="card stat-card p-4 bg-white">
                <h6 class="text-muted small">Total Library Books</h6>
                <h2 class="fw-bold"><?php echo $total_books; ?></h2>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card stat-card p-4 bg-white" style="border-left-color: #198754;">
                <h6 class="text-muted small">My Borrowed Books</h6>
                <h2 class="fw-bold"><?php echo $my_borrowed; ?></h2>
            </div>
        </div>
    </div>

    <!-- Recent Books Section -->
    <h4 class="fw-bold mb-3">New Arrivals</h4>
    <div class="row g-4">
        <?php while($row = mysqli_fetch_assoc($recent)) { ?>
            <div class="col-md-4">
                <div class="card h-100 shadow-sm">
                    <img src="images/<?php echo $row['image']; ?>" class="card-img-top" style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <h5 class="fw-bold"><?php echo $row['book_name']; ?></h5>
                        <p class="text-muted small">Author: <?php echo $row['author']; ?></p>
                        <form action="borrow_process.php" method="POST">
                            <input type="hidden" name="book_id" value="<?php echo $row['id']; ?>">
                            <button type="submit" name="borrow_btn" class="btn btn-primary w-100 btn-sm">Borrow Request</button>
                        </form>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</div>

</body>
</html>