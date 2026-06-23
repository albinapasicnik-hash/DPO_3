<?php

require_once 'task3.php';

$testDir = 'test/C';
$passed = $failed = 0;

echo "\n=== ТЕСТЫ ВАЛИДАТОРА ===\n\n";

foreach (glob($testDir . '/*.dat') as $datFile) {
    $ansFile = str_replace('.dat', '.ans', $datFile);
    if (!file_exists($ansFile)) continue;
    
    $input = file($datFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $expected = file($ansFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $actual = [];
    
    foreach ($input as $line) {
        $first = strpos($line, '<');
        $last = strrpos($line, '>');
        
        if ($first === false || $last === false) {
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
        }
        
        $actual[] = $result ? 'OK' : 'FAIL';
    }
    
    $expected = array_values(array_filter($expected, function($line) {
        return $line !== '';
    }));
    
    if ($actual == $expected) {
        $passed++;
        echo "YES " . basename($datFile, '.dat') . "\n";
    } else {
        $failed++;
        echo "NO " . basename($datFile, '.dat') . "\n";
        echo "  Ожидалось: " . implode(', ', $expected) . "\n";
        echo "  Получено:  " . implode(', ', $actual) . "\n";
    }
}

echo "\n=== РЕЗУЛЬТАТ ===\n";
echo "Пройдено: $passed\n";
echo "Провалено: $failed\n";
echo "Всего: " . ($passed + $failed) . "\n";
echo ($failed === 0 ? "УСПЕХ!\n" : "ОШИБКИ!\n");

?>