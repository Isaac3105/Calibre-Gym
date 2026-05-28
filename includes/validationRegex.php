<?php

define('REGEX_USERNAME', '/^[a-zA-Z0-9_]{3,16}$/');
define('REGEX_PASSWORD_SIMPLE', '/^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{8,}$/');
define('REGEX_EMAIL', '/^[^\s@]+@[^\s@]+\.[^\s@]+$/');
define('REGEX_PHONE', '/^\+?[0-9\s\-()]{9,20}$/');

?>
