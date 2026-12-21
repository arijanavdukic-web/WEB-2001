<?php
use OpenApi\Attributes as OA;

class FoodsPaths
{
    #[OA\Get(
        path:'/foods',
        tags:['Foods'],
        summary:'GET /foods',
        security:[['bearer'=>[]]],
        parameters:[new OA\Parameter(name:'name',in:'query',required:false,schema:new OA\Schema(type:'string'))],
        responses:[new OA\Response(response:200,description:'Success'),new OA\Response(response:'default',description:'JSON error, including validation or permission failures')]
    )]
    public function operation11(): void {}

    #[OA\Post(
        path:'/foods',
        tags:['Foods'],
        summary:'Admin only · POST /foods',
        security:[['bearer'=>[]]],
        requestBody:new OA\RequestBody(required:true,content:new OA\JsonContent(type:'object',example:['name'=>'Yogurt', 'calories_per_100g'=>70, 'protein_per_100g'=>5, 'fat_per_100g'=>2, 'carbohydrates_per_100g'=>8])),
        responses:[new OA\Response(response:201,description:'Success'),new OA\Response(response:'default',description:'JSON error, including validation or permission failures')]
    )]
    public function operation12(): void {}

    #[OA\Get(
        path:'/foods/{id}',
        tags:['Foods'],
        summary:'GET /foods/{id}',
        security:[['bearer'=>[]]],
        parameters:[new OA\Parameter(name:'id',in:'path',required:true,schema:new OA\Schema(type:'integer'))],
        responses:[new OA\Response(response:200,description:'Success'),new OA\Response(response:'default',description:'JSON error, including validation or permission failures')]
    )]
    public function operation13(): void {}

    #[OA\Put(
        path:'/foods/{id}',
        tags:['Foods'],
        summary:'Admin only · PUT /foods/{id}',
        security:[['bearer'=>[]]],
        requestBody:new OA\RequestBody(required:true,content:new OA\JsonContent(type:'object',example:['name'=>'Yogurt', 'calories_per_100g'=>70, 'protein_per_100g'=>5, 'fat_per_100g'=>2, 'carbohydrates_per_100g'=>8])),
        parameters:[new OA\Parameter(name:'id',in:'path',required:true,schema:new OA\Schema(type:'integer'))],
        responses:[new OA\Response(response:200,description:'Success'),new OA\Response(response:'default',description:'JSON error, including validation or permission failures')]
    )]
    public function operation14(): void {}

    #[OA\Delete(
        path:'/foods/{id}',
        tags:['Foods'],
        summary:'Admin only · DELETE /foods/{id}',
        security:[['bearer'=>[]]],
        parameters:[new OA\Parameter(name:'id',in:'path',required:true,schema:new OA\Schema(type:'integer'))],
        responses:[new OA\Response(response:200,description:'Success'),new OA\Response(response:'default',description:'JSON error, including validation or permission failures')]
    )]
    public function operation15(): void {}

}
