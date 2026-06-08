<?php

include 'sessionkeeper.php';
include 'nexusdb.php';
include 'activitylogger.php';

if(isset($_POST['save']))
{
    $name = htmlspecialchars($_POST['patient_name']);
    $age = $_POST['patient_age'];
    $gender = $_POST['patient_gender'];
    $department = $_POST['department'];
    $type = $_POST['sample_type'];
    $date = $_POST['collection_date'];
    $status = $_POST['sample_status'];

    $sql = "INSERT INTO specimen_registry
    (
        patient_name,
        patient_age,
        patient_gender,
        department,
        sample_type,
        collection_date,
        sample_status
    )
    VALUES
    (
        '$name',
        '$age',
        '$gender',
        '$department',
        '$type',
        '$date',
        '$status'
    )";

    mysqli_query($conn, $sql);

    logActivity(
        $conn,
        $_SESSION['user'],
        "Added specimen: ".$name
    );

    echo "<div class='alert alert-success text-center'>
    Sample Added Successfully
    </div>";
}

?>
<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

    <div class="card shadow-lg border-0">

        <div class="card-header bg-primary text-white">
            <h3>🧪 Add Laboratory Sample</h3>
        </div>

        <div class="card-body">

            <form method="POST">

                Patient Name
                <input type="text" name="patient_name" class="form-control mb-3" required>

                Patient Age
                <input type="number" name="patient_age" class="form-control mb-3" required>

                Gender
                <select name="patient_gender" class="form-select mb-3">
                    <option>Male</option>
                    <option>Female</option>
                </select>

                <label>Department</label>

<select name="department" class="form-select mb-3">

    <option>Hematology</option>
    <option>Clinical Chemistry</option>
    <option>Microbiology</option>
    <option>Histopathology</option>
    <option>Molecular Diagnostics</option>

</select>

                Sample Type
                <select name="sample_type" class="form-select mb-3">
                    <option>Blood</option>
                    <option>Urine</option>
                    <option>Serum</option>
                    <option>Plasma</option>
                    <option>Swab</option>
                </select>

                Collection Date
                <input type="date" name="collection_date" class="form-control mb-3" required>

                Status
                <select name="sample_status" class="form-select mb-3">
                   <option>Collected</option>
<option>Received</option>
<option>Processing</option>
<option>Quality Check</option>
<option>Verified</option>
<option>Completed</option>
<option>Rejected</option>
                </select>

                
                <button type="submit" name="save" class="btn btn-primary">
    Save Sample
</button>

<div class="mt-4">

    <a href="controlhub.php" class="btn btn-success">
        Dashboard
    </a>

    <a href="sampleledger.php" class="btn btn-secondary">
        View Samples
    </a>

</div>
            </form>

        </div>

    </div>

</div>

</body>


</html>