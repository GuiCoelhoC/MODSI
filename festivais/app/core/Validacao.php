<?php
/** Validações de formulários partilhadas. Devolvem ['campo' => 'mensagem']. */
class Validacao
{
    const PASSWORD_MIN = 8;

    public static function nome(string $nome): ?string
    {
        $tamanho = mb_strlen($nome);
        return ($tamanho < 2 || $tamanho > 120) ? t('validacao.nome') : null;
    }

    public static function email(string $email): ?string
    {
        return (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254)
            ? t('validacao.email') : null;
    }

    public static function password(string $password, string $confirmacao): array
    {
        $erros = [];
        if (mb_strlen($password) < self::PASSWORD_MIN) {
            $erros['password'] = t('validacao.password_curta', ['n' => self::PASSWORD_MIN]);
        } elseif ($password !== $confirmacao) {
            $erros['password_confirmacao'] = t('validacao.password_diferente');
        }
        return $erros;
    }

    public static function conta(string $nome, string $email, string $password, string $confirmacao): array
    {
        $erros = array_filter(['nome' => self::nome($nome), 'email' => self::email($email)]);
        return $erros + self::password($password, $confirmacao);
    }

    public static function idioma(string $idioma): bool
    {
        return in_array($idioma, Lang::IDIOMAS, true);
    }

    /** Data no formato AAAA-MM-DD (campos <input type="date">). */
    public static function data(string $data): bool
    {
        $d = DateTime::createFromFormat('Y-m-d', $data);
        return $d && $d->format('Y-m-d') === $data;
    }

    /**
     * Data e hora de um <input type="datetime-local"> ('AAAA-MM-DDTHH:MM').
     * Devolve 'AAAA-MM-DD HH:MM:SS' ou null se for inválida.
     */
    public static function dataHora(string $valor): ?string
    {
        $valor = str_replace(' ', 'T', trim($valor));
        foreach (['Y-m-d\TH:i', 'Y-m-d\TH:i:s'] as $formato) {
            $d = DateTime::createFromFormat($formato, $valor);
            if ($d && $d->format($formato) === $valor) {
                return $d->format('Y-m-d H:i:s');
            }
        }
        return null;
    }

    /** Formato para preencher um <input type="datetime-local">. */
    public static function paraInputDataHora(?string $valor): string
    {
        return $valor ? date('Y-m-d\TH:i', strtotime($valor)) : '';
    }
}
