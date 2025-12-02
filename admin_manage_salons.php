<?php
session_start();
require 'db.php';
require_once 'log_helper.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    die("No access.");
}

$adminId = $_SESSION['user']['id'];
$action = $_POST['action'] ?? null;
$role = $_SESSION['user']['role'];
if ($action === 'add') {
    $stmt = $conn->prepare("INSERT INTO salons(name, address, phone, type, sex, city, is_active) VALUES(?,?,?,?,?,?,1)");
    $stmt->bind_param("ssssss", $_POST['name'], $_POST['address'], $_POST['phone'], $_POST['type'], $_POST['sex'], $_POST['city']);
    if ($stmt->execute()) {
        $newSalonId = $conn->insert_id;
        logAudit($conn, $adminId, $role, 'ADD_SALON', 'salon', $newSalonId, "Salon '{$_POST['name']}' dodat");
    }
    $stmt->close();
}

if ($action === 'edit') {
    $stmt = $conn->prepare("UPDATE salons SET name=?, address=?, phone=?, type=?, sex=?, city=? WHERE id=?");
    $stmt->bind_param("ssssssi", $_POST['name'], $_POST['address'], $_POST['phone'], $_POST['type'], $_POST['sex'], $_POST['city'], $_POST['id']);
    if ($stmt->execute()) {
        logAudit($conn, $adminId, $role, 'EDIT_SALON', 'salon', $_POST['id'], "Salon ID {$_POST['id']} izmenjen");
    }
    $stmt->close();
}

if ($action === 'toggle_active') {
    $id = intval($_POST['id']);
    $res = $conn->query("SELECT is_active FROM salons WHERE id = $id");
    if ($res && $row = $res->fetch_assoc()) {
        $new_status = $row['is_active'] ? 0 : 1;
        $stmt = $conn->prepare("UPDATE salons SET is_active = ? WHERE id = ?");
        $stmt->bind_param("ii", $new_status, $id);
        if ($stmt->execute()) {
            $msg = $new_status ? "aktiviran" : "deaktiviran";
            logAudit($conn, $adminId, $role, 'TOGGLE_SALON', 'salon', $id, "Salon ID $id $msg");
        }
        $stmt->close();
    }
}

if ($action === 'delete') {
    $id = intval($_POST['id']);


    $stmt = $conn->prepare("SELECT name FROM salons WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->bind_result($salonName);
    $stmt->fetch();
    $stmt->close();


    $stmt = $conn->prepare("DELETE FROM salons WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        logAudit(
            $conn,
            $_SESSION['user']['id'],
            $role,
            'DELETE_SALON',
            'salon',
            $id,
            "Salon '$salonName' obrisan od strane admina."
        );
    } else {
        echo "Greška pri brisanju salona: " . $conn->error;
    }

    $stmt->close();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}



$salons = $conn->query("SELECT * FROM salons");
?>

<!DOCTYPE html>
<html lang="sr">

<head>
    <meta charset="UTF-8">
    <title>Upravljanje salonima</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <?php include 'navbar.php'; ?>

    <div class="container mt-5">
        <div class="card shadow p-4">
            <h2 class="card-title mb-4">🧾 Upravljanje salonima</h2>

            <form method="post" class="mb-4">
                <input type="hidden" name="action" value="add">
                <div class="form-row">
                    <div class="form-group col-md-2">
                        <input name="name" class="form-control" placeholder="Naziv" required>
                    </div>
                    <div class="form-group col-md-3">
                        <input name="address" class="form-control" placeholder="Adresa" required>
                    </div>
                    <div class="form-group col-md-2">
                        <input name="phone" class="form-control" placeholder="Telefon" required>
                    </div>
                    <div class="form-group col-md-2">
                        <input name="city" class="form-control" placeholder="Grad" required>
                    </div>
                    <div class="form-group col-md-2">
                        <input name="type" class="form-control" placeholder="Tip" required>
                    </div>
                    <div class="form-group col-md-2">
                        <select name="sex" class="form-control">
                            <option value="muski">Muški</option>
                            <option value="zenski">Ženski</option>
                            <option value="oba">Oba</option>
                        </select>
                    </div>
                    <div class="form-group col-md-1">
                        <button class="btn btn-success btn-block">Dodaj</button>
                    </div>
                </div>
            </form>

            <table class="table table-bordered table-striped table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Naziv</th>
                        <th>Adresa</th>
                        <th>Telefon</th>
                        <th>Grad</th>
                        <th>Tip</th>
                        <th>Pol</th>
                        <th>Status</th>
                        <th>Akcije</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($s = $salons->fetch_assoc()): ?>
                        <tr>
                            <td><?= $s['id'] ?></td>
                            <form method="post" class="form-inline">
                                <input type="hidden" name="action" value="edit">
                                <input type="hidden" name="id" value="<?= $s['id'] ?>">
                                <td><input name="name" value="<?= htmlspecialchars($s['name']) ?>" class="form-control" required></td>
                                <td><input name="address" value="<?= htmlspecialchars($s['address']) ?>" class="form-control" required></td>
                                <td><input name="phone" value="<?= htmlspecialchars($s['phone']) ?>" class="form-control" required></td>
                                <td><input name="city" value="<?= htmlspecialchars($s['city']) ?>" class="form-control" required></td>
                                <td><input name="type" value="<?= htmlspecialchars($s['type']) ?>" class="form-control" required></td>
                                <td>
                                    <select name="sex" class="form-control">
                                        <option value="muski" <?= $s['sex'] === 'muski' ? 'selected' : '' ?>>Muški</option>
                                        <option value="zenski" <?= $s['sex'] === 'zenski' ? 'selected' : '' ?>>Ženski</option>
                                        <option value="oba" <?= $s['sex'] === 'oba' ? 'selected' : '' ?>>Oba</option>
                                    </select>
                                </td>
                                <td>
                                    <?= $s['is_active'] ? '<span class="badge badge-success">Aktivan</span>' : '<span class="badge badge-secondary">Neaktivan</span>' ?>
                                </td>
                                <td class="d-flex align-items-center" style="gap: 5px;">

                                    <!-- Sačuvaj -->
                                    <button type="submit" class="btn btn-primary btn-sm">Sačuvaj</button>
                            </form>

                            <!-- Toggle aktivnost -->
                            <form method="post" style="margin:0;">
                                <input type="hidden" name="action" value="toggle_active">
                                <input type="hidden" name="id" value="<?= $s['id'] ?>">
                                <button type="submit" class="btn btn-sm <?= $s['is_active'] ? 'btn-warning' : 'btn-success' ?>">
                                    <?= $s['is_active'] ? 'Deaktiviraj' : 'Aktiviraj' ?>
                                </button>
                            </form>

                            <!-- Obriši -->
                            <form method="post" onsubmit="return confirm('Da li ste sigurni da želite da obrišete ovaj salon?');">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= $s['id'] ?>">
                                <button type="submit" class="btn btn-danger btn-sm">Obriši</button>
                            </form>

                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>

            </table>
        </div>
    </div>

    <?php include 'footer.php'; ?>
</body>

</html>