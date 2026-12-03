<?php
// Счётчик посещений: для нового посетителя начинаем с нуля.
$visitCounter = 0;

if (isset($_COOKIE['visitCounter'])) {
    $visitCounter = (int) $_COOKIE['visitCounter'];
}

$visitCounter++;

// Последнее посещение до текущего запроса.
$lastVisit = '';
if (isset($_COOKIE['lastVisit']) && $_COOKIE['lastVisit'] !== '') {
    $lastVisit = date('d-m-Y H:i:s', (int) $_COOKIE['lastVisit']);
}

$cookieExpires = time() + 60 * 60 * 24 * 30;

// Счётчик обновляем при каждом запросе, иначе F5 не увеличивал бы число визитов.
setcookie('visitCounter', (string) $visitCounter, [
    'expires' => $cookieExpires,
    'path' => '/',
    'httponly' => true,
    'samesite' => 'Lax',
]);

// Отметку последнего посещения обновляем не чаще одного раза в день.
if (!isset($_COOKIE['lastVisit']) || date('d-m-Y', (int) $_COOKIE['lastVisit']) != date('d-m-Y')) {
    setcookie('lastVisit', (string) time(), [
        'expires' => $cookieExpires,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}
