<?php include('partials/menu.php'); ?>

<div class="main-content"></div>
<div class="wrapper">
<h1>Change Password</h1>
<br><br>
<?php 
if(isset($_SESSION['password-not-match']))
{
    echo $_SESSION['password-not-match'];
    unset($_SESSION['password-not-match']);
}
?>

<form action="" method="POST"></form>

<table class="tbl-30">
    <tr>
        <td>Current Password:</td>
        <td>
            <input type="password" name="current_password" placeholder="Current Password">
        </td>
        </tr>
        <tr>
        <td>New Password:</td>
        <td>
            <input type="password" name="new_password" placeholder="New Password">
        </td>
        </tr>
        <tr>
        <td>Confirm Password:</td>
        <td>
            <input type="password" name="confirm_password" placeholder="Confirm Password">
        </td>
        </tr>
        <tr>
        <td colspan="2">
            <input type="submit" name="submit" value="Change Password" class="btn-secondary">
        </td>
        </tr>
        <tr>
        <td colspan="2">
            <input type="hidden" name="id" value="<?php echo $id; ?>">
            
        </td>
        </tr>
    
</div>
</div>

</form>
</table>
<?php
if(isset($_POST['submit']))
{
    //"clicked";

    //1. get the data from form
$id = $_POST['id'];
    $current_password = md5($_POST['current_password']);
    $new_password = md5($_POST['new_password']);
    $confirm_password = md5($_POST['confirm_password']);

    //2. sql query to update password
$sql = "SELECT * FROM tbl_admin WHERE Id=$id AND Password='$current_password'";
    $res = mysqli_query($conn, $sql);

    //3. Executing Query
    $res = mysqli_query($conn, $sql) ;

    //4.change password if current password is correct
    if($res==TRUE)
    {
        $count = mysqli_num_rows($res);

        if($count==1)
        {
            //user exits and password can be changed
            //echo "User Found"; 
            // check whether the new password and confirm password match or not
              if($new_password==$confirm_password)
            {
                //update the password
                $sql2 = "UPDATE tbl_admin SET
                Password = '$new_password'
                WHERE Id=$id
                ";
                //execute query
                $res2 = mysqli_query($conn, $sql2);
                //check whether the query is executed or not
                if($res2==TRUE)
                {
                     //display success message
                     $_SESSION['change-pwd'] = "<div class='success'>Password Changed Successfully.</div>";
                     //redirect page to manage admin
                     header("location:".SITEURL.'admin/manage-admin.php');
                }
                    }
            }
            else
                {
                    //display error message
                    $_SESSION['pwd-not-match'] = "<div class='error'>Current Password Did Not Match.</div>";
                    //redirect page to manage admin
                    header("location:".SITEURL.'admin/manage-admin.php');
                }

                    //redirect to manage admin page with error message
                    $_SESSION['password-not-match'] = "<div class='error'>Password Did Not Match.</div>";
                    //redirect page to manage admin
                    header("location:".SITEURL.'admin/manage-admin.php');
                }
        else
        {
            //user does not exist set message and redirect
            $_SESSION['user-not-found'] = "<div class='error'>User Not Found.</div>";
            //redirect page to manage admin
            header("location:".SITEURL.'admin/manage-admin.php');
        }
    }

?>



<?php include('partials/footer.php'); ?>
