<?php
session_start();
require_once 'db.php';
require_once 'log_helper.php';
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Greška pri konekciji: " . $conn->connect_error);
}


if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'owner') {
    die("Nemate dozvolu da pristupite ovoj stranici.");
}
$salonId = $_SESSION['salon_id'];
$serviceToEdit = null;


if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $duration = $_POST['duration'];

    $stmt = $conn->prepare("INSERT INTO services (salon_id, name, price, duration, created_at) VALUES (?, ?, ?, ?, NOW())");
    $stmt->bind_param("isdi", $salonId, $name, $price, $duration);
    $stmt->execute();


    $newServiceId = $stmt->insert_id;
    logAudit($conn, $_SESSION['user']['id'], $_SESSION['user']['role'], 'ADD_SERVICE', 'service', $newServiceId, "Vlasnik je dodao novu uslugu: $name");

    header("Location: manage_services.php");
    exit;
}



if (isset($_POST['delete'])) {
    $id = $_POST['service_id'];


    $stmtSelect = $conn->prepare("SELECT name FROM services WHERE id = ? AND salon_id = ?");
    $stmtSelect->bind_param("ii", $id, $salonId);
    $stmtSelect->execute();
    $service = $stmtSelect->get_result()->fetch_assoc();
    $serviceName = $service['name'] ?? 'Nepoznata usluga';
    $stmtSelect->close();

    $stmt = $conn->prepare("DELETE FROM services WHERE id = ? AND salon_id = ?");
    $stmt->bind_param("ii", $id, $salonId);
    $stmt->execute();


    logAudit($conn, $_SESSION['user']['id'], $_SESSION['user']['role'], 'DELETE_SERVICE', 'service', $id, "Vlasnik je obrisao uslugu: $serviceName");

    header("Location: manage_services.php");
    exit;
}


if (isset($_POST['edit'])) {
    $editId = $_POST['service_id'];
    $stmt = $conn->prepare("SELECT * FROM services WHERE id = ? AND salon_id = ?");
    $stmt->bind_param("ii", $editId, $salonId);
    $stmt->execute();
    $serviceToEdit = $stmt->get_result()->fetch_assoc();
}


if (isset($_POST['update'])) {
    $id = $_POST['service_id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $duration = $_POST['duration'];

    $stmt = $conn->prepare("UPDATE services SET name = ?, price = ?, duration = ? WHERE id = ? AND salon_id = ?");
    $stmt->bind_param("sdiii", $name, $price, $duration, $id, $salonId);
    $stmt->execute();


    logAudit($conn, $_SESSION['user']['id'], $_SESSION['user']['role'], 'UPDATE_SERVICE', 'service', $id, "Vlasnik je ažurirao uslugu: $name");

    header("Location: manage_services.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="sr">

<head>
    <meta charset="UTF-8">
    <title>Upravljanje uslugama</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>

<body>

    <?php include_once 'navbar.php'; ?>

    <div class="container mt-5">
        <h2 class="mb-4">Upravljanje uslugama salona</h2>

        <!-- Forma za dodavanje ili izmenu usluge -->
        <form method="post" class="mb-5" id="serviceForm">
            <?php if ($serviceToEdit): ?>
                <input type="hidden" name="service_id" value="<?= $serviceToEdit['id'] ?>">
            <?php endif; ?>
            <div class="form-row">
                <div class="col-md-4 mb-2">
                    <input type="text" name="name" value="<?= $serviceToEdit['name'] ?? '' ?>" class="form-control" placeholder="Naziv usluge" required>
                </div>
                <div class="col-md-3 mb-2">
                    <input type="number" step="0.01" name="price" value="<?= $serviceToEdit['price'] ?? '' ?>" class="form-control" placeholder="Cena (RSD)" required>
                </div>
                <div class="col-md-3 mb-2">
                    <input type="number" name="duration" value="<?= $serviceToEdit['duration'] ?? '' ?>" class="form-control" placeholder="Trajanje (min)" required>
                </div>
                <div class="col-md-2 mb-2 d-flex">
                    <button type="submit" name="<?= $serviceToEdit ? 'update' : 'add' ?>" class="btn btn-<?= $serviceToEdit ? 'primary' : 'success' ?> w-50 mr-1">
                        <?= $serviceToEdit ? 'Sačuvaj izmene' : 'Dodaj uslugu' ?>
                    </button>
                    <button type="button" class="btn btn-secondary w-50" onclick="clearForm()">Očisti</button>
                </div>
            </div>
        </form>
        <script>
            function clearForm() {
                const form = document.getElementById('serviceForm');


                form.reset();


                const hiddenInput = form.querySelector('input[name="service_id"]');
                if (hiddenInput) hiddenInput.remove();


                form.querySelector('input[name="name"]').value = '';
                form.querySelector('input[name="price"]').value = '';
                form.querySelector('input[name="duration"]').value = '';


                const submitBtn = form.querySelector('button[type="submit"]');
                if (submitBtn) {
                    submitBtn.name = "add";
                    submitBtn.classList.remove('btn-primary');
                    submitBtn.classList.add('btn-success');
                    submitBtn.textContent = "Dodaj uslugu";
                }
            }
        </script>


        <!-- Prikaz postojećih usluga -->
        <div class="row">
            <?php
            $stmt = $conn->prepare("SELECT * FROM services WHERE salon_id = ? ORDER BY created_at DESC");
            $stmt->bind_param("i", $salonId);
            $stmt->execute();
            $result = $stmt->get_result();

            while ($row = $result->fetch_assoc()):
            ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($row['name']) ?></h5>
                            <p class="card-text">Cena: <?= $row['price'] ?> RSD</p>
                            <p class="card-text">Trajanje: <?= $row['duration'] ?> min</p>
                            <form method="post" style="display:inline-block;">
                                <input type="hidden" name="service_id" value="<?= $row['id'] ?>">
                                <button type="submit" name="edit" class="btn btn-warning btn-sm">Izmeni</button>
                            </form>
                            <form method="post" style="display:inline-block;">
                                <input type="hidden" name="service_id" value="<?= $row['id'] ?>">
                                <button type="submit" name="delete" class="btn btn-danger btn-sm" onclick="return confirm('Da li ste sigurni da želite da obrišete ovu uslugu?')">Obriši</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>