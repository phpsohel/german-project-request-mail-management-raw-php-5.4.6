<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Toastr CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

    <link rel="stylesheet" href="includes/index.css?v=<?php echo filemtime('includes/index.css'); ?>">
    <style>
        /* Client requested proportion changes only */
        .client-width-row {
            display: grid !important;
            grid-template-columns: minmax(0, 1.7fr) minmax(0, 1fr);
            gap: 18px;
            align-items: end;
        }
        .client-width-row .form_input {
            width: 100%;
            min-width: 0;
        }
        .client-width-row .input_field {
            width: 100%;
            box-sizing: border-box;
        }
        @media (max-width: 768px) {
            .client-width-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
    <title>Projektmeldung</title>
</head>

<body>
    <div class="main_content">
        <div class="main_form">
            <form action="controllers/add-new.php" method="POST" id="submittingForm">
                <div class="page-header">
                    <h1>Projektmeldung</h1>
                    <a href="index.php" class="action-button">Gesamtübersicht</a>
                </div>
                <div class="form_input">
                    <label for="">Zuständiger Vertriebler:</label>
                    <input type="text" name="sales" id="vertrieb" required
                        class="input_field">
                </div>
                <div class="form_input">
                    <label for="">Telefon:</label>
                    <input type="text" name="phone" id="Telefon" required
                        class="input_field">
                </div>
                <div class="form_input">
                    <label for="">Email:</label>
                    <input type="email" name="email" id="email" required
                        class="input_field">
                </div>
                <div class="lineer"></div>
                <div class="row_input_group client-width-row">
                    <div class="form_input">
                        <label for="firma2" class="bold_label">Firma:</label>
                        <input type="text" name="compamy_2" id="firma2" required
                            class="input_field">
                        <input type="hidden" name="compamy_2" id="compamy_2_hidden">
                    </div>
                    <div class="form_input">
                        <label for="marke" class="bold_label">Marke:</label>
                        <input type="text" name="brand" id="marke" required
                            class="input_field">
                    </div>
                </div>
                <div class="row_input_group client-width-row">
                    <div class="form_input">
                        <label for="Produktionsart" class="bold_label">Produktionsart</label>
                        <select name="product_type" id="Produktionsart"
                            required class="input_field">
                            <option value="-" selected="true">-</option>
                            <option value="Funkspot (15-50 Sekunden)">Funkspot
                                (15-50 Sekunden)</option>
                            <option value="Kolumnen-Episoden mit O-Ton (60 Sekunden)">
                                Kolumnen-Episoden mit O-Ton (60 Sekunden)</option>
                            <option value="Kolumnen-Episoden ohne O-Ton (60 Sekunden)">
                                Kolumnen-Episoden ohne O-Ton (60 Sekunden)</option>
                            <option
                                value="Presenting (5-8 Sekunden) | nicht werblich!!!">
                                Presenting (5-8 Sekunden) | nicht werblich!!!
                            </option>
                            <option
                                value="Sendung (60 Minuten mit 12 Minuten Wort)">
                                Sendung (60 Minuten mit 12 Minuten Wort)</option>
                            <option
                                value="Sendung (60 Minuten mit 9 Minuten Wort)">
                                Sendung (60 Minuten mit 9 Minuten Wort)</option>
                            <option
                                value="Talk (30 Minuten mit 6 Minuten Wort)">
                                Talk (30 Minuten mit 6 Minuten Wort)</option>
                            <option
                                value="Tipp um Halb (20 Sekunden ohne Verpackung)">
                                Tipp um Halb (20 Sekunden ohne Verpackung)
                            </option>
                            <option
                                value="Infomercial ohne O-Ton (45-60 Sekunden)">
                                Infomercial ohne O-Ton (45-60 Sekunden)</option>
                            <option value="Infomercial mit O-Ton (60 Sekunden)">
                                Infomercial mit O-Ton (60 Sekunden)</option>
                            <option value="LiveReader (60-75 Sekunden) immer ohne O-Ton">
                                LiveReader (60-75 Sekunden) immer ohne O-Ton</option>
                        </select>
                    </div>
                    <div class="form_input">
                        <label for="prod_label" class="bold_label">Label</label>
                        <select name="prod_label" id="prod_label" required
                            class="input_field">
                            <option value="-" selected="true">-</option>
                            <option value="Gesunde Stunde">Gesunde Stunde
                            </option>
                            <option value="Reiselust">Reiselust</option>
                            <option value="Lesezeit">Lesezeit</option>
                            <option value="Klassik Radio Special">Klassik Radio
                                Special</option>
                            <option value="Seitenreise">Seitenreise</option>
                            <option value="Healthcare Talk">Healthcare Talk
                            </option>
                            <option value="Beauty Talk">Beauty Talk</option>
                            <option value="Selfcare Talk">Selfcare Talk</option>
                            <option value="Hörbuchzeit">Hörbuchzeit</option>
                            <option value="Autorensteckbrief">Autorensteckbrief
                            </option>
                            <option value="Kriminalton">Kriminalton</option>
                            <option value="Seitenweise">Seitenweise</option>
                            <option value="Filmtipp">Filmtipp</option>
                            <option value="Sonstiges">Sonstiges</option>
                        </select>
                    </div>
                </div>
                <div class="form_input">
                    <label for="" class="bold_label">Anzahl <span
                            class="normal_label_text">Motive, Episoden,
                            Takes</span>
                    </label>
                    <input type="text" name="number_of_takes" id="Anzahl" required
                        class="input_field">
                </div>
                <div class="all_in_line">
                    <div class="form_input">
                        <label for="" class="bold_label">Sendestart:</label>
                        <div class="short_input_holder">
                            <div class="left_side">KW</div>
                            <input type="text" class="short_input" name="borad_cast_start"
                                id="kw" required>
                        </div>
                        <input type="date" class="input_field" name="broadcast_time"
                            id="broad_time">
                    </div>
                    <div class="form_input">
                        <label for="" class="bold_label">Datum KR
                            Sendung</label>
                        <input type="text" name="date_kr_broadcast" id="kr_sending"
                            class="input_field">
                    </div>
                    <div class="form_input">
                        <label for="" class="bold_label">Uhrzeit KR
                            Sendung</label>
                        <select name="time_kr_broadcast" id="time_kr_broadcast" required
                            class="input_field">
                            <option value="-" selected="true">-</option>
                            <option value="Samstag 13-14 Uhr">Samstag 13-14 Uhr
                            </option>
                            <option value="Samstag 13:00-13:30 Uhr">Samstag
                                13:00-13:30 Uhr</option>
                            <option value="Samstag 13:30-14:00 Uhr">Samstag
                                13:30-14:00 Uhr</option>
                            <option value="Samstag 17-18 Uhr">Samstag 17-18 Uhr
                            </option>
                            <option value="Samstag 17:00-17:30 Uhr">Samstag
                                17:00-17:30 Uhr</option>
                            <option value="Samstag 17:30-18:00 Uhr">Samstag
                                17:30-18:00 Uhr</option>
                            <option value="Sonntag 11-12 Uhr">Sonntag 11-12 Uhr
                            </option>
                            <option value="Sonntag 11:00-11:30 Uhr">Sonntag
                                11:00-11:30 Uhr</option>
                            <option value="Sonntag 11:30-12:00 Uhr">Sonntag
                                11:30-12:00 Uhr</option>
                            <option value="Sonntag 14-15 Uhr">Sonntag 14-15 Uhr
                            </option>
                            <option value="Sonntag 14:00-14:30 Uhr">Sonntag
                                14:00-14:30 Uhr</option>
                            <option value="Sonntag 14:30-15:00 Uhr">Sonntag
                                14:30-15:00 Uhr</option>
                            <option value="Sonntag 17-18 Uhr">Sonntag 17-18 Uhr
                            </option>
                            <option value="Sonntag 17:00-17:30 Uhr">Sonntag
                                17:00-17:30 Uhr</option>
                            <option value="Sonntag 17:30-18:00 Uhr">Sonntag
                                17:30-18:00 Uhr</option>
                        </select>
                    </div>
                </div>
                <div class="form_input">
                    <label for="" class="bold_label">Sendegebiet</label>
                    <select name="broadcast_area" id="Sendegebiet" required
                        class="input_field">
                        <option value="-" selected="true">-</option>
                        <option value="KR Deutschland">KR Deutschland</option>
                        <option value="KR Österreich">KR Österreich</option>
                        <option value="KR Schweiz">KR Schweiz</option>
                        <option value="BR Deutschland">BR Deutschland</option>
                        <option value="BR Österreich">BR Österreich</option>
                        <option value="BR Südtirol">BR Südtirol</option>
                        <option value="KR Deutschland + Österreich">KR Deutschland +
                            Österreich</option>
                        <option value="BR Deutschland + Österreich">BR Deutschland +
                            Österreich</option>
                        <option value="KR Deutschland + Schweiz">KR Deutschland +
                            Schweiz</option>
                        <option value="KR Deutschland + Österreich + Schweiz">
                            KR Deutschland + Österreich + Schweiz</option>
                        <option value="BR Deutschland + Südtirol">BR Deutschland +
                            Südtirol</option>
                        <option value="BR Deutschland + Österreich + Südtirol">
                            BR Deutschland + Österreich + Südtirol</option>
                        <option
                            value="KR regionale Ausstrahlung in einem Bundesland">
                            KR regionale Ausstrahlung in einem Bundesland</option>
                        <option
                            value="KR nationale Ausstrahlung ab 3 Bundesländern">
                            KR nationale Ausstrahlung ab 3 Bundesländern
                        </option>
                        <option value="Webradio">Webradio</option>
                        <option value="Digitalkombi Deutschland">Digitalkombi Deutschland</option>
                        <option
                            value="KR + BR Deutschland">
                            KR + BR Deutschland</option>
                        <option
                            value="KR + BR Deutschland + Österreich">
                            KR + BR Deutschland + Österreich</option>
                    </select>
                </div>
                <div class="form_input">
                    <label for="" class="bold_label">Zusatz-Element</label>
                    <select name="additional_elements" id="Sendegebiet" required
                        class="input_field add_elem_input">
                        <option value="-" selected="true">-</option>
                        <option
                            value="Teaser (im Vorfeld von Sendung oder Talk | 15 Sekunden)">
                            Teaser (im Vorfeld von Sendung oder Talk | 15
                            Sekunden)</option>
                        <option
                            value="Teaser (im Vorfeld von Sendung oder Talk | 20 Sekunden)">
                            Teaser (im Vorfeld von Sendung oder Talk | 20
                            Sekunden)</option>
                        <option
                            value="Backseller (im Nachgang von Sendung oder Talk | 15 Sekunden)">
                            Backseller (im Nachgang von Sendung oder Talk | 15
                            Sekunden)</option>
                        <option
                            value="Backseller (im Nachgang von Sendung oder Talk | 20 Sekunden)">
                            Backseller (im Nachgang von Sendung oder Talk | 20
                            Sekunden)</option>
                        <option value="Imagespot (15-30 Sekunden)">Imagespot
                            (15-30 Sekunden) </option>
                        <option value="Nachbericht-Infomercial (60 Sekunden)">
                            Nachbericht-Infomercial (60 Sekunden)</option>
                    </select>
                </div>
                <div class="form_input">
                    <label for="" class="bold_label">O-Ton Integration</label>
                    <select name="Integration" id="Integration" required
                        class="input_field">
                        <option value="-" selected="true">-</option>
                        <option value="O-Töne gewünscht">O-Töne gewünscht
                        </option>
                        <option value="keine O-Töne">keine O-Töne</option>
                        <option value="O-Töne optional">O-Töne optional</option>
                        <option value="O-Ton-Aufnahme KR-Studio">O-Ton Aufnahme
                            KR-Studio</option>
                        <option value="tba">tba</option>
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
                    <textarea name="breif_text" id=""
                        class="breif_textarea_main" minlength="20"></textarea>
                </div>
                <div class="lineer_textarea"></div>
                <div class="form_input">
                    <label for="" class="bold_label">Online-Einbindung</label>
                    <select name="online_integration" id="OnlineEinbindung"
                        required class="input_field">
                        <option value="-" selected="true">-</option>
                        <option
                            value="Kurzes Advertorial (Texte werden vom Kunden geliefert) 4 WO">
                            Kurzes Advertorial (Texte werden vom Kunden geliefert) 4 WO
                        </option>
                    </select>
                </div>





                <button class="submit_button" type="submit">
                    <div class="button_text">Absenden</div>
                </button>
            </form>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
    <!-- Toastr JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <!-- <script src="includes/index.js"></script> -->



    <script>
        function getISOWeek(date) {
            const target = new Date(Date.UTC(date.getFullYear(), date.getMonth(), date.getDate()));
            const dayNum = target.getUTCDay() || 7;
            target.setUTCDate(target.getUTCDate() + 4 - dayNum);
            const yearStart = new Date(Date.UTC(target.getUTCFullYear(), 0, 1));
            return Math.ceil((((target - yearStart) / 86400000) + 1) / 7);
        }

        document.addEventListener('DOMContentLoaded', function () {
            const dateInput = document.getElementById('broad_time');
            const kwInput = document.getElementById('kw');
            const companyInput = document.getElementById('firma2');
            const companyHidden = document.getElementById('compamy_2_hidden');

            if (dateInput && kwInput) {
                dateInput.addEventListener('change', function () {
                    if (!this.value) {
                        kwInput.value = '';
                        return;
                    }
                    kwInput.value = getISOWeek(new Date(this.value));
                });
            }

            if (companyInput && companyHidden) {
                const syncCompany = function () {
                    companyHidden.value = companyInput.value;
                };
                syncCompany();
                companyInput.addEventListener('input', syncCompany);
                const form = document.getElementById('submittingForm');
                if (form) form.addEventListener('submit', syncCompany);
            }
        });
    </script>

    <?php
    if (isset($_GET['error'])) {
        echo '<script>toastr.error("Ungültiger Zugriff!");</script>';
    }
    ?>
</body>

</html>