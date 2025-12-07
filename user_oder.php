<?php
include('db.php');
session_start();
if(!$_SESSION['fix'])
{
    header("location:singin.php");
}
$user = $_SESSION['fix'];
$acc = "select * from account where email = '$user'";
$getuser = mysqli_query($db,$acc);
$usreall = mysqli_fetch_array($getuser);
$id =  $usreall['id']; 
$sql = "select * from orders where uid = '$id'";
$get = mysqli_query($db,$sql);

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Order Details - Bakery</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    body {   
      font-family: 'Poppins', sans-serif;
      background-color: #fff7e6;
      margin: 0;
      padding: 20px;
      color: #333;
    }

    .order-container {
      max-width: 900px;
      margin: auto;
      background-color: #ffffff;
      border-radius: 12px;
      padding: 20px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
    }

    h2 {
      text-align: center;
      color: #eaab49;
      margin-bottom: 30px;
    }

    .section-title {
      font-size: 20px;
      margin-bottom: 15px;
      color: #eaab49;
      border-bottom: 1px solid #f0e2c4;
      padding-bottom: 5px;
    }

    .product-box {
      display: flex;
      justify-content: space-between;
      border-bottom: 1px solid #eee;
      padding: 15px 0;
      align-items: center;
    }

    .product-box img {
      width: 100px;
      border-radius: 10px;
      margin-right: 15px;
    }

    .product-info {
      flex: 2;
    }

    .product-info p {
      margin: 5px 0;
    }

    .product-price {
      text-align: right;
      flex: 1;
    }

    .tag {
      display: inline-block;
      padding: 5px 10px;
      border-radius: 8px;
      font-size: 12px;
      color: white;
    }

    .pending { background-color: #e67e22; }
    .ready { background-color: #3498db; }
    .complete { background-color: #2ecc71; }

    .client-info, .payment-info {
      margin-top: 30px;
    }

    .client-info p, .payment-info p {
      margin: 8px 0;
    }

    .total-box {
      margin-top: 20px;
      text-align: right;
      font-size: 18px;
      font-weight: bold;
    }

    .cod-tag {
      background-color: #eaab49;
      padding: 6px 12px;
      border-radius: 6px;
      color: white;
      display: inline-block;
      font-size: 14px;
    }
  </style>
</head>
<body>

  <div class="order-container">
    <h2>Order Summary</h2>

    <div class="section-title">Product Details</div>
    <?php
    while($s = mysqli_fetch_array($get))
    {
      $kl = $s['p_id'];
      $lk = "select * from product where p_id = $kl";
      $ml = mysqli_query($db, $lk);
      $set = mysqli_fetch_array($ml);
      $ru = "₹";
      ?>
      <div class="product-box">
      <img src="upload/<?php echo $set['img'];  ?>" alt="Bread">
      <div class="product-info">
        <p style="text-transform: capitalize;"><strong>Name: </strong><?php echo $s['name']; ?></p>
        <p><strong>Original Price:</strong> <?php echo $s['orginal']; ?> </p>
        <p><strong>Quantity:</strong> 2</p>
        <p><strong>Status:</strong> <span class="tag ready">Ready</span></p>
      </div>
      <div class="product-price">
        <p>₹10</p>
      </div>
    </div>

      <?php
    }
    ?>
    <!-- Product 1 -->
    
    <!-- Product 2
    <div class="product-box">
      <img src="img/pr3.webp" alt="Cake">
      <div class="product-info">
        <p><strong>Name:</strong> Chocolate Cake</p>
        <p><strong>Original Price:</strong> $15</p>
        <p><strong>Quantity:</strong> 1</p>
        <p><strong>Status:</strong> <span class="tag pending">Pending</span></p>
      </div>
      <div class="product-price">
        <p>$15</p>
      </div>
    </div> -->

    <!-- Total -->
    <div class="total-box">
    
    </div>

    <!-- Payment Info -->
    <div class="payment-info">
      <div class="section-title">Payment Mode</div>
      <p><span class="cod-tag">Cash on Delivery</span></p>
    </div>

    <!-- Client Info -->
    <div class="client-info">
      <div class="section-title">Client Information</div>
      <p><strong>Name:</strong> krunal p deshmukh </p>
      <p><strong>Mobile:</strong> +91 8320035972</p>
      <p><strong>Address:</strong> 38, Sweet Street, Bakery Town, kamrej, surat,  India</p>
    </div>

  </div>

</body>
</html>
