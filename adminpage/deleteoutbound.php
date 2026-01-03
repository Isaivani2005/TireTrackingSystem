
<?php
include('connect.php');
header('Content-Type: application/json');

if (!isset($_POST['outbound_id'])) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid request'
    ]);
    exit;
}

$outbound_id = intval($_POST['outbound_id']);

$stmt = mysqli_prepare($con, "DELETE FROM outboundorder WHERE outbound_id = ?");
mysqli_stmt_bind_param($stmt, "i", $outbound_id);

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
