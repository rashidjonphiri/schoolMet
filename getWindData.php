<?php
header('content-Type: application/json');
$host = "localhost";
$user = "root";
$password = "";
$database = "swss";

$conn = new mysqli($host, $user, $password, $database);
if ($conn->connect_error) {
   die(json_encode(["error" => "Database connection failed"]));
}

$sql = "SELECT date, wind_speed FROM SWSS_WEATHER_DATA";
$result = $conn->query($sql);

$data = [];
while ($row = $result->fetch_assoc()) {
   $data[] = $row;
}

echo json_encode($data);
$conn->close();
?>