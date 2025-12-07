    <?php
include('db.php');
$sql = "select * from category";
$get = mysqli_query($db,$sql);

$pro = "select * from product";
$out = mysqli_query($db,$pro);



if(isset($_REQUEST['show']))
{
    
    $id = $_REQUEST['show'];
    $cat = "select * from product where c_id = '$id'";
    $show = mysqli_query($db,$cat); 
}
// if(isset($_POST['sub']))
// {
//     $max = $_POST['max'];
//     $min = $_POST['min'];
//     $pri = "select * from  product where $max between $min ";
//     $show = mysqli_query($db,$pri);
// }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/all.css">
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
    margin: 50px auto;
    width: 95%;
    padding: 5px;

    justify-content: space-between;
    display: flex;
}
.left
{
    width: 25%;
    padding: 5px;
    border: 1px solid black;

}
.box1
{
    width: 100%;
    height: 300px;
    padding: 10px;
    overflow-y: scroll;
    text-transform: capitalize;
}
.e1
{
   font-size: 25px;
}
.e2
{
    margin-top: 20px;
  display: flex;
  justify-content: space-between;
}
.f1 input[type="checkbox"]
 {
    margin-right: 5.0px;
     width: 20px;
     height: 20px;
    }
.f1 
{
    font-size: 25px;
}
.f1 a
{
    text-decoration: none;
    color: black;
}
.f2
{
    
    font-size: 25px;
}
.box2
{
    margin-top: 20px;
    width: 100%;
    padding: 10px;
    text-transform: capitalize; 
    padding: 5px;
}
.g1
{
   font-size: 25px;
   margin-top: 20px;
}
.container4
{
    width: 100%;
    padding: 5px;   
}
.l1
{
    margin-top: 25px;
    font-size: 25px;
}
.l2
{
    margin-top: 10px;
    display: flex;
    justify-content: space-between;
    font-size: 20px;
}
.fe
{
    width: 100%;
    display: flex;
    margin-top: 10px;
    margin-bottom: 20px;
    
}
.fe1
{
    font-size: 20px;
}
.fe2{
    margin-left: 160.0px;
    font-size: 20px;
   
}
.l4
{
   
    font-size: 20px;
    text-transform: capitalize;
    display: flex;
    justify-content: space-between;
}
.l5
{
    width: 40%;
    height: 40px;
    border: 1px solid black;
    display: flex;
    align-items: center;
}
.l6
{
  margin-left: 20px;
}
.l7 input
{
    margin-left: 60px;
    width: 40px;
    height: 25px;
    border: none;
    text-align: center;
}
.right
{
    width: 70%;
    height: 500px;
    border: 1px solid black;
    overflow: hidden ;
    overflow-y: scroll;
}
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
    width: 25%;
    padding: 5px;
    border: 1px solid black;
}
.proimg
{
   width: 100%;
   height: 200px;
   background-size: cover;
   background-position: center;
  
}
.proname a
{
    margin-top: 10px;
    font-size: 28px;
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
  <div class="container3">
    <div class="left">
        <div class="box1">
        <div class="e1">Categories</div>
        <?php 
         while($q = mysqli_fetch_array($get))
         {
            $count = $q['c_id'];
            $numb = "select * from product where c_id = '$count'";
            $store = mysqli_query($db,$numb);
            $ok = mysqli_num_rows($store);
            ?>  
            <div class="e2">
            <div class="f1">
            <a href="shopcat.php?show=<?php echo $q['c_id'];?>"><?php echo $q['name']; ?></a>
        </div>
            <div class="f2"><?php echo "(".$ok.")"; ?></div>
        </div>
            <?php
         }
        ?>

        
        </div>
        <hr class="hr_1">
        <div class="box2">
            <div class="g1">filter</div>
            <div class="g2">
            <?php
            $co = mysqli_num_rows($out);
            echo $co."products";
            ?>
            </div>
        </div>
        <hr class="hr_1">
        <div class="container4">
          <form action="shopallpr.php" method="post">
            <div class="l1">Price</div>
            <div class="l2">
                <div class="l3">The highest price is ₹67,00</div>
                <div class="l4">rest</div>
            </div>
            <div class="fe">
                <div class="fe1">from</div>
                <div class="fe2">to</div>
            </div>
            <div class="l4">
                <div class="l5">
                    <div class="l6">₹</div>
                    <div class="l7"><input type="text" value="0" name="min"></div>

                </div>
                <div>-</div>
                <div class="l5">
                    <div class="l6">₹</div>
                    <div class="l7"><input type="text" value="0" name="max"></div>
                    
                </div>
                <input type="submit" name="sub">
            </div>
        </form>
        </div>

    </div>
    <div class="right">
    <div class="container5">
    <?php
        $do = "₹";
          $count = 0;
           while($r = mysqli_fetch_array($out))
           {
            ?>
                  
                  <div class="product">
                  <div class="proimg" style="background-image: url(upload/<?php echo $r['img'];  ?>);"></div>
                  <div class="proname"><a href="product_del.php?show=<?php echo $r['p_id']; ?>"><?php echo $r['name']; ?></a></div>
                  <div class="proprice"><?php echo $do.$r['price'];?></div>
                  <div><i class="fa-solid fa-star" style="color: #FFD43B;"></i><i class="fa-solid fa-star" style="color: #FFD43B;"></i><i class="fa-solid fa-star" style="color: #FFD43B;"></i><i class="fa-solid fa-star" style="color: #FFD43B;"></i><i class="fa-solid fa-star" style="color: #FFD43B;"></i></div>
                </div >
            <?php
            $count++;
            if($count % 3 ==0)
            {
              echo '</div><div class="container5">';
            }
           }
    ?>

    </div>
  </div>
    </div>
  </div>
  <?php include('footer.php'); ?>

</body>
</html> 