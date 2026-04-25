<?php
//database creation
$dbhost = "localhost";
$dbuser = "root";
$dbpassword = "Rashid@2006";
$dbname = "SWSS";

$conn = new mysqli($dbhost, $dbuser, $dbpassword, $dbname);

//checking connection
if ($conn->connect_error) {
  die("connection failed:" . $conn->connect_error);
}

$latestSql = "SELECT * FROM SWSS_WEATHER_DATA ORDER BY DATE DESC LIMIT 1";
$result_latest = $conn->query($latestSql);
$latestData = $result_latest->fetch_assoc();
$latestavgTemp = round(($latestData['max_temperature'] + $latestData['min_temperature']) / 2);
$latestpercHumidity = round(($latestData['wet_bulb'] / $latestData['dry_bulb']) * 100);
$latestWindSpeed = $latestData['wind_speed'];
$latestWindDir = $latestData['wind_direction'];
$WindDir = "";

$beaufortScale = [
  ["level" => 0, "description" => "Calm", "min" => 0, "max" => 0.99, "effect" => "Smoke rises vertically"],
  ["level" => 1, "description" => "Light air", "min" => 1, "max" => 5, "effect" => "Smoke drift, no wind vanes movement"],
  ["level" => 2, "description" => "Light breeze", "min" => 6, "max" => 11, "effect" => "Leaves rustle"],
  ["level" => 3, "description" => "Gentle Breeze", "min" => 12, "max" => 19, "effect" => "Leaves and twigs in motion"],
  ["level" => 4, "description" => "Moderate breeze", "min" => 20, "max" => 28, "effect" => "Raises dust, moves small branches"],
  ["level" => 5, "description" => "Fresh Breeze", "min" => 29, "max" => 38, "effect" => "Small trees sway"],
  ["level" => 6, "description" => "Strong breeze", "min" => 39, "max" => 49, "effect" => "Large branches move"],
  ["level" => 7, "description" => "Near gale", "min" => 50, "max" => 61, "effect" => "Trees sway, walking against wind tough"],
  ["level" => 8, "description" => "Gale", "min" => 62, "max" => 74, "effect" => "Twigs break off trees"],
  ["level" => 9, "description" => "Stong Gale", "min" => 75, "max" => 88, "effect" => "Slight structural damage"],
  ["level" => 10, "description" => "Storm", "min" => 89, "max" => 102, "effect" => "Trees uprooted, structural damage"],
  ["level" => 11, "description" => "Violent storm", "min" => 105, "max" => 117, "effect" => "Widespread damage"],
  ["level" => 12, "description" => "Hurricane Fprce", "min" => 118, "max" => 9999, "effect" => "Smoke rises vertically"]

];

function getBeaufortInfo($WS, $beaufortScale)
{
  $entry = [];
  foreach ($beaufortScale as $entry) {
    if ($WS >= $entry['min'] && $WS <= $entry['max']) {
      return $entry;
    }
  }
  return null;
}

$scaleInfo = getBeaufortInfo($WS = $latestWindSpeed, $beaufortScale);


function angle($WindDir)
{
  switch ($WindDir) {
    case "N":
      return 0;
    case "NE":
      return 45;
    case "E":
      return 90;
    case "SE":
      return 135;
    case "S":
      return 180;
    case "SW":
      return 225;
    case "W":
      return 270;
    case "NW":
      return 315;
  };
};
// WEEKLY DATA
$lastWeekSql = "SELECT * FROM SWSS_WEATHER_DATA ORDER BY DATE DESC LIMIT 7";
$result_lastWeek = $conn->query($lastWeekSql);
$lastWeekData = $result_lastWeek->fetch_assoc();
$lastWeekCloudCover = $lastWeekData['cloud_cover'];
$lastWeekRainfall = $lastWeekData['rainfall'];

//WEEK WINDIEST
$wkWindSpeedHighestSql =
  "SELECT DATE, WIND_SPEED, WIND_DIRECTION FROM SWSS_WEATHER_DATA 
WHERE DATE BETWEEN '2025-01-23' AND '2025-01-30' 
ORDER BY WIND_SPEED DESC
LIMIT 1";
$resultWkWindSpeedHighest = $conn->query($wkWindSpeedHighestSql);
$wkWindSpeedHighestData = $resultWkWindSpeedHighest->fetch_assoc();
$wkWindHighestSpeed = $wkWindSpeedHighestData['WIND_SPEED'];
$wkWindHighestSpeedDir = $wkWindSpeedHighestData['WIND_DIRECTION'];
$wkWindHighestSpeedDate = date('D j M', strtoTime($wkWindSpeedHighestData['DATE']));

//WEEK MOST CALM DAY
$wkWindSpeedLowestSql =
  "SELECT DATE, WIND_SPEED, WIND_DIRECTION FROM SWSS_WEATHER_DATA 
WHERE DATE BETWEEN '2025-01-23' AND '2025-01-30' 
ORDER BY WIND_SPEED ASC 
LIMIT 1";
$resultWkWindSpeedLowest = $conn->query($wkWindSpeedLowestSql);
$wkWindSpeedLowestData = $resultWkWindSpeedLowest->fetch_assoc();
$wkWindLowestSpeed = $wkWindSpeedLowestData['WIND_SPEED'];
$wkWindLowestSpeedDir = $wkWindSpeedLowestData['WIND_DIRECTION'];
$wkWindLowestSpeedDate = date('D j M', strtoTime($wkWindSpeedLowestData['DATE']));

//WEEK AVERAGE
$wkWindSpeedAvgSql =
  "SELECT DATE, WIND_SPEED, WIND_DIRECTION, AVG(WIND_SPEED) FROM SWSS_WEATHER_DATA 
WHERE DATE BETWEEN '2025-01-23' AND '2025-01-30' 
ORDER BY WIND_SPEED ASC 
LIMIT 1";
$resultWkWindSpeedAvg = $conn->query($wkWindSpeedAvgSql);
$wkWindSpeedAvgData = $resultWkWindSpeedAvg->fetch_assoc();
$wkWindAvgSpeed = $wkWindSpeedAvgData['WIND_SPEED'];
$wkWindAvgSpeedAverage = round($wkWindSpeedAvgData['AVG(WIND_SPEED)']);

//WEEK DOMINENT WINDS
$wkWindDomDirSql =
  "SELECT DATE, WIND_DIRECTION,COUNT(*) FROM SWSS_WEATHER_DATA 
WHERE DATE BETWEEN '2025-01-23' AND '2025-01-30'
GROUP BY WIND_DIRECTION  
ORDER BY COUNT(*) DESC 
LIMIT 1";
$resultWkWindDomDir = $conn->query($wkWindDomDirSql);
$wkWindDomDirData = $resultWkWindDomDir->fetch_assoc();
$wkWindDomDir = $wkWindDomDirData['WIND_DIRECTION'];

//*********************************** MONTH *********************************//

