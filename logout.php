<?php
/** Encerra a sessão e expira o cookie com o mesmo escopo usado na criação. */
declare(strict_types=1);
require_once __DIR__ . '/csrf.php';
exigirPostProtegido();
$_SESSION = [];
$cookie = session_get_cookie_params();
unset($cookie['lifetime']);
$cookie['expires'] = time() - 3600;
setcookie(session_name(), '', $cookie);
session_destroy();
header('Location: login.php', true, 303);
