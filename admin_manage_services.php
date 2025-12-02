<?php
session_start();
require 'db.php';
require_once 'log_helper.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') die("No access.");

$salons = $conn->query("SELECT id,name FROM salons");
$sel = intval($_GET['salon'] ?? 0);
$role = $_SESSION['user']['role'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId = $_SESSION['user']['id'];
    $action = $_POST['action'];
    $salonId = intval($_POST['salon']);

    if ($action === 'add') {
        $name = $_POST['name'];
        $price = $_POST['price'];
        $duration = $_POST['duration'];

        $stmt = $conn->prepare("INSERT INTO services(salon_id,name,price,duration,created_at) VALUES(?,?,?,?, NOW())");
        $stmt->bind_param("isdi", $salonId, $name, $price, $duration);
        $stmt->execute();
        $insertedId = $stmt->insert_id;
        $stmt->close();


        $msg = "Admin dodao uslugu '$name' (ID: $insertedId, cena: $price, trajanje: $duration min) u salon ID: $salonId";
        logAudit($conn, $userId, $role, 'ADD_SERVICE', 'service', $insertedId, $msg);
    }

    if ($action === 'delete') {
        $serviceId = intval($_POST['id']);


        $stmt = $conn->prepare("SELECT name FROM services WHERE id=?");
        $stmt->bind_param("i", $serviceId);
        $stmt->execute();
        $stmt->bind_result($serviceName);
        $stmt->fetch();
        $stmt->close();


        $stmt = $conn->prepare("DELETE FROM services WHERE id=?");
        $stmt->bind_param("i", $serviceId);
        $stmt->execute();
        $stmt->close();


        $msg = "Admin obrisao uslugu '$serviceName' (ID: $serviceId) iz salona ID: $salonId";
        logAudit($conn, $userId, $role, 'DELETE_SERVICE', 'service', $serviceId, $msg);
    }

    header("Location: admin_manage_services.php?salon=" . $salonId);
    exit;
}

$services = null;
if ($sel) {
    $stmt = $conn->prepare("SELECT * FROM services WHERE salon_id=?");
    $stmt->bind_param("i", $sel);
    $stmt->execute();
    $services = $stmt->get_result();
}
?>


<!DOCTYPE html>
<html lang="sr">

<head>
    <meta charset="UTF-8">
    <title>Upravljanje uslugama</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <?php include 'navbar.php'; ?>

    <div class="container mt-5">
        <div class="card shadow p-4">
            <h2 class="card-title mb-4">✂️ Usluge po salonu</h2>

            <!-- Izbor salona -->
            <form method="get" class="form-inline mb-4">
                <label for="salon" class="mr-2">Izaberi salon:</label>
                <select name="salon" id="salon" class="form-control mr-2">
                    <?php while ($st = $salons->fetch_assoc()): ?>
                        <option value="<?= $st['id'] ?>" <?= $st['id'] == $sel ? 'selected' : '' ?>>
                            <?= htmlspecialchars($st['name']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
                <button class="btn btn-primary">Izaberi</button>
            </form>

            <!-- Dodavanje nove usluge -->
            <?php if ($sel): ?>
                <form method="post" class="form-row mb-4">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="salon" value="<?= $sel ?>">
                    <div class="form-group col-md-3">
                        <input name="name" placeholder="Naziv" class="form-control" required>
                    </div>
                    <div class="form-group col-md-2">
                        <input name="price" placeholder="Cena" type="number" step="0.01" class="form-control" required>
                    </div>
                    <div class="form-group col-md-2">
                        <input name="duration" placeholder="Trajanje (min)" type="number" class="form-control" required>
                    </div>
                    <div class="form-group col-md-2">
                        <button class="btn btn-success btn-block">Dodaj uslugu</button>
                    </div>
                </form>

                <!-- Tabela usluga -->
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>Naziv</th>
                            <th>Cena (RSD)</th>
                            <th>Trajanje</th>
                            <th>Akcija</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($srv = $services->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($srv['name']) ?></td>
                                <td><?= number_format($srv['price'], 2) ?> RSD</td>
                                <td><?= $srv['duration'] ?> min</td>
                                <td>
                                    <form method="post" style="display:inline;">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="salon" value="<?= $sel ?>">
                                        <input type="hidden" name="id" value="<?= $srv['id'] ?>">
                                        <button class="btn btn-danger btn-sm" onclick="return confirm('Obriši?')">Obriši</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>

    <?php include 'footer.php'; ?>
</body>

</html>