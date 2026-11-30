<?php
/**
 * Router: index.php?r=controlador/acao
 *   festivais/ver  ->  FestivaisController::ver()
 * Só métodos públicos dos controladores podem ser chamados.
 */
class App
{
    const ROTA_INICIAL = 'festivais/index';

    public static function executar(): void
    {
        $rota = isset($_GET['r']) && is_string($_GET['r']) ? $_GET['r'] : self::ROTA_INICIAL;

        if (!preg_match('#^([a-z]+)(?:/([a-z][a-zA-Z]*))?$#', $rota, $m)) {
            self::erro(404);
        }
        $classe = ucfirst($m[1]) . 'Controller';
        $acao   = $m[2] ?? 'index';

        if (!is_file(APP . "/controllers/$classe.php")) {
            self::erro(404);
        }
        $controlador = new $classe();
        if (!is_callable([$controlador, $acao])) {
            self::erro(404);
        }
        $controlador->$acao();
    }

    /** Mostra uma página de erro (403, 404, 419, 500) e termina. */
    public static function erro(int $codigo, ?Throwable $detalhe = null): void
    {
        http_response_code($codigo);
        $pagina = new class extends Controller {
            public function mostrar(int $codigo, ?Throwable $detalhe): void
            {
                $this->render('erros/erro', [
                    'titulo'  => t("erro.http$codigo"),
                    'codigo'  => $codigo,
                    'detalhe' => $detalhe,
                ]);
            }
        };
        try {
            $pagina->mostrar($codigo, $detalhe);
        } catch (Throwable $e) {
            // ex.: base de dados em baixo ao desenhar o menu
            error_log((string) $e);
            while (ob_get_level() > 0) {
                ob_end_clean();
            }
            echo '<h1>Erro ' . $codigo . '</h1>';
            if (APP_DEBUG) {
                echo '<pre>' . e($detalhe ?: $e) . '</pre>';
            }
        }
        exit;
    }
}
