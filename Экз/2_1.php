/*дана строка в html удалить все теги кроме тегов заголовков */

<?php
$string = '<h1>Заголовок</h1><h1><p>Пример</p></h1>';
$pattern = '<h1><h2><h3><h4><h5><h6>';
$temp = strip_tags($string, $pattern);
echo $temp;
?>