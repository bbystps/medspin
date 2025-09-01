<?php
include("db_conn.php");

try {
  $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

  $sql = "SELECT 
      id,
      name,
      DATE_FORMAT(STR_TO_DATE(intake_time, '%H:%i:%s'), '%h:%i %p') AS intake_time,
      dosage,
      DATE_FORMAT(time_taken, '%b %d, %Y %h:%i %p') AS time_taken
  FROM history
  WHERE time_taken >= NOW() - INTERVAL 7 DAY
  ORDER BY id DESC";


  $stmt = $pdo->prepare($sql);
  $stmt->execute();
  $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

  echo json_encode($data);
} catch (PDOException $e) {
  die(json_encode(["error" => $e->getMessage()]));
}
