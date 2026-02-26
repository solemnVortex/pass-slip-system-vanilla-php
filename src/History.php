<?php

namespace OCDPassSlip;

use OCDPassSlip\Database;
use PDOException;

class History
{
    public static function getAll($limit, $offset)
    {
        try {
            if ($offset == 0) {
                $stmt = Database::getConnection()->prepare("SELECT * FROM history ORDER BY id DESC LIMIT $limit;");
            } else {
                $stmt = Database::getConnection()->prepare("SELECT * FROM history ORDER BY id DESC LIMIT $limit, $offset;");
            }

            $stmt->execute();

            return $stmt->fetchAll();
        } catch (PDOException $e) {
            http_response_code(500);
            die();
        }
    }

    public static function getTotal()
    {
        try {
            $stmt = Database::getConnection()->prepare("SELECT COUNT(*) AS total_records FROM history;");
            $stmt->execute();

            return $stmt->fetch();
        } catch (PDOException $e) {
            http_response_code(500);
            die();
        }
    }

    public static function create($array)
    {
        try {
            $stmt = Database::getConnection()->prepare("INSERT INTO history(date_accomplished, date_requested, request_type, return_departure, personnels, destination, purposes, section_chief, eoc_manager) VALUES (:date_accomplished, :date_requested, :request_type, :return_departure, :personnels, :destination, :purposes, :section_chief, :eoc_manager);");

            return $stmt->execute([
                ":date_accomplished" => $array["date_accomplished"],
                ":date_requested" => $array["date_requested"],
                ":request_type" => $array["request_type"],
                ":return_departure" => $array["return_departure"],
                ":personnels" => $array["personnels"],
                ":destination" => $array["destination"],
                ":purposes" => $array["purposes"],
                ":section_chief" => $array["section_chief"],
                ":eoc_manager" => $array["eoc_manager"]
            ]);
        } catch (PDOException $e) {
            http_response_code(500);
            die();
        }
    }
}
