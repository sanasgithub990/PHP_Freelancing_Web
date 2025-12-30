<?php
include('header.php');
?>

<section class="py-5 homepage-search-block position-relative">
    <div class="container">
        <div class="#search-results">
            <div class="row py-lg-5">
                <div class="col-lg-7">
                    <div class="homepage-search-title">
                        <h1 class="mb-3 text-shadow text-gray-900 font-weight-bold">Find The Perfect Freelance Services
                            For Your Business</h1>
                        <h5 class="mb-5 text-shadow text-gray-800 font-weight-normal">Millions of people use miver to
                            turn their ideas into reality.
                        </h5>
                    </div>
                    <div class="homepage-search-form">

                        <div class="form-row">

                            <form class="d-none d-sm-inline-block form-inline mr-auto my-2 my-md-0 mw-100 navbar-search"
                                action="search.php" method="get">
                                <div class="input-group">
                                    <input type="text" name="search" id="search" name="searching"
                                        class="form-control bg-white small" placeholder="Find Services..."
                                        aria-label="Search" aria-describedby="basic-addon2">

                                    <div class="input-group-append">
                                        <button class="btn btn-success" type="submit">
                                            <i class="fa fa-search fa-sm"></i>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>

                    </div>
                    <div class="popular">
                        <span class="text-body-2">Popular</span>
                        <ul>
                            <?php 
                            $query2 = "SELECT * FROM category";
                            $result2 = mysqli_query($conn, $query2);
                            while($row2 = mysqli_fetch_assoc($result2)){
                            
                            echo '<li><a href="category_list.php?category_name='.$row2["c_name"].'" class="text-body-2">'.$row2["c_name"].'</a></li>';
                            }
                            ?>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-5">
                    <img class="img-fluid" src="images/banner.svg" alt="">
                </div>
            </div>
        </div>
</section>





<!-- <section class="py-5">
    <div class="view_slider recommended">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <h3>Recently Viewed &amp; More</h3>
                    <div class="view recent-slider recommended-slider">
                        <div>
                            <a href="product-detail.html">
                                <img class="img-fluid" src="images/v1.png">
                            </a>
                            <div class="inner-slider">
                                <div class="inner-wrapper">
                                    <div class="d-flex align-items-center">
                                        <span class="seller-image">
                                            <img class="img-fluid" src="images/s1.png" alt="">
                                        </span>
                                        <span class="seller-name">
                                            <a href="profile.html">Marcin Kowalski</a>
                                            <span class="level hint--top level-one-seller">
                                                Level 1 Seller
                                            </span>
                                        </span>
                                    </div>
                                    <h3>I will create professional audio ads or radio commercials for your project
                                    </h3>
                                    <div class="content-info">
                                        <div class="rating-wrapper">
                                            <span class="gig-rating text-body-2">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1792 1792"
                                                    width="15" height="15">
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
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
</section>
-->



<?php
include('footer.php');
?>