<?php 
 include 'components/connection.php';
 session_start();
 if (isset($_SESSION['user_id'])) {
		$user_id = $_SESSION['user_id'];
	}else{
		$user_id = '';
	}

	if (isset($_POST['logout'])) {
		session_destroy();
		header("location: login.php");
	}
?>
<style type="text/css">
	<?php include 'style.css'; ?>
</style>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
	<title>MediGo - home page</title>
</head>
<body>
	<?php include 'components/header.php'; ?>
	<div class="main">
		
		<section class="home-section">
			<div class="slider">
				<div class="slider__slider slide1">
					<div class="overlay"></div>
					<div class="slide-detail">
						<h1>Health & Wellbeing</h1>
						<p>Whatever brand you need, we have!</p>
						<a href="view_products.php" class="btn">shop now</a>
					</div>
					<div class="hero-dec-top"></div>
					<div class="hero-dec-bottom"></div>
				</div>
				<!-- slide end -->
				<div class="slider__slider slide2">
					<div class="overlay"></div>
					<div class="slide-detail">
					<h1>Health & Wellbeing</h1>
					<p>Whatever brand you need, we have!</p>
						<a href="view_products.php" class="btn">shop now</a>
					</div>
					<div class="hero-dec-top"></div>
					<div class="hero-dec-bottom"></div>
				</div>
				<!-- slide end -->
				<div class="slider__slider slide3">
					<div class="overlay"></div>
					<div class="slide-detail">
					<h1>Health & Wellbeing</h1>
					<p>Whatever brand you need, we have!</p>
						<a href="view_products.php" class="btn">shop now</a>
					</div>
					<div class="hero-dec-top"></div>
					<div class="hero-dec-bottom"></div>
				</div>
				<!-- slide end -->
				<div class="slider__slider slide4">
					<div class="overlay"></div>
					<div class="slide-detail">
					<h1>Health & Wellbeing</h1>
					<p>Whatever brand you need, we have!</p>
						<a href="view_products.php" class="btn">shop now</a>
					</div>
					<div class="hero-dec-top"></div>
					<div class="hero-dec-bottom"></div>
				</div>
				<!-- slide end -->
				<div class="slider__slider slide5">
					<div class="overlay"></div>
					<div class="slide-detail">
					<h1>Health & Wellbeing</h1>
					<p>Whatever brand you need, we have!</p>
						<a href="view_products.php" class="btn">shop now</a>
					</div>
					<div class="hero-dec-top"></div>
					<div class="hero-dec-bottom"></div>
				</div>
				<!-- slide end -->
				<div class="left-arrow"><i class='bx bxs-left-arrow'></i></div>
                <div class="right-arrow"><i class='bx bxs-right-arrow'></i></div>
			</div>
		</section>
		<!-- home slider end -->
		<section class="thumb">
			<div class="box-container">
				<div class="box">
					<img src="img/vaccine.png">
					<h3>Flu Vaccine!</h3>
					<p>Come in now for Flu vaccines.</p>
					<i class="bx bx-chevron-right"></i>
				</div>
				<div class="box">
					<img src="img/scale.png">
					<h3>Don't know your BMI!</h3>
					<p>Come in stores and We can figure it out!</p>
					<i class="bx bx-chevron-right"></i>
				</div>
				<div class="box">
					<img src="img/blood_pressure.png">
					<h3>Blood Pressure</h3>
					<p>We check blood pressure free in stores!</p>
					<i class="bx bx-chevron-right"></i>
				</div>
				<div class="box">
					<img src="img/pharmacist_pic.png">
					<h3>Questions?</h3>
					<p>Come in and speak to a pharmacist!</p>
					<i class="bx bx-chevron-right"></i>
				</div>
			</div>
		</section>
		<section class="container">
			<div class="box-container">
				<div class="box">
					<img src="img/red_white.jpg">
				</div>
				<div class="box">
					<img src="img/medigo_logo.png">
					<span>Vitamins</span>
					<h1>Buy one get second Half Price</h1>
					<p>Vitamins keep you healthy</p>
				</div>
			</div>
		</section>
		<section class="shop">
			<div class="title">
				<img src="img/medigo_logo.png">
				<h1>Trending Products</h1>
			</div>
			<div class="row">
				<img src="img/plaster.jpg">
				<div class="row-detail">
					<img src="img/firstaid.jpg">
					<div class="top-footer">
						<h1>Prepared for every emergency!</h1>
					</div>
				</div>
			</div>
		</section>
		<section class="shop-category">
			<div class="box-container">
				<div class="box">
					<img src="img/omega-oil.jpg">
					<div class="detail">
						<span>BIG OFFERS</span>
						<h1>Extra 15% off omega oil vitamins</h1>
						<a href="view_products.php" class="btn">shop now</a>
					</div>
				</div>
				<div class="box">
					<img src="img/bee_flowers.jpg">
					<div class="detail">
						<span>works faster than anything else</span>
						<h1>allergy relief tablets</h1>
						<a href="view_products.php" class="btn">shop now</a>
					</div>
				</div>
			</div>
		</section>
		<section class="services">
			<div class="box-container">
				<div class="box">
					<img src="img/icon2.png">
					<div class="detail">
						<h3>save</h3>
						<p>save you travel money</p>
					</div>
				</div>
				<div class="box">
					<img src="img/icon1.png">
					<div class="detail">
						<h3>24*7 </h3>
						<p>order at any time</p>
					</div>
				</div>
				<div class="box">
					<img src="img/icon.png">
					<div class="detail">
						<h3>Fast delivery</h3>
						<p>next day delivery</p>
					</div>
				</div>
			</div>
		</section>
		<?php include 'components/footer.php'; ?>
	</div>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
	<script src="script.js"></script>
	<?php include 'components/alert.php'; ?>
</body>
</html>