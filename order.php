<?php include('partials-front/menu.php'); ?>
<?php include('config/constants.php'); ?>

<?php
// Check if food_id is passed
if (isset($_GET['food_id'])) {
    $food_id = $_GET['food_id'];

    // Get the food details from DB
    $sql = "SELECT * FROM tbl_food WHERE id = $food_id";
    $res = mysqli_query($conn, $sql);

    if (mysqli_num_rows($res) == 1) {
        $row = mysqli_fetch_assoc($res);
        $title = $row['Title'];
        $price = $row['price'];
        $image_name = $row['Image_name'];
    } else {
        header('location:' . SITEURL);
        exit();
    }
} else {
    header('location:' . SITEURL);
    exit();
}
?>

<!-- Order Form Section Starts Here -->
<section class="food-search text-center">
    <div class="container">
        <h2 class="text-center text-white">Fill this form to confirm your order.</h2>

        <form action="" method="POST" class="order-box">
            <!-- Selected Food -->
            <fieldset class="food-box">
                <legend class="legend-food">Selected Food</legend>
                <div class="food-selected">
                    <div class="food-img">
                        <?php if ($image_name != ""): ?>
                            <img src="<?php echo SITEURL; ?>images/food/<?php echo $image_name; ?>" alt="<?php echo $title; ?>" class="img-responsive img-curve">
                        <?php else: ?>
                            <div class="error">Image not available</div>
                        <?php endif; ?>
                    </div>
                    <div class="food-desc">
                        <h3><?php echo $title; ?></h3>
                        <input type="hidden" name="food" value="<?php echo $title; ?>">
                        <p class="food-price"><?php echo $price; ?></p>

                        <label for="qty" class="order-label">Quantity</label>
                        <input type="number" name="qty" id="qty" class="input-responsive" value="1" required>
                        <input type="hidden" name="price" value="<?php echo $price; ?>">
                    </div>
                </div>
            </fieldset>

            <!-- Delivery Details -->
            <fieldset class="delivery-box">
                <legend class="legend-delivery">Delivery Details</legend>

                <input type="text" name="full-name" placeholder="E.g. Disha Kanojiya" class="input-responsive" required><br><br>
                <input type="tel" name="contact" placeholder="E.g. 9843xxxxxx" class="input-responsive" required><br><br>
                <input type="email" name="email" placeholder="E.g. hi@dishakanojiya.com" class="input-responsive" required><br><br>
                <textarea name="address" rows="5" placeholder="E.g. Street, City, Country" class="input-responsive" required></textarea>

                <input type="submit" name="submit" value="Confirm Order" class="btn btn-primary">
            </fieldset>
        </form>

        <?php
        // Check whether submit button is clicked or not
        if (isset($_POST['submit'])) {
            // Get all the details from the form
            $food = mysqli_real_escape_string($conn, $_POST['food']);
            $price = floatval($_POST['price']);
            $qty = intval($_POST['qty']);

            $total = $price * $qty;
            $order_date = date("Y-m-d h:i:sa");
            $status = "Ordered"; // Ordered, On Delivery, Delivered, Cancelled

            // Escape user inputs
            $customer_name = mysqli_real_escape_string($conn, $_POST['full-name']);
            $customer_contact = mysqli_real_escape_string($conn, $_POST['contact']);
            $customer_email = mysqli_real_escape_string($conn, $_POST['email']);
            $customer_address = mysqli_real_escape_string($conn, $_POST['address']);

            // Insert into database
            $sql2 = "INSERT INTO tbl_order SET
                Food = '$food',
                Price = $price,
                Qty = $qty,
                Total = $total,
                Order_date = '$order_date',
                Status = '$status',
                Customer_name = '$customer_name',
                Customer_contact = '$customer_contact',
                Customer_email = '$customer_email',
                Customer_Address = '$customer_address'";

            $res2 = mysqli_query($conn, $sql2);

            // Check if query executed
            if ($res2 == true) {
                $_SESSION['order'] = "<div class='success text-center'>Order placed successfully.</div>";
                header("location:" . SITEURL);
                exit();
            } else {
                echo "<div class='error text-center'>Failed to place order. " . mysqli_error($conn) . "</div>";
                // Uncomment after debugging
                // $_SESSION['order'] = "<div class='error text-center'>Failed to place order.</div>";
                // header("location:" . SITEURL);
                // exit();
            }
        }
        ?>
    </div>
</section>

<?php include('partials-front/footer.php'); ?>
