<?php
header('content-Type: application/json');
$host = "localhost";
$user = "root";
$password = "Rashid@2006";
$database = "swss";

$conn = new mysqli($host, $user, $password, $database);
if ($conn->connect_error) {
    die (json_encode(["error" => "Database connection failed"]));
}

$sql = "SELECT * FROM SWSS_WEATHER_DATA ORDER BY DATE ASC";
$result = $conn->query($sql);

$date = [];
$maxTemp = [];
$minTemp = []; 
$dryBulb = [];
$wetBulb = [];
$rain = [];
$windSpeed = [];
$windDirection = [];
$depCandle = [];
$depression = [];
$cloudcover = [];

while ($row = $result->fetch_assoc()) {
   
   $date[] = date('j M' ,strtotime($row['date']));
   $maxTemp[] = $row['max_temperature'];
   $minTemp[] = $row['min_temperature'];
   $dryBulb[] = $row['dry_bulb'];
   $wetBulb[] = $row['wet_bulb'];
   $rain[] = $row['rainfall'];
   $windSpeed[] = $row['wind_speed'];
   $windDirection[] = $row['wind_direction']; 
   $depression[] = $row['dry_bulb'] - $row['wet_bulb'];
   $depCandle[] = [
    (float)$row['wet_bulb'],
    (float)$row['dry_bulb'],
    (float)$row['dry_bulb'],
    (float)$row['wet_bulb']
   ];
   $cloudcover = $row['cloud_cover'];
}

echo json_encode([
    'date' => $date,
   'maxTemp' => $maxTemp,
   'minTemp' => $minTemp,
   'dryBulb' => $dryBulb,
   'wetBulb' => $wetBulb,
   'rain' => $rain,
   'windSpeed' =>$windSpeed,
   'windDirection' =>$windDirection,
   'depCandle' => $depCandle,
   'depression' => $depression,
   'cloudcover' => $cloudcover,
])
;
$conn->close();

?>