<?php include('partials/menu.php'); ?>
<?php include_once('../config/constants.php'); ?>

<div class="main-content">
    <div class="wrapper">
        <h1>Add Category</h1>
        <br><br>

        <?php
        if (isset($_SESSION['add'])) {
            echo $_SESSION['add'];
            unset($_SESSION['add']);
        }

        if (isset($_SESSION['upload'])) {
            echo $_SESSION['upload'];
            unset($_SESSION['upload']);
        }
        ?>
        <br><br>

        <!-- Add Category Form Starts -->
        <form action="" method="POST" enctype="multipart/form-data">
            <table class="tbl-30">
                <tr>
                    <td>Title:</td>
                    <td><input type="text" name="title" placeholder="Category Title"></td>
                </tr>
                <tr>
                    <td>Select Image:</td>
                    <td><input type="file" name="image"></td>
                </tr>
                <tr>
                    <td>Featured:</td>
                    <td>
                        <input type="radio" name="featured" value="Yes">Yes
                        <input type="radio" name="featured" value="No">No
                    </td>
                </tr>
                <tr>
                    <td>Active:</td>
                    <td>
                        <input type="radio" name="active" value="Yes">Yes
                        <input type="radio" name="active" value="No">No
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <input type="submit" name="submit" value="Add Category" class="btn-secondary">
                    </td>
                </tr>
            </table>
        </form>
        <!-- Add Category Form Ends -->

        <?php
        // Check if the form was submitted
        if (isset($_POST['submit'])) {
            // Get form data
            $title = $_POST['title'];
            $featured = isset($_POST['featured']) ? $_POST['featured'] : "No";
            $active = isset($_POST['active']) ? $_POST['active'] : "No";

            // Handle image upload
            $image_name = "";
            if (isset($_FILES['image']['name']) && $_FILES['image']['name'] != "") {
                $origName = $_FILES['image']['name'];
                $ext = pathinfo($origName, PATHINFO_EXTENSION);
                $image_name = "Food_Category_" . time() . '_' . rand(100, 999) . '.' . $ext;

                $source_path = $_FILES['image']['tmp_name'];
                $destination_path = "../images/category/" . $image_name;

                $upload = move_uploaded_file($source_path, $destination_path);

                if ($upload == false) {
                    $_SESSION['upload'] = "<div class='error'> Failed to upload image.</div>";
                    header('location:' . SITEURL . 'admin/add-category.php');
                    exit();
                }
            }

            // Insert into database
            $sql = "INSERT INTO tbl_category SET
                title = '$title',
                image_name = '$image_name',
                featured = '$featured',
                active = '$active'";

            $res = mysqli_query($conn, $sql);

            if ($res == TRUE) {
                $_SESSION['add'] = "<div class='success'>Category Added Successfully</div>";
                header('location:' . SITEURL . 'admin/manage_category.php');
                exit();
            } else {
                die(" MySQL Error: " . mysqli_error($conn));
            }
        }
        ?>
    </div>
</div>

<?php include('partials/footer.php'); ?>
