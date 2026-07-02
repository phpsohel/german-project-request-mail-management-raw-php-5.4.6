<?php

require __DIR__ . '/../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Generate a unique ID
    $unique_id = rand(100000, 999999);

    // Get all form data
    $sales = $_POST['sales'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $compamy_2 = $_POST['compamy_2'];
    $brand = $_POST['brand'];
    $product_type = $_POST['product_type'];
    $prod_label = $_POST['prod_label'];
    $number_of_takes = $_POST['number_of_takes'];
    $borad_cast_start = $_POST['borad_cast_start'];
    $broadcast_time = $_POST['broadcast_time'];
    $date_kr_broadcast = $_POST['date_kr_broadcast'];
    $time_kr_broadcast = $_POST['time_kr_broadcast'];
    $broadcast_area = $_POST['broadcast_area'];
    $additional_elements = $_POST['additional_elements'];
    $Integration = $_POST['Integration'];
    $breif_text = $_POST['breif_text'];
    $online_integration = $_POST['online_integration'];

    include '../includes/database.php';

    try {
        $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Prepare SQL statement
        $sql = "INSERT INTO formdata (
            unique_id, sales, phone, email, compamy_2, brand, product_type, 
            prod_label, number_of_takes, borad_cast_start, broadcast_time, date_kr_broadcast, 
            time_kr_broadcast, broadcast_area, additional_elements, Integration, breif_text, 
            online_integration
        ) VALUES (
            :unique_id, :sales, :phone, :email, :compamy_2, :brand, :product_type, 
            :prod_label, :number_of_takes, :borad_cast_start, :broadcast_time, :date_kr_broadcast, 
            :time_kr_broadcast, :broadcast_area, :additional_elements, :Integration, :breif_text, 
            :online_integration
        )";

        $stmt = $conn->prepare($sql);

        // Bind parameters
        $stmt->bindParam(':unique_id', $unique_id);
        $stmt->bindParam(':sales', $sales);
        $stmt->bindParam(':phone', $phone);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':compamy_2', $compamy_2);
        $stmt->bindParam(':brand', $brand);
        $stmt->bindParam(':product_type', $product_type);
        $stmt->bindParam(':prod_label', $prod_label);
        $stmt->bindParam(':number_of_takes', $number_of_takes);
        $stmt->bindParam(':borad_cast_start', $borad_cast_start);
        $stmt->bindParam(':broadcast_time', $broadcast_time);
        $stmt->bindParam(':date_kr_broadcast', $date_kr_broadcast);
        $stmt->bindParam(':time_kr_broadcast', $time_kr_broadcast);
        $stmt->bindParam(':broadcast_area', $broadcast_area);
        $stmt->bindParam(':additional_elements', $additional_elements);
        $stmt->bindParam(':Integration', $Integration);
        $stmt->bindParam(':breif_text', $breif_text);
        $stmt->bindParam(':online_integration', $online_integration);

        // Execute the statement
        $stmt->execute();

        // Send email notification
        $mail = new PHPMailer(true);
        $mail->CharSet = 'UTF-8';
        $mail->Encoding = 'base64';

        try {
            // Include database variables (make sure they're in scope)
            include '../includes/database.php';

            // Server settings from database.php
            $mail->isSMTP();
            $mail->Host       = $mail_host;
            $mail->SMTPAuth   = true;
            $mail->Username   = $mail_username;
            $mail->Password   = $mail_password;
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // Changed for port 587
            $mail->Port       = $mail_port;

            // Recipients
            $mail->setFrom($mail_sentfrom, 'Formular Notification');
            $mail->addAddress($mail_entryaddress, 'Formular Admin');
            $mail->addReplyTo($email, $sales);

            // Load email template
            $emailTemplate = include '../includes/mail_on_entry.php';

            // Content
            $mail->isHTML(true);
            $mail->Subject = 'Neuer Eintrag erstellt - Referenz-ID: ' . $unique_id;
            $mail->Body    = $emailTemplate->getHTML(
                $unique_id,
                $sales,
                $brand,
                $product_type,
                $phone,
                $email,
                $borad_cast_start,
                $broadcast_time,
                $broadcast_area,
                $additional_elements,
                $breif_text
            );
            $mail->AltBody = $emailTemplate->getPlainText(
                $unique_id,
                $sales,
                $brand,
                $product_type,
                $phone,
                $email,
                $borad_cast_start,
                $broadcast_time,
                $broadcast_area,
                $additional_elements,
                $breif_text
            );

            $mail->send();
            header("Location: ../edit-entry.php?salesID=$unique_id");
            exit();
        } catch (Exception $e) {
            error_log("Message could not be sent. Mailer Error: {$mail->ErrorInfo}");
            echo json_encode([
                'status' => 'error',
                'message' => 'Email could not be sent. Please try again later.'
            ]);
            exit();
        }

        echo 'Waiting for mail...';
        exit();
    } catch (PDOException $e) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Database error: ' . $e->getMessage()
        ]);
    }

    $conn = null;
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Form not submitted.'
    ]);
}
