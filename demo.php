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
  <style>
    *
{
    margin: 0%;
    padding: 0%;
    box-sizing: border-box;
}
body
{
    background-color: rgba(255,244,234,255)
}
.container
{
    width: 100%;
    display: flex;
}
.left
{
    width: 20%;
    padding: 20px;
    margin-top: 20px;
    margin-left: 20px;
}
.menu
{
    width: 90%;
    height: 550px;
    background-color: white;
    border-radius: 24px;
    border: 1px solid black;
    padding: 5px;
    overflow: hidden;
    overflow-y: scroll;
}
.menu::-webkit-scrollbar
{
    display: none;
}
.a1
{
    
    margin: 50px auto 15px auto;
    width: 120px;
    height: 100px;
    background-image: url(img/leaf.png);
    background-size: cover;
}
.a2
{
    text-align: center;
}
.a2 a
{
    text-decoration: none;
    color: black;
}
.a3
{
    margin: 15px auto 15px auto;
    width: fit-content;
    
    color: rgb(0, 0, 0);
    text-transform: capitalize;
    padding: 10px;
    
}
.a3 a
{
    color: rgb(0, 0, 0);
    text-decoration: none;
    font-size: 30px;
    padding: 5px;
    border-bottom: 1px solid black;
    &:hover
    {
        background-color: rgba(255,244,234,255);
        color: black;
        cursor: pointer;
        border-radius: 12px;
        border-bottom: none;
        border-top: none;
    }
}
.right
{
    width: 80%;
    margin-top: 20px;
}
.container1
{
    width: 80%;
    height: 500px;
    background-color: white;
    margin: 50px auto 15px auto;
    border-radius: 12px;
    border: 1px solid black;
    padding: 5px;
}
.row1
{
    display: flex;
    justify-content: space-around
}
.b1
{
    width: 300px;
    height: 150px;
    margin-top: 50px;
    border: 1px solid black;
    font-size: 30px;
    padding: 50px 50px;
    text-transform: capitalize;
    background-color: rgba(255,244,234,255);
    background-size: cover;
    background-position: bottom;
    border: 5px solid gainsboro;
    border-radius: 12px;
    
}
.b1 a
{
    text-decoration: none;
    color: black;
}
  </style>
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
        <div class="a3"><a href="">contect page</a></div>
        <div class="a3"><a href="">blog page</a></div>

    </div>
    </div>
    <div class="right">
<div class="container1">
<div class="row1">
  <div class="b1"><a href="slider.php">slider page</a></div>
  <div class="b1"><a href="catagory.php">catagory page</a></div>
  </div>
  <div class="row1">  <div class="b1"><a href="poster.php">add poster</a></div>
  <div class="b1"><a href="">show subscriber</a></div>
  </div>

</div>
    </div>
  </div>
</body>
</html>