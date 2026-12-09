<?php
$newsArr = $news->getNews();
if (!$newsArr) {
    $errMsg = "Произошла ошибка при выводе новостной ленты";
}
else {
    $newsCount = count($newsArr);
    echo '<pre>Найдено новостей: ' . $newsCount . '</pre>';
    for ($i = 0; $i < $newsCount; $i++) {
        var_dump($newsArr[$i]);
    }
}
