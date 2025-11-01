<?php
require_once '../vendor/autoload.php';

$loader = new \Twig\Loader\FilesystemLoader('../templates');
$twig = new \Twig\Environment($loader, [
    'cache' => '../var/cache/twig',
    'debug' => true,
]);

// Add global variables or extensions if needed
// $twig->addGlobal('global_variable', $value);
?>