<?php
// Счётчик посещений: для нового посетителя начинаем с нуля.
$isFirstVisit = !isset($_COOKIE['visitCounter']);
$visitCounter = 0;

if (isset($_COOKIE['visitCounter'])) {
    $visitCounter = (int) $_COOKIE['visitCounter'];
}

// Последнее посещение до текущего запроса.
$lastVisit = '';
$lastVisitTimestamp = 0;
if (isset($_COOKIE['lastVisit']) && $_COOKIE['lastVisit'] !== '') {
    $lastVisitTimestamp = (int) $_COOKIE['lastVisit'];
    $lastVisit = date('d-m-Y H:i:s', $lastVisitTimestamp);
}

$cookieExpires = time() + 60 * 60 * 24 * 30;

// Новый визит — это первый заход за день. Переходы по меню и F5
// в течение дня не увеличивают счётчик и не перезаписывают cookie.
if ($lastVisitTimestamp === 0 || date('d-m-Y', $lastVisitTimestamp) !== date('d-m-Y')) {
    $visitCounter++;

    setcookie('visitCounter', (string) $visitCounter, [
        'expires' => $cookieExpires,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    setcookie('lastVisit', (string) time(), [
        'expires' => $cookieExpires,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}
