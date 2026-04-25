<?php
//auto update data
include "DataSynthesizer.php";
updateData();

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
$latestPercHumidity = round(($latestData['wet_bulb'] / $latestData['dry_bulb']) * 100);
$latestMinTemp = $latestData['min_temperature'];
$latestMaxTemp = $latestData['max_temperature'];
$latestCloudCover = $latestData['cloud_cover'];
$latestRainfall = $latestData['rainfall'];
$latestWindSpeed = $latestData['wind_speed'];
$latestWindDir = $latestData['wind_direction'];

function heatIndex($T, $R)
{
  //$T = $latestavgTemp;
  //$R = $latestpercHumidity;

  $HI = -8.784695 +
    1.61139411 * $T +
    2.338549 * $R +
    -0.14611605 * $T * $R +
      -0.01230809 * pow($T, 2) +
        -0.01642482 * pow($R, 2) +
          0.00221173 * pow($T, 2) * $R +
          0.00072546 * $T * pow($R, 2) +
          -0.00000358 * pow($T, 2) * pow($R, 2);

  return round($HI);
}

function windChill($latestavgTemp, $latestWindSpeed)
{
  $temp = $latestavgTemp;
  $wind = $latestWindSpeed;

  if ($temp > 10 || $wind < 4.8) {
    return $temp;
  }

  $WCI = 13.12 + 0.6215 *
    $temp - 11.37 * pow($wind, 0.16) +
    0.3965 * $temp * pow($wind, 0.16);
  return round($WCI);
}

function feelsLike($T, $R, $W)
{
  if ($T >= 27 && $R >= 40) {
    return heatIndex($T, $R);
  } elseif ($T <= 10 && $W >= 4.8) {
    return windChill($T, $W);
  } else {
    return $T;
  }
}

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


$lastWkSql = "SELECT * FROM SWSS_WEATHER_DATA ORDER BY DATE DESC LIMIT 7";
$result_lastWk = $conn->query($lastWkSql);
$lastWkData = $result_lastWk->fetch_assoc();

$lastMnSql = "SELECT * FROM SWSS_WEATHER_DATA ORDER BY DATE DESC LIMIT 30";
$result_lastMn = $conn->query($lastMnSql);
$lastMnData = $result_lastMn->fetch_assoc();


$accordionId = 0;

