<?php
session_start();
include 'db.php';

if (!isset($_SESSION['salon_id'])) {
    die("Niste prijavljeni kao vlasnik salona.");
}

$salon_id = intval($_SESSION['salon_id']);
$message = "";


$stylists_dropdown = $conn->query("SELECT id, first_name, last_name FROM stylists WHERE salon_id = $salon_id AND is_active = 1");
if (!$stylists_dropdown) {
    die("Greška u upitu za dropdown stiliste: " . $conn->error);
}


$stylists_for_map = $conn->query("SELECT id, first_name, last_name FROM stylists WHERE salon_id = $salon_id");
if (!$stylists_for_map) {
    die("Greška u upitu za mapiranje stilista: " . $conn->error);
}


$stylist_map = [];
while ($row = $stylists_for_map->fetch_assoc()) {
    $stylist_map[$row['id']] = $row['first_name'] . ' ' . $row['last_name'];
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_appointment'])) {
    $service_id = intval($_POST['service_id']);
    $appointment_time = $_POST['appointment_time'];

    $stylist_id = !empty($_POST['stylist_id']) ? intval($_POST['stylist_id']) : null;

    $stmt = $conn->prepare("INSERT INTO appointments (salon_id, service_id, appointment_time, stylist_id, status) VALUES (?, ?, ?, ?, 'available')");
    if (!$stmt) {
        die("Greška u pripremi upita: " . $conn->error);
    }


    if ($stylist_id === null) {

        $stmt->bind_param("iisi", $salon_id, $service_id, $appointment_time, $stylist_id);
    } else {
        $stmt->bind_param("iisi", $salon_id, $service_id, $appointment_time, $stylist_id);
    }

    if ($stmt->execute()) {
        $message = "Termin uspešno dodat.";
    } else {
        $message = "Greška pri dodavanju termina: " . $stmt->error;
    }
    $stmt->close();
}


if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM appointments WHERE id = ? AND salon_id = ?");
    if (!$stmt) {
        die("Greška u pripremi upita za brisanje: " . $conn->error);
    }
    $stmt->bind_param("ii", $id, $salon_id);
    $stmt->execute();
    $stmt->close();
}


$show_all = isset($_GET['show_all']);
if ($show_all) {
    $start = '2000-01-01 00:00:00';
$end = '2100-01-01 00:00:00';

$appointments = $conn->query("
SELECT r.*, 
       GROUP_CONCAT(s.name SEPARATOR ', ') AS service_names,
       u.first_name AS user_first_name,
       u.last_name AS user_last_name
FROM appointments r
LEFT JOIN appointment_services aps ON aps.appointment_id = r.id
LEFT JOIN services s ON aps.service_id = s.id
LEFT JOIN users u ON r.user_id = u.id
WHERE r.salon_id = $salon_id
AND r.appointment_time BETWEEN '$start' AND '$end'
GROUP BY r.id
ORDER BY r.appointment_time ASC
");

    $selected_date = 'Svi termini';
    if (!$appointments) {
        die("Greška u upitu za termine: " . $conn->error);
    }
} else {
    $selected_date = $_GET['date'] ?? date('Y-m-d');

    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $selected_date)) {
        $selected_date = date('Y-m-d');
    }
    $start = $conn->real_escape_string($selected_date . " 00:00:00");
    $end = $conn->real_escape_string($selected_date . " 23:59:59");

    $appointments = $conn->query("
    SELECT r.*, 
           s.name AS service_names,
           u.first_name AS user_first_name,
           u.last_name AS user_last_name
    FROM appointments r 
    JOIN services s ON r.service_id = s.id 
    LEFT JOIN users u ON r.user_id = u.id
    WHERE r.salon_id = $salon_id 
    AND r.appointment_time BETWEEN '$start' AND '$end'
    ORDER BY r.appointment_time ASC
");

    if (!$appointments) {
        die("Greška u upitu za termine: " . $conn->error);
    }
}


