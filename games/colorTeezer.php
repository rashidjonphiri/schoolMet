<!doctype html>
<html lang="en" data-bs-theme="auto">

<head>
    <script src="../assets/js/color-modes.js"></script>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="Rashidjonphiri">
    <meta name="generator" content="Hugo 0.122.0">
    <title>SWSS-colorTeezer</title>

    <link rel="canonical" href="https://getbootstrap.com/docs/5.3/examples/product/">



    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@docsearch/css@3">
    <link rel="stylesheet" href="style/custom.css">

    <script src="../js/echarts.min.js"></script>
    <link href="../style/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="../../bootstrap-icons/font/bootstrap-icons.min.css" rel="stylesheet">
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
    <style>
        body {
            background-color: #373d35;
        }

        .panel1 {
            background-color: #fff;
            width: 70%;
            height: 200px;

        }

        .panel2 {
            background-color: #353d37;

        }

        .btns {
            height: 150px;
        }
    </style>
    <style>
        * {
            box-sizing: border-box
        }

        /* Set a style for all buttons */
        button {
            background-color: #04AA6D;
            color: white;
            padding: 14px 20px;
            margin: 8px 0;
            border: none;
            cursor: pointer;
            width: 100%;
            opacity: 0.9;
        }

        button:hover {
            opacity: 1;
        }

        /* Float cancel and delete buttons and add an equal width */
        .cancelbtn,
        .deletebtn {
            float: ;
            width: 80%;
        }

        /* Add a color to the cancel button */
        .cancelbtn {
            background-color: #ccc;
            color: black;
        }

        /* Add a color to the delete button */
        .deletebtn {
            background-color: #f44336;
        }

        /* Add padding and center-align text to the container */
        .container {
            padding: 16px;
            text-align: center;
        }

        /* The Modal (background) */
        .modal {
            display: none;
            /* Hidden by default */
            position: fixed;
            /* Stay in place */
            z-index: 1;
            /* Sit on top */
            left: 0;
            top: 0;
            width: 100%;
            /* Full width */
            height: 100%;
            /* Full height */
            overflow: auto;
            /* Enable scroll if needed */
            background-color: #474e5d;
            padding-top: 50px;
        }

        /* Modal Content/Box */
        .modal-content {
            background-color: #fefefe;
            margin: 5% auto 15% auto;
            /* 5% from the top, 15% from the bottom and 
centered */
            border: 1px solid #888;
            width: 80%;
            /* Could be more or less, depending on screen size */
        }

        /* Style the horizontal ruler */
        hr {
            border: 1px solid #f1f1f1;
            margin-bottom: 25px;
        }

        /* The Modal Close Button (x) */
        .close {
            position: absolute;
            right: 35px;
            top: 15px;
            font-size: 40px;
            font-weight: bold;
            color: #f1f1f1;
        }

        .close:hover,
        .close:focus {
            color: #f44336;
            cursor: pointer;
        }

        /* Clear floats */
        .clearfix::after {
            content: "";
            clear: both;
            display: table;
        }

        /* Change styles for cancel button and delete button on extra small 
screens */
        @media screen and (max-width: 300px) {

            .cancelbtn,
            .deletebtn {
                width: 100%;
            }
        }
    </style>



</head>


