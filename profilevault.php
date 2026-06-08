<?php

include 'sessionkeeper.php';
include 'nexusdb.php';

$totalUsers = mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM users_registry")
);

$totalSamples = mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM specimen_registry")
);

?>

<!DOCTYPE html>
<html>
<head>

<title>Profile</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#f4f6f9;
}

.profile-card{
max-width:700px;
margin:auto;
margin-top:50px;
border-radius:15px;
}

</style>

</head>

<body>

<div class="container">

<div class="card shadow profile-card">

<div class="card-header bg-dark text-white">

<h3>👤 User Profile</h3>

</div>

<div class="card-body">

<h4>
Welcome,
<?php echo $_SESSION['user']; ?>
</h4>

<hr>

<p>
<strong>Project:</strong>
SpeciFlowX Laboratory Sample Tracking System
</p>

<p>
<strong>Total Registered Users:</strong>
<?php echo $totalUsers; ?>
</p>

<p>
<strong>Total Samples:</strong>
<?php echo $totalSamples; ?>
</p>

<p>
<strong>Role:</strong>
Laboratory Data Manager
</p>

<hr>

<a href="controlhub.php" class="btn btn-primary">
🏠 Dashboard
</a>

<a href="sampleledger.php" class="btn btn-success">
📋 Samples
</a>

<a href="reportvault.php" class="btn btn-info">
📈 Reports
</a>

<a href="logoutgate.php" class="btn btn-danger">
🚪 Logout
</a>

</div>

</div>

</div>

</body>
</html>