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




  <nav class="navbar navbar-expand-md sticky-top border-bottom mx-2 py-1 bg-body-tertiary rounded-5 shadow-sm" data-bs-theme="">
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

  <main class="">

    <div class="">
      <div class="display-4 fw-bold m-4">Top Games</div>

      <div id="carouselExampleCaptions" class="carousel slide pointer-event" data-bs-ride="carousel">
        <div class="carousel-indicators">
          <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="" aria-label="Slide 1"></button>
          <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2" class="active" aria-current="true"></button>
          <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3" class=""></button>
        </div>
        <div class="carousel-inner">
          <div class="carousel-item">
            <svg class="bd-placeholder-img bd-placeholder-img-lg d-block w-100" width="800" height="400" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Placeholder: First slide" preserveAspectRatio="xMidYMid slice" focusable="false">
              <title>Placeholder</title>
              <rect width="100%" height="100%" fill="#777"></rect><text x="50%" y="50%" fill="#555" dy=".3em">First slide</text>
            </svg>

            <div class="carousel-caption d-none d-md-block">
              <h5>First slide label</h5>
              <p>Some representative placeholder content for the first slide.</p>
            </div>
          </div>
          <div class="carousel-item active">
            <svg class="bd-placeholder-img bd-placeholder-img-lg d-block w-100" width="800" height="400" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Placeholder: Second slide" preserveAspectRatio="xMidYMid slice" focusable="false">
              <title>Placeholder</title>
              <rect width="100%" height="100%" fill="#666"></rect><text x="50%" y="50%" fill="#444" dy=".3em">Second slide</text>
            </svg>

            <div class="carousel-caption d-none d-md-block">
              <h5>Second slide label</h5>
              <p>Some representative placeholder content for the second slide.</p>
            </div>
          </div>
          <div class="carousel-item">
            <svg class="bd-placeholder-img bd-placeholder-img-lg d-block w-100" width="800" height="400" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Placeholder: Third slide" preserveAspectRatio="xMidYMid slice" focusable="false">
              <title>Placeholder</title>
              <rect width="100%" height="100%" fill="#555"></rect><text x="50%" y="50%" fill="#333" dy=".3em">Third slide</text>
            </svg>

            <div class="carousel-caption d-none d-md-block">
              <h5>Third slide label</h5>
              <p>Some representative placeholder content for the third slide.</p>
            </div>
          </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Next</span>
        </button>
      </div>
    </div>
    <div class="display-3 fw-bold m-4">Explore a wild range of Games</div>

    <div class="row row-cols-1 row-cols-lg-4 g-4 m-2 p-2">
      <div class="col">
        <div class="card rounded-5">
          <svg class="bd-placeholder-img card-img-top rounded-5 gradient-fade" width="100%" height="180" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Placeholder: Image cap" preserveAspectRatio="xMidYMid slice" focusable="false">
            <title>Placeholder</title>
            <rect width="100%" height="100%" fill="#868e96"></rect><text x="50%" y="50%" fill="#dee2e6" dy=".3em">Image cap</text>
          </svg>

          <div class="card-body">
            <h5 class="card-title">ColorTeezer</h5>
            <p class="card-text">Put your brain to the test with a colourful brain teezer</p>
            <a href="games/colorTeezer.php" class="btn btn-primary w-100 rounded-4">Play</a>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card rounded-5">
          <svg class="bd-placeholder-img card-img-top rounded-5 fade-container" width="100%" height="180" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Placeholder: Image cap" preserveAspectRatio="xMidYMid slice" focusable="false">
            <title>Placeholder</title>
            <rect width="100%" height="100%" fill="#868e96"></rect><text x="50%" y="50%" fill="#dee2e6" dy=".3em">Image cap</text>
          </svg>

          <div class="card-body">
            <h5 class="card-title">ColorTeezer</h5>
            <p class="card-text">Put your brain to the test with a colourful brain teezer</p>
            <a href="games/colorTeezer.php" class="btn btn-primary w-100 rounded-4">Play</a>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card rounded-5">
          <svg class="bd-placeholder-img card-img-top rounded-5 gradient-fade" width="100%" height="180" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Placeholder: Image cap" preserveAspectRatio="xMidYMid slice" focusable="false">
            <title>Placeholder</title>
            <rect width="100%" height="100%" fill="#868e96"></rect><text x="50%" y="50%" fill="#dee2e6" dy=".3em">Image cap</text>
          </svg>

          <div class="card-body">
            <h5 class="card-title">ColorTeezer</h5>
            <p class="card-text">Put your brain to the test with a colourful brain teezer</p>
            <a href="games/colorTeezer.php" class="btn btn-primary w-100 rounded-4">Play</a>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card rounded-5">
          <svg class="bd-placeholder-img card-img-top rounded-5 gradient-fade" width="100%" height="180" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Placeholder: Image cap" preserveAspectRatio="xMidYMid slice" focusable="false">
            <title>Placeholder</title>
            <rect width="100%" height="100%" fill="#868e96"></rect><text x="50%" y="50%" fill="#dee2e6" dy=".3em">Image cap</text>
          </svg>

          <div class="card-body">
            <h5 class="card-title">ColorTeezer</h5>
            <p class="card-text">Put your brain to the test with a colourful brain teezer</p>
            <a href="games/colorTeezer.php" class="btn btn-primary w-100 rounded-4">Play</a>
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
      <a href="#"><img src="resources/beingDevOleminwe.png" width=""></a>
    </div>
  </footer>
  <script src="../assets/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>