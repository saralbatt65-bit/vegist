<?php
session_start();
session_destroy();
if($_SESSION['new'])
{
    header("location:admine_login.php");
}
?>