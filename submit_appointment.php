<?php

require_once 'db.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';
require_once 'log_helper.php';
session_start();

include 'navbar.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Zakazivanje Termina</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <div class="container mt-5">

        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            $fullName = $_POST['fullName'];
            $phone = $_POST['phone'];
            $appointmentDate = $_POST['appointmentDate'];
            $stylistId = $_POST['stylist'];
            $serviceIds = $_POST['service'];
            $note = $_POST['note'];
            $salonId = $_POST['salon'];

            $userId = $_SESSION['user_id'];
            $status = 'scheduled';
            $createdAt = date('Y-m-d H:i:s');

            $errors = [];
            $success = false;


            $sql = "INSERT INTO appointments (user_id, salon_id, stylist_id, appointment_time, status, created_at)
            VALUES (?, ?, ?, ?, ?, ?)";
            if ($stmt = $conn->prepare($sql)) {
                $stmt->bind_param("iiisss", $userId, $salonId, $stylistId, $appointmentDate, $status, $createdAt);
                if ($stmt->execute()) {
                    $appointment_id = $conn->insert_id;


                    $sqlServices = "INSERT INTO appointment_services (appointment_id, service_id) VALUES (?, ?)";
                    $stmtServices = $conn->prepare($sqlServices);

                    foreach ($serviceIds as $serviceId) {
                        $stmtServices->bind_param("ii", $appointment_id, $serviceId);
                        if (!$stmtServices->execute()) {
                            $errors[] = "Greška pri dodavanju usluge ID $serviceId: " . $stmtServices->error;
                        }
                    }
                    $stmtServices->close();

                    if (empty($errors)) {
                        $success = true;
                    }
                } else {
                    $errors[] = "Greška pri zakazivanju termina: " . $stmt->error;
                }
                $stmt->close();
            } else {
                $errors[] = "Greška pri pripremi upita za termin: " . $conn->error;
            }

            if ($success) {

                $role = $_SESSION['user']['role'] ?? 'user';

                $message = ucfirst($role) . " je zakazao termin ID $appointment_id za datum $appointmentDate.";
                logAudit($conn, $userId, $role, "ADD_APPOINTMENT", "appointment", $appointment_id, $message);

                sendConfirmationEmail($fullName, $phone, $appointmentDate, $salonId, $stylistId, $serviceIds, $note);
                echo "<div class='alert alert-success'>Termin je uspešno zakazan za izabrane usluge!</div>";
            }

            if (!empty($errors)) {
                foreach ($errors as $error) {
                    echo "<div class='alert alert-danger'>$error</div>";
                }
            }

            $conn->close();
        }


        function sendConfirmationEmail($fullName, $phone, $appointmentDate, $salonId, $stylistId, $serviceIds, $note)
        {
            global $conn;


            $sqlSalon = "SELECT name FROM salons WHERE id = ?";
            $stmtSalon = $conn->prepare($sqlSalon);
            $stmtSalon->bind_param("i", $salonId);
            $stmtSalon->execute();
            $stmtSalon->bind_result($salonName);
            $stmtSalon->fetch();
            $stmtSalon->close();


            $sqlStylist = "SELECT first_name, last_name FROM stylists WHERE id = ?";
            $stmtStylist = $conn->prepare($sqlStylist);
            $stmtStylist->bind_param("i", $stylistId);
            $stmtStylist->execute();
            $stmtStylist->bind_result($stylistFirstName, $stylistLastName);
            $stmtStylist->fetch();
            $stmtStylist->close();


            $serviceNames = [];
            $sqlService = "SELECT name FROM services WHERE id = ?";

            foreach ($serviceIds as $serviceId) {
                $stmtService = $conn->prepare($sqlService);
                $stmtService->bind_param("i", $serviceId);
                $stmtService->execute();
                $stmtService->bind_result($serviceName);
                if ($stmtService->fetch()) {
                    $serviceNames[] = $serviceName;
                }
                $stmtService->close();
            }

            $servicesList = implode(", ", $serviceNames);

            $mailContent = "
        <h2>Detalji Zakazanog Termina</h2>
        <p><strong>Ime i Prezime:</strong> {$fullName}</p>
        <p><strong>Broj Telefona:</strong> {$phone}</p>
        <p><strong>Datum:</strong> {$appointmentDate}</p>
        <p><strong>Salon:</strong> {$salonName}</p>
        <p><strong>Frizer:</strong> {$stylistFirstName} {$stylistLastName}</p>
        <p><strong>Usluge:</strong> {$servicesList}</p>
        <p><strong>Napomena:</strong> {$note}</p>
    ";

            $mail = new PHPMailer(true);

            try {
                $mail->isSMTP();
                $mail->Host = 'sandbox.smtp.mailtrap.io';
                $mail->SMTPAuth = true;
                $mail->Username = '9a77154956fccb';
                $mail->Password = 'bcf7dd0dbb1348';
                $mail->Port = 2525;
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;

                $mail->setFrom('no-reply@tvojdomen.com', 'Frizerski Salon');
                $mail->addAddress('aleksandar.cokic04@gmail.com');

                $mail->isHTML(true);
                $mail->Subject = 'Novi Zakazani Termin';
                $mail->Body    = $mailContent;

                $mail->send();
            } catch (Exception $e) {
                echo "<div class='alert alert-warning'>Nema mogućnosti slanja e-maila. Greška: {$mail->ErrorInfo}</div>";
            }
        }

        ?>

    </div>
</body>

</html>