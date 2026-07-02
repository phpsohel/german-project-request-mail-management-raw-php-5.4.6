<?php
class EditEmailTemplate {
    public function getHTML(
        $unique_id,
        $sales,
        $phone,
        $email,
        $compamy_2,
        $brand,
        $product_type,
        $prod_label,
        $number_of_takes,
        $borad_cast_start,
        $broadcast_time,
        $date_kr_broadcast,
        $time_kr_broadcast,
        $broadcast_area,
        $additional_elements,
        $Integration,
        $breif_text,
        $online_integration,
        $contact_person_mail,
        $uki_invoice,
        $contact_person_production,
        $APs_phone,
        $position,
        $contact_person_avilibility,
        $gender,
        $url,
        $element_length,
        $add_elements2,
        $speaker_request,
        $oton_integration,
        $decision,
        $online_form,
        $weeks_duration,
        $notes
    ) {
        $edit_url = 'https://' . $_SERVER['HTTP_HOST'] . '/produktionstool/edit-entry.php?salesID=' . $unique_id;
        
        return <<<HTML
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>AUFZEICHNUNGEN ZUM EINTRAG</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 800px; margin: 0 auto; padding: 20px; }
        .header { color: #77b800; font-size: 18px; margin-bottom: 20px; border-bottom: 2px solid #eee; padding-bottom: 10px; }
        .details { margin: 10px 0; }
        .label { font-weight: bold; color: #555; width: 200px; display: inline-block; vertical-align: top; }
        .value { margin-left: 10px; display: inline-block; width: calc(100% - 220px); }
        .section { margin-bottom: 20px; padding: 15px; background-color: #f9f9f9; border-radius: 5px; }
        .section-title { font-weight: bold; margin-bottom: 10px; color: #77b800; }
        a { color: #77b800; text-decoration: none; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">AUFZEICHNUNGEN ZUM EINTRAG - Referenz-ID: $unique_id</div>
        
        <div class="section">
            <div class="section-title">Kontaktinformationen</div>
            <div class="details">
                <span class="label">Vertrieb:</span>
                <span class="value">$sales</span>
            </div>
            <div class="details">
                <span class="label">Telefon:</span>
                <span class="value">$phone</span>
            </div>
            <div class="details">
                <span class="label">Email:</span>
                <span class="value">$email</span>
            </div>
            <div class="details">
                <span class="label">Kontaktperson Email:</span>
                <span class="value">$contact_person_mail</span>
            </div>
            <div class="details">
                <span class="label">Kontaktperson Produktion:</span>
                <span class="value">$contact_person_production</span>
            </div>
            <div class="details">
                <span class="label">AP Telefon:</span>
                <span class="value">$APs_phone</span>
            </div>
            <div class="details">
                <span class="label">Position:</span>
                <span class="value">$position</span>
            </div>
            <div class="details">
                <span class="label">Verfügbarkeit:</span>
                <span class="value">$contact_person_avilibility</span>
            </div>
            <div class="details">
                <span class="label">Geschlecht:</span>
                <span class="value">$gender</span>
            </div>
        </div>
        
        <div class="section">
            <div class="section-title">Firmeninformationen</div>
            <div class="details">
                <span class="label">Firma 2:</span>
                <span class="value">$compamy_2</span>
            </div>
            <div class="details">
                <span class="label">Marke:</span>
                <span class="value">$brand</span>
            </div>
            <div class="details">
                <span class="label">UKI Invoice:</span>
                <span class="value">$uki_invoice</span>
            </div>
        </div>
        
        <div class="section">
            <div class="section-title">Produktionsdetails</div>
            <div class="details">
                <span class="label">Produktionsart:</span>
                <span class="value">$product_type</span>
            </div>
            <div class="details">
                <span class="label">Produktlabel:</span>
                <span class="value">$prod_label</span>
            </div>
            <div class="details">
                <span class="label">Anzahl der Takes:</span>
                <span class="value">$number_of_takes</span>
            </div>
            <div class="details">
                <span class="label">Elementlänge:</span>
                <span class="value">$element_length</span>
            </div>
            <div class="details">
                <span class="label">Zusätzliche Elemente:</span>
                <span class="value">$additional_elements</span>
            </div>
            <div class="details">
                <span class="label">Zusätzliche Elemente 2:</span>
                <span class="value">$add_elements2</span>
            </div>
            <div class="details">
                <span class="label">Sprecherwunsch:</span>
                <span class="value">$speaker_request</span>
            </div>
            <div class="details">
                <span class="label">O-Ton Integration:</span>
                <span class="value">$oton_integration</span>
            </div>
            <div class="details">
                <span class="label">Integration:</span>
                <span class="value">$Integration</span>
            </div>
            <div class="details">
                <span class="label">Online Integration:</span>
                <span class="value">$online_integration</span>
            </div>
            <div class="details">
                <span class="label">Online Formular:</span>
                <span class="value">$online_form</span>
            </div>
        </div>
        
        <div class="section">
            <div class="section-title">Sendungsdetails</div>
            <div class="details">
                <span class="label">Sendestart:</span>
                <span class="value">$borad_cast_start</span>
            </div>
            <div class="details">
                <span class="label">Sendezeit:</span>
                <span class="value">$broadcast_time</span>
            </div>
            <div class="details">
                <span class="label">Sendedatum KR:</span>
                <span class="value">$date_kr_broadcast</span>
            </div>
            <div class="details">
                <span class="label">Sendezeit KR:</span>
                <span class="value">$time_kr_broadcast</span>
            </div>
            <div class="details">
                <span class="label">Sendegebiet:</span>
                <span class="value">$broadcast_area</span>
            </div>
            <div class="details">
                <span class="label">Wochen Dauer:</span>
                <span class="value">$weeks_duration</span>
            </div>
            <div class="details">
                <span class="label">URL:</span>
                <span class="value">$url</span>
            </div>
        </div>
        
        <div class="section">
            <div class="section-title">Zusätzliche Informationen</div>
            <div class="details">
                <span class="label">Entscheidung:</span>
                <span class="value">$decision</span>
            </div>
            <div class="details">
                <span class="label">Notizen:</span>
                <span class="value">$notes</span>
            </div>
            <div class="details">
                <span class="label">Briefing Text:</span>
                <span class="value">$breif_text</span>
            </div>
            <div class="details">
                <span class="label">Briefing Text 2:</span>
            </div>
        </div>
        
        <div class="section">
            <p>Sie können diesen Eintrag weiter bearbeiten unter:<br>
            <a href="$edit_url">$edit_url</a></p>
        </div>
    </div>
</body>
</html>
HTML;
    }

    public function getPlainText(
        $unique_id,
        $sales,
        $phone,
        $email,
        $compamy_2,
        $brand,
        $product_type,
        $prod_label,
        $number_of_takes,
        $borad_cast_start,
        $broadcast_time,
        $date_kr_broadcast,
        $time_kr_broadcast,
        $broadcast_area,
        $additional_elements,
        $Integration,
        $breif_text,
        $online_integration,
        $contact_person_mail,
        $uki_invoice,
        $contact_person_production,
        $APs_phone,
        $position,
        $contact_person_avilibility,
        $gender,
        $url,
        $element_length,
        $add_elements2,
        $speaker_request,
        $oton_integration,
        $decision,
        $online_form,
        $weeks_duration,
        $notes
    ) {
        $edit_url = 'https://' . $_SERVER['HTTP_HOST'] . '/produktionstool/edit-entry.php?salesID=' . $unique_id;
        
        return "AUFZEICHNUNGEN ZUM EINTRAG - Referenz-ID: $unique_id\n\n" .
               "KONTAKTINFORMATIONEN\n" .
               "Vertrieb: $sales\n" .
               "Telefon: $phone\n" .
               "Email: $email\n" .
               "Kontaktperson Email: $contact_person_mail\n" .
               "Kontaktperson Produktion: $contact_person_production\n" .
               "AP Telefon: $APs_phone\n" .
               "Position: $position\n" .
               "Verfügbarkeit: $contact_person_avilibility\n" .
               "Geschlecht: $gender\n\n" .
               
               "FIRMENINFORMATIONEN\n" .
               "Firma 2: $compamy_2\n" .
               "Marke: $brand\n" .
               "UKI Invoice: $uki_invoice\n\n" .
               
               "PRODUKTIONSDETAILS\n" .
               "Produktionsart: $product_type\n" .
               "Produktlabel: $prod_label\n" .
               "Anzahl der Takes: $number_of_takes\n" .
               "Elementlänge: $element_length\n" .
               "Zusätzliche Elemente: $additional_elements\n" .
               "Zusätzliche Elemente 2: $add_elements2\n" .
               "Sprecherwunsch: $speaker_request\n" .
               "O-Ton Integration: $oton_integration\n" .
               "Integration: $Integration\n" .
               "Online Integration: $online_integration\n" .
               "Online Formular: $online_form\n\n" .
               
               "SENDUNGSDETAILS\n" .
               "Sendestart: $borad_cast_start\n" .
               "Sendezeit: $broadcast_time\n" .
               "Sendedatum KR: $date_kr_broadcast\n" .
               "Sendezeit KR: $time_kr_broadcast\n" .
               "Sendegebiet: $broadcast_area\n" .
               "Wochen Dauer: $weeks_duration\n" .
               "URL: $url\n\n" .
               
               "ZUSÄTZLICHE INFORMATIONEN\n" .
               "Entscheidung: $decision\n" .
               "Notizen: $notes\n" .
               "Briefing Text: $breif_text\n" .
               "Bearbeiten: $edit_url";
    }
}

return new EditEmailTemplate();