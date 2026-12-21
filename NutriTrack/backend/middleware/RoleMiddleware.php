<?php
final class RoleMiddleware
{
    public function before(): void
    {
        if (Flight::get('user')['role'] !== 'admin') throw new ApiException('Admin access required.',403);
    }
}
