<?php 
    //include constants.php for site url
     include('../config/constants.php');

    //1. get the ID of Admin to be deleted
   $Id = $_GET['Id'];
  

    //2. create sql query to delete admin
    $sql = "DELETE FROM tbl_admin WHERE Id=$Id";

    //4. execute the query
    $res = mysqli_query($conn, $sql);

    //check whether the query executed successfully or not
     if($res==TRUE)
     {
        //echo "admin Deleted";
        //create a session variable to display message
        $_SESSION['delete'] = "<div class='success'>Admin Deleted Successfully.</div>";
        //redirect to manage admin page
        header("location:".SITEURL.'admin/manage-admin.php');
     }
     else
     {
        //query executed and admin deleted
       // echo "failed to Deleted";
       $_SESSION['delete'] = "<div class='error'>Failed to Delete Admin Try Again Later</div>";
       header("location:".SITEURL.'admin/manage-admin.php');
     }
        
    //3.redirect to manage admin page with message

?>