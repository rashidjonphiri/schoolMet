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
$latestCloudCover = $latestData['cloud_cover'];
$latestRainfall = $latestData['rainfall'];
$latestDryBulb = $latestData['dry_bulb'];
$latestWetBulb = $latestData['wet_bulb'];

// WEEKLY DATA
$lastWeekSql = "SELECT * FROM SWSS_WEATHER_DATA ORDER BY DATE DESC LIMIT 7";
$result_lastWeek = $conn->query($lastWeekSql);
$lastWeekData = $result_lastWeek->fetch_assoc();

//WEEK HIGHEST
$wkRainHighestSql =
  "SELECT DATE, RAINFALL FROM SWSS_WEATHER_DATA 
WHERE DATE BETWEEN '2025-01-23' AND '2025-01-30' 
ORDER BY RAINFALL DESC
LIMIT 1";
$resultWkRainHighest = $conn->query($wkRainHighestSql);
$wkRainHighestData = $resultWkRainHighest->fetch_assoc();
$wkRainHighest = $wkRainHighestData['RAINFALL'];

$wkRainHighestDate = date('D j M', strtoTime($wkRainHighestData['DATE']));

//WEEK LOWEST
$wkRainLowestSql =
  "SELECT DATE, RAINFALL FROM SWSS_WEATHER_DATA 
WHERE DATE BETWEEN '2025-01-23' AND '2025-01-30' 
ORDER BY RAINFALL ASC 
LIMIT 1";
$resultWkRainLowest = $conn->query($wkRainLowestSql);
$wkRainLowestData = $resultWkRainLowest->fetch_assoc();
$wkRainLowest = $wkRainLowestData['RAINFALL'];

$wkRainLowestDate = date('D j M', strtoTime($wkRainLowestData['DATE']));

//WEEK AVERAGE
$wkRainAvgSql =
  "SELECT DATE, RAINFALL, AVG(RAINFALL) FROM SWSS_WEATHER_DATA 
WHERE DATE BETWEEN '2025-01-23' AND '2025-01-30' 
ORDER BY RAINFALL ASC 
LIMIT 1";
$resultWkRainAvg = $conn->query($wkRainAvgSql);
$wkRainAvgData = $resultWkRainAvg->fetch_assoc();

$wkRainAvg = round($wkRainAvgData['AVG(RAINFALL)']);



//*********************************** MONTH *********************************//

//MONTH HIGHEST
$mnRainHighestSql =
  "SELECT DATE, RAINFALL FROM SWSS_WEATHER_DATA 
WHERE DATE BETWEEN '2025-01-01' AND '2025-01-30' 
ORDER BY RAINFALL DESC
LIMIT 1";
$resultMnRainHighest = $conn->query($mnRainHighestSql);
$mnRainHighestData = $resultMnRainHighest->fetch_assoc();
$mnRainHighest = $mnRainHighestData['RAINFALL'];
$mnRainHighestDate = date('D j M', strtoTime($wkRainHighestData['DATE']));

//MONTH LOWEST
$mnRainLowestSql =
  "SELECT DATE, RAINFALL FROM SWSS_WEATHER_DATA 
WHERE DATE BETWEEN '2025-01-01' AND '2025-01-30' 
ORDER BY RAINFALL ASC 
LIMIT 1";
$resultMnRainLowest = $conn->query($mnRainLowestSql);
$mnRainLowestData = $resultMnRainLowest->fetch_assoc();
$mnRainLowest = $mnRainLowestData['RAINFALL'];
$mnRainLowestDate = date('D j M', strtoTime($wkRainLowestData['DATE']));

//MONTH AVERAGE
$mnRainAvgSql =
  "SELECT DATE, RAINFALL, AVG(RAINFALL) FROM SWSS_WEATHER_DATA 
WHERE DATE BETWEEN '2025-01-01' AND '2025-01-30' 
ORDER BY RAINFALL ASC 
LIMIT 1";
$resultMnRainAvg = $conn->query($mnRainAvgSql);
$mnRainAvgData = $resultMnRainAvg->fetch_assoc();

$mnRainAvg = round($mnRainAvgData['AVG(RAINFALL)']);

//MONTH TOTAL
$mnRainTotalSql =
  "SELECT DATE, RAINFALL, SUM(RAINFALL) FROM SWSS_WEATHER_DATA 
