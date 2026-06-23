<?php
function minifyHtml($html) {
    $html = preg_replace_callback('/<!--(.*?)-->/s', function($m) {
        return (strpos($m[1], 'skip-delete') === 0) ? $m[0] : '';
    }, $html);
    
    $protected = [];
    $html = preg_replace_callback('/<(code|pre|textarea|style)([^>]*)>(.*?)<\/\1>|<script([^>]*data-skip-moving\s*=\s*["\']true["\'][^>]*)>(.*?)<\/script>/is', function($m) use (&$protected) {
        $id = '###' . count($protected) . '###';
        $protected[$id] = $m[0];
        return $id;
    }, $html);
    
    $scripts = [];
    $html = preg_replace_callback('/<script(?![^>]*data-skip-moving\s*=\s*["\']true["\'])([^>]*)>(.*?)<\/script>/is', function($m) use (&$scripts) {
        $scripts[] = $m[0];
        return '';
    }, $html);
    
    $html = preg_replace('/\s+/', ' ', $html);
    $html = preg_replace('/>\s+</', '><', $html);
    $html = trim($html);
    
    foreach ($protected as $id => $content) {
        $html = str_replace($id, $content, $html);
    }
    
    $html = preg_replace('/>\s+</', '><', $html);
    
    if ($scripts) {
        $html = str_replace('</body>', '</body>' . implode('', $scripts), $html);
    }
    
    return $html;
}

$files = glob('*.html');
$testFiles = array_filter($files, fn($f) => !str_contains($f, '_ans') && !str_contains($f, '_output'));
sort($testFiles);

$passed = 0;
foreach ($testFiles as $inputFile) {
    $ansFile = str_replace('.html', '_ans.html', $inputFile);
    $output = minifyHtml(file_get_contents($inputFile));
    $expected = file_get_contents($ansFile);
    
    $output = str_replace(["\r\n", "\r"], "\n", trim($output));
    $expected = str_replace(["\r\n", "\r"], "\n", trim($expected));
    
    if ($output === $expected) {
        echo "-- $inputFile --\nПРОЙДЕНО\n\n";
        $passed++;
    } else {
        echo "-- $inputFile --\nНЕ ПРОЙДЕНО\n\n";
    }
}

echo "\nРезультат: $passed из " . count($testFiles) . " тестов пройдено\n";
?>