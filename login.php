<?php
session_start();
include("connection.php");

$message = "";

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = trim($_POST['password']);

    // ইউজার টেবিল থেকে ডাটা খোঁজা
    $sql = "SELECT * FROM user WHERE email = '$email'";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        // পাসওয়ার্ড ম্যাচিং
        if ($password == $row['password']) {
            
            // সেশনে কমন ডাটা সেভ করা
            $_SESSION['username'] = $row['username'];
            $_SESSION['user_id'] = $row['id'];

            /**
             * 🚩 রোল ভিত্তিক রিডাইরেক্ট (Admin vs Student)
             * আপনার ডাটাবেসে যদি 'role' বা 'type' নামে কলাম থাকে সেটি চেক করুন।
             * এখানে উদাহরণ হিসেবে ধরা হয়েছে অ্যাডমিনের ইমেইল admin@gmail.com
             */
            if ($row['email'] == 'admin@gmail.com' || (isset($row['role']) && $row['role'] == 'admin')) {
                // অ্যাডমিন সেশন
                $_SESSION['is_admin'] = true;
                header("Location: admin.php");
                exit();
            } else {
                // স্টুডেন্ট সেশন (student.php এর জন্য এগুলো বাধ্যতামূলক)
                $_SESSION['student_logged_in'] = true;
                $_SESSION['student_id'] = $row['id']; 
                $_SESSION['student_name'] = $row['username'];
                
                header("Location: student.php");
                exit();
            }

        } else {
            $message = "Invalid Password!";
        }
    } else {
        $message = "User not found!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Book Library</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">

        <div class="col-md-5">
            <div class="card shadow border-0">

                <div class="card-header bg-dark text-white text-center">
                    <h3 class="mb-0">Admin Login</h3>
                </div>

                <div class="card-body p-4">

                    <?php if($message != "") { ?>
                        <div class="alert alert-danger text-center">
                            <?php echo $message; ?>
                        </div>
                    <?php } ?>

                    <form method="POST">

                        <div class="mb-3">
                            <label>Email</label>
                            <input 
                                type="email" 
                                name="email" 
                                class="form-control"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label>Password</label>
                            <input 
                                type="password" 
                                name="password" 
                                class="form-control"
                                required
                            >
                        </div>

                        <div class="d-grid">
                            <button 
                                type="submit" 
                                name="login" 
                                class="btn btn-dark"
                            >
                                Login
                            </button>
                        </div>

                    </form>

                    <div class="text-center mt-3">
                        <a href="index.php">← Back to Home</a>
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>

</body>
</html>