<?php
/**
 * Front controller — todos os pedidos passam por aqui.
 * Rotas: index.php?r=controlador/acao  (ex.: index.php?r=festivais/ver&id=2)
 */
define('RAIZ', __DIR__);
define('APP', __DIR__ . '/app');

$config = APP . '/config/config.php';
if (!is_file($config)) {
    http_response_code(500);
    exit('Falta o ficheiro app/config/config.php (copiar app/config/config.exemplo.php).');
}
require $config;

if (!defined('BASE_URL')) {
    // Deteta a subpasta onde o site está instalado (ex.: /~aluno/festivais/)
    $base = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
    define('BASE_URL', rtrim($base, '/') . '/');
}

error_reporting(E_ALL);
ini_set('display_errors', APP_DEBUG ? '1' : '0');
date_default_timezone_set(APP_TIMEZONE);

spl_autoload_register(function ($classe) {
    foreach (['core', 'models', 'controllers'] as $pasta) {
        $ficheiro = APP . "/$pasta/$classe.php";
        if (is_file($ficheiro)) {
            require $ficheiro;
            return;
        }
    }
});
require APP . '/core/helpers.php';

set_exception_handler(function (Throwable $e) {
    error_log((string) $e);
    App::erro(500, APP_DEBUG ? $e : null);
});

session_name('festivais_sessao');
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => BASE_URL,
    'httponly' => true,
    'samesite' => 'Lax',
    'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
]);
session_start();

Lang::iniciar();
App::executar();
