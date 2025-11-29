<?php
include('header.php');
?>

 <!-- Hero Section Begin -->
<section class="hero-section">
    <div class="hs-slider owl-carousel">
        <!-- Slide 1 -->
        <div class="hs-item set-bg" data-setbg="img/hero/hero-1.png">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 offset-lg-6">
                        <div class="hi-text">
                            <span>Shop Premium Gym Equipment</span>
                            <h1><strong>Strong Body</strong> Starts with Quality Equipment</h1>
                            <a href="#" class="primary-btn">Shop Now</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Slide 2 -->
        <div class="hs-item set-bg" data-setbg="img/hero/hero-2.jpg">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 offset-lg-6">
                        <div class="hi-text">
                            <h1><strong>Bring</strong> Fitness Home</h1>
                            <a href="#" class="primary-btn">Shop Now</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Slide 3 -->
        <div class="hs-item set-bg" data-setbg="img/hero/hero-3.png">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 offset-lg-6">
                        <div class="hi-text">
                            <h1><strong>Turn Fat,</strong> Into 'Fit'</h1>
                            <a href="#" class="primary-btn">Shop Now</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Hero Section End -->

    <!-- Hero Section End -->

    <!-- ChoseUs Section Begin -->
   <section class="choseus-section spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-title">
                    <span>Why Choose Us?</span>
                    <h2>SHOP SMART, TRAIN HARD</h2>
                </div>
            </div>
        </div>
        <div class="row">
            <!-- Icon 1 -->
            <div class="col-lg-3 col-sm-6">
                <div class="cs-item">
                    <span class="flaticon-002-dumbell"></span>
                    <h4>Wide Range of Equipment</h4>
                    <p>From dumbbells to treadmills, we offer high-quality gym gear for every fitness goal.</p>
                </div>
            </div>
            <!-- Icon 2 -->
            <div class="col-lg-3 col-sm-6">
                <div class="cs-item">
                    <span class="flaticon-033-juice"></span>
                    <h4>Authentic Supplements</h4>
                    <p>Shop 100% genuine whey protein, pre-workouts, and nutrition essentials you can trust.</p>
                </div>
            </div>
            <!-- Icon 3 -->
            <div class="col-lg-3 col-sm-6">
                <div class="cs-item">
                    <span class="flaticon-034-stationary-bike"></span>
                    <h4>Affordable Prices</h4>
                    <p>We provide competitive pricing so you can build your dream home gym without overspending.</p>
                </div>
            </div>
            <!-- Icon 4 -->
            <div class="col-lg-3 col-sm-6">
                <div class="cs-item">
                    <span class="flaticon-014-heart-beat"></span>
                    <h4>Fast Delivery & Support</h4>
                    <p>Quick delivery across Pakistan with responsive customer support to assist you anytime.</p>
                </div>
            </div>
        </div>
    </div>
</section>

    <!-- ChoseUs Section End -->

    <!-- Classes Section Begin -->
