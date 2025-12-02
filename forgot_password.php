<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';
require_once 'db.php';
require_once 'log_helper.php';
include 'navbar.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];


    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $token = bin2hex(random_bytes(32));
        $created_at = date("Y-m-d H:i:s");

        $stmt = $conn->prepare("INSERT INTO password_resets (email, token, created_at) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $email, $token, $created_at);
        $stmt->execute();

        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https" : "http";
        $host = $_SERVER['HTTP_HOST'];
        $resetLink = "$protocol://$host/reset_password.php?token=$token";

        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'sandbox.smtp.mailtrap.io';
            $mail->SMTPAuth = true;
            $mail->Username = '9a77154956fccb';
            $mail->Password = 'bcf7dd0dbb1348';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 2525;

            $mail->setFrom('no-reply@tvojdomen.com', 'Frizerski Salon');
            $mail->addAddress($email);
            $mail->isHTML(true);
            $mail->Subject = 'Resetovanje lozinke';
            $mail->Body = "Kliknite na link za promenu lozinke: <a href='$resetLink'>$resetLink</a>";

            $mail->send();
            $message = "Link za reset lozinke je poslat na email.";

            $userStmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
            $userStmt->bind_param("s", $email);
            $userStmt->execute();
            $userResult = $userStmt->get_result();

            if ($userResult->num_rows === 1) {
                $user = $userResult->fetch_assoc();
                $user_id = $user['id'];
                logAudit($conn, $user_id, 'guest', 'FORGOT_PASSWORD_REQUEST', 'user', $user_id, "Korisnik je zatražio reset lozinke.");
            }
        } catch (Exception $e) {
            $error = "Greška prilikom slanja emaila: {$mail->ErrorInfo}";
        }
    } else {
        $error = "Email nije pronađen u bazi.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Zaboravljena lozinka</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="styles.css">
</head>

<body>

    <div class="container mt-5">
        <h2>Zaboravljena lozinka</h2>

        <?php if (isset($message)): ?>
            <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label for="email">Unesite vaš email:</label>
                <input type="email" name="email" id="email" required class="form-control" value="<?= isset($email) ? htmlspecialchars($email) : '' ?>">
            </div>
            <button type="submit" class="btn btn-primary mt-2">Pošalji link za reset</button>
        </form>
    </div>

</body>

</html>