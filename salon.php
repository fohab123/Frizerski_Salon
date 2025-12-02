<?php
require_once 'db.php';
session_start();

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Greška pri povezivanju: " . $conn->connect_error);
}

$user_id = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stylist_id = isset($_POST['stylist_id']) ? (int)$_POST['stylist_id'] : 0;
    $rating = isset($_POST['rating']) ? (int)$_POST['rating'] : 0;

    if ($stylist_id > 0 && $rating >= 1 && $rating <= 5 && $user_id > 0) {
        $checkSql = "SELECT 1 FROM stylist_ratings WHERE user_id = ? AND stylist_id = ?";
        $checkStmt = $conn->prepare($checkSql);
        $checkStmt->bind_param("ii", $user_id, $stylist_id);
        $checkStmt->execute();
        $checkStmt->store_result();

        if ($checkStmt->num_rows === 0) {
            $conn->begin_transaction();
            try {
                $updateSql = "UPDATE stylists SET total_rating = total_rating + ?, rating_count = rating_count + 1 WHERE id = ?";
                $stmt = $conn->prepare($updateSql);
                $stmt->bind_param("ii", $rating, $stylist_id);
                $stmt->execute();

                $insertSql = "INSERT INTO stylist_ratings (user_id, stylist_id, rating) VALUES (?, ?, ?)";
                $insertStmt = $conn->prepare($insertSql);
                $insertStmt->bind_param("iii", $user_id, $stylist_id, $rating);
                $insertStmt->execute();

                $conn->commit();

                header("Location: salon.php?id=" . (int)$_GET['id']);
                exit;
            } catch (Exception $e) {
                $conn->rollback();
                echo "Greška prilikom upisa ocene.";
            }
        } else {
            echo "<div class='alert alert-warning'>Već ste ocenili ovog frizera.</div>";
        }

        $checkStmt->close();
    } else {
        echo "<div class='alert alert-danger'>Nevažeći podaci ili niste prijavljeni.</div>";
    }
}

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$sql = "SELECT * FROM salons WHERE id = $id";
$result = $conn->query($sql);
$salon = $result->fetch_assoc();
$stylists = [];

$sqlStylists = "SELECT * FROM stylists WHERE salon_id = $id";
$resultStylists = $conn->query($sqlStylists);
if ($resultStylists && $resultStylists->num_rows > 0) {
    while ($row = $resultStylists->fetch_assoc()) {
        $stylists[] = $row;
    }
}


$ocenjeniFrizeri = [];
if ($user_id > 0) {
    $stmtRated = $conn->prepare("SELECT stylist_id FROM stylist_ratings WHERE user_id = ?");
    $stmtRated->bind_param("i", $user_id);
    $stmtRated->execute();
    $resultRated = $stmtRated->get_result();
    while ($row = $resultRated->fetch_assoc()) {
        $ocenjeniFrizeri[] = (int)$row['stylist_id'];
    }
    $stmtRated->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="sr">

<head>
    <meta charset="UTF-8">
    <title>Detalji Salona</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="styles.css" rel="stylesheet" type="text/css">
</head>

<body>

    <?php include_once 'navbar.php'; ?>

    <div class="container mt-5">
        <?php if ($salon): ?>
            <h2><?= htmlspecialchars($salon['name']) ?></h2>

            <p><strong>Adresa:</strong> <?= htmlspecialchars($salon['address']) ?></p>
            <p><strong>Telefon:</strong> <?= htmlspecialchars($salon['phone']) ?></p>

            <h3 class="mt-5">Usluge</h3>
            <ul class="usluge-list">
                <?php
                $usluge = explode(',', $salon['type']);
                foreach ($usluge as $usluga): ?>
                    <li><i class="fas fa-cut"></i> <?= htmlspecialchars(trim($usluga)) ?></li>
                <?php endforeach; ?>
            </ul>

            <h3 class="mt-5">Frizeri u salonu</h3>
            <div class="row">
                <?php foreach ($stylists as $stylist): ?>
                    <?php
                    $fullName = htmlspecialchars($stylist['first_name'] . ' ' . $stylist['last_name']);
                    $specialization = htmlspecialchars($stylist['specialization']);
                    $total = $stylist['total_rating'];
                    $count = $stylist['rating_count'];
                    $avg_rating = $count > 0 ? round($total / $count, 1) : 'N/A';
                    $imagePath = !empty($stylist['image']) ? $stylist['image'] : 'default-avatar.png';
                    ?>
                    <div class="col-md-4">
                        <div class="card mb-4 shadow-sm">
                            <img src="<?= htmlspecialchars($imagePath) ?>" class="card-img-top" alt="Stylist Image">
                            <div class="card-body">
                                <h5 class="card-title"><?= $fullName ?></h5>
                                <p class="card-text"><strong>Specijalizacija:</strong> <?= $specialization ?></p>
                                <?php if ($avg_rating !== 'N/A'): ?>
                                    <p><strong>Ocena:</strong> <?= $avg_rating ?> / 5</p>
                                    <div class="text-warning">
                                        <?php
                                        $full = floor($avg_rating);
                                        $half = ($avg_rating - $full) >= 0.5;
                                        for ($i = 0; $i < $full; $i++) echo '<i class="fas fa-star"></i>';
                                        if ($half) echo '<i class="fas fa-star-half-alt"></i>';
                                        for ($i = $full + $half; $i < 5; $i++) echo '<i class="far fa-star"></i>';
                                        ?>
                                    </div>
                                <?php else: ?>
                                    <p><em>Još nema ocena.</em></p>
                                <?php endif; ?>

                                <?php if (!in_array($stylist['id'], $ocenjeniFrizeri)): ?>
                                    <form method="post" action="salon.php?id=<?= $salon['id'] ?>">
                                        <input type="hidden" name="stylist_id" value="<?= $stylist['id'] ?>">

                                        <label for="rating_stylist_<?= $stylist['id'] ?>">Ocena:</label>
                                        <select name="rating" id="rating_stylist_<?= $stylist['id'] ?>" class="form-control form-control-sm" style="width: 80px; display: inline-block; margin-left: 10px;">
                                            <option value="1">1</option>
                                            <option value="2">2</option>
                                            <option value="3" selected>3</option>
                                            <option value="4">4</option>
                                            <option value="5">5</option>
                                        </select>

                                        <button type="submit" class="btn btn-primary btn-sm mt-2">Pošalji ocenu</button>
                                    </form>
                                <?php else: ?>
                                    <p><em>Već ste ocenili ovog frizera.</em></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <a href="index.php" class="btn btn-secondary mt-4">Nazad</a>
        <?php else: ?>
            <div class="alert alert-warning">Salon nije pronađen.</div>
        <?php endif; ?>
    </div>

</body>

</html>