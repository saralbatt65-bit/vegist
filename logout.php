<?php
session_start();
session_destroy();
if($_SESSION['fix'])
{
    header("location:singin.php");
}
?>