<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
     header('Content-Type: text/plain; charset=UTF-8');
 }

require __DIR__ . '/APP/User.php';
require __DIR__ . '/APP/Admin.php';
require __DIR__ . '/APP/Viewer.php';

$admin = new Admin();
$admin->setUsername('Stiven');
$viewer = new Viewer();
$viewer->setUsername('Anna');

echo "ЛР № 4. Абстрактные классы\n\n";
foreach ([$admin, $viewer] as $user) {
    printf("%s — %s\n", $user->getUsername(), $user->stateYourRole());
}
