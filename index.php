<?php
require_once 'db.php';

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
$type = isset($_GET['type']) ? $conn->real_escape_string($_GET['type']) : '';
$sex = isset($_GET['sex']) ? $conn->real_escape_string($_GET['sex']) : '';


$sql = "SELECT * FROM salons WHERE is_active = 1";
if (!empty($search)) {
    $sql .= " AND name LIKE '%$search%'";
}
if (!empty($type)) {
    $sql .= " AND FIND_IN_SET('$type', type)";
}
if (!empty($sex)) {
    $sql .= " AND sex = '$sex'";
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Frizerski Saloni</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>

<body>

    <?php include_once 'navbar.php'; ?>

    <!-- Početni ekran dobrodošlice -->
    <div class="welcome-screen">
        <div class="welcome-screen-text text-center">
            <h2 class="bebas-neue-regular">najbolje mesto za vašu</h2>
            <h1>Savršenu frizuru</h1>
            <p>Uživajte u profesionalnoj nezi kose i stilizovanju u prijatnom ambijentu našeg salona.</p>
        </div>
    </div>

    <div class="container mt-4" style="margin-bottom: 150px;">
        <h3 style="margin-top: 150px;">Detaljna pretraga</h3>
        <form method="get" action="index.php#rezultati" class="row g-3">
            <div class="col-md-4">
                <label for="search" class="form-label">Naziv salona</label>
                <input type="text" class="form-control" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Unesi naziv salona">
            </div>
            <div class="col-md-4">
                <label for="sex" class="form-label">Pol</label>
                <select name="sex" class="form-control">
                    <option value="">Oba</option>
                    <option value="muski" <?= ($sex === 'muski') ? 'selected' : '' ?>>Muški</option>
                    <option value="zenski" <?= ($sex === 'zenski') ? 'selected' : '' ?>>Ženski</option>
                </select>
            </div>

            <div class="col-md-4">
                <label for="type" class="form-label">Tip usluge</label>
                <select name="type" class="form-control">
                    <option value="">Sve</option>
                    <?php
                    $options = ["Musko sisanje", "Zensko sisanje", "Farbanje", "Feniranje", "Satiranje", "Frizura"];
                    foreach ($options as $opt) {
                        $selected = ($type === $opt) ? "selected" : "";
                        echo "<option value=\"$opt\" $selected>$opt</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-4 d-flex align-items-end" style="margin-top: 20px;">
                <button type="submit" class="btn btn-primary w-100">Pretraži</button>
            </div>
        </form>
    </div>

    <div class="container">

    </div>

    <!-- Rezultati -->
    <?php
    $searchSet = isset($_GET['search']);
    $typeSet = isset($_GET['type']);
    $ratingSet = isset($_GET['rating']);

    $anyFieldSet = $searchSet || $typeSet || $ratingSet;
    ?>

    <?php if ($anyFieldSet): ?>
        <div id="rezultati" class="container mt-4" style="margin-bottom: 200px;">
            <h3>Rezultati pretrage:</h3>
            <div class="row">
                <?php
                if ($result && $result->num_rows > 0) {
                    while ($salon = $result->fetch_assoc()) {
                        echo '<div class="col-md-4 mb-4">';
                        echo '<div class="card h-100 shadow-sm">';
                        echo '<div class="card-body d-flex flex-column">';
                        echo '<h5 class="card-title mb-3">' . htmlspecialchars($salon['name']) . '</h5>';
                        echo '<p class="card-text mb-1"><strong>Adresa:</strong> ' . htmlspecialchars($salon['address']) . '</p>';
                        echo '<p class="card-text mb-1"><strong>Telefon:</strong> ' . htmlspecialchars($salon['phone']) . '</p>';
                        echo '<p class="card-text mb-3"><strong>Tip:</strong> ' . htmlspecialchars($salon['type']) . '</p>';
                        echo '<a href="salon.php?id=' . $salon['id'] . '" class="btn btn-outline-primary mt-auto">Pogledaj salon</a>';
                        echo '</div>';
                        echo '</div>';
                        echo '</div>';
                    }
                } else {
                    echo '<div class="col-12"><p>Nema rezultata za zadatu pretragu.</p></div>';
                }
                ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Forma za pretragu -->
    <!-- Skripte -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <?php include_once 'footer.php'; ?>

</body>

</html>