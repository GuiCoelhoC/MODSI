<?php
/** Funções auxiliares usadas nas views e nos controladores. */

/** Escapa texto para HTML (usar SEMPRE ao mostrar dados). */
function e($texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

/** URL de uma rota: url('festivais/ver', ['id' => 2]) */
function url(string $rota = '', array $params = []): string
{
    $query = $rota !== '' ? ['r' => $rota] + $params : $params;
    return BASE_URL . 'index.php' . ($query ? '?' . http_build_query($query) : '');
}

/** URL completo (com protocolo e servidor), ex.: para pôr dentro do QR. */
function url_absoluta(string $rota, array $params = []): string
{
    $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    $host  = $_SERVER['HTTP_HOST'] ?? 'localhost';
    return ($https ? 'https' : 'http') . '://' . $host . url($rota, $params);
}

/** URL de um ficheiro em assets/ */
function asset(string $caminho): string
{
    return BASE_URL . 'assets/' . ltrim($caminho, '/');
}

/** Tradução: t('menu.festivais'), t('festival.lugares', ['n' => 5]) */
function t(string $chave, array $params = []): string
{
    return Lang::t($chave, $params);
}

function redirecionar(string $rota = '', array $params = []): void
{
    header('Location: ' . url($rota, $params));
    exit;
}

/** Mensagens que sobrevivem a um redirecionamento. Tipos: success, danger, warning, info */
function flash(string $tipo, string $mensagem): void
{
    $_SESSION['flash'][] = ['tipo' => $tipo, 'msg' => $mensagem];
}

function flashes(): array
{
    $lista = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $lista;
}

/** Campo escondido com o token CSRF (obrigatório em todos os formulários POST). */
function csrf_campo(): string
{
    return '<input type="hidden" name="csrf" value="' . e(Csrf::token()) . '">';
}

/** Data no formato do idioma atual. */
function data_fmt($data, bool $comHora = false): string
{
    if (!$data) {
        return '';
    }
    $formato = t($comHora ? 'formato.data_hora' : 'formato.data');
    return date($formato, strtotime((string) $data));
}

function hora_fmt($data): string
{
    return $data ? date('H:i', strtotime((string) $data)) : '';
}

function dinheiro($valor): string
{
    return Lang::atual() === 'en'
        ? '€' . number_format((float) $valor, 2, '.', ',')
        : number_format((float) $valor, 2, ',', ' ') . ' €';
}

/** Cor (matiz HSL) estável para cada festival, usada nas capas. */
function matiz($id): int
{
    return ((int) $id * 67 + 260) % 360;
}

/**
 * Contagem decrescente de um festival:
 * ['tipo' => 'ao_vivo' | 'futuro' | 'passado', 'texto' => '...']
 */
function contagem(string $inicio, string $fim): array
{
    $hoje = new DateTime('today');
    $dias = (int) $hoje->diff(new DateTime($inicio))->format('%r%a');
    if ($dias <= 0 && $fim >= $hoje->format('Y-m-d')) {
        return ['tipo' => 'ao_vivo', 'texto' => t('festival.a_decorrer')];
    }
    if ($dias < 0) {
        return ['tipo' => 'passado', 'texto' => t('festival.terminou')];
    }
    return ['tipo' => 'futuro', 'texto' => $dias === 1 ? t('festival.amanha') : t('festival.faltam_dias', ['n' => $dias])];
}

/** Mês abreviado no idioma atual (para o bloco de data). */
function mes_curto(string $data): string
{
    return t('mes.' . (int) date('n', strtotime($data)));
}

/** Valor de um campo de formulário (para voltar a preencher após erro). */
function valor(array $dados, string $campo, $omissao = ''): string
{
    return e($dados[$campo] ?? $omissao);
}

/** Classe CSS e mensagem de erro de validação de um campo. */
function erro_classe(array $erros, string $campo): string
{
    return isset($erros[$campo]) ? ' is-invalid' : '';
}

function erro_msg(array $erros, string $campo): string
{
    return isset($erros[$campo])
        ? '<div class="invalid-feedback">' . e($erros[$campo]) . '</div>'
        : '';
}
