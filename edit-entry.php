<?php
if (!isset($_GET['salesID'])) {
    header("Location: new-entry.php?error=invalid_access");
    exit();
}

include 'includes/database.php';

$unique_id = $_GET['salesID'];

try {
    $conn = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $conn->prepare("SELECT * FROM formdata WHERE unique_id = :unique_id");
    $stmt->execute([':unique_id' => $unique_id]);

    if ($stmt->rowCount() < 1) {
        header("Location: new-entry.php?error=record_not_found");
        exit();
    }

    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    function getValue($field)
    {
        global $row;
        return isset($row[$field]) ? htmlspecialchars($row[$field], ENT_QUOTES, 'UTF-8') : '';
    }

    function isSelected($field, $value)
    {
        global $row;
        return (isset($row[$field]) && $row[$field] == $value) ? 'selected' : '';
    }

    function isChecked($field, $value)
    {
        global $row;
        if (!isset($row[$field])) return '';
        $decisions = explode(', ', $row[$field]);
        return in_array($value, $decisions) ? 'checked' : '';
    }

    function dateValue($field)
    {
        global $row;
        if (empty($row[$field])) return '';
        $time = strtotime($row[$field]);
        return $time ? date('Y-m-d', $time) : '';
    }

    function optionSelected($savedValue, $optionValue)
    {
        return ((string)$savedValue === (string)$optionValue) ? 'selected' : '';
    }

} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="de">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projektübersicht</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <link rel="stylesheet" href="includes/index.css?v=<?php echo filemtime('includes/index.css'); ?>">
</head>

<body>

<div class="main_content">
<div class="main_form">

<div class="page-header">
    <h1>Projektübersicht</h1>

    <div class="flex gap-4">
        <form action="controllers/hide-entry-view.php" method="POST">
            <input type="hidden" name="unique_id" value="<?php echo getValue('unique_id'); ?>">
            <button type="submit" class="action-button">Nur für SoWeFo: Fertiggestellt!</button>
        </form>

        <a href="index.php" class="action-button">Projektübersicht</a>
    </div>
</div>

<form action="controllers/update.php" method="POST" id="submittingForm">

<input type="hidden" name="unique_id" value="<?php echo getValue('unique_id'); ?>">

<div class="form_input">
    <label>Zuständiger Vertriebler:</label>
    <input type="text" name="sales" required class="input_field" value="<?php echo getValue('sales'); ?>">
</div>

<div class="form_input">
    <label>Telefon:</label>
    <input type="text" name="phone" required class="input_field" value="<?php echo getValue('phone'); ?>">
</div>

<div class="form_input">
    <label>Email:</label>
    <input type="email" name="email" required class="input_field" value="<?php echo getValue('email'); ?>">
</div>

<div class="lineer"></div>

<div class="row_input_group">
    <div class="form_input">
        <label class="bold_label">Firma:</label>
        <input type="text" name="compamy_2" required class="input_field" value="<?php echo getValue('compamy_2'); ?>">
    </div>

    <div class="form_input">
        <label class="bold_label">Marke:</label>
        <input type="text" name="brand" required class="input_field" value="<?php echo getValue('brand'); ?>">
    </div>
</div>

<div class="row_input_group">
    <div class="form_input">
        <label class="bold_label">Produktionsart</label>
        <select name="product_type" required class="input_field">
            <?php
            $productTypeOptions = [
                '-',
                'Funkspot',
                'Kolumnen Episode',
                'Talk Show',
                'Sendung',
                'LiveReader (60-75 Sekunden) immer ohne O-Ton',
                'Presenting (5-8 Sekunden) | nicht werblich!!!',
                'Advertorial',
                'Interview',
                'Podcast',
                'Backseller'
            ];

          $savedProductType = isset($row['product_type']) ? $row['product_type'] : '';

            if ($savedProductType !== '' && !in_array($savedProductType, $productTypeOptions, true)) {
                echo '<option value="' . htmlspecialchars($savedProductType, ENT_QUOTES, 'UTF-8') . '" selected>' . htmlspecialchars($savedProductType, ENT_QUOTES, 'UTF-8') . '</option>';
            }

            foreach ($productTypeOptions as $option) {
                echo '<option value="' . htmlspecialchars($option, ENT_QUOTES, 'UTF-8') . '" ' . optionSelected($savedProductType, $option) . '>' . htmlspecialchars($option, ENT_QUOTES, 'UTF-8') . '</option>';
            }
            ?>
        </select>
    </div>

    <div class="form_input">
        <label class="bold_label">Label</label>
        <input type="text" name="prod_label" required class="input_field" value="<?php echo getValue('prod_label'); ?>">
    </div>
</div>

<div class="form_input">
    <label class="bold_label">Anzahl Motive, Episoden, Takes</label>
    <input type="text" name="number_of_takes" required class="input_field" value="<?php echo getValue('number_of_takes'); ?>">
</div>

<div class="form_input">
    <label class="bold_label">Länge je Element</label>
    <input type="text" name="element_length" required class="input_field" value="<?php echo getValue('element_length'); ?>">
