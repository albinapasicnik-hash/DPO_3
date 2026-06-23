/*дана строка в html удалить все теги кроме тегов заголовков */

<?php
$string = '<h1>Заголовок</h1><h1><p>Пример</p></h1>';
$x = str_split($string, $lenght = 1);
$count = count($x);
for( $i = 0; $i < $count; $i++){
        if($x[$i] == '<' && ($x[$i+1] == 'h' or (($x[$i+1] == '/') && $x[$i+2] == 'h'))){
            continue;
        }
        if($x[$i] == '<' && ($x[$i+1] != 'h' or (($x[$i+1] != '/') && $x[$i+2] != 'h'))){
            $x[$i] == '';
            $x[$i + 1] == '';
            $x[$i - 1] == '';
        }
        if($x[$i] != '<'){
            continue;
        }
    }
    $x = implode($x);
    echo $x;
?>



