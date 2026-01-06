<?php
require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/../app/services/Csrf.php';
// echo a token for the 'buy' form
if (empty($_GET['form'])) $form = 'buy'; else $form = $_GET['form'];
$tok = Csrf::generateToken($form);
header('Content-Type: text/plain');
echo $tok;
