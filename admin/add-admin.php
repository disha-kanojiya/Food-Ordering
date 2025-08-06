<?php
include('partials/menu.php');?>


<div class="main-content">
    <div class="wrapper">
        <h1>Add Admin</h1>
        <br> <br>
        <?php
if(isset($_SESSION['add']))
{
    echo $_SESSION['add']; //display session message
    unset($_SESSION['add']); //remove session message
}
?>
   <form action="" method="POST"> 
   <table class="tbl-30">
   
    <tr>
        <td>Full Name:</td>
        <td><input type="text" name="full_name" placeholder="Enter Your Name"></td>

    </tr>
     <tr>
        <td>User Name:</td>
        <td><input type="text" name="user_name" placeholder=" Your UserName"></td>

    </tr>
     <tr>
        <td>Password:</td>
        <td><input type="password" name="password" placeholder="Your Password"></td>

    </tr>
    <tr>
        <td colspan="2">
            <input type="submit" name="submit" value="Add Admin" class="btn-secondary">
        </td>
    </tr>
   </table>
 </form>
<?php
include('partials/footer.php');
?>
<?php
//process the value from form and save it in database
//check whether the button is clicked or not
if(isset($_POST['submit']))
{

    //echo "clicked";
    //1. get the data from form
    $full_name = $_POST['full_name'];
    $user_name = $_POST['user_name'];
    $password = md5($_POST['password']); //pasword encryption by Md5

    //2. sql query to save the data in database
    $sql = "INSERT INTO tbl_admin SET
        Full_Name = '$full_name',
        Username = '$user_name',
        Password = '$password'
    ";
  
// Executing Query
$res = mysqli_query($conn, $sql) or die(mysqli_error($conn));
//4.check whether the (Query is executed) data is inserted or not and display appropriate message
if($res==TRUE)
{
    //data inserted
    // "Data Inserted";
    //create a session variable to display message
    $_SESSION['add'] = "Admin Added Successfully";
    //redirect page to manage admin
    header("location:".SITEURL.'admin/manage-admin.php');
}
else
{
    //failed to insert data
    //echo "Failed to insert data";
    //create a session variable to display message
    $_SESSION['add'] = "Failed to Add Admin Try Again Later";
    //redirect page to manage admin
    header("location:".SITEURL.'admin/add-admin.php');
}


}


?>