<?php
session_start();
require_once 'db.php';


$fullName = isset($_SESSION['user']['first_name'], $_SESSION['user']['last_name']) ? $_SESSION['user']['first_name'] . ' ' . $_SESSION['user']['last_name'] : '';
$phone = $_SESSION['user']['phone'] ?? '';


$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


$sql = "SELECT id, first_name, last_name FROM stylists";
$result = $conn->query($sql);


$sqlSalons = "SELECT id, name FROM salons";
$resultSalons = $conn->query($sqlSalons);


$sqlServices = "SELECT id, name FROM services";
$resultServices = $conn->query($sqlServices);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zakazivanje Termina</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>

<body>

    <?php include_once 'navbar.php'; ?>

    <div class="container my-5">
        <h2>Zakazivanje Termina</h2>
        <form method="POST" action="submit_appointment.php">

            <!-- Ime i prezime -->
            <div class="form-group">
                <label for="fullName">Ime i Prezime</label>
                <input type="text" id="fullName" name="fullName" class="form-control" placeholder="Unesite ime i prezime" required>
            </div>

            <!-- Broj telefona -->
            <div class="form-group">
                <label for="phone">Broj Telefona</label>
                <input type="tel" id="phone" name="phone" class="form-control" placeholder="Unesite broj telefona" required>
            </div>


            <!-- Dugme za automatsko popunjavanje -->
            <button type="button" class="btn btn-info mb-3" onclick="autoFillUserData()" title="Popuni moje podatke">
                Popuni moje podatke
            </button>

            <div class="form-group">
                <label for="appointmentDate">Datum i Vreme</label>
                <input type="text" id="appointmentDate" name="appointmentDate" class="form-control" placeholder="Odaberite datum i vreme" required>
            </div>

            <div class="form-group">
                <label for="salon">Izaberite salon</label>
                <select id="salon" name="salon" class="form-control" required>
                    <option value="" selected disabled>Izaberite salon</option>
                    <?php
                    if ($resultSalons->num_rows > 0) {
                        while ($row = $resultSalons->fetch_assoc()) {
                            echo "<option value='{$row['id']}'>{$row['name']}</option>";
                        }
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label for="stylist">Izaberite frizera</label>
                <select id="stylist" name="stylist" class="form-control" required>
                    <option value="" selected disabled>Izaberite frizera</option>
                    <?php
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "<option value='{$row['id']}'>{$row['first_name']} {$row['last_name']}</option>";
                        }
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label for="service">Izaberite usluge</label>
                <select id="service" name="service[]" class="form-control" multiple required>
                    <option value="" disabled>Prvo izaberite salon</option>
                </select>
                <small class="form-text text-muted">Držite Ctrl (Cmd na Macu) za izbor više usluga.</small>
            </div>


            <div class="form-group">
                <label for="note">Napomena</label>
                <textarea id="note" name="note" class="form-control" rows="4" placeholder="Napomena (opciono)"></textarea>
            </div>

            <button type="submit" class="btn btn-primary">Zakazi Termin</button>
        </form>
    </div>

    <!-- Skripte -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    <script>

        flatpickr("#appointmentDate", {
            enableTime: true,
            dateFormat: "Y-m-d H:i",
            minDate: "today",
            time_24hr: true
        });

        const userData = {
            fullName: <?= json_encode($fullName) ?>,
            phone: <?= json_encode($phone) ?>
        };

        function autoFillUserData() {
            if (userData.fullName) {
                document.getElementById("fullName").value = userData.fullName;
            }
            if (userData.phone) {
                document.getElementById("phone").value = userData.phone;
            }
        }


        document.getElementById('salon').addEventListener('change', function() {
            const salonId = this.value;


            fetch('get_services_by_salon.php?salon_id=' + salonId)
                .then(response => response.json())
                .then(data => {
                    const serviceSelect = document.getElementById('service');
                    serviceSelect.innerHTML = '';

                    if (data.length > 0) {
                        data.forEach(service => {
                            const option = document.createElement('option');
                            option.value = service.id;
                            option.textContent = service.name;
                            serviceSelect.appendChild(option);
                        });
                    } else {
                        const option = document.createElement('option');
                        option.textContent = 'Nema dostupnih usluga za ovaj salon';
                        option.disabled = true;
                        serviceSelect.appendChild(option);
                    }
                })
                .catch(error => {
                    console.error('Greška pri preuzimanju usluga:', error);
                });




            fetch('get_stylists_by_salon.php?salon_id=' + salonId)
                .then(response => response.json())
                .then(data => {
                    const stylistSelect = document.getElementById('stylist');
                    stylistSelect.innerHTML = '';

                    if (data.length > 0) {
                        const defaultOption = document.createElement('option');
                        defaultOption.textContent = 'Izaberite frizera';
                        defaultOption.disabled = true;
                        defaultOption.selected = true;
                        stylistSelect.appendChild(defaultOption);

                        data.forEach(stylist => {
                            const option = document.createElement('option');
                            option.value = stylist.id;
                            option.textContent = stylist.name;
                            stylistSelect.appendChild(option);
                        });
                    } else {
                        const option = document.createElement('option');
                        option.textContent = 'Nema dostupnih frizera za ovaj salon';
                        option.disabled = true;
                        stylistSelect.appendChild(option);
                    }
                })
                .catch(error => {
                    console.error('Greška pri preuzimanju frizera:', error);
                });
        });
    </script>


</body>

</html>