<?php
require __DIR__ . '/../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['salesID'])) {
    $unique_id = $_GET['salesID'];

    include '../includes/database.php';

    try {
        $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Fetch the entry from database
        $stmt = $conn->prepare("SELECT * FROM formdata WHERE unique_id = :unique_id");
        $stmt->bindParam(':unique_id', $unique_id);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $entry = $stmt->fetch(PDO::FETCH_ASSOC);

            // Send email notification with all entry data
            $mail = new PHPMailer(true);
            $mail->CharSet = 'UTF-8';
            $mail->Encoding = 'base64';
            try {
                $mail->isSMTP();
                $mail->Host       = $mail_host;
                $mail->SMTPAuth   = true;
                $mail->Username   = $mail_username;
                $mail->Password   = $mail_password;
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port       = $mail_port;

                // Recipients
                $mail->setFrom($mail_sentfrom, 'Formular Entry Data');
                $mail->addAddress($mail_setaddress, 'Formular Admin');
                $mail->addReplyTo($entry['email'], $entry['sales']);

                // Load email template
                $emailTemplate = include '../includes/send_mail.php';

                // Content
                $mail->isHTML(true);
                $mail->Subject = 'AUFZEICHNUNGEN ZUM EINTRAG - Referenz-ID: ' . $unique_id;
                $mail->Body    = $emailTemplate->getHTML(
                    $entry['unique_id'],
                    $entry['sales'],
                    $entry['phone'],
                    $entry['email'],
                    $entry['compamy_2'],
                    $entry['brand'],
                    $entry['product_type'],
                    $entry['prod_label'],
                    $entry['number_of_takes'],
                    $entry['borad_cast_start'],
                    $entry['broadcast_time'],
                    $entry['date_kr_broadcast'],
                    $entry['time_kr_broadcast'],
                    $entry['broadcast_area'],
                    $entry['additional_elements'],
                    $entry['Integration'],
                    $entry['breif_text'],
                    $entry['online_integration'],
                    $entry['contact_person_mail'],
                    $entry['uki_invoice'],
                    $entry['contact_person_production'],
                    $entry['APs_phone'],
                    $entry['position'],
                    $entry['contact_person_avilibility'],
                    $entry['gender'],
                    $entry['url'],
                    $entry['element_length'],
                    $entry['add_elements2'],
                    $entry['speaker_request'],
                    $entry['oton_integration'],
                    $entry['decision'],
                    $entry['online_form'],
                    $entry['weeks_duration'],
                    $entry['notes']
                );
                $mail->AltBody = $emailTemplate->getPlainText(
                    $entry['unique_id'],
                    $entry['sales'],
                    $entry['phone'],
                    $entry['email'],
                    $entry['compamy_2'],
                    $entry['brand'],
                    $entry['product_type'],
                    $entry['prod_label'],
                    $entry['number_of_takes'],
                    $entry['borad_cast_start'],
                    $entry['broadcast_time'],
                    $entry['date_kr_broadcast'],
                    $entry['time_kr_broadcast'],
                    $entry['broadcast_area'],
                    $entry['additional_elements'],
                    $entry['Integration'],
                    $entry['breif_text'],
                    $entry['online_integration'],
                    $entry['contact_person_mail'],
                    $entry['uki_invoice'],
                    $entry['contact_person_production'],
                    $entry['APs_phone'],
                    $entry['position'],
                    $entry['contact_person_avilibility'],
                    $entry['gender'],
                    $entry['url'],
                    $entry['element_length'],
                    $entry['add_elements2'],
                    $entry['speaker_request'],
                    $entry['oton_integration'],
                    $entry['decision'],
                    $entry['online_form'],
                    $entry['weeks_duration'],
                    $entry['notes']
                );

                if ($mail->send()) {
                    header("Location: ../index.php?sent_to=$unique_id");
                    exit();
                } else {
                    echo json_encode([
                        'status' => 'error',
                        'message' => 'Email konnte nicht versendet werden.'
                    ]);
                }
            } catch (Exception $e) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Mailer Error: ' . $e->getMessage()
                ]);
            }
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Eintrag mit dieser ID wurde nicht gefunden.'
            ]);
        }
    } catch (PDOException $e) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Datenbankfehler: ' . $e->getMessage()
        ]);
    }
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Ungültige Anfrage.'
    ]);
}