<?php

declare(strict_types=1);

require_once __DIR__ . '/../utils/Session.php';
$session = new Session();
$session->logout();
header('Location: ../pages/logIn.php');
exit();