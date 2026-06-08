<?php

function logActivity($conn,$user,$action)
{

mysqli_query(
$conn,

"INSERT INTO activity_log
(username,action_details)

VALUES

('$user','$action')"

);

}

?>