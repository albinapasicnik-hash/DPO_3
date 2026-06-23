<?php
$input = file_get_contents('input.txt');
$lines = explode("\n", trim($input));
$n = (int)$lines[0];

$output = '';

for ($i = 1; $i <= $n; $i++) {
    if (empty($lines[$i])) continue;
    
    preg_match(
        '/(\d{2}\.\d{2}\.\d{4}_\d{2}:\d{2}:\d{2}) ([+-]?\d+) (\d{2}\.\d{2}\.\d{4}_\d{2}:\d{2}:\d{2}) ([+-]?\d+)/',
        $lines[$i],
        $matches
    );
    
    if (count($matches) < 5) continue;
    
    $departure_local_str = str_replace('_', ' ', $matches[1]);
    $departure_tz = (int)$matches[2];
    $arrival_local_str = str_replace('_', ' ', $matches[3]);
    $arrival_tz = (int)$matches[4];
    
    $departure_utc = new DateTime($departure_local_str, new DateTimeZone("Etc/GMT" . ($departure_tz >= 0 ? "-" . $departure_tz : "+" . abs($departure_tz))));
    $arrival_utc = new DateTime($arrival_local_str, new DateTimeZone("Etc/GMT" . ($arrival_tz >= 0 ? "-" . $arrival_tz : "+" . abs($arrival_tz))));
    
    $departure_utc->setTimezone(new DateTimeZone("UTC"));
    $arrival_utc->setTimezone(new DateTimeZone("UTC"));
    
    $diff = $arrival_utc->getTimestamp() - $departure_utc->getTimestamp();
    
    $output .= $diff . "\n";
}

file_put_contents('output.txt', $output);
echo $output;
?>