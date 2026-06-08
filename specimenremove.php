<?php

include 'sessionkeeper.php';
include 'nexusdb.php';

if(isset($_GET['id']))
{
    $id = $_GET['id'];

    mysqli_query(
    $conn,
    "DELETE FROM specimen_registry
    WHERE specimen_id='$id'"
    );
}

header("Location: sampleledger.php");
exit();

?>