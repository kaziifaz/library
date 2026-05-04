<?php
include("connection.php");
// Database theke boier list ana
$result = mysqli_query($conn, "SELECT * FROM bk ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Books</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-5">
    <h2 class="mb-4">Manage Your Books</h2>
    <table class="table table-bordered shadow">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Book Name</th>
                <th>Author</th>
                <th>Category</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['book_name']; ?></td>
                <td><?php echo $row['author']; ?></td>
                <td><?php echo isset($row['catagory']) ? $row['catagory'] : 'N/A'; ?></td>
                <td>
                    <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</a>
                    <a href="manage.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</body>
</html>