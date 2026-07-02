<?php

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
    $company3 = $_POST['company3'];
    $contact_person_mail = $_POST['contact_person_mail'];
    $contact_person_production = $_POST['contact_person_production'];
    $APs_phone = $_POST['APs_phone'];
    $position = $_POST['position'];
    $contact_person_avilibility = $_POST['contact_person_avilibility'];
    $gender = $_POST['gender'];
    $url = $_POST['url'];
    $uki_invoice = $_POST['uki_invoice'];
    $company4 = $_POST['company4'];
    $brand2 = $_POST['brand2'];
    $production_type2 = $_POST['production_type2'];
    $label2 = $_POST['label2'];
    $number_of_takes2 = $_POST['number_of_takes2'];
    $element_length = $_POST['element_length'];
    $broadcast_start2 = $_POST['broadcast_start2'];
    $broadcast2_time = $_POST['broadcast2_time'];
    $broadcast2_kr_sending = $_POST['broadcast2_kr_sending'];
    $broadcast_kr_time = $_POST['broadcast_kr_time'];
    $broadcast_area2 = $_POST['broadcast_area2'];
    $add_elements2 = $_POST['add_elements2'];
    $speaker_request = $_POST['speaker_request'];
    $oton_integration = $_POST['oton_integration'];

    // Fix for checkbox handling
    $decision = '';
    if (isset($_POST['decision'])) {
        if (is_array($_POST['decision'])) {
            $decision = implode(", ", $_POST['decision']);
        } else {
            $decision = $_POST['decision'];
        }
    }

    $online_integration2 = $_POST['online_integration2'];
    $online_form = $_POST['online_form'];
    $weeks_duration = $_POST['weeks_duration'];
    $notes = $_POST['notes'];

    include '../includes/database.php';

    try {
        $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Prepare SQL statement
        $sql = "INSERT INTO formdata (
            unique_id, sales, phone, email, compamy_2, brand, product_type, 
            prod_label, number_of_takes, borad_cast_start, broadcast_time, date_kr_broadcast, 
            time_kr_broadcast, broadcast_area, additional_elements, Integration, breif_text, 
            online_integration, company3, contact_person_mail, contact_person_production, 
            APs_phone, position, contact_person_avilibility, gender, url, uki_invoice, 
            company4, brand2, production_type2, label2, number_of_takes2, element_length, 
            broadcast_start2, broadcast2_time, broadcast2_kr_sending, broadcast_kr_time, 
            broadcast_area2, add_elements2, speaker_request, oton_integration, 
            decision, online_integration2, online_form, weeks_duration, notes
        ) VALUES (
            :unique_id, :sales, :phone, :email, :compamy_2, :brand, :product_type, 
            :prod_label, :number_of_takes, :borad_cast_start, :broadcast_time, :date_kr_broadcast, 
            :time_kr_broadcast, :broadcast_area, :additional_elements, :Integration, :breif_text, 
            :online_integration, :company3, :contact_person_mail, :contact_person_production, 
            :APs_phone, :position, :contact_person_avilibility, :gender, :url, :uki_invoice, 
            :company4, :brand2, :production_type2, :label2, :number_of_takes2, :element_length, 
            :broadcast_start2, :broadcast2_time, :broadcast2_kr_sending, :broadcast_kr_time, 
            :broadcast_area2, :add_elements2, :speaker_request, :oton_integration,  
            :decision, :online_integration2, :online_form, :weeks_duration, :notes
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
        $stmt->bindParam(':company3', $company3);
        $stmt->bindParam(':contact_person_mail', $contact_person_mail);
        $stmt->bindParam(':contact_person_production', $contact_person_production);
        $stmt->bindParam(':APs_phone', $APs_phone);
        $stmt->bindParam(':position', $position);
        $stmt->bindParam(':contact_person_avilibility', $contact_person_avilibility);
        $stmt->bindParam(':gender', $gender);
        $stmt->bindParam(':url', $url);
        $stmt->bindParam(':uki_invoice', $uki_invoice);
        $stmt->bindParam(':company4', $company4);
        $stmt->bindParam(':brand2', $brand2);
        $stmt->bindParam(':production_type2', $production_type2);
        $stmt->bindParam(':label2', $label2);
        $stmt->bindParam(':number_of_takes2', $number_of_takes2);
        $stmt->bindParam(':element_length', $element_length);
        $stmt->bindParam(':broadcast_start2', $broadcast_start2);
        $stmt->bindParam(':broadcast2_time', $broadcast2_time);
        $stmt->bindParam(':broadcast2_kr_sending', $broadcast2_kr_sending);
        $stmt->bindParam(':broadcast_kr_time', $broadcast_kr_time);
        $stmt->bindParam(':broadcast_area2', $broadcast_area2);
        $stmt->bindParam(':add_elements2', $add_elements2);
        $stmt->bindParam(':speaker_request', $speaker_request);
        $stmt->bindParam(':oton_integration', $oton_integration);
        $stmt->bindParam(':decision', $decision);
        $stmt->bindParam(':online_integration2', $online_integration2);
        $stmt->bindParam(':online_form', $online_form);
        $stmt->bindParam(':weeks_duration', $weeks_duration);
        $stmt->bindParam(':notes', $notes);

        // Execute the statement
        $stmt->execute();

        // Send email notification

        // Return success response with unique ID
        echo json_encode([
            'status' => 'success',
            'message' => 'Form submitted successfully!',
            'unique_id' => $unique_id
        ]);
    } catch (PDOException $e) {
        // Return error response
        echo json_encode([
            'status' => 'error',
            'message' => 'Database error: ' . $e->getMessage()
        ]);
    }

    // Close connection
    $conn = null;
} else {
    // Handle the case when the form is not submitted
    echo json_encode([
        'status' => 'error',
        'message' => 'Form not submitted.'
    ]);
}
