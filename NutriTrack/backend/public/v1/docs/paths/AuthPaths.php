<?php
use OpenApi\Attributes as OA;

class AuthPaths
{
    #[OA\Get(
        path:'/',
        tags:['Auth'],
        summary:'GET /',
        responses:[new OA\Response(response:200,description:'Success'),new OA\Response(response:'default',description:'JSON error, including validation or permission failures')]
    )]
    public function operation31(): void {}

    #[OA\Post(
        path:'/auth/register',
        tags:['Auth'],
        summary:'POST /auth/register',
        requestBody:new OA\RequestBody(required:true,content:new OA\JsonContent(type:'object',example:['name'=>'Student', 'email'=>'student@example.org', 'password'=>'Example123!'])),
        responses:[new OA\Response(response:201,description:'Success'),new OA\Response(response:'default',description:'JSON error, including validation or permission failures')]
    )]
    public function operation32(): void {}

    #[OA\Post(
        path:'/auth/login',
        tags:['Auth'],
        summary:'POST /auth/login',
        requestBody:new OA\RequestBody(required:true,content:new OA\JsonContent(type:'object',example:['email'=>'student@example.org', 'password'=>'Example123!', 'code'=>''])),
        responses:[new OA\Response(response:200,description:'Success'),new OA\Response(response:'default',description:'JSON error, including validation or permission failures')]
    )]
    public function operation33(): void {}

    #[OA\Post(
        path:'/auth/google',
        tags:['Auth'],
        summary:'POST /auth/google',
        requestBody:new OA\RequestBody(required:true,content:new OA\JsonContent(type:'object',example:['id_token'=>'Google credential', 'code'=>''])),
        responses:[new OA\Response(response:200,description:'Success'),new OA\Response(response:'default',description:'JSON error, including validation or permission failures')]
    )]
    public function operation34(): void {}

    #[OA\Get(
        path:'/auth/me',
        tags:['Auth'],
        summary:'GET /auth/me',
        security:[['bearer'=>[]]],
        responses:[new OA\Response(response:200,description:'Success'),new OA\Response(response:'default',description:'JSON error, including validation or permission failures')]
    )]
    public function operation35(): void {}

    #[OA\Put(
        path:'/auth/me',
        tags:['Auth'],
        summary:'PUT /auth/me',
        security:[['bearer'=>[]]],
        requestBody:new OA\RequestBody(required:true,content:new OA\JsonContent(type:'object',example:['name'=>'Student'])),
        responses:[new OA\Response(response:200,description:'Success'),new OA\Response(response:'default',description:'JSON error, including validation or permission failures')]
    )]
    public function operation36(): void {}

    #[OA\Post(
        path:'/auth/2fa/setup',
        tags:['Auth'],
        summary:'POST /auth/2fa/setup',
        security:[['bearer'=>[]]],
        requestBody:new OA\RequestBody(required:true,content:new OA\JsonContent(type:'object',example:['code'=>'123456'])),
        responses:[new OA\Response(response:200,description:'Success'),new OA\Response(response:'default',description:'JSON error, including validation or permission failures')]
    )]
    public function operation37(): void {}

    #[OA\Post(
        path:'/auth/2fa/enable',
        tags:['Auth'],
        summary:'POST /auth/2fa/enable',
        security:[['bearer'=>[]]],
        requestBody:new OA\RequestBody(required:true,content:new OA\JsonContent(type:'object',example:['code'=>'123456'])),
        responses:[new OA\Response(response:200,description:'Success'),new OA\Response(response:'default',description:'JSON error, including validation or permission failures')]
    )]
    public function operation38(): void {}

    #[OA\Post(
        path:'/auth/2fa/disable',
        tags:['Auth'],
        summary:'POST /auth/2fa/disable',
        security:[['bearer'=>[]]],
        requestBody:new OA\RequestBody(required:true,content:new OA\JsonContent(type:'object',example:['code'=>'123456'])),
        responses:[new OA\Response(response:200,description:'Success'),new OA\Response(response:'default',description:'JSON error, including validation or permission failures')]
    )]
    public function operation39(): void {}

}
