<?php
require_once 'db.php';
require_once 'log_helper.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    session_start();

    $appointmentId = $_POST['appointment_id'];
    $action = $_POST['action'];

    if ($action == 'done') {
        $status = 'completed';
    } elseif ($action == 'cancel') {
        $status = 'canceled';
    }

    $sql = "UPDATE appointments SET status = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $status, $appointmentId);

    if ($stmt->execute()) {

        $user_id = $_SESSION['user_id'] ?? null;

        if ($user_id) {
            $action_type = ($action === 'done') ? 'COMPLETE_APPOINTMENT' : 'CANCEL_APPOINTMENT';
            $message = "Status termina sa ID-jem $appointmentId je postavljen na '$status'.";
            logAudit($conn, $user_id, $role, $action_type, 'appointment', $appointmentId, $message);
        }

        echo "Status termina je ažuriran!";
        header("Location: dashboard.php");
        exit;
    } else {
        echo "Greška pri ažuriranju statusa termina!";
    }

    $stmt->close();
    $conn->close();
}
