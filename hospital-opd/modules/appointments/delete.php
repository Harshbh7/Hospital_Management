<?php
require_once '../../config/db.php';

/**
 * AJAX Delete Handler for Appointments
 */
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id'])) {
    $id = (int)$_POST['id'];

    if ($id > 0) {
        $sql = "DELETE FROM appointments WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            echo json_encode([
                'status' => 'success',
                'message' => 'Appointment cancelled and removed.'
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Database error: Could not cancel appointment.'
            ]);
        }
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Invalid ID provided.'
        ]);
    }
    exit();
}
?>
