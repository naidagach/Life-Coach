<section class="hero-wrap hero-wrap-2" style="background-image: url('images/bg_2.jpg');" data-stellar-background-ratio="0.5">
    <div class="overlay"></div>
      <div class="container">
        <div class="row no-gutters slider-text align-items-end">
			<div class="col-md-9 ftco-animate pb-5">
				<p class="breadcrumbs mb-2"><span class="mr-2"><a href="index.html">Home <i class="ion-ios-arrow-forward"></i></a></span> <span>About us <i class="ion-ios-arrow-forward"></i></span></p>
				<h1 class="mb-0 bread">About Us</h1>
			</div>
        </div>
    </div>
</section>
		
<section class="intro py-5">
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
		

 <section class="ftco-section bg-light">
	<div class="container">
		<div class="row justify-content-center pb-5 mb-3">
          	<div class="col-md-7 heading-section text-center ftco-animate">
				<h2>Our Life Coach</h2>
				<span class="subheading">Team &amp; Staff</span>
			</div>
        </div>
		<div class="row">
			<?php
				$sql = "SELECT s.name, s.position, s.title, i.path FROM `staff` AS s LEFT JOIN `images` AS i ON s.image = i.id ";
				$result = mysqli_query($conn, $sql);

				while($row = mysqli_fetch_assoc($result)) {
					echo '
						<div class="col-md-6 col-lg-3 ftco-animate">
							<div class="staff">
								<div class="img-wrap d-flex align-items-stretch">
									<div class="img align-self-stretch" style="background-image: url(images/'.$row['path'].');"></div>
								</div>
								<div class="text pt-3 px-3 pb-4 text-center">
									<h3>'.$row['name'].'</h3>
									<span class="position mb-2">'.$row['position'].'</span>
									<div class="faded">
										<p>'.$row['title'].'</p>
										<ul class="ftco-social text-center">
											<li class="ftco-animate"><a href="#" class="d-flex align-items-center justify-content-center"><span class="fa fa-twitter"></span></a></li>
											<li class="ftco-animate"><a href="#" class="d-flex align-items-center justify-content-center"><span class="fa fa-facebook"></span></a></li>
											<li class="ftco-animate"><a href="#" class="d-flex align-items-center justify-content-center"><span class="fa fa-google"></span></a></li>
											<li class="ftco-animate"><a href="#" class="d-flex align-items-center justify-content-center"><span class="fa fa-instagram"></span></a></li>
										</ul>
									</div>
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