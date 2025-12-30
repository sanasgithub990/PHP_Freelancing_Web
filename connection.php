<?php

session_start();
include("conn.php");

if (isset($_GET['influencerID'], $_GET['ID'])) {

    $influencer = $_GET['influencerID'];
    $ID = $_GET['ID'];
    $influName = $_GET['influencerName'];
    $notification_msg = "connection request from, " . $influName;
    $conn_query = "INSERT INTO connections (`From`, `To`,  `status`) VALUES ('$influencer', '$ID', '0')";

    $insert_notification = "INSERT INTO notifications (`Message`, `From`, `To`, `status`) 
    VALUES ('$notification_msg', '$influencer', '$ID', '0')";

    mysqli_query($conn, $insert_notification);

    if (mysqli_query($conn, $conn_query)) {
        header("Location: account.php");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

if (isset($_GET['user'], $_GET['userID'])) {

    $user = $_GET['user'];
    $userID = $_GET['userID'];
    $userName = $_GET['userName'];
    $notification_msg = "connection request from, " . $userName;
    $conn_query = "INSERT INTO connections (`From`, `To`,  `status`) VALUES ('$user', '$userID', '0')";

    $insert_notification = "INSERT INTO notifications (`Message`, `From`, `To`, `status`) 
    VALUES ('$notification_msg', '$user', '$userID', '0')";

    mysqli_query($conn, $insert_notification);

    if (mysqli_query($conn, $conn_query)) {
        header("Location: user.php");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
