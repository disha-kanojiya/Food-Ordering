 <?php
// Start session only if not already started
if (!isset($_SESSION)) {
    session_start();
}

// Define constants only if not already defined
if (!defined('SITEURL')) define('SITEURL', 'http://localhost/food_ordering/');
if (!defined('LOCALHOST')) define('LOCALHOST', 'localhost');
if (!defined('DB_USERNAME')) define('DB_USERNAME', 'root');
if (!defined('DB_PASSWORD')) define('DB_PASSWORD', '');
if (!defined('DB_NAME')) define('DB_NAME', 'food_order');

// Database connection on port 4306
$conn = mysqli_connect(LOCALHOST, DB_USERNAME, DB_PASSWORD, DB_NAME, 4306)
    or die("Database connection failed: " . mysqli_connect_error());
?>