WHERE DATE BETWEEN '2025-01-01' AND '2025-01-30' 
ORDER BY RAINFALL ASC 
LIMIT 1";
$resultMnRainTotal = $conn->query($mnRainTotalSql);
$mnRainTotalData = $resultMnRainTotal->fetch_assoc();
$mnRainTotal = $mnRainTotalData["SUM(RAINFALL)"];




$accordionId = 0;

//cloud cover img
function CloudCoverImg($cloudCover, $rainfall)
{
  if ($cloudCover == 'OVERCAST' && $rainfall < 3) {
    echo 'resources\fillwticons\flcloudy.png';
  } elseif ($cloudCover == 'OVERCAST' && $rainfall > 3) {
    echo 'resources\fillwticons\flcloudyrainy.png';
  } elseif ($cloudCover == 'CLEAR') {
    echo 'resources\fillwticons\flsunny.png';
  } elseif ($cloudCover == 'PARTLY' && $rainfall < 3) {
    echo 'resources\fillwticons\flpartlysunny.png';
  } elseif ($cloudCover == 'PARTLY' && $rainfall > 3) {
    echo 'resources\fillwticons\flpartlyrainy.png';
  } else {
    echo 'resources\fillwticons\NA.png';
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


  <link rel="stylesheet" href="style/custom.css">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@docsearch/css@3">
  <link rel="stylesheet" href="theme1.css">
  <script src="js\echarts.min.js"></script>
  <script src="js\echarts-liquidfill.min.js"></script>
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

    .rainfall-active {
      background-color: #4fc3f7;
      color: #000;
    }

    .rainfall-active:hover {
      background-color: #4fc3f7;
    }



    .rainfall-inactive:hover {
      background-color: #4fc3f7;
      color: #000;
    }

    .rainfall-inactive {}

    .rain-txt {
      color: #4fc3f7;
    }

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




  <nav class="navbar navbar-expand-md border-bottom py-1 bg-body-tertiary shadow-sm" data-bs-theme="">
    <div class="container">
      <div class="w-25">
        <img src="resources/schoolMet6.png" width="175px" class="" style="float: left;">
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
        <span class="navbar-toggler-icon border-0" style="float: right;"></span>
      </button>
      <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvas" aria-labelledby="offcanvasLabel">
        <div class="offcanvas-header">
          <h5 class="offcanvas-title" id="offcanvasLabel"><img src="resources/schoolMet6.png" width="150px"></h5>
          <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
          <div class="fixed-bottom text-center px-3"><small>Powered by <a href="#">Oleminwe LLC</a></small></div>
        </div>
        <div class="offcanvas-body">

          <ul class="right-0 navbar-nav flex-grow-1 justify-content-between px-6 text-right">




            <li class="nav-item"><a class="nav-link rainfall-active rounded-pill" href="SWSS-overview.php">RECORDS</a></li>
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
        <a class=" text-muted" href="SWSS-rainfall.php"><button class="btn btn-outline-secondary rounded-4 rainfall-active">Rainfall</button></a>
        <a class=" text-muted" href="SWSS-humidity.php"><button class="btn btn-outline-secondary rounded-4 humidity-inactive">Humidity</button></a>
        <a class=" text-muted" href="SWSS-temperature.php"><button class="btn btn-outline-secondary rounded-4 temp-inactive">Temperature</button></a>
        <a class=" text-muted" href="SWSS-wind.php"><button class="btn btn-outline-secondary rounded-4 wind-inactive">Wind</button></a>

        <a class=" text-muted" href="#"><button class="btn btn-outline-secondary rounded-4">Sky</button></a>
      </nav>
    </div>
    </div>

  <main class="container-fluid col-xxl-10 rounded-5 px-1 py-2 my-2" style="max-width: 1920px;">
    
    <style>
      .Bg {
        position: relative;
        background: url('illustrations/sceneDaySunnyCloudyRainy.jpeg');
        background-size: cover;
        background-position: center;
        overflow: hidden;

      }

      .Bg-darken {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: rgba(0, 0, 0, 0.9);
        z-index: 1;
      }

      .content {
        position: relative;
        z-index: 2;
        color: white;
      }
    </style>
    <div class="Bg rounded-5 mb-4 mt-3 mx-3" data-bs-theme="light">
      <div class="Bg-darken"></div>
      <div class="px-4 py-2 text-center content text-light">

        <h1><span class="bi bi-cloud-rain "></span></h1>
        <h1 class="display-5 fw-bold text-light">Precipitation Analysis</h1>
        <div class="col-lg-6 mx-auto">
          <p class="lead mb-4">Detailed analysis of the past precipitation patterns</p>

        </div>
      </div>
    </div>
    <div class="b-example-divider"></div>
    <div class="" id="weeklyAnalysis">
      <div class="container-fluid">
        <div class="card border-0">

          <div class="mt-4">
          </div>
          <div class="card bg-body-tertiary px-0 rounded-5 my-2 mx-0">
            <div class="row">
              <div class="col-lg-4 order-lg-last m-0 my-0">
                <div class="row row-cols-1 fadeHumidBackground gradient-fade mx-0 h-100" id="humid">
                  <div class="col col-lg-12">
                    <h1>Today <span class="lead text-dark">30 Jan 2025</span></h1>
                    <div class="row">
                      <div class="col-5">
                        <h1 class="display-1 fw-light">33<span style="font-size:large"><sup>mm</sup></span></h1>
                        <h3>34° <span class="text-secondary">22°</span></h3>
                        <span></span>
                      </div>
                      <div class="col-4 my-0">
                        <div class="px-2">
                          <img src="<?= CloudCoverImg($latestCloudCover, $latestRainfall) ?>" width="100px">
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col col-lg-12 my-auto">
                    <div class="alert alert-info rounded-5 p-3 bg-body-tertiary">
                      <span class="bi bi-info-circle fw-bold text-secondary"> Today's summary</span>
                      <br>
                      <?php
                      if ($latestRainfall == 0) {
                        $rainfallDescription = "no rain";
                        $rainfallAdvice = "It's a dry day, perfect for outdoor activities.";
                      } elseif ($latestRainfall < 5) {
                        $rainfallDescription = "light showers";
                        $rainfallAdvice = "You might need a light jacket or an umbrella.";
                      } else {
                        $rainfallDescription = "moderate to heavy rain";
                        $rainfallAdvice = "Don't forget your umbrella and waterproof gear.";
                      }
                      $comparison = ($latestRainfall > $mnRainAvg) ? 'wetter' : 'drier';
                      ?>
                      Today is expecting <strong><?= $rainfallDescription ?></strong>, with total precipitation of <strong><?= $latestRainfall ?>mm</strong>.
                      This is about <?= abs($latestRainfall - $mnRainAvg) ?>mm <strong><?= $comparison ?></strong> than the monthly average.
                      The sky is currently <strong><?= strtolower($latestCloudCover) ?></strong>. <?= $rainfallAdvice ?>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-8">

                <div class="bd-example mx-2">
                  <h1 class=""><span class="fs-2 fw-bolder">Last 7 days </span><span class="badge rounded-pill humidity-active text-dark" style="float: right;"></h1>

                  <nav>
                    <div class="nav nav-tabs mb-3" id="nav-tab" role="tablist">
                      <button class="nav-link rounded-top-4" id="nav-trend-tab" data-bs-toggle="tab" data-bs-target="#nav-home" type="button" role="tab" aria-controls="nav-home" aria-selected="false">Trend</button>
                      <button class="nav-link rounded-top-4 active" id="nav-weather-tab" data-bs-toggle="tab" data-bs-target="#nav-profile" type="button" role="tab" aria-controls="nav-profile" aria-selected="true">Weather</button>
                    </div>
                  </nav>
                  <div class="tab-content" id="nav-tabContent">
                    <div class="tab-pane fade" id="nav-home" role="tabpanel" aria-labelledby="nav-trend-tab">
                      <div class="">
                        <div id="wkRainChartArea" style="height: 295px;"></div>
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
                        <div class="align-text-center mx-3 my-2" style="height: px;">
                          <div class="position-relative">
                            <div class="d-flex overflow-auto horizontal-scroll px-4 scroll-row position-relative rounded-5 align-content-center" style="">
                              <?php
                              $dates = mysqli_query(
                                $conn,
                                "SELECT 
                              DISTINCT DATE 
                              FROM SWSS_WEATHER_DATA 
                               ORDER BY DATE DESC 
                              LIMIT 7"
                              );
                              $index = 0;
                              $chartData = [];
                              while ($row = mysqli_fetch_assoc($dates)) {
                                $date = $row['DATE'];
                                $stats = mysqli_fetch_assoc(mysqli_query(
                                  $conn,
                                  "SELECT DRY_BULB, WET_BULB, CLOUD_COVER, RAINFALL FROM SWSS_WEATHER_DATA WHERE DATE = '$date' LIMIT 10"
                                ));
                                $dryBulb = $stats['DRY_BULB'];
                                $wetBulb = $stats['WET_BULB'];
                                $cloudCover = $stats['CLOUD_COVER'];
                                $rain = $stats['RAINFALL'];
                                $chartId = "echart_$index";
                                $dep = round((($dryBulb - $wetBulb) / $dryBulb) * 100)

                              ?>

                                <div class="card shadow-0 rounded-4 py-2 px-0 mx-0 text-center" style="min-width: 100px;min-height: 100%; border: #4fc3f7 1px none;">
                                  <div class="row row-cols-1 row-cols-lg-1 mx-0">
                                    <div class="col">
                                      <div class="">
                                        <h6 class="text-secondary"><?= ago($date, 'd M') ?></h6>
                                      </div>

                                    </div>
                                    <div class="col rounded-5 mx-0" style="text-align: center;">
                                      <div class="px-0"><img src="<?= CloudCoverImg($cloudCover, $rain) ?>" width="64px"></div>
                                      <div id="<?= $chartId ?>" class="py-2 px-0 rounded-5" style="width: 100%; height: 165px;z-indez: -1;"></div>

                                    </div>
                                  </div>

                                </div>
                              <?php
                                $chartData[] = [
                                  'id' => $chartId,
                                  'wetBulb' => $wetBulb,
                                  'dryBulb' => $dryBulb,
                                  'dep' => $dep,
                                  'rain' => $rain
                                ];
                                $index++;
                              }
                              ?>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

              </div>
            </div>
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

          </div>
          <style>
            .d-flex.overflow-auto {
              scroll-snap-type: x mandatory;
              gap: 1rem;
              padding-bottom: 10px;
            }

            .card {
              scroll-snap-align: start;
            }

            .gradient-card {
              background: linear-gradient(to bottom left, orange, #d6d6c2);
              color: #000;
            }
          </style>

          <div class="col-lg-6 mt-2">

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
                      <th scope="col">This month <span class="lead text-warning">(Avg:
                          25°C)</span></th>
                      <th scope="col">Date</th>
                      <th scope="col">Value</hd>
                    </tr>

                  </thead>
                  <tbody>
                    <tr>
                      <th scope="row">Wettest day</th>
                      <td scope="row">24 Jan</td>
                      <td scope="row" class="">66mm</td>
                    </tr>
                    <tr>
                      <th scope="row">Rainy days</th>
                      <td scope="row"></td>
                      <td scope="row" class="text-primary">21 days</td>
                    </tr>
                    <tr>
                      <th scope="row">Dry Days</th>
                      <td scope="row"></td>
                      <td scope="row">7 days</td>
                    </tr>
                    <tr>
                      <th scope="row">Dominent precipitation</th>
                      <td scope="row"></td>
                      <td scope="row">Rainfall</td>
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
    document.addEventListener('DOMContentLoaded', function() {
      const chartData = <?= json_encode($chartData) ?>;
      chartData.forEach(item => {
        const chartDom = document.getElementById(item.id);

        const mChart = echarts.init(chartDom);
        const option = {
          series: [{
            type: 'liquidFill',
            itemStyle: {
              color: ''
            },
            data: item.rain > 0 ? [item.rain / 100] : [0],
            waveLength: '200%',
            amplitude: '5%',
            backgroundStyle: {
              borderColor: 'none',
              borderWidth: 1,
              color: 'rgba(0, 0, 0, 0.0)'
            },
            height: '100%',
            radius: '100%',
            shape: 'container',
            label: {
              show: true,

              formatter: item.rain + 'mm',
              fontSize: 12,
              color: '#4fc3f7'
            },
            containerBorderRadius: '50%',
            outline: {
              show: false
            }

          }]
        };
        mChart.setOption(option);
      });
    });
  </script>
  <script>
    const wkRainChart = echarts.init(document.getElementById('wkRainChartArea'));
    fetch('api/get_weather.php?startDate=<?= date('Y-m-d', strtotime('-6 days')) ?>&endDate=<?= date('Y-m-d') ?>')
      .then(response => response.json())
      .then(data => {
        wkRainChart.setOption({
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
            text: 'Last 7 days'
          },
          xAxis: {
            type: 'category',
            data: data.date
          },
          yAxis: {
            type: 'value',
            name: 'mm',
            splitLine: {
              show: false
            }
          },
          series: [{
            data: data.rain,
            type: 'bar',
            smooth: true,
            name: 'Rainfall',

            itemStyle: {

              normal: {
                borderRadius: [50, 50, 0, 0],
                color: '#4fc3f7',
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
                  color: '#4fc3f7'
                },
                {
                  offset: 1,
                  color: 'rgba(0, 0, 0, 0)'
                }
              ])
            },


            showSymbol: true


          }]
        })
      });
    document.querySelectorAll('button[data-bs-toggle="tab"]').forEach(tab => {
      tab.addEventListener('shown.bs.tab', () => {

        wkRainChart.resize();
      })
    })
  </script>
  <script>
    const mnRainChart = echarts.init(document.getElementById('mnRainChartArea'));
    fetch('getMonthlyData.php')
      .then(response => response.json())
      .then(data => {
        mnRainChart.setOption({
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
            text: 'Rainfall'
          },
          xAxis: {
            type: 'category',
            data: data.date
          },
          yAxis: {
            type: 'value',
            name: 'mm',
            splitLine: {
              show: false
            }
          },
          series: [{
            data: data.rain,
            type: 'bar',
            smooth: true,
            name: 'Rainfall',

            itemStyle: {

              normal: {
                barBorderRadius: 30,
                color: '#4fc3f7',
                label: {
                  show: false,
                  position: 'top',
                  color: '#cacada',
                  fontSize: 12
                },
              }
            },
            areaStyle: {
              color: new echarts.graphic.LinearGradient(0, 0, 0, 1, [{
                  offset: 0,
                  color: '#4fc3f7'
                },
                {
                  offset: 1,
                  color: 'rgba(0, 0, 0, 0)'
                }
              ])
            },


            showSymbol: false


          }]
        })
      })
  </script>
  <script>
    const tempChart = echarts.init(document.getElementById('nav-temp'));
    const rainChart = echarts.init(document.getElementById('nav-rain'));
    const windChart = echarts.init(document.getElementById('nav-wind'));

    fetch('getData.php')
      .then(response => response.json())
      .then(data => {
        tempChart.setOption({
          title: {
            text: 'Temperature'
          },
          xAxis: {
            type: 'category',
            data: data.date
          },
          yAxis: {
            type: 'value',
            name: 'degrees',
            splitLine: {
              show: false
            }
          },
          series: [{
            data: data.temp,
            type: 'line',
            smooth: true,
            name: 'temperature',
            label: {
              show: true,
              position: 'top',
              color: '#cacada',
              fontSize: 12
            },
            lineStyle: {
              color: 'yellow'
            },
            areaStyle: {
              color: new echarts.graphic.LinearGradient(0, 0, 0, 1, [{
                  offset: 0,
                  color: 'yellow'
                },
                {
                  offset: 1,
                  color: 'rgba(0, 0, 0, 0)'
                }
              ])
            }
          }]
        });
        rainChart.setOption({
          title: {
            text: 'rainfall'
          },
          xAxis: {
            type: 'category',
            data: data.date
          },
          yAxis: {
            type: 'value',
            name: 'mm',
            splitLine: {
              show: false
            }
          },
          series: [{
            data: data.rain,
            type: 'line',
            smooth: true,
            name: 'rain',
            label: {
              show: true,
              position: 'top',
              color: '#cacada',
              fontSize: 12
            },
            lineStyle: {
              color: 'rgb(128, 159, 255)'
            },
            areaStyle: {
              color: new echarts.graphic.LinearGradient(0, 0, 0, 1, [{
                  offset: 0,
                  color: 'rgb(179, 198, 255)'
                },
                {
                  offset: 1,
                  color: 'rgba(0, 0, 0, 0)'
                }
              ])
            }
          }]
        });
        windChart.setOption({
          title: {
            text: 'Wind'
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
            data: data.wind,
            type: 'line',
            smooth: true,
            name: 'wind',
            label: {
              show: true,
              position: 'top',
              color: '#cacada',
              fontSize: 12
            },
            lineStyle: {
              color: '#cacada'
            }
          }]
        });
      });


    document.querySelectorAll('button[data-bs-toggle="tab"]').forEach(tab => {
      tab.addEventListener('shown.bs.tab', () => {
        tempChart.resize();
        rainChart.resize();
        windChart.resize();
      })
    })
  </script>
  <script>
    const anllOverviewChart = echarts.init(document.getElementById('anllOverviewChartArea'));
    fetch('getAnnualData.php')
      .then(response => response.json())
      .then(data => {
        anllOverviewChart.setOption({
          toolbox: {
            feature: {
              dataView: {
                show: true,
                optionToContent: function(opt) {
                  var axisData = opt.xAxis[0].data;
                  var series = opt.series;
                  var table = '<table border="1" style="width:100%;text-align:center" class="table bg-light"><tbody><tr>' +
                    '<th>Date</th>' +
                    '<th>' + series[0].name + '</th>'


                    +
                    '</tr>';
                  for (var i = 0; i < axisData.length; i++) {
                    table += '<tr>' +
                      '<td>' + axisData[i] + '</td>' +
                      '<td>' + series[0].data[i] + ' mm' + '</td>'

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
            selected: {


            },
          },
          title: {
            text: ''
          },
          xAxis: {
            type: 'category',
            data: data.date,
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


          series: []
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
            const totalRain = data.rain.reduce((acc, val) => acc + parseFloat(val || 0), 0);
            const annualGoal = 1000; // Assuming 1000mm is the annual goal
            const liquidData = annualGoal > 0 ? totalRain / annualGoal : 0;
            const rainAverages = calculateMovingAverage(data.rain, 30);

            anllOverviewChart.hideLoading();
            anllOverviewChart.setOption({
              xAxis: {
                data: data.date
              },
              series: [{
                  name: 'Annual Rainfall',
                  data: [liquidData],
                  label: {
                    formatter: totalRain.toFixed(0) + 'mm'
                  }
                }, {
                  name: 'Rainfall',
                  data: data.rain
                },
                {
                  name: 'Rainfall Averages',
                  type: 'line',
                  data: rainAverages,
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
                    '<th>Dry bulb</th>' +
                    '<th>Wet bulb</th>' +
                    '<th>' + series[1].name + '</th>'

                    +
                    '</tr>';
                  for (var i = 0; i < axisData.length; i++) {
                    table += '<tr>' +
                      '<td>' + axisData[i] + '</td>' +
                      '<td>' + series[0].data[i][1] + '</td>'

                      +
                      '<td>' + series[0].data[i][0] + '</td>' +
                      '<td>' + series[1].data[i] + '</td>' +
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
              name: 'Annual Rainfall',
              type: 'liquidFill',
              center: ['50%', '35%'],
              itemStyle: {
                color: '#4fc3f7',
                opacity: 0.5
              },
              outline: {
                show: false
              },
              label: {
                show: true,
                formatter: '0mm',
                fontSize: 12,
                color: '#4fc3f7'
              },

              data: [],
              radius: '28%',
              shape: 'circle'
            },
            {
              data: [],
              type: 'bar',
              smooth: false,
              name: 'Rainfall',
              lineStyle: {
                width: 1
              },
              itemStyle: {

                normal: {
                  borderRadius: [50, 50, 0, 0],
                  color: '#4fc3f7',
                  label: {
                    show: false,
                    position: 'top',
                    color: '#cacada',
                    fontSize: 12
                  },
                }
              },
              areaStyle: {
                color: new echarts.graphic.LinearGradient(0, 0, 0, 1, [{
                    offset: 0,
                    color: '#4fc3f7'
                  },
                  {
                    offset: 1,
                    color: 'rgba(0, 0, 0, 0)'
                  }
                ])
              },


              showSymbol: false


            },
            {
                  name: 'Rainfall Averages',
                  type: 'line',
                  data: [],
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


  <script>
    const liquid = echarts.init(document.getElementById('liquid1'));
    liquid.setOption({
      series: [{
        type: 'liquidFill',
        data: [0.9],
        waveLength: '200%',
        amplitude: '10%',
        radius: '70%',
        shape: 'rect',
        containerBorderRadius: '50%',
        outline: {
          show: false
        }
      }]
    });
  </script>


</body>

</html>