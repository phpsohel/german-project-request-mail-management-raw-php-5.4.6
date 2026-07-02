<?php
include '../includes/database.php';

// Check if salesID parameter exists
if (isset($_GET['salesID'])) {
    $unique_id = $_GET['salesID'];
    
    try {
        $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Prepare and execute delete statement
        $stmt = $conn->prepare("DELETE FROM formdata WHERE unique_id = :unique_id");
        $stmt->bindParam(':unique_id', $unique_id);
        $stmt->execute();
        
        // Set success message in session to display after redirect
        session_start();
        $_SESSION['toast_message'] = [
            'type' => 'success',
            'message' => 'Eintrag erfolgreich gelöscht!'
        ];
        
    } catch (PDOException $e) {
        // Set error message in session
        session_start();
        $_SESSION['toast_message'] = [
            'type' => 'error',
            'message' => 'Fehler beim Löschen des Eintrags: ' . $e->getMessage()
        ];
    }
} else {
    session_start();
    $_SESSION['toast_message'] = [
        'type' => 'error',
        'message' => 'Keine ID zum Löschen angegeben'
    ];
}

// Redirect back to index
header('Location: ../index.php?deleted=true');
exit();
?>