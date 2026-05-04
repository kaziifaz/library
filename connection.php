<?php

// 1. DB CONNECTION
$host = "localhost";
$username = "root";
$password = "";
$dbname = "book";

$conn = mysqli_connect($host, $username, $password, $dbname);

if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}

// 2. TOTAL BOOK COUNT
$total_query = "SELECT COUNT(*) as total FROM bk";
$total_res = mysqli_query($conn, $total_query);
$total_books = mysqli_fetch_assoc($total_res)['total'];

// 3. BOOK LIST QUERY
$query = "SELECT * FROM bk ORDER BY id DESC";
$result = mysqli_query($conn, $query);

?>
