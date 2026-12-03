<?php
switch ($id) {
    case 'contact':
        include __DIR__ . '/contact.inc.php';
        break;
    case 'about':
        include __DIR__ . '/about.inc.php';
        break;
    case 'info':
        include __DIR__ . '/info.inc.php';
        break;
    case 'log':
        include __DIR__ . '/view-log.inc.php';
        break;
    case 'gbook':
        include __DIR__ . '/gbook.inc.php';
        break;
    default:
        include __DIR__ . '/index.inc.php';
}
