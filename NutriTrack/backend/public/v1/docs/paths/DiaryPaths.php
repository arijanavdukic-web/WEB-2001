<?php
use OpenApi\Attributes as OA;

class DiaryPaths
{
    #[OA\Get(
        path:'/external/foods',
        tags:['Diary'],
        summary:'Automatic food search',
        description:'Auto tries USDA, then live Open Food Facts with downloaded USDA ingredients. Each row includes source. Live and snapshot modes query USDA only.',
        security:[['bearer'=>[]]],
        parameters:[new OA\Parameter(name:'mode',in:'query',required:false,schema:new OA\Schema(type:'string',enum:['auto','live','snapshot'],default:'auto')), new OA\Parameter(name:'query',in:'query',required:true,schema:new OA\Schema(type:'string')), new OA\Parameter(name:'pageSize',in:'query',required:false,schema:new OA\Schema(type:'integer'))],
        responses:[new OA\Response(response:200,description:'Success'),new OA\Response(response:'default',description:'JSON error, including validation or permission failures')]
    )]
    public function operation40(): void {}

    #[OA\Post(
        path:'/diary',
        tags:['Diary'],
        summary:'POST /diary',
        security:[['bearer'=>[]]],
        requestBody:new OA\RequestBody(required:true,content:new OA\JsonContent(type:'object',example:['meal_date'=>'2026-12-20', 'meal_type'=>'breakfast', 'food_id'=>1, 'serving_grams'=>80])),
        responses:[new OA\Response(response:201,description:'Success'),new OA\Response(response:'default',description:'JSON error, including validation or permission failures')]
    )]
    public function operation41(): void {}

}
