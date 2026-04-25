<?php

//database creation
$dbhost = "localhost";
$dbuser = "root";
$dbpassword = "Rashid@2006";
$dbname = "SWSS";

$conn = new mysqli($dbhost, $dbuser, $dbpassword, $dbname);
global $conn;
//checking connection
if ($conn->connect_error) {
    die("connection failed:" . $conn->connect_error);
}
//LATEST DATA
$latestSql = "SELECT * FROM SWSS_WEATHER_DATA ORDER BY DATE DESC LIMIT 1";
$result_latest = $conn->query($latestSql);
$latestData = $result_latest->fetch_assoc();
$latestavgTemp = round(($latestData['max_temperature'] + $latestData['min_temperature']) / 2);
$latestMinTemp = $latestData['min_temperature'];
$latestMaxTemp = $latestData['max_temperature'];
$latestCloudCover = $latestData['cloud_cover'];
$latestRainfall = $latestData['rainfall'];
$latestpercHumidity = round(($latestData['wet_bulb'] / $latestData['dry_bulb']) * 100);
$latestWindSpeed = $latestData['wind_speed'];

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

function gradeTemp($temp)
{
    if ($temp <= 15) {
        return 'cold';
    } elseif ($temp <= 24) {
        return 'mild';
    } elseif ($temp <= 30) {
        return 'warm';
    } elseif ($temp <= 35) {
        return 'hot';
    }
    return 'very hot';
}
$lastWeekSql = "SELECT * FROM SWSS_WEATHER_DATA ORDER BY DATE DESC LIMIT 7";
$result_lastWeek = $conn->query($lastWeekSql);
$lastWeekData = $result_lastWeek->fetch_assoc();

$allSql = "SELECT COUNT(*) FROM SWSS_WEATHER_DATA";
$result_all = $conn->query($allSql);
$allData = $result_all->fetch_assoc();





$accordionId = 0;

// WEEEKLY HIGHEST TEMP
$tempWkHighestSql =
    "SELECT DATE, MAX_TEMPERATURE 
 FROM SWSS_WEATHER_DATA
 WHERE DATE BETWEEN CURDATE() - INTERVAL 6 DAY AND CURDATE()
 ORDER BY MAX_TEMPERATURE DESC 
 LIMIT 1";
$resultWkTempHighest = $conn->query($tempWkHighestSql);
$tempWkHighestData = $resultWkTempHighest->fetch_assoc();

// WEEKLY HIGHEST RANGE
$tempWkHighestRangeSql =
    "SELECT DATE, (MAX_TEMPERATURE - MIN_TEMPERATURE) AS TEMPRANGE
 FROM SWSS_WEATHER_DATA
 WHERE DATE BETWEEN CURDATE() - INTERVAL 6 DAY AND CURDATE()
 ORDER BY TEMPRANGE DESC 
 LIMIT 1";
$resultWkTempHighestRange = $conn->query($tempWkHighestRangeSql);
$tempWkHighestRangeData = $resultWkTempHighestRange->fetch_assoc();

// MONTHLY HIGHEST RANGE
$tempMnHighestRangeSql =
    "SELECT DATE, (MAX_TEMPERATURE - MIN_TEMPERATURE) AS TEMPRANGE
 FROM SWSS_WEATHER_DATA
 WHERE DATE BETWEEN CURDATE() - INTERVAL 29 DAY AND CURDATE()
 ORDER BY TEMPRANGE DESC 
 LIMIT 1";
$resultMnTempHighestRange = $conn->query($tempMnHighestRangeSql);
$tempMnHighestRangeData = $resultMnTempHighestRange->fetch_assoc();

// WEEKLY LOWEST RANGE
$tempWkLowestRangeSql =
    "SELECT DATE, (MAX_TEMPERATURE - MIN_TEMPERATURE) AS TEMPRANGE
 FROM SWSS_WEATHER_DATA
 WHERE DATE BETWEEN CURDATE() - INTERVAL 6 DAY AND CURDATE()
 ORDER BY TEMPRANGE ASC 
 LIMIT 1";
$resultWkTempLowestRange = $conn->query($tempWkLowestRangeSql);
$tempWkLowestRangeData = $resultWkTempLowestRange->fetch_assoc();

// MONTH LOWEST RANGE
$tempMnLowestRangeSql =
    "SELECT DATE, (MAX_TEMPERATURE - MIN_TEMPERATURE) AS TEMPRANGE
 FROM SWSS_WEATHER_DATA
 WHERE DATE BETWEEN CURDATE() - INTERVAL 29 DAY AND CURDATE()
 ORDER BY TEMPRANGE ASC 
 LIMIT 1";
$resultMnTempLowestRange = $conn->query($tempMnLowestRangeSql);
$tempMnLowestRangeData = $resultMnTempLowestRange->fetch_assoc();

// MONTHLY HIGHEST TEMP
$tempMnHighestSql = "SELECT DATE, MAX_TEMPERATURE 
FROM SWSS_WEATHER_DATA 
WHERE DATE BETWEEN CURDATE() - INTERVAL 29 DAY AND CURDATE()
ORDER BY MAX_TEMPERATURE DESC 
LIMIT 1";
$resultMnTempHighest = $conn->query($tempMnHighestSql);
$tempMnHighestData = $resultMnTempHighest->fetch_assoc();

$tempMnHighestSql = "SELECT DATE, MAX_TEMPERATURE 
FROM SWSS_WEATHER_DATA 
WHERE DATE BETWEEN CURDATE() - INTERVAL 29 DAY AND CURDATE()
ORDER BY MAX_TEMPERATURE DESC 
LIMIT 1";
$resultMnTempHighest = $conn->query($tempMnHighestSql);
$tempMnHighestData = $resultMnTempHighest->fetch_assoc();

$tempWkModalSql =
    "SELECT TEMP, COUNT(*)
