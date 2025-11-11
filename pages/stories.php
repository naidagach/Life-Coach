<section class="hero-wrap hero-wrap-2" style="background-image: url('images/bg_2.jpg');" data-stellar-background-ratio="0.5">
    <div class="overlay"></div>
    <div class="container">
        <div class="row no-gutters slider-text align-items-end">
			<div class="col-md-9 ftco-animate pb-5">
				<p class="breadcrumbs mb-2"><span class="mr-2"><a href="index.html">Home <i class="ion-ios-arrow-forward"></i></a></span> <span>Stories <i class="ion-ios-arrow-forward"></i></span></p>
				<h1 class="mb-0 bread">Successful Stories</h1>
			</div>
        </div>
    </div>
</section>
<section class="ftco-section">
    <div class="container">
        <div class="row">
          	<div class="col-lg-8 ftco-animate">
			  	<?php
				$sql = "SELECT s.name, s.title, i.path FROM `stories` AS s LEFT JOIN `images` AS i ON s.image = i.id ";
				$result = mysqli_query($conn, $sql);

				while($row = mysqli_fetch_assoc($result)) {
					echo '
						<div class="story-wrap d-md-flex align-items-center">
							<div class="img" style="background-image: url(images/'.$row['path'].');"></div>
							<div class="text pl-md-5">
								<h4>Story About: <span>'.$row['namr'].'</span></h4>
								<p>'.$row['title'].'</p>
								<p><a  href="?page=blog-single" class="btn btn-primary">Read more</a></p>
							</div>
						</div>';
				}
				?>
				<div class="row mt-5">
					<div class="col">
						<div class="block-27">
							<ul>
								<li><a href="#">&lt;</a></li>
								<li class="active"><span>1</span></li>
								<li><a>2</a></li>
								<li><a>3</a></li>
								<li><a>4</a></li>
								<li><a>5</a></li>
								<li><a>&gt;</a></li>
							</ul>
						</div>
					</div>
				</div>
          	</div>
          	<div class="col-lg-4 sidebar pl-lg-5 ftco-animate">
				<div class="sidebar-box">
					<form action="#" class="search-form">
						<div class="form-group">
						<span class="fa fa-search"></span>
						<input type="text" class="form-control" placeholder="Type a keyword and hit enter">
						</div>
					</form>
				</div>
				<div class="sidebar-box ftco-animate">
					<div class="categories">
						<h3>Categories</h3>
						<?php
							$sql = "SELECT `name` FROM `categories`";
							$result = mysqli_query($conn, $sql);

							while($row = mysqli_fetch_assoc($result)) {
								echo '<li><a href="#">'.$row['name'].'<span class="ion-ios-arrow-forward"></span></a></li>';
							}
						?>
					</div>
				</div>
            	<div class="sidebar-box ftco-animate">
              		<h3>Recent Blog</h3>
					<?php
						$sql = "SELECT r.title, r.date, r.author, r.comments, i.path FROM `recents_blog` AS r LEFT JOIN `images` AS i ON r.image = i.id ";
						$result = mysqli_query($conn, $sql);

						while($row = mysqli_fetch_assoc($result)) {
							echo '
							<div class="block-21 mb-4 d-flex">
								<a class="blog-img mr-4" style="background-image: url(images/'.$row['path'].');"></a>
								<div class="text">
									<h3 class="heading"><a href="#">'.$row['title'].'</a></h3>
									<div class="meta">
										<div><a href="#"><span class="icon-calendar"></span>'.$row['date'].'</a></div>
										<div><a href="#"><span class="icon-person"></span>'.$row['author'].'</a></div>
										<div><a href="#"><span class="icon-chat"></span>'.$row['comments'].'</a></div>
									</div>
								</div>
							</div>';
						}
					?>
            	</div>
				<div class="sidebar-box ftco-animate">
					<h3>Tag Cloud</h3>
					<div class="tagcloud">
						<?php
							$sql = "SELECT `name` FROM `tag_cloud`";
							$result = mysqli_query($conn, $sql);

							while($row = mysqli_fetch_assoc($result)) {
								echo '<a href="#" class="tag-cloud-link">'.$row['name'].'</a>';
							}
						?>
					</div>
				</div>
				<div class="sidebar-box ftco-animate">
					<h3>Paragraph</h3>
					<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ducimus itaque, autem necessitatibus voluptate quod mollitia delectus aut, sunt placeat nam vero culpa sapiente consectetur similique, inventore eos fugit cupiditate numquam!</p>
				</div>
          	</div>
        </div>
    </div>
</section>