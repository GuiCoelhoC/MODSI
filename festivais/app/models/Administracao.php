<?php
/** Administração — UC27, UC28 e UC31. */
class Administracao extends Model
{
    const PERFIS = ['PARTICIPANTE', 'ORGANIZADOR', 'STAFF', 'ADMIN'];

    /** UC27 — pesquisa e filtros opcionais, com paginação. */
    private function filtros(array $f, array &$params): string
    {
        $where = ['1 = 1'];
        if (($f['pesquisa'] ?? '') !== '') {
            $where[] = "(nome LIKE CONCAT('%', ?, '%') OR email LIKE CONCAT('%', ?, '%'))";
            array_push($params, $f['pesquisa'], $f['pesquisa']);
        }
        if (in_array($f['perfil'] ?? '', self::PERFIS, true)) {
            $where[] = 'perfil_codigo = ?';
            $params[] = $f['perfil'];
        }
        if (($f['ativo'] ?? '') === '0' || ($f['ativo'] ?? '') === '1') {
            $where[] = 'ativo = ?';
            $params[] = (int) $f['ativo'];
        }
        return implode(' AND ', $where);
    }

    public function utilizadores(array $filtros, int $limite, int $offset): array
    {
        $params = [];
        $where = $this->filtros($filtros, $params);
        array_push($params, $limite, $offset);
        return $this->todos(
            "SELECT id_utilizador, nome, email, perfil_codigo, idioma, ativo, criado_em
               FROM utilizador WHERE $where ORDER BY nome LIMIT ? OFFSET ?",
            $params
        );
    }

    public function contarUtilizadores(array $filtros): int
    {
        $params = [];
        $where = $this->filtros($filtros, $params);
        return (int) $this->valor("SELECT COUNT(*) FROM utilizador WHERE $where", $params);
    }

    /** UC27 — criar conta com qualquer perfil. */
    public function criarConta(string $nome, string $email, string $password, string $perfil, string $idioma): int
    {
        if (!in_array($perfil, self::PERFIS, true)) {
            throw new NegocioException('PERFIL_INVALIDO');
        }
        try {
            $this->executar(
                'INSERT INTO utilizador (nome, email, password_hash, perfil_codigo, idioma) VALUES (?, ?, ?, ?, ?)',
                [$nome, $email, password_hash($password, PASSWORD_DEFAULT), $perfil, $idioma]
            );
        } catch (PDOException $e) {
            if ($this->eDuplicado($e)) {
                throw new NegocioException('EMAIL_JA_REGISTADO');
            }
            throw $e;
        }
        return (int) $this->pdo()->lastInsertId();
    }

    /**
     * UC27 + UC28 — editar dados, perfil e estado da conta, com as regras:
     *  - o administrador não se desativa nem retira o próprio perfil ADMIN;
     *  - não se retira o último administrador ativo;
     *  - não se retira o perfil ORGANIZADOR a quem tem festivais publicados;
     *  - quem deixa de ser STAFF perde as associações a festivais.
     */
    public function atualizarConta(int $id, string $nome, string $email, string $perfil, bool $ativo, int $idAdminAtual): void
    {
        if (!in_array($perfil, self::PERFIS, true)) {
            throw new NegocioException('PERFIL_INVALIDO');
        }
        $this->transacao(function () use ($id, $nome, $email, $perfil, $ativo, $idAdminAtual) {
            $atual = $this->um('SELECT perfil_codigo, ativo FROM utilizador WHERE id_utilizador = ? FOR UPDATE', [$id]);
            if (!$atual) {
                throw new NegocioException('UTILIZADOR_INEXISTENTE');
            }
            if ($id === $idAdminAtual && (!$ativo || $perfil !== 'ADMIN')) {
                throw new NegocioException('NAO_PODE_ALTERAR_PROPRIA_CONTA');
            }
            $deixaDeSerAdmin = $atual['perfil_codigo'] === 'ADMIN' && ($perfil !== 'ADMIN' || !$ativo);
            if ($deixaDeSerAdmin) {
                $admins = (int) $this->valor("SELECT COUNT(*) FROM utilizador WHERE perfil_codigo = 'ADMIN' AND ativo = TRUE FOR UPDATE");
                if ($admins <= 1) {
                    throw new NegocioException('ULTIMO_ADMIN');
                }
            }
            if ($atual['perfil_codigo'] === 'ORGANIZADOR' && $perfil !== 'ORGANIZADOR') {
                $publicados = (int) $this->valor(
                    "SELECT COUNT(*) FROM festival WHERE id_organizador = ? AND estado = 'publicado'", [$id]
                );
                if ($publicados > 0) {
                    throw new NegocioException('ORGANIZADOR_COM_FESTIVAIS');
                }
            }
            try {
                $this->executar(
                    'UPDATE utilizador SET nome = ?, email = ?, perfil_codigo = ?, ativo = ? WHERE id_utilizador = ?',
                    [$nome, $email, $perfil, (int) $ativo, $id]
                );
            } catch (PDOException $e) {
                if ($this->eDuplicado($e)) {
                    throw new NegocioException('EMAIL_JA_REGISTADO');
                }
                throw $e;
            }
            if ($atual['perfil_codigo'] === 'STAFF' && $perfil !== 'STAFF') {
                $this->executar('UPDATE festival_staff SET ativo = FALSE WHERE id_utilizador = ?', [$id]);
            }
        });
    }

    // ------------------------------------------------------------------
    //  UC31 Indicadores
    // ------------------------------------------------------------------
    public function indicadores(): array
    {
        return $this->um('SELECT * FROM vw_indicadores_globais') ?? [];
    }

    public function utilizadoresPorPerfil(): array
    {
        return $this->todos('SELECT perfil_codigo AS rotulo, COUNT(*) AS total FROM utilizador GROUP BY perfil_codigo ORDER BY perfil_codigo');
    }

    /** Pagamentos aprovados/recusados e receita por mês, nos últimos $meses meses. */
    public function pagamentosPorMes(int $meses = 12): array
    {
        return $this->todos(
            "SELECT DATE_FORMAT(criado_em, '%Y-%m') AS mes,
                    SUM(resultado = 'aprovado') AS aprovados,
                    SUM(resultado = 'recusado') AS recusados,
                    SUM(CASE WHEN resultado = 'aprovado' THEN valor ELSE 0 END) AS receita
               FROM pagamento
              WHERE criado_em >= DATE_SUB(DATE_FORMAT(CURDATE(), '%Y-%m-01'), INTERVAL ? MONTH)
              GROUP BY mes ORDER BY mes",
            [$meses - 1]
        );
    }
}
