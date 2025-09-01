<?php
header('Content-Type: application/json');

require 'db_conn.php'; // should set $host, $dbname, $username, $password (or $pdo)

try {
  $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

  // Get the single/most-recent email row
  $stmt = $pdo->query("SELECT send_to FROM email ORDER BY id DESC LIMIT 1");
  $row  = $stmt->fetch();

  echo json_encode(['email' => $row ? $row['send_to'] : null]);
} catch (Throwable $e) {
  error_log('get_email.php error: ' . $e->getMessage());
  http_response_code(500);
  echo json_encode(['error' => true, 'message' => 'Server error']);
}
