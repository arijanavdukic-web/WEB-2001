<?php
use OpenApi\Attributes as OA;

class NutritionGoalsPaths
{
    #[OA\Get(
        path:'/nutrition-goals',
        tags:['NutritionGoals'],
        summary:'GET /nutrition-goals',
        security:[['bearer'=>[]]],
        responses:[new OA\Response(response:200,description:'Success'),new OA\Response(response:'default',description:'JSON error, including validation or permission failures')]
    )]
    public function operation16(): void {}

    #[OA\Post(
        path:'/nutrition-goals',
        tags:['NutritionGoals'],
        summary:'POST /nutrition-goals',
        security:[['bearer'=>[]]],
        requestBody:new OA\RequestBody(required:true,content:new OA\JsonContent(type:'object',example:['goal_type'=>'daily_protein', 'target_value'=>120])),
        responses:[new OA\Response(response:201,description:'Success'),new OA\Response(response:'default',description:'JSON error, including validation or permission failures')]
    )]
    public function operation17(): void {}

    #[OA\Get(
        path:'/nutrition-goals/{id}',
        tags:['NutritionGoals'],
        summary:'GET /nutrition-goals/{id}',
        security:[['bearer'=>[]]],
        parameters:[new OA\Parameter(name:'id',in:'path',required:true,schema:new OA\Schema(type:'integer'))],
        responses:[new OA\Response(response:200,description:'Success'),new OA\Response(response:'default',description:'JSON error, including validation or permission failures')]
    )]
    public function operation18(): void {}

    #[OA\Put(
        path:'/nutrition-goals/{id}',
        tags:['NutritionGoals'],
        summary:'PUT /nutrition-goals/{id}',
        security:[['bearer'=>[]]],
        requestBody:new OA\RequestBody(required:true,content:new OA\JsonContent(type:'object',example:['goal_type'=>'daily_protein', 'target_value'=>120])),
        parameters:[new OA\Parameter(name:'id',in:'path',required:true,schema:new OA\Schema(type:'integer'))],
        responses:[new OA\Response(response:200,description:'Success'),new OA\Response(response:'default',description:'JSON error, including validation or permission failures')]
    )]
    public function operation19(): void {}

    #[OA\Delete(
        path:'/nutrition-goals/{id}',
        tags:['NutritionGoals'],
        summary:'DELETE /nutrition-goals/{id}',
        security:[['bearer'=>[]]],
        parameters:[new OA\Parameter(name:'id',in:'path',required:true,schema:new OA\Schema(type:'integer'))],
        responses:[new OA\Response(response:200,description:'Success'),new OA\Response(response:'default',description:'JSON error, including validation or permission failures')]
    )]
    public function operation20(): void {}

}