</div>

<div class="all_in_line">
    <div class="form_input">
        <label class="bold_label">Sendestart KW:</label>
        <input type="text" name="borad_cast_start" id="broadcast_start_kw" class="input_field" value="<?php echo getValue('borad_cast_start'); ?>" readonly>
    </div>

    <div class="form_input">
        <label class="bold_label">Sendestart Datum:</label>
        <input type="date" name="broadcast_time" id="sendestart_date" class="input_field" value="<?php echo dateValue('broadcast_time'); ?>">
    </div>

    <div class="form_input">
        <label class="bold_label">Datum KR Sendung</label>
        <input type="date" name="date_kr_broadcast" class="input_field" value="<?php echo dateValue('date_kr_broadcast'); ?>">
    </div>

    <div class="form_input">
        <label class="bold_label">Uhrzeit KR Sendung</label>
        <select name="time_kr_broadcast" class="input_field">
            <?php
            $krTimeOptions = [
                '-',
                'Samstag 13:00-13:30 Uhr',
                'Samstag 13:30-14:00 Uhr',
                'Samstag 14:00-14:30 Uhr',
                'Samstag 14:30-15:00 Uhr'
            ];

           $savedKrTime = isset($row['time_kr_broadcast']) ? $row['time_kr_broadcast'] : '';
            if ($savedKrTime !== '' && !in_array($savedKrTime, $krTimeOptions, true)) {
                echo '<option value="' . htmlspecialchars($savedKrTime, ENT_QUOTES, 'UTF-8') . '" selected>' . htmlspecialchars($savedKrTime, ENT_QUOTES, 'UTF-8') . '</option>';
            }

            foreach ($krTimeOptions as $option) {
                echo '<option value="' . htmlspecialchars($option, ENT_QUOTES, 'UTF-8') . '" ' . optionSelected($savedKrTime, $option) . '>' . htmlspecialchars($option, ENT_QUOTES, 'UTF-8') . '</option>';
            }
            ?>
        </select>
    </div>
</div>

<div class="form_input">
    <label class="bold_label">Sendegebiet</label>
    <input type="text" name="broadcast_area" required class="input_field" value="<?php echo getValue('broadcast_area'); ?>">
</div>

<div class="form_input">
    <label class="bold_label">Zusatz-Element</label>
    <textarea name="additional_elements" class="breif_textarea_main"><?php echo getValue('additional_elements'); ?></textarea>
</div>

<div class="form_input">
    <label class="bold_label">O-Ton Integration</label>
    <select name="integration" required class="input_field">
        <option value="-" <?php echo isSelected('integration', '-'); ?>>-</option>
        <option value="O-Töne gewünscht" <?php echo isSelected('integration', 'O-Töne gewünscht'); ?>>O-Töne gewünscht</option>
        <option value="keine O-Töne" <?php echo isSelected('integration', 'keine O-Töne'); ?>>keine O-Töne</option>
        <option value="O-Töne optional" <?php echo isSelected('integration', 'O-Töne optional'); ?>>O-Töne optional</option>
        <option value="tba" <?php echo isSelected('integration', 'tba'); ?>>tba</option>
    </select>
</div>

<div class="lineer_textarea"></div>

<div class="breif_textarea">
    <label class="bold_label">Briefing und Details zur Sonderwerbeform und Umsetzung</label>
    <textarea name="breif_text" class="breif_textarea_main"><?php echo getValue('breif_text'); ?></textarea>
</div>

<div class="lineer_textarea"></div>

<div class="form_input">
    <label class="bold_label">Online-Einbindung</label>
    <select name="online_integration" required class="input_field">
        <option value="-" <?php echo isSelected('online_integration', '-'); ?>>-</option>
        <option value="Ja" <?php echo isSelected('online_integration', 'Ja'); ?>>Ja</option>
        <option value="Nein" <?php echo isSelected('online_integration', 'Nein'); ?>>Nein</option>
    </select>
</div>

<div class="lineer"></div>

<div class="row_two_grid">
    <div class="form_input">
        <label>Email des Ansprechpartners</label>
        <input type="email" name="contact_person_mail" class="input_field" value="<?php echo getValue('contact_person_mail'); ?>">
    </div>

    <div class="form_input">
        <label>Produktions-RechnungsNr. der UKI</label>
        <input type="text" name="uki_invoice" class="input_field" value="<?php echo getValue('uki_invoice'); ?>">
    </div>
</div>

<div class="row_two_grid">
    <div class="form_input">
        <label>Ansprechpartner für die Produktion</label>
        <input type="text" name="contact_person_production" class="input_field" value="<?php echo getValue('contact_person_production'); ?>">
    </div>

    <div class="form_input">
        <label>Telefonnummer des APs</label>
        <input type="text" name="APs_phone" class="input_field" value="<?php echo getValue('APs_phone'); ?>">
    </div>
</div>

