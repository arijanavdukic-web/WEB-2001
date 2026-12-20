<?php
final class ErrorMiddleware
{
    public static function handle(Throwable $error): void
    {
        $cause = $error->getPrevious() ?? $error;
        $mysql = $cause instanceof PDOException ? (int)($cause->errorInfo[1] ?? 0) : 0;
        [$status,$message] = match(true) {
            $error instanceof ApiException => [$error->getCode(),$error->getMessage()],
            $error instanceof InvalidArgumentException => [400,$error->getMessage()],
            $error instanceof PDOException && $error->getCode() == '23000' => [409,'Duplicate or linked record.'],
            in_array($mysql,[1044,1045,1049,2002,2003],true) => [503,'Check MySQL, the database name, port and login in your local configuration.'],
            in_array($mysql,[1054,1146],true) => [503,'Database schema mismatch. Run REPAIR-LOGIN.cmd in the active project folder.'],
            default => [500,'Internal server error.']
        };
        $ref = bin2hex(random_bytes(4));
        if ($status >= 500) $message .= ' Reference '.$ref;
        RequestLogMiddleware::write('error',sprintf('%d ref=%s %s mysql=%d %s:%d',
            $status,$ref,get_class($cause),$mysql,basename($cause->getFile()),$cause->getLine()));
        Flight::json(['error'=>$message],$status);
        Flight::stop();
    }
}
