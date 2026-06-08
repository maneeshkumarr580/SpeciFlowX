
<?php

include 'sessionkeeper.php';
include 'nexusdb.php';

$totalSamples = mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM specimen_registry")
);

$completedSamples = mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM specimen_registry WHERE sample_status='Completed'")
);

$processingSamples = mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM specimen_registry WHERE sample_status='Processing'")
);

$rejectedSamples = mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM specimen_registry WHERE sample_status='Rejected'")
);

?>

<!DOCTYPE html>
<html>
<head>

<title>SpeciFlowX Reports</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#f4f6f9;
}

.card{
border:none;
border-radius:15px;
}

.metric{
font-size:32px;
font-weight:bold;
}

</style>

</head>

<body>

<div class="container mt-5">

<h2 class="mb-4">📈 Laboratory Reports Dashboard</h2>

<div class="row">

<div class="col-md-3">
<div class="card bg-primary text-white shadow p-3">
<h5>Total Samples</h5>
<div class="metric">
<?php echo $totalSamples; ?>
</div>
</div>
</div>

<div class="col-md-3">
<div class="card bg-success text-white shadow p-3">
<h5>Completed</h5>
<div class="metric">
<?php echo $completedSamples; ?>
</div>
</div>
</div>

<div class="col-md-3">
<div class="card bg-warning text-dark shadow p-3">
<h5>Processing</h5>
<div class="metric">
<?php echo $processingSamples; ?>
</div>
</div>
</div>

<div class="col-md-3">
<div class="card bg-danger text-white shadow p-3">
<h5>Rejected</h5>
<div class="metric">
<?php echo $rejectedSamples; ?>
</div>
</div>
</div>

</div>

<div class="card shadow mt-4">

<div class="card-header bg-dark text-white">
Recent Samples
</div>

<div class="card-body">

<table class="table table-bordered table-hover">

<tr>
<th>ID</th>
<th>Patient</th>
<th>Department</th>
<th>Status</th>
</tr>

<?php

$result = mysqli_query(
$conn,
"SELECT * FROM specimen_registry ORDER BY specimen_id DESC LIMIT 10"
);

while($row = mysqli_fetch_assoc($result))
{
?>

<tr>

<td><?php echo $row['specimen_id']; ?></td>

<td><?php echo $row['patient_name']; ?></td>

<td><?php echo $row['department']; ?></td>

<td><?php echo $row['sample_status']; ?></td>

</tr>

<?php
}
?>

</table>

</div>

</div>
<a href="exportvault.php" class="btn btn-success mt-4">
📥 Export Excel Report
</a>

<a href="controlhub.php" class="btn btn-primary mt-4">
⬅ Back to Dashboard
</a>

</div>

</body>
</html>
```
