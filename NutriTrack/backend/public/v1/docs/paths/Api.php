<?php
use OpenApi\Attributes as OA;

#[OA\Info(version:'1.0',title:'NutriTrack API')]
#[OA\Server(url:'../../../api')]
#[OA\SecurityScheme(securityScheme:'bearer',type:'http',scheme:'bearer',bearerFormat:'JWT')]
class Api {}
