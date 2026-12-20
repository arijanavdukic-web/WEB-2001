<?php
use OpenApi\Attributes as OA;

class MealsPaths
{
    #[OA\Get(
        path:'/meals',
        tags:['Meals'],
        summary:'GET /meals',
        security:[['bearer'=>[]]],
        responses:[new OA\Response(response:200,description:'Success'),new OA\Response(response:'default',description:'JSON error, including validation or permission failures')]
    )]
    public function operation1(): void {}

    #[OA\Post(
        path:'/meals',
        tags:['Meals'],
        summary:'POST /meals',
        security:[['bearer'=>[]]],
        requestBody:new OA\RequestBody(required:true,content:new OA\JsonContent(type:'object',example:['meal_date'=>'2026-12-20', 'meal_type'=>'breakfast'])),
        responses:[new OA\Response(response:201,description:'Success'),new OA\Response(response:'default',description:'JSON error, including validation or permission failures')]
    )]
    public function operation2(): void {}

    #[OA\Get(
        path:'/meals/{id}',
        tags:['Meals'],
        summary:'GET /meals/{id}',
        security:[['bearer'=>[]]],
        parameters:[new OA\Parameter(name:'id',in:'path',required:true,schema:new OA\Schema(type:'integer'))],
        responses:[new OA\Response(response:200,description:'Success'),new OA\Response(response:'default',description:'JSON error, including validation or permission failures')]
    )]
    public function operation3(): void {}

    #[OA\Put(
        path:'/meals/{id}',
        tags:['Meals'],
        summary:'PUT /meals/{id}',
        security:[['bearer'=>[]]],
        requestBody:new OA\RequestBody(required:true,content:new OA\JsonContent(type:'object',example:['meal_date'=>'2026-12-20', 'meal_type'=>'breakfast'])),
        parameters:[new OA\Parameter(name:'id',in:'path',required:true,schema:new OA\Schema(type:'integer'))],
        responses:[new OA\Response(response:200,description:'Success'),new OA\Response(response:'default',description:'JSON error, including validation or permission failures')]
    )]
    public function operation4(): void {}

    #[OA\Delete(
        path:'/meals/{id}',
        tags:['Meals'],
        summary:'DELETE /meals/{id}',
        security:[['bearer'=>[]]],
        parameters:[new OA\Parameter(name:'id',in:'path',required:true,schema:new OA\Schema(type:'integer'))],
        responses:[new OA\Response(response:200,description:'Success'),new OA\Response(response:'default',description:'JSON error, including validation or permission failures')]
    )]
    public function operation5(): void {}

}
