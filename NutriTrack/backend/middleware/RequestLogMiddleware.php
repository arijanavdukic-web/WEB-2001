<?php
final class RequestLogMiddleware
{
    public static function write(string $file,string $line): void
    {
        $dir = __DIR__.'/../logs';
        if (!is_dir($dir)) @mkdir($dir,0700,true);
        if (@file_put_contents("$dir/$file.log",gmdate('c').' '.$line.PHP_EOL,FILE_APPEND|LOCK_EX) === false) error_log("NutriTrack ".$line);
    }
    public static function start(): void
    {
        $start = microtime(true);
        register_shutdown_function(function () use ($start) {
            $path = parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH);
            self::write('info',sprintf('%s %s %d user=%d %.1fms',$_SERVER['REQUEST_METHOD'],
                $path,http_response_code(),Flight::get('user')['user_id'] ?? 0,(microtime(true)-$start)*1000));
        });
    }
}
