<?php
require_once dirname(__FILE__) . "/vendor/autoload.php";

use OCDPassSlip\History;

$limit = 10;
$pageNumber = isset($_GET["page"]) && is_numeric($_GET["page"]) ? (int)$_GET["page"] : 1;
$recordTotal = History::getTotal()["total_records"];
$totalPages = ceil($recordTotal / $limit);

if ($pageNumber > $totalPages) {
    $pageNumber = $totalPages;
}
if ($pageNumber < 1) {
    $pageNumber = 1;
}

$offset = ($pageNumber - 1) * $limit;

$history = History::getAll($limit, $offset);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="/OCDPassSlip/public/img/ocd.png">
    <link rel="stylesheet" href="public/style/history.css">
    <title>Pass Slips</title>
</head>

<body>
    <header>
        <nav>
            <img src="/ocdpassslip/public/img/ocd.png" alt="logo">
            <div>
                <h1>Office of Civil Defense</h1>
                <p>Cordillera Administrative Region</p>
            </div>
        </nav>
        <div>
            <h2>History</h2>
            <a href="/ocdpassslip/">&larr; Back to Home</a>
        </div>
    </header>
    <main class="container">
        <?php
        if ($history) {
        ?>
            <table>
                <thead>
                    <tr>
                        <th rowspan="2">Personnel</th>
                        <th rowspan="2" id="signatories">Signatories</th>
                        <th colspan="2" id="date">Date</th>
                        <th colspan="2" id="time">Time</th>
                        <th colspan="2" id="request">Request</th>
                        <th rowspan="2">Destination</th>
                        <th rowspan="2">Purpose</th>
                    </tr>
                    <tr>
                        <th>Requested</th>
                        <th>Accomp.</th>
                        <th>Departure</th>
                        <th>Return</th>
                        <th>Pers.</th>
                        <th>Off.</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    foreach ($history as $hist) { ?>
                        <tr>
                            <td>
                                <?php
                                foreach (explode("%%", $hist["personnels"]) as $name) {
                                    echo explode(" | ", $name)[0] . "<br />";
                                }
                                ?>
                            </td>
                            <td>
                                <p><strong>Section Chief: </strong><br /><?php echo htmlspecialchars($hist["section_chief"]); ?></p>
                                <p><strong>EOC Manager: </strong><br /><?php echo htmlspecialchars($hist["eoc_manager"]); ?></p>
                            </td>
                            <td class="center"><?= htmlspecialchars($hist["date_requested"]) ?></td>
                            <td class="center"><?= htmlspecialchars($hist["date_accomplished"]) ?></td>
                            <td class="center"><?= htmlspecialchars(explode(" - ", $hist["return_departure"])[0]) ?></td>
                            <td class="center"><?= htmlspecialchars(explode(" - ", $hist["return_departure"])[1]) ?></td>
                            <td class="center">
                                <?= $hist["request_type"] === "personal" ? "<svg clip-rule='evenodd' fill-rule='evenodd' stroke-linejoin='round' stroke-miterlimit='2' viewBox='0 0 24 24' xmlns='http://www.w3.org/2000/svg'><path d='m11.998 2.005c5.517 0 9.997 4.48 9.997 9.997 0 5.518-4.48 9.998-9.997 9.998-5.518 0-9.998-4.48-9.998-9.998 0-5.517 4.48-9.997 9.998-9.997zm-5.049 10.386 3.851 3.43c.142.128.321.19.499.19.202 0 .405-.081.552-.242l5.953-6.509c.131-.143.196-.323.196-.502 0-.41-.331-.747-.748-.747-.204 0-.405.082-.554.243l-5.453 5.962-3.298-2.938c-.144-.127-.321-.19-.499-.19-.415 0-.748.335-.748.746 0 .205.084.409.249.557z' fill-rule='nonzero'/></svg>" : "" ?>
                            </td>
                            <td class="center">
                                <?= $hist["request_type"] === "official" ? "<svg clip-rule='evenodd' fill-rule='evenodd' stroke-linejoin='round' stroke-miterlimit='2' viewBox='0 0 24 24' xmlns='http://www.w3.org/2000/svg'><path d='m11.998 2.005c5.517 0 9.997 4.48 9.997 9.997 0 5.518-4.48 9.998-9.997 9.998-5.518 0-9.998-4.48-9.998-9.998 0-5.517 4.48-9.997 9.998-9.997zm-5.049 10.386 3.851 3.43c.142.128.321.19.499.19.202 0 .405-.081.552-.242l5.953-6.509c.131-.143.196-.323.196-.502 0-.41-.331-.747-.748-.747-.204 0-.405.082-.554.243l-5.453 5.962-3.298-2.938c-.144-.127-.321-.19-.499-.19-.415 0-.748.335-.748.746 0 .205.084.409.249.557z' fill-rule='nonzero'/></svg>" : "" ?>
                            </td>
                            <td><?= htmlspecialchars($hist["destination"]) ?></td>
                            <td><?= htmlspecialchars($hist["purposes"]) ?></td>
                        </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>
            <div class="button-container">
                <button type="button" id="prev">Previous</button>
                <button type="button" data-total-pages="<?= $totalPages ?>" id="next">Next</button>
            </div>
        <?php
        } else {
            echo "<h1>No Data to Display</h1>";
        }
        ?>
    </main>

    <script src="/ocdpassslip/public/script/history.js"></script>
</body>

</html>