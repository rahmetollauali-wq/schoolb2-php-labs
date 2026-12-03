<?php
$title = 'Главная страница';
$header = 'Добро пожаловать на наш сайт!';

$idParam = $_GET['id'] ?? '';
$id = is_string($idParam) ? strtolower(strip_tags(trim($idParam))) : '';

// Инициализация заголовков страницы
switch ($id) {
    case 'contact':
        $title = 'Контакты';
        $header = 'Обратная связь';
        break;
    case 'about':
        $title = 'О нас';
        $header = 'О нашем сайте';
        break;
    case 'info':
        $title = 'Информация';
        $header = 'Информация';
        break;
    case 'log':
        $title = 'Журнал посещений';
        $header = 'Журнал посещений';
        break;
    case 'gbook':
        $title = 'Гостевая книга';
        $header = 'Наша гостевая книга';
        break;
}
