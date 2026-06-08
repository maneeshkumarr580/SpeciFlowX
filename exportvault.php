<?php

include 'nexusdb.php';

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="SpeciFlowX_Report.csv"');

$output = fopen("php://output", "w");

fputcsv($output, array(
    'ID',
    'Patient Name',
    'Department',
    'Sample Type',
    'Status'
));

$result = mysqli_query(
    $conn,
    "SELECT * FROM specimen_registry"
);

while($row = mysqli_fetch_assoc($result))
{
    fputcsv($output, array(
        $row['specimen_id'],
        $row['patient_name'],
        $row['department'],
        $row['sample_type'],
        $row['sample_status']
    ));
}

fclose($output);
exit();

?>