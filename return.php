<?php
include("connection.php");

// ১. বুক রিটার্ন আপডেট করা
if(isset($_GET['id'])){
    $id = intval($_GET['id']);
    $sql_update = "UPDATE book_request SET status='returned' WHERE id=$id";
    
    if(!mysqli_query($conn, $sql_update)){
        echo "Error Updating: " . mysqli_error($conn);
    } else {
        // আপডেট সফল হলে স্ক্রিপ্ট দিয়ে এলার্ট না দিয়ে সরাসরি রিফ্রেশ করা ভালো যাতে নিচের টেবিলে ডাটা আসে
        echo "<script>alert('Book Returned Successfully!');</script>";
    }
}

// ২. টেবিলের জন্য ডাটাবেজ থেকে তথ্য নিয়ে আসা (এটি মাস্ট লাগবে)
$query = "SELECT * FROM book_request"; 
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Query Failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Return Book - View Status</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <h2 class="text-center mb-4">Return System Status</h2>

    <div class="text-center mb-3">
        <a href="mybook.php" class="btn btn-primary">Go Back</a>
    </div>

    <div class="card shadow">
        <div class="card-body">
            <table class="table table-hover text-center">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Book Name</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    // ৩. ডাটা চেক করে লুপ চালানো
                    if(mysqli_num_rows($result) > 0) {
                        while($row = mysqli_fetch_assoc($result)) { 
                    ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['book_id']; ?></td>
                        <td>
                            <?php if($row['status'] == "returned"){ ?>
                                <span class="badge bg-success">Returned</span>
                            <?php } else { ?>
                                <span class="badge bg-warning text-dark"><?php echo ucfirst($row['status']); ?></span>
                            <?php } ?>
                        </td>
                    </tr>
                    <?php 
                        } 
                    } else {
                        echo "<tr><td colspan='3'>No data found!</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>