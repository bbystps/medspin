<?php
include("db_conn.php");

header('Content-Type: application/json');

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Get all medicines sorted by intake_time
    $stmt = $pdo->query("
    SELECT 
        id, name, dosage, image,
        DATE_FORMAT(intake_time, '%m/%d/%y %W %l:%i%p') AS formatted_time
    FROM medicine
    ORDER BY intake_time ASC
    ");

    $medicines = $stmt->fetchAll(PDO::FETCH_ASSOC);

    header('Content-Type: application/json');
    echo json_encode($medicines);
} catch (Exception $e) {
    error_log("Error: " . $e->getMessage());
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
