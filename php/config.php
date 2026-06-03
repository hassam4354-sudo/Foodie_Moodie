<?php
$conn = mysqli_connect("localhost", "root", "", "foodie_moodie");

if(!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set charset to avoid encoding issues
mysqli_set_charset($conn, "utf8");
?>