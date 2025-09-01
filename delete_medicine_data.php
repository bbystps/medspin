<?php
include("db_conn.php");

header('Content-Type: application/json');

if (!isset($_POST['delete_medicine_id'])) {
  echo json_encode(['status' => 'error', 'message' => 'Missing medicine ID']);
  exit;
}

$medicineId = $_POST['delete_medicine_id'];

try {
  $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

  // (Optional) check if medicine exists first
  $check = $pdo->prepare("SELECT image FROM medicine WHERE id = :id");
  $check->execute(['id' => $medicineId]);
  $medicine = $check->fetch(PDO::FETCH_ASSOC);

  if (!$medicine) {
    echo json_encode(['status' => 'error', 'message' => 'Medicine not found']);
    exit;
  }

  // Delete medicine record
  $stmt = $pdo->prepare("DELETE FROM medicine WHERE id = :id");
  $stmt->execute(['id' => $medicineId]);

  // (Optional) If you want to delete the medicine image from server
  if (!empty($medicine['image']) && file_exists($medicine['image'])) {
    unlink($medicine['image']);  // remove file
  }

  echo json_encode(['status' => 'success', 'message' => 'Medicine deleted successfully']);
} catch (Exception $e) {
  error_log("Error: " . $e->getMessage());
  echo json_encode(['status' => 'error', 'message' => 'Failed to delete medicine']);
}
