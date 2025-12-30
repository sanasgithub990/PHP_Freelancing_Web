<?php

session_start();
include("conn.php");
$influencer = 0;
if (isset($_SESSION["ID"]) && $_SESSION['type']) {
    $user = $_SESSION['ID'];
    $query = "SELECT `u_id` FROM `influencers` WHERE `u_id`='$user'";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_array($result);

    if ($row > 0) {
        $influencer = 1;
    }
}


?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>Influistan</title>

    <link rel="icon" type="image/png" href="images/smalllogo.png">

    <link href="css/bootstrap.min.css" rel="stylesheet">

    <link href="css/font-awesome.min.css" rel="stylesheet">

    <link href="css/materialdesignicons.min.css" media="all" rel="stylesheet" type="text/css">

    <link href="css/slick.css" rel="stylesheet" type="text/css">

    <link href="css/lightgallery.min.css" rel="stylesheet">

    <link href="vendor/select2/css/select2-bootstrap.css">

    <link href="css/custom.css" rel="stylesheet" type="text/css">

    <link href="css/select2.min.css" rel="stylesheet">

    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />



    <link href="css/style.css" rel="stylesheet">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-light topbar static-top shadow-sm bg-white osahan-nav-top px-0">
        <div class="container">

            <a class="navbar-brand" href="index.php"><img src="images/LOGO.png" alt=""></a>
            <form class="d-none d-sm-inline-block form-inline mr-auto my-2 my-md-0 mw-100 navbar-search" action="search.php" method="get">
                <div class="input-group">
                    <input type="text" name="search" id="search" name="searching" class="form-control bg-white small" placeholder="Find Services..." aria-label="Search" aria-describedby="basic-addon2">

                    <div class="input-group-append">
                        <button class="btn btn-success" type="submit">
                            <i class="fa fa-search fa-sm"></i>
                        </button>
                    </div>
                </div>
            </form>

            <ul class="navbar-nav align-items-center ml-auto">
                <li class="nav-item dropdown no-arrow no-caret mr-3 dropdown-notifications d-sm-none">
                    <a class="btn btn-icon btn-transparent-dark dropdown-toggle" href="#" id="searchDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fa fa-search fa-fw"></i>
                    </a>

                    <div class="dropdown-menu dropdown-menu-right p-3 shadow-sm animated--grow-in" aria-labelledby="searchDropdown">
                        <form class="form-inline mr-auto w-100 navbar-search">
                            <div class="input-group">
                                <input type="text" class="form-control bg-light border-0 small" placeholder="Find Services..." aria-label="Search" aria-describedby="basic-addon2">
                                <div class="input-group-append">
                                    <button class="btn btn-primary" type="button">
                                        <i class="fa fa-search fa-sm"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </li>

                <?php

                if (isset($_SESSION['loggedin'])) { ?> <li class="nav-item dropdown no-arrow no-caret mr-3 dropdown-notifications">
                        <a class="btn btn-icon btn-transparent-dark dropdown-toggle" id="navbarDropdownAlerts" href="javascript:void(0);" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-bell">
                                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                                <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                            </svg>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right border-0 shadow animated--fade-in-up" aria-labelledby="navbarDropdownAlerts">
                            <h6 class="dropdown-header dropdown-notifications-header">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-bell mr-2">
                                    <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                                    <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                                </svg>
                                Alerts Center
                            </h6>
                            <?php
                            $notification = "SELECT * FROM notifications WHERE `To` = $user";
                            $noti_result = mysqli_query($conn, $notification);

                            if (mysqli_num_rows($noti_result) > 0) {
                            ?>
                                <ul class="notifications-list">
                                    <?php
                                    while ($noti_row = mysqli_fetch_array($noti_result)) {
                                        $accept_link = "accept_notification.php?From=" . $noti_row['From'] . '&To=' . $noti_row['To'];

                                    ?>
                                        <li class="notification-items">
                                            <a class="notification-link" href="<?php echo $accept_link; ?>">
                                                <div class="notification-item-icon bg-info">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-user-plus">
                                                        <circle cx="12" cy="12" r="10"></circle>
                                                        <line x1="16" y1="12" x2="8" y2="12"></line>
                                                        <line x1="12" y1="16" x2="12" y2="8"></line>
                                                    </svg>
                                                </div>
                                                <style>
                                                    .notification-items {
                                                        list-style: none;
                                                        margin-bottom: 20px;
                                                        /* Adjust as needed */
                                                        overflow: hidden;
                                                        border: 1px solid #ddd;
                                                        /* Example border */
                                                        border-radius: 5px;
                                                        /* Example border radius */
                                                    }

                                                    .notification-link {
                                                        display: block;
                                                        text-decoration: none;
                                                        color: #333;
                                                        /* Example text color */
                                                        padding: 10px;
                                                    }

                                                    .notification-item-icon {
                                                        float: left;
                                                        margin-right: 10px;
                                                        /* Adjust as needed */
                                                    }

                                                    .notification-item-icon svg {
                                                        width: 24px;
                                                        /* Adjust icon size */
                                                        height: 24px;
                                                        /* Adjust icon size */
                                                    }

                                                    .notification-item-content {
                                                        overflow: hidden;
                                                    }

                                                    .notification-item-details {
                                                        font-weight: bold;
                                                        /* Example font weight */
                                                    }

                                                    .notification-item-text {
                                                        color: #666;
                                                        /* Example text color */
                                                    }
                                                </style>
                                                <div class="notification-item-content">
                                                    <div class="notification-item-details"><?php echo $noti_row['Date']; ?></div>
                                                    <div class="notification-item-text"><?php echo $noti_row['Message']; ?></div>
                                                </div>
                                            </a>
                                        </li>


                                    <?php
                                    }
                                    ?>
                                </ul>
                            <?php
                            } else {
                                echo "No notifications found for this user.";
                            }
                            ?>

                            <a class="dropdown-item dropdown-notifications-footer" href="accept_notification.php">View All Alerts</a>
                        </div>
                    </li>

                    <li class="nav-item dropdown no-arrow no-caret mr-3 dropdown-notifications "><a href="messages.php" class="btn btn-icon btn-transparent-dark dropdown-toggle">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-mail">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z">
                                </path>
                                <polyline points="22,6 12,13 2,6"></polyline>
                            </svg>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right border-0 shadow animated--fade-in-up" aria-labelledby="navbarDropdownMessages">
                            <h6 class="dropdown-header dropdown-notifications-header">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-mail mr-2">
                                    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z">
                                    </path>
                                    <polyline points="22,6 12,13 2,6"></polyline>
                                </svg>
                                Message Center
                            </h6>
                            </a>
                            <!-- <a class="dropdown-item dropdown-notifications-item" href="#!">
                            <img class="dropdown-notifications-item-img" src="images/s7.png">
                            <div class="dropdown-notifications-item-content">
                                <div class="dropdown-notifications-item-content-text">Lorem ipsum dolor sit amet,
                                    consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore
                                    magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris
                                    nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in
                                    voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat
                                    cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est
                                    laborum.</div>
                                <div class="dropdown-notifications-item-content-details">Emily Fowler · 58m</div>
                            </div>
                        </a>
                        <a class="dropdown-item dropdown-notifications-item" href="#!">
                            <img class="dropdown-notifications-item-img" src="images/s8.png">
                            <div class="dropdown-notifications-item-content">
                                <div class="dropdown-notifications-item-content-text">Lorem ipsum dolor sit amet,
                                    consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore
                                    magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris
                                    nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in
                                    voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat
                                    cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est
                                    laborum.</div>
                                <div class="dropdown-notifications-item-content-details">Diane Chambers · 2d</div>
                            </div>
                        </a>
                        <a class="dropdown-item dropdown-notifications-footer" href="messages.php">Read All
                            Messages</a> -->
                        </div>
                    </li>
                    <li class="nav-item dropdown no-arrow no-caret dropdown-user">
                        <a class="btn btn-icon btn-transparent-dark dropdown-toggle" id="navbarDropdownUserImage" href="javascript:void(0);" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><img class="img-fluid" src="images/s4.png"></a>
                        <div class="dropdown-menu dropdown-menu-right border-0 shadow animated--fade-in-up" aria-labelledby="navbarDropdownUserImage">
                            <h6 class="dropdown-header d-flex align-items-center">
                                <img class="dropdown-user-img" src="images/s4.png">
                                <div class="dropdown-user-details">
                                    <div class="dropdown-user-details-name">Askbootstrap</div>
                                    <div class="dropdown-user-details-email"><a href="/cdn-cgi/l/email-protection" class="__cf_email__" data-cfemail="3059515d5f435158515e70575d51595c1e535f5d">[email�&nbsp;protected]</a>
                                    </div>
                                </div>
                            </h6>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="account.php">
                                <div class="dropdown-item-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-account">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <path d="M8 16s1.5-2 4-2 4 2 4 2"></path>
                                        <line x1="12" y1="2" x2="12" y2="12"></line>
                                        <line x1="12" y1="16" x2="12" y2="22"></line>
                                    </svg>
                                </div>
                                Account
                            </a>
                            <?php
                            $userType = $_SESSION['type'];
                            if ($userType == '3') {
                                echo '<a class="dropdown-item" href="user_setting.php">
                            <div class="dropdown-item-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-settings">
                            <circle cx="12" cy="12" r="3"></circle>
                            <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z">
                            </path>
                            </svg>
                            </div>
                            Setting
                            </a>';
                            } elseif ($userType == '2') {
                                echo '<a class="dropdown-item" href="influencer_setting.php">
                            <div class="dropdown-item-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-settings">
                            <circle cx="12" cy="12" r="3"></circle>
                            <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z">
                            </path>
                            </svg>
                            </div>
                            Setting
                            </a>';
                            } else {

                                echo '<a href="#">Default Link</a>';
                            }
                            ?>

                            <a class="dropdown-item" href="logout.php">
                                <div class="dropdown-item-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-log-out">
                                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                        <polyline points="16 17 21 12 16 7"></polyline>
                                        <line x1="21" y1="12" x2="9" y2="12"></line>
                                    </svg>
                                </div>
                                Logout
                            </a>
                        </div>
                    </li>
                <?php } else {
                    echo '<a href="login.php" class="btn btn-success">Login</a>';
                } ?>
            </ul>
        </div>
    </nav>

    <nav class="navbar navbar-expand-lg navbar-light bg-white osahan-nav-mid px-0 border-top shadow-sm">
        <div class="container">
            <button class="navbar-toggler navbar-toggler-right" type="button" data-toggle="collapse" data-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarResponsive">
                <ul class="navbar-nav">

                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownPortfolio" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Category
                        </a>
                        <div class="dropdown-menu" aria-labelledby="navbarDropdownPortfolio">
                            <?php
                            $query2 = "SELECT * FROM category";
                            $result2 = mysqli_query($conn, $query2);
                            while ($row2 = mysqli_fetch_assoc($result2)) {
                                echo '<a class="dropdown-item" href="category_list.php?category_name=' . $row2["c_name"] . '">' . $row2["c_name"] . '</a>';
                            }
                            ?>
                        </div>
                    </li>

                    <!-- <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownPortfolio" data-toggle="dropdown"
                            aria-haspopup="true" aria-expanded="false">
                            Pages
                        </a>
                        <div class="dropdown-menu" aria-labelledby="navbarDropdownPortfolio">
                            <a class="dropdown-item" href="product.php">Product List</a>
                            <a class="dropdown-item" href="product2.php">Product List 2</a>
                            <a class="dropdown-item" href="product-detail.php">List Detail</a>
                            <a class="dropdown-item" href="profile.php">Profile</a>
                            <a class="dropdown-item" href="company-profile.php">Company Profile</a>
                            <a class="dropdown-item" href="alerts.php">Alerts</a>
                            <a class="dropdown-item" href="messages.php">Messages</a>
                        </div>
                    </li> -->
                </ul>
            </div>
            <ul class="navbar-nav ml-auto">
                <li class="nav-item">
                    <?php
                    if ($influencer != 1) {
                        echo '<a class="nav-link" href="become_influencer.php">
                        <i class="fa fa-fw fa-trophy"></i>
                        <span>Become An Influencer</span></a>';
                    }
                    ?>
                </li>
            </ul>
        </div>
    </nav>
    <script>
        $(document).ready(function() {
            // Function to handle keyup event in the search box
            $('#search').keyup(function() {
                // Get the value from the search box
                var query = $(this).val();

                // Perform AJAX request
                $.ajax({
                    type: 'POST', // You can change this to 'GET' if your server supports GET requests
                    url: 'search.php', // Replace with the actual URL of your search.php file
                    data: {
                        query: query
                    },
                    success: function(response) {
                        // Update the content of a div or any other element with the response
                        $('#search-results').html(response);
                    },
                    error: function() {
                        console.error('Error in AJAX request');
                    }
                });
            });
        });
    </script>