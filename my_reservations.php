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
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>

<body>

    <?php include_once 'navbar.php'; ?>

    <div class="container mt-5">
        <h2>Dobrodošli, <?= $_SESSION['email'] ?></h2>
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
                        <th>Usluge</th>
                        <th>Cena</th>
                        <th>Status</th>
                        <th>Akcija</th>
                    </tr>
                </thead>
                <tbody>

                <?php while ($row = $result->fetch_assoc()): 
    $appointmentId = $row['id'];


    $sqlServices = "SELECT s.name, s.price 
                    FROM appointment_services aps
                    JOIN services s ON aps.service_id = s.id
                    WHERE aps.appointment_id = ?";
    $stmtServices = $conn->prepare($sqlServices);
    $stmtServices->bind_param("i", $appointmentId);
    $stmtServices->execute();
    $resultServices = $stmtServices->get_result();

    $servicesList = [];
    $totalPrice = 0;
    while ($serviceRow = $resultServices->fetch_assoc()) {
        $servicesList[] = htmlspecialchars($serviceRow['name']);
        $totalPrice += floatval($serviceRow['price']);
    }
    $servicesText = implode(', ', $servicesList);

    $appointmentTime = strtotime($row['appointment_time']);
    $now = time();
    $timeDiffInSeconds = $appointmentTime - $now;
    $canCancel = $timeDiffInSeconds > 3600 && $row['status'] == 'scheduled';
?>
<tr>
    <td><?= htmlspecialchars($row['salon_name']) ?></td>
    <td><?= htmlspecialchars($row['first_name'] . ' ' . $row['last_name']) ?></td>
    <td><?= htmlspecialchars(date("d.m.Y H:i", $appointmentTime)) ?></td>
    <td><?= $servicesText ?></td> <!-- Sve usluge u jednoj ćeliji -->
    <td><?= number_format($totalPrice, 2) ?> RSD</td> <!-- Ukupna cena -->
    <td><?= htmlspecialchars(ucfirst($row['status'])) ?></td>
    <td>
        <?php if ($canCancel && ($role == 'admin' || $row['user_id'] == $user_id)): ?>
            <button
                class="btn btn-danger cancel-btn"
                data-appointment-id="<?= $row['id'] ?>"
            >
                Otkaži
            </button>
        <?php else: ?>
            <button class="btn btn-secondary" disabled>Ne može se otkazati</button>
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

<!-- Cancel Appointment Modal -->
<!-- Cancel Appointment Modal -->
<div class="modal fade" id="cancelModal" tabindex="-1" aria-labelledby="cancelModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form id="cancelForm">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="cancelModalLabel">Potvrdi otkazivanje termina</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Zatvori"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="appointment_id" id="modal_appointment_id">
          <div class="mb-3">
            <label for="reason" class="form-label">Razlog otkazivanja</label>
            <textarea class="form-control" id="reason" name="reason" required></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Nazad</button>
          <button type="submit" class="btn btn-danger">Potvrdi otkazivanje</button>
        </div>
      </div>
    </form>
  </div>
</div>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).ready(function(){
    var cancelModal = new bootstrap.Modal(document.getElementById('cancelModal'));

    $('.cancel-btn').click(function(){
        var appointmentId = $(this).data('appointment-id');
        $('#modal_appointment_id').val(appointmentId);
        $('#reason').val('');
        cancelModal.show();
    });

    $('#cancelForm').submit(function(e){
        e.preventDefault();

        var appointmentId = $('#modal_appointment_id').val();
        var reason = $('#reason').val().trim();

        if(reason.length === 0){
            alert('Molimo unesite razlog otkazivanja.');
            return;
        }

        $.ajax({
            url: 'cancel_appointment_user.php',
            type: 'POST',
            dataType: 'json',
            data: {
                appointment_id: appointmentId,
                reason: reason
            },
            success: function(response){
                alert(response.message);
                cancelModal.hide();
                location.reload();
            },
            error: function(){
                alert('Greška prilikom slanja zahteva.');
            }
        });
    });
});
</script>


</body>

</html>