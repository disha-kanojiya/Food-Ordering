<?php
include('partials/menu.php');
?>
<div class="main-content">
<div class="wrapper">
<h1>Manage Category</h1>
<br /> <br />

<?php
if(isset($_SESSION['add']))
{
    echo $_SESSION['add']; //display session message
    unset($_SESSION['add']); //remove session message
}
if(isset ($_SESSION['remove']))
{
    echo $_SESSION['remove']; //display session message
    unset($_SESSION['remove']); //remove session message
}
if(isset ($_SESSION['delete']))
{
    echo $_SESSION['delete']; //display session message
    unset($_SESSION['delete']); //remove session message
}
if(isset ($_SESSION['no-category-found']))
{
    echo $_SESSION['no-category-found']; //display session message
    unset($_SESSION['no-category-found']); //remove session message
}

?>
<br><br>

            <!-- button to add admin-->
             <a href="<?php echo SITEURL; ?>admin/add-category.php" class="btn-primary">Add Category</a>
             <br /> <br /> <br />
            <table class="tbl-full">
                <tr>
                    <th>S.No.</th>
                    <th>Title</th>
                    <th>Image</th>
                    <th>Featured</th>
                    <th>Active</th>
                    <th>Actions</th>
                </tr>
                <tr>
<?php

$sql = "SELECT * FROM tbl_category";

//execute the query
$res = mysqli_query($conn, $sql);

//count rows
$count = mysqli_num_rows($res);

//serial number
$sn=1;
//check whether we have category or not
if($count>0)
{
    //we have data in database
    //get the data and display
while($rows=mysqli_fetch_assoc($res))
{
    //get the values from individual columns
   $id = isset($rows['Id']) ? $rows['Id'] : '';
$title = isset($rows['Title']) ? $rows['Title'] : '';
$image_name = isset($rows['Image_name']) ? $rows['Image_name'] : '';
$featured = isset($rows['Featured']) ? $rows['Featured'] : '';
$active = isset($rows['Active']) ? $rows['Active'] : '';

    ?>
    <tr>
                    <td><?php echo $sn++; ?></td>
                    <td><?php echo $title; ?></td>

 <td>
    <?php
    if ($image_name != "") {
        ?>
        <img src="../images/category/<?php echo $image_name; ?>" width="100px">
        <?php
    } else {
        echo "<div class='error'>Image not added</div>";
    }
    ?>
</td>

                    <td><?php echo $featured; ?></td>
                    <td><?php echo $active; ?></td>
                    <td>
                    <a href="<?php echo SITEURL; ?>admin/update-category.php?id=<?php echo $id; ?>" class="btn-secondary">update Category</a>
                   <a href="<?php echo SITEURL; ?>admin/delete-category.php?id=<?php echo $id; ?>&image_name=<?php echo $image_name; ?>" class="btn-danger">Delete Category</a>

                    </td>
                </tr>


<?php
}
}
else

     {       //we do not have data
            //and display the message inside table
   ?>
<tr>
    <td colspan="6"><div class="error">No Category Added.</div></td>
</tr>
<?php
}
?>

            </table>
</div>
</div>
    

<?php
include('partials/footer.php');
?>