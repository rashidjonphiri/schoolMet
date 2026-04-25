<?php
require '../config/database.php'; // PDO connection
$pdo = (new Database())->connect();

/**
 * Provides weather data presets for Zimbabwe based on the month.
 * @param int $month The month number (1-12).
 * @return array An array of weather presets.
 */
function getZimbabweWeatherPresets($month) {
    switch ($month) {
        // --- Wet & Hot Season ---
        case 12: // December
        case 1:  // January
        case 2:  // February
            return [ // Peak of summer: Hot, humid, and rainy.
                'minLower' => 17, 'minUpper' => 22, 'maxLower' => 28, 'maxUpper' => 35,
                ,
            ];

        // --- Transition to Dry Season ---
        case 3:  // March
        case 4:  // April
            return [ // Cooling down, less rain.
                'minLower' => 14, 'minUpper' => 19, 'maxLower' => 26, 'maxUpper' => 32,
                
            ];

        // --- Cool & Dry Season (Winter) ---
        case 5:  // May
            return [ // Start of winter, cool and very dry.
                'minLower' => 8, 'minUpper' => 14, 'maxLower' => 22, 'maxUpper' => 28,
                
            ];
        case 6:  // June
        case 7:  // July
            return [ // Coldest months, very dry, clear skies.
                'minLower' => 5,  'minUpper' => 11, 'maxLower' => 20, 'maxUpper' => 25,
               
            ];
        case 8:  // August
            return [ // Starting to warm up, still very dry, can be windy.
                'minLower' => 7,  'minUpper' => 13, 'maxLower' => 23, 'maxUpper' => 29,
               
            ];

        // --- Hot & Dry Season ---
        case 9:  // September
        case 10: // October
            return [ // Hottest and driest part of the year before the rains.
                'minLower' => 14, 'minUpper' => 20, 'maxLower' => 29, 'maxUpper' => 38,
                
            ];

        // --- Transition to Wet Season ---
        case 11: // November
            return [ // "Suicide month" - very hot, humidity builds, first rains.
                'minLower' => 16, 'minUpper' => 21, 'maxLower' => 28, 'maxUpper' => 36,
            ];

        default: // Fallback to a generic average
            return [
                'minLower' => 12, 'minUpper' => 18, 'maxLower' => 25, 'maxUpper' => 30,
                
            ];
    }
}



?>