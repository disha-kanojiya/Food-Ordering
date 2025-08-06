<?php
include('config/constants.php');
include('partials-front/menu.php');
?>

<!-- categories section starts -->
<section class="categories">
    <div class="container">
        <h2 class="text-center">Explore Foods</h2>

        <?php
        $sql = "SELECT * FROM tbl_category WHERE active='Yes' AND featured='Yes'";
        $res = mysqli_query($conn, $sql);

        if ($res) {
            $count = mysqli_num_rows($res);
            if ($count > 0) {
                while ($row = mysqli_fetch_assoc($res)) {
                    $id = $row['Id'];
                    $title = $row['Title'];
                    $image_name = $row['Image_name'];
        ?>
                    <a href="category-foods.php?category_id=<?php echo $id; ?>">
                        <div class="box-3 float-container">
                            <?php
                            if ($image_name != "") {
                                echo "<img src='" . SITEURL . "images/category/" . $image_name . "' alt='" . $title . "' class='img-responsive img-curve'>";
                            } else {
                                echo "<div class='error'>Image not available</div>";
                            }
                            ?>
                            <h3 class="float-text text-white"><?php echo $title; ?></h3>
                        </div>
                    </a>
        <?php
                }
            } else {
                echo "<div class='error'>Category not added yet.</div>";
            }
        } else {
            echo "<div class='error'>Query Failed.</div>";
        }
        ?>
    </div>
</section>
<!-- categories section ends -->

<?php include('partials-front/footer.php'); ?>
