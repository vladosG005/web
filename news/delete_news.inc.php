<?php
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT,
                   ['options' => ['min_range' => 1]]);
if ($id) {
    if ($news->deleteNews($id)) {
        header("Location: news.php");
        exit;
    }
    else {
        $errMsg = "Произошла ошибка при удалении новости";
    }
}
else {
    header("Location: news.php");
    exit;
}