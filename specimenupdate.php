<?php

include 'sessionkeeper.php';
include 'nexusdb.php';
include 'activitylogger.php';

$id = $_GET['id'];

$result = mysqli_query(
$conn,
"SELECT * FROM specimen_registry
WHERE specimen_id='$id'"
);

$row = mysqli_fetch_assoc($result);

if(isset($_POST['update']))
    
{

    $patient_name = $_POST['patient_name'];
    $patient_age = $_POST['patient_age'];
    $department = $_POST['department'];
    $sample_type = $_POST['sample_type'];
    $sample_status = $_POST['sample_status'];

    mysqli_query(
$conn,

"UPDATE specimen_registry

SET

patient_name='$patient_name',
patient_age='$patient_age',
department='$department',
sample_type='$sample_type',
sample_status='$sample_status'

WHERE specimen_id='$id'"
);

logActivity(
$conn,
$_SESSION['user'],
"Updated specimen ID: ".$id
);

header("Location: sampleledger.php");
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Sample</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card shadow">

<div class="card-header bg-warning">

<h3>✏ Edit Sample</h3>

</div>

<div class="card-body">

<form method="POST">

<label>Patient Name</label>

<input
type="text"
name="patient_name"
class="form-control mb-3"
value="<?php echo $row['patient_name']; ?>">

<label>Patient Age</label>

<input
type="number"
name="patient_age"
class="form-control mb-3"
value="<?php echo $row['patient_age']; ?>">

<label>Department</label>

<input
type="text"
name="department"
class="form-control mb-3"
value="<?php echo $row['department']; ?>">

<label>Sample Type</label>

<input
type="text"
name="sample_type"
class="form-control mb-3"
value="<?php echo $row['sample_type']; ?>">

<label>Status</label>

<select
name="sample_status"
class="form-select mb-3">

<option>Collected</option>
<option>Received</option>
<option>Processing</option>
<option>Quality Check</option>
<option>Verified</option>
<option>Completed</option>
<option>Rejected</option>

</select>

<button
type="submit"
name="update"
class="btn btn-warning">

Update Sample

</button>

<a
href="sampleledger.php"
class="btn btn-secondary">

Back

</a>

</form>

</div>

</div>

</div>

</body>
</html>