<?php
// ডাটাবেস কানেকশন ফাইল ইনক্লুড করুন
include 'connection.php'; 

if (isset($_GET['query'])) {
    $search_term = $_GET['query'];
    
    // SQL কুয়েরি: বইয়ের নাম বা লেখকের নামে সার্চ করা [cite: 10, 11]
    $query = "SELECT * FROM bk WHERE book_name LIKE '%$search_term%' OR author LIKE '%$search_term%'";
    $result = mysqli_query($conn, $query);
 
}


?>
<?php
// Database connection
include 'connection.php';

if (isset($_GET['query'])) {
    $search_term = $_GET['query'];
    
    // Query run kora
    $query = "SELECT * FROM bk WHERE book_name LIKE '%$search_term%' OR author LIKE '%$search_term%'";
    $result = mysqli_query($conn, $query);
    
    ?>
    <div class="container my-5">
        <h2 class="text-center mb-4">Search Results</h2>
        <div class="row">
    <?php

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            ?>
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm h-100">
                    <?php 
                    // Jodi image thake tahole dekhabe, na thakলে default image dekhabe
                    if(!empty($row['image'])) { 
                        ?>
                        <img src="images/<?php echo $row['image']; ?>" class="card-img-top" alt="Book Image" style="height: 250px; object-fit: cover;">
                        <?php 
                    } else { 
                        ?>
                        <img src="images/default.png" class="card-img-top" alt="Default Image" style="height: 250px; object-fit: cover;">
                        <?php 
                    } 
                    ?>
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold"><?php echo $row['book_name']; ?></h5>
                        <p class="card-text text-muted">Author: <?php echo $row['author']; ?></p>
                        <p class="card-text"><small class="text-secondary">Category: <?php echo $row['catagory']; ?></small></p>
                        <p class="card-text"><?php echo substr($row['description'], 0, 100) . "..."; ?></p>
                        <a href="#" class="btn btn-dark mt-auto">Read More</a>
                    </div>
                </div>
            </div>
            <?php
        }
    } else {
        echo "<div class='col-12'><p class='text-center text-danger'>দুঃখিত, কোনো বই পাওয়া যায়নি!</p></div>";
    }

    ?>
        </div>
    </div>
    <?php
}
?>