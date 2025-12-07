  <?php
  include('db.php');
  $sql = "select * from slider";
  $get = mysqli_query($db,$sql);

  $cat = "select * from category";
  $cok = mysqli_query($db,$cat);
 
  $pos = "select * from poster";
  $kot = mysqli_query($db,$pos);

  $type = "trending product";
  $pro = "select * from product where type ='$type' ";
  $fom = mysqli_query($db,$pro);
  if(isset($_POST['sub']))
  {
    $a = $_POST['email'];
    $et = "select * from subscribe where email = '$a'";
    $chk = mysqli_query($db,$et);
    if(mysqli_num_rows($chk))
    {
      echo '<script>alert("email id already exist")</script>';   
    }
    else
    {

    $sql = "insert into subscribe(email) values('$a')";
    mysqli_query($db,$sql);
    echo '<script>alert("you are subscriber")</script>';
  }
  }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/all.css">
    <link rel="stylesheet" href="style.css">
    <style>
      .container5
{
    width: 100%;
    display: flex;
    justify-content: space-evenly;
    margin-top: 25px;
    margin-bottom: 50px;
    padding: 15px;
}
.product
{
    width: 20%;
    padding: 5px;
}
.proimg
{
   width: 100%;
   height: 200px;
   background-size: cover;
   background-position: center;
  
}
.proname
{
  margin-top: 20px;
}
.proname a
{
    margin-top: 10px;
    font-size: 20px;
    text-decoration: none;
    color: black;
    &:hover
    {
        color: #eaab49;
    }
}
.proprice
{
   margin-top: 5px;
   font-size: 20px;
}
.prostar
{
  margin-top: 5px;
}
    </style>
</head>
<body>
    <div class="navbar">
        <div class="a1"><span class="q1">Free shipping</span> orders from all item</div>
        <div class="menu">
            <div class="a2" ><a href="user_oder.php" style="text-decoration: none; color: white;" >my order</a></div>
            <div class="a2">track order</div>
            <div class="a2">contect us</div>
        </div>
    </div>  
    <?php include('navbar.php'); ?>
    <!-- <div class="container1">
          <div class="b1">
          <i class="fa-solid fa-headphones pohan"></i>
          <div class="d1">(+91 ) 987654321</div>
          </div>
          <div class="b2">
            <img src="img/logo_4fb2fd33-71bc-449e-ba9f-517aafe2b723.webp" alt="">
          </div>
          <div class="b3">
            <div class="c1"><i class="fa-regular fa-user"></i></div>
            <div class="c1"><i class="fa-regular fa-heart"></i></div>
            <div class="c1"><i class="fa-solid fa-bag-shopping"></i></div>
          </div>
    </div>
    <hr>
    <div class="container2">
      <div class="home_menu">
        <div class="m1"><a href="index1.php">home</a></div>
        <div class="m1"><a href="shopall.php">shop</a></div>
        <div class="m1">collection</div>
        <div class="m1">page</div>
        <div class="m1">blogs</div>
        <div class="m1">buy vegist</div>
      </div>
      <div class="search_menu">
        <input type="search" placeholder="search our store"><i class="fa-solid fa-magnifying-glass glass"></i>
      </div>
</div>
    </div>
    <hr class="hr_1"> -->
    <!-- slider -->
    <div class="slideshow-container">
<?php
  while($q = mysqli_fetch_array($get))
  {
    ?>
      <div class="mySlides fade">
  <div class="numbertext">
    <div class="slider1_text"><?php echo $q['head']; ?></div>
    <div class="slider2_text"><?php echo $q['decs']; ?></div>
    <div class="shop"><a href="shopall.php">shop now</a></div>
  </div>
  <img src="upload/<?php echo $q['img']; ?>" style="width:100%">
</div>
    <?Php
  }
?>
</div>
<br>
<div style="text-align:center">
  <span class="dot"></span> 
  <span class="dot"></span> 
  <span class="dot"></span> 
</div>
<div class="container3">
  <?php
  while($m = mysqli_fetch_array($cok))
  {
    ?>
      <div class="box">
    <div class="cat_img"><img src="upload/<?php echo $m['img']; ?>" alt=""></div>
    <div class="cat_name"><a href="shopcat.php?show=<?php echo $m['c_id']?>"><?php echo $m['name']; ?></a></div>
  </div>
    <?php
  }
  ?>

