<?php

require_once __DIR__ . "/vendor/autoload.php";

require_once __DIR__ . "/src/CreatePdf.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    die();
}

save($_POST);
generatePdf($_POST);
