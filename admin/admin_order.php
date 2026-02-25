<?php 

	include '../components/connection.php';
	session_start();
	$admin_id = $_SESSION['admin_id'];

	if (!isset($admin_id)) {
		header('location: admin_login.php');
		exit;
	}

	// delete order
	if (isset($_POST['delete_order'])) {
		$delete_id = $_POST['order_id'];
		$delete_id = htmlspecialchars($delete_id, ENT_QUOTES, 'UTF-8');

		$verify_delete = $conn->prepare("SELECT * FROM `orders` WHERE id = ?");
		$verify_delete->execute([$delete_id]);

		if ($verify_delete->rowCount() > 0) {
			$delete_review = $conn->prepare("DELETE FROM `orders` WHERE id = ?");
			$delete_review->execute([$delete_id]);
			$success_msg[] = "Order Deleted";
		} else {
			$warning_msg[] = 'Order Already Deleted';
		}
	}

	// update payment status
	if (isset($_POST['update_order'])) {
		$order_id = $_POST['order_id'];
		$order_id = htmlspecialchars($order_id, ENT_QUOTES, 'UTF-8');
		
		$update_payment = $_POST['update_payment'];
		$update_payment = htmlspecialchars($update_payment, ENT_QUOTES, 'UTF-8');

		$update_pay = $conn->prepare("UPDATE `orders` SET payment_status = ? WHERE id = ?");
		$update_pay->execute([$update_payment, $order_id]);
		$success_msg[] = 'Order updated';
	}
?>

<style type="text/css">
	<?php 
		include 'admin_style.css';

	?>
</style>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<!--box icon link-->
	<link href='https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css' rel='stylesheet'>
	<title>admin panel</title>
</head>
<body>
	
		<?php include '../components/admin_header.php'; ?>
		<div class="main">
			<div class="banner">
				<h1>total order placed</h1>
			</div>
			<div class="title2">
				<a href="index.php">home </a><span>/ total order</span>
			</div>
		<section class="order-container">
			<h1 class="heading">total order placed</h1>
			<div class="box-container">
				<?php 
					$select_orders = $conn->prepare("SELECT * FROM `orders` ");
					$select_orders->execute();
					if ($select_orders->rowCount() > 0) {
						while($fetch_orders = $select_orders->fetch(PDO::FETCH_ASSOC)){


				?>
				<div class="box">
					<div class="status" style="color: <?php if($fetch_orders['status'] == 'in progress'){echo 'limegreen'; }else{echo "coral";} ?>;"><?= $fetch_orders['status'] ?></div>
					<div class="detail">
						<p>user name: <span><?= $fetch_orders['name']; ?></span></p>
						<p>user id: <span><?php echo $fetch_orders['user_id']; ?></span></p>
						<p>placed on: <span><?= $fetch_orders['date']; ?></span></p>
						<p>number : <span><?php echo $fetch_orders['number']; ?></span></p>
						<p>email : <span><?php echo $fetch_orders['email']; ?></span></p>
						<p>total price : <span><?php echo $fetch_orders['price']; ?></span></p>
						<p>method : <span><?php echo $fetch_orders['method']; ?></span></p>
						<p>address : <span><?php echo $fetch_orders['address']; ?></span></p>
					</div>
					<form method="post">
						<input type="hidden" name="order_id" value="<?php echo $fetch_orders['id']; ?>">
						<select name="update_payment">
							<option disabled selected><?php echo $fetch_orders['payment_status']; ?></option>
							<option value="pending">Pending</option>
							<option value="complete">complete</option>
						</select>
						<div class="flex-btn">
							<input type="submit" name="update_order" value="update payment" class="btn">
							<input type="submit" name="delete_order" value="delete order" class="btn" onclick="return confirm('delete this review');">
						</div>
					</form>

<?php
$product_stmt = $conn->prepare("
    SELECT products.name AS product_name, products.image AS product_image, orders.qty, orders.price
    FROM orders
    JOIN products ON orders.product_id = products.id
    WHERE orders.id = ?
");
$product_stmt->execute([$fetch_orders['id']]);
$product = $product_stmt->fetch(PDO::FETCH_ASSOC);

if ($product) {
    echo "<hr>";
    echo "<p><strong>Product:</strong> {$product['product_name']}</p>";
    echo "<p><strong>Quantity:</strong> {$product['qty']}</p>";
    echo "<p><strong>Price:</strong> £{$product['price']}</p>";
}
?>

					
				</div>
				<?php 
						}
					}else{
							echo '
								<div class="empty">
									<p>no order placed yet!</p>
								</div>
							';
					}		
				?>
			</div>
		</section>
	</div>
	
	<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
    <script src="script.js"></script>
    <?php include '../components/alert.php'; ?>
	
</body>
</html>