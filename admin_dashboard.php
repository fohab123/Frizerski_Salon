<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    die("Nemate pristup ovoj stranici.");
}
?>

<!DOCTYPE html>
<html lang="sr">

<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <?php include 'navbar.php'; ?>

    <div class="container mt-5">
        <div class="card shadow">
            <div class="card-body">
                <h2 class="card-title">Dobrodošli u Admin Panel</h2>
                <p class="card-text">Ovde možete upravljati korisnicima i sistemom.</p>

                <a href="admin_add_owner.php" class="btn btn-success mb-2">➕ Dodaj vlasnika salona</a>
                <a href="admin_assign_salon.php" class="btn btn-primary mb-2">🏷️ Dodeli vlasniku salon</a>
                <a href="admin_manage_salons.php" class="btn btn-info mb-2">🏢 Upravljaj salonima</a>
                <a href="admin_manage_services.php" class="btn btn-secondary mb-2">✂️ Usluge po salonima</a>
                <a href="admin_assign_stylist.php" class="btn btn-warning mb-2">👤 Dodeli frizera</a>
                <a href="admin_owners.php" class="btn btn-danger mb-2">👥 Upravljaj vlasnicima</a>
                <a href="my_reservations.php" class="btn btn-custom mb-2">👥 Svi termini</a>

            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>

</body>

</html>