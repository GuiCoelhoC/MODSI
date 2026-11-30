<?php
/** Classe base dos controladores. */
abstract class Controller
{
    /** Mostra uma view dentro do layout. $dados['titulo'] aparece no <title>. */
    protected function render(string $view, array $dados = []): void
    {
        $conteudo = $this->capturar($view, $dados);
        $titulo   = $dados['titulo'] ?? '';
        $scripts  = $dados['scripts'] ?? [];   // bibliotecas extra: ['qrcode', 'leitor_qr', 'graficos']
        require APP . '/views/layout/layout.php';
    }

    /** Mostra só a view, sem layout (respostas AJAX em HTML). */
    protected function parcial(string $view, array $dados = []): void
    {
        echo $this->capturar($view, $dados);
    }

    protected function json($dados, int $estado = 200): void
    {
        http_response_code($estado);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($dados, JSON_UNESCAPED_UNICODE);
        exit;
    }

    /**
     * Os nomes com __ evitam colisões: com extract(), uma variável $dados da
     * view seria escondida por um parâmetro com o mesmo nome.
     */
    private function capturar(string $__view, array $__dados): string
    {
        extract($__dados, EXTR_SKIP);
        unset($__dados);
        ob_start();
        require APP . "/views/$__view.php";
        return ob_get_clean();
    }

    protected function eAjax(): bool
    {
        return ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest';
    }

    /**
     * true se o pedido é POST com token CSRF válido.
     * POST com token inválido => erro 419.
     */
    protected function ePost(): bool
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return false;
        }
        if (!Csrf::validar($_POST['csrf'] ?? '')) {
            App::erro(419);
        }
        return true;
    }

    /** RNF01: exige sessão iniciada. */
    protected function exigirLogin(): array
    {
        $utilizador = Auth::utilizador();
        if (!$utilizador) {
            flash('warning', t('auth.precisa_login'));
            $_SESSION['voltar'] = $_SERVER['REQUEST_URI'] ?? '';
            redirecionar('auth/login');
        }
        return $utilizador;
    }

    /** RNF02: exige um dos perfis indicados (PARTICIPANTE, ORGANIZADOR, STAFF, ADMIN). */
    protected function exigirPerfil(string ...$perfis): array
    {
        $utilizador = $this->exigirLogin();
        if (!in_array($utilizador['perfil_codigo'], $perfis, true)) {
            App::erro(403);
        }
        return $utilizador;
    }

    /** Parâmetro inteiro de GET/POST (ou null). */
    protected function inteiro(string $nome): ?int
    {
        $valor = $_GET[$nome] ?? $_POST[$nome] ?? null;
        return filter_var($valor, FILTER_VALIDATE_INT) !== false ? (int) $valor : null;
    }

    protected function texto(string $nome): string
    {
        $valor = $_GET[$nome] ?? $_POST[$nome] ?? '';
        return is_string($valor) ? trim($valor) : '';
    }
}