FROM (
  SELECT MIN_TEMPERATURE AS TEMP 
  FROM SWSS_WEATHER_DATA
  WHERE DATE BETWEEN CURDATE() - INTERVAL 6 DAY AND CURDATE()
  UNION ALL
  SELECT MAX_TEMPERATURE
  FROM SWSS_WEATHER_DATA
  WHERE DATE BETWEEN CURDATE() - INTERVAL 6 DAY AND CURDATE()
  ) AS  COMBINED_TEMPS
  GROUP BY TEMP
  ORDER BY COUNT(*) DESC
  LIMIT 1";
$resultWkTempModal = $conn->query($tempWkModalSql);
$tempWkModalData = $resultWkTempModal->fetch_assoc();

$tempMnModalSql =
    "SELECT TEMP, COUNT(*)
FROM (
SELECT MIN_TEMPERATURE AS TEMP
FROM SWSS_WEATHER_DATA 
WHERE DATE BETWEEN CURDATE() - INTERVAL 29 DAY AND CURDATE()
UNION ALL
SELECT MAX_TEMPERATURE
FROM SWSS_WEATHER_DATA
WHERE DATE BETWEEN CURDATE() - INTERVAL 29 DAY AND CURDATE())
AS COMBINED_TEMPS
GROUP BY TEMP
ORDER BY COUNT(*) DESC
LIMIT 1";
$resultMnTempModal = $conn->query($tempMnModalSql);
$tempMnModalData = $resultMnTempModal->fetch_assoc();

$tempWkAvgGradeSql =
    "SELECT *,
  CASE
    WHEN MAX_TEMPERATURE <= 15 THEN 'COLD'
    WHEN MAX_TEMPERATURE BETWEEN 16 AND 24 THEN 'MILD'
    WHEN MAX_TEMPERATURE BETWEEN 16 AND 24 THEN 'WARM'
    WHEN MAX_TEMPERATURE BETWEEN 16 AND 24 THEN 'HOT'
    WHEN MAX_TEMPERATURE BETWEEN 16 AND 24 THEN 'VERY HOT'
    AS GRADE
  FROM SWSS_WEATHER_DATA
    ";

$tempWkLowestSql = "SELECT DATE, MIN_TEMPERATURE FROM SWSS_WEATHER_DATA WHERE DATE BETWEEN CURDATE() - INTERVAL 6 DAY AND CURDATE() ORDER BY MIN_TEMPERATURE ASC LIMIT 1";
$resultWkTempLowest = $conn->query($tempWkLowestSql);
$tempWkLowestData = $resultWkTempLowest->fetch_assoc();

$tempMnLowestSql = "SELECT DATE, MIN_TEMPERATURE FROM SWSS_WEATHER_DATA WHERE DATE BETWEEN CURDATE() - INTERVAL 29 DAY AND CURDATE() ORDER BY MIN_TEMPERATURE ASC LIMIT 1";
$resultMnTempLowest = $conn->query($tempMnLowestSql);
$tempMnLowestData = $resultMnTempLowest->fetch_assoc();

$tempWkAvgSql =
    "SELECT AVG(AVGTEMP),
CASE
    WHEN AVGTEMP <= 15 THEN 'cold'
    WHEN AVGTEMP BETWEEN 16 AND 24 THEN 'mild'
    WHEN AVGTEMP BETWEEN 25 AND 30 THEN 'warm'
    WHEN AVGTEMP BETWEEN 31 AND 35 THEN 'hot'
    ELSE 'very hot'
   END AS GRADE
FROM (
SELECT (MAX_TEMPERATURE + MIN_TEMPERATURE) / 2 AS AVGTEMP 
FROM SWSS_WEATHER_DATA 
WHERE DATE BETWEEN CURDATE() - INTERVAL 6 DAY AND CURDATE())
AS AVERAGES;";
$resultWkTempAvg = $conn->query($tempWkAvgSql);
$tempWkAvgData = $resultWkTempAvg->fetch_assoc();

$tempMnAvgSql =
    "SELECT  AVG(AVGTEMP),
CASE
  WHEN AVGTEMP <= 15 THEN 'cold'
    WHEN AVGTEMP BETWEEN 16 AND 24 THEN 'mild'
    WHEN AVGTEMP BETWEEN 25 AND 30 THEN 'warm'
    WHEN AVGTEMP BETWEEN 31 AND 35 THEN 'hot'
    ELSE 'very hot'
   END AS GRADE
FROM (
SELECT AVG(MAX_TEMPERATURE + MIN_TEMPERATURE) / 2 AS AVGTEMP
 FROM SWSS_WEATHER_DATA 
 WHERE DATE BETWEEN CURDATE() - INTERVAL 29 DAY AND CURDATE())
 AS AVERAGES";
$resultMnTempAvg = $conn->query($tempMnAvgSql);
$tempMnAvgData = $resultMnTempAvg->fetch_assoc();

$prevMnSql =
    "SELECT DISTINCT
DATE_FORMAT(DATE, '%Y-%m')
AS MONTHS
FROM SWSS_WEATHER_DATA
WHERE DATE <= CURDATE()
ORDER BY MONTHS DESC";
$prevMnresult = $conn->query($prevMnSql);
$prevMnData = $prevMnresult->fetch_assoc();

//cloud cover image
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

