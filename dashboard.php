<?php
session_start();


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}


$role = $_SESSION['role'];
$user_id = $_SESSION['user_id'];


require_once 'db.php';


if ($role == 'admin') {
    $sql = "SELECT a.id, a.appointment_time, a.status, s.name AS salon_name, st.first_name, st.last_name, a.user_id
            FROM appointments a
            JOIN salons s ON a.salon_id = s.id
            JOIN stylists st ON a.stylist_id = st.id";
} else {

    $sql = "SELECT a.id, a.appointment_time, a.status, s.name AS salon_name, st.first_name, st.last_name, a.user_id
            FROM appointments a
            JOIN salons s ON a.salon_id = s.id
            JOIN stylists st ON a.stylist_id = st.id
            WHERE a.user_id = ?";
}

$stmt = $conn->prepare($sql);
if ($role != 'admin') {
    $stmt->bind_param("i", $user_id);
}
$stmt->execute();
$result = $stmt->get_result();


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $appointment_id = $_POST['appointment_id'];
    $status = $_POST['status'];


    $updateSql = "UPDATE appointments SET status = ? WHERE id = ?";
    $updateStmt = $conn->prepare($updateSql);
    $updateStmt->bind_param("si", $status, $appointment_id);
    $updateStmt->execute();
    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <?php include_once 'navbar.php'; ?>

    <div class="container mt-5">
        <h2>Dobrodošli, <?= $_SESSION['email¬'] ?></h2>
        <p>Vaša uloga: <?= ucfirst($role) ?></p>
        <a href="logout.php" class="btn btn-danger">Odjavite se</a>

        <h3 class="mt-4">Zakazani Termini:</h3>
        <?php if ($result->num_rows > 0): ?>
            <table class="table table-bordered mt-3">
                <thead>
                    <tr>
                        <th>Salon</th>
                        <th>Frizer</th>
                        <th>Datum</th>
                        <th>Status</th>
                        <th>Akcija</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['salon_name'] ?></td>
                            <td><?= $row['first_name'] . ' ' . $row['last_name'] ?></td>
                            <td><?= $row['appointment_time'] ?></td>
                            <td><?= ucfirst($row['status']) ?></td>
                            <td>
                                <?php if ($row['status'] == 'scheduled'): ?>
                                    <!-- Admin može da menja status za sve termine, dok korisnik samo za svoje -->
                                    <?php if ($role == 'admin' || $row['user_id'] == $user_id): ?>
                                        <form method="POST" style="display:inline;">
                                            <input type="hidden" name="appointment_id" value="<?= $row['id'] ?>">
                                            <input type="hidden" name="status" value="completed">
                                            <button type="submit" class="btn btn-success">Done</button>
                                        </form>
                                        <form method="POST" style="display:inline;">
                                            <input type="hidden" name="appointment_id" value="<?= $row['id'] ?>">
                                            <input type="hidden" name="status" value="canceled">
                                            <button type="submit" class="btn btn-danger">Cancel</button>
                                        </form>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>Nemate zakazane termine.</p>
        <?php endif; ?>
    </div>

</body>

</html>