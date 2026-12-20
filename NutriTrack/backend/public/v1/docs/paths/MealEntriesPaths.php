<?php
use OpenApi\Attributes as OA;

class MealEntriesPaths
{
    #[OA\Get(
        path:'/meal-entries',
        tags:['MealEntries'],
        summary:'GET /meal-entries',
        security:[['bearer'=>[]]],
        parameters:[new OA\Parameter(name:'meal_id',in:'query',required:true,schema:new OA\Schema(type:'integer'))],
        responses:[new OA\Response(response:200,description:'Success'),new OA\Response(response:'default',description:'JSON error, including validation or permission failures')]
    )]
    public function operation6(): void {}

    #[OA\Post(
        path:'/meal-entries',
        tags:['MealEntries'],
        summary:'POST /meal-entries',
        security:[['bearer'=>[]]],
        requestBody:new OA\RequestBody(required:true,content:new OA\JsonContent(type:'object',example:['meal_id'=>1, 'food_id'=>1, 'serving_grams'=>100])),
        responses:[new OA\Response(response:201,description:'Success'),new OA\Response(response:'default',description:'JSON error, including validation or permission failures')]
    )]
    public function operation7(): void {}

    #[OA\Get(
        path:'/meal-entries/{id}',
        tags:['MealEntries'],
        summary:'GET /meal-entries/{id}',
        security:[['bearer'=>[]]],
        parameters:[new OA\Parameter(name:'id',in:'path',required:true,schema:new OA\Schema(type:'integer'))],
        responses:[new OA\Response(response:200,description:'Success'),new OA\Response(response:'default',description:'JSON error, including validation or permission failures')]
    )]
    public function operation8(): void {}

    #[OA\Put(
        path:'/meal-entries/{id}',
        tags:['MealEntries'],
        summary:'PUT /meal-entries/{id}',
        security:[['bearer'=>[]]],
        requestBody:new OA\RequestBody(required:true,content:new OA\JsonContent(type:'object',example:['serving_grams'=>120])),
        parameters:[new OA\Parameter(name:'id',in:'path',required:true,schema:new OA\Schema(type:'integer'))],
        responses:[new OA\Response(response:200,description:'Success'),new OA\Response(response:'default',description:'JSON error, including validation or permission failures')]
    )]
    public function operation9(): void {}

    #[OA\Delete(
        path:'/meal-entries/{id}',
        tags:['MealEntries'],
        summary:'DELETE /meal-entries/{id}',
        security:[['bearer'=>[]]],
        parameters:[new OA\Parameter(name:'id',in:'path',required:true,schema:new OA\Schema(type:'integer'))],
        responses:[new OA\Response(response:200,description:'Success'),new OA\Response(response:'default',description:'JSON error, including validation or permission failures')]
    )]
    public function operation10(): void {}

}
