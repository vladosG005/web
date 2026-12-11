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
        echo '<article>' .
             '<h2>' . $new['title'] . '</h2>' .
             '<span>' . $new['category'] . '</span>' .
             '<p>' . $new['description'] . '</p>' .
             '<span>Источник: <cite>' . $new['source'] . '</cite></span><br>' .
             '<time>' . date('d.m.Y, G:i', $new['datetime']) . '</time><br>' .
             '<a href="?id=' . $new['id'] . '">Удалить</a>' .
             '</article>';
    }
}
