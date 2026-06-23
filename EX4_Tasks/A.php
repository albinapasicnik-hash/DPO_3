<?php

$input = trim(fgets(STDIN));

$protocols = ['https', 'http'];
$bestProtocol = '';
$bestDomain = '';
$bestContext = '';

foreach ($protocols as $protocol) {
    if (strpos($input, $protocol) !== 0) continue;
    
    $remaining = substr($input, strlen($protocol));
    
    if (preg_match('/^([a-z][a-z0-9\-]*[a-z]|[a-z])(ru|com)(.*)$/', $remaining, $matches)) {
        $domain = $matches[1] . $matches[2];
        $afterDomain = $matches[3];
        
        $context = '';
        if (!empty($afterDomain) && preg_match('/^[a-z]+$/', $afterDomain)) {
            $context = $afterDomain;
        } elseif (!empty($afterDomain)) {
            continue;
        }
        
        if (strlen($protocol) > strlen($bestProtocol) || 
            (strlen($protocol) == strlen($bestProtocol) && 
             (empty($bestDomain) || strlen($domain) < strlen($bestDomain)))) {
            $bestProtocol = $protocol;
            $bestDomain = $domain;
            $bestContext = $context;
        }
    }
}

$result = $bestProtocol . '://' . $bestDomain;
if (!empty($bestContext)) {
    $result .= '/' . $bestContext;
}

echo $result . "\n";
?>