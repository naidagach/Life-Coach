<section class="hero-wrap">
    <div class="home-slider owl-carousel">
        <?php
            $sql = "SELECT s.name, s.title, s.image, i.path FROM `slider` AS s LEFT JOIN `images` AS i ON s.image=i.id ";
            $result = mysqli_query($conn, $sql);

            while($row = mysqli_fetch_assoc($result)) {
                echo '
                    <div class="slider-item" style="background-image:url(images/'.$row['path'].');">
                        <div class="overlay"></div>
                        <div class="container">
                            <div class="row no-gutters slider-text align-items-center justify-content-center">
                                <div class="col-md-10 ftco-animate">
                                    <div class="text w-100 text-center">
                                        <h2>'.$row['name'].'</h2>
                                        <h1 class="mb-4">'.$row['title'].'</h1>
                                        <p><a href="#" class="btn btn-white">Connect with us</a></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>';
            }
        ?>
    </div>
</section>

<section class="intro py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <div class="intro-box w-100 d-flex">
                    <div class="icon d-flex align-items-center justify-content-center">
                        <span class="fa fa-phone"></span>
                    </div>
                    <div class="text pl-3">
                        <h4 class="mb-0">Call us: +12 234 456 7890</h4>
                        <span> 198 West 21th Street, Suite 721 New York NY 10016</span>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="intro-box w-100 d-flex">
                    <div class="icon d-flex align-items-center justify-content-center">
                        <span class="fa fa-clock-o"></span>
                    </div>
                    <div class="text pl-3">
                        <h4 class="mb-0">Opening Hours</h4>
                        <span>Mon - Sat 7:00 AM - 8:00 PM / Sundays closed</span>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="intro-box w-100">
                    <p class="mb-0"><a href="#" class="btn btn-primary">Make an Appointment</a></p>
                </div>
            </div>
        </div>
    </div>	
</section>

<section class="ftco-section">
    <div class="container">
        <div class="row justify-content-center pb-5 mb-3">
            <div class="col-md-7 heading-section text-center ftco-animate">
                <h2>We can help you in different situations</h2>
                <span class="subheading">We offer Services</span>
            </div>
        </div>
        <div class="row">
            <?php
                $sql = "SELECT `name`, `text`, `icon` FROM `situations` ";
                $result = mysqli_query($conn, $sql);

                while($row = mysqli_fetch_assoc($result)) {
                    echo '
                        <div class="col-md-3 d-flex services align-self-stretch px-4 ftco-animate">
                            <div class="d-block text-center">
                                <div class="icon d-flex justify-content-center align-items-center">
                                    <span class="'.$row['icon'].'"></span>
                                </div>
                                <div class="media-body p-2 mt-3">
                                    <h3 class="heading">'.$row['name'].'</h3>
                                    <p>'.$row['text'].'</p>
                                </div>
                            </div>      
                        </div>';
                }
            ?>
        </div>
    </div>
</section>

<section class="ftco-section bg-light">
    <div class="container">
        <div class="row justify-content-center pb-5 mb-3">
            <div class="col-md-7 heading-section text-center ftco-animate">
                <h2>Why coaching work?</h2>
                <span class="subheading">Other Services</span>
            </div>
        </div>
        <div class="row d-flex no-gutters">
            <div class="col-md-6 d-flex">
                <div class="img img-video d-flex align-self-stretch align-items-center justify-content-center justify-content-md-end mb-4 mb-sm-0" style="background-image:url(images/about.jpg);">
                    <a href="https://vimeo.com/45830194" class="icon-video popup-vimeo d-flex justify-content-center align-items-center">
                        <span class="fa fa-play"></span>
                    </a>
                </div>
            </div>
            <div class="col-md-6 pl-md-5 py-md-5">
                <?php
                    $sql = "SELECT `name`, `text`, `icon` FROM `services` ";
                    $result = mysqli_query($conn, $sql);
    
                    while($row = mysqli_fetch_assoc($result)) {
                        echo '
                            <div class="services-2 w-100 d-flex">
                                <div class="icon d-flex align-items-center justify-content-center">
                                    <span class="'.$row['icon'].'"></span>
                                </div>
                                <div class="text pl-4">
                                    <h4>'.$row['name'].'</h4>
                                    <p>'.$row['text'].'</p>
                                </div>
                            </div>';
                    }
                ?>
            </div>
        </div>
    </div>
</section>

<section class="ftco-counter" id="section-counter">
    <div class="container">
        <div class="row">
        <?php
            $sql = "SELECT `count`, `title` FROM `counter` ";
            $result = mysqli_query($conn, $sql);

            while($row = mysqli_fetch_assoc($result)) {
                echo '
                    <div class="col-md-6 col-lg-3 d-flex justify-content-center counter-wrap ftco-animate">
                        <div class="block-18 text-center">
                            <div class="text">
                                <strong class="number" data-number="'.$row['count'].'">0</strong>
                            </div>
                            <div class="text">
                                <span>'.$row['title'].'</span>
                            </div>
                        </div>
                    </div>';
            }
        ?>
        </div>
    </div>
