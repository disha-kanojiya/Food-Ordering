<?php include('partials/menu.php'); ?>

<div class="main-content">
    <div class="wrapper">
        <h1>Update Order</h1>
        <br><br>

        <?php
        // 1. Get the Order ID from the URL
        if (isset($_GET['id'])) {
            $id = $_GET['id'];

            // 2. Get the order details from the database
            $sql = "SELECT * FROM tbl_order WHERE id=$id";
            $res = mysqli_query($conn, $sql);

            // Check whether data is available
            if ($res == true && mysqli_num_rows($res) == 1) {
                // Get the data
                $row = mysqli_fetch_assoc($res);

                $food = $row['Food'];
                $qty = $row['Qty'];
                $price = $row['Price'];
                $status = $row['Status'];
                $customer_name = $row['Customer_name'];
                $customer_contact = $row['Customer_contact'];
                $customer_email = $row['Customer_email'];
                $customer_address = $row['Customer_Address'];
            } else {
                $_SESSION['no-order-found'] = "<div class='error'>Order Not Found.</div>";
                header('location:' . SITEURL . 'admin/manage_order.php');
                exit();
            }
        } else {
            header('location:' . SITEURL . 'admin/manage-order.php');
            exit();
        }
        ?>

        <form action="" method="POST">
            <table class="tbl-30">
                <tr>
                    <td>Food Name</td>
                    <td>
                        <input type="text" name="food" value="<?php echo $food; ?>" readonly>
                    </td>
                </tr>

                <tr>
                    <td>Price</td>
                    <td>
                        <input type="number" name="price" value="<?php echo $price; ?>" readonly>
                    </td>
                </tr>

                <tr>
                    <td>Qty</td>
                    <td>
                        <input type="number" name="qty" value="<?php echo $qty; ?>">
                    </td>
                </tr>

                <tr>
                    <td>Status</td>
                    <td>
                        <select name="status">
                            <option <?php if ($status == "Ordered") echo "selected"; ?> value="Ordered">Ordered</option>
                            <option <?php if ($status == "On Delivery") echo "selected"; ?> value="On Delivery">On Delivery</option>
                            <option <?php if ($status == "Delivered") echo "selected"; ?> value="Delivered">Delivered</option>
                            <option <?php if ($status == "Cancelled") echo "selected"; ?> value="Cancelled">Cancelled</option>
                        </select>
                    </td>
                </tr>

                <tr>
                    <td>Customer Name</td>
                    <td>
                        <input type="text" name="customer_name" value="<?php echo $customer_name; ?>">
                    </td>
                </tr>

                <tr>
                    <td>Customer Contact</td>
                    <td>
                        <input type="text" name="customer_contact" value="<?php echo $customer_contact; ?>">
                    </td>
                </tr>

                <tr>
                    <td>Customer Email</td>
                    <td>
                        <input type="text" name="customer_email" value="<?php echo $customer_email; ?>">
                    </td>
                </tr>

                <tr>
                    <td>Customer Address</td>
                    <td>
                        <textarea name="customer_address"><?php echo $customer_address; ?></textarea>
                    </td>
                </tr>

                <tr>
                    <td colspan="2">
                        <input type="hidden" name="id" value="<?php echo $id; ?>">
                        <input type="submit" name="submit" value="Update Order" class="btn-secondary">
                    </td>
                </tr>
            </table>
        </form>
<?php
//check whether the submit button is clicked or not
if (isset($_POST['submit'])) {
    // Get all the details from the form
    $id = $_POST['id'];
    $food = $_POST['food'];
    $price = $_POST['price'];
    $qty = $_POST['qty'];
    $total = $price * $qty;
    $status = $_POST['status'];
    $customer_name = $_POST['customer_name'];
    $customer_contact = $_POST['customer_contact'];
    $customer_email = $_POST['customer_email'];
    $customer_address = $_POST['customer_address'];

    //update the values
    $sql3 = "UPDATE tbl_order SET
        Food = '$food',
        Price = $price,
        Qty = $qty,
        Total = $total,
        Status = '$status',
        Customer_name = '$customer_name',
        Customer_contact = '$customer_contact',
        Customer_email = '$customer_email',
        Customer_address = '$customer_address'
        WHERE id=$id
        ";
    
       //execute the query
       $res3 = mysqli_query($conn, $sql3);
       //check whether the query executed or not
       if ($res3 == true) {
           //query executed and order updated
           $_SESSION['update'] = "<div class='success'>Order Updated Successfully.</div>";
           header('location:' . SITEURL . 'admin/manage_order.php');
       } else {
           //failed to update order
           $_SESSION['update'] = "<div class='error'>Failed to Update Order.</div>";
           header('location:' . SITEURL . 'admin/manage_order.php');
       }
}




?>

    </div>
</div>

<?php include('partials/footer.php'); ?>
