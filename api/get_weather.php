<?php
header('Content-Type: application/json');
require_once '../config/database.php';
require_once '../models/schoolMetEngine.php';

$db = (new Database())->connect();
$weather = new WeatherData($db);





// Determine the date range to fetch.
if (isset($_GET['endDate'])) {
    $endDate = $_GET['endDate'];
    $yrEndDate = date('Y', strtotime($endDate)). '-12-31';
} else {
    $endDate = date('Y-m-d');
    $yrEndDate = date('Y'). '-12-31';
}

if (isset($_GET['startDate'])) {
    $startDate = $_GET['startDate'];
    $yrStartDate = date('Y', strtotime($startDate)). '-01-01';
} else {
    $startDate = date('Y-m-d', strtotime($endDate . ' - 6 days'));
    $yrStartDate = date('Y'). '-01-01';
}

$baseElmtData = $weather->getBaseElmtData($startDate, $endDate);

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

foreach ($baseElmtData as $row) {
    $date[] = date('d/m', strtotime($row['date']));
    $maxTemp[] = $row['max_temperature'];
    $minTemp[] = $row['min_temperature'];
    $dryBulb[] = $row['dry_bulb'];
    $wetBulb[] = $row['wet_bulb'];
    $rain[] = $row['rainfall'];
    $windSpeed[] = $row['wind_speed'];
    $windDirection[] = $row['wind_direction'];
    $depression_val = $row['dry_bulb'] - $row['wet_bulb'];
    $depression[] = $depression_val;
    $depCandle[] = [

        (float)$row['wet_bulb'],
        (float)$row['dry_bulb'],
        (float)$row['dry_bulb'],
        (float)$row['wet_bulb']
    ];
}

$highestTemp = $weather->getBaseElmtHighest('max_temperature', $startDate, $endDate);
$lowestTemp = $weather->getBaseElmtLowest('min_temperature', $startDate, $endDate);
$highestWindSpeed = $weather->getBaseElmtHighest('wind_speed', $startDate, $endDate);
$lowestWindSpeed = $weather->getBaseElmtLowest('wind_speed', $startDate, $endDate);
$highestRainfall = $weather->getBaseElmtHighest('rainfall', $startDate, $endDate);
$highestTempRange = $weather->getHighestRange('max_temperature', 'min_temperature', $startDate, $endDate);
$lowestTempRange = $weather->getLowestRange('max_temperature', 'min_temperature', $startDate, $endDate);
$highestDep = $weather->getHighestRange('dry_bulb', 'wet_bulb', $startDate, $endDate);
$lowestDep = $weather->getLowestRange('dry_bulb', 'wet_bulb', $startDate, $endDate);

$yrHighestTemp = $weather->getBaseElmtHighest('max_temperature', $yrStartDate, $yrEndDate);
$yrLowestTemp = $weather->getBaseElmtLowest('min_temperature', $yrStartDate, $yrEndDate);
$yrHighestWindSpeed = $weather->getBaseElmtHighest('wind_speed', $yrStartDate, $yrEndDate);
$yrLowestWindSpeed = $weather->getBaseElmtLowest('wind_speed', $yrStartDate, $yrEndDate);
$yrHighestRainfall = $weather->getBaseElmtHighest('rainfall', $yrStartDate, $yrEndDate);
$yrHighestTempRange = $weather->getHighestRange('max_temperature', 'min_temperature', $yrStartDate, $yrEndDate);
$yrLowestTempRange = $weather->getLowestRange('max_temperature', 'min_temperature', $yrStartDate, $yrEndDate);
$yrHighestDep = $weather->getHighestRange('dry_bulb', 'wet_bulb', $yrStartDate, $yrEndDate);
$yrLowestDep = $weather->getLowestRange('dry_bulb', 'wet_bulb', $yrStartDate, $yrEndDate);



echo json_encode([
    
    'startDate' => $startDate,
    'endDate' => $endDate,
    'yrStartDate' => $yrStartDate,
    'yrEndDate' => $yrEndDate,
    'date' => $date,

    //temp
    'maxTemp' => $maxTemp,
    'minTemp' => $minTemp,
    'highestTemp' => [$highestTemp, $yrHighestTemp],
    'lowestTemp' => [$lowestTemp, $yrLowestTemp],
    'highestTempRange' => [$highestTempRange, $yrHighestTempRange],
    'lowestTempRange' => [$lowestTempRange, $lowestTempRange],
    
    //humidity
    'dryBulb' => $dryBulb,
    'wetBulb' => $wetBulb,
    'highestDep' => $highestDep,
    'lowestDep' => $lowestDep,
    'depCandle' => $depCandle,
    'depression' => $depression,

    //rain
    'rain' => $rain,
    'highestRainfall' => $highestRainfall,
    
    //wind
    'windSpeed' => $windSpeed,
    'windDirection' => $windDirection,
    'highestWindSpeed' => $highestWindSpeed,
    'lowestWindSpeed' => $lowestWindSpeed,
    

    
]);