</section>

<section class="ftco-section testimony-section bg-secondary">
    <div class="container">
        <div class="row justify-content-center pb-5 mb-3">
            <div class="col-md-7 heading-section heading-section-white text-center ftco-animate">
                <h2>Happy Clients &amp; Feedbacks</h2>
                <span class="subheading">Testimonies</span>
            </div>
        </div>
        <div class="row ftco-animate">
            <div class="col-md-12">
                <div class="carousel-testimony owl-carousel ftco-owl">
                <?php
                    $sql = "SELECT t.name, t.title, t.image, t.position, i.path FROM `testimonials` AS t LEFT JOIN `images` AS i ON t.image=i.id ";
                    $result = mysqli_query($conn, $sql);

                    while($row = mysqli_fetch_assoc($result)) {
                        echo '
                            <div class="item">
                                <div class="testimony-wrap py-4">
                                    <div class="icon d-flex align-items-center justify-content-center">
                                        <span class="fa fa-quote-left"></span>
                                    </div>
                                    <div class="text">
                                        <p class="mb-4">'.$row['title'].'</p>
                                        <div class="d-flex align-items-center">
                                            <div class="user-img" style="background-image: url(images/'.$row['path'].')"></div>
                                            <div class="pl-3">
                                                <p class="name">'.$row['name'].'</p>
                                                <span class="position">'.$row['position'].'</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>';
                    }
                ?>  
                </div>
            </div>
        </div>
    </div>
</section>

<section class="ftco-section">
    <div class="container">
        <div class="row justify-content-center pb-5 mb-3">
            <div class="col-md-7 heading-section text-center ftco-animate">
                <h2>Latest news from our blog</h2>
                <span class="subheading">News &amp; Blog</span>
            </div>
        </div>
        <div class="row d-flex">
        <?php
            $sql = "SELECT n.title, n.date, n.author, n.image, i.path FROM `news` AS n  LEFT JOIN `images` AS i ON n.image=i.id LIMIT 3";
            $result = mysqli_query($conn, $sql);

            while($row = mysqli_fetch_assoc($result)) {
                echo '
                    <div class="col-md-4 d-flex ftco-animate">
                        <div class="blog-entry align-self-stretch">
                            <a href="?page=blog-single" class="block-20 rounded" style="background-image: url(images/'.$row['path'].');"></a>
                            <div class="text mt-3">
                                <div class="meta mb-2">
                                    <div><a href="#">'.$row['date'].'</a></div>
                                    <div><a href="#">'.$row['author'].'</a></div>
                                    <div><a href="#" class="meta-chat"><span class="fa fa-comment"></span> 3</a></div>
                                </div>
                                <h3 class="heading"><a href="#">'.$row['title'].'</a></h3>
                            </div>
                        </div>
                    </div>';
            }
        ?>
        </div>
    </div>
</section>

<section class="ftco-section ftco-no-pb ftco-no-pt">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="bg-secondary w-100 rounded p-4">
                    <div class="row">
                        <div class="col-md-7 d-flex align-items-center">
                            <h2 class="mb-3 mb-sm-0" style="color:black; font-size: 18px;">Subcribe for our weekly tips</h2>
                        </div>
                        <div class="col-md-5 d-flex align-items-center">
                            <form action="#" class="subscribe-form">
                                <div class="form-group d-flex">
                                    <input type="text" class="form-control" placeholder="Enter email address">
                                    <input type="submit" value="Subscribe" class="submit px-3">
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="ftco-section bg-light">
    <div class="container">
        <div class="row justify-content-center pb-5 mb-3">
            <div class="col-md-7 heading-section text-center ftco-animate">
                <h2>Life saving packages</h2>
                <span class="subheading">Price &amp; Plans</span>
            </div>
        </div>
        <div class="row">
        <?php
            $sql = "SELECT `price`, `plan`, `upgrades` FROM `packages` ";
            $result = mysqli_query($conn, $sql);

            while($row = mysqli_fetch_assoc($result)) {
                echo '
                    <div class="col-md-6 col-lg-3 ftco-animate">
                        <div class="block-7">
                            <div class="text-center">
                                <span class="price"><sup>$</sup> <span class="number">'.$row['price'].'</span></span>
                                <span class="excerpt d-block">'.$row['plan'].'</span>
                                <ul class="pricing-text mb-5">
                                    <li><span class="fa fa-check mr-2"></span>1 month dedicated training</li>
                                    <li><span class="fa fa-check mr-2"></span>24/7 in touch on the phone</li>
                                    <li><span class="fa fa-check mr-2"></span>Consultation hours</li>
                                    <li><span class="fa fa-check mr-2"></span>Personal visit</li>
                                    <li><span class="fa fa-check mr-2"></span>meet &amp; greet</li>
                                </ul>
                                <a href="#" class="btn btn-primary d-block px-2 py-3">Get Started</a>
                            </div>
                        </div>
                    </div>';
            }
        ?>
        </div>
    </div>
</section>
