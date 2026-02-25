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
	<title>MediGo - about us page</title>
</head>
<body>
	<?php include 'components/header.php'; ?>
	<div class="main">
		<div class="banner">
			<h1>about us</h1>
		</div>
		<div class="title2">
			<a href="index.php">home </a><span>/ about</span>
		</div>
		<div class="about-category">
			<div class="box">
				<img src="img/red_white.jpg">
				<div class="detail">
					<h1>Have a cough?</h1>
					<a href="view_products.php" class="btn">shop now</a>
				</div>
			</div>
			<div class="box">
				<img src="img/red_white.jpg">
				<div class="detail">
					<h1>Are you in pain?</h1>
					<a href="view_products.php" class="btn">shop now</a>
				</div>
			</div>
			<div class="box">
				<img src="img/red_white.jpg">
				<div class="detail">
					<h1>Do you get travel sickness?</h1>
					<a href="view_products.php" class="btn">shop now</a>
				</div>
			</div>
			<div class="box">
				<img src="img/red_white.jpg">
				<div class="detail">
					<h1>Have you got a flu?</h1>
					<a href="view_products.php" class="btn">shop now</a>
				</div>
			</div>
		</div>
		<section class="services">
			<div class="title">
				<img src="img/medigo_logo_copy.jpg" class="logo">
				<h1>why choose us</h1>
				<p>Put in order before 12pm and we shall deliver tomorrow.
                </p>
			</div>
			<div class="box-container">
				<div class="box">
					<img src="img/icon2.png">
					<div class="detail">
						<h3>Save</h3>
						<p>Save your travel money</p>
					</div>
				</div>
				<div class="box">
					<img src="img/icon1.png">
					<div class="detail">
						<h3>24*7</h3>
						<p>order at any time</p>
					</div>
				</div>
				<div class="box">
					<img src="img/icon.png">
					<div class="detail">
						<h3>Fast Delivery</h3>
						<p>Next day delivery</p>
					</div>
				</div>
			</div>
		</section>
		<div class="about">
			<div class="row">
				<div class="img-box">
				</div>
				<div class="detail">
					<h1>visit our beautiful pharmacy!</h1>
					<p>Visit our pharmacy for a personalized, friendly experience where your health is our priority.
						We offer a wide range of high-quality medications and over-the-counter products, ensuring you get exactly what you need.
						Our knowledgeable staff is always ready to provide expert advice, whether it's about medication management, wellness tips or anything else. 
						We prioritize convenience with fast prescription services, home delivery options, and the ability to help as much as we can. 
						Trust us to support your health journey with care, attention, and convenience.</p>
                    <a href="view_products.php" class="btn">shop now</a>
				</div>
			</div>
		</div>
		<div class="testimonial-container">
			<div class="title">
				<img src="img/medigo_logo_copy.jpg" class="logo">
				<h1>what people say about us</h1>
				<p>Reviews
                </p>
            </div>
                <div class="container">
                	<div class="testimonial-item active">
                		<img src="img/01.jpg">
                		<h1>sara smith</h1>
                		<p>"Excellent Service!"
						"I’ve been coming to this pharmacy for years, and the service is always top-notch. 
						The staff is so friendly and helpful, always making sure I understand my prescriptions and any side effects. 
						Plus, the wait time is minimal, which I really appreciate!"</p>
                	</div>
                	<div class="testimonial-item">
                		<img src="img/02.jpg">
                		<h1>john smith</h1>
                		<p>"Above and Beyond"
						"I had an issue with a prescription that needed an urgent refill, and the team went out of their way to make sure I got it on time. 
						Their customer service is second to none, and I won’t go anywhere else for my pharmacy needs."</p>
                	</div>
                	<div class="testimonial-item">
                		<img src="img/03.jpg">
                		<h1>selena ansari</h1>
                		<p>"From the friendly front desk staff to the knowledgeable pharmacists, this place is amazing. 
							They always offer great advice and are so kind. 
							I love that they offer home delivery as well—super convenient for busy days!"</p>
                	</div>
                	<div class="testimonial-item">
                		<img src="img/04.png">
                		<h1>alweena ansari</h1>
                		<p>"Super Convenient Home Delivery"
						"I love the home delivery service from this pharmacy! 
						It's so easy to order medications online, and they always arrive on time. 
						It saves me a trip to the store and makes managing medications hassle-free. Highly recommend!</p>
                	</div>
                	<div class="left-arrow" onclick="nextSlide()"><i class="bx bxs-left-arrow-alt"></i></div>
                	<div class="right-arrow" onclick="prevSlide()"><i class="bx bxs-right-arrow-alt"></i></div>
                </div>
		</div>
		<?php include 'components/footer.php'; ?>
	</div>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
	<script src="script.js"></script>
	<script type="text/javascript">
		let slides = document.querySelectorAll('.testimonial-item');
		let index = 0;

		function nextSlide(){
		    slides[index].classList.remove('active');
		    index = (index + 1) % slides.length;
		    slides[index].classList.add('active');
		}
		function prevSlide(){
		    slides[index].classList.remove('active');
		    index = (index - 1 + slides.length) % slides.length;
		    slides[index].classList.add('active');
		}
	</script>
	<?php include 'components/alert.php'; ?>
</body>
</html>