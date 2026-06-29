<?php

require_once __DIR__ . '/env.php';
loadProjectEnv();

if (!defined('BASE_URL')) {
    define('BASE_URL', 'http://localhost/phpassignment');
}
