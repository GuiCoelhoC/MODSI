<?php
/**
 * Multilinguismo (RNF08). Textos em app/lang/pt.php e app/lang/en.php.
 * Mudar de idioma: qualquer página com ?lang=en ou ?lang=pt.
 */
class Lang
{
    const IDIOMAS = ['pt', 'en'];

    private static $idioma = 'pt';
    private static $textos = [];

    public static function iniciar(): void
    {
        $pedido = $_GET['lang'] ?? null;
        if (is_string($pedido) && in_array($pedido, self::IDIOMAS, true)) {
            $_SESSION['idioma'] = $pedido;
            if (!empty($_SESSION['uid'])) {
                (new Utilizador())->definirIdioma((int) $_SESSION['uid'], $pedido);
            }
        }
        $idioma = $_SESSION['idioma'] ?? 'pt';
        self::$idioma = in_array($idioma, self::IDIOMAS, true) ? $idioma : 'pt';
        self::$textos = require APP . '/lang/' . self::$idioma . '.php';
    }

    public static function atual(): string
    {
        return self::$idioma;
    }

    public static function t(string $chave, array $params = []): string
    {
        $texto = self::$textos[$chave] ?? $chave;
        foreach ($params as $nome => $valor) {
            $texto = str_replace('{' . $nome . '}', (string) $valor, $texto);
        }
        return $texto;
    }

    /** URL da página atual noutro idioma. */
    public static function urlIdioma(string $idioma): string
    {
        $params = $_GET;
        $params['lang'] = $idioma;
        return BASE_URL . 'index.php?' . http_build_query($params);
    }
}
