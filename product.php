<?php
include('db.php');
session_start();

if(!$_SESSION['new'])
{
    header("location:admine_login.php");
}
$sql = "select * from type";
$get = mysqli_query($db,$sql);

$cat = "select *  from category";
$catout = mysqli_query($db,$cat);

if(isset($_POST['sub']))
{
  $a = $_FILES['img']['name'];
  move_uploaded_file($_FILES["img"]["tmp_name"],"upload/".$a);
  $b = $_POST['name'];
  $c = $_POST['price'];
  $d = $_POST['type'];
  $e = $_POST['country'];
  $f = $_POST['qun'];
  $g = $_POST['name'];
  $h = $_REQUEST['c_id'];
    
  mysqli_query($db,$sql);
  echo '<script>alert("data submited sucessfully")</script>';
}
$pro = "select * from product";
$out = mysqli_query($db,$pro);
if(isset($_REQUEST['del']))
{
  $id = $_REQUEST['del'];
  $del = "delete from product where  p_id = '$id '";
  mysqli_query($db,$del);
  header("location:product.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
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

    margin: 50px auto;
    width: 80%;
    height: 550px;
    background-color: #ffff;
    border-radius: 12px;
    border: #0c0d0d 1px solid;
    padding: 5px;
    overflow-y: scroll;
}
.container1::-webkit-scrollbar
{
  display: none;
}
.a1
{
    text-align: center;
    text-transform: capitalize;
    font-size: 35px;
}
.b1
{
  display: flex;
  justify-content: space-evenly;
  margin-top: 50px;
  font-size: 25.0px;
}
.d5
{
  margin-top: 10px;
  width: 250px;
  border-top: none;
  border-right: none;
  border-left: none;
}
.d9
{
  text-transform: capitalize;
}
.last
{
  margin-top: 100px;
  width: 100%;
  text-align: center;


}
.sub
{
  width: 120px;
  height: 50px;
  border-radius: 12px;
  background-color: #eaab49;
  color: white;
  font-size: 25px;
  &:hover
  {
    background-color: transparent;
    color: #eaab49;
    border: 1px #eaab49 solid;
    cursor:  pointer;
  }
}
table
{
  margin-top: 30px;
  width: 100%;
  border-collapse: collapse;
  text-align: center;
}
  </style>
</head>
<body>
<a href="demo.php"><button class="button-78" role="button">< back</button></a>
<div class="container1">
    <div class="a1">add product </div>
    <hr>
    <form action="" method="post" enctype="multipart/form-data">
        <div class="b1">
          <div class="c1">
            <div class="d1">enter product image</div>
            <div class="d5"><input type="file" name="img"></div>
          </div>
          <div class="c2">
            <div class="d3">enter a product name</div>
            <div class="d4"><input type="text" placeholder="enter a name" class="d5" name="name"></div>
          </div>
          <div class="c3">
            <div class="d6">enter a product price</div>
            <div class="d7"><input type="text" placeholder="enter a name" class="d5" name="price"></div>
          </div>
        </div>
        <div class="b1">
          <div class="c1">
            <div class="d1">select product type</div>
            <select name="type" id="select">
                <option value="" selected>select product type</option>
                <?php
                while($w = mysqli_fetch_array($get))
                {
                  ?>
                   <option value="<?php echo $w['type']; ?>"><?php  echo $w['type']; ?></option>
                  <?php
                }
                ?>
            </select>
          </div>
          <div class="c2">
            <div class="d3">select product available country</div>
            <div class="d9">
              <input type="checkbox" name="country" value="india">india
              <input type="checkbox" name="country" value="usa">usa
              <input type="checkbox" name="country" value="london">london
              <input type="checkbox" name="country" value="japan">japan
              
          </div>
          </div>
          <div class="c2">
            <div class="d3">select product  quntity</div>
            <div class="d9">
              <input type="radio" value="2kg"  name="qun">2kg
              <input type="radio" value="4kg"  name="qun">4kg
              <input type="radio" value="8kg"  name="qun">8kg
              <input type="radio" value="10kg" name="qun">10kg
              
          </div>
          </div>
        </div>

        <div class="b1">
          <div class="c1">
            <div class="d1">select product catagory</div>
            <select name="c_id" id="select">
                <option value="" selected>select product catagory</option>
                <?php
                while($j = mysqli_fetch_array($catout))
                {
                  ?>
                   <option value="<?php echo $j['c_id']; ?>"><?php  echo $j['name']; ?></option>
                  <?php
                }
                ?>
            </select>
          </div>
        </div>
          <div class="last">
           <input type="submit" name="sub" class="sub">
           </div>
    </form>
</div>
<div class="container1">
<div class="a1">see products</div>
<hr>
<table border="1px">
  <tr>
    <th>img</th>
    <th>name</th>
    <th>price</th>
    <th>type</th>
    <th>country</th>
    <th>quntity</th>
    <th>catagory</th>
    <th>delete</th>
  </tr>
  <?php 
   while($q = mysqli_fetch_array($out))
   {
    ?>
    <tr>
      <td><img src="upload/<?php echo $q['img']; ?>" style="width: 250px;";" alt=""></td>
      <td><?php echo $q['name']; ?></td>
      <td><?php echo $q['price']; ?></td>
      <td><?php echo $q['type']; ?></td>
      <td><?php echo $q['country']; ?></td>
      <td><?php echo $q['qun']; ?></td>
      <td><?php echo $q['cat'];?></td>
      <td><a href="product.php?del=<?php echo $q['p_id']; ?>">delete</a></td>
    </tr>
    <?php
   }
  ?>
</table>
</div>
</body>
</html>