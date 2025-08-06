<?php 
ob_start(); // Start output buffering
session_start();
include('../config/constants.php');


if (isset($_POST['submit'])) {
    $username = trim($_POST['username']);
    $password = md5($_POST['password']); // Hash the password

    // SQL query to check user
    $sql = "SELECT * FROM tbl_admin WHERE Username='$username' AND Password='$password'";
    $res = mysqli_query($conn, $sql);

    $count = mysqli_num_rows($res);

    if ($count == 1) {
        $_SESSION['login'] = "<div class='success'>Login Successfully.</div>";
        $_SESSION['user'] = $username;
        header('location:' . SITEURL . 'admin/');
        exit();
    } else {
        $_SESSION['login'] = "<div class='error text-center'>Username or Password did not match.</div>";
        header('location:' . SITEURL . 'admin/login.php');
        exit();
    }
}
?>

<html>
<head>
    <title>Login - Food Ordering Website</title>
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body class="login-page">
    <div class="overlay">
        <div class="login">
            <h1 class="text-center">Login</h1>
            <br>
            <?php 
            if (isset($_SESSION['login'])) {
                echo $_SESSION['login'];
                unset($_SESSION['login']);
            }
            ?>

            <form action="" method="POST" class="text-center">
                Username:<br>
                <input type="text" name="username" placeholder="Enter Username"><br><br>
                Password:<br>
                <input type="password" name="password" placeholder="Enter Password"><br><br>
                <input type="submit" name="submit" value="Login" class="btn-primary"><br>
            </form>

            <br>
            <p class="text-center">Created By - <a href="http://www.dishakanojiya.com">disha kanojiya</a></p>
        </div>
    </div>
</body>
<?php ob_end_flush(); ?>

</html>