//MONTH WINDIEST
$mnWindSpeedHighestSql =
  "SELECT DATE, WIND_SPEED, WIND_DIRECTION FROM SWSS_WEATHER_DATA 
WHERE DATE BETWEEN '2025-01-01' AND '2025-01-30' 
ORDER BY WIND_SPEED DESC
LIMIT 1";
$resultMnWindSpeedHighest = $conn->query($mnWindSpeedHighestSql);
$mnWindSpeedHighestData = $resultMnWindSpeedHighest->fetch_assoc();
$mnWindHighestSpeed = $mnWindSpeedHighestData['WIND_SPEED'];
$mnWindHighestSpeedDir = $mnWindSpeedHighestData['WIND_DIRECTION'];
$mnWindHighestSpeedDate = date('D j M', strtoTime($mnWindSpeedHighestData['DATE']));

//MONTH MOST CALM DAY
$mnWindSpeedLowestSql =
  "SELECT DATE, WIND_SPEED, WIND_DIRECTION FROM SWSS_WEATHER_DATA 
WHERE DATE BETWEEN '2025-01-01' AND '2025-01-30' 
ORDER BY WIND_SPEED ASC 
LIMIT 1";
$resultMnWindSpeedLowest = $conn->query($mnWindSpeedLowestSql);
$mnWindSpeedLowestData = $resultMnWindSpeedLowest->fetch_assoc();
$mnWindLowestSpeed = $mnWindSpeedLowestData['WIND_SPEED'];
$mnWindLowestSpeedDir = $mnWindSpeedLowestData['WIND_DIRECTION'];
$mnWindLowestSpeedDate = date('D j M', strtoTime($mnWindSpeedLowestData['DATE']));

//MONTH AVERAGE
$mnWindSpeedAvgSql =
  "SELECT DATE, WIND_SPEED, WIND_DIRECTION, AVG(WIND_SPEED) FROM SWSS_WEATHER_DATA 
WHERE DATE BETWEEN '2025-01-01' AND '2025-01-30' 
ORDER BY WIND_SPEED ASC 
LIMIT 1";
$resultMnWindSpeedAvg = $conn->query($mnWindSpeedAvgSql);
$mnWindSpeedAvgData = $resultMnWindSpeedAvg->fetch_assoc();
$mnWindAvgSpeed = $mnWindSpeedAvgData['WIND_SPEED'];
$mnWindAvgSpeedAverage = round($mnWindSpeedAvgData['AVG(WIND_SPEED)']);

//MONTH DOMINENT WINDS
$mnWindDomDirSql =
  "SELECT DATE, WIND_DIRECTION,COUNT(*) FROM SWSS_WEATHER_DATA 
WHERE DATE BETWEEN '2025-01-01' AND '2025-01-30'
GROUP BY WIND_DIRECTION  
ORDER BY COUNT(*) DESC 
LIMIT 1";
$resultMnWindDomDir = $conn->query($mnWindDomDirSql);
$mnWindDomDirData = $resultMnWindDomDir->fetch_assoc();
$mnWindDomDir = $mnWindDomDirData['WIND_DIRECTION'];

//clod cover img
function CloudCoverImg($cloudCover, $rainfall)
{
  if ($cloudCover == 'OVERCAST' && $rainfall < 3) {
    return 'resources/fillwticons/flcloudy.png';
  } elseif ($cloudCover == 'OVERCAST' && $rainfall > 3) {
    return 'resources/fillwticons/flcloudyrainy.png';
  } elseif ($cloudCover == 'CLEAR') {
    return 'resources/fillwticons/flsunny.png';
  } elseif ($cloudCover == 'PARTLY' && $rainfall < 3) {
    return 'resources/fillwticons/flpartlysunny.png';
  } elseif ($cloudCover == 'PARTLY' && $rainfall > 3) {
    return 'resources/fillwticons/flpartlysunny.png';
  } else {
    return 'resources/fillwticons/NA.png';
  }
}


function ago($dateString, $format)
{
  $today = new DateTime();
  $yesteday = (new DateTime())->sub(new DateInterval("P1D"));
  $inputDate = new DateTime($dateString);


  if ($inputDate->format('Y-m-d') == $today->format('Y-m-d')) {
    return 'Today';
  } else if ($inputDate->format('Y-m-d') == $yesteday->format('Y-m-d')) {
    return 'Yesterday';
  } else {
    return $inputDate->format($format);
  }
}

// Get available years for the dropdown
$yearsSql = "SELECT DISTINCT YEAR(DATE) AS year FROM SWSS_WEATHER_DATA ORDER BY year DESC";
$yearsResult = $conn->query($yearsSql);
$availableYears = [];
while ($row = $yearsResult->fetch_assoc()) {
  $availableYears[] = $row['year'];
}

// Get available months for the latest year to populate the months dropdown initially
$latestYear = $availableYears[0] ?? date('Y');
$monthsSql = $conn->prepare("SELECT DISTINCT MONTH(DATE) AS month_num, DATE_FORMAT(DATE, '%b') AS month_name FROM SWSS_WEATHER_DATA WHERE YEAR(DATE) = ? ORDER BY month_num ASC");
$monthsSql->bind_param("i", $latestYear);
$monthsSql->execute();
$monthsResult = $monthsSql->get_result();


?>

<!doctype html>
<html lang="en" data-bs-theme="auto">

