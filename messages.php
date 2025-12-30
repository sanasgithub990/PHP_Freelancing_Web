<?php
include("header.php");
include("conn.php");
if (isset($_GET['id'])) {
    $id = $_GET['id'];
}
$user = $_SESSION['ID'];

?>



<div class="py-5">
    <div class="container">
        <div class="row">

            <main class="col col-xl-12 order-xl-2 col-lg-12 order-lg-1 col-md-12 col-sm-12 col-12">
                <div class="box shadow-sm rounded bg-white mb-3 osahan-chat">
                    <h5 class="pl-3 pt-3 pr-3 border-bottom mb-0 pb-3">Messaging</h5>
                    <div class="row m-0">
                        <div class="border-right col-lg-5 col-xl-4 px-0">
                            <div class="osahan-chat-left">
                                <div class="position-relative icon-form-control p-3 border-bottom">
                                    <i class="fa fa-search position-absolute"></i>
                                    <input placeholder="Search messages" type="text" class="form-control">
                                </div>
                                <div class="osahan-chat-list">
                                    <?php
                                    $query = "SELECT DISTINCT reciever, sender
                                        FROM messages
                                        WHERE reciever = '$user' OR sender = '$user'";

                                    $result = mysqli_query($conn, $query);

                                    $contacts = array(); // To store unique sender or receiver combinations

                                    while ($row = mysqli_fetch_assoc($result)) {
                                        $reciever = $row['reciever'];
                                        $sender = $row['sender'];
                                        $c_id = ($sender != $user) ? $sender : $reciever;

                                        // Check if this combination is already in the array
                                        $exists = false;
                                        foreach ($contacts as $contact) {
                                            if (
                                                ($contact['sender'] == $sender && $contact['reciever'] == $reciever) ||
                                                ($contact['sender'] == $reciever && $contact['reciever'] == $sender)
                                            ) {
                                                $exists = true;
                                                break;
                                            }
                                        }

                                        // If not, add it to the array and display the contact
                                        if (!$exists) {
                                            $contacts[] = array('sender' => $sender, 'reciever' => $reciever);
                                            $query = "SELECT * FROM users WHERE UserID='$c_id'";
                                            $run = mysqli_query($conn, $query);
                                            $row = mysqli_fetch_array($run);
                                            echo '
                                        <a href="messages.php?id=' . $row['UserID'] . '"><div
                                            class="p-3 d-flex align-items-center border-bottom osahan-post-header overflow-hidden">
                                            <div class="dropdown-list-image mr-3"><img class="rounded-circle"
                                                    src="images/s1.png" alt=""></div>
                                            <div class="font-weight-bold mr-1 overflow-hidden">
                                                <div class="text-truncate">' . $row['Name'] . '</div>
                                                <div class="small text-truncate overflow-hidden text-black-50"><i
                                                        class="mdi mdi-check text-primary"></i> Pellentesque semper ex
                                                    diam, at tristique ipsum varius sed. Pellentesque non metus
                                                    ullamcorper</div>
                                            </div>
                                            <span class="ml-auto mb-auto">
                                                <div class="text-right text-muted pt-1 small">00:21PM</div>
                                            </span>
                                        </div></a>';
                                        }
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-7 col-xl-8 px-0">
                            <div class="p-3 d-flex align-items-center  border-bottom osahan-post-header">
                                <div class="font-weight-bold mr-1 overflow-hidden">
                                    <div class="text-truncate">Carl Jenkins
                                    </div>
                                </div>
                                <span class="ml-auto">
                                    <button type="button" class="btn btn-light btn-sm rounded">
                                        <i class="mdi mdi-phone"></i>
                                    </button>
                                    <button type="button" class="btn btn-light btn-sm rounded">
                                        <i class="mdi mdi-video"></i>
                                    </button>
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-light btn-sm rounded" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="mdi mdi-dots-vertical"></i>
                                        </button>
                                        <div class="dropdown-menu dropdown-menu-right">
                                            <button class="dropdown-item" type="button"><i class="mdi mdi-trash"></i>
                                                Delete</button>
                                            <button class="dropdown-item" type="button"><i class="mdi mdi-x-circle"></i>
                                                Turn Off</button>
                                        </div>
                                    </div>
                                </span>
                            </div>
                            <div id="message_box" class="osahan-chat-box p-3 border-top border-bottom bg-light">
                            </div>
                            <div class="w-100 border-top border-bottom">
                                <textarea placeholder="Write a message…" name="message" id="message" class="form-control border-0 p-3 shadow-none" rows="2"></textarea>
                            </div>
                            <div class="p-3 d-flex align-items-center">
                                <div class="overflow-hidden">
                                    <button type="button" class="btn btn-light btn-sm rounded">
                                        <i class="mdi mdi-image"></i>
                                    </button>
                                    <button type="button" class="btn btn-light btn-sm rounded">
                                        <i class="mdi mdi-paperclip"></i>
                                    </button>
                                    <button type="button" class="btn btn-light btn-sm rounded">
                                        <i class="mdi mdi-camera"></i>
                                    </button>
                                </div>
                                <div class="d-flex justify-content-between ml-auto">
                                    <?php
                                    $query = "SELECT * FROM users ";
                                    $result = mysqli_query($conn, $query);
                                    $row = mysqli_fetch_array($result);
                                    
                                    while ($row = mysqli_fetch_array($result)) {
                                        if ($row['UserType'] == 2) {
                                    ?>
                                        <span class="ml-2">
                                            <button type="button" id="sendOfferBtn" class="btn btn-info btn-sm rounded" data-toggle="modal" data-target="#sendOfferModal">
                                                Send Offer
                                            </button>
                                        </span>
                                    <?php
                                    }
                                }
                                    ?>

                                    <span class="ml-2">
                                        <button type="button" id="sendMessageBtn" class="btn btn-success btn-sm rounded">
                                            <i class="mdi mdi-send"></i> Send
                                        </button>
                                    </span>
                                </div>
                                <div class="modal fade" id="sendOfferModal" tabindex="-1" role="dialog" aria-labelledby="sendOfferModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="sendOfferModalLabel">Send Offer</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <form>
                                                    <div class="form-group">
                                                        <label for="offerName">Name:</label>
                                                        <input type="text" class="form-control" id="offerName" placeholder="Name">
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="offerDescription">Description:</label>
                                                        <textarea class="form-control" id="offerDescription" rows="3" placeholder="Description"></textarea>
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="offerUpload">Upload:</label>
                                                        <input type="file" class="form-control-file" id="offerUpload">
                                                    </div>
                                                </form>
                                            </div>

                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                <button type="button" class="btn btn-primary">Send Offer</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                            </div>
                        </div>
                    </div>
                </div>
            </main>

        </div>
    </div>
</div>

<?php

include("footer.php");
?>