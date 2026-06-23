<?php

function ipToInt($ip) {
    $parts = explode('.', $ip);
    return ($parts[0] << 24) | ($parts[1] << 16) | ($parts[2] << 8) | $parts[3];
}

function intToIp($num) {
    return (($num >> 24) & 0xFF) . '.' .
           (($num >> 16) & 0xFF) . '.' .
           (($num >> 8) & 0xFF) . '.' .
           ($num & 0xFF);
}

function bitsToMask($bits) {
    if ($bits == 0) return 0;
    if ($bits == 32) return 0xFFFFFFFF;
    $m = 0;
    for ($i = 0; $i < $bits; $i++) {
        $m = ($m << 1) | 1;
    }
    return ($m << (32 - $bits)) & 0xFFFFFFFF;
}

$line = trim(fgets(STDIN));
list($n, $k) = explode(' ', $line);

$nums = [];
for ($i = 0; $i < $n; $i++) {
    $nums[] = ipToInt(trim(fgets(STDIN)));
}

for ($bits = 0; $bits <= 32; $bits++) {
    $mask = bitsToMask($bits);
    $networks = [];
    foreach ($nums as $num) {
        $networks[$num & $mask] = true;
    }
    if (count($networks) == $k) {
        echo intToIp($mask) . "\n";
        exit;
    }
}