<?php
Flight::route('GET /auth/me',fn()=>Flight::json(Flight::get('user')));
Flight::route('PUT /auth/me',fn()=>Flight::json(tracker()->update('users',Flight::get('user')['user_id'],body())));
Flight::route('POST /auth/2fa/@action',fn($action)=>Flight::json(
    Flight::get('auth')->twoFactor(Flight::get('user')['user_id'],$action,body()['code'] ?? '')
));
Flight::route('POST /diary',fn()=>Flight::json(tracker()->logFood(body()),201));
Flight::route('GET /external/foods',function () {
    try {
        Flight::json((new FoodExternalService())->searchFoods($_GET['query'] ?? '',(int)($_GET['pageSize'] ?? 10), $_GET['mode'] ?? 'auto'));
    } catch (ApiException $e) {
        throw $e;
    } catch (RuntimeException $e) {
        throw new ApiException('USDA search unavailable. Try the local catalogue.',503);
    }
});

foreach (['meals','meal-entries','nutrition-goals','daily-summaries','foods','users'] as $type) {
    $routes = [
        'GET'=>fn()=>Flight::json(tracker()->list($type,$_GET)),
        'GET /@id:[0-9]+'=>fn($id)=>Flight::json(tracker()->one($type,$id)),
        'POST'=>fn()=>Flight::json(tracker()->create($type,body()),201),
        'PUT /@id:[0-9]+'=>fn($id)=>Flight::json(tracker()->update($type,$id,body())),
        'DELETE /@id:[0-9]+'=>fn($id)=>Flight::json(tracker()->delete($type,$id))
    ];
    foreach ($routes as $pattern=>$handler) {
        [$method,$suffix] = array_pad(explode(' ',$pattern),2,'');
        $route = Flight::route("$method /$type$suffix",$handler);
        if ($type === 'users' || ($type === 'foods' && $method !== 'GET')) {
            $route->addMiddleware(new RoleMiddleware());
        }
    }
}
