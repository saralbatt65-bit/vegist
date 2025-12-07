<?php 
include('db.php');
session_start();

if(!$_SESSION['new'])
{
    header("location:admine_login.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="admin.css">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0&icon_names=home" />
  <title>Document</title>
</head>
<body>
  
  <div class="container">
    <div class="left">
      <div class="menu">
        <div class="a1"></div>
        <div class="a2"><a href="admin.php">VEGIST</a></div>
        <div class="a3"><a href="demo.php">home page</a></div>
        <div class="a3"><a href="product.php">product page</a></div>
        <div class="a3"><a href="type.php">add type</a></div>
        <div class="a3"><a href="ad_oder.php">oder page</a></div>
        <div class="a3"><a href="">contect page</a></div> 
        <div class="a3"><a href="">blog page</a></div>
        
        </div>
    </div>
    <div class="right">
      <div class="navbar">
        <div class="c1">vegist admine penal</div>
      </div>
      <div class="container1">
<div class="row1">
  <div class="b1"><a href="">chang password</a></div>
  <div class="b1"><a href="logout.php">logout </a></div>
  </div>
  <div class="row1">
  <div class="b1"><a href="clint.php">client account</a></div>
  <div class="b1"><a href="admin_logout.php">visitor </a></div>
  </div>
</div>

    </div>
  </div>
  
</body>
</html>