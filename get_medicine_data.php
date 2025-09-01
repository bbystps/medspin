<?php
include("db_conn.php");

header('Content-Type: application/json');

if (!isset($_GET['id'])) {
  echo json_encode(['status' => 'error', 'message' => 'Missing medicine ID']);
  exit;
}

$medicineId = $_GET['id'];
// $medicineId = 8;

try {
  $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

  // Use prepared statement to prevent SQL injection
  $stmt = $pdo->prepare("
      SELECT 
          id, name, dosage, image,
          DATE_FORMAT(CAST(intake_time AS TIME), '%H:%i') AS formatted_time
      FROM medicine
      WHERE id = :id
  ");


  $stmt->execute(['id' => $medicineId]);
  $medicine = $stmt->fetch(PDO::FETCH_ASSOC);

  if ($medicine) {
    echo json_encode($medicine);
  } else {
    echo json_encode(['status' => 'error', 'message' => 'Medicine not found']);
  }
} catch (Exception $e) {
  error_log("Error: " . $e->getMessage());
  echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
