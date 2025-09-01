<?php
include("db_conn.php");
header('Content-Type: application/json');

try {
  $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

  // Check required fields
  if (!isset($_POST['edit_medicine_id'], $_POST['edit_medicine_name'], $_POST['edit_dosage'], $_POST['edit_intake_time'])) {
    echo json_encode(['status' => 'error', 'message' => 'Missing required fields']);
    exit();
  }

  $id = $_POST['edit_medicine_id'];
  $medicine_name = $_POST['edit_medicine_name'];
  $dosage = $_POST['edit_dosage'];
  $rawIntakeTime = $_POST['edit_intake_time'];
  $intake_time = date('H:i:s', strtotime($rawIntakeTime));
  // $existing_image = $_POST['edit_medicine_image'] ?? ''; // Hidden input field from form
  $existing_image = $_POST['existing_image_path'] ?? '';

  $imagePath = $existing_image;

  // If a new image is uploaded
  if (isset($_FILES['edit_medicine_image']) && $_FILES['edit_medicine_image']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = 'img/';
    if (!is_dir($uploadDir)) {
      mkdir($uploadDir, 0777, true);
    }

    $tmpFile = $_FILES['edit_medicine_image']['tmp_name'];
    $originalName = basename($_FILES['edit_medicine_image']['name']);
    $ext = pathinfo($originalName, PATHINFO_EXTENSION);
    $newName = uniqid('med_') . '.' . $ext;
    $destination = $uploadDir . $newName;

    if (move_uploaded_file($tmpFile, $destination)) {
      // Optionally delete the old image
      if (!empty($existing_image) && file_exists($existing_image)) {
        unlink($existing_image);
      }

      $imagePath = $destination;
    } else {
      echo json_encode(['status' => 'error', 'message' => 'Failed to upload new image']);
      exit();
    }
  }

  // Update the medicine record
  $stmt = $pdo->prepare("
    UPDATE medicine 
    SET name = :name, dosage = :dosage, intake_time = :intake_time, image = :image
    WHERE id = :id
  ");

  $stmt->execute([
    ':name' => $medicine_name,
    ':dosage' => $dosage,
    ':intake_time' => $intake_time,
    ':image' => $imagePath,
    ':id' => $id
  ]);

  echo json_encode(['status' => 'success', 'message' => 'Medicine updated successfully']);
} catch (Exception $e) {
  error_log("Error: " . $e->getMessage());
  echo json_encode(['status' => 'error', 'message' => 'Failed to update medicine']);
}
