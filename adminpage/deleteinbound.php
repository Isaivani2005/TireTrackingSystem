<?php
include('connect.php');
header('Content-Type: application/json');

if (!isset($_POST['inbound_id'])) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid request'
    ]);
    exit;
}

$inbound_id = intval($_POST['inbound_id']);

$stmt = mysqli_prepare($con, "DELETE FROM inboundorder WHERE inbound_id = ?");
mysqli_stmt_bind_param($stmt, "i", $inbound_id);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode([
        'status' => 'success',
        'message' => 'Dealer deleted successfully'
    ]);
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Delete failed'
    ]);
}
