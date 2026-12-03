<?php
declare(strict_types=1);

date_default_timezone_set('Asia/Qyzylorda');

// Страница динамическая: запрещаем браузеру показывать старую копию.
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

// Имя файла журнала. Сам файл хранится в папке log.
define('PATH_LOG', 'path.log');

include __DIR__ . '/inc/log.inc.php';
include __DIR__ . '/inc/cookie.inc.php';
include __DIR__ . '/inc/headers.inc.php';

$lastVisitDisplay = $lastVisit !== '' ? $lastVisit : 'нет данных';
?>
<!DOCTYPE html>
<html lang="ru">

<head>
  <title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></title>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link rel="stylesheet" type="text/css" href="inc/style.css" />
</head>

<body>

  <div id="header">
    <!-- Верхняя часть страницы -->
    <img src="logo.svg" width="187" height="29" alt="Супер-мега сайт" class="logo" />
    <span class="slogan">обо всём сразу</span>
    <!-- Верхняя часть страницы -->
  </div>

  <div class="visit-info">
    <?php if ($isFirstVisit): ?>
      <strong>Спасибо, что зашли на огонек</strong>
    <?php else: ?>
      Вы зашли к нам <strong><?= $visitCounter ?></strong>-й раз.<br />
      Последнее посещение: <?= htmlspecialchars($lastVisitDisplay, ENT_QUOTES, 'UTF-8') ?>
    <?php endif; ?>
  </div>

  <div id="content">
    <!-- Заголовок -->
    <h1><?= htmlspecialchars($header, ENT_QUOTES, 'UTF-8') ?></h1>
    <!-- Заголовок -->
    <!-- Область основного контента -->
    <?php include __DIR__ . '/inc/routing.inc.php'; ?>
    <!-- Область основного контента -->
  </div>
  <div id="nav">
    <!-- Навигация -->
    <h2>Навигация по сайту</h2>
    <ul>
      <li><a href="index.php">Домой</a></li>
      <li><a href="index.php?id=contact">Контакты</a></li>
      <li><a href="index.php?id=about">О нас</a></li>
      <li><a href="index.php?id=info">Информация</a></li>
      <li><a href="index.php?id=gbook">Гостевая книга</a></li>
      <li><a href="index.php?id=log">Журнал посещений</a></li>
    </ul>
    <!-- Навигация -->
  </div>
  <div id="footer">
    <!-- Нижняя часть страницы -->
    &copy; Супер-мега сайт, 2000 &ndash; <?= date('Y') ?>
    <!-- Нижняя часть страницы -->
  </div>
</body>

</html>
