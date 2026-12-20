<?php
require_once __DIR__.'/config/Database.php';
return [
    'paths'=>['migrations'=>__DIR__.'/db/migrations'],
    'environments'=>['default_environment'=>'local',
        'local'=>['adapter'=>'mysql','connection'=>Database::connect(),
                  'name'=>(require __DIR__.'/config/config.php')['database']['name']]]
];
