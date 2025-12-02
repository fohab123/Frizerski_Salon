<?php
function logAudit($conn, $user_id, $role, $action_type, $entity_type, $entity_id, $message)
{
    $ip = $_SERVER['REMOTE_ADDR'] ?? null;
    $ua = $_SERVER['HTTP_USER_AGENT'] ?? null;

    $stmt = $conn->prepare("INSERT INTO audit_logs 
        (user_id, role, action_type, entity_type, entity_id, message, ip_address, user_agent) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssisss", $user_id, $role, $action_type, $entity_type, $entity_id, $message, $ip, $ua);
    $stmt->execute();
    $stmt->close();
}
