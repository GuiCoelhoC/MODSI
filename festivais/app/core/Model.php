<?php
/** Classe base dos models: atalhos para consultas com PDO. */
abstract class Model
{
    protected function pdo(): PDO
    {
        return Database::pdo();
    }

    /** Todas as linhas. */
    protected function todos(string $sql, array $params = []): array
    {
        $stmt = $this->pdo()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /** Uma linha ou null. */
    protected function um(string $sql, array $params = []): ?array
    {
        $stmt = $this->pdo()->prepare($sql);
        $stmt->execute($params);
        $linha = $stmt->fetch();
        return $linha === false ? null : $linha;
    }

    /** Um único valor (ex.: COUNT). */
    protected function valor(string $sql, array $params = [])
    {
        $stmt = $this->pdo()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn();
    }

    /** INSERT/UPDATE/DELETE: devolve o número de linhas afetadas. */
    protected function executar(string $sql, array $params = []): int
    {
        $stmt = $this->pdo()->prepare($sql);
        $stmt->execute($params);
        return $stmt->rowCount();
    }

    /**
     * Executa $funcao dentro de uma transação (commit no fim, rollback em erro).
     * Usar nas operações com várias escritas (inscrever, pagar, cancelar...).
     */
    protected function transacao(callable $funcao)
    {
        $pdo = $this->pdo();
        $pdo->beginTransaction();
        try {
            $resultado = $funcao($pdo);
            $pdo->commit();
            return $resultado;
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    /** true se a exceção é uma violação de UNIQUE (erro 1062). */
    protected function eDuplicado(PDOException $e): bool
    {
        return isset($e->errorInfo[1]) && (int) $e->errorInfo[1] === 1062;
    }
}
