<?php
include("connection.php");

// ================== GET ALL BOOKS ==================
function getBooks() {
    global $conn;

    $sql = "SELECT id, book_name, author_name, catagory, description, image FROM bk";
    $result = mysqli_query($conn, $sql);

    return $result;
}

// ================== DELETE BOOK ==================


// ================== GET USER (LOGIN) ==================
function getUser($email) {
    global $conn;

    $sql = "SELECT id, username, email, password FROM user WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    return mysqli_fetch_assoc($result);
}
function deleteBook($id) {
    global $conn;

    $sql = "DELETE FROM books WHERE id='$id'";

    if(mysqli_query($conn, $sql)){
        echo "Book Deleted Successfully";
    } else {
        echo "Delete Failed";
    }
}
?>
