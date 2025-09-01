<?php
include("db_conn.php");

header('Content-Type: application/json');

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $pdo->query("
    SELECT 
        id, name, dosage, image,
        DATE_FORMAT(CAST(intake_time AS TIME), '%h:%i %p') AS formatted_time
    FROM medicine
    ORDER BY
        CASE 
            WHEN CAST(intake_time AS TIME) >= CURTIME() THEN 0
            ELSE 1
        END,
        CAST(intake_time AS TIME) ASC
    ");

    $medicines = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($medicines);
} catch (Exception $e) {
    error_log('Error: ' . $e->getMessage());
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
