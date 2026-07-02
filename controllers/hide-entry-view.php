<?php
include '../includes/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $unique_id = $_POST['unique_id'];
    // Correct use of prepared statement
    $stmt = $conn->prepare("UPDATE formdata SET show_entry = '0' WHERE unique_id = :unique_id");
    $stmt->bindParam(':unique_id', $unique_id, PDO::PARAM_STR);
    $stmt->execute();

    // Set success message in session
    session_start();
    $_SESSION['toast_message'] = [
        'type' => 'success',
        'message' => 'Eintrag erfolgreich gelöscht!'
    ];

    // Redirect back to index
    header('Location: ../index.php?entry_hidden=true');
    exit();
}
