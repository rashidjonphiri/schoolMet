<?php
require '../config/database.php'; // PDO connection
$pdo = (new Database())->connect();

function empty_check($key)
{
    if (!empty($_POST[$key])) {
        return $_POST[$key];
    } else {
        return NULL;
    }
}

try {
    $pdo->beginTransaction();

    /*  Insert observation time */
    $stmt = $pdo->prepare("
        INSERT INTO observation_times
        (station_id, obs_datetime, source)
        VALUES (?, ?, 'MANUAL')
    ");
    $station_id = $_POST['station_id'];
    $obs_datetime = $_POST['obs_datetime'];

    $stmt->execute([
        $station_id,
        $obs_datetime
    ]);

    $obs_id = $pdo->lastInsertId();

    /* Insert TEMPERATURE */

    $stmt = $pdo->prepare("
            INSERT INTO temperature_obs (obs_id, max_temp_c, min_temp_c, air_temp_c, soil_temp_c, grass_min_temp_c)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
    $maxTemp = empty_check('maxTemp');
    $minTemp = empty_check('minTemp');
    $airTemp = empty_check('airTemp');
    $soilTemp = empty_check('soilTemp');
    $grassMinTemp = empty_check('grassMinTemp');

    $stmt->execute([
        $obs_id,
        $maxTemp,
        $minTemp,
        $airTemp,
        $soilTemp,
        $grassMinTemp
    ]);

    /* Insert RAINFALL */

    $stmt = $pdo->prepare("
            INSERT INTO rainfall_obs (obs_id, rainfall_mm, rainfall_intensity_mmhr, rain_duration_min, precip_type)
            VALUES (?, ?, ?, ?, ?)
        ");
    $rainfall = empty_check('rainfall');
    $rainfallIntensity = empty_check('rainfallIntensity');
    $rainfallDuration = empty_check('rainfallDuration');
    $precipType = empty_check('precipType');


    $stmt->execute([
        $obs_id,
        $rainfall,
        $rainfallIntensity,
        $rainfallDuration,
        $precipType
    ]);

    /* Insert HUMIDITY */

    $stmt = $pdo->prepare("
            INSERT INTO humidity_obs (obs_id, relative_humidity, dew_point_c, wet_bulb_c, dry_bulb_c, vapour_pressure_hpa)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
    $relHumidity = empty_check('relHumidity');
    $dewPoint = empty_check('dewPoint');
    $wetBulb = empty_check('wetBulb');
    $dryBulb = empty_check('dryBulb');
    $vapourPressure = empty_check('vapourPressure');

    $stmt->execute([
        $obs_id,
        $relHumidity,
        $dewPoint,
        $wetBulb,
        $dryBulb,
        $vapourPressure

    ]);


    /* Insert WIND */

    $stmt = $pdo->prepare("
            INSERT INTO wind_obs (obs_id, wind_speed_ms, wind_gust_ms, wind_direction_deg, prevailing_wind_deg)
            VALUES (?, ?, ?, ?, ?)
        ");

    $windSpeed = empty_check('windSpeed');
    $windGust = empty_check('windGust');
    $windDirection = empty_check('windDirection');
    $prevWind = empty_check('prevWind');

    $stmt->execute([
        $obs_id,
        $windSpeed,
        $windGust,
        $windDirection,
        $prevWind
    ]);


    /* Insert PRESSURE */

    $stmt = $pdo->prepare("
            INSERT INTO pressure_obs (obs_id, station_pressure_hpa, sea_level_pressure_hpa, pressure_change_3h, pressure_tendency)
            VALUES (?, ?, ?, ?, ?)
        ");
    $stationPressure = empty_check('stationPressure');
    $seaLvlPressure = empty_check('seaLvlPressure');
    $pressureChange = empty_check('pressureChange');
    $pressureTendancy = empty_check('pressureTendancy');


    $stmt->execute([
        $obs_id,
        $stationPressure,
        $seaLvlPressure,
        $pressureChange,
        $pressureTendancy
    ]);

    /* Insert RADIATION */

    $stmt = $pdo->prepare("
            INSERT INTO radiation_obs (obs_id, global_radiation_wm2, direct_radiation_wm2, diffuse_radiation_wm2, sunshine_duration_min, uv_index)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
    $globalRad = empty_check('globalRad');
    $directRad = empty_check('directRad');
    $diffuseRad = empty_check('diffuseRad');
    $sunshineDuration = empty_check('sunshineDuration');
    $UVIndex = empty_check('UVIndex');



    $stmt->execute([
        $obs_id,
        $globalRad,
        $directRad,
        $diffuseRad,
        $sunshineDuration,
        $UVIndex
    ]);







    /* ✅ Commit if everything succeeded */
    $pdo->commit();
    echo "Observation saved successfully.";
} catch (Exception $e) {
    $pdo->rollBack();
    echo "Error saving observation. " . '(' . empty($_POST['minTemp']) . ')' . $e;
}
