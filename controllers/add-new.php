<?php
require __DIR__ . '/../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

include '../includes/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die('Form not submitted');
}

$unique_id = rand(100000, 999999);

$data = array(
    'unique_id' => $unique_id,
    'sales' => isset($_POST['sales']) ? $_POST['sales'] : '',
    'phone' => isset($_POST['phone']) ? $_POST['phone'] : '',
    'email' => isset($_POST['email']) ? $_POST['email'] : '',
    'compamy_2' => isset($_POST['compamy_2']) ? $_POST['compamy_2'] : '',
    'brand' => isset($_POST['brand']) ? $_POST['brand'] : '',
    'product_type' => isset($_POST['product_type']) ? $_POST['product_type'] : '',
    'prod_label' => isset($_POST['prod_label']) ? $_POST['prod_label'] : '',
    'number_of_takes' => isset($_POST['number_of_takes']) ? $_POST['number_of_takes'] : '',
    'borad_cast_start' => isset($_POST['borad_cast_start']) ? $_POST['borad_cast_start'] : null,
    'broadcast_time' => !empty($_POST['broadcast_time']) ? date('Y-m-d', strtotime($_POST['broadcast_time'])) : null,
    'date_kr_broadcast' => !empty($_POST['date_kr_broadcast']) ? date('Y-m-d', strtotime($_POST['date_kr_broadcast'])) : null,
    'time_kr_broadcast' => isset($_POST['time_kr_broadcast']) ? $_POST['time_kr_broadcast'] : '',
    'broadcast_area' => isset($_POST['broadcast_area']) ? $_POST['broadcast_area'] : '',
    'additional_elements' => isset($_POST['additional_elements']) ? $_POST['additional_elements'] : '',
    'integration' => isset($_POST['integration']) ? $_POST['integration'] : (isset($_POST['Integration']) ? $_POST['Integration'] : ''),
    'breif_text' => isset($_POST['breif_text']) ? $_POST['breif_text'] : '',
    'online_integration' => isset($_POST['online_integration']) ? $_POST['online_integration'] : ''
);

try {
    $conn = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8",
        $username,
        $password
    );

    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $sql = "INSERT INTO formdata (
        unique_id, sales, phone, email, compamy_2, brand, product_type,
        prod_label, number_of_takes, borad_cast_start, broadcast_time,
        date_kr_broadcast, time_kr_broadcast, broadcast_area,
        additional_elements, integration, breif_text, online_integration
    ) VALUES (
        :unique_id, :sales, :phone, :email, :compamy_2, :brand, :product_type,
        :prod_label, :number_of_takes, :borad_cast_start, :broadcast_time,
        :date_kr_broadcast, :time_kr_broadcast, :broadcast_area,
        :additional_elements, :integration, :breif_text, :online_integration
    )";

    $stmt = $conn->prepare($sql);
    $stmt->execute($data);

    try {
        $mail = new PHPMailer(true);
        $mail->CharSet = 'UTF-8';
        $mail->Encoding = 'base64';

        $mail->isSMTP();
                $mail->SMTPOptions = array(
    'ssl' => array(
        'verify_peer' => false,
        'verify_peer_name' => false,
        'allow_self_signed' => true
    )
);
        $mail->Host = $mail_host;
        $mail->SMTPAuth = true;
        $mail->Username = $mail_username;
        $mail->Password = $mail_password;

        $mail->SMTPSecure = 'tls';
        $mail->Port = $mail_port;

        $mail->setFrom($mail_sentfrom, 'Formular Notification');
        $mail->addAddress($mail_entryaddress, 'Formular Admin');

        if (!empty($data['email'])) {
            $mail->addReplyTo($data['email'], $data['sales']);
        }

        $mail->isHTML(true);
        $mail->Subject = "Neuer Eintrag erstellt - RefID: " . $unique_id;

        $mail->Body = "
            <h2>Neuer Eintrag erstellt</h2>
            <p><strong>Ref ID:</strong> ".$unique_id."</p>
            <p><strong>Sales:</strong> ".$data['sales']."</p>
            <p><strong>Phone:</strong> ".$data['phone']."</p>
            <p><strong>Email:</strong> ".$data['email']."</p>
            <p><strong>Company:</strong> ".$data['compamy_2']."</p>
            <p><strong>Brand:</strong> ".$data['brand']."</p>
            <p><strong>Product Type:</strong> ".$data['product_type']."</p>
            <p><strong>Label:</strong> ".$data['prod_label']."</p>
            <p><strong>Broadcast Start:</strong> ".$data['borad_cast_start']."</p>
            <p><strong>Broadcast Time:</strong> ".$data['broadcast_time']."</p>
            <p><strong>KR Date:</strong> ".$data['date_kr_broadcast']."</p>
            <p><strong>KR Time:</strong> ".$data['time_kr_broadcast']."</p>
            <p><strong>Broadcast Area:</strong> ".$data['broadcast_area']."</p>
            <p><strong>Brief Text:</strong><br>".$data['breif_text']."</p>
        ";

        $mail->AltBody = "New entry created. Ref ID: " . $unique_id;
        $mail->send();

    } catch (Exception $mailError) {
        error_log("Mail error: " . $mailError->getMessage());
    }

    header("Location: ../edit-entry.php?salesID=" . $unique_id);
    exit();

} catch (PDOException $e) {
    echo "Database Error: " . $e->getMessage();
    exit();
}