<?php

require_once dirname(__FILE__) . "/vendor/autoload.php";

use OCDPassSlip\Employee;

session_start();

$employees = Employee::getAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="/OCDPassSlip/public/img/ocd.png">
    <link rel="stylesheet" href="public/style/employees.css">
    <title>Employees</title>
</head>

<body>
    <main>
        <header>
            <a href="/ocdpassslip/">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                    <path d="M21 13v10h-6v-6h-6v6h-6v-10h-3l12-12 12 12h-3zm-1-5.907v-5.093h-3v2.093l3 3z" />
                </svg>
            </a>
            <h1 id="page-title">LIST OF EMPLOYEES</h1>
            <button type="button" id="create">Create</button>
            <p>Total of <strong><?= count($employees) ?></strong> employees</p>
        </header>
        <?php
        if (isset($_SESSION["status"])) {
            echo "<p class='status'>" . $_SESSION["status"] . "</p>";
        }

        unset($_SESSION["status"]);
        ?>
        <table>
            <thead>
                <td>Name</td>
                <td>Position</td>
                <td>Office/Service/Division</td>
                <td></td>
            </thead>
            <tbody>
                <?php foreach ($employees as $employee) : ?>
                    <tr>
                        <td><?= htmlspecialchars($employee["name"]) ?></td>
                        <td><?= htmlspecialchars($employee["position"]) ?></td>
                        <td><?= htmlspecialchars($employee["office"]) ?></td>
                        <td>
                            <button type="button" class="edit" data-eoc="<?= htmlspecialchars($employee["eoc_manager"]) ?>" data-section="<?= htmlspecialchars($employee["section_chief"]) ?>" data-emp-details="<?= htmlspecialchars($employee["name"]) . "%" . htmlspecialchars($employee["position"]) . "%" . htmlspecialchars($employee["office"]) ?>" data-emp-id="<?= htmlspecialchars($employee["id"]) ?>">EDIT</button>

                            <form action="delete.php" method="POST" class="delete-form">
                                <input type="hidden" name="id" value="<?= htmlspecialchars($employee["id"]) ?>">
                                <button class="delete-button" type="submit">DELETE</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>

    <dialog id="edit-form-dialog">
        <form action="" method="POST">
            <h1 id="form-title"></h1>
            <input type="hidden" name="id" id="id">
            <input type="text" name="name" id="name" placeholder="Name" required>
            <input type="text" name="position" id="position" placeholder="Position" required>
            <input type="text" name="office" id="office" placeholder="Office" required>
            <div id="signee">
                <input type="checkbox" name="section_chief" id="sec-chief">
                <label for="sec-chief">Section Chief</label>
                <input type="checkbox" name="eoc_manager" id="eoc-manager">
                <label for="eoc-manager">EOC Manager</label>
            </div>
            <button type="button" id="cancel-dialog">Cancel</button>
            <button type="submit" id="dialog-submit"></button>
        </form>
    </dialog>

    <script src="public/script/employees.js"></script>
</body>

</html>