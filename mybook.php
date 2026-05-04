<?php
session_start(); // সেশন থেকে ডাটা পেতে এটি দরকার
include("connection.php");

// লগইন করা স্টুডেন্টের আইডি সেশন থেকে নেওয়া
$student_id = $_SESSION['student_id'] ?? 0;

// ডাটাবেস থেকে ডাটা আনা (WHERE br.student_id যোগ করা হয়েছে)
$view = mysqli_query($conn, "SELECT br.*, bk.book_name 
                             FROM book_request br 
                             JOIN bk ON br.book_id = bk.id 
                             WHERE br.student_id = '$student_id' 
                             ORDER BY br.id DESC") or die(mysqli_error($conn));
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Books</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h3 class="text-center mt-5">My Borrowed Books History</h3>

    <table class="table table-bordered text-center mt-3">
        <tr class="table-dark">
            <th>ID</th>
            <th>Book Name</th>
            <th>Student ID</th> <!-- স্টুডেন্ট আইডির কলাম অ্যাড করা হলো -->
            <th>Status</th>
            <th>Action</th>
        </tr>

        <?php
        while($v = mysqli_fetch_assoc($view)) {
            $clean_status = trim($v['status'], "- "); 
        ?>
        <tr>
            <td><?php echo $v['id']; ?></td>
            <td><?php echo $v['book_name']; ?></td>
            <td><?php echo $v['student_id']; ?></td> <!-- এখানে student_id প্রিন্ট হবে -->
            <td>
                <?php if(strtolower($clean_status) == "collected"){ ?>
                    <span class="badge bg-warning text-dark">Collected</span>
                <?php } else { ?>
                    <span class="badge bg-success">Returned</span>
                <?php } ?>
            </td>

            <td>
                <?php if(strtolower($clean_status) == "collected"){ ?>
                    <a href="return.php?id=<?php echo $v['id']; ?>" 
                       class="btn btn-danger btn-sm">
                        Return Book
                    </a>
                <?php } else { ?>
                    <button class="btn btn-success btn-sm" disabled>
                        Already Returned
                    </button>
                <?php } ?>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>