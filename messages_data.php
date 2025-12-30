
<?php
session_start();
?>
<div class="text-center my-3">
    <span class="px-3 py-2 small bg-white shadow-sm  rounded">DEC 21, 2020</span>
</div>
<?php
    if (isset($_POST['id'])) {
        $chat = $_POST['id'];
        $id = $_SESSION['ID'];
        include("conn.php");
        $fetchQuery = "SELECT * FROM messages WHERE (sender='$chat' AND reciever='$id') OR (sender='$id' AND reciever='$chat') ORDER BY sent_at ASC";
        $result = mysqli_query($conn, $fetchQuery);
        echo "<ul class='messages-content'>";
            while ($row = mysqli_fetch_array($result)) {
                $sender = $row['sender'];
                $message = $row['message'];
                $reciever = $row['reciever'];

                if ($id == $reciever) {
                    echo '<div class="d-flex align-items-center osahan-post-header">
                            <div class="dropdown-list-image mr-3 mb-auto"><img class="rounded-circle"
                                    src="images/s1.png" alt=""></div>
                            <div class="mr-1">
                                <p>' . $message . '</p>
                            </div>
                        </div>
                        <span class="ml-auto">
                            <div class="text-right text-muted pt-1 small">00:21PM</div>
                        </span>';
                    } else if ($id == $sender) {

                        echo '<div class="d-flex mt-4 align-items-center osahan-post-header justify-content-end">
                            <div class="mr-3 mb-2 text-right">
                                <p>'.$message.'</p>
                            </div>
                            <div class="dropdown-list-image ml-3 mb-auto"><img class="rounded-circle"
                                    src="images/s1.png" alt=""></div>
                        </div>
                        <span class="ml-auto" style="margin-right: -10px;">
                            <div class="text-right text-muted small">00:21PM</div>
                        </span>';
        }
    }
}
echo "</ul>";
?>