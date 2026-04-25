<?php 
$host = "localhost";
$user = "root";
$password = "Rashid@2006";
$database = "swss";

$conn = new mysqli($host,$user,$password, $database);
if ($conn->connect_error) {
 die("connection failed". $conn->connect_error);
};

/**
 * Provides weather data presets for Zimbabwe based on the month.
 * @param int $month The month number (1-12).
 * @return array An array of weather presets.
 */
function getZimbabweWeatherPresets($month) {
    switch ($month) {
        // --- Wet & Hot Season ---
        case 12: // December
        case 1:  // January
        case 2:  // February
            return [ // Peak of summer: Hot, humid, and rainy.
                'minLower' => 17, 'minUpper' => 22, 'maxLower' => 28, 'maxUpper' => 35,
                'wetLower' => 20, 'wetUpper' => 26, 'dryLower' => 24, 'dryUpper' => 33,
                'wsLower'  => 5,  'wsUpper'  => 25, 'rLower'   => 0,  'rUpper'   => 65,
                'ccArr'    => ['PARTLY', 'OVERCAST', 'OVERCAST', 'OVERCAST', 'OVERCAST'],
            ];

        // --- Transition to Dry Season ---
        case 3:  // March
        case 4:  // April
            return [ // Cooling down, less rain.
                'minLower' => 14, 'minUpper' => 19, 'maxLower' => 26, 'maxUpper' => 32,
                'wetLower' => 16, 'wetUpper' => 22, 'dryLower' => 22, 'dryUpper' => 30,
                'wsLower'  => 5,  'wsUpper'  => 30, 'rLower'   => 0,  'rUpper'   => 35,
                'ccArr'    => ['CLEAR', 'PARTLY', 'PARTLY', 'OVERCAST'],
            ];

        // --- Cool & Dry Season (Winter) ---
        case 5:  // May
            return [ // Start of winter, cool and very dry.
                'minLower' => 8, 'minUpper' => 14, 'maxLower' => 22, 'maxUpper' => 28,
                'wetLower' => 10, 'wetUpper' => 17, 'dryLower' => 18, 'dryUpper' => 26,
                'wsLower'  => 10, 'wsUpper'  => 35, 'rLower'   => 0,  'rUpper'   => 5,
                'ccArr'    => ['CLEAR', 'CLEAR', 'PARTLY'],
            ];
        case 6:  // June
        case 7:  // July
            return [ // Coldest months, very dry, clear skies.
                'minLower' => 5,  'minUpper' => 11, 'maxLower' => 20, 'maxUpper' => 25,
                'wetLower' => 8,  'wetUpper' => 15, 'dryLower' => 17, 'dryUpper' => 24,
                'wsLower'  => 10, 'wsUpper'  => 40, 'rLower'   => 0,  'rUpper'   => 2,
                'ccArr'    => ['CLEAR', 'CLEAR', 'CLEAR'],
            ];
        case 8:  // August
            return [ // Starting to warm up, still very dry, can be windy.
                'minLower' => 7,  'minUpper' => 13, 'maxLower' => 23, 'maxUpper' => 29,
                'wetLower' => 10, 'wetUpper' => 16, 'dryLower' => 20, 'dryUpper' => 28,
                'wsLower'  => 15, 'wsUpper'  => 45, 'rLower'   => 0,  'rUpper'   => 5,
                'ccArr'    => ['CLEAR', 'CLEAR', 'PARTLY'],
            ];

        // --- Hot & Dry Season ---
        case 9:  // September
        case 10: // October
            return [ // Hottest and driest part of the year before the rains.
                'minLower' => 14, 'minUpper' => 20, 'maxLower' => 29, 'maxUpper' => 38,
                'wetLower' => 15, 'wetUpper' => 21, 'dryLower' => 25, 'dryUpper' => 36,
                'wsLower'  => 10, 'wsUpper'  => 40, 'rLower'   => 0,  'rUpper'   => 15,
                'ccArr'    => ['CLEAR', 'CLEAR', 'PARTLY'],
            ];

        // --- Transition to Wet Season ---
        case 11: // November
            return [ // "Suicide month" - very hot, humidity builds, first rains.
                'minLower' => 16, 'minUpper' => 21, 'maxLower' => 28, 'maxUpper' => 36,
                'wetLower' => 18, 'wetUpper' => 24, 'dryLower' => 23, 'dryUpper' => 34,
                'wsLower'  => 5,  'wsUpper'  => 35, 'rLower'   => 0,  'rUpper'   => 45,
                'ccArr'    => ['CLEAR', 'PARTLY', 'PARTLY', 'OVERCAST'],
            ];

        default: // Fallback to a generic average
            return [
                'minLower' => 12, 'minUpper' => 18, 'maxLower' => 25, 'maxUpper' => 30,
                'wetLower' => 14, 'wetUpper' => 20, 'dryLower' => 21, 'dryUpper' => 28,
                'wsLower'  => 5,  'wsUpper'  => 30, 'rLower'   => 0,  'rUpper'   => 20,
                'ccArr'    => ['CLEAR', 'PARTLY', 'OVERCAST'],
            ];
    }
}

