<?php
require __DIR__.'/../../../vendor/autoload.php';
foreach (glob(__DIR__.'/paths/*.php') as $path) require_once $path;
header('Content-Type: application/json');
echo (new OpenApi\Generator())->generate([__DIR__.'/paths'])->toJson();
