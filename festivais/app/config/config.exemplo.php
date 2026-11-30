<?php
/**
 * Configuração — copiar para config.php e preencher.
 * O config.php NÃO vai para o Git (tem palavras-passe).
 */

// Base de dados
define('DB_HOST', 'localhost');
define('DB_PORT', 3306);
define('DB_NAME', 'festivais');
define('DB_USER', 'utilizador');
define('DB_PASS', 'palavra-passe');

// true só em desenvolvimento: mostra os erros no ecrã
define('APP_DEBUG', false);

define('APP_TIMEZONE', 'Europe/Lisbon');

// Opcional: URL base do site. Se não for definido, é detetado sozinho.
// define('BASE_URL', '/festivais/');
