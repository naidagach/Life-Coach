
<section class="hero-wrap hero-wrap-2" style="background-image: url('images/bg_2.jpg');" data-stellar-background-ratio="0.5">
    <div class="overlay"></div>
        <div class="container">
            <div class="row no-gutters slider-text align-items-end">
                <div class="col-md-9 ftco-animate pb-5">
                    <p class="breadcrumbs mb-2"><span class="mr-2"><a href="index.html">Home <i class="ion-ios-arrow-forward"></i></a></span> <span>Blog <i class="ion-ios-arrow-forward"></i></span></p>
                    <h1 class="mb-0 bread">Blog</h1>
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
            $sql = "SELECT n.title, n.date, n.author, n.image, i.path FROM `news` AS n LEFT JOIN `images` AS i ON n.image=i.id ";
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