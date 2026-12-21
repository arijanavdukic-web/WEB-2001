<?php
final class AuthMiddleware
{
    public function before(): void
    {
        $header = Flight::request()->getHeader('Authorization') ?? '';
        Flight::set('user',Flight::get('auth')->authenticate($header));
    }
}
