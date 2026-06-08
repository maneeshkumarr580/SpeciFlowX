<?php

include 'sessionkeeper.php';
include 'nexusdb.php';

$result = mysqli_query(
$conn,
"SELECT * FROM specimen_registry
ORDER BY specimen_id DESC"
);

?>

<!DOCTYPE html>
<html>
<head>

<title>Sample Records</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h3>📋 Sample Records</h3>

</div>

<div class="card-body">

<a href="specimenforge.php"
class="btn btn-success mb-3">

➕ Add Sample

</a>

<table class="table table-hover table-bordered">

<thead class="table-dark">

<tr>

<th>ID</th>
<th>Patient</th>
<th>Age</th>
<th>Department</th>
<th>Type</th>
<th>Status</th>
<th>Action</th>

</tr>

</thead>

<tbody>

<?php

while($row=mysqli_fetch_assoc($result))
{

?>

<tr>

<td><?php echo $row['specimen_id']; ?></td>

<td><?php echo $row['patient_name']; ?></td>

<td><?php echo $row['patient_age']; ?></td>

<td><?php echo $row['department']; ?></td>

<td><?php echo $row['sample_type']; ?></td>

<td>

<?php

$status = $row['sample_status'];

if($status=="Completed")
{
echo "<span class='badge bg-success'>Completed</span>";
}
elseif($status=="Rejected")
{
echo "<span class='badge bg-danger'>Rejected</span>";
}
elseif($status=="Processing")
{
echo "<span class='badge bg-warning text-dark'>Processing</span>";
}
else
{
echo "<span class='badge bg-primary'>$status</span>";
}

?>

</td>

<td>

<a
href="specimenupdate.php?id=<?php echo $row['specimen_id']; ?>"
class="btn btn-warning btn-sm">

Edit

</a>

<a

href="specimenremove.php?id=<?php echo $row['specimen_id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Are you sure you want to delete this sample?');">

Delete


</a>

</td>

</tr>

<?php

}

?>

</tbody>

</table>

<a href="controlhub.php"
class="btn btn-secondary">

Dashboard

</a>

</div>

</div>

</div>

</body>
</html>