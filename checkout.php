<?php 
include 'components/connection.php';
session_start();

$user_id = $_SESSION['user_id'] ?? '';

if (isset($_POST['logout'])) {
    session_destroy();
    header("location: login.php");
    exit;
}

if (isset($_POST['place_order'])) {

    // Use htmlspecialchars for safety and compatibility with PHP 8.1+
    $name = htmlspecialchars($_POST['name'], ENT_QUOTES, 'UTF-8');
    $number = htmlspecialchars($_POST['number'], ENT_QUOTES, 'UTF-8');
    $email = htmlspecialchars($_POST['email'], ENT_QUOTES, 'UTF-8');
    $flat = htmlspecialchars($_POST['flat'], ENT_QUOTES, 'UTF-8');
    $street = htmlspecialchars($_POST['street'], ENT_QUOTES, 'UTF-8');
    $city = htmlspecialchars($_POST['city'], ENT_QUOTES, 'UTF-8');
    $country = htmlspecialchars($_POST['country'], ENT_QUOTES, 'UTF-8');
    $postcode = htmlspecialchars($_POST['postcode'], ENT_QUOTES, 'UTF-8'); // you had pincode in PHP, postcode in form
    $address = "$flat, $street, $city, $country, $postcode";

    $address_type = htmlspecialchars($_POST['address_type'], ENT_QUOTES, 'UTF-8');
    $method = htmlspecialchars($_POST['method'], ENT_QUOTES, 'UTF-8');
    $payment_status = 'pending';

    $verify_cart = $conn->prepare("SELECT * FROM `cart` WHERE user_id=?");
    $verify_cart->execute([$user_id]);

    // Single product via ?get_id
    if (isset($_GET['get_id'])) {
        $get_product = $conn->prepare("SELECT * FROM `products` WHERE id=? LIMIT 1");
        $get_product->execute([$_GET['get_id']]);
        if ($get_product->rowCount() > 0) {
            $fetch_p = $get_product->fetch(PDO::FETCH_ASSOC);
            $insert_order = $conn->prepare("INSERT INTO `orders`(id, user_id, name, number, email, address, address_type, method, product_id, price, qty, payment_status) VALUES(?,?,?,?,?,?,?,?,?,?,?,?)");
            $insert_order->execute([unique_id(), $user_id, $name, $number, $email, $address, $address_type, $method, $fetch_p['id'], $fetch_p['price'], 1, $payment_status]);
            header('location:order.php');
            exit;
        } else {
            $warning_msg[] = 'Something went wrong: product not found.';
        }
    }

    // Multiple items in cart
    elseif ($verify_cart->rowCount() > 0) {
        while ($f_cart = $verify_cart->fetch(PDO::FETCH_ASSOC)) {
            $insert_order = $conn->prepare("INSERT INTO `orders`(id, user_id, name, number, email, address, address_type, method, product_id, price, qty, payment_status) VALUES(?,?,?,?,?,?,?,?,?,?,?,?)");
            $insert_order->execute([unique_id(), $user_id, $name, $number, $email, $address, $address_type, $method, $f_cart['product_id'], $f_cart['price'], $f_cart['qty'], $payment_status]);
        }

        // Clear cart after orders are inserted
        $delete_cart_id = $conn->prepare("DELETE FROM `cart` WHERE user_id = ?");
        $delete_cart_id->execute([$user_id]);

        header('location: order.php');
        exit;
    } else {
        $warning_msg[] = 'Your cart is empty.';
    }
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
	<title>MediGo - checkout page</title>
</head>
<body>
	<?php include 'components/header.php'; ?>
	<div class="main">
		<div class="banner">
			<h1>checkout summary</h1>
		</div>
		<div class="title2">
			<a href="index.php">home </a><span>/ checkout summary</span>
		</div>
		<section class="checkout">
			<div class="title">
				<img src="img/medigo_logo.png" class="logo">
				<h1>checkout summary</h1>
            </div>
                <div class="row">
                	<form method="post">
                		<h3>billing details</h3>
                		<div class="flex">
                			<div class="box">
                				<div class="input-field">
                					<p>your name <span>*</span></p>
                					<input type="text" name="name" required maxlength="50" placeholder="Enter Your name" class="input">
                				</div>
                				<div class="input-field">
                					<p>your number <span>*</span></p>
                					<input type="number" name="number" required maxlength="11" placeholder="Enter Your number" class="input">
                				</div>
                				<div class="input-field">
                					<p>your email <span>*</span></p>
                					<input type="email" name="email" required maxlength="50" placeholder="Enter Your email" class="input">
                				</div>
                				<div class="input-field">
                					<p>payment method <span>*</span></p>
                					<select name="method" class="input">
                						<option value="cash on delivery">cash on delivery</option>
                						<option value="credit or debit card">credit or debit card</option>
                					</select>
                				</div>
                				<div class="input-field">
                					<p>address type <span>*</span></p>
                					<select name="address_type" class="input">
                						<option value="home">home</option>
                						<option value="office">office</option>
            
                					</select>
                				</div>
                			</div>
                			<div class="box">
                				<div class="input-field">
                					<p>address line 01 <span>*</span></p>
                					<input type="text" name="flat" required maxlength="50" placeholder="e.g flat & building number" class="input">
                				</div>
                				<div class="input-field">
                					<p>address line 02 <span>*</span></p>
                					<input type="text" name="street" required maxlength="50" placeholder="e.g street name" class="input">
                				</div>
                				<div class="input-field">
                					<p>city name <span>*</span></p>
                					<input type="text" name="city" required maxlength="50" placeholder="Enter your city name" class="input">
                				</div>
                				<div class="input-field">
                					<p>country name <span>*</span></p>
                					<input type="text" name="country" required maxlength="50" placeholder="Enter your city name" class="input">
                				</div>
                				<div class="input-field">
                					<p>postcode <span>*</span></p>
                					<input type="text" name="postcode" required maxlength="6" placeholder="Enter postcode here" min="0" max="999999" class="input">
                				</div>
                			</div>
                		</div>
                		<button type="submit" name="place_order" class="btn">place order</button>
                	</form>
                	<div class="summary">
                		<h3>my bag</h3>
                		<div class="box-container">
                			<?php 
                				$grand_total=0;
                				if (isset($_GET['get_id'])) {
                					$select_get = $conn->prepare("SELECT * FROM `products` WHERE id=?");
                					$select_get->execute([$_GET['get_id']]);
                					while($fetch_get = $select_get->fetch(PDO::FETCH_ASSOC)){
                						$sub_total = $fetch_get['price'];
                						$grand_total+=$sub_total;
                					
                			?>
                			<div class="flex">
                				<img src="image/<?=$fetch_get['image']; ?>" class="image">
                				<div>
                					<h3 class="name"><?=$fetch_get['name']; ?></h3>
                					<p class="price"><?=$fetch_get['price']; ?>/-</p>
                				</div>
                			</div>
                			<?php 
                					}
                				}else{
                					$select_cart = $conn->prepare("SELECT * FROM `cart` WHERE user_id=?");
                					$select_cart->execute([$user_id]);
                					if ($select_cart->rowCount()>0) {
                						while($fetch_cart = $select_cart->fetch(PDO::FETCH_ASSOC)){
                							$select_products=$conn->prepare("SELECT * FROM `products` WHERE id=?");
                							$select_products->execute([$fetch_cart['product_id']]);
                							$fetch_product = $select_products->fetch(PDO::FETCH_ASSOC);
                							$sub_total= ($fetch_cart['qty'] * $fetch_product['price']);
                							$grand_total += $sub_total;
                						
                			?>
                			<div class="flex">
                				<img src="image/<?=$fetch_product['image']; ?>">
                				<div>
                					<h3 class="name"><?=$fetch_product['name']; ?></h3>
                					<p class="price"><?=$fetch_product['price']; ?> X <?=$fetch_cart['qty']; ?></p>
                				</div>
                			</div>
                			<?php 
                						}
                					}else{
                						echo '<p class="empty">your cart is empty</p>';
                					}
                				}
                			?>
                		</div>
                		<div class="grand-total"><span>total amount payable: </span>£<?= $grand_total ?>/-</div>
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