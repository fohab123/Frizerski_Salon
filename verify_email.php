<?php
require_once 'db.php';

if (!isset($_GET['token'])) {
    http_response_code(404);
    echo "Not Found";
    exit;
}

$token = $_GET['token'];


$stmt = $conn->prepare("SELECT email FROM email_verifications WHERE token = ?");
$stmt->bind_param("s", $token);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    http_response_code(404);
    echo "Nevažeći ili istekli verifikacioni link.";
    exit;
}

$row = $result->fetch_assoc();
$email = $row['email'];


$updateStmt = $conn->prepare("UPDATE users SET is_verified = 1 WHERE email = ?");
$updateStmt->bind_param("s", $email);
$updateStmt->execute();


$deleteStmt = $conn->prepare("DELETE FROM email_verifications WHERE token = ?");
$deleteStmt->bind_param("s", $token);
$deleteStmt->execute();

$conn->close();


header("Location: verification_success.php");
exit;