<body style="height: 100vh; text-align: center" class="text-center">
    <div class="justify-content-center text-center my-auto justify-content-between" style="background-color: #fbdccc; height: fit-content; margin-top: 50%; margin-bottom: 50% ">




        <div class="card w-100 mx-auto p-0">
            <div class="row">
                <div class="col col-lg-2">
                    <span id="lives" class="bi bi-heart-fill p-3 panel2 rounded-bottom-5 text-light" style=""> 3</span>

                </div>
                <div class="col col-lg-8">
                    <div class="card panel1 mx-auto rounded-5 ">

                        <div id="message" class="">
                            <h3>Text</h3>
                        </div>
                        <div id="textz" class="display-1">
                            <h1>Text</h1>
                        </div>
                        <div id="timer" class="">
                            <h3>Text</h3>
                        </div>
                        <div id="timerArray" class="">
                            <h3>Text</h3>
                        </div>
                    </div>
                </div>
                <div class="col col-lg-2">
                    <span id="points" class="bi bi-star-fill panel2 p-3 rounded-bottom-5 text-light"> 0</span>

                </div>
            </div>
            <div class="row row-cols-2">
                <div class="col">
                    <button onclick="checkAnswer(this)" id="option1" class="btns display-1 my-2 rounded-5 shadow-sm"> changeColor</button>
                </div>
                <div class="col">
                    <button onclick="checkAnswer(this)" id="option2" class="btns display-1  my-2 rounded-5 shadow-sm"> changeColor</button>
                </div>
            </div>
        </div>
        <div id="id01" class="modal">
            <form class="modal-content rounded-5" action="/action_page.php">
                <div class="container">
                    <h1>Game Over!</h1>
                    <p id="scoreMsg">.</p>
                    <p id="highScoreMsg">.</p>


                    <div class="clearfix">
                        <button type="button" class="deletebtn rounded-5" onclick="replay()">Play Again</button>
                    </div>
                </div>
                <div class="bg-dark" id="chartArea" style="width: 100%; height: 300px;">

                </div>
                <img src="../resources/savannaGround.png" class="rounded-bottom-5" style="width: 100%;">

            </form>
        </div>

        <img src="../resources/savannaGround.png" class="bottom-0" style="width: 100vw; height: 5%;">

    </div>
    <script>
        var d = 0;

        function myTimer() {
            d = d + 1;
            document.getElementById('timer').textContent = d;
        }
    </script>
    <script>
        const rainbowColors1 = ["red", "orange", "yellow", "green", "blue", "indigo", "violet"];
        let correctColor = "";




        function Game(lives, points, highScore) {
            this.lives = 5;
            this.points = 0;
            this.highScore = 0;

            function playGame(this) {
                correctColor = rainbowColors1[Math.floor(Math.random() * rainbowColors1.length)];
                document.getElementById("textz").style.color = correctColor;

                let wrongColor;
                do {
                    wrongColor = rainbowColors1[Math.floor(Math.random() * rainbowColors1.length)];

                }
                while (wrongColor === correctColor);

                if (Math.random() < 0.5) {

                    document.getElementById("option1").textContent = correctColor;
                    document.getElementById("option1").dataset.color = correctColor;
                    document.getElementById("option1").style.backgroundColor = wrongColor

                    document.getElementById("option2").textContent = wrongColor;
                    document.getElementById("option2").dataset.color = wrongColor;
                    document.getElementById("option2").style.backgroundColor = correctColor
                } else {
                    document.getElementById("option1").textContent = wrongColor;
                    document.getElementById("option1").dataset.color = wrongColor;
                    document.getElementById("option2").textContent = correctColor;
                    document.getElementById("option2").dataset.color = correctColor;
                }
                document.getElementById("textz").textContent = wrongColor;
                document.getElementById("message").textContent = "";




            }

            function checkAnswer(this) {

                if (button.dataset.color === correctColor) {

                    document.getElementById('timerArray').innerText = dArray;
                    document.getElementById("message").textContent = "Correct!";
                    document.getElementById("message").style.color = "green";

                    document.getElementById("points").textContent = this.points;
                } else {
                    document.getElementById("message").textContent = "Wrong!";
                    document.getElementById("message").style.color = "red";

                    if (this.lives > 0) {
                        document.getElementById("lives").textContent = this.lives;
                    } else {
                        document.getElementById("message").textContent = "GAME OVER";
                        document.getElementById("message").style.color = "red";
                        document.getElementById('id01').style.display = 'block';
                        document.getElementById('scoreMsg').innerText = "Your score is " + this.points;
                
                        sortedScores = scores.sort(function(a, b) {
                            return b - a
                        });
                        highScore = sortedScores[0];
                        document.getElementById('highScoreMsg').innerText = "High Score " + highScore;
                        initChart();


                    }
                }

            }

            setTimeout(startGame, 10);



        }

        
        Game().startGame;
    
    </script>
    <script>
        function initChart() {
            const chart = echarts.init(document.getElementById('chartArea'));

            chart.setOption({
                xAxis: {
                    type: 'category',
                },
                yAxis: {
                    type: 'value',
                    splitLine: {
                        show: false
                    }
                },
                series: {

                    name: 'reaction time',
                    data: dArray,
                    type: 'line'
                }


            })
        }
    </script>

</body>

</html>