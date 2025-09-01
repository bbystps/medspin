<?php
include("db_conn.php");

header('Content-Type: application/json');

try {
    // Create PDO instance
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Check if required fields are present
    if (!isset($_POST['pill_name1'], $_POST['dosage1'], $_POST['instruction1'], 
              $_POST['pill_name2'], $_POST['dosage2'], $_POST['instruction2'])) {
        echo json_encode(['status' => 'error', 'message' => 'Missing required fields']);
        exit();
    }

    // Retrieve values from POST request
    $pill_name1 = $_POST['pill_name1'];
    $dosage1 = $_POST['dosage1'];
    $instruction1 = $_POST['instruction1'];

    $pill_name2 = $_POST['pill_name2'];
    $dosage2 = $_POST['dosage2'];
    $instruction2 = $_POST['instruction2'];

    // Prepare update queries
    $sql1 = "UPDATE pillbox SET pill_name = :pill_name, dosage = :dosage, instruction = :instruction WHERE id = 1";
    $sql2 = "UPDATE pillbox SET pill_name = :pill_name, dosage = :dosage, instruction = :instruction WHERE id = 2";

    // Execute first update
    $stmt1 = $pdo->prepare($sql1);
    $stmt1->execute([
        ':pill_name' => $pill_name1,
        ':dosage' => $dosage1,
        ':instruction' => $instruction1
    ]);

    // Execute second update
    $stmt2 = $pdo->prepare($sql2);
    $stmt2->execute([
        ':pill_name' => $pill_name2,
        ':dosage' => $dosage2,
        ':instruction' => $instruction2
    ]);

    echo json_encode(['status' => 'success', 'message' => 'Medicine details updated successfully']);

} catch (Exception $e) {
    error_log("Error: " . $e->getMessage());
    echo json_encode(['status' => 'error', 'message' => 'Failed to update medicine details']);
}
?>
