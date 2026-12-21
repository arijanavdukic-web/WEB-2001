<?php
ini_set('display_errors','0');
$autoload = __DIR__.'/vendor/autoload.php';
if (PHP_VERSION_ID < 80200 || !is_file($autoload)) {
    http_response_code(503);
    header('Content-Type: application/json');
    echo json_encode(['error' => PHP_VERSION_ID < 80200
        ? 'NutriTrack requires PHP 8.2 or newer.'
        : 'Backend packages missing. Run composer install in the backend folder.']);
    return;
}
require $autoload;
if (empty($_SERVER['HTTP_AUTHORIZATION']) && isset($_SERVER['REDIRECT_HTTP_AUTHORIZATION'])) {
    $_SERVER['HTTP_AUTHORIZATION'] = $_SERVER['REDIRECT_HTTP_AUTHORIZATION'];
}
Flight::map('error',[ErrorMiddleware::class,'handle']);
Flight::map('notFound',fn()=>Flight::json(['error'=>'Route not found.'],404));
RequestLogMiddleware::start();

function body(): array
{
    $data = json_decode(Flight::request()->getBody(),true);
    if (!is_array($data)) throw new InvalidArgumentException('Expected JSON.');
    return $data;
}
function tracker(): TrackerService
{
    return new TrackerService(Flight::get('db'),Flight::get('user'));
}
try {
    if (!is_file(__DIR__.'/config/config.php')) {
        throw new ApiException('Run the NutriTrack launcher to finish local setup.',503);
    }
    require_once __DIR__.'/config/LocalAuth.php';
    try {
        $config = localAuthConfig(require __DIR__.'/config/config.php');
    } catch (RuntimeException $error) {
        throw new ApiException('Local signing key unavailable. Run REPAIR-LOGIN.cmd in the active project folder.',503);
    }
    if (!extension_loaded('pdo_mysql')) throw new ApiException('Enable pdo_mysql in Wamp and restart Apache.',503);
    $db = Database::connect();
    Flight::set('db',$db);
    Flight::set('google',$config['google_client_id'] ?? '');
    Flight::set('auth',new AuthService(new UserDAO($db),$config));
    require __DIR__.'/routes/AuthRoutes.php';
    Flight::group('/api',function () {
        require __DIR__.'/routes/TrackerRoutes.php';
    },[new AuthMiddleware()]);
    Flight::start();
} catch (Throwable $error) {
    ErrorMiddleware::handle($error);
}
