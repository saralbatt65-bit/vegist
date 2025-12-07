<?php
include('db.php');
session_start();
$user = $_SESSION['fix'];
$acc = "select * from account where email = '$user'";
$getuser = mysqli_query($db,$acc);
$usreall = mysqli_fetch_array($getuser);
if(isset($_REQUEST['show']))
{
    $id = $_REQUEST['show'];
    $cat = "select * from product where p_id  = '$id'";
    $show = mysqli_query($db,$cat); 
    $new = mysqli_query($db,$cat);
    $coll = mysqli_fetch_array($new);
}
if(!$_SESSION['fix'])
{
    header("location:singin.php");
}
else
if(isset($_POST['card_sub']))
{
  
   $a = $_POST['id'];
   $b = $_POST['name'];
   $c = $_POST['price'];
   $d = $_POST['qun'];
   $e = $_POST['session'];
   $f = $_POST['orginal'];


   $sql = "insert into card (p_id,name,price,qun,session,orginal) values('$a','$b','$c','$d','$e','$f')";
   mysqli_query($db,$sql);
   echo "data insert succesfully";
    
   header("location:card.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/all.min.css ">
    <script
  src="https://code.jquery.com/jquery-3.7.1.js"
  integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4="
  crossorigin="anonymous"></script>

    
    <style>
        *
{
    margin: 0%;
    padding: 0;
    box-sizing: border-box; 
}
.navbar
{
    width: 100%;
    background-color: black;
    color: white;
    display: flex;
    padding: 15px;
}
.q1
{
    animation: abc 2s infinite;
}
.a1
{
    margin-left: 50px;
    font-size: 20px;
}
.menu
{
    display: flex;
    margin-left: 50%;
}
.a2
{
    font-size: 20px;
    padding: 5px;
    border-right: 1px solid white;
    margin-left: 5px;
    &:hover
    {
        color: #eaab49;
    }
}
.container1
{
   width: 100%;
   height: 100px;
   display: flex;
   justify-content: space-around;
   align-items: center;
}
.b1 
{
    display: flex;
}
.pohan
{
    color:#eaab49;
    font-size: 25px;
    margin-right: 10px;
}
.d1
{
    font-size: 25px;
    transition: 0.5s;
    &:hover
    {
        color: #eaab49;
    }
}
.b2 img
{
    height: 75.0px;
}   
.b3
{
    display: inline-flex;
}
.c1 i
{
    font-size: 25px;
    margin-left: 15px;
    transition: 0.5s;
    &:hover
    {
        color: #eaab49;
    }
}
.c1 a i
{
    color: black;
    text-decoration: none;
}
.container2
{
    margin-top: 20px;
    display: flex;
    padding: 5px;
    align-items: center;
}
.home_menu
{
    display: inline-flex;
    margin-left: 20px;
}
.m1
{
    text-transform: capitalize;
    font-size: 20px;
    margin-left: 25px;
    transition: 0.5s;
    &:hover
    {
        color: #eaab49;
    }
}
.m1 a
{
    color: black;
    text-decoration: none;
}
.search_menu
{
    margin-left: 40%;
}
.search_menu input
{
    width: 300px;
    height: 30px;
}
.glass
{
    margin-left: 10px;
    border: 1px solid black;
    padding: 5px 5px 5px 5px ;
    font-size: 15.5px;
}
.hr_1
{
    margin-top: 10px;
}
@keyframes abc {
    25%
    {
        color: #eaab49;
    }
    50%
    {
        color: white;
    }

    75%
    {
        color: #eaab49;
    }
    100%
    {
        color: white;
    }
}
.container3
{
    width: 95%;
    margin: 50px auto ;
    padding: 5px;
    display: flex;
}
.section1
{
    width: 33.33%;
    padding: 5px;
}
.cl1 img
{
    width: 100%;
    height: 490px;
    

}
.dl2
{
    margin-top: 25px;
    margin-left: 20px;
    font-size: 25px;
}
.dl3
{
    margin-top: 15px;
    margin-left: 20px;
}
.dl4
{
    margin-top: 15px;
    margin-left: 20px;
     font-size: 25px;
}
.dl4 input
{
    margin-left: 25px;
}
.dl5
{
    font-size: 20px;
    margin-top: 15px;
    margin-left: 20px; 
}
.dl6
{
    text-transform: capitalize;
    font-size: 25px;
    margin-top: 15px;
    margin-left: 20px;  
}
.size
{
   margin-left: 25px;
}
.dl7
{
    margin-left: 25px;
    display: flex;
}
.dl8
{
    padding: 5px;
    background-color: gainsboro;
    font-size: 25px;
    margin-top: 5px;
    cursor: pointer;

    margin-left: 5px;
    &:active
    {
     border: 1px solid #eaab49;
     cursor: pointer;
    }
}
.dl9
{
    font-size: 25px;
    margin-top: 15px;
    margin-left: 20px;
}
.dl10
{
    margin-top: 10px;
    width: 100%;
    height : 50px;
    display: flex;
    justify-content: space-around;
    cursor: pointer;
    font-size: 25px;
    margin-bottom: 5px;
}
.dl11 input
{
    width: 225px;
    height: 50px;
    background-color: #eaab49;
    display: flex;
    justify-content: center;
    align-items: center;
    color: white;
    border-radius: 6px;
    transition: 0.9s;
    font-size: 25px;
    cursor: pointer;
    &:hover
    {
        background-color: black;
    }
}

.dl12
{
    width: 45%;
    height: 50px;
    background-color: black;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 12px;
    transition: 0.9s;
    &:hover
    {
        background-color: #eaab49;
    }
}
.dl12 a
{
    color: white;
    text-decoration: none;
}
.quantity {
    margin-top: 5px;
    margin-left: 25px;
    width: fit-content;
  display: flex;
  border: 2px solid black;
  border-radius: 4px;
  overflow: hidden;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.quantity button {
  color: black;
  border: none;
  cursor: pointer;
  font-size: 20px;
  width: 30px;
  height: auto;
  text-align: center;
  transition: background-color 0.2s;
}

.quantity button:hover {
  background-color: #2980b9;
}

.input-box {
  width: 40px;
  text-align: center;
  border: none;
  padding: 8px 10px;
  font-size: 16px;
  outline: none;
}

/* Hide the number input spin buttons */
.input-box::-webkit-inner-spin-button,
.input-box::-webkit-outer-spin-button {
  -webkit-appearance: none;
  margin: 0;
}

.input-box[type="number"] {
  -moz-appearance: textfield;
}
.mainbox
{
    margin-top: 15px;
    margin-left: auto ;
    width: 80%;
    height: auto;
    padding: 20px;
    background-color: gainsboro;
    text-align: center;
}
.box1
{
    display: flex;
    align-items: center;
    justify-content: center     ;

}
.logo
{
 display: flex;
 justify-content: center;
 align-items: center; 
    width: 50px;
    height: 50px;
    background-color: white;
    border-radius: 50px;
}
.logo i
{
    font-size: 25px;
    color: #eaab49;
}
.logo1
{
    margin-top: 10.5px;
}
    </style>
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
    <div class="container1">
          <div class="b1">
          <i class="fa-solid fa-headphones pohan"></i>
          <div class="d1">(+91 ) 987654321</div>
          </div>
          <div class="b2">
            <img src="img/logo_4fb2fd33-71bc-449e-ba9f-517aafe2b723.webp" alt="">
          </div>
          <div class="b3">
            <div class="c1"><i class="fa-regular fa-user"></i></div>
            <div class="c1"><a href="card.php"><i class="fa-regular fa-heart"></a></i></div>
            <div class="c1"><i class="fa-solid fa-bag-shopping"></i></div>
          </div>
    </div>
    <hr>
    <div class="container2">
      <div class="home_menu">
        <div class="m1"><a href="index.php">home</a></div>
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
    <?php
            while($q = mysqli_fetch_array($show))
            {
                $do = '₹';
                ?>
                  <hr class="hr_1">
    <div class="container3">
    <div class="section1">
        <div class="cl1"><img src="upload/<?php echo $q['img'] ?>" alt=""></div>
    </div>
    <div class="section1">
        <div class="dl2"><?php echo $q['name']; ?></div>
        <hr style="margin-left: 20px;">
        <div class="dl3"><div><i class="fa-solid fa-star" style="color: #FFD43B;"></i><i class="fa-solid fa-star" style="color: #FFD43B;"></i><i class="fa-solid fa-star" style="color: #FFD43B;"></i><i class="fa-solid fa-star" style="color: #FFD43B;"></i><i class="fa-solid fa-star" style="color: #FFD43B;"></i></div>
        </div >
        <div class="dl4">Availability :     <input type="radio" name="" id="">   Low stock: 10 left</div>
        <div class="dl4"><?php echo $do.$q['price']; ?></div>
        <div class="dl5">
         Lorem ipsum dolor sit amet consectetur adipisicing elit. Maxime hic aut a ullam voluptatem assumenda alias eligendi, quis aliquid fuga nesciunt fugiat nemo distinctio quos veritatis repellat eveniet dolorem aspernatur.
        </div>
        <div class="dl6">size:<span class="size">5kg</span></div>
        <div class="dl7">
            <div class="dl8">5kg</div>
            <div class="dl8">10kg</div>
            <div class="dl8">15kg</div>

        </div>

        <div class="dl9">quantity : <span class="qun"></span></div>
          <!-- counter start -->
          <div class="quantity">
  <button class="minus" id="minus" aria-label="Decrease">&minus;</button>
  <input type="number" id="price" class="input-box" value="1" min="1" max="50">
  <button class="plus" id="plus" aria-label="Increase">&plus;</button>
</div><!-- Price $<span id="price">500</span>
    <input type="button" value="-" id="minus" />
    <input type="text" id="qty" value="1" style="text-align: center;"/>
<input type="button" value="+" id="plus" /> -->
           <!-- counter end -->
        
           <form action="" method="post">
        <div class="dl10">
            <!-- <input type="file" name="img" value"> -->
             <input type="hidden" name="session" value="<?php echo $usreall['id']; ?>">
            <input type="hidden" name="id" value="<?php echo $coll['p_id'];?>">
            <input type="hidden" name="name" value="<?php echo $coll['name'];?>">
            <input type="hidden" name="price" value=" <?php echo $coll['price'];?>">
            <input type="hidden" value="1" name="qun">
            <input type="hidden" name="orginal" value=" <?php echo $coll['price'];?>">
            
            

            <div class="dl11"><input type="submit" name="card_sub" value="add to card"></div>
            </form>
            <div class="dl12"><a href="buy.php?show=">buy it now</a></div>
        </div>
        <hr>
    </div>
     <div class="section1">
        <div class="mainbox">
        <div class="box1">
           <div class="logo"><i class="fa-solid fa-truck"></i></div>
        </div>
        <div class="logo1">DELIVERY INFO</div>
        <div class="logo2">From then, delivery is generally within 2-10 days, depending on your location.</div>
     </div>
     <div class="mainbox">
        <div class="box1">
           <div class="logo"><i class="fa-solid fa-dollar-sign"></i></div>
        </div>
        <div class="logo1">30 DAYS RETURNS</div>
        <div class="logo2">Not the right fit? No worries. We'll arrange pick up and a full refund within 7 days including the delivery fee.</div>
     </div>
     <div class="mainbox">
        <div class="box1">
           <div class="logo"><i class="fa-solid fa-id-card-clip"></i></div>
        </div>
        <div class="logo1">10 YEAR WARRANTY</div>
        <div class="logo2">Quality comes first and our products are designed to last.</div>
     </div>
     </div>
    </div>
    
    
                <?php
            }
    ?>
    <script>
    function isNumber(n) {
      return !isNaN(parseFloat(n)) && isFinite(n);
    }

    $("#plus").on("click", function() {
      var defaultValue = parseInt($("#price").val());
      var addedValue = 1; // Increment by 1
      if(isNumber(addedValue) && defaultValue + addedValue <= 50) {
          $("#price").val(defaultValue + addedValue);
      }
    });

    $("#minus").on("click", function() {
      var defaultValue = parseInt($("#price").val());
      var subtractedValue = 1; // Decrement by 1
      if(isNumber(subtractedValue) && defaultValue - subtractedValue >= 1) {
          $("#price").val(defaultValue - subtractedValue);
      }
    });
</script>
</body>
</html>