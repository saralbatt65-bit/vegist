<?php 
include('db.php');
session_start();

if(!$_SESSION['new'])
{
    header("location:admine_login.php");
}
if(isset($_POST['sub']))
{
  $a = $_FILES['img']['name'];
  move_uploaded_file($_FILES["img"]["tmp_name"], "upload/" . $a);
  $b = $_POST['head'];
  $c = $_POST['decs'];
  $sql = "insert into slider (img,head,decs) values('$a','$b','$c')";
  mysqli_query($db,$sql);
  
}
$table = "select * from slider";
$get = mysqli_query($db,$table);
if(isset($_REQUEST['del']))
{
  $id = $_REQUEST['del'];
  $del = "delete from slider where id = '$id'";
  mysqli_query($db,$del);
  header("location:slider.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>slider page</title>
  <style>
    *
    {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    body
    {
          background-color: rgba(255,244,234,255);
    }

/* CSS */
.button-78 {
  align-items: center;
  appearance: none;
  background-clip: padding-box;
  background-color: initial;
  background-image: none;
  border-style: none;
  box-sizing: border-box;
  color: #fff;
  cursor: pointer;
  display: inline-block;
  flex-direction: row;
  flex-shrink: 0;
  font-family: Eina01,sans-serif;
  font-size: 16px;
  font-weight: 800;
  justify-content: center;
  line-height: 24px;
  margin-top: 25px;
  margin-left: 20px;
  min-height: 25px;
  outline: none;
  overflow: visible;
  padding: 19px 20px;
  pointer-events: auto;
  position: relative;
  text-align: center;
  text-decoration: none;
  text-transform: none;
  user-select: none;
  -webkit-user-select: none;
  touch-action: manipulation;
  vertical-align: middle;
  width: auto;
  word-break: keep-all;
  z-index: 0;
}
.button-78 a
{
  color: white;
  text-decoration: none;
}
@media (min-width: 768px) {
  .button-78 {
    padding: 19px 32px;
  }
}

.button-78:before,
.button-78:after {
  border-radius: 80px;
}

.button-78:before {
  background-image: linear-gradient(92.83deg, #ff7426 0, #f93a13 100%);
  content: "";
  display: block;
  height: 100%;
  left: 0;
  overflow: hidden;
  position: absolute;
  top: 0;
  width: 100%;
  z-index: -2;
}

.button-78:after {
  background-color: initial;
  background-image: linear-gradient(#541a0f 0, #0c0d0d 100%);
  bottom: 4px;
  content: "";
  display: block;
  left: 4px;
  overflow: hidden;
  position: absolute;
  right: 4px;
  top: 4px;
  transition: all 100ms ease-out;
  z-index: -1;
}

.button-78:hover:not(:disabled):before {
  background: linear-gradient(92.83deg, rgb(255, 116, 38) 0%, rgb(249, 58, 19) 100%);
}

.button-78:hover:not(:disabled):after {
  bottom: 0;
  left: 0;
  right: 0;
  top: 0;
  transition-timing-function: ease-in;
  opacity: 0;
}

.button-78:active:not(:disabled) {
  color: #ccc;
}

.button-78:active:not(:disabled):before {
  background-image: linear-gradient(0deg, rgba(0, 0, 0, .2), rgba(0, 0, 0, .2)), linear-gradient(92.83deg, #ff7426 0, #f93a13 100%);
}

.button-78:active:not(:disabled):after {
  background-image: linear-gradient(#541a0f 0, #0c0d0d 100%);
  bottom: 4px;
  left: 4px;
  right: 4px;
  top: 4px;
}

.button-78:disabled {
  cursor: default;
  opacity: .24;
}
.container1
{
  width: 100%;
  display: flex;
}
.left
{
  width: 50%;
  height: 500px;
  background-color: white;
  margin-top: 50px;
  margin-left: 3.5%;
  
  border-radius: 12px;

}
.a1
{
  margin-top: 30px;
  text-align: center;
  text-transform: capitalize;
  font-size: 40px;
}
.a2
{
  margin-top: 50px;
  margin-left: 50px;
  text-transform: capitalize;
  font-size: 25px;
}
.a3
{
  margin-top: 10px;
  margin-left: 50px;
  text-transform: capitalize;
  font-size: 25px;
}
.b1
{
  margin-left: 20px;
}
.b3
{
  width: 300px;
  height: 50px;
  border-top: none;
  border-left:none;
  border-right:none ;
  font-size: 20px;
}
.b3::placeholder
{
  border-top: none;
  border-left:none;
  border-right:none ; 
}
.right
{
  width: 40%;
  height: 500px;
  background-color: white;
  margin-top: 50px;
  margin-left: 3.5%;
  border-radius: 12px;
  overflow: hidden;
  overflow-y: scroll;
}
.right::-webkit-scrollbar
{
    display: none;
}
.a4
{
  margin-top: 30px;
  text-align: center;
}
.a4 input
{
  width: 100px;
  height: 25px;
  padding: 3px;
  background-color: #ff7426;
  color: white;
  border-radius: 12px;
  &:hover
  {
   background-color: #fff;
   color: #ff7426;
   cursor: pointer; 
  }
}
.table_data
{
  padding: 20px ;
}
.table_data table
{
  margin-top: 5px;
  border-collapse: collapse;
  width: 100%;
  text-align: center;
}
.table_data table tr
{
  height: 40px;
}
  </style>
</head>
<body>
<a href="demo.php"><button class="button-78" role="button">< back</button></a>
<div class="container1">
  <div class="left">
    <div class="a1">add slider</div>
    <hr>
    <form action="" method="post" enctype="multipart/form-data" >  <div class="a2">enter a slider image <input type="file" name="img" class="b1"></div> 
    <div class="a2">enter a slider headline</div> 
    <div class="a3"><input type="text" class="b3" name="head" placeholder="enter a headline"></div>
    <div class="a2">enter a slider description</div> 
    <div class="a3"><input type="text" class="b3" name="decs" placeholder="enter a description" require></div>
  <div class="a4"><input type="submit" name="sub"></div>
  </form>

    
  </div>
  <div class="right">
  <div class="a1">show slider</div>
  <hr>
  <div class="table_data"> 
   <table border="1px">
    <tr>
      <th>image</th>
      <th>head line</th>
      <th>description</th>
      <th>delete</th>
    </tr>
    <?php  
     while($q = mysqli_fetch_array($get))
     {
      ?>
        <tr>
          <td><img src="upload/<?php echo $q['img']; ?>" alt="" style="width: 100px;"></td>
          <td><?php echo $q['head']; ?></td>
          <td><?php echo $q['decs']; ?></td>
          <td><a href="slider.php?del=<?php echo $q['id']; ?>">delete</a></td>
        </tr>
      <?php
     }
    ?>
  </table>
  </div>
  </div>
</div>
</body>
</html>