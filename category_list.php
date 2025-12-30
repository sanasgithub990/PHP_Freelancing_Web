<?php
include("header.php");
$search = '';
if(isset($_GET['category_name'])){
$search = $_GET['category_name'];
}

$query = "SELECT influencers.*, users.Name AS username FROM influencers JOIN users ON influencers.u_id = users.UserID WHERE influencers.`Niche` = '$search'";
$run = mysqli_query($conn, $query);


?>
<div class="py-5">
    <div class="container">
        <main>
            <div class="box shadow-sm rounded bg-white mb-3 osahan-chat">
                <h5 class="pl-3 pt-3 pr-3 border-bottom mb-0 pb-3"><i> Showing Results </i> <b> <?php echo $search; ?></b></h5>
                <section class="py-5">
                    <div class="view_slider recommended">
                        <div class="container">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="row">
                                    <?php
                                    while ($row = mysqli_fetch_array($run)) {
                                        echo '
                                        <div class="col-4">
                                        <a href="profile.php?user='.$row['username'].'">
                                            <img class="img-fluid" src="images/v1.png">
                                        </a>
                                        <div class="inner-slider">
                                            <div class="inner-wrapper">
                                                <div class="d-flex align-items-center">
                                                    <span class="seller-name">
                                                    <a href="profile.php?user='.$row['username'].'">'.$row['Name'].'</a>
                                                    </span>
                                                </div>
                                                <h3><strong>'.$row['Niche'].'</strong></h3>
                                                <h3>Description: '.$row['description'].'</h3>
                                                <div class="content-info">
                                                    <div class="rating-wrapper">
                                                        <span class="gig-rating text-body-2">
                                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                                viewBox="0 0 1792 1792" width="15" height="15">
                                                                <path fill="currentColor"
                                                                    d="M1728 647q0 22-26 48l-363 354 86 500q1 7 1 20 0 21-10.5 35.5t-30.5 14.5q-19 0-40-12l-449-236-449 236q-22 12-40 12-21 0-31.5-14.5t-10.5-35.5q0-6 2-20l86-500-364-354q-25-27-25-48 0-37 56-46l502-73 225-455q19-41 49-41t49 41l225 455 502 73q56 9 56 46z">
                                                                </path>
                                                            </svg>
                                                            5.0
                                                            <span>(7)</span>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="footer">
                                                    <i class="fa fa-heart" aria-hidden="true"></i>
                                                    <div class="price">
                                                        <a href="#">
                                                            Starting At <span> $1,205</span>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                        ';
                                    }
                                    ?>

                                </div>
                            </div>
                        </div>
                    </div>
            </div>
            </section>
    </div>
    </main>

</div>
</div>
<?php
include("footer.php");
?>