<?php 
session_start();

// Create connection
$conn = mysqli_connect("localhost", "root", "", "e_learning_website");

// Check connection
if ($conn) {
    echo "connection successful";
} else {
    die("Connection failed: " . mysqli_connect_error());
}

// No need for mysqli_select_db because DB is already selected in mysqli_connect
$name  = $_POST['name'];
$pass  = $_POST['password'];

// Query
$q = "SELECT * FROM login WHERE username='$name' AND password='$pass'";

$result = mysqli_query($conn, $q);
$res    = mysqli_fetch_assoc($result);
$num    = mysqli_num_rows($result);

if ($num == 1) {
    if ($res['username'] == 'admin') {
        header("Location: admin/admin_main.php");
    } else {
        $_SESSION['username'] = $name;
        header("Location: index.php");
    }
} else {
    $_SESSION['error'] = "error";
    header("Location: login.php");
}
?>
