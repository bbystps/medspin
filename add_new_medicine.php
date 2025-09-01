<?php
include("db_conn.php");
header('Content-Type: application/json');

try {
  $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

  // Check required fields
  if (!isset($_POST['medicine_name'], $_POST['dosage'], $_POST['intake_time'])) {
    echo json_encode(['status' => 'error', 'message' => 'Missing required fields']);
    exit();
  }

  $medicine_name = $_POST['medicine_name'];
  $dosage = $_POST['dosage'];
  $rawIntakeTime = $_POST['intake_time'];
  $intake_time = date('H:i:s', strtotime($rawIntakeTime));

  // Handle file upload
  $imagePath = ''; // default

  if (isset($_FILES['medicine_image']) && $_FILES['medicine_image']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = 'img/';
    if (!is_dir($uploadDir)) {
      mkdir($uploadDir, 0777, true);
    }

    $tmpFile = $_FILES['medicine_image']['tmp_name'];
    $originalName = basename($_FILES['medicine_image']['name']);
    $ext = pathinfo($originalName, PATHINFO_EXTENSION);
    $newName = uniqid('med_') . '.' . $ext;
    $destination = $uploadDir . $newName;

    if (move_uploaded_file($tmpFile, $destination)) {
      $imagePath = $destination;
    } else {
      echo json_encode(['status' => 'error', 'message' => 'Failed to upload image']);
      exit();
    }
  }

  // Insert into medicine table
  $stmt = $pdo->prepare("INSERT INTO medicine (name, dosage, intake_time, image) 
                         VALUES (:name, :dosage, :intake_time, :image)");
  $stmt->execute([
    ':name' => $medicine_name,
    ':dosage' => $dosage,
    ':intake_time' => $intake_time,
    ':image' => $imagePath
  ]);

  echo json_encode(['status' => 'success', 'message' => 'Medicine added successfully']);
} catch (Exception $e) {
  error_log("Error: " . $e->getMessage());
  echo json_encode(['status' => 'error', 'message' => 'Failed to add medicine']);
}
