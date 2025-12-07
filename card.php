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
$sql = "select * from card where session = '$id'";
$get = mysqli_query($db,$sql);

if(isset($_REQUEST['del']))
{
  $id = $_REQUEST['del'];
  $del = "delete from card where card_id = '$id'";
  mysqli_query($db,$del);
  header("location:card.php");
}
if(isset($_REQUEST['upd']))
{
    $id = $_REQUEST['upd'];
    $qun = $_REQUEST['qun'];
    $pri = $_REQUEST['price'];
   // print_r($qun); die();
    // echo $qun.$pri;
    $gj = "update card set qun = '$qun',price = '$pri' where card_id = '$id' ";
   // print_r($gj); die();
    $done = mysqli_query($db,$gj);
    
    header("location:card.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/all.css">
    <link rel="stylesheet" href="card.css">
    <script
  src="https://code.jquery.com/jquery-3.7.1.js"
  integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4="
  crossorigin="anonymous"></script>
   
    </Style>
    
<script>
   
          function calc(idd)
          {
            var total=0;    
               var rate=Number(document.getElementById('rate_'+idd).value);
               var qty=Number(document.getElementById('qty_'+idd).value);
               var anss=Number(document.getElementById('amt_'+idd).value);

               ans=rate*qty;
               document.getElementById('amt_'+idd).value=ans;
               
                        
               $('.amt').each(function() {
                total += Number($(this).val());
               });
            
              $('#total').val(total);
              // document.getElementById('total').value=total;

          }
    </script>
</head>
<body>
<div class="navbar">
        <div class="a1"><span class="q1">Free shipping</span> orders from all item</div>
        <div class="menu">
            <div class="a2">my order</div>
            <div class="a2">track order</div>
            <div class="a2">contect us</div>
        </div>
    </div>  
    
   <?php include('navbar.php'); ?>
      <div class="container9">
        <div class="jamne">
            <h1 style="text-align: center;">Congratulations , you've got free shipping!</h1>
            <div class="pqt">
            <div class="ay1">Product</div>
            <div class="ay2">Quantity</div>
            <div class="ay1">total</div>
        </div>
        <hr>
        <?php
        $Total=0;
         while($r = mysqli_fetch_array($get))
         {
            $kl = $r['p_id'];
            $lk = "select * from product where p_id = $kl";
            $ml = mysqli_query($db,$lk);
            $set = mysqli_fetch_array($ml);
            $do = "₹";
            $size = "size = ";
            $Total+=$r['price'];
            ?>
                    <div class="card">
            <div class="ck1">
                <div class="cimage"><img src="upload/<?php echo $set['img'] ?>" alt=""></div>
                <div class="cname">
                    <div class="c"><?php echo $r['name']; ?></div>
                    <form action="card.php?upd=<?php echo $r['card_id']; ?>" method="post">
                    <!--  -->
                    <div class="d"><input type="text" name="pr" style="border: none; width: 36PX;" id="rate_<?php echo $r['card_id']?>" onkeyup="calc(<?php echo $r['card_id']?>)" value="<?php echo $r['orginal']; ?>" placeholder="product price" readonly></div>
                    <!--  -->
                    <div class="e"><?php echo $size.$r['qun']; ?></div>
                </div>

            </div>
            <div class="ck2">
                <!--  -->
            <input type="number" name="qun" id="qty_<?php echo $r['card_id']?>" onkeyup="calc(<?php echo $r['card_id']?>)" onclick="calc(<?php echo $r['card_id']?>)"  placeholder="product quntity" value="<?php echo $r['qun']; ?>">
            <!--  -->

<div class="delte">
<a href="card.php?del=<?php echo $r['card_id']; ?>"><i class="fa-solid fa-trash"></i></a>
</div>


            </div>
          
            <div class="ck3">
                <!--  -->
            <input type="text" name="price" class="amt" id="amt_<?php echo $r['card_id']?>" required="required" readonly  placeholder="total price"
            style="width: 50px; height: 50px; border: none;" value="<?php echo $r['price']; ?>" >
            <!--  -->
            </div>
            <div class="delte">
<input type="submit" value="update">


</div>
</form>
        </div>
        <hr>
            <?php
         }
        ?>
   
        </div>
        <div class="dabe">
            <div class="gse">Get shipping estimates</div>
            <div class="co">country</div>
            <select name="" class="selected" style="width: 200px; height: 30px;">
                <option value="" selected>india</option>
                <option value="">sri lanka</option>
            </select>
            <div class="co">Postal/Zip Code</div>
            <input type="text" placeholder="Zip/Postal code" style="margin-top: 20px; width: 200px; height: 30px;">
            <div class="total" style="display: flex;">
            <div class="sub">subtotal = </div>
            <div class="tot"><input type="text" id="total" value="<?php echo $Total;?>"></div>
            </div>            
            <div class="tax" style="margin-top: 25px;">Taxes and shipping calculated at checkout</div>
            <div class="calculate"><a href="buy.php?show=<?php echo $id; ?>">check out</a></div>
           
        </div>
      </div>
      </div>
     
    

<?php include('footer.php'); ?>
</body>
</html>