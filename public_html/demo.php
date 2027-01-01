<?php
ini_set('display_errors','0');
ini_set('log_errors','1');
ini_set('error_log',dirname(__DIR__).'/private/application.log');
$settings=dirname(__DIR__).'/private/config.php';
if(!is_readable($settings)){http_response_code(503);exit('Private configuration required.');}
require dirname(__DIR__).'/private/demo-src/dispatch.php';
