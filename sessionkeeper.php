<?php

session_start();

if(!isset($_SESSION['user']))
{
    header("Location: gateway.php");
    exit();
}

?>