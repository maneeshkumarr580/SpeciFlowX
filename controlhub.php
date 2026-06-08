<?php

include 'sessionkeeper.php';
include 'nexusdb.php';

$received = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM specimen_registry WHERE sample_status='Received'")
);

$processing = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM specimen_registry WHERE sample_status='Processing'")
);

$quality = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM specimen_registry WHERE sample_status='Quality Check'")
);

$verified = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM specimen_registry WHERE sample_status='Verified'")
);

$completed = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM specimen_registry WHERE sample_status='Completed'")
);

$rejected = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM specimen_registry WHERE sample_status='Rejected'")
);

$total = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM specimen_registry")
);

?>

<!DOCTYPE html>
<html>
<head>

<title>SpeciFlowX Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

body{
    background:#F4F8FB;
    font-family:'Segoe UI',sans-serif;
}

.sidebar{
    height:100vh;
    background:#003B73;
    color:white;
    padding:20px;
    position:fixed;
    width:250px;
}

.sidebar h3{
    margin-bottom:30px;
}

.sidebar a{
    display:block;
    color:white;
    text-decoration:none;
    padding:12px;
    margin-bottom:10px;
    border-radius:8px;
}

.sidebar a:hover{
    background:rgba(255,255,255,0.2);
}

.content{
    margin-left:270px;
    padding:30px;
}

.card-box{
    border:none;
    border-radius:15px;
    box-shadow:0 4px 12px rgba(0,0,0,0.1);
}

.chart-box{
    background:white;
    padding:20px;
    border-radius:15px;
    box-shadow:0 4px 12px rgba(0,0,0,0.1);
}

.table-box{
    background:white;
    padding:20px;
    border-radius:15px;
    box-shadow:0 4px 12px rgba(0,0,0,0.1);
}

.dark-mode{
    background:#121212 !important;
        color:white !important;
}

.dark-mode .content{
    background:#121212;
}

.dark-mode .chart-box,
.dark-mode .table-box{
    background:#1e1e1e;
    color:white;
}

.dark-mode table{
    color:white;
}

.dark-mode .card{
    box-shadow:0 0 15px rgba(255,255,255,0.1);
}

</style>

</head>

<body>

<div class="sidebar">

<h3>🧪 SpeciFlowX</h3>

Welcome,
<strong>
<?php echo $_SESSION['user']; ?>
</strong>

<br>

<small>
Role: <?php echo $_SESSION['role'] ?? 'Unknown'; ?>
</small>

<hr>

<a href="controlhub.php">📊 Dashboard</a>
<a href="specimenforge.php">➕ Add Sample</a>
<a href="sampleledger.php">📋 View Samples</a>
<a href="trackersearch.php">🔍 Search</a>
<a href="reportvault.php">📈 Reports</a>
<a href="profilevault.php">👤 Profile</a>
<a href="logoutgate.php">🚪 Logout</a>

</div>

<div class="content">

<div class="d-flex justify-content-between align-items-center mb-4">

<h2>Laboratory Analytics Dashboard</h2>

<button
id="themeToggle"
class="btn btn-dark">
🌙 Dark Mode
</button>

</div>

<div class="row">

<div class="col-md-3">

<div class="card card-box bg-primary text-white">
<div class="card-body text-center">

<h5>Total Samples</h5>

<h2><?php echo $total; ?></h2>

</div>
</div>

</div>

<div class="col-md-3">

<div class="card card-box bg-warning text-dark">
<div class="card-body text-center">

<h5>Processing</h5>

<h2><?php echo $processing; ?></h2>

</div>
</div>

</div>

<div class="col-md-3">

<div class="card card-box bg-success text-white">
<div class="card-body text-center">

<h5>Completed</h5>

<h2><?php echo $completed; ?></h2>

</div>
</div>

</div>
<div class="col-md-3">

<div class="card card-box bg-danger text-white">
<div class="card-body text-center">

<h5>Rejected</h5>

<h2><?php echo $rejected; ?></h2>

</div>
</div>

</div>

</div>

<div class="row mt-4">

<div class="col-md-6">

<div class="chart-box">

<h5>Sample Status Distribution</h5>

<div style="width:300px;height:300px;margin:auto;">
<canvas id="statusChart"></canvas>
</div>

