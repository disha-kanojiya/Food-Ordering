<?php include('partials-front/menu.php'); ?>

<!-- Food Search Section -->
<section class="food-search text-center">
    <div class="container">
        <form action="<?php echo SITEURL; ?>food-search.php" method="POST">
            <input type="search" name="search" placeholder="Search for Food.." required style="width: 800%;">
            <input type="submit" name="submit" value="Search" class="btn btn-primary">
        </form>
    </div>
</section>
<!-- End Food Search -->
<?php
if (isset($_SESSION['order'])) {
    echo $_SESSION['order'];
    unset($_SESSION['order']);
}


?>
<!-- Categories Section -->
<section class="categories">
    <div class="container">
        <h2 class="text-center">Explore Foods</h2>

        <?php
       // include('config/constants.php'); // Make sure DB connection is available

        $sql = "SELECT * FROM tbl_category WHERE Active='Yes' AND Featured='Yes' LIMIT 3";
        $res = mysqli_query($conn, $sql);
        $count = mysqli_num_rows($res);

        if ($count> 0) {

            while ($row = mysqli_fetch_assoc($res)) {
                $id = $row['Id'];
                $title = $row['Title'];
                $image_name = $row['Image_name'];
        ?>
                <a href="<?php echo SITEURL; ?>category-food.php?category_id=<?php echo $id; ?>">
                    <div class="box-3 float-container">
                        <?php
                        //check whether image available or not
                        if ($image_name == "") {
                            //display message
                            echo "<div class='error'>Image not available</div>";
                        } else {
                            //image available
                            ?>
                            <img src="<?php echo SITEURL; ?>images/category/<?php echo $image_name; ?>" alt="<?php echo $title; ?>" class="img-responsive img-curve">
                            <?php
                        }
                        ?>
                            
                       
                        <h3 class="float-text text-white"><?php echo $title; ?></h3>
                    </div>
                </a>
        <?php
            }
        } else {
            echo "<div class='error'>No categories found</div>";
        }
        ?>
        <div class="clearfix"></div>
    </div>
</section>
<!-- End Categories -->

<!-- Food Menu Section -->
<section class="food-menu">
    <div class="container">
        <h2 class="text-center">Food Menu</h2>
        <?php
        //display foods that are active
        $sql2 = "SELECT * FROM tbl_food WHERE active='Yes'AND featured='Yes' LIMIT 6";
        //execute the query
        $res2 = mysqli_query($conn, $sql2);
        //count rows
        $count2 = mysqli_num_rows($res2);
        //check whether food available or not
        if ($count2 > 0) {
            //food available
            while ($row2 = mysqli_fetch_assoc($res2)) {
                $id = $row2['Id'];
                $title = $row2['Title'];
                $price = $row2['price'];
                $description = $row2['Description'];
                $image_name = $row2['Image_name'];
        ?>

        <!-- Static Items Example -->
        <div class="food-menu-box">
            <div class="food-menu-img">
                <?php
                //check whether image available or not
                if ($image_name == "") {
                    //image available
                    echo "<div class='error'>Image not available</div>";
                } else {
                    ?>
                    <img src="<?php echo SITEURL; ?>images/food/<?php echo $image_name; ?>" alt="Chicke Hawain Pizza" class="img-responsive img-curve">
                    <?php
                }
                    ?>
                    
                    
            
                
            </div>
            <div class="food-menu-desc">
                <h4><?php echo $title; ?></h4>
                <p class="food-price">$<?php echo $price; ?></p>
                <p class="food-detail">
                    <?php echo $description; ?>
                </p>
                <br>
                <a href="<?php echo SITEURL; ?>order.php?food_id=<?php echo $row2['Id']; ?>" class="btn btn-primary">Order Now</a>
            </div>
        </div>

        <?php
                
            }
        } else {
                echo "<div class='error'>No featured foods available.</div>";

        }
?>
        <div class="clearfix"></div>
        <p class="text-center"><a href="#">See All Foods</a></p>
    </div>
</section>
<!-- End Food Menu -->

<?php include('partials-front/footer.php'); ?>
