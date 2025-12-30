<?php
include("conn.php");

if (isset($_GET['From'])) {
    $FromID = $_GET['From'];
    $update_status = "UPDATE `connections` SET `status` = '1' WHERE `From`  = $FromID ";
    mysqli_query($conn, $update_status);
}

include('header.php');
?>

<style>
    body {
        font-family: 'Roboto', sans-serif;
        background-color: #f8f9fa;
    }

    .notification-item {
        background-color: #fff;
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        margin-bottom: 20px;
        padding: 20px;
    }

    .notification-item-details {
        font-size: 14px;
        color: #6c757d;
    }

    .notification-item-text {
        font-size: 12px;
        color: #444;
    }

    .btn-accept {
        background-color: #007bff;
        border: none;
        color: #fff;
        border-radius: 5px;
        padding: 8px 20px;
        font-size: 16px;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    .btn-accept:hover {
        background-color: #0056b3;
    }
</style>

<div class="container mt-5">
    <h1 class="mb-4">Notifications</h1>
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <?php
            if (isset($_GET['From'], $_GET['To'])) {
                $toID = $_GET['To'];

                $notification = "SELECT ID FROM notifications WHERE `status` = '1' ";
                $conn_result = mysqli_query($conn, $notification);

                if ($conn_result && mysqli_num_rows($conn_result) > 0) {
            ?>

                    <div class="notification-item">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="notification-item-text">Not Found Any Notifications</div>
                            </div>
                          
                        </div>
                    </div>
                    <?php


                } else {

                    $notification = "SELECT * FROM notifications WHERE `To` = $toID";
                    $noti_result = mysqli_query($conn, $notification);
                    while ($noti_row = mysqli_fetch_array($noti_result)) {
                    ?>
                        <div class="notification-item">
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="notification-item-details"><?php echo $noti_row['Date']; ?></div>
                                    <div class="notification-item-text"><?php echo $noti_row['Message']; ?></div>
                                </div>
                                <div class="col-md-4 d-flex justify-content-end align-items-center">
                                    <?php
                                    echo '<a href="accept.php?user=' . $noti_row['From'] . '&userID=' . $noti_row['To'] .  '" class="ml-auto btn btn-light btn-sm">Accept</a>';
                                    ?>
                                </div>
                            </div>
                        </div>
            <?php
                    }
                }
            }
            ?>
        </div>
    </div>
</div>

<?php
include("footer.php");
?>