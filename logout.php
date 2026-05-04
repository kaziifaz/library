<?php
session_start();
include("connection.php");

$message = "";

if(isset($_POST['logout'])){ // এখানে বাটনের নাম 'logout' থাকলে তাই থাকবে
    
    // ইনপুট থেকে ডাটা গ্রহণ করা
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = trim($_POST['password']);
    
    // যেহেতু আপনি INSERT করছেন, তাই একটি ইউজারনেম প্রয়োজন। 
    // যদি ফর্ম থেকে ইউজারনেম না আসে, তবে ইমেইল এর প্রথম অংশটি ইউজারনেম হিসেবে নিতে পারেন।
    $username = explode('@', $email)[0]; 

    // ডাটাবেসে ডাটা সেভ করার কোড (INSERT INTO)
    $sql = "INSERT INTO user (username, email, password) VALUES ('$username', '$email', '$password')";
    
    // কুয়েরি রান করা
    if(mysqli_query($conn, $sql)) {
        // যদি সফলভাবে সেভ হয় তবে রিডাইরেক্ট হবে
        header("Location: dashboard.php"); 
        exit();
    } else {
        // যদি ডাটাবেজে ডাটা না যায়, তবে এরর দেখাবে
        $message = "Database Error: " . mysqli_error($conn);
        echo $message;
    } 
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Logout</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center" style="height:100vh;">
    <div class="card p-4 shadow" style="width:350px;">
        <h3 class="text-center mb-3">Confirm Logout</h3>

        <?php if($message != ""): ?>
            <div class="alert alert-danger text-center">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Email:</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password:</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <button type="submit" name="logout" class="btn btn-danger w-100">Logout</button>
        </form>

        <div class="text-center mt-3">
            <a href="home.php" class="btn btn-secondary btn-sm">Cancel</a>
        </div>
    </div>
</div>

</body>
</html>ss