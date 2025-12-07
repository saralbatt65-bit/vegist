<?php
include('db.php');
session_start();
if (!$_SESSION['fix']) {
    header("location:singin.php");
}

if (isset($_REQUEST['show'])) {
    $id = $_REQUEST['show'];
    $cat = "select * from card where session  = '$id'";
    $new = mysqli_query($db, $cat);
    $new1 = mysqli_query($db, $cat);
}
if (isset($_POST['sub'])) {

    $j = $_POST['name'];


    for ($bn = 0; $bn <count($j); $bn++) 
    {
        $cmob = $_POST['cmob'];
        $ccountry = $_POST['ccountry'];
        $cfname = $_POST['cfname'];
        $clname = $_POST['clname'];
        $caddress = $_POST['caddress'];
        $capartment = $_POST['capartment'];
        $ccity = $_POST['ccity'];
        $cpost = $_POST['cpost'];
        $payment = $_POST['payment'];
        $card_id = $_POST['card_id'][$bn];
        $p_id = $_POST['p_id'][$bn];
        $name = $_POST['name'][$bn];
        $orginal = $_POST['orginal'][$bn];
        $qun = $_POST['qun'][$bn];
        $price = $_POST['price'][$bn];
        $uid = $_POST['uid'][$bn];
        $sql = "INSERT INTO orders(cmob, ccountry, cfname, clname, caddress, capartment, ccity, cpost, payment, card_id, p_id, name, orginal, qun, price, uid) 
        VALUES ('$cmob', '$ccountry', '$cfname', '$clname', '$caddress', '$capartment', '$ccity', '$cpost', '$payment', '$card_id', '$p_id', '$name', '$orginal', '$qun', '$price', '$uid')";
        mysqli_query($db, $sql);
    }
    $del = "delete from card where session = '$uid'";
    mysqli_query($db,$del);
    header("location:index.php");


}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <link rel="stylesheet" href="css/all.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background-color: #f8f8f8;
        }

        .container1 {
            margin: auto;
            width: 90%;
            padding: 25.0px;
            display: flex;
            align-items: center;
        }

        .icon {
            font-size: 25px;
            margin-left: auto;
            color: #eaab49;
        }

        .icon a i {
            text-decoration: none;
            color: #eaab49;
        }

        .container {
            display: flex;
            width: 90%;
            max-width: 1200px;
            margin: 40px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            gap: 20px;
        }

        .left-section {
            width: 60%;
            padding: 20px;
        }

        .right-section {
            width: 40%;
            padding: 20px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
        }

        h2 {
            margin-bottom: 15px;
            color: #333;
        }

        input,
        select {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        .section {
            margin-bottom: 20px;
        }

        .checkout-btn {
            width: 100%;
            background: goldenrod;
            color: white;
            padding: 15px;
            font-size: 18px;
            border: none;
            cursor: pointer;
            border-radius: 5px;
        }

        .order-summary img {
            width: 70px;
            height: 70px;
            border-radius: 5px;
            margin-right: 10px;
        }

        .order-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 15px;
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }

        .price {
            font-weight: bold;
        }

        .payment-options {
            background: #fafafa;
            padding: 15px;
            border-radius: 5px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border: 1px solid #ddd;
        }

        .payment-options input {
            width: auto;
            margin-right: 10px;
        }

        .discount-section {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .discount-section input {
            flex: 1;
        }

        .apply-btn {
            padding: 10px 15px;
            background: goldenrod;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 5px;
            font-weight: bold;
        }

        .apply-btn:hover {
            background: #d18c28;
        }
    </style>
</head>

<body>
    <div class="container1">
        <div class="logo"><img src="img/Screenshot 2025-02-16 193235.png" alt=""></div>
        <div class="icon"><a href="card.php"><i class="fa-solid fa-bag-shopping"></i></a></div>
    </div>
    <hr>
    <form action="" method="post">
        <div class="container">
            <div class="left-section">
                <div class="section">
                    <h2>Contact</h2>
                    <input type="text" placeholder=" mobile number" name="cmob">
                </div>
                <div class="section">
                    <h2>Delivery</h2>
                    <select name="ccountry">
                        <option>Choose Country</option>
                        <option selected>india</option>

                    </select>
                    <input type="text" placeholder="First Name" name="cfname">
                    <input type="text" placeholder="Last Name" name="clname">
                    <input type="text" placeholder="Address" name="caddress">
                    <input type="text" placeholder="Apartment, suite, etc." name="capartment">
                    <input type="text" placeholder="City" name="ccity">
                    <input type="text" placeholder="Postal Code" name="cpost">
                </div>
                <div class="section">
                    <h2>Payment</h2>
                    <div class="payment-options">
                        <label>
                            <input type="radio" name="payment" value="C." checked> Cash on Delivery (COD)
                        </label>
                    </div>
                </div>
            </div>
            <div class="right-section">
                <h2>Order Summary</h2>
                <?php
                $subtotal = 0;
                while ($n = mysqli_fetch_array($new)) {
                    $kl = $n['p_id'];
                    $lk = "select * from product where p_id = $kl";
                    $ml = mysqli_query($db, $lk);
                    $set = mysqli_fetch_array($ml);
                    $subtotal += $n['price'];

                ?>
                    <div class="order-item">
                        <img src="upload/<?php echo $set['img']; ?>" style="width: 70px;height:70px;" alt="">
                        <div><?php echo $n['name']; ?>(<?php echo $n['qun']; ?>)</div>
                        <div class="price"><?php echo $n['price']; ?></div>
                    </div>
                <?php
                }
                ?>

                <div class="section discount-section">
                    <!-- <input type="text" placeholder="Discount code"> -->
                    <!-- <button class="apply-btn">Apply</button> -->
                </div>
                <?php
                while ($m = mysqli_fetch_array($new1)) {
                ?>
                    <br>
                    <input type="text" readonly value="<?php echo $m['card_id']; ?>" name="card_id[]">
                    <input type="text" readonly value="<?php echo $m['p_id']; ?>" name="p_id[]">
                    <input type="text" readonly value="<?php echo $m['name']; ?>" name="name[]">
                    <input type="text" readonly value="<?php echo $m['orginal']; ?>" name="orginal[]">
                    <input type="text" readonly value="<?php echo $m['qun']; ?>" name="qun[]">
                    <input type="text" readonly value="<?php echo $m['price']; ?>" name="price[]">
                    <input type="text" readonly value="<?php echo $m['session']; ?>" name="uid[]">
                    <br>

                <?php
                }
                ?>
                <h2>Total: ₹ <?php echo $subtotal; ?> </h2>
                <input type="submit" class="checkout-btn" name="sub" value="Complete Order">
            </div>
        </div>
    </form>

    </div>
    </div>
</body>

</html>