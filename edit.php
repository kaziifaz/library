<?php
include("connection.php");

// ID check kora
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $get_book = mysqli_query($conn, "SELECT * FROM bk WHERE id = $id");
    
    if (mysqli_num_rows($get_book) > 0) {
        $data = mysqli_fetch_assoc($get_book);
    } else {
        echo "<script>alert('Data not found!'); window.location.href='manage.php';</script>";
        exit();
    }
} else {
    // ID na thakle manage.php te pathiye debe
    header("Location: manage.php");
    exit();
}

// Update Logic
if (isset($_POST['update_book'])) {
    $new_name = $_POST['book_name'];
    $new_author = $_POST['author_name'];
    $new_cat = $_POST['catagory'];

    $update = "UPDATE bk SET book_name='$new_name', author_name='$new_author', catagory='$new_cat' WHERE id=$id";
    
    if (mysqli_query($conn, $update)) {
        echo "<script>alert('Updated!'); window.location.href='manage.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-5">
    <div class="card mx-auto shadow" style="max-width: 500px;">
        <div class="card-body">
            <h3 class="text-center">Edit Book</h3>
            <form method="POST">
                <div class="mb-3">
                    <label>Book Name</label>
                    <input type="text" name="book_name" value="<?php echo $data['book_name']; ?>" class="form-control">
                </div>
                <div class="mb-3">
                    <label>Author Name</label>
                    <input type="text" name="author" value="<?php echo $data['author']; ?>" class="form-control">
                </div>
                <div class="mb-3">
                    <label>Category</label>
                    <input type="text" name="catagory" value="<?php echo $data['catagory']; ?>" class="form-control">
                </div>
                <button type="submit" name="update_book" class="btn btn-primary w-100">Update Now</button>
            </form>
        </div>
    </div>
</body>
</html>