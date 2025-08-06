<?php
include('partials/menu.php');
?>
<div class="main-content">
<div class="wrapper">
<h1>Manage Order</h1>

            
             <br /> <br /> <br />
             <?php
             if(isset($_SESSION['update']))
             {
                 echo $_SESSION['update']; //display session message
                 unset($_SESSION['update']); //remove session message
             }
             ?>
             <br><br><br>

            <table class="tbl-full">
                <tr>
                    <th>S.No.</th>
                    <th>Food</th>
                    <th>Price</th>
                    <th>Qty</th>
                    <th>Total</th>
                    <th>Order Date</th>
                    <th>Status</th>
                    <th>Customer Name</th>
                    <th>Contact</th>
                    <th>Email</th>
                    <th>Address</th>
                    <th>Actions</th>

                <?php
                   //get all the orders from database
                  $sql = "SELECT * FROM tbl_order ORDER BY Id DESC";
                  //execute the query
                  $res = mysqli_query($conn, $sql);
                  //count rows to check whether we have orders or not
                  $count = mysqli_num_rows($res);
                  //create serial number
                  $sn = 1;

                  if($count>0)
                  {
                      //order available
                      while($row=mysqli_fetch_assoc($res))
                      {
                          //get all the values
                          $id=$row['Id'];
                          $food=$row['Food'];
                          $price=$row['Price'];
                          $qty=$row['Qty'];
                          $total=$row['Total'];
                          $order_date=$row['Order_date'];
                          $status=$row['Status'];
                          $customer_name=$row['Customer_name'];
                          $customer_contact=$row['Customer_contact'];
                          $customer_email=$row['Customer_email'];
                          $customer_address=$row['Customer_Address'];

                          ?>
                          <tr>
                             <td><?php echo $sn++; ?></td>
                    <td><?php echo $food; ?></td>
                    <td><?php echo $price; ?></td>
                    <td><?php echo $qty; ?></td>
                    <td><?php echo $total; ?></td>
                    <td><?php echo $order_date; ?></td>

                    <td>
                    <?php 
                      if($status=="Ordered")
                      {
                        echo "<label>$status</label>";
                      }
                      elseif($status=="On Delivery")
                      {
                        echo "<label style='color:orange;'>$status</label>";
                      }
                      elseif($status=="Delivered")
                      {
                        echo "<label style='color:green;'>$status</label>";
                      }
                      else
                      {
                        echo "<label style='color:red;'>$status</label>";
                      }



                     ?>
                   </td>

                    <td><?php echo $customer_name; ?></td>
                    <td><?php echo $customer_contact; ?></td><td></td>
                    <td><?php echo $customer_address; ?></td>
                
                       <td>
                        <a href="<?php echo SITEURL; ?>admin/update-order.php?id=<?php echo $id; ?>" class="btn-secondary">Update Order</a>
                          </tr>


                          <?php




                      }
                  }
                   else
                   {
                       //order not available
                       echo "<tr><td colspan='12' class='error'>Orders Not Available.</td></tr>";
                   }











                ?>


                </tr>
                <tr>
                   
                    
                </td>
                </tr>
            </table>
</div>
</div>
    

<?php
include('partials/footer.php');
?>