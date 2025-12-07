<?php
 include('db.php');
 if(isset($_POST['sub']))
 {
        $a = $_POST['fname'];
        $b = $_POST['lname'];
        $c = $_POST['email'];
        $d = $_POST['pass'];
        $ok = "select * from account where email = '$c'";
        $chk = mysqli_query($db,$ok);
        if(mysqli_num_rows($chk))
        {
            echo '<script>alert("email id already exist")</script>';
        }
        else
        {
        $sql = "insert into account(fname,lname,email,pass) values('$a','$b','$c','$d')";
        mysqli_query($db,$sql);
        header("location:singin.php");
        }  
    }
 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>singup page</title>
    <style>
        *
        {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        .container1
        {
            width: 50%;
            padding: 5px;
            margin: 100px auto;
            display: flex;
        }
        .left
        {
            width: 50%;
            padding: 5px 5PX 20px 5px;
            border: 1px black solid;
        }
        .a1
        {
            margin-top: 20px;
            margin-left: 20px ;
            font-size: 35px;
        }
        .a2
        {
            margin-top: 20px;
            margin-left: 20px ;
            font-size: 20px;
        }
        .a3
        {
            margin-top: 20px;
            margin-left: 20px ;
            font-size: 20px;
            text-transform: capitalize;
        }
        .siinput
        {
            margin-top: 10px;
            margin-left: 20px ;
            width: 275.0px;
            height: 30.5px;
            padding: 5px;
        }
        .a5
        {
            width: 90%;
            margin: 20px auto; 

        }
        .a5 input
        {
            width: 100%;
            padding: 10px;
            background-color: #eaab49;
            color: white;
            font-size: 20px;
            border: #eaab49;
            border-radius: 12px;
            &:hover
            {
                border: 1px solid #eaab49;
                background-color: transparent;
                color: #eaab49;
                cursor: pointer;
            }
        }
        .right
        {
            width: 50%;
            border: 1px black solid;
            text-align: center;

        }
        .b1
        {
            margin-top: 200px;
        }
        .b2 
        {
            width: 90%;
            margin: 20px auto;
            border: #eaab49 1px solid;
            padding: 10px;
            transition: 1.5s;
            &:hover
            {
                background-color:rgba(254, 157, 0, 0.4);
                cursor: pointer;
            }
        }
        .b2 a
        {
            text-transform: capitalize;
            text-decoration: none;
            color: #eaab49;
            font-size: 20px;
            
        }
    </style>
</head>
<body>
    <div class="container1">
        <div class="left">
            <div class="a1">Create Account</div>
            <div class="a2">Please register below account detail</div>
            <form action="" method="post">
            <div class="a3">first name</div>
            <input type="text" class="siinput" name="fname" required placeholder="first name">
            <div class="a3">last name</div>
            <input type="text" class="siinput" name="lname" required placeholder="last name">
            <div class="a3">email </div>
            <input type="text" class="siinput" name="email" required placeholder="email">
            <div class="a3">password </div>
            <input type="text" class="siinput" name="pass" required placeholder="password">
            <div class="a5"><input type="submit" name="sub"></div>
            </form>
        </div>
        <div class="right">
            <div class="b1">Already an account holder?</div>
            <div class="b2"><a href="singin.php">log in </a></div>
            <div class="b3">* Terms & conditions. </div>
            <div class="b4">Your privacy and security are important to us. For more information on how we use your data read our</div>
            privacy policy
        </div>
    </div>
</body>
</html>