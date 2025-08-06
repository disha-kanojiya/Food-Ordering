<?php 
    include('config/constants.php'); // Contains SITEURL & DB credentials
    include('partials-front/menu.php');

    

    

    // 1. Check if category_id is passed
    if(isset($_GET['category_id'])) {
        $category_id = $_GET['category_id'];
        // 2. Fetch category title
        $sql = "SELECT title FROM tbl_category WHERE id=$category_id";
        $res = mysqli_query($conn, $sql);
      $row = mysqli_fetch_assoc($res);
      $category_title = $row['title'];


    } else {
        header('location:'.SITEURL);
    }
?>

<!-- Food Search Section -->
<section class="food-search text-center">
    <div class="container">
       <h2>Foods on your search <span class="text-white"><?php echo $category_title; ?></span></h2>

    </div>
</section>

<!-- Food Menu Section -->
<section class="food-menu">
    <div class="container">
        <h2 class="text-center">Food Menu</h2>

        <?php
            // 3. Get foods under selected category
            $sql2 = "SELECT * FROM tbl_food WHERE category_id=$category_id";
            $res2 = mysqli_query($conn, $sql2);
            
            if(mysqli_num_rows($res2) > 0) {
                while($row2 = mysqli_fetch_assoc($res2)) {
                    $title = $row2['Title'];
                    $price = $row2['price'];
                    $description = $row2['Description'];
                    $image_name = $row2['Image_name'];
        ?>

        <div class="food-menu-box">
            <div class="food-menu-img">
                <?php
                    if($image_name == "") {
                        echo "<div class='error'>Image not available</div>";
                    } else {
                        //image available
                        ?>
                        <img src="<?php echo SITEURL; ?>images/food/<?php echo $image_name; ?>" alt="Chicke Hawain Pizza" class="img-responsive img-curve">
                        <?php
                    }
                ?>
            </div>

            <div class="food-menu-desc">
                <h4><?php echo $title; ?></h4>
                <p class="food-price"><?php echo $price; ?></p>
                <p class="food-detail"><?php echo $description; ?></p>
                <br>
                <a href="<?php echo SITEURL; ?>order.php?food_id=<?php echo $row2['Id']; ?>" class="btn btn-primary">Order Now</a>
            </div>
        </div>

        <?php
                }
            } else {
                echo "<div class='error'>Food not found in this category.</div>";
            }
        ?>

        <div class="clearfix"></div>
    </div>
</section>

<?php include('partials-front/footer.php'); ?>

