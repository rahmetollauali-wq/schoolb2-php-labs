# Разбор кода простыми словами

## 1. Cookie: считаем визиты

Файл `inc/cookie.inc.php` подключается в самом начале `index.php`, до вывода HTML.
Это важно: `setcookie()` добавляет заголовок `Set-Cookie`, а заголовки нельзя
отправлять после того, как браузер получил хоть один символ HTML.

Упрощённая логика:

```php
$isFirstVisit = !isset($_COOKIE['visitCounter']); // самый первый запрос?
$visitCounter = 0;                         // значение по умолчанию
if (isset($_COOKIE['visitCounter'])) {     // cookie уже приходила?
    $visitCounter = (int) $_COOKIE['visitCounter'];
}

$lastVisit = '';
$lastVisitTimestamp = 0;
if (isset($_COOKIE['lastVisit'])) {        // была ли предыдущая дата?
    $lastVisitTimestamp = (int) $_COOKIE['lastVisit'];
    $lastVisit = date('d-m-Y H:i:s', $lastVisitTimestamp);
}

// Новый визит — только первый заход за день
if ($lastVisitTimestamp === 0 || date('d-m-Y', $lastVisitTimestamp) !== date('d-m-Y')) {
    $visitCounter++;                       // +1 один раз в день

    setcookie('visitCounter', (string) $visitCounter, [
        'expires' => time() + 60 * 60 * 24 * 30,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    setcookie('lastVisit', (string) time(), [
        'expires' => time() + 60 * 60 * 24 * 30,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}
```

`(int)` защищает от строки вроде `abc` в cookie. `HttpOnly` не даёт JavaScript
прочитать cookie, `SameSite=Lax` уменьшает риск CSRF.

### Почему счётчик не растёт при каждом клике

Увеличение и запись cookie находятся внутри условия «новый день». Поэтому
при переходах по меню и нажатии `F5` в течение дня не меняются ни число,
ни cookie. Счётчик увеличится только на следующий день.

`$isFirstVisit` нужен только для текста: приветствие «Спасибо, что зашли»
показывается один раз, а при повторном запросе выводится число из cookie.
Поэтому после `F5` видно «Вы зашли к нам 1-й раз», и это число не растёт.

Если увеличивать `visitCounter` при каждом запросе, число будет расти на каждой
странице: 24, 25, 26… Именно это и было ошибкой в первой версии.

### Условие «раз в день»

```php
if ($lastVisitTimestamp === 0 || date('d-m-Y', $lastVisitTimestamp) !== date('d-m-Y')) {
    // ...
}
```

`time()` — текущая временная метка в секундах. `date('d-m-Y', ...)` сравнивает
только дату, без времени, поэтому отметка обновляется один раз в сутки.
Проверка `$lastVisitTimestamp === 0` нужна для самого первого захода, когда
cookie `lastVisit` ещё не существует.

## 2. Журнал: одна строка на один запрос

Файл `inc/log.inc.php`:

```php
$dt = date('d-m-Y H:i:s');                  // когда
$page = $_SERVER['REQUEST_URI'] ?? '/';      // куда зашёл пользователь
$ref = $_SERVER['HTTP_REFERER'] ?? '';       // откуда пришёл

$path = $dt . '|' . $page . '|' . $ref . PHP_EOL;
file_put_contents($logFile, $path, FILE_APPEND | LOCK_EX);
```

- `REQUEST_URI` — путь и параметры, например `/index.php?id=about`.
- `HTTP_REFERER` — предыдущая страница. Может быть пустым: браузер не обязан
  передавать этот заголовок.
- `PHP_EOL` — перевод строки.
- `FILE_APPEND` — дописать в конец, а не перезаписать файл.
- `LOCK_EX` — блокировка, чтобы два одновременных запроса не перемешали строки.

`PATH_LOG` — только имя файла (`path.log`). Папка `log` вычисляется от каталога
проекта, поэтому журнал всегда лежит в `log/path.log`, даже если запустить сайт
из другого места.

Страница `index.php?id=log` сама себя не записывает:

```php
$currentId = $_GET['id'] ?? '';
if (is_string($currentId) && strtolower($currentId) === 'log') {
    return;
}
```

Без этой проверки каждый `F5` на странице журнала добавлял бы в него новую
строку, и журнал бы бесконечно рос от собственного просмотра.

## 3. Вывод журнала

Файл `inc/view-log.inc.php`:

```php
if (!is_file($logFile)) {
    echo '<p>Журнал пока пуст.</p>';
    return;
}

$lines = file($logFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
$lines = array_reverse($lines);             // сначала новые записи

foreach ($lines as $line) {
    [$dt, $page, $ref] = explode('|', $line, 3);
    // htmlspecialchars() обязателен: данные пришли извне
}
```

`explode('|', $line, 3)` делит строку максимум на три части. Если в URL
встретится `|`, он не сломает разбор. Перед выводом все значения проходят через
`htmlspecialchars()`, чтобы не выполнить чужой HTML или JavaScript.

## 4. Порядок подключения в index.php

```php
define('PATH_LOG', 'path.log');          // имя файла журнала
include __DIR__ . '/inc/log.inc.php';    // сначала записываем визит
include __DIR__ . '/inc/cookie.inc.php'; // затем считаем визиты
include __DIR__ . '/inc/headers.inc.php';// заголовки страницы
```

Все три файла только готовят данные и ничего не выводят, поэтому их можно
подключать до `<!DOCTYPE html>`. После этого `index.php` показывает приветствие
и подключает нужную страницу через `inc/routing.inc.php`.
