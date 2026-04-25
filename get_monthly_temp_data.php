<?php
header('Content-Type: application/json');
$host = "localhost";
$user = "root";
$password = "Rashid@2006";
$database = "swss";

$conn = new mysqli($host, $user, $password, $database);
if ($conn->connect_error) {
   die(json_encode(["error" => "Database connection failed"]));
}

// Default to the current month if no month is provided in the GET request
$month = isset($_GET['month']) ? $_GET['month'] : date('Y-m');
$year = date('Y', strtotime($month));
$month_num = date('m', strtotime($month));

$sql = "SELECT * FROM SWSS_WEATHER_DATA WHERE YEAR(date) = ? AND MONTH(date) = ? ORDER BY date ASC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $year, $month_num);
$stmt->execute();
$result = $stmt->get_result();

$date = [];
$maxTemp = [];
$minTemp = [];

while ($row = $result->fetch_assoc()) {
   $date[] = date('j M', strtotime($row['date']));
   $maxTemp[] = $row['max_temperature'];
   $minTemp[] = $row['min_temperature'];
}

$stmt->close();
$conn->close();

echo json_encode([
   'date' => $date,
   'maxTemp' => $maxTemp,
   'minTemp' => $minTemp,
   'month' => date("F Y", strtotime($month . "-01"))
]);
?>
