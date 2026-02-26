<?php

namespace OCDPassSlip;

use OCDPassSlip\Database;
use PDOException;

class Employee
{
    public static function getAll()
    {
        try {
            $stmt = Database::getConnection()->prepare("SELECT * FROM employees;");
            $stmt->execute();

            return $stmt->fetchAll();
        } catch (PDOException $e) {
            http_response_code(500);
            die();
        }
    }

    public static function create($array)
    {
        try {
            $isSectionChief = isset($array["section_chief"]) && $array["section_chief"] == "on" ? "1" : "0";
            $isEocManager = isset($array["eoc_manager"]) && $array["eoc_manager"] == "on" ? "1" : "0";

            $stmt = Database::getConnection()->prepare("INSERT INTO employees(name, position, office, section_chief, eoc_manager) VALUES (:name, :position, :office, :section_chief, :eoc_manager);");

            return $stmt->execute([
                ":name" => $array["name"],
                ":position" => $array["position"],
                ":office" => $array["office"],
                ":section_chief" => $isSectionChief,
                ":eoc_manager" => $isEocManager
            ]);
        } catch (PDOException $e) {
            http_response_code(500);
            die();
        }
    }

    public static function edit($array)
    {
        try {
            $isSectionChief = isset($array["section_chief"]) && $array["section_chief"] == "on" ? "1" : "0";
            $isEocManager = isset($array["eoc_manager"]) && $array["eoc_manager"] == "on" ? "1" : "0";

            $stmt = Database::getConnection()->prepare("UPDATE employees SET name = :name, position = :position, office = :office, section_chief = :section_chief, eoc_manager = :eoc_manager WHERE id = :id;");

            return $stmt->execute([
                ":id" => $array["id"],
                ":name" => $array["name"],
                ":position" => $array["position"],
                ":office" => $array["office"],
                ":section_chief" => $isSectionChief,
                ":eoc_manager" => $isEocManager
            ]);
        } catch (PDOException $e) {
            http_response_code(500);
            die();
        }
    }

    public static function delete($id)
    {
        try {
            $stmt = Database::getConnection()->prepare("DELETE FROM employees WHERE id = :id");
            return $stmt->execute([":id" => $id]);
        } catch (PDOException $e) {
            http_response_code(500);
            die();
        }
    }
}
