<?php
$testDir = __DIR__ . '/B';
$scriptFile = __DIR__ . '/task2.php';

echo "ТЕСТИРОВАНИЕ ЗАДАНИЯ B\n";
echo "======================\n\n";

if (!is_dir($testDir)) {
    die("Ошибка: папка B не найдена\n");
}

if (!file_exists($scriptFile)) {
    die("Ошибка: файл task2.php не найден\n");
}

$testFiles = glob("$testDir/*_sections.xml");
$passed = 0;
$total = 0;

foreach ($testFiles as $sectionsFile) {
    $total++;
    preg_match('/(\d+)_sections\.xml/', basename($sectionsFile), $matches);
    $testNum = $matches[1];
    
    $productsFile = "$testDir/{$testNum}_products.xml";
    $resultFile = "$testDir/{$testNum}_result.xml";
    
    if (!file_exists($productsFile)) {
        echo "Тест $testNum: products файл не найден\n\n";
        continue;
    }
    
    if (!file_exists($resultFile)) {
        echo "Тест $testNum: result файл не найден\n\n";
        continue;
    }
    
    copy($sectionsFile, 'sections.xml');
    copy($productsFile, 'products.xml');
    
    $expected = file_get_contents($resultFile);
    $expected = preg_replace('/\s+/', '', $expected);
    
    exec("php $scriptFile 2>&1", $output, $returnCode);
    $output = implode("\n", $output);
    $output = preg_replace('/\s+/', '', $output);
    
    if ($output === $expected) {
        echo "Тест $testNum: УСПЕШНО\n";
        $passed++;
    } else {
        echo "Тест $testNum: НЕУДАЧА\n";
    }
    echo "\n";
}

echo "======================\n";
echo "РЕЗУЛЬТАТ: $passed из $total тестов пройдено\n";

unlink('sections.xml');
unlink('products.xml');
?>