<div class="row_two_grid">
    <div class="form_input">
        <label>Position / Rolle des Ansprechpartners</label>
        <input type="text" name="position" class="input_field" value="<?php echo getValue('position'); ?>">
    </div>

    <div class="form_input">
        <label>Erreichbarkeit des Ansprechpartners</label>
        <input type="text" name="contact_person_avilibility" class="input_field" value="<?php echo getValue('contact_person_avilibility'); ?>">
    </div>
</div>

<div class="row_two_grid">
    <div class="form_input">
        <label>Gender (m/w/d)</label>
        <input type="text" name="gender" class="input_field" value="<?php echo getValue('gender'); ?>">
    </div>

    <div class="form_input">
        <label>URL / Homepage des Unternehmens</label>
        <input type="text" name="url" class="input_field" value="<?php echo getValue('url'); ?>">
    </div>
</div>

<div class="lineer"></div>

<div class="form_input">
    <label class="bold_label">Sprecherwunsch</label>
    <select name="speaker_request" required class="input_field">
        <option value="-" <?php echo isSelected('speaker_request', '-'); ?>>-</option>
        <option value="weiblich" <?php echo isSelected('speaker_request', 'weiblich'); ?>>weiblich</option>
        <option value="männlich" <?php echo isSelected('speaker_request', 'männlich'); ?>>männlich</option>
        <option value="werblich" <?php echo isSelected('speaker_request', 'werblich'); ?>>werblich</option>
        <option value="redaktionell anmutend" <?php echo isSelected('speaker_request', 'redaktionell anmutend'); ?>>redaktionell anmutend</option>
    </select>
</div>

<div class="form_input">
    <label class="bold_label">O-Ton Integration</label>
    <select name="oton_integration" required class="input_field">
        <option value="-" <?php echo isSelected('oton_integration', '-'); ?>>-</option>
        <option value="O-Töne gewünscht" <?php echo isSelected('oton_integration', 'O-Töne gewünscht'); ?>>O-Töne gewünscht</option>
        <option value="keine O-Töne" <?php echo isSelected('oton_integration', 'keine O-Töne'); ?>>keine O-Töne</option>
        <option value="O-Töne optional" <?php echo isSelected('oton_integration', 'O-Töne optional'); ?>>O-Töne optional</option>
        <option value="noch unklar" <?php echo isSelected('oton_integration', 'noch unklar'); ?>>noch unklar</option>
    </select>
</div>

<div class="lineer_textarea"></div>

<div class="row_three_grid">
    <div class="check_box">
        <label for="checkbox1">Reporting gewünscht</label>
        <input type="checkbox" name="decision[]" id="checkbox1" value="Reporting gewünscht" class="input_checkbox" <?php echo isChecked('decision', 'Reporting gewünscht'); ?>>
    </div>

    <div class="check_box">
        <label for="checkbox3">Teilnahme Sales am Briefing</label>
        <input type="checkbox" name="decision[]" id="checkbox3" value="Teilnahme Sales am Briefing" class="input_checkbox" <?php echo isChecked('decision', 'Teilnahme Sales am Briefing'); ?>>
    </div>
</div>

<div class="row_input_group">
    <div class="form_input">
        <label class="bold_label">Advertorial online ab</label>
        <input type="text" name="online_form" class="input_field" value="<?php echo getValue('online_form'); ?>">
    </div>

    <div class="form_input">
        <label class="bold_label">Laufzeit in Wochen</label>
        <input type="text" name="weeks_duration" class="input_field" value="<?php echo getValue('weeks_duration'); ?>">
    </div>
</div>

<div class="form_input">
    <label class="bold_label">Advertorial Hinweise</label>
    <input type="text" name="notes" class="input_field" value="<?php echo getValue('notes'); ?>">
</div>

<button class="submit_button" type="submit">
    <div class="button_text">Für Vertrieb: Produktion beauftragen</div>
</button>

</form>

</div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script src="includes/index.js"></script>

<script>
toastr.success("Eintrag erfolgreich geladen!");
</script>


<script>
function getISOWeek(dateString) {
    if (!dateString) return '';

    const date = new Date(dateString + 'T00:00:00');
    if (isNaN(date.getTime())) return '';

    const target = new Date(date.valueOf());
    const dayNumber = (date.getDay() + 6) % 7;
    target.setDate(target.getDate() - dayNumber + 3);

    const firstThursday = new Date(target.getFullYear(), 0, 4);
    const firstDayNumber = (firstThursday.getDay() + 6) % 7;
    firstThursday.setDate(firstThursday.getDate() - firstDayNumber + 3);

    return 1 + Math.round((target - firstThursday) / (7 * 24 * 60 * 60 * 1000));
}

document.addEventListener('DOMContentLoaded', function () {
    const sendestartDate = document.getElementById('sendestart_date');
    const kwInput = document.getElementById('broadcast_start_kw');

    if (sendestartDate && kwInput) {
        const updateKw = function () {
            kwInput.value = getISOWeek(sendestartDate.value);
        };

        sendestartDate.addEventListener('change', updateKw);

        if (sendestartDate.value && !kwInput.value) {
            updateKw();
        }
    }
});
</script>

</body>
</html>