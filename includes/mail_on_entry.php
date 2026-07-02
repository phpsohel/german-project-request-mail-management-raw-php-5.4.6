<?php
class EmailTemplate {
    public function getHTML(
        $unique_id,$sales,$company,$brand,$product_type,$prod_label,
        $phone,$email,$broadcast_start,$broadcast_time,$broadcast_area,
        $additional_elements,$integration,$brief_text,$online_integration
    ) {
        $edit_url = 'https://' . $_SERVER['HTTP_HOST'] . '/produktionstool/edit-entry.php?salesID=' . $unique_id;

        return <<<HTML
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Neuer Eintrag im System</title>
<style>
body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
.container { max-width: 600px; margin: 0 auto; padding: 20px; }
.header { color: #77b800; font-size: 18px; margin-bottom: 20px; border-bottom: 2px solid #eee; padding-bottom: 10px; }
.details { margin: 15px 0; }
.label { font-weight: bold; color: #555; }
.value { margin-left: 10px; }
.section { margin-bottom: 20px; }
.briefing { background-color: #f9f9f9; padding: 15px; border-radius: 5px; }
a { color: #77b800; text-decoration: none; }
a:hover { text-decoration: underline; }
</style>
</head>
<body>
<div class="container">
<div class="header">Ein neuer Eintrag wurde im System erstellt</div>

<div class="section">
<div class="details"><span class="label">Referenz-ID:</span><span class="value">$unique_id</span></div>
<div class="details"><span class="label">Vertrieb:</span><span class="value">$sales</span></div>
<div class="details"><span class="label">Firma:</span><span class="value">$company</span></div>
<div class="details"><span class="label">Marke:</span><span class="value">$brand</span></div>
<div class="details"><span class="label">Produktionsart:</span><span class="value">$product_type</span></div>
<div class="details"><span class="label">Label:</span><span class="value">$prod_label</span></div>
</div>

<div class="section">
<div class="details"><span class="label">Telefon:</span><span class="value">$phone</span></div>
<div class="details"><span class="label">Email:</span><span class="value">$email</span></div>
</div>

<div class="section">
<div class="details"><span class="label">Sendestart:</span><span class="value">KW $broadcast_start um $broadcast_time</span></div>
<div class="details"><span class="label">Sendegebiet:</span><span class="value">$broadcast_area</span></div>
<div class="details"><span class="label">Zusatz-Elemente:</span><span class="value">$additional_elements</span></div>
</div>

<div class="section">
<div class="label">Briefing:</div>
<div class="briefing">$brief_text</div>
</div>

<div class="section">
<p>Sie können diesen Eintrag bearbeiten unter:<br>
<a href="$edit_url">$edit_url</a></p>
</div>

</div>
</body>
</html>
HTML;
    }

    public function getPlainText(
        $unique_id,$sales,$company,$brand,$product_type,$prod_label,
        $phone,$email,$broadcast_start,$broadcast_time,$broadcast_area,
        $additional_elements,$integration,$brief_text,$online_integration
    ) {
        $edit_url = 'https://' . $_SERVER['HTTP_HOST'] . '/produktionstool/edit-entry.php?salesID=' . $unique_id;
        return "Ein neuer Eintrag wurde erstellt.\n\n" .
               "Referenz-ID: $unique_id\nVertrieb: $sales\nFirma: $company\nMarke: $brand\nProduktionsart: $product_type\nLabel: $prod_label\n\n" .
               "Kontakt:\nTelefon: $phone\nEmail: $email\n\n" .
               "Details:\nSendestart: KW $broadcast_start um $broadcast_time\nSendegebiet: $broadcast_area\nZusatz-Elemente: $additional_elements\n\n" .
               "Briefing:\n$brief_text\n\nBearbeiten: $edit_url";
    }
}

return new EmailTemplate();