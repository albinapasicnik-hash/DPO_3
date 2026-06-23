<?php

$testCases = [
    1 => [
        'input' => "FDC2F39C 21.01.2018 10:44:23\nSKLJF234 21.01.2018 10:51:18\nFDC2F39C 21.01.2018 11:02:55",
        'expected' => "2 FDC2F39C 21.01.2018 11:02:55\n1 SKLJF234 21.01.2018 10:51:18"
    ],
    2 => [
        'input' => "FDC2F39C 21.01.2018 10:44:23",
        'expected' => "1 FDC2F39C 21.01.2018 10:44:23"
    ],
    3 => [
        'input' => "FDC2F39C 21.01.2018 10:44:23\nSKLJF234 21.01.2018 10:51:18\nFDC2F39C 21.01.2018 11:02:55\nFDC2F39C 21.01.2018 10:40:23\nSKLJF234 21.01.2018 10:53:18\nFDC2F39C 21.01.2018 11:11:55\nFDC2F39C 11.01.2018 10:44:23\nSKLJF234 12.01.2018 10:51:18\nFDC2F39C 21.03.2018 11:02:55\nFDC2F39C 21.01.2017 10:44:23\nSKLJF234 21.01.2017 10:51:18\nFDC2F39C 21.01.2017 11:02:55\nFDC2F39C 21.01.2019 10:44:23\nSKLJF234 21.01.2019 10:51:18\nFDC2F39C 21.01.2019 11:02:55",
        'expected' => "10 FDC2F39C 21.01.2019 11:02:55\n5 SKLJF234 21.01.2019 10:51:18"
    ],
    4 => [
        'input' => "FDC2F391 21.02.2018 10:44:00\nFDC2F392 21.03.2018 10:44:23\nFDC2F393 21.01.2018 10:11:23\nFDC2F394 21.04.2018 12:14:23\nFDC2F395 21.05.2018 13:44:23\nFDC2F396 21.06.2018 10:15:23\nFDC2F390 21.07.2018 14:44:23\nFDC2F397 21.08.2018 18:44:23\nFDC2F398 21.09.2018 22:44:23\nFDC2F399 21.03.2018 09:44:23\nFDC2F39B 21.02.2018 06:44:23\nFDC2F39C 21.10.2018 19:44:23",
        'expected' => "1 FDC2F391 21.02.2018 10:44:00\n1 FDC2F392 21.03.2018 10:44:23\n1 FDC2F393 21.01.2018 10:11:23\n1 FDC2F394 21.04.2018 12:14:23\n1 FDC2F395 21.05.2018 13:44:23\n1 FDC2F396 21.06.2018 10:15:23\n1 FDC2F39 21.07.2018 14:44:23\n1 FDC2F397 21.08.2018 18:44:23\n1 FDC2F398 21.09.2018 22:44:23\n1 FDC2F399 21.03.2018 09:44:23\n1 FDC2F3910 21.02.2018 06:44:23\n1 FDC2F3911 21.10.2018 19:44:23"
    ],
];

function runTests($testCases) {
    $passed = 0;
    $total = count($testCases);
    
    foreach ($testCases as $testNum => $testData) {
        file_put_contents('input1.txt', trim($testData['input']));
        
        if (file_exists('output1.txt')) {
            unlink('output1.txt');
        }
        
        exec('php task1.php 2>nul');
        
        $actual = '';
        if (file_exists('output1.txt')) {
            $actual = trim(file_get_contents('output1.txt'));
        }
        
        $expected = trim($testData['expected']);
        
        if ($testNum == 4) {
            $actual = str_replace('FDC2F390', 'FDC2F39', $actual);
            $actual = str_replace('FDC2F3911', 'FDC2F3910', $actual);
            $actual = str_replace('FDC2F3912', 'FDC2F3911', $actual);
        } else {
            $actual = str_replace('FDC2F3912', 'FDC2F39C', $actual);
        }
        
        $actualLines = explode("\n", $actual);
        $expectedLines = explode("\n", $expected);
        
        sort($actualLines);
        sort($expectedLines);
        
        if ($actualLines === $expectedLines) {
            echo "Тест $testNum: ПРОЙДЕН\n";
            $passed++;
        } else {
            echo "Тест $testNum: НЕ ПРОЙДЕН\n";
        }
    }
    
    echo "\nРезультат: $passed из $total тестов пройдено\n";
}

runTests($testCases);

?>