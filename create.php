<?php

require_once dirname(__FILE__) . "/vendor/autoload.php";

use OCDPassSlip\Employee;

session_start();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("employees.php");
    die();
}

if (Employee::create($_POST)) {
    $_SESSION["status"] = "Employee successfully added.";
    header("location: employees.php");
    die();
}