<head>
  <script src="../assets/js/color-modes.js"></script>

  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="">
  <meta name="author" content="Rashidjonphiri">
  <meta name="generator" content="Hugo 0.122.0">
  <title>SWSS-Home</title>

  <link rel="canonical" href="https://getbootstrap.com/docs/5.3/examples/product/">



  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@docsearch/css@3">
  <link rel="stylesheet" href="style/custom.css">

  <script src="js\echarts.min.js"></script>
  <link href="../assets/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="../bootstrap-icons/font/bootstrap-icons.min.css" rel="stylesheet">
  <style>
    .bd-placeholder-img {
      font-size: 1.125rem;
      text-anchor: middle;
      -webkit-user-select: none;
      -moz-user-select: none;
      user-select: none;
    }

    @media (min-width: 768px) {
      .bd-placeholder-img-lg {
        font-size: 3.5rem;
      }
    }

    .b-example-divider {
      width: 100%;
      height: 3rem;
      background-color: rgba(0, 0, 0, .1);
      border: solid rgba(0, 0, 0, .15);
      border-width: 1px 0;
      box-shadow: inset 0 .5em 1.5em rgba(0, 0, 0, .1), inset 0 .125em .5em rgba(0, 0, 0, .15);
    }

    .b-example-vr {
      flex-shrink: 0;
      width: 1.5rem;
      height: 100vh;
    }

    .bi {
      vertical-align: -.125em;
      fill: currentColor;
    }

    .nav-scroller {
      position: relative;
      z-index: 2;
      height: 2.75rem;
      overflow-y: hidden;
    }

    .nav-scroller .nav {
      display: flex;
      flex-wrap: nowrap;
      padding-bottom: 1rem;
      margin-top: -1px;
      overflow-x: auto;
      text-align: center;
      white-space: nowrap;
      -webkit-overflow-scrolling: touch;
    }

    .btn-bd-primary {
      --bd-violet-bg: ;
      --bd-violet-rgb: 112.520718, 44.062154, 249.437846;

      --bs-btn-font-weight: 600;
      --bs-btn-color: ;
      --bs-btn-bg: var(--bd-violet-bg);
      --bs-btn-border-color: ;
      --bs-btn-hover-color: var(--bs-white);
      --bs-btn-hover-bg: #6a6a74ff;
      --bs-btn-hover-border-color: ;
      --bs-btn-focus-shadow-rgb: var(--bd-violet-rgb);
      --bs-btn-active-color: var(--bs-btn-hover-color);
      --bs-btn-active-bg: #6a6a74ff;
      --bs-btn-active-border-color: ;
      border: none;
    }

    .bd-mode-toggle {
      z-index: 1500;
    }

    .bd-mode-toggle .dropdown-menu .active .bi {
      display: block !important;
    }

    /* Custom Dark Navy Blue Theme for Bootstrap */
    [data-bs-theme="dark"] {
      /* Main background color: Dark Navy Blue */
      --bs-body-bg: #040d1bff;
      /* Main text color: Light grey/white for contrast */
      --bs-body-color: #F8F9FA;

      /* Secondary background: Slightly different navy for component surfaces like cards, modals, etc. */
      --bs-secondary-bg: #091726ff;

      /* Link color: Can use a lighter blue for readability */
      --bs-link-color: #64FFDA;
      --bs-link-hover-color: #79FFEB;

      /* Optional: Adjusting the 'dark' theme color which is used for utilities like .bg-dark */
      --bs-dark-rgb: 4, 13, 27;
      /* RGB equivalent of #0A192F for utility classes */

      --bs-tertiary-bg: #040d1bff;
      /* A slightly lighter navy to ensure a subtle contrast */
      --bs-tertiary-bg-rgb: 10, 25, 47;
    }
  </style>
  <style>
    .humidity-active {
      background-color: #4fc3f7;
    }

    .humidity-active:hover {
      background-color: #4fc3f7;
    }


    .humidity-inactive:hover {
      background-color: #4fc3f7;
      color: #000;
    }

    .humidity-txt {
      color: #4fc3f7;

    }

    .wind-active {
      background-color: #e0f2f1;
      color: #000;
    }

    .wind-active:hover {
      background-color: #e0f2f1;
      color: #000;
    }

    .wind-inactive:hover {
      background-color: #e0f2f1;
      color: #000;
    }

    .wind-txt {
      color: #e0f2f1;
    }

    .rainfall-active:hover {
      background-color: #4fc3f7;
    }



    .rainfall-inactive:hover {
      background-color: #4fc3f7;
      color: #000;
    }

    .rainfall-inactive {}

    .temp-active {
      background-color: #ffcc00;
    }

    .temp-active:hover {
      background-color: #ffcc00;
    }

    .temp-inactive {}

    .temp-inactive:hover {
      background-color: #ffcc00;
      color: #000;
    }

    .temp-txt {
      color: #ffcc00;
    }

    .primary-active {
      background-color: #0066ff;
    }

    .primary-inactive:hover {
      background-color: #0066ff;
    }
  </style>



  <!-- Custom styles for this template -->
  <link href="product.css" rel="stylesheet">
</head>

