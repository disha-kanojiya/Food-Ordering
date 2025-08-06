<?php include('partials-front/menu.php'); ?>

<!-- food search section starts here -->
<section class="food-search text-center">
    <div class="container">
        <h2>Foods on your search</h2>
    </div>
</section>
<!-- food search section ends here -->

<!-- food menu section starts here -->
<section class="food-menu">
    <div class="container">
        <h2 class="text-center">Food Menu</h2>
        <?php
        //get the search keyword
        $search = $_POST['search'];

        //sql query to get food based on search keyword
        $sql = "SELECT * FROM tbl_food WHERE title LIKE '%$search%' OR description LIKE '%$search%'";

        //execute query
        $res = mysqli_query($conn, $sql);

        //count rows
        $count = mysqli_num_rows($res);

        //check whether food available
        if ($count > 0) {
            //food available
            while ($row = mysqli_fetch_assoc($res)) {
                //get the details
                $id = $row['Id'];
                $title = $row['Title'];
                $price = $row['price'];
                $description = $row['Description'];
                $image_name = $row['Image_name'];
                ?>
                
                <div class="food-menu-box">
                    <div class="food-menu-img">
                        <?php
                        //check whether image available or not
                        if ($image_name == "") {
                            //image not available
                            echo "<div class='error'>Image not available</div>";
                        } else {
                            //image available
                            ?>
                            <img src="<?php echo SITEURL; ?>images/food/<?php echo $image_name; ?>" alt="<?php echo $title; ?>" class="img-responsive img-curve">
                            <?php
                        }
                        ?>
                    </div>

                    <div class="food-menu-desc">
                        <h4><?php echo $title; ?></h4>
                        <p class="food-price"><?php echo $price; ?></p>
                        <p class="food-detail">
                            <?php echo $description; ?>
                        </p>
                        <br>
                        <a href="#" class="btn btn-primary">Order Now</a>
                    </div>
                </div>
                <?php
            } // end while loop
        } else {
            //food not available
            echo "<div class='error'>Food not found.</div>";
        }
        ?>
        <div class="clearfix"></div>
    </div>
</section>
<!-- food menu section ends here -->

<?php include('partials-front/footer.php'); ?>
