<?php

require __DIR__ . '/../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $unique_id = $_POST['unique_id'];
    
    include '../includes/database.php';

    try {
        $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $sql = "UPDATE formdata SET 
            sales = :sales,
            phone = :phone,
            email = :email,
            compamy_2 = :compamy_2,
            brand = :brand,
            product_type = :product_type,
            prod_label = :prod_label,
            number_of_takes = :number_of_takes,
            borad_cast_start = :borad_cast_start,
            broadcast_time = :broadcast_time,
            date_kr_broadcast = :date_kr_broadcast,
            time_kr_broadcast = :time_kr_broadcast,
            broadcast_area = :broadcast_area,
            additional_elements = :additional_elements,
            Integration = :Integration,
            breif_text = :breif_text,
            online_integration = :online_integration,
            contact_person_mail = :contact_person_mail,
            uki_invoice = :uki_invoice,
            contact_person_production = :contact_person_production,
            APs_phone = :APs_phone,
            position = :position,
            contact_person_avilibility = :contact_person_avilibility,
            gender = :gender,
            url = :url,
            element_length = :element_length,
            add_elements2 = :add_elements2,
            speaker_request = :speaker_request,
            oton_integration = :oton_integration,
            decision = :decision,
            online_form = :online_form,
            weeks_duration = :weeks_duration,
            notes = :notes
        WHERE unique_id = :unique_id";

        $stmt = $conn->prepare($sql);

        // Parameter binden
        $stmt->bindParam(':unique_id', $unique_id);
        $stmt->bindParam(':sales', $_POST['sales']);
        $stmt->bindParam(':phone', $_POST['phone']);
        $stmt->bindParam(':email', $_POST['email']);
        $stmt->bindParam(':compamy_2', $_POST['compamy_2']);
        $stmt->bindParam(':brand', $_POST['brand']);
        $stmt->bindParam(':product_type', $_POST['product_type']);
        $stmt->bindParam(':prod_label', $_POST['prod_label']);
        $stmt->bindParam(':number_of_takes', $_POST['number_of_takes']);
        $stmt->bindParam(':borad_cast_start', $_POST['borad_cast_start']);
        $stmt->bindParam(':broadcast_time', $_POST['broadcast_time']);
        $stmt->bindParam(':date_kr_broadcast', $_POST['date_kr_broadcast']);
        $stmt->bindParam(':time_kr_broadcast', $_POST['time_kr_broadcast']);
        $stmt->bindParam(':broadcast_area', $_POST['broadcast_area']);
        $stmt->bindParam(':additional_elements', $_POST['additional_elements']);
        $stmt->bindParam(':Integration', $_POST['Integration']);
        $stmt->bindParam(':breif_text', $_POST['breif_text']);
        $stmt->bindParam(':online_integration', $_POST['online_integration']);
        $stmt->bindParam(':contact_person_mail', $_POST['contact_person_mail']);
        $stmt->bindParam(':uki_invoice', $_POST['uki_invoice']);
        $stmt->bindParam(':contact_person_production', $_POST['contact_person_production']);
        $stmt->bindParam(':APs_phone', $_POST['APs_phone']);
        $stmt->bindParam(':position', $_POST['position']);
        $stmt->bindParam(':contact_person_avilibility', $_POST['contact_person_avilibility']);
        $stmt->bindParam(':gender', $_POST['gender']);
        $stmt->bindParam(':url', $_POST['url']);
        $stmt->bindParam(':element_length', $_POST['element_length']);
        $stmt->bindParam(':add_elements2', $_POST['add_elements2']);
        $stmt->bindParam(':speaker_request', $_POST['speaker_request']);
        $stmt->bindParam(':oton_integration', $_POST['oton_integration']);
        
        // Checkbox-Wert behandeln
        $decision = '';
        if (isset($_POST['decision'])) {
            if (is_array($_POST['decision'])) {
                $decision = implode(", ", $_POST['decision']);
            } else {
                $decision = $_POST['decision'];
            }
        }
        $stmt->bindParam(':decision', $decision);
        
        $stmt->bindParam(':online_form', $_POST['online_form']);
        $stmt->bindParam(':weeks_duration', $_POST['weeks_duration']);
        $stmt->bindParam(':notes', $_POST['notes']);

        // Ausf���hren
        $stmt->execute();

        // After successful update, send email notification
        $mail = new PHPMailer(true);
        $mail->CharSet = 'UTF-8';
        $mail->Encoding = 'base64';
        try {
            $mail->isSMTP();
            $mail->Host       = $mail_host;
            $mail->SMTPAuth   = true;
            $mail->Username   = $mail_username;
            $mail->Password   = $mail_password;
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // For port 587
            $mail->Port       = $mail_port;

            // Recipients
            $mail->setFrom($mail_sentfrom, 'Formular Update Notification');
            $mail->addAddress($mail_editaddress, 'Formular Admin');
            $mail->addReplyTo($_POST['email'], $_POST['sales']);

            // Load email template
            $emailTemplate = include '../includes/mail_after_edit.php';

            // Content
            $mail->isHTML(true);
            $mail->Subject = 'Eintrag aktualisiert - Referenz-ID: ' . $unique_id;
            $mail->Body    = $emailTemplate->getHTML(
                $unique_id,
                $_POST['sales'],
                $_POST['phone'],
                $_POST['email'],
                $_POST['compamy_2'],
                $_POST['brand'],
                $_POST['product_type'],
                $_POST['prod_label'],
                $_POST['number_of_takes'],
                $_POST['borad_cast_start'],
                $_POST['broadcast_time'],
                $_POST['date_kr_broadcast'],
                $_POST['time_kr_broadcast'],
                $_POST['broadcast_area'],
                $_POST['additional_elements'],
                $_POST['Integration'],
                $_POST['breif_text'],
                $_POST['online_integration'],
                $_POST['contact_person_mail'],
                $_POST['uki_invoice'],
                $_POST['contact_person_production'],
                $_POST['APs_phone'],
                $_POST['position'],
                $_POST['contact_person_avilibility'],
                $_POST['gender'],
                $_POST['url'],
                $_POST['element_length'],
                $_POST['add_elements2'],
                $_POST['speaker_request'],
                $_POST['oton_integration'],
                $decision,
                $_POST['online_form'],
                $_POST['weeks_duration'],
                $_POST['notes']
            );
            $mail->AltBody = $emailTemplate->getPlainText(
                $unique_id,
                $_POST['sales'],
                $_POST['phone'],
                $_POST['email'],
                $_POST['compamy_2'],
                $_POST['brand'],
                $_POST['product_type'],
                $_POST['prod_label'],
                $_POST['number_of_takes'],
                $_POST['borad_cast_start'],
                $_POST['broadcast_time'],
                $_POST['date_kr_broadcast'],
                $_POST['time_kr_broadcast'],
                $_POST['broadcast_area'],
                $_POST['additional_elements'],
                $_POST['Integration'],
                $_POST['breif_text'],
                $_POST['online_integration'],
                $_POST['contact_person_mail'],
                $_POST['uki_invoice'],
                $_POST['contact_person_production'],
                $_POST['APs_phone'],
                $_POST['position'],
                $_POST['contact_person_avilibility'],
                $_POST['gender'],
                $_POST['url'],
                $_POST['element_length'],
                $_POST['add_elements2'],
                $_POST['speaker_request'],
                $_POST['oton_integration'],
                $decision,
                $_POST['online_form'],
                $_POST['weeks_duration'],
                $_POST['notes']
            );

            $mail->send();
        } catch (Exception $e) {
            error_log("Message could not be sent. Mailer Error: {$mail->ErrorInfo}");
        }

        echo json_encode([
            'status' => 'success',
            'message' => 'Formular wurde erfolgreich aktualisiert!',
            'unique_id' => $unique_id
        ]);
    } catch (PDOException $e) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Datenbankfehler: ' . $e->getMessage()
        ]);
    }

    $conn = null;
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Formular wurde nicht ���bermittelt.'
    ]);
}