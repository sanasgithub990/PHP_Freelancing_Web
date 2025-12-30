<?php
session_start();
include("conn.php");

if (isset($_GET['influencerID'], $_GET['ID'])) {

    $influencer = $_GET['influencerID'];
    $ID = $_GET['ID'];
    $delete_conn = "DELETE FROM connections WHERE `From` = '$influencer' AND `To` = '$ID'";

    $delete_notification = "DELETE FROM notifications WHERE `From` = '$influencer' AND `To` = '$ID'";
    mysqli_query($conn, $delete_notification);


    mysqli_query($conn, $delete_notification);

    if (mysqli_query($conn, $delete_conn)) {
        header("Location: account.php");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
if (isset($_GET['user'], $_GET['userID'])) {
    $user = $_GET['user'];
    $userID = $_GET['userID'];
    $delete_conn = "DELETE FROM connections WHERE `From` = '$user' AND `To` = '$userID'";

    $delete_notification = "DELETE FROM notifications WHERE `From` = '$user' AND `To` = '$userID'";
    mysqli_query($conn, $delete_notification);

    if (mysqli_query($conn, $delete_conn)) {
        header("Location: user.php");
        exit();
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }
}
