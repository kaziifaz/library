<?php
ob_start();
session_start();
include("connection.php");

$book_name = "Mastering PHP & MySQL";
$price = 550.00;
$bid = 0;
$msg = "";

/* BOOK LOAD */
if (isset($_GET['book_id'])) {
    $bid = $_GET['book_id'];

    $result = mysqli_query($conn, "SELECT * FROM bk WHERE id = $bid");
    $book_data = mysqli_fetch_assoc($result);

    if ($book_data) {
        $book_name = $book_data['book_name'];
    }
}

/* PAYMENT SUBMIT */
if (isset($_POST['pay_now'])) {

    $method     = mysqli_real_escape_string($conn, $_POST['method']);
    $tr_id      = mysqli_real_escape_string($conn, $_POST['tr_id']);
    $student_id = mysqli_real_escape_string($conn, $_POST['student_id']);
    $amount     = mysqli_real_escape_string($conn, $_POST['amount']);

    $image_name = "";

    /* IMAGE UPLOAD (optional proof) */
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {

        $file_name = $_FILES['image']['name'];
        $tmp_name  = $_FILES['image']['tmp_name'];

        $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','webp'];

        if (in_array($ext, $allowed)) {

            if (!is_dir("uploads")) {
                mkdir("uploads", 0777, true);
            }

            $image_name = time() . "_" . rand(1000,9999) . "." . $ext;
            move_uploaded_file($tmp_name, "uploads/" . $image_name);

        } else {
            $msg = "<div class='alert alert-danger'>Invalid image type!</div>";
        }
    }

    if ($method == "" || $tr_id == "" || $student_id == "" || $amount == "") {
        $msg = "<div class='alert alert-danger'>All fields are required!</div>";
    } else {

        $sql = "INSERT INTO payments 
        (method, transaction_id, student_id, amount, image)
        VALUES 
        ('$method', '$tr_id', '$student_id', '$amount', '$image_name')";

        if (mysqli_query($conn, $sql)) {
            $msg = "<div class='alert alert-success'>
                        Payment Success for <b>$book_name</b>
                    </div>";
        } else {
            $msg = "<div class='alert alert-danger'>DB Error!</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Payment</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{background:#f5f5f5;}
.box{background:#fff;padding:30px;border-radius:10px;margin-top:50px;}
.price{font-size:20px;color:green;font-weight:bold;}
.btn-pay{background:green;color:#fff;}
</style>
</head>

<body>

<div class="container">
<div class="row justify-content-center">
<div class="col-md-6 box">

<h3>Complete Payment</h3>

<p>Book: <b><?php echo $book_name; ?></b></p>
<div class="price">৳ <?php echo $price; ?></div>

<form method="POST" enctype="multipart/form-data">

<input type="hidden" name="amount" value="<?php echo $price; ?>">

<div class="mb-3">
<label>Student ID</label>
<input type="text" name="student_id" class="form-control" required>
</div>
<div class="mb-3">
<label>Amount</label>
<input type="number" name="amount" class="form-control" required>
</div>

<div class="mb-3">
<label>Payment Method</label>
<select name="method" class="form-control" required>
<option value="">Select</option>
<option value="bkash">bKash</option>
<option value="nagad">Nagad</option>
<option value="card">Card</option>
</select>
</div>

<div class="mb-3">
<label>Transaction ID</label>
<input type="text" name="tr_id" class="form-control" required>
</div>

<!-- IMAGE UPLOAD OPTION -->
<div class="mb-3">
<label>Upload Payment Screenshot (Optional)</label>
<input type="file" name="image" class="form-control" accept="image/*">
</div>

<button type="submit" name="pay_now" class="btn btn-pay w-100">
PAY NOW
</button>

</form>

<?= $msg; ?>

</div>
</div>
</div>

</body>
</html>