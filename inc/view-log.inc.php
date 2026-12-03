<?php
if (!defined('PATH_LOG')) {
    return;
}

$logFile = dirname(__DIR__) . '/log/' . PATH_LOG;

if (!is_file($logFile)) {
    echo '<p>Журнал посещений пока пуст. Перейдите по нескольким страницам сайта.</p>';
    return;
}

$lines = file($logFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
if ($lines === false || count($lines) === 0) {
    echo '<p>Журнал посещений пока пуст. Перейдите по нескольким страницам сайта.</p>';
    return;
}

$lines = array_reverse($lines);
?>
<p class="log-hint">Всего записей: <?= count($lines) ?>. Сначала новые.</p>
<ol class="log-list">
<?php foreach ($lines as $line): ?>
  <?php
    $parts = explode('|', $line, 3);
    if (count($parts) !== 3) {
        continue;
    }

    [$dt, $page, $ref] = $parts;
  ?>
  <li>
    <time><?= htmlspecialchars($dt, ENT_QUOTES, 'UTF-8') ?></time> &mdash;
    <code><?= htmlspecialchars($page, ENT_QUOTES, 'UTF-8') ?></code> &rarr;
    <?php if ($ref !== ''): ?>
      <span class="log-ref"><?= htmlspecialchars($ref, ENT_QUOTES, 'UTF-8') ?></span>
    <?php else: ?>
      <em>прямой заход</em>
    <?php endif; ?>
  </li>
<?php endforeach; ?>
</ol>