$services = $conn->query("SELECT id, name FROM services WHERE salon_id = $salon_id");
if (!$services) {
    die("Greška u upitu za usluge: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="sr">

<head>
    <meta charset="UTF-8">
    <title>Upravljanje Terminima</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <?php include 'navbar.php'; ?>

    <div class="container mt-5">
        <h2>Upravljanje Terminima - <?= htmlspecialchars($selected_date) ?></h2>

        <?php if ($message): ?>
            <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <form method="get" class="form-inline mb-4">
            <label class="mr-2">Izaberi datum:</label>
            <input type="date" name="date" value="<?= htmlspecialchars($selected_date) ?>" class="form-control mr-2" required>
            <button type="submit" class="btn btn-primary">Prikaži termine</button>
            <a href="?show_all=1" class="btn btn-secondary ml-2">Prikaži sve termine</a>
        </form>

        <form method="post" class="mb-4">
            <input type="hidden" name="add_appointment" value="1">
            <div class="form-row">
                <div class="col-md-4 mb-2">
                    <select name="service_id" class="form-control" required>
                        <option value="">Izaberite uslugu</option>
                        <?php while ($s = $services->fetch_assoc()): ?>
                            <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-4 mb-2">
                    <input type="datetime-local" name="appointment_time" class="form-control" required>
                </div>
                <div class="col-md-3 mb-2">
                    <select name="stylist_id" class="form-control">
                        <option value="">Nije izabran frizer</option>
                        <?php while ($stylist = $stylists_dropdown->fetch_assoc()): ?>
                            <option value="<?= $stylist['id'] ?>">
                                <?= htmlspecialchars($stylist['first_name'] . ' ' . $stylist['last_name']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-1 mb-2">
                    <button type="submit" class="btn btn-success w-100">Dodaj</button>
                </div>
            </div>
        </form>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Vreme</th>
                    <th>Usluga</th>
                    <th>Frizer</th>
                    <th>Mušterija</th>
                    <th>Status</th>
                    <th>Akcija</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($a = $appointments->fetch_assoc()): ?>
                    <tr>
                        <td><?= date("d.m.Y H:i", strtotime($a['appointment_time'])) ?></td>
                        <td><?= htmlspecialchars($a['service_names']) ?></td>
                        <td>
                            <?php 
                            if (!empty($a['stylist_id']) && isset($stylist_map[$a['stylist_id']])) {
                                echo htmlspecialchars($stylist_map[$a['stylist_id']]);
                            } else {
                                echo 'N/A';
                            }
                            ?>
                        </td>
                        <td>
                            <?php 
                                if (!empty($a['user_first_name'])) {
                                    echo htmlspecialchars($a['user_first_name'] . ' ' . $a['user_last_name']);
                                } else {
                                    echo 'Nije zakazano';
                                }
                            ?>
                        </td>

                        <td>
                            <?php
                                if ($a['status'] === 'available') echo 'Dostupan';
                                elseif ($a['status'] === 'booked') echo 'Rezervisan';
                                elseif ($a['status'] === 'canceled') echo 'Otkazan';
                                else echo htmlspecialchars($a['status']);
                            ?>
                        </td>

                        <td>
                            <a href="?date=<?= urlencode($selected_date) ?>&delete=<?= $a['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Obrisati termin?')">Obriši</a>
                            <button class="btn btn-warning btn-sm btn-cancel" data-id="<?= $a['id'] ?>">Otkaži</button>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <!-- Modal za otkazivanje -->
    <div class="modal fade" id="cancelModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <form id="cancelForm">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">Otkaži termin</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Zatvori">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <input type="hidden" name="appointment_id" id="appointment_id">
              <div class="form-group">
                <label for="reason">Razlog otkazivanja:</label>
                <textarea name="reason" id="reason" class="form-control" required></textarea>
              </div>
            </div>
            <div class="modal-footer">
              <button type="submit" class="btn btn-danger">Pošalji</button>
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Otkaži</button>
            </div>
          </div>
        </form>
      </div>
    </div>

</body>

<script>
$(document).ready(function() {
  $('.btn-cancel').on('click', function(e) {
    e.preventDefault();
    let id = $(this).data('id');
    $('#appointment_id').val(id);
    $('#reason').val('');
    $('#cancelModal').modal('show');
  });

  $('#cancelForm').on('submit', function(e) {
    e.preventDefault();
    $.post('cancel_appointment_ajax.php', $(this).serialize(), function(response) {
      alert(response.message);
      location.reload();
    }, 'json');
  });
});
</script>

</html>