</div>

<div class="container4">
  <?php 
  $count = 0;
  while($e = mysqli_fetch_array($kot)) { 
  ?>
    <div class="box2" style="background-image: url(upload/<?php echo $e['img']; ?>); background-position: center; background-size: cover; width: 30%; margin: 10px; float: left;">
      <div class="post_head"><?php echo $e['head']; ?></div>
      <div class="post_dec"><?php echo $e['decs'];?></div>
      <div class="post_shop"><a href="shopall.php">shop now ></a></div>
    </div>
  <?php 
    $count++;
    if($count % 3 == 0) {
      echo '</div><div class="container4">';
    }
  } 
  ?>
</div>
  <div class="tr">products</div>
  <div class="container5">
    <?php
        $do = "₹";
          $count = 0;
           while($r = mysqli_fetch_array($fom))
           {
            
            ?>
                  <div class="product">
                  <div class="proimg" style="background-image: url(upload/<?php echo $r['img'];  ?>);"></div>
                  <div class="proname"><a href="product_del.php?show=<?php echo $r['p_id']; ?>"><?php echo $r['name']; ?></a></div>
                  <div class="proprice"><?php echo $do.$r['price'];?></div>
                  <div class="prostar"><i class="fa-solid fa-star" style="color: #FFD43B;"></i><i class="fa-solid fa-star" style="color: #FFD43B;"></i><i class="fa-solid fa-star" style="color: #FFD43B;"></i><i class="fa-solid fa-star" style="color: #FFD43B;"></i><i class="fa-solid fa-star" style="color: #FFD43B;"></i></div>
                </div >
            <?php
            $count++;
            if($count % 4 ==0)
            {
              echo '</div><div class="container5">';
            }
           }
    ?>

  
  </div>
  <div class="container6">
  <div class="bn1">free shopping when you spend over ₹60</div>
  </div>
  <div class="container7">
   <div class="srbox">
    <div class="ico"><i class="fa-solid fa-truck"></i></div> 
    <div class="icotext">
      <div class="text1">Free delivary</div>
      <div class="text2">Free shipping for orders over ₹50</div>
    </div>
   </div>
    <div class="srbox">
    <div class="ico">₹</i></div> 
    <div class="icotext">
      <div class="text1">Return & refund</div>
      <div class="text2">Free shipping for orders over ₹50</div>
    </div>
    </div>
    <div class="srbox">
    <div class="ico"><i class="fa-solid fa-headphones"></i></div> 
    <div class="icotext">
      <div class="text1">Quality support</div>
      <div class="text2">Free shipping for orders over ₹50</div>
    </div>
    </div>
    <div class="srbox">
    <div class="ico"><i class="fa-regular fa-envelope-open"></i></div> 
    <div class="icotext">
      <div class="text1">Join newslleter</div>
      <div class="text2">Free shipping for orders over ₹50</div>
    </div>
    </div>
  </div>
  <div class="container8">
    <div class="text5">Get the latest deal</div>
    <div class="text6">Receive 20% off coupon for first shopping</div>
    <form action="" method="post">
    <input type="email" class="text7" placeholder="enter your email address" required name="email"><input type="submit" name="sub" class="text8">
    </form>
  </div>
  <?php include('footer.php'); ?>
</body>
<script>
let slideIndex = 0;
showSlides();

function showSlides() {
  let i;
  let slides = document.getElementsByClassName("mySlides");
  let dots = document.getElementsByClassName("dot");
  for (i = 0; i < slides.length; i++) {
    slides[i].style.display = "none";  
  }
  slideIndex++;
  if (slideIndex > slides.length) {slideIndex = 1}    
  for (i = 0; i < dots.length; i++) {
    dots[i].className = dots[i].className.replace(" active", "");
  }
  slides[slideIndex-1].style.display = "block";  
  dots[slideIndex-1].className += " active";
  setTimeout(showSlides, 2000); // Change image every 2 seconds
}
</script>
</html>

