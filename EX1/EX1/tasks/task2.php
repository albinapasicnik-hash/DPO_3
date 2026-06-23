<?php

function expandIPv6($short) {
    $parts = explode(':', $short);
    
    $doubleColon = false;
    $doubleColonIndex = -1;
    
    for ($i = 0; $i < count($parts); $i++) {
        if ($parts[$i] === '') {
            if (!$doubleColon) {
                $doubleColon = true;
                $doubleColonIndex = $i;
            }
        }
    }
    
    if ($doubleColon) {
        $beforeCount = $doubleColonIndex;
        $afterCount = count($parts) - $doubleColonIndex - 1;
        
        $missingCount = 8 - ($beforeCount + $afterCount);
        
        $expandedParts = [];
        
        for ($i = 0; $i < $beforeCount; $i++) {
            $expandedParts[] = $parts[$i];
        }
        
        for ($i = 0; $i < $missingCount; $i++) {
            $expandedParts[] = '0';
        }
        
        for ($i = $doubleColonIndex + 1; $i < count($parts); $i++) {
            $expandedParts[] = $parts[$i];
        }
        
        $parts = $expandedParts;
    }
    
    $fullParts = [];
    foreach ($parts as $part) {
        if ($part === '') {
            $part = '0';
        }
        
        $fullPart = str_pad($part, 4, '0', STR_PAD_LEFT);
        $fullParts[] = $fullPart;
    }
    
    while (count($fullParts) < 8) {
        $fullParts[] = '0000';
    }
    
    return implode(':', $fullParts);
}

$input = fopen('input2.txt', 'r') ?: STDIN;
$output = fopen('output2.txt', 'w') ?: STDOUT;

$addresses = [];

while (($line = fgets($input)) !== false) {
    $line = trim($line);
    if ($line !== '') {
        $addresses[] = $line;
    }
}

foreach ($addresses as $short) {
    $full = expandIPv6($short);
    fwrite($output, $full . "\n");
}

fclose($input);
fclose($output);

?>