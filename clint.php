<?php
 include('db.php');
 session_start();
 $sql = "select * from account ";
 $get = mysqli_query($db,$sql);

if(!$_SESSION['new'])
{
    header("location:admine_login.php");
}
 if(isset($_REQUEST['act']))
 {
    $id = $_REQUEST['act'];
    $dec = "update  account set  status = 'active' where id = '$id'  ";
    mysqli_query($db,$dec);
    header("location:clint.php");
 }
 if(isset($_REQUEST['del']))
 {
      
    $ace = "update  account set  status = 'deactive'  where id = '$id' ";
    mysqli_query($db,$ace);
    header("location:clint.php");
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
    height: 500px;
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
table
{
  margin-top: 30px;
  width: 100%;
  border-collapse: collapse;
  text-align: center;
}
.a1
{
    text-align: center;
    text-transform: capitalize;
    font-size: 35px;
}
</style>
</head>
<body>
<a href="admin.php"><button class="button-78" role="button">< back</button></a>
<div class="container1">
<div class="a1">see products</div>
<hr>
<table border="1px">
  <tr>
    <th>fname</th>
    <th>lname</th>
    <th>email</th>
    <th>password</th>
    <th>status</th>
  </tr>
  <?php
  while($q = mysqli_fetch_array($get))
  {
    ?>  
    <tr>
        <td><?php echo $q['fname']; ?></td>
        <td><?php echo $q['lname'];?></td>
        <td><?php echo $q['email']; ?></td>
        <td><?php echo $q['pass']; ?></td>
        <td>
         <?php if($q['status'] == '') 
         {
            ?>
            <a href="clint.php?act=<?php echo $q['id'] ?>">active</a>
            <a href="clint.php?del=<?php echo $q['id'] ?>">deactive</a>
            <?php
         }
         else if($q['status'] == 'active')
         {
          ?>
          <a href="clint.php?del=<?php echo $q['id']; ?>">deactive</a>
          
          <?php
         }
         else if($q['status'] == 'deactive')
         {
            ?>
            <a href="clint.php?act=<?php echo $q['id']; ?>">active</a>
            <?php
         }
         ?>
        </td>
    </tr>
    <?php
  }
  ?>
</table>
</div>
</body>
</html>