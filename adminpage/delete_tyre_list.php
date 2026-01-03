<?php
include('connect.php');
header('Content-Type: application/json');

if (!isset($_POST['tyre_id'])) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid request'
    ]);
    exit;
}

$tyre_id = intval($_POST['tyre_id']);

$stmt = mysqli_prepare($con, "DELETE FROM tyredetails WHERE tyre_id = ?");
mysqli_stmt_bind_param($stmt, "i", $tyre_id);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode([
        'status' => 'success',
        'message' => 'Tyre Details deleted successfully'
    ]);
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Delete failed'
    ]);
}

