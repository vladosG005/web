<?php
$newsArr = $news->getNews();
if (!$newsArr) {
    $errMsg = "Произошла ошибка при выводе новостной ленты";
}
else {
    $newsCount = count($newsArr);
    echo '<pre>Найдено новостей: ' . $newsCount . '</pre>';
    for ($i = 0; $i < $newsCount; $i++) {
        $new = $newsArr[$i];
        echo '<h2>' . $new['title'] . '</h2>';
        echo '<h3>' . $new['category'] . '</h3>';
        echo '<p>' . $new['description'] . '</p>';
        echo '<p>Источник: ' . $new['source'] . '</p>';
        echo '<p>' . date('d.m.Y, G:i', $new['datetime']) . '</p>';
    }
}
