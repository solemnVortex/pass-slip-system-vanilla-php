<?php
require_once dirname(__FILE__) . "/vendor/autoload.php";

use OCDPassSlip\Employee;

$employees = Employee::getAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="public/img/ocd.png">
    <link rel="stylesheet" href="public/style/style.css">
    <title>OCD | QF Pass Slip</title>
</head>

<body>
    <div>
        <form action="generate-pdf.php" id="pass-slip-form" method="POST">
            <button type="button" id="options">
                <svg clip-rule="evenodd" fill-rule="evenodd" stroke-linejoin="round" stroke-miterlimit="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="m16.5 11.995c0-1.242 1.008-2.25 2.25-2.25s2.25 1.008 2.25 2.25-1.008 2.25-2.25 2.25-2.25-1.008-2.25-2.25zm-6.75 0c0-1.242 1.008-2.25 2.25-2.25s2.25 1.008 2.25 2.25-1.008 2.25-2.25 2.25-2.25-1.008-2.25-2.25zm-6.75 0c0-1.242 1.008-2.25 2.25-2.25s2.25 1.008 2.25 2.25-1.008 2.25-2.25 2.25-2.25-1.008-2.25-2.25z" />
                </svg>
            </button>
            <div id="menu-backdrop" class="hidden"></div>
            <div id="options-menu" class="hidden">
                <a href="pass-slips.php">Pass Slips History</a>
                <a href="employees.php">Employees</a>
            </div>
            <img src="public/img/ocd.png" alt="OCD Logo" id="logo">
            <div>
                <div class="date-inputs">
                    <div class="form-control">
                        <input type="date" name="date-accomplished" id="date-accomplished" tabindex="5" required>
                        <label for="date-accomplished">Date Accomplished</label>
                    </div>
                    <div class="form-control">
                        <input type="date" name="date-requested" id="date-requested" tabindex="6" required>
                        <label for="date-requested">Date Requested</label>
                    </div>
                    <div class="checkbox">
                        <!-- PLEASE USE RADIO BUTTON INSTEAD -->
                        <div>
                            <input type="checkbox" value="official" name="official" id="official" tabindex="7">
                            <label for="official" class="request-checkbox">Official</label>
                        </div>
                        <div>
                            <input type="checkbox" value="personal" name="personal" id="personal" tabindex="8">
                            <label for="personal" class="request-checkbox">Personal</label>
                        </div>
                    </div>
                </div>
                <div id="time">
                    <div class="form-control">
                        <input type="time" name="departure" id="departure" tabindex="9" required>
                        <label for="departure">Expected Time of <strong>Departure</strong></label>
                    </div>
                    <div class="form-control">
                        <input type="time" name="return" id="return" tabindex="10" required>
                        <label for="return">Expected Time of <strong>Return</strong></label>
                    </div>
                    <div>
                        <input type="checkbox" name="onwards" id="onwards" tabindex="11">
                        <label for="onwards">Onwards</label>
                    </div>
                </div>

                <fieldset id="personnel">
                    <legend>Personnel</legend>
                    <div id="add-personnel-container">
                        <div class="form-control">
                            <input list="emp-list" name="personnel[0][name-sign]" id="name-sign-0" tabindex="12" autocomplete="off" required>
                            <label for="name-sign-0">Name</label>
                            <datalist id="emp-list">
                                <?php
                                foreach ($employees as $employee) {
                                    echo "<option value='{$employee["name"]} | {$employee["position"]} | {$employee["office"]}' />";
                                }
                                ?>
                            </datalist>
                        </div>
                    </div>

                    <button type="button" tabindex="13" id="add-personnel">Add More</button>
                </fieldset>
                <div class="form-control">
                    <input type="text" name="destination" id="destination" tabindex="14" required>
                    <label for="destination">Destination</label>
                </div>
                <div class="form-control">
                    <textarea name="purpose" id="purpose" tabindex="15" required></textarea>
                    <label for="purpose">Purpose</label>
                </div>
                <div class="form-control">
                    <select id="section-chief" name="section-chief" tabindex="16" required>
                        <option value="">Section Chief</option>
                        <?php
                        foreach ($employees as $employee) {
                            if ($employee["section_chief"] == 1) {
                                echo "<option value='{$employee["name"]}'>{$employee["name"]}</option>";
                            }
                        }
                        ?>
                    </select>
                    <label for="section-chief">Section Chief</label>
                </div>
                <div class="form-control">
                    <select id="eoc-manager" name="eoc-manager" tabindex="17" required>
                        <option value="">EOC Manager</option>
                        <?php
                        foreach ($employees as $employee) {
                            if ($employee["eoc_manager"] == 1) {
                                echo "<option value='{$employee["name"]}'>{$employee["name"]}</option>";
                            }
                        }
                        ?>
                    </select>
                    <label for="section-chief">EOC Manager</label>
                </div>
            </div>
            <button type="submit" tabindex="18">Generate PDF</button>

            <p id="created-by">
                This app is created by Jasper Y. Agbuya during an internship with Office of Civil Defense Cordillera.
            </p>
        </form>
    </div>

    <div id="purposes-modal-backdrop" class="hidden"></div>
    <div id="purposes-modal" class="hidden">
        <h1>Select Purposes</h1>
        <div id="selectable-menu">
            <div class="selectable">
                <p>Buy Foods for EOC</p>
            </div>
            <div class="selectable">
                <p>Pay Supplier</p>
            </div>
            <div class="selectable">
                <p>Collection of SOA</p>
            </div>
            <div class="selectable">
                <p>For Signature of Documents</p>
            </div>
            <div class="selectable">
                <p>Errands</p>
            </div>
        </div>
        <div>
            <textarea id="other-purposes" placeholder="Other Purposes (Separated by a Comma)"></textarea>
        </div>
        <button type="button" id="modal-cancel">Cancel</button>
        <button type="button" id="modal-confirm">Confirm</button>
    </div>

    <dialog id="confirm-dialog">
        <h1>Generate PDF?</h1>
        <p id="warning"><svg clip-rule="evenodd" fill-rule="evenodd" stroke-linejoin="round" stroke-miterlimit="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path d="m2.095 19.886 9.248-16.5c.133-.237.384-.384.657-.384.272 0 .524.147.656.384l9.248 16.5c.064.115.096.241.096.367 0 .385-.309.749-.752.749h-18.496c-.44 0-.752-.36-.752-.749 0-.126.031-.252.095-.367zm9.907-6.881c-.414 0-.75.336-.75.75v3.5c0 .414.336.75.75.75s.75-.336.75-.75v-3.5c0-.414-.336-.75-.75-.75zm-.002-3c-.552 0-1 .448-1 1s.448 1 1 1 1-.448 1-1-.448-1-1-1z" fill-rule="nonzero" />
            </svg>
            Please confirm if the details are correct.</p>
        <div id="slip-data">
            <table id="preview-table">
                <tbody>
                    <tr>
                        <td id="no-border">
                            <p style="color: red;"><strong>DATA PREVIEW (Unofficial)</strong></p>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2" width="40%">
                            <p><strong>Date Accomplished</strong></p>
                            <p id="dlog-date-accomplished"></p>
                        </td>
                        <td width="40%">
                            <p><strong>Date Requested:</strong> <span id="dlog-date-requested"></span></p>
                            <p><strong>Request: </strong><span id="dlog-request"></span></p>
                        </td>
                        <td colspan="2">
                            <p><strong>Departure:</strong> <span id="dlog-departure"></span></p>
                            <p><strong>Return:</strong> <span id="dlog-return"></span></p>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <p><strong>Printed Name</strong></p>
                            <ol id="dlog-personnel"></ol>
                        </td>
                        <td>
                            <p><strong>Position</strong></p>
                            <ol id="dlog-position"></ol>
                        </td>
                        <td colspan="2">
                            <p><strong>Office/Service/Division</strong></p>
                            <ol id="dlog-office"></ol>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <p><strong>Destination</strong></p>
                            <p id="dlog-destination"></p>
                        </td>
                        <td colspan="3">
                            <p><strong>Recommending Approval</strong></p>
                            <div>
                                <p><strong>Section Chief:</strong> <span id="dlog-eoc-manager"></span></p>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <p><strong>Purpose</strong></p>
                            <p id="dlog-purpose"></p>
                        </td>
                        <td colspan="3">
                            <p><strong>Approved</strong></p>
                            <div>
                                <p><strong>EOC Manager:</strong> <span id="dlog-section-chief"></span></p>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div>
            <button type="button" id="review-confirm">Confirm in 5s</button>
            <button type="button" id="review-back">Back</button>
        </div>
    </dialog>

    <script src="public/script/script.js"></script>
</body>

</html>