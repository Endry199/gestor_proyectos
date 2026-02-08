<?php
class Config
{
    public static function get($key, $default = null)
    {
        return $_ENV[$key] ?? (getenv($key) ?: $default);
    }
}

if (!function_exists('env')) {
    function env($k, $d = null) {
        return Config::get($k, $d);
    }
}

// Si no se han cargado las variables de entorno, y Dotenv está disponible, cargarlas.
if (empty($_ENV) && class_exists('\Dotenv\Dotenv')) {
    try {
        $root = dirname(__DIR__, 2);
        $dot = \Dotenv\Dotenv::createImmutable($root);
        $dot->safeLoad();
    } catch (Exception $e) {
        // no interrumpir la aplicación si Dotenv no puede cargarse
    }
}