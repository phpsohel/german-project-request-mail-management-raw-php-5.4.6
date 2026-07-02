<!DOCTYPE html>
<html lang="de">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/paginationjs/2.1.5/pagination.css">

    <link rel="stylesheet" href="includes/index.css?v=<?php echo file_exists('includes/index.css') ? filemtime('includes/index.css') : time(); ?>">

    <style>
        .main_content {
            max-width: unset;
            margin: 2rem 5rem;
        }

        .nolink {
            color: #000;
            text-decoration: none;
        }

        .hidden-content {
            display: none;
        }
    </style>

    <title>Projektübersicht</title>
</head>

<body>
    <div class="main_content">
        <div class="page-header">
            <a href="index.php" class="nolink">
                <h1>Projektübersicht</h1>
            </a>

            <div class="flex gap-4">
                <a href="new-entry.php" class="action-button">Neue Meldung</a>
            </div>
        </div>

        <?php
        include 'includes/database.php';

        $rows = [];

        try {
            $conn = new PDO(
                "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
                $username,
                $password
            );

            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $stmt = $conn->prepare("
                SELECT 
                    unique_id,
                    sales,
                    compamy_2,
                    brand,
                    product_type
                FROM formdata
                ORDER BY id DESC
            ");

            $stmt->execute();
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            echo "<script>console.error('Database Error: " . addslashes($e->getMessage()) . "');</script>";
            $rows = [];
        }
        ?>

        <div class="search-box">
            <input type="text" id="search-input" placeholder="Suche...">
        </div>

        <div class="main_form">
            <div id="table_container">
                <table class="data-table" id="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Vertrieb</th>
                            <th>Firma</th>
                            <th>Marke</th>
                            <th>Projektübersicht</th>
                            <th>Aktionen</th>
                        </tr>
                    </thead>

                    <tbody id="table-body"></tbody>
                </table>
            </div>

            <div class="pagination-container" id="pagination-container"></div>
            <div class="total-count" id="total-count" style="margin: 10px 0; font-weight: bold;"></div>
        </div>
    </div>

    <script>
        const tableData = <?php echo json_encode($rows, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;
    </script>

    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/paginationjs/2.1.5/pagination.min.js"></script>

    <script>
        $(document).ready(function () {

            function escapeHtml(text) {
                if (text === null || text === undefined) return '';
                return String(text)
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            }

            function renderTable(data) {
                let html = '';

                if (data.length === 0) {
                    const isSearching = $('#search-input').val().trim() !== '';

                    html = `
                        <tr>
                            <td colspan="6" class="no-data-message">
                                ${isSearching ? 
                                    'Keine passenden Daten gefunden' : 
                                    'Noch keine Daten vorhanden! Neuen Eintrag erstellen'}
                            </td>
                        </tr>
                    `;
                } else {
                    data.forEach(row => {
                        html += `
                            <tr>
                                <td>${escapeHtml(row.unique_id)}</td>
                                <td>${escapeHtml(row.sales)}</td>
                                <td>${escapeHtml(row.compamy_2)}</td>
                                <td>${escapeHtml(row.brand)}</td>
                                <td>${escapeHtml(row.product_type)}</td>
                                <td>
                                    <a href="edit-entry.php?salesID=${encodeURIComponent(row.unique_id)}" class="action-button">
                                        Bearbeiten
                                    </a>
                                </td>
                            </tr>
                        `;
                    });
                }

                $('#table-body').html(html);
            }

            function updateTotalCount(count) {
                $('#total-count').text(`Gesamtanzahl: ${count}`);
            }

            updateTotalCount(tableData.length);

            $('#pagination-container').pagination({
                dataSource: tableData,
                pageSize: 10,
                callback: function (data) {
                    renderTable(data);
                }
            });

            $('#search-input').on('keyup', function () {
                const query = $(this).val().toLowerCase();

                const filtered = tableData.filter(row =>
                    Object.values(row).some(val =>
                        String(val ?? '').toLowerCase().includes(query)
                    )
                );

                $('#pagination-container').pagination('destroy').pagination({
                    dataSource: filtered,
                    pageSize: 10,
                    callback: function (data) {
                        renderTable(data);
                    }
                });

                updateTotalCount(filtered.length);
            });

        });
    </script>

    <?php
    if (isset($_GET['deleted'])) {
        echo '<script>toastr.info("Formular gelöscht.");</script>';
    }

    if (isset($_GET['entry_hidden'])) {
        echo '<script>toastr.success("Eintrag wurde erfolgreich ausgeblendet");</script>';
    }
    ?>

</body>
</html>