<?php include('partials/menu.php'); ?>
 <!-- Main Content Section Starts Here -->
     <div class="main-content">
        <div class="wrapper">
            <h1>Update Admin</h1>
<br > <br > 
<?php
//1. get the id of selected admin
$id = $_GET['Id'];
//2. create sql query to get the details
$sql = "SELECT * FROM tbl_admin WHERE Id=$id";
//3. execute the query
$res = mysqli_query($conn, $sql);
//4. check whether the query is executed or not
if($res==TRUE)
{
    //check whether the query is executed or not
    $count = mysqli_num_rows($res);
    //check whether we have admin data or not
    if($count==1)
    {
        //get the details
        //echo "Admin Available";
        $rows = mysqli_fetch_assoc($res);
        $full_name = $rows['Full_Name'];
        $username = $rows['Username'];
    }
    else
    {
        //redirect to manage admin page
        header("location:".SITEURL.'admin/manage-admin.php');
    }
}

?>
<form action="" method="POST">

    <table class="tbl-30">
<tr>
<td>Full Name:</td>
<td><input type="text" name="full_name" value="<?php echo $full_name; ?>"></td>
</tr>
<tr>
<td>User Name:</td>
<td><input type="text" name="user_name" value="<?php echo $username; ?>"></td>
<tr>
    <td colspan="2"></td>
    <input type="submit" name="submit" value="Update Admin" class="btn-secondary">
</tr>
</tr>
</table>
</form>
        </div>
     </div>
<?php
//check whether the submit button is clicked or not
if(isset($_POST['submit']))
{
    //1. get the data from form
    $full_name = $_POST['full_name'];
    $user_name = $_POST['user_name'];
    //2. create sql query to update admin
    $sql = "UPDATE tbl_admin SET
    Full_Name = '$full_name',
    Username = '$user_name'
    WHERE Id='$id'
    ";
//execute the query
$res = mysqli_query($conn, $sql);
//check whether the query is executed or not
if($res==TRUE)
{
    //query executed and admin updated
    //create a session variable to display message
    $_SESSION['update'] = "Admin Updated Successfully";
    //redirect page to manage admin
    header("location:".SITEURL.'admin/manage-admin.php');
}
else
{
    //failed to update admin
    //create a session variable to display message
    $_SESSION['update'] = "Failed to Update Admin";
    //redirect page to manage admin
    header("location:".SITEURL.'admin/manage-admin.php');



}
}
    ?>



     <?php include('partials/footer.php'); ?>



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

?>