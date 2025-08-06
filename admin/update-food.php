<?php include('partials/menu.php'); ?>
<?php include('../config/constants.php'); ?>

<?php
// Enable error reporting
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Step 1: Check if ID is set
if (!isset($_GET['id'])) {
    header('location:' . SITEURL . 'admin/manage_food.php');
    exit();
}

$id = $_GET['id'];

// Step 2: Get the food data
$sql = "SELECT * FROM tbl_food WHERE id=$id";
$res = mysqli_query($conn, $sql);

if (!$res || mysqli_num_rows($res) != 1) {
    $_SESSION['no-food-found'] = "<div class='error'>Food Not Found.</div>";
    header('location:' . SITEURL . 'admin/manage_food.php');
    exit();
}

$row = mysqli_fetch_assoc($res);
$title = $row['Title'];
$description = $row['Description'];
$price = $row['price'];
$current_image = $row['Image_name'];
$current_category = $row['Category_id'];
$featured = $row['Featured'];
$active = $row['Active'];
?>

<div class="main-content">
    <div class="wrapper">
        <h1>Update Food</h1>
        <br><br>

        <form action="" method="POST" enctype="multipart/form-data">
            <table class="tbl-30">
                <tr>
                    <td>Title:</td>
                    <td><input type="text" name="title" value="<?php echo $title; ?>"></td>
                </tr>

                <tr>
                    <td>Description:</td>
                    <td><textarea name="description" cols="30" rows="5"><?php echo $description; ?></textarea></td>
                </tr>

                <tr>
                    <td>Price:</td>
                    <td><input type="number" name="price" value="<?php echo $price; ?>"></td>
                </tr>

                <tr>
                    <td>Current Image:</td>
                    <td>
                        <?php
                        if ($current_image != "") {
                            echo "<img src='" . SITEURL . "images/food/$current_image' width='100px'>";
                        } else {
                            echo "<div class='error'>Image not added.</div>";
                        }
                        ?>
                    </td>
                </tr>

                <tr>
                    <td>New Image:</td>
                    <td><input type="file" name="image"></td>
                </tr>

                <tr>
                    <td>Category:</td>
                    <td>
                        <select name="category">
                            <?php
                            $cat_sql = "SELECT * FROM tbl_category WHERE active='Yes'";
                            $cat_res = mysqli_query($conn, $cat_sql);
                            if ($cat_res && mysqli_num_rows($cat_res) > 0) {
                                while ($cat_row = mysqli_fetch_assoc($cat_res)) {
                                    $cat_id = $cat_row['id'];
                                    $cat_title = $cat_row['title'];
                                    $selected = ($current_category == $cat_id) ? "selected" : "";
                                    echo "<option value='$cat_id' $selected>$cat_title</option>";
                                }
                            } else {
                                echo "<option value='0'>No Category Found</option>";
                            }
                            ?>
                        </select>
                    </td>
                </tr>

                <tr>
                    <td>Featured:</td>
                    <td>
                        <input type="radio" name="featured" value="Yes" <?php if ($featured == "Yes") echo "checked"; ?>> Yes
                        <input type="radio" name="featured" value="No" <?php if ($featured == "No") echo "checked"; ?>> No
                    </td>
                </tr>

                <tr>
                    <td>Active:</td>
                    <td>
                        <input type="radio" name="active" value="Yes" <?php if ($active == "Yes") echo "checked"; ?>> Yes
                        <input type="radio" name="active" value="No" <?php if ($active == "No") echo "checked"; ?>> No
                    </td>
                </tr>

                <tr>
                    <td colspan="2">
                        <input type="hidden" name="id" value="<?php echo $id; ?>">
                        <input type="hidden" name="current_image" value="<?php echo $current_image; ?>">
                        <input type="submit" name="submit" value="Update Food" class="btn-secondary">
                    </td>
                </tr>
            </table>
        </form>
    </div>
</div>

<?php
// Form Submission
if (isset($_POST['submit'])) {
    $id = $_POST['id'];
    $title = $_POST['title'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $current_image = $_POST['current_image'];
    $category = $_POST['category'];
    $featured = $_POST['featured'];
    $active = $_POST['active'];

    // Image upload
    if (isset($_FILES['image']['name']) && $_FILES['image']['name'] != "") {
        $image_name = $_FILES['image']['name'];
        $ext = pathinfo($image_name, PATHINFO_EXTENSION);
        $image_name = "Food_" . rand(000, 999) . "." . $ext;

        $source_path = $_FILES['image']['tmp_name'];
        $destination_path = "../images/food/" . $image_name;

        $upload = move_uploaded_file($source_path, $destination_path);

        if ($upload == false) {
            $_SESSION['upload'] = "<div class='error'>Failed to upload image.</div>";
            header('location:' . SITEURL . 'admin/manage_food.php');
            exit();
        }

        // Remove old image
        if ($current_image != "") {
            $remove_path = "../images/food/" . $current_image;
            @unlink($remove_path);
        }
    } else {
        $image_name = $current_image;
    }

    // Update query
   // Start building SQL
$sql2 = "UPDATE tbl_food SET ";
   // Build the SET part of the query dynamically
// Build the SET part of the query dynamically
// Prepare an array of columns to update
$update_fields = [];

// Only add if the value is set and safe
if ($title !== "") $update_fields[] = "Title = '" . mysqli_real_escape_string($conn, $title) . "'";
if ($description !== "") $update_fields[] = "Description = '" . mysqli_real_escape_string($conn, $description) . "'";
if (is_numeric($price)) $update_fields[] = "price = $price";
if (is_numeric($category)) $update_fields[] = "Category_id = $category";
$update_fields[] = "Featured = '$featured'";
$update_fields[] = "Active = '$active'";

// Add image_name only if a new image was uploaded
if ($image_name !== "" && $image_name != $current_image) {
    $update_fields[] = "Image_name = '$image_name'";
}

$set_clause = implode(", ", $update_fields);

// Final SQL query
$sql2 = "UPDATE tbl_food SET $set_clause WHERE id = $id";

// Execute the query
$res2 = mysqli_query($conn, $sql2);

// Check execution result
if ($res2 == true) {
    $_SESSION['update'] = "<div class='success'>Food Updated Successfully.</div>";
    header('location:' . SITEURL . 'admin/manage-food.php');
    exit();
} else {
    $_SESSION['update'] = "<div class='error'>Failed to Update Food. Error: " . mysqli_error($conn) . "</div>";
    header('location:' . SITEURL . 'admin/manage-food.php');
    exit();
}


}
?>

<?php include('partials/footer.php'); ?>