// WEEKLY DATA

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
  <link rel="stylesheet" href="../aos-master/dist/aos.css">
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


      .blurPic {
        background-image: url(resources/cover7.jpeg);
        color: #fff;
      }

      iframe {
        filter: invert(100%);
      }
    }



    /* Style for sticky header and first column in ECharts dataView table */
    .echarts-dataview table>tbody>tr>th {
      position: -webkit-sticky;
      /* for Safari */
      position: sticky;
      top: 0;
      z-index: 1;
      background-color: var(--bs-body-bg, #fff);
      /* Use Bootstrap's background color variable */
    }

    .echarts-dataview table>tbody>tr>td:first-child,
    .echarts-dataview table>tbody>tr>th:first-child {
      position: -webkit-sticky;
      /* for Safari */
      position: sticky;
      left: 0;
      z-index: 2;
      background-color: var(--bs-body-bg, #fff);
    }

    /* Ensure the top-left corner cell is always on top */
    .echarts-dataview table>tbody>tr:first-child>th:first-child {
      z-index: 3;
    }
  </style>
  <style>
    .humidity-active {
      background-color: #4fc3f7;
      color: #000;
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

    .temp-active {
      background-color: #ffcc00;
      color: #000;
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
      color: #fff;
    }

    .primary-inactive:hover {
      background-color: #0066ff;
    }
  </style>



</head>

<body>
  <script src="../aos-master/dist/aos.js"></script>
  <script>
    AOS.init();
  </script>



  <style>
    .blurBg {
      background-image: url(resources/rainBlur.jpg);
      background-size: cover;
    }
  </style>

  <nav class="navbar navbar-expand-md border-bottom mx-2 py-1 bg-body-tertiary rounded-5 shadow-sm fs-6 " data-bs-theme="" style="font-size: 7px;">
    <div class="container">
      <div class="border-right w-25">
        <img src="resources/schoolMet6.png" width="165px">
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
      <div class="offcanvas offcanvas-end " tabindex="-1" id="offcanvas" aria-labelledby="offcanvasLabel">
        <div class="offcanvas-header">
          <h5 class="offcanvas-title" id="offcanvasLabel"><img src="resources/schoolMet6.png" width="150px"></h5>
          <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
          <div class="fixed-bottom text-center px-3"><small>Powered by <a href="#">Oleminwe LLC</a></small></div>
        </div>
        <div class="offcanvas-body">

          <ul class="navbar-nav flex-grow-1 justify-content-between px-0">




            <li class="nav-item"><a class="nav-link bg-secondary rounded-pill" href="SWSS-overview.php">RECORDS</a></li>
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
  <div class="sticky-top py-1 border-bottom " style="backdrop-filter: blur(5px);">
    <div class="nav-scroller py-1 mx-1">
      <nav class="nav d-flex justify-content-between d-grid gap-2 d-sm-flex justify-content-sm-center">
        <a class=" text-muted" href="SWSS-home.php"><button class="btn btn-secondary rounded-4">Overview</button></a>
        <a class=" text-muted" href="SWSS-humidity.php"><button class="btn btn-outline-secondary rounded-4 humidity-inactive">Humidity</button></a>
        <a class=" text-muted" href="SWSS-temperature.php"><button class="btn btn-outline-secondary rounded-4 temp-inactive">Temperature</button></a>
        <a class=" text-muted" href="SWSS-wind.php"><button class="btn btn-outline-secondary rounded-4 wind-inactive">Wind</button></a>
        <a class=" text-muted" href="SWSS-rainfall.php"><button class="btn btn-outline-secondary rounded-4 rainfall-inactive">Rainfall</button></a>
        <a class=" text-muted" href="#"><button class="btn btn-outline-secondary rounded-4">Sky</button></a>
      </nav>
    </div>
  </div>

  <main class="container-fluid rounded-5
px-3 py-2 my-3" style="max-width: 1920px;">

    <style>
      .blurPic {
        background-image: url('illustrations/sceneDarkForest.jpeg');
        background-size: cover;
        background-position-y: 60%;


      }
    </style>
    <style>
      .fade-map {

        position: relative;
        width: fit-content;
        overflow: hidden;
      }

      iframe {
        display: block;
        width: 100%;
        height: auto;
        mask-image: linear-gradient(to bottom, transparent, black 30%);
        -webkit-mask-image: linear-gradient(to bottom, transparent, black 30%);
        -moz-mask-image: linear-gradient(to bottom, transparent, black 5);

      }
    </style>
    <div class="container-fluid text-dark">
      <div class="card rounded-5 mx-0">
        <div class="w-100 bg-secondary rounded-5 py-2 px-3">
          <span class="bi bi-house-fill">Sizane High, Pelandaba, Bulawayo, ZW</span>

        </div>
        <div>
          <h1>Today</h1>
        </div>
        <div class="row p-2">
          <div class="col-lg-6 ">
            <div class="card rounded-5 mx-2 border-0 p-2" style="background-color: #dae3d3;">
              <div class="row justify-content-between">
                <div class="col-4">
                  <img src="<?= CloudCoverImg($latestCloudCover, $latestRainfall) ?>" class="bg-body" width="100px" style="bacground-color: #705a4d; border-radius: 1.5rem;">

                </div>
                <div class="col-8 my-auto">

                  <p class="display-3 fw-light text-dark"><span>Clear skies</span></p>

                </div>
                <div class="col-">

                </div>
              </div>
            </div>
            <div class="row p-2">
              <div class="col-6">
                <div class="card rounded-5 my-2 border-0 text-dark" style="height: 100px; background-color: #ebdcff">
                  <div class="mx-auto"> Temperature</div>
                </div>
              </div>
              <div class="col-6">
                <div class="card rounded-5 my-2 border-0 text-dark" style="height: 100px; background-color: #fbdccc">
                  <div class="mx-auto"> Humidity</div>


                </div>
              </div>
              <div class="col-6">
                <div class="card rounded-5 my-2 border-0 text-dark" style="height: 100px; background-color: #dae6d3">
                  <div class="mx-auto"> Wind</div>


                </div>
              </div>
              <div class="col-6">
                <div class="card rounded-5 my-2 border-0 text-dark" style="height: 100px; background-color: #d6e3ff">
                  <div class="mx-auto"> Rainfall</div>


                </div>
              </div>


            </div>

          </div>
          <div class="col-lg-6">
            <div class="alert alert-info rounded-5 m-2">
              <div class="">
                <h2 class="">Today's report</h2>
                Weather presentations have come a long way since the early days
                of television. New York City’s first television weathercast appeared
                October 14, 1941, on the experimental TV station WNBT (later to
                become WNBC). The star was Wooly Lamb, an animated creature
                that remained on WNBT for seven long years. Wooly introduced the
                weather forecast by first looking skyward with a telescope; then,
                facing the viewers, he sang a little jingle. After Wooly’s exit, a slide
                giving tomorrow’s forecast appeared on the screen.
              </div>
            </div>

          </div>

        </div>
        <img src="resources/savannaGround.png" width:100% class="bottom-0">
        <div class=" mx-0 rounded-bottom-5" style="height:fit-content;min-height: 295px;">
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
          <div class="position-relative my-0 mx-0 h-100 rounded-bottom-5 border-0" style="background-color: #7d847b; top: 0px">
            <h1 class="text-light mx-2">Last 7 days</h1>
            <div class="d-flex overflow-auto horizontal-scroll px-4 scroll-row position-relative rounded-5 align-content-center"
              style="min-height: 295px;">
              <?php

              $dates = mysqli_query($conn, "SELECT DISTINCT DATE FROM SWSS_WEATHER_DATA WHERE DATE BETWEEN CURDATE() - INTERVAL 7 DAY AND CURDATE() - INTERVAL 1 DAY ORDER BY DATE DESC");
              $index = 0;
              $chartData = [];
              while ($row = mysqli_fetch_assoc($dates)) {
                $date = $row['DATE'];

                // Use prepared statement to prevent SQL injection
                $stmt = $conn->prepare("SELECT MAX_TEMPERATURE, MIN_TEMPERATURE, CLOUD_COVER, RAINFALL, WIND_DIRECTION, WIND_SPEED, DRY_BULB, WET_BULB FROM SWSS_WEATHER_DATA WHERE DATE = ? LIMIT 10");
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
                $minTemp = $stats['MIN_TEMPERATURE'] ?? 'N/A';
                $maxTemp = $stats['MAX_TEMPERATURE'] ?? 'N/A';
                $dryBulb = $stats['DRY_BULB'];
                $wetBulb = $stats['WET_BULB'];

                $dep = round((($dryBulb - $wetBulb) / $dryBulb) * 100);



              ?>
                <div class="card shadow-sm rounded-5 my-2 mx-2 text-center" style="min-width: 100px; min-height: 240px; background-color: #0f2b2f">
                  <div class="row row-cols-1 row-cols-lg-1 justify-content-between mx-0 my-2">
                    <div class="col">
                      <div>
                        <h6 class="text-secondary text-center"><?= ago($date, 'd M') ?></h6>
                        <div class="px-0">
                          <img src="<?= CloudCoverImg($cloudCover, $rain) ?>" width="64px">
                        </div>
                        <p class="mx-0">
                        <p class="text-light text-center"><?= $cloudCover ?></p>

                        <span class="text-light text-centered"><?= $minTemp . '°' ?></span>
                        <span class="text-light text-centered display-6"><?= $maxTemp . '°' ?></span>


                        <p class="text-light text-centered"><?= $windDir . ', ' . $windSpeed . 'km/h' ?></p>
                        <p class="text-light text-center"><?= $rain . 'mm' ?></p>
                        <p class="text-light text-center"><?= $dep . '% ' ?> humid</p>


                        </p>
                      </div>
                    </div>
                    <div class="col" style="text-align: center;">

                      <div class="px-0">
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

    <div class="bg-body-tertiary d-flex overflow-auto scroll-row flex-nowrap position-relative visually-hidden" style="height: 160px;">
      <div class="card my-auto mx-2" style="height: 80px; min-width: 20vw;">
      </div>
      <div class="card my-auto mx-2" style="height: 80px; min-width: 20vw;">
      </div>
      <div class="card my-auto mx-2" style="height: 80px; min-width: 20vw;">
      </div>
      <div class="card my-auto mx-2" style="height: 80px; min-width: 20vw;">
      </div>
      <div class="card my-auto mx-2" style="height: 80px; min-width: 20vw;">
      </div>
    </div>
    </div>
    </div>

    <div class="b-example-divider my-2 w-100 col-xl-12 col-xxl-12 rounded-5" id="wkOV"></div>
    <style>
      .blurTempImg {
        background-image: url(resources/sunBlur.png);
        background-position-y: 2%;
      }

      .blurHumidImg {
        background-image: url(resources/humiBlur.png);
        background-position-y: 2%;
      }

      .blurWindImg {
        background-image: url(resources/windBlur.png);
        background-position-y: 2%;
      }

      .blurRainImg {
        background-image: url(resources/rainBlur.jpg);
        background-position: center;
      }
    </style>


    <div class="b-example-divider my-2 rounded-5" id="anllOV"></div>
    <div class="container-fluid ">
      <div class="card border-0">
        <div class="card-header w-100">
          <div class="card-title" id="anllOV"><span class="display-6">Annual Overview</span></div>
        </div>
        <div class="card-body">

          <div class="row row-cols-1 row-xs-2 row-cols-sm-2 row-cols-lg-2">
            <div class="col my-2 ">
              <div class="card p-2 blurTempImg text-dark " style="border-radius: 30px 0px 0px 0px;">
                <p class="fs-5">
                  <span class="bi bi-thermometer fw-bolder fs-3"> Temp(°C)</span>
                  <span class="text-end">
                    <a href="#annualAnalysis">
                      <button type="button" class="btn btn-dark btn-lg px-4 gap-3 rounded-5 text-end" style="font-size: 12px; float: right;">More stats.
                      </button>
                    </a>
                  </span>
                </p>
                <div class="row">
                  <div class="col-4 col-lg-2 col-md-4 col-sm-4">
                    <span class="display-6 fw-bolder text-secondary">35</span>
                    <p>Annual Avg.</p>
                  </div>
                  <div class="col-8 col-lg-5 col-md-8 col-sm-8">
                    <hr class="my-1">
                    <p class="my-0 fw-bold">Hottest day:</p>
                    <p class="my-0 text-secondary"> Tue 23 <span class="badge bg-dark rounded-5" style="float: inline-end;">34°</span></p>
                    <hr class="my-1">
                    <p class="my-0 fw-bold">Coldest day:</p>
                    <p class="my-0 text-secondary"> Wed 26<span class="badge bg-light text-dark rounded-5" style="float: inline-end;">34°</span></p>
                  </div>

                  <div class="col-12 col-lg-5 col-md-8 col-sm-8">
                    <hr class="my-1">
                    <p class="my-0 fw-bold">Hottest month: <span style="float: inline-end;">Avg</span></p>
                    <p class="my-0 text-secondary"> Tue 23 <span class="badge bg-dark rounded-5" style="float: inline-end;">34°</span></p>
                    <hr class="my-1">
                    <p class="my-0 fw-bold">Coldest month: <span style="float: inline-end;">Avg</span></p>
                    <p class="my-0 text-secondary"> Wed 26<span class="badge bg-light text-dark rounded-5" style="float: inline-end;">34°</span></p>
                  </div>

                </div>

              </div>
            </div>
            <div class="col my-2">
              <div class="card p-2 blurHumidImg text-dark " style="border-radius: 0px 30px 0px 0px;">
                <p class="fs-5">
                  <span class="bi bi-droplet-half fw-bolder fs-3"> Humidity(%)</span>
                  <span class="text-end">
                    <a href="#annualAnalysis">
                      <button type="button" class="btn btn-dark btn-lg px-4 gap-3 rounded-5 text-end" style="font-size: 12px; float: right;">More stats.
                      </button>
                    </a>
                  </span>
                </p>
                <div class="row">
                  <div class="col-4 col-lg-2 col-md-4 col-sm-4">
                    <span class="display-6 fw-bolder text-secondary">90</span>
                    <p>Annual Avg.</p>
                  </div>
                  <div class="col-8 col-lg-5 col-md-8 col-sm-8">
                    <hr class="my-1">
                    <p class="my-0 fw-bold">Most moist day:</p>
                    <p class="my-0 text-secondary"> Tue 23 <span class="badge bg-dark rounded-5" style="float: inline-end;">34%</span></p>
                    <hr class="my-1">
                    <p class="my-0 fw-bold">Driest day:</p>
                    <p class="my-0 text-secondary"> Wed 26<span class="badge bg-light text-dark rounded-5" style="float: inline-end; border: solid #cacada 1px">34%</span></p>
                  </div>

                  <div class="col-12 col-lg-5 col-md-8 col-sm-8">
                    <hr class="my-1">
                    <p class="my-0 fw-bold">Most moist month: <span style="float: inline-end;">Avg</span></p>
                    <p class="my-0 text-secondary"> Mar <span class="badge bg-dark rounded-5" style="float: inline-end;">100%</span></p>
                    <hr class="my-1">
                    <p class="my-0 fw-bold">Driest month: <span style="float: inline-end;">Avg</span></p>
                    <p class="my-0 text-secondary"> Jan <span class="badge bg-light text-dark rounded-5" style="float: inline-end; border: solid #cacada 1px">34%</span></p>
                  </div>

                </div>
              </div>
            </div>
            <div class="col my-2">
              <div class="card p-2 blurWindImg text-dark" style="border-radius: 0px 0px 0px 30px;">
                <p class="fs-5">
                  <span class="bi bi-wind fw-bolder fs-3"> wind(km/h)</span>
                  <span class="text-end">
                    <a href="#annualAnalysis">
                      <button type="button" class="btn btn-dark btn-lg px-4 gap-3 rounded-5 text-end" style="font-size: 12px; float: right;">More stats.
                      </button>
                    </a>
                  </span>
                </p>
                <div class="row">
                  <div class="col-4 col-lg-2 col-md-4 col-sm-4">
                    <span class="display-6 fw-bolder text-secondary">19</span>
                    <p>Annual Avg.</p>
                  </div>
                  <div class="col-8 col-lg-5 col-md-8 col-sm-8">
                    <hr class="my-1">
                    <p class="my-0 fw-bold">Windiest day:</p>
                    <p class="my-0 text-dark"> Tue 23 <span class="badge bg-dark rounded-5" style="float: inline-end;">34°</span></p>
                    <hr class="my-1">
                    <p class="my-0 fw-bold">Calmest day:</p>
                    <p class="my-0 text-dark"> Wed 26<span class="badge bg-light text-dark rounded-5" style="float: inline-end;">34°</span></p>
                  </div>

                  <div class="col-12 col-lg-5 col-md-8 col-sm-8">
                    <hr class="my-1">
                    <p class="my-0 fw-bold">Windiest month: <span style="float: inline-end;">Avg</span></p>
                    <p class="my-0 text-dark"> Tue 23 <span class="badge bg-dark rounded-5" style="float: inline-end;">34°</span></p>
                    <hr class="my-1">
                    <p class="my-0 fw-bold">Calmest month: <span style="float: inline-end;">Avg</span></p>
                    <p class="my-0 text-dark"> Wed 26<span class="badge bg-light text-dark rounded-5" style="float: inline-end;">34°</span></p>
                  </div>

                </div>
              </div>
            </div>
            <div class="col my-2">
              <div class="card p-2 blurRainImg text-dark" style="border-radius: 0px 0px 30px 0px;">
                <p class="fs-5">
                  <span class="bi bi-cloud-rain fw-bolder fs-3"> Rainfall(mm)</span>
                  <span class="text-end">
                    <a href="#annualAnalysis">
                      <button type="button" class="btn btn-dark btn-lg px-4 gap-3 rounded-5 text-end" style="font-size: 12px; float: right;">More stats.
                      </button>
                    </a>
                  </span>
                </p>
                <div class="row">
                  <div class="col-4 col-lg-2 col-md-4 col-sm-4">
                    <span class="display-6 fw-bolder text-secondary">23</span>
                    <p>Annual Avg.</p>
                  </div>
                  <div class="col-8 col-lg-5 col-md-8 col-sm-8">
                    <hr class="my-1">
                    <p class="my-0 fw-bold">Wettest day:</p>
                    <p class="my-0 text-dark"> Tue 23 <span class="badge bg-dark rounded-5" style="float: inline-end;">34°</span></p>
                    <hr class="my-1">
                    <p class="my-0 fw-bold">Driest day:</p>
                    <p class="my-0 text-dark"> Wed 26<span class="badge bg-light text-dark rounded-5" style="float: inline-end;">34°</span></p>
                  </div>

                  <div class="col-12 col-lg-5 col-md-8 col-sm-8">
                    <hr class="my-1">
                    <p class="my-0 fw-bold">Wettest month: <span style="float: inline-end;">Avg</span></p>
                    <p class="my-0 text-dark"> Tue 23 <span class="badge bg-dark rounded-5" style="float: inline-end;">34°</span></p>
                    <hr class="my-1">
                    <p class="my-0 fw-bold">Driest month: <span style="float: inline-end;">Avg</span></p>
                    <p class="my-0 text-dark"> Wed 26<span class="badge bg-light text-dark rounded-5" style="float: inline-end;">34°</span></p>
                  </div>

                </div>
              </div>
            </div>



          </div>

          <div class="card my-2 p-2 d-flex overflow-auto scroll-row flex-nowrap position-relative">

          </div>
        </div>

      </div>

    </div>



    <div class="b-example-divider my-2"></div>
    <style>
      .fade-container {
        position: relative;
        width: fit-content;
        overflow: hidden;
      }

      .fade-container img {
        display: block;
        width: 100%;
        height: auto;
        mask-image: linear-gradient(to top, transparent, black 90%);
        -webkit-mask-image: linear-gradient(to top, transparent, black 90%);
        -moz-mask-image: linear-gradient(to top, transparent, black 5);
      }

      @media (min-width: 992px) {
        .fade-container img {
          mask-image: linear-gradient(to left, transparent, black 90%);
          -webkit-mask-image: linear-gradient(to left, transparent, black 90%);
          -moz-mask-image: linear-gradient(to left, transparent, black 5);
          border-bottom-left-radius: 0px;
          border-top-right-radius: 0px;
        }
      }
    </style>

    <div class="container" style="height: 100%;">
      <div id="myCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner  py-5">

          <div class="carousel-item active">
            <div class="card rounded-5 mb-4 h-100 bg-body-tertiary " style="height: 75%">
              <div class="row row-cols-1 row-cols-lg-2">
                <div class="col">
                  <div class="fade-container">
                    <img src="illustrations\sceneWindy.jpg" class="rounded-5" style="" data-aos="" data-aos-duration="2000" data-aos-delay="300">
                  </div>
                </div>
                <div class="">
                  <div class="px-4 py-2 my-2">
                    <h1 class="bi bi-wind display-4 my-1 fw-bolder"> Wind</h1>


                    <div class="col">
                      <p class="display-6 my-auto mb-4">Mind blowing insights await you. Glide through</p>
                      <div class="d-grid gap-2 d-sm-flex text-end" style="float: left;">
                        <button type="button" class="btn wind-active rounded-pill btn-lg px-4 gap-3">Explore</button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="carousel-item">
            <div class="card rounded-5 mb-4 h-100 bg-body-tertiary">
              <div class="row row-cols-1 row-cols-lg-2">
                <div class="col">
                  <div class="fade-container">
                    <img src="illustrations\sceneSunny.jpeg" class="rounded-5 w-100 shadow-sm" style="background-cover: auto;" data-aos="slide-left" data-aos-duration="2000" data-aos-delay="300">
                  </div>
                </div>
                <div class="">
                  <div class="px-4 py-2 my-2">
                    <h1 class="bi bi-thermometer display-4 my-1 fw-bolder temp-txt"> Temp</h1>


                    <div class="col">
                      <p class="display-6 my-auto mb-4">I've got some hot information. Come 'n' check it out</p>
                      <div class="d-grid gap-2 d-sm-flex text-end" style="float: left;">
                        <button type="button" class="btn temp-active rounded-pill btn-lg px-4 gap-3 text-end">Explore</button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="carousel-item">
            <div class="card rounded-5 mb-4 h-100 bg-body-tertiary">
              <div class="row row-cols-1 row-cols-lg-2">
                <div class="col">
                  <div class="fade-container">
                    <img src="illustrations\sceneBigMoon.jpeg" class="rounded-5 w-100 shadow-sm" style="background-cover: auto;" data-aos="slide-left" data-aos-duration="2000" data-aos-delay="300">
                  </div>
                </div>
                <div class="">
                  <div class="px-4 py-2 my-auto">
                    <h1 class="bi bi-wind display-4 my-1 fw-bolder humidity-txt"> Humidity</h1>


                    <div class="col">
                      <p class="display-6 my-auto mb-4">The atmosphere is perfect. Check out the humidity patterns</p>
                      <div class="d-grid gap-2 d-sm-flex text-end" style="float: left;">
                        <button type="button" class="btn btn-lg humidity-active rounded-pill btn-lg px-4 gap-3 text-end">Explore</button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="carousel-item ">
            <div class="card rounded-5 mb-4 h-100 bg-body-tertiary " style="height: 75%">
              <div class="row row-cols-1 row-cols-lg-2">
                <div class="col">
                  <div class="fade-container">
                    <img src="illustrations\sceneCityRainy.jpeg" class="rounded-5 w-100 shadow-sm" style="" data-aos="slide-left" data-aos-duration="2000" data-aos-delay="300">
                  </div>
                </div>
                <div class="">
                  <div class="px-4 py-2 my-2">
                    <h1 class="bi bi-wind display-4 my-1 fw-bolder rain-txt"> Precipitation</h1>


                    <div class="col">
                      <p class="display-6 my-auto mb-4">It's raining precipitation data. Take a sneak pick</p>
                      <div class="d-grid gap-2 d-sm-flex text-end" style="float: left;">
                        <button type="button" class="btn wind-active rounded-pill btn-lg px-4 gap-3">Explore</button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>


        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#myCarousel" data-bs-slide="prev">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Previous</span>
        </button>

        <button class="carousel-control-next" type="button" data-bs-target="#myCarousel" data-bs-slide="next">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Next</span>
        </button>
      </div>
    </div>
    <hr class="my-4">


    <div class="container col-xl-11 col-xxl-8 px-2 py-5">
      <div class="row align-items-center g-lg-2 py-2">
        <div class="col-lg-7 text-center text-lg-start">
          <h3 class="display-4 lh-1 text-body-emphasis mb-3 fw-bold">Suscribe to the Weather Station newsletter</h3>
          <p class="col-lg-10 fs-4">Stay up to date with Your local weather updates, forecast and report delivered right in the palm of your hands.</p>
        </div>
        <div class="col-md-10 mx-auto col-lg-5">
          <form class="p-4 p-md-5 border rounded-5 bg-body-tertiary">
            <div class="form-floating mb-3">
              <input type="email" class="form-control rounded-2" id="floatingInput" placeholder="name@example.com">
              <label for="floatingInput">Email address</label>
            </div>

            <button class="w-100 btn btn-lg btn-primary rounded-pill" type="submit">Suscribe</button>
            <hr class="my-4">
            <small class="text-body-secondary">By clicking Suscribe, you agree to the terms of use.</small>
          </form>
        </div>
      </div>
    </div>

    <div class="container">
      <div class="card rounded-5 mb-4 h-100 bg-body-tertiary">
        <div class="row row-cols-1 row-cols-lg-2">
          <div class="col">
            <img src="illustrations\sceneDayWeatherAnalysis.jpeg" class="rounded-5 w-100 shadow-sm" style="background-cover: auto;" data-aos="" data-aos-duration="2000" data-aos-delay="300">
          </div>
          <div class="justify-content-center">
            <div class="px-4 py-2 my-2 text-center">
              <h1 class="display-5 text-body-emphasis my-1">About</h1>
              <img src="resources/schoolMet6.png" width="90%" class="my-3">

              <div class="col justify-content-center">
                <p class="lead mb-4">Find out more about the Sizane weather station. Terms and Conditions, Contact details and data capturers' info. One stop spot for all you need to know about the weather station. </p>
                <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
                  <button type="button" class="btn btn-primary rounded-pill btn-lg px-4 gap-3">Learn more</button>
                </div>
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
        <h5>About</h5>
        <ul class="list-unstyled text-small">
          <li><a class="link-secondary text-decoration-none" href="SWSS-about.php">Contact and info</a></li>
          <li><a class="link-secondary text-decoration-none" href="SWSS-about.php">Team</a></li>
          <li><a class="link-secondary text-decoration-none" href="SWSS-about.php">Location</a></li>
          <li><a class="link-secondary text-decoration-none" href="SWSS-about.php">Privacy</a></li>
          <li><a class="link-secondary text-decoration-none" href="SWSS-about.php">Terms</a></li>
        </ul>
      </div>
      <div class="col-md-4 offset-md-1 mb-3">
        <form>
          <h5>Subscribe to our newsletter</h5>
          <p>Stay up to date with Your local weather updates, forecast and report delivered in the palm of your hands</p>
          <div class="d-flex flex-column flex-sm-row w-100 gap-2">
            <label for="newsletter1" class="visually-hidden">Email address</label>
            <input id="newsletter1" type="text" class="form-control" placeholder="Email address">
            <button class="btn btn-primary rounded-5" type="button">Subscribe</button>
          </div>
          <hr class="my-4">
          <small class="text-body-secondary">By clicking Suscribe, you agree to the terms of use.</small>
        </form>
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
            data: data.maxTemp,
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
              color: 'orange'
            },
            areaStyle: {
              color: new echarts.graphic.LinearGradient(0, 0, 0, 1, [{
                  offset: 0,
                  color: 'orange'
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
            data: data.windSpeed,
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
    const wkOverviewChart = echarts.init(document.getElementById('wkOverviewChartArea'));


    fetch('api/get_weather.php?startDate=<?= date('Y-m-d', strtotime('-6 days')) ?>&endDate=<?= date('Y-m-d') ?>')
      .then(response => response.json())
      .then(data => {
        // Extract relevant data from the new structure
        const dates = data.date;
        const maxTemps = data.maxTemp;
        const minTemps = data.minTemp;
        const wetBulbs = data.wetBulb;
        const dryBulbs = data.dryBulb;
        const rains = data.rain;
        const windSpeeds = data.windSpeed;

        wkOverviewChart.setOption({
          toolbox: {
            feature: {
              saveAsImage: {},
              magicType: {
                type: ['bar', 'line', 'stack']
              },
              restore: {},
            },
          },
          legend: {
            bottom: 10,
            left: 0,
            color: '#cacada',
            selected: {
              'dry bulb': false,
              'wet bulb': false,
            },
          },
          title: {
            text: 'Last 7 days'
          },
          xAxis: {
            type: 'category',
            data: dates
          }, // Use extracted dates
          tooltip: {
            trigger: 'axis',
            axisPointer: {
              type: 'shadow'
            }
          },
          grid: {},
          yAxis: {
            type: 'value',
            name: '*',
            splitLine: {
              show: false
            }
          },
          series: [{
              data: maxTemps, // Use extracted maxTemps
              type: 'bar',
              smooth: true,
              name: 'max temperature',
              label: {
                show: true,
                position: 'top',
                color: '#cacada',
                fontSize: 12
              },
              lineStyle: {
                color: 'orange'
              },
              areaStyle: {
                color: new echarts.graphic.LinearGradient(0, 0, 0, 1, [{
                    offset: 0,
                    color: 'orange'
                  },
                  {
                    offset: 1,
                    color: 'rgba(0, 0, 0, 0)'
                  }
                ])
              },
              itemStyle: {
                normal: {
                  barBorderRadius: 30,
                  color: 'orange',
                  label: {
                    show: true,
                    position: 'top',
                    color: '#cacada',
                    fontSize: 12
                  },
                }
              },
            },
            {
              data: minTemps, // Use extracted minTemps
              type: 'bar',
              smooth: true,
              name: 'min temperature',
              label: {
                show: false,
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
              },
              itemStyle: {
                normal: {
                  barBorderRadius: 30,
                  color: 'yellow',
                  label: {
                    show: false,
                    position: 'top',
                    color: '#cacada',
                    fontSize: 12
                  },
                }
              },
            },
            //Humidity
            {
              data: wetBulbs, // Use extracted wetBulbs
              type: 'line',
              stack: 'stack',
              stackStategy: 'all',
              smooth: true,
              name: 'dry bulb',
              lineStyle: {
                opacity: 0
              },
              showSymbol: false
            },
            {
              data: dryBulbs, // Use extracted dryBulbs
              type: 'line',
              stack: 'stack',
              stackStategy: 'all',
              areaStyle: {
                color: 'grey'
              },
              smooth: true,
              name: 'wet bulb',
              lineStyle: {
                opacity: 0
              },
              showSymbol: false
            },
            //RAIN
            { // Use extracted rains
              data: rains,
              type: 'line',
              smooth: true,
              lineStyle: {
                opacity: 0
              },
              name: 'rain',
              label: {
                show: false,
                position: 'top',
                color: '#cacada',
                fontSize: 12
              },
              //lineStyle: { color: 'rgb(128, 159, 255)'},
              areaStyle: {
                color: '#4fc3f7'
              }
            },
            //WIND
            { // Use extracted windSpeeds
              data: windSpeeds,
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
                  barBorderRadius: 30,
                  color: '#e0f2f1',
                  shadowBlur: 10,
                  shadowColor: '#000',
                  shadowOffsetX: 0,
                  shadowOffsetY: 0,
                  label: {
                    show: false,
                    position: 'top',
                    color: '#cacada',
                    fontSize: 12
                  },
                }
              },


              showSymbol: true,
              // markPoint: {
              // data: [
              // {type: 'max', name: 'high' },
              //{type: 'min', name: 'low'}]

              // }

            }, //
          ]
        });
      });
  </script>

  <script>
    const mnOverviewChart = echarts.init(document.getElementById('mnOverviewChartArea'));


    fetch('api/get_weather.php?startDate=<?= date('Y-m-d', strtotime('-29 days')) ?>&endDate=<?= date('Y-m-d') ?>')
      .then(response => response.json())
      .then(data => {
        mnOverviewChart.setOption({
          toolbox: {
            feature: {
              saveAsImage: {},
              magicType: {
                type: ['bar', 'line', 'stack']
              },
              restore: {},
            },

          },
          legend: {
            bottom: 10,
            left: 0,
            color: '#cacada',
            selected: {
              'dry bulb': false,
              'wet bulb': false,

            },
          },
          title: {
            text: 'Last 30 days'
          },
          xAxis: {
            type: 'category',
            data: data.date
          },
          tooltip: {
            trigger: 'axis',
            axisPointer: {
              type: 'shadow'
            }
          },
          grid: {

          },

          yAxis: {
            type: 'value',
            name: '*',
            splitLine: {
              show: false
            }
          },

          series: [{
              data: data.maxTemp,
              type: 'bar',
              smooth: true,
              name: 'max temperature',
              label: {
                show: true,
                position: 'top',
                color: '#cacada',
                fontSize: 12
              },
              lineStyle: {
                color: 'orange'
              },
              areaStyle: {
                color: new echarts.graphic.LinearGradient(0, 0, 0, 1, [{
                    offset: 0,
                    color: 'orange'
                  },
                  {
                    offset: 1,
                    color: 'rgba(0, 0, 0, 0)'
                  }
                ])
              },
              itemStyle: {

                normal: {
                  barBorderRadius: 30,
                  color: 'orange',
                  label: {
                    show: false,
                    position: 'top',
                    color: '#cacada',
                    fontSize: 12
                  },
                }
              },
            },
            {
              data: data.minTemp,
              type: 'bar',
              smooth: true,
              name: 'min temperature',
              label: {
                show: false,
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
              },
              itemStyle: {

                normal: {
                  barBorderRadius: 30,
                  color: 'yellow',
                  label: {
                    show: false,
                    position: 'top',
                    color: '#cacada',
                    fontSize: 12
                  },
                }
              },
            },
            //Humidity
            {
              data: data.wetBulb,
              type: 'line',
              stack: 'stack',
              stackStategy: 'all',
              smooth: true,
              name: 'dry bulb',
              lineStyle: {
                opacity: 0
              },
              showSymbol: false
            },
            {
              data: data.dryBulb,
              type: 'line',
              stack: 'stack',
              stackStategy: 'all',
              areaStyle: {
                color: 'grey'
              },
              smooth: true,
              name: 'wet bulb',
              lineStyle: {
                opacity: 0
              },
              showSymbol: false
            },
            //RAIN
            {
              data: data.rain,
              type: 'line',
              smooth: true,
              lineStyle: {
                opacity: 0
              },
              name: 'rain',
              label: {
                show: false,
                position: 'top',
                color: '#cacada',
                fontSize: 12
              },
              //lineStyle: { color: 'rgb(128, 159, 255)'},
              showSymbol: false,
              areaStyle: {
                color: '#4fc3f7',
                // new echarts.graphic.LinearGradient(0, 0, 0, 1, [
                // {offset: 0, color: '#4fc3f7'},
                // {offset: 1, color: '#4fc3f6'}
                //])
              }
            },
            //WIND
            {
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

                },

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
                    show: false,
                    position: 'top',
                    color: '#cacada',
                    fontSize: 12
                  },
                }
              },


              showSymbol: false,
              // markPoint: {
              // data: [
              // {type: 'max', name: 'high' },
              //{type: 'min', name: 'low'}]

              // }

            }, //
          ]
        });
      });
  </script>

  <script>
    const anllOverviewChart = echarts.init(document.getElementById('anllOverviewChartArea'));


    fetch('api/get_weather.php?startDate=<?= date('Y-m-d', strtotime('-364 days')) ?>&endDate=<?= date('Y-m-d') ?>')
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
                  var table = '<table border="1" style="width:100%;text-align:center" class="table bg-light"><tbody><tr class="sticky-top bg-body-secondary shadow-sm">' +
                    '<th class="bottom-0">Day</th>' +
                    '<th>' + '<span class="bi bi-thermometer "> Max</span>' + '</th>' //max
                    +
                    '<th>' + '<span class="bi bi-thermometer "> Min</span>' + '</th>' //min
                    +
                    '<th>' + '<span class="bi bi-droplet-half "> Dry</span>' + '</th>' //dry
                    +
                    '<th>' + '<span class="bi bi-droplet-half "> Wet</span>' + '</th>' //wet
                    +
                    '<th>' + '<span class="bi bi-cloud-rain "> Rain</span>' + '</th>' //rain
                    +
                    '<th>' + '<span class="bi bi-wind "> Wind</span>' + '</th>' //wind


                    +
                    '</tr>';
                  for (var i = 0; i < axisData.length; i++) {
                    table += '<tr>' +
                      '<td>' + axisData[i] + '</td>' +
                      '<td>' + series[0].data[i] + '</td>' +
                      '<td>' + series[1].data[i] + '</td>' +
                      '<td>' + series[2].data[i] + '</td>' +
                      '<td>' + series[3].data[i] + '</td>' +
                      '<td>' + series[4].data[i] + '</td>' +
                      '<td>' + series[5].data[i] + '</td>' +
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
              'dry bulb': false,
              'wet bulb': false,
              'wind speed': false,
              'max temperature': false,
              'min temperature': false,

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


          series: [{
              data: data.maxTemp,
              type: 'bar',
              smooth: false,
              name: 'max temperature',
              showSymbol: false,

              label: {
                show: true,
                position: 'top',
                color: '#cacada',
                fontSize: 12
              },
              lineStyle: {
                color: 'orange',
                width: 1
              },
              areaStyle: {
                color: new echarts.graphic.LinearGradient(0, 0, 0, 1, [{
                    offset: 0,
                    color: 'orange'
                  },
                  {
                    offset: 1,
                    color: 'rgba(0, 0, 0, 0)'
                  }
                ])
              },
              itemStyle: {

                normal: {
                  barBorderRadius: 30,
                  color: 'orange',
                  label: {
                    show: false,
                    position: 'top',
                    color: '#cacada',
                    fontSize: 12
                  },
                }
              },
            },
            {
              data: data.minTemp,
              type: 'bar',
              smooth: false,
              name: 'min temperature',
              showSymbol: false,

              label: {
                show: false,
                position: 'top',
                color: '#cacada',
                fontSize: 12
              },
              lineStyle: {
                color: 'yellow',
                width: 1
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
              },
              itemStyle: {

                normal: {
                  barBorderRadius: 30,
                  color: 'yellow',
                  label: {
                    show: false,
                    position: 'top',
                    color: '#cacada',
                    fontSize: 12
                  },
                }
              },
            },
            //Humidity
            {
              name: 'candle',
              type: 'candlestick',
              data: data.depCandle,
              itemStyle: {
                color: '#4fc3f7', // red for higher dry
                color0: '#4CAF50', // green for lower dry
                borderColor: '#4fc3f7',
                borderColor0: '#4CAF50'
              },
              roundCap: true

            },
            {
              name: 'dep',
              type: 'line',
              data: data.depression,
              smooth: true,
              showSymbol: false,
              lineStyle: {
                color: '#4b657bff',
                width: 0
              },
              areaStyle: {
                color: '#4b657bff',
              }
            },
            //RAIN
            {
              data: data.rain,
              type: 'line',
              smooth: true,
              lineStyle: {
                opacity: 0
              },
              name: 'rain',
              label: {
                show: false,
                position: 'top',
                color: '#cacada',
                fontSize: 12
              },
              //lineStyle: { color: 'rgb(128, 159, 255)'},
              showSymbol: false,
              areaStyle: {
                color: '#4fc3f7',
                // new echarts.graphic.LinearGradient(0, 0, 0, 1, [
                // {offset: 0, color: '#4fc3f7'},
                // {offset: 1, color: '#4fc3f6'}
                //])
              }
            },
            //WIND
            {
              data: data.windSpeed,
              type: 'line',
              smooth: true,
              name: 'wind speed',
              showSymbol: false,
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

                },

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
                    show: false,
                    position: 'top',
                    color: '#cacada',
                    fontSize: 12
                  },
                }
              },


              showSymbol: false,
              // markPoint: {
              // data: [
              // {type: 'max', name: 'high' },
              //{type: 'min', name: 'low'}]

              // }

            }, //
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
      });
  </script>
  <script>
    $(document).ready(function() {
      $('#myCarousel').carousel({
        interval: 3000, // Change slide every 2 seconds
        pause: 'hover' // Pause on mouse hover
      });
    });
  </script>



</body>

</html>