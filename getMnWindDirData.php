<?php
header('content-Type: application/json');
$host = "localhost";
$user = "root";
$password = "Rashid@2006";
$database = "swss";

$conn = new mysqli($host, $user, $password, $database);
if ($conn->connect_error) {
   die(json_encode(["error" => "Database connection failed"]));
}

$sql = "SELECT WIND_DIRECTION, COUNT(WIND_DIRECTION) FROM SWSS_WEATHER_DATA 
 WHERE DATE BETWEEN '2025-09-01' AND '2025-09-30' 
GROUP BY WIND_DIRECTION ";
$result = $conn->query($sql);

$frequency = [];
$windDir = [];
$data =[];
while ($row = $result->fetch_assoc()) {

   
   $data[] = ['name' => $row['WIND_DIRECTION'],
   'value' => $row['COUNT(WIND_DIRECTION)']];
}

echo json_encode($data);
$conn->close();
?>