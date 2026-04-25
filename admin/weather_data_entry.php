<!doctype html>
<html lang="en" data-bs-theme="dark">

<head>
    <script src="../../assets/js/color-modes.js"></script>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="Rashidjonphiri">
    <meta name="generator" content="Hugo 0.122.0">
    <title>SWSS-Home</title>

    <link rel="canonical" href="https://getbootstrap.com/docs/5.3/examples/product/">



    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@docsearch/css@3">
    <link rel="stylesheet" href="../style/custom.css">

    <script src="../js/echarts.min.js"></script>
    <link href="../style/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="../../bootstrap-icons/font/bootstrap-icons.min.css" rel="stylesheet">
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

<body class="">




    <nav class="navbar navbar-expand-md sticky-top border-bottom mx-2 py-1 bg-body-tertiary rounded-5 shadow-sm" data-bs-theme="">
        <div class="container">
            <div class="w-25">
                <img src="../resources/schoolMetAdmin.png" width="175px" class="left-0">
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




                        <li class="nav-item"><a class="nav-link rounded-pill" href="SWSS-overview.php">RECORDS</a></li>
                        <li class="nav-item"><a class="nav-link rounded-5 shadow-sm" href="SWSS-forecast.php" style="height: 100%;">FORECAST</a></li>
                        <li class="nav-item"><a class="nav-link rounded-5 shadow-sm" href="SWSS-stations.php" style="height: 100%;">STATIONS</a></li>
                        <li class="nav-item"><a class="nav-link rounded-pill wind-active" href="SWSS-learn&play.php" style="border: 2px solid #cacada;"><span class=""> LEARN & PLAY</span> </a></li>
                        <li class="nav-item"><a class="nav-link rounded-pill wind-inactive" href="SWSS-about.php">ABOUT</a></li>
                        <li class="nav-item"><a class="nav-link rounded-5 shadow-sm" href="SWSS-temperature.php" style="height: 100%;">HOSANA AI</a></li>

                    </ul>

                </div>
            </div>
        </div>
    </nav>

    <main>
        <form method="POST" action="../api/submit_observations.php" class="needs-validation" id="weatherForm" novalidate>
            <input type="hidden" name="station_id" value="1">
            <div class="container" id="date">
                <div class="card bg-body-tertiary my-3 p-3 rounded-4">
                    <h2 class="mb-3 bi bi-calendar"> Date</h2>
                    <div class="row">
                        <div class="col-12 col-lg-6 order-lg-last">
                            <div class="alert alert-info rounded-4">
                                <h3 class="bi bi-info-circle" style="float: right"></h3>
                                <p class="lead"> Today: 27 December 2025</p>
                                <p class="lead">Last record: 26 December 2025</p>


                            </div>

                        </div>

                        <div class="col-12 col-lg-6 ">
                            <div class="mb-3">
                                <label for="date_" class="form-label">Date</label>
                                <div class="input-group mb-3">
                                    <input type="date" class="form-control" placeholder="" name="obs_datetime" aria-describedby="basic-addon2" id="obs_datetime" required>
                                    <span class="input-group-text" id="basic-addon2">Today</span>
                                    <div class="valid-feedback">Valid.</div>
                                    <div class="invalid-feedback">Please fill out this field.</div>
                                </div>
                            </div>
                        </div>


                    </div>


                </div>

            </div>
            <div class="container" id="Temperature">
                <div class="card bg-body-tertiary my-3 p-3 rounded-4">
                    <h2 class="mb-3 bi bi-thermometer">Temperature</h2>
                    <div class="row">
                        <div class="col col-6 col-sm-4 col-lg-3 ">
                            <div class="mb-3">
                                <label for="maxTemp" class="form-label">Max Temperature</label>
                                <div class="input-group mb-3">
                                    <input type="number" class="form-control" placeholder="max temperature" name="maxTemp" aria-describedby="basic-addon2" id="maxTemp" max="60" maxlength="2">
                                    <span class="input-group-text" id="basic-addon2">°C</span>
                                </div>
                            </div>

                        </div>
                        <div class="col col-6 col-sm-4 col-lg-3">
                            <div class="mb-3">
                                <label for="maxTemp" class="form-label">Min Temperature</label>
                                <div class="input-group mb-3">
                                    <input type="number" class="form-control" placeholder="min temperature" name="minTemp" aria-describedby="basic-addon2" id="minTemp">
                                    <span class="input-group-text" id="basic-addon2">°C</span>
                                </div>
                            </div>

                        </div>

                        <div class="col col-6 col-sm-4 col-lg-3">
                            <div class="mb-3">
                                <label for="maxTemp" class="form-label">Air Temperature</label>
                                <div class="input-group mb-3">
                                    <input type="number" class="form-control" placeholder="air temperature" name="airTemp" aria-describedby="basic-addon2" id="airTemp">
                                    <span class="input-group-text" id="basic-addon2">°C</span>
                                </div>
                            </div>

                        </div>

                        <div class="col col-6 col-sm-4 col-lg-3">
                            <div class="mb-3">
                                <label for="maxTemp" class="form-label">Grass min Temperature</label>
                                <div class="input-group mb-3">
                                    <input type="number" class="form-control" placeholder="Grass min temperature" name="grassMinTemp" aria-describedby="basic-addon2" id="grassMinTemp">
                                    <span class="input-group-text" id="basic-addon2">°C</span>
                                </div>
                            </div>

                        </div>
                        <div class="col col-6 col-sm-4 col-lg-3">
                            <div class="mb-3">
                                <label for="maxTemp" class="form-label">Soil Temperature</label>
                                <div class="input-group mb-3">
                                    <input type="number" class="form-control" placeholder="soil temperature" name="soilTemp" aria-describedby="basic-addon2" id="soilTemp">
                                    <span class="input-group-text" id="basic-addon2">°C</span>
                                </div>
                            </div>

                        </div>





                    </div>

                </div>

            </div>
            <div class="container" id="Rainfall">
                <div class="card bg-body-tertiary my-3 p-3 rounded-4">
                    <h2 class="mb-3 bi bi-cloud-rain"> Rainfall</h2>
                    <div class="row">
                        <div class="col col-6 col-sm-4 col-lg-3">
                            <div class="mb-3">
                                <label for="maxTemp" class="form-label">Precipitation type</label>
                                <div class="input-group mb-3">
                                    <input type="text" class="form-control" placeholder="precipitation type" name="precipType" aria-describedby="basic-addon2" id="precipitationType">
                                    <span class="input-group-text bi bi-cloud-rain" id="basic-addon2"></span>
                                </div>
                            </div>

                        </div>
                        <div class="col col-6 col-sm-4 col-lg-3">
                            <div class="mb-3">
                                <label for="maxTemp" class="form-label">Rainfall</label>
                                <div class="input-group mb-3">
                                    <input type="number" class="form-control" placeholder="rainfall" name="rainfall" aria-describedby="basic-addon2" id="rainfall">
                                    <span class="input-group-text" id="basic-addon2">mm</span>
                                </div>
                            </div>

                        </div>

                        <div class="col col-6 col-sm-4 col-lg-3">
                            <div class="mb-3">
                                <label for="maxTemp" class="form-label">Rainfall duration</label>
                                <div class="input-group mb-3">
                                    <input type="number" class="form-control" placeholder="rainfall duration" name="rainfallDuration" aria-describedby="basic-addon2" id="rainfallDuration">
                                    <span class="input-group-text" id="basic-addon2">mins</span>
                                </div>
                            </div>

                        </div>

                        <div class="col col-6 col-sm-4 col-lg-3">
                            <div class="mb-3">
                                <label for="maxTemp" class="form-label">Rainfall intensity</label>
                                <div class="input-group mb-3">
                                    <input type="number" class="form-control" placeholder="Rainfall intensity" name="rainfallIntensity" aria-describedby="basic-addon2" id="rainfallIntensity">
                                    <span class="input-group-text" id="basic-addon2">mm/hr</span>
                                </div>
                            </div>

                        </div>





                    </div>

                </div>

            </div>
            <div class="container" id="Humidity">
                <div class="card bg-body-tertiary my-3 p-3 rounded-4">
                    <h2 class="mb-3 bi bi-droplet-half"> Humidity</h2>
                    <div class="row">
                        <div class="col col-6 col-sm-4 col-lg-3 ">
                            <div class="mb-3">
                                <label for="dryBulb" class="form-label">Dry bulb</label>
                                <div class="input-group mb-3">
                                    <input type="number" class="form-control" placeholder="dry bulb" name="dryBulb" aria-describedby="basic-addon2" id="dryBulb">
                                    <span class="input-group-text" id="basic-addon2">°C</span>
                                </div>
                            </div>

                        </div>
                        <div class="col col-6 col-sm-4 col-lg-3">
                            <div class="mb-3">
                                <label for="wetBulb" class="form-label">Wet bulb</label>
                                <div class="input-group mb-3">
                                    <input type="number" class="form-control" placeholder="wet bulb" name="wetBulb" aria-describedby="basic-addon2" id="wetBulb" onformchange="calculateRel_Dew()">
                                    <script>
                                        function calculateRel_Dew() {
                                            let wetBulb = document.getElementById('wetBulb').innerText;
                                            let dryBulb = document.getElementById('dryBulb').innerText;

                                            document.getElementById('dewPoint').innerText = dryBulb + wetBulb;
                                        }
                                    </script>
                                    <span class="input-group-text" id="basic-addon2">°C</span>
                                </div>
                            </div>

                        </div>

                        <div class="col col-6 col-sm-4 col-lg-3">
                            <div class="mb-3">
                                <label for="relHumidity" class="form-label">Relative Humidity</label>
                                <div class="input-group mb-3">
                                    <input type="number" class="form-control" placeholder="% humidity" name="relHumidity" aria-describedby="basic-addon2" id="relHumidity">
                                    <span class="input-group-text" id="basic-addon2">%</span>
                                </div>
                            </div>

                        </div>

                        <div class="col col-6 col-sm-4 col-lg-3">
                            <div class="mb-3">
                                <label for="dewPoint" class="form-label">Dew Point</label>
                                <div class="input-group mb-3">
                                    <input type="number" class="form-control" placeholder="Dew point" name="dewPoint" aria-describedby="basic-addon2" id="dewPoint">
                                    <span class="input-group-text" id="basic-addon2">°C</span>
                                </div>
                            </div>

                        </div>
                        <div class="col col-6 col-sm-4 col-lg-3">
                            <div class="mb-3">
                                <label for="vapourPressure" class="form-label">Vapour Pressure</label>
                                <div class="input-group mb-3">
                                    <input type="number" class="form-control" placeholder="Vapour Pressure" name="vapourPressure" aria-describedby="basic-addon2" id="vapourPressure">
                                    <span class="input-group-text" id="basic-addon2">hpa</span>
                                </div>
                            </div>

                        </div>





                    </div>

                </div>

            </div>
            <div class="container" id="Wind">
                <div class="card bg-body-tertiary my-3 p-3 rounded-4">
                    <h2 class="mb-3 bi bi-wind"> Wind</h2>
                    <div class="row">
                        <div class="col col-6 col-sm-4 col-lg-3 ">
                            <div class="mb-3">
                                <label for="windSpeed" class="form-label">Wind speed</label>
                                <div class="input-group mb-3">
                                    <input type="number" class="form-control" placeholder="Wind Speed" name="windSpeed" aria-describedby="basic-addon2" id="windSpeed">
                                    <span class="input-group-text" id="basic-addon2">m/s</span>
                                </div>
                            </div>

                        </div>
                        <div class="col col-6 col-sm-4 col-lg-3">
                            <div class="mb-3">
                                <label for="windGust" class="form-label">Wind gust</label>
                                <div class="input-group mb-3">
                                    <input type="number" class="form-control" placeholder="wind Gust" name="windGust" aria-describedby="basic-addon2" id="windGust">
                                    <span class="input-group-text" id="basic-addon2">m/s</span>
                                </div>
                            </div>

                        </div>


                        <div class="col col-6 col-sm-4 col-lg-3">
                            <div class="mb-3">
                                <label for="windDirection" class="form-label">Wind direction</label>
                                <div class="input-group mb-3">
                                    <input type="text" class="form-control" placeholder="Wind direction" name="windDirection" aria-describedby="basic-addon2" id="windDirection">
                                    <span class="bi bi-wind input-group-text" id="basic-addon2"></span>
                                </div>
                            </div>

                        </div>
                        <div class="col col-6 col-sm-4 col-lg-3">
                            <div class="mb-3">
                                <label for="prevWind" class="form-label">Prevailing Wind</label>
                                <div class="input-group mb-3">
                                    <input type="text" class="form-control" placeholder="Prevailing wind" name="prevWind" aria-describedby="basic-addon2" id="prevWind">
                                    <span class="bi bi-wind input-group-text" id="basic-addon2"></span>
                                </div>
                            </div>

                        </div>





                    </div>

                </div>

            </div>
            <div class="container" id="Pressure">
                <div class="card bg-body-tertiary my-3 p-3 rounded-4">
                    <h2 class="mb-3 bi bi-arrows-collapse"> Pressure</h2>
                    <div class="row">
                        <div class="col col-6 col-sm-4 col-lg-3 ">
                            <div class="mb-3">
                                <label for="stationPressure" class="form-label">Station pressure</label>
                                <div class="input-group mb-3">
                                    <input type="number" class="form-control" placeholder="Station pressure" name="stationPressure" aria-describedby="basic-addon2" id="stationPressure">
                                    <span class="input-group-text" id="basic-addon2">hpa</span>
                                </div>
                            </div>

                        </div>
                        <div class="col col-6 col-sm-4 col-lg-3">
                            <div class="mb-3">
                                <label for="sealvlPressure" class="form-label">Sea level Pressure</label>
                                <div class="input-group mb-3">
                                    <input type="number" class="form-control" placeholder="Sea level Pressure" name="seaLvlPressure" aria-describedby="basic-addon2" id="sealvlPressure">
                                    <span class="input-group-text" id="basic-addon2">hpa</span>
                                </div>
                            </div>

                        </div>

                        <div class="col col-6 col-sm-4 col-lg-3">
                            <div class="mb-3">
                                <label for="pressureChange" class="form-label">Pressure change</label>
                                <div class="input-group mb-3">
                                    <input type="number" class="form-control" placeholder="Pressure Change" name="pressureChange" aria-describedby="basic-addon2" id="pressureChange">
                                    <span class="input-group-text" id="basic-addon2">3h</span>
                                </div>
                            </div>

                        </div>

                        <div class="col col-6 col-sm-4 col-lg-3">
                            <div class="mb-3">
                                <label for="pressureTendancy" class="form-label">Pressure tendancy</label>
                                <div class="input-group mb-3">
                                    <select class="form-select form-select-sm" aria-label=".form-select-sm example" name="pressureTendancy">
                                        <option value="1">RISING</option>
                                        <option value="2">FALLING</option>
                                        <option value="3" selected>STEADY</option>
                                    </select>
                                    <span class="input-group-text" id="basic-addon2">?</span>
                                </div>
                            </div>

                        </div>





                    </div>

                </div>

            </div>
            <div class="container" id="Radiation">
                <div class="card bg-body-tertiary my-3 p-3 rounded-4">
                    <h2 class="mb-3 bi bi-sun"> Radiation</h2>
                    <div class="row">
                        <div class="col col-6 col-sm-4 col-lg-3 ">
                            <div class="mb-3">
                                <label for="sunshineDuration" class="form-label">Sunshine duration</label>
                                <div class="input-group mb-3">
                                    <input type="number" class="form-control" placeholder="Sunshine duration" name="sunshineDuration" aria-describedby="basic-addon2" id="sunshineDuration">
                                    <span class="input-group-text" id="basic-addon2">hrs</span>
                                </div>
                            </div>

                        </div>
                        <div class="col col-6 col-sm-4 col-lg-3">
                            <div class="mb-3">
                                <label for="UVIndex" class="form-label">UV index</label>
                                <div class="input-group mb-3">
                                    <input type="number" class="form-control" placeholder="UVIndex" name="UVIndex" aria-describedby="basic-addon2" id="UVIndex">
                                    <span class="input-group-text" id="basic-addon2">#</span>
                                </div>
                            </div>

                        </div>

                        <div class="col col-6 col-sm-4 col-lg-3">
                            <div class="mb-3">
                                <label for="globalRad" class="form-label">Global Radiation</label>
                                <div class="input-group mb-3">
                                    <input type="number" class="form-control" placeholder="Global Radiation" name="globalRad" aria-describedby="basic-addon2" id="globalRad">
                                    <span class="input-group-text" id="basic-addon2">#</span>
                                </div>
                            </div>

                        </div>

                        <div class="col col-6 col-sm-4 col-lg-3">
                            <div class="mb-3">
                                <label for="directRad" class="form-label">Direct Radiation</label>
                                <div class="input-group mb-3">
                                    <input type="number" class="form-control" placeholder="Direct radiation" name="directRad" aria-describedby="basic-addon2" id="directRad">
                                    <span class="input-group-text" id="basic-addon2">#</span>
                                </div>
                            </div>

                        </div>
                        <div class="col col-6 col-sm-4 col-lg-3">
                            <div class="mb-3">
                                <label for="diffuseRadiation" class="form-label">Diffuse Radiation</label>
                                <div class="input-group mb-3">
                                    <input type="number" class="form-control" placeholder="diffuse Radiation" name="diffuseRad" aria-describedby="basic-addon2" id="diffuseRad">
                                    <span class="input-group-text" id="basic-addon2">#</span>
                                </div>
                            </div>

                        </div>





                    </div>

                </div>

            </div>
            <div class="container" id="Clouds">
                <div class="card bg-body-tertiary my-3 p-3 rounded-4">
                    <h2 class="mb-3 bi bi-cloud"> Clouds</h2>
                    <div class="row">
                        <div class="col col-6 col-sm-4 col-lg-3 ">
                            <div class="mb-1 form-check">
                                <input type="checkbox" class="form-check-input" id="cirrus">
                                <label class="form-check-label" for="exampleCheck1">cirrus</label>
                            </div>
                            <div class="mb-1 form-check">
                                <input type="checkbox" class="form-check-input" id="cirrostratus">
                                <label class="form-check-label" for="exampleCheck1">cirrostratus</label>
                            </div>
                            <div class="mb-1 form-check">
                                <input type="checkbox" class="form-check-input" id="cirrocumulus">
                                <label class="form-check-label" for="exampleCheck1">cirrocumulus</label>
                            </div>
                        </div>
                        <div class="col col-6 col-sm-4 col-lg-3 ">
                            <div class="mb-1 form-check">
                                <input type="checkbox" class="form-check-input" id="altostratus">
                                <label class="form-check-label" for="exampleCheck1">altostratus</label>
                            </div>
                            <div class="mb-1 form-check">
                                <input type="checkbox" class="form-check-input" id="altocumulus">
                                <label class="form-check-label" for="exampleCheck1">altostratus</label>
                            </div>

                        </div>
                        <div class="col col-6 col-sm-4 col-lg-3 ">
                            <div class="mb-1 form-check">
                                <input type="checkbox" class="form-check-input" id="nimbostratus">
                                <label class="form-check-label" for="exampleCheck1">nimbostratus</label>
                            </div>
                            <div class="mb-1 form-check">
                                <input type="checkbox" class="form-check-input" id="strtus">
                                <label class="form-check-label" for="exampleCheck1">stratus</label>
                            </div>
                            <div class="mb-1 form-check">
                                <input type="checkbox" class="form-check-input" id="stratocumulus">
                                <label class="form-check-label" for="exampleCheck1">stratocumulus</label>
                            </div>
                        </div>
                        <div class="col col-6 col-sm-4 col-lg-3 ">
                            <div class="mb-1 form-check">
                                <input type="checkbox" class="form-check-input" id="cumulus">
                                <label class="form-check-label" for="exampleCheck1">cumulus</label>
                            </div>
                            <div class="mb-1 form-check">
                                <input type="checkbox" class="form-check-input" id="cumulonimbus">
                                <label class="form-check-label" for="exampleCheck1">cumulonimbus</label>
                            </div>

                        </div>






                    </div>
                    <div class="row mt-3">
                        <div class="col col-6 col-sm-4 col-lg-3">
                            <div class="mb-3">
                                <label for="commonType" class="form-label">Most common type</label>
                                <div class="input-group mb-3">
                                    <select class="form-select " aria-label=".form-select-sm example" name="commonType">
                                        <option value="1">CIRRUS</option>
                                        <option value="2">CIRROSTRATUS</option>
                                        <option value="3">CIRROCUMULUS</option>
                                        <option value="1">ALTOSTRTUS</option>
                                        <option value="2">ALTOCUMULUS</option>
                                        <option value="3">NIMBOSTRATUS</option>
                                        <option value="1">STRATUS</option>
                                        <option value="2">STRATOCUMULUS</option>
                                        <option value="3">CUMULUS</option>
                                        <option value="3">CUMULONIMBUS</option>
                                    </select>
                                    <span class="bi bi-cloud input-group-text" id="basic-addon2"></span>
                                </div>
                            </div>

                        </div>
                        <div class="col col-6 col-sm-4 col-lg-3">
                            <div class="mb-3">
                                <label for="cloudCover" class="form-label">Cloud cover</label>
                                <div class="input-group mb-3">
                                    <select class="form-select " aria-label=".form-select-sm example" name="cloudCover">
                                        <option value="1">1</option>
                                        <option value="2">2</option>
                                        <option value="3">3</option>
                                        <option value="1">4</option>
                                        <option value="2">5</option>
                                        <option value="3">6</option>
                                        <option value="1">7</option>
                                        <option value="2">8</option>


                                    </select>
                                    <span class="input-group-text" id="basic-addon2">oktas</span>
                                </div>
                            </div>

                        </div>
                        <div class="col col-6 col-sm-4 col-lg-3">
                            <div class="mb-3">
                                <label for="cloudBase" class="form-label">Cloud base</label>
                                <div class="input-group mb-3">
                                    <input type="number" class="form-control" placeholder="Cloud base" name="cloudBase" aria-describedby="basic-addon2" id="cloudBase">
                                    <span class="input-group-text" id="basic-addon2">m</span>
                                </div>
                            </div>

                        </div>


                        <div class="col col-6 col-sm-4 col-lg-3">
                            <div class="mb-3">
                                <label for="visibility" class="form-label">visibility</label>
                                <div class="input-group mb-3">
                                    <input type="number" class="form-control" placeholder="Visibility" name="visibility" aria-describedby="basic-addon2" id="visibility">
                                    <span class="input-group-text" id="basic-addon2">mins</span>
                                </div>
                            </div>

                        </div>






                    </div>


                </div>

            </div>
            <div class="container" id="Weather Phenomena">
                <div class="card bg-body-tertiary my-3 p-3 rounded-4">
                    <h2 class="mb-3 bi bi-cloud-haze"> Weather phenomena</h2>
                    <div class="row">
                        <div class="col col-6 col-sm-4 col-lg-3 ">
                            <div class="mb-1 form-check">
                                <input type="checkbox" class="form-check-input" id="fog">
                                <label class="form-check-label bi bi-cloud-fog" for="exampleCheck1"> Fog</label>
                            </div>

                        </div>
                        <div class="col col-6 col-sm-4 col-lg-3 ">
                            <div class="mb-1 form-check">
                                <input type="checkbox" class="form-check-input" id="dust">
                                <label class="form-check-label bi bi-cloud-haze2" for="exampleCheck1"> Dust</label>
                            </div>


                        </div>
                        <div class="col col-6 col-sm-4 col-lg-3 ">
                            <div class="mb-1 form-check">
                                <input type="checkbox" class="form-check-input" id="frost">
                                <label class="form-check-label bi bi-snow" for="exampleCheck1"> Frost</label>
                            </div>

                        </div>
                        <div class="col col-6 col-sm-4 col-lg-3 ">
                            <div class="mb-1 form-check">
                                <input type="checkbox" class="form-check-input" id="thundrstorm">
                                <label class="form-check-label bi bi-cloud-lightning" for="exampleCheck1"> Thunderstorm</label>
                            </div>


                        </div>






                    </div>


                </div>

            </div>
            <div class="container text-center">
                <button type="clear" class="btn btn-danger p-3 my-3 w-25">Clear</button>
                <button type="button" class="btn btn-warning p-3 my-3 w-25">Validate</button>

                <button type="submit" class="btn btn-primary p-3 my-3 w-50">Submit</button>
            </div>
        </form>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const form = document.getElementById('weatherForm');

                form.addEventListener('submit', function(event) {
                    let isValid = true;

                    if (!form.checkValidity()) {
                        isValid = false;
                    }
                    if (!isValid) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');

                });
            });
        </script>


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
            <a href="#"><img src="resources/beingDevOleminwe.png" width=""></a>
        </div>
    </footer>
    <script src="../js/bootstrap.bundle.min.js"></script>

</body>

</html>