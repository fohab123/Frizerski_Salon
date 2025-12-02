<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['message' => 'Niste prijavljeni.']);
    exit;
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'] ?? 'user';

require_once 'db.php';

$appointment_id = intval($_POST['appointment_id'] ?? 0);
$reason = trim($_POST['reason'] ?? '');

if ($appointment_id <= 0 || empty($reason)) {
    echo json_encode(['message' => 'Neispravni podaci.']);
    exit;
}


if ($role === 'admin') {
    $stmt = $conn->prepare("SELECT appointment_time, status FROM appointments WHERE id = ?");
    $stmt->bind_param("i", $appointment_id);
} else {
    $stmt = $conn->prepare("SELECT appointment_time, status FROM appointments WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $appointment_id, $user_id);
}

if (!$stmt) {
    echo json_encode(['message' => 'Greška u upitu: ' . $conn->error]);
    exit;
}

$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    echo json_encode(['message' => 'Termin nije pronađen ili ne pripada korisniku.']);
    exit;
}

$appointment = $res->fetch_assoc();


if ($appointment['status'] !== 'scheduled') {
    echo json_encode(['message' => 'Termin nije u statusu koji može biti otkazan.']);
    exit;
}


$appointmentTimestamp = strtotime($appointment['appointment_time']);
$now = time();

if (($appointmentTimestamp - $now) <= 3600) {
    echo json_encode(['message' => 'Termin se ne može otkazati manje od sat vremena pre termina.']);
    exit;
}


$nowDate = date('Y-m-d H:i:s');
$update = $conn->prepare("UPDATE appointments SET status = 'canceled', cancellation_reason = ?, canceled_at = ? WHERE id = ?");
if (!$update) {
    echo json_encode(['message' => 'Greška u update upitu: ' . $conn->error]);
    exit;
}
$update->bind_param("ssi", $reason, $nowDate, $appointment_id);


require_once 'log_helper.php';

if ($update->execute()) {
    $message = ucfirst($role) . " je otkazao termin sa ID-jem $appointment_id. Razlog: $reason";
    logAudit($conn, $user_id, $role, 'CANCEL_APPOINTMENT', 'appointment', $appointment_id, $message);

    echo json_encode(['message' => 'Termin je uspešno otkazan.']);
} else {
    echo json_encode(['message' => 'Greška prilikom otkazivanja termina.']);
}
