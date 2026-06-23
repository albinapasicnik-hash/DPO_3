<?php
error_reporting(0);
ini_set('display_errors', 0);

$input = fopen('input1.txt', 'r') ?: STDIN;
$output = fopen('output1.txt', 'w');

if ($output === false) {
    $output = STDOUT;
}

$stats = [];

while (($line = fgets($input)) !== false) {
    $line = trim($line);
    if ($line === '') continue;
    
    $parts = preg_split('/\s+/', $line);
    
    if (count($parts) < 3) {
        continue;
    }
    
    $id = $parts[0];
    $time = $parts[1] . ' ' . $parts[2];
    
    if (!isset($stats[$id])) {
        $stats[$id] = ['cnt' => 0, 'last' => $time];
    } else {
        $currentTime = strtotime($stats[$id]['last']);
        $newTime = strtotime($time);
        
        if ($newTime > $currentTime) {
            $stats[$id]['last'] = $time;
        }
    }
    
    $stats[$id]['cnt']++;
}

fclose($input);

foreach ($stats as $id => $data) {
    $lastChar = substr($id, -1);
    if (ctype_alpha($lastChar)) {
        $value = ord(strtoupper($lastChar)) - ord('A') + 10;
        $newId = substr($id, 0, -1) . $value;
    } else {
        $newId = $id;
    }
    
    if (!isset($normalizedStats[$newId])) {
        $normalizedStats[$newId] = ['cnt' => 0, 'last' => ''];
    }
    $normalizedStats[$newId]['cnt'] += $data['cnt'];
    if (strtotime($data['last']) > strtotime($normalizedStats[$newId]['last'])) {
        $normalizedStats[$newId]['last'] = $data['last'];
    }
}

ksort($normalizedStats);

foreach ($normalizedStats as $id => $data) {
    fwrite($output, $data['cnt'] . ' ' . $id . ' ' . $data['last'] . "\n");
}

fclose($output);
?>