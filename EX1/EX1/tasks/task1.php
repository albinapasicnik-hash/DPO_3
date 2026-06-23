<?php
$input = file_get_contents('input1.txt');
$lines = explode("\n", trim($input));

$lines = array_filter($lines, function($line) {
    return trim($line) !== '';
});
$lines = array_values($lines);

$index = 0;
$n = (int)$lines[$index++];
$bets = [];

for ($i = 0; $i < $n; $i++) {
    $parts = explode(' ', trim($lines[$index++]));
    $bets[] = [
        'game_id' => (int)$parts[0],
        'amount' => (int)$parts[1],
        'result' => trim($parts[2])
    ];
}

$m = (int)$lines[$index++];
$games = [];

for ($i = 0; $i < $m; $i++) {
    $parts = explode(' ', trim($lines[$index++]));
    $game_id = (int)$parts[0];
    $games[$game_id] = [
        'left_coef' => (float)$parts[1],
        'right_coef' => (float)$parts[2],
        'draw_coef' => (float)$parts[3],
        'result' => trim($parts[4])
    ];
}

$balance = 0;

foreach ($bets as $bet) {
    $game_id = $bet['game_id'];
    $amount = $bet['amount'];
    $bet_result = $bet['result'];
    
    if (!isset($games[$game_id])) {
        $balance -= $amount;
        continue;
    }
    
    $game = $games[$game_id];
    $actual_result = $game['result'];
    
    if ($bet_result === $actual_result) {
        $coef = match (trim($actual_result)) {
            'L' => $game['left_coef'],
            'R' => $game['right_coef'],
            'D' => $game['draw_coef'],
            default => 0
        };
        $balance += $amount * $coef - $amount;
    } else {
        $balance -= $amount;
    }
}

file_put_contents('output1.txt', $balance);
?>