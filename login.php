<?php
session_start();


if (isset($_SESSION['user_id'])) {
    header("Location: my_reservations.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    include 'db.php';


    $email = $_POST['email'];
    $password = $_POST['password'];


    $sql = "SELECT * FROM users WHERE email = ? LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        

        if (!$user['is_verified']) {
            $error = "Morate potvrditi svoj email pre prijave. Proverite svoj inbox.";
        } 

        else if (password_verify($password, $user['password'])) {

            if ($user['role'] === 'owner' && isset($user['can_login']) && $user['can_login'] == 0) {
                $error = "Vaš nalog trenutno nije odobren za prijavu. Kontaktirajte administratora.";
            } else {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['user'] = $user;


                if ($user['role'] === 'owner') {
                    $ownerId = $user['id'];
                    $salonQuery = "SELECT id FROM salons WHERE owner_id = $ownerId LIMIT 1";
                    $salonResult = $conn->query($salonQuery);

                    if ($salonResult && $salonResult->num_rows > 0) {
                        $salon = $salonResult->fetch_assoc();
                        $_SESSION['salon_id'] = $salon['id'];
                    } else {
                        $_SESSION['salon_id'] = null;
                    }
                }

                header("Location: my_reservations.php");
                exit;
            }
        } else {
            $error = "Pogrešna lozinka.";
        }
    } else {
        $error = "Korisnik sa tim emailom ne postoji!";
    }
    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <?php include_once 'navbar.php'; ?>

    <?php if (isset($_GET['verified']) && $_GET['verified'] == 1): ?>
        <div class="alert alert-success">
            Uspešno ste verifikovali svoj nalog! Sada se možete prijaviti.
        </div>
    <?php endif; ?>


    <div class="container mt-5">
        <h2>Prijavite se</h2>

        <!-- Prikazivanje greške ako postoji -->
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="password">Lozinka:</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary">Prijavi se</button>
        </form>

        <p class="mt-3 no-theme-change">Nemate nalog? <a href="register.php">Registrujte se ovde</a></p>

        <?php if (isset($error)): ?>
            <p>Zaboravili ste lozinku? <a href="forgot_password.php">Resetuj lozinku</a></p>
        <?php endif; ?>

        <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>

</html>
