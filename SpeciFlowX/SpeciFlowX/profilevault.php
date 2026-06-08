<?php

include 'sessionkeeper.php';
include 'nexusdb.php';

$user = $_SESSION['user'];

$result = mysqli_query(
$conn,
"SELECT * FROM users_registry
WHERE username='$user'"
);

$row = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html>
<head>

<title>User Profile</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h3>👤 User Profile</h3>

</div>

<div class="card-body">

<h4><?php echo $row['username']; ?></h4>

<p>Email:
<?php echo $row['email']; ?>
</p>

<p>Role:
Laboratory Operator
</p>

<hr>

<a href="controlhub.php"
class="btn btn-primary">

Dashboard

</a>

</div>

</div>

</div>

</body>
</html>