<?php

$testDir = 'test/A';
$passed = 0;
$failed = 0;

echo "\n=== АВТОМАТИЧЕСКИЙ ЗАПУСК ТЕСТОВ ===\n";

if (!is_dir($testDir)) {
    die("Ошибка: Папка '$testDir' не найдена!\n");
}

$datFiles = glob($testDir . '/*.dat');
sort($datFiles);

foreach ($datFiles as $file) {
    $baseName = pathinfo($file, PATHINFO_FILENAME);
    $ansFile = $testDir . '/' . $baseName . '.ans';
    
    if (!file_exists($ansFile)) {
        echo "[$baseName] ПРОПУЩЕН (нет .ans)\n";
        continue;
    }
    
    copy($file, 'input1.txt');
    
    include 'task1.php';
    
    $actual = file_exists('output1.txt') ? trim(file_get_contents('output1.txt')) : '';
    $expected = trim(file_get_contents($ansFile));
    
    if ($actual === $expected) {
        echo "[$baseName] ПРОЙДЕН (результат: $actual)\n";
        $passed++;
    } else {
        echo "[$baseName] НЕ ПРОЙДЕН\n";
        echo "  Ожидалось: '$expected'\n";
        echo "  Получено:  '$actual'\n";
        $failed++;
    }
    
    // Очистка
    @unlink('input1.txt');
    @unlink('output1.txt');
}

echo "\n=== РЕЗУЛЬТАТ ===\n";
echo "Пройдено: $passed\n";
echo "Провалено: $failed\n";
echo "Всего: " . ($passed + $failed) . "\n";

if ($failed === 0) {
    echo "ВСЕ ТЕСТЫ ПРОЙДЕНЫ\n";
} else {
    echo "ЕСТЬ ПРОВАЛЕННЫЕ ТЕСТЫ\n";
}
?>