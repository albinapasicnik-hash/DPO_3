<?php
header('Content-Type: application/json');

function yandexRequest($url) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Отключаем проверку SSL для простоты
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    
    if (curl_errno($ch)) {
        $error = curl_error($ch);
        curl_close($ch);
        throw new Exception('CURL error: ' . $error);
    }
    
    curl_close($ch);
    
    if ($httpCode !== 200) {
        throw new Exception('HTTP error: ' . $httpCode);
    }
    
    $data = json_decode($response, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new Exception('JSON decode error: ' . json_last_error_msg());
    }
    
    return $data;
}
function extractStructuredAddress($metaData) {
    $address = [
        'country' => '',
        'region' => '',
        'city' => '',
        'street' => '',
        'house' => '',
        'full' => ''
    ];

    $address['full'] = $metaData['text'] ?? '';
    
    if (isset($metaData['AddressDetails']['Country'])) {
        $countryData = $metaData['AddressDetails']['Country'];
        

        $address['country'] = $countryData['CountryName'] ?? '';

        if (isset($countryData['AdministrativeArea'])) {
            $adminArea = $countryData['AdministrativeArea'];
            $address['region'] = $adminArea['AdministrativeAreaName'] ?? '';
            
            if (isset($adminArea['SubAdministrativeArea'])) {
                $subArea = $adminArea['SubAdministrativeArea'];
                if (isset($subArea['Locality'])) {
                    $address['city'] = $subArea['Locality']['LocalityName'] ?? '';
                }
            } elseif (isset($adminArea['Locality'])) {
                $address['city'] = $adminArea['Locality']['LocalityName'] ?? '';
            }
            
            if (isset($countryData['AddressLine'])) {
                $fullAddress = $address['full'];
                if (preg_match('/^([^,0-9]+?)(?:\s*,\s*|\s+)(?:д\.?\s*)?(\d+[а-яА-Я]*(?:\s*к\.?\s*\d+)?)/u', $fullAddress, $matches)) {
                    $address['street'] = trim($matches[1]);
                    $address['house'] = $matches[2];
                } elseif (preg_match('/^([^,]+)/u', $fullAddress, $matches)) {
                    $address['street'] = trim($matches[1]);
                }
            }
        }
        
        if (empty($address['city']) && isset($countryData['AddressLine'])) {
            $lines = explode(',', $countryData['AddressLine']);
            if (count($lines) >= 2) {
                $address['city'] = trim($lines[1]);
            }
        }
    }
    
    return $address;
}

function calculateDistance($lat1, $lon1, $lat2, $lon2) {
    $earthRadius = 6371000; 
    
    $latDelta = deg2rad($lat2 - $lat1);
    $lonDelta = deg2rad($lon2 - $lon1);
    
    $a = sin($latDelta / 2) * sin($latDelta / 2) +
         cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
         sin($lonDelta / 2) * sin($lonDelta / 2);
    
    $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
    
    return $earthRadius * $c;
}


$envFile = __DIR__ . '/.env';
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) {
            continue;
        }
        list($key, $value) = explode('=', $line, 2);
        putenv(trim($key) . '=' . trim($value));
    }
}

$apiKey = getenv('YANDEX_API_KEY');
if (!$apiKey) {
    http_response_code(500);
    echo json_encode(['error' => 'API key not configured']);
    exit;
}

$address = isset($_GET['address']) ? trim($_GET['address']) : '';

if (empty($address)) {
    http_response_code(400);
    echo json_encode(['error' => 'Address is required']);
    exit;
}

try {
    $geocodeUrl = 'https://geocode-maps.yandex.ru/1.x/?apikey=' . $apiKey .
                  '&geocode=' . urlencode($address) . '&format=json';

    $geocodeData = yandexRequest($geocodeUrl);

    if (empty($geocodeData['response']['GeoObjectCollection']['featureMember'])) {
        http_response_code(404);
        echo json_encode(['error' => 'Address not found']);
        exit;
    }

    $geoObject = $geocodeData['response']['GeoObjectCollection']['featureMember'][0]['GeoObject'];
    $pos = explode(' ', $geoObject['Point']['pos']);
    $coordinates = [
        'lng' => (float)$pos[0],
        'lat' => (float)$pos[1]
    ];

    $metaData = $geoObject['metaDataProperty']['GeocoderMetaData'];
    $structuredAddress = extractStructuredAddress($metaData);

    $metro = null;
    $metroUrl = 'https://geocode-maps.yandex.ru/1.x/?apikey=' . $apiKey .
                '&geocode=' . $pos[0] . ',' . $pos[1] .
                '&kind=metro&radius=1000&format=json&results=1';

    $metroData = yandexRequest($metroUrl);
    if (!empty($metroData['response']['GeoObjectCollection']['featureMember'])) {
        $metroObj = $metroData['response']['GeoObjectCollection']['featureMember'][0]['GeoObject'];
        $metroName = $metroObj['name'];
        $metroPos = explode(' ', $metroObj['Point']['pos']);

        $distance = calculateDistance(
            $coordinates['lat'],
            $coordinates['lng'],
            (float)$metroPos[1],
            (float)$metroPos[0]
        );

        $metro = [
            'name' => $metroName,
            'distance' => (int)round($distance)
        ];
    }

    echo json_encode([
        'structuredAddress' => $structuredAddress,
        'coordinates' => $coordinates,
        'metro' => $metro
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Internal server error: ' . $e->getMessage()]);
}