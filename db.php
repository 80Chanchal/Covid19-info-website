<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "covid19_db";

try {
    $conn = mysqli_connect($host, $user, $pass);
    if($conn) {
        $db_select = mysqli_select_db($conn, $dbname);
        if(!$db_select) {
            die("Database selection failed: " . mysqli_error($conn));
        }
    }
} catch(Exception $e) {
    die("Connection failed: " . $e->getMessage());
}

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
