<!doctype html>
<html lang="en" data-bs-theme="light">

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

    <script src="js/echarts.min.js"></script>
    <script src="js/echarts-wordcloud.js"></script>

    <link href="../assets/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../bootstrap-icons/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<main style="height: 100vh;" class="mx-auto">
    <div class="row my-3">
        <div class="col col-lg-6">
            <div class="card">
                <form>
                    <div class="input-group">
                        <textarea class="form-control h-50" aria-label="With textarea" placeholder="Enter your text here" rows="12" style="height: 300px;" name="text"></textarea>
                        <button type="button" class="btn btn-primary btn-lg" onclick="initializeChart();" id="sbtn">Generate</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="col col-lg-6">
            <div id="wordChartArea" style="height: 50vh"></div>
        </div>

    </div>

</main>
<script>

</script>
<script>
    function initializeChart() {
            const wordChart = echarts.init(document.getElementById('wordChartArea'));
                text = "sychologists are not typically in the habit of dwelling on history, searching for the cultural origins, continuities, and transformations of their subject matter. They focuspredominantly on present-day culture, its reflections in our minds and bodies, and our roles as individuals and groups in contributing to it. In fact, my own generation of psychologists was often trained to avoid the “mental” and “historical” sciences. We thought it was important for psychology to establish its image as a field of experimental-empirical inquiry. We feared that flirting with the methods and historicism of the humanities might impede progress toward that goal";
                textArray = text.split(' ');
               // cleanTextArray = textArray.map(trimFunc());
                //function trimFunc(value, index, array) {
                 //   return value.trim(',');
                //}; 

                alert(strCount('are', text));

                function strCount(needle, hayStack) {
                    
                    count = 0;
                    uniqueWords = [];

                    for (i = 0; i < hayStack.length; i++) {
                        if (!uniqueWords.includes(hayStack[i])) {
                            uniqueWords.push(hayStack[i]);
                        } 
                        if (hayStack[i] == needle) {
                            count = count + 1;
                        }
                        return count;
                    }
                }
                
                words = textArray;
                
               data = [];
                for (let i = 0; i < words.length; i++) {
                    data.push({
                        name: words[i],
                        value: value[i]
                    });
                    // document.getElementById('main').innerText = dta.words[i];

                }
                wordChart.setOption({
                    tooltip: {},
                    series: [{

                        type: 'wordCloud',
                        gridSize: 4,
                        sizeRange: [12, 60],
                        rotationRange: [0, 0],
                        shape: 'square',
                        width: 400,
                        height: 300,
                        left: 50,
                        top: 50,
                        drawOutOfBound: false,
                        shrinkToFit: true,
                        textStyle: {
                            color: function() {
                                return 'rgb(' + [
                                    Math.round(Math.random() * 160),
                                    Math.round(Math.random() * 160),
                                    Math.round(Math.random() * 160)
                                ].join(',') + ')';
                            }
                        },
                        data: data
                    }]

                });
            };
    
</script>

</html>