<?php
// Include constants
include('../config/constants.php');
include('../config/db_connect.php');

// Check whether id and image_name are set
if (isset($_GET['id']) && isset($_GET['image_name'])) {
    $id = $_GET['id'];
    $image_name = $_GET['image_name'];

    // Remove the physical image file if available
    if ($image_name != "") {
        $path = "../images/category/" . $image_name;
        $remove = unlink($path);

        if ($remove == false) {
            $_SESSION['upload'] = "<div class='error'> Failed to remove category image.</div>";
            header('location:' . SITEURL . 'admin/manage_category.php');
            exit();
        }
    }

    // Delete data from the database
    $sql = "DELETE FROM tbl_category WHERE Id = $id";
    $res = mysqli_query($conn, $sql);

    if ($res == TRUE) {
        $_SESSION['delete'] = "<div class='success'> Category Deleted Successfully.</div>";
        header('location:' . SITEURL . 'admin/manage_category.php');
        exit();
    } else {
        $_SESSION['delete'] = "<div class='error'> Failed to Delete Category.</div>";
        header('location:' . SITEURL . 'admin/manage_category.php');
        exit();
    }
} else {
    // Redirect if not authorized access
    $_SESSION['delete'] = "<div class='error'>❌ Unauthorized Access.</div>";
    header('location:' . SITEURL . 'admin/manage_category.php');
    exit();
}
?>

