<?php

session_start();
session_destroy();

header("Location: gateway.php");
exit();

?>