<?php
$path = parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH);
if ($path === '/') { header('Location: /frontend/'); return; }
if (preg_match('~^/backend/api(?:/|$)~',$path)) {
    $_SERVER['SCRIPT_NAME'] = '/backend/index.php';
    require __DIR__.'/backend/index.php';
    return;
}
if (preg_match('~^/frontend/[a-zA-Z0-9_./-]*$~',$path) && strpos($path,'..') === false) return false;
if (preg_match('~^/backend/public/v1/docs/(index\.html|swagger\.php)?$~',$path)) return false;
http_response_code(404);
