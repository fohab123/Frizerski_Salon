<?php
require_once 'db.php';

if (!isset($_GET['salon_id'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Salon ID nije prosleđen.']);
    exit;
}

$salonId = intval($_GET['salon_id']);

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(['error' => 'Greška u konekciji.']);
    exit;
}

$sql = "SELECT id, name 
        FROM services 
        WHERE salon_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $salonId);
$stmt->execute();
$result = $stmt->get_result();

$services = [];
while ($row = $result->fetch_assoc()) {
    $services[] = $row;
}

header('Content-Type: application/json');
echo json_encode($services);
