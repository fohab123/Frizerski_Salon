<?php
require_once 'db.php';
include 'navbar.php';

if (isset($_GET['token'])) {
    $token = $_GET['token'];

    $stmt = $conn->prepare("SELECT * FROM password_resets WHERE token = ?");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $reset = $result->fetch_assoc();

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $password = $_POST['password'];
            $confirm_password = $_POST['confirm_password'];

            if ($password !== $confirm_password) {
                $error = "Lozinke se ne poklapaju!";
            } else {
                $newPassword = password_hash($password, PASSWORD_DEFAULT);
                $email = $reset['email'];


                $stmt = $conn->prepare("UPDATE users SET password = ? WHERE email = ?");
                $stmt->bind_param("ss", $newPassword, $email);
                $stmt->execute();


                $stmt = $conn->prepare("DELETE FROM password_resets WHERE token = ?");
                $stmt->bind_param("s", $token);
                $stmt->execute();

                $success = "Lozinka je uspešno promenjena!";
            }
        }
    } else {
        $invalidToken = true;
    }
} else {
    $noToken = true;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Resetovanje lozinke</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="styles.css">
</head>

<body>

    <div class="container mt-5">
        <h2>Resetovanje lozinke</h2>

        <?php if (isset($success)): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
        <?php elseif (isset($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php elseif (isset($invalidToken)): ?>
            <div class="alert alert-danger">Nevažeći ili istekao token.</div>
        <?php elseif (isset($noToken)): ?>
            <div class="alert alert-danger">Token nije prosleđen.</div>
        <?php endif; ?>

        <?php if (!isset($success) && isset($token) && !isset($invalidToken)): ?>
            <form method="POST">
                <div class="form-group">
                    <label for="password">Nova lozinka:</label>
                    <input type="password" name="password" id="password" required class="form-control">
                </div>
                <div class="form-group">
                    <label for="confirm_password">Potvrdi lozinku:</label>
                    <input type="password" name="confirm_password" id="confirm_password" required class="form-control">
                </div>
                <button type="submit" class="btn btn-primary mt-2">Promeni lozinku</button>
            </form>
        <?php endif; ?>
    </div>

</body>

</html>