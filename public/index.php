<?php

$publicBaseUrl = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/register.php')), '/');
if ($publicBaseUrl !== '') {
    $publicBaseUrl .= '/';
}

require_once __DIR__ . '/../Controllers/RegisterController.php';
