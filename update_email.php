<?php
header('Content-Type: application/json');
require 'db_conn.php'; // must define $pdo or connection

try {

  $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

  if (!isset($_POST['email']) || empty($_POST['email'])) {
    echo json_encode(['success' => false, 'message' => 'Email is required']);
    exit;
  }

  $newEmail = trim($_POST['email']);

  // Basic validation
  if (!filter_var($newEmail, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Invalid email format']);
    exit;
  }

  // Update row (assume only 1 row, id=1)
  $stmt = $pdo->prepare("UPDATE email SET send_to = :email WHERE id = 1");
  $stmt->execute([':email' => $newEmail]);

  echo json_encode(['success' => true]);
} catch (Throwable $e) {
  error_log("update_email.php error: " . $e->getMessage());
  echo json_encode(['success' => false, 'message' => 'Server error']);
}
