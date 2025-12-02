<?php
require_once 'db.php';

if (!isset($_GET['salon_id'])) {
    echo json_encode([]);
    exit;
}

$salon_id = intval($_GET['salon_id']);

$sql = "SELECT id, first_name, last_name FROM stylists WHERE salon_id = $salon_id AND is_active = 1";
$result = $conn->query($sql);

$stylists = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $stylists[] = [
            'id' => $row['id'],
            'name' => $row['first_name'] . ' ' . $row['last_name']
        ];
    }
}

header('Content-Type: application/json');
echo json_encode($stylists);
