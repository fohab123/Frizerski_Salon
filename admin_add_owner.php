<?php
session_start();
require_once 'db.php';
require_once 'log_helper.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    die("Nemate pristup ovoj stranici.");
}
$role = $_SESSION['user']['role'];

$success = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $phone = trim($_POST['phone']);

    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $error = "Korisnik sa ovom email adresom već postoji.";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (email, password, role, first_name, last_name, phone) VALUES (?, ?, 'owner', ?, ?, ?)");
        $stmt->bind_param("sssss", $email, $password, $first_name, $last_name, $phone);

        if ($stmt->execute()) {
            $newOwnerId = $stmt->insert_id;

            logAudit(
                $conn,
                $_SESSION['user']['id'],
                $role,
                'ADD_OWNER',
                'user',
                $newOwnerId,
                "Admin dodao vlasnika: $email"
            );

            $success = true;
        } else {
            $error = "Greška prilikom kreiranja naloga.";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="sr">

<head>
    <meta charset="UTF-8">
    <title>Kreiraj vlasnika</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <?php include 'navbar.php'; ?>
    <div class="container mt-5">
        <div class="card shadow">
            <div class="card-body">
                <h3 class="card-title mb-4">Dodavanje novog vlasnika salona</h3>

                <?php if ($success): ?>
                    <div class="alert alert-success">Uspešno ste dodali vlasnika salona!</div>
                <?php elseif ($error): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <form method="post">
                    <div class="form-group">
                        <label for="email">Email adresa:</label>
                        <input type="email" name="email" id="email" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label for="password">Lozinka:</label>
                        <input type="password" name="password" id="password" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="first_name">Ime:</label>
                        <input type="text" name="first_name" id="first_name" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label for="last_name">Prezime:</label>
                        <input type="text" name="last_name" id="last_name" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label for="phone">Telefon:</label>
                        <input type="text" name="phone" id="phone" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-primary">Kreiraj nalog</button>
                    <a href="admin_dashboard.php" class="btn btn-secondary ml-2">Nazad</a>
                </form>
            </div>
        </div>
    </div>
    <?php include 'footer.php'; ?>
</body>

</html>