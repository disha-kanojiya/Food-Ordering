<?php
include('partials/menu.php');
?>

     <!-- Main Content Section Starts Here -->
     <div class="main-content">
        <div class="wrapper">
            <h1>Manage Admin</h1>
<br /> <br /> <br />
<?php
if(isset($_SESSION['add']))
{
    echo $_SESSION['add']; //display session message
    unset($_SESSION['add']); //remove session message
    
}
if(isset($_SESSION['delete']))
{
    echo $_SESSION['delete']; //display session message
    unset($_SESSION['delete']); //remove session message
}
if(isset($_SESSION['update']))
{
    echo $_SESSION['update']; //display session message
    unset($_SESSION['update']); //remove session message
}
if(isset ($_SESSION['user-not-found']))
{
    echo $_SESSION['user-not-found'];
    unset($_SESSION['user-not-found']);
}
if(isset($_SESSION['password-not-match']))
{
    echo $_SESSION['password-not-match'];
    unset($_SESSION['password-not-match']);
}

if(isset($_SESSION['change-pwd']))
{
    echo $_SESSION['change-pwd'];
    unset($_SESSION['change-pwd']);
}



?>
<br /> <br />
            <!-- button to add admin-->
             <a href="add-admin.php" class="btn-primary">Add Admin</a>
             <br /> <br /> <br />
            <table class="tbl-full">
                <tr>
                    <th>S.No.</th>
                    <th>Full Name</th>
                    <th>Username</th>
                    <th>Action</th>
                </tr>
                <?php
                 //query to get all admin
                 $sql = "SELECT * FROM tbl_admin";
                 //execute the query
                 $res = mysqli_query($conn, $sql);
                 //check whether the query is executed or not
                 if($res==TRUE)
                 {
                     //count rows to check whether we have admin or not
                     $count = mysqli_num_rows($res); //function to get all the rows in database
                     $sn=1;
                // check the num of rows
                if($count>0)
                {
                    //we have data in data base
                    while($rows = mysqli_fetch_assoc($res))
                    {
                        //get the values from individual columns
                        $id = $rows['Id'];
                        $full_name = $rows['Full_Name'];
                        $username = $rows['Username'];
                        ?>
                        <tr>
                            <td><?php echo $sn++; ?>.</td>
                            <td><?php echo $full_name; ?></td>
                            <td><?php echo $username; ?></td>
                            <td>
                                <a href="<?php echo SITEURL; ?>admin/update-password.php?Id=<?php echo $id; ?>" class="btn-primary">change password</a>
                            <a href="<?php echo SITEURL; ?>admin/update_admin.php?Id=<?php echo $id; ?>" class="btn-secondary">update admin</a>
                           <a href="<?php echo SITEURL; ?>admin/delete-admin.php?Id=<?php echo $id; ?>" class="btn-danger">Delete Admin</a>
                             </td>
                        </tr>
                            <?php
                    }
                }
                else
                {

                

                            ?>
                            <tr>
                            <td colspan="4">No Admin Added.</td>
                        </tr>
                        <?php
                    }
                }
                ?>
            
                
                    
                
                 

                
                        
                </td>
                </tr>
            
            </div>
</div>
     <!-- Main Content Section Ends Here -->
                </table>
                </div>
<?php include('partials/footer.php'); ?>