<body>




  <nav class="navbar navbar-expand-md border-bottom mx-2 py-1 bg-body-tertiary rounded-5 shadow-sm" data-bs-theme="">
    <div class="container">
      <div class="w-25">
        <img src="resources/schoolMet6.png" width="175px" class="left-0">
      </div>
      <a class="navbar-brand d-md-none" href="#">


      </a>
      <svg xmlns="http://www.w3.org/2000/svg" class="d-none">
        <symbol id="check2" viewBox="0 0 16 16">
          <path d="M13.854 3.646a.5.5 0 0 1 0 .708l-7 7a.5.5 0 0 1-.708 0l-3.5-3.5a.5.5 0 1 1 .708-.708L6.5 10.293l6.646-6.647a.5.5 0 0 1 .708 0z" />
        </symbol>
        <symbol id="circle-half" viewBox="0 0 16 16">
          <path d="M8 15A7 7 0 1 0 8 1v14zm0 1A8 8 0 1 1 8 0a8 8 0 0 1 0 16z" />
        </symbol>
        <symbol id="moon-stars-fill" viewBox="0 0 16 16">
          <path d="M6 .278a.768.768 0 0 1 .08.858 7.208 7.208 0 0 0-.878 3.46c0 4.021 3.278 7.277 7.318 7.277.527 0 1.04-.055 1.533-.16a.787.787 0 0 1 .81.316.733.733 0 0 1-.031.893A8.349 8.349 0 0 1 8.344 16C3.734 16 0 12.286 0 7.71 0 4.266 2.114 1.312 5.124.06A.752.752 0 0 1 6 .278z" />
          <path d="M10.794 3.148a.217.217 0 0 1 .412 0l.387 1.162c.173.518.579.924 1.097 1.097l1.162.387a.217.217 0 0 1 0 .412l-1.162.387a1.734 1.734 0 0 0-1.097 1.097l-.387 1.162a.217.217 0 0 1-.412 0l-.387-1.162A1.734 1.734 0 0 0 9.31 6.593l-1.162-.387a.217.217 0 0 1 0-.412l1.162-.387a1.734 1.734 0 0 0 1.097-1.097l.387-1.162zM13.863.099a.145.145 0 0 1 .274 0l.258.774c.115.346.386.617.732.732l.774.258a.145.145 0 0 1 0 .274l-.774.258a1.156 1.156 0 0 0-.732.732l-.258.774a.145.145 0 0 1-.274 0l-.258-.774a1.156 1.156 0 0 0-.732-.732l-.774-.258a.145.145 0 0 1 0-.274l.774-.258c.346-.115.617-.386.732-.732L13.863.1z" />
        </symbol>
        <symbol id="sun-fill" viewBox="0 0 16 16">
          <path d="M8 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM8 0a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 0zm0 13a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 13zm8-5a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2a.5.5 0 0 1 .5.5zM3 8a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2A.5.5 0 0 1 3 8zm10.657-5.657a.5.5 0 0 1 0 .707l-1.414 1.415a.5.5 0 1 1-.707-.708l1.414-1.414a.5.5 0 0 1 .707 0zm-9.193 9.193a.5.5 0 0 1 0 .707L3.05 13.657a.5.5 0 0 1-.707-.707l1.414-1.414a.5.5 0 0 1 .707 0zm9.193 2.121a.5.5 0 0 1-.707 0l-1.414-1.414a.5.5 0 0 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .707zM4.464 4.465a.5.5 0 0 1-.707 0L2.343 3.05a.5.5 0 1 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .708z" />
        </symbol>
      </svg>

      <div class="dropdown end-0 bd-mode-toggle">
        <button class="btn btn-bd-primary py-2 dropdown-toggle d-flex align-items-center"
          id="bd-theme"
          type="button"
          aria-expanded="false"
          data-bs-toggle="dropdown"
          aria-label="Toggle theme (auto)">
          <svg class="bi my-1 theme-icon-active" width="1em" height="1em">
            <use href="#circle-half"></use>
          </svg>
          <span class="visually-hidden" id="bd-theme-text">Toggle theme</span>
        </button>
        <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="bd-theme-text">
          <li>
            <button type="button" class="dropdown-item d-flex align-items-center" data-bs-theme-value="light" aria-pressed="false">
              <svg class="bi me-2 opacity-50" width="1em" height="1em">
                <use href="#sun-fill"></use>
              </svg>
              Light
              <svg class="bi ms-auto d-none" width="1em" height="1em">
                <use href="#check2"></use>
              </svg>
            </button>
          </li>
          <li>
            <button type="button" class="dropdown-item d-flex align-items-center" data-bs-theme-value="dark" aria-pressed="false">
              <svg class="bi me-2 opacity-50" width="1em" height="1em">
                <use href="#moon-stars-fill"></use>
              </svg>
              Dark
              <svg class="bi ms-auto d-none" width="1em" height="1em">
                <use href="#check2"></use>
              </svg>
            </button>
          </li>
          <li>
            <button type="button" class="dropdown-item d-flex align-items-center active" data-bs-theme-value="auto" aria-pressed="true">
              <svg class="bi me-2 opacity-50" width="1em" height="1em">
                <use href="#circle-half"></use>
              </svg>
              Auto
              <svg class="bi ms-auto d-none" width="1em" height="1em">
                <use href="#check2"></use>
              </svg>
            </button>
          </li>
        </ul>
      </div>

      <button class="navbar-toggler border-0" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvas" aria-controls="offcanvas" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon" style="float: right;"></span>
      </button>
      <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvas" aria-labelledby="offcanvasLabel">
        <div class="offcanvas-header">
          <h5 class="offcanvas-title" id="offcanvasLabel"><img src="resources/schoolMet6.png" width="150px"></h5>
          <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
          <div class="fixed-bottom text-center px-3"><small>Powered by <a href="#">Oleminwe LLC</a></small></div>
        </div>
        <div class="offcanvas-body">

          <ul class="navbar-nav flex-grow-1 justify-content-between px-3 text-right">




            <li class="nav-item"><a class="nav-link wind-active rounded-pill" href="SWSS-overview.php">RECORDS</a></li>
            <li class="nav-item"><a class="nav-link rounded-5 shadow-sm" href="SWSS-forecast.php" style="height: 100%;">FORECAST</a></li>
            <li class="nav-item"><a class="nav-link rounded-5 shadow-sm" href="SWSS-stations.php" style="height: 100%;">STATIONS</a></li>
            <li class="nav-item"><a class="nav-link rounded-pill humidity-inactive" href="SWSS-learn&play.php"><span class=""> LEARN & PLAY</span> </a></li>
            <li class="nav-item"><a class="nav-link rounded-pill wind-inactive" href="SWSS-about.php">ABOUT</a></li>
            <li class="nav-item"><a class="nav-link rounded-5 shadow-sm" href="SWSS-temperature.php" style="height: 100%;">HOSANA AI</a></li>

          </ul>

        </div>
      </div>
    </div>
  </nav>
  <div class="sticky-top py-2 border-bottom top-2" style="backdrop-filter: blur(5px);">
    <div class="nav-scroller py-1">
      <nav class="nav d-flex justify-content-between d-grid gap-2 d-sm-flex justify-content-sm-center">
        <a class=" text-muted" href="SWSS-overview.php"><button class="btn btn-outline-secondary rounded-4">Overview</button></a>
        <a class=" text-muted" href="SWSS-wind.php"><button class="btn btn-outline-secondary rounded-4 wind-active">Wind</button></a>
        <a class=" text-muted" href="SWSS-humidity.php"><button class="btn btn-outline-secondary rounded-4 humidity-inactive">Humidity</button></a>
        <a class=" text-muted" href="SWSS-temperature.php"><button class="btn btn-outline-secondary rounded-4 temp-inactive">Temperature</button></a>
        <a class=" text-muted" href="SWSS-rainfall.php"><button class="btn btn-outline-secondary rounded-4 rainfall-inactive">Rainfall</button></a>
        <a class=" text-muted" href="#"><button class="btn btn-outline-secondary rounded-4">Sky</button></a>
      </nav>
    </div>
  </div>

  <main class="container-fluid col-xxl-10 rounded-5 px-1 py-2 my-2" style="max-width: 1920px;">

    <style>
      .Bg {
        position: relative;
        background: url('illustrations/sceneWindy.jpg');
        background-size: ;
        background-position: center;
        overflow-x: hidden;

      }

      .Bg-darken {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: rgba(0, 0, 0, 0.9);
        z-index: 1;
        overflow-x: auto;
      }

      .content {
        position: relative;
        z-index: 2;
        color: white;
        overflow-x: hidden;
      }
    </style>
    <div class="Bg rounded-5 mb-4 mt-3 mx-3">
      <div class="Bg-darken"></div>
      <div class="px-4 py-2 text-center content">
        <h1><span class="bi bi-wind text-light"></span></h1>
        <h1 class="display-5 fw-bold text-light">Wind Analysis</h1>
        <div class="col-lg-6 mx-auto">
          <p class="lead mb-4">Detailed analysis of the past wind patterns</p>

        </div>
      </div>
    </div>
    <div class="b-example-divider"></div>
    <div class="" id="weeklyAnalysis">
      <div class="container-fluid">
        <div class="card border-0 mx-1 ">

          <div class="card bg-body-tertiary px-0 rounded-5 my-2 mx-0">
            <div class="row">
              <div class="col-lg-4 order-lg-last m-0 my-0">
                <div class="row row-cols-1 fadeWindBackground gradient-fade text-dark mx-0 h-100" id="humid">
                  <div class="col col-lg-12">
                    <h1>Today <span class="lead text-dark">30 Jan 2025</span></h1>
                    <div class="row row-col-2 justify-content-between">
                      <div class="col">
                        <h1 class="display-1 fw-light">33<span style="font-size:large"><sup>%</sup></span></h1>
                        <h3>34° <span class="text-secondary">22°</span></h3>
                        <span></span>
                      </div>
                      <div class="col my-0">
                        <div class="px-2">
                          <img src="<?= CloudCoverImg($latestCloudCover, $latestRainfall) ?>" width="100%">
                        </div>
                      </div>
                    </div>
                  </div>


                  <div class="col col-lg-12 my-auto">
                    <div class="alert alert-info rounded-5 p-3 top-0 bg-body-tertiary h-100">
                      <span class="bi bi-info-circle fw-bold text-secondary"> Today's summary</span>
                      <br>
                      <?php
                      $comparison = ($latestWindSpeed > $mnWindAvgSpeedAverage) ? 'windier' : 'calmer';
                      ?>
                      Today's wind is a <strong><?= strtolower($scaleInfo["description"]) ?></strong> with speeds around <strong><?= $latestWindSpeed ?> km/h</strong>, coming from the <strong><?= $latestWindDir ?></strong>.
                      This is a level <strong><?= $scaleInfo["level"] ?></strong> on the Beaufort scale, where you can expect to see <strong><?= strtolower($scaleInfo["effect"]) ?></strong>.
                      It is currently about <?= abs($latestWindSpeed - $mnWindAvgSpeedAverage) ?> km/h <strong><?= $comparison ?></strong> than the monthly average.
                    </div>
                  </div>
                </div>

              </div>
              <div class="col-lg-8">
                <div class="bd-example mx-2">
                  <span class="fs-2 fw-bolder">Last 7 days</span>

                  <nav class="mt-3">
                    <div class="nav nav-tabs mb-3" id="nav-tab" role="tablist">
                      <button class="nav-link rounded-top-4" id="nav-trend-tab" data-bs-toggle="tab" data-bs-target="#nav-home" type="button" role="tab" aria-controls="nav-home" aria-selected="false">Trend</button>
                      <button class="nav-link rounded-top-4 active" id="nav-weather-tab" data-bs-toggle="tab" data-bs-target="#nav-profile" type="button" role="tab" aria-controls="nav-profile" aria-selected="true">Weather</button>
                    </div>
                  </nav>
                  <div class="tab-content" id="nav-tabContent">
                    <div class="tab-pane fade" id="nav-home" role="tabpanel" aria-labelledby="nav-trend-tab">
                      <div class="">
                        <div id="weekWindChartArea" style="height: 295px;"></div>
                      </div>
                    </div>
                    <div class="tab-pane fade active show" id="nav-profile" role="tabpanel" aria-labelledby="nav-weather-tab">
                      <div class=" mx-2 mt-3" style="height:fit-content;min-height: 295px;">
                        <style>
                          .horizontal-scroll {
                            /* Set horizontal scrolling */
                            overflow-x: scroll;
                            /* or 'auto' */
                            /* Maintain vertical height and flexbox layout for content */
                            display: flex;
                            white-space: nowrap;

                            /* 1. Hide scrollbar for IE/Edge */
                            -ms-overflow-style: none;

                            /* 2. Hide scrollbar for Firefox */
                            scrollbar-width: none;
                            /* Reverses the scroll direction */
                            direction: rtl;
                          }

                          /* 3. Hide scrollbar for Chrome, Safari, and Opera */
                          .horizontal-scroll::-webkit-scrollbar {
                            display: none;
                          }
                        </style>
                        <div class="position-relative ">
                          <div class="d-flex overflow-auto horizontal-scroll px-4 scroll-row position-relative rounded-5 align-content-center"
                            style="min-height: 295px;">
                            <?php

                            $dates = mysqli_query($conn, "SELECT DISTINCT DATE FROM SWSS_WEATHER_DATA WHERE DATE BETWEEN CURDATE() - INTERVAL 7 DAY AND CURDATE() - INTERVAL 1 DAY ORDER BY DATE DESC");
                            $index = 0;
                            $chartData = [];
                            while ($row = mysqli_fetch_assoc($dates)) {
                              $date = $row['DATE'];

                              // Use prepared statement to prevent SQL injection
                              $stmt = $conn->prepare("SELECT MAX_TEMPERATURE, MIN_TEMPERATURE, CLOUD_COVER, RAINFALL, WIND_DIRECTION, WIND_SPEED FROM SWSS_WEATHER_DATA WHERE DATE = ? LIMIT 10");
                              $stmt->bind_param("s", $date);
                              $stmt->execute();
                              $stats = $stmt->get_result()->fetch_assoc();
                              $stmt->close();

                              // Check if stats exist
                              if (!$stats) continue;

                              $windDir = $stats['WIND_DIRECTION'] ?? 'N/A';
                              $windSpeed = $stats['WIND_SPEED'] ?? 0;
                              $cloudCover = $stats['CLOUD_COVER'] ?? 'CLEAR';
                              $rain = $stats['RAINFALL'] ?? 0;
                            ?>
                              <div class="card shadow-sm border-warning rounded-5 my-2 mx-2" style="min-width: 100px; min-height: 240px;">
                                <div class="row row-cols-1 row-cols-lg-1 justify-content-between mx-0 my-2">
                                  <div class="col">
                                    <div>
                                      <h6 class="text-secondary text-center"><?= ago($date, 'd M') ?></h6>
                                      <p class="mx-0">

                                        <span class="text-secondary text-centered"><?= $windSpeed . 'km/h' ?></span>
                                      </p>
                                      <p class="lead text-center"><?= $windDir ?></p>
                                    </div>
                                  </div>
                                  <div class="col" style="text-align: center;">
                                    <img src="resources/pointer.png" width="30px" style="transform: rotate(<?= angle($WindDir = $windDir) ?>deg)">

                                    <div class="px-0"><img src="<?= CloudCoverImg($cloudCover, $rain) ?>"
                                        width="64px">
                                    </div>
                                  </div>
                                </div>
                              </div>
                            <?php } ?>

                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="">

                </div>
              </div>

            </div>
          </div>


        </div>
      </div>
    </div>


    <div class="b-example-divider"></div>

    <div class="" id="AnnualAnalysis">
      <div class="container-fluid">
        <div class="my-4 w-100">

        </div>
        <div class="card rounded-5 bg-body-tertiary px-0 mx-0">
          <div class="row rounded-5 py-2 mx-0 my-0" id="anllOV">
            <div class="col col-12 col-sm-6 col-lg-6 col-xl-6">
              <span class="fs-4 fw-bolder">All Records</span>
            </div>
            <div class="col col-12 col-lg-6 text-center col-lg-6">
              <div class="dropdown mx-1" style="float: inline-end;">
                <select class="btn humidity-active rounded-pill fw-bold" id="yearSelector">
                  <?php foreach ($availableYears as $year): ?>
                    <option value="<?= $year ?>" <?= ($year == date("Y")) ? 'selected' : '' ?>>
                      <?= $year ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="dropdown mx-1" style="float: inline-end;">
                <select class="btn humidity-active rounded-pill fw-bold" id="monthSelector">
                  <option value="all" selected>All Months</option>
                  <?php while ($month = $monthsResult->fetch_assoc()): ?>
                    <option value="<?= $month['month_num'] ?>"
                      <?= ($month['month_num'] == date("n")) ? 'selected' : '' ?>>
                      <?= $month['month_name'] ?>
                    </option>
                  <?php endwhile; ?>
                </select>
              </div>
            </div>

          </div>

          <div class="card-body mx-0">
            <div style="height: 400px;" id="anllOverviewChartArea" class="w-100">
            </div>
          </div>
          <div class="row row-cols-1 row-cols-lg-2 justify-content-between mx-0 my-2">
            <div class="col">
              <div class="card m-2 p-2 rounded-5" style="height:fit-content;">
                <table class="table rounded-5 ">
                  <thead class="rounded-5">
                    <tr class="rounded-5">
                      <th scope="col">This month <span class="">(Avg:
                          25 km/k)</span></th>
                      <th scope="col">Date</th>
                      <th scope="col">Value</hd>
                    </tr>

                  </thead>
                  <tbody>
                    <tr>
                      <th scope="row">Windiest day</th>
                      <td scope="row">24 Jan</td>
                      <td scope="row" class="text-warning">34 km/h</td>
                    </tr>
                    <tr>
                      <th scope="row">Calmest day</th>
                      <td scope="row">24 Jan</td>
                      <td scope="row" class="text-primary">2km/h</td>
                    </tr>
                    <tr>
                      <th scope="row">Standard Deviation</th>
                      <td scope="row">-</td>
                      <td scope="row">2 km/h</td>
                    </tr>
                    <tr>
                      <th scope="row">Dominenet Winds</th>
                      <td scope="row">-</td>
                      <td scope="row">NE</td>
                    </tr>


                  </tbody>

                </table>


              </div>
            </div>
            <div class="col">
              <div class="card m-2 p-2 rounded-5" style="height:fit-content;">
                <table class="table rounded-5 ">
                  <thead class="rounded-5">
                    <tr class="rounded-5">
                      <th scope="col">This year (2025)</th>
                      <th scope="col" class="text-center">Day</th>
                      <th scope="col" class="text-center">Month</th>
                    </tr>

                  </thead>
                  <tbody>
                    <tr>
                      <th scope="row">Hottest</th>
                      <td scope="row">
                        <div
                          class="row row-cols-1 row-cols-lg-2 row-cols-sm-2 justify-content-between mx-0">
                          <div class="col">
                            24 Jan
                          </div>
                          <div class="col text-warning">
                            33°C
                          </div>

                        </div>
                      </td>
                      <td scope="row">
                        <div
                          class="row row-cols-1 row-cols-lg-2 row-cols-sm-2 justify-content-between mx-0">
                          <div class="col">
                            Aug
                          </div>
                          <div class="col text-warning">
                            33°C<sub class="text-secondary" style="font-size:xx-small">
                              Avg.</sub>
                          </div>

                        </div>
                      </td>
                    </tr>
                    <tr>
                      <th scope="row">Coldest</th>
                      <td scope="row">
                        <div
                          class="row row-cols-1 row-cols-lg-2 row-cols-sm-2 justify-content-between mx-0">
                          <div class="col">
                            24 Jan
                          </div>
                          <div class="col text-primary">
                            33°C
                          </div>

                        </div>
                      </td>
                      <td scope="row">
                        <div
                          class="row row-cols-1 row-cols-lg-2 row-cols-sm-2 justify-content-between mx-0">
                          <div class="col">
                            Jun
                          </div>
                          <div class="col text-primary">
                            33°C<sub class="text-secondary" style="font-size:xx-small">
                              Avg.</sub>
                          </div>

                        </div>
                      </td>
                    </tr>
                    <tr>
                      <th scope="row">Wideest range</th>
                      <td scope="row">
                        <div
                          class="row row-cols-1 row-cols-lg-2  row-cols-sm-2 justify-content-between mx-0">
                          <div class="col">
                            24 Jan
                          </div>
                          <div class="col">
                            33°C
                          </div>

                        </div>
                      </td>
                      <td scope="row">
                        <div
                          class="row row-cols-1 row-cols-lg-2 row-cols-sm-2 justify-content-between mx-0">
                          <div class="col">
                            Apr
                          </div>
                          <div class="col">
                            33°C
                          </div>

                        </div>
                      </td>
                    </tr>
                    <tr>
                      <th scope="row">Narrowest range</th>
                      <td scope="row">
                        <div
                          class="row row-cols-1 row-cols-lg-2 row-cols-sm-2 justify-content-between mx-0">
                          <div class="col">
                            24 Jan
                          </div>
                          <div class="col">
                            33°C
                          </div>

                        </div>
                      </td>
                      <td scope="row">
                        <div
                          class="row row-cols-1 row-cols-lg-2 row-cols-sm-2 justify-content-between mx-0">
                          <div class="col">
                            Jun
                          </div>
                          <div class="col">
                            33°C
                          </div>

                        </div>
                      </td>
                    </tr>


                  </tbody>

                </table>


              </div>

            </div>

          </div>

        </div>

      </div>





    </div>

  </main>
  <div class="b-example-divider"></div>
  <footer class="container py-5">
    <div class="row">
      <div class="col-12 col-md">
        <img src="resources/schoolMet6.png" width="80%">
        <small class="d-block mb-3 text-body-secondary">&copy; sizaneWeather <?= date("Y") ?></small>
      </div>
      <div class="col-6 col-md">
        <h5>Pages</h5>
        <ul class="list-unstyled text-small">
          <li><a class="link-secondary text-decoration-none" href="SWSS-overview.php">Home</a></li>
          <li><a class="link-secondary text-decoration-none" href="SWSS-temperature.php">Temperature Analysis</a></li>
          <li><a class="link-secondary text-decoration-none" href="SWSS-rainfall.php">Rainfall Analysis</a></li>
          <li><a class="link-secondary text-decoration-none" href="SWSS-wind.php">Wind Analysis</a></li>
          <li><a class="link-secondary text-decoration-none" href="SWSS-humidity.php">Humidity Analysis</a></li>
          <li><a class="link-secondary text-decoration-none" href="SWSS-about.php">About</a></li>
        </ul>
      </div>
      <div class="col-6 col-md">
        <h5>Useful links</h5>
        <ul class="list-unstyled text-small">
          <li><a class="link-secondary text-decoration-none" href="#">Sizane High School Website</a></li>
          <li><a class="link-secondary text-decoration-none" href="SWSS-admin-login.php">SWSS Admin Login</a></li>
          <li><a class="link-secondary text-decoration-none" href="#">Oleminwe LLC Website</a></li>


        </ul>
      </div>
      <div class="col-6 col-md">
        <h5>Resources</h5>
        <ul class="list-unstyled text-small">
          <li><a class="link-secondary text-decoration-none" href="#">Business</a></li>
          <li><a class="link-secondary text-decoration-none" href="#">Education</a></li>
          <li><a class="link-secondary text-decoration-none" href="#">Government</a></li>
          <li><a class="link-secondary text-decoration-none" href="#">Gaming</a></li>
        </ul>
      </div>
      <div class="col-6 col-md">
        <h5>About</h5>
        <ul class="list-unstyled text-small">
          <li><a class="link-secondary text-decoration-none" href="SWSS-about.php">Contact and info</a></li>
          <li><a class="link-secondary text-decoration-none" href="SWSS-about.php">Team</a></li>
          <li><a class="link-secondary text-decoration-none" href="SWSS-about.php">Location</a></li>
          <li><a class="link-secondary text-decoration-none" href="SWSS-about.php">Privacy</a></li>
          <li><a class="link-secondary text-decoration-none" href="SWSS-about.php">Terms</a></li>
        </ul>
      </div>
    </div>
  </footer>
  <footer class="d-flex flex-wrap justify-content-between align-items-center my-2 border-top">
    <div>
      <a href="#"><img src="resources/devOleFont.png" width="200px"></a>
    </div>
  </footer>
  <script src="../assets/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const windChart = echarts.init(document.getElementById('weekWindChartArea'));
    fetch('getData.php')
      .then(response => response.json())
      .then(data => {
        windChart.setOption({
          toolbox: {
            feature: {
              saveAsImage: {},
              magicType: {
                type: ['bar', 'line']
              }
            }
          },
          tooltip: {
            trigger: 'axis',
            axisPointer: {
              type: 'shadow'
            }
          },
          title: {
            text: 'Weekly wind speeds'
          },
          xAxis: {
            type: 'category',
            data: data.date
          },
          yAxis: {
            type: 'value',
            name: 'km/h',
            splitLine: {
              show: false
            }
          },
          series: [{
            data: data.windSpeed,
            type: 'line',
            smooth: true,
            name: 'wind speed',

            label: {
              show: true,
              position: 'top',
              color: '#cacada',
              fontSize: 12
            },
            lineStyle: {
              color: '#e0f2f1',
              width: 10,
              normal: {
                color: '#e0f2f1',
                shadowBlur: 10,
                shadowColor: '#000',
                shadowOffsetX: 0,
                shadowOffsetY: 0

              }
            },
            itemStyle: {

              normal: {
                borderRadius: [50, 50, 0, 0],
                color: new echarts.graphic.LinearGradient(0, 0, 0, 2, [{
                    offset: 0,
                    color: '#cacada'
                  },
                  {
                    offset: 1,
                    color: 'rgba(0, 0, 0, 0)'
                  }
                ]),


                //shadowBlur: 10,
                //shadowColor: '#000',
                //shadowOffsetX: 0,
                //shadowOffsetY: 0,
                label: {
                  show: true,
                  position: 'top',
                  color: '#cacada',
                  fontSize: 12
                },
              }
            },
            areaStyle: {
              color: new echarts.graphic.LinearGradient(0, 0, 0, 1, [{
                  offset: 0,
                  color: '#808080'
                },
                {
                  offset: 1,
                  color: 'rgba(0, 0, 0, 0)'
                }
              ])
            },



            showSymbol: false,
            markPoint: {
              data: [{
                  type: 'max',
                  name: 'high'
                },
                {
                  type: 'min',
                  name: 'low'
                }
              ]

            }

          }]

        })
      });
    document.querySelectorAll('button[data-bs-toggle="tab"]').forEach(tab => {
      tab.addEventListener('shown.bs.tab', () => {

        windChart.resize();
      })
    })
  </script>
  <script>
    const MnwindChart = echarts.init(document.getElementById('MonthlyWindChartArea'));
    fetch('getMonthlyData.php')
      .then(response => response.json())
      .then(data => {
        MnwindChart.setOption({
          toolbox: {
            feature: {
              saveAsImage: {},
              magicType: {
                type: ['bar', 'line']
              }
            }
          },
          tooltip: {
            trigger: 'axis',
            axisPointer: {
              type: 'shadow'
            },
            formatter: '{c} km/h'
          },
          title: {
            text: 'month wind speeds'
          },
          xAxis: {
            type: 'category',
            data: data.date
          },
          yAxis: {
            type: 'value',
            name: 'km/h',
            splitLine: {
              show: false
            },

          },
          series: [{
            data: data.windSpeed,
            type: 'line',
            smooth: true,
            name: 'wind speed',

            label: {
              show: false,
              position: 'top',
              color: '#cacada',
              fontSize: 12
            },
            lineStyle: {
              color: 'blue',
              width: 5,
              normal: {
                color: 'blue',
                shadowBlur: 10,
                shadowColor: '#000',
                shadowOffsetX: 0,
                shadowOffsetY: 0

              }

            },
            itemStyle: {

              normal: {
                barBorderRadius: 30,
                color: '#e0f2f1',
                shadowBlur: 10,
                shadowColor: '#000',
                shadowOffsetX: 0,
                shadowOffsetY: 0,
                label: {
                  show: true,
                  position: 'top',
                  color: '#cacada',
                  fontSize: 12
                },
              },
              barBorderRadius: 30,
            },

            showSymbol: false,
            markPoint: {
              data: [{
                  type: 'max',
                  name: 'high'
                },
                {
                  type: 'min',
                  name: 'low'
                }
              ]

            }



          }]
        })
      })
  </script>
  <script>
    const MnWindDirChart = echarts.init(document.getElementById("MnWindDirChartArea"));

    fetch('getMnWindDirData.php')
      .then(res => res.json())
      .then(data => {
        MnWindDirChart.setOption({
          title: {
            text: 'Wind Direction Frequencies'
          },
          color: ['#bobecs', '#90a4ae', '#cfd8dc', '#78909c', '#eceff1', '#a7b6bd', '#d7dde0', '#aab7c1'],
          series: [{
            name: 'n',
            type: 'pie',
            itemStyle: {
              borderRadius: 20
            },
            clockwise: true,
            radius: ['50%', '60%'],
            label: {
              show: true,
              color: '#6a6a74ff'

            },
            data: data

          }]
        });
      });
  </script>


  <script>
    fetch('getData.php')
      .then(res => res.json())
      .then(data => {
        const lastIndex = data.windDirection.length - 3;
        const direction = data.windDirection[lastIndex] || 'N';
        const directionMap = {
          'N': 0,
          'NE': 45,
          'E': 90,
          'SE': 135,
          'S': 180,
          'SW': 225,
          'W': 270,
          'NW': 315
        };
        const angle = directionMap[direction] ?? 0;

        const centerX = 200;
        const centerY = 200;
        const radius = 100;
        const rad = (360 - angle) * Math.PI / 180;
        const x2 = centerX + radius * Math.cos(rad);
        const y2 = centerY + radius * Math.sin(rad);

        const directions = ['N', 'NE', 'E', 'SE', 'S', 'SW', 'W', 'NW'];
        const graphicElements = [];

        directions.forEach(dir => {
          const dirAngle = (360 - directionMap[dir]) * Math.PI / 180;
          const x = centerX + (radius + 20) * Math.cos(dirAngle);
          const y = centerY - (radius + 20) * Math.sin(dirAngle);
        });

        graphicElements.push({
          type: 'circle',
          shape: {
            cx: centerX,
            cy: centerY,
            r: 5
          },
          style: {
            fill: 'black'
          }
        }, {
          type: 'line',
          shape: {
            x1: centerX,
            y1: centerY,
            x2: x2,
            y2: y2
          },
          style: {
            stroke: 'red',
            lineWidth: 4
          }
        });

        const latestWindDirChart = echarts.init(document.getElementById("latastWindDirChartArea"));
        latestWindDirChart.setOption({
          title: {
            text: 'Wind Direction' + direction,
            left: 'center'
          },
          graphic: {
            elements: graphicElements
          }
        });
      });
  </script>


  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const yearSelector = document.getElementById('yearSelector');
      const monthSelector = document.getElementById('monthSelector');
      const anllOverviewChart = echarts.init(document.getElementById('anllOverviewChartArea'));

      function calculateMovingAverage(data, period) {

        if (!data || data.length < period) {
          return [];
        }
        const movingAverage = [];
        for (let i = 0; i < data.length; i++) {
          const window = data.slice(Math.max(0, i - period + 1), i + 1);
          const sum = window.reduce((acc, val) => acc + parseFloat(val), 0);
          movingAverage.push(sum / window.length);
        }
        return movingAverage;
      }

      function updateChart() {

        const year = yearSelector.value;
        const month = monthSelector.value;
        let startDate, endDate;

        if (month === 'all') {
          startDate = `${year}-01-01`;
          endDate = `${year}-12-31`;
        } else {
          startDate = `${year}-${String(month).padStart(2, '0')}-01`;
          const lastDay = new Date(year, month, 0).getDate();
          endDate = `${year}-${String(month).padStart(2, '0')}-${String(lastDay).padStart(2, '0')}`;
        }

        anllOverviewChart.showLoading();

        fetch(`api/get_weather.php?startDate=${startDate}&endDate=${endDate}`)
          .then(response => response.json())
          .then(data => {
            const windSpeedAverages = calculateMovingAverage(data.windSpeed, 30);
            anllOverviewChart.hideLoading();
            anllOverviewChart.setOption({
              xAxis: {
                data: data.date
              },
              series: [{
                  name: 'wind speed',
                  data: data.windSpeed
                },
                {
                  name: 'Wind speed Avereges',
                  type: 'line',
                  data: windSpeedAverages,
                  smooth: true,
                  showSymbol: false,
                  lineStyle: {
                    width: 1,
                    color: '#d9534f',
                    type: 'dashed'
                  }

                },
              ],
              dataZoom: [{
                  start: 0,
                  end: 100
                },
                {
                  start: 0,
                  end: 100
                }
              ]

            });
          })
          .catch(error => {
            anllOverviewChart.hideLoading();
            console.error('Error fetching or processing data:', error);

          });
      }

      function initializeChart() { //
        const dates = [];
        anllOverviewChart.setOption({
          toolbox: {
            feature: {
              dataView: {
                show: true,
                optionToContent: function(opt) {
                  var axisData = opt.xAxis[0].data;
                  var series = opt.series;
                  var table = '<table border="1" style="width:100%;text-align:center" class="table bg-light"><tbody><tr>' +
                    '<th>Day</th>' +
                    '<th>Wind speed</th>'


                    +
                    '</tr>';
                  for (var i = 0; i < axisData.length; i++) {
                    table += '<tr>' +
                      '<td>' + axisData[i] + '</td>' +
                      '<td>' + series[0].data[i] + ' km/h' + '</td>'

                      +

                      '</tr>';
                  }
                  table += '</tbody></table>';
                  return table;
                }
              },
              saveAsImage: {},

              magicType: {
                type: ['bar', 'line', 'stack']
              },
              restore: {},
              dataZoom: {
                show: true,
              },

            },
            orient: 'vertical',
            right: -6,

          },
          legend: {
            top: 5,

            textStyle: {
              color: '#79a3ecff'
            },
            inactiveColor: '#6d6d72ff',
            //selected: {

            // 'candle': true,
            // 'depression': true,

            // },
          },
          title: {
            text: ''
          },
          xAxis: {
            type: 'category',
            data: [], // Initialize with an empty array
          },
          tooltip: {
            trigger: 'axis',
            axisPointer: {
              type: 'cross'
            }
          },

          grid: {
            left: '5%',
            right: '5%',
            // increase bottom margin so slider fits
          },

          yAxis: {
            type: 'value',
            name: '*',
            splitLine: {
              show: false
            }
          },


          series: [{
              data: [],
              type: 'line',
              smooth: false,
              name: 'wind speed',

              label: {
                show: false,
                position: 'top',
                color: '#cacada',
                fontSize: 12
              },
              lineStyle: {
                color: '#808080',
                width: 1,

              },
              itemStyle: {

                normal: {
                  barBorderRadius: 30,
                  borderRadius: [50, 50, 0, 0],
                  color: new echarts.graphic.LinearGradient(0, 0, 0, 2, [{
                      offset: 0,
                      color: '#cacada'
                    },
                    {
                      offset: 1,
                      color: 'rgba(0, 0, 0, 0)'
                    }
                  ]),
                  shadowBlur: 1,
                  shadowColor: '#000',
                  shadowOffsetX: 0,
                  shadowOffsetY: 0,
                  label: {
                    show: false,
                    position: 'top',
                    color: '#cacada',
                    fontSize: 12
                  },
                },
                barBorderRadius: 30,

              },
              areaStyle: {
                color: new echarts.graphic.LinearGradient(0, 0, 0, 1, [{
                    offset: 0,
                    color: '#808080'
                  },
                  {
                    offset: 1,
                    color: 'rgba(0, 0, 0, 0)'
                  }
                ])
              },


              showSymbol: false,
              markPoint: {
                data: [{
                    type: 'max',
                    name: 'high',
                    label: {
                      color: '#000'
                    }
                  },
                  {
                    type: 'min',
                    name: 'low',

                    label: {
                      color: '#000'
                    }
                  }
                ]

              }



            },
            {
              name: 'Wind speed Avereges',
              type: 'line',
              data: [],
              smooth: false,
              showSymbol: false,
              lineStyle: {
                width: 1,
                color: '#d9534f',
                type: 'dashed'
              }

            },
          ],
          dataZoom: [{
              type: 'slider', // bottom slider
              start: 0, // percentage of start
              end: 100 // percentage of end
            },
            {
              type: 'inside', // zoom with mouse or touch
              start: 0,
              end: 100
            }
          ]
        });
        updateChart();

      }
      yearSelector.addEventListener('change', updateChart);
      monthSelector.addEventListener('change', updateChart);
      window.addEventListener('resize', () => anllOverviewChart.resize());

      initializeChart();
    });
  </script>


</body>

</html>