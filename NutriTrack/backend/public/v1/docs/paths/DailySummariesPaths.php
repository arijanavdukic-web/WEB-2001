<?php
use OpenApi\Attributes as OA;

class DailySummariesPaths
{
    #[OA\Get(
        path:'/daily-summaries',
        tags:['DailySummaries'],
        summary:'GET /daily-summaries',
        security:[['bearer'=>[]]],
        responses:[new OA\Response(response:200,description:'Success'),new OA\Response(response:'default',description:'JSON error, including validation or permission failures')]
    )]
    public function operation21(): void {}

    #[OA\Post(
        path:'/daily-summaries',
        tags:['DailySummaries'],
        summary:'POST /daily-summaries',
        security:[['bearer'=>[]]],
        requestBody:new OA\RequestBody(required:true,content:new OA\JsonContent(type:'object',example:['summary_date'=>'2026-12-20', 'total_calories'=>1500])),
        responses:[new OA\Response(response:201,description:'Success'),new OA\Response(response:'default',description:'JSON error, including validation or permission failures')]
    )]
    public function operation22(): void {}

    #[OA\Get(
        path:'/daily-summaries/{id}',
        tags:['DailySummaries'],
        summary:'GET /daily-summaries/{id}',
        security:[['bearer'=>[]]],
        parameters:[new OA\Parameter(name:'id',in:'path',required:true,schema:new OA\Schema(type:'integer'))],
        responses:[new OA\Response(response:200,description:'Success'),new OA\Response(response:'default',description:'JSON error, including validation or permission failures')]
    )]
    public function operation23(): void {}

    #[OA\Put(
        path:'/daily-summaries/{id}',
        tags:['DailySummaries'],
        summary:'PUT /daily-summaries/{id}',
        security:[['bearer'=>[]]],
        requestBody:new OA\RequestBody(required:true,content:new OA\JsonContent(type:'object',example:['summary_date'=>'2026-12-20', 'total_calories'=>1500])),
        parameters:[new OA\Parameter(name:'id',in:'path',required:true,schema:new OA\Schema(type:'integer'))],
        responses:[new OA\Response(response:200,description:'Success'),new OA\Response(response:'default',description:'JSON error, including validation or permission failures')]
    )]
    public function operation24(): void {}

    #[OA\Delete(
        path:'/daily-summaries/{id}',
        tags:['DailySummaries'],
        summary:'DELETE /daily-summaries/{id}',
        security:[['bearer'=>[]]],
        parameters:[new OA\Parameter(name:'id',in:'path',required:true,schema:new OA\Schema(type:'integer'))],
        responses:[new OA\Response(response:200,description:'Success'),new OA\Response(response:'default',description:'JSON error, including validation or permission failures')]
    )]
    public function operation25(): void {}

}
