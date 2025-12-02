<?php
session_start();
require_once 'db.php';
require_once 'log_helper.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    die("Nemate pristup ovoj stranici.");
}

$success = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $owner_id = $_POST['owner_id'];
    $salon_id = $_POST['salon_id'];
    $role = $_SESSION['user']['role'];
    $stmt = $conn->prepare("UPDATE salons SET owner_id = ? WHERE id = ?");
    $stmt->bind_param("ii", $owner_id, $salon_id);

    if ($stmt->execute()) {
        logAudit(
            $conn,
            $_SESSION['user']['id'],
            $role,
            'ASSIGN_SALON',
            'salon',
            $salon_id,
            "Dodeljen salon ID $salon_id vlasniku ID $owner_id"
        );
        $success = true;
    } else {
        $error = "Došlo je do greške prilikom dodele.";
    }
}

$owners = $conn->query("
    SELECT u.id, CONCAT(u.first_name, ' ', u.last_name, ' (', u.email, ')') as name
    FROM users u
    WHERE u.role = 'owner' AND NOT EXISTS (
        SELECT 1 FROM salons s WHERE s.owner_id = u.id
    )
");


$salons = $conn->query("
    SELECT id, name FROM salons WHERE owner_id IS NULL
");
?>

<!DOCTYPE html>
<html lang="sr">

<head>
    <meta charset="UTF-8">
    <title>Dodeli vlasniku salon</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <?php include 'navbar.php'; ?>

    <div class="container mt-5">
        <div class="card shadow">
            <div class="card-body">
                <h3 class="card-title mb-4">Dodela salona vlasniku</h3>

                <?php if ($success): ?>
                    <div class="alert alert-success">Uspešno dodeljen salon vlasniku.</div>
                <?php elseif ($error): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <form method="post">
                    <div class="form-group">
                        <label for="owner_id">Izaberi vlasnika bez salona:</label>
                        <select name="owner_id" id="owner_id" class="form-control" required>
                            <option value="">-- Izaberi vlasnika --</option>
                            <?php while ($row = $owners->fetch_assoc()): ?>
                                <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['name']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="salon_id">Izaberi salon bez vlasnika:</label>
                        <select name="salon_id" id="salon_id" class="form-control" required>
                            <option value="">-- Izaberi salon --</option>
                            <?php while ($row = $salons->fetch_assoc()): ?>
                                <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['name']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">Dodeli</button>
                    <a href="admin_dashboard.php" class="btn btn-secondary ml-2">Nazad</a>
                </form>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>

</body>

</html>