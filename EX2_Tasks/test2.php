<?php

$testCases = [
    1 => [
        'input' => "A 1\nB 2\nC 3\nD 4",
        'ids' => ['A', 'B', 'C', 'D'],
        'weights' => [1, 2, 3, 4]
    ],
    2 => [
        'input' => "sdfgs 5\nghkig 4\nqweq 2\ncvn 10\nsdhfgh 15\nd 100\ndsfgs 44\newwe 23",
        'ids' => ['sdfgs', 'ghkig', 'qweq', 'cvn', 'sdhfgh', 'd', 'dsfgs', 'ewwe'],
        'weights' => [5, 4, 2, 10, 15, 100, 44, 23]
    ],
    3 => [
        'input' => "a 10",
        'ids' => ['a'],
        'weights' => [10]
    ],
    4 => [
        'input' => "a 10\nb 10",
        'ids' => ['a', 'b'],
        'weights' => [10, 10]
    ],
    5 => [
        'input' => "a 1\nb 1\nc 1\nd 1\ne 1",
        'ids' => ['a', 'b', 'c', 'd', 'e'],
        'weights' => [1, 1, 1, 1, 1]
    ],
    6 => [
        'input' => "aad 2\nasdfa 3\nssd 10\nsdgsd 99\nffhfd 15\nsss 66\ndscy 50\nkklkl 33\noit 7\nddd 33\ndsa 3\nppl 56\nieiru 23\norof 35\nssdv 8",
        'ids' => ['aad', 'asdfa', 'ssd', 'sdgsd', 'ffhfd', 'sss', 'dscy', 'kklkl', 'oit', 'ddd', 'dsa', 'ppl', 'ieiru', 'orof', 'ssdv'],
        'weights' => [2, 3, 10, 99, 15, 66, 50, 33, 7, 33, 3, 56, 23, 35, 8]
    ],
];

function runTests($testCases) {
    $passed = 0;
    $total = count($testCases);
    
    foreach ($testCases as $testNum => $testData) {
        file_put_contents('input2.txt', trim($testData['input']));
        
        if (file_exists('output2.txt')) {
            unlink('output2.txt');
        }
        
        exec('php task2.php 2>nul');
        
        $actual = '';
        if (file_exists('output2.txt')) {
            $actual = trim(file_get_contents('output2.txt'));
        }
        
        $result = [];
        $actualLines = explode("\n", $actual);
        foreach ($actualLines as $line) {
            $line = trim($line);
            if (empty($line)) continue;
            $parts = explode(' ', $line);
            if (count($parts) >= 2) {
                $result[$parts[0]] = (float)$parts[1];
            }
        }
        
        $totalWeight = array_sum($testData['weights']);
        
        $testPassed = true;
        for ($i = 0; $i < count($testData['ids']); $i++) {
            $id = $testData['ids'][$i];
            $weight = $testData['weights'][$i];
            $expectedShare = $weight / $totalWeight;
            $actualShare = isset($result[$id]) ? $result[$id] : 0;
            
            $error = abs($expectedShare - $actualShare);
            if ($error > 0.05) {
                $testPassed = false;
                break;
            }
        }
        
        if ($testPassed) {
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