<?php
include("connection.php");

// ১. ডেটা ইনসার্ট করার লজিক
if(isset($_POST['book_id'])){
    $book_id = $_POST['book_id'];
    $student_name = "Student1"; // এখনকার জন্য ফিক্সড
    $status = "collected";

    $sql = "INSERT INTO book_request (student_name, book_id, status) 
            VALUES ('$student_name', '$book_id', '$status')";

    if(mysqli_query($conn, $sql)){
        echo "<script>alert('Book Collected Successfully!'); window.location.href='collect.php';</script>";
    }
}

// ২. ডেটা তুলে আনার লজিক (JOIN ব্যবহার করে)
$query = "SELECT book_request.id, bk.book_name, book_request.student_name, book_request.status 
          FROM book_request 
          JOIN bk ON book_request.book_id = bk.id 
          ORDER BY book_request.id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Collected Books</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <h2 class="text-center mb-4">Collected Books (Live View)</h2>
        
        <div class="card shadow">
            <div class="card-body">
                <table class="table table-bordered table-striped text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Book Name</th>
                            <th>Student</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        if(mysqli_num_rows($result) > 0) {
                            while($row = mysqli_fetch_assoc($result)) { ?>
                                <tr>
                                    <td><?php echo $row['id']; ?></td>
                                    <td><?php echo $row['book_name']; ?></td>
                                    <td><?php echo $row['student_name']; ?></td>
                                    <td><span class="badge bg-success"><?php echo $row['status']; ?></span></td>
                                </tr>
                        <?php } 
                        } else {
                            echo "<tr><td colspan='4'>No books collected yet. Please go to Home and click Collect!</td></tr>";
                        } ?>
                    </tbody>
                </table>
                <div class="text-center mt-3">
                    <a href="dashboard.php" class="btn btn-primary">Go Back to Home</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>