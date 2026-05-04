<?php
session_start();

include("connection.php");

// যদি লগইন করা না থাকে তবে লগইন পেজে পাঠিয়ে দেবে
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$id = $_SESSION['admin_id'];

// --- তথ্য আপডেট করার অংশ ---
if (isset($_POST['update_profile'])) {
    $new_name = $_POST['username'];
    $new_email = $_POST['email'];
    $new_pass = $_POST['password'];

    $update_query = "UPDATE user SET username='$new_name', email='$new_email', password='$new_pass' WHERE id='$id'";
    
    if (mysqli_query($conn, $update_query)) {
        $success_msg = "তথ্য সফলভাবে আপডেট হয়েছে!";
    } else {
        $error_msg = "আপডেট করতে সমস্যা হয়েছে।";
    }
}

// --- ডাটাবেজ থেকে বর্তমান তথ্য আনা ---
$result = mysqli_query($conn, "SELECT * FROM user WHERE id = '$id'");
$user = mysqli_fetch_assoc($result);

$admin_name     = $user['username'];
$admin_email    = $user['email'];
$admin_password = $user['password'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <?php if(isset($success_msg)) echo "<div class='alert alert-success'>$success_msg</div>"; ?>
            
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">প্রোফাইল আপডেট করুন</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        
                        <div class="mb-3">
                            <label>Email:</label>
                            <input type="email" name="email" class="form-control" value="<?php echo $admin_email; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label>Password:</label>
                            <input type="text" name="password" class="form-control" value="<?php echo $admin_password; ?>" required>
                        </div>
                        <button type="submit" name="update_profile" class="btn btn-success w-100">Save Changes</button>
                    </form>
                </div>
            </div>
            <div class="text-center mt-3">
                <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>