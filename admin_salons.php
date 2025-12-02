<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    die("Nemate pristup ovoj stranici.");
}

$query = "SELECT * FROM salons";
$result = $conn->query($query);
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
    <h3>Lista salona</h3>
    <a href="add_salon.php" class="btn btn-success mb-3">➕ Dodaj novi salon</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Naziv</th>
                <th>Adresa</th>
                <th>Grad</th>
                <th>Akcije</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['address']) ?></td>
                    <td><?= htmlspecialchars($row['city']) ?></td>
                    <td>
                        <a href="edit_salon.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Izmeni</a>
                        <a href="delete_salon.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Da li ste sigurni?')">Obriši</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include 'footer.php'; ?>
</body>
</html>
