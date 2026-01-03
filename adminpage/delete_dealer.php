<?php
include('connect.php');
header('Content-Type: application/json');

if (!isset($_POST['dealer_id'])) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid request'
    ]);
    exit;
}

$dealer_id = intval($_POST['dealer_id']);

$stmt = mysqli_prepare($con, "DELETE FROM dealers WHERE dealer_id = ?");
mysqli_stmt_bind_param($stmt, "i", $dealer_id);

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
