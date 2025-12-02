<?php
session_start();
require_once 'db.php';
require_once 'log_helper.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$message = '';
$error = '';


$stmt = $conn->prepare("SELECT first_name, last_name, phone, email FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    die("Korisnik nije pronađen.");
}

$user = $result->fetch_assoc();


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $phone = trim($_POST['phone']);


    if (empty($first_name) || empty($last_name) || empty($phone)) {
        $error = "Sva polja osim lozinke su obavezna.";
    } else {
        if (!empty($new_password)) {

            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("UPDATE users SET first_name = ?, last_name = ?, phone = ?, password = ? WHERE id = ?");
            $stmt->bind_param("ssssi", $first_name, $last_name, $phone, $hashed_password, $user_id);
        } else {

            $stmt = $conn->prepare("UPDATE users SET first_name = ?, last_name = ?, phone = ? WHERE id = ?");
            $stmt->bind_param("sssi", $first_name, $last_name, $phone, $user_id);
        }

        if ($stmt->execute()) {
            $message = "Podaci su uspešno ažurirani.";
            $user['first_name'] = $first_name;
            $user['last_name'] = $last_name;
            $user['phone'] = $phone;


            $role = $_SESSION['role'] ?? 'user';


            $logMessage = ucfirst($role) . " je ažurirao podatke profila (ID korisnika: $user_id).";


            logAudit($conn, $user_id, $role, "UPDATE_PROFILE", "user", $user_id, $logMessage);
        } else {
            $error = "Došlo je do greške prilikom ažuriranja podataka.";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Profil korisnika</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <?php include_once 'navbar.php'; ?>

    <div class="container mt-5">
        <h2>Vaš profil</h2>

        <?php if ($message): ?>
            <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="profile.php">
            <div class="form-group">
                <label>Email (ne može da se menja):</label>
                <input type="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" disabled />
            </div>
            <div class="form-group">
                <label for="first_name">Ime:</label>
                <input type="text" name="first_name" id="first_name" class="form-control" required value="<?= htmlspecialchars($user['first_name']) ?>" />
            </div>
            <div class="form-group">
                <label for="last_name">Prezime:</label>
                <input type="text" name="last_name" id="last_name" class="form-control" required value="<?= htmlspecialchars($user['last_name']) ?>" />
            </div>
            <div class="form-group">
                <label for="phone">Broj telefona:</label>
                <input type="text" name="phone" id="phone" class="form-control" required value="<?= htmlspecialchars($user['phone']) ?>" />
            </div>
            <button type="submit" class="btn btn-primary">Sačuvaj izmene</button>
        </form>
    </div>

    <?php include 'footer.php'; ?>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>