<?php
$testDir = __DIR__ . '/A';
$scriptFile = __DIR__ . '/task1.php';

echo "ТЕСТИРОВАНИЕ ЗАДАНИЯ A\n";
echo "======================\n\n";

if (!is_dir($testDir)) {
    die("Ошибка: папка A не найдена\n");
}

if (!file_exists($scriptFile)) {
    die("Ошибка: файл task1.php не найден\n");
}

$testFiles = glob("$testDir/*.dat");
$passed = 0;
$total = 0;

foreach ($testFiles as $datFile) {
    $total++;
    $testNum = basename($datFile, '.dat');
    $ansFile = "$testDir/$testNum.ans";
    
    if (!file_exists($ansFile)) {
        echo "Тест $testNum: ans файл не найден\n\n";
        continue;
    }
    
    $input = file_get_contents($datFile);
    file_put_contents('input.txt', $input);
    
    $expected = trim(file_get_contents($ansFile));
    
    exec("php $scriptFile 2>&1", $output, $returnCode);
    $output = trim(implode("\n", $output));
    
    if ($output === $expected) {
        echo "Тест $testNum: УСПЕШНО\n";
        $passed++;
    } else {
        echo "Тест $testNum: НЕУДАЧА\n";
        echo "  Ожидалось: $expected\n";
        echo "  Получено: $output\n";
    }
    echo "\n";
}

echo "======================\n";
echo "РЕЗУЛЬТАТ: $passed из $total тестов пройдено\n";
?>