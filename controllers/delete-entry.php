<?php
include '../includes/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $unique_id = $_POST['unique_id'] ?? null;
    if (!$unique_id) {
        echo json_encode(['status'=>'error','message'=>'Unique ID missing']);
        exit();
    }

    try {
        $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);

        $stmt = $conn->prepare("UPDATE formdata SET show_entry = 0 WHERE unique_id = :unique_id");
        $stmt->execute([':unique_id' => $unique_id]);

        session_start();
        $_SESSION['toast_message'] = [
            'type' => 'success',
            'message' => 'Entry successfully hidden!'
        ];

        header('Location: ../index.php?entry_hidden=true');
        exit();
    } catch(PDOException $e){
        echo json_encode(['status'=>'error','message'=>'Database error: '.$e->getMessage()]);
    }
}