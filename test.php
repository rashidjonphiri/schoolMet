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
    <script async="" src="./data/map/js/china.js"></script>
</head>
<main>
    <div id="mapChartArea" style="height: 100vh;"></div>
</main>
<script>
    const mapChart = echarts.init(document.getElementById("mapChartArea"));

    mapChart.setOption({
        series: {
            type: 'map',
            map: 'china',
            center: [104.2, 36],
            zoom: 1.4
        }
    });
</script>
</html>