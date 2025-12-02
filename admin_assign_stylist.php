<?php
session_start();
require 'db.php';
require_once 'log_helper.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') die("No access.");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = intval($_POST['user_id']);
    $salon_id = intval($_POST['salon_id']);
    $specialization = $_POST['specialization'];
    $working_hours = $_POST['working_hours'];
    $review = $_POST['review'] ?? null;
    $experience_years = floatval($_POST['experience_years']);


    $imagePath = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadsDir = 'uploads/stylists/';
        if (!is_dir($uploadsDir)) {
            mkdir($uploadsDir, 0777, true);
        }

        $allowedTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/avif'];

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $_FILES['image']['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mimeType, $allowedTypes)) {
            die("Dozvoljeni su samo JPG, PNG, WEBP i AVIF formati.");
        }


        $tmpName = $_FILES['image']['tmp_name'];
        $originalName = basename($_FILES['image']['name']);
        $ext = pathinfo($originalName, PATHINFO_EXTENSION);
        $safeName = uniqid('stylist_', true) . '.' . $ext;
        $destination = $uploadsDir . $safeName;

        if (move_uploaded_file($tmpName, $destination)) {
            $imagePath = $destination;
        }
    }


    $stmt1 = $conn->prepare("UPDATE users SET role='stylist' WHERE id=?");
    if (!$stmt1) die("Greška u pripremi 1: " . $conn->error);
    $stmt1->bind_param("i", $user_id);
    $stmt1->execute();
    $stmt1->close();


    $stmt2 = $conn->prepare("SELECT first_name, last_name FROM users WHERE id=?");
    if (!$stmt2) die("Greška u pripremi 2: " . $conn->error);
    $stmt2->bind_param("i", $user_id);
    $stmt2->execute();
    $stmt2->bind_result($first_name, $last_name);
    $stmt2->fetch();
    $stmt2->close();


    $stmt3 = $conn->prepare("INSERT INTO stylists 
        (salon_id, user_id, first_name, last_name, specialization, working_hours, experience_years, review, image, is_active)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 1)");
    if (!$stmt3) die("Greška u pripremi 3: " . $conn->error);
    $stmt3->bind_param("iissssdss", $salon_id, $user_id, $first_name, $last_name, $specialization, $working_hours, $experience_years, $review, $imagePath);
    $stmt3->execute();
    $stmt3->close();


    $adminId = $_SESSION['user']['id'];

    $email = "Nepoznat";
    $result = $conn->prepare("SELECT email FROM users WHERE id=?");
    if ($result) {
        $result->bind_param("i", $user_id);
        $result->execute();
        $result->bind_result($email);
        $result->fetch();
        $result->close();
    }

    $salonName = "Nepoznat";
    $result2 = $conn->prepare("SELECT name FROM salons WHERE id=?");
    if ($result2) {
        $result2->bind_param("i", $salon_id);
        $result2->execute();
        $result2->bind_result($salonName);
        $result2->fetch();
        $result2->close();
    }

    logAudit(
        $conn,
        $adminId,
        "admin",
        "ASSIGN_STYLIST",
        "user",
        $user_id,
        "Korisnik '$email' je dodeljen kao frizer salonu '$salonName' i dodat u tabelu stylist."
    );
}

$users = $conn->query("SELECT id,email FROM users WHERE role='user'");
$salons = $conn->query("SELECT id,name FROM salons");
?>

<!DOCTYPE html>
<html lang="sr">

<head>
    <meta charset="UTF-8">
    <title>Dodeli frizera</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <?php include 'navbar.php'; ?>

    <div class="container d-flex justify-content-center align-items-center" style="min-height: 90vh;">
        <div class="card shadow-lg p-5 w-100" style="max-width: 900px;">
            <h3 class="mb-4 text-center">💈 Dodeljivanje frizera salonu</h3>

            <form method="post" enctype="multipart/form-data">
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="user_id">👤 Korisnik (email)</label>
                        <select name="user_id" id="user_id" class="form-control" required>
                            <option value="" disabled selected>Izaberi korisnika...</option>
                            <?php while ($u = $users->fetch_assoc()): ?>
                                <option value="<?= $u['id'] ?>"><?= htmlspecialchars($u['email']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="form-group col-md-6">
                        <label for="salon_id">🏢 Salon</label>
                        <select name="salon_id" id="salon_id" class="form-control" required>
                            <option value="" disabled selected>Izaberi salon...</option>
                            <?php while ($s = $salons->fetch_assoc()): ?>
                                <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>

                <div class="form-row mt-3">
                    <div class="form-group col-md-4">
                        <label for="specialization">🎯 Specijalizacija</label>
                        <input type="text" name="specialization" id="specialization" class="form-control" placeholder="npr. šišanje, bojenje" required>
                    </div>

                    <div class="form-group col-md-4">
                        <label for="working_hours">🕒 Radno vreme</label>
                        <input type="text" name="working_hours" id="working_hours" class="form-control" placeholder="08:00–16:00" required>
                    </div>

                    <div class="form-group col-md-4">
                        <label for="experience_years">📅 Iskustvo (godine)</label>
                        <input type="number" step="0.1" name="experience_years" id="experience_years" class="form-control" required>
                    </div>
                </div>

                <div class="form-group mt-3">
                    <label for="review">💬 Recenzija (opciono)</label>
                    <input type="text" name="review" id="review" class="form-control" placeholder="Npr. Odličan stilista sa 10 godina iskustva.">
                </div>

                <div class="form-group mt-3">
                    <label for="image">🖼️ Slika frizera</label>
                    <input type="file" name="image" accept="image/jpeg, image/png, image/webp, image/avif" required>
                </div>

                <div class="form-group text-center mt-4">
                    <button class="btn btn-success px-5 py-2 font-weight-bold">✅ Dodeli frizera</button>
                </div>
            </form>
        </div>
    </div>

    <?php include 'footer.php'; ?>
</body>

</html>
