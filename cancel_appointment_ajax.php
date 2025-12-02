<?php
session_start();
include 'db.php';
require_once 'log_helper.php'; 

require 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

header('Content-Type: application/json');

if (!isset($_SESSION['salon_id'])) {
    echo json_encode(['message' => 'Niste prijavljeni.']);
    exit;
}

$appointment_id = intval($_POST['appointment_id'] ?? 0);
$reason = trim($_POST['reason'] ?? '');
$salon_id = $_SESSION['salon_id'];


$stmt = $conn->prepare("
    SELECT a.*, u.email 
    FROM appointments a 
    LEFT JOIN users u ON a.user_id = u.id 
    WHERE a.id = ? AND a.salon_id = ?
");
$stmt->bind_param("ii", $appointment_id, $salon_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['message' => 'Termin nije pronađen.']);
    exit;
}

$appointment = $result->fetch_assoc();


$update = $conn->prepare("UPDATE appointments SET status = 'canceled', cancellation_reason = ? WHERE id = ?");
$update->bind_param("si", $reason, $appointment_id);
$update->execute();

if ($update->affected_rows > 0) {
    $message = "Owner je otkazao termin ID $appointment_id. Razlog: $reason";
    logAudit($conn, $salon_id, 'owner', 'CANCEL_APPOINTMENT', 'appointment', $appointment_id, $message);
} else {
    echo json_encode(['message' => 'Greška pri otkazivanju termina.']);
    exit;
}


if (!empty($appointment['email'])) {
    $email = $appointment['email'];
    $appointment_time = $appointment['appointment_time'];

    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'sandbox.smtp.mailtrap.io';
        $mail->SMTPAuth = true;
        $mail->Username = 'a91628b4276308';
        $mail->Password = '7990ab4141729d';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 2525;

        $mail->setFrom('no-reply@tvojdomen.com', 'Vaš Frizerski Salon');
        $mail->addAddress($email);
        $mail->isHTML(true);
        $mail->Subject = 'Vaš termin je otkazan';

        $formattedTime = date("d.m.Y H:i", strtotime($appointment_time));
        $mail->Body = "
            <p>Poštovani,</p>
            <p>Vaš termin zakazan za <strong>$formattedTime</strong> je otkazan iz sledećeg razloga:</p>
            <blockquote>$reason</blockquote>
            <p>Hvala na razumevanju.</p>
            <p><em>Vaš Frizerski Salon</em></p>
        ";

        $mail->send();
        echo json_encode(['message' => 'Termin je otkazan i korisnik je obavešten.']);
    } catch (Exception $e) {
        echo json_encode(['message' => 'Termin je otkazan, ali slanje mejla nije uspelo: ' . $mail->ErrorInfo]);
    }
} else {
    echo json_encode(['message' => 'Termin je otkazan, ali korisnik nema email adresu.']);
}
