<?php
// Keep existing settings intact, including installations from before JWT support.
function localAuthConfig(array $config, bool $create = false): array
{
    $key = getenv('NUTRITRACK_JWT_SECRET');
    if (is_string($key) && strlen($key) >= 32) $config['jwt_secret'] = $key;
    if (is_string($config['jwt_secret'] ?? null) && strlen($config['jwt_secret']) >= 32) return $config;

    $path = __DIR__.'/private/jwt.php';
    if ($create && !is_file($path)) {
        $key = bin2hex(random_bytes(32));
        $handle = @fopen($path,'x');
        if (!$handle) throw new RuntimeException('Cannot create the local key file.');
        @chmod($path,0600);
        fwrite($handle,"<?php return '$key';".PHP_EOL);
        fclose($handle);
        echo "Generated a private signing key. Your config.php is unchanged.\n";
    }
    $key = is_file($path) ? require $path : null;
    if (!is_string($key) || strlen($key) < 32) throw new RuntimeException('Local signing key missing or invalid.');
    $config['jwt_secret'] = $key;
    return $config;
}
