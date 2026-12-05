<?php

date_default_timezone_set('Asia/Kuala_Lumpur');

$host = $_SERVER['HTTP_HOST'];
$scriptPath = $_SERVER['SCRIPT_NAME'];
$fileName = basename($scriptPath);
$directoryPath = str_replace($fileName, "", $scriptPath);
$baseUrl = "http://" . $host . $directoryPath;
define('BASE_URL', $baseUrl);

?>

