<?php
  // include('db.php');
  // $id = $_SESSION['fix'];
  // $sql = "select * from card where card_id = '$id'";
  // $get = mysqli_query($db,$sql);
  // $count = mysqli_num_rows($get);
  // echo $count;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="navbar.css">
    <link rel="stylesheet" href="css/all.min.css">
</head>
<body>
<div class="navbar2">
          <div class="section1">
          <i class="fa-solid fa-headphones call_icon"></i>
          <div class="num">
          (+99) 7041969697</div>
          </div>
          <div class="section2">
            <img src="img/logo_4fb2fd33-71bc-449e-ba9f-517aafe2b723.webp" alt="">
          </div>
          <div class="section3">
            <div class="toggle" onclick="showsidebar()"><i class="fa-solid fa-bars"></i></div>
            <div class="search_icon"><i class="fa-solid fa-magnifying-glass"></i></div>
            <div class="usre"> <a href=""><i class="fa-regular fa-user"></a></i></div>
            <div class="heart"><a href="card.php"><i class="fa-regular fa-heart"><sup class="sup">1</sup></a></i></div>
            <div class="shop_icon"><a href="buy.php"><i class="fa-solid fa-bag-shopping"></a></i></div>
          </div>
    </div>
    <hr class="hr_2">
    <div class="navbar3">
      <div class="home_menu">
        <div class="menus"><a href="index.php">home</a></div>
        <div class="menus"><a href="shopall.php">shop</a></div>
        <div class="menus">collection</div>
        <div class="menus">page</div>
        <div class="menus">blog </div>
        <div class="menus">buy vegist</div>
      </div>
      <div class="search_menu">
        <input type="search" placeholder="search our store"><i class="fa-solid fa-magnifying-glass glass"></i>
      </div>
</div>
    </div>
    <hr class="hr_1">
    <div class="navbar4">
    <div class="close" onclick="hidebar()"><i class="fa-solid fa-xmark"></i></div>
    <ul>
        <li>home</li>
        <li>shop</li>
        <li>collection</li>
        <li>about us</li>
        <li>contect us</li>
        <li>policy</li>
      </ul>
    </div>
    <script>
      function showsidebar()
      {
        const navbar4 = document.querySelector('.navbar4')
        navbar4.style.display = "flex";
        const slider = document.querySelector('.slideshow-container');
        slider.classList.add('blurred-slider');
      }
      function hidebar()
      {
        const navbar4 = document.querySelector('.navbar4')
        navbar4.style.display = "none";
        const slider = document.querySelector('.slideshow-container');
        slider.classList.remove('blurred-slider'); // Remove the blur effect
        
      }
    </script>
</body>
</html>