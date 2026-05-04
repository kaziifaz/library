<?php
// ১. সেশন শুরু করা (এটি সবার আগে থাকতে হবে)
session_start();

include("connection.php");

// ২. সিকিউরিটি চেক: সেশন না থাকলে ঢুকতে দেবে না
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo "<div style='color:red; border:2px solid red; padding:20px; text-align:center; font-family:sans-serif;'>";
    echo "<h2>প্রবেশাধিকার নেই!</h2>";
    echo "<p>আপনার ব্রাউজারে সেশন সেট করা নেই।</p>";
    echo "<a href='login.php' style='padding:10px 20px; background:blue; color:white; text-decoration:none; border-radius:5px;'>Login Page-এ যান</a>";
    echo "</div>";
    exit();
}

// ৩. নতুন বই অ্যাড করার লজিক (বাটনের নাম 'add_book' অনুযায়ী চেক করা হয়েছে)
if(isset($_POST['add_book'])){
    $book_name   = mysqli_real_escape_string($conn, $_POST['book_name']);
    $author_name = mysqli_real_escape_string($conn, $_POST['author_name']);
    $catagory    = mysqli_real_escape_string($conn, $_POST['catagory']);
    
    // নোট: আপনার ফর্মে ডেসক্রিপশন এবং ইমেজ ইনপুট নেই, যদি যোগ করেন তবে নিচের কোডটি কাজ করবে
    $description = isset($_POST['description']) ? $_POST['description'] : '';
    
    if(!empty($_FILES['image']['name'])){
        $file_name = $_FILES['image']['name'];
        $tmp_name  = $_FILES['image']['tmp_name'];
        $new_name  = time() . "_" . $file_name;
        $folder    = "images/" . $new_name;
        move_uploaded_file($tmp_name, $folder);
    } else {
        $new_name = ""; // ইমেজ না থাকলে খালি থাকবে
    }

    // ডাটাবেজ ইনসার্ট কুয়েরি
    $insert = "INSERT INTO bk (bookname, author, catagory, description, image) 
               VALUES ('$book_name','$author_name','$catagory','$description','$new_name')";
    
    if(mysqli_query($conn, $insert)){
        echo "<script>alert('Book Added Successfully!'); window.location.href='add.php';</script>";
    }
}

// ৪. ডাটাবেজ থেকে বই ফেইচ করা
$query = "SELECT * FROM bk ORDER BY id DESC";
$result = mysqli_query($conn, $query); 

if(!$result){
    die("Query Failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Admin Panel | CRUD</title>
</head>
<body class="p-5 bg-light">

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Book Management (CRUD)</h2>
        <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
    
    <!-- বই অ্যাড করার ফর্ম -->
    <form method="POST" enctype="multipart/form-data" class="row g-3 mb-5 shadow p-3 bg-white rounded">
        <div class="col-md-4">
            <input type="text" name="book_name" class="form-control" placeholder="Book Name" required>
        </div>
        <div class="col-md-3">
            <input type="text" name="author_name" class="form-control" placeholder="Author Name" required>
        </div>
        <div class="col-md-3">
            <input type="text" name="catagory" class="form-control" placeholder="Category" required>
        </div>
        <div class="col-md-2">
            <button type="submit" name="add_book" class="btn btn-primary w-100">Add Book</button>
        </div>
        <!-- ইমেজ আপলোড করতে চাইলে নিচের ইনপুটটি ব্যবহার করতে পারেন -->
        <!-- <div class="col-md-12 mt-2"><input type="file" name="image" class="form-control"></div> -->
    </form>

    <!-- ডাটা টেবিল -->
    <table class="table table-bordered bg-white shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Book Name</th>
                <th>Author</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['book_name']; ?></td> <!-- আপনার DB কলাম অনুযায়ী ঠিক করা হয়েছে -->
                <td><?php echo $row['author']; ?></td>   <!-- আপনার DB কলাম অনুযায়ী ঠিক করা হয়েছে -->
                <td>
                    <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

</body>
</html>