function getMonths($selectedYear)
{
    // Get available months for the latest year to populate the months dropdown initially
    global $conn;
    $latestYear = $availableYears[0] ?? date('Y');
    $monthsSql = $conn->prepare("SELECT DISTINCT MONTH(DATE) AS month_num, DATE_FORMAT(DATE, '%b') AS month_name FROM SWSS_WEATHER_DATA WHERE YEAR(DATE) = ? ORDER BY month_num ASC");
    $monthsSql->bind_param("i", $selectedYear);
    $monthsSql->execute();
    $monthsResult = $monthsSql->get_result();
    return $monthsResult;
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
    <link rel="icon" href="/resources/smlogo.ico">


    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@docsearch/css@3">
    <link rel="stylesheet" href="theme1.css">
    <link href="style/custom.css" rel="stylesheet">

    <script src="js/echarts.min.js"></script>
    <link href="../assets/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../bootstrap-icons/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../aos-master/dist/aos.css">
    <style>
        .gPill {
            background: linear-gradient(to left, #ffcc00, transparent);
            border: none;
        }
    </style>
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

        #hosanaSider {
            position: fixed;
            bottom: 10%;
            right: 0%;
            background-color: #dbdbdb;
            border-radius: 1.5rem 0rem 0rem 1.5rem;
            z-index: 9999999999;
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
        }

        .primary-inactive:hover {
            background-color: #0066ff;
        }
    </style>


</head>

<body>

    <div id="mySidenav" class="sidenav">
        <div class="p-0 h-100">
            <h1><img src="resources/HosanaAIFont.png" width="200px" style="display:inline-block;"><a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a></h1>
            <div class="h-75 rounded-0 my-0 border-secondary" style="background: none;">
                the Chat area

            </div>
        </div>
    </div>
    <div class=" p-1" onclick="openNav()" id="hosanaSider">
     <img src="resources/hosanaAI.png" width="30px">
    </div>


    <script src="../aos-master/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>




    <div id="main" class="">
        <nav class="navbar navbar-expand-md border-bottom mx-2 py-1 bg-body-tertiary rounded-5 shadow-sm"
            data-bs-theme="">
            <div class="container rounded-5">
                <div class="w-25">
                    <img src="resources/schoolMet6.png" width="175px">
                </div>
                <a class="navbar-brand d-md-none" href="#">


                </a>
                <svg xmlns="http://www.w3.org/2000/svg" class="d-none">
                    <symbol id="check2" viewBox="0 0 16 16">
                        <path
                            d="M13.854 3.646a.5.5 0 0 1 0 .708l-7 7a.5.5 0 0 1-.708 0l-3.5-3.5a.5.5 0 1 1 .708-.708L6.5 10.293l6.646-6.647a.5.5 0 0 1 .708 0z" />
                    </symbol>
                    <symbol id="circle-half" viewBox="0 0 16 16">
                        <path d="M8 15A7 7 0 1 0 8 1v14zm0 1A8 8 0 1 1 8 0a8 8 0 0 1 0 16z" />
                    </symbol>
                    <symbol id="moon-stars-fill" viewBox="0 0 16 16">
                        <path
                            d="M6 .278a.768.768 0 0 1 .08.858 7.208 7.208 0 0 0-.878 3.46c0 4.021 3.278 7.277 7.318 7.277.527 0 1.04-.055 1.533-.16a.787.787 0 0 1 .81.316.733.733 0 0 1-.031.893A8.349 8.349 0 0 1 8.344 16C3.734 16 0 12.286 0 7.71 0 4.266 2.114 1.312 5.124.06A.752.752 0 0 1 6 .278z" />
                        <path
                            d="M10.794 3.148a.217.217 0 0 1 .412 0l.387 1.162c.173.518.579.924 1.097 1.097l1.162.387a.217.217 0 0 1 0 .412l-1.162.387a1.734 1.734 0 0 0-1.097 1.097l-.387 1.162a.217.217 0 0 1-.412 0l-.387-1.162A1.734 1.734 0 0 0 9.31 6.593l-1.162-.387a.217.217 0 0 1 0-.412l1.162-.387a1.734 1.734 0 0 0 1.097-1.097l.387-1.162zM13.863.099a.145.145 0 0 1 .274 0l.258.774c.115.346.386.617.732.732l.774.258a.145.145 0 0 1 0 .274l-.774.258a1.156 1.156 0 0 0-.732.732l-.258.774a.145.145 0 0 1-.274 0l-.258-.774a1.156 1.156 0 0 0-.732-.732l-.774-.258a.145.145 0 0 1 0-.274l.774-.258c.346-.115.617-.386.732-.732L13.863.1z" />
                    </symbol>
                    <symbol id="sun-fill" viewBox="0 0 16 16">
                        <path
                            d="M8 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM8 0a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 0zm0 13a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 13zm8-5a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2a.5.5 0 0 1 .5.5zM3 8a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2A.5.5 0 0 1 3 8zm10.657-5.657a.5.5 0 0 1 0 .707l-1.414 1.415a.5.5 0 1 1-.707-.708l1.414-1.414a.5.5 0 0 1 .707 0zm-9.193 9.193a.5.5 0 0 1 0 .707L3.05 13.657a.5.5 0 0 1-.707-.707l1.414-1.414a.5.5 0 0 1 .707 0zm9.193 2.121a.5.5 0 0 1-.707 0l-1.414-1.414a.5.5 0 0 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .707zM4.464 4.465a.5.5 0 0 1-.707 0L2.343 3.05a.5.5 0 1 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .708z" />
                    </symbol>
                </svg>

                <div class="dropdown end-0 bd-mode-toggle">
                    <button class="btn btn-bd-primary py-2 dropdown-toggle d-flex align-items-center" id="bd-theme"
                        type="button" aria-expanded="false" data-bs-toggle="dropdown" aria-label="Toggle theme (auto)">
                        <svg class="bi my-1 theme-icon-active" width="1em" height="1em">
                            <use href="#circle-half"></use>
                        </svg>
                        <span class="visually-hidden" id="bd-theme-text">Toggle theme</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="bd-theme-text">
                        <li>
                            <button type="button" class="dropdown-item d-flex align-items-center"
                                data-bs-theme-value="light" aria-pressed="false">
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
                            <button type="button" class="dropdown-item d-flex align-items-center" data-bs-theme-value="dark"
                                aria-pressed="false">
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
                            <button type="button" class="dropdown-item d-flex align-items-center active"
                                data-bs-theme-value="auto" aria-pressed="true">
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

                <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvas"
                    aria-controls="offcanvas" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon" style="float: right;"></span>
                </button>
                <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvas" aria-labelledby="offcanvasLabel">
                    <div class="offcanvas-header">
                        <h5 class="offcanvas-title" id="offcanvasLabel"><img src="resources/schoolMet6.png" width="150px">
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                        <div class="fixed-bottom text-center px-3"><small>Powered by <a href="#">Oleminwe LLC</a></small>
                        </div>
                    </div>
                    <div class="offcanvas-body">

                        <ul class="navbar-nav flex-grow-1 justify-content-between px-4 rounded-5">




                            <li class="nav-item"><a class="nav-link temp-active rounded-pill"
                                    href="SWSS-overview.php">RECORDS</a></li>
                            <li class="nav-item"><a class="nav-link rounded-5 shadow-sm" href="SWSS-forecast.php"
                                    style="height: 100%;">FORECAST</a></li>
                            <li class="nav-item"><a class="nav-link rounded-5 shadow-sm" href="SWSS-stations.php"
                                    style="height: 100%;">STATIONS</a></li>
                            <li class="nav-item"><a class="nav-link rounded-pill humidity-inactive"
                                    href="SWSS-learn&play.php"><span class=""> LEARN & PLAY</span> </a></li>
                            <li class="nav-item"><a class="nav-link rounded-pill wind-inactive"
                                    href="SWSS-about.php">ABOUT</a></li>
                            <li class="nav-item"><a class="nav-link rounded-5 shadow-sm"
                                    style="height: 100%;" onclick="openNav()">HOSANA AI</a></li>


                        </ul>

                    </div>
                </div>
            </div>
        </nav>

        <div class="sticky-top py-1 border-bottom" style="backdrop-filter: blur(5px);">
            <div class="nav-scroller py-1">
                <nav class="nav d-flex justify-content-between d-grid gap-2 d-sm-flex justify-content-sm-center">
                    <a class=" text-muted" href="SWSS-overview.php"><button
                            class="btn btn-outline-secondary rounded-4">Overview</button></a>
                    <a class=" " href="#"><button class="btn temp-active rounded-4">Temperature</button></a>
                    <a class=" text-muted" href="SWSS-humidity.php"><button
                            class="btn btn-outline-secondary rounded-4 humidity-inactive">Humidity</button></a>
                    <a class=" text-muted" href="SWSS-wind.php"><button
                            class="btn btn-outline-secondary rounded-4 wind-inactive">Wind</button></a>
                    <a class=" text-muted" href="SWSS-rainfall.php"><button
                            class="btn btn-outline-secondary rounded-4 rainfall-inactive">Rainfall</button></a>
                    <a class=" text-muted" href="#"><button class="btn btn-outline-secondary rounded-4">Sky</button></a>
                </nav>
            </div>

        </div>
        <style>
            /* The side navigation menu */
            .sidenav {
                height: 100%;
                /* 100% Full-height */
                width: 0;
                /* 0 width - change this with JavaScript */
                position: fixed;
                /* Stay in place */
                z-index: 9999999;
                /* Stay on top */
                top: 0;
                /* Stay at the top */
                right: 0px;
                backdrop-filter: blur(225px);
                border-left: #818181 1px solid;
                /* Black*/
                overflow-x: hidden;
                /* Disable horizontal scroll */
                padding-top: 3px;
                /* Place content 60px from the top */
                transition: 0.5s;
                /* 0.5 second transition effect to slide in the sidenav */
            }

            /* The navigation menu links */
            .sidenav a {
                padding: 8px 8px 8px 32px;
                text-decoration: none;
                font-size: 25px;
                color: #818181;
                display: block;
                transition: 0.3s;
            }

            /* When you mouse over the navigation links, change their color */
            .sidenav a:hover {
                color: #f1f1f1;
            }

            /* Position and style the close button (top right corner) */
            .sidenav .closebtn {
                position: absolute;
                top: 0;
                right: 5px;
                font-size: 36px;
                margin-left: 0px;
                margin-top: 3px
            }


            /* On smaller screens, where height is less than 450px, change the style of the sidenav (less padding and a smaller font size) */
            @media screen and (max-height: 450px) {
                .sidenav {
                    padding-top: 15px;
                }

                .sidenav a {
                    font-size: 18px;
                }
            }
        </style>

        <!-- Use any element to open the sidenav -->


        <!-- Add all page content inside this div if you want the side nav to push page content to the right (not used if you only want the sidenav to sit on top of the page -->


        <main class="container-fluid col-xxl-10 rounded-5 px-1 py-2 my-2" style="max-width: 1920px;">

            <script>
                /* Set the width of the side navigation to 250px and the left margin of the page content to 250px */
                function openNav() {
                    document.getElementById("mySidenav").style.width = "350px";
                   // document.getElementById("main").style.marginRight = "350px";
                   document.getElementById("hosanaSider").style.display = "none";

                   // document.getElementById("main").style.setProperty('width', '300px');

                    anllOverviewChart.resize();
                    //document.getElementById("main").classList.add('col-lg-8');
                }

                /* Set the width of the side navigation to 0 and the left margin of the page content to 0 */
                function closeNav() {
                    document.getElementById("mySidenav").style.width = "0px";
                    document.getElementById("hosanaSider").style.display = "block";

                   // document.getElementById("mySidenav").style.width = "0px";


                }
            </script>

            <style>
                .Bg {
                    position: relative;
                    background: url('illustrations/sceneSunny.jpeg');

                    background-position: bottom;
                    overflow-x: hidden;

                }

                .Bg-darken {
                    position: absolute;
                    top: 0;
                    left: 0;
                    right: 0;
                    bottom: 0;
                    background-color: rgba(252, 248, 248, 0.9);
                    z-index: 1;
                    overflow-x: auto;
                }

                .content {
                    position: relative;
                    z-index: 2;
                    color: black;
                    overflow-x: hidden;
                }
            </style>
            <div class="Bg rounded-5 my-3 mx-2">
                <div class="Bg-darken"></div>
                <div class="px-4 py-2 text-center content">
                    <h1><span class="bi bi-thermometer "></span></h1>
                    <h1 class="display-5 fw-bold ">Temperature Analysis</h1>
                    <div class="col-lg-6 mx-auto">
                        <p class="lead mb-4">Detailed analysis of the past temp patterns</p>

                    </div>
                </div>
            </div>

            <div class="" id="weeklyAnalysis">
                <div class="container-fluid">
                    <div class="card border-0">



                        <div class="card bg-body-tertiary px-0 rounded-5 my-3 mx-0">
                            <div class="row">
                                <div class="col-lg-4 col-sm-5 m-0 my-0 order-lg-last order-sm-last">
                                    <div class="row row-cols-1 fadeTempBackground gradient-fade mx-0 h-100" id="temp">
                                        <div class="col col-lg-12">

                                        </div>


                                        <div class="col col-lg-12 mt-2 mb-3">

                                            <div class="alert alert-warning rounded-5 px-3 py-3 top-0 bg-body-tertiary h-100">


                                                <h1>Today <span class="lead fs-6">30 Jan 2025</span></h1>
                                                <div class="row">
                                                    <div class="col-6 col-lg-6 col-sm-6">
                                                        <h1 class="display-2 fw-light"><span><?= $latestavgTemp ?>°</span></h1>
                                                        <h3><?= $latestMaxTemp ?>° <span
                                                                class="text-secondary"><?= $latestMinTemp ?>°</span></h3>
                                                    </div>
                                                    <div class="col-2 col-lg-4 my-0">
                                                        <div class="">
                                                            <img src="<?= CloudCoverImg($latestCloudCover, $latestRainfall) ?>"
                                                                width="100px">
                                                        </div>
                                                    </div>
                                                </div>
                                                <span class="bi bi-info-circle fw-bold text-secondary"> Today's
                                                    summary</span><br>
                                                It's a <?= strtolower(gradeTemp($latestavgTemp)) ?> day! Expect temperatures
                                                to rise as the day progresses.
                                                Currently, it feels like
                                                <?= feelsLike($latestavgTemp, $latestpercHumidity, $latestWindSpeed) ?>&deg;C.
                                                Today is about
                                                <?= abs($latestavgTemp - round($tempMnAvgData['AVG(AVGTEMP)'])) ?>&deg;C
                                                <?= ($latestavgTemp > round($tempMnAvgData['AVG(AVGTEMP)'])) ? 'warmer' : 'cooler' ?>
                                                than the monthly average.
                                            </div>
                                        </div>
                                    </div>

                                </div>
                                <div class="col-lg-8 col-sm-7 mt-0">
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
                                                    <div id="tempChartArea" style="min-height: 270px;" class="h-100 my-2"></div>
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
                                                                $stats = mysqli_fetch_assoc(mysqli_query(
                                                                    $conn,
                                                                    "SELECT MAX_TEMPERATURE, MIN_TEMPERATURE, CLOUD_COVER, RAINFALL FROM SWSS_WEATHER_DATA WHERE DATE = '$date' LIMIT 10"
                                                                ));
                                                                $max = $stats['MAX_TEMPERATURE'];
                                                                $min = $stats['MIN_TEMPERATURE'];
                                                                $avgTemp = ($max + $min) / 2;
                                                                $cloudCover = $stats['CLOUD_COVER'];
                                                                $rain = $stats['RAINFALL'];
                                                                $chartId = "echart_$index";






                                                            ?>
                                                                <style>
                                                                    .dayCard:hover {}
                                                                </style>
                                                                <div class="card shadow-sm border-warning rounded-5 my-2" style="min-width: 100px; min-height: 240px;">
                                                                    <div class="row row-cols-1 row-cols-lg-1 justify-content-between mx-0 my-2">
                                                                        <div class="col">
                                                                            <div class="">
                                                                                <h6 class="text-secondary text-center"><?= ago($date, 'd M') ?></h6>
                                                                                <p class="mx-0"><span
                                                                                        class="bi bi-thermometer text-warning"><?= '' . $max ?>°</span><span
                                                                                        class="bi bi-thermometer text-secondary"><?= '' . $min ?>°</span>
                                                                                </p>
                                                                                <p class="lead text-center"><?= $avgTemp . '°C' ?></p>
                                                                                <p class="text-center"><?= (gradeTemp($avgTemp)) ?></p>

                                                                            </div>
                                                                        </div>
                                                                        <div class="col" style="text-align: center;">
                                                                            <div class="px-0"><img src="<?= CloudCoverImg($cloudCover, $rain) ?>"
                                                                                    width="64px">
                                                                            </div>


                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            <?php
                                                                $chartData[] = [
                                                                    'id' => $chartId,
                                                                    'min' => $min,
                                                                    'max' => $max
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
                    </div>
                </div>



            </div>



            <div class="b-example-divider"></div>



            <div class="" id="AnnualAnalysis">
                <div class="container-fluid">

                    <div class="card rounded-5 bg-body-tertiary px-0 mx-0">
                        <div class="my-2 w-100">
                            <div class="row bg-body-tertiary rounded-5 py-2 mx-0 my-0" id="anllOV">
                                <div class="col col-12 col-sm-6 col-lg-6 col-xl-6">
                                    <span class="fs-4 fw-bolder">All Records</span>
                                </div>
                                <div class="col col-12 col-lg-6 text-center col-lg-6">
                                    <div class="dropdown mx-1" style="float: inline-end;">
                                        <select class="btn btn-warning rounded-pill fw-bold" id="yearSelector">
                                            <?php foreach ($availableYears as $year): ?>
                                                <option value="<?= $year ?>" <?= ($year == date("Y")) ? 'selected' : '' ?>>
                                                    <?= $year ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="dropdown mx-1" style="float: inline-end;">
                                        <select class="btn btn-warning rounded-pill fw-bold" id="monthSelector">
                                            <option value="all" selected>All Months</option>
                                            <?php $months = getMonths($year) ?>
                                            <?php while ($month = $months->fetch_assoc()): ?>
                                                <option value="<?= $month['month_num'] ?>"
                                                    <?= ($month['month_num'] == date("n")) ? 'selected' : '' ?>>
                                                    <?= $month['month_name'] ?>
                                                </option>
                                            <?php endwhile; ?>
                                        </select>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <?= $year ?>
                        <div style="height: 400px;" id="anllOverviewChartArea" class="w-100">
                            
                        </div>
                        <div class="row row-cols-1 row-cols-lg-2 justify-content-center mx-0 my-2">
                        <div class="col" id="monthStat">
                            <div class="card m-2 p-2 rounded-5" style="height:fit-content;">
                                <table class="table rounded-5 ">
                                    <thead class="rounded-5">
                                        <tr class="rounded-5">
                                            <th scope="col"><span class="bg-body-tertiary border rounded-5 py-2 my-3 w-100"><span class="temp-active rounded-5 py-2 px-3 my-2 w-100">This month </span><span class="lead px-3">(Avg: 30°C)</span></span></th>
                                            <th scope="col">Date</th>
                                            <th scope="col">Value</hd>
                                        </tr>

                                    </thead>
                                    <tbody>
                                        <tr>
                                            <th scope="row">Hottest day</th>
                                            <td scope="row" id="mnHighestTempDate">24 Jan</td>
                                            <td scope="row" class="text-warning" id="mnHighestTempVal">N/A°C</td>
                                        </tr>
                                        <tr>
                                            <th scope="row">Coldest day</th>
                                            <td scope="row" id="mnLowestTempDate">24 Jan</td>
                                            <td scope="row" class="text-primary" id="mnLowestTempVal">N/A°C</td>
                                        </tr>
                                        <tr>
                                            <th scope="row">Widest range</th>
                                            <td scope="row" id="mnWidestRangeDate">24 Jan</td>
                                            <td scope="row" id="mnWidestRangeVal">N/A°C</td>
                                        </tr>
                                        <tr>
                                            <th scope="row">Narrowest range</th>
                                            <td scope="row" id="mnNarrowestRangeDate">24 Jan</td>
                                            <td scope="row" id="mnNarrowestRangeVal">N/A°C</td>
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
                                            <th scope="col" id="year">This year (2025)</th>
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
                                                    <div class="col" id="yrHighestTempDate">
                                                        24 Jan
                                                    </div>
                                                    <div class="col text-warning" id="yrHighestTempVal">
                                                        °C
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
                                                    <div class="col" id="yrLowestTempDate">
                                                        24 Jan
                                                    </div>
                                                    <div class="col text-primary" id="yrLowestTempVal"> 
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
                                                    <div class="col" id="yrWidestRangeDate">
                                                        24 Jan
                                                    </div>
                                                    <div class="col" id="yrWidestRangeVal">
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
                                                    <div class="col" id="yrNarrowestRangeDate">
                                                        24 Jan
                                                    </div>
                                                    <div class="col" id="yrNarrowestRangeVal">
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
                        <li><a class="link-secondary text-decoration-none" href="SWSS-temperature.php">Temperature
                                Analysis</a></li>
                        <li><a class="link-secondary text-decoration-none" href="SWSS-rainfall.php">Rainfall Analysis</a>
                        </li>
                        <li><a class="link-secondary text-decoration-none" href="SWSS-wind.php">Wind Analysis</a></li>
                        <li><a class="link-secondary text-decoration-none" href="SWSS-humidity.php">Humidity Analysis</a>
                        </li>
                        <li><a class="link-secondary text-decoration-none" href="SWSS-about.php">About</a></li>
                    </ul>
                </div>
                <div class="col-6 col-md">
                    <h5>Useful links</h5>
                    <ul class="list-unstyled text-small">
                        <li><a class="link-secondary text-decoration-none" href="#">Sizane High School Website</a></li>
                        <li><a class="link-secondary text-decoration-none" href="SWSS-admin-login.php">SWSS Admin Login</a>
                        </li>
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
    </div>
    <script src="../assets/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const tempChart = echarts.init(document.getElementById('tempChartArea'));
        fetch('getData.php')
            .then(response => response.json())
            .then(data => {
                tempChart.setOption({
                    toolbox: {
                        feature: {
                            saveAsImage: {},
                            magicType: {
                                type: ['bar', 'line', 'stack']
                            }
                        }
                    },
                    legend: {
                        bottom: 10,
                        left: 0
                    },
                    title: {
                        text: 'Last 7 days'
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
                        name: '°C',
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
                                    borderRadius: [50, 50, 0, 0],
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
                            data: data.minTemp,
                            type: 'bar',
                            smooth: true,
                            name: 'min temperature',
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
                            },
                            itemStyle: {

                                normal: {
                                    borderRadius: [50, 50, 0, 0],
                                    color: 'yellow',
                                    label: {
                                        show: true,
                                        position: 'top',
                                        color: '#cacada',
                                        fontSize: 12
                                    },
                                }
                            },
                        }
                    ]
                });
            });
        document.querySelectorAll('button[data-bs-toggle="tab"]').forEach(tab => {
            tab.addEventListener('shown.bs.tab', () => {
                tempChart.resize();

            })
        })
    </script>
    <script>
        const tempMonthChart = echarts.init(document.getElementById("tempMonthlyChartArea"));
        fetch('getMonthlyData.php')
            .then(res => res.json())
            .then(data => {
                tempMonthChart.setOption({
                    title: {
                        text: 'Monthly temperature'
                    },
                    tooltip: {
                        trigger: 'axis',
                        axisPointer: {
                            type: 'shadow'
                        }
                    },
                    toolbox: {
                        feature: {
                            saveAsImage: {},
                            magicType: {
                                type: ['bar', 'line', 'stack']
                            }
                        }
                    },
                    legend: {
                        bottom: 10,
                        left: 0
                    },
                    xAxis: {
                        type: 'category',
                        data: data.date
                    },
                    yAxis: {
                        type: 'value',
                        name: 'Degrees',
                        splitLine: {
                            show: false
                        },
                        splitArea: {
                            show: false
                        }
                    },
                    series: [{
                            data: data.maxTemp,
                            type: 'bar',
                            smooth: true,
                            name: 'max temperature',
                            lineStyle: {
                                color: 'orange'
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
                            markPoint: {
                                data: [{
                                    type: 'max',
                                    name: 'high'
                                }, ]

                            },
                            markLine: {
                                data: [{
                                    yAxis: 30,
                                    name: 'Heat discomfort'
                                }],
                                lineStyle: {
                                    color: 'gray',
                                    type: 'dashed',
                                    width: 1
                                },
                                label: {
                                    show: true,
                                    formatter: 'heat discomfort: 30°C',
                                    color: '#cacada'
                                }
                            },
                        },
                        {
                            data: data.minTemp,
                            type: 'bar',
                            smooth: true,
                            name: 'min temperature',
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
                            markPoint: {
                                data: [

                                    {
                                        type: 'min',
                                        name: 'low'
                                    }
                                ]

                            }
                        },


                    ]
                });
            });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const chartData = <?= json_encode($chartData) ?>;
            chartData.forEach(item => {
                const chartDom = document.getElementById(item.id);
                const mChart = echarts.init(chartDom);
                const minn = new Number(item.min);
                const maxx = new Number(item.max);
                const avgTemp = ((maxx + minn) / 2).toFixed();
                const option = {
                    tooltip: {
                        trigger: 'item',
                        formatter: '{b}:{c}°C ({d}%)'
                    },
                    graphic: {
                        type: 'text',
                        left: 'center',
                        top: 'center',
                        style: {
                            text: avgTemp + '°C',
                            fontSize: 20,
                            fontWeight: 'bold',
                            fill: '#ced4da'
                        },
                        tooltip: {
                            trigger: 'item',
                            formatter: 'AvgTemp'
                        },
                    },
                    series: [{
                        type: 'pie',
                        //roseType: 'radius',
                        animationType: 'expand',
                        animationDuration: '2000',
                        itemStyle: {
                            borderRadius: 5
                        },
                        selectedMode: 'single',
                        selectedOffset: 10,
                        hoverOffset: 30,
                        clockwise: true,
                        radius: ['80%', '90%'],
                        avoidLabelOverlap: false,
                        label: {
                            show: false,
                            textStyle: {
                                color: '#6c757d',
                                fontSize: 14
                            }
                        },
                        labelLine: {
                            show: false
                        },

                        data: [{
                                value: item.min,
                                name: 'min',
                                itemStyle: {
                                    color: 'grey'
                                },
                                emphasis: {
                                    itemStyle: {
                                        shadowBlur: 10,
                                        shadowColor: 'rgba(255,0,0.6)',
                                        shadowOffsetX: 0,
                                        shadowOffsetY: 0
                                    }
                                }
                            },
                            {
                                value: item.max,
                                name: 'max',
                                selected: true,
                                itemStyle: {
                                    color: 'orange'
                                },
                                emphasis: {
                                    itemStyle: {
                                        shadowBlur: 10,
                                        shadowColor: 'rgba(173,181,0.6)',
                                        shadowOffsetX: 0,
                                        shadowOffsetY: 0
                                    }
                                }
                            }
                        ]
                    }]
                };
                mChart.setOption(option);
            });
        });
    </script>
    <script>
        let proValue = 65;
        var proChart = echarts.init(document.getElementById("proChartArea"));
        var optiony = {
            series: [{
                    type: 'gauge',
                    min: 0,
                    max: 100,
                    progress: {
                        show: false,
                        roundCap: true
                    },
                    axisLine: {
                        lineStyle: {
                            width: 10,
                            color: [
                                [1, new echarts.graphic.LinearGradient(0, 0, 0, 1, [{
                                        offset: 0,
                                        color: 'gray'
                                    },
                                    {
                                        offset: 1,
                                        color: 'rgba(0,0,0,0)'
                                    }
                                ])]
                            ],
                            roundCap: true
                        }
                    },
                    pointer: {
                        show: false
                    },
                    axisTick: {
                        show: false
                    },
                    splitLine: {
                        show: false
                    },
                    axisLabel: {
                        show: false
                    },
                    title: {
                        show: false
                    },
                    detail: {
                        show: false
                    },
                    data: [{
                        value: 100
                    }]
                },
                {
                    type: 'gauge',
                    min: 0,
                    max: 100,
                    progress: {
                        show: false,
                        roundCap: true
                    },
                    axisLine: {
                        lineStyle: {
                            width: 10,
                            color: [
                                [proValue / 100, new echarts.graphic.LinearGradient(0, 0, 0, 1, [{
                                        offset: 0,
                                        color: 'orange'
                                    },
                                    {
                                        offset: 1,
                                        color: 'rgba(0,0,0,0)'
                                    }
                                ])]
                            ],
                            roundCap: true
                        }
                    },
                    pointer: {
                        show: false
                    },
                    axisTick: {
                        show: false
                    },
                    splitLine: {
                        show: false
                    },
                    axisLabel: {
                        show: false
                    },
                    title: {
                        show: false
                    },
                    detail: {
                        valueAnimation: true,
                        fontSize: 20,
                        offsetCenter: [0, '0%'],
                        formatter: '{value}%',
                        color: 'orange'
                    },
                    data: [{
                        value: proValue
                    }]
                }
            ]
        };
        proChart.setOption(optiony);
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
                    document.getElementById('monthStat').style = "display: none";
                } else {
                    startDate = `${year}-${String(month).padStart(2, '0')}-01`;
                    const lastDay = new Date(year, month, 0).getDate();
                    endDate = `${year}-${String(month).padStart(2, '0')}-${String(lastDay).padStart(2, '0')}`;
                    document.getElementById('monthStat').style = "display: block;";

                }

                // Show loading animation
                anllOverviewChart.showLoading();

                fetch(`api/get_weather.php?startDate=${startDate}&endDate=${endDate}`)
                    .then(response => response.json())
                    .then(data => {
                        const maxTempMA = calculateMovingAverage(data.maxTemp, 30);
                        const minTempMA = calculateMovingAverage(data.minTemp, 30);

                        const mnHDates = data.highestTemp[0][0].dates.split(",");
                        const mnLDates = data.lowestTemp[0][0].dates.split(",");
                        const mnWRDates = data.highestTempRange[0][0].dates.split(",");
                        const mnNRDates = data.lowestTempRange[0][0].dates.split(",");

                        const yrHDates = data.highestTemp[1][0].dates.split(",");
                        const yrLDates = data.lowestTemp[1][0].dates.split(",");
                        const yrWRDates = data.highestTempRange[1][0].dates.split(",");
                        const yrNRDates = data.lowestTempRange[1][0].dates.split(",");


                        function getDate(datesList) {
                            const dateStr = datesList[0].trim().replace(' ', 'T');
                            const dateObj = new Date(dateStr);
                            const options = {
                                day: 'numeric',
                                month: 'short'
                            };
                            return dateObj.toLocaleDateString('en-GB', options);
                        }

                        document.getElementById('mnHighestTempDate').textContent = getDate(mnHDates);
                        document.getElementById('mnLowestTempDate').textContent = getDate(mnLDates);
                        document.getElementById('mnWidestRangeDate').textContent = getDate(mnWRDates);
                        document.getElementById('mnNarrowestRangeDate').textContent = getDate(mnNRDates);

                        document.getElementById('yrHighestTempDate').textContent = getDate(yrHDates);
                        document.getElementById('yrLowestTempDate').textContent = getDate(yrLDates);
                        document.getElementById('yrWidestRangeDate').textContent = getDate(yrWRDates);
                        document.getElementById('yrNarrowestRangeDate').textContent = getDate(yrNRDates);

                        document.getElementById('mnHighestTempVal').textContent = data.highestTemp[0][0].value + '°C';
                        document.getElementById('mnLowestTempVal').textContent = data.lowestTemp[0][0].value + '°C';
                        document.getElementById('mnWidestRangeVal').textContent = data.highestTempRange[0][0].value + '°C';
                        document.getElementById('mnNarrowestRangeVal').textContent = data.lowestTempRange[0][0].value + '°C';

                        document.getElementById('yrHighestTempVal').textContent = data.highestTemp[1][0].value + '°C';
                        document.getElementById('yrLowestTempVal').textContent = data.lowestTemp[1][0].value + '°C';
                        document.getElementById('yrWidestRangeVal').textContent = data.highestTempRange[1][0].value + '°C';
                        document.getElementById('yrNarrowestRangeVal').textContent = data.lowestTempRange[1][0].value + '°C';

                        document.getElementById('year').textContent = data.yrStartDate;

                        anllOverviewChart.hideLoading();
                        anllOverviewChart.setOption({
                            xAxis: {
                                data: data.date
                            },
                            series: [{
                                    name: 'Max Temperature',
                                    data: data.maxTemp
                                }, {
                                    name: 'Min Temperature',
                                    data: data.minTemp

                                }, {
                                    name: 'Max Temp Avg',
                                    type: 'line',
                                    data: maxTempMA,
                                    smooth: true,
                                    showSymbol: false,
                                    lineStyle: {
                                        width: 1,
                                        color: '#d9534f',
                                        type: 'dashed'
                                    }

                                },
                                {
                                    name: 'Min Temp Avg',
                                    type: 'line',
                                    data: minTempMA,
                                    smooth: true,
                                    showSymbol: false,
                                    lineStyle: {
                                        width: 1,
                                        color: 'blue',
                                        type: 'dashed'
                                    }

                                }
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

            // Initial chart setup
            function initializeChart() {
                const dates = [];

                anllOverviewChart.setOption({
                    toolbox: {
                        feature: {
                            dataView: {
                                show: true,
                                optionToContent: function(opt) {
                                    var axisData = opt.xAxis[0].data;
                                    var series = opt.series;
                                    var table =
                                        '<table border="1" style="width:100%;text-align:center" class="table bg-light"><tbody><tr>' +
                                        '<th>Day</th>' +
                                        '<th>' + series[0].name + '</th>' +
                                        '<th>' + series[1].name + '</th>'

                                        +
                                        '</tr>';
                                    for (var i = 0; i < axisData.length; i++) {
                                        table += '<tr>' +
                                            '<td>' + axisData[i] + '</td>' +
                                            '<td>' + series[0].data[i] + '</td>' +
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
                        selected: {

                            'Max Temperature': true,
                            'Min Temperature': true,

                        },
                    },
                    title: {
                        text: ''
                    },
                    xAxis: {
                        type: 'category',

                        data: dates,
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
                            name: 'max temperature',
                            showSymbol: false,
                            markPoint: {
                                data: [{
                                    type: 'max',
                                    name: 'high'
                                }, ]

                            },


                            label: {
                                show: false,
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
                                    barBorderRadius: 50,
                                    color: 'orange',
                                    label: {
                                        show: false,
                                        position: 'top',
                                        color: '#cacada',
                                        fontSize: 12
                                    },
                                    borderRadius: [50, 50, 0, 0],
                                    color: 'orange',
                                    label: {
                                        show: false,
                                    }
                                },
                            }
                        },
                        {
                            data: [],
                            type: 'line', // Initially empty
                            smooth: false,
                            name: 'min temperature',
                            showSymbol: false,
                            markPoint: {
                                data: [

                                    {
                                        type: 'min',
                                        name: 'low'
                                    }
                                ]

                            },


                            label: {
                                show: true,
                                position: 'top',
                                color: 'blue',
                                fontSize: 12
                            },
                            lineStyle: {
                                color: 'blue',
                                width: 1
                            },
                            areaStyle: {
                                color: new echarts.graphic.LinearGradient(0, 0, 0, 1, [{
                                        offset: 0,
                                        color: 'blue'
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
                                    color: 'blue',
                                    label: {
                                        show: false,
                                        position: 'top',
                                        color: '#cacada',
                                        fontSize: 12
                                    },
                                    borderRadius: [30, 30, 0, 0],
                                    color: 'blue',
                                    label: {
                                        show: false,
                                    }
                                },
                            }
                        },
                        {
                            name: 'Max Temp (30-day MA)',
                            type: 'line',
                            data: [],
                            smooth: true,
                            showSymbol: false,
                            lineStyle: {
                                width: 2,
                                color: '#d9534f'
                            }
                        },
                        {
                            name: 'Min Temp Avg',
                            type: 'line',
                            data: [],
                            smooth: true,
                            showSymbol: false,
                            lineStyle: {
                                width: 1,
                                color: 'blue',
                                type: 'dashed'
                            }

                        }


                        //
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
                        },

                    ]
                });
                // Initial data load
                updateChart();
            }

            // Event Listeners
            yearSelector.addEventListener('change', updateChart);
            monthSelector.addEventListener('change', updateChart);
            window.addEventListener('resize', () => anllOverviewChart.resize());

            initializeChart();
        });
    </script>

</body>

</html>