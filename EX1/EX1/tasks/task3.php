<?php

function validateString($value, $n, $m) {
    $len = strlen($value);
    return $len >= $n && $len <= $m;
}

function validateNumber($value, $n, $m) {
    if (preg_match('/^-?\d+$/', $value)) {
        $num = intval($value);
        return $num >= $n && $num <= $m;
    }
    return false;
}

function validatePhone($value) {
    $pattern = '/^\+7 \(\d{3}\) \d{3}-\d{2}-\d{2}$/';
    return preg_match($pattern, $value) === 1;
}

function validateDateTime($value) {
    $parts = explode(' ', $value);
    if (count($parts) != 2) {
        return false;
    }
    
    $datePart = $parts[0];
    $timePart = $parts[1];
    
    if (!preg_match('/^\d{1,2}:\d{2}$/', $timePart)) {
        return false;
    }
    
    $timeParts = explode(':', $timePart);
    $hour = (int)$timeParts[0];
    $minute = (int)$timeParts[1];
    
    if ($hour < 0 || $hour > 23 || $minute < 0 || $minute > 59) {
        return false;
    }
    
    $dateParts = explode('.', $datePart);
    if (count($dateParts) != 3) {
        return false;
    }
    
    $day = (int)$dateParts[0];
    $month = (int)$dateParts[1];
    $year = (int)$dateParts[2];
    
    if ($year < 1000 || $year > 9999) {
        return false;
    }
    
    if ($month < 1 || $month > 12) {
        return false;
    }
    
    $maxDays = [31, 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31];
    
    if ($month == 2) {
        $isLeap = ($year % 4 == 0 && ($year % 100 != 0 || $year % 400 == 0));
        if ($isLeap) {
            $maxDays[1] = 29;
        }
    }
    
    if ($day < 1 || $day > $maxDays[$month - 1]) {
        return false;
    }
    
    return true;
}

function validateEmail($value) {
    if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
        return false;
    }
    
    $parts = explode('@', $value);
    if (count($parts) != 2) {
        return false;
    }
    
    $name = $parts[0];
    $nameLen = strlen($name);
    
    if ($nameLen < 4 || $nameLen > 30) {
        return false;
    }
    
    if ($name[0] === '_') {
        return false;
    }
    
    if (!preg_match('/^[a-zA-Z0-9_]+$/', $name)) {
        return false;
    }
    
    $domainParts = explode('.', $parts[1]);
    if (count($domainParts) != 2) {
        return false;
    }
    
    $domainName = $domainParts[0];
    $domainTld = $domainParts[1];
    
    $domainNameLen = strlen($domainName);
    if ($domainNameLen < 2 || $domainNameLen > 30) {
        return false;
    }
    
    if (!preg_match('/^[a-zA-Z]+$/', $domainName)) {
        return false;
    }
    
    $tldLen = strlen($domainTld);
    if ($tldLen < 2 || $tldLen > 10) {
        return false;
    }
    
    if (!preg_match('/^[a-z]+$/', $domainTld)) {
        return false;
    }
    
    return true;
}

$input = fopen('input4.txt', 'r') ?: STDIN;
$output = fopen('output4.txt', 'w') ?: STDOUT;

while (($line = fgets($input)) !== false) {
    $line = rtrim($line, "\r\n");
    if ($line === '') continue;
    
    $first = strpos($line, '<');
    $last = strrpos($line, '>');
    
    if ($first === false || $last === false || $last <= $first) {
        continue;
    }
    
    $value = substr($line, $first + 1, $last - $first - 1);
    $remaining = trim(substr($line, $last + 1));
    
    $parts = explode(' ', $remaining);
    $type = $parts[0];
    
    $result = false;
    
    switch ($type) {
        case 'S':
            $n = isset($parts[1]) ? intval($parts[1]) : 0;
            $m = isset($parts[2]) ? intval($parts[2]) : 0;
            $result = validateString($value, $n, $m);
            break;
            
        case 'N':
            $n = isset($parts[1]) ? intval($parts[1]) : 0;
            $m = isset($parts[2]) ? intval($parts[2]) : 0;
            $result = validateNumber($value, $n, $m);
            break;
            
        case 'P':
            $result = validatePhone($value);
            break;
            
        case 'D':
            $result = validateDateTime($value);
            break;
            
        case 'E':
            $result = validateEmail($value);
            break;
        
        default:
            $result = false;
    }
    
    fwrite($output, ($result ? 'OK' : 'FAIL') . "\n");
}

fclose($input);
fclose($output);

?>