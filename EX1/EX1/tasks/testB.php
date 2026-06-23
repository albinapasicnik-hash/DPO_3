<?php
// test_ipv6.php - минималистичный тестовый раннер для IPv6

// Подключаем функцию из основного скрипта
require_once 'task2.php'; // предполагаем, что основной код в script.php

$testDir = 'test/B';
$passed = 0;
$failed = 0;

echo "\n=== ТЕСТИРОВАНИЕ РАСШИРЕНИЯ IPv6 АДРЕСОВ ===\n\n";

// Получаем все .dat файлы
$datFiles = glob($testDir . '/*.dat');
sort($datFiles);

foreach ($datFiles as $datFile) {
    $testName = pathinfo($datFile, PATHINFO_FILENAME);
    $ansFile = $testDir . '/' . $testName . '.ans';
    
    if (!file_exists($ansFile)) {
        continue;
    }
    
    // Читаем входные данные (может быть несколько адресов в файле)
    $input = file_get_contents($datFile);
    $shortAddresses = array_filter(array_map('trim', explode("\n", $input)));
    
    // Читаем ожидаемые результаты
    $expected = array_filter(array_map('trim', explode("\n", file_get_contents($ansFile))));
    
    // Расширяем адреса
    $actual = [];
    foreach ($shortAddresses as $short) {
        $actual[] = expandIPv6($short);
    }
    
    // Сравниваем
    $testPassed = ($actual == $expected);
    
    if ($testPassed) {
        echo " $testName: ПРОЙДЕН\n";
        $passed++;
    } else {
        echo " $testName: НЕ ПРОЙДЕН\n";
        echo "  Входные адреса:\n";
        foreach ($shortAddresses as $addr) {
            echo "    $addr\n";
        }
        echo "  Ожидалось:\n";
        foreach ($expected as $addr) {
            echo "    $addr\n";
        }
        echo "  Получено:\n";
        foreach ($actual as $addr) {
            echo "    $addr\n";
        }
        $failed++;
    }
}

echo "\n=== РЕЗУЛЬТАТ ===\n";
echo "Пройдено: $passed\n";
echo "Провалено: $failed\n";
echo "Всего: " . ($passed + $failed) . "\n\n";

if ($failed === 0) {
    echo "ВСЕ ТЕСТЫ ПРОЙДЕНЫ!\n";
} else {
    echo "ЕСТЬ ОШИБКИ!\n";
}
?>