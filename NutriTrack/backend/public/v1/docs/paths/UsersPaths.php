<?php
use OpenApi\Attributes as OA;

class UsersPaths
{
    #[OA\Get(
        path:'/users',
        tags:['Users'],
        summary:'Admin only · GET /users',
        security:[['bearer'=>[]]],
        responses:[new OA\Response(response:200,description:'Success'),new OA\Response(response:'default',description:'JSON error, including validation or permission failures')]
    )]
    public function operation26(): void {}

    #[OA\Post(
        path:'/users',
        tags:['Users'],
        summary:'Admin only · POST /users',
        security:[['bearer'=>[]]],
        requestBody:new OA\RequestBody(required:true,content:new OA\JsonContent(type:'object',example:['name'=>'Student', 'email'=>'student@example.org', 'password'=>'Example123!'])),
        responses:[new OA\Response(response:201,description:'Success'),new OA\Response(response:'default',description:'JSON error, including validation or permission failures')]
    )]
    public function operation27(): void {}

    #[OA\Get(
        path:'/users/{id}',
        tags:['Users'],
        summary:'Admin only · GET /users/{id}',
        security:[['bearer'=>[]]],
        parameters:[new OA\Parameter(name:'id',in:'path',required:true,schema:new OA\Schema(type:'integer'))],
        responses:[new OA\Response(response:200,description:'Success'),new OA\Response(response:'default',description:'JSON error, including validation or permission failures')]
    )]
    public function operation28(): void {}

    #[OA\Put(
        path:'/users/{id}',
        tags:['Users'],
        summary:'Admin only · PUT /users/{id}',
        security:[['bearer'=>[]]],
        requestBody:new OA\RequestBody(required:true,content:new OA\JsonContent(type:'object',example:['name'=>'Student', 'email'=>'student@example.org', 'password'=>'Example123!'])),
        parameters:[new OA\Parameter(name:'id',in:'path',required:true,schema:new OA\Schema(type:'integer'))],
        responses:[new OA\Response(response:200,description:'Success'),new OA\Response(response:'default',description:'JSON error, including validation or permission failures')]
    )]
    public function operation29(): void {}

    #[OA\Delete(
        path:'/users/{id}',
        tags:['Users'],
        summary:'Admin only · DELETE /users/{id}',
        security:[['bearer'=>[]]],
        parameters:[new OA\Parameter(name:'id',in:'path',required:true,schema:new OA\Schema(type:'integer'))],
        responses:[new OA\Response(response:200,description:'Success'),new OA\Response(response:'default',description:'JSON error, including validation or permission failures')]
    )]
    public function operation30(): void {}

}
