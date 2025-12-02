<?php
session_start();
require_once 'db.php';
require_once 'log_helper.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    die("Nemate pristup ovoj stranici.");
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user_id'])) {
    $user_id = (int)$_POST['user_id'];
    $can_login = isset($_POST['can_login']) ? 1 : 0;

    $sql = "UPDATE users SET can_login = $can_login WHERE id = $user_id AND role = 'owner'";
    if ($conn->query($sql)) {

        $admin_id = $_SESSION['user']['id'];
        $admin_role = $_SESSION['user']['role'];
        $action = ($can_login == 1) ? 'ENABLE_OWNER_LOGIN' : 'DISABLE_OWNER_LOGIN';
        $message = ($can_login == 1)
            ? "Admin je omogućio pristup vlasniku sa ID: $user_id"
            : "Admin je onemogućio pristup vlasniku sa ID: $user_id";

        logAudit($conn, $admin_id, $admin_role, $action, 'user', $user_id, $message);
    }
}


$sql = "SELECT id, email, can_login FROM users WHERE role = 'owner'";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="sr">

<head>
    <meta charset="UTF-8">
    <title>Upravljanje vlasnicima - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>

<body>

    <?php include 'navbar.php'; ?>

    <div class="container mt-5">
        <h2 class="mb-4">Upravljanje vlasnicima salona</h2>

        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Email</th>
                    <th>Dozvoljen login</th>
                    <th>Akcija</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while ($owner = $result->fetch_assoc()): ?>
                        <tr>
                            <form method="post" action="admin_owners.php" class="form-inline">
                                <td><?= $owner['id'] ?></td>
                                <td><?= htmlspecialchars($owner['email']) ?></td>
                                <td class="text-center align-middle">
                                    <input type="hidden" name="user_id" value="<?= $owner['id'] ?>">
                                    <input type="checkbox" name="can_login" value="1" <?= ($owner['can_login'] == 1) ? 'checked' : '' ?>>
                                </td>
                                <td>
                                    <button type="submit" class="btn btn-sm btn-primary">Sačuvaj</button>
                                </td>
                            </form>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="text-center">Nema vlasnika u bazi.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <a href="admin_dashboard.php" class="btn btn-secondary mt-3">Nazad na Admin Panel</a>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>