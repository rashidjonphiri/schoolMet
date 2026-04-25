<?php

class WeatherData
{
    private $conn;
    private $table = "swss_weather_data";

    public function __construct($db)
    {
        $this->conn = $db;
        $this->table = "SWSS_WEATHER_DATA";
    }

    public function getBaseElmtData($startDate, $endDate)
    {
        $query = "
            SELECT * FROM {$this->table}
            WHERE DATE BETWEEN :start AND :end";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':start', $startDate);
        $stmt->bindParam(':end', $endDate);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getLatestData($limit = 7)
    {
        $query = "
            SELECT * FROM {$this->table}
            ORDER BY DATE DESC
            LIMIT :limit";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getBaseElmtHighest($element, $startDate, $endDate)
    {
        $allowedColumns = ['max_temperature', 'min_temperature', 'wet_bulb', 'dry_bulb', 'wind_speed', 'rainfall'];
        if (!in_array($element, $allowedColumns)) {
            throw new Exception("Invalid column name");
        }

        $query =
            "SELECT 
                    $element AS value,
                    GROUP_CONCAT(date ORDER BY date SEPARATOR ', ') AS dates,
                    COUNT(*) AS numOfTies
                FROM {$this->table}
                WHERE $element = (
                    SELECT MAX($element) 
                    FROM {$this->table} 
                    WHERE date BETWEEN :start AND :end
                )
                AND date BETWEEN :start AND :end
            ";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':start', $startDate);
        $stmt->bindParam(':end', $endDate);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getBaseElmtLowest($element, $startDate, $endDate)
    {
        $allowedColumns = ['max_temperature', 'min_temperature', 'wet_bulb', 'dry_bulb', 'wind_speed', 'rainfall'];
        if (!in_array($element, $allowedColumns)) {
            throw new Exception("Invalid column name");
        }

        $query =
            "SELECT 
                    $element AS value,
                    GROUP_CONCAT(date ORDER BY date SEPARATOR ', ') AS dates,
                    COUNT(*) AS numOfTies
                FROM {$this->table}
                WHERE $element = (
                    SELECT MIN($element) 
                    FROM {$this->table} 
                    WHERE date BETWEEN :start AND :end
                )
                AND date BETWEEN :start AND :end
            ";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':start', $startDate);
        $stmt->bindParam(':end', $endDate);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getHighestRange($element1, $element2, $startDate, $endDate)
    {
        $allowedColumns = ['max_temperature', 'min_temperature', 'wet_bulb', 'dry_bulb', 'wind_speed', 'rainfall'];
        if (!in_array($element1, $allowedColumns) or !in_array($element2, $allowedColumns)) {
            throw new Exception("Invalid column name");
        }

        $query = "SELECT 
                    $element1 - $element2  AS value,
                    GROUP_CONCAT(date ORDER BY date SEPARATOR ', ') AS dates,
                    COUNT(*) AS NumOfTies
                FROM {$this->table}
                WHERE $element1 - $element2 = (
                    SELECT MAX($element1 -$element2) 
                    FROM {$this->table} 
                    WHERE date BETWEEN :start AND :end
                )
                AND date BETWEEN :start AND :end
            
            ";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':start', $startDate);
        $stmt->bindParam(':end', $endDate);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getLowestRange($element1, $element2, $startDate, $endDate)
    {
        $allowedColumns = ['max_temperature', 'min_temperature', 'wet_bulb', 'dry_bulb', 'wind_speed', 'rainfall'];
        if (!in_array($element1, $allowedColumns) or !in_array($element2, $allowedColumns)) {
            throw new Exception("Invalid column name");
        }


        $query = "SELECT 
                    $element1 - $element2  AS value,
                    GROUP_CONCAT(date ORDER BY date SEPARATOR ', ') AS dates,
                    COUNT(*) AS NumOfTies
                FROM {$this->table}
                WHERE $element1 - $element2 = (
                    SELECT MIN($element1 -$element2) 
                    FROM {$this->table} 
                    WHERE date BETWEEN :start AND :end
                )
                AND date BETWEEN :start AND :end
            
            ";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':start', $startDate);
        $stmt->bindParam(':end', $endDate);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
