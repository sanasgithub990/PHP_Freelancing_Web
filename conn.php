<?php
$conn = mysqli_connect("localhost", "root", "", "log");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>