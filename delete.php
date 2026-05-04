<?php
include("connection.php");

// ১. আইডি আছে কি না তা আগে চেক করা (Error handling)
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = $_GET['id'];
} else {
    // আইডি না থাকলে লিস্ট পেজে পাঠিয়ে দেওয়া
    header("Location: manage-book.php");
    exit();
}

// ২. বইয়ের তথ্য তুলে আনা
$get_data = mysqli_query($conn, "SELECT * FROM bk WHERE id = $id");

// যদি ডাটাবেজে ওই আইডির কোনো বই না থাকে
if(mysqli_num_rows($get_data) > 0) {
    $row = mysqli_fetch_assoc($get_data);
} else {
    echo "No book found with this ID!";
    exit();
}

// ৩. ডিলিট বাটন চাপলে যা হবে
if (isset($_POST['yes_delete'])) {
    mysqli_query($conn, "DELETE FROM bk WHERE id = $id");
    echo "<script>alert('Deleted!'); window.location.href='manage-book.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Delete Book</title>
</head>
<body class="p-5 bg-light">

<div class="container mt-5">
    <div class="card mx-auto shadow-sm" style="max-width: 400px;">
        <div class="card-body text-center">
            <h4 class="text-danger">Are you sure?</h4>
            <hr>
            <p><strong>Book:</strong> <?php echo $row['book_name']; ?></p>
            <p><strong>Author:</strong> <?php echo $row['author_name']; ?></p>

            <form method="POST">
                <button type="submit" name="yes_delete" class="btn btn-danger w-100 mb-2">Yes, Delete It</button>
                <a href="manage-book.php" class="btn btn-secondary w-100">No, Cancel</a>
            </form>
        </div>
    </div>
</div>

</body>
</html>