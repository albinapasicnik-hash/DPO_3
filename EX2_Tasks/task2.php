<?php

$input = fopen('input2.txt', 'r') ?: STDIN;
$output = fopen('output2.txt', 'w') ?: STDOUT;

$banners = [];
$totalWeight = 0;

while (($line = fgets($input)) !== false) {
    $line = trim($line);
    if ($line === '') continue;
    
    $parts = explode(' ', $line);
    if (count($parts) < 2) {
        $parts = explode("\t", $line);
    }
    
    $bannerId = trim($parts[0]);
    $weight = (int)trim($parts[1]);
    
    $banners[] = [
        'id' => $bannerId,
        'weight' => $weight,
        'count' => 0
    ];
    $totalWeight += $weight;
}

fclose($input);

$totalShows = 1000000;

for ($i = 0; $i < $totalShows; $i++) {
    $random = mt_rand(1, $totalWeight);
    
    $cumulative = 0;
    for ($j = 0; $j < count($banners); $j++) {
        $cumulative += $banners[$j]['weight'];
        if ($random <= $cumulative) {
            $banners[$j]['count']++;
            break;
        }
    }
}

foreach ($banners as $banner) {
    $share = $banner['count'] / $totalShows;
    fwrite($output, $banner['id'] . ' ' . number_format($share, 6, '.', '') . "\n");
}

fclose($output);