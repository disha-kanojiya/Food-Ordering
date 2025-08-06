<?php
// Include constants file for DB and SITEURL
include('../config/constants.php');

// Check if id and image_name are set
if (isset($_GET['id']) && isset($_GET['image_name'])) {
    $id = intval($_GET['id']); // convert to integer
    $image_name = $_GET['image_name'];

    // Check if image exists and delete it
    if ($image_name != "") {
        $path = "../images/food/" . $image_name;

        if (file_exists($path)) {
            $remove = unlink($path);

            if ($remove == false) {
                $_SESSION['upload'] = "<div class='error'>Failed to remove image.</div>";
                header('location:' . SITEURL . 'admin/manage_food.php');
                exit();
            }
        }
    }
    
echo "ID: $id<br>";
echo "Image: $image_name<br>";
$sql = "DELETE FROM tbl_food WHERE id=$id";
echo "Query: $sql<br>";


    // Delete food from database
    $sql = "DELETE FROM tbl_food WHERE id = $id";
    $res = mysqli_query($conn, $sql);

    if ($res == TRUE) {
    $_SESSION['delete'] = "<div class='success'>Food Deleted Successfully</div>";
    header('location:' . SITEURL . 'admin/manage_food.php');
    exit(); // good practice
} else {
    // Show the real error from MySQL
    echo "<div class='error'>SQL Error: " . mysqli_error($conn) . "</div>";
}

} else {
    // Unauthorized access
    $_SESSION['unauthorize'] = "<div class='error'>Unauthorized Access.</div>";
    header('location:' . SITEURL . 'admin/manage_food.php');
}
?>
