<?php
session_start();
include("conn.php");
if (isset($_GET['user'], $_GET['userID'])) {

    $user = $_GET['user'];
    $userID = $_GET['userID'];
    // $userName = $_GET['userName'];
    $notification_msg = "connection request Accepted";

    $insert_notification = "INSERT INTO notifications (`Message`, `From`, `To`, `status`) 
                        VALUES ('$notification_msg', '$userID', '$user', '1')";

    if (mysqli_query($conn, $insert_notification)) {
        //header("Location: user.php");
    } else {
        echo "Error: " . mysqli_error($conn); 
    }
}
