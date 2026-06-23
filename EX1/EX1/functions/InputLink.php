<?php
require_once __DIR__ . '/ReplaceLink.php';

$temp_link = '';
$result = '';
$error = '';

if (isset($_POST['submit'])) {
    $temp_link = $_POST['ssylka'];
    
    if (!empty($temp_link)) {

        $rezultat = replace_link($temp_link);
        
        if ($rezultat != false) {
            $result = $rezultat;
        } else {
            $error = 'Что-то не так со ссылкой. Проверь формат!';
        }
    } else {
        $error = 'Поле пустое';
    }
}
?>