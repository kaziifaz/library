<?php
session_start();
include("connection.php");



// ২. ইউজার লগইন চেক
if (!isset($_SESSION['student_logged_in']) || $_SESSION['student_logged_in'] !== true) {
    die("Error: Student is not logged in. Please login first.");
}

if (isset($_POST['borrow_btn'])) {
    // ডাটা চেক করা
    if(empty($_POST['book_id'])) {
        die("Error: Book ID is missing from the form.");
    }

    $student_id = $_SESSION['student_id']; 
    $book_id = mysqli_real_escape_string($conn, $_POST['book_id']);
    $request_date = date('Y-m-d H:i:s');

    echo "Checking for duplicates...<br>";
    
    // ৩. ডুপ্লিকেট চেক কুয়েরি
    $check_sql = "SELECT * FROM book_request WHERE student_id = '$student_id' AND book_id = '$book_id' AND status = 'pending'";
    $check_result = mysqli_query($conn, $check_sql);

    if (!$check_result) {
        // যদি এখানে এরর আসে, তার মানে 'book_request' টেবিল বা কলামের নামে ভুল আছে
        die("Duplicate Check Failed: " . mysqli_error($conn));
    }

    if(mysqli_num_rows($check_result) > 0) {
        die("Status: You have already requested this book.");
    }

    echo "Inserting request...<br>";

    // ৪. ইনসার্ট কুয়েরি
    $sql = "INSERT INTO book_request (student_id, book_id, status, request_date) 
            VALUES ('$student_id', '$book_id', 'pending', '$request_date')";

    if (mysqli_query($conn, $sql)) {
        echo "Success! The request has been saved in the database.<br>";
        echo "<a href='student.php'>Go back to Dashboard</a>";
    } else {
        // যদি ইনসার্ট করার সময় এরর আসে (যেমন কলামের নাম ভুল)
        die("Insert Query Failed: " . mysqli_error($conn));
    }
} else {
    die("Error: Borrow button was not clicked correctly.");
}
?>