<?php
if (!isset($_GET['salesID'])) {
    header("Location: new-entry.php?error=invalid_access");
    exit();
} else {
    include 'includes/database.php';
    $unique_id = $_GET['salesID'];

    try {
        $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Fetch the record from database
        $stmt = $conn->prepare("SELECT * FROM formdata WHERE unique_id = :unique_id");
        $stmt->bindParam(':unique_id', $unique_id);
        $stmt->execute();

        // Check if record exists
        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            // Function to safely output values
            function getValue($field)
            {
                global $row;
                return isset($row[$field]) ? htmlspecialchars($row[$field]) : '';
            }

            // Function to set select option as selected
            function isSelected($field, $value)
            {
                global $row;
                return (isset($row[$field]) && $row[$field] == $value) ? 'selected' : '';
            }

            // Function to check checkbox
            function isChecked($field, $value)
            {
                global $row;
                if (!isset($row[$field])) return '';
                $decisions = explode(', ', $row[$field]);
                return in_array($value, $decisions) ? 'checked' : '';
            }
        } else {
            header("Location: new-entry.php?error=record_not_found");
            exit();
        }
    } catch (PDOException $e) {
        die("Database error: " . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Toastr CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

    <link rel="stylesheet" href="includes/index.css?v=<?php echo filemtime('includes/index.css'); ?>">
    <title>Projektübersicht</title>
</head>

<body>
    <div class="main_content">
        <div class="main_form">
            <div class="page-header">
                <h1>Projektübersicht</h1>
                <div class="flex gap-4">
                    <form action="controllers/hide-entry-view.php" method="POST">
                        <input type="hidden" name="unique_id" value="<?php echo $unique_id; ?>">
                        <button type="submit" class="action-button">Nur für SoWeFo: Fertiggestellt!</button>
                    </form>
                    <a href="index.php" class="action-button">Projektübersicht</a>
                </div>
            </div>
            <form action="controllers/update.php" method="POST" id="submittingForm">
                <input type="hidden" value="<?php echo $unique_id; ?>" name="unique_id" id="unique_id">

                <div class="form_input">
                    <label for="">Zuständiger Vertriebler:</label>
                    <input type="text" name="sales" id="vertrieb" required
                        class="input_field" value="<?php echo getValue('sales'); ?>">
                </div>
                <div class="form_input">
                    <label for="">Telefon:</label>
                    <input type="text" name="phone" id="Telefon" required
                        class="input_field" value="<?php echo getValue('phone'); ?>">
                </div>
                <div class="form_input">
                    <label for="">Email:</label>
                    <input type="email" name="email" id="email" required
                        class="input_field" value="<?php echo getValue('email'); ?>">
                </div>
                <div class="lineer"></div>
                <div class="row_input_group">
                    <div class="form_input">
                        <label for="" class="bold_label">Firma:</label>
                        <input type="text" name="compamy_2" id="firma2" required
                            class="input_field" value="<?php echo getValue('compamy_2'); ?>">
                    </div>
                    <div class="form_input">
                        <label for="" class="bold_label">Marke:</label>
                        <input type="text" name="brand" id="marke" required
                            class="input_field" value="<?php echo getValue('brand'); ?>">
                    </div>
                </div>
                <div class="row_input_group">
                    <div class="form_input">
                        <label for="" class="bold_label">Produktionsart</label>
                        <select name="product_type" id="Produktionsart"
                            required class="input_field">
                            <option value="-" <?php echo isSelected('product_type', '-'); ?>>-</option>
                            <option value="Funkspot (15-50 Sekunden)" <?php echo isSelected('product_type', 'Funkspot (15-50 Sekunden)'); ?>>Funkspot (15-50 Sekunden)</option>
                            <option value="Kolumnen-Episoden mit O-Ton (60 Sekunden)" <?php echo isSelected('product_type', 'Kolumnen-Episoden mit O-Ton (60 Sekunden)'); ?>>
                                Kolumnen-Episoden mit O-Ton (60 Sekunden)</option>
                            <option value="Kolumnen-Episoden ohne O-Ton (60 Sekunden)" <?php echo isSelected('product_type', 'Kolumnen-Episoden ohne O-Ton (60 Sekunden)'); ?>>
                                Kolumnen-Episoden ohne O-Ton (60 Sekunden)</option>
                            <option value="Presenting (5-8 Sekunden) | nicht werblich !!!" <?php echo isSelected('product_type', 'Presenting (5-8 Sekunden) | nicht werblich !!!'); ?>>
                                Presenting (5-8 Sekunden) | nicht werblich !!!
                            </option>
                            <option value="Sendung (60 Minuten mit 12 Minuten Wort)" <?php echo isSelected('product_type', 'Sendung (60 Minuten mit 12 Minuten Wort)'); ?>>
                                Sendung (60 Minuten mit 12 Minuten Wort)</option>
                            <option value="Sendung (60 Minuten mit 9 Minuten Wort)" <?php echo isSelected('product_type', 'Sendung (60 Minuten mit 9 Minuten Wort)'); ?>>
                                Sendung (60 Minuten mit 9 Minuten Wort)</option>
                            <option value="Talk (30 Minuten mit 6 Minuten Wort)" <?php echo isSelected('product_type', 'Talk (30 Minuten mit 6 Minuten Wort)'); ?>>
                                Talk (30 Minuten mit 6 Minuten Wort)</option>
                            <option value="Tipp um Halb (20 Sekunden ohne Verpackung)" <?php echo isSelected('product_type', 'Tipp um Halb (20 Sekunden ohne Verpackung)'); ?>>
                                Tipp um Halb (20 Sekunden ohne Verpackung)
                            </option>
                            <option value="Infomercial ohne O-Ton (45-60 Sekunden)" <?php echo isSelected('product_type', 'Infomercial ohne O-Ton (45-60 Sekunden)'); ?>>
                                Infomercial ohne O-Ton (45-60 Sekunden)</option>
                            <option value="Infomercial mit O-Ton (60 Sekunden)" <?php echo isSelected('product_type', 'Infomercial mit O-Ton (60 Sekunden)'); ?>>
                                Infomercial mit O-Ton(60 Sekunden)</option>
                            <option value="LiveReader (60-75 Sekunden) immer ohne O-Ton" <?php echo isSelected('product_type', 'LiveReader (60-75 Sekunden) immer ohne O-Ton'); ?>>
                                LiveReader (60-75 Sekunden) immer ohne O-Ton</option>
                        </select>
                    </div>
                    <div class="form_input">
                        <label for="" class="bold_label">Label</label>
                        <select name="prod_label" id="Label" required
                            class="input_field">
                            <option value="-" <?php echo isSelected('prod_label', '-'); ?>>-</option>
                            <option value="Gesunde Stunde" <?php echo isSelected('prod_label', 'Gesunde Stunde'); ?>>Gesunde Stunde</option>
                            <option value="Reiselust" <?php echo isSelected('prod_label', 'Reiselust'); ?>>Reiselust</option>
                            <option value="Lesezeit" <?php echo isSelected('prod_label', 'Lesezeit'); ?>>Lesezeit</option>
                            <option value="Klassik Radio Special" <?php echo isSelected('prod_label', 'Klassik Radio Special'); ?>>Klassik Radio Special</option>
                            <option value="Seitenreise" <?php echo isSelected('prod_label', 'Seitenreise'); ?>>Seitenreise</option>
                            <option value="Healthcare Talk" <?php echo isSelected('prod_label', 'Healthcare Talk'); ?>>Healthcare Talk</option>
                            <option value="Beauty Talk" <?php echo isSelected('prod_label', 'Beauty Talk'); ?>>Beauty Talk</option>
                            <option value="Selfcare Talk" <?php echo isSelected('prod_label', 'Selfcare Talk'); ?>>Selfcare Talk</option>
                            <option value="Hörbuchzeit" <?php echo isSelected('prod_label', 'Hörbuchzeit'); ?>>Hörbuchzeit</option>
                            <option value="Autorensteckbrief" <?php echo isSelected('prod_label', 'Autorensteckbrief'); ?>>Autorensteckbrief</option>
                            <option value="Kriminalton" <?php echo isSelected('prod_label', 'Kriminalton'); ?>>Kriminalton</option>
                            <option value="Seitenweise" <?php echo isSelected('prod_label', 'Seitenweise'); ?>>Seitenweise</option>
                            <option value="Filmtipp" <?php echo isSelected('prod_label', 'Filmtipp'); ?>>Filmtipp</option>
                            <option value="Sonstiges" <?php echo isSelected('prod_label', 'Sonstiges'); ?>>Sonstiges</option>
                        </select>
                    </div>
                </div>
                <div class="form_input">
                    <label for="" class="bold_label">Anzahl <span
                            class="normal_label_text">Motive, Episoden,
                            Takes</span>
                    </label>
                    <input type="text" name="number_of_takes" id="Anzahl" required
                        class="input_field" value="<?php echo getValue('number_of_takes'); ?>">
                </div>
                <div class="form_input">
                    <label for="" class="bold_label">Länge je Element</label>
                    <input type="text" name="element_length" id="lange" required
                        class="input_field" value="<?php echo getValue('element_length'); ?>">
                </div>
                <div class="all_in_line">
                    <div class="form_input">
                        <label for="" class="bold_label">Sendestart:</label>
                        <div class="short_input_holder">
                            <div class="left_side">KW</div>
                            <input type="text" class="short_input" name="borad_cast_start"
                                id="kw" required value="<?php echo getValue('borad_cast_start'); ?>">
                        </div>
                        
                        <input type="date" class="input_field" name="broadcast_time"
                            id="broad_time" required value="<?php echo getValue('broadcast_time'); ?>">
                        
                    </div>
                    <div class="form_input">
                        <label for="" class="bold_label">Datum KR
                            Sendung</label>
                        <input type="text" name="date_kr_broadcast" id="kr_sending"
                             class="input_field" value="<?php echo getValue('date_kr_broadcast'); ?>">
                    </div>
                    <div class="form_input">
                        <label for="" class="bold_label">Uhrzeit KR
                            Sendung</label>
                        <select name="time_kr_broadcast" id="Label" required
                            class="input_field">
                            <option value="-" <?php echo isSelected('time_kr_broadcast', '-'); ?>>-</option>
                            <option value="Samstag 13-14 Uhr" <?php echo isSelected('time_kr_broadcast', 'Samstag 13-14 Uhr'); ?>>Samstag 13-14 Uhr</option>
                            <option value="Samstag 13:00-13:30 Uhr" <?php echo isSelected('time_kr_broadcast', 'Samstag 13:00-13:30 Uhr'); ?>>Samstag 13:00-13:30 Uhr</option>
                            <option value="Samstag 13:30-14:00 Uhr" <?php echo isSelected('time_kr_broadcast', 'Samstag 13:30-14:00 Uhr'); ?>>Samstag 13:30-14:00 Uhr</option>
                            <option value="Samstag 17-18 Uhr" <?php echo isSelected('time_kr_broadcast', 'Samstag 17-18 Uhr'); ?>>Samstag 17-18 Uhr</option>
                            <option value="Samstag 17:00-17:30 Uhr" <?php echo isSelected('time_kr_broadcast', 'Samstag 17:00-17:30 Uhr'); ?>>Samstag 17:00-17:30 Uhr</option>
                            <option value="Samstag 17:30-18:00 Uhr" <?php echo isSelected('time_kr_broadcast', 'Samstag 17:30-18:00 Uhr'); ?>>Samstag 17:30-18:00 Uhr</option>
                            <option value="Sonntag 11-12 Uhr" <?php echo isSelected('time_kr_broadcast', 'Sonntag 11-12 Uhr'); ?>>Sonntag 11-12 Uhr</option>
                            <option value="Sonntag 11:00-11:30 Uhr" <?php echo isSelected('time_kr_broadcast', 'Sonntag 11:00-11:30 Uhr'); ?>>Sonntag 11:00-11:30 Uhr</option>
                            <option value="Sonntag 11:30-12:00 Uhr" <?php echo isSelected('time_kr_broadcast', 'Sonntag 11:30-12:00 Uhr'); ?>>Sonntag 11:30-12:00 Uhr</option>
                            <option value="Sonntag 14-15 Uhr" <?php echo isSelected('time_kr_broadcast', 'Sonntag 14-15 Uhr'); ?>>Sonntag 14-15 Uhr</option>
                            <option value="Sonntag 14:00-14:30 Uhr" <?php echo isSelected('time_kr_broadcast', 'Sonntag 14:00-14:30 Uhr'); ?>>Sonntag 14:00-14:30 Uhr</option>
                            <option value="Sonntag 14:30-15:00 Uhr" <?php echo isSelected('time_kr_broadcast', 'Sonntag 14:30-15:00 Uhr'); ?>>Sonntag 14:30-15:00 Uhr</option>
                            <option value="Sonntag 17-18 Uhr" <?php echo isSelected('time_kr_broadcast', 'Sonntag 17-18 Uhr'); ?>>Sonntag 17-18 Uhr</option>
                            <option value="Sonntag 17:00-17:30 Uhr" <?php echo isSelected('time_kr_broadcast', 'Sonntag 17:00-17:30 Uhr'); ?>>Sonntag 17:00-17:30 Uhr</option>
                            <option value="Sonntag 17:30-18:00 Uhr" <?php echo isSelected('time_kr_broadcast', 'Sonntag 17:30-18:00 Uhr'); ?>>Sonntag 17:30-18:00 Uhr</option>
                        </select>
                    </div>
                </div>
                <div class="form_input">
                    <label for="" class="bold_label">Sendegebiet</label>
                    <select name="broadcast_area" id="Sendegebiet" required
                        class="input_field">
                        <option value="-" <?php echo isSelected('broadcast_area', '-'); ?>>-</option>
                        <option value="KR Deutschland" <?php echo isSelected('broadcast_area', 'KR Deutschland'); ?>>KR Deutschland</option>
                        <option value="KR Österreich" <?php echo isSelected('broadcast_area', 'KR Österreich'); ?>>KR Österreich</option>
                        <option value="KR Schweiz" <?php echo isSelected('broadcast_area', 'KR Schweiz'); ?>>KR Schweiz</option>
                        <option value="BR Deutschland" <?php echo isSelected('broadcast_area', 'BR Deutschland'); ?>>BR Deutschland</option>
                        <option value="BR Österreich" <?php echo isSelected('broadcast_area', 'BR Österreich'); ?>>BR Österreich</option>
                        <option value="BR Südtirol" <?php echo isSelected('broadcast_area', 'BR Südtirol'); ?>>BR Südtirol</option>
                        <option value="KR Deutschland + Österreich" <?php echo isSelected('broadcast_area', 'KR Deutschland + Österreich'); ?>>KR Deutschland + Österreich</option>
                        <option value="BR Deutschland + Österreich" <?php echo isSelected('broadcast_area', 'BR Deutschland + Österreich'); ?>>BR Deutschland + Österreich</option>
                        <option value="KR Deutschland + Schweiz" <?php echo isSelected('broadcast_area', 'KR Deutschland + Schweiz'); ?>>KR Deutschland + Schweiz</option>
                        <option value="KR Deutschland + Österreich + Schweiz" <?php echo isSelected('broadcast_area', 'KR Deutschland + Österreich + Schweiz'); ?>>
                            KR Deutschland + Österreich + Schweiz</option>
                        <option value="BR Deutschland + Südtirol" <?php echo isSelected('broadcast_area', 'BR Deutschland + Südtirol'); ?>>BR Deutschland + Südtirol</option>
                        <option value="BR Deutschland + Österreich + Südtirol" <?php echo isSelected('broadcast_area', 'BR Deutschland + Österreich + Südtirol'); ?>>
                            BR Deutschland + Österreich + Südtirol</option>
                        <option value="KR regionale Ausstrahlung in einem Bundesland" <?php echo isSelected('broadcast_area', 'KR regionale Ausstrahlung in einem Bundesland'); ?>>
                            KR regionale Ausstrahlung in einem Bundesland</option>
                        <option value="KR nationale Ausstrahlung ab 3 Bundesländern" <?php echo isSelected('broadcast_area', 'KR nationale Ausstrahlung ab 3 Bundesländern'); ?>>
                            KR nationale Ausstrahlung ab 3 Bundesländern
                        </option>
                        <option value="Webradio" <?php echo isSelected('broadcast_area', 'Webradio'); ?>>Webradio</option>
                        <option value="Digitalkombi Deutschland" <?php echo isSelected('broadcast_area', 'Digitalkombi Deutschland'); ?>>Digitalkombi Deutschland</option>
                        <option value="KR + BR Deutschland" <?php echo isSelected('broadcast_area', 'KR + BR Deutschland'); ?>>KR + BR Deutschland</option>
                        <option value="KR + BR Deutschland + Österreich" <?php echo isSelected('broadcast_area', 'KR + BR Deutschland + Österreich'); ?>>KR + BR Deutschland + Österreich</option>
                    </select>
                </div>
                <div class="form_input">
                    <label for="" class="bold_label">Zusatz-Element</label>
                    <select name="additional_elements" id="Sendegebiet" required
                        class="input_field add_elem_input">
                        <option value="-" <?php echo isSelected('additional_elements', '-'); ?>>-</option>
                        <option value="Teaser (im Vorfeld von Sendung oder Talk | 15 Sekunden)" <?php echo isSelected('additional_elements', 'Teaser (im Vorfeld von Sendung oder Talk | 15 Sekunden)'); ?>>
                            Teaser (im Vorfeld von Sendung oder Talk | 15 Sekunden)</option>
                        <option value="Teaser (im Vorfeld von Sendung oder Talk | 20 Sekunden)" <?php echo isSelected('additional_elements', 'Teaser (im Vorfeld von Sendung oder Talk | 20 Sekunden)'); ?>>
                            Teaser (im Vorfeld von Sendung oder Talk | 20 Sekunden)</option>
                        <option value="Backseller (im Nachgang von Sendung oder Talk | 15 Sekunden)" <?php echo isSelected('additional_elements', 'Backseller (im Nachgang von Sendung oder Talk | 15 Sekunden)'); ?>>
                            Backseller (im Nachgang von Sendung oder Talk | 15 Sekunden)</option>
                        <option value="Backseller (im Nachgang von Sendung oder Talk | 20 Sekunden)" <?php echo isSelected('additional_elements', 'Backseller (im Nachgang von Sendung oder Talk | 20 Sekunden)'); ?>>
                            Backseller (im Nachgang von Sendung oder Talk | 20 Sekunden)</option>
                        <option value="Imagespot (15-30 Sekunden)" <?php echo isSelected('additional_elements', 'Imagespot (15-30 Sekunden)'); ?>>Imagespot (15-30 Sekunden)</option>
                        <option value="Nachbericht-Infomercial (60 Sekunden)" <?php echo isSelected('additional_elements', 'Nachbericht-Infomercial (60 Sekunden)'); ?>>
                            Nachbericht-Infomercial (60 Sekunden)</option>
                    </select>
                </div>
                <div class="form_input">
                    <label for="" class="bold_label">O-Ton Integration</label>
                    <select name="Integration" id="Integration" required
                        class="input_field">
                        <option value="-" <?php echo isSelected('Integration', '-'); ?>>-</option>
                        <option value="O-Töne gewünscht" <?php echo isSelected('Integration', 'O-Töne gewünscht'); ?>>O-Töne gewünscht</option>
                        <option value="keine O-Töne" <?php echo isSelected('Integration', 'keine O-Töne'); ?>>keine O-Töne</option>
                        <option value="O-Töne optional" <?php echo isSelected('Integration', 'O-Töne optional'); ?>>O-Töne optional</option>
                        <option value="O-Ton-Aufnahme KR-Studio" <?php echo isSelected('Integration', 'O-Ton-Aufnahme KR-Studio'); ?>>O-Ton-Aufnahme KR-Studio</option>
                        <option value="tba" <?php echo isSelected('Integration', 'tba'); ?>>tba</option>
                    </select>
                </div>
                <div class="lineer_textarea"></div>
                <div class="breif_textarea">
                    <label for="" class="bold_label">
                        Briefing und Details zur Sonderwerbeform und Umsetzung
                        <span class="normal">
                            (bitte Wordings, Umfang, Idee kompakt formulieren)
                            => bitte auch die unterschiedlichen Sendestarts bei
                            mehreren Werbeformen vermerken
                        </span>
                    </label>
                    <textarea name="breif_text" id="" class="breif_textarea_main"><?php echo getValue('breif_text'); ?></textarea>
                </div>
                <div class="lineer_textarea"></div>
                <div class="form_input">
                    <label for="" class="bold_label">Online-Einbindung</label>
                    <select name="online_integration" id="OnlineEinbindung"
                        required class="input_field">
                        <option value="-" <?php echo isSelected('online_integration', '-'); ?>>-</option>
                        <option value="Kurzes Advertorial (Texte werden vom Kunden geliefert) 4 WO" <?php echo isSelected('online_integration', 'Kurzes Advertorial (Texte werden vom Kunden geliefert) 4 WO'); ?>>
                        Kurzes Advertorial (Texte werden vom Kunden geliefert) 4 WO
                        </option>
                    </select>
                </div>
                <div class="lineer"></div>

                <div class="row_two_grid">
                    <div class="form_input">
                        <label for="">Email des Ansprechpartners</label>
                        <input type="email" name="contact_person_mail" id="firma3" required="" class="input_field" value="test@mail.com">
                    </div>
                    <div class="form_input">
                        <label for="">Produktions-RechnungsNr. der UKI</label>
                        <input type="text" name="uki_invoice" id="uki" required
                            class="input_field" value="<?php echo getValue('uki_invoice'); ?>">
                    </div>
                </div>
                <div class="row_two_grid">
                    <div class="form_input">
                        <label for="">Ansprechpartner für die Produktion</label>
                        <input type="text" name="contact_person_production" id="firma3" required
                            class="input_field" value="<?php echo getValue('contact_person_production'); ?>">
                    </div>
                    <div class="form_input">
                        <label for="">Telefonnummer des APs</label>
                        <input type="text" name="APs_phone" id="firma3" required
                            class="input_field" value="<?php echo getValue('APs_phone'); ?>">
                    </div>
                </div>
                <div class="row_two_grid">
                    <div class="form_input">
                        <label for="">Position / Rolle des Ansprechpartners</label>
                        <input type="text" name="position" id="firma3" required
                            class="input_field" value="<?php echo getValue('position'); ?>">
                    </div>
                    <div class="form_input">
                        <label for="">Erreichbarkeit des Ansprechpartners</label>
                        <input type="text" name="contact_person_avilibility" id="firma3" required
                            class="input_field" value="<?php echo getValue('contact_person_avilibility'); ?>">
                    </div>
                </div>
                <div class="row_two_grid">
                    <div class="grid_items">
                        <div class="form_input">
                            <label class="gender_label">Gender (m/w/d)</label>
                            <input type="text" name="gender" id="gender"
                                required class="input_field" value="<?php echo getValue('gender'); ?>">
                        </div>
                        <div class="form_input">
                            <label for="">URL / Homepage des Unternehmens</label>
                            <input type="text" name="url" id="url" required
                                class="input_field" value="<?php echo getValue('url'); ?>">
                        </div>
                    </div>
                </div>
                <div class="lineer"></div>

                <!--
                <div class="form_input">
                    <label for="" class="bold_label">Länge je Element</label>
                    <input type="text" name="element_length" id="lange" required
                        class="input_field" value="<?php echo getValue('element_length'); ?>">
                </div>
                -->
                <!--
                <div class="form_input">
                    <label for="" class="bold_label">Zusatz-Element
                        <small><sub>(e)</sub></small></label>
                    <select name="add_elements2" id="Sendegebiet" required
                        class="input_field">
                        <option value="-" <?php echo isSelected('add_elements2', '-'); ?>>-</option>
                        <option value="Teaser (15&quot;)" <?php echo isSelected('add_elements2', 'Teaser (15")'); ?>>Teaser (15")</option>
                        <option value="Backseller (15&quot;)" <?php echo isSelected('add_elements2', 'Backseller (15")'); ?>>Backseller (15")</option>
                        <option value="Teaser + Backseller (15&quot;)" <?php echo isSelected('add_elements2', 'Teaser + Backseller (15")'); ?>>Teaser + Backseller (15")</option>
                        <option value="Imagespot (15-30 Sekunden)" <?php echo isSelected('add_elements2', 'Imagespot (15-30 Sekunden)'); ?>>Imagespot (15-30 Sekunden)</option>
                        <option value="Teaser + Imagespot (15&quot; + 15-30&quot;)" <?php echo isSelected('add_elements2', 'Teaser + Imagespot (15" + 15-30")'); ?>>Teaser + Imagespot (15" + 15-30")</option>
                        <option value="Nachbericht-Infomercial (60&quot;)" <?php echo isSelected('add_elements2', 'Nachbericht-Infomercial (60")'); ?>>Nachbericht-Infomercial (60")</option>
                        <option value="Teaser + Nachbericht-Infomercial (15&quot; + 60&quot;)" <?php echo isSelected('add_elements2', 'Teaser + Nachbericht-Infomercial (15" + 60")'); ?>>Teaser + Nachbericht-Infomercial (15" + 60")</option>
                    </select>
                </div>
                -->
                
                <div class="form_input">
                    <label for="" class="bold_label">Sprecherwunsch</label>
                    <select name="speaker_request" id="Sprecherwunsch" required
                        class="input_field">
                        <option value="-" <?php echo isSelected('speaker_request', '-'); ?>>-</option>
                        <option value="weiblich" <?php echo isSelected('speaker_request', 'weiblich'); ?>>weiblich</option>
                        <option value="männlich" <?php echo isSelected('speaker_request', 'männlich'); ?>>männlich</option>
                        <option value="werblich" <?php echo isSelected('speaker_request', 'werblich'); ?>>werblich</option>
                        <option value="redaktionell anmutend" <?php echo isSelected('speaker_request', 'redaktionell anmutend'); ?>>redaktionell anmutend</option>
                    </select>
                </div>
                <div class="form_input">
                    <label for="" class="bold_label">O-Ton Integration</label>
                    <select name="oton_integration" id="oton_Integration"
                        required class="input_field">
                        <option value="-" <?php echo isSelected('oton_integration', '-'); ?>>-</option>
                        <option value="O-Töne gewünscht" <?php echo isSelected('oton_integration', 'O-Töne gewünscht'); ?>>O-Töne gewünscht</option>
                        <option value="keine O-Töne" <?php echo isSelected('oton_integration', 'keine O-Töne'); ?>>keine O-Töne</option>
                        <option value="O-Töne optional" <?php echo isSelected('oton_integration', 'O-Töne optional'); ?>>O-Töne optional</option>
                        <option value="O-Ton-Aufnahme KR-Studio" <?php echo isSelected('oton_integration', 'O-Ton-Aufnahme KR-Studio'); ?>>O-Ton-Aufnahme KR-Studio</option>
                        <option value="tba" <?php echo isSelected('oton_integration', 'tba'); ?>>tba</option>
                        <option value="noch unklar" <?php echo isSelected('oton_integration', 'noch unklar'); ?>>noch unklar</option>
                    </select>
                </div>
                <div class="lineer_textarea"></div>
                <div class="row_three_grid">
                    <div class="check_box">
                        <label for="checkbox1">Reporting gewünscht</label>
                        <input type="checkbox" name="decision[]" id="checkbox1" value="Reporting gewünscht"
                            class="input_checkbox" <?php echo isChecked('decision', 'Reporting gewünscht'); ?>>
                    </div>
                    <!--
                    <div class="check_box">
                        <label for="checkbox2">Produktion inhouse</label>
                        <input type="checkbox" name="decision[]" id="checkbox2" value="Produktion inhouse"
                            class="input_checkbox" <?php echo isChecked('decision', 'Produktion inhouse'); ?>>
                    </div>
                    -->
                    <div class="check_box">
                        <label for="checkbox3">Teilnahme Sales am Briefing</label>
                        <input type="checkbox" name="decision[]" id="checkbox3" value="Teilnahme Sales am Briefing"
                            class="input_checkbox" <?php echo isChecked('decision', 'Teilnahme Sales am Briefing'); ?>>
                    </div>
                </div>
                <div class="row_input_group">
                    <div class="form_input">
                        <label for="" class="bold_label">Advertorial online ab</label>
                        <input type="text" name="online_form" id="firma2" required
                            class="input_field" value="<?php echo getValue('online_form'); ?>">
                    </div>
                    <!--
                    <div class="form_input">
                        <label for="" class="bold_label">Laufzeit in
                            Wochen</label>
                        <select name="weeks_duration" id="Laufzeit" required
                            class="input_field">
                            <option value="-" <?php echo isSelected('weeks_duration', '-'); ?>>-</option>
                            <option value="4 Wochen" <?php echo isSelected('weeks_duration', '4 Wochen'); ?>>4 Wochen</option>
                            <option value="10 Wochen" <?php echo isSelected('weeks_duration', '10 Wochen'); ?>>10 Wochen</option>
                            <option value="3 Monate" <?php echo isSelected('weeks_duration', '3 Monate'); ?>>3 Monate</option>
                            <option value="bis Dezember 2024" <?php echo isSelected('weeks_duration', 'bis Dezember 2024'); ?>>bis Dezember 2024</option>
                        </select>
                    </div>
                    -->
                    
                </div>
                <div class="form_input">
                    <label for="" class="bold_label">Advertorial Hinweise</label>
                    <input type="text" name="notes" id="Hinweise" required
                        class="input_field" value="<?php echo getValue('notes'); ?>">
                </div>
                <button class="submit_button" type="submit">
                    <div class="button_text">Für Vertrieb: Produktion beauftragen</div>
                </button>
            </form>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
    <!-- Toastr JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="includes/index.js"></script>

    <?php
    if (isset($_GET['salesID'])) {
        echo '<script>toastr.success("Eintrag erfolgreich geladen!");</script>';
    }
    ?>
</body>

</html>