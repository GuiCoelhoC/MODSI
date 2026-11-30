<?php
/**
 * Sessão do utilizador autenticado.
 * O utilizador é relido da base de dados em cada pedido, para que uma conta
 * desativada (RN02) ou uma mudança de perfil (UC28) tenham efeito logo.
 */
class Auth
{
    private static $carregado  = false;
    private static $utilizador = null;

    public static function utilizador(): ?array
    {
        if (!self::$carregado) {
            self::$carregado = true;
            if (!empty($_SESSION['uid'])) {
                $u = (new Utilizador())->porId((int) $_SESSION['uid']);
                if ($u && $u['ativo']) {
                    self::$utilizador = $u;
                } else {
                    self::terminar();
                }
            }
        }
        return self::$utilizador;
    }

    public static function id(): ?int
    {
        $u = self::utilizador();
        return $u ? (int) $u['id_utilizador'] : null;
    }

    public static function perfil(): ?string
    {
        $u = self::utilizador();
        return $u ? $u['perfil_codigo'] : null;
    }

    public static function tem(string ...$perfis): bool
    {
        return in_array(self::perfil(), $perfis, true);
    }

    public static function iniciar(array $utilizador): void
    {
        session_regenerate_id(true);   // evita fixação de sessão
        $_SESSION['uid']    = (int) $utilizador['id_utilizador'];
        $_SESSION['idioma'] = $utilizador['idioma'];
        self::$utilizador = $utilizador;
        self::$carregado  = true;
        Lang::iniciar();   // as mensagens deste pedido já saem no idioma da conta
    }

    public static function terminar(): void
    {
        $idioma = $_SESSION['idioma'] ?? null;
        $_SESSION = [];
        session_regenerate_id(true);
        if ($idioma) {
            $_SESSION['idioma'] = $idioma;
        }
        self::$utilizador = null;
        self::$carregado  = true;
    }

    /** Página inicial de cada perfil, depois do login. */
    public static function rotaInicial(string $perfil): string
    {
        $rotas = [
            'PARTICIPANTE' => 'participante/index',
            'ORGANIZADOR'  => 'organizador/index',
            'STAFF'        => 'staff/index',
            'ADMIN'        => 'admin/index',
        ];
        return $rotas[$perfil] ?? App::ROTA_INICIAL;
    }
}