</div>

</div>

<div class="col-md-6">

<div class="chart-box">

<h5>Sample Statistics</h5>

<canvas id="barChart"></canvas>

</div>

</div>

</div>

<div class="row mt-4">

<div class="col-md-12">

<div class="chart-box">

<h5>Quick Actions</h5>

<div class="d-grid gap-2">

<a href="specimenforge.php"
class="btn btn-primary">
➕ Add New Sample
</a>

<a href="sampleledger.php"
class="btn btn-success">
📋 View Records
</a>

<a href="reportvault.php"
class="btn btn-info">
📈 View Reports
</a>

</div>

</div>

</div>

</div>

<div class="table-box mt-4">

<h4>📜 Recent Activities</h4>

<table class="table table-striped">

<thead>

<tr>
<th>User</th>
<th>Activity</th>
<th>Time</th>
</tr>

</thead>

<tbody>

<?php

$activities = mysqli_query(
$conn,
"SELECT * FROM activity_log
ORDER BY id DESC
LIMIT 5"
);

while($activity=mysqli_fetch_assoc($activities))
{

?>

<tr>

<td><?php echo $activity['username']; ?></td>

<td><?php echo $activity['action_details']; ?></td>

<td><?php echo $activity['activity_time']; ?></td>

</tr>

<?php
}

?>
</tbody>

</table>

</div>

<div class="table-box mt-4">

<h4>📋 Recent Samples</h4>

<table class="table table-striped">

<thead>

<tr>
<th>ID</th>
<th>Patient</th>
<th>Department</th>
<th>Type</th>
<th>Status</th>
</tr>

</thead>

<tbody>

<?php

$recent = mysqli_query(
$conn,
"SELECT * FROM specimen_registry
ORDER BY specimen_id DESC
LIMIT 5"
);

while($row=mysqli_fetch_assoc($recent))
{
?>

<tr>

<td><?php echo $row['specimen_id']; ?></td>

<td><?php echo $row['patient_name']; ?></td>

<td><?php echo $row['department']; ?></td>

<td><?php echo $row['sample_type']; ?></td>

<td>

<?php

if($row['sample_status']=="Completed")
{
echo "<span class='badge bg-success'>Completed</span>";
}
elseif($row['sample_status']=="Rejected")
{
echo "<span class='badge bg-danger'>Rejected</span>";
}
else
{
echo "<span class='badge bg-warning text-dark'>".$row['sample_status']."</span>";
}

?>

</td>

</tr>

<?php
}
?>

</tbody>

</table>

</div>

</div>

<script>

new Chart(document.getElementById('statusChart'), {

type: 'doughnut',

data: {

labels: [
'Received',
'Processing',
'Quality Check',
'Verified',
'Completed',
'Rejected'
],

datasets: [{

data: [
<?php echo $received; ?>,
<?php echo $processing; ?>,
<?php echo $quality; ?>,
<?php echo $verified; ?>,
<?php echo $completed; ?>,
<?php echo $rejected; ?>
],

backgroundColor: [
'#6c757d',
'#005EB8',
'#f39c12',
'#20c997',
'#198754',
'#dc3545'
]

}]

},

options: {
responsive: true,
cutout: '70%'
}

});

new Chart(document.getElementById('barChart'), {

type: 'bar',

data: {

labels: [
'Processing',
'Completed',
'Rejected'
],

datasets: [{

label: 'Samples',

data: [
<?php echo $processing; ?>,
<?php echo $completed; ?>,
<?php echo $rejected; ?>
]

}]

},

options: {
responsive: true
}

});

const toggleBtn = document.getElementById("themeToggle");

toggleBtn.addEventListener("click", function(){

document.body.classList.toggle("dark-mode");

if(document.body.classList.contains("dark-mode"))
{
toggleBtn.innerHTML = "☀️ Light Mode";
localStorage.setItem("theme","dark");
}
else
{
toggleBtn.innerHTML = "🌙 Dark Mode";
localStorage.setItem("theme","light");
}

});

if(localStorage.getItem("theme")=="dark")
{
document.body.classList.add("dark-mode");
toggleBtn.innerHTML = "☀️ Light Mode";
}

</script>

</body>

</html>