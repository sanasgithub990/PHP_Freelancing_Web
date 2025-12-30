<?php
session_start();
include("conn.php");
if (isset($_POST['message'])) {
    $message = $_POST['message'];
    if ($message != null) {
        $receiver = $_POST['receiver'];
        $sender = $_SESSION['ID'];
        $add_message = "INSERT into messages (`message`, `reciever`, `sender`) VALUES('$message','$receiver','$sender')";
        $add = mysqli_query($conn, $add_message);
        if ($add) {
            echo "done";
        }
    }
}
