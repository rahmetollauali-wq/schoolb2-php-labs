# Разбор кода простыми словами

## 1. Cookie: считаем визиты

Файл `inc/cookie.inc.php` подключается в самом начале `index.php`, до вывода HTML.
Это важно: `setcookie()` добавляет заголовок `Set-Cookie`, а заголовки нельзя
отправлять после того, как браузер получил хоть один символ HTML.

Упрощённая логика:

```php
$visitCounter = 0;                         // значение по умолчанию
if (isset($_COOKIE['visitCounter'])) {     // cookie уже приходила?
    $visitCounter = (int) $_COOKIE['visitCounter'];
}
$visitCounter++;                           // +1 визит

$lastVisit = '';
if (isset($_COOKIE['lastVisit'])) {        // была ли предыдущая дата?
    $lastVisit = date('d-m-Y H:i:s', (int) $_COOKIE['lastVisit']);
}

// Запоминаем новое значение счётчика
setcookie('visitCounter', (string) $visitCounter, [
    'expires' => time() + 60 * 60 * 24 * 30,
    'path' => '/',
    'httponly' => true,
    'samesite' => 'Lax',
]);
```

`(int)` защищает от строки вроде `abc` в cookie. `HttpOnly` не даёт JavaScript
прочитать cookie, `SameSite=Lax` уменьшает риск CSRF.

### Почему счётчик обновляется каждый раз

Если поставить `setcookie('visitCounter', ...)` внутрь условия «раз в день»,
то после первого визита в cookie останется, например, `1`. При каждом `F5`
скрипт будет читать `1`, прибавлять единицу и снова получать `2` — число
перестанет расти. Поэтому счётчик сохраняется при каждом запросе.

### Условие «раз в день»

```php
if (!isset($_COOKIE['lastVisit']) || date('d-m-Y', (int) $_COOKIE['lastVisit']) != date('d-m-Y')) {
    setcookie('lastVisit', (string) time(), [
        'expires' => time() + 60 * 60 * 24 * 30,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}
```

`time()` — текущая временная метка в секундах. `date('d-m-Y', ...)` сравнивает
только дату, без времени, поэтому отметка обновляется один раз в сутки.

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
