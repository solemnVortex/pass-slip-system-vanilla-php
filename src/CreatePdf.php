<?php

require_once dirname(__FILE__, 2) . "/vendor/autoload.php";


use Mpdf\Mpdf;
use OCDPassSlip\History;

function pdfStart()
{
  $mpdf = new Mpdf(["mode" => "utf-8", "format" => "A4", "default_font" => "dejavusans", "orientation" => "P"]);

  return $mpdf;
}

function generateTemplate($array)
{

  $return = "";

  if (isset($array["onwards"])) {
    $return = "Onwards";
  } else {
    $return = $array["return"] . "H";
  }

  $official = (isset($array["official"]) && $array["official"]) == "on" ?
    "<span style='font-size: 14pt;color: #008000;'>&#10004;</span><span>Official</span>&nbsp;&nbsp;"
    : "<input type='checkbox' />&nbsp;<span>Official</span>&nbsp;&nbsp;";

  $personal = (isset($array["personal"]) && $array["personal"]) == "on" ?
    "<span style='font-size: 14pt;color: #008000;'>&#10004;</span><span>Personal</span>"
    : "<input type='checkbox' />&nbsp;<span>Personal</span>";

  $personnel = "";
  $position = "";
  $office = "";
  foreach ($array["personnel"] as $per) {
    $personnel .= "<li class='blue-txt'>" . trim(explode("|", $per["name-sign"])[0]) . "</li>";
    $position .= "<li class='blue-txt'>" . trim(explode("|", $per["name-sign"])[1]) . "</li>";
    $office .= "<li class='blue-txt'>" . trim(explode("|", $per["name-sign"])[2]) . "</li>";
  }

  $padding = "";
  $dividingGap = "100px";
  switch (count($array["personnel"])) {
    case 1:
      $padding = "50px";
      break;
    case 2:
      $padding = "40px";
      break;
    case 3:
      $padding = "30px";
      break;
    case 4:
      $padding = "20px";
      break;
    case 5:
      $padding = "10px";
      break;
    case 6:
      $padding = "0";
      $dividingGap = "80px";
      break;
  }

  $html = "
    <!DOCTYPE html>
    <html>
      <head>
        <meta charset='UTF-8' />
        <title>OCD | Pass Slip</title>
        <style>
          body{
            font-size: 9pt;
            box-sizing: border-box;
            margin: 0;
          }
          
          table{
            width: 100%;
            border-collapse: collapse;
          }

          table td{
            border: 1px solid #000000;
            padding: 2pt;
          }

          .logo {
            width: 80px !important;
            height: 80px !important;
          }

          .center{
            text-align: center;
          }

          .main-content{
            vertical-align: top;
          }

          .blue-txt{
            color: #00008B;
            font-size: 9.5pt;
          }

          .signee{
            text-align: center;
          }

          @page {
            margin: 0.12in;
          }
        </style>
      </head>
      <body>
        <table class='header'>
        <tr>
            <td rowspan='4' class='center'>
              <img src='public/img/ocd.png' alt='OCD LOGO' class='logo' />
            </td>
            <td rowspan='3' class='center'>
              <h1>OFFICE OF CIVIL DEFENSE</h1>
              <p>Quality Form</p>
            </td>
            <td>Document Code</td>
            <td>QF-OCD-CAR-16</td>
          </tr>
          <tr>
            <td>Revision No.</td>
            <td>0</td>
          </tr>
          <tr>
            <td>Effectivity Date</td>
            <td>2025.02.14</td>
          </tr>
          <tr>
            <td class='center'>
              <h3>PASS SLIP</h3>
            </td>
            <td>Page No.</td>
            <td>1 of 1</td>
          </tr>
        </table>
        <strong>Copy for Personnel</strong>
        <table class='main-content'>
          <tr>
            <td style='width: 50%;'>
              <strong>Date Accomplished</strong>
              <p class='blue-txt'>{$array["date-accomplished"]}</p>
            </td>
            <td>
              <strong>Date Requested</strong>
              <p class='blue-txt'>{$array["date-requested"]}</p>
              <br>
              {$official}{$personal}
            </td>
            <td>
              <strong>Expected Time of <br /> Departure and Return</strong>
              <p class='blue-txt'>{$array["departure"]}H - {$return}</p>
            </td>
          </tr>

          <tr>
            <td style='padding-bottom: {$padding};'>
              <strong>Printed Name and Signature of Personnel</strong>
              <ol>
              {$personnel}
              </ol>
            </td>
            <td style='padding-bottom: {$padding};'>
              <strong>Position</strong>
              <ol>
              {$position}
              </ol>
            </td>
            <td style='padding-bottom: {$padding};'>
              <strong>Office/Service/Division</strong>
              <ol>
              {$office}
              </ol>
            </td>
          </tr>

          <tr>
            <td>
              <strong>Destination</strong>
              <p class='blue-txt'>{$array["destination"]}</p>
            </td>
            <td colspan='2' class='signee' style='border-bottom: none;'>
              <strong>Recommending Approval</strong>
              <br /><br /><br />
              <p class='blue-txt'>{$array["section-chief"]}</p>
              <p style='border-top: 1px solid #000000;'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Section Chief&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p>
            </td>
          </tr>

          <tr>
            <td>
              <strong>Purpose</strong>
              <p class='blue-txt'>{$array["purpose"]}</p>
            </td>
            <td colspan='2' class='signee' style='border-top: none;'>
              <strong>Approved</strong>
              <br /><br /><br />
              <p class='blue-txt'>{$array["eoc-manager"]}</p>
              <p style='border-top: 1px solid #000000;'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;EOC Manager&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p>
            </td>
          </tr>

        </table>
        <div style='text-align: center;'>
          This document is controlled and shall not be reproduced without the approval of the Regional Director of the Office of Civil Defense - Cordillera Administrative Region.
        </div>


        <table class='header' style='margin-top: {$dividingGap};'>
        <tr>
            <td rowspan='4' class='center'>
              <img src='public/img/ocd.png' alt='OCD LOGO' class='logo' />
            </td>
            <td rowspan='3' class='center'>
              <h1>OFFICE OF CIVIL DEFENSE</h1>
              <p>Quality Form</p>
            </td>
            <td>Document Code</td>
            <td>QF-OCD-CAR-16</td>
          </tr>
          <tr>
            <td>Revision No.</td>
            <td>0</td>
          </tr>
          <tr>
            <td>Effectivity Date</td>
            <td>2025.02.14</td>
          </tr>
          <tr>
            <td class='center'>
              <h3>PASS SLIP</h3>
            </td>
            <td>Page No.</td>
            <td>1 of 1</td>
          </tr>
        </table>
        <strong>Copy for HRMU</strong>
        <table class='main-content'>
          <tr>
            <td style='width: 50%;'>
              <strong>Date Accomplished</strong>
              <p class='blue-txt'>{$array["date-accomplished"]}</p>
            </td>
            <td>
              <strong>Date Requested</strong>
              <p class='blue-txt'>{$array["date-requested"]}</p>
              <br>
              {$official}{$personal}
            </td>
            <td>
              <strong>Expected Time of <br /> Departure and Return</strong>
              <p class='blue-txt'>{$array["departure"]}H - {$return}</p>
            </td>
          </tr>

          <tr>
            <td style='padding-bottom: {$padding};'>
              <strong>Printed Name and Signature of Personnel</strong>
              <ol>
              {$personnel}
              </ol>
            </td>
            <td style='padding-bottom: {$padding};'>
              <strong>Position</strong>
              <ol>
              {$position}
              </ol>
            </td>
            <td style='padding-bottom: {$padding};'>
              <strong>Office/Service/Division</strong>
              <ol>
              {$office}
              </ol>
            </td>
          </tr>

          <tr>
            <td>
              <strong>Destination</strong>
              <p class='blue-txt'>{$array["destination"]}</p>
            </td>
            <td colspan='2' class='signee' style='border-bottom: none;'>
              <strong>Recommending Approval</strong>
              <br /><br /><br />
              <p class='blue-txt'>{$array["section-chief"]}</p>
              <p style='border-top: 1px solid #000000;'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Section Chief&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p>
            </td>
          </tr>

          <tr>
            <td>
              <strong>Purpose</strong>
              <p class='blue-txt'>{$array["purpose"]}</p>
            </td>
            <td colspan='2' class='signee' style='border-top: none;'>
              <strong>Approved</strong>
              <br /><br /><br />
              <p class='blue-txt'>{$array["eoc-manager"]}</p>
              <p style='border-top: 1px solid #000000;'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;EOC Manager&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p>
            </td>
          </tr>

        </table>
        <div style='text-align: center;'>
          This document is controlled and shall not be reproduced without the approval of the Regional Director of the Office of Civil Defense - Cordillera Administrative Region.
        </div>
      </body>
    </html>
  ";

  return $html;
}

function generatePdf($array)
{
  $pdf = pdfStart();
  $pdf->WriteHTML(generateTemplate($array));

  $pdf->Output("Sample.pdf", "I");
}

function save($array)
{
  $requestType = "";
  if (isset($array["official"])) {
    $requestType = $array["official"];
  }

  if (isset($array["personal"])) {
    $requestType = $array["personal"];
  }

  $return = "";
  if (isset($array["onwards"])) {
    $return = "Onwards";
  } else {
    $return = $array["return"] . "H";
  }

  $personnelArr = [];
  foreach ($array["personnel"] as $personnel) {
    array_push($personnelArr, $personnel["name-sign"]);
  }

  $data = [
    "date_accomplished" => $array["date-accomplished"],
    "date_requested" => $array["date-requested"],
    "request_type" => $requestType,
    "return_departure" => $array["departure"] . "H - " . $return,
    "personnels" => implode("%%", $personnelArr),
    "destination" => $array["destination"],
    "purposes" => $array["purpose"],
    "section_chief" => $array["section-chief"],
    "eoc_manager" => $array["eoc-manager"]
  ];

  History::create($data);
}