<section class="products-section spad" style="background-color:#121212; color:#fff; padding:50px 0;">
    <div class="container">
        <div class="row">
            <?php
            $result = mysqli_query($connect, "SELECT * FROM product LIMIT 8"); 
            while ($row = mysqli_fetch_assoc($result)) {
            ?>
                <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
                    <div class="product-item text-center p-3 rounded" 
                         style="background-color:#1e1e1e; border:1px solid #333; box-shadow:0 0 10px rgba(255,94,0,0.2);">
                        
                        <!-- Product Image -->
                        <img src="img/<?php echo $row['image']; ?>" 
                             alt="<?php echo $row['name']; ?>" 
                             class="img-fluid mb-3" 
                             style="height:200px; object-fit:cover; border-radius:5px;">
                        
                        <!-- Product Name -->
                        <h5 style="color:#fff; font-weight:bold;"><?php echo $row['name']; ?></h5>
                        
                        <!-- Product Price -->
                        <p style="color:#fff; font-weight:bold;">$<?php echo $row['price']; ?></p>
                        
                        <!-- Buttons -->
                        <a href="product.php?id=<?php echo $row['id']; ?>" 
                           class="btn btn-sm" 
                           style="background-color:#ff5e00; color:#fff; font-weight:bold; border:none; margin:3px;">
                           View Details
                        </a>
                        <a href="cart.php?add=<?php echo $row['id']; ?>" 
                           class="btn btn-sm" 
                           style="background-color:#ff5e00; color:#fff; font-weight:bold; border:none; margin:3px;">
                           Add to Cart
                        </a>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</section>



    <!-- ChoseUs Section End -->

    <!-- Banner Section Begin -->
    <section class="banner-section set-bg" data-setbg="img/banner-bg1.png">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <div class="bs-text">
                        <h2>Special Offer! Get 20% off on Protein – Limited Time</h2>
                       <div class="bt-tips">Premium quality protein & supplements delivered at your doorstep.</div>
                        <a href="#" class="primary-btn  btn-normal">Shop Now</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Banner Section End -->

    <!-- Pricing Section Begin -->
    <section class="pricing-section spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-title">
                      
                        <h2>Top Selling Products</h2>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-4 col-md-8">
                    <div class="ps-item">
                        <h3>Class drop-in</h3>
                        <div class="pi-price">
                            <h2>$ 39.0</h2>
                            <span>SINGLE CLASS</span>
                        </div>
                        <ul>
                            <li>Free riding</li>
                            <li>Unlimited equipments</li>
                            <li>Personal trainer</li>
                            <li>Weight losing classes</li>
                            <li>Month to mouth</li>
                            <li>No time restriction</li>
                        </ul>
                        <a href="#" class="primary-btn pricing-btn">Enroll now</a>
                        <a href="#" class="thumb-icon"><i class="fa fa-picture-o"></i></a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-8">
                    <div class="ps-item">
                        <h3>12 Month unlimited</h3>
                        <div class="pi-price">
                            <h2>$ 99.0</h2>
                            <span>SINGLE CLASS</span>
                        </div>
                        <ul>
                            <li>Free riding</li>
                            <li>Unlimited equipments</li>
                            <li>Personal trainer</li>
                            <li>Weight losing classes</li>
                            <li>Month to mouth</li>
                            <li>No time restriction</li>
                        </ul>
                        <a href="#" class="primary-btn pricing-btn">Enroll now</a>
                        <a href="#" class="thumb-icon"><i class="fa fa-picture-o"></i></a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-8">
                    <div class="ps-item">
                        <h3>6 Month unlimited</h3>
                        <div class="pi-price">
                            <h2>$ 59.0</h2>
                            <span>SINGLE CLASS</span>
                        </div>
                        <ul>
                            <li>Free riding</li>
                            <li>Unlimited equipments</li>
                            <li>Personal trainer</li>
                            <li>Weight losing classes</li>
                            <li>Month to mouth</li>
                            <li>No time restriction</li>
                        </ul>
                        <a href="#" class="primary-btn pricing-btn">Enroll now</a>
                        <a href="#" class="thumb-icon"><i class="fa fa-picture-o"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Pricing Section End -->

    <!-- Gallery Section Begin -->
    <div class="gallery-section">
        <div class="gallery">
            <div class="grid-sizer"></div>
            <div class="gs-item grid-wide set-bg" data-setbg="img/gallery/gallery-1.jpg">
                <a href="img/gallery/gallery-1.jpg" class="thumb-icon image-popup"><i class="fa fa-picture-o"></i></a>
            </div>
            <div class="gs-item set-bg" data-setbg="img/gallery/gallery-2.png">
                <a href="img/gallery/gallery-2.png" class="thumb-icon image-popup"><i class="fa fa-picture-o"></i></a>
            </div>
            <div class="gs-item set-bg" data-setbg="img/gallery/gallery-3.png">
                <a href="img/gallery/gallery-3.png" class="thumb-icon image-popup"><i class="fa fa-picture-o"></i></a>
            </div>
            <div class="gs-item set-bg" data-setbg="img/gallery/gallery-4.png">
                <a href="img/gallery/gallery-4.png" class="thumb-icon image-popup"><i class="fa fa-picture-o"></i></a>
            </div>
            <div class="gs-item set-bg" data-setbg="img/gallery/gallery-5.png">
                <a href="img/gallery/gallery-5.png" class="thumb-icon image-popup"><i class="fa fa-picture-o"></i></a>
            </div>
            <div class="gs-item grid-wide set-bg" data-setbg="img/gallery/gallery-6.png">
                <a href="img/gallery/gallery-6.png" class="thumb-icon image-popup"><i class="fa fa-picture-o"></i></a>
            </div>
        </div>
    </div>
    <!-- Gallery Section End -->

 
   

    <!-- Get In Touch Section Begin -->
    <div class="gettouch-section">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <div class="gt-text">
                        <i class="fa fa-map-marker"></i>
                        <p>Jameel Jalabi, Road, Block-B Block B North Nazimabad Town, Karachi, 74700<br/></p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="gt-text">
                        <i class="fa fa-mobile"></i>
                        <ul>
                            <li>0318-2289576</li>
                            <li></li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="gt-text email">
                        <i class="fa fa-envelope"></i>
                        <p>arsalanzaidi2005@gmail.com</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Get In Touch Section End -->


<?php
include('footer.php');
?>