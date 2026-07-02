<?php
require __DIR__ . '/../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(array('status' => 'error', 'message' => 'Formular wurde nicht übermittelt.'));
    exit;
}

include '../includes/database.php';

$unique_id = isset($_POST['unique_id']) ? $_POST['unique_id'] : '';

if (empty($unique_id)) {
    echo json_encode(array('status' => 'error', 'message' => 'Unique ID fehlt.'));
    exit;
}

$decision = '';
if (isset($_POST['decision'])) {
    $decision = is_array($_POST['decision']) ? implode(', ', $_POST['decision']) : $_POST['decision'];
}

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
    'borad_cast_start' => !empty($_POST['borad_cast_start']) ? $_POST['borad_cast_start'] : null,
    'broadcast_time' => !empty($_POST['broadcast_time']) ? $_POST['broadcast_time'] : null,
    'date_kr_broadcast' => !empty($_POST['date_kr_broadcast']) ? $_POST['date_kr_broadcast'] : null,
    'time_kr_broadcast' => !empty($_POST['time_kr_broadcast']) ? $_POST['time_kr_broadcast'] : null,
    'broadcast_area' => isset($_POST['broadcast_area']) ? $_POST['broadcast_area'] : '',
    'additional_elements' => isset($_POST['additional_elements']) ? $_POST['additional_elements'] : '',
    'integration' => isset($_POST['integration']) ? $_POST['integration'] : '',
    'breif_text' => isset($_POST['breif_text']) ? $_POST['breif_text'] : '',
    'online_integration' => isset($_POST['online_integration']) ? $_POST['online_integration'] : '',
    'contact_person_mail' => isset($_POST['contact_person_mail']) ? $_POST['contact_person_mail'] : '',
    'uki_invoice' => isset($_POST['uki_invoice']) ? $_POST['uki_invoice'] : '',
    'contact_person_production' => isset($_POST['contact_person_production']) ? $_POST['contact_person_production'] : '',
    'APs_phone' => isset($_POST['APs_phone']) ? $_POST['APs_phone'] : '',
    'position' => isset($_POST['position']) ? $_POST['position'] : '',
    'contact_person_avilibility' => isset($_POST['contact_person_avilibility']) ? $_POST['contact_person_avilibility'] : '',
    'gender' => isset($_POST['gender']) ? $_POST['gender'] : '',
    'url' => isset($_POST['url']) ? $_POST['url'] : '',
    'element_length' => isset($_POST['element_length']) ? $_POST['element_length'] : '',
    'add_elements2' => isset($_POST['add_elements2']) ? $_POST['add_elements2'] : '',
    'speaker_request' => isset($_POST['speaker_request']) ? $_POST['speaker_request'] : '',
    'oton_integration' => isset($_POST['oton_integration']) ? $_POST['oton_integration'] : '',
    'decision' => $decision,
    'online_form' => isset($_POST['online_form']) ? $_POST['online_form'] : '',
    'weeks_duration' => isset($_POST['weeks_duration']) ? $_POST['weeks_duration'] : '',
    'notes' => isset($_POST['notes']) ? $_POST['notes'] : ''
);

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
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
        integration = :integration,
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

        $mail->setFrom($mail_sentfrom, 'Formular Update Notification');
        $mail->addAddress($mail_editedaddress, 'Formular Admin');

        if (!empty($data['email'])) {
            $mail->addReplyTo($data['email'], $data['sales']);
        }

        $mail->isHTML(true);
        $mail->Subject = 'Eintrag aktualisiert - Referenz-ID: ' . $unique_id;

        $mail->Body = "
            <h2>Eintrag aktualisiert</h2>
            <p><strong>Referenz-ID:</strong> ".$unique_id."</p>
            <p><strong>Sales:</strong> ".$data['sales']."</p>
            <p><strong>Telefon:</strong> ".$data['phone']."</p>
            <p><strong>Email:</strong> ".$data['email']."</p>
            <p><strong>Firma:</strong> ".$data['compamy_2']."</p>
            <p><strong>Brand:</strong> ".$data['brand']."</p>
            <p><strong>Produktionsart:</strong> ".$data['product_type']."</p>
            <p><strong>Label:</strong> ".$data['prod_label']."</p>
            <p><strong>Sendestart KW:</strong> KW ".$data['borad_cast_start']."</p>
            <p><strong>Sendestart Datum:</strong> ".$data['broadcast_time']."</p>
            <p><strong>KR Datum:</strong> ".$data['date_kr_broadcast']."</p>
            <p><strong>KR Uhrzeit:</strong> ".$data['time_kr_broadcast']."</p>
            <p><strong>Broadcast Area:</strong> ".$data['broadcast_area']."</p>
            <p><strong>Brief Text:</strong><br>".$data['breif_text']."</p>
            <p><strong>Online Integration:</strong> ".$data['online_integration']."</p>
        ";

        $mail->AltBody = 'Eintrag aktualisiert - Referenz-ID: ' . $unique_id;
        $mail->send();

    } catch (Exception $mailError) {
        echo json_encode(array(
            'status' => 'error',
            'message' => 'Mail Error: ' . $mail->ErrorInfo
        ));
        exit;
    }

    echo json_encode(array(
        'status' => 'success',
        'message' => 'Formular wurde erfolgreich aktualisiert!',
        'unique_id' => $unique_id
    ));
    exit;

} catch (PDOException $e) {
    echo json_encode(array(
        'status' => 'error',
        'message' => 'Datenbankfehler: ' . $e->getMessage()
    ));
    exit;
}