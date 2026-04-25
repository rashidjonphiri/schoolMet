<?php

header('Content-Type: application/json');

//$text = $_POST['text'];
$words = [];
$frequency = [];

$ltext = strtolower($text);
$wordArray = explode(' ', $ltext);

foreach ($wordArray as $rawWord) {
    $cleanWord = trim($rawWord, ' \.\,\,\)\(\"\"\ 
    \).\“\”\.”\. 
    ');
    if (!in_array($cleanWord, $words)) {
        array_push($words, $cleanWord);
        array_push($frequency, substr_count($ltext, $cleanWord, 10));
    
    }
};
$count = count($words);

echo json_encode([
    'count'=> $count,
    'words'=> $words,
    'value'=> $frequency
    
]);


?>
<script>
    initializeChart();
</script>