<?php
/**
 * Erro de regra de negócio (ex.: LOTACAO_ESGOTADA).
 * O código é traduzido com t('erro.CODIGO') para mostrar ao utilizador.
 *
 *   throw new NegocioException('LOTACAO_ESGOTADA');
 *   ...
 *   catch (NegocioException $e) { flash('danger', $e->mensagem()); }
 */
class NegocioException extends Exception
{
    private $codigoNegocio;

    public function __construct(string $codigo)
    {
        parent::__construct($codigo);
        $this->codigoNegocio = $codigo;
    }

    public function codigo(): string
    {
        return $this->codigoNegocio;
    }

    public function mensagem(): string
    {
        return t('erro.' . $this->codigoNegocio);
    }
}
