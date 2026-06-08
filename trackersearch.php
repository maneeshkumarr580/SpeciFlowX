<?php

include 'sessionkeeper.php';
include 'nexusdb.php';

$result = null;

if(isset($_GET['search']))
{
    $keyword = $_GET['keyword'];

    $result = mysqli_query(
        $conn,
        "SELECT * FROM specimen_registry
         WHERE patient_name LIKE '%$keyword%'"
    );
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Search Samples</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card shadow">

<div class="card-header bg-dark text-white">

<h3>🔍 Search Samples</h3>

</div>

<div class="card-body">

<form method="GET">

<div class="input-group">

<input
type="text"
name="keyword"
class="form-control"
placeholder="Enter Patient Name">

<button
type="submit"
name="search"
class="btn btn-primary">

Search

</button>

</div>

</form>

<br>

<?php

if($result)
{

?>

<table class="table table-bordered">

<tr>

<th>ID</th>
<th>Patient</th>
<th>Department</th>
<th>Type</th>
<th>Status</th>

</tr>

<?php

while($row=mysqli_fetch_assoc($result))
{

?>

<tr>

<td><?php echo $row['specimen_id']; ?></td>
<td><?php echo $row['patient_name']; ?></td>
<td><?php echo $row['department']; ?></td>
<td><?php echo $row['sample_type']; ?></td>
<td><?php echo $row['sample_status']; ?></td>

</tr>

<?php

}

?>

</table>

<?php

}

?>

<a href="controlhub.php"
class="btn btn-success">

Dashboard

</a>

</div>

</div>

</div>

</body>
</html>