function updateData() {
   global $host;
   global $user;
   global $password;
   global $database;
   $conn = new mysqli($host,$user,$password, $database);


   
   $latestDateSql = "SELECT ID, DATE FROM SWSS_WEATHER_DATA ORDER BY DATE DESC LIMIT 1";
   $resultLatestDate = $conn->query($latestDateSql);
   $latestDateData = $resultLatestDate->fetch_assoc();
   $latestDate = $latestDateData["DATE"];
   $todayDate = new DateTime(date('Y-m-d'));
   $dateLower = new DateTime($latestDate);
   $lastID = $latestDateData["ID"];

   if ($dateLower < $todayDate) {
      $diffr = $todayDate->diff($dateLower);
      $interval = $diffr->days;
      $wdArr = ["N", "E", "S", "W", "NE", "NW", "SE", "SW"];
      $p = $lastID;

      $sql = "INSERT INTO temperature_obs (, DATE, MIN_TEMPERATURE, MAX_TEMPERATURE, DRY_BULB, WET_BULB, WIND_SPEED, WIND_DIRECTION, RAINFALL, CLOUD_COVER) VALUES ";
      $valueStrings = [];
      $params = [];

      for ($i = 0; $i < $interval; $i++) {
         $p++;
         $dateLower->add(new DateInterval("P1D"));
         $x = $dateLower;
         $current_month = (int)$x->format("m");
         $presets = getZimbabweWeatherPresets($current_month);

         $minTemp = rand($presets['minLower'], $presets['minUpper']);
         $maxTemp = rand($presets['maxLower'], $presets['maxUpper']);
         if ($minTemp > $maxTemp) {
            $minTemp = $maxTemp - rand(2, 5);
         }

         $dryBulb = rand($presets['dryLower'], $presets['dryUpper']);

         $wetBulbPH = rand($presets['wetLower'], $presets['wetUpper']);
         if ($wetBulbPH >= $dryBulb) {
            $wetBulb = $dryBulb - rand(1, 3);
         } else {
            $wetBulb = $wetBulbPH;
         }

         $ws = rand($presets['wsLower'], $presets['wsUpper']);
         $r = rand($presets['rLower'], $presets['rUpper']);
         $wd = $wdArr[array_rand($wdArr)];
         $cc = $presets['ccArr'][array_rand($presets['ccArr'])];

         $valueStrings[] = "(?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
         array_push($params, $p, $x->format("Y-m-d"), $minTemp, $maxTemp, $dryBulb, $wetBulb, $ws, $wd, $r, $cc);
      }

      if (!empty($valueStrings)) {
         $sql .= implode(", ", $valueStrings);
         try {
            $pdo = new PDO("mysql:host=$host;dbname=$database", $user, $password);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
         } catch (PDOException $e) {
            // It's better to log this error than to echo it on a production page.
            // echo $e->getMessage();
         }
      }
   }
}



?>
