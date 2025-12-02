<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    require_once 'db.php';

    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $phone = $_POST['phone'];
    $role = 'user';


    $sql = "INSERT INTO users (email, password, first_name, last_name, phone, role, is_verified) VALUES (?, ?, ?, ?, ?, ?, 0)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssss", $email, $password, $first_name, $last_name, $phone, $role);

    if ($stmt->execute()) {


        $token = bin2hex(random_bytes(32));
        $created_at = date("Y-m-d H:i:s");

        $stmtToken = $conn->prepare("INSERT INTO email_verifications (email, token, created_at) VALUES (?, ?, ?)");
        $stmtToken->bind_param("sss", $email, $token, $created_at);
        $stmtToken->execute();
        $stmtToken->close();

        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https" : "http";
        $host = $_SERVER['HTTP_HOST'];
        $verifyLink = "$protocol://$host/verify_email.php?token=$token";

        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host = 'sandbox.smtp.mailtrap.io';
            $mail->SMTPAuth = true;
            $mail->Username = '9a77154956fccb';
            $mail->Password = 'bcf7dd0dbb1348';
            $mail->Port = 2525;
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;

            $mail->setFrom('no-reply@tvojdomen.com', 'Frizerski Salon');
            $mail->addAddress($email);

            $mail->isHTML(true);
            $mail->Subject = 'Aktivirajte svoj nalog';
            $mail->Body = "Hvala na registraciji! Kliknite na link da aktivirate nalog: <a href='$verifyLink'>$verifyLink</a>";

            $mail->send();


            header("Location: login.php?registered=1");
            exit();
        } catch (Exception $e) {
            $error = "Greška pri slanju verifikacionog emaila: {$mail->ErrorInfo}";
        }
    } else {
        if ($conn->errno == 1062) {
            $error = "Korisnik sa ovom email adresom već postoji.";
        } else {
            $error = "Greška: " . $conn->error;
        }
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Register</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="styles.css" />
</head>

<body>

    <?php include_once 'navbar.php'; ?>

    <div class="container mt-5">
        <h2>Register</h2>

        <?php if ($error): ?>
            <div class="alert alert-danger" role="alert">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="register.php">
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" class="form-control" id="email" name="email" required />
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" class="form-control" id="password" name="password" required />
            </div>
            <div class="form-group">
                <label for="first_name">First Name:</label>
                <input type="text" class="form-control" id="first_name" name="first_name" required />
            </div>
            <div class="form-group">
                <label for="last_name">Last Name:</label>
                <input type="text" class="form-control" id="last_name" name="last_name" required />
            </div>
            <div class="form-group">
                <label for="phone">Phone:</label>
                <input type="text" class="form-control" id="phone" name="phone" />
            </div>
            <button type="submit" class="btn btn-primary">Register</